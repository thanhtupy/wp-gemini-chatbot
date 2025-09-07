<?php
/**
 * Contact Popover Template
 * Hiển thị thông tin liên hệ khi click vào nút Hotline
 */
?>
<div id="wpgc-contact-popover" class="wpgc-contact-popover" style="display: none;">
    <div class="wpgc-contact-header">
        <h4>📞 Liên hệ với chúng tôi</h4>
        <button class="wpgc-contact-close" onclick="closeContactPopover()" aria-label="Đóng">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
    
    <div class="wpgc-contact-content">
        <!-- Hotline -->
        <div class="wpgc-contact-item wpgc-contact-hotline">
            <div class="wpgc-contact-icon">📞</div>
            <div class="wpgc-contact-info">
                <span class="wpgc-contact-label">Hotline 24/7</span>
                <a href="tel:<?php echo esc_attr(get_option('wpgc_phone', '1900-xxxx')); ?>" class="wpgc-contact-value">
                    <?php echo esc_html(get_option('wpgc_phone', '1900-xxxx')); ?>
                </a>
            </div>
            <div class="wpgc-contact-actions">
                <a href="tel:<?php echo esc_attr(get_option('wpgc_phone', '1900-xxxx')); ?>" class="wpgc-contact-btn wpgc-contact-btn-call">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2136 21.3521 21.4019C21.1469 21.5902 20.9046 21.7335 20.6407 21.8227C20.3768 21.9119 20.0973 21.9452 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77382 17.3146 6.72533 15.2661 5.18999 12.85C3.49997 10.2412 2.44824 7.27099 2.11999 4.18C2.09494 3.90347 2.12808 3.62476 2.21687 3.36162C2.30566 3.09849 2.44826 2.85685 2.63574 2.65221C2.82322 2.44758 3.05119 2.28447 3.30533 2.17326C3.55947 2.06205 3.83413 2.00526 4.10999 2H7.10999C7.59522 1.99522 8.06569 2.16708 8.43373 2.48353C8.80177 2.79999 9.042 3.23945 9.10999 3.72C9.23662 4.68007 9.47144 5.62273 9.80999 6.53C9.94454 6.88792 9.97351 7.27675 9.89382 7.64914C9.81413 8.02153 9.62884 8.36236 9.35999 8.63L8.08999 9.9C9.51413 12.3826 11.6174 14.4859 14.1 15.91L15.37 14.64C15.6376 14.3712 15.9785 14.1859 16.3509 14.1062C16.7233 14.0265 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5765C21.8437 15.9498 22.0122 16.4256 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Gọi ngay
                </a>
            </div>
        </div>

        <!-- Zalo -->
        <?php if (get_option('wpgc_zalo')): ?>
        <div class="wpgc-contact-item wpgc-contact-zalo">
            <div class="wpgc-contact-icon">💬</div>
            <div class="wpgc-contact-info">
                <span class="wpgc-contact-label">Zalo</span>
                <a href="<?php echo esc_url(get_option('wpgc_zalo')); ?>" target="_blank" class="wpgc-contact-value">
                    Chat Zalo
                </a>
            </div>
            <div class="wpgc-contact-actions">
                <a href="<?php echo esc_url(get_option('wpgc_zalo')); ?>" target="_blank" class="wpgc-contact-btn wpgc-contact-btn-zalo">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 15C21 15.5304 20.7893 16.0391 20.4142 16.4142C20.0391 16.7893 19.5304 17 19 17H7L3 21V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 9H16M8 13H12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Chat
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Messenger -->
        <?php if (get_option('wpgc_messenger')): ?>
        <div class="wpgc-contact-item wpgc-contact-messenger">
            <div class="wpgc-contact-icon">📱</div>
            <div class="wpgc-contact-info">
                <span class="wpgc-contact-label">Messenger</span>
                <a href="<?php echo esc_url(get_option('wpgc_messenger')); ?>" target="_blank" class="wpgc-contact-value">
                    Chat Facebook
                </a>
            </div>
            <div class="wpgc-contact-actions">
                <a href="<?php echo esc_url(get_option('wpgc_messenger')); ?>" target="_blank" class="wpgc-contact-btn wpgc-contact-btn-messenger">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 15C21 15.5304 20.7893 16.0391 20.4142 16.4142C20.0391 16.7893 19.5304 17 19 17H7L3 21V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 9H16M8 13H12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Chat
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Thông tin bổ sung -->
        <div class="wpgc-contact-extra">
            <div class="wpgc-contact-schedule">
                <div class="wpgc-contact-icon">⏰</div>
                <div class="wpgc-contact-info">
                    <span class="wpgc-contact-label">Giờ làm việc</span>
                    <span class="wpgc-contact-value">Thứ 2 - Chủ nhật: 8:00 - 21:00</span>
                </div>
            </div>
            
            <div class="wpgc-contact-location">
                <div class="wpgc-contact-icon">📍</div>
                <div class="wpgc-contact-info">
                    <span class="wpgc-contact-label">Địa chỉ</span>
                    <span class="wpgc-contact-value">123 Đường ABC, Quận XYZ, TP.HCM</span>
                </div>
            </div>
        </div>

        <!-- Nút đặt lịch nhanh -->
        <div class="wpgc-contact-actions-main">
            <button class="wpgc-contact-btn wpgc-contact-btn-booking" onclick="showBookingModal()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 2V5M16 2V5M3.5 4H20.5M21 19V8H3V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7 12H11M7 16H11M15 12H17M15 16H17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Đặt lịch ngay
            </button>
        </div>
    </div>
</div>

