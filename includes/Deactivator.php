<?php
namespace WP_Gemini_Chatbot;

/**
 * Plugin Deactivation Handler
 */
class Deactivator {
    
    public static function deactivate() {
        // Clear scheduled events
        wp_clear_scheduled_hook('wpgc_cron_cleanup');
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}
