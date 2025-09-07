<?php
namespace WP_Gemini_Chatbot;

/**
 * File Upload Controller - Quản lý tải file trong chat và bookings
 */
class File_Upload_Controller {
    
    private $allowed_types;
    private $max_file_size;
    private $max_files_per_upload;
    
    public function __construct() {
        $this->allowed_types = array(
            'image/jpeg',
            'image/jpg', 
            'image/png',
            'image/gif',
            'image/webp',
            'video/mp4',
            'video/avi',
            'video/mov',
            'video/wmv'
        );
        
        $this->max_file_size = 20 * 1024 * 1024; // 20MB
        $this->max_files_per_upload = 5;
        
        // Hook vào AJAX
        add_action('wp_ajax_wpgc_upload_file', array($this, 'handle_file_upload'));
        add_action('wp_ajax_nopriv_wpgc_upload_file', array($this, 'handle_file_upload'));
        
        // Hook vào REST API
        add_action('rest_api_init', array($this, 'register_upload_endpoint'));
    }
    
    /**
     * Xử lý tải file qua AJAX
     */
    public function handle_file_upload() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'wpgc_upload_nonce')) {
            wp_die('Security check failed');
        }
        
        // Check if files were uploaded
        if (empty($_FILES['files'])) {
            wp_send_json_error('Không có file nào được tải');
        }
        
        $uploaded_files = array();
        $errors = array();
        
        // Process each file
        foreach ($_FILES['files']['name'] as $key => $name) {
            if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                $file_data = array(
                    'name' => $_FILES['files']['name'][$key],
                    'type' => $_FILES['files']['type'][$key],
                    'tmp_name' => $_FILES['files']['tmp_name'][$key],
                    'error' => $_FILES['files']['error'][$key],
                    'size' => $_FILES['files']['size'][$key]
                );
                
                $result = $this->process_single_file($file_data);
                
                if ($result['success']) {
                    $uploaded_files[] = $result['file'];
                } else {
                    $errors[] = $result['error'];
                }
            } else {
                $errors[] = 'Lỗi tải file: ' . $this->get_upload_error_message($_FILES['files']['error'][$key]);
            }
        }
        
        // Check if we have too many files
        if (count($uploaded_files) > $this->max_files_per_upload) {
            wp_send_json_error('Tối đa ' . $this->max_files_per_upload . ' file mỗi lần tải');
        }
        
        if (empty($uploaded_files)) {
            wp_send_json_error('Không có file nào được tải thành công: ' . implode(', ', $errors));
        }
        
        wp_send_json_success(array(
            'files' => $uploaded_files,
            'errors' => $errors
        ));
    }
    
    /**
     * Xử lý từng file
     */
    public function process_single_file($file_data) {
        // Validate file type
        if (!in_array($file_data['type'], $this->allowed_types)) {
            return array(
                'success' => false,
                'error' => 'Loại file không được hỗ trợ: ' . $file_data['type']
            );
        }
        
        // Validate file size
        if ($file_data['size'] > $this->max_file_size) {
            return array(
                'success' => false,
                'error' => 'File quá lớn: ' . $this->format_file_size($file_data['size'])
            );
        }
        
        // Validate file content
        if (!$this->validate_file_content($file_data['tmp_name'], $file_data['type'])) {
            return array(
                'success' => false,
                'error' => 'File không hợp lệ hoặc bị hỏng'
            );
        }
        
        // Upload to WordPress Media Library
        $upload_result = $this->upload_to_media_library($file_data);
        
        if (is_wp_error($upload_result)) {
            return array(
                'success' => false,
                'error' => $upload_result->get_error_message()
            );
        }
        
        // Get file info
        $file_info = array(
            'id' => $upload_result['id'],
            'url' => $upload_result['url'],
            'filename' => basename($upload_result['file']),
            'type' => $file_data['type'],
            'size' => $file_data['size'],
            'size_formatted' => $this->format_file_size($file_data['size']),
            'thumbnail' => $this->get_thumbnail_url($upload_result['id'], $file_data['type'])
        );
        
        return array(
            'success' => true,
            'file' => $file_info
        );
    }
    
    /**
     * Validate file content
     */
    private function validate_file_content($tmp_name, $mime_type) {
        // Check if file exists and is readable
        if (!file_exists($tmp_name) || !is_readable($tmp_name)) {
            return false;
        }
        
        // Get real MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $real_mime = finfo_file($finfo, $tmp_name);
        finfo_close($finfo);
        
        // Compare with declared MIME type
        if ($real_mime !== $mime_type) {
            return false;
        }
        
        // Additional validation for images
        if (strpos($mime_type, 'image/') === 0) {
            $image_info = getimagesize($tmp_name);
            if ($image_info === false) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Upload file to WordPress Media Library
     */
    private function upload_to_media_library($file_data) {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        
        // Prepare file array for wp_handle_sideload
        $file = array(
            'name' => $file_data['name'],
            'type' => $file_data['type'],
            'tmp_name' => $file_data['tmp_name'],
            'error' => $file_data['error'],
            'size' => $file_data['size']
        );
        
        // Upload file
        $upload = wp_handle_sideload($file, array('test_form' => false));
        
        if (isset($upload['error'])) {
            return new \WP_Error('upload_error', $upload['error']);
        }
        
        // Insert into Media Library
        $attachment_id = wp_insert_attachment(array(
            'post_title' => sanitize_file_name($file_data['name']),
            'post_content' => '',
            'post_status' => 'inherit',
            'post_mime_type' => $file_data['type']
        ), $upload['file']);
        
        if (is_wp_error($attachment_id)) {
            return $attachment_id;
        }
        
        // Generate attachment metadata
        $attachment_data = wp_generate_attachment_metadata($attachment_id, $upload['file']);
        wp_update_attachment_metadata($attachment_id, $attachment_data);
        
        return array(
            'id' => $attachment_id,
            'url' => $upload['url'],
            'file' => $upload['file']
        );
    }
    
    /**
     * Get thumbnail URL for file
     */
    private function get_thumbnail_url($attachment_id, $mime_type) {
        if (strpos($mime_type, 'image/') === 0) {
            $thumbnail = wp_get_attachment_image_src($attachment_id, 'thumbnail');
            return $thumbnail ? $thumbnail[0] : '';
        } else {
            // Return default icon for videos
            return get_site_url() . '/wp-content/plugins/wp-gemini-chatbot/assets/images/video-icon.png';
        }
    }
    
    /**
     * Format file size
     */
    private function format_file_size($bytes) {
        $units = array('B', 'KB', 'MB', 'GB');
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
    
    /**
     * Get upload error message
     */
    public function get_upload_error_message($error_code) {
        $errors = array(
            UPLOAD_ERR_INI_SIZE => 'File vượt quá giới hạn upload của server',
            UPLOAD_ERR_FORM_SIZE => 'File vượt quá giới hạn upload của form',
            UPLOAD_ERR_PARTIAL => 'File chỉ được tải một phần',
            UPLOAD_ERR_NO_FILE => 'Không có file nào được tải',
            UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm',
            UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file',
            UPLOAD_ERR_EXTENSION => 'Upload bị dừng bởi extension'
        );
        
        return isset($errors[$error_code]) ? $errors[$error_code] : 'Lỗi upload không xác định';
    }
    
    /**
     * Register REST API endpoint for file upload
     */
    public function register_upload_endpoint() {
        register_rest_route('wpgc/v1', '/upload', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_rest_upload'),
            'permission_callback' => '__return_true',
            'args' => array(
                'session_id' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                )
            )
        ));
    }
    
    /**
     * Handle REST API file upload
     */
    public function handle_rest_upload($request) {
        // Check if files were uploaded
        if (empty($_FILES['files'])) {
            return new \WP_REST_Response(array(
                'success' => false,
                'message' => 'Không có file nào được tải'
            ), 400);
        }
        
        $uploaded_files = array();
        $errors = array();
        
        // Process each file
        foreach ($_FILES['files']['name'] as $key => $name) {
            if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                $file_data = array(
                    'name' => $_FILES['files']['name'][$key],
                    'type' => $_FILES['files']['type'][$key],
                    'tmp_name' => $_FILES['files']['tmp_name'][$key],
                    'error' => $_FILES['files']['error'][$key],
                    'size' => $_FILES['files']['size'][$key]
                );
                
                $result = $this->process_single_file($file_data);
                
                if ($result['success']) {
                    $uploaded_files[] = $result['file'];
                } else {
                    $errors[] = $result['error'];
                }
            } else {
                $errors[] = 'Lỗi tải file: ' . $this->get_upload_error_message($_FILES['files']['error'][$key]);
            }
        }
        
        // Log upload event
        if (!empty($uploaded_files)) {
            $this->log_upload_event($request->get_param('session_id'), $uploaded_files);
        }
        
        return new \WP_REST_Response(array(
            'success' => !empty($uploaded_files),
            'files' => $uploaded_files,
            'errors' => $errors
        ), !empty($uploaded_files) ? 200 : 400);
    }
    
    /**
     * Log upload event
     */
    private function log_upload_event($session_id, $files) {
        do_action('wpgc_log_event', 'file_uploaded', array(
            'session_id' => $session_id,
            'files' => $files,
            'timestamp' => current_time('mysql')
        ));
    }
    
    /**
     * Get file info by ID
     */
    public function get_file_info($attachment_id) {
        $attachment = get_post($attachment_id);
        
        if (!$attachment || $attachment->post_type !== 'attachment') {
            return false;
        }
        
        $file_url = wp_get_attachment_url($attachment_id);
        $file_path = get_attached_file($attachment_id);
        
        return array(
            'id' => $attachment_id,
            'url' => $file_url,
            'filename' => basename($file_path),
            'type' => $attachment->post_mime_type,
            'size' => filesize($file_path),
            'size_formatted' => $this->format_file_size(filesize($file_path)),
            'thumbnail' => $this->get_thumbnail_url($attachment_id, $attachment->post_mime_type),
            'uploaded_at' => $attachment->post_date
        );
    }
    
    /**
     * Delete file
     */
    public function delete_file($attachment_id) {
        if (!current_user_can('delete_posts')) {
            return false;
        }
        
        return wp_delete_attachment($attachment_id, true);
    }
    
    /**
     * Get upload statistics
     */
    public function get_upload_stats($days = 7) {
        global $wpdb;
        
        $total_uploads = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->posts} 
             WHERE post_type = 'attachment' 
             AND post_date > DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days
        ));
        
        $total_size = $wpdb->get_var($wpdb->prepare(
            "SELECT SUM(meta_value) FROM {$wpdb->postmeta} pm
             JOIN {$wpdb->posts} p ON pm.post_id = p.ID
             WHERE p.post_type = 'attachment' 
             AND pm.meta_key = '_wp_attached_file'
             AND p.post_date > DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days
        ));
        
        $file_types = $wpdb->get_results($wpdb->prepare(
            "SELECT post_mime_type, COUNT(*) as count 
             FROM {$wpdb->posts} 
             WHERE post_type = 'attachment' 
             AND post_date > DATE_SUB(NOW(), INTERVAL %d DAY)
             GROUP BY post_mime_type",
            $days
        ));
        
        return array(
            'total_uploads' => intval($total_uploads),
            'total_size' => intval($total_size),
            'total_size_formatted' => $this->format_file_size($total_size),
            'file_types' => $file_types,
            'period_days' => $days
        );
    }
    
    /**
     * Get allowed file types
     */
    public function get_allowed_types() {
        return $this->allowed_types;
    }
    
    /**
     * Get max file size
     */
    public function get_max_file_size() {
        return $this->max_file_size;
    }
    
    /**
     * Get max files per upload
     */
    public function get_max_files_per_upload() {
        return $this->max_files_per_upload;
    }
}
