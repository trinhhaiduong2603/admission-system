<?php
// Migration: add internal_notes column to applications if missing
require_once __DIR__ . '/../config/database.php';
$db = new Database();
$pdo = $db->getPDO();

// Check columns
$cols = [];
$stmt = $pdo->query("PRAGMA table_info(applications)");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    $cols[] = $r['name'];
}

if (in_array('internal_notes', $cols)) {
    echo "Column internal_notes already exists.\n";
    exit;
}

try {
    $pdo->exec("ALTER TABLE applications ADD COLUMN internal_notes TEXT DEFAULT ''");
    echo "Added internal_notes column to applications.\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
