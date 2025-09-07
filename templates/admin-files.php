<div class="wrap">
    <h1>📁 File Upload</h1>
    
    <div class="wpgc-admin-section">
        <h2>Quản lý file upload</h2>
        <p>Quản lý tất cả file được upload thông qua chatbot và lịch hẹn.</p>
        
        <div class="wpgc-stats-grid">
            <div class="wpgc-stat-card">
                <h3>📊 Thống kê upload</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Hôm nay:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-uploads">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tuần này:</span>
                    <span class="wpgc-stat-value" id="wpgc-week-uploads">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tháng này:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-uploads">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng cộng:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-uploads">Đang tải...</span>
                </div>
            </div>
            
            <div class="wpgc-stat-card">
                <h3>💾 Dung lượng</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng dung lượng:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-size">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Dung lượng trung bình:</span>
                    <span class="wpgc-stat-value" id="wpgc-avg-size">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">File lớn nhất:</span>
                    <span class="wpgc-stat-value" id="wpgc-largest-file">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Loại file phổ biến:</span>
                    <span class="wpgc-stat-value" id="wpgc-popular-type">Đang tải...</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📋 Danh sách file</h2>
        
        <div class="wpgc-filters">
            <select id="wpgc-type-filter">
                <option value="">Tất cả loại</option>
                <option value="image">Hình ảnh</option>
                <option value="video">Video</option>
                <option value="document">Tài liệu</option>
            </select>
            <input type="date" id="wpgc-date-filter" placeholder="Chọn ngày">
            <input type="text" id="wpgc-search-filter" placeholder="Tìm kiếm theo tên file...">
            <button type="button" id="wpgc-filter-apply" class="button button-secondary">Lọc</button>
            <button type="button" id="wpgc-filter-clear" class="button button-secondary">Xóa lọc</button>
            <button type="button" id="wpgc-bulk-delete" class="button button-danger">
                <span class="dashicons dashicons-trash"></span> Xóa đã chọn
            </button>
        </div>
        
        <div id="wpgc-files-table" class="wpgc-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="wpgc-select-all"></th>
                        <th>Thumbnail</th>
                        <th>Tên file</th>
                        <th>Loại</th>
                        <th>Kích thước</th>
                        <th>Upload bởi</th>
                        <th>Ngày upload</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody id="wpgc-files-tbody">
                    <tr>
                        <td colspan="8">Đang tải...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="wpgc-pagination">
            <div class="wpgc-pagination-info">
                Hiển thị <span id="wpgc-showing-start">0</span> - <span id="wpgc-showing-end">0</span> 
                trong tổng số <span id="wpgc-total-items">0</span> file
            </div>
            <div class="wpgc-pagination-links">
                <button type="button" id="wpgc-prev-page" class="button button-secondary">← Trước</button>
                <span id="wpgc-page-info">Trang 1</span>
                <button type="button" id="wpgc-next-page" class="button button-secondary">Sau →</button>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>⚙️ Cài đặt upload</h2>
        <form id="wpgc-file-settings-form">
            <?php wp_nonce_field('wpgc_file_settings_nonce', 'wpgc_file_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="wpgc_upload_enabled">Bật upload file</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_upload_enabled" value="1" 
                                       <?php checked(get_option('wpgc_upload_enabled', '1'), '1'); ?> />
                                Cho phép khách hàng upload file qua chatbot
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_max_file_size">Kích thước tối đa</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_max_file_size" name="wpgc_max_file_size" 
                               min="1" max="100" step="1" 
                               value="<?php echo esc_attr(get_option('wpgc_max_file_size', '20')); ?>" 
                               class="small-text" /> MB
                        <p class="description">Kích thước file tối đa cho phép upload (MB)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_max_files_per_upload">Số file tối đa</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_max_files_per_upload" name="wpgc_max_files_per_upload" 
                               min="1" max="10" step="1" 
                               value="<?php echo esc_attr(get_option('wpgc_max_files_per_upload', '5')); ?>" 
                               class="small-text" />
                        <p class="description">Số file tối đa mỗi lần upload</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label>Loại file được phép</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_allow_images" value="1" 
                                       <?php checked(get_option('wpgc_allow_images', '1'), '1'); ?> />
                                Hình ảnh (JPG, PNG, GIF, WebP)
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_allow_videos" value="1" 
                                       <?php checked(get_option('wpgc_allow_videos', '1'), '1'); ?> />
                                Video (MP4, AVI, MOV, WMV)
                            </label><br>
                            <label>
                                <input type="checkbox" name="wpgc_allow_documents" value="1" 
                                       <?php checked(get_option('wpgc_allow_documents', '0'), '1'); ?> />
                                Tài liệu (PDF, DOC, DOCX, TXT)
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_auto_resize_images">Tự động resize ảnh</label>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wpgc_auto_resize_images" value="1" 
                                       <?php checked(get_option('wpgc_auto_resize_images', '1'), '1'); ?> />
                                Tự động resize ảnh lớn để tiết kiệm dung lượng
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_image_max_width">Chiều rộng tối đa ảnh</label>
                    </th>
                    <td>
                        <input type="number" id="wpgc_image_max_width" name="wpgc_image_max_width" 
                               min="100" max="4000" step="100" 
                               value="<?php echo esc_attr(get_option('wpgc_image_max_width', '1920')); ?>" 
                               class="small-text" /> px
                        <p class="description">Chiều rộng tối đa sau khi resize</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="wpgc_image_quality">Chất lượng ảnh</label>
                    </th>
                    <td>
                        <input type="range" id="wpgc_image_quality" name="wpgc_image_quality" 
                               min="50" max="100" step="5" 
                               value="<?php echo esc_attr(get_option('wpgc_image_quality', '85')); ?>" />
                        <span id="wpgc_quality_value">85</span>%
                        <p class="description">Chất lượng ảnh sau khi nén (50-100%)</p>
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

.wpgc-file-thumbnail {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #ddd;
}

.wpgc-file-type-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.wpgc-type-image {
    background: #d4edda;
    color: #155724;
}

.wpgc-type-video {
    background: #d1ecf1;
    color: #0c5460;
}

.wpgc-type-document {
    background: #fff3cd;
    color: #856404;
}

#wpgc_quality_value {
    font-weight: bold;
    color: #0073aa;
    margin-left: 10px;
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

.wpgc-file-preview {
    text-align: center;
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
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
    loadFileStats();
    loadFiles();
    
    // Quality slider
    $('#wpgc_image_quality').on('input', function() {
        $('#wpgc_quality_value').text($(this).val());
    });
    
    // Select all files
    $('#wpgc-select-all').on('change', function() {
        $('.wpgc-file-checkbox').prop('checked', $(this).is(':checked'));
    });
    
    // Filter files
    $('#wpgc-filter-apply').on('click', function() {
        currentPage = 1;
        loadFiles();
    });
    
    // Clear filter
    $('#wpgc-filter-clear').on('click', function() {
        $('#wpgc-type-filter').val('');
        $('#wpgc-date-filter').val('');
        $('#wpgc-search-filter').val('');
        currentPage = 1;
        loadFiles();
    });
    
    // Bulk delete
    $('#wpgc-bulk-delete').on('click', function() {
        var selectedFiles = $('.wpgc-file-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (selectedFiles.length === 0) {
            alert('Vui lòng chọn file để xóa');
            return;
        }
        
        if (confirm('Bạn có chắc muốn xóa ' + selectedFiles.length + ' file đã chọn?')) {
            bulkDeleteFiles(selectedFiles);
        }
    });
    
    // Pagination
    $('#wpgc-prev-page').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            loadFiles();
        }
    });
    
    $('#wpgc-next-page').on('click', function() {
        currentPage++;
        loadFiles();
    });
    
    // Save file settings
    $('#wpgc-file-settings-form').on('submit', function(e) {
        e.preventDefault();
        saveFileSettings();
    });
    
    function loadFileStats() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_file_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    $('#wpgc-today-uploads').text(stats.today);
                    $('#wpgc-week-uploads').text(stats.week);
                    $('#wpgc-month-uploads').text(stats.month);
                    $('#wpgc-total-uploads').text(stats.total);
                    $('#wpgc-total-size').text(stats.total_size);
                    $('#wpgc-avg-size').text(stats.avg_size);
                    $('#wpgc-largest-file').text(stats.largest_file);
                    $('#wpgc-popular-type').text(stats.popular_type);
                }
            }
        });
    }
    
    function loadFiles() {
        var filters = {
            type: $('#wpgc-type-filter').val(),
            date: $('#wpgc-date-filter').val(),
            search: $('#wpgc-search-filter').val(),
            page: currentPage,
            per_page: itemsPerPage
        };
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_files',
                nonce: wpgc_admin.nonce,
                filters: filters
            },
            success: function(response) {
                if (response.success) {
                    displayFiles(response.data.files);
                    updatePagination(response.data.pagination);
                } else {
                    $('#wpgc-files-tbody').html('<tr><td colspan="8">Không có dữ liệu</td></tr>');
                }
            }
        });
    }
    
    function displayFiles(files) {
        var html = '';
        if (files && files.length > 0) {
            files.forEach(function(file) {
                html += '<tr>';
                html += '<td><input type="checkbox" class="wpgc-file-checkbox" value="' + file.id + '"></td>';
                html += '<td><img src="' + file.thumbnail + '" class="wpgc-file-thumbnail" alt="' + file.filename + '"></td>';
                html += '<td>' + file.filename + '</td>';
                html += '<td><span class="wpgc-file-type-badge wpgc-type-' + file.type + '">' + getTypeText(file.type) + '</span></td>';
                html += '<td>' + file.size_formatted + '</td>';
                html += '<td>' + (file.uploader || 'Khách') + '</td>';
                html += '<td>' + file.uploaded_at + '</td>';
                html += '<td>';
                html += '<button class="button button-small" onclick="viewFileDetail(' + file.id + ')">Xem</button> ';
                html += '<button class="button button-small button-danger" onclick="deleteFile(' + file.id + ')">Xóa</button>';
                html += '</td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="8">Không có dữ liệu</td></tr>';
        }
        $('#wpgc-files-tbody').html(html);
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
            'image': 'Hình ảnh',
            'video': 'Video',
            'document': 'Tài liệu'
        };
        return typeMap[type] || type;
    }
    
    function bulkDeleteFiles(fileIds) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_bulk_delete_files',
                nonce: wpgc_admin.nonce,
                file_ids: fileIds
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Đã xóa ' + fileIds.length + ' file thành công!', 'success');
                    loadFiles();
                    loadFileStats();
                } else {
                    showNotice('Có lỗi xảy ra khi xóa file.', 'error');
                }
            }
        });
    }
    
    function saveFileSettings() {
        var formData = $('#wpgc-file-settings-form').serialize();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_file_settings',
                nonce: wpgc_admin.nonce,
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Cài đặt upload đã được lưu thành công!', 'success');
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
    
    // Global functions for file actions
    window.viewFileDetail = function(id) {
        // Show file detail modal
        showFileDetailModal(id);
    };
    
    window.deleteFile = function(id) {
        if (confirm('Bạn có chắc muốn xóa file này?')) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_delete_file',
                    nonce: wpgc_admin.nonce,
                    file_id: id
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Đã xóa file thành công!', 'success');
                        loadFiles();
                        loadFileStats();
                    } else {
                        showNotice('Có lỗi xảy ra khi xóa file: ' + (response.message || 'Lỗi không xác định'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotice('Lỗi kết nối khi xóa file: ' + error, 'error');
                }
            });
        }
    };
    
    function showFileDetailModal(fileId) {
        // Get file details via AJAX
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_file_detail',
                nonce: wpgc_admin.nonce,
                file_id: fileId
            },
            success: function(response) {
                if (response.success) {
                    var file = response.data;
                    var modalHtml = `
                        <div id="file-detail-modal" class="wpgc-modal-overlay">
                            <div class="wpgc-modal">
                                <div class="wpgc-modal-header">
                                    <h3>📁 Chi tiết file</h3>
                                    <button type="button" class="wpgc-modal-close" onclick="closeFileDetailModal()">&times;</button>
                                </div>
                                <div class="wpgc-modal-body">
                                    <div class="wpgc-file-preview">
                                        <img src="${file.thumbnail}" alt="${file.filename}" style="max-width: 100%; max-height: 300px;">
                                    </div>
                                    <table class="wpgc-detail-table">
                                        <tr><th>Tên file:</th><td>${file.filename}</td></tr>
                                        <tr><th>Loại:</th><td><span class="wpgc-file-type-badge wpgc-type-${file.type}">${getTypeText(file.type)}</span></td></tr>
                                        <tr><th>Kích thước:</th><td>${file.size_formatted}</td></tr>
                                        <tr><th>Upload bởi:</th><td>${file.uploader}</td></tr>
                                        <tr><th>Ngày upload:</th><td>${file.uploaded_at}</td></tr>
                                        <tr><th>Đường dẫn:</th><td><code>${file.file_path || 'N/A'}</code></td></tr>
                                    </table>
                                </div>
                                <div class="wpgc-modal-footer">
                                    <button type="button" class="button button-secondary" onclick="closeFileDetailModal()">Đóng</button>
                                    <button type="button" class="button button-primary" onclick="downloadFile(${file.id})">Tải xuống</button>
                                    <button type="button" class="button button-danger" onclick="deleteFile(${file.id}); closeFileDetailModal();">Xóa</button>
                                </div>
                            </div>
                        </div>
                    `;
                    $('body').append(modalHtml);
                } else {
                    showNotice('Không thể tải chi tiết file: ' + (response.message || 'Lỗi không xác định'), 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotice('Lỗi kết nối khi tải chi tiết file: ' + error, 'error');
            }
        });
    }
    
    window.closeFileDetailModal = function() {
        $('#file-detail-modal').remove();
    };
    
    window.downloadFile = function(fileId) {
        // Implement file download
        showNotice('Tính năng tải xuống đang được phát triển!', 'info');
    };
});
</script>
