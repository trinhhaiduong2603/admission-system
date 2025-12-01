<?php
session_start();
require_once('../config/database.php');

// Kiểm tra quyền nhân viên (staff)
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'staff') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getPDO();

// Thống kê đơn giản - nhân viên nhìn thấy tổng số hồ sơ và đang chờ
$totalStmt = $conn->query("SELECT COUNT(*) AS cnt FROM applications");
$total = $totalStmt->fetch()['cnt'] ?? 0;

$pendingStmt = $conn->query("SELECT COUNT(*) AS cnt FROM applications WHERE status = 'pending'");
$pending = $pendingStmt->fetch()['cnt'] ?? 0;

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Nhân viên</a>
        <div class="ms-auto d-flex gap-2">
            <a href="manage-applications.php" class="btn btn-light">Xem hồ sơ</a>
            <a href="logout.php" class="btn btn-outline-light">Đăng xuất</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <h3>Bảng điều khiển nhân viên</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card p-3">
                <div class="h1 mb-0"><?php echo $total; ?></div>
                <div class="text-muted">Tổng hồ sơ</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <div class="h1 mb-0 text-warning"><?php echo $pending; ?></div>
                <div class="text-muted">Đang chờ xử lý</div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="manage-applications.php" class="btn btn-primary">Mở trang quản lý hồ sơ</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>