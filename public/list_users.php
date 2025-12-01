<?php
require_once('./config/database.php');

$db = new Database();
$conn = $db->getPDO();

$stmt = $conn->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Danh sách người dùng:\n";
foreach ($users as $user) {
    echo "-------------------\n";
    echo "ID: " . $user['id'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Full Name: " . $user['full_name'] . "\n";
    echo "Role: " . ($user['role'] ?? $user['user_type']) . "\n";
    echo "-------------------\n";
}
?>