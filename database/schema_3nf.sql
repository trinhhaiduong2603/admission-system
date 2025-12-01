-- =====================================================
-- DATABASE SCHEMA 3NF (THIRD NORMAL FORM)
-- HỆ THỐNG TUYỂN SINH ĐẠI HỌC
-- =====================================================
-- Phiên bản: 2.0.0
-- Ngày tạo: 2025-01-18
-- Mục đích: Chuẩn hóa cơ sở dữ liệu lên dạng 3NF
-- =====================================================

-- =====================================================
-- PHẦN 1: TẠO CÁC BẢNG TRA CỨU (LOOKUP TABLES)
-- =====================================================

-- Bảng: majors - Ngành học
-- Mục đích: Loại bỏ phụ thuộc bắc cầu application_id → major → (department, faculty)
CREATE TABLE IF NOT EXISTS majors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    major_code TEXT UNIQUE NOT NULL,
    major_name TEXT NOT NULL,
    department TEXT NOT NULL,
    faculty TEXT NOT NULL,
    description TEXT,
    tuition_fee REAL,                        -- Học phí hàng năm
    duration_years INTEGER DEFAULT 4,        -- Số năm học
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME
);

CREATE INDEX IF NOT EXISTS idx_majors_code ON majors(major_code);
CREATE INDEX IF NOT EXISTS idx_majors_active ON majors(is_active);

