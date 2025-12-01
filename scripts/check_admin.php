<?php
require_once('../config/database.php');

$db = new Database();
$conn = $db->getPDO();

$stmt = $conn->prepare("SELECT email FROM users WHERE user_type = 'admin' OR role = 'admin'");
$stmt->execute();
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Admin accounts:\n";
foreach ($admins as $admin) {
    echo "Email: " . $admin['email'] . "\n";
}
?>