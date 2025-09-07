<?php
/**
 * WP Gemini Chatbot Dashboard Template - NEW VERSION
 */
?>
<!-- Force HTTPS for admin-ajax.php -->
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
<div class="wrap">
    <h1>🤖 WP Gemini Chatbot Dashboard</h1>
    
    <!-- Quick Stats Overview -->
    <div class="wpgc-dashboard-stats">
        <div class="wpgc-stat-card">
            <div class="wpgc-stat-icon">💬</div>
            <div class="wpgc-stat-content">
                <h3 id="wpgc-total-chats">Đang tải...</h3>
                <p>Cuộc hội thoại hôm nay</p>
            </div>
        </div>
        
        <div class="wpgc-stat-card">
            <div class="wpgc-stat-icon">📅</div>
            <div class="wpgc-stat-content">
                <h3 id="wpgc-total-bookings">Đang tải...</h3>
                <p>Lịch hẹn hôm nay</p>
            </div>
        </div>
        
        <div class="wpgc-stat-card">
            <div class="wpgc-stat-icon">📁</div>
            <div class="wpgc-stat-content">
                <h3 id="wpgc-total-files">Đang tải...</h3>
                <p>File đã upload</p>
            </div>
        </div>
        
        <div class="wpgc-stat-card">
            <div class="wpgc-stat-icon">🛡️</div>
            <div class="wpgc-stat-content">
                <h3 id="wpgc-safety-issues">Đang tải...</h3>
                <p>Vấn đề an toàn</p>
            </div>
        </div>
    </div>
    
    <!-- System Status -->
    <div class="wpgc-dashboard-section">
        <h2>📊 Trạng thái hệ thống</h2>
        <div class="wpgc-status-grid">
            <div class="wpgc-status-item">
                <div class="wpgc-status-header">
                    <span class="wpgc-status-icon">🔑</span>
                    <span class="wpgc-status-title">API Status</span>
                </div>
                <div class="wpgc-status-content" id="wpgc-api-status">
                    <span class="wpgc-status-indicator loading"></span>
                    <span class="wpgc-status-text">Đang kiểm tra...</span>
                </div>
            </div>
            
            <div class="wpgc-status-item">
                <div class="wpgc-status-header">
                    <span class="wpgc-status-icon">🤖</span>
                    <span class="wpgc-status-title">AI Model</span>
                </div>
                <div class="wpgc-status-content" id="wpgc-model-status">
                    <span class="wpgc-status-indicator loading"></span>
                    <span class="wpgc-status-text">Đang kiểm tra...</span>
                </div>
            </div>
            
            <div class="wpgc-status-item">
                <div class="wpgc-status-header">
                    <span class="wpgc-status-icon">📡</span>
                    <span class="wpgc-status-title">Telegram</span>
                </div>
                <div class="wpgc-status-content" id="wpgc-telegram-status">
                    <span class="wpgc-status-indicator loading"></span>
                    <span class="wpgc-status-text">Đang kiểm tra...</span>
                </div>
            </div>
            
            <div class="wpgc-status-item">
                <div class="wpgc-status-header">
                    <span class="wpgc-status-icon">🔍</span>
                    <span class="wpgc-status-title">RAG Index</span>
                </div>
                <div class="wpgc-status-content" id="wpgc-rag-status">
                    <span class="wpgc-status-indicator loading"></span>
                    <span class="wpgc-status-text">Đang kiểm tra...</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="wpgc-dashboard-section">
        <h2>📈 Hoạt động gần đây</h2>
        <div class="wpgc-activity-tabs">
            <button class="wpgc-tab-button active" data-tab="chats">💬 Chats</button>
            <button class="wpgc-tab-button" data-tab="bookings">📅 Bookings</button>
            <button class="wpgc-tab-button" data-tab="files">📁 Files</button>
            <button class="wpgc-tab-button" data-tab="safety">🛡️ Safety</button>
        </div>
        
        <div class="wpgc-tab-content active" id="chats-tab">
            <div class="wpgc-activity-list" id="wpgc-recent-chats">
                <div class="wpgc-loading">Đang tải...</div>
            </div>
        </div>
        
        <div class="wpgc-tab-content" id="bookings-tab">
            <div class="wpgc-activity-list" id="wpgc-recent-bookings">
                <div class="wpgc-loading">Đang tải...</div>
            </div>
        </div>
        
        <div class="wpgc-tab-content" id="files-tab">
            <div class="wpgc-activity-list" id="wpgc-recent-files">
                <div class="wpgc-loading">Đang tải...</div>
            </div>
        </div>
        
        <div class="wpgc-tab-content" id="safety-tab">
            <div class="wpgc-activity-list" id="wpgc-recent-safety">
                <div class="wpgc-loading">Đang tải...</div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="wpgc-dashboard-section">
        <h2>⚡ Thao tác nhanh</h2>
        <div class="wpgc-quick-actions">
            <a href="admin.php?page=wp-gemini-chatbot-settings" class="wpgc-action-card">
                <span class="wpgc-action-icon">⚙️</span>
                <span class="wpgc-action-title">Cài đặt</span>
                <span class="wpgc-action-desc">Cấu hình plugin</span>
            </a>
            
            <a href="admin.php?page=wp-gemini-chatbot-rag" class="wpgc-action-card">
                <span class="wpgc-action-icon">🔍</span>
                <span class="wpgc-action-title">RAG Management</span>
                <span class="wpgc-action-desc">Quản lý chỉ mục</span>
            </a>
            
            <a href="admin.php?page=wp-gemini-chatbot-safety" class="wpgc-action-card">
                <span class="wpgc-action-icon">🛡️</span>
                <span class="wpgc-action-title">Safety & Handoff</span>
                <span class="wpgc-action-desc">Quản lý an toàn</span>
            </a>
            
            <a href="admin.php?page=wp-gemini-chatbot-bookings" class="wpgc-action-card">
                <span class="wpgc-action-icon">📅</span>
                <span class="wpgc-action-title">Bookings</span>
                <span class="wpgc-action-desc">Quản lý lịch hẹn</span>
            </a>
            
            <a href="admin.php?page=wp-gemini-chatbot-files" class="wpgc-action-card">
                <span class="wpgc-action-icon">📁</span>
                <span class="wpgc-action-title">File Upload</span>
                <span class="wpgc-action-desc">Quản lý file</span>
            </a>
            
            <a href="admin.php?page=wp-gemini-chatbot-analytics" class="wpgc-action-card">
                <span class="wpgc-action-icon">📊</span>
                <span class="wpgc-action-title">Analytics</span>
                <span class="wpgc-action-desc">Phân tích dữ liệu</span>
            </a>
            
            <a href="admin.php?page=wp-gemini-chatbot-telegram" class="wpgc-action-card">
                <span class="wpgc-action-icon">📡</span>
                <span class="wpgc-action-title">Telegram</span>
                <span class="wpgc-action-desc">Quản lý thông báo</span>
            </a>
            
            <button class="wpgc-action-card" id="wpgc-test-chat">
                <span class="wpgc-action-icon">🧪</span>
                <span class="wpgc-action-title">Test Chat</span>
                <span class="wpgc-action-desc">Kiểm tra AI</span>
            </button>
            
            <button class="wpgc-action-card" id="wpgc-test-ajax">
                <span class="wpgc-action-icon">🔧</span>
                <span class="wpgc-action-title">Test AJAX</span>
                <span class="wpgc-action-desc">Kiểm tra kết nối</span>
            </button>
        </div>
    </div>
    
    <!-- Performance Metrics -->
    <div class="wpgc-dashboard-section">
        <h2>📈 Hiệu suất</h2>
        <div class="wpgc-performance-grid">
            <div class="wpgc-performance-card">
                <h4>Thời gian phản hồi AI</h4>
                <div class="wpgc-performance-value" id="wpgc-ai-response-time">Đang tải...</div>
                <div class="wpgc-performance-chart" id="wpgc-response-time-chart">
                    <div class="wpgc-chart-placeholder">📊 Biểu đồ thời gian phản hồi</div>
                </div>
            </div>
            
            <div class="wpgc-performance-card">
                <h4>Tỷ lệ chuyển đổi</h4>
                <div class="wpgc-performance-value" id="wpgc-conversion-rate">Đang tải...</div>
                <div class="wpgc-performance-chart" id="wpgc-conversion-chart">
                    <div class="wpgc-chart-placeholder">📈 Biểu đồ tỷ lệ chuyển đổi</div>
                </div>
            </div>
            
            <div class="wpgc-performance-card">
                <h4>Độ chính xác RAG</h4>
                <div class="wpgc-performance-value" id="wpgc-rag-accuracy">Đang tải...</div>
                <div class="wpgc-performance-chart" id="wpgc-accuracy-chart">
                    <div class="wpgc-chart-placeholder">🎯 Biểu đồ độ chính xác</div>
                </div>
            </div>
            
            <div class="wpgc-performance-card">
                <h4>Lượng truy cập</h4>
                <div class="wpgc-performance-value" id="wpgc-traffic">Đang tải...</div>
                <div class="wpgc-performance-chart" id="wpgc-traffic-chart">
                    <div class="wpgc-chart-placeholder">📊 Biểu đồ lượng truy cập</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.wpgc-dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.wpgc-stat-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}

