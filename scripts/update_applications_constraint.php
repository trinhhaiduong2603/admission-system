<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = new Database();
    $pdo = $db->getPDO();
    
    echo "Rebuilding applications table with updated constraints...\n";
    
    $pdo->exec('BEGIN TRANSACTION');
    
    // Create new table with updated constraint
    $pdo->exec('
        CREATE TABLE applications_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            application_code VARCHAR(20) UNIQUE NOT NULL,
            major_id INTEGER,
            major VARCHAR(255) NOT NULL,
            admission_method VARCHAR(100),
            birth_date DATE,
            gender VARCHAR(10) CHECK (gender IN ("male", "female")),
            address TEXT,
            high_school VARCHAR(255),
            graduation_year INTEGER,
            math_score DECIMAL(4,2),
            physics_score DECIMAL(4,2),
            chemistry_score DECIMAL(4,2),
            literature_score DECIMAL(4,2),
            english_score DECIMAL(4,2),
            total_score DECIMAL(6,2),
            documents TEXT,
            status VARCHAR(20) DEFAULT "submitted" CHECK (status IN ("draft", "submitted", "reviewing", "approved", "rejected", "accepted", "needs_info")),
            submitted_at DATETIME,
            reviewed_at DATETIME,
            reviewer_id INTEGER,
            review_notes TEXT,
            internal_notes TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (major_id) REFERENCES majors(id) ON DELETE SET NULL,
            FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ');
    
    // Copy data
    $pdo->exec('
        INSERT INTO applications_new 
        SELECT id, student_id, application_code, major_id, major, admission_method, 
               birth_date, gender, address, high_school, graduation_year, 
               math_score, physics_score, chemistry_score, literature_score, english_score, 
               total_score, documents, status, submitted_at, reviewed_at, 
               reviewer_id, review_notes, internal_notes, created_at, updated_at 
        FROM applications
    ');
    
    // Drop old table
    $pdo->exec('DROP TABLE applications');
    
    // Rename new table
    $pdo->exec('ALTER TABLE applications_new RENAME TO applications');
    
    $pdo->exec('COMMIT');
    
    echo "✓ Table rebuilt successfully!\n";
    echo "✓ Status constraint now includes: draft, submitted, reviewing, approved, rejected, accepted, needs_info\n";
    
} catch (Exception $e) {
    $pdo->exec('ROLLBACK');
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
