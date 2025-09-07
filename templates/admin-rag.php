<div class="wrap">
    <h1>🔍 RAG Management</h1>
    
    <div class="wpgc-admin-section">
        <h2>Quản lý chỉ mục nội dung</h2>
        <p>RAG (Retrieval-Augmented Generation) giúp AI trả lời chính xác hơn dựa trên nội dung website của bạn.</p>
        
        <div class="wpgc-stats-grid">
            <div class="wpgc-stat-card">
                <h3>📊 Thống kê chỉ mục</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tổng số chunk:</span>
                    <span class="wpgc-stat-value" id="wpgc-total-chunks">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Posts được index:</span>
                    <span class="wpgc-stat-value" id="wpgc-indexed-posts">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Pages được index:</span>
                    <span class="wpgc-stat-value" id="wpgc-indexed-pages">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Cập nhật lần cuối:</span>
                    <span class="wpgc-stat-value" id="wpgc-last-update">Đang tải...</span>
                </div>
            </div>
            
            <div class="wpgc-stat-card">
                <h3>⚡ Hiệu suất tìm kiếm</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Thời gian tìm kiếm TB:</span>
                    <span class="wpgc-stat-value" id="wpgc-avg-search-time">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Độ chính xác:</span>
                    <span class="wpgc-stat-value" id="wpgc-search-accuracy">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Số lần tìm kiếm hôm nay:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-searches">Đang tải...</span>
                </div>
            </div>
        </div>
        
        <div class="wpgc-actions-section">
            <h3>🛠️ Thao tác</h3>
            <div class="wpgc-action-buttons">
                <button type="button" id="wpgc-reindex-all" class="button button-primary">
                    <span class="dashicons dashicons-update"></span> Re-index toàn bộ
                </button>
                <button type="button" id="wpgc-reindex-posts" class="button button-secondary">
                    <span class="dashicons dashicons-admin-post"></span> Re-index Posts
                </button>
                <button type="button" id="wpgc-reindex-pages" class="button button-secondary">
                    <span class="dashicons dashicons-admin-page"></span> Re-index Pages
                </button>
                <button type="button" id="wpgc-clear-index" class="button button-danger">
                    <span class="dashicons dashicons-trash"></span> Xóa chỉ mục
                </button>
            </div>
            
            <div id="wpgc-reindex-progress" class="wpgc-progress-container" style="display: none;">
                <div class="wpgc-progress-bar">
                    <div class="wpgc-progress-fill"></div>
                </div>
                <div class="wpgc-progress-text">Đang xử lý...</div>
            </div>
        </div>
        
        <div class="wpgc-test-section">
            <h3>🧪 Test tìm kiếm</h3>
            <div class="wpgc-test-form">
                <input type="text" id="wpgc-test-query" placeholder="Nhập câu hỏi để test..." class="regular-text">
                <button type="button" id="wpgc-test-search" class="button button-secondary">
                    <span class="dashicons dashicons-search"></span> Tìm kiếm
                </button>
            </div>
            
            <div id="wpgc-test-results" class="wpgc-test-results" style="display: none;">
                <h4>Kết quả tìm kiếm:</h4>
                <div id="wpgc-search-results"></div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📋 Cài đặt RAG</h2>
        <form id="wpgc-rag-settings-form">
            <?php wp_nonce_field('wpgc_rag_settings_nonce', 'wpgc_rag_nonce'); ?>
            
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
            
            <p class="submit">
                <input type="submit" name="submit" id="submit" class="button button-primary" value="Lưu cài đặt RAG">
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

.wpgc-actions-section {
    margin: 30px 0;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
}

.wpgc-action-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 15px 0;
}

.wpgc-progress-container {
    margin: 20px 0;
}

.wpgc-progress-bar {
    width: 100%;
    height: 20px;
    background: #f0f0f0;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 10px;
}

.wpgc-progress-fill {
    height: 100%;
    background: #0073aa;
    width: 0%;
    transition: width 0.3s ease;
}

.wpgc-progress-text {
    text-align: center;
    font-weight: bold;
    color: #0073aa;
}

.wpgc-test-section {
    margin: 30px 0;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
}

.wpgc-test-form {
    display: flex;
    gap: 10px;
    margin: 15px 0;
}

