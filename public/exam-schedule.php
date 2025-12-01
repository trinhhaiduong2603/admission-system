<?php
session_start();
require_once('../config/database.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'student') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$pdo = $db->getPDO();

// Lấy lịch thi của sinh viên
$examSchedule = [];
try {
    $stmt = $pdo->prepare("
        SELECT * FROM exam_schedule 
        WHERE major IN (
            SELECT major FROM applications 
            WHERE student_id = ? AND status = 'submitted'
        )
        ORDER BY exam_date ASC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $examSchedule = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch Thi - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="dashboard-student.php">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-calendar-event me-2"></i>Lịch Thi
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($examSchedule)): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>Chưa có lịch thi nào được công bố.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Ngày thi</th>
                                            <th>Thời gian</th>
                                            <th>Môn thi</th>
                                            <th>Phòng thi</th>
                                            <th>Địa điểm</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($examSchedule as $exam): ?>
                                            <tr>
                                                <td><?= date('d/m/Y', strtotime($exam['exam_date'])) ?></td>
                                                <td><?= htmlspecialchars($exam['exam_time']) ?></td>
                                                <td><?= htmlspecialchars($exam['subject']) ?></td>
                                                <td><?= htmlspecialchars($exam['room']) ?></td>
                                                <td><?= htmlspecialchars($exam['location']) ?></td>
                                                <td><?= nl2br(htmlspecialchars($exam['notes'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <button onclick="window.print()" class="btn btn-outline-success">
                                    <i class="bi bi-printer"></i> In lịch thi
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>