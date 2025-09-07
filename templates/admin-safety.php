<div class="wrap">
    <h1>🛡️ Safety & Handoff</h1>
    
    <div class="wpgc-admin-section">
        <h2>Quản lý an toàn và chuyển tiếp</h2>
        <p>Hệ thống an toàn giúp phát hiện và xử lý các tin nhắn không phù hợp, đồng thời chuyển tiếp cho nhân viên khi cần thiết.</p>
        
        <div class="wpgc-stats-grid">
            <div class="wpgc-stat-card">
                <h3>📊 Thống kê an toàn</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Cảnh báo hôm nay:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-warnings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Handoff hôm nay:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-handoffs">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng cảnh báo:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-warnings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng handoff:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-handoffs">Đang tải...</span>
                </div>
            </div>
            
            <div class="wpgc-stat-card">
                <h3>⚡ Hiệu suất xử lý</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Thời gian phát hiện TB:</span>
                    <span class="wpgc-stat-value" id="wpgc-avg-detection-time">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Độ chính xác phát hiện:</span>
                    <span class="wpgc-stat-value" id="wpgc-detection-accuracy">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Thời gian handoff TB:</span>
                    <span class="wpgc-stat-value" id="wpgc-avg-handoff-time">Đang tải...</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>🔍 Từ khóa cảnh báo</h2>
        <p>Quản lý danh sách từ khóa và cụm từ cần cảnh báo.</p>
        
        <div class="wpgc-keywords-section">
            <div class="wpgc-keywords-categories">
                <div class="wpgc-category-tabs">
                    <button class="wpgc-tab-button active" data-category="dangerous">⚠️ Nguy hiểm</button>
                    <button class="wpgc-tab-button" data-category="inappropriate">🚫 Không phù hợp</button>
                    <button class="wpgc-tab-button" data-category="spam">📧 Spam</button>
                    <button class="wpgc-tab-button" data-category="personal">👤 Thông tin cá nhân</button>
                </div>
                
                <div class="wpgc-category-content">
                    <div id="wpgc-category-dangerous" class="wpgc-category-panel active">
                        <h4>Từ khóa nguy hiểm</h4>
                        <textarea id="wpgc-dangerous-keywords" rows="8" class="large-text" placeholder="Mỗi từ khóa một dòng..."><?php echo esc_textarea(get_option('wpgc_dangerous_keywords', 'hack\nvirus\nmalware\nphishing\nscam')); ?></textarea>
                    </div>
                    
                    <div id="wpgc-category-inappropriate" class="wpgc-category-panel">
                        <h4>Từ khóa không phù hợp</h4>
                        <textarea id="wpgc-inappropriate-keywords" rows="8" class="large-text" placeholder="Mỗi từ khóa một dòng..."><?php echo esc_textarea(get_option('wpgc_inappropriate_keywords', 'porn\nsex\nadult')); ?></textarea>
                    </div>
                    
                    <div id="wpgc-category-spam" class="wpgc-category-panel">
                        <h4>Từ khóa spam</h4>
                        <textarea id="wpgc-spam-keywords" rows="8" class="large-text" placeholder="Mỗi từ khóa một dòng..."><?php echo esc_textarea(get_option('wpgc_spam_keywords', 'buy now\nlimited time\nact now\nclick here')); ?></textarea>
                    </div>
                    
                    <div id="wpgc-category-personal" class="wpgc-category-panel">
                        <h4>Từ khóa thông tin cá nhân</h4>
                        <textarea id="wpgc-personal-keywords" rows="8" class="large-text" placeholder="Mỗi từ khóa một dòng..."><?php echo esc_textarea(get_option('wpgc_personal_keywords', 'password\ncredit card\nssn\nsocial security')); ?></textarea>
                    </div>
                </div>
                
                <div class="wpgc-keywords-actions">
                    <button type="button" id="wpgc-save-keywords" class="button button-primary">
                        <span class="dashicons dashicons-saved"></span> Lưu từ khóa
                    </button>
                    <button type="button" id="wpgc-test-keywords" class="button button-secondary">
                        <span class="dashicons dashicons-testimonial"></span> Test từ khóa
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📋 Cài đặt Safety</h2>
        <form id="wpgc-safety-settings-form">
            <?php wp_nonce_field('wpgc_safety_settings_nonce', 'wpgc_safety_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_safety_enabled">Bật hệ thống an toàn</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_safety_enabled" value="1" 
                                       <?php checked(get_option('wpgc_safety_enabled', '1'), '1'); ?> />
                                Kích hoạt kiểm tra an toàn cho tất cả tin nhắn
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_safety_threshold">Ngưỡng cảnh báo</label>
                    </th>
                    <td>
                        <input type="range" id="wpgc_safety_threshold" name="wpgc_safety_threshold" 
                               min="0.1" max="1.0" step="0.1" 
                               value="<?php echo esc_attr(get_option('wpgc_safety_threshold', '0.7')); ?>" />
                        <span id="wpgc_threshold_value">0.7</span>
                        <p class="description">Độ nhạy của hệ thống phát hiện (0.1 = ít nhạy, 1.0 = rất nhạy)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_auto_handoff">Tự động handoff</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_auto_handoff" value="1" 
                                       <?php checked(get_option('wpgc_auto_handoff', '1'), '1'); ?> />
                                Tự động chuyển tiếp cho nhân viên khi phát hiện vấn đề nghiêm trọng
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_handoff_message">Tin nhắn handoff</label>
                    </th>
                    <td>
                        <textarea id="wpgc_handoff_message" name="wpgc_handoff_message" rows="3" class="large-text"><?php echo esc_textarea(get_option('wpgc_handoff_message', 'Tôi sẽ chuyển tiếp cuộc trò chuyện này cho nhân viên hỗ trợ để được hỗ trợ tốt hơn.')); ?></textarea>
                        <p class="description">Tin nhắn hiển thị khi chuyển tiếp cho nhân viên</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_warning_message">Tin nhắn cảnh báo</label>
                    </th>
                    <td>
                        <textarea id="wpgc_warning_message" name="wpgc_warning_message" rows="3" class="large-text"><?php echo esc_textarea(get_option('wpgc_warning_message', 'Xin lỗi, tôi không thể hỗ trợ các yêu cầu không phù hợp. Vui lòng đặt câu hỏi khác.')); ?></textarea>
                        <p class="description">Tin nhắn hiển thị khi phát hiện nội dung không phù hợp</p>
                    </td>
                </tr>
            </table>
            
            <p class="submit">
                <input type="submit" name="submit" id="submit" class="button button-primary" value="Lưu cài đặt Safety">
            </p>
        </form>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📝 Lịch sử cảnh báo</h2>
        <div class="wpgc-history-filters">
            <select id="wpgc-filter-type">
                <option value="">Tất cả loại</option>
                <option value="warning">Cảnh báo</option>
                <option value="handoff">Handoff</option>
            </select>
            <input type="date" id="wpgc-filter-date" placeholder="Chọn ngày">
            <button type="button" id="wpgc-filter-apply" class="button button-secondary">Lọc</button>
            <button type="button" id="wpgc-filter-clear" class="button button-secondary">Xóa lọc</button>
        </div>
        
        <div id="wpgc-safety-history" class="wpgc-history-table">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Loại</th>
                        <th>Session ID</th>
                        <th>Tin nhắn</th>
                        <th>Điểm số</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody id="wpgc-history-tbody">
                    <tr>
                        <td colspan="6">Đang tải...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.wpgc-admin-section {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.wpgc-admin-section h2 {
    margin-top: 0;
    color: #0073aa;
    border-bottom: 2px solid #0073aa;
    padding-bottom: 10px;
}

.wpgc-stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 20px 0;
}

.wpgc-stat-card {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
}

.wpgc-stat-card h3 {
    margin-top: 0;
    color: #0073aa;
}

.wpgc-stat-item {
    display: flex;
    justify-content: space-between;
    margin: 10px 0;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

.wpgc-stat-label {
    font-weight: bold;
    color: #666;
}

.wpgc-stat-value {
    color: #0073aa;
    font-weight: bold;
}

.wpgc-keywords-section {
    margin: 20px 0;
}

.wpgc-category-tabs {
    display: flex;
    border-bottom: 2px solid #0073aa;
    margin-bottom: 20px;
}

.wpgc-tab-button {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-bottom: none;
    padding: 10px 20px;
    cursor: pointer;
    margin-right: 5px;
    border-radius: 5px 5px 0 0;
}

.wpgc-tab-button.active {
    background: #0073aa;
    color: #fff;
    border-color: #0073aa;
}

.wpgc-category-panel {
    display: none;
    padding: 20px;
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 0 0 5px 5px;
}

.wpgc-category-panel.active {
    display: block;
}

.wpgc-category-panel h4 {
    margin-top: 0;
    color: #0073aa;
}

.wpgc-keywords-actions {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}

.wpgc-history-filters {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    align-items: center;
}

.wpgc-history-table {
    margin-top: 20px;
}

#wpgc_threshold_value {
    font-weight: bold;
    color: #0073aa;
    margin-left: 10px;
}

/* Status badges */
.wpgc-status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.wpgc-status-active {
    background: #fff3cd;
    color: #856404;
}

.wpgc-status-resolved {
    background: #d4edda;
    color: #155724;
}

.wpgc-status-escalated {
    background: #f8d7da;
    color: #721c24;
}

/* Modal Styles */
.wpgc-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wpgc-modal {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    max-width: 600px;
    width: 90%;
    max-height: 80vh;
    overflow: hidden;
}

.wpgc-modal-header {
    background: #0073aa;
    color: #fff;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.wpgc-modal-header h3 {
    margin: 0;
    color: #fff;
}

.wpgc-modal-close {
    background: none;
    border: none;
    color: #fff;
    font-size: 24px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wpgc-modal-close:hover {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 4px;
}

.wpgc-modal-body {
    padding: 20px;
    max-height: 60vh;
    overflow-y: auto;
}

.wpgc-modal-footer {
    padding: 15px 20px;
    background: #f9f9f9;
    border-top: 1px solid #ddd;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.wpgc-detail-table {
    width: 100%;
    border-collapse: collapse;
}

.wpgc-detail-table th,
.wpgc-detail-table td {
    padding: 8px 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.wpgc-detail-table th {
    background: #f9f9f9;
    font-weight: bold;
    width: 30%;
}

.wpgc-detail-table code {
    background: #f5f5f5;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: monospace;
    font-size: 12px;
}
</style>

<script>
// Define admin variables
var wpgc_admin = {
    nonce: '<?php echo wp_create_nonce('wpgc_admin_nonce'); ?>'
};

jQuery(document).ready(function($) {
    // Load stats on page load
    loadSafetyStats();
    loadSafetyHistory();
    
    // Category tabs
    $('.wpgc-tab-button').on('click', function() {
        var category = $(this).data('category');
        
        $('.wpgc-tab-button').removeClass('active');
        $(this).addClass('active');
        
        $('.wpgc-category-panel').removeClass('active');
        $('#wpgc-category-' + category).addClass('active');
    });
    
    // Threshold slider
    $('#wpgc_safety_threshold').on('input', function() {
        $('#wpgc_threshold_value').text($(this).val());
    });
    
    // Save keywords
    $('#wpgc-save-keywords').on('click', function() {
        saveKeywords();
    });
    
    // Test keywords
    $('#wpgc-test-keywords').on('click', function() {
        testKeywords();
    });
    
    // Save safety settings
    $('#wpgc-safety-settings-form').on('submit', function(e) {
        e.preventDefault();
        saveSafetySettings();
    });
    
    // Filter history
    $('#wpgc-filter-apply').on('click', function() {
        loadSafetyHistory();
    });
    
    // Clear filter
    $('#wpgc-filter-clear').on('click', function() {
        $('#wpgc-filter-type').val('');
        $('#wpgc-filter-date').val('');
        loadSafetyHistory();
    });
    
    function loadSafetyStats() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_safety_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    $('#wpgc-today-warnings').text(stats.today_warnings);
                    $('#wpgc-today-handoffs').text(stats.today_handoffs);
                    $('#wpgc-total-warnings').text(stats.total_warnings);
                    $('#wpgc-total-handoffs').text(stats.total_handoffs);
                    $('#wpgc-avg-detection-time').text(stats.avg_detection_time + 'ms');
                    $('#wpgc-detection-accuracy').text(stats.detection_accuracy + '%');
                    $('#wpgc-avg-handoff-time').text(stats.avg_handoff_time + 's');
                }
            }
        });
    }
    
    function saveKeywords() {
        var keywords = {
            dangerous: $('#wpgc-dangerous-keywords').val(),
            inappropriate: $('#wpgc-inappropriate-keywords').val(),
            spam: $('#wpgc-spam-keywords').val(),
            personal: $('#wpgc-personal-keywords').val()
        };
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_keywords',
                nonce: wpgc_admin.nonce,
                keywords: keywords
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Từ khóa đã được lưu thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi lưu từ khóa.', 'error');
                }
            }
        });
    }
    
    function testKeywords() {
        var testMessage = prompt('Nhập tin nhắn để test từ khóa:');
        if (testMessage) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_test_keywords',
                    nonce: wpgc_admin.nonce,
                    message: testMessage
                },
                success: function(response) {
                    if (response.success) {
                        var result = response.data;
                        var message = 'Kết quả test:\n';
                        message += '- Phát hiện: ' + (result.detected ? 'Có' : 'Không') + '\n';
                        message += '- Điểm số: ' + result.score + '\n';
                        message += '- Loại: ' + result.category + '\n';
                        message += '- Từ khóa: ' + result.matched_keywords.join(', ');
                        alert(message);
                    } else {
                        showNotice('Có lỗi xảy ra khi test từ khóa.', 'error');
                    }
                }
            });
        }
    }
    
    function saveSafetySettings() {
        var formData = $('#wpgc-safety-settings-form').serialize();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_safety_settings',
                nonce: wpgc_admin.nonce,
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Cài đặt Safety đã được lưu thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi lưu cài đặt.', 'error');
                }
            }
        });
    }
    
    function loadSafetyHistory() {
        var filters = {
            type: $('#wpgc-filter-type').val(),
            date: $('#wpgc-filter-date').val()
        };
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_safety_history',
                nonce: wpgc_admin.nonce,
                filters: filters
            },
            success: function(response) {
                if (response.success) {
                    displaySafetyHistory(response.data);
                } else {
                    $('#wpgc-history-tbody').html('<tr><td colspan="6">Không có dữ liệu</td></tr>');
                }
            }
        });
    }
    
    function displaySafetyHistory(history) {
        var html = '';
        if (history && history.length > 0) {
            history.forEach(function(item) {
                html += '<tr>';
                html += '<td>' + item.timestamp + '</td>';
                html += '<td>' + (item.type === 'warning' ? '⚠️ Cảnh báo' : '🔄 Handoff') + '</td>';
                html += '<td>' + item.session_id + '</td>';
                html += '<td>' + item.message.substring(0, 50) + '...</td>';
                html += '<td>' + item.score + '</td>';
                html += '<td><button class="button button-small" onclick="viewSafetyDetail(' + item.id + ')">Xem chi tiết</button></td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="6">Không có dữ liệu</td></tr>';
        }
        $('#wpgc-history-tbody').html(html);
    }
    
    function showNotice(message, type) {
        var noticeClass = 'notice-' + type;
        var notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');
        
        $('.wrap h1').after(notice);
        
        setTimeout(function() {
            notice.fadeOut();
        }, 5000);
    }
    
    // Global functions for safety actions
    window.viewSafetyDetail = function(id) {
        // Show safety detail modal
        showSafetyDetailModal(id);
    };
    
    function showSafetyDetailModal(safetyId) {
        // Get safety details via AJAX
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_safety_detail',
                nonce: wpgc_admin.nonce,
                safety_id: safetyId
            },
            success: function(response) {
                if (response.success) {
                    var safety = response.data;
                    var modalHtml = `
                        <div id="safety-detail-modal" class="wpgc-modal-overlay">
                            <div class="wpgc-modal">
                                <div class="wpgc-modal-header">
                                    <h3>🛡️ Chi tiết Safety</h3>
                                    <button type="button" class="wpgc-modal-close" onclick="closeSafetyDetailModal()">&times;</button>
                                </div>
                                <div class="wpgc-modal-body">
                                    <table class="wpgc-detail-table">
                                        <tr><th>ID:</th><td>#${safety.id}</td></tr>
                                        <tr><th>Loại:</th><td>${getTypeText(safety.type)}</td></tr>
                                        <tr><th>Session ID:</th><td><code>${safety.session_id || 'N/A'}</code></td></tr>
                                        <tr><th>Tin nhắn:</th><td>${safety.message}</td></tr>
                                        <tr><th>Điểm số:</th><td>${safety.score}</td></tr>
                                        <tr><th>Danh mục:</th><td>${safety.category || 'N/A'}</td></tr>
                                        <tr><th>Từ khóa khớp:</th><td>${safety.matched_keywords ? safety.matched_keywords.join(', ') : 'N/A'}</td></tr>
                                        <tr><th>Thời gian:</th><td>${safety.created_at}</td></tr>
                                        <tr><th>Trạng thái:</th><td><span class="wpgc-status-badge wpgc-status-${safety.status || 'active'}">${getStatusText(safety.status || 'active')}</span></td></tr>
                                    </table>
                                </div>
                                <div class="wpgc-modal-footer">
                                    <button type="button" class="button button-secondary" onclick="closeSafetyDetailModal()">Đóng</button>
                                    <button type="button" class="button button-primary" onclick="resolveSafetyIssue(${safety.id})">Giải quyết</button>
                                    <button type="button" class="button button-danger" onclick="escalateSafetyIssue(${safety.id})">Chuyển cấp</button>
                                </div>
                            </div>
                        </div>
                    `;
                    $('body').append(modalHtml);
                } else {
                    showNotice('Không thể tải chi tiết Safety: ' + (response.message || 'Lỗi không xác định'), 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotice('Lỗi kết nối khi tải chi tiết Safety: ' + error, 'error');
            }
        });
    }
    
    window.closeSafetyDetailModal = function() {
        $('#safety-detail-modal').remove();
    };
    
    window.resolveSafetyIssue = function(safetyId) {
        if (confirm('Bạn có chắc muốn đánh dấu vấn đề này đã được giải quyết?')) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_resolve_safety_issue',
                    nonce: wpgc_admin.nonce,
                    safety_id: safetyId
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Đã giải quyết vấn đề Safety!', 'success');
                        
                        // Cập nhật trạng thái trong modal
                        var statusElement = $('#safety-detail-modal .wpgc-status-badge');
                        statusElement.removeClass('wpgc-status-active wpgc-status-escalated').addClass('wpgc-status-resolved');
                        statusElement.text('Đã giải quyết');
                        
                        // Ẩn các nút hành động
                        $('#safety-detail-modal .wpgc-modal-footer button:not(:first-child)').hide();
                        
                        // Refresh danh sách và thống kê
                        loadSafetyHistory();
                        loadSafetyStats();
                    } else {
                        showNotice('Có lỗi xảy ra khi giải quyết: ' + (response.message || 'Lỗi không xác định'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotice('Lỗi kết nối khi giải quyết: ' + error, 'error');
                }
            });
        }
    };
    
    window.escalateSafetyIssue = function(safetyId) {
        if (confirm('Bạn có chắc muốn chuyển cấp vấn đề này?')) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_escalate_safety_issue',
                    nonce: wpgc_admin.nonce,
                    safety_id: safetyId
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Đã chuyển cấp vấn đề Safety!', 'success');
                        
                        // Cập nhật trạng thái trong modal
                        var statusElement = $('#safety-detail-modal .wpgc-status-badge');
                        statusElement.removeClass('wpgc-status-active wpgc-status-resolved').addClass('wpgc-status-escalated');
                        statusElement.text('Đã chuyển cấp');
                        
                        // Ẩn các nút hành động
                        $('#safety-detail-modal .wpgc-modal-footer button:not(:first-child)').hide();
                        
                        // Refresh danh sách và thống kê
                        loadSafetyHistory();
                        loadSafetyStats();
                    } else {
                        showNotice('Có lỗi xảy ra khi chuyển cấp: ' + (response.message || 'Lỗi không xác định'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotice('Lỗi kết nối khi chuyển cấp: ' + error, 'error');
                }
            });
        }
    };
    
    function getTypeText(type) {
        var typeMap = {
            'warning': '⚠️ Cảnh báo',
            'handoff': '🔄 Handoff',
            'block': '🚫 Chặn'
        };
        return typeMap[type] || type;
    }
    
    function getStatusText(status) {
        var statusMap = {
            'active': 'Đang xử lý',
            'resolved': 'Đã giải quyết',
            'escalated': 'Đã chuyển cấp'
        };
        return statusMap[status] || status;
    }
});
</script>
