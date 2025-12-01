<?php
// Script để cập nhật file_path trong database cho các hồ sơ cũ
require_once __DIR__ . '/../config/database.php';

try {
    $db = new Database();
    $pdo = $db->getPDO();
    
    // Lấy tất cả các documents không có file_path hoặc file_path sai
    $stmt = $pdo->prepare("SELECT id, file_name, application_id FROM documents WHERE file_path IS NULL OR file_path = ''");
    $stmt->execute();
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($documents)) {
        echo "✓ Không có bản ghi nào cần cập nhật.\n";
        exit;
    }
    
    $uploadsDir = realpath(__DIR__ . '/uploads');
    $updated = 0;
    $errors = 0;
    
    foreach ($documents as $doc) {
        $appId = $doc['application_id'];
        $fileName = $doc['file_name'];
        
        // Lấy student_id từ application
        $appStmt = $pdo->prepare("SELECT student_id FROM applications WHERE id = ?");
        $appStmt->execute([$appId]);
        $app = $appStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$app) {
            echo "✗ Không tìm thấy application với ID: $appId\n";
            $errors++;
            continue;
        }
        
        $studentId = $app['student_id'];
        $relativeFilePath = 'applications/' . $studentId . '/' . $fileName;
        
        // Kiểm tra file có tồn tại không
        if (file_exists($uploadsDir . '/' . str_replace('/', DIRECTORY_SEPARATOR, $relativeFilePath))) {
            // Cập nhật database
            $updateStmt = $pdo->prepare("UPDATE documents SET file_path = ? WHERE id = ?");
            $updateStmt->execute([$relativeFilePath, $doc['id']]);
            echo "✓ Đã cập nhật: {$doc['id']} → $relativeFilePath\n";
            $updated++;
        } else {
            echo "✗ File không tồn tại: $relativeFilePath\n";
            $errors++;
        }
    }
    
    echo "\n--- Kết quả ---\n";
    echo "Cập nhật thành công: $updated\n";
    echo "Có lỗi: $errors\n";
    
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}