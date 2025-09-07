<?php
namespace WP_Gemini_Chatbot\Booking;

/**
 * Booking Controller for appointment management
 */
class Booking_Controller {
    
    public function __construct() {
        add_action('init', array($this, 'init_booking_system'));
        add_action('wp_ajax_wpgc_create_booking', array($this, 'handle_create_booking'));
        add_action('wp_ajax_nopriv_wpgc_create_booking', array($this, 'handle_create_booking'));
    }
    
    /**
     * Initialize booking system
     */
    public function init_booking_system() {
        // Register custom post type for appointments
        $this->register_appointment_post_type();
    }
    
    /**
     * Register appointment post type
     */
    private function register_appointment_post_type() {
        $labels = array(
            'name' => 'Appointments',
            'singular_name' => 'Appointment',
            'menu_name' => 'Appointments',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Appointment',
            'edit_item' => 'Edit Appointment',
            'new_item' => 'New Appointment',
            'view_item' => 'View Appointment',
            'search_items' => 'Search Appointments',
            'not_found' => 'No appointments found',
            'not_found_in_trash' => 'No appointments found in trash'
        );
        
        $args = array(
            'labels' => $labels,
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => false, // We'll add it to our plugin menu
            'capability_type' => 'post',
            'hierarchical' => false,
            'rewrite' => false,
            'supports' => array('title', 'custom-fields'),
            'show_in_rest' => false
        );
        
        register_post_type('wpgc_appointment', $args);
    }
    
    /**
     * Handle booking creation
     */
    public function handle_create_booking() {
        check_ajax_referer('wpgc_nonce', 'nonce');
        
        $response = array('success' => false);
        
        try {
            // Validate input
            $validation = $this->validate_booking_data($_POST);
            if (!$validation['valid']) {
                $response['message'] = $validation['message'];
                wp_send_json($response);
            }
            
            // Check for duplicates
            if ($this->is_duplicate_booking($_POST)) {
                $response['message'] = 'Đã có đơn đặt lịch tương tự trong 30 phút qua. Vui lòng kiểm tra hoặc liên hệ trực tiếp.';
                $response['duplicate'] = true;
                wp_send_json($response);
            }
            
            // Create booking
            $booking_id = $this->create_booking($_POST);
            
            if ($booking_id) {
                // Send Telegram notification
                $this->send_telegram_notification($booking_id, $_POST);
                
                $response['success'] = true;
                $response['message'] = 'Đặt lịch thành công! Mã đơn: ' . $booking_id;
                $response['booking_id'] = $booking_id;
            } else {
                $response['message'] = 'Có lỗi xảy ra khi tạo đơn đặt lịch. Vui lòng thử lại.';
            }
            
        } catch (\Exception $e) {
            $response['message'] = 'Lỗi hệ thống: ' . $e->getMessage();
        }
        
        wp_send_json($response);
    }
    
    /**
     * Validate booking data
     */
    private function validate_booking_data($data) {
        $required_fields = array('name', 'phone');
        
        foreach ($required_fields as $field) {
            if (empty(trim($data[$field]))) {
                return array(
                    'valid' => false,
                    'message' => 'Vui lòng điền đầy đủ thông tin bắt buộc.'
                );
            }
        }
        
        // Validate phone number (Vietnamese format)
        $phone = sanitize_text_field($data['phone']);
        if (!preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone)) {
            return array(
                'valid' => false,
                'message' => 'Số điện thoại không đúng định dạng Việt Nam.'
            );
        }
        
        // Validate name length
        $name = sanitize_text_field($data['name']);
        if (strlen($name) < 2 || strlen($name) > 100) {
            return array(
                'valid' => false,
                'message' => 'Tên phải từ 2-100 ký tự.'
            );
        }
        
