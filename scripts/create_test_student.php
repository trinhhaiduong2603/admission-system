<?php
require_once __DIR__ . '/../config/database.php';
$db = new Database();
$pdo = $db->getPDO();
$email = 'test_student@example.local';
$existing = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$existing->execute([$email]);
$row = $existing->fetch();
if ($row) {
    echo $row['id'];
    exit;
}
$pwd = password_hash('password123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (full_name, email, password, user_type, created_at, updated_at) VALUES (?, ?, ?, ?, datetime("now"), datetime("now"))');
$stmt->execute(['Test Student', $email, $pwd, 'student']);
echo $pdo->lastInsertId();
