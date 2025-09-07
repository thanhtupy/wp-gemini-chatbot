<?php
/**
 * CTA Buttons Template
 * Hiển thị các nút call-to-action chính
 */
?>
<div class="wpgc-cta-buttons">
    <div class="wpgc-cta-container">
        <!-- Nút Đặt lịch -->
        <button class="wpgc-cta-button wpgc-cta-book" onclick="showBookingModal()">
            <div class="wpgc-cta-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 2V5M16 2V5M3.5 4H20.5M21 19V8H3V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7 12H11M7 16H11M15 12H17M15 16H17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="wpgc-cta-content">
                <span class="wpgc-cta-title">Đặt lịch</span>
                <span class="wpgc-cta-subtitle">Hẹn sửa chữa</span>
            </div>
        </button>

        <!-- Nút Hotline -->
        <button class="wpgc-cta-button wpgc-cta-hotline" onclick="showContactPopover()">
            <div class="wpgc-cta-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2136 21.3521 21.4019C21.1469 21.5902 20.9046 21.7335 20.6407 21.8227C20.3768 21.9119 20.0973 21.9452 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77382 17.3146 6.72533 15.2661 5.18999 12.85C3.49997 10.2412 2.44824 7.27099 2.11999 4.18C2.09494 3.90347 2.12808 3.62476 2.21687 3.36162C2.30566 3.09849 2.44826 2.85685 2.63574 2.65221C2.82322 2.44758 3.05119 2.28447 3.30533 2.17326C3.55947 2.06205 3.83413 2.00526 4.10999 2H7.10999C7.59522 1.99522 8.06569 2.16708 8.43373 2.48353C8.80177 2.79999 9.042 3.23945 9.10999 3.72C9.23662 4.68007 9.47144 5.62273 9.80999 6.53C9.94454 6.88792 9.97351 7.27675 9.89382 7.64914C9.81413 8.02153 9.62884 8.36236 9.35999 8.63L8.08999 9.9C9.51413 12.3826 11.6174 14.4859 14.1 15.91L15.37 14.64C15.6376 14.3712 15.9785 14.1859 16.3509 14.1062C16.7233 14.0265 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5765C21.8437 15.9498 22.0122 16.4256 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="wpgc-cta-content">
                <span class="wpgc-cta-title">Hotline</span>
                <span class="wpgc-cta-subtitle">Tư vấn 24/7</span>
            </div>
        </button>

        <!-- Nút Chat AI -->
        <button class="wpgc-cta-button wpgc-cta-chat" onclick="toggleChat()">
            <div class="wpgc-cta-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15C21 15.5304 20.7893 16.0391 20.4142 16.4142C20.0391 16.7893 19.5304 17 19 17H7L3 21V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8 9H16M8 13H12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="wpgc-cta-content">
                <span class="wpgc-cta-title">Chat AI</span>
                <span class="wpgc-cta-subtitle">Hỗ trợ tự động</span>
            </div>
        </button>
    </div>
</div>

<style>
.wpgc-cta-buttons {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.wpgc-cta-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: flex-end;
}

.wpgc-cta-button {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    min-width: 200px;
    text-align: left;
    font-size: 14px;
    line-height: 1.2;
}

.wpgc-cta-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.wpgc-cta-button:active {
    transform: translateY(0);
}

.wpgc-cta-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    flex-shrink: 0;
}

.wpgc-cta-content {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.wpgc-cta-title {
    font-weight: 600;
    font-size: 16px;
}

.wpgc-cta-subtitle {
    font-size: 12px;
    opacity: 0.8;
    margin-top: 2px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .wpgc-cta-buttons {
        bottom: 10px;
        right: 10px;
        left: 10px;
    }
    
    .wpgc-cta-container {
        align-items: stretch;
    }
    
    .wpgc-cta-button {
        min-width: auto;
        width: 100%;
        justify-content: center;
        text-align: center;
    }
    
    .wpgc-cta-content {
        align-items: center;
    }
}

/* Animation */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.wpgc-cta-button {
    animation: slideInRight 0.5s ease-out;
}

.wpgc-cta-button:nth-child(1) { animation-delay: 0.1s; }
.wpgc-cta-button:nth-child(2) { animation-delay: 0.2s; }
.wpgc-cta-button:nth-child(3) { animation-delay: 0.3s; }

/* Hover Effects */
.wpgc-cta-button:hover .wpgc-cta-icon {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.wpgc-cta-button:hover .wpgc-cta-title {
    transform: translateX(2px);
}

/* Focus States */
.wpgc-cta-button:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
}

/* Loading State */
.wpgc-cta-button.loading {
    opacity: 0.7;
    cursor: not-allowed;
}

.wpgc-cta-button.loading .wpgc-cta-icon {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