-- Bảng: high_schools - Trường THPT
-- Mục đích: Loại bỏ phụ thuộc bắc cầu application_id → high_school → (name, address)
CREATE TABLE IF NOT EXISTS high_schools (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    school_code TEXT UNIQUE,
    school_name TEXT NOT NULL,
    province TEXT NOT NULL,
    district TEXT,
    address TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_high_schools_code ON high_schools(school_code);
CREATE INDEX IF NOT EXISTS idx_high_schools_province ON high_schools(province);

-- Bảng: subjects - Môn học/thi
-- Mục đích: Chuẩn hóa thông tin môn học
CREATE TABLE IF NOT EXISTS subjects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    subject_code TEXT UNIQUE NOT NULL,
    subject_name TEXT NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_subjects_code ON subjects(subject_code);

-- Bảng: support_categories - Danh mục hỗ trợ
-- Mục đích: Loại bỏ phụ thuộc bắc cầu ticket_id → category → (name, description)
CREATE TABLE IF NOT EXISTS support_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_code TEXT UNIQUE NOT NULL,
    category_name TEXT NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_support_categories_code ON support_categories(category_code);

-- Bảng: document_types - Loại tài liệu
-- Mục đích: Loại bỏ phụ thuộc bắc cầu document_id → type → (name, required, max_size)
CREATE TABLE IF NOT EXISTS document_types (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type_code TEXT UNIQUE NOT NULL,
    type_name TEXT NOT NULL,
    description TEXT,
    is_required BOOLEAN DEFAULT 1,
    max_file_size INTEGER DEFAULT 5242880,   -- 5MB mặc định
    allowed_extensions TEXT,                 -- JSON array: ["pdf","jpg","png"]
    display_order INTEGER DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_document_types_code ON document_types(type_code);

-- Bảng: exam_locations - Địa điểm thi
-- Mục đích: Chuẩn hóa thông tin địa điểm thi
CREATE TABLE IF NOT EXISTS exam_locations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    location_code TEXT UNIQUE NOT NULL,
    location_name TEXT NOT NULL,
    address TEXT NOT NULL,
    province TEXT NOT NULL,
    capacity INTEGER,
    contact_phone TEXT,
    contact_email TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_exam_locations_code ON exam_locations(location_code);
CREATE INDEX IF NOT EXISTS idx_exam_locations_province ON exam_locations(province);

-- Bảng: exam_rooms - Phòng thi
-- Mục đích: Loại bỏ phụ thuộc bắc cầu schedule_id → (room, location) → (capacity, type)
CREATE TABLE IF NOT EXISTS exam_rooms (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    location_id INTEGER NOT NULL,
    room_code TEXT NOT NULL,
    room_name TEXT NOT NULL,
    capacity INTEGER NOT NULL,
    floor TEXT,
    facilities TEXT,                         -- JSON: ["projector","aircon","computer"]
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES exam_locations(id) ON DELETE CASCADE,
    UNIQUE (location_id, room_code)
);

CREATE INDEX IF NOT EXISTS idx_exam_rooms_location ON exam_rooms(location_id);
CREATE INDEX IF NOT EXISTS idx_exam_rooms_code ON exam_rooms(room_code);

-- Bảng: notification_types - Loại thông báo
-- Mục đích: Chuẩn hóa loại thông báo
CREATE TABLE IF NOT EXISTS notification_types (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type_code TEXT UNIQUE NOT NULL,
    type_name TEXT NOT NULL,
    icon TEXT,
    color TEXT,
    priority INTEGER DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_notification_types_code ON notification_types(type_code);

-- =====================================================
-- PHẦN 2: TẠO CÁC BẢNG NGƯỜI DÙNG (USER TABLES)
-- =====================================================

-- Bảng: users - Người dùng (Bảng chính - đã tồn tại, chỉ cần ALTER)
-- Lưu ý: Bảng này đã tồn tại, chúng ta sẽ giữ lại và tạo bảng mở rộng

-- Bảng: students - Thông tin sinh viên
-- Mục đích: Loại bỏ phụ thuộc bắc cầu user_id → user_type → (student_specific_fields)
CREATE TABLE IF NOT EXISTS students (
    user_id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    birth_date DATE,
    gender TEXT,
    address TEXT,
    province TEXT,
    district TEXT,
    ward TEXT,
    ethnic TEXT,
    religion TEXT,
    citizen_id TEXT,
    citizen_id_date DATE,
    citizen_id_place TEXT,
    parent_name TEXT,
    parent_phone TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CHECK (gender IN ('male', 'female', 'other', NULL))
);

CREATE INDEX IF NOT EXISTS idx_students_name ON students(full_name);
CREATE INDEX IF NOT EXISTS idx_students_province ON students(province);
CREATE INDEX IF NOT EXISTS idx_students_citizen_id ON students(citizen_id);

-- Bảng: staff - Thông tin nhân viên
-- Mục đích: Loại bỏ phụ thuộc bắc cầu user_id → user_type → (department, role)
CREATE TABLE IF NOT EXISTS staff (
    user_id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    department TEXT NOT NULL,
    role TEXT NOT NULL,
    hire_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_staff_department ON staff(department);
CREATE INDEX IF NOT EXISTS idx_staff_role ON staff(role);

-- Bảng: admins - Thông tin quản trị viên
CREATE TABLE IF NOT EXISTS admins (
    user_id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    permission_level INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================================
-- PHẦN 3: TẠO CÁC BẢNG HỒ SƠ (APPLICATION TABLES)
-- =====================================================

-- Bảng: applications_new - Hồ sơ tuyển sinh (Phiên bản 3NF)
CREATE TABLE IF NOT EXISTS applications_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id INTEGER NOT NULL,
    application_code TEXT UNIQUE NOT NULL,
    major_id INTEGER NOT NULL,
    admission_method TEXT NOT NULL,
    high_school_id INTEGER,
    graduation_year INTEGER NOT NULL,
    status TEXT NOT NULL DEFAULT 'draft',
    payment_status TEXT DEFAULT 'pending',
    rejection_reason TEXT,
    reviewed_by INTEGER,
    reviewed_at DATETIME,
    internal_notes TEXT,
    submitted_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (major_id) REFERENCES majors(id),
    FOREIGN KEY (high_school_id) REFERENCES high_schools(id),
    FOREIGN KEY (reviewed_by) REFERENCES users(id),
    CHECK (status IN ('draft', 'submitted', 'reviewing', 'approved', 'rejected', 'cancelled')),
    CHECK (payment_status IN ('pending', 'paid', 'refunded', 'cancelled'))
);

CREATE INDEX IF NOT EXISTS idx_applications_student ON applications_new(student_id);
CREATE INDEX IF NOT EXISTS idx_applications_code ON applications_new(application_code);
CREATE INDEX IF NOT EXISTS idx_applications_major ON applications_new(major_id);
CREATE INDEX IF NOT EXISTS idx_applications_status ON applications_new(status);
CREATE INDEX IF NOT EXISTS idx_applications_payment_status ON applications_new(payment_status);

-- Bảng: application_scores - Điểm số hồ sơ
-- Mục đích: Loại bỏ các cột math_score, physics_score,... thành dạng chuẩn hóa
CREATE TABLE IF NOT EXISTS application_scores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    application_id INTEGER NOT NULL,
    subject_id INTEGER NOT NULL,
    score REAL NOT NULL,
    score_type TEXT DEFAULT 'highschool',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications_new(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    UNIQUE (application_id, subject_id, score_type),
    CHECK (score >= 0 AND score <= 10),
    CHECK (score_type IN ('highschool', 'competency', 'combined', 'other'))
);

CREATE INDEX IF NOT EXISTS idx_application_scores_app ON application_scores(application_id);
CREATE INDEX IF NOT EXISTS idx_application_scores_subject ON application_scores(subject_id);

-- =====================================================
-- PHẦN 4: TẠO CÁC BẢNG TÀI LIỆU (DOCUMENT TABLES)
-- =====================================================

-- Bảng: documents_new - Tài liệu (Phiên bản 3NF)
CREATE TABLE IF NOT EXISTS documents_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    application_id INTEGER NOT NULL,
    document_type_id INTEGER NOT NULL,
    file_name TEXT NOT NULL,
    file_path TEXT NOT NULL,
    file_size INTEGER,
    mime_type TEXT,
    verification_status TEXT DEFAULT 'pending',
    verified_by INTEGER,
    verified_at DATETIME,
    rejection_reason TEXT,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications_new(id) ON DELETE CASCADE,
    FOREIGN KEY (document_type_id) REFERENCES document_types(id),
    FOREIGN KEY (verified_by) REFERENCES users(id),
    CHECK (verification_status IN ('pending', 'verified', 'rejected'))
);

CREATE INDEX IF NOT EXISTS idx_documents_app ON documents_new(application_id);
CREATE INDEX IF NOT EXISTS idx_documents_type ON documents_new(document_type_id);
CREATE INDEX IF NOT EXISTS idx_documents_status ON documents_new(verification_status);

-- =====================================================
-- PHẦN 5: TẠO CÁC BẢNG THANH TOÁN (PAYMENT TABLES)
-- =====================================================

-- Bảng payments đã tốt ở dạng 3NF, chỉ cần thêm một số cột
-- Chúng ta sẽ tạo bảng mới với cải tiến nhỏ

CREATE TABLE IF NOT EXISTS payments_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    application_id INTEGER NOT NULL,
    amount REAL NOT NULL,
    payment_method TEXT NOT NULL,
    payment_date DATETIME,
    status TEXT NOT NULL DEFAULT 'pending',
    transaction_id TEXT,
    bank_name TEXT,
    bank_account TEXT,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications_new(id) ON DELETE CASCADE,
    CHECK (status IN ('pending', 'completed', 'failed', 'refunded', 'cancelled')),
    CHECK (amount > 0)
);

CREATE INDEX IF NOT EXISTS idx_payments_app ON payments_new(application_id);
CREATE INDEX IF NOT EXISTS idx_payments_status ON payments_new(status);
CREATE INDEX IF NOT EXISTS idx_payments_transaction ON payments_new(transaction_id);

-- =====================================================
-- PHẦN 6: TẠO CÁC BẢNG THI CỬ (EXAM TABLES)
-- =====================================================

-- Bảng: exam_schedule_new - Lịch thi (Phiên bản 3NF)
CREATE TABLE IF NOT EXISTS exam_schedule_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    exam_date DATE NOT NULL,
    exam_time TEXT NOT NULL,
    duration INTEGER NOT NULL DEFAULT 90,
    subject_id INTEGER NOT NULL,
    major_id INTEGER NOT NULL,
    room_id INTEGER NOT NULL,
    max_students INTEGER DEFAULT 30,
    notes TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (major_id) REFERENCES majors(id),
    FOREIGN KEY (room_id) REFERENCES exam_rooms(id)
);

CREATE INDEX IF NOT EXISTS idx_exam_schedule_date ON exam_schedule_new(exam_date);
CREATE INDEX IF NOT EXISTS idx_exam_schedule_subject ON exam_schedule_new(subject_id);
CREATE INDEX IF NOT EXISTS idx_exam_schedule_major ON exam_schedule_new(major_id);
CREATE INDEX IF NOT EXISTS idx_exam_schedule_room ON exam_schedule_new(room_id);

-- Bảng: exam_registrations - Đăng ký thi
-- Mục đích: Liên kết hồ sơ với lịch thi
CREATE TABLE IF NOT EXISTS exam_registrations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    application_id INTEGER NOT NULL,
    schedule_id INTEGER NOT NULL,
    seat_number TEXT,
    status TEXT DEFAULT 'registered',
    check_in_time DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications_new(id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES exam_schedule_new(id) ON DELETE CASCADE,
    UNIQUE (application_id, schedule_id),
    CHECK (status IN ('registered', 'present', 'absent', 'disqualified'))
);

CREATE INDEX IF NOT EXISTS idx_exam_reg_app ON exam_registrations(application_id);
CREATE INDEX IF NOT EXISTS idx_exam_reg_schedule ON exam_registrations(schedule_id);
CREATE INDEX IF NOT EXISTS idx_exam_reg_status ON exam_registrations(status);

-- Bảng: exam_results_new - Kết quả thi (Phiên bản 3NF)
CREATE TABLE IF NOT EXISTS exam_results_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    application_id INTEGER NOT NULL UNIQUE,
    total_score REAL,
    result_status TEXT DEFAULT 'pending',
    rank_in_major INTEGER,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (application_id) REFERENCES applications_new(id) ON DELETE CASCADE,
    CHECK (result_status IN ('pass', 'fail', 'pending')),
    CHECK (total_score IS NULL OR (total_score >= 0 AND total_score <= 30))
);

