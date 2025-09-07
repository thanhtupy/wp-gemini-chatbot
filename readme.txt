=== WP Gemini Chatbot ===
Contributors: dienlanhdongxoai
Tags: chatbot, ai, gemini, appointment, booking, analytics, telegram
Requires at least: 5.0
Tested up to: 6.8.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

AI-powered chatbot with Gemini integration, appointment booking, and analytics for WordPress.

== Description ==

WP Gemini Chatbot là một plugin WordPress mạnh mẽ tích hợp AI chatbot sử dụng Google Gemini API. Plugin cung cấp khả năng đặt lịch hẹn tự động, phân tích dữ liệu, và tích hợp Telegram để thông báo.

= Tính năng chính: =

* 🤖 **AI Chatbot thông minh** - Sử dụng Google Gemini API
* 📅 **Hệ thống đặt lịch hẹn** - Tự động xử lý và quản lý
* 📊 **Dashboard phân tích** - Thống kê chi tiết và biểu đồ
* 📁 **Quản lý file upload** - Hỗ trợ nhiều định dạng
* 🛡️ **Hệ thống an toàn** - Kiểm soát nội dung và chuyển tiếp
* 📡 **Tích hợp Telegram** - Thông báo real-time
* 🔍 **RAG (Retrieval-Augmented Generation)** - Tăng độ chính xác AI
* 📱 **Responsive design** - Tương thích mọi thiết bị

= Cài đặt: =

1. Upload plugin vào thư mục `/wp-content/plugins/`
2. Kích hoạt plugin trong WordPress Admin
3. Vào Settings → WP Gemini Chatbot để cấu hình
4. Nhập Google Gemini API Key
5. Cấu hình Telegram Bot (tùy chọn)

= Cấu hình: =

* **Google Gemini API Key**: Lấy từ Google AI Studio
* **AI Model**: Chọn model phù hợp (gemini-1.5-flash, gemini-1.5-pro)
* **Telegram Bot**: Token và Chat ID
* **RAG Settings**: Cấu hình chỉ mục tài liệu
* **Safety Settings**: Thiết lập quy tắc an toàn

= Hỗ trợ: =

* Website: https://suamaylanhdongxoai.com
* Email: support@suamaylanhdongxoai.com

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/wp-gemini-chatbot` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Use the Settings->WP Gemini Chatbot screen to configure the plugin
4. Enter your Google Gemini API Key
5. Configure Telegram Bot settings (optional)

== Frequently Asked Questions ==

= Tôi cần Google Gemini API Key không? =

Có, bạn cần đăng ký Google AI Studio và lấy API Key để sử dụng plugin.

= Plugin có hỗ trợ tiếng Việt không? =

Có, plugin hỗ trợ đa ngôn ngữ và có giao diện tiếng Việt.

= Có thể tích hợp với website hiện tại không? =

Có, plugin tương thích với hầu hết theme WordPress và có thể tùy chỉnh giao diện.

= Có giới hạn số lượng cuộc hội thoại không? =

Giới hạn phụ thuộc vào Google Gemini API plan của bạn.

== Screenshots ==

1. Dashboard chính với thống kê
2. Cài đặt plugin
3. Quản lý RAG
4. Hệ thống an toàn
5. Tích hợp Telegram

== Changelog ==

= 1.0.0 =
* Phát hành phiên bản đầu tiên
* Tích hợp Google Gemini API
* Hệ thống đặt lịch hẹn
* Dashboard phân tích
* Quản lý file upload
* Hệ thống an toàn
* Tích hợp Telegram
* RAG (Retrieval-Augmented Generation)
* Giao diện responsive

== Upgrade Notice ==

= 1.0.0 =
Phiên bản đầu tiên với đầy đủ tính năng cơ bản.
.htacss 

# BEGIN WordPress
# Các nội dung nằm giữa "BEGIN WordPress" và "END WordPress" được tạo ra tự động, và chỉ nên được thay đổi thông qua các filter của WordPress. Mọi thay đổi tới thành phần này có thể sẽ bị mất và ghi đè.
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>

# END WordPress