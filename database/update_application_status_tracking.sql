-- Update Applications Table to Support Application Status Tracking
-- Add new statuses: draft, incomplete, submitted, pending, reviewing, need_supplement, approved, passed, rejected, failed

-- Modify the status column to include all tracking statuses
ALTER TABLE applications 
MODIFY COLUMN status ENUM(
    'draft',              -- Lưu tạm, chưa hoàn thành
    'incomplete',         -- Chưa đầy đủ thông tin
    'submitted',          -- Đã nộp
    'pending',            -- Chờ xử lý
    'reviewing',          -- Đang xét duyệt
    'under_review',       -- Đang được xem xét
    'need_supplement',    -- Yêu cầu bổ sung
    'require_update',     -- Cần cập nhật
    'approved',           -- Đã duyệt
    'passed',             -- Đậu
    'rejected',           -- Bị từ chối
    'failed'              -- Rớt
) DEFAULT 'draft' NOT NULL;

-- Add columns for better tracking
ALTER TABLE applications 
ADD COLUMN IF NOT EXISTS status_updated_at DATETIME NULL COMMENT 'Thời gian cập nhật trạng thái',
ADD COLUMN IF NOT EXISTS status_updated_by INT NULL COMMENT 'Người cập nhật trạng thái',
ADD COLUMN IF NOT EXISTS supplement_note TEXT NULL COMMENT 'Ghi chú yêu cầu bổ sung',
ADD COLUMN IF NOT EXISTS reviewed_by INT NULL COMMENT 'Cán bộ đánh giá',
ADD COLUMN IF NOT EXISTS reviewed_at DATETIME NULL COMMENT 'Thời gian đánh giá',
ADD COLUMN IF NOT EXISTS rejection_reason TEXT NULL COMMENT 'Lý do từ chối';

-- Add foreign key for reviewed_by if not exists
ALTER TABLE applications
ADD CONSTRAINT fk_applications_reviewed_by 
FOREIGN KEY (reviewed_by) REFERENCES staff(id) ON DELETE SET NULL;

ALTER TABLE applications
ADD CONSTRAINT fk_applications_status_updated_by 
FOREIGN KEY (status_updated_by) REFERENCES users(id) ON DELETE SET NULL;

-- Create index for better query performance
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_applications_status_updated_at ON applications(status_updated_at);
CREATE INDEX idx_applications_reviewed_by ON applications(reviewed_by);

-- Create Application Status History Table for tracking
CREATE TABLE IF NOT EXISTS application_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    old_status ENUM(
        'draft', 'incomplete', 'submitted', 'pending', 'reviewing', 'under_review',
        'need_supplement', 'require_update', 'approved', 'passed', 'rejected', 'failed'
    ),
    new_status ENUM(
        'draft', 'incomplete', 'submitted', 'pending', 'reviewing', 'under_review',
        'need_supplement', 'require_update', 'approved', 'passed', 'rejected', 'failed'
    ) NOT NULL,
    changed_by INT NULL COMMENT 'ID người thay đổi',
    change_note TEXT NULL COMMENT 'Ghi chú thay đổi',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_application_id (application_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Lịch sử thay đổi trạng thái hồ sơ';

-- Insert sample status history for existing applications
INSERT INTO application_status_history (application_id, old_status, new_status, changed_by, change_note)
SELECT 
    id,
    NULL,
    status,
    reviewed_by,
    'Trạng thái khởi tạo từ dữ liệu cũ'
FROM applications
WHERE id NOT IN (SELECT DISTINCT application_id FROM application_status_history);

-- Create trigger to automatically log status changes
DELIMITER //

CREATE TRIGGER IF NOT EXISTS tr_applications_status_change
AFTER UPDATE ON applications
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO application_status_history (
            application_id, 
            old_status, 
            new_status, 
            changed_by, 
            change_note
        ) VALUES (
            NEW.id,
            OLD.status,
            NEW.status,
            NEW.status_updated_by,
            CASE 
                WHEN NEW.status = 'need_supplement' THEN NEW.supplement_note
                WHEN NEW.status IN ('rejected', 'failed') THEN NEW.rejection_reason
                ELSE NULL
            END
        );
    END IF;
END//

DELIMITER ;

-- Update existing records to have proper timestamps
UPDATE applications 
SET status_updated_at = COALESCE(reviewed_at, updated_at, created_at)
WHERE status_updated_at IS NULL;

COMMENT ON TABLE applications IS 'Bảng hồ sơ tuyển sinh với theo dõi trạng thái chi tiết';
COMMENT ON COLUMN applications.status IS 'Trạng thái hồ sơ: draft=Lưu tạm, submitted=Đã nộp, reviewing=Đang xét duyệt, need_supplement=Yêu cầu bổ sung, approved/passed=Đậu, rejected/failed=Rớt';
COMMENT ON COLUMN applications.rejection_reason IS 'Lý do từ chối (nếu status=rejected hoặc failed)';
COMMENT ON COLUMN applications.supplement_note IS 'Ghi chú yêu cầu bổ sung tài liệu (nếu status=need_supplement)';
