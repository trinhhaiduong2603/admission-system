<?php
require_once __DIR__ . '/../config/database.php';
$db = new Database();
$pdo = $db->getPDO();
try {
    $pdo->exec('CREATE TABLE IF NOT EXISTS user_audit (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        actor_id INTEGER,
        actor_name VARCHAR(255),
        action VARCHAR(50) NOT NULL,
        details TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )');
    echo "user_audit table created or already exists.\n";
} catch (PDOException $e) {
    echo "Error creating user_audit table: " . $e->getMessage() . "\n";
}
