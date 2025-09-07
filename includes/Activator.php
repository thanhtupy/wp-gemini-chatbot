<?php
namespace WP_Gemini_Chatbot;

/**
 * Plugin Activation Handler
 */
class Activator {
    
    public static function activate() {
        // Create database tables
        self::create_tables();
        
        // Set default options
        self::set_default_options();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    private static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Chat sessions table
        $sql_sessions = "CREATE TABLE {$wpdb->prefix}wpgc_chat_sessions (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            session_id varchar(255) NOT NULL,
            user_id bigint(20) DEFAULT NULL,
            user_message text,
            ai_response text,
            status varchar(50) DEFAULT 'active',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY session_id (session_id)
        ) $charset_collate;";
        
        // Events log table
        $sql_events = "CREATE TABLE {$wpdb->prefix}wpgc_events_log (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            event_type varchar(100) NOT NULL,
            event_data longtext,
            session_id varchar(255) DEFAULT NULL,
            user_id bigint(20) DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Appointments table
        $sql_appointments = "CREATE TABLE {$wpdb->prefix}wpgc_appointments (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            phone varchar(50) NOT NULL,
            content text,
            address text,
            device varchar(255),
            model varchar(255),
            symptom text,
            time_window varchar(255),
            appointment_date date DEFAULT NULL,
            appointment_time time DEFAULT NULL,
            status varchar(50) DEFAULT 'pending',
            session_id varchar(255),
            source varchar(50) DEFAULT 'chat',
            attachments longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // RAG chunks table
        $sql_rag_chunks = "CREATE TABLE {$wpdb->prefix}wpgc_rag_chunks (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20) NOT NULL,
            chunk_index int(11) NOT NULL DEFAULT 0,
            content longtext NOT NULL,
            content_type varchar(50) DEFAULT 'content',
            priority int(11) DEFAULT 5,
            embedding longtext,
            content_hash varchar(32) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY content_hash (content_hash),
            KEY chunk_index (chunk_index)
        ) $charset_collate;";
        
        // Safety logs table
        $sql_safety_logs = "CREATE TABLE {$wpdb->prefix}wpgc_safety_logs (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            type varchar(50) NOT NULL,
            session_id varchar(255),
            message text,
            score decimal(3,2) DEFAULT 0.00,
            category varchar(50),
            matched_keywords text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY type (type),
            KEY session_id (session_id)
        ) $charset_collate;";
        
        // Handoff tickets table
        $sql_handoff_tickets = "CREATE TABLE {$wpdb->prefix}wpgc_handoff_tickets (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            session_id varchar(255) NOT NULL,
            reason text,
            status varchar(50) DEFAULT 'pending',
            priority varchar(50) DEFAULT 'normal',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Media files table
        $sql_media_files = "CREATE TABLE {$wpdb->prefix}wpgc_media_files (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            filename varchar(255) NOT NULL,
            file_path text NOT NULL,
            file_type varchar(100),
            file_size bigint(20),
            mime_type varchar(100),
            status varchar(50) DEFAULT 'active',
            session_id varchar(255),
            user_id bigint(20),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY filename (filename),
            KEY file_type (file_type),
            KEY status (status)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_sessions);
        dbDelta($sql_events);
        dbDelta($sql_appointments);
        dbDelta($sql_rag_chunks);
        dbDelta($sql_safety_logs);
        dbDelta($sql_handoff_tickets);
        dbDelta($sql_media_files);
    }
    
    private static function set_default_options() {
        add_option('wpgc_gemini_api_key', '');
        add_option('wpgc_telegram_bot_token', '');
        add_option('wpgc_telegram_chat_id', '');
        add_option('wpgc_chat_enabled', '1');
        add_option('wpgc_booking_enabled', '1');
    }
}
