<?php
require_once 'config/database.php';

try {
    $db = new Database();
    $pdo = $db->getPDO();
    
    echo "Database connection successful!\n";
    
    // Check applications table structure
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name;")->fetchAll();
    echo "Tables created:\n";
    foreach ($tables as $table) {
        echo "  - " . $table['name'] . "\n";
    }
    
    // Check applications table structure
    $columns = $pdo->query("PRAGMA table_info(applications);")->fetchAll();
    echo "\nApplications table columns:\n";
    foreach ($columns as $col) {
        echo "  - " . $col['name'] . " (" . $col['type'] . ")\n";
    }
    
    // Create a test user first
    echo "Creating test user...\n";
    $userStmt = $pdo->prepare("INSERT INTO users (full_name, email, password, user_type) VALUES (?, ?, ?, ?)");
    $userStmt->execute([
        'Test Student',
        'test' . time() . '@example.com',
        password_hash('password123', PASSWORD_DEFAULT),
        'student'
    ]);
    $testUserId = $pdo->lastInsertId();
    echo "Test user created with ID: $testUserId\n";
    
    // Test a simple insert
    echo "\nTesting simple insert...\n";
    $stmt = $pdo->prepare("INSERT INTO applications (student_id, application_code, major, admission_method, birth_date, gender, address, high_school, graduation_year, documents, status, submitted_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
    
    $stmt->execute([
        $testUserId,
        'TEST' . time(),
        'Công nghệ thông tin',
        'Xét tuyển',
        '2000-01-01',
        'male',
        'Hà Nội',
        'THPT Test',
        2022,
        '{}',
        'submitted'
    ]);
    
    echo "Insert successful! ID: " . $pdo->lastInsertId() . "\n";
    
    // Read it back
    $result = $pdo->query("SELECT * FROM applications WHERE id = " . $pdo->lastInsertId())->fetch();
    echo "\nData retrieved: " . print_r($result, true);
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString();
}
?>