        return array('valid' => true);
    }
    
    /**
     * Check for duplicate booking
     */
    private function is_duplicate_booking($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_appointments';
        
        $phone = sanitize_text_field($data['phone']);
        $content = sanitize_textarea_field($data['content']);
        $session_id = sanitize_text_field($data['session_id']);
        
        // Check for similar bookings in last 30 minutes
        $thirty_minutes_ago = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        
        $duplicate = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name 
             WHERE phone = %s 
             AND created_at > %s 
             AND (
                 content LIKE %s 
                 OR session_id = %s
             )",
            $phone,
            $thirty_minutes_ago,
            '%' . $wpdb->esc_like($content) . '%',
            $session_id
        ));
        
        return $duplicate > 0;
    }
    
    /**
     * Create booking in database
     */
    public function create_booking($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_appointments';
        
        $booking_data = array(
            'name' => sanitize_text_field($data['name']),
            'phone' => sanitize_text_field($data['phone']),
            'content' => sanitize_textarea_field($data['content']),
            'appointment_date' => isset($data['appointment_date']) ? sanitize_text_field($data['appointment_date']) : null,
            'appointment_time' => isset($data['appointment_time']) ? sanitize_text_field($data['appointment_time']) : null,
            'status' => 'pending',
            'session_id' => sanitize_text_field($data['session_id']),
            'source' => isset($data['source']) ? sanitize_text_field($data['source']) : 'chat',
            'created_at' => current_time('mysql')
        );
        
        // Add optional fields
        if (isset($data['address'])) {
            $booking_data['address'] = sanitize_text_field($data['address']);
        }
        
        if (isset($data['device'])) {
            $booking_data['device'] = sanitize_text_field($data['device']);
        }
        
        if (isset($data['model'])) {
            $booking_data['model'] = sanitize_text_field($data['model']);
        }
        
        if (isset($data['symptom'])) {
            $booking_data['symptom'] = sanitize_text_field($data['symptom']);
        }
        
        if (isset($data['time_window'])) {
            $booking_data['time_window'] = sanitize_text_field($data['time_window']);
        }
        
        // Handle attachments
        if (isset($data['attachments']) && is_array($data['attachments'])) {
            $attachments = array();
            foreach ($data['attachments'] as $attachment_id) {
                if (is_numeric($attachment_id)) {
                    $attachments[] = (int)$attachment_id;
                }
            }
            if (!empty($attachments)) {
                $booking_data['attachments'] = json_encode($attachments);
            }
        }
        
        $result = $wpdb->insert($table_name, $booking_data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    /**
     * Send Telegram notification
     */
    private function send_telegram_notification($booking_id, $data) {
        $bot_token = get_option('wpgc_telegram_bot_token', '');
        $chat_id = get_option('wpgc_telegram_chat_id', '');
        
        if (empty($bot_token) || empty($chat_id)) {
            return false;
        }
        
        $message = "📅 ĐƠN ĐẶT LỊCH MỚI\n\n";
        $message .= "🆔 Mã đơn: #" . $booking_id . "\n";
        $message .= "👤 Tên: " . esc_html($data['name']) . "\n";
        $message .= "📱 SĐT: " . $this->mask_phone($data['phone']) . "\n";
        
        if (isset($data['address']) && !empty($data['address'])) {
            $message .= "📍 Địa chỉ: " . esc_html($data['address']) . "\n";
        }
        
        if (isset($data['device']) && !empty($data['device'])) {
            $message .= "🔧 Thiết bị: " . esc_html($data['device']) . "\n";
        }
        
        $message .= "📝 Nội dung: " . esc_html($data['content']) . "\n";
        $message .= "🌐 Nguồn: " . esc_html($data['source']) . "\n";
        $message .= "⏰ Thời gian: " . current_time('d/m/Y H:i:s') . "\n\n";
        $message .= "Vui lòng liên hệ khách hàng để xác nhận!";
        
        $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
        $telegram_data = array(
            'chat_id' => $chat_id,
            'text' => $message,
            'parse_mode' => 'HTML'
        );
        
        wp_remote_post($url, array(
            'body' => $telegram_data,
            'timeout' => 10
        ));
        
        return true;
    }
    
    /**
     * Mask phone number for privacy
     */
    private function mask_phone($phone) {
        if (strlen($phone) <= 4) {
            return $phone;
        }
        
        $masked = substr($phone, 0, 2) . '****' . substr($phone, -2);
        return $masked;
    }
    
    /**
     * Get booking by ID
     */
    public function get_booking($booking_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_appointments';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $booking_id
        ));
    }
    
    /**
     * Update booking status
     */
    public function update_booking_status($booking_id, $status) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_appointments';
        
        $allowed_statuses = array('pending', 'confirmed', 'completed', 'cancelled');
        
        if (!in_array($status, $allowed_statuses)) {
            return false;
        }
        
        $result = $wpdb->update(
            $table_name,
            array('status' => $status, 'updated_at' => current_time('mysql')),
            array('id' => $booking_id),
            array('%s', '%s'),
            array('%d')
        );
        
        return $result !== false;
    }
    
    /**
     * Get booking statistics
     */
    public function get_booking_stats($days = 30) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_appointments';
        
        $start_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        $stats = array(
            'total_bookings' => 0,
            'pending_bookings' => 0,
            'confirmed_bookings' => 0,
            'completed_bookings' => 0,
            'cancelled_bookings' => 0,
            'recent_bookings' => array()
        );
        
        // Get counts
        $stats['total_bookings'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE created_at > %s",
            $start_date
        ));
        
        $stats['pending_bookings'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE status = 'pending' AND created_at > %s",
            $start_date
        ));
        
        $stats['confirmed_bookings'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE status = 'confirmed' AND created_at > %s",
            $start_date
        ));
        
        $stats['completed_bookings'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE status = 'completed' AND created_at > %s",
            $start_date
        ));
        
        $stats['cancelled_bookings'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE status = 'cancelled' AND created_at > %s",
            $start_date
        ));
        
        // Get recent bookings
        $stats['recent_bookings'] = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE created_at > %s ORDER BY created_at DESC LIMIT 10",
            $start_date
        ));
        
        return $stats;
    }
}
