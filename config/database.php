<?php
class Database {
	private $pdo;
	private $dbPath;
	public function __construct() {
		$this->dbPath = __DIR__ . '/../database/database.sqlite';
		$this->connect();
		$this->createTables();
	}
	private function connect() {
		try {
			$this->pdo = new PDO('sqlite:' . $this->dbPath);
			$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
			$this->pdo->exec('PRAGMA foreign_keys = ON');
		} catch (PDOException $e) {
			die('Lỗi kết nối database: ' . $e->getMessage());
		}
	}
	public function getPDO() {
		return $this->pdo;
	}
	private function createTables() {
		try {
			$this->pdo->exec('
				CREATE TABLE IF NOT EXISTS majors (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					major_code TEXT UNIQUE NOT NULL,
					major_name TEXT NOT NULL,
					department TEXT NOT NULL,
					faculty TEXT NOT NULL,
					description TEXT,
					is_active BOOLEAN DEFAULT 1,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP
				);
				CREATE TABLE IF NOT EXISTS users (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					full_name VARCHAR(255) NOT NULL,
					email VARCHAR(255) UNIQUE NOT NULL,
					password VARCHAR(255) NOT NULL,
					user_type VARCHAR(20) DEFAULT "student" CHECK (user_type IN ("student", "staff", "admin")),
					student_id VARCHAR(20),
					phone VARCHAR(20),
					id_number VARCHAR(20),
					address TEXT,
					status VARCHAR(20) DEFAULT "active" CHECK (status IN ("active", "inactive")),
					email_verified_at DATETIME,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
				);
			CREATE TABLE IF NOT EXISTS applications (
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
			);
				CREATE TABLE IF NOT EXISTS notifications (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					user_id INTEGER NOT NULL,
					title VARCHAR(255) NOT NULL,
					content TEXT NOT NULL,
					type VARCHAR(20) DEFAULT "info" CHECK (type IN ("info", "success", "warning", "error")),
					is_read BOOLEAN DEFAULT 0,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
				);
				CREATE TABLE IF NOT EXISTS documents (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					application_id INTEGER NOT NULL,
					document_type VARCHAR(100) NOT NULL,
					file_name VARCHAR(255) NOT NULL,
					file_path VARCHAR(500) NOT NULL,
					file_size INTEGER,
					mime_type VARCHAR(100),
					uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
				);
				CREATE TABLE IF NOT EXISTS application_audit (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					application_id INTEGER NOT NULL,
					reviewer_id INTEGER,
					reviewer_type VARCHAR(50),
					old_status VARCHAR(50),
					new_status VARCHAR(50),
					notes TEXT,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
					FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE SET NULL
				);
				CREATE TABLE IF NOT EXISTS exam_results (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					application_id INTEGER NOT NULL UNIQUE,
					total_score DECIMAL(5,2),
					result_status VARCHAR(50) DEFAULT "pending",
					notes TEXT,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					updated_at DATETIME,
					FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
				);
				CREATE TABLE IF NOT EXISTS staff (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					user_id INTEGER NOT NULL UNIQUE,
					department VARCHAR(255),
					role VARCHAR(100),
					hire_date DATE,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					updated_at DATETIME,
					FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
				);
				CREATE TABLE IF NOT EXISTS high_schools (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					school_code TEXT UNIQUE,
					school_name TEXT NOT NULL,
					province TEXT NOT NULL,
					district TEXT,
					address TEXT,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP
				);
				CREATE TABLE IF NOT EXISTS students (
					id INTEGER PRIMARY KEY AUTOINCREMENT,
					user_id INTEGER NOT NULL UNIQUE,
					full_name TEXT NOT NULL,
					birth_date DATE,
					gender VARCHAR(10),
					address TEXT,
					province TEXT,
					district TEXT,
					ward TEXT,
					ethnic TEXT,
					religion TEXT,
					citizen_id TEXT,
					citizen_id_date DATE,
					citizen_id_place TEXT,
					parent_name TEXT,
					parent_phone TEXT,
					created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
					updated_at DATETIME,
					FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
				);
			');
		} catch (PDOException $e) {
			die('Lỗi tạo bảng: ' . $e->getMessage());
		}
	}
	// Các hàm truy vấn khác có thể bổ sung sau
}
