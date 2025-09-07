/**
 * WP Gemini Chatbot - Enhanced Chat Widget
 * Version: 2.0
 */

(function($) {
    'use strict';
    
    class WPGCChatWidget {
        constructor() {
            this.isOpen = false;
            this.isTyping = false;
            this.sessionId = this.generateSessionId();
            this.messageHistory = [];
            this.maxHistory = 50;
            
            this.init();
        }
        
        init() {
            this.createWidget();
            this.bindEvents();
            this.loadSettings();
        }
        
        createWidget() {
            const widgetHtml = `
                <div id="wpgc-chat-widget" class="wpgc-chat-widget">
                    <div class="wpgc-chat-toggle" id="wpgc-chat-toggle">
                        <div class="wpgc-chat-icon">💬</div>
                        <div class="wpgc-chat-badge" id="wpgc-chat-badge" style="display: none;">0</div>
                    </div>
                    
                    <div class="wpgc-chat-container" id="wpgc-chat-container">
                        <div class="wpgc-chat-header">
                            <div class="wpgc-chat-title">
                                <span class="wpgc-chat-avatar">🤖</span>
                                <span class="wpgc-chat-name">AI Assistant</span>
                            </div>
                            <div class="wpgc-chat-actions">
                                <button class="wpgc-chat-minimize" id="wpgc-chat-minimize">−</button>
                                <button class="wpgc-chat-close" id="wpgc-chat-close">×</button>
                            </div>
                        </div>
                        
                        <div class="wpgc-chat-messages" id="wpgc-chat-messages">
                            <div class="wpgc-chat-welcome" id="wpgc-chat-welcome">
                                <div class="wpgc-welcome-icon">👋</div>
                                <div class="wpgc-welcome-text">Xin chào! Tôi có thể giúp gì cho bạn?</div>
                            </div>
                        </div>
                        
                        <div class="wpgc-chat-input-container">
                            <div class="wpgc-chat-input-wrapper">
                                <textarea 
                                    class="wpgc-chat-input" 
                                    id="wpgc-chat-input" 
                                    placeholder="Nhập tin nhắn của bạn..."
                                    rows="1"
                                ></textarea>
                                <button class="wpgc-chat-send" id="wpgc-chat-send">
                                    <span class="wpgc-send-icon">📤</span>
                                </button>
                            </div>
                            <div class="wpgc-chat-typing" id="wpgc-chat-typing" style="display: none;">
                                <div class="wpgc-typing-indicator">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                                <span class="wpgc-typing-text">AI đang trả lời...</span>
                            </div>
                        </div>
                        
                        <div class="wpgc-chat-footer">
                            <div class="wpgc-chat-info">
                                <span class="wpgc-chat-status" id="wpgc-chat-status">🟢 Online</span>
                            </div>
                            <div class="wpgc-chat-actions-footer">
                                <button class="wpgc-chat-clear" id="wpgc-chat-clear" title="Xóa lịch sử">🗑️</button>
                                <button class="wpgc-chat-expand" id="wpgc-chat-expand" title="Mở rộng">⛶</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $('body').append(widgetHtml);
        }
        
        bindEvents() {
            // Toggle chat
            $('#wpgc-chat-toggle').on('click', () => this.toggleChat());
            $('#wpgc-chat-minimize').on('click', () => this.toggleChat());
            $('#wpgc-chat-close').on('click', () => this.closeChat());
            
            // Send message
            $('#wpgc-chat-send').on('click', () => this.sendMessage());
            $('#wpgc-chat-input').on('keypress', (e) => {
                if (e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });
            
            // Auto resize textarea
            $('#wpgc-chat-input').on('input', () => this.autoResizeTextarea());
            
            // Clear chat
            $('#wpgc-chat-clear').on('click', () => this.clearChat());
            
            // Expand chat
            $('#wpgc-chat-expand').on('click', () => this.toggleExpand());
            
            // Close on escape
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) {
                    this.closeChat();
                }
            });
        }
        
        loadSettings() {
            $.ajax({
                url: wpgc_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'wpgc_get_chat_settings',
                    nonce: wpgc_ajax.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.applySettings(response.data);
                    }
                }
            });
        }
        
        applySettings(settings) {
            // Apply welcome message
            if (settings.welcome_message) {
                $('#wpgc-chat-welcome .wpgc-welcome-text').text(settings.welcome_message);
            }
            
            // Apply position
            if (settings.position) {
                $('#wpgc-chat-widget').removeClass().addClass('wpgc-chat-widget wpgc-position-' + settings.position);
            }
            
            // Apply theme
            if (settings.theme) {
                $('#wpgc-chat-widget').addClass('wpgc-theme-' + settings.theme);
            }
            
            // Check if chat is enabled
            if (settings.enabled === '0') {
                $('#wpgc-chat-widget').hide();
            }
        }
        
        toggleChat() {
            if (this.isOpen) {
                this.closeChat();
            } else {
                this.openChat();
            }
        }
        
        openChat() {
            this.isOpen = true;
            $('#wpgc-chat-container').addClass('wpgc-chat-open');
            $('#wpgc-chat-input').focus();
            this.hideBadge();
        }
        
        closeChat() {
            this.isOpen = false;
            $('#wpgc-chat-container').removeClass('wpgc-chat-open');
        }
        
        sendMessage() {
            const input = $('#wpgc-chat-input');
            const message = input.val().trim();
            
            if (!message || this.isTyping) return;
            
            // Add user message
            this.addMessage('user', message);
            input.val('');
            this.autoResizeTextarea();
            
            // Show typing indicator
            this.showTyping();
            
            // Send to server
            $.ajax({
                url: wpgc_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'wpgc_chat_message',
                    nonce: wpgc_ajax.nonce,
                    message: message,
                    session_id: this.sessionId
                },
                success: (response) => {
                    this.hideTyping();
                    
                    if (response.success) {
                        this.addMessage('ai', response.data.response);
                        
                        // Check for safety issues
                        if (response.data.safety_issue) {
                            this.showSafetyWarning(response.data.safety_message);
                        }
                        
                        // Check for handoff
                        if (response.data.handoff) {
                            this.showHandoffMessage(response.data.handoff_message);
                        }
                    } else {
                        this.addMessage('error', 'Xin lỗi, có lỗi xảy ra. Vui lòng thử lại.');
                    }
                },
                error: () => {
                    this.hideTyping();
                    this.addMessage('error', 'Xin lỗi, không thể kết nối. Vui lòng thử lại.');
                }
            });
        }
        
        addMessage(type, content) {
            const messageHtml = `
                <div class="wpgc-message wpgc-message-${type}">
                    <div class="wpgc-message-content">
                        <div class="wpgc-message-text">${this.escapeHtml(content)}</div>
                        <div class="wpgc-message-time">${this.getCurrentTime()}</div>
                    </div>
                </div>
            `;
            
            $('#wpgc-chat-messages').append(messageHtml);
            this.scrollToBottom();
            
            // Add to history
            this.messageHistory.push({ type, content, time: new Date() });
            if (this.messageHistory.length > this.maxHistory) {
                this.messageHistory.shift();
            }
            
            // Show badge for new messages
            if (type === 'ai' && !this.isOpen) {
                this.showBadge();
            }
        }
        
        showTyping() {
            this.isTyping = true;
            $('#wpgc-chat-typing').show();
            this.scrollToBottom();
        }
        
        hideTyping() {
            this.isTyping = false;
            $('#wpgc-chat-typing').hide();
        }
        
        showSafetyWarning(message) {
            const warningHtml = `
                <div class="wpgc-message wpgc-message-warning">
                    <div class="wpgc-message-content">
                        <div class="wpgc-message-text">⚠️ ${this.escapeHtml(message)}</div>
                    </div>
                </div>
            `;
            $('#wpgc-chat-messages').append(warningHtml);
            this.scrollToBottom();
        }
        
        showHandoffMessage(message) {
            const handoffHtml = `
                <div class="wpgc-message wpgc-message-handoff">
                    <div class="wpgc-message-content">
                        <div class="wpgc-message-text">🔄 ${this.escapeHtml(message)}</div>
                        <div class="wpgc-handoff-actions">
                            <button class="wpgc-handoff-contact">Liên hệ ngay</button>
                        </div>
                    </div>
                </div>
            `;
            $('#wpgc-chat-messages').append(handoffHtml);
            this.scrollToBottom();
        }
        
        clearChat() {
            if (confirm('Bạn có chắc muốn xóa toàn bộ lịch sử chat?')) {
                $('#wpgc-chat-messages').html(`
                    <div class="wpgc-chat-welcome" id="wpgc-chat-welcome">
                        <div class="wpgc-welcome-icon">👋</div>
                        <div class="wpgc-welcome-text">Xin chào! Tôi có thể giúp gì cho bạn?</div>
                    </div>
                `);
                this.messageHistory = [];
                this.sessionId = this.generateSessionId();
            }
        }
        
        toggleExpand() {
            $('#wpgc-chat-container').toggleClass('wpgc-chat-expanded');
        }
        
        showBadge() {
            const badge = $('#wpgc-chat-badge');
            const currentCount = parseInt(badge.text()) || 0;
            badge.text(currentCount + 1).show();
        }
        
        hideBadge() {
            $('#wpgc-chat-badge').hide().text('0');
        }
        
        autoResizeTextarea() {
            const textarea = $('#wpgc-chat-input');
            textarea.css('height', 'auto');
            textarea.css('height', Math.min(textarea[0].scrollHeight, 120) + 'px');
        }
        
        scrollToBottom() {
            const messages = $('#wpgc-chat-messages');
            messages.scrollTop(messages[0].scrollHeight);
        }
        
        generateSessionId() {
            return 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        }
        
        getCurrentTime() {
            return new Date().toLocaleTimeString('vi-VN', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        }
        
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    }
    
    // Initialize when document is ready
    $(document).ready(() => {
        if (typeof wpgc_ajax !== 'undefined') {
            new WPGCChatWidget();
        }
    });
    
})(jQuery);
