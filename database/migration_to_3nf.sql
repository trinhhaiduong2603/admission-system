-- =====================================================
-- MIGRATION SCRIPT: Chuyển dữ liệu sang Schema 3NF
-- HỆ THỐNG TUYỂN SINH ĐẠI HỌC
-- =====================================================
-- Phiên bản: 2.0.0
-- Ngày tạo: 2025-01-18
-- Mục đích: Migrate dữ liệu từ schema cũ sang schema 3NF
-- LƯU Ý: Chạy script này SAU KHI đã chạy schema_3nf.sql
-- =====================================================

-- =====================================================
-- BƯỚC 1: BACKUP DỮ LIỆU CŨ
-- =====================================================
-- Khuyến nghị: Backup database trước khi chạy script này
-- Sử dụng: sqlite3 database.db ".backup backup_before_3nf.db"

-- =====================================================
-- BƯỚC 2: MIGRATE DỮ LIỆU NGƯỜI DÙNG
-- =====================================================

-- 2.1: Migrate dữ liệu sinh viên từ bảng users sang bảng students
INSERT INTO students (
    user_id, full_name, birth_date, gender, address, 
    province, created_at, updated_at
)
SELECT 
    u.id,
    u.full_name,
    a.birth_date,                    -- Lấy từ applications nếu có
    a.gender,                        -- Lấy từ applications nếu có
    a.address,                       -- Lấy từ applications nếu có
    NULL,                            -- province sẽ extract sau
    u.created_at,
    u.updated_at
FROM users u
LEFT JOIN applications a ON u.id = a.student_id
WHERE u.user_type = 'student'
GROUP BY u.id;                       -- GROUP BY để tránh duplicate nếu có nhiều application

-- 2.2: Migrate dữ liệu nhân viên từ bảng users sang bảng staff
INSERT INTO staff (
    user_id, full_name, department, role, created_at, updated_at
)
SELECT 
    id,
    full_name,
    COALESCE(department, 'Chưa phân công'), -- Default nếu NULL
    COALESCE(role, 'Nhân viên'),            -- Default nếu NULL
    created_at,
    updated_at
FROM users
WHERE user_type = 'staff';

-- 2.3: Migrate dữ liệu quản trị viên từ bảng users sang bảng admins
INSERT INTO admins (
    user_id, full_name, permission_level, created_at, updated_at
)
SELECT 
    id,
    full_name,
    10,                              -- Admin có quyền cao nhất
    created_at,
    updated_at
FROM users
WHERE user_type = 'admin';

-- =====================================================
-- BƯỚC 3: MIGRATE DỮ LIỆU TRƯỜNG THPT
-- =====================================================

-- 3.1: Tạo danh sách trường THPT từ applications (loại bỏ duplicate)
INSERT INTO high_schools (school_name, province)
SELECT DISTINCT 
    high_school,
    NULL                             -- Province sẽ cập nhật sau
FROM applications
WHERE high_school IS NOT NULL 
  AND TRIM(high_school) != '';

-- =====================================================
-- BƯỚC 4: MIGRATE DỮ LIỆU HỒ SƠ TUYỂN SINH
-- =====================================================

-- 4.1: Migrate hồ sơ sang bảng mới
INSERT INTO applications_new (
    id, student_id, application_code, major_id, admission_method,
    high_school_id, graduation_year, status, payment_status,
    rejection_reason, reviewed_by, reviewed_at, internal_notes,
    submitted_at, created_at, updated_at
)
SELECT 
    a.id,
    a.student_id,
    a.application_code,
    COALESCE(m.id, 1),               -- major_id (mặc định = 1 nếu không tìm thấy)
    a.admission_method,
    hs.id,                           -- high_school_id
    a.graduation_year,
    a.status,
    COALESCE(a.payment_status, 'pending'),
    a.rejection_reason,
    a.reviewed_by,
    a.reviewed_at,
    a.internal_notes,
    a.submitted_at,
    a.created_at,
    a.updated_at
FROM applications a
LEFT JOIN majors m ON a.major = m.major_code OR a.major = m.major_name
LEFT JOIN high_schools hs ON a.high_school = hs.school_name;

-- 4.2: Migrate điểm số từ applications sang application_scores
-- Điểm Toán
INSERT INTO application_scores (application_id, subject_id, score, score_type)
SELECT 
    a.id,
    (SELECT id FROM subjects WHERE subject_code = 'MATH'),
    a.math_score,
    'highschool'