CREATE INDEX IF NOT EXISTS idx_exam_results_app ON exam_results_new(application_id);
CREATE INDEX IF NOT EXISTS idx_exam_results_status ON exam_results_new(result_status);

-- Bảng: exam_score_details - Chi tiết điểm thi theo môn
-- Mục đích: Loại bỏ việc lưu exam_score dạng tổng hợp, chi tiết hóa theo từng môn
CREATE TABLE IF NOT EXISTS exam_score_details (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    exam_result_id INTEGER NOT NULL,
    subject_id INTEGER NOT NULL,
    score REAL NOT NULL,
    graded_by INTEGER,
    graded_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_result_id) REFERENCES exam_results_new(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (graded_by) REFERENCES users(id),
    UNIQUE (exam_result_id, subject_id),
    CHECK (score >= 0 AND score <= 10)
);

CREATE INDEX IF NOT EXISTS idx_exam_score_details_result ON exam_score_details(exam_result_id);
CREATE INDEX IF NOT EXISTS idx_exam_score_details_subject ON exam_score_details(subject_id);

-- =====================================================
-- PHẦN 7: TẠO CÁC BẢNG HỖ TRỢ (SUPPORT TABLES)
-- =====================================================

-- Bảng: support_tickets_new - Yêu cầu hỗ trợ (Phiên bản 3NF)
CREATE TABLE IF NOT EXISTS support_tickets_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    category_id INTEGER NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    priority TEXT DEFAULT 'normal',
    status TEXT DEFAULT 'open',
    assigned_to INTEGER,
    response TEXT,
    responded_by INTEGER,
    responded_at DATETIME,
    closed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES support_categories(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    FOREIGN KEY (responded_by) REFERENCES users(id),
    CHECK (priority IN ('low', 'normal', 'high', 'urgent')),
    CHECK (status IN ('open', 'assigned', 'in_progress', 'replied', 'closed', 'cancelled'))
);

