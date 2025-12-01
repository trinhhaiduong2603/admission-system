<?php
require_once __DIR__ . '/../config/database.php';

$db = new Database();
$pdo = $db->getPDO();

try {
    // Tạo hoặc lấy test student
    $email = 'test_student@example.local';
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    if ($row) {
        $studentId = $row['id'];
        echo "Found existing test student id: $studentId\n";
    } else {
        $pwd = password_hash('password123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password, user_type, created_at, updated_at) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)');
        $stmt->execute(['Test Student', $email, $pwd, 'student']);
        $studentId = $pdo->lastInsertId();
        echo "Created test student id: $studentId\n";
    }

    // Chèn một application mẫu
    $applicationCode = 'SIM' . time();
    $stmt = $pdo->prepare('INSERT INTO applications (student_id, application_code, major, birth_date, gender, address, high_school, graduation_year, math_score, physics_score, chemistry_score, status, submitted_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)');
    $stmt->execute([
        $studentId,
        $applicationCode,
        'Công nghệ Thông tin',
    '2004-01-01',
    'male',
        'Địa chỉ kiểm thử',
        'THPT Kiểm thử',
        2023,
        8.5,
        7.0,
        6.5,
        'submitted'
    ]);
    $appId = $pdo->lastInsertId();
    echo "Inserted application id: $appId (code: $applicationCode)\n";

    // Chèn document mẫu
    $stmt = $pdo->prepare('INSERT INTO documents (application_id, document_type, file_name, file_path, file_size, mime_type, uploaded_at) VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)');
    $stmt->execute([$appId, 'upload', 'test_document.pdf', 'uploads/test_document.pdf', 1024, 'application/pdf']);
    echo "Inserted document for application $appId\n";

    // Kiểm tra số lượng hồ sơ của student
    $c = $pdo->prepare('SELECT COUNT(*) as c FROM applications WHERE student_id = ?');
    $c->execute([$studentId]);
    $r = $c->fetch();
    echo "Total applications for student $studentId: " . $r['c'] . "\n";

} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    exit(1);
}

echo "Simulation complete.\n";