FROM applications a
WHERE a.math_score IS NOT NULL;

-- Điểm Lý
INSERT INTO application_scores (application_id, subject_id, score, score_type)
SELECT 
    a.id,
    (SELECT id FROM subjects WHERE subject_code = 'PHYSICS'),
    a.physics_score,
    'highschool'
FROM applications a
WHERE a.physics_score IS NOT NULL;

-- Điểm Hóa
INSERT INTO application_scores (application_id, subject_id, score, score_type)
SELECT 
    a.id,
    (SELECT id FROM subjects WHERE subject_code = 'CHEMISTRY'),
    a.chemistry_score,
    'highschool'
FROM applications a
WHERE a.chemistry_score IS NOT NULL;

-- Điểm Văn
INSERT INTO application_scores (application_id, subject_id, score, score_type)
SELECT 
    a.id,
    (SELECT id FROM subjects WHERE subject_code = 'LITERATURE'),
    a.literature_score,
    'highschool'
FROM applications a
WHERE a.literature_score IS NOT NULL;

-- Điểm Anh
INSERT INTO application_scores (application_id, subject_id, score, score_type)
SELECT 
    a.id,
    (SELECT id FROM subjects WHERE subject_code = 'ENGLISH'),
    a.english_score,
    'highschool'
FROM applications a
WHERE a.english_score IS NOT NULL;

-- =====================================================
-- BƯỚC 5: MIGRATE DỮ LIỆU TÀI LIỆU
-- =====================================================

-- 5.1: Migrate documents với mapping document_type
INSERT INTO documents_new (
    id, application_id, document_type_id, file_name, file_path,
    file_size, mime_type, verification_status, uploaded_at
)
SELECT 
    d.id,
    d.application_id,
    COALESCE(dt.id, 
        (SELECT id FROM document_types WHERE type_code = 'OTHER' LIMIT 1),
        1
    ),                               -- Tìm type_id hoặc dùng mặc định
    d.file_name,
    d.file_path,
    d.file_size,
    d.mime_type,
    'pending',                       -- Mặc định chưa xác minh
    d.uploaded_at
FROM documents d
LEFT JOIN document_types dt ON 
    LOWER(d.document_type) = LOWER(dt.type_name) OR
    LOWER(d.document_type) = LOWER(dt.type_code);

-- 5.2: Thêm document_type 'OTHER' nếu chưa có
INSERT OR IGNORE INTO document_types (type_code, type_name, description, is_required, display_order)
VALUES ('OTHER', 'Khác', 'Tài liệu khác', 0, 99);

-- =====================================================
-- BƯỚC 6: MIGRATE DỮ LIỆU THANH TOÁN
-- =====================================================

-- 6.1: Migrate payments
INSERT INTO payments_new (
    id, application_id, amount, payment_method, payment_date,
    status, transaction_id, notes, created_at
)
SELECT 
    id,
    application_id,
    amount,
    payment_method,
    payment_date,
    status,
    transaction_id,
    NULL,                            -- notes mới thêm
    created_at
FROM payments;

-- =====================================================
-- BƯỚC 7: MIGRATE DỮ LIỆU LỊCH THI VÀ KẾT QUẢ
-- =====================================================

-- 7.1: Migrate exam_schedule
-- Lưu ý: Cần có dữ liệu trong exam_rooms trước
INSERT INTO exam_schedule_new (
    id, exam_date, exam_time, duration, subject_id, major_id, room_id,
    max_students, notes, is_active, created_at
)
SELECT 
    es.id,
    es.exam_date,
    es.exam_time,
    90,                              -- duration mặc định 90 phút
    COALESCE(s.id, 1),               -- subject_id
    COALESCE(m.id, 1),               -- major_id
    COALESCE(
        (SELECT er.id FROM exam_rooms er 
         JOIN exam_locations el ON er.location_id = el.id
         WHERE el.location_name LIKE '%' || es.location || '%'
         AND er.room_name LIKE '%' || es.room || '%'
         LIMIT 1),
        1                            -- room_id mặc định
    ),
    30,                              -- max_students
    es.notes,
    1,                               -- is_active
    es.created_at
FROM exam_schedule es
LEFT JOIN subjects s ON es.subject = s.subject_name OR es.subject = s.subject_code
LEFT JOIN majors m ON es.major = m.major_name OR es.major = m.major_code;

