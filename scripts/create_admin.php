<?php
require_once('../config/database.php');

// Thông tin tài khoản admin mặc định
$admin = [
    'email' => 'admin@admin.com',
    'password' => password_hash('admin123', PASSWORD_DEFAULT),
    'user_type' => 'admin',
    'created_at' => date('Y-m-d H:i:s')
];

try {
    $db = new Database();
    $conn = $db->getPDO();

    // Kiểm tra xem email đã tồn tại chưa
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$admin['email']]);
    $exists = $stmt->fetch();

    if ($exists) {
        echo "Tài khoản admin đã tồn tại!\n";
    } else {
        // Thêm tài khoản admin mới
        $sql = "INSERT INTO users (email, password, user_type, created_at) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $admin['email'],
            $admin['password'],
            $admin['user_type'],
            $admin['created_at']
        ]);

        echo "Đã tạo tài khoản admin thành công!\n";
        echo "Email: " . $admin['email'] . "\n";
        echo "Mật khẩu: admin123\n";
    }
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>