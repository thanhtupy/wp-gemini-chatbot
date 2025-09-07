<?php
namespace WP_Gemini_Chatbot;

/**
 * Main Plugin Class
 */
class Plugin {
    
    public function init() {
        // Initialize components
        $this->init_admin();
        $this->init_frontend();
        $this->init_ajax();
        $this->init_controllers();
    }
    
    private function init_admin() {
        if (is_admin()) {
            add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        }
    }
    
    private function init_frontend() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
        add_action('wp_footer', array($this, 'render_chat_widget'));
    }
    
    private function init_ajax() {
        add_action('wp_ajax_wpgc_chat', array($this, 'handle_chat'));
        add_action('wp_ajax_nopriv_wpgc_chat', array($this, 'handle_chat'));
        add_action('wp_ajax_wpgc_book', array($this, 'handle_booking'));
        add_action('wp_ajax_nopriv_wpgc_book', array($this, 'handle_booking'));
        add_action('wp_ajax_wpgc_create_booking', array($this, 'handle_create_booking'));
        add_action('wp_ajax_nopriv_wpgc_create_booking', array($this, 'handle_create_booking'));
    }
    
    private function init_controllers() {
        // Include required files
        require_once WPGEMINI_PLUGIN_PATH . 'includes/AI/Gemini_Client.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/RAG/RAG_Controller.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/Safety/Safety_Controller.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/Admin/Admin_Controller.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/Booking/Booking_Controller.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/REST_API_Controller.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/AJAX_Handler.php';
        require_once WPGEMINI_PLUGIN_PATH . 'includes/File_Upload_Controller.php';
        
        // Initialize AI and RAG controllers
        new \WP_Gemini_Chatbot\AI\Gemini_Client();
        new \WP_Gemini_Chatbot\RAG\RAG_Controller();
        new \WP_Gemini_Chatbot\Safety\Safety_Controller();
        new \WP_Gemini_Chatbot\Booking\Booking_Controller();
        new \WP_Gemini_Chatbot\REST_API_Controller();
        
        // Initialize Admin Controller
        new \WP_Gemini_Chatbot\Admin\Admin_Controller();
        
        // Initialize AJAX Handler
        new \WP_Gemini_Chatbot\AJAX_Handler();
        
        // Initialize File Upload Controller
        new \WP_Gemini_Chatbot\File_Upload_Controller();
    }
    

    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'wp-gemini-chatbot') !== false) {
            wp_enqueue_style('wpgc-admin', WPGEMINI_PLUGIN_URL . 'assets/css/admin.css', array(), WPGEMINI_VERSION);
            wp_enqueue_script('wpgc-admin', WPGEMINI_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), WPGEMINI_VERSION, true);
            
            wp_localize_script('wpgc-admin', 'wpgc_admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('wpgc_admin_nonce')
            ));
        }
    }
    
    public function enqueue_frontend_scripts() {
        wp_enqueue_style('wpgc-frontend', WPGEMINI_PLUGIN_URL . 'assets/css/frontend.css', array(), WPGEMINI_VERSION);
        wp_enqueue_script('wpgc-frontend', WPGEMINI_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), WPGEMINI_VERSION, true);
        
        wp_localize_script('wpgc-frontend', 'wpgc_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wpgc_nonce')
        ));
    }
    
    public function render_chat_widget() {
        include WPGEMINI_PLUGIN_PATH . 'templates/chat-widget.php';
    }
    
    public function handle_chat() {
        check_ajax_referer('wpgc_nonce', 'nonce');
        
        $message = sanitize_text_field($_POST['message']);
        $session_id = sanitize_text_field($_POST['session_id']);
        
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
        
        $response = array(
            'success' => true,
            'ai_response' => $ai_response,
            'safety_check' => $safety_check,
            'session_id' => $session_id
        );
        
        wp_send_json_success($response);
    }
    
    public function handle_booking() {
        check_ajax_referer('wpgc_nonce', 'nonce');
        
        $name = sanitize_text_field($_POST['name']);
        $phone = sanitize_text_field($_POST['phone']);
        $service = sanitize_text_field($_POST['service']);
        
        // Simple response for now
        $response = array(
            'success' => true,
            'message' => 'Thank you for your booking request, ' . $name . '!',
            'booking_id' => uniqid()
        );
        
        wp_send_json_success($response);
    }
    
    public function handle_create_booking() {
        // Delegate to Booking Controller
        $booking = new \WP_Gemini_Chatbot\Booking\Booking_Controller();
        $booking->handle_create_booking();
    }
}
