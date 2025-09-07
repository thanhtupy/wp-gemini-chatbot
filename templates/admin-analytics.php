<div class="wrap">
    <h1>📈 Analytics</h1>
    
    <div class="wpgc-admin-section">
        <h2>Thống kê tổng quan</h2>
        <p>Phân tích hiệu suất và tương tác của chatbot với khách hàng.</p>
        
        <div class="wpgc-stats-grid">
            <div class="wpgc-stat-card">
                <h3>📊 Tương tác hôm nay</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tin nhắn:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-messages">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Sessions:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-sessions">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Lịch hẹn:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">File upload:</span>
                    <span class="wpgc-stat-value" id="wpgc-today-uploads">Đang tải...</span>
                </div>
            </div>
            
            <div class="wpgc-stat-card">
                <h3>📈 Tổng quan tháng</h3>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Tin nhắn:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-messages">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Sessions:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-sessions">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">Lịch hẹn:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-bookings">Đang tải...</span>
                </div>
                <div class="wpgc-stat-item">
                    <span class="wpgc-stat-label">File upload:</span>
                    <span class="wpgc-stat-value" id="wpgc-month-uploads">Đang tải...</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📊 Biểu đồ tương tác</h2>
        
        <div class="wpgc-chart-filters">
            <select id="wpgc-chart-period">
                <option value="7">7 ngày qua</option>
                <option value="30" selected>30 ngày qua</option>
                <option value="90">90 ngày qua</option>
            </select>
            <select id="wpgc-chart-type">
                <option value="messages">Tin nhắn</option>
                <option value="sessions">Sessions</option>
                <option value="bookings">Lịch hẹn</option>
                <option value="uploads">File upload</option>
            </select>
            <button type="button" id="wpgc-update-chart" class="button button-primary">Cập nhật</button>
        </div>
        
        <div class="wpgc-chart-container">
            <canvas id="wpgc-interaction-chart" width="800" height="400"></canvas>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>🎯 Phân tích chuyển đổi</h2>
        
        <div class="wpgc-conversion-grid">
            <div class="wpgc-conversion-card">
                <h3>📞 Tỷ lệ đặt lịch</h3>
                <div class="wpgc-conversion-rate" id="wpgc-booking-rate">0%</div>
                <div class="wpgc-conversion-details">
                    <span id="wpgc-booking-conversions">0</span> / <span id="wpgc-booking-total">0</span> sessions
                </div>
            </div>
            
            <div class="wpgc-conversion-card">
                <h3>📁 Tỷ lệ upload file</h3>
                <div class="wpgc-conversion-rate" id="wpgc-upload-rate">0%</div>
                <div class="wpgc-conversion-details">
                    <span id="wpgc-upload-conversions">0</span> / <span id="wpgc-upload-total">0</span> sessions
                </div>
            </div>
            
            <div class="wpgc-conversion-card">
                <h3>⏱️ Thời gian trung bình</h3>
                <div class="wpgc-conversion-rate" id="wpgc-avg-session-time">0 phút</div>
                <div class="wpgc-conversion-details">
                    <span id="wpgc-total-session-time">0</span> phút / <span id="wpgc-session-count">0</span> sessions
                </div>
            </div>
            
            <div class="wpgc-conversion-card">
                <h3>🔄 Tỷ lệ quay lại</h3>
                <div class="wpgc-conversion-rate" id="wpgc-return-rate">0%</div>
                <div class="wpgc-conversion-details">
                    <span id="wpgc-return-users">0</span> / <span id="wpgc-total-users">0</span> users
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>🔍 Phân tích từ khóa</h2>
        
        <div class="wpgc-keywords-grid">
            <div class="wpgc-keywords-card">
                <h3>🔥 Từ khóa phổ biến</h3>
                <div id="wpgc-popular-keywords" class="wpgc-keywords-list">
                    <div class="wpgc-loading">Đang tải...</div>
                </div>
            </div>
            
            <div class="wpgc-keywords-card">
                <h3>❓ Câu hỏi thường gặp</h3>
                <div id="wpgc-frequent-questions" class="wpgc-keywords-list">
                    <div class="wpgc-loading">Đang tải...</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="wpgc-admin-section">
        <h2>📋 Báo cáo chi tiết</h2>
        
        <div class="wpgc-report-filters">
            <input type="date" id="wpgc-report-start-date" placeholder="Từ ngày">
            <input type="date" id="wpgc-report-end-date" placeholder="Đến ngày">
            <select id="wpgc-report-type">
                <option value="daily">Hàng ngày</option>
                <option value="weekly">Hàng tuần</option>
                <option value="monthly">Hàng tháng</option>
            </select>
            <button type="button" id="wpgc-generate-report" class="button button-primary">
                <span class="dashicons dashicons-chart-bar"></span> Tạo báo cáo
            </button>
            <button type="button" id="wpgc-export-report" class="button button-secondary">
                <span class="dashicons dashicons-download"></span> Xuất Excel
            </button>
        </div>
        
        <div id="wpgc-report-table" class="wpgc-table-container" style="display: none;">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Sessions</th>
                        <th>Tin nhắn</th>
                        <th>Lịch hẹn</th>
                        <th>File upload</th>
                        <th>Thời gian TB</th>
                        <th>Tỷ lệ chuyển đổi</th>
                    </tr>
                </thead>
                <tbody id="wpgc-report-tbody">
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