-- 7.2: Migrate exam_results
INSERT INTO exam_results_new (
    id, application_id, total_score, result_status, notes, created_at
)
SELECT 
    id,
    application_id,
    exam_score,                      -- Đổi tên cột
    CASE 
        WHEN result_text LIKE '%Đạt%' OR result_text LIKE '%Pass%' THEN 'pass'
        WHEN result_text LIKE '%Không đạt%' OR result_text LIKE '%Fail%' THEN 'fail'
        ELSE 'pending'
    END,
    NULL,
    created_at
FROM exam_results;

-- =====================================================
-- BƯỚC 8: MIGRATE DỮ LIỆU HỖ TRỢ
-- =====================================================

-- 8.1: Tạo mapping category nếu chưa có
INSERT OR IGNORE INTO support_categories (category_code, category_name)
SELECT DISTINCT
    UPPER(REPLACE(category, ' ', '_')),  -- Tạo code từ tên
    category
FROM support_tickets
WHERE category IS NOT NULL AND TRIM(category) != '';

-- 8.2: Migrate support_tickets
INSERT INTO support_tickets_new (
    id, user_id, category_id, subject, message, priority, status,
    response, responded_at, created_at
)
SELECT 
    st.id,
    st.user_id,
    COALESCE(sc.id, 
        (SELECT id FROM support_categories WHERE category_code = 'OTHER' LIMIT 1),
        1
    ),
    st.subject,
    st.message,
    'normal',                        -- priority mặc định
    st.status,
    st.response,
    st.responded_at,
    st.created_at
FROM support_tickets st
LEFT JOIN support_categories sc ON 
    LOWER(st.category) = LOWER(sc.category_name) OR
    UPPER(REPLACE(st.category, ' ', '_')) = sc.category_code;

-- 8.3: Migrate response thành ticket_messages (nếu có response)
INSERT INTO ticket_messages (ticket_id, sender_id, message, is_internal, created_at)
SELECT 
    st.id,
    COALESCE(st.responded_by, 
        (SELECT id FROM users WHERE user_type = 'admin' LIMIT 1),
        1
    ),
    st.response,
    0,                               -- Không phải internal
    COALESCE(st.responded_at, st.created_at)
FROM support_tickets_new st
WHERE st.response IS NOT NULL AND TRIM(st.response) != '';

-- =====================================================
-- BƯỚC 9: MIGRATE DỮ LIỆU THÔNG BÁO
-- =====================================================

-- 9.1: Migrate notifications
INSERT INTO notifications_new (
    id, title, content, link, notification_type_id, recipient_id,
    recipient_type, is_read, created_at
)
SELECT 
    n.id,
    n.title,
    n.content,
    n.link,
    COALESCE(nt.id, 
        (SELECT id FROM notification_types WHERE type_code = 'info' LIMIT 1),
        1
    ),
    n.student_id,                    -- Đổi tên cột
    CASE 
        WHEN n.student_id IS NOT NULL THEN 'student'
        ELSE 'all'
    END,
    0,                               -- Chưa đọc
    n.created_at
FROM notifications n
LEFT JOIN notification_types nt ON 
    LOWER(n.type) = LOWER(nt.type_code) OR
    LOWER(n.type) = LOWER(nt.type_name);

-- =====================================================
-- BƯỚC 10: CẬP NHẬT DỮ LIỆU SAU MIGRATION
-- =====================================================

-- 10.1: Cập nhật province cho students từ address
UPDATE students
SET province = CASE
    WHEN address LIKE '%Hà Nội%' OR address LIKE '%Ha Noi%' THEN 'Hà Nội'
    WHEN address LIKE '%Hồ Chí Minh%' OR address LIKE '%TP.HCM%' OR address LIKE '%Sài Gòn%' THEN 'Hồ Chí Minh'
    WHEN address LIKE '%Đà Nẵng%' OR address LIKE '%Da Nang%' THEN 'Đà Nẵng'
    WHEN address LIKE '%Hải Phòng%' THEN 'Hải Phòng'
    WHEN address LIKE '%Cần Thơ%' THEN 'Cần Thơ'
    ELSE NULL
END
WHERE province IS NULL AND address IS NOT NULL;

-- 10.2: Cập nhật province cho high_schools
UPDATE high_schools
SET province = 'Hà Nội'
WHERE province IS NULL;              -- Mặc định Hà Nội, cần cập nhật thủ công sau

