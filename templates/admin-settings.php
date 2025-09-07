<div class="wrap">
    <h1>WP Gemini Chatbot Settings</h1>
    
    <!-- Status Overview Dashboard -->
    <div class="wpgc-status-overview">
        <div class="wpgc-status-card">
            <h3>🔑 API Status</h3>
            <div id="wpgc-api-status">Đang kiểm tra...</div>
        </div>
        <div class="wpgc-status-card">
            <h3>🤖 AI Model</h3>
            <div id="wpgc-model-status">Đang kiểm tra...</div>
        </div>
        <div class="wpgc-status-card">
            <h3>📡 Telegram</h3>
            <div id="wpgc-telegram-status">Đang kiểm tra...</div>
        </div>
        <div class="wpgc-status-card">
            <h3>🔍 RAG Index</h3>
            <div id="wpgc-rag-status">Đang kiểm tra...</div>
        </div>
    </div>
    
    <form id="wpgc-settings-form" method="post">
        <?php wp_nonce_field('wpgc_settings_nonce', 'wpgc_nonce'); ?>
        <input type="hidden" id="wpgc_nonce" name="wpgc_nonce" value="<?php echo wp_create_nonce('wpgc_settings_nonce'); ?>" />
        
        <!-- General Settings -->
        <div class="wpgc-settings-section">
            <h2>📞 Thông tin liên hệ</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_phone">Số điện thoại</label>
                    </th>
                    <td>
                        <input type="tel" id="wpgc_phone" name="wpgc_phone" 
                               value="<?php echo esc_attr(get_option('wpgc_phone', '')); ?>" 
                               class="regular-text" pattern="[0-9+\-\s()]+" />
                        <p class="description">Số điện thoại chính để khách hàng liên hệ</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_zalo">Link Zalo</label>
                    </th>
                    <td>
                        <input type="url" id="wpgc_zalo" name="wpgc_zalo" 
                               value="<?php echo esc_attr(get_option('wpgc_zalo', '')); ?>" 
                               class="regular-text" placeholder="https://zalo.me/..." />
                        <p class="description">Link Zalo của công ty (nếu có)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_messenger">Link Messenger</label>
                    </th>
                    <td>
                        <input type="url" id="wpgc_messenger" name="wpgc_messenger" 
                               value="<?php echo esc_attr(get_option('wpgc_messenger', '')); ?>" 
                               class="regular-text" placeholder="https://m.me/..." />
                        <p class="description">Link Facebook Messenger (nếu có)</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- AI Settings -->
        <div class="wpgc-settings-section">
            <h2>🤖 Cài đặt AI</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_gemini_api_key">Gemini API Key</label>
                    </th>
                    <td>
                        <div class="wpgc-input-group">
                            <input type="password" id="wpgc_gemini_api_key" name="wpgc_gemini_api_key" 
                                   value="<?php echo esc_attr(get_option('wpgc_gemini_api_key', '')); ?>" 
                                   class="regular-text" />
                            <button type="button" id="wpgc-toggle-api-key" class="button button-secondary">
                                <span class="dashicons dashicons-visibility"></span>
                            </button>
                            <button type="button" id="wpgc-test-api" class="button button-secondary">
                                <span class="dashicons dashicons-testimonial"></span> Test API
                            </button>
                        </div>
                        <p class="description">API key từ Google AI Studio (Gemini)</p>
                        <div id="wpgc-api-test-result"></div>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_ai_model">Model AI</label>
                    </th>
                    <td>
                        <select id="wpgc_ai_model" name="wpgc_ai_model">
                            <option value="gemini-1.5-flash" <?php selected(get_option('wpgc_ai_model', 'gemini-1.5-flash'), 'gemini-1.5-flash'); ?>>Gemini 1.5 Flash (Nhanh, tiết kiệm)</option>
                            <option value="gemini-1.5-pro" <?php selected(get_option('wpgc_ai_model', 'gemini-1.5-flash'), 'gemini-1.5-pro'); ?>>Gemini 1.5 Pro (Chính xác, mạnh mẽ)</option>
                            <option value="gemini-2.0-flash" <?php selected(get_option('wpgc_ai_model', 'gemini-1.5-flash'), 'gemini-2.0-flash'); ?>>Gemini 2.0 Flash (Mới nhất)</option>
                        </select>
                        <p class="description">Chọn model AI để sử dụng</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_ai_temperature">Nhiệt độ (Temperature)</label>
                    </th>
                    <td>
                        <div class="wpgc-slider-container">
                            <input type="range" id="wpgc_ai_temperature" name="wpgc_ai_temperature" 
                                   min="0" max="2" step="0.1" 
                                   value="<?php echo esc_attr(get_option('wpgc_ai_temperature', '0.7')); ?>" />
                            <span id="wpgc_temperature_value">0.7</span>
                            <div class="wpgc-slider-labels">
                                <span>Chính xác</span>
                                <span>Cân bằng</span>
                                <span>Sáng tạo</span>
                            </div>
                        </div>
                        <p class="description">Điều chỉnh độ sáng tạo của AI (0 = tập trung, 2 = sáng tạo)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_max_tokens">Giới hạn token</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_max_tokens" name="wpgc_max_tokens" 
                               min="100" max="8192" step="100" 
                               value="<?php echo esc_attr(get_option('wpgc_max_tokens', '2048')); ?>" 
                               class="small-text" />
                        <p class="description">Số token tối đa cho mỗi phản hồi</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- RAG Settings -->
        <div class="wpgc-settings-section">
            <h2>🔍 Cài đặt RAG (Retrieval)</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label>Loại nội dung được index</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_index_posts" value="1" 
                                       <?php checked(get_option('wpgc_index_posts', '1'), '1'); ?> />
                                Posts
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_index_pages" value="1" 
                                       <?php checked(get_option('wpgc_index_pages', '1'), '1'); ?> />
                                Pages
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_index_custom_posts" value="1" 
                                       <?php checked(get_option('wpgc_index_custom_posts', '0'), '1'); ?> />
                                Custom Post Types
                            </label>
                        </fieldset>
                        <p class="description">Chọn loại nội dung để tạo chỉ mục tìm kiếm</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_chunk_size">Kích thước chunk</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_chunk_size" name="wpgc_chunk_size" 
                               min="500" max="2000" step="100" 
                               value="<?php echo esc_attr(get_option('wpgc_chunk_size', '1000')); ?>" 
                               class="small-text" />
                        <p class="description">Số ký tự mỗi đoạn nội dung (500-2000)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_chunk_overlap">Độ chồng chunk</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_chunk_overlap" name="wpgc_chunk_overlap" 
                               min="50" max="300" step="50" 
                               value="<?php echo esc_attr(get_option('wpgc_chunk_overlap', '150')); ?>" 
                               class="small-text" />
                        <p class="description">Số ký tự chồng giữa các đoạn (50-300)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_top_k">Số kết quả tìm kiếm</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_top_k" name="wpgc_top_k" 
                               min="3" max="10" step="1" 
                               value="<?php echo esc_attr(get_option('wpgc_top_k', '6')); ?>" 
                               class="small-text" />
                        <p class="description">Số đoạn nội dung trả về khi tìm kiếm (3-10)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_auto_reindex">Tự động reindex</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_auto_reindex" value="1" 
                                       <?php checked(get_option('wpgc_auto_reindex', '1'), '1'); ?> />
                                Bật tự động cập nhật chỉ mục khi có thay đổi nội dung
                            </label>
                        </fieldset>
                        <p class="description">Khi bật, hệ thống sẽ tự động cập nhật chỉ mục khi có bài viết mới hoặc chỉnh sửa</p>
                    </td>
                </tr>
            </table>
            
            <div class="wpgc-reindex-actions">
                <button type="button" id="wpgc-reindex-all" class="button button-secondary">
                    <span class="dashicons dashicons-update"></span> Re-index toàn bộ
                </button>
                <button type="button" id="wpgc-reindex-status" class="button button-secondary">
                    <span class="dashicons dashicons-info"></span> Trạng thái reindex
                </button>
                <button type="button" id="wpgc-clear-index" class="button button-danger">
                    <span class="dashicons dashicons-trash"></span> Xóa chỉ mục
                </button>
                <div id="wpgc-reindex-progress" class="wpgc-progress-bar" style="display: none;">
                    <div class="wpgc-progress-fill"></div>
                </div>
            </div>
        </div>
        
        <!-- Telegram Settings -->
        <div class="wpgc-settings-section">
            <h2>📡 Cài đặt Telegram</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_bot_token">Bot Token</label>
                    </th>
                    <td>
                        <div class="wpgc-input-group">
                            <input type="password" id="wpgc_telegram_bot_token" name="wpgc_telegram_bot_token" 
                                   value="<?php echo esc_attr(get_option('wpgc_telegram_bot_token', '')); ?>" 
                                   class="regular-text" />
                            <button type="button" id="wpgc-toggle-telegram-token" class="button button-secondary">
                                <span class="dashicons dashicons-visibility"></span>
                            </button>
                            <button type="button" id="wpgc-test-telegram" class="button button-secondary">
                                <span class="dashicons dashicons-testimonial"></span> Test Bot
                            </button>
                        </div>
                        <p class="description">Token bot Telegram từ @BotFather</p>
                        <div id="wpgc-telegram-test-result"></div>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_chat_id">Chat ID</label>
                    </th>
                    <td>
                        <input type="text" id="wpgc_telegram_chat_id" name="wpgc_telegram_chat_id" 
                               value="<?php echo esc_attr(get_option('wpgc_telegram_chat_id', '')); ?>" 
                               class="regular-text" placeholder="123456789,-987654321" />
                        <p class="description">ID của chat/group để nhận thông báo (có thể có nhiều ID, phân cách bằng dấu phẩy)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_notifications">Loại thông báo</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_new_booking" value="1" 
                                       <?php checked(get_option('wpgc_telegram_new_booking', '1'), '1'); ?> />
                                Đặt lịch mới
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_handoff" value="1" 
                                       <?php checked(get_option('wpgc_telegram_handoff', '1'), '1'); ?> />
                                Yêu cầu handoff
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_safety" value="1" 
                                       <?php checked(get_option('wpgc_telegram_safety', '1'), '1'); ?> />
                                Cảnh báo an toàn
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_hide_pii">Ẩn thông tin cá nhân</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_hide_pii" value="1" 
                                       <?php checked(get_option('wpgc_telegram_hide_pii', '1'), '1'); ?> />
                                Ẩn một phần số điện thoại và địa chỉ trong thông báo
                            </label>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Chat Settings -->
        <div class="wpgc-settings-section">
            <h2>💬 Cài đặt Chat</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_chat_enabled">Bật chat</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_chat_enabled" value="1" 
                                       <?php checked(get_option('wpgc_chat_enabled', '1'), '1'); ?> />
                                Hiển thị widget chat trên website
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_chat_position">Vị trí chat</label>
                    </th>
                    <td>
                        <select id="wpgc_chat_position" name="wpgc_chat_position">
                            <option value="bottom-right" <?php selected(get_option('wpgc_chat_position', 'bottom-right'), 'bottom-right'); ?>>Góc phải dưới</option>
                            <option value="bottom-left" <?php selected(get_option('wpgc_chat_position', 'bottom-right'), 'bottom-left'); ?>>Góc trái dưới</option>
                            <option value="center-right" <?php selected(get_option('wpgc_chat_position', 'bottom-right'), 'center-right'); ?>>Giữa phải</option>
                            <option value="center-left" <?php selected(get_option('wpgc_chat_position', 'bottom-right'), 'center-left'); ?>>Giữa trái</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_chat_welcome">Tin nhắn chào mừng</label>
                    </th>
                    <td>
                        <textarea id="wpgc_chat_welcome" name="wpgc_chat_welcome" rows="3" class="large-text"><?php echo esc_textarea(get_option('wpgc_chat_welcome', 'Xin chào! Tôi có thể giúp gì cho bạn?')); ?></textarea>
                        <p class="description">Tin nhắn hiển thị khi khách mở chat</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_chat_offline">Tin nhắn offline</label>
                    </th>
                    <td>
                        <textarea id="wpgc_chat_offline" name="wpgc_chat_offline" rows="3" class="large-text"><?php echo esc_textarea(get_option('wpgc_chat_offline', 'Xin lỗi, hiện tại chúng tôi đang offline. Vui lòng để lại tin nhắn hoặc liên hệ trực tiếp.')); ?></textarea>
                        <p class="description">Tin nhắn hiển thị khi AI không hoạt động</p>
                    </td>
                </tr>
            </table>
            
            <!-- Chat Preview -->
            <div class="wpgc-chat-preview">
                <h4>👀 Preview Chat Widget</h4>
                <div id="wpgc-chat-preview" class="wpgc-preview-container">
                    <div class="wpgc-preview-chat">
                        <div class="wpgc-preview-header">
                            <span class="wpgc-preview-title">Chat với AI</span>
                            <span class="wpgc-preview-status">🟢 Online</span>
                        </div>
                        <div class="wpgc-preview-messages">
                            <div class="wpgc-preview-message wpgc-preview-ai">
                                <div id="wpgc-preview-welcome">Xin chào! Tôi có thể giúp gì cho bạn?</div>
                            </div>
                        </div>
                        <div class="wpgc-preview-input">
                            <input type="text" placeholder="Nhập tin nhắn..." disabled />
                            <button disabled>Gửi</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Advanced Settings -->
        <div class="wpgc-settings-section">
            <h2>⚙️ Cài đặt nâng cao</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_debug_mode">Debug Mode</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_debug_mode" value="1" 
                                       <?php checked(get_option('wpgc_debug_mode', '0'), '1'); ?> />
                                Bật chế độ debug để ghi log chi tiết
                            </label>
                        </fieldset>
                        <p class="description">Chỉ bật khi cần debug, có thể ảnh hưởng hiệu suất</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_log_retention">Thời gian lưu log</label>
                    </th>
                    <td>
                        <select id="wpgc_log_retention" name="wpgc_log_retention">
                            <option value="7" <?php selected(get_option('wpgc_log_retention', '30'), '7'); ?>>7 ngày</option>
                            <option value="30" <?php selected(get_option('wpgc_log_retention', '30'), '30'); ?>>30 ngày</option>
                            <option value="90" <?php selected(get_option('wpgc_log_retention', '30'), '90'); ?>>90 ngày</option>
                            <option value="365" <?php selected(get_option('wpgc_log_retention', '30'), '365'); ?>>1 năm</option>
                        </select>
                        <p class="description">Thời gian lưu trữ log và dữ liệu chat</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Submit Buttons -->
        <div class="wpgc-submit-section">
            <input type="submit" name="submit" id="submit" class="button button-primary" value="💾 Lưu cài đặt">
            <button type="button" id="wpgc-reset-settings" class="button button-secondary">
                🔄 Reset về mặc định
            </button>
            <button type="button" id="wpgc-export-settings" class="button button-secondary">
                📤 Xuất cài đặt
            </button>
            <button type="button" id="wpgc-import-settings" class="button button-secondary">
                📥 Nhập cài đặt
            </button>
        </div>
        
        <!-- Hidden file input for import -->
        <input type="file" id="wpgc-import-file" accept=".json" style="display: none;" />
    </form>
