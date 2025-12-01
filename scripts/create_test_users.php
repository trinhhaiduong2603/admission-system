<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = new Database();
    $pdo = $db->getPDO();
    
    echo "Creating test users...\n\n";
    
    // Delete all existing users and reset sequence
    $pdo->exec("DELETE FROM users");
    $pdo->exec("DELETE FROM sqlite_sequence WHERE name='users'");
    
    // Create admin user
    $stmt = $pdo->prepare("INSERT INTO users (id, full_name, email, password, user_type, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        1,
        'Admin User',
        'admin@example.com',
        password_hash('admin123', PASSWORD_DEFAULT),
        'admin',
        'active'
    ]);
    echo "✓ Admin created - Email: admin@example.com, Password: admin123\n";
    
    // Create staff user
    $stmt->execute([
        2,
        'Staff Member',
        'staff@example.com',
        password_hash('staff123', PASSWORD_DEFAULT),
        'staff',
        'active'
    ]);
    echo "✓ Staff created - Email: staff@example.com, Password: staff123\n";
    
    // Create multiple student users (ID 3-20)
    for ($i = 3; $i <= 20; $i++) {
        $stmt->execute([
            $i,
            'Student ' . $i,
            'student' . $i . '@example.com',
            password_hash('student123', PASSWORD_DEFAULT),
            'student',
            'active'
        ]);
    }
    echo "✓ Students created (ID 3-20) - Email: student3@example.com to student20@example.com, Password: student123\n";
    
    echo "\n✓ All test users created successfully!\n";
    echo "\nYou can now login with:\n";
    echo "  - Admin: admin@example.com / admin123\n";
    echo "  - Staff: staff@example.com / staff123\n";
    echo "  - Student: student16@example.com / student123 (for your current session)\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
