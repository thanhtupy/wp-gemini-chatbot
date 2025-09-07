<?php
/**
 * Chat Widget Template
 */
?>
<div id="wpgc-chat-widget" class="wpgc-chat-widget">
    <div class="wpgc-chat-header">
        <span class="wpgc-chat-title">Chat với chúng tôi</span>
        <button class="wpgc-chat-toggle" onclick="toggleChat()">×</button>
    </div>
    
    <div class="wpgc-chat-body" id="wpgc-chat-body">
        <div class="wpgc-chat-messages" id="wpgc-chat-messages">
            <div class="wpgc-message wpgc-bot-message">
                Xin chào! Tôi có thể giúp gì cho bạn?
            </div>
        </div>
        
        <div class="wpgc-chat-input">
            <input type="text" id="wpgc-message-input" placeholder="Nhập tin nhắn..." />
            <button onclick="sendMessage()">Gửi</button>
        </div>
    </div>
    
    <div class="wpgc-chat-trigger" onclick="toggleChat()">
        <span>💬</span>
    </div>
</div>

<script>
function toggleChat() {
    const chatBody = document.getElementById('wpgc-chat-body');
    const trigger = document.querySelector('.wpgc-chat-trigger');
    
    if (chatBody.style.display === 'none') {
        chatBody.style.display = 'block';
        trigger.style.display = 'none';
    } else {
        chatBody.style.display = 'none';
        trigger.style.display = 'block';
    }
}

function sendMessage() {
    const input = document.getElementById('wpgc-message-input');
    const message = input.value.trim();
    
    if (!message) return;
    
    // Add user message
    addMessage(message, 'user');
    input.value = '';
    
    // Send to server
    jQuery.post(wpgc_ajax.ajax_url, {
        action: 'wpgc_chat',
        message: message,
        session_id: 'session_' + Date.now(),
        nonce: wpgc_ajax.nonce
    }, function(response) {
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
                showContacts();
            }
        }
    });
}

function addMessage(message, type) {
    const messages = document.getElementById('wpgc-chat-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `wpgc-message wpgc-${type}-message`;
    messageDiv.textContent = message;
    messages.appendChild(messageDiv);
    messages.scrollTop = messages.scrollHeight;
}

function addSafetyWarning(warningHtml) {
    const messages = document.getElementById('wpgc-chat-messages');
    const warningDiv = document.createElement('div');
    warningDiv.className = 'wpgc-safety-warning';
    warningDiv.innerHTML = warningHtml;
    messages.appendChild(warningDiv);
    messages.scrollTop = messages.scrollHeight;
}

function addQuickReplies(replies) {
    const messages = document.getElementById('wpgc-chat-messages');
    const repliesDiv = document.createElement('div');
    repliesDiv.className = 'wpgc-quick-replies';
    
    replies.forEach(reply => {
        const button = document.createElement('button');
        button.className = 'wpgc-quick-reply-btn';
        button.textContent = reply;
        button.onclick = () => handleQuickReply(reply);
        repliesDiv.appendChild(button);
    });
    
    messages.appendChild(repliesDiv);
    messages.scrollTop = messages.scrollHeight;
}

function handleQuickReply(reply) {
    if (reply === 'Đặt lịch ngay') {
        showBookingModal();
    } else if (reply === 'Liên hệ') {
        showContacts();
    } else {
        // Send as regular message
        document.getElementById('wpgc-message-input').value = reply;
        sendMessage();
    }
}

function showBookingModal(bookingData = {}) {
    // Simple modal for now
    const modal = document.createElement('div');
    modal.className = 'wpgc-booking-modal';
    modal.innerHTML = `
        <div class="wpgc-modal-content">
            <h3>Đặt lịch sửa chữa</h3>
            <form id="wpgc-booking-form">
                <input type="text" name="name" placeholder="Họ tên" value="${bookingData.name || ''}" required>
                <input type="tel" name="phone" placeholder="Số điện thoại" value="${bookingData.phone || ''}" required>
                <textarea name="content" placeholder="Mô tả vấn đề" required>${bookingData.symptom || ''}</textarea>
                <button type="submit">Đặt lịch</button>
            </form>
            <button class="wpgc-modal-close" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Handle form submission
    document.getElementById('wpgc-booking-form').onsubmit = function(e) {
        e.preventDefault();
        submitBooking(this);
    };
}

function showContacts() {
    const contacts = document.createElement('div');
    contacts.className = 'wpgc-contacts-popup';
    contacts.innerHTML = `
        <div class="wpgc-contacts-content">
            <h3>Thông tin liên hệ</h3>
            <p>📞 Hotline: <a href="tel:0123456789">0123 456 789</a></p>
            <p>📱 Zalo: <a href="https://zalo.me/0123456789">0123 456 789</a></p>
            <p>💬 Facebook: <a href="https://facebook.com/suamaylanhdongxoai">Suamaylanhdongxoai</a></p>
            <button onclick="this.parentElement.parentElement.remove()">Đóng</button>
        </div>
    `;
    
    document.body.appendChild(contacts);
}

function submitBooking(form) {
    const formData = new FormData(form);
    formData.append('action', 'wpgc_create_booking');
    formData.append('nonce', wpgc_ajax.nonce);
    formData.append('session_id', 'session_' + Date.now());
    
    fetch(wpgc_ajax.ajax_url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            addMessage('Đặt lịch thành công! ' + data.message, 'bot');
            form.parentElement.parentElement.remove();
        } else {
            addMessage('Lỗi: ' + data.message, 'bot');
        }
    });
}

// Enter key to send
document.getElementById('wpgc-message-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});
</script>
