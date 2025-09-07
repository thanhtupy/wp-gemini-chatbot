<?php
/**
 * Booking Modal Template
 * Form đặt lịch hẹn sửa chữa
 */
?>
<div id="wpgc-booking-modal" class="wpgc-modal" style="display: none;">
    <div class="wpgc-modal-overlay" onclick="closeBookingModal()"></div>
    <div class="wpgc-modal-content">
        <!-- Header -->
        <div class="wpgc-modal-header">
            <div class="wpgc-modal-title">
                <div class="wpgc-modal-icon">📅</div>
                <h3>Đặt lịch hẹn sửa chữa</h3>
            </div>
            <button class="wpgc-modal-close" onclick="closeBookingModal()" aria-label="Đóng">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div class="wpgc-modal-body">
            <form id="wpgc-booking-form" class="wpgc-booking-form">
                <!-- Thông tin cá nhân -->
                <div class="wpgc-form-section">
                    <h4 class="wpgc-section-title">
                        <span class="wpgc-section-icon">👤</span>
                        Thông tin cá nhân
                    </h4>
                    
                    <div class="wpgc-form-row">
                        <div class="wpgc-form-group">
                            <label for="wpgc-booking-name" class="wpgc-form-label">
                                Họ và tên <span class="wpgc-required">*</span>
                            </label>
                            <input type="text" id="wpgc-booking-name" name="name" class="wpgc-form-input" required>
                        </div>
                        
                        <div class="wpgc-form-group">
                            <label for="wpgc-booking-phone" class="wpgc-form-label">
                                Số điện thoại <span class="wpgc-required">*</span>
                            </label>
                            <input type="tel" id="wpgc-booking-phone" name="phone" class="wpgc-form-input" required>
                        </div>
                    </div>
                    
                    <div class="wpgc-form-group">
                        <label for="wpgc-booking-address" class="wpgc-form-label">
                            Địa chỉ
                        </label>
                        <input type="text" id="wpgc-booking-address" name="address" class="wpgc-form-input" placeholder="Nhập địa chỉ của bạn">
                    </div>
                </div>

                <!-- Thông tin thiết bị -->
                <div class="wpgc-form-section">
                    <h4 class="wpgc-section-title">
                        <span class="wpgc-section-icon">💻</span>
                        Thông tin thiết bị
                    </h4>
                    
                    <div class="wpgc-form-row">
                        <div class="wpgc-form-group">
                            <label for="wpgc-booking-device" class="wpgc-form-label">
                                Loại thiết bị
                            </label>
                            <select id="wpgc-booking-device" name="device" class="wpgc-form-select">
                                <option value="">Chọn loại thiết bị</option>
                                <option value="laptop">Laptop</option>
                                <option value="desktop">Máy tính để bàn</option>
                                <option value="tablet">Máy tính bảng</option>
                                <option value="phone">Điện thoại</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>
                        
                        <div class="wpgc-form-group">
                            <label for="wpgc-booking-model" class="wpgc-form-label">
                                Model/Thương hiệu
                            </label>
                            <input type="text" id="wpgc-booking-model" name="model" class="wpgc-form-input" placeholder="VD: Dell, HP, MacBook...">
                        </div>
                    </div>
                    
                    <div class="wpgc-form-group">
                        <label for="wpgc-booking-symptom" class="wpgc-form-label">
                            Mô tả vấn đề
                        </label>
                        <textarea id="wpgc-booking-symptom" name="symptom" class="wpgc-form-textarea" rows="3" placeholder="Mô tả chi tiết vấn đề bạn gặp phải..."></textarea>
                    </div>
                </div>

                <!-- Thời gian hẹn -->
                <div class="wpgc-form-section">
                    <h4 class="wpgc-section-title">
                        <span class="wpgc-section-icon">⏰</span>
                        Thời gian hẹn
                    </h4>
                    
                    <div class="wpgc-form-row">
                        <div class="wpgc-form-group">
                            <label for="wpgc-booking-date" class="wpgc-form-label">
                                Ngày hẹn
                            </label>
                            <input type="date" id="wpgc-booking-date" name="appointment_date" class="wpgc-form-input" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="wpgc-form-group">
                            <label for="wpgc-booking-time" class="wpgc-form-label">
                                Khung giờ
                            </label>
                            <select id="wpgc-booking-time" name="time_window" class="wpgc-form-select">
                                <option value="">Chọn khung giờ</option>
                                <option value="morning">Sáng (8:00 - 12:00)</option>
                                <option value="afternoon">Chiều (13:00 - 17:00)</option>
                                <option value="evening">Tối (18:00 - 21:00)</option>
                                <option value="flexible">Linh hoạt</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="wpgc-form-group">
                        <label for="wpgc-booking-content" class="wpgc-form-label">
                            Ghi chú thêm
                        </label>
                        <textarea id="wpgc-booking-content" name="content" class="wpgc-form-textarea" rows="2" placeholder="Thông tin bổ sung hoặc yêu cầu đặc biệt..."></textarea>
                    </div>
                </div>

                <!-- File đính kèm -->
                <div class="wpgc-form-section">
                    <h4 class="wpgc-section-title">
                        <span class="wpgc-section-icon">📎</span>
                        File đính kèm (tùy chọn)
                    </h4>
                    
                    <div class="wpgc-form-group">
                        <label for="wpgc-booking-attachments" class="wpgc-form-label">
                            Hình ảnh hoặc video
                        </label>
                        <div class="wpgc-file-upload-area" onclick="document.getElementById('wpgc-booking-attachments').click()">
                            <input type="file" id="wpgc-booking-attachments" name="attachments[]" multiple accept="image/*,video/*" style="display: none;">
                            <div class="wpgc-upload-placeholder">
                                <div class="wpgc-upload-icon">📤</div>
                                <p>Click để chọn file hoặc kéo thả vào đây</p>
                                <small>Hỗ trợ: JPG, PNG, MP4 (tối đa 5 file, mỗi file 20MB)</small>
                            </div>
                        </div>
                        <div id="wpgc-uploaded-files" class="wpgc-uploaded-files"></div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="wpgc-form-actions">
                    <button type="submit" class="wpgc-btn wpgc-btn-primary">
                        <span class="wpgc-btn-icon">✅</span>
                        Đặt lịch ngay
                    </button>
                    <button type="button" class="wpgc-btn wpgc-btn-secondary" onclick="closeBookingModal()">
                        <span class="wpgc-btn-icon">❌</span>
                        Hủy bỏ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.wpgc-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wpgc-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
}