.wpgc-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.wpgc-stat-icon {
    font-size: 2.5em;
    margin-right: 15px;
}

.wpgc-stat-content h3 {
    margin: 0;
    font-size: 1.8em;
    color: #0073aa;
    font-weight: bold;
}

.wpgc-stat-content p {
    margin: 5px 0 0 0;
    color: #666;
    font-size: 0.9em;
}

.wpgc-dashboard-section {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 25px;
    margin: 20px 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.wpgc-dashboard-section h2 {
    margin-top: 0;
    color: #0073aa;
    border-bottom: 2px solid #0073aa;
    padding-bottom: 10px;
}

.wpgc-status-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.wpgc-status-item {
    background: #f9f9f9;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 15px;
}

.wpgc-status-header {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.wpgc-status-icon {
    font-size: 1.5em;
    margin-right: 10px;
}

.wpgc-status-title {
    font-weight: bold;
    color: #333;
}

.wpgc-status-content {
    display: flex;
    align-items: center;
}

.wpgc-status-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 10px;
}

.wpgc-status-indicator.success {
    background: #46b450;
}

.wpgc-status-indicator.error {
    background: #dc3232;
}

.wpgc-status-indicator.warning {
    background: #ffb900;
}

.wpgc-status-indicator.loading {
    background: #0073aa;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.wpgc-activity-tabs {
    display: flex;
    border-bottom: 2px solid #eee;
    margin-bottom: 20px;
}

.wpgc-tab-button {
    background: none;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}

.wpgc-tab-button.active {
    border-bottom-color: #0073aa;
    color: #0073aa;
    font-weight: bold;
}

.wpgc-tab-content {
    display: none;
}

.wpgc-tab-content.active {
    display: block;
}

.wpgc-activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.wpgc-activity-item {
    display: flex;
    align-items: center;
    padding: 12px;
    border-bottom: 1px solid #eee;
    transition: background-color 0.2s ease;
}

.wpgc-activity-item:hover {
    background: #f9f9f9;
}

.wpgc-activity-icon {
    font-size: 1.2em;
    margin-right: 12px;
    width: 20px;
    text-align: center;
}

.wpgc-activity-content {
    flex: 1;
}

.wpgc-activity-title {
    font-weight: bold;
    color: #333;
    margin-bottom: 2px;
}

.wpgc-activity-desc {
    font-size: 0.9em;
    color: #666;
}

.wpgc-activity-time {
    font-size: 0.8em;
    color: #999;
    margin-left: 10px;
}

.wpgc-quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.wpgc-action-card {
    background: #f9f9f9;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    text-decoration: none;
    color: inherit;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.wpgc-action-card:hover {
    background: #0073aa;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.wpgc-action-icon {
    font-size: 2em;
    display: block;
    margin-bottom: 10px;
}

.wpgc-action-title {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
}

.wpgc-action-desc {
    font-size: 0.9em;
    opacity: 0.8;
}

.wpgc-performance-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.wpgc-performance-card {
    background: #f9f9f9;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.wpgc-performance-card h4 {
    margin: 0 0 15px 0;
    color: #333;
}

.wpgc-performance-value {
    font-size: 1.5em;
    font-weight: bold;
    color: #0073aa;
    margin-bottom: 15px;
}

.wpgc-performance-chart {
    height: 60px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wpgc-chart-placeholder {
    color: #999;
    font-size: 0.8em;
    text-align: center;
    font-style: italic;
}

.wpgc-loading {
    text-align: center;
    padding: 40px;
    color: #666;
    font-style: italic;
}

@media (max-width: 768px) {
    .wpgc-dashboard-stats {
        grid-template-columns: 1fr;
    }
    
    .wpgc-status-grid {
        grid-template-columns: 1fr;
    }
    
    .wpgc-quick-actions {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .wpgc-performance-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Define admin variables
var wpgc_admin = {
    nonce: '<?php echo wp_create_nonce('wpgc_admin_nonce'); ?>',
    ajax_url: '<?php echo admin_url('admin-ajax.php', 'https'); ?>'
};

// Fix mixed content issue by using protocol-relative URL
var originalAjaxUrl = wpgc_admin.ajax_url;
console.log('Current protocol:', window.location.protocol);
console.log('AJAX URL before fix:', originalAjaxUrl);

// Force HTTPS for admin-ajax.php
if (window.location.protocol === 'https:') {
    wpgc_admin.ajax_url = wpgc_admin.ajax_url.replace('http:', 'https:');
    console.log('AJAX URL after HTTPS fix:', wpgc_admin.ajax_url);
}

// Additional fix: Force HTTPS for all admin URLs
if (window.location.protocol === 'https:') {
    // Fix admin-ajax.php
    if (wpgc_admin.ajax_url.includes('http:')) {
        wpgc_admin.ajax_url = wpgc_admin.ajax_url.replace('http:', 'https:');
    }
    
    // Fix any other HTTP URLs
    var allLinks = document.querySelectorAll('a[href^="http:"]');
    allLinks.forEach(function(link) {
        link.href = link.href.replace('http:', 'https:');
    });
    
    console.log('All HTTP URLs converted to HTTPS');
}

// Debug nonce - Remove PHP console.log to prevent header issues
console.log('Nonce created:', wpgc_admin.nonce);
console.log('Current user ID:', <?php echo get_current_user_id(); ?>);
console.log('Can manage options:', <?php echo current_user_can('manage_options') ? 'true' : 'false'; ?>);

jQuery(document).ready(function($) {
    // Load dashboard data
    loadDashboardData();
    
    // Tab switching
    $('.wpgc-tab-button').on('click', function() {
        $('.wpgc-tab-button').removeClass('active');
        $('.wpgc-tab-content').removeClass('active');
        
        $(this).addClass('active');
        $('#' + $(this).data('tab') + '-tab').addClass('active');
        
        // Load tab data
        loadTabData($(this).data('tab'));
    });
    
    // Test chat button
    $('#wpgc-test-chat').on('click', function() {
        testChat();
    });
    
    // Test AJAX button
    $('#wpgc-test-ajax').on('click', function() {
        testAjax();
    });
    
    function loadDashboardData() {
        // Load quick stats
        loadQuickStats();
        
        // Load system status
        loadSystemStatus();
        
        // Load initial tab data
        loadTabData('chats');
    }
    
    function loadQuickStats() {
        console.log('Loading dashboard stats...');
        
        // Use wpgc_admin.ajax_url for consistency
        var ajaxUrl = wpgc_admin.ajax_url;
        console.log('AJAX URL:', ajaxUrl);
        console.log('Nonce:', wpgc_admin.nonce);
        
        // Show loading state
        $('#wpgc-total-chats').text('Đang tải...');
        $('#wpgc-total-bookings').text('Đang tải...');
        $('#wpgc-total-files').text('Đang tải...');
        $('#wpgc-safety-issues').text('Đang tải...');
        $('#wpgc-ai-response-time').text('Đang tải...');
        $('#wpgc-conversion-rate').text('Đang tải...');
        $('#wpgc-rag-accuracy').text('Đang tải...');
        $('#wpgc-traffic').text('Đang tải...');
        
        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'wpgc_get_dashboard_stats',
                nonce: wpgc_admin.nonce
            },
            timeout: 10000, // 10 second timeout
            success: function(response) {
                console.log('Dashboard stats response:', response);
                
                if (response.success) {
                    var stats = response.data;
                    
                    // Update quick stats
                    $('#wpgc-total-chats').text(stats.total_chats || '0');
                    $('#wpgc-total-bookings').text(stats.total_bookings || '0');
                    $('#wpgc-total-files').text(stats.total_files || '0');
                    $('#wpgc-safety-issues').text(stats.safety_issues || '0');
                    
                    // Update performance metrics
                    $('#wpgc-ai-response-time').text(stats.ai_response_time || 'N/A');
                    $('#wpgc-conversion-rate').text(stats.conversion_rate || 'N/A');
                    $('#wpgc-rag-accuracy').text(stats.rag_accuracy || 'N/A');
                    $('#wpgc-traffic').text(stats.traffic || '0');
                    
                    console.log('Dashboard stats updated successfully');
                } else {
                    // Handle error
                    console.error('Failed to load dashboard stats:', response.data);
                    $('#wpgc-total-chats').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-total-bookings').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-total-files').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-safety-issues').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-ai-response-time').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-conversion-rate').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-rag-accuracy').text('Lỗi: ' + (response.data || 'Unknown'));
                    $('#wpgc-traffic').text('Lỗi: ' + (response.data || 'Unknown'));
                }
            },
            error: function(xhr, status, error) {
                // Handle AJAX error
                console.error('AJAX error details:');
                console.error('Status:', status);
                console.error('Error:', error);
                console.error('Response Text:', xhr.responseText);
                console.error('Status Code:', xhr.status);
                
                var errorMessage = 'Lỗi kết nối';
                if (status === 'timeout') {
                    errorMessage = 'Hết thời gian chờ';
                } else if (xhr.status === 403) {
                    errorMessage = 'Lỗi quyền truy cập';
                } else if (xhr.status === 500) {
                    errorMessage = 'Lỗi server';
                }
                
                $('#wpgc-total-chats').text(errorMessage);
                $('#wpgc-total-bookings').text(errorMessage);
                $('#wpgc-total-files').text(errorMessage);
                $('#wpgc-safety-issues').text(errorMessage);
                $('#wpgc-ai-response-time').text(errorMessage);
                $('#wpgc-conversion-rate').text(errorMessage);
                $('#wpgc-rag-accuracy').text(errorMessage);
                $('#wpgc-traffic').text(errorMessage);
            }
        });
    }
    
    function loadSystemStatus() {
        // Load system status via AJAX to get real-time data
        $.ajax({
            url: wpgc_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_get_system_status',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var status = response.data;
                    
                    // API Status
                    if (status.api_key) {
                        updateStatus('api', 'success', '✅ API Key đã cấu hình');
                    } else {
                        updateStatus('api', 'error', '❌ Chưa cấu hình API Key');
                    }
                    
                    // Model Status
                    updateStatus('model', 'success', '🤖 ' + (status.ai_model || 'gemini-1.5-flash'));
                    
                    // Telegram Status
                    if (status.telegram_token && status.telegram_chat_id) {
                        updateStatus('telegram', 'success', '✅ Bot đã cấu hình');
                    } else {
                        updateStatus('telegram', 'warning', '⚠️ Chưa cấu hình đầy đủ');
                    }
                    
                    // RAG Status
                    if (status.rag_chunks !== undefined) {
                        updateStatus('rag', 'success', '🔍 ' + status.rag_chunks + ' chunks');
                    }
                } else {
                    // Fallback to manual checking
                    loadSystemStatusFallback();
                }
            },
            error: function() {
                // Fallback to manual checking
                loadSystemStatusFallback();
            }
        });
    }
    
    function loadSystemStatusFallback() {
        // API Status
        var apiKey = getOption('wpgc_gemini_api_key');
        if (apiKey) {
            updateStatus('api', 'success', '✅ API Key đã cấu hình');
        } else {
            updateStatus('api', 'error', '❌ Chưa cấu hình API Key');
        }
        
        // Model Status
        var model = getOption('wpgc_ai_model', 'gemini-1.5-flash');
        updateStatus('model', 'success', '🤖 ' + model);
        
        // Telegram Status
        var telegramToken = getOption('wpgc_telegram_bot_token');
        var telegramChatId = getOption('wpgc_telegram_chat_id');
        if (telegramToken && telegramChatId) {
            updateStatus('telegram', 'success', '✅ Bot đã cấu hình');
        } else {
            updateStatus('telegram', 'warning', '⚠️ Chưa cấu hình đầy đủ');
        }
        
        // RAG Status - Load via AJAX
        $.ajax({
            url: wpgc_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_get_rag_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    updateStatus('rag', 'success', '🔍 ' + stats.total_chunks + ' chunks');
                } else {
                    updateStatus('rag', 'error', '❌ Lỗi tải thống kê');
                }
            }
        });
    }
    
    function updateStatus(type, status, text) {
        var indicator = $('#wpgc-' + type + '-status .wpgc-status-indicator');
        var textElement = $('#wpgc-' + type + '-status .wpgc-status-text');
        
        indicator.removeClass('success error warning loading').addClass(status);
        textElement.text(text);
    }
    
    function loadTabData(tab) {
        var container = $('#' + tab + '-tab .wpgc-activity-list');
        container.html('<div class="wpgc-loading">Đang tải...</div>');
        
        $.ajax({
            url: wpgc_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_get_recent_' + tab,
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    displayActivityData(tab, response.data);
                } else {
                    container.html('<div class="wpgc-loading">Không có dữ liệu</div>');
                }
            }
        });
    }
    
    function displayActivityData(tab, data) {
        var container = $('#' + tab + '-tab .wpgc-activity-list');
        var html = '';
        
        if (data && data.length > 0) {
            data.forEach(function(item) {
                html += '<div class="wpgc-activity-item">';
                html += '<div class="wpgc-activity-icon">' + getActivityIcon(tab, item) + '</div>';
                html += '<div class="wpgc-activity-content">';
                html += '<div class="wpgc-activity-title">' + item.title + '</div>';
                html += '<div class="wpgc-activity-desc">' + item.description + '</div>';
                html += '</div>';
                html += '<div class="wpgc-activity-time">' + item.time + '</div>';
                html += '</div>';
            });
        } else {
            html = '<div class="wpgc-loading">Không có dữ liệu</div>';
        }
        
        container.html(html);
    }
    
    function getActivityIcon(tab, item) {
        var icons = {
            chats: '💬',
            bookings: '📅',
            files: '📁',
            safety: '🛡️'
        };
        return icons[tab] || '📋';
    }
    
    function testAjax() {
        console.log('Testing AJAX connection...');
        console.log('URL:', wpgc_admin.ajax_url);
        console.log('Nonce:', wpgc_admin.nonce);
        
        $.ajax({
            url: wpgc_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_test_ajax',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                console.log('Test AJAX response:', response);
                if (response.success) {
                    alert('✅ Test AJAX thành công!\n\n' + 
                          'Message: ' + response.message + '\n' +
                          'Timestamp: ' + response.timestamp + '\n' +
                          'User ID: ' + response.user_id + '\n' +
                          'Can Manage: ' + response.can_manage);
                } else {
                    alert('❌ Test AJAX thất bại: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Test AJAX error:', {xhr, status, error});
                alert('❌ Test AJAX lỗi kết nối!\n\n' +
                      'Status: ' + status + '\n' +
                      'Error: ' + error + '\n' +
                      'Response: ' + xhr.responseText);
            }
        });
    }
    
    function testChat() {
        var testMessage = 'Xin chào, đây là test từ dashboard';
        
        $.ajax({
            url: wpgc_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_test_chat',
                nonce: wpgc_admin.nonce,
                message: testMessage
            },
            success: function(response) {
                if (response.success) {
                    alert('✅ Test chat thành công!\n\nTin nhắn: ' + testMessage + '\nPhản hồi: ' + response.data);
                } else {
                    alert('❌ Test chat thất bại: ' + response.data);
                }
            }
        });
    }
    
    function getOption(key, defaultValue) {
        // Get option value from WordPress via AJAX
        var value = defaultValue || '';
        
        // For now, we'll use a synchronous approach by getting the values from the page
        // In a real implementation, this should be done via AJAX or server-side rendering
        switch(key) {
            case 'wpgc_gemini_api_key':
                // Check if we have the API key from the page context
                if (typeof wpgc_settings !== 'undefined' && wpgc_settings.api_key) {
                    return wpgc_settings.api_key;
                }
                break;
            case 'wpgc_ai_model':
                if (typeof wpgc_settings !== 'undefined' && wpgc_settings.ai_model) {
                    return wpgc_settings.ai_model;
                }
                break;
            case 'wpgc_telegram_bot_token':
                if (typeof wpgc_settings !== 'undefined' && wpgc_settings.telegram_token) {
                    return wpgc_settings.telegram_token;
                }
                break;
            case 'wpgc_telegram_chat_id':
                if (typeof wpgc_settings !== 'undefined' && wpgc_settings.telegram_chat_id) {
                    return wpgc_settings.telegram_token;
                }
                break;
        }
        
        return value;
    }
    
    // Auto refresh every 30 seconds
    setInterval(function() {
        loadQuickStats();
        loadSystemStatus();
    }, 30000);
});
</script>
