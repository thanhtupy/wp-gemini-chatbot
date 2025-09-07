<div class="wrap">
    <h1>📅 Appointments</h1>
    
    <div class="wpgc-admin-section">
        <h2>Quản lý lịch hẹn</h2>
        <p>Quản lý tất cả lịch hẹn từ khách hàng thông qua chatbot.</p>
        
        <div class="wpgc-stats-grid">
            <div class="wpgc-stat-card">
                <h3>📊 Thống kê lịch hẹn</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Hôm nay:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tuần này:</span>
                    <span class="wpgc-stat-value" id="wpgc-week-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tháng này:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng cộng:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-bookings">Đang tải...</span>
                </div>
            </div>
            
            <div class="wpgc-stat-card">
                <h3>📈 Trạng thái</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Chờ xác nhận:</span>
                    <span class="wpgc-stat-value" id="wpgc-pending-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Đã xác nhận:</span>
                    <span class="wpgc-stat-value" id="wpgc-confirmed-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Đã hoàn thành:</span>
                    <span class="wpgc-stat-value" id="wpgc-completed-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Đã hủy:</span>
                    <span class="wpgc-stat-value" id="wpgc-cancelled-bookings">Đang tải...</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📋 Danh sách lịch hẹn</h2>
        
        <div class="wpgc-filters">
            <select id="wpgc-status-filter">
                <option value="">Tất cả trạng thái</option>
                <option value="pending">Chờ xác nhận</option>
                <option value="confirmed">Đã xác nhận</option>
                <option value="completed">Đã hoàn thành</option>
                <option value="cancelled">Đã hủy</option>
            </select>
            <input type="date" id="wpgc-date-filter" placeholder="Chọn ngày">
            <input type="text" id="wpgc-search-filter" placeholder="Tìm kiếm theo tên, SĐT...">
            <button type="button" id="wpgc-filter-apply" class="button button-secondary">Lọc</button>
            <button type="button" id="wpgc-filter-clear" class="button button-secondary">Xóa lọc</button>
            <button type="button" id="wpgc-export-bookings" class="button button-primary">
                <span class="dashicons dashicons-download"></span> Xuất Excel
            </button>
        </div>
        
        <div id="wpgc-bookings-table" class="wpgc-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Thời gian</th>
                        <th>Khách hàng</th>
                        <th>Số điện thoại</th>
                        <th>Dịch vụ</th>
                        <th>Ghi chú</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody id="wpgc-bookings-tbody">
                    <tr>
                        <td colspan="8">Đang tải...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="wpgc-pagination">
            <div class="wpgc-pagination-info">
                Hiển thị <span id="wpgc-showing-start">0</span> - <span id="wpgc-showing-end">0</span> 
                trong tổng số <span id="wpgc-total-items">0</span> lịch hẹn
            </div>
            <div class="wpgc-pagination-links">
                <button type="button" id="wpgc-prev-page" class="button button-secondary">← Trước</button>
                <span id="wpgc-page-info">Trang 1</span>
                <button type="button" id="wpgc-next-page" class="button button-secondary">Sau →</button>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>⚙️ Cài đặt lịch hẹn</h2>
        <form id="wpgc-booking-settings-form">
            <?php wp_nonce_field('wpgc_booking_settings_nonce', 'wpgc_booking_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_booking_enabled">Bật đặt lịch</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_booking_enabled" value="1" 
                                       <?php checked(get_option('wpgc_booking_enabled', '1'), '1'); ?> />
                                Cho phép khách hàng đặt lịch qua chatbot
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_booking_hours">Giờ làm việc</label>
                    </th>
                    <td>
                        <input type="text" id="wpgc_booking_hours" name="wpgc_booking_hours" 
                               value="<?php echo esc_attr(get_option('wpgc_booking_hours', '8:00 - 18:00')); ?>" 
                               class="regular-text" />
                        <p class="description">Giờ làm việc để khách đặt lịch (VD: 8:00 - 18:00)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_booking_advance">Đặt trước tối thiểu</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_booking_advance" name="wpgc_booking_advance" 
                               min="1" max="30" step="1" 
                               value="<?php echo esc_attr(get_option('wpgc_booking_advance', '2')); ?>" 
                               class="small-text" /> giờ
                        <p class="description">Thời gian đặt trước tối thiểu (giờ)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_booking_services">Dịch vụ</label>
                    </th>
                    <td>
                        <textarea id="wpgc_booking_services" name="wpgc_booking_services" rows="5" class="large-text"><?php echo esc_textarea(get_option('wpgc_booking_services', 'Tư vấn miễn phí
Khám sức khỏe
Xét nghiệm
Chăm sóc sức khỏe')); ?></textarea>
                        <p class="description">Danh sách dịch vụ (mỗi dịch vụ một dòng)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_auto_confirm">Tự động xác nhận</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_auto_confirm" value="1" 
                                       <?php checked(get_option('wpgc_auto_confirm', '0'), '1'); ?> />
                                Tự động xác nhận lịch hẹn mới
                            </label>
                        </fieldset>
                        <p class="description">Khi bật, lịch hẹn sẽ tự động được xác nhận</p>
                    </td>
                </tr>
            </table>
            
            <p class="submit">
                <input type="submit" name="submit" id="submit" class="button button-primary" value="Lưu cài đặt">
            </p>
        </form>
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

.wpgc-status-pending {
    background: #fff3cd;
    color: #856404;
}

.wpgc-status-confirmed {
    background: #d1ecf1;
    color: #0c5460;
}

.wpgc-status-completed {
    background: #d4edda;
    color: #155724;
}

.wpgc-status-cancelled {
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
    var currentPage = 1;
    var itemsPerPage = 20;
    
    // Load data on page load
    loadBookingStats();
    loadBookings();
    
    // Filter bookings
    $('#wpgc-filter-apply').on('click', function() {
        currentPage = 1;
        loadBookings();
    });
    
    // Clear filter
    $('#wpgc-filter-clear').on('click', function() {
        $('#wpgc-status-filter').val('');
        $('#wpgc-date-filter').val('');
        $('#wpgc-search-filter').val('');
        currentPage = 1;
        loadBookings();
    });
    
    // Export bookings
    $('#wpgc-export-bookings').on('click', function() {
        exportBookings();
    });
    
    // Pagination
    $('#wpgc-prev-page').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            loadBookings();
        }
    });
    
    $('#wpgc-next-page').on('click', function() {
        currentPage++;
        loadBookings();
    });
    
    // Save booking settings
    $('#wpgc-booking-settings-form').on('submit', function(e) {
        e.preventDefault();
        saveBookingSettings();
    });
    
    function loadBookingStats() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_booking_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    $('#wpgc-today-bookings').text(stats.today);
                    $('#wpgc-week-bookings').text(stats.week);
                    $('#wpgc-month-bookings').text(stats.month);
                    $('#wpgc-total-bookings').text(stats.total);
                    $('#wpgc-pending-bookings').text(stats.pending);
                    $('#wpgc-confirmed-bookings').text(stats.confirmed);
                    $('#wpgc-completed-bookings').text(stats.completed);
                    $('#wpgc-cancelled-bookings').text(stats.cancelled);
                }
            }
        });
    }
    
    function loadBookings() {
        var filters = {
            status: $('#wpgc-status-filter').val(),
            date: $('#wpgc-date-filter').val(),
            search: $('#wpgc-search-filter').val(),
            page: currentPage,
            per_page: itemsPerPage
        };
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_bookings',
                nonce: wpgc_admin.nonce,
                filters: filters
            },
            success: function(response) {
                if (response.success) {
                    displayBookings(response.data.bookings);
                    updatePagination(response.data.pagination);
                } else {
                    $('#wpgc-bookings-tbody').html('<tr><td colspan="8">Không có dữ liệu</td></tr>');
                }
            }
        });
    }
    
    function displayBookings(bookings) {
        var html = '';
        if (bookings && bookings.length > 0) {
            bookings.forEach(function(booking) {
                html += '<tr>';
                html += '<td>' + booking.id + '</td>';
                html += '<td>' + booking.datetime + '</td>';
                html += '<td>' + booking.customer_name + '</td>';
                html += '<td>' + booking.phone + '</td>';
                html += '<td>' + booking.service + '</td>';
                html += '<td>' + (booking.notes || '-') + '</td>';
                html += '<td><span class="wpgc-status-badge wpgc-status-' + booking.status + '">' + getStatusText(booking.status) + '</span></td>';
                html += '<td>';
                html += '<button class="button button-small" onclick="viewBookingDetail(' + booking.id + ')">Xem</button> ';
                if (booking.status === 'pending') {
                    html += '<button class="button button-small button-primary" onclick="confirmBooking(' + booking.id + ')">Xác nhận</button> ';
                    html += '<button class="button button-small button-danger" onclick="cancelBooking(' + booking.id + ')">Hủy</button>';
                }
                html += '</td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="8">Không có dữ liệu</td></tr>';
        }
        $('#wpgc-bookings-tbody').html(html);
    }
    
    function updatePagination(pagination) {
        $('#wpgc-showing-start').text(pagination.start);
        $('#wpgc-showing-end').text(pagination.end);
        $('#wpgc-total-items').text(pagination.total);
        $('#wpgc-page-info').text('Trang ' + currentPage + ' / ' + pagination.total_pages);
        
        $('#wpgc-prev-page').prop('disabled', currentPage <= 1);
        $('#wpgc-next-page').prop('disabled', currentPage >= pagination.total_pages);
    }
    
    function getStatusText(status) {
        var statusMap = {
            'pending': 'Chờ xác nhận',
            'confirmed': 'Đã xác nhận',
            'completed': 'Đã hoàn thành',
            'cancelled': 'Đã hủy'
        };
        return statusMap[status] || status;
    }
    
    function exportBookings() {
        var filters = {
            status: $('#wpgc-status-filter').val(),
            date: $('#wpgc-date-filter').val(),
            search: $('#wpgc-search-filter').val()
        };
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_export_bookings',
                nonce: wpgc_admin.nonce,
                filters: filters
            },
            success: function(response) {
                if (response.success) {
                    // Download file
                    var link = document.createElement('a');
                    link.href = response.data.download_url;
                    link.download = 'bookings_' + new Date().toISOString().split('T')[0] + '.xlsx';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showNotice('Đã xuất file Excel thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi xuất file.', 'error');
                }
            }
        });
    }
    
    function saveBookingSettings() {
        var formData = $('#wpgc-booking-settings-form').serialize();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_booking_settings',
                nonce: wpgc_admin.nonce,
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Cài đặt lịch hẹn đã được lưu thành công!', 'success');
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
    
    // Global functions for booking actions
    window.viewBookingDetail = function(id) {
        // Show booking detail modal
        showBookingDetailModal(id);
    };
    
    window.confirmBooking = function(id) {
        if (confirm('Bạn có chắc muốn xác nhận lịch hẹn này?')) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_confirm_booking',
                    nonce: wpgc_admin.nonce,
                    booking_id: id
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Đã xác nhận lịch hẹn!', 'success');
                        loadBookings();
                        loadBookingStats();
                    } else {
                        showNotice('Có lỗi xảy ra khi xác nhận: ' + (response.message || 'Lỗi không xác định'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotice('Lỗi kết nối khi xác nhận: ' + error, 'error');
                }
            });
        }
    };
    
    window.cancelBooking = function(id) {
        if (confirm('Bạn có chắc muốn hủy lịch hẹn này?')) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_cancel_booking',
                    nonce: wpgc_admin.nonce,
                    booking_id: id
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Đã hủy lịch hẹn!', 'success');
                        loadBookings();
                        loadBookingStats();
                    } else {
                        showNotice('Có lỗi xảy ra khi hủy: ' + (response.message || 'Lỗi không xác định'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotice('Lỗi kết nối khi hủy: ' + error, 'error');
                }
            });
        }
    };
    
    function showBookingDetailModal(bookingId) {
        // Get booking details via AJAX
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_booking_detail',
                nonce: wpgc_admin.nonce,
                booking_id: bookingId
            },
            success: function(response) {
                if (response.success) {
                    var booking = response.data;
                    var modalHtml = `
                        <div id="booking-detail-modal" class="wpgc-modal-overlay">
                            <div class="wpgc-modal">
                                <div class="wpgc-modal-header">
                                    <h3>📅 Chi tiết lịch hẹn</h3>
                                    <button type="button" class="wpgc-modal-close" onclick="closeBookingDetailModal()">&times;</button>
                                </div>
                                <div class="wpgc-modal-body">
                                    <table class="wpgc-detail-table">
                                        <tr><th>ID:</th><td>#${booking.id}</td></tr>
                                        <tr><th>Khách hàng:</th><td>${booking.customer_name}</td></tr>
                                        <tr><th>Số điện thoại:</th><td>${booking.phone}</td></tr>
                                        <tr><th>Email:</th><td>${booking.email || 'N/A'}</td></tr>
                                        <tr><th>Dịch vụ:</th><td>${booking.service}</td></tr>
                                        <tr><th>Thời gian:</th><td>${booking.datetime}</td></tr>
                                        <tr><th>Ghi chú:</th><td>${booking.notes || 'Không có'}</td></tr>
                                        <tr><th>Trạng thái:</th><td><span class="wpgc-status-badge wpgc-status-${booking.status}">${getStatusText(booking.status)}</span></td></tr>
                                        <tr><th>Ngày tạo:</th><td>${booking.created_at}</td></tr>
                                        <tr><th>Session ID:</th><td><code>${booking.session_id || 'N/A'}</code></td></tr>
                                    </table>
                                </div>
                                <div class="wpgc-modal-footer">
                                    <button type="button" class="button button-secondary" onclick="closeBookingDetailModal()">Đóng</button>
                                    ${booking.status === 'pending' ? `
                                        <button type="button" class="button button-primary" onclick="confirmBooking(${booking.id}); closeBookingDetailModal();">Xác nhận</button>
                                        <button type="button" class="button button-danger" onclick="cancelBooking(${booking.id}); closeBookingDetailModal();">Hủy</button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                    $('body').append(modalHtml);
                } else {
                    showNotice('Không thể tải chi tiết lịch hẹn: ' + (response.message || 'Lỗi không xác định'), 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotice('Lỗi kết nối khi tải chi tiết lịch hẹn: ' + error, 'error');
            }
        });
    }
    
    window.closeBookingDetailModal = function() {
        $('#booking-detail-modal').remove();
    };
});
</script>
