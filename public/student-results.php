<?php
session_start();
require_once('../config/database.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'student') {
    header('Location: login.php');
    exit;
}

$error = '';
$result = null;
$application = null;

// Lấy ID hồ sơ từ URL
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $db = new Database();
        $pdo = $db->getPDO();

        // Kiểm tra xem hồ sơ có thuộc về sinh viên hiện tại không
        $stmt = $pdo->prepare("
            SELECT a.*, u.full_name, u.email
            FROM applications a
            LEFT JOIN users u ON a.student_id = u.id
            WHERE a.id = ? AND a.student_id = ?
        ");
        
        $stmt->execute([$id, $_SESSION['user_id']]);
        $application = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$application) {
            $error = 'Không tìm thấy hồ sơ hoặc bạn không có quyền xem hồ sơ này.';
        } else {
            // Lấy kết quả xét tuyển nếu có
            $resultStmt = $pdo->prepare("
                SELECT * FROM exam_results 
                WHERE application_id = ?
                ORDER BY created_at DESC
                LIMIT 1
            ");
            $resultStmt->execute([$id]);
            $result = $resultStmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
        $error = 'Đã có lỗi xảy ra khi tải thông tin kết quả.';
    }
} else {
    $error = 'Không tìm thấy ID hồ sơ.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết Quả Xét Tuyển - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 2rem;
        }
        .result-card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .result-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 1rem;
        }
        .status-approved {
            background-color: rgba(25, 135, 84, 0.2);
            color: #ffffff;
            border: 2px solid #198754;
        }
        .status-rejected {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 2px solid #dc3545;
        }
        .status-pending {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 2px solid #ffc107;
        }
        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
        }
        .info-value {
            color: #333;
            font-size: 1rem;
        }
        .score-table {
            width: 100%;
            margin-top: 1rem;
        }
        .score-table tr:hover {
            background-color: #f8f9fa;
        }
        .score-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        .print-btn {
            margin-top: 2rem;
        }
        @media print {
            body {
                background: white;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark bg-opacity-75">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="dashboard-student.php">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <div class="text-center mt-4">
                <a href="dashboard-student.php" class="btn btn-primary">
                    <i class="bi bi-house-fill me-2"></i>Quay lại Dashboard
                </a>
            </div>
        <?php endif; ?>

        <?php if ($application): ?>
            <div class="result-card">
                <div class="result-header">
                    <h2 class="mb-0">
                        <i class="bi bi-file-earmark-check me-2"></i>Kết Quả Xét Tuyển
                    </h2>
                    
                    <?php 
                    $statusClass = 'status-pending';
                    $statusText = 'Chờ xử lý';
                    $statusIcon = 'bi-hourglass-split';
                    
                    if ($application['status'] === 'approved') {
                        $statusClass = 'status-approved';
                        $statusText = '✓ ĐỖ ĐẠT';
                        $statusIcon = 'bi-check-circle';
                    } elseif ($application['status'] === 'rejected') {
                        $statusClass = 'status-rejected';
                        $statusText = '✗ KHÔNG ĐỖ ĐẠT';
                        $statusIcon = 'bi-x-circle';
                    }
                    ?>
                    
                    <div class="status-badge <?= $statusClass ?>">
                        <i class="bi <?= $statusIcon ?> me-2"></i><?= $statusText ?>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Thông tin hồ sơ -->
                    <h5 class="mb-3">
                        <i class="bi bi-info-circle me-2"></i>Thông Tin Hồ Sơ
                    </h5>

                    <div class="info-row">
                        <div>
                            <div class="info-label">Mã hồ sơ</div>
                            <div class="info-value"><?= htmlspecialchars($application['application_code']) ?></div>
                        </div>
                        <div>
                            <div class="info-label">Ngành đăng ký</div>
                            <div class="info-value"><?= htmlspecialchars($application['major']) ?></div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div>
                            <div class="info-label">Họ tên thí sinh</div>
                            <div class="info-value"><?= htmlspecialchars($application['user_name'] ?? '') ?></div>
                        </div>
                        <div>
                            <div class="info-label">Phương thức xét tuyển</div>
                            <div class="info-value"><?= htmlspecialchars($application['admission_method']) ?></div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div>
                            <div class="info-label">Ngày sinh</div>
                            <div class="info-value"><?= htmlspecialchars($application['birth_date']) ?></div>
                        </div>
                        <div>
                            <div class="info-label">Trường THPT</div>
                            <div class="info-value"><?= htmlspecialchars($application['high_school']) ?></div>
                        </div>
                    </div>

                    <!-- Thông tin điểm số -->
                    <h5 class="mt-4 mb-3">
                        <i class="bi bi-graph-up me-2"></i>Điểm Số
                    </h5>

                    <table class="table score-table">
                        <thead>
                            <tr>
                                <th>Môn học</th>
                                <th class="text-end">Điểm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Toán</td>
                                <td class="text-end"><strong><?= number_format($application['math_score'] ?? 0, 1) ?></strong></td>
                            </tr>
                            <tr>
                                <td>Lý</td>
                                <td class="text-end"><strong><?= number_format($application['physics_score'] ?? 0, 1) ?></strong></td>
                            </tr>
                            <tr>
                                <td>Hóa</td>
                                <td class="text-end"><strong><?= number_format($application['chemistry_score'] ?? 0, 1) ?></strong></td>
                            </tr>
                            <tr>
                                <td>Văn</td>
                                <td class="text-end"><strong><?= number_format($application['literature_score'] ?? 0, 1) ?></strong></td>
                            </tr>
                            <tr>
                                <td>Tiếng Anh</td>
                                <td class="text-end"><strong><?= number_format($application['english_score'] ?? 0, 1) ?></strong></td>
                            </tr>
                            <tr class="table-light">
                                <td><strong>Điểm trung bình</strong></td>
                                <td class="text-end">
                                    <strong>
                                        <?php
                                        $scores = [
                                            $application['math_score'] ?? 0,
                                            $application['physics_score'] ?? 0,
                                            $application['chemistry_score'] ?? 0,
                                            $application['literature_score'] ?? 0,
                                            $application['english_score'] ?? 0
                                        ];
                                        $avg = array_sum($scores) / count($scores);
                                        echo number_format($avg, 2);
                                        ?>
                                    </strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Kết quả thi (nếu có) -->
                    <?php if ($result): ?>
                        <h5 class="mt-4 mb-3">
                            <i class="bi bi-trophy me-2"></i>Kết Quả Thi
                        </h5>

                        <div class="alert alert-info">
                            <strong>Kết quả:</strong> <?= htmlspecialchars($result['result_text'] ?? '') ?>
                        </div>

                        <?php if ($result['exam_score']): ?>
                            <div class="info-row">
                                <div>
                                    <div class="info-label">Điểm thi đầu vào</div>
                                    <div class="info-value" style="font-size: 1.5rem; color: #667eea;">
                                        <strong><?= number_format($result['exam_score'], 2) ?></strong>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- Hướng dẫn tiếp theo -->
                    <div class="alert alert-light border mt-4">
                        <h6 class="mb-2">
                            <i class="bi bi-lightning-charge me-2"></i>Bước Tiếp Theo
                        </h6>
                        <?php if ($application['status'] === 'approved'): ?>
                            <p class="mb-0">✓ Hồ sơ của bạn đã được chấp nhận. Vui lòng thanh toán lệ phí xét tuyển và hoàn thành các thủ tục nhập học theo hướng dẫn từ nhà trường.</p>
                            <a href="payments.php" class="btn btn-success btn-sm mt-2">
                                <i class="bi bi-credit-card me-1"></i>Thanh toán lệ phí
                            </a>
                        <?php elseif ($application['status'] === 'rejected'): ?>
                            <p class="mb-0">✗ Hồ sơ của bạn không đạt yêu cầu. Bạn có thể nộp hồ sơ mới hoặc liên hệ với bộ phận hỗ trợ để biết thêm chi tiết.</p>
                            <a href="student-support.php" class="btn btn-warning btn-sm mt-2">
                                <i class="bi bi-chat-dots me-1"></i>Liên hệ hỗ trợ
                            </a>
                        <?php else: ?>
                            <p class="mb-0">⏳ Hồ sơ của bạn đang được xem xét. Chúng tôi sẽ thông báo kết quả sớm nhất. Vui lòng kiểm tra thư được gửi đến <?= htmlspecialchars($application['email'] ?? $_SESSION['email']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Nút in kết quả -->
                    <div class="print-btn text-center">
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="bi bi-printer me-2"></i>In kết quả
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
