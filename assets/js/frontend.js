jQuery(document).ready(function($) {
    'use strict';
    
    // Global variables
    let currentSessionId = null;
    let chatHistory = [];
    let isTyping = false;
    
    // Initialize frontend functionality
    initFrontend();
    
    function initFrontend() {
        // Initialize session
        initSession();
        
    // Initialize chat widget
    initChatWidget();
    
        // Initialize CTA buttons
        initCTAButtons();
        
        // Initialize file upload
        initFileUpload();
        
        // Initialize quick replies
        initQuickReplies();
        
        // Initialize booking modal
        initBookingModal();
        
        // Initialize contact popover
        initContactPopover();
    }
    
    /**
     * Initialize session management
     */
    function initSession() {
        // Get or create session ID
        currentSessionId = localStorage.getItem('wpgc_session_id');
        if (!currentSessionId) {
            currentSessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem('wpgc_session_id', currentSessionId);
        }
        
        // Load chat history
        loadChatHistory();
        
        // Set session expiry (24 hours)
        const sessionExpiry = localStorage.getItem('wpgc_session_expiry');
        if (!sessionExpiry || Date.now() > parseInt(sessionExpiry)) {
            localStorage.setItem('wpgc_session_expiry', Date.now() + (24 * 60 * 60 * 1000));
        }
    }
    
    /**
     * Load chat history from localStorage
     */
    function loadChatHistory() {
        const savedHistory = localStorage.getItem('wpgc_chat_history_' + currentSessionId);
        if (savedHistory) {
            try {
                chatHistory = JSON.parse(savedHistory);
                // Keep only last 10 messages
                if (chatHistory.length > 10) {
                    chatHistory = chatHistory.slice(-10);
                }
                displayChatHistory();
            } catch (e) {
                console.error('Error loading chat history:', e);
                chatHistory = [];
            }
        }
    }
    
    /**
     * Save chat history to localStorage
     */
    function saveChatHistory() {
        try {
            localStorage.setItem('wpgc_chat_history_' + currentSessionId, JSON.stringify(chatHistory));
        } catch (e) {
            console.error('Error saving chat history:', e);
        }
    }
    
    /**
     * Display chat history
     */
    function displayChatHistory() {
        const messagesContainer = $('#wpgc-chat-messages');
        messagesContainer.empty();
        
        chatHistory.forEach(function(message) {
            addMessageToDisplay(message.text, message.type, message.timestamp);
        });
        
        scrollToBottom();
    }
    
    /**
     * Initialize chat widget
     */
    function initChatWidget() {
        // Hide chat body initially
        $('#wpgc-chat-body').hide();
        
        // Show trigger button
        $('.wpgc-chat-trigger').show();
        
        // Add welcome message if no history
        if (chatHistory.length === 0) {
            const welcomeMessage = getOption('wpgc_chat_welcome', 'Xin chào! Tôi có thể giúp gì cho bạn?');
            addMessage(welcomeMessage, 'bot');
        }
    }
    
    /**
     * Initialize CTA buttons
     */
    function initCTAButtons() {
        // Add CTA buttons to page if not exists
        if ($('.wpgc-cta-buttons').length === 0) {
            addCTAButtons();
        }
        
        // Handle CTA button clicks
        $(document).on('click', '.wpgc-cta-book', function() {
            showBookingModal();
            logEvent('cta_book_click', { source: 'cta_button' });
        });
        
        $(document).on('click', '.wpgc-cta-hotline', function() {
            showContactPopover();
            logEvent('cta_hotline_click', { source: 'cta_button' });
        });
        
        $(document).on('click', '.wpgc-cta-chat', function() {
            toggleChat();
            logEvent('cta_chat_click', { source: 'cta_button' });
        });
    }
    
    /**
     * Add CTA buttons to page
     */
    function addCTAButtons() {
        const ctaButtons = `
            <div class="wpgc-cta-buttons">
                <button class="wpgc-cta-button wpgc-cta-book">
                    <span class="wpgc-cta-icon">📅</span>
                    <span class="wpgc-cta-text">Đặt lịch</span>
                </button>
                <button class="wpgc-cta-button wpgc-cta-hotline">
                    <span class="wpgc-cta-icon">📞</span>
                    <span class="wpgc-cta-text">Hotline</span>
                </button>
                <button class="wpgc-cta-button wpgc-cta-chat">
                    <span class="wpgc-cta-icon">💬</span>
                    <span class="wpgc-cta-text">Chat AI</span>
                </button>
            </div>
        `;
        
        $('body').append(ctaButtons);
    }
    
    /**
     * Initialize file upload
     */
    function initFileUpload() {
        // Add file upload button to chat
        const uploadButton = `
            <div class="wpgc-file-upload">
                <input type="file" id="wpgc-file-input" multiple accept="image/*,video/*" style="display: none;">
                <button type="button" class="wpgc-upload-btn" onclick="$('#wpgc-file-input').click()">
                    📎
                </button>
            </div>
        `;
        
        $('.wpgc-chat-input').append(uploadButton);
        
        // Handle file selection
        $('#wpgc-file-input').on('change', function(e) {
            handleFileUpload(e.target.files);
        });
    }
    
    /**
     * Handle file upload
     */
    function handleFileUpload(files) {
        if (!files || files.length === 0) return;
        
        // Limit to 5 files
        if (files.length > 5) {
            showNotice('Tối đa 5 file mỗi lần upload', 'warning');
            return;
        }
        
        Array.from(files).forEach(function(file) {
            // Check file size (20MB limit)
            if (file.size > 20 * 1024 * 1024) {
                showNotice(`File ${file.name} quá lớn (tối đa 20MB)`, 'warning');
                return;
            }
            
            // Check file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'video/mp4', 'video/mov'];
            if (!allowedTypes.includes(file.type)) {
                showNotice(`File ${file.name} không được hỗ trợ`, 'warning');
                return;
            }
            
            // Upload file
            uploadFile(file);
        });
    }
    
    /**
     * Upload single file
     */
    function uploadFile(file) {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('session_id', currentSessionId);
        formData.append('action', 'wpgc_upload');
        formData.append('nonce', wpgc_ajax.nonce);
        
        // Show upload progress
        const uploadId = 'upload_' + Date.now();
        addMessage(`📤 Đang tải lên: ${file.name}...`, 'system');
        
        $.ajax({
            url: wpgc_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    // Show uploaded file
                    showUploadedFile(response.data, file.name);
                    logEvent('file_uploaded', { 
                        file_name: file.name, 
                        file_size: file.size,
                        file_type: file.type 
                    });
                } else {
                    showNotice(`Lỗi upload ${file.name}: ${response.message}`, 'error');
                }
            },
            error: function() {
                showNotice(`Lỗi upload ${file.name}`, 'error');
            }
        });
    }
    
    /**
     * Show uploaded file in chat
     */
    function showUploadedFile(fileData, fileName) {
        let fileHtml = '';
        
        if (fileData.type.startsWith('image/')) {
            fileHtml = `<img src="${fileData.url}" alt="${fileName}" class="wpgc-uploaded-image" style="max-width: 200px; max-height: 200px;">`;
        } else if (fileData.type.startsWith('video/')) {
            fileHtml = `<video controls style="max-width: 200px; max-height: 200px;"><source src="${fileData.url}" type="${fileData.type}"></video>`;
        }
        
        const messageHtml = `
            <div class="wpgc-message wpgc-user-message">
                <div class="wpgc-file-message">
                    <div class="wpgc-file-info">📎 ${fileName}</div>
                    ${fileHtml}
                </div>
            </div>
        `;
        
        $('#wpgc-chat-messages').append(messageHtml);
        scrollToBottom();
    }
    
    /**
     * Initialize quick replies
     */
    function initQuickReplies() {
        // Quick replies will be added dynamically based on AI response
    }
    
    /**
     * Add quick replies to chat
     */
    function addQuickReplies(replies) {
        const quickRepliesHtml = `
            <div class="wpgc-quick-replies">
                ${replies.map(reply => `
                    <button class="wpgc-quick-reply" onclick="handleQuickReply('${reply}')">
                        ${reply}
                    </button>
                `).join('')}
            </div>
        `;
        
        $('#wpgc-chat-messages').append(quickRepliesHtml);
        scrollToBottom();
    }
    
    /**
     * Handle quick reply click
     */
    window.handleQuickReply = function(reply) {
        // Add reply as user message
        addMessage(reply, 'user');
        
        // Send to AI
        sendMessage(reply);
        
        // Remove quick replies
        $('.wpgc-quick-replies').remove();
        
        logEvent('quick_reply_clicked', { reply: reply });
    };
    
    /**
     * Initialize booking modal
     */
    function initBookingModal() {
        // Add booking modal to page if not exists
        if ($('#wpgc-booking-modal').length === 0) {
            addBookingModal();
        }
    }
    
    /**
     * Add booking modal to page
     */
    function addBookingModal() {
        const modalHtml = `
            <div id="wpgc-booking-modal" class="wpgc-modal" style="display: none;">
                <div class="wpgc-modal-content">
                    <div class="wpgc-modal-header">
                        <h3>Đặt lịch hẹn</h3>
                        <button class="wpgc-modal-close" onclick="closeBookingModal()">×</button>
                    </div>
                    <div class="wpgc-modal-body">
                        <form id="wpgc-booking-form">
                            <div class="wpgc-form-group">
                                <label for="wpgc-booking-name">Tên *</label>
                                <input type="text" id="wpgc-booking-name" name="name" required>
                            </div>
                            <div class="wpgc-form-group">
                                <label for="wpgc-booking-phone">Số điện thoại *</label>
                                <input type="tel" id="wpgc-booking-phone" name="phone" required>
                            </div>
                            <div class="wpgc-form-group">
                                <label for="wpgc-booking-address">Địa chỉ</label>
                                <input type="text" id="wpgc-booking-address" name="address">
                            </div>
                            <div class="wpgc-form-group">
                                <label for="wpgc-booking-content">Nội dung</label>
                                <textarea id="wpgc-booking-content" name="content" rows="3"></textarea>
                            </div>
                            <div class="wpgc-form-group">
                                <label for="wpgc-booking-device">Thiết bị</label>
                                <input type="text" id="wpgc-booking-device" name="device">
                            </div>
                            <div class="wpgc-form-group">
                                <label for="wpgc-booking-time">Thời gian mong muốn</label>
                                <input type="text" id="wpgc-booking-time" name="time_window" placeholder="VD: Sáng thứ 2, Chiều thứ 3">
                            </div>
                            <div class="wpgc-form-actions">
                                <button type="submit" class="wpgc-btn wpgc-btn-primary">Đặt lịch</button>
                                <button type="button" class="wpgc-btn wpgc-btn-secondary" onclick="closeBookingModal()">Hủy</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(modalHtml);
        
        // Handle form submission
        $('#wpgc-booking-form').on('submit', function(e) {
            e.preventDefault();
            submitBooking();
        });
    }
    
    /**
     * Show booking modal
     */
    window.showBookingModal = function(prefillData = {}) {
        // Prefill form if data provided
        if (prefillData.name) $('#wpgc-booking-name').val(prefillData.name);
        if (prefillData.phone) $('#wpgc-booking-phone').val(prefillData.phone);
        if (prefillData.address) $('#wpgc-booking-address').val(prefillData.address);
        if (prefillData.content) $('#wpgc-booking-content').val(prefillData.content);
        if (prefillData.device) $('#wpgc-booking-device').val(prefillData.device);
        if (prefillData.time_window) $('#wpgc-booking-time').val(prefillData.time_window);
        
        $('#wpgc-booking-modal').show();
        logEvent('booking_modal_shown', { source: prefillData.source || 'manual' });
    };
    
    /**
     * Close booking modal
     */
    window.closeBookingModal = function() {
        $('#wpgc-booking-modal').hide();
        $('#wpgc-booking-form')[0].reset();
    };
    
    /**
     * Submit booking form
     */
    function submitBooking() {
        const formData = {
            name: $('#wpgc-booking-name').val(),
            phone: $('#wpgc-booking-phone').val(),
            address: $('#wpgc-booking-address').val(),
            content: $('#wpgc-booking-content').val(),
            device: $('#wpgc-booking-device').val(),
            time_window: $('#wpgc-booking-time').val(),
            session_id: currentSessionId,
            source: 'cta'
        };
        
        // Validate required fields
        if (!formData.name || !formData.phone) {
            showNotice('Vui lòng điền đầy đủ thông tin bắt buộc', 'warning');
            return;
        }
        
        // Validate phone number
        if (!/^(\+84|84|0)[0-9]{9,10}$/.test(formData.phone)) {
            showNotice('Số điện thoại không đúng định dạng Việt Nam', 'warning');
            return;
        }
        
        // Submit booking
        $.ajax({
            url: wpgc_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_create_booking',
                nonce: wpgc_ajax.nonce,
                ...formData
            },
            success: function(response) {
                if (response.success) {
                    showNotice('Đặt lịch thành công! Chúng tôi sẽ liên hệ với bạn sớm nhất.', 'success');
                    closeBookingModal();
                    
                    // Trigger event
                    $(document).trigger('wpgc_booking_created', response.data);
                    
                    logEvent('booking_submitted', { 
                        source: 'cta',
                        booking_id: response.data.booking_id 
                    });
                } else {
                    showNotice(response.message || 'Có lỗi xảy ra khi đặt lịch', 'error');
                }
            },
            error: function() {
                showNotice('Có lỗi xảy ra khi đặt lịch', 'error');
            }
        });
    }
    
    /**
     * Initialize contact popover
     */
    function initContactPopover() {
        // Contact popover will be shown when needed
    }
    
    /**
     * Show contact popover
     */
    window.showContactPopover = function() {
        const phone = getOption('wpgc_phone', '');
        const zalo = getOption('wpgc_zalo', '');
        const messenger = getOption('wpgc_messenger', '');
        
        let contactHtml = '<div class="wpgc-contact-popover">';
        contactHtml += '<h4>Liên hệ với chúng tôi</h4>';
        
        if (phone) {
            contactHtml += `<div class="wpgc-contact-item">
                <span class="wpgc-contact-icon">📞</span>
                <a href="tel:${phone}">${phone}</a>
            </div>`;
        }
        
        if (zalo) {
            contactHtml += `<div class="wpgc-contact-item">
                <span class="wpgc-contact-icon">💬</span>
                <a href="${zalo}" target="_blank">Zalo</a>
            </div>`;
        }
        
        if (messenger) {
            contactHtml += `<div class="wpgc-contact-item">
                <span class="wpgc-contact-icon">📱</span>
                <a href="${messenger}" target="_blank">Messenger</a>
            </div>`;
        }
        
        if (!phone && !zalo && !messenger) {
            contactHtml += '<p>Chưa cấu hình thông tin liên hệ</p>';
        }
        
        contactHtml += '</div>';
        
        // Remove existing popover
        $('.wpgc-contact-popover').remove();
        
        // Add new popover
        $('body').append(contactHtml);
        
        // Position popover near CTA buttons
        const ctaButtons = $('.wpgc-cta-buttons');
        if (ctaButtons.length > 0) {
            const offset = ctaButtons.offset();
            $('.wpgc-contact-popover').css({
                position: 'absolute',
                top: offset.top - 200,
                left: offset.left,
                zIndex: 10000
            });
        }
        
        // Auto hide after 5 seconds
        setTimeout(function() {
            $('.wpgc-contact-popover').fadeOut();
        }, 5000);
        
        logEvent('contacts_shown', { source: 'cta_button' });
    }
    
    /**
     * Global chat functions
     */
    window.toggleChat = function() {
        const chatBody = $('#wpgc-chat-body');
        const trigger = $('.wpgc-chat-trigger');
        
        if (chatBody.is(':visible')) {
            chatBody.hide();
            trigger.show();
        } else {
            chatBody.show();
            trigger.hide();
            scrollToBottom();
        }
    };
    
    window.sendMessage = function(message) {
        if (!message || message.trim() === '') return;
        
        // Add user message
        addMessage(message, 'user');
        
        // Show typing indicator
        showTypingIndicator();
        
        // Send to server
        $.ajax({
            url: wpgc_ajax.ajax_url,
            type: 'POST',
            data: {
            action: 'wpgc_chat',
            message: message,
                session_id: currentSessionId,
            nonce: wpgc_ajax.nonce
            },
            success: function(response) {
                hideTypingIndicator();
                
            if (response.success) {
                    const aiResponse = response.data.ai_response;
                    
                    // Add AI response
                    addMessage(aiResponse.answer, 'bot');
                    
                    // Add safety warning if any
                    if (aiResponse.safety_warning_html) {
                        addSafetyWarning(aiResponse.safety_warning_html);
                    }
                    
                    // Add handoff message if any
                    if (aiResponse.handoff_message) {
                        addMessage(aiResponse.handoff_message, 'bot');
                    }
                    
                    // Add quick replies
                    if (aiResponse.quick_replies && aiResponse.quick_replies.length > 0) {
                        addQuickReplies(aiResponse.quick_replies);
                    }
                    
                    // Handle actions
                    if (aiResponse.action === 'propose_booking') {
                        showBookingModal(aiResponse.booking);
                    } else if (aiResponse.action === 'show_contacts') {
                        showContactPopover();
                    }
                    
                    logEvent('chat_message_sent', { 
                        message_length: message.length,
                        has_safety_issues: response.data.safety_check.safety_issues ? true : false
                    });
                } else {
                    addMessage('Xin lỗi, có lỗi xảy ra. Vui lòng thử lại.', 'error');
                }
            },
            error: function() {
                hideTypingIndicator();
                addMessage('Xin lỗi, có lỗi xảy ra. Vui lòng thử lại.', 'error');
            }
        });
    };
    
    window.addMessage = function(message, type) {
        const timestamp = new Date().toLocaleTimeString('vi-VN');
        
        // Add to history
        chatHistory.push({
            text: message,
            type: type,
            timestamp: timestamp
        });
        
        // Keep only last 10 messages
        if (chatHistory.length > 10) {
            chatHistory = chatHistory.slice(-10);
        }
        
        // Save to localStorage
        saveChatHistory();
        
        // Add to display
        addMessageToDisplay(message, type, timestamp);
        
        // Scroll to bottom
        scrollToBottom();
    };
    
    function addMessageToDisplay(message, type, timestamp) {
        const messages = $('#wpgc-chat-messages');
        const messageDiv = $('<div>')
            .addClass('wpgc-message')
            .addClass('wpgc-' + type + '-message');
        
        if (type === 'system') {
            messageDiv.html(`<div class="wpgc-system-message">${message}</div>`);
        } else {
            messageDiv.html(`
                <div class="wpgc-message-content">${message}</div>
                <div class="wpgc-message-time">${timestamp}</div>
            `);
        }
        
        messages.append(messageDiv);
    }
    
    function addSafetyWarning(warningHtml) {
        const warningDiv = $('<div>')
            .addClass('wpgc-message')
            .addClass('wpgc-safety-warning')
            .html(warningHtml);
        
        $('#wpgc-chat-messages').append(warningDiv);
    }
    
    function showTypingIndicator() {
        if (isTyping) return;
        
        isTyping = true;
        const typingDiv = $('<div>')
            .addClass('wpgc-message')
            .addClass('wpgc-typing-indicator')
            .html('<div class="wpgc-typing-dots"><span></span><span></span><span></span></div>');
        
        $('#wpgc-chat-messages').append(typingDiv);
        scrollToBottom();
    }
    
    function hideTypingIndicator() {
        isTyping = false;
        $('.wpgc-typing-indicator').remove();
    }
    
    function scrollToBottom() {
        const messages = $('#wpgc-chat-messages');
        messages.scrollTop(messages[0].scrollHeight);
    }
    
    function showNotice(message, type) {
        const noticeClass = 'wpgc-notice wpgc-notice-' + type;
        const notice = $('<div class="' + noticeClass + '">' + message + '</div>');
        
        $('body').append(notice);
        
        // Auto hide after 5 seconds
        setTimeout(function() {
            notice.fadeOut();
        }, 5000);
    }
    
    function getOption(key, defaultValue) {
        // This would normally get from WordPress options
        // For now, return default values
        return defaultValue;
    }
    
    function logEvent(eventName, payload) {
        // Log event to server
        $.ajax({
            url: wpgc_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'wpgc_log_event',
                event_name: eventName,
                payload: payload,
                session_id: currentSessionId,
                nonce: wpgc_ajax.nonce
            }
        });
    }
    
    // Enter key to send message
    $(document).on('keypress', '#wpgc-message-input', function(e) {
        if (e.key === 'Enter') {
            const message = $(this).val().trim();
            if (message) {
                sendMessage(message);
                $(this).val('');
            }
        }
    });
    
    // Click outside to close modals and popovers
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.wpgc-modal, .wpgc-contact-popover').length) {
            $('.wpgc-contact-popover').fadeOut();
        }
    });
});
