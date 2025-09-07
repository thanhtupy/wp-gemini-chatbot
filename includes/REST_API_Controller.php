<?php
namespace WP_Gemini_Chatbot;

/**
 * REST API Controller
 */
class REST_API_Controller {
    
    private $namespace = 'wpgc/v1';
    
    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }
    
    public function register_routes() {
        // Chat endpoint
        register_rest_route($this->namespace, '/chat', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_chat'),
            'permission_callback' => array($this, 'check_chat_permission'),
            'args' => array(
                'session_id' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'message' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_textarea_field'
                )
            )
        ));
        
        // Booking endpoint
        register_rest_route($this->namespace, '/booking', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_booking'),
            'permission_callback' => array($this, 'check_booking_permission'),
            'args' => array(
                'name' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'phone' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'address' => array(
                    'required' => false,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_textarea_field'
                ),
                'content' => array(
                    'required' => false,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_textarea_field'
                ),
                'device' => array(
                    'required' => false,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'model' => array(
                    'required' => false,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'time_window' => array(
                    'required' => false,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'session_id' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'attachments' => array(
                    'required' => false,
                    'type' => 'array',
                    'items' => array(
                        'type' => 'integer'
                    )
                )
            )
        ));
        
        // Contacts endpoint
        register_rest_route($this->namespace, '/contacts', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_contacts'),
            'permission_callback' => '__return_true'
        ));
        
        // Upload endpoint
        register_rest_route($this->namespace, '/upload', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_upload'),
            'permission_callback' => array($this, 'check_upload_permission'),
            'args' => array(
                'session_id' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                )
            )
        ));
        
        // Events endpoint
        register_rest_route($this->namespace, '/events', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_event'),
            'permission_callback' => '__return_true',
            'args' => array(
                'event_name' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'payload' => array(
                    'required' => false,
                    'type' => 'object'
                )
            )
        ));
        
        // Health endpoint
        register_rest_route($this->namespace, '/health', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_health'),
            'permission_callback' => '__return_true'
        ));
    }
    
    public function check_chat_permission($request) {
        // Rate limiting check
        $ip = $this->get_client_ip();
        $rate_limit_key = 'wpgc_chat_rate_limit_' . $ip;
        $rate_limit = get_transient($rate_limit_key);
        
        if ($rate_limit && $rate_limit > 10) { // Max 10 requests per minute
            return false;
        }
        
        // Update rate limit
        if ($rate_limit) {
            set_transient($rate_limit_key, $rate_limit + 1, 60);
        } else {
            set_transient($rate_limit_key, 1, 60);
        }
        
        return true;
    }
    
    public function check_booking_permission($request) {
        // Rate limiting check
        $ip = $this->get_client_ip();
        $rate_limit_key = 'wpgc_booking_rate_limit_' . $ip;
        $rate_limit = get_transient($rate_limit_key);
        
        if ($rate_limit && $rate_limit > 3) { // Max 3 bookings per minute
            return false;
        }
        
        // Update rate limit
        if ($rate_limit) {
            set_transient($rate_limit_key, $rate_limit + 1, 60);
        } else {
            set_transient($rate_limit_key, 1, 60);
        }
        
        return true;
    }
    
    public function check_upload_permission($request) {
        // Rate limiting check
        $ip = $this->get_client_ip();
        $rate_limit_key = 'wpgc_upload_rate_limit_' . $ip;
        $rate_limit = get_transient($rate_limit_key);
        
        if ($rate_limit && $rate_limit > 5) { // Max 5 uploads per minute
            return false;
        }
        
        // Update rate limit
        if ($rate_limit) {
            set_transient($rate_limit_key, $rate_limit + 1, 60);
        } else {
            set_transient($rate_limit_key, 1, 60);
        }
        
        return true;
    }
    
    public function handle_chat($request) {
        $session_id = $request->get_param('session_id');
        $message = $request->get_param('message');
        
        // Initialize controllers
        $gemini = new \WP_Gemini_Chatbot\AI\Gemini_Client();
        $rag = new \WP_Gemini_Chatbot\RAG\RAG_Controller();
        $safety = new \WP_Gemini_Chatbot\Safety\Safety_Controller();
        
        // Check safety first
        $safety_check = $safety->check_message($message, $session_id);
        
        // Get RAG context
        $context = $rag->search_content($message);
        
        // Get AI response
        $ai_response = $gemini->chat($message, $session_id, $context);
        
        // Add safety warnings if any
        if (!empty($safety_check['safety_issues'])) {
            $ai_response['safety_warning_html'] = $safety->get_safety_warning_html($safety_check['safety_issues']);
        }
        
        // Handle handoff request
        if ($safety_check['handoff_requested']) {
            $ticket_id = $safety->create_handoff_ticket($session_id, 'Khách yêu cầu hỗ trợ trực tiếp');
            $ai_response['handoff_ticket_id'] = $ticket_id;
            $ai_response['handoff_message'] = 'Tôi đã tạo yêu cầu hỗ trợ. Kỹ thuật viên sẽ liên hệ với bạn trong thời gian sớm nhất!';
        }
        
        // Log event
        $this->log_event('chat_message', array(
            'session_id' => $session_id,
            'message_length' => strlen($message),
            'has_safety_issues' => !empty($safety_check['safety_issues']),
            'handoff_requested' => $safety_check['handoff_requested']
        ));
        
        return rest_ensure_response(array(
            'success' => true,
            'ai_response' => $ai_response,
            'safety_check' => $safety_check,
            'session_id' => $session_id
        ));
    }
    
    public function handle_booking($request) {
        $name = $request->get_param('name');
        $phone = $request->get_param('phone');
        $address = $request->get_param('address');
        $content = $request->get_param('content');
        $device = $request->get_param('device');
        $model = $request->get_param('model');
        $time_window = $request->get_param('time_window');
        $session_id = $request->get_param('session_id');
        $attachments = $request->get_param('attachments');
        
        // Validate required fields
        if (empty($name) || empty($phone)) {
            return new \WP_Error('missing_fields', 'Tên và số điện thoại là bắt buộc', array('status' => 400));
        }
        
        // Validate phone number (Vietnamese format)
        if (!preg_match('/^(\+84|84|0)[0-9]{9,10}$/', $phone)) {
            return new \WP_Error('invalid_phone', 'Số điện thoại không hợp lệ', array('status' => 400));
        }
        
        // Check for duplicate booking
        $duplicate_check = $this->check_duplicate_booking($phone, $content, $session_id);
        if ($duplicate_check['is_duplicate']) {
            return rest_ensure_response(array(
                'success' => false,
                'error' => 'duplicate_booking',
                'message' => 'Bạn đã đặt lịch tương tự trong 30 phút qua',
                'existing_booking' => $duplicate_check['existing_booking']
            ));
        }
        
        // Create booking
        $booking_controller = new \WP_Gemini_Chatbot\Booking\Booking_Controller();
        $booking_id = $booking_controller->create_booking(array(
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'content' => $content,
            'device' => $device,
            'model' => $model,
            'time_window' => $time_window,
            'session_id' => $session_id,
            'attachments' => $attachments,
            'source' => 'chat'
        ));
        
        if ($booking_id) {
            // Log event
            $this->log_event('booking_created', array(
                'session_id' => $session_id,
                'booking_id' => $booking_id,
                'source' => 'chat'
            ));
            
            return rest_ensure_response(array(
                'success' => true,
                'booking_id' => $booking_id,
                'message' => 'Đặt lịch thành công! Chúng tôi sẽ liên hệ với bạn sớm nhất.'
            ));
        } else {
            return new \WP_Error('booking_failed', 'Không thể tạo đặt lịch', array('status' => 500));
        }
    }
    
    public function get_contacts($request) {
        $contacts = array(
            'phone' => get_option('wpgc_phone', ''),
            'zalo' => get_option('wpgc_zalo', ''),
            'messenger' => get_option('wpgc_messenger', '')
        );
        
        // Filter out empty values
        $contacts = array_filter($contacts);
        
        return rest_ensure_response($contacts);
    }
    
    public function handle_upload($request) {
        $session_id = $request->get_param('session_id');
        
        // Check if file was uploaded
        if (empty($_FILES['file'])) {
            return new \WP_Error('no_file', 'Không có file nào được tải lên', array('status' => 400));
        }
        
        $file = $_FILES['file'];
        
        // Validate file
        $validation_result = $this->validate_uploaded_file($file);
        if (!$validation_result['valid']) {
            return new \WP_Error('invalid_file', $validation_result['message'], array('status' => 400));
        }
        
        // Upload to WordPress media library
        $upload_result = wp_handle_upload($file, array('test_form' => false));
        
        if (isset($upload_result['error'])) {
            return new \WP_Error('upload_failed', 'Không thể tải file lên: ' . $upload_result['error'], array('status' => 500));
        }
        
        // Create media attachment
        $attachment_id = wp_insert_attachment(array(
            'post_title' => sanitize_file_name($file['name']),
            'post_content' => '',
            'post_status' => 'inherit',
            'post_mime_type' => $upload_result['type']
        ), $upload_result['file']);
        
        if (is_wp_error($attachment_id)) {
            return new \WP_Error('attachment_failed', 'Không thể tạo attachment', array('status' => 500));
        }
        
        // Generate attachment data
        $attachment_data = wp_get_attachment_image_src($attachment_id, 'thumbnail');
        
        // Log event
        $this->log_event('file_uploaded', array(
            'session_id' => $session_id,
            'file_name' => $file['name'],
            'file_size' => $file['size'],
            'file_type' => $file['type'],
            'attachment_id' => $attachment_id
        ));
        
        return rest_ensure_response(array(
            'success' => true,
            'media_id' => $attachment_id,
            'url' => $upload_result['url'],
            'type' => $upload_result['type'],
            'thumbnail' => $attachment_data ? $attachment_data[0] : ''
        ));
    }
    
    public function handle_event($request) {
        $event_name = $request->get_param('event_name');
        $payload = $request->get_param('payload');
        
        // Log event
        $this->log_event($event_name, $payload);
        
        return rest_ensure_response(array(
            'success' => true,
            'message' => 'Event logged successfully'
        ));
    }
    
    public function get_health($request) {
        $health_data = array(
            'ai_status' => $this->check_ai_status(),
            'reindex_queue' => $this->get_reindex_queue_status(),
            'telegram_queue' => $this->get_telegram_queue_status(),
            'errors_24h' => $this->get_error_count_24h(),
            'last_reindex' => $this->get_last_reindex_time(),
            'database_tables' => $this->check_database_tables(),
            'plugin_version' => WPGEMINI_VERSION,
            'php_version' => PHP_VERSION,
            'wordpress_version' => get_bloginfo('version')
        );
        
        return rest_ensure_response($health_data);
    }
    
    protected function check_duplicate_booking($phone, $content, $session_id) {
        global $wpdb;
        
        // Check for similar bookings in the last 30 minutes
        $thirty_minutes_ago = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        
        $existing_booking = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}wpgc_appointments 
             WHERE phone = %s 
             AND session_id = %s 
             AND created_at > %s
             ORDER BY created_at DESC 
             LIMIT 1",
            $phone,
            $session_id,
            $thirty_minutes_ago
        ));
        
        if ($existing_booking) {
            // Check if content is similar (simple similarity check)
            $similarity = $this->calculate_content_similarity($content, $existing_booking->content);
            if ($similarity > 0.7) { // 70% similarity threshold
                return array(
                    'is_duplicate' => true,
                    'existing_booking' => $existing_booking
                );
            }
        }
        
        return array('is_duplicate' => false);
    }
    
    private function calculate_content_similarity($content1, $content2) {
        if (empty($content1) || empty($content2)) {
            return 0;
        }
        
        // Simple similarity using similar_text
        similar_text(strtolower($content1), strtolower($content2), $percent);
        return $percent / 100;
    }
    
    private function validate_uploaded_file($file) {
        // Check file size (max 20MB)
        $max_size = 20 * 1024 * 1024;
        if ($file['size'] > $max_size) {
            return array('valid' => false, 'message' => 'File quá lớn. Tối đa 20MB.');
        }
        
        // Check file type
        $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'video/mp4', 'video/mov');
        if (!in_array($file['type'], $allowed_types)) {
            return array('valid' => false, 'message' => 'Định dạng file không được hỗ trợ.');
        }
        
        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mime_type, $allowed_types)) {
            return array('valid' => false, 'message' => 'MIME type không hợp lệ.');
        }
        
        return array('valid' => true);
    }
    
    private function log_event($event_type, $event_data) {
        global $wpdb;
        
        $wpdb->insert(
            $wpdb->prefix . 'wpgc_events_log',
            array(
                'event_type' => $event_type,
                'event_data' => json_encode($event_data),
                'session_id' => isset($event_data['session_id']) ? $event_data['session_id'] : null,
                'user_id' => get_current_user_id(),
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%d', '%s')
        );
    }
    
    private function get_client_ip() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
    
    private function check_ai_status() {
        // Simple AI status check
        try {
            $gemini = new \WP_Gemini_Chatbot\AI\Gemini_Client();
            return array('status' => 'healthy', 'message' => 'AI service is operational');
        } catch (\Exception $e) {
            return array('status' => 'error', 'message' => $e->getMessage());
        }
    }
    
    private function get_reindex_queue_status() {
        // Get reindex queue status
        $queue_count = wp_count_posts('wpgc_reindex_queue');
        return array(
            'pending' => $queue_count->pending ?? 0,
            'processing' => $queue_count->processing ?? 0,
            'completed' => $queue_count->publish ?? 0
        );
    }
    
    private function get_telegram_queue_status() {
        // Get Telegram queue status
        $queue_count = wp_count_posts('wpgc_telegram_queue');
        return array(
            'pending' => $queue_count->pending ?? 0,
            'sent' => $queue_count->publish ?? 0,
            'failed' => $queue_count->failed ?? 0
        );
    }
    
    private function get_error_count_24h() {
        global $wpdb;
        
        $twenty_four_hours_ago = date('Y-m-d H:i:s', strtotime('-24 hours'));
        
        $error_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}wpgc_events_log 
             WHERE event_type LIKE %s 
             AND created_at > %s",
            '%error%',
            $twenty_four_hours_ago
        ));
        
        return intval($error_count);
    }
    
    private function get_last_reindex_time() {
        global $wpdb;
        
        $last_reindex = $wpdb->get_var(
            "SELECT created_at FROM {$wpdb->prefix}wpgc_events_log 
             WHERE event_type = 'reindex_completed' 
             ORDER BY created_at DESC 
             LIMIT 1"
        );
        
        return $last_reindex ?: 'Never';
    }
    
    private function check_database_tables() {
        global $wpdb;
        
        $required_tables = array(
            $wpdb->prefix . 'wpgc_chat_sessions',
            $wpdb->prefix . 'wpgc_events_log',
            $wpdb->prefix . 'wpgc_appointments',
            $wpdb->prefix . 'wpgc_rag_chunks',
            $wpdb->prefix . 'wpgc_safety_logs',
            $wpdb->prefix . 'wpgc_handoff_tickets'
        );
        
        $table_status = array();
        foreach ($required_tables as $table) {
            $table_status[$table] = $wpdb->get_var("SHOW TABLES LIKE '$table'") ? 'exists' : 'missing';
        }
        
        return $table_status;
    }
}
