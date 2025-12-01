<?php
require_once('../config/database.php');

$db = new Database();
$conn = $db->getPDO();

// Thông tin tài khoản admin
$adminData = [
    'full_name' => 'System Administrator',
    'email' => 'admin@example.com',
    'password' => password_hash('admin123', PASSWORD_DEFAULT),
    'user_type' => 'admin',
    'role' => 'admin'
];

try {
    // Kiểm tra xem email đã tồn tại chưa
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$adminData['email']]);
    $exists = $stmt->fetch();

    if ($exists) {
        // Cập nhật tài khoản admin hiện có
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, password = ?, user_type = ?, role = ? WHERE email = ?");
        $stmt->execute([
            $adminData['full_name'],
            $adminData['password'],
            $adminData['user_type'],
            $adminData['role'],
            $adminData['email']
        ]);
        echo "Đã cập nhật tài khoản admin!\n";
    } else {
        // Tạo tài khoản admin mới
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, user_type, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $adminData['full_name'],
            $adminData['email'],
            $adminData['password'],
            $adminData['user_type'],
            $adminData['role']
        ]);
        echo "Đã tạo tài khoản admin mới!\n";
    }

    echo "\nThông tin đăng nhập admin:\n";
    echo "Email: admin@example.com\n";
    echo "Mật khẩu: admin123\n";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>