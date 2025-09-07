# WP Gemini Chatbot - Developer Documentation

## 🚀 **Overview**

WP Gemini Chatbot là một plugin WordPress mạnh mẽ tích hợp AI chatbot sử dụng Google Gemini API. Plugin được thiết kế với kiến trúc modular và tuân thủ WordPress coding standards.

## 🏗️ **Architecture**

```
wp-gemini-chatbot/
├── includes/                 # Core classes
│   ├── Plugin.php           # Main plugin class
│   ├── Admin/               # Admin functionality
│   │   ├── Admin_Controller.php
│   │   └── Settings_Controller.php
│   ├── AJAX_Handler.php     # AJAX endpoints
│   ├── Activator.php        # Activation hooks
│   ├── Deactivator.php      # Deactivation hooks
│   └── Uninstaller.php     # Uninstall hooks
├── templates/               # Admin templates
│   ├── admin-dashboard.php  # Main dashboard
│   └── admin-settings.php   # Settings page
├── assets/                  # CSS, JS, images
├── languages/               # Translation files
└── wp-gemini-chatbot.php   # Main plugin file
```

## 🔧 **Development Setup**

### Prerequisites
- WordPress 5.0+
- PHP 7.4+
- MySQL 5.7+
- Composer (for dependencies)

### Installation
1. Clone repository vào `wp-content/plugins/`
2. Run `composer install` (nếu có dependencies)
3. Activate plugin trong WordPress Admin
4. Configure settings

### Development Workflow
1. **Feature Development**: Tạo branch mới cho mỗi feature
2. **Testing**: Test trên local environment
3. **Code Review**: Review code trước khi merge
4. **Build**: Sử dụng `build-plugin.bat` để tạo package

## 📝 **Coding Standards**

### PHP Standards
- Tuân thủ [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- Sử dụng PSR-4 autoloading
- Namespace: `WP_Gemini_Chatbot`
- Prefix: `wpgc_`

### JavaScript Standards
- ES6+ syntax
- jQuery cho WordPress compatibility
- ESLint configuration
- Consistent naming conventions

### CSS Standards
- BEM methodology
- Mobile-first approach
- CSS custom properties
- Vendor prefixing

## 🗄️ **Database Schema**

### Tables
```sql
-- Chat sessions
wp_wpgc_chat_sessions
├── id (bigint, primary key)
├── session_id (varchar, unique)
├── user_id (bigint)
├── created_at (datetime)
└── updated_at (datetime)

-- Chat messages
wp_wpgc_chat_messages
├── id (bigint, primary key)
├── session_id (varchar)
├── message (text)
├── response (text)
├── is_user (tinyint)
├── created_at (datetime)
└── metadata (json)

-- Appointments
wp_wpgc_appointments
├── id (bigint, primary key)
├── user_id (bigint)
├── service (varchar)
├── date (date)
├── time (time)
├── status (varchar)
└── created_at (datetime)
```

## 🔌 **Hooks & Filters**

### Actions
```php
// Dashboard stats loaded
do_action('wpgc_dashboard_stats_loaded', $stats);

// Chat message sent
do_action('wpgc_chat_message_sent', $message, $response);

// Appointment created
do_action('wpgc_appointment_created', $appointment);
```

### Filters
```php
// Modify dashboard stats
apply_filters('wpgc_dashboard_stats', $stats);

// Customize AI response
apply_filters('wpgc_ai_response', $response, $message);

// Modify appointment data
apply_filters('wpgc_appointment_data', $appointment);
```

## 🚀 **API Endpoints**

### AJAX Actions
- `wpgc_get_dashboard_stats` - Dashboard statistics
- `wpgc_save_settings` - Save plugin settings
- `wpgc_test_ajax` - Test AJAX connection
- `wpgc_get_system_status` - System status
- `wpgc_get_recent_*` - Recent data endpoints

### REST API (Future)
- `/wp-json/wpgc/v1/stats` - Statistics endpoint
- `/wp-json/wpgc/v1/chat` - Chat endpoint
- `/wp-json/wpgc/v1/appointments` - Appointments endpoint

## 🧪 **Testing**

### Unit Testing
- PHPUnit framework
- WordPress testing framework
- Mock objects cho external APIs

### Integration Testing
- WordPress test environment
- Database testing
- AJAX endpoint testing

### Manual Testing
- Cross-browser testing
- Mobile responsiveness
- Performance testing

## 📦 **Building & Deployment**

### Build Process
1. Run `build-plugin.bat`
2. Script sẽ tạo `wp-gemini-chatbot-v1.0.0.zip`
3. Package sẵn sàng để deploy

### Deployment Checklist
- [ ] Version number updated
- [ ] Changelog updated
- [ ] All tests passing
- [ ] Documentation updated
- [ ] Build successful
- [ ] Package tested

## 🔒 **Security Considerations**

### Input Validation
- Sanitize all user inputs
- Validate data types
- Escape output data

### Authentication
- Nonce verification
- Capability checks
- User permission validation

### Data Protection
- SQL injection prevention
- XSS protection
- CSRF protection

## 📊 **Performance Optimization**

### Database
- Optimized queries
- Proper indexing
- Query caching

### Frontend
- Minified assets
- Lazy loading
- CDN integration

### Backend
- Object caching
- Transient API
- Background processing

## 🌐 **Internationalization**

### Text Domain
- Domain: `wp-gemini-chatbot`
- Path: `languages/`

### Translation Functions
```php
__('Text', 'wp-gemini-chatbot');
_e('Text', 'wp-gemini-chatbot');
esc_html__('Text', 'wp-gemini-chatbot');
```

## 🐛 **Debugging**

### Debug Mode
```php
if (WP_DEBUG) {
    error_log('Debug message');
}
```

### Logging
- WordPress debug log
- Custom logging system
- Error tracking

### Common Issues
- Mixed Content errors
- AJAX connection issues
- Database table conflicts

## 📚 **Resources**

### Documentation
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [Google Gemini API Docs](https://ai.google.dev/docs)

### Tools
- [WordPress Plugin Boilerplate](https://github.com/DevinVinson/WordPress-Plugin-Boilerplate)
- [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards)
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)

## 🤝 **Contributing**

### Guidelines
1. Fork repository
2. Create feature branch
3. Follow coding standards
4. Add tests
5. Submit pull request

### Code Review
- All code must be reviewed
- Tests must pass
- Documentation updated
- No security issues

## 📄 **License**

This project is licensed under the GNU General Public License v2 or later.

## 📞 **Support**

- **Website**: https://suamaylanhdongxoai.com
- **Email**: support@suamaylanhdongxoai.com
- **Issues**: GitHub Issues page

---

*Last updated: December 19, 2024*