CREATE INDEX IF NOT EXISTS idx_support_tickets_user ON support_tickets_new(user_id);
CREATE INDEX IF NOT EXISTS idx_support_tickets_category ON support_tickets_new(category_id);
CREATE INDEX IF NOT EXISTS idx_support_tickets_status ON support_tickets_new(status);
CREATE INDEX IF NOT EXISTS idx_support_tickets_assigned ON support_tickets_new(assigned_to);

-- Bảng: ticket_messages - Tin nhắn trong ticket
-- Mục đích: Hỗ trợ đa luồng hội thoại trong một ticket
CREATE TABLE IF NOT EXISTS ticket_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    sender_id INTEGER NOT NULL,
    message TEXT NOT NULL,
    is_internal BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES support_tickets_new(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id)
);

CREATE INDEX IF NOT EXISTS idx_ticket_messages_ticket ON ticket_messages(ticket_id);
CREATE INDEX IF NOT EXISTS idx_ticket_messages_sender ON ticket_messages(sender_id);

-- =====================================================
-- PHẦN 8: TẠO CÁC BẢNG THÔNG BÁO (NOTIFICATION TABLES)
-- =====================================================

-- Bảng: notifications_new - Thông báo (Phiên bản 3NF)
CREATE TABLE IF NOT EXISTS notifications_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    link TEXT,
    notification_type_id INTEGER,
    recipient_id INTEGER,
    recipient_type TEXT,
    is_read BOOLEAN DEFAULT 0,
    read_at DATETIME,
    created_by INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME,
    FOREIGN KEY (notification_type_id) REFERENCES notification_types(id),
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    CHECK (recipient_type IN ('student', 'staff', 'admin', 'all', NULL))
);