.wpgc-test-results {
    margin-top: 20px;
    padding: 15px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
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
</style>

<script>
jQuery(document).ready(function($) {
    // Load stats on page load
    loadRAGStats();
    
    // Reindex all
    $('#wpgc-reindex-all').on('click', function() {
        if (confirm('Bạn có chắc muốn re-index toàn bộ nội dung? Quá trình này có thể mất vài phút.')) {
            startReindex('all');
        }
    });
    
    // Reindex posts
    $('#wpgc-reindex-posts').on('click', function() {
        if (confirm('Bạn có chắc muốn re-index tất cả posts?')) {
            startReindex('posts');
        }
    });
    
    // Reindex pages
    $('#wpgc-reindex-pages').on('click', function() {
        if (confirm('Bạn có chắc muốn re-index tất cả pages?')) {
            startReindex('pages');
        }
    });
    
    // Clear index
    $('#wpgc-clear-index').on('click', function() {
        if (confirm('⚠️ CẢNH BÁO: Bạn có chắc muốn xóa toàn bộ chỉ mục? Hành động này không thể hoàn tác!')) {
            clearIndex();
        }
    });
    
    // Test search
    $('#wpgc-test-search').on('click', function() {
        var query = $('#wpgc-test-query').val();
        if (query.trim()) {
            testSearch(query);
        } else {
            alert('Vui lòng nhập câu hỏi để test');
        }
    });
    
    // Save RAG settings
    $('#wpgc-rag-settings-form').on('submit', function(e) {
        e.preventDefault();
        saveRAGSettings();
    });
    
    function loadRAGStats() {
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
                    $('#wpgc-total-chunks').text(stats.total_chunks);
                    $('#wpgc-indexed-posts').text(stats.indexed_posts);
                    $('#wpgc-indexed-pages').text(stats.indexed_pages);
                    $('#wpgc-last-update').text(stats.last_update);
                    $('#wpgc-avg-search-time').text(stats.avg_search_time + 'ms');
                    $('#wpgc-search-accuracy').text(stats.search_accuracy + '%');
                    $('#wpgc-today-searches').text(stats.today_searches);
                }
            }
        });
    }
    
    function startReindex(type) {
        var btn = $('#wpgc-reindex-' + type);
        var originalText = btn.text();
        btn.prop('disabled', true).text('Đang reindex...');
        
        $('#wpgc-reindex-progress').show();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_start_reindex',
                nonce: wpgc_admin.nonce,
                type: type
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
                    $('.wpgc-progress-text').text('Trạng thái: ' + status.status);
                    if (status.progress) {
                        $('.wpgc-progress-fill').css('width', status.progress + '%');
                        $('.wpgc-progress-text').text('Tiến độ: ' + status.progress + '%');
                    }
                    
                    if (status.status === 'completed') {
                        setTimeout(function() {
                            $('#wpgc-reindex-progress').hide();
                            loadRAGStats();
                            showNotice('Reindex hoàn thành!', 'success');
                        }, 2000);
                    } else {
                        setTimeout(checkReindexStatus, 2000);
                    }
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
                    loadRAGStats();
                } else {
                    showNotice('Có lỗi xảy ra khi xóa chỉ mục.', 'error');
                }
            }
        });
    }
    
    function testSearch(query) {
        var btn = $('#wpgc-test-search');
        var originalText = btn.text();
        btn.prop('disabled', true).text('Đang tìm...');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_rag',
                nonce: wpgc_admin.nonce,
                question: query
            },
            success: function(response) {
                if (response.success) {
                    displaySearchResults(response.data.chunks);
                } else {
                    showNotice('Có lỗi xảy ra khi test tìm kiếm.', 'error');
                }
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    }
    
    function displaySearchResults(chunks) {
        var resultsHtml = '';
        if (chunks && chunks.length > 0) {
            chunks.forEach(function(chunk, index) {
                resultsHtml += '<div class="wpgc-chunk-result">';
                resultsHtml += '<h5>Kết quả ' + (index + 1) + ' (Điểm: ' + chunk.score + ')</h5>';
                resultsHtml += '<p><strong>Nguồn:</strong> ' + chunk.source + '</p>';
                resultsHtml += '<p><strong>Nội dung:</strong> ' + chunk.content + '</p>';
                resultsHtml += '</div>';
            });
        } else {
            resultsHtml = '<p>Không tìm thấy kết quả nào.</p>';
        }
        
        $('#wpgc-search-results').html(resultsHtml);
        $('#wpgc-test-results').show();
    }
    
    function saveRAGSettings() {
        var formData = $('#wpgc-rag-settings-form').serialize();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_save_rag_settings',
                nonce: wpgc_admin.nonce,
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Cài đặt RAG đã được lưu thành công!', 'success');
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
});
</script>