-- =====================================================
-- BƯỚC 11: XÓA CÁC CỘT KHÔNG CẦN THIẾT (TÙY CHỌN)
-- =====================================================
-- LƯU Ý: SQLite không hỗ trợ DROP COLUMN trực tiếp
-- Cần tạo bảng mới và copy dữ liệu nếu muốn xóa cột

-- Tạm thời giữ lại bảng cũ để kiểm tra
-- Sau khi verify dữ liệu, có thể DROP bảng cũ và RENAME bảng _new

-- =====================================================
-- BƯỚC 12: TẠO INDEXES BỔ SUNG (NẾU CẦN)
-- =====================================================

-- Indexes đã được tạo trong schema_3nf.sql

-- =====================================================
-- BƯỚC 13: VERIFY DỮ LIỆU
-- =====================================================

-- 13.1: Kiểm tra số lượng records
SELECT 'users - students' as table_name, 
    (SELECT COUNT(*) FROM users WHERE user_type = 'student') as old_count,
    (SELECT COUNT(*) FROM students) as new_count;

SELECT 'users - staff' as table_name,
    (SELECT COUNT(*) FROM users WHERE user_type = 'staff') as old_count,
    (SELECT COUNT(*) FROM staff) as new_count;

SELECT 'applications' as table_name,
    (SELECT COUNT(*) FROM applications) as old_count,
    (SELECT COUNT(*) FROM applications_new) as new_count;

SELECT 'documents' as table_name,
    (SELECT COUNT(*) FROM documents) as old_count,
    (SELECT COUNT(*) FROM documents_new) as new_count;

SELECT 'payments' as table_name,
    (SELECT COUNT(*) FROM payments) as old_count,
    (SELECT COUNT(*) FROM payments_new) as new_count;

SELECT 'exam_schedule' as table_name,
    (SELECT COUNT(*) FROM exam_schedule) as old_count,
    (SELECT COUNT(*) FROM exam_schedule_new) as new_count;

SELECT 'exam_results' as table_name,
    (SELECT COUNT(*) FROM exam_results) as old_count,
    (SELECT COUNT(*) FROM exam_results_new) as new_count;

SELECT 'support_tickets' as table_name,
    (SELECT COUNT(*) FROM support_tickets) as old_count,
    (SELECT COUNT(*) FROM support_tickets_new) as new_count;

SELECT 'notifications' as table_name,
    (SELECT COUNT(*) FROM notifications) as old_count,
    (SELECT COUNT(*) FROM notifications_new) as new_count;

-- =====================================================
-- BƯỚC 14: RENAME TABLES (SAU KHI VERIFY)
-- =====================================================
-- LƯU Ý: Chỉ chạy sau khi đã kiểm tra và xác nhận dữ liệu đúng

/*
-- Backup bảng cũ
ALTER TABLE applications RENAME TO applications_old;
ALTER TABLE documents RENAME TO documents_old;
ALTER TABLE payments RENAME TO payments_old;
ALTER TABLE exam_schedule RENAME TO exam_schedule_old;
ALTER TABLE exam_results RENAME TO exam_results_old;
ALTER TABLE support_tickets RENAME TO support_tickets_old;
ALTER TABLE notifications RENAME TO notifications_old;

-- Rename bảng mới thành tên chính
ALTER TABLE applications_new RENAME TO applications;
ALTER TABLE documents_new RENAME TO documents;
ALTER TABLE payments_new RENAME TO payments;
ALTER TABLE exam_schedule_new RENAME TO exam_schedule;
ALTER TABLE exam_results_new RENAME TO exam_results;
ALTER TABLE support_tickets_new RENAME TO support_tickets;
ALTER TABLE notifications_new RENAME TO notifications;

-- Sau 1-2 tuần sử dụng ổn định, có thể xóa bảng _old
-- DROP TABLE applications_old;
-- DROP TABLE documents_old;
-- ... etc
*/

-- =====================================================
-- KẾT THÚC SCRIPT MIGRATION
-- =====================================================
-- 
-- CHECKLIST SAU KHI MIGRATION:
-- □ Verify số lượng records trong các bảng
-- □ Kiểm tra foreign keys hoạt động đúng
-- □ Test các queries chính trong ứng dụng
-- □ Cập nhật code PHP để sử dụng schema mới
-- □ Test đầy đủ tất cả chức năng
-- □ Backup database sau migration
-- □ Rename tables sau khi hoàn tất
-- 
-- =====================================================
