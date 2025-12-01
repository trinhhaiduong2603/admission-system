-- Thêm cột payment_status vào bảng applications
ALTER TABLE applications 
ADD COLUMN payment_status VARCHAR(20) DEFAULT 'pending' NOT NULL;

-- Cập nhật dữ liệu hiện có thành 'pending'
UPDATE applications SET payment_status = 'pending' WHERE payment_status IS NULL;