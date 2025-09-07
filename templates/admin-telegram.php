<div class="wrap">
    <h1>🔔 Telegram</h1>
    
    <div class="wpgc-admin-section">
        <h2>Quản lý thông báo Telegram</h2>
        <p>Cấu hình và quản lý thông báo tự động qua Telegram cho các sự kiện quan trọng.</p>
        
        <div class="wpgc-stats-grid">
            <div class="wpgc-stat-card">
                <h3>📊 Thống kê thông báo</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Hôm nay:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-notifications">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tuần này:</span>
                    <span class="wpgc-stat-value" id="wpgc-week-notifications">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tháng này:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-notifications">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng cộng:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-notifications">Đang tải...</span>
                </div>
            </div>
            
            <div class="wpgc-stat-card">
                <h3>📈 Loại thông báo</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Lịch hẹn mới:</span>
                    <span class="wpgc-stat-value" id="wpgc-booking-notifications">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Handoff:</span>
                    <span class="wpgc-stat-value" id="wpgc-handoff-notifications">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Cảnh báo an toàn:</span>
                    <span class="wpgc-stat-value" id="wpgc-safety-notifications">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">File upload:</span>
                    <span class="wpgc-stat-value" id="wpgc-upload-notifications">Đang tải...</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>⚙️ Cài đặt Telegram</h2>
        <form id="wpgc-telegram-settings-form">
            <?php wp_nonce_field('wpgc_telegram_settings_nonce', 'wpgc_telegram_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_enabled">Bật thông báo Telegram</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_enabled" value="1" 
                                       <?php checked(get_option('wpgc_telegram_enabled', '0'), '1'); ?> />
                                Kích hoạt thông báo qua Telegram
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_bot_token">Bot Token</label>
                    </th>
                    <td>
                        <input type="text" id="wpgc_telegram_bot_token" name="wpgc_telegram_bot_token" 
                               value="<?php echo esc_attr(get_option('wpgc_telegram_bot_token', '')); ?>" 
                               class="regular-text" />
                        <p class="description">Token của Telegram Bot (lấy từ @BotFather)</p>
                        <button type="button" id="wpgc-test-bot" class="button button-secondary">Test Bot</button>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_chat_id">Chat ID</label>
                    </th>
                    <td>
                        <input type="text" id="wpgc_telegram_chat_id" name="wpgc_telegram_chat_id" 
                               value="<?php echo esc_attr(get_option('wpgc_telegram_chat_id', '')); ?>" 
                               class="regular-text" />
                        <p class="description">ID của chat/group để nhận thông báo</p>
                        <button type="button" id="wpgc-get-chat-id" class="button button-secondary">Lấy Chat ID</button>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label>Loại thông báo</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_new_booking" value="1" 
                                       <?php checked(get_option('wpgc_telegram_new_booking', '1'), '1'); ?> />
                                Lịch hẹn mới
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_handoff" value="1" 
                                       <?php checked(get_option('wpgc_telegram_handoff', '1'), '1'); ?> />
                                Chuyển tiếp cho nhân viên
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_safety" value="1" 
                                       <?php checked(get_option('wpgc_telegram_safety', '1'), '1'); ?> />
                                Cảnh báo an toàn
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_telegram_file_upload" value="1" 
                                       <?php checked(get_option('wpgc_telegram_file_upload', '0'), '1'); ?> />
                                File upload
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
                                Ẩn thông tin cá nhân trong thông báo
                            </label>
                        </fieldset>
                        <p class="description">Khi bật, số điện thoại và email sẽ được ẩn một phần</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_telegram_message_template">Template thông báo</label>
                    </th>
                    <td>
                        <textarea id="wpgc_telegram_message_template" name="wpgc_telegram_message_template" rows="5" class="large-text"><?php echo esc_textarea(get_option('wpgc_telegram_message_template', '🔔 Thông báo mới

📅 Loại: {type}
👤 Khách hàng: {customer_name}
📞 SĐT: {phone}
📝 Nội dung: {message}
⏰ Thời gian: {timestamp}

🔗 Xem chi tiết: {admin_url}')); ?></textarea>
                        <p class="description">Template cho thông báo Telegram. Các biến: {type}, {customer_name}, {phone}, {message}, {timestamp}, {admin_url}</p>
                    </td>
                </tr>
            </table>
            
            <p class="submit">
                <input type="submit" name="submit" id="submit" class="button button-primary" value="Lưu cài đặt">
            </p>
        </form>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📋 Lịch sử thông báo</h2>
        
        <div class="wpgc-filters">
            <select id="wpgc-type-filter">
                <option value="">Tất cả loại</option>
                <option value="booking">Lịch hẹn</option>
                <option value="handoff">Handoff</option>
                <option value="safety">Cảnh báo</option>
                <option value="upload">File upload</option>
            </select>
            <input type="date" id="wpgc-date-filter" placeholder="Chọn ngày">
            <button type="button" id="wpgc-filter-apply" class="button button-secondary">Lọc</button>
            <button type="button" id="wpgc-filter-clear" class="button button-secondary">Xóa lọc</button>
            <button type="button" id="wpgc-send-test" class="button button-primary">
                <span class="dashicons dashicons-testimonial"></span> Gửi test
            </button>
        </div>
        
        <div id="wpgc-notifications-table" class="wpgc-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Loại</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody id="wpgc-notifications-tbody">
                    <tr>
                        <td colspan="5">Đang tải...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="wpgc-pagination">
            <div class="wpgc-pagination-info">
                Hiển thị <span id="wpgc-showing-start">0</span> - <span id="wpgc-showing-end">0</span> 
                trong tổng số <span id="wpgc-total-items">0</span> thông báo
            </div>
            <div class="wpgc-pagination-links">
                <button type="button" id="wpgc-prev-page" class="button button-secondary">← Trước</button>
                <span id="wpgc-page-info">Trang 1</span>
                <button type="button" id="wpgc-next-page" class="button button-secondary">Sau →</button>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📚 Hướng dẫn cài đặt</h2>
        
        <div class="wpgc-instructions">
            <h3>1. Tạo Telegram Bot</h3>
            <ol>
                <li>Mở Telegram và tìm @BotFather</li>
                <li>Gửi lệnh <code>/newbot</code></li>
                <li>Đặt tên cho bot và username</li>
                <li>Lưu lại Bot Token được cung cấp</li>
            </ol>
            
            <h3>2. Lấy Chat ID</h3>
            <ol>
                <li>Thêm bot vào group hoặc chat riêng</li>
                <li>Gửi một tin nhắn bất kỳ</li>
                <li>Truy cập: <code>https://api.telegram.org/bot{YOUR_BOT_TOKEN}/getUpdates</code></li>
                <li>Tìm <code>chat.id</code> trong kết quả</li>
            </ol>
            
            <h3>3. Cấu hình</h3>
            <ol>
                <li>Nhập Bot Token vào trường "Bot Token"</li>
                <li>Nhập Chat ID vào trường "Chat ID"</li>
                <li>Chọn loại thông báo muốn nhận</li>
                <li>Lưu cài đặt và test</li>
            </ol>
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

.wpgc-filters {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    align-items: center;
    flex-wrap: wrap;
}

.wpgc-table-container {
    margin: 20px 0;
}

.wpgc-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 4px;
}

.wpgc-pagination-links {
    display: flex;
    gap: 10px;
    align-items: center;
}

.wpgc-status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.wpgc-status-success {
    background: #d4edda;
    color: #155724;
}

.wpgc-status-error {
    background: #f8d7da;
    color: #721c24;
}

.wpgc-status-pending {
    background: #fff3cd;
    color: #856404;
}

.wpgc-type-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.wpgc-type-booking {
    background: #d1ecf1;
    color: #0c5460;
}

.wpgc-type-handoff {
    background: #f8d7da;
    color: #721c24;
}

.wpgc-type-safety {
    background: #fff3cd;
    color: #856404;
}

.wpgc-type-upload {
    background: #d4edda;
    color: #155724;
}

.wpgc-instructions {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
}

.wpgc-instructions h3 {
    color: #0073aa;
    margin-top: 20px;
    margin-bottom: 10px;
}

.wpgc-instructions h3:first-child {
    margin-top: 0;
}

.wpgc-instructions ol {
    margin-left: 20px;
}

.wpgc-instructions li {
    margin: 5px 0;
}

.wpgc-instructions code {
    background: #e9ecef;
    padding: 2px 6px;
    border-radius: 4px;
    font-family: monospace;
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

.wpgc-detail-table pre {
    background: #f5f5f5;
    padding: 10px;
    border-radius: 4px;
    white-space: pre-wrap;
    word-wrap: break-word;
    max-height: 200px;
    overflow-y: auto;
    margin: 0;
    font-family: monospace;
    font-size: 12px;
}
</style>

<script>
// Define nonce for AJAX calls
var wpgc_admin = {
    nonce: '<?php echo wp_create_nonce('wpgc_admin_nonce'); ?>'
};

jQuery(document).ready(function($) {
    var currentPage = 1;
    var itemsPerPage = 20;
    
    // Load data on page load
    loadTelegramStats();
    loadNotifications();
    
    // Test bot
    $('#wpgc-test-bot').on('click', function() {
        testBot();
    });
    
    // Get chat ID
    $('#wpgc-get-chat-id').on('click', function() {
        getChatId();
    });
    
    // Send test notification
    $('#wpgc-send-test').on('click', function() {
        sendTestNotification();
    });
    
    // Filter notifications
    $('#wpgc-filter-apply').on('click', function() {
        currentPage = 1;
        loadNotifications();
    });
    
    // Clear filter
    $('#wpgc-filter-clear').on('click', function() {
        $('#wpgc-type-filter').val('');
        $('#wpgc-date-filter').val('');
        currentPage = 1;
        loadNotifications();
    });
    
    // Pagination
    $('#wpgc-prev-page').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            loadNotifications();
        }
    });
    
    $('#wpgc-next-page').on('click', function() {
        currentPage++;
        loadNotifications();
    });
    
    // Save telegram settings
    $('#wpgc-telegram-settings-form').on('submit', function(e) {
        e.preventDefault();
        saveTelegramSettings();
    });
    
    function loadTelegramStats() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_telegram_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    $('#wpgc-today-notifications').text(stats.today);
                    $('#wpgc-week-notifications').text(stats.week);
                    $('#wpgc-month-notifications').text(stats.month);
                    $('#wpgc-total-notifications').text(stats.total);
                    $('#wpgc-booking-notifications').text(stats.booking);
                    $('#wpgc-handoff-notifications').text(stats.handoff);
                    $('#wpgc-safety-notifications').text(stats.safety);
                    $('#wpgc-upload-notifications').text(stats.upload);
                }
            }
        });
    }
    
    function loadNotifications() {
        var filters = {
            type: $('#wpgc-type-filter').val(),
            date: $('#wpgc-date-filter').val(),
            page: currentPage,
            per_page: itemsPerPage
        };
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_notifications',
                nonce: wpgc_admin.nonce,
                filters: filters
            },
            success: function(response) {
                if (response.success) {
                    displayNotifications(response.data.notifications);
                    updatePagination(response.data.pagination);
                } else {
                    $('#wpgc-notifications-tbody').html('<tr><td colspan="5">Không có dữ liệu</td></tr>');
                }
            }
        });
    }
    
    function displayNotifications(notifications) {
        var html = '';
        if (notifications && notifications.length > 0) {
            notifications.forEach(function(notification) {
                html += '<tr>';
                html += '<td>' + notification.timestamp + '</td>';
                html += '<td><span class="wpgc-type-badge wpgc-type-' + notification.type + '">' + getTypeText(notification.type) + '</span></td>';
                html += '<td>' + notification.content.substring(0, 100) + '...</td>';
                html += '<td><span class="wpgc-status-badge wpgc-status-' + notification.status + '">' + getStatusText(notification.status) + '</span></td>';
                html += '<td>';
                html += '<button class="button button-small" onclick="viewNotificationDetail(' + notification.id + ')" title="Xem chi tiết"><span class="dashicons dashicons-visibility"></span> Xem</button> ';
                if (notification.status === 'pending') {
                    html += '<button class="button button-small button-primary" onclick="resendNotification(' + notification.id + ')" title="Gửi lại thông báo"><span class="dashicons dashicons-update"></span> Gửi lại</button>';
                }
                html += '</td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="5">Không có dữ liệu</td></tr>';
        }
        $('#wpgc-notifications-tbody').html(html);
    }
    
    function updatePagination(pagination) {
        $('#wpgc-showing-start').text(pagination.start);
        $('#wpgc-showing-end').text(pagination.end);
        $('#wpgc-total-items').text(pagination.total);
        $('#wpgc-page-info').text('Trang ' + currentPage + ' / ' + pagination.total_pages);
        
        $('#wpgc-prev-page').prop('disabled', currentPage <= 1);
        $('#wpgc-next-page').prop('disabled', currentPage >= pagination.total_pages);
    }
    
    function getTypeText(type) {
        var typeMap = {
            'booking': 'Lịch hẹn',
            'handoff': 'Handoff',
            'safety': 'Cảnh báo',
            'upload': 'File upload'
        };
        return typeMap[type] || type;
    }
    
    function getStatusText(status) {
        var statusMap = {
            'success': 'Thành công',
            'error': 'Lỗi',
            'pending': 'Đang gửi'
        };
        return statusMap[status] || status;
    }
    
    function testBot() {
        var token = $('#wpgc_telegram_bot_token').val();
        if (!token) {
            alert('Vui lòng nhập Bot Token trước');
            return;
        }
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_telegram_bot',
                nonce: wpgc_admin.nonce,
                token: token
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Bot hoạt động bình thường!', 'success');
                } else {
                    showNotice('Lỗi: ' + response.data, 'error');
                }
            }
        });
    }
    
    function getChatId() {
        var token = $('#wpgc_telegram_bot_token').val();
        if (!token) {
            alert('Vui lòng nhập Bot Token trước');
            return;
        }
        
        var url = 'https://api.telegram.org/bot' + token + '/getUpdates';
        window.open(url, '_blank');
        showNotice('Đã mở trang API. Hãy tìm chat.id trong kết quả JSON', 'success');
    }
    
    function sendTestNotification() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_send_test_notification',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Đã gửi thông báo test thành công!', 'success');
                    loadNotifications();
                    loadTelegramStats();
                } else {
                    showNotice('Lỗi: ' + (response.data || response.message || 'Không xác định'), 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotice('Lỗi kết nối: ' + error, 'error');
            }
        });
    }
    
    function saveTelegramSettings() {
        var formData = $('#wpgc-telegram-settings-form').serialize();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_telegram_settings',
                nonce: wpgc_admin.nonce,
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Cài đặt Telegram đã được lưu thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi lưu cài đặt.', 'error');
                }
            }
        });
    }
    
    function showNotice(message, type) {
        var noticeClass = 'notice-' + type;
        var notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');
        
        $('.wrap h1').after(notice);
        
        setTimeout(function() {
            notice.fadeOut();
        }, 5000);
    }
    
    // Global functions for notification detail
    window.viewNotificationDetail = function(id) {
        // Show loading
        showNotice('Đang tải chi tiết thông báo...', 'info');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_notification_detail',
                nonce: wpgc_admin.nonce,
                notification_id: id
            },
            success: function(response) {
                if (response.success) {
                    showNotificationModal(response.data);
                } else {
                    showNotice('Lỗi: ' + (response.data || 'Không thể tải chi tiết thông báo'), 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotice('Lỗi kết nối: ' + error, 'error');
            }
        });
    };
    
    window.showNotificationModal = function(notification) {
        var modalHtml = `
            <div id="notification-modal" class="wpgc-modal-overlay">
                <div class="wpgc-modal">
                    <div class="wpgc-modal-header">
                        <h3>📋 Chi tiết thông báo</h3>
                        <button type="button" class="wpgc-modal-close" onclick="closeNotificationModal()">&times;</button>
                    </div>
                    <div class="wpgc-modal-body">
                        <table class="wpgc-detail-table">
                            <tr>
                                <th>ID:</th>
                                <td>${notification.id}</td>
                            </tr>
                            <tr>
                                <th>Loại:</th>
                                <td><span class="wpgc-type-badge wpgc-type-${notification.type}">${getTypeText(notification.type)}</span></td>
                            </tr>
                            <tr>
                                <th>Thời gian:</th>
                                <td>${notification.timestamp}</td>
                            </tr>
                            <tr>
                                <th>Trạng thái:</th>
                                <td><span class="wpgc-status-badge wpgc-status-${notification.status}">${getStatusText(notification.status)}</span></td>
                            </tr>
                            <tr>
                                <th>Nội dung:</th>
                                <td><pre>${notification.content}</pre></td>
                            </tr>
                            ${notification.customer_name ? `<tr><th>Khách hàng:</th><td>${notification.customer_name}</td></tr>` : ''}
                            ${notification.phone ? `<tr><th>Số điện thoại:</th><td>${notification.phone}</td></tr>` : ''}
                            ${notification.session_id ? `<tr><th>Session ID:</th><td>${notification.session_id}</td></tr>` : ''}
                        </table>
                    </div>
                    <div class="wpgc-modal-footer">
                        <button type="button" class="button button-secondary" onclick="closeNotificationModal()">Đóng</button>
                        ${notification.status === 'pending' ? `<button type="button" class="button button-primary" onclick="resendNotification(${notification.id}); closeNotificationModal();">Gửi lại</button>` : ''}
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(modalHtml);
    };
    
    window.closeNotificationModal = function() {
        $('#notification-modal').remove();
    };
    
    window.getTypeText = function(type) {
        var typeMap = {
            'booking': 'Lịch hẹn',
            'handoff': 'Handoff',
            'safety': 'Cảnh báo',
            'upload': 'File upload',
            'test': 'Test'
        };
        return typeMap[type] || type;
    };
    
    window.getStatusText = function(status) {
        var statusMap = {
            'success': 'Thành công',
            'error': 'Lỗi',
            'pending': 'Đang gửi'
        };
        return statusMap[status] || status;
    }
    
    window.resendNotification = function(id) {
        if (confirm('Bạn có chắc muốn gửi lại thông báo này?')) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_resend_notification',
                    nonce: wpgc_admin.nonce,
                    notification_id: id
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Đã gửi lại thông báo thành công!', 'success');
                        loadNotifications();
                        loadTelegramStats();
                    } else {
                        showNotice('Có lỗi xảy ra khi gửi lại thông báo.', 'error');
                    }
                }
            });
        }
    };
});
</script>
