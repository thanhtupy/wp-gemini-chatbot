<?php
namespace WP_Gemini_Chatbot\RAG;

/**
 * RAG Controller - Quản lý hệ thống Retrieval-Augmented Generation
 */
class RAG_Controller {
    
    private $chunk_size;
    private $chunk_overlap;
    private $top_k;
    private $embedding_model;
    
    public function __construct() {
        $this->chunk_size = get_option('wpgc_chunk_size', 1000);
        $this->chunk_overlap = get_option('wpgc_chunk_overlap', 150);
        $this->top_k = get_option('wpgc_top_k', 6);
        $this->embedding_model = get_option('wpgc_embedding_model', 'text-embedding-004');
        
        $this->init_rag_system();
    }
    
    /**
     * Khởi tạo hệ thống RAG
     */
    public function init_rag_system() {
        // Hook vào các sự kiện WordPress
        add_action('save_post', array($this, 'on_post_save'), 10, 3);
        add_action('wp_trash_post', array($this, 'on_post_trash'));
        add_action('set_object_terms', array($this, 'on_terms_change'), 10, 4);
        add_action('updated_post_meta', array($this, 'on_meta_change'), 10, 4);
        
        // Cron job để reindex
        add_action('wpgc_cron_reindex', array($this, 'cron_reindex'));
        
        // Hook để xử lý reindex queue
        add_action('wp_ajax_wpgc_process_reindex_queue', array($this, 'process_reindex_queue'));
    }
    
    /**
     * Index nội dung từ post/page
     */
    public function index_content($post_id) {
        global $wpdb;
        
        $post = get_post($post_id);
        if (!$post || !$this->should_index_post($post)) {
            return false;
        }
        
        // Kiểm tra content hash
        $content_hash = $this->get_content_hash($post);
        if ($this->is_content_indexed($post_id, $content_hash)) {
            return true; // Đã index, không cần làm gì
        }
        
        // Xóa chunks cũ
        $this->remove_post_chunks($post_id);
        
        // Tạo chunks mới
        $chunks = $this->create_content_chunks($post);
        
        // Lưu từng chunk
        foreach ($chunks as $chunk_index => $chunk) {
            $this->save_chunk($post_id, $chunk, $chunk_index, $content_hash);
        }
        
        // Log sự kiện
        $this->log_indexing_event($post_id, count($chunks), $content_hash);
        
        return true;
    }
    
    /**
     * Kiểm tra xem post có nên được index không
     */
    private function should_index_post($post) {
        // Kiểm tra post type
        $index_posts = get_option('wpgc_index_posts', true);
        $index_pages = get_option('wpgc_index_pages', true);
        $index_custom_posts = get_option('wpgc_index_custom_posts', true);
        
        if ($post->post_type === 'post' && !$index_posts) return false;
        if ($post->post_type === 'page' && !$index_pages) return false;
        if ($post->post_type !== 'post' && $post->post_type !== 'page' && !$index_custom_posts) return false;
        
        // Kiểm tra trạng thái
        if ($post->post_status !== 'publish') return false;
        
        // Kiểm tra robots meta
        $robots = get_post_meta($post->ID, '_yoast_wpseo_robots_noindex', true);
        if ($robots === '1') return false;
        
        // Kiểm tra nội dung tối thiểu
        if (strlen($post->post_content) < 100) return false;
        
        return true;
    }
    
    /**
     * Tạo content hash để kiểm tra thay đổi
     */
    private function get_content_hash($post) {
        $content_parts = array(
            $post->post_title,
            $post->post_content,
            $post->post_excerpt,
            $this->get_post_taxonomies($post->ID),
            $this->get_post_metadata($post->ID)
        );
        
        return md5(serialize($content_parts));
    }
    
