<?php
// Tạo bảng notifications
$db->getPDO()->exec("
CREATE TABLE IF NOT EXISTS notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    link TEXT,
    student_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id)
)");

// Tạo bảng exam_schedule
$db->getPDO()->exec("
CREATE TABLE IF NOT EXISTS exam_schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    exam_date DATE NOT NULL,
    exam_time TEXT NOT NULL,
    subject TEXT NOT NULL,
    room TEXT NOT NULL,
    location TEXT NOT NULL,
    major TEXT NOT NULL,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

echo "Đã tạo bảng thành công!";
?>