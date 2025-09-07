<?php
/**
 * Plugin Name: WP Gemini Chatbot
 * Plugin URI: https://suamaylanhdongxoai.com
 * Description: AI-powered chatbot with Gemini integration, appointment booking, and analytics
 * Version: 1.0.1
 * Author: Điện Lạnh Đồng Xoài
 * License: GPL v2 or later
 * Text Domain: wp-gemini-chatbot
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WPGEMINI_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WPGEMINI_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('WPGEMINI_VERSION', '1.0.1');

// Include main plugin class
require_once WPGEMINI_PLUGIN_PATH . 'includes/Plugin.php';

// Initialize plugin
function wpgc_init() {
    $plugin = new WP_Gemini_Chatbot\Plugin();
    $plugin->init();
}
add_action('plugins_loaded', 'wpgc_init');

// Activation hook
register_activation_hook(__FILE__, 'wpgc_activate');
function wpgc_activate() {
    require_once WPGEMINI_PLUGIN_PATH . 'includes/Activator.php';
    WP_Gemini_Chatbot\Activator::activate();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'wpgc_deactivate');
function wpgc_deactivate() {
    require_once WPGEMINI_PLUGIN_PATH . 'includes/Deactivator.php';
    WP_Gemini_Chatbot\Deactivator::deactivate();
}

// Uninstall hook - Use static method to avoid closure serialization issues
register_uninstall_hook(__FILE__, array('WP_Gemini_Chatbot\Uninstaller', 'uninstall'));

// Add settings link
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'wpgc_add_settings_link');
function wpgc_add_settings_link($links) {
    $settings_link = '<a href="' . admin_url('admin.php?page=wp-gemini-chatbot-settings') . '">' . __('Settings', 'wp-gemini-chatbot') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