    /**
     * Lấy taxonomies của post
     */
    private function get_post_taxonomies($post_id) {
        $taxonomies = get_object_taxonomies(get_post_type($post_id));
        $terms = array();
        
        foreach ($taxonomies as $taxonomy) {
            $post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'names'));
            if (!is_wp_error($post_terms)) {
                $terms[$taxonomy] = $post_terms;
            }
        }
        
        return $terms;
    }
    
    /**
     * Lấy metadata quan trọng của post
     */
    private function get_post_metadata($post_id) {
        $important_meta = array(
            'wpgc_business_hours',
            'wpgc_address',
            'wpgc_phone',
            'wpgc_email',
            'wpgc_services',
            'wpgc_prices'
        );
        
        $metadata = array();
        foreach ($important_meta as $meta_key) {
            $value = get_post_meta($post_id, $meta_key, true);
            if ($value) {
                $metadata[$meta_key] = $value;
            }
        }
        
        return $metadata;
    }
    
    /**
     * Kiểm tra xem content đã được index chưa
     */
    private function is_content_indexed($post_id, $content_hash) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        $existing_hash = $wpdb->get_var($wpdb->prepare(
            "SELECT content_hash FROM $table_name WHERE post_id = %d LIMIT 1",
            $post_id
        ));
        
        return $existing_hash === $content_hash;
    }
    
    /**
     * Tạo content chunks từ post
     */
    private function create_content_chunks($post) {
        $chunks = array();
        
        // Làm sạch nội dung
        $clean_content = $this->clean_content($post->post_content);
        
        // Tách thành chunks
        $words = explode(' ', $clean_content);
        $current_chunk = '';
        $chunk_index = 0;
        
        foreach ($words as $word) {
            $current_chunk .= $word . ' ';
            
            if (strlen($current_chunk) >= $this->chunk_size) {
                $chunks[] = array(
                    'content' => trim($current_chunk),
                    'type' => 'content',
                    'priority' => $this->calculate_chunk_priority($current_chunk)
                );
                
                // Tạo overlap
                $overlap_words = explode(' ', $current_chunk);
                $overlap_count = min(count($overlap_words), $this->chunk_overlap / 10); // Ước tính
                $current_chunk = implode(' ', array_slice($overlap_words, -$overlap_count)) . ' ';
                
                $chunk_index++;
            }
        }
        
        // Thêm chunk cuối cùng
        if (trim($current_chunk)) {
            $chunks[] = array(
                'content' => trim($current_chunk),
                'type' => 'content',
                'priority' => $this->calculate_chunk_priority($current_chunk)
            );
        }
        
        // Thêm title và excerpt riêng biệt
        if ($post->post_title) {
            $chunks[] = array(
                'content' => $post->post_title,
                'type' => 'title',
                'priority' => 10 // Ưu tiên cao nhất
            );
        }
        
        if ($post->post_excerpt) {
            $chunks[] = array(
                'content' => $post->post_excerpt,
                'type' => 'excerpt',
                'priority' => 8
            );
        }
        
        return $chunks;
    }
    
    /**
     * Làm sạch nội dung HTML
     */
    private function clean_content($content) {
        // Loại bỏ HTML tags
        $content = wp_strip_all_tags($content);
        
        // Loại bỏ shortcodes
        $content = strip_shortcodes($content);
        
        // Loại bỏ extra whitespace
        $content = preg_replace('/\s+/', ' ', $content);
        
        // Loại bỏ ký tự đặc biệt
        $content = preg_replace('/[^\p{L}\p{N}\s\-\.\,\!\?]/u', '', $content);
        
        return trim($content);
    }
    
    /**
     * Tính priority cho chunk dựa trên nội dung
     */
    private function calculate_chunk_priority($chunk) {
        $priority = 5; // Mặc định
        
        // Tăng priority cho chunks có heading
        if (preg_match('/^(h[1-6]|b|strong)/i', $chunk)) {
            $priority += 3;
        }
        
        // Tăng priority cho chunks có số liệu
        if (preg_match('/\d+%|\d+₫|\d+đ|\d+[kKmM]|giá|phí|chi phí/i', $chunk)) {
            $priority += 2;
        }
        
        // Tăng priority cho chunks có từ khóa quan trọng
        $important_keywords = array('giờ làm việc', 'địa chỉ', 'hotline', 'dịch vụ', 'bảo hành', 'chính sách');
        foreach ($important_keywords as $keyword) {
            if (stripos($chunk, $keyword) !== false) {
                $priority += 2;
                break;
            }
        }
        
        return min($priority, 10); // Tối đa 10
    }
    
    /**
     * Lưu chunk vào database
     */
    private function save_chunk($post_id, $chunk_data, $chunk_index, $content_hash) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        // Tạo embedding cho chunk
        $embedding = $this->generate_embedding($chunk_data['content']);
        
        $wpdb->insert(
            $table_name,
            array(
            'post_id' => $post_id,
                'chunk_index' => $chunk_index,
                'content' => $chunk_data['content'],
                'content_type' => $chunk_data['type'],
                'priority' => $chunk_data['priority'],
                'embedding' => $embedding,
                'content_hash' => $content_hash,
            'created_at' => current_time('mysql')
            ),
            array('%d', '%d', '%s', '%s', '%d', '%s', '%s', '%s')
        );
        
        return $wpdb->insert_id;
    }
    
    /**
     * Tạo embedding cho text sử dụng Gemini API
     */
    private function generate_embedding($text) {
        // Sử dụng Gemini API để tạo embedding
        $gemini = new \WP_Gemini_Chatbot\AI\Gemini_Client();
        
        if (!$gemini->is_configured()) {
            // Fallback: tạo embedding đơn giản
            return $this->create_simple_embedding($text);
        }
        
        try {
            $response = $gemini->create_embedding($text);
            if ($response && isset($response['embedding'])) {
                return json_encode($response['embedding']);
            }
        } catch (\Exception $e) {
            error_log('RAG: Lỗi tạo embedding: ' . $e->getMessage());
        }
        
        // Fallback
        return $this->create_simple_embedding($text);
    }
    
    /**
     * Tạo embedding đơn giản khi không có API
     */
    private function create_simple_embedding($text) {
        // Tạo vector đơn giản dựa trên từ khóa
        $keywords = $this->extract_keywords($text);
        $embedding_vector = array_fill(0, 100, 0); // Vector 100 chiều
        
        foreach ($keywords as $keyword) {
            $hash = crc32($keyword) % 100;
            $embedding_vector[$hash] = 1;
        }
        
        return json_encode($embedding_vector);
    }
    
    /**
     * Trích xuất từ khóa từ text
     */
    private function extract_keywords($text) {
        // Loại bỏ stop words
        $stop_words = array('của', 'và', 'hoặc', 'là', 'có', 'được', 'cho', 'với', 'từ', 'đến', 'trong', 'ngoài', 'trên', 'dưới');
        
        $words = explode(' ', strtolower($text));
        $keywords = array();
        
        foreach ($words as $word) {
            $word = trim($word, '.,!?()[]{}"\':;');
            if (strlen($word) > 2 && !in_array($word, $stop_words)) {
                $keywords[] = $word;
            }
        }
        
        return array_unique($keywords);
    }
    
    /**
     * Tìm kiếm nội dung liên quan
     */
    public function search_content($query, $limit = null) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        if ($limit === null) {
            $limit = $this->top_k;
        }
        
        // Tìm kiếm dựa trên từ khóa trước
        $keyword_results = $this->search_by_keywords($query, $limit);
        
        // Nếu có embedding, tìm kiếm vector similarity
        if ($this->has_embeddings()) {
            $vector_results = $this->search_by_vector_similarity($query, $limit);
            
            // Kết hợp và xếp hạng kết quả
            $combined_results = $this->combine_search_results($keyword_results, $vector_results, $limit);
            return $combined_results;
        }
        
        return $keyword_results;
    }
    
    /**
     * Tìm kiếm dựa trên từ khóa
     */
    private function search_by_keywords($query, $limit) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        $keywords = $this->extract_keywords($query);
        $keyword_conditions = array();
        $query_params = array();
        
        foreach ($keywords as $keyword) {
            $keyword_conditions[] = "content LIKE %s";
            $query_params[] = '%' . $wpdb->esc_like($keyword) . '%';
        }
        
        if (empty($keyword_conditions)) {
            return array();
        }
        
        $sql = "SELECT c.*, p.post_title, p.post_type, p.guid 
                FROM $table_name c
                JOIN {$wpdb->posts} p ON c.post_id = p.ID
                WHERE (" . implode(' OR ', $keyword_conditions) . ")
                AND p.post_status = 'publish'
                ORDER BY c.priority DESC, c.created_at DESC
                LIMIT %d";
        
        $query_params[] = $limit;
        
        $results = $wpdb->get_results($wpdb->prepare($sql, $query_params));
        
        return $this->format_search_results($results);
    }
    
    /**
     * Tìm kiếm dựa trên vector similarity
     */
    private function search_by_vector_similarity($query, $limit) {
        // Tạo embedding cho query
        $query_embedding = $this->generate_embedding($query);
        $query_vector = json_decode($query_embedding, true);
        
        if (!$query_vector) {
            return array();
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        // Lấy tất cả chunks có embedding
        $chunks = $wpdb->get_results(
            "SELECT c.*, p.post_title, p.post_type, p.guid 
             FROM $table_name c
             JOIN {$wpdb->posts} p ON c.post_id = p.ID
             WHERE c.embedding IS NOT NULL AND p.post_status = 'publish'"
        );
        
        // Tính similarity và sắp xếp
        $scored_chunks = array();
        foreach ($chunks as $chunk) {
            $chunk_vector = json_decode($chunk->embedding, true);
            if ($chunk_vector) {
                $similarity = $this->calculate_cosine_similarity($query_vector, $chunk_vector);
                $scored_chunks[] = array(
                    'chunk' => $chunk,
                    'similarity' => $similarity
                );
            }
        }
        
        // Sắp xếp theo similarity
        usort($scored_chunks, function($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });
        
        // Lấy top k
        $top_chunks = array_slice($scored_chunks, 0, $limit);
        
        return $this->format_search_results(array_column($top_chunks, 'chunk'));
    }
    
    /**
     * Tính cosine similarity giữa 2 vectors
     */
    private function calculate_cosine_similarity($vector1, $vector2) {
        if (count($vector1) !== count($vector2)) {
            return 0;
        }
        
        $dot_product = 0;
        $norm1 = 0;
        $norm2 = 0;
        
        for ($i = 0; $i < count($vector1); $i++) {
            $dot_product += $vector1[$i] * $vector2[$i];
            $norm1 += $vector1[$i] * $vector1[$i];
            $norm2 += $vector2[$i] * $vector2[$i];
        }
        
        $norm1 = sqrt($norm1);
        $norm2 = sqrt($norm2);
        
        if ($norm1 == 0 || $norm2 == 0) {
            return 0;
        }
        
        return $dot_product / ($norm1 * $norm2);
    }
    
    /**
     * Kết hợp kết quả tìm kiếm
     */
    private function combine_search_results($keyword_results, $vector_results, $limit) {
        $combined = array();
        $seen_chunks = array();
        
        // Thêm keyword results trước (ưu tiên cao hơn)
        foreach ($keyword_results as $result) {
            $chunk_id = $result['chunk_id'];
            if (!isset($seen_chunks[$chunk_id])) {
                $combined[] = $result;
                $seen_chunks[$chunk_id] = true;
            }
        }
        
        // Thêm vector results nếu còn chỗ
        foreach ($vector_results as $result) {
            $chunk_id = $result['chunk_id'];
            if (!isset($seen_chunks[$chunk_id]) && count($combined) < $limit) {
                $combined[] = $result;
                $seen_chunks[$chunk_id] = true;
            }
        }
        
        return array_slice($combined, 0, $limit);
    }
    
    /**
     * Format kết quả tìm kiếm
     */
    private function format_search_results($results) {
        $formatted = array();
        
        foreach ($results as $result) {
            $formatted[] = array(
                'chunk_id' => $result->id,
                'post_id' => $result->post_id,
                'content' => $result->content,
                'content_type' => $result->content_type,
                'priority' => $result->priority,
                'post_title' => $result->post_title,
                'post_type' => $result->post_type,
                'url' => $result->guid,
                'score' => isset($result->similarity) ? round($result->similarity * 100, 2) : 100,
                'source' => $result->post_title ? $result->post_title : 'Unknown'
            );
        }
        
        return $formatted;
    }
    
    /**
     * Kiểm tra xem có embeddings không
     */
    private function has_embeddings() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE embedding IS NOT NULL");
        return $count > 0;
    }
    
    /**
     * Xóa chunks của post
     */
    private function remove_post_chunks($post_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        $wpdb->delete($table_name, array('post_id' => $post_id), array('%d'));
    }
    
    /**
     * Hook khi post được lưu
     */
    public function on_post_save($post_id, $post, $update) {
        // Debounce reindex để tránh spam
        wp_clear_scheduled_hook('wpgc_cron_reindex', array($post_id));
        wp_schedule_single_event(time() + 60, 'wpgc_cron_reindex', array($post_id));
    }
    
    /**
     * Hook khi post bị xóa
     */
    public function on_post_trash($post_id) {
        $this->remove_post_chunks($post_id);
    }
    
    /**
     * Hook khi terms thay đổi
     */
    public function on_terms_change($post_id, $terms, $tt_ids, $taxonomy) {
        // Reindex post khi taxonomy thay đổi
        wp_clear_scheduled_hook('wpgc_cron_reindex', array($post_id));
        wp_schedule_single_event(time() + 120, 'wpgc_cron_reindex', array($post_id));
    }
    
    /**
     * Hook khi meta thay đổi
     */
    public function on_meta_change($meta_id, $post_id, $meta_key, $meta_value) {
        // Chỉ reindex khi meta quan trọng thay đổi
        $important_meta = array('wpgc_business_hours', 'wpgc_address', 'wpgc_phone');
        if (in_array($meta_key, $important_meta)) {
            wp_clear_scheduled_hook('wpgc_cron_reindex', array($post_id));
            wp_schedule_single_event(time() + 180, 'wpgc_cron_reindex', array($post_id));
        }
    }
    
    /**
     * Cron job để reindex
     */
    public function cron_reindex($post_id = null) {
        if ($post_id) {
            $this->index_content($post_id);
        } else {
            $this->reindex_all_content();
        }
    }
    
    /**
     * Reindex toàn bộ nội dung
     */
    public function reindex_all_content() {
        global $wpdb;
        
        // Lấy danh sách posts cần index
        $posts = $wpdb->get_results(
            "SELECT ID FROM {$wpdb->posts} 
             WHERE post_status = 'publish' 
             AND post_type IN ('post', 'page')
             ORDER BY ID DESC"
        );
        
        $total = count($posts);
        $processed = 0;
        
        foreach ($posts as $post) {
            if ($this->index_content($post->ID)) {
                $processed++;
            }
            
            // Giới hạn để tránh timeout
            if ($processed % 10 == 0) {
                set_time_limit(30);
            }
        }
        
        // Log kết quả
        $this->log_reindex_complete($total, $processed);
        
        return array(
            'total' => $total,
            'processed' => $processed,
            'success' => true
        );
    }
    
    /**
     * Lấy thống kê index
     */
    public function get_index_stats() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        $total_chunks = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        $total_posts = $wpdb->get_var("SELECT COUNT(DISTINCT post_id) FROM $table_name");
        $with_embeddings = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE embedding IS NOT NULL");
        
        $last_indexed = $wpdb->get_var("SELECT MAX(created_at) FROM $table_name");
        
        return array(
            'total_chunks' => intval($total_chunks),
            'total_posts' => intval($total_posts),
            'with_embeddings' => intval($with_embeddings),
            'last_indexed' => $last_indexed,
            'chunk_size' => $this->chunk_size,
            'chunk_overlap' => $this->chunk_overlap,
            'top_k' => $this->top_k
        );
    }
    
    /**
     * Dọn dẹp chunks orphaned
     */
    public function cleanup_orphaned_chunks() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wpgc_rag_chunks';
        
        $deleted = $wpdb->query(
            "DELETE c FROM $table_name c
             LEFT JOIN {$wpdb->posts} p ON c.post_id = p.ID
             WHERE p.ID IS NULL"
        );
        
        return intval($deleted);
    }
    
    /**
     * Log sự kiện indexing
     */
    private function log_indexing_event($post_id, $chunks_count, $content_hash) {
        // Log vào events table
        do_action('wpgc_log_event', 'rag_indexed', array(
            'post_id' => $post_id,
            'chunks_count' => $chunks_count,
            'content_hash' => $content_hash,
            'timestamp' => current_time('mysql')
        ));
    }
    
    /**
     * Log hoàn thành reindex
     */
    private function log_reindex_complete($total, $processed) {
        do_action('wpgc_log_event', 'rag_reindex_complete', array(
            'total_posts' => $total,
            'processed_posts' => $processed,
            'timestamp' => current_time('mysql')
        ));
    }
}