</div>

<style>
.wpgc-status-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.wpgc-status-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
}

.wpgc-status-card h3 {
    margin: 0 0 10px 0;
    color: #0073aa;
}

.wpgc-settings-section {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.wpgc-settings-section h2 {
    margin-top: 0;
    color: #0073aa;
    border-bottom: 2px solid #0073aa;
    padding-bottom: 10px;
}

.wpgc-input-group {
    display: flex;
    gap: 10px;
    align-items: center;
}

.wpgc-slider-container {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.wpgc-slider-labels {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #666;
}

.wpgc-reindex-actions {
    margin-top: 20px;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 4px;
}

.wpgc-reindex-actions .button {
    margin-right: 10px;
}

.wpgc-progress-bar {
    width: 100%;
    height: 20px;
    background: #f0f0f0;
    border-radius: 10px;
    margin-top: 15px;
    overflow: hidden;
}

.wpgc-progress-fill {
    height: 100%;
    background: #0073aa;
    width: 0%;
    transition: width 0.3s ease;
}

.wpgc-chat-preview {
    margin-top: 20px;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 4px;
}

.wpgc-preview-container {
    max-width: 300px;
    margin: 0 auto;
}

.wpgc-preview-chat {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.wpgc-preview-header {
    background: #0073aa;
    color: #fff;
    padding: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.wpgc-preview-messages {
    padding: 10px;
    min-height: 100px;
}

.wpgc-preview-message {
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 15px;
    max-width: 80%;
}

.wpgc-preview-ai {
    background: #f0f0f0;
    margin-right: auto;
}

.wpgc-preview-input {
    display: flex;
    padding: 10px;
    border-top: 1px solid #eee;
}

.wpgc-preview-input input {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 20px;
    padding: 8px 15px;
    margin-right: 10px;
}

.wpgc-preview-input button {
    background: #0073aa;
    color: #fff;
    border: none;
    border-radius: 20px;
    padding: 8px 15px;
    cursor: pointer;
}

.wpgc-submit-section {
    text-align: center;
    margin: 30px 0;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
}

.wpgc-submit-section .button {
    margin: 0 10px;
}

#wpgc_temperature_value {
    font-weight: bold;
    color: #0073aa;
    margin-left: 10px;
}

.form-table th {
    width: 200px;
}

.button-danger {
    background: #dc3232 !important;
    border-color: #dc3232 !important;
    color: #fff !important;
}

.button-danger:hover {
    background: #c92626 !important;
    border-color: #c92626 !important;
}

.wpgc-test-result {
    margin-top: 10px;
    padding: 10px;
    border-radius: 4px;
    font-weight: bold;
}

.wpgc-test-result.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.wpgc-test-result.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.wpgc-test-result.info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Initialize status overview
    loadStatusOverview();
    
    // Temperature slider
    $('#wpgc_ai_temperature').on('input', function() {
        $('#wpgc_temperature_value').text($(this).val());
    });
    
    // Toggle password visibility
    $('#wpgc-toggle-api-key').on('click', function() {
        var input = $('#wpgc_gemini_api_key');
        var icon = $(this).find('.dashicons');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('dashicons-visibility').addClass('dashicons-hidden');
        } else {
            input.attr('type', 'password');
            icon.removeClass('dashicons-hidden').addClass('dashicons-visibility');
        }
    });
    
    $('#wpgc-toggle-telegram-token').on('click', function() {
        var input = $('#wpgc_telegram_bot_token');
        var icon = $(this).find('.dashicons');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('dashicons-visibility').addClass('dashicons-hidden');
        } else {
            input.attr('type', 'password');
            icon.removeClass('dashicons-hidden').addClass('dashicons-visibility');
        }
    });
    
    // Test API
    $('#wpgc-test-api').on('click', function() {
        testAPI();
    });
    
    // Test Telegram
    $('#wpgc-test-telegram').on('click', function() {
        testTelegram();
    });
    
    // Reindex all
    $('#wpgc-reindex-all').on('click', function() {
        if (confirm('Bạn có chắc muốn re-index toàn bộ nội dung? Quá trình này có thể mất vài phút.')) {
            startReindex();
        }
    });
            startReindex();
        }
    });
    
    // Reindex status
    $('#wpgc-reindex-status').on('click', function() {
        checkReindexStatus();
    });
    
    // Clear index
    $('#wpgc-clear-index').on('click', function() {
        if (confirm('⚠️ CẢNH BÁO: Bạn có chắc muốn xóa toàn bộ chỉ mục? Hành động này không thể hoàn tác!')) {
            clearIndex();
        }
    });
    
    // Reset settings
    $('#wpgc-reset-settings').on('click', function() {
        if (confirm('Bạn có chắc muốn reset tất cả cài đặt về mặc định?')) {
            resetSettings();
        }
    });
    
    // Export settings
    $('#wpgc-export-settings').on('click', function() {
        exportSettings();
    });
    
    // Import settings
    $('#wpgc-import-settings').on('click', function() {
        $('#wpgc-import-file').click();
    });
    
    $('#wpgc-import-file').on('change', function() {
        importSettings(this.files[0]);
    });
    
    // Chat preview update
    $('#wpgc_chat_welcome').on('input', function() {
        $('#wpgc-preview-welcome').text($(this).val() || 'Xin chào! Tôi có thể giúp gì cho bạn?');
    });
    
    function loadStatusOverview() {
        // API Status
        var apiKey = $('#wpgc_gemini_api_key').val();
        if (apiKey) {
            $('#wpgc-api-status').html('✅ API Key đã cấu hình');
        } else {
            $('#wpgc-api-status').html('❌ Chưa cấu hình API Key');
        }
        
        // Model Status
        var model = $('#wpgc_ai_model').val();
        $('#wpgc-model-status').html('🤖 ' + model);
        
        // Telegram Status
        var telegramToken = $('#wpgc_telegram_bot_token').val();
        var telegramChatId = $('#wpgc_telegram_chat_id').val();
        if (telegramToken && telegramChatId) {
            $('#wpgc-telegram-status').html('✅ Bot đã cấu hình');
        } else {
            $('#wpgc-telegram-status').html('❌ Chưa cấu hình bot');
        }
        
        // RAG Status
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_rag_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    $('#wpgc-rag-status').html('🔍 ' + stats.total_chunks + ' chunks');
                } else {
                    $('#wpgc-rag-status').html('❌ Lỗi tải thống kê');
                }
            }
        });
    }
    
    function testAPI() {
        var btn = $('#wpgc-test-api');
        var originalText = btn.text();
        btn.prop('disabled', true).text('Đang test...');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_api',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#wpgc-api-test-result').html('<div class="wpgc-test-result success">✅ API hoạt động bình thường</div>');
                } else {
                    $('#wpgc-api-test-result').html('<div class="wpgc-test-result error">❌ ' + response.data + '</div>');
                }
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    }
    
    function testTelegram() {
        var btn = $('#wpgc-test-telegram');
        var originalText = btn.text();
        btn.prop('disabled', true).text('Đang gửi...');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_telegram',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#wpgc-telegram-test-result').html('<div class="wpgc-test-result success">✅ Gửi tin thử thành công</div>');
                } else {
                    $('#wpgc-telegram-test-result').html('<div class="wpgc-test-result error">❌ ' + response.data + '</div>');
                }
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    }
    
    function startReindex() {
        var btn = $('#wpgc-reindex-all');
        var originalText = btn.text();
        btn.prop('disabled', true).text('Đang reindex...');
        
        $('#wpgc-reindex-progress').show();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_start_reindex',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Reindex đã được bắt đầu!', 'success');
                    checkReindexStatus();
                } else {
                    showNotice('Có lỗi xảy ra khi bắt đầu reindex.', 'error');
                }
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    }
    
    function checkReindexStatus() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_reindex_status',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var status = response.data;
                    var message = 'Trạng thái: ' + status.status;
                    if (status.progress) {
                        message += ' - Tiến độ: ' + status.progress + '%';
                        $('.wpgc-progress-fill').css('width', status.progress + '%');
                    }
                    showNotice(message, 'info');
                }
            }
        });
    }
    
    function clearIndex() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_clear_index',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Đã xóa toàn bộ chỉ mục!', 'success');
                    loadStatusOverview();
                } else {
                    showNotice('Có lỗi xảy ra khi xóa chỉ mục.', 'error');
                }
            }
        });
    }
    
    function resetSettings() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_reset_settings',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Đã reset cài đặt về mặc định!', 'success');
                    location.reload();
                } else {
                    showNotice('Có lỗi xảy ra khi reset cài đặt.', 'error');
                }
            }
        });
    }
    
    function exportSettings() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_export_settings',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var dataStr = JSON.stringify(response.data, null, 2);
                    var dataBlob = new Blob([dataStr], {type: 'application/json'});
                    var url = URL.createObjectURL(dataBlob);
                    var link = document.createElement('a');
                    link.href = url;
                    link.download = 'wpgc-settings-' + new Date().toISOString().split('T')[0] + '.json';
                    link.click();
                    URL.revokeObjectURL(url);
                    showNotice('Đã xuất cài đặt thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi xuất cài đặt.', 'error');
                }
            }
        });
    }
    
    function importSettings(file) {
        if (!file) return;
        
        var reader = new FileReader();
        reader.onload = function(e) {
            try {
                var settings = JSON.parse(e.target.result);
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'wpgc_import_settings',
                        nonce: wpgc_admin.nonce,
                        settings: JSON.stringify(settings)
                    },
                    success: function(response) {
                        if (response.success) {
                            showNotice('Đã nhập cài đặt thành công!', 'success');
                            location.reload();
                        } else {
                            showNotice('Có lỗi xảy ra khi nhập cài đặt.', 'error');
                        }
                    }
                });
            } catch (error) {
                showNotice('File không hợp lệ!', 'error');
            }
        };
        reader.readAsText(file);
    }
    
    // Handle form submission
    $('#wpgc-settings-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        var submitBtn = $('#submit');
        var originalText = submitBtn.val();
        
        submitBtn.prop('disabled', true).val('Đang lưu...');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_settings',
                nonce: $('#wpgc_nonce').val(),
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('✅ ' + (response.data || 'Cài đặt đã được lưu thành công!'), 'success');
                    loadStatusOverview();
                } else {
                    showNotice('❌ Lỗi: ' + (response.data || 'Không thể lưu cài đặt'), 'error');
                }
            },
            error: function() {
                showNotice('❌ Lỗi kết nối server', 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).val(originalText);
            }
        });
    });
    
    function showNotice(message, type) {
        var noticeClass = 'notice-' + type;
        var notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');
        
        $('.wrap h1').after(notice);
        
        setTimeout(function() {
            notice.fadeOut();
        }, 5000);
    }
});
</script>
