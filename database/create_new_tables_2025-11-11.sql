-- SQL Scripts để cài đặt các tính năng mới (11/11/2025)
-- Chạy các câu lệnh này trên database

-- ========================================
-- 1. Bảng Support Tickets (Hỗ trợ Thí Sinh)
-- ========================================

CREATE TABLE IF NOT EXISTS support_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL COMMENT 'application, payment, result, document, account, other',
    message LONGTEXT NOT NULL,
    status ENUM('open', 'replied', 'closed') DEFAULT 'open' COMMENT 'open: chờ trả lời, replied: đã trả lời, closed: đã đóng',
    response LONGTEXT NULL,
    responded_at DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_status (user_id, status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 2. Bảng Exam Results (Kết Quả Thi)
-- ========================================

CREATE TABLE IF NOT EXISTS exam_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    exam_score DECIMAL(5, 2) NULL,
    result_text VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    UNIQUE KEY unique_app (application_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 3. Cột bổ sung cho Applications
-- ========================================

-- Kiểm tra và thêm cột nếu chưa có
ALTER TABLE applications 
ADD COLUMN IF NOT EXISTS rejection_reason VARCHAR(255) NULL COMMENT 'Lý do từ chối hồ sơ',
ADD COLUMN IF NOT EXISTS reviewed_by INT NULL COMMENT 'ID của nhân viên duyệt',
ADD COLUMN IF NOT EXISTS reviewed_at DATETIME NULL COMMENT 'Thời gian duyệt',
ADD COLUMN IF NOT EXISTS internal_notes LONGTEXT NULL COMMENT 'Ghi chú nội bộ của nhân viên';

-- Thêm foreign key nếu chưa có
ALTER TABLE applications
ADD CONSTRAINT IF NOT EXISTS fk_reviewed_by FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL;

-- ========================================
-- 4. Cập nhật Notifications (thêm cột type nếu chưa có)
-- ========================================

-- Kiểm tra và thêm cột nếu chưa có
ALTER TABLE notifications 
ADD COLUMN IF NOT EXISTS type VARCHAR(50) DEFAULT 'info' COMMENT 'info, success, warning, error, application, payment, system';

-- ========================================
-- 5. Cập nhật Users (thêm cột status nếu chưa có)
-- ========================================

ALTER TABLE users
ADD COLUMN IF NOT EXISTS status ENUM('active', 'inactive') DEFAULT 'active' COMMENT 'Trạng thái tài khoản';

-- ========================================
-- 6. Dữ liệu mẫu (Support Tickets)
-- ========================================

-- Thêm ticket mẫu (thay 1 bằng user_id thực tế)
-- INSERT INTO support_tickets (user_id, subject, category, message, status, response, responded_at)
-- VALUES (1, 'Làm thế nào để tải lên tài liệu?', 'document', 'Tôi gặp lỗi khi tải lên file PDF', 'replied', 'Vui lòng đảm bảo file không quá 10MB', NOW());

-- ========================================
-- 7. Kiểm tra dữ liệu (Optional)
-- ========================================

-- Xem tất cả support tickets
-- SELECT * FROM support_tickets ORDER BY created_at DESC;

-- Xem ticket chưa trả lời
-- SELECT * FROM support_tickets WHERE status = 'open' ORDER BY created_at ASC;

-- Xem hồ sơ có rejection_reason
-- SELECT id, application_code, rejection_reason, reviewed_at FROM applications WHERE rejection_reason IS NOT NULL;

-- ========================================
-- 8. Index bổ sung để tối ưu
-- ========================================

ALTER TABLE applications ADD INDEX IF NOT EXISTS idx_status_student (status, student_id);
ALTER TABLE applications ADD INDEX IF NOT EXISTS idx_reviewed (reviewed_at, status);
ALTER TABLE applications ADD INDEX IF NOT EXISTS idx_submitted (submitted_at);

-- ========================================
-- 9. Kiểm tra version database
-- ========================================

-- Xem thông tin database
-- SELECT VERSION();
-- SELECT DATABASE();
-- SHOW TABLE STATUS;

-- Nếu gặp lỗi, kiểm tra:
-- - MySQL/MariaDB version >= 5.7
-- - Charset là utf8mb4
-- - Quyền CREATE TABLE, ALTER TABLE

COMMIT;