.wpgc-modal-content {
    position: relative;
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 600px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.wpgc-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 24px 0;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 20px;
}

.wpgc-modal-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.wpgc-modal-icon {
    font-size: 24px;
}

.wpgc-modal-title h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    color: #1f2937;
}

.wpgc-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    color: #6b7280;
    transition: all 0.2s ease;
}

.wpgc-modal-close:hover {
    background: #f3f4f6;
    color: #374151;
}

.wpgc-modal-body {
    padding: 24px;
}

/* Form Sections */
.wpgc-form-section {
    margin-bottom: 32px;
}

.wpgc-section-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 20px 0;
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    padding-bottom: 8px;
    border-bottom: 2px solid #e5e7eb;
}

.wpgc-section-icon {
    font-size: 18px;
}

/* Form Layout */
.wpgc-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.wpgc-form-group {
    margin-bottom: 20px;
}

.wpgc-form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #374151;
    font-size: 14px;
}

.wpgc-required {
    color: #ef4444;
}

/* Form Inputs */
.wpgc-form-input,
.wpgc-form-select,
.wpgc-form-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
    background: white;
}

.wpgc-form-input:focus,
.wpgc-form-select:focus,
.wpgc-form-textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.wpgc-form-textarea {
    resize: vertical;
    min-height: 80px;
}

/* File Upload */
.wpgc-file-upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 8px;
    padding: 32px 16px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #f9fafb;
}

