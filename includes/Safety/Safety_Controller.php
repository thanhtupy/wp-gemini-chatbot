<?php
namespace WP_Gemini_Chatbot\Safety;

/**
 * Safety Controller for detecting dangerous keywords
 */
class Safety_Controller {
    
    private $dangerous_keywords = array(
        'mùi khét' => array(
            'level' => 'high',
            'warning' => 'CẢNH BÁO AN TOÀN: Phát hiện mùi khét - có thể do chập điện!',
            'steps' => array(
                '1. NGAY LẬP TỨC ngắt điện tổng',
                '2. Rời khỏi khu vực ngay lập tức',
                '3. Gọi ngay hotline khẩn cấp'
            )
        ),
        'chập điện' => array(
            'level' => 'high',
            'warning' => 'CẢNH BÁO AN TOÀN: Chập điện có thể gây cháy nổ!',
            'steps' => array(
                '1. KHÔNG chạm vào thiết bị',
                '2. Ngắt điện tổng ngay lập tức',
                '3. Gọi kỹ thuật viên khẩn cấp'
            )
        ),
        'rò rỉ gas' => array(
            'level' => 'critical',
            'warning' => 'CẢNH BÁO NGUY HIỂM: Rò rỉ gas có thể gây nổ!',
            'steps' => array(
                '1. KHÔNG bật công tắc điện',
                '2. Mở cửa thông gió',
                '3. Rời khỏi nhà ngay lập tức',
                '4. Gọi cứu hỏa: 114'
            )
        ),
        'bỏng nóng' => array(
            'level' => 'medium',
            'warning' => 'CẢNH BÁO: Thiết bị quá nóng có thể gây bỏng!',
            'steps' => array(
                '1. Ngắt điện thiết bị',
                '2. Để nguội tự nhiên',
                '3. KHÔNG dùng nước làm nguội',
                '4. Gọi kỹ thuật viên kiểm tra'
            )
        ),
        'tiếng nổ' => array(
            'level' => 'high',
            'warning' => 'CẢNH BÁO: Tiếng nổ từ thiết bị điện!',
            'steps' => array(
                '1. Ngắt điện tổng ngay lập tức',
                '2. Kiểm tra mùi khét',
                '3. Gọi kỹ thuật viên khẩn cấp'
            )
        ),
        'tia lửa' => array(
            'level' => 'high',
            'warning' => 'CẢNH BÁO: Tia lửa từ thiết bị điện!',
            'steps' => array(
                '1. Ngắt điện ngay lập tức',
                '2. Kiểm tra xung quanh',
                '3. Gọi kỹ thuật viên kiểm tra'
            )
        )
    );
    
    private $handoff_keywords = array(
        'gặp kỹ thuật viên',
        'nói chuyện với người',
        'chuyển sang người thật',
        'gọi lại cho tôi',
        'tư vấn trực tiếp',
        'hỗ trợ kỹ thuật'
    );
    
    public function __construct() {
        // Initialize safety system
        add_action('init', array($this, 'init_safety_system'));
    }
    
    /**
     * Initialize safety system
     */
    public function init_safety_system() {
        // Add safety logging
        add_action('wpgc_safety_incident', array($this, 'log_safety_incident'), 10, 3);
    }
    
    /**
     * Tạo handoff ticket
     */
    public function create_handoff_ticket($session_id, $reason) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_handoff_tickets';
        
        $ticket_id = uniqid('HANDOFF-');
        
        $wpdb->insert(
            $table_name,
            array(
                'ticket_id' => $ticket_id,
                'session_id' => $session_id,
                'reason' => $reason,
                'status' => 'pending',
                'priority' => 'medium',
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        if ($wpdb->insert_id) {
            // Gửi thông báo Telegram
            $this->send_handoff_notification($ticket_id, $session_id, $reason);
            
            // Log sự kiện
            $this->log_safety_incident('handoff_created', array(
                'ticket_id' => $ticket_id,
                'session_id' => $session_id,
                'reason' => $reason
            ));
            
            return $ticket_id;
        }
        
        return false;
    }
    
    /**
     * Gửi thông báo handoff qua Telegram
     */
    public function send_handoff_notification($ticket_id, $session_id, $reason) {
        $bot_token = get_option('wpgc_telegram_bot_token', '');
        $chat_id = get_option('wpgc_telegram_chat_id', '');
        
        if (empty($bot_token) || empty($chat_id)) {
            return false;
        }
        
        $message = "🚨 **HANDOFF REQUEST**\n\n";
        $message .= "**Ticket ID:** `{$ticket_id}`\n";
        $message .= "**Session ID:** `{$session_id}`\n";
        $message .= "**Lý do:** {$reason}\n";
        $message .= "**Thời gian:** " . current_time('d/m/Y H:i:s') . "\n";
        $message .= "**Website:** " . get_site_url() . "\n\n";
        $message .= "Vui lòng xử lý yêu cầu hỗ trợ này!";
        
        $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
        $data = array(
            'chat_id' => $chat_id,
            'text' => $message,
            'parse_mode' => 'Markdown'
        );
        
        $response = wp_remote_post($url, array(
            'body' => $data,
            'timeout' => 10
        ));
        
        return !is_wp_error($response);
    }
    
    /**
     * Log safety incident
     */
    public function log_safety_incident($incident_type, $data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_safety_logs';
        
        $wpdb->insert(
            $table_name,
            array(
                'incident_type' => $incident_type,
                'incident_data' => json_encode($data),
                'session_id' => isset($data['session_id']) ? $data['session_id'] : null,
                'user_id' => get_current_user_id(),
                'ip_address' => $this->get_client_ip(),
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%d', '%s', '%s')
        );
        
        return $wpdb->insert_id;
    }
    
    /**
     * Lấy IP của client
     */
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
        
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    /**
     * Lấy thống kê safety
     */
    public function get_safety_stats($days = 7) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_safety_logs';
        
        $total_incidents = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE created_at > DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days
        ));
        
