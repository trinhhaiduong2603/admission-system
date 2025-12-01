<?php
require_once 'config/database.php';

$db = new Database();
$pdo = $db->getPDO();

echo "=== TEST LOGIN SYSTEM ===\n\n";

// Get all users
$users = $pdo->query("SELECT id, full_name, email, password, user_type FROM users ORDER BY id")->fetchAll();

echo "All users in database:\n";
echo str_repeat("-", 80) . "\n";
foreach ($users as $user) {
    echo "ID: {$user['id']}\n";
    echo "Name: {$user['full_name']}\n";
    echo "Email: {$user['email']}\n";
    echo "Type: {$user['user_type']}\n";
    echo "Password Hash: " . substr($user['password'], 0, 30) . "...\n";
    echo "\n";
}

echo "\n=== TESTING PASSWORD VERIFICATION ===\n\n";

// Test each user
$testPasswords = [
    'admin@example.com' => 'admin123',
    'staff@example.com' => 'staff123',
    'student3@example.com' => 'student123',
    'student16@example.com' => 'student123',
];

foreach ($testPasswords as $email => $password) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        $verified = password_verify($password, $user['password']);
        echo "Email: $email\n";
        echo "Password: $password\n";
        echo "Result: " . ($verified ? "✓ SUCCESS" : "✗ FAILED") . "\n";
        
        if (!$verified) {
            // Try to see what the hash expects
            echo "Stored hash: {$user['password']}\n";
            echo "Test hash: " . password_hash($password, PASSWORD_DEFAULT) . "\n";
        }
        echo "\n";
    } else {
        echo "Email: $email - ✗ USER NOT FOUND\n\n";
    }
}
?>