.wpgc-chart-filters {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    align-items: center;
}

.wpgc-chart-container {
    margin: 20px 0;
    text-align: center;
}

.wpgc-conversion-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.wpgc-conversion-card {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.wpgc-conversion-card h3 {
    margin-top: 0;
    color: #0073aa;
    font-size: 16px;
}

.wpgc-conversion-rate {
    font-size: 32px;
    font-weight: bold;
    color: #0073aa;
    margin: 15px 0;
}

.wpgc-conversion-details {
    color: #666;
    font-size: 14px;
}

.wpgc-keywords-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 20px 0;
}

.wpgc-keywords-card {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
}

.wpgc-keywords-card h3 {
    margin-top: 0;
    color: #0073aa;
}

.wpgc-keywords-list {
    margin-top: 15px;
}

.wpgc-keyword-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

.wpgc-keyword-text {
    font-weight: bold;
    color: #333;
}

.wpgc-keyword-count {
    background: #0073aa;
    color: #fff;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

.wpgc-loading {
    text-align: center;
    color: #666;
    font-style: italic;
    padding: 20px;
}

.wpgc-chart-container.loading {
    opacity: 0.7;
    pointer-events: none;
}

.wpgc-chart-stats {
    margin-top: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #0073aa;
}

.wpgc-chart-stats h4 {
    margin: 0 0 15px 0;
    color: #0073aa;
    font-size: 16px;
}

.wpgc-stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.wpgc-stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 10px;
    background: #fff;
    border-radius: 4px;
    border: 1px solid #e9ecef;
}

.wpgc-stat-label {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 5px;
}

.wpgc-stat-value {
    font-size: 18px;
    font-weight: bold;
    color: #0073aa;
}

.wpgc-data-note {
    margin: 0;
    font-size: 12px;
    color: #28a745;
    font-style: italic;
    text-align: center;
}

.wpgc-chart-info .error {
    color: #dc3545;
    text-align: center;
    font-weight: bold;
}

.wpgc-report-filters {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    align-items: center;
    flex-wrap: wrap;
}

.wpgc-table-container {
    margin: 20px 0;
}

.wpgc-conversion-insights {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
    border-left: 4px solid #28a745;
}

.wpgc-conversion-insights h4 {
    margin: 0 0 15px 0;
    color: #28a745;
    font-size: 16px;
}

.wpgc-insights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.wpgc-insight-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px;
    background: #fff;
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

.wpgc-insight-label {
    font-weight: bold;
    color: #495057;
}

.wpgc-insight-value {
    font-size: 16px;
    font-weight: bold;
    color: #28a745;
}

.wpgc-insight-note {
    margin: 0;
    font-size: 12px;
    color: #6c757d;
    font-style: italic;
    text-align: center;
}

.text-center {
    text-align: center;
}

