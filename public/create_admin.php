<?php
require_once('./config/database.php');

$db = new Database();
$conn = $db->getPDO();

// Tạo tài khoản admin mới
$email = 'admin@example.com';
$password = 'admin123'; // Mật khẩu mặc định
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Kiểm tra xem email đã tồn tại chưa
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $exists = $stmt->fetch();

    if ($exists) {
        echo "Admin account already exists!\n";
        echo "Email: admin@example.com\n";
        echo "Password: admin123\n";
    } else {
        // Thêm tài khoản admin mới
        $stmt = $conn->prepare("INSERT INTO users (email, password, user_type, role) VALUES (?, ?, 'admin', 'admin')");
        $stmt->execute([$email, $hashedPassword]);
        
        echo "Created new admin account successfully!\n";
        echo "Email: admin@example.com\n";
        echo "Password: admin123\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>