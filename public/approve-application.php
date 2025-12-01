<?php
session_start();
require_once '../config/database.php';

// Kiểm tra quyền truy cập
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'staff'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$applicationId = $data['application_id'] ?? null;
$notes = $data['notes'] ?? '';

if (!$applicationId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Application ID required']);
    exit;
}

try {
    $db = new Database();
    $pdo = $db->getPDO();

    // Kiểm tra hồ sơ tồn tại
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$applicationId]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$app) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Application not found']);
        exit;
    }

    // Cập nhật trạng thái thành "approved"
    $updateStmt = $pdo->prepare("
        UPDATE applications 
        SET status = 'approved', 
            reviewed_by = ?,
            reviewed_at = NOW(),
            internal_notes = ?
        WHERE id = ?
    ");

    if ($updateStmt->execute([$_SESSION['user_id'], $notes, $applicationId])) {
        // Thêm thông báo cho thí sinh
        $notifStmt = $pdo->prepare("
            INSERT INTO notifications (user_id, title, content, type, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $notifStmt->execute([
            $app['student_id'],
            '✓ Hồ sơ được duyệt',
            'Hồ sơ của bạn đã được xem xét và duyệt. Vui lòng thanh toán lệ phí xét tuyển để hoàn thành thủ tục.',
            'application'
        ]);

        echo json_encode(['success' => true, 'message' => 'Application approved']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update application']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>