.wpgc-conversion-badge {
    background: #28a745;
    color: #fff;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

.wpgc-summary-row {
    background: #f8f9fa !important;
    font-weight: bold;
}

.wpgc-summary-row td {
    border-top: 2px solid #0073aa !important;
}

#wpgc-report-table {
    margin-top: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

#wpgc-report-table th {
    background: #0073aa;
    color: #fff;
    font-weight: bold;
    text-align: center;
    padding: 12px 8px;
}

#wpgc-report-table td {
    padding: 10px 8px;
    border-bottom: 1px solid #eee;
}

#wpgc-report-table tr:hover {
    background: #f8f9fa;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Define admin variables
var wpgc_admin = {
    nonce: '<?php echo wp_create_nonce('wpgc_admin_nonce'); ?>'
};

jQuery(document).ready(function($) {
    var chart = null;
    
    // Load data on page load
    loadAnalyticsStats();
    loadConversionData();
    loadKeywordsData();
    initChart();
    
    // Chart filters
    $('#wpgc-update-chart').on('click', function() {
        updateChart();
    });
    
    // Generate report
    $('#wpgc-generate-report').on('click', function() {
        generateReport();
    });
    
    // Export report
    $('#wpgc-export-report').on('click', function() {
        exportReport();
    });
    
    function loadAnalyticsStats() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_analytics_stats',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var stats = response.data;
                    
                    // Today stats
                    $('#wpgc-today-messages').text(stats.today.messages);
                    $('#wpgc-today-sessions').text(stats.today.sessions);
                    $('#wpgc-today-bookings').text(stats.today.bookings);
                    $('#wpgc-today-uploads').text(stats.today.uploads);
                    
                    // Month stats
                    $('#wpgc-month-messages').text(stats.month.messages);
                    $('#wpgc-month-sessions').text(stats.month.sessions);
                    $('#wpgc-month-bookings').text(stats.month.bookings);
                    $('#wpgc-month-uploads').text(stats.month.uploads);
                }
            }
        });
    }
    
    function loadConversionData() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_conversion_data',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    var data = response.data;
                    
                    $('#wpgc-booking-rate').text(data.booking_rate + '%');
                    $('#wpgc-booking-conversions').text(data.booking_conversions);
                    $('#wpgc-booking-total').text(data.booking_total);
                    
                    $('#wpgc-upload-rate').text(data.upload_rate + '%');
                    $('#wpgc-upload-conversions').text(data.upload_conversions);
                    $('#wpgc-upload-total').text(data.upload_total);
                    
                    $('#wpgc-avg-session-time').text(data.avg_session_time + ' phút');
                    $('#wpgc-total-session-time').text(data.total_session_time);
                    $('#wpgc-session-count').text(data.session_count);
                    
                                         $('#wpgc-return-rate').text(data.return_rate + '%');
                     $('#wpgc-return-users').text(data.return_users);
                     $('#wpgc-total-users').text(data.total_users);
                     
                     // Show additional insights
                     showConversionInsights(data);
                }
            }
        });
    }
    
    function loadKeywordsData() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_keywords_data',
                nonce: wpgc_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    displayKeywords(response.data.popular_keywords, '#wpgc-popular-keywords');
                    displayKeywords(response.data.frequent_questions, '#wpgc-frequent-questions');
                }
            }
        });
    }
    
    function displayKeywords(keywords, container) {
        var html = '';
        if (keywords && keywords.length > 0) {
            keywords.forEach(function(item) {
                html += '<div class="wpgc-keyword-item">';
                html += '<span class="wpgc-keyword-text">' + item.text + '</span>';
                html += '<span class="wpgc-keyword-count">' + item.count + '</span>';
                html += '</div>';
            });
        } else {
            html = '<div class="wpgc-loading">Không có dữ liệu</div>';
        }
        $(container).html(html);
    }
    
    function initChart() {
        var ctx = document.getElementById('wpgc-interaction-chart').getContext('2d');
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Tương tác',
                    data: [],
                    borderColor: '#0073aa',
                    backgroundColor: 'rgba(0, 115, 170, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        updateChart();
    }
    
    function updateChart() {
        var period = $('#wpgc-chart-period').val();
        var type = $('#wpgc-chart-type').val();
        
        // Show loading
        $('#wpgc-chart-container').addClass('loading');
        $('#wpgc-chart-info').html('<p>🔄 Đang tải dữ liệu thực tế...</p>');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_get_chart_data',
                nonce: wpgc_admin.nonce,
                period: period,
                type: type
            },
            success: function(response) {
                if (response.success) {
                    var data = response.data;
                    
                    // Update chart
                    chart.data.labels = data.labels;
                    chart.data.datasets[0].data = data.values;
                    chart.data.datasets[0].label = getChartLabel(type);
                    chart.update();
                    
                    // Show real data info
                    var totalValue = data.values.reduce((a, b) => a + b, 0);
                    var avgValue = totalValue / data.values.length;
                    var maxValue = Math.max(...data.values);
                    var minValue = Math.min(...data.values);
                    
                    var infoHtml = `
                        <div class="wpgc-chart-stats">
                            <h4>📊 Thống kê dữ liệu thực tế (${data.period} ngày)</h4>
                            <div class="wpgc-stat-grid">
                                <div class="wpgc-stat-item">
                                    <span class="wpgc-stat-label">Tổng cộng:</span>
                                    <span class="wpgc-stat-value">${totalValue}</span>
                                </div>
                                <div class="wpgc-stat-item">
                                    <span class="wpgc-stat-label">Trung bình/ngày:</span>
                                    <span class="wpgc-stat-value">${avgValue.toFixed(1)}</span>
                                </div>
                                <div class="wpgc-stat-item">
                                    <span class="wpgc-stat-label">Cao nhất:</span>
                                    <span class="wpgc-stat-value">${maxValue}</span>
                                </div>
                                <div class="wpgc-stat-item">
                                    <span class="wpgc-stat-label">Thấp nhất:</span>
                                    <span class="wpgc-stat-value">${minValue}</span>
                                </div>
                            </div>
                            <p class="wpgc-data-note">💡 Dữ liệu được lấy trực tiếp từ database, không phải ngẫu nhiên</p>
                        </div>
                    `;
                    
                    $('#wpgc-chart-info').html(infoHtml);
                } else {
                    $('#wpgc-chart-info').html('<p class="error">❌ Lỗi: ' + (response.message || 'Không thể tải dữ liệu') + '</p>');
                }
                
                $('#wpgc-chart-container').removeClass('loading');
            },
            error: function(xhr, status, error) {
                $('#wpgc-chart-info').html('<p class="error">❌ Lỗi kết nối: ' + error + '</p>');
                $('#wpgc-chart-container').removeClass('loading');
            }
        });
    }
    
    function getChartLabel(type) {
        var labels = {
            'messages': 'Tin nhắn',
            'sessions': 'Sessions',
            'bookings': 'Lịch hẹn',
            'uploads': 'File upload'
        };
        return labels[type] || type;
    }
    
    function generateReport() {
        var startDate = $('#wpgc-report-start-date').val();
        var endDate = $('#wpgc-report-end-date').val();
        var type = $('#wpgc-report-type').val();
        
        if (!startDate || !endDate) {
            alert('Vui lòng chọn khoảng thời gian');
            return;
        }
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_generate_report',
                nonce: wpgc_admin.nonce,
                start_date: startDate,
                end_date: endDate,
                type: type
            },
                         success: function(response) {
                 if (response.success) {
                     displayReport(response.data);
                     showNotice('Đã tạo báo cáo thành công!', 'success');
                 } else {
                     showNotice('Có lỗi xảy ra khi tạo báo cáo: ' + (response.message || 'Lỗi không xác định'), 'error');
                 }
             },
             error: function(xhr, status, error) {
                 showNotice('Lỗi kết nối khi tạo báo cáo: ' + error, 'error');
             }
        });
    }
    
         function displayReport(data) {
         var html = '';
         if (data && data.length > 0) {
             data.forEach(function(row) {
                 html += '<tr>';
                 html += '<td><strong>' + row.date + '</strong></td>';
                 html += '<td class="text-center">' + row.sessions + '</td>';
                 html += '<td class="text-center">' + row.messages + '</td>';
                 html += '<td class="text-center">' + row.bookings + '</td>';
                 html += '<td class="text-center">' + row.uploads + '</td>';
                 html += '<td class="text-center">' + row.avg_time + ' phút</td>';
                 html += '<td class="text-center"><span class="wpgc-conversion-badge">' + row.conversion_rate + '%</span></td>';
                 html += '</tr>';
             });
             
             // Add summary row
             var totalSessions = data.reduce((sum, row) => sum + row.sessions, 0);
             var totalMessages = data.reduce((sum, row) => sum + row.messages, 0);
             var totalBookings = data.reduce((sum, row) => sum + row.bookings, 0);
             var totalUploads = data.reduce((sum, row) => sum + row.uploads, 0);
             var avgTime = data.reduce((sum, row) => sum + row.avg_time, 0) / data.length;
             var avgConversion = data.reduce((sum, row) => sum + row.conversion_rate, 0) / data.length;
             
             html += '<tr class="wpgc-summary-row">';
             html += '<td><strong>TỔNG CỘNG</strong></td>';
             html += '<td class="text-center"><strong>' + totalSessions + '</strong></td>';
             html += '<td class="text-center"><strong>' + totalMessages + '</strong></td>';
             html += '<td class="text-center"><strong>' + totalBookings + '</strong></td>';
             html += '<td class="text-center"><strong>' + totalUploads + '</strong></td>';
             html += '<td class="text-center"><strong>' + avgTime.toFixed(1) + ' phút</strong></td>';
             html += '<td class="text-center"><strong><span class="wpgc-conversion-badge">' + avgConversion.toFixed(1) + '%</span></strong></td>';
             html += '</tr>';
         } else {
             html = '<tr><td colspan="7" class="text-center">Không có dữ liệu trong khoảng thời gian này</td></tr>';
         }
         
         $('#wpgc-report-tbody').html(html);
         $('#wpgc-report-table').show();
     }
    
    function exportReport() {
        var startDate = $('#wpgc-report-start-date').val();
        var endDate = $('#wpgc-report-end-date').val();
        var type = $('#wpgc-report-type').val();
        
        if (!startDate || !endDate) {
            alert('Vui lòng tạo báo cáo trước khi xuất');
            return;
        }
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wpgc_export_report',
                nonce: wpgc_admin.nonce,
                start_date: startDate,
                end_date: endDate,
                type: type
            },
            success: function(response) {
                if (response.success) {
                    // Download file
                    var link = document.createElement('a');
                    link.href = response.data.download_url;
                    link.download = 'analytics_report_' + new Date().toISOString().split('T')[0] + '.xlsx';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showNotice('Đã xuất báo cáo thành công!', 'success');
                } else {
                    showNotice('Có lỗi xảy ra khi xuất báo cáo.', 'error');
                }
            }
        });
    }
    
         function showConversionInsights(data) {
         // Add insights below conversion cards
         var insightsHtml = `
             <div class="wpgc-conversion-insights">
                 <h4>💡 Thông tin chi tiết</h4>
                 <div class="wpgc-insights-grid">
                     <div class="wpgc-insight-item">
                         <span class="wpgc-insight-label">Tổng tin nhắn:</span>
                         <span class="wpgc-insight-value">${data.total_messages || 0}</span>
                     </div>
                     <div class="wpgc-insight-item">
                         <span class="wpgc-insight-label">Sessions hoạt động:</span>
                         <span class="wpgc-insight-value">${data.active_sessions || 0}</span>
                     </div>
                     <div class="wpgc-insight-item">
                         <span class="wpgc-insight-label">Sessions hoàn thành:</span>
                         <span class="wpgc-insight-value">${data.completed_sessions || 0}</span>
                     </div>
                     <div class="wpgc-insight-item">
                         <span class="wpgc-insight-label">Tỷ lệ hoàn thành:</span>
                         <span class="wpgc-insight-value">${data.session_count > 0 ? Math.round((data.completed_sessions || 0) / data.session_count * 100) : 0}%</span>
                     </div>
                 </div>
                 <p class="wpgc-insight-note">📊 Dữ liệu được tính toán dựa trên hoạt động thực tế của hệ thống</p>
             </div>
         `;
         
         // Remove existing insights if any
         $('.wpgc-conversion-insights').remove();
         
         // Add new insights after conversion grid
         $('.wpgc-conversion-grid').after(insightsHtml);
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