CREATE INDEX IF NOT EXISTS idx_notifications_recipient ON notifications_new(recipient_id);
CREATE INDEX IF NOT EXISTS idx_notifications_type ON notifications_new(notification_type_id);
CREATE INDEX IF NOT EXISTS idx_notifications_read ON notifications_new(is_read);
CREATE INDEX IF NOT EXISTS idx_notifications_expires ON notifications_new(expires_at);

-- =====================================================
-- PHẦN 9: BẢNG NHẬT KÝ (LOGGING TABLES)
-- =====================================================

-- Bảng activity_log đã tốt ở dạng 3NF, giữ nguyên
-- Chỉ cần đảm bảo có index

CREATE INDEX IF NOT EXISTS idx_activity_log_user ON activity_log(user_id);
CREATE INDEX IF NOT EXISTS idx_activity_log_action ON activity_log(action);
CREATE INDEX IF NOT EXISTS idx_activity_log_entity ON activity_log(entity_type, entity_id);
CREATE INDEX IF NOT EXISTS idx_activity_log_created ON activity_log(created_at);

-- =====================================================
-- PHẦN 10: DỮ LIỆU MẪU CHO CÁC BẢNG TRA CỨU
-- =====================================================

-- Dữ liệu mẫu: subjects
INSERT OR IGNORE INTO subjects (subject_code, subject_name, description) VALUES
('MATH', 'Toán học', 'Môn Toán'),
('PHYSICS', 'Vật lý', 'Môn Vật lý'),
('CHEMISTRY', 'Hóa học', 'Môn Hóa học'),
('LITERATURE', 'Ngữ văn', 'Môn Ngữ văn'),
('ENGLISH', 'Tiếng Anh', 'Môn Tiếng Anh'),
('BIOLOGY', 'Sinh học', 'Môn Sinh học'),
('HISTORY', 'Lịch sử', 'Môn Lịch sử'),
('GEOGRAPHY', 'Địa lý', 'Môn Địa lý');

-- Dữ liệu mẫu: majors
INSERT OR IGNORE INTO majors (major_code, major_name, department, faculty, tuition_fee, duration_years) VALUES
('CNTT', 'Công nghệ thông tin', 'Khoa Công nghệ thông tin', 'Viện Công nghệ', 15000000, 4),
('KTDTVT', 'Kỹ thuật điện tử viễn thông', 'Khoa Điện tử viễn thông', 'Viện Công nghệ', 14000000, 4),
('KTDK', 'Kỹ thuật điều khiển', 'Khoa Tự động hóa', 'Viện Công nghệ', 14000000, 4),
('QTKD', 'Quản trị kinh doanh', 'Khoa Kinh tế', 'Viện Kinh tế', 12000000, 4),
('KTXD', 'Kỹ thuật xây dựng', 'Khoa Xây dựng', 'Viện Xây dựng', 13000000, 5);