        $incident_types = $wpdb->get_results($wpdb->prepare(
            "SELECT incident_type, COUNT(*) as count 
             FROM $table_name 
             WHERE created_at > DATE_SUB(NOW(), INTERVAL %d DAY)
             GROUP BY incident_type",
            $days
        ));
        
        $handoff_tickets = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}wpgc_handoff_tickets 
             WHERE created_at > DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days
        ));
        
        return array(
            'total_incidents' => intval($total_incidents),
            'incident_types' => $incident_types,
            'handoff_tickets' => intval($handoff_tickets),
            'period_days' => $days
        );
    }
    
    /**
     * Lấy HTML cảnh báo an toàn
     */
    public function get_safety_warning_html($safety_issues) {
        $html = '<div class="wpgc-safety-warning">';
        $html .= '<div class="wpgc-safety-header">⚠️ CẢNH BÁO AN TOÀN</div>';
        $html .= '<div class="wpgc-safety-content">';
        
        foreach ($safety_issues as $issue) {
            $html .= '<div class="wpgc-safety-issue">';
            $html .= '<strong>' . esc_html($issue['type']) . ':</strong> ';
            $html .= esc_html($issue['description']);
            $html .= '</div>';
        }
        
        $html .= '<div class="wpgc-safety-actions">';
        $html .= '<p><strong>Hành động cần thiết:</strong></p>';
        $html .= '<ol>';
        $html .= '<li>Ngắt điện ngay lập tức</li>';
        $html .= '<li>Rời khỏi khu vực nguy hiểm</li>';
        $html .= '<li>Liên hệ hotline khẩn cấp</li>';
        $html .= '</ol>';
        $html .= '</div>';
        
        $html .= '<div class="wpgc-safety-emergency">';
        $html .= '<strong>Hotline khẩn cấp: </strong>';
        $html .= '<a href="tel:' . esc_attr(get_option('wpgc_phone', '1900-xxxx')) . '">';
        $html .= esc_html(get_option('wpgc_phone', '1900-xxxx'));
        $html .= '</a>';
        $html .= '</div>';
        
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Kiểm tra từ khóa nguy hiểm
     */
    public function check_dangerous_keywords($message) {
        $dangerous_patterns = array(
            'mùi khét' => array(
                'type' => 'Cháy điện',
                'description' => 'Phát hiện mùi khét - có thể do cháy điện',
                'severity' => 'high'
            ),
            'chập điện' => array(
                'type' => 'Chập điện',
                'description' => 'Phát hiện chập điện - nguy hiểm cao',
                'severity' => 'critical'
            ),
            'rò rỉ gas' => array(
                'type' => 'Rò rỉ gas',
                'description' => 'Phát hiện rò rỉ gas - nguy hiểm chết người',
                'severity' => 'critical'
            ),
            'bỏng nóng' => array(
                'type' => 'Bỏng nhiệt',
                'description' => 'Phát hiện bỏng nóng - cần sơ cứu ngay',
                'severity' => 'high'
            ),
            'điện giật' => array(
                'type' => 'Điện giật',
                'description' => 'Phát hiện điện giật - nguy hiểm chết người',
                'severity' => 'critical'
            ),
            'cháy nổ' => array(
                'type' => 'Cháy nổ',
                'description' => 'Phát hiện cháy nổ - nguy hiểm cao',
                'severity' => 'critical'
            )
        );
        
        $found_issues = array();
        
        foreach ($dangerous_patterns as $keyword => $issue) {
            if (stripos($message, $keyword) !== false) {
                $found_issues[] = $issue;
            }
        }
        
        return $found_issues;
    }
    
    /**
     * Kiểm tra từ khóa yêu cầu handoff
     */
    public function check_handoff_keywords($message) {
        $handoff_patterns = array(
            'gặp kỹ thuật viên',
            'nói chuyện với người thật',
            'chuyển người thật',
            'gọi lại cho tôi',
            'liên hệ trực tiếp',
            'tư vấn trực tiếp',
            'hỗ trợ trực tiếp'
        );
        
        foreach ($handoff_patterns as $pattern) {
            if (stripos($message, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Xử lý tin nhắn và kiểm tra an toàn
     */
    public function process_message($message, $session_id) {
        $result = array(
            'safety_issues' => array(),
            'handoff_requested' => false,
            'requires_attention' => false
        );
        
        // Kiểm tra từ khóa nguy hiểm
        $dangerous_issues = $this->check_dangerous_keywords($message);
        if (!empty($dangerous_issues)) {
            $result['safety_issues'] = $dangerous_issues;
            $result['requires_attention'] = true;
            
            // Log incident
            $this->log_safety_incident('dangerous_keywords_detected', array(
                'session_id' => $session_id,
                'message' => $message,
                'issues' => $dangerous_issues
            ));
        }
        
        // Kiểm tra yêu cầu handoff
        if ($this->check_handoff_keywords($message)) {
            $result['handoff_requested'] = true;
            $result['requires_attention'] = true;
            
            // Log incident
            $this->log_safety_incident('handoff_requested', array(
                'session_id' => $session_id,
                'message' => $message
            ));
        }
        
        return $result;
    }
    
    /**
     * Lấy danh sách handoff tickets
     */
    public function get_handoff_tickets($status = null, $limit = 50) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_handoff_tickets';
        
        $where_clause = '';
        $query_params = array();
        
        if ($status) {
            $where_clause = 'WHERE status = %s';
            $query_params[] = $status;
        }
        
        $sql = "SELECT * FROM $table_name $where_clause ORDER BY created_at DESC LIMIT %d";
        $query_params[] = $limit;
        
        $tickets = $wpdb->get_results($wpdb->prepare($sql, $query_params));
        
        return $tickets;
    }
    
    /**
     * Cập nhật trạng thái handoff ticket
     */
    public function update_handoff_ticket($ticket_id, $status, $notes = '') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_handoff_tickets';
        
        $result = $wpdb->update(
            $table_name,
            array(
                'status' => $status,
                'notes' => $notes,
                'updated_at' => current_time('mysql')
            ),
            array('ticket_id' => $ticket_id),
            array('%s', '%s', '%s'),
            array('%s')
        );
        
        if ($result !== false) {
            // Log update
            $this->log_safety_incident('handoff_ticket_updated', array(
                'ticket_id' => $ticket_id,
                'new_status' => $status,
                'notes' => $notes
            ));
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Lấy emergency phone number
     */
    public function get_emergency_phone() {
        return get_option('wpgc_phone', '1900-xxxx');
    }
    
    /**
     * Gửi emergency notification
     */
    public function send_emergency_notification($incident_data) {
        $bot_token = get_option('wpgc_telegram_bot_token', '');
        $chat_id = get_option('wpgc_telegram_chat_id', '');
        
        if (empty($bot_token) || empty($chat_id)) {
            return false;
        }
        
        $message = "🚨 **EMERGENCY ALERT** 🚨\n\n";
        $message .= "**Loại sự cố:** " . $incident_data['type'] . "\n";
        $message .= "**Mô tả:** " . $incident_data['description'] . "\n";
        $message .= "**Mức độ:** " . $incident_data['severity'] . "\n";
        $message .= "**Thời gian:** " . current_time('d/m/Y H:i:s') . "\n";
        $message .= "**Website:** " . get_site_url() . "\n\n";
        $message .= "⚠️ **CẦN XỬ LÝ NGAY LẬP TỨC!**";
        
        $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
        $data = array(
            'chat_id' => $chat_id,
            'text' => $message,
            'parse_mode' => 'Markdown'
        );
        
        $response = wp_remote_post($url, array(
            'body' => $data,
            'timeout' => 10
        ));
        
        return !is_wp_error($response);
    }
    
    /**
     * Check message for safety issues
     */
    public function check_message($message, $session_id) {
        $message = strtolower(trim($message));
        $result = array(
            'safe' => true,
            'warning' => null,
            'handoff' => false,
            'emergency' => false
        );
        
        // Check for dangerous keywords
        foreach ($this->dangerous_keywords as $keyword => $config) {
            if (strpos($message, $keyword) !== false) {
                $result['safe'] = false;
                $result['warning'] = $config['warning'];
                $result['emergency'] = ($config['level'] === 'critical');
                
                // Log safety incident
                $this->log_safety_incident('dangerous_keyword', array(
                    'keyword' => $keyword,
                    'level' => $config['level'],
                    'message' => $message,
                    'session_id' => $session_id
                ));
                
                // Send emergency notification for critical issues
                if ($config['level'] === 'critical') {
                    $this->send_emergency_notification(array(
                        'type' => 'Dangerous Keyword Detected',
                        'description' => "Keyword: {$keyword} - Message: {$message}",
                        'severity' => 'CRITICAL'
                    ));
                }
                
                break;
            }
        }
        
        // Check for handoff keywords
        foreach ($this->handoff_keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                $result['handoff'] = true;
                
                // Create handoff ticket
                $this->create_handoff_ticket($session_id, "User requested handoff: {$keyword}");
                
                // Log handoff request
                $this->log_safety_incident('handoff_requested', array(
                    'keyword' => $keyword,
                    'message' => $message,
                    'session_id' => $session_id
                ));
                
                break;
            }
        }
        
        return $result;
    }
}
