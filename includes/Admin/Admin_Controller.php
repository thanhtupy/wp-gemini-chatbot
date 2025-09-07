<?php
namespace WP_Gemini_Chatbot\Admin;

/**
 * Admin Controller - Quản lý giao diện admin
 */
class Admin_Controller {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_wpgc_save_settings', array($this, 'save_settings'));
        
        // Force HTTPS for admin URLs
        add_filter('admin_url', array($this, 'force_https_admin_url'), 10, 3);
    }
    
    /**
     * Thêm menu admin
     */
    public function add_admin_menu() {
        // Menu chính
        add_menu_page(
            'WP Gemini Chatbot',
            '🤖 AI Chatbot',
            'manage_options',
            'wp-gemini-chatbot',
            array($this, 'render_dashboard_page'),
            'dashicons-format-chat',
            30
        );
        
        // Add admin menu pages
        
        add_submenu_page(
            'wp-gemini-chatbot',
            'Cài đặt',
            'Cài đặt',
            'manage_options',
            'wp-gemini-chatbot-settings',
            array($this, 'settings_page')
        );
        
        // Submenu RAG
        add_submenu_page(
            'wp-gemini-chatbot',
            'RAG Management',
            '🔍 RAG Management',
            'manage_options',
            'wp-gemini-chatbot-rag',
            array($this, 'render_rag_page')
        );
        
        // Submenu Safety
        add_submenu_page(
            'wp-gemini-chatbot',
            'Safety & Handoff',
            '🛡️ Safety & Handoff',
            'manage_options',
            'wp-gemini-chatbot-safety',
            array($this, 'render_safety_page')
        );
        
        // Submenu Bookings
        add_submenu_page(
            'wp-gemini-chatbot',
            'Appointments',
            '📅 Appointments',
            'manage_options',
            'wp-gemini-chatbot-bookings',
            array($this, 'render_bookings_page')
        );
        
        // Submenu File Upload
        add_submenu_page(
            'wp-gemini-chatbot',
            'File Upload',
            '📁 File Upload',
            'manage_options',
            'wp-gemini-chatbot-files',
            array($this, 'render_files_page')
        );
        
        // Submenu Analytics
        add_submenu_page(
            'wp-gemini-chatbot',
            'Analytics',
            '📈 Analytics',
            'manage_options',
            'wp-gemini-chatbot-analytics',
            array($this, 'render_analytics_page')
        );
        
        // Submenu Telegram
        add_submenu_page(
            'wp-gemini-chatbot',
            'Telegram',
            '🔔 Telegram',
            'manage_options',
            'wp-gemini-chatbot-telegram',
            array($this, 'render_telegram_page')
        );
    }
    
    /**
     * Force HTTPS for admin URLs
     */
    public function force_https_admin_url($url, $path, $blog_id) {
        if (is_ssl() || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) {
            $url = str_replace('http:', 'https:', $url);
        }
        return $url;
    }
    
    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'wp-gemini-chatbot') === false) {
            return;
        }
        
        wp_enqueue_script('jquery');
        wp_enqueue_script('wp-gemini-chatbot-admin', 
            WPGEMINI_PLUGIN_URL . 'assets/js/admin.js', 
            array('jquery'), 
            WPGEMINI_VERSION, 
            true
        );
        
        wp_localize_script('wp-gemini-chatbot-admin', 'wpgc_admin', array(
            'ajax_url' => admin_url('admin-ajax.php', 'https'),
            'nonce' => wp_create_nonce('wpgc_admin_nonce'),
            'plugin_url' => WPGEMINI_PLUGIN_URL
        ));
        
        wp_enqueue_style('wp-gemini-chatbot-admin', 
            WPGEMINI_PLUGIN_URL . 'assets/css/admin.css', 
            array(), 
            WPGEMINI_VERSION
        );
    }
    
    /**
     * Render Dashboard page
     */
    public function render_dashboard_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-dashboard.php';
    }
    

    
    /**
     * Render settings page
     */
    public function settings_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-settings.php';
    }
    
    /**
     * Render RAG page
     */
    public function render_rag_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-rag.php';
    }
    
    /**
     * Render Safety page
     */
    public function render_safety_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-safety.php';
    }
    
    /**
     * Render Bookings page
     */
    public function render_bookings_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-bookings.php';
    }
    
    /**
     * Render Files page
     */
    public function render_files_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-files.php';
    }
    
    /**
     * Render Analytics page
     */
    public function render_analytics_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-analytics.php';
    }
    
    /**
     * Render Telegram page
     */
    public function render_telegram_page() {
        include WPGEMINI_PLUGIN_PATH . 'templates/admin-telegram.php';
    }
    
    /**
     * Save settings
     */
    public function save_settings() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wpgc_settings_nonce')) {
            wp_send_json_error('Nonce verification failed');
            return;
        }
        
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Không có quyền truy cập');
            return;
        }
        
        // Check if form_data exists
        if (!isset($_POST['form_data'])) {
            wp_send_json_error('No form data received');
            return;
        }
        
        try {
            parse_str($_POST['form_data'], $form_data);
            
            // Save contact information
            if (isset($form_data['wpgc_phone'])) {
                update_option('wpgc_phone', sanitize_text_field($form_data['wpgc_phone']));
            }
            if (isset($form_data['wpgc_zalo'])) {
                update_option('wpgc_zalo', esc_url_raw($form_data['wpgc_zalo']));
            }
            if (isset($form_data['wpgc_messenger'])) {
                update_option('wpgc_messenger', esc_url_raw($form_data['wpgc_messenger']));
            }
            
            // Save AI settings
            if (isset($form_data['wpgc_gemini_api_key'])) {
                update_option('wpgc_gemini_api_key', sanitize_text_field($form_data['wpgc_gemini_api_key']));
            }
            if (isset($form_data['wpgc_ai_model'])) {
                update_option('wpgc_ai_model', sanitize_text_field($form_data['wpgc_ai_model']));
            }
            if (isset($form_data['wpgc_ai_temperature'])) {
                update_option('wpgc_ai_temperature', floatval($form_data['wpgc_ai_temperature']));
            }
            if (isset($form_data['wpgc_max_tokens'])) {
                update_option('wpgc_max_tokens', intval($form_data['wpgc_max_tokens']));
            }
            
            // Save RAG settings
            if (isset($form_data['wpgc_index_posts'])) {
                update_option('wpgc_index_posts', '1');
            } else {
                delete_option('wpgc_index_posts');
            }
            if (isset($form_data['wpgc_index_pages'])) {
                update_option('wpgc_index_pages', '1');
            } else {
                delete_option('wpgc_index_pages');
            }
            if (isset($form_data['wpgc_index_custom_posts'])) {
                update_option('wpgc_index_custom_posts', '1');
            } else {
                delete_option('wpgc_index_custom_posts');
            }
            if (isset($form_data['wpgc_chunk_size'])) {
                update_option('wpgc_chunk_size', intval($form_data['wpgc_chunk_size']));
            }
            if (isset($form_data['wpgc_chunk_overlap'])) {
                update_option('wpgc_chunk_overlap', intval($form_data['wpgc_chunk_overlap']));
            }
            if (isset($form_data['wpgc_top_k'])) {
                update_option('wpgc_top_k', intval($form_data['wpgc_top_k']));
            }
            if (isset($form_data['wpgc_auto_reindex'])) {
                update_option('wpgc_auto_reindex', '1');
            } else {
                delete_option('wpgc_auto_reindex');
            }
            
            // Save Telegram settings
            if (isset($form_data['wpgc_telegram_bot_token'])) {
                update_option('wpgc_telegram_bot_token', sanitize_text_field($form_data['wpgc_telegram_bot_token']));
            }
            if (isset($form_data['wpgc_telegram_chat_id'])) {
                update_option('wpgc_telegram_chat_id', sanitize_text_field($form_data['wpgc_telegram_chat_id']));
            }
            if (isset($form_data['wpgc_telegram_new_booking'])) {
                update_option('wpgc_telegram_new_booking', '1');
            } else {
                delete_option('wpgc_telegram_new_booking');
            }
            if (isset($form_data['wpgc_telegram_handoff'])) {
                update_option('wpgc_telegram_handoff', '1');
            } else {
                delete_option('wpgc_telegram_handoff');
            }
            if (isset($form_data['wpgc_telegram_safety'])) {
                update_option('wpgc_telegram_safety', '1');
            } else {
                delete_option('wpgc_telegram_safety');
            }
            if (isset($form_data['wpgc_telegram_hide_pii'])) {
                update_option('wpgc_telegram_hide_pii', '1');
            } else {
                delete_option('wpgc_telegram_hide_pii');
            }
            
            // Save chat settings
            if (isset($form_data['wpgc_chat_enabled'])) {
                update_option('wpgc_chat_enabled', '1');
            } else {
                delete_option('wpgc_chat_enabled');
            }
            if (isset($form_data['wpgc_chat_position'])) {
                update_option('wpgc_chat_position', sanitize_text_field($form_data['wpgc_chat_position']));
            }
            if (isset($form_data['wpgc_chat_welcome'])) {
                update_option('wpgc_chat_welcome', sanitize_textarea_field($form_data['wpgc_chat_welcome']));
            }
            if (isset($form_data['wpgc_chat_offline'])) {
                update_option('wpgc_chat_offline', sanitize_textarea_field($form_data['wpgc_chat_offline']));
            }
            
            wp_send_json_success('Cài đặt đã được lưu thành công!');
            
        } catch (\Exception $e) {
            wp_send_json_error('Lỗi khi lưu cài đặt: ' . $e->getMessage());
        }
    }
}
