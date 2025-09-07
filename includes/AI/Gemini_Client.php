<?php
namespace WP_Gemini_Chatbot\AI;

/**
 * Gemini AI Client
 */
class Gemini_Client {
    
    private $api_key;
    private $model = 'gemini-1.5-flash';
    private $base_url = 'https://generativelanguage.googleapis.com/v1beta/models/';
    
    public function __construct() {
        $this->api_key = get_option('wpgc_gemini_api_key', '');
    }
    
    /**
     * Send chat message to Gemini
     */
    public function chat($message, $session_id, $context = array()) {
        if (empty($this->api_key)) {
            return $this->get_fallback_response($message);
        }
        
        try {
            $response = $this->make_api_request($message, $context);
            return $this->parse_response($response);
        } catch (\Exception $e) {
            error_log('Gemini API Error: ' . $e->getMessage());
            return $this->get_fallback_response($message);
        }
    }
    
    /**
     * Make API request to Gemini
     */
    private function make_api_request($message, $context) {
        $url = $this->base_url . $this->model . ':generateContent?key=' . $this->api_key;
        
        $data = array(
            'contents' => array(
                array(
                    'parts' => array(
                        array(
                            'text' => $this->build_prompt($message, $context)
                        )
                    )
                )
            ),
            'generationConfig' => array(
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 1024,
                'responseMimeType' => 'application/json'
            )
        );
        
        $args = array(
            'method' => 'POST',
            'headers' => array(
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($data),
            'timeout' => 30
        );
        
        $response = wp_remote_post($url, $args);
        
        if (is_wp_error($response)) {
            throw new \Exception('HTTP Error: ' . $response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON response');
        }
        
        return $data;
    }
    
    /**
     * Build prompt with context and safety rules
     */
    private function build_prompt($message, $context) {
        $prompt = "Bạn là trợ lý AI của công ty Điện Lạnh Đồng Xoài, chuyên về sửa chữa và bảo trì máy lạnh, tủ lạnh, máy giặt.\n\n";
        
        // Add context if available
        if (!empty($context)) {
            $prompt .= "Thông tin tham khảo:\n";
            foreach ($context as $item) {
                $prompt .= "- " . $item['content'] . "\n";
            }
            $prompt .= "\n";
        }
        
        $prompt .= "Quy tắc quan trọng:\n";
        $prompt .= "1. Luôn ưu tiên thông tin từ context được cung cấp\n";
        $prompt .= "2. Nếu không có thông tin, hãy nói 'Tôi không có thông tin về vấn đề này'\n";
        $prompt .= "3. Khi phát hiện vấn đề an toàn (mùi khét, chập điện, rò rỉ gas), hãy cảnh báo an toàn\n";
        $prompt .= "4. Trả lời ngắn gọn, rõ ràng bằng tiếng Việt\n";
        $prompt .= "5. Luôn trả lời dưới dạng JSON với format cố định\n\n";
        
        $prompt .= "Câu hỏi của khách hàng: " . $message . "\n\n";
        $prompt .= "Hãy trả lời theo format JSON sau:\n";
        $prompt .= '{
            "answer": "câu trả lời chính",
            "action": "none|propose_booking|show_contacts",
            "booking": {
                "name": "",
                "phone": "",
                "address": "",
                "device": "",
                "model": "",
                "symptom": "",
                "time_window": ""
            },
            "safety_warning": null,
            "quick_replies": ["Đặt lịch ngay", "Bảng giá", "Liên hệ"]
        }';
        
        return $prompt;
    }
    
    /**
     * Parse Gemini response
     */
    private function parse_response($response) {
        if (!isset($response['candidates'][0]['content']['parts'][0]['text'])) {
            return $this->get_fallback_response();
        }
        
        $text = $response['candidates'][0]['content']['parts'][0]['text'];
        
        // Try to extract JSON from response
        $json_start = strpos($text, '{');
        $json_end = strrpos($text, '}');
        
        if ($json_start !== false && $json_end !== false) {
            $json_text = substr($text, $json_start, $json_end - $json_start + 1);
            $parsed = json_decode($json_text, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                return $this->validate_response($parsed);
            }
        }
        
        // Fallback to text parsing
        return $this->parse_text_response($text);
    }
    
    /**
     * Validate parsed response
     */
    private function validate_response($data) {
        $default = array(
            'answer' => '',
            'action' => 'none',
            'booking' => array(
                'name' => '',
                'phone' => '',
                'address' => '',
                'device' => '',
                'model' => '',
                'symptom' => '',
                'time_window' => ''
            ),
            'safety_warning' => null,
            'quick_replies' => array('Đặt lịch ngay', 'Bảng giá', 'Liên hệ')
        );
        
        return array_merge($default, $data);
    }
    
    /**
     * Parse text response when JSON fails
     */
    private function parse_text_response($text) {
        $action = 'none';
        $booking = array();
        
        // Simple intent detection
        if (stripos($text, 'đặt lịch') !== false || stripos($text, 'hẹn') !== false) {
            $action = 'propose_booking';
        }
        
        if (stripos($text, 'liên hệ') !== false || stripos($text, 'số điện thoại') !== false) {
            $action = 'show_contacts';
        }
        
        return array(
            'answer' => $text,
            'action' => $action,
            'booking' => $booking,
            'safety_warning' => null,
            'quick_replies' => array('Đặt lịch ngay', 'Bảng giá', 'Liên hệ')
        );
    }
    
    /**
     * Get fallback response when API fails
     */
    private function get_fallback_response($message = '') {
        return array(
            'answer' => 'Xin lỗi, tôi đang gặp sự cố kỹ thuật. Vui lòng liên hệ trực tiếp qua hotline hoặc để lại thông tin để chúng tôi gọi lại.',
            'action' => 'show_contacts',
            'booking' => array(),
            'safety_warning' => null,
            'quick_replies' => array('Đặt lịch ngay', 'Liên hệ', 'Gọi lại cho tôi')
        );
    }
    
    /**
     * Check if API key is configured
     */
    public function is_configured() {
        return !empty($this->api_key);
    }
    
    /**
     * Test API connection
     */
    public function test_connection() {
        try {
            $response = $this->chat('Xin chào', 'test_session');
            return array(
                'success' => true,
                'message' => 'Kết nối thành công!'
            );
        } catch (\Exception $e) {
            return array(
                'success' => false,
                'message' => 'Lỗi kết nối: ' . $e->getMessage()
            );
        }
    }
    
    /**
     * Create embedding for text
     */
    public function create_embedding($text) {
        if (empty($this->api_key)) {
            return false;
        }
        
        try {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/embedding-001:embedContent?key=' . $this->api_key;
            
            $data = array(
                'model' => 'models/embedding-001',
                'content' => array(
                    'parts' => array(
                        array(
                            'text' => $text
                        )
                    )
                )
            );
            
            $args = array(
                'method' => 'POST',
                'headers' => array(
                    'Content-Type' => 'application/json'
                ),
                'body' => json_encode($data),
                'timeout' => 30
            );
            
            $response = wp_remote_post($url, $args);
            
            if (is_wp_error($response)) {
                throw new \Exception('HTTP Error: ' . $response->get_error_message());
            }
            
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON response');
            }
            
            if (isset($data['embedding']['values'])) {
                return $data['embedding']['values'];
            }
            
            throw new \Exception('No embedding values in response');
            
        } catch (\Exception $e) {
            error_log('Gemini Embedding Error: ' . $e->getMessage());
            return false;
        }
    }
}