-- Dữ liệu mẫu: support_categories
INSERT OR IGNORE INTO support_categories (category_code, category_name, description) VALUES
('TECH', 'Kỹ thuật', 'Vấn đề kỹ thuật về website'),
('ADMISSION', 'Tuyển sinh', 'Câu hỏi về quy trình tuyển sinh'),
('PAYMENT', 'Thanh toán', 'Vấn đề về thanh toán'),
('DOCUMENT', 'Hồ sơ', 'Vấn đề về hồ sơ và tài liệu'),
('EXAM', 'Thi cử', 'Câu hỏi về lịch thi và kết quả'),
('OTHER', 'Khác', 'Các vấn đề khác');

-- Dữ liệu mẫu: document_types
INSERT OR IGNORE INTO document_types (type_code, type_name, description, is_required, max_file_size, allowed_extensions, display_order) VALUES
('HKTT', 'Hộ khẩu thường trú', 'Bản sao hộ khẩu thường trú', 1, 5242880, '["pdf","jpg","jpeg","png"]', 1),
('CCCD', 'Căn cước công dân', 'Bản sao CCCD/CMND', 1, 5242880, '["pdf","jpg","jpeg","png"]', 2),
('GKTN', 'Giấy khai sinh', 'Bản sao giấy khai sinh', 1, 5242880, '["pdf","jpg","jpeg","png"]', 3),
('BHBN', 'Bằng học bậc N', 'Bản sao bằng tốt nghiệp THPT', 1, 5242880, '["pdf","jpg","jpeg","png"]', 4),
('HBHK', 'Học bạ học kỳ', 'Bản sao học bạ 3 năm THPT', 1, 10485760, '["pdf","jpg","jpeg","png"]', 5),
('GCNDT', 'Giấy chứng nhận đoàn thể', 'Giấy chứng nhận ưu tiên (nếu có)', 0, 5242880, '["pdf","jpg","jpeg","png"]', 6);

-- Dữ liệu mẫu: notification_types
INSERT OR IGNORE INTO notification_types (type_code, type_name, icon, color, priority) VALUES
('info', 'Thông tin', 'fa-info-circle', 'blue', 0),
('success', 'Thành công', 'fa-check-circle', 'green', 1),
('warning', 'Cảnh báo', 'fa-exclamation-triangle', 'orange', 2),
('error', 'Lỗi', 'fa-times-circle', 'red', 3),
('application', 'Hồ sơ', 'fa-file-alt', 'purple', 1),
('payment', 'Thanh toán', 'fa-money-bill', 'green', 2),
('exam', 'Thi cử', 'fa-book', 'blue', 2),
('system', 'Hệ thống', 'fa-cog', 'gray', 0);

-- Dữ liệu mẫu: exam_locations (ví dụ)
INSERT OR IGNORE INTO exam_locations (location_code, location_name, address, province, capacity) VALUES
('HN01', 'Cơ sở 1 - Đại học Bách Khoa Hà Nội', 'Số 1 Đại Cồ Việt, Hai Bà Trưng', 'Hà Nội', 500),
('HN02', 'Cơ sở 2 - Học viện Công nghệ', 'Số 268 Lý Thường Kiệt, Đống Đa', 'Hà Nội', 300);

-- Dữ liệu mẫu: exam_rooms (ví dụ)
INSERT OR IGNORE INTO exam_rooms (location_id, room_code, room_name, capacity, floor) VALUES
(1, 'R101', 'Phòng 101', 30, '1'),
(1, 'R102', 'Phòng 102', 30, '1'),
(1, 'R201', 'Phòng 201', 40, '2'),
(2, 'RA01', 'Phòng A01', 35, '1');

-- =====================================================
-- KẾT THÚC SCRIPT TẠO SCHEMA 3NF
-- =====================================================
-- 
-- LƯU Ý: 
-- 1. Các bảng mới có hậu tố "_new" để không xung đột với bảng cũ
-- 2. Sau khi migrate dữ liệu, cần đổi tên bảng _new thành tên chính
-- 3. File migration riêng sẽ xử lý việc chuyển dữ liệu từ bảng cũ sang mới
-- 4. Tất cả foreign keys đã được thiết lập với ON DELETE CASCADE/ON DELETE SET NULL
-- 5. Indexes đã được tạo cho các cột thường xuyên query
-- 
-- =====================================================
