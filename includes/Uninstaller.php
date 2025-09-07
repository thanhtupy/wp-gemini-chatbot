<?php
namespace WP_Gemini_Chatbot;

/**
 * Plugin Uninstall Handler
 */
class Uninstaller {
    
    public static function uninstall() {
        // Only run if uninstalling plugin
        if (!defined('WP_UNINSTALL_PLUGIN')) {
            return;
        }
        
        // Remove database tables
        self::remove_tables();
        
        // Remove options
        self::remove_options();
        
        // Remove files
        self::remove_files();
    }
    
    private static function remove_tables() {
        global $wpdb;
        
        $tables = array(
            $wpdb->prefix . 'wpgc_chat_sessions',
            $wpdb->prefix . 'wpgc_events_log',
            $wpdb->prefix . 'wpgc_appointments'
        );
        
        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS $table");
        }
    }
    
    private static function remove_options() {
        $options = array(
            'wpgc_gemini_api_key',
            'wpgc_telegram_bot_token',
            'wpgc_telegram_chat_id',
            'wpgc_chat_enabled',
            'wpgc_booking_enabled'
        );
        
        foreach ($options as $option) {
            delete_option($option);
        }
    }
    
    private static function remove_files() {
        $upload_dir = wp_upload_dir();
        $plugin_dir = $upload_dir['basedir'] . '/wp-gemini-chatbot';
        
        if (is_dir($plugin_dir)) {
            self::delete_directory($plugin_dir);
        }
    }
    
    private static function delete_directory($dir) {
        if (!is_dir($dir)) {
            return;
        }
        
        $files = array_diff(scandir($dir), array('.', '..'));
        
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            
            if (is_dir($path)) {
                self::delete_directory($path);
            } else {
                unlink($path);
            }
        }
        
        rmdir($dir);
    }
}