.wpgc-file-upload-area:hover {
    border-color: #3b82f6;
    background: #f0f9ff;
}

.wpgc-upload-placeholder {
    color: #6b7280;
}

.wpgc-upload-icon {
    font-size: 32px;
    margin-bottom: 8px;
}

.wpgc-upload-placeholder p {
    margin: 8px 0;
    font-weight: 500;
}

.wpgc-upload-placeholder small {
    opacity: 0.7;
}

.wpgc-uploaded-files {
    margin-top: 16px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 12px;
}

.wpgc-uploaded-file {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
}

.wpgc-uploaded-file img,
.wpgc-uploaded-file video {
    width: 100%;
    height: 80px;
    object-fit: cover;
}

.wpgc-uploaded-file .wpgc-remove-file {
    position: absolute;
    top: 4px;
    right: 4px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    cursor: pointer;
    font-size: 12px;
}

/* Form Actions */
.wpgc-form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid #e5e7eb;
}

.wpgc-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.wpgc-btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.wpgc-btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.wpgc-btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.wpgc-btn-secondary:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
}

.wpgc-btn-icon {
    font-size: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .wpgc-modal-content {
        width: 95%;
        margin: 20px;
    }
    
    .wpgc-form-row {
        grid-template-columns: 1fr;
    }
    
    .wpgc-form-actions {
        flex-direction: column;
    }
    
    .wpgc-btn {
        width: 100%;
        justify-content: center;
    }
}

/* Loading States */
.wpgc-form-loading {
    opacity: 0.7;
    pointer-events: none;
}

.wpgc-btn-loading {
    position: relative;
    color: transparent;
}

.wpgc-btn-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 16px;
    height: 16px;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Success/Error States */
.wpgc-form-success {
    border-color: #10b981;
}

.wpgc-form-error {
    border-color: #ef4444;
}

.wpgc-form-message {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.wpgc-form-message.success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.wpgc-form-message.error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}
</style>

<script>
// File upload handling
document.getElementById('wpgc-booking-attachments').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const uploadedFilesContainer = document.getElementById('wpgc-uploaded-files');
    
    uploadedFilesContainer.innerHTML = '';
    
    files.forEach((file, index) => {
        const fileElement = document.createElement('div');
        fileElement.className = 'wpgc-uploaded-file';
        
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            fileElement.appendChild(img);
        } else if (file.type.startsWith('video/')) {
            const video = document.createElement('video');
            video.src = URL.createObjectURL(file);
            video.controls = true;
            fileElement.appendChild(video);
        }
        
        const removeBtn = document.createElement('button');
        removeBtn.className = 'wpgc-remove-file';
        removeBtn.innerHTML = '×';
        removeBtn.onclick = function() {
            fileElement.remove();
            // Remove from input files
            const dt = new DataTransfer();
            const input = document.getElementById('wpgc-booking-attachments');
            const { files } = input;
            
            for (let i = 0; i < files.length; i++) {
                if (i !== index) {
                    dt.items.add(files[i]);
                }
            }
            input.files = dt.files;
        };
        
        fileElement.appendChild(removeBtn);
        uploadedFilesContainer.appendChild(fileElement);
    });
});

// Drag and drop support
const uploadArea = document.querySelector('.wpgc-file-upload-area');

uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.style.borderColor = '#3b82f6';
    this.style.background = '#f0f9ff';
});

uploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.style.borderColor = '#d1d5db';
    this.style.background = '#f9fafb';
});

uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.style.borderColor = '#d1d5db';
    this.style.background = '#f9fafb';
    
    const files = Array.from(e.dataTransfer.files);
    const input = document.getElementById('wpgc-booking-attachments');
    
    // Create new FileList with dropped files
    const dt = new DataTransfer();
    files.forEach(file => dt.items.add(file));
    input.files = dt.files;
    
    // Trigger change event
    input.dispatchEvent(new Event('change'));
});
</script>
