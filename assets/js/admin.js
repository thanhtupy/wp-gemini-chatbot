jQuery(document).ready(function($) {
    'use strict';
    
    // Initialize admin functionality
    initAdmin();
    
    function initAdmin() {
        // Settings form handling
        handleSettingsForm();
        
        // Dashboard widgets
        initDashboardWidgets();
        
        // Test functionality
        initTestFeatures();
    }
    
    function handleSettingsForm() {
        $('#wpgc-settings-form').on('submit', function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            var submitBtn = $(this).find('input[type="submit"]');
            var originalText = submitBtn.val();
            
            submitBtn.val('Đang lưu...').prop('disabled', true);
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'wpgc_save_settings',
                    nonce: wpgc_admin.nonce,
                    form_data: formData
                },
                success: function(response) {
                    if (response.success) {
                        showNotice('Cài đặt đã được lưu thành công!', 'success');
                    } else {
                        showNotice('Có lỗi xảy ra khi lưu cài đặt.', 'error');
                    }
                },
                error: function() {
                    showNotice('Có lỗi xảy ra khi lưu cài đặt.', 'error');
                },
                complete: function() {
                    submitBtn.val(originalText).prop('disabled', false);
                }
            });
        });
    }
    
    function initDashboardWidgets() {
        // Refresh stats
        $('.wpgc-refresh-stats').on('click', function() {
            refreshDashboardStats();
        });
        
        // Export data
        $('.wpgc-export-data').on('click', function() {
            var type = $(this).data('type');
            exportData(type);
        });
    }
    
    function initTestFeatures() {
        // Test RAG
        $('#wpgc-test-rag').on('click', function() {
            testRAG();
        });
        
        // Test Telegram
        $('#wpgc-test-telegram').on('click', function() {
            testTelegram();
        });
        
        // Test AI
        $('#wpgc-test-ai').on('click', function() {
            testAI();
        });
    }
    
    function refreshDashboardStats() {
        var statsContainer = $('.wpgc-stats-container');
        statsContainer.addClass('loading');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    updateStatsDisplay(response.data);
                }
            },
            complete: function() {
                statsContainer.removeClass('loading');
            }
        });
    }
    
    function updateStatsDisplay(stats) {
        $('.wpgc-total-chats').text(stats.total_chats || 0);
        $('.wpgc-total-bookings').text(stats.total_bookings || 0);
        $('.wpgc-conversion-rate').text((stats.conversion_rate || 0) + '%');
        $('.wpgc-avg-response-time').text(stats.avg_response_time || 'N/A');
    }
    
    function exportData(type) {
        var url = wpgc_admin.ajax_url + '?action=wpgc_export_data&type=' + type + '&nonce=' + wpgc_admin.nonce;
        window.open(url, '_blank');
    }
    
    function testRAG() {
        var question = $('#wpgc-test-question').val();
        if (!question) {
            showNotice('Vui lòng nhập câu hỏi để test.', 'warning');
            return;
        }
        
        var testBtn = $('#wpgc-test-rag');
        var originalText = testBtn.text();
        testBtn.text('Đang test...').prop('disabled', true);
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_rag',
                nonce: wpgc_admin.nonce,
                question: question
            },
            success: function(response) {
                if (response.success) {
                    displayRAGResults(response.data);
                } else {
                    showNotice('Có lỗi xảy ra khi test RAG.', 'error');
                }
            },
            complete: function() {
                testBtn.text(originalText).prop('disabled', false);
            }
        });
    }
    
    function displayRAGResults(data) {
        var resultsContainer = $('#wpgc-rag-results');
        var html = '<h4>Kết quả tìm kiếm:</h4>';
        
        if (data.chunks && data.chunks.length > 0) {
            data.chunks.forEach(function(chunk, index) {
                html += '<div class="wpgc-chunk-result">';
                html += '<h5>Đoạn ' + (index + 1) + '</h5>';
                html += '<p>' + chunk.content + '</p>';
                html += '<small>Nguồn: ' + chunk.source + '</small>';
                html += '</div>';
            });
        } else {
            html += '<p>Không tìm thấy kết quả phù hợp.</p>';
        }
        
        resultsContainer.html(html);
    }
    
    function testTelegram() {
        var testBtn = $('#wpgc-test-telegram');
        var originalText = testBtn.text();
        testBtn.text('Đang gửi...').prop('disabled', true);
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_telegram',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Tin nhắn test đã được gửi thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi gửi tin nhắn test.', 'error');
                }
            },
            complete: function() {
                testBtn.text(originalText).prop('disabled', false);
            }
        });
    }
    
    function testAI() {
        var testBtn = $('#wpgc-test-ai');
        var originalText = testBtn.text();
        testBtn.text('Đang test...').prop('disabled', true);
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_test_ai',
                nonce: wpgc_admin.nonce,
                message: 'Xin chào, bạn có thể giúp tôi không?'
            },
            success: function(response) {
                if (response.success) {
                    showNotice('AI hoạt động bình thường!', 'success');
                    console.log('AI Response:', response.data);
                } else {
                    showNotice('Có lỗi xảy ra khi test AI.', 'error');
                }
            },
            complete: function() {
                testBtn.text(originalText).prop('disabled', false);
            }
        });
    }
    
    function showNotice(message, type) {
        var noticeClass = 'notice-' + type;
        var notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');
        
        $('.wrap h1').after(notice);
        
        // Auto dismiss after 5 seconds
        setTimeout(function() {
            notice.fadeOut();
        }, 5000);
    }
    
    // Utility functions
    function formatDate(dateString) {
        var date = new Date(dateString);
        return date.toLocaleDateString('vi-VN');
    }
    
    function formatTime(dateString) {
        var date = new Date(dateString);
        return date.toLocaleTimeString('vi-VN');
    }
});