<style>
.wpgc-contact-popover {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 400px;
    width: 90%;
    z-index: 10001;
    animation: contactSlideIn 0.3s ease-out;
    border: 1px solid #e5e7eb;
}

@keyframes contactSlideIn {
    from {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
}

.wpgc-contact-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 20px 0;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 16px;
}

.wpgc-contact-header h4 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1f2937;
}

.wpgc-contact-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    color: #6b7280;
    transition: all 0.2s ease;
}

.wpgc-contact-close:hover {
    background: #f3f4f6;
    color: #374151;
}

.wpgc-contact-content {
    padding: 20px;
}

/* Contact Items */
.wpgc-contact-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    border-radius: 12px;
    margin-bottom: 12px;
    transition: all 0.2s ease;
    border: 1px solid #f3f4f6;
}

.wpgc-contact-item:hover {
    border-color: #d1d5db;
    background: #f9fafb;
    transform: translateY(-1px);
}

.wpgc-contact-icon {
    font-size: 24px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    border-radius: 50%;
    flex-shrink: 0;
}

.wpgc-contact-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.wpgc-contact-label {
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.wpgc-contact-value {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    text-decoration: none;
    transition: color 0.2s ease;
}

.wpgc-contact-value:hover {
    color: #3b82f6;
}

.wpgc-contact-actions {
    display: flex;
    gap: 8px;
}

/* Contact Buttons */
.wpgc-contact-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    white-space: nowrap;
}

.wpgc-contact-btn-call {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.wpgc-contact-btn-call:hover {
    background: linear-gradient(135deg, #059669, #047857);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.wpgc-contact-btn-zalo {
    background: linear-gradient(135deg, #0068ff, #0052cc);
    color: white;
}

.wpgc-contact-btn-zalo:hover {
    background: linear-gradient(135deg, #0052cc, #003d99);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 104, 255, 0.3);
}

.wpgc-contact-btn-messenger {
    background: linear-gradient(135deg, #0084ff, #0066cc);
    color: white;
}

.wpgc-contact-btn-messenger:hover {
    background: linear-gradient(135deg, #0066cc, #004d99);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 132, 255, 0.3);
}

/* Contact Extra Info */
.wpgc-contact-extra {
    margin: 20px 0;
    padding: 20px;
    background: #f9fafb;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.wpgc-contact-schedule,
.wpgc-contact-location {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.wpgc-contact-schedule:last-child,
.wpgc-contact-location:last-child {
    margin-bottom: 0;
}

.wpgc-contact-extra .wpgc-contact-icon {
    font-size: 20px;
    width: 32px;
    height: 32px;
    background: white;
}

.wpgc-contact-extra .wpgc-contact-label {
    font-size: 11px;
    color: #6b7280;
}

.wpgc-contact-extra .wpgc-contact-value {
    font-size: 14px;
    color: #374151;
}

/* Main Action Button */
.wpgc-contact-actions-main {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.wpgc-contact-btn-booking {
    width: 100%;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    font-size: 14px;
    padding: 14px 24px;
    justify-content: center;
}

.wpgc-contact-btn-booking:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .wpgc-contact-popover {
        width: 95%;
        max-width: none;
        margin: 20px;
    }
    
    .wpgc-contact-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .wpgc-contact-actions {
        width: 100%;
        justify-content: stretch;
    }
    
    .wpgc-contact-btn {
        flex: 1;
        justify-content: center;
    }
}

/* Focus States */
.wpgc-contact-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
}

/* Loading States */
.wpgc-contact-btn.loading {
    opacity: 0.7;
    cursor: not-allowed;
}

.wpgc-contact-btn.loading svg {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Hover Effects */
.wpgc-contact-item:hover .wpgc-contact-icon {
    transform: scale(1.1);
}

.wpgc-contact-item:hover .wpgc-contact-value {
    transform: translateX(2px);
}

/* Animation Delays */
.wpgc-contact-item:nth-child(1) { animation-delay: 0.1s; }
.wpgc-contact-item:nth-child(2) { animation-delay: 0.2s; }
.wpgc-contact-item:nth-child(3) { animation-delay: 0.3s; }
</style>

<script>
// Close contact popover when clicking outside
document.addEventListener('click', function(e) {
    const popover = document.getElementById('wpgc-contact-popover');
    const ctaButtons = document.querySelector('.wpgc-cta-buttons');
    
    if (popover && popover.style.display !== 'none') {
        if (!popover.contains(e.target) && !ctaButtons.contains(e.target)) {
            closeContactPopover();
        }
    }
});

// Close contact popover
function closeContactPopover() {
    const popover = document.getElementById('wpgc-contact-popover');
    if (popover) {
        popover.style.display = 'none';
    }
}

// Show contact popover
function showContactPopover() {
    const popover = document.getElementById('wpgc-contact-popover');
    if (popover) {
        popover.style.display = 'block';
        
        // Position near CTA buttons
        const ctaButtons = document.querySelector('.wpgc-cta-buttons');
        if (ctaButtons) {
            const rect = ctaButtons.getBoundingClientRect();
            popover.style.top = (rect.top - 300) + 'px';
            popover.style.left = (rect.left - 200) + 'px';
            popover.style.transform = 'none';
        }
    }
}

// Add click event to contact buttons
document.addEventListener('DOMContentLoaded', function() {
    const contactButtons = document.querySelectorAll('.wpgc-contact-btn');
    
    contactButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Add loading state
            this.classList.add('loading');
            
            // Remove loading state after action
            setTimeout(() => {
                this.classList.remove('loading');
            }, 1000);
        });
    });
});
</script>
