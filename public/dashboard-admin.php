<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}
$db = new Database();
$pdo = $db->getPDO();

// Quick stats
$totalStmt = $pdo->query("SELECT COUNT(*) as c FROM applications");
$total = $totalStmt->fetch()['c'];

$newStmt = $pdo->prepare("SELECT COUNT(*) as c FROM applications WHERE status = 'submitted'");
$newStmt->execute();
$new = $newStmt->fetch()['c'];

$approvedStmt = $pdo->prepare("SELECT COUNT(*) as c FROM applications WHERE status = 'approved' OR status = 'accepted'");
$approvedStmt->execute();
$approved = $approvedStmt->fetch()['c'];

$rejectedStmt = $pdo->prepare("SELECT COUNT(*) as c FROM applications WHERE status = 'rejected'");
$rejectedStmt->execute();
$rejected = $rejectedStmt->fetch()['c'];

$needsStmt = $pdo->prepare("SELECT COUNT(*) as c FROM applications WHERE status = 'draft'");
$needsStmt->execute();
$needs = $needsStmt->fetch()['c'];

// Chart: submissions last 30 days
$datesStmt = $pdo->prepare("SELECT date(submitted_at) as d, COUNT(*) as cnt FROM applications WHERE submitted_at IS NOT NULL AND submitted_at >= date('now', '-29 days') GROUP BY date(submitted_at) ORDER BY d ASC");
$datesStmt->execute();
$datesData = $datesStmt->fetchAll();

$labels = [];
$data = [];
$period = [];
// build full 30-day labels
for ($i = 29; $i >= 0; $i--) {
    $labels[] = date('Y-m-d', strtotime("-{$i} days"));
    $period[date('Y-m-d', strtotime("-{$i} days"))] = 0;
}
foreach ($datesData as $r) {
    $period[$r['d']] = $r['cnt'];
}
foreach ($labels as $l) {
    $data[] = $period[$l];
}

// Pie: by major
$majStmt = $pdo->query("SELECT major, COUNT(*) as cnt FROM applications GROUP BY major ORDER BY cnt DESC LIMIT 10");
$majData = $majStmt->fetchAll();

// Recent notifications (last 7 days)
$notStmt = $pdo->prepare("SELECT n.*, u.full_name FROM notifications n JOIN users u ON n.user_id = u.id ORDER BY n.created_at DESC LIMIT 8");
$notStmt->execute();
$notes = $notStmt->fetchAll();

// Flash messages support
$flash = $_SESSION['flash'] ?? null;
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
    <style>
        .stat-card { border-radius: 12px; padding: 1rem; background: #fff; box-shadow: 0 6px 18px rgba(0,0,0,0.06); }
        .quick-action .btn { min-width: 180px; }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Dashboard Quản trị</h3>
        <div>
            <a href="manage-applications.php" class="btn btn-outline-primary">Quản lý hồ sơ</a>
            <a href="logout.php" class="btn btn-outline-secondary">Đăng xuất</a>
        </div>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-3">
        <div class="col-md-2">
            <div class="stat-card text-center">
                <div class="h6 text-muted">Tổng hồ sơ</div>
                <div class="h3 fw-bold"><?= htmlspecialchars($total) ?></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card text-center">
                <div class="h6 text-muted">Hồ sơ mới</div>
                <div class="h3 fw-bold text-warning"><?= htmlspecialchars($new) ?></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card text-center">
                <div class="h6 text-muted">Đã duyệt</div>
                <div class="h3 fw-bold text-success"><?= htmlspecialchars($approved) ?></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card text-center">
                <div class="h6 text-muted">Bị từ chối</div>
                <div class="h3 fw-bold text-danger"><?= htmlspecialchars($rejected) ?></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card text-center">
                <div class="h6 text-muted">Cần bổ sung</div>
                <div class="h3 fw-bold text-secondary"><?= htmlspecialchars($needs) ?></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card text-center">
                <div class="h6 text-muted">Hành động nhanh</div>
                <div class="mt-2 d-flex flex-column quick-action">
                    <a href="manage-applications.php?status=submitted" class="btn btn-sm btn-primary mb-1">Duyệt hồ sơ mới</a>
                    <a href="manage-applications.php" class="btn btn-sm btn-outline-primary">Danh sách hồ sơ</a>
                    <a href="send-notification.php" class="btn btn-sm btn-outline-success">Gửi thông báo</a>
                    <a href="notification-history.php" class="btn btn-sm btn-outline-warning mt-1">Lịch sử gửi</a>
                    <a href="manage-staff.php" class="btn btn-sm btn-outline-info mt-1">Quản lý nhân viên</a>
                    <button class="btn btn-sm btn-outline-secondary mt-1" data-bs-toggle="modal" data-bs-target="#createStaffModal">Tạo tài khoản nhân viên</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card p-3 mb-3">
                <h5>Thống kê hồ sơ (30 ngày)</h5>
                <canvas id="lineChart" height="120"></canvas>
            </div>

                        <!-- Create Staff Modal -->
                        <div class="modal fade" id="createStaffModal" tabindex="-1" aria-labelledby="createStaffModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="createStaffModalLabel">Tạo tài khoản nhân viên</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST" action="create-staff.php">
                                    <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Họ tên</label>
                                                <input type="text" name="user_name" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Phòng ban</label>
                                                <select name="department" class="form-select" required>
                                                    <option value="">-- Chọn phòng ban --</option>
                                                    <option value="admissions">Phòng Tuyển Sinh</option>
                                                    <option value="academic">Phòng Đào Tạo</option>
                                                    <option value="student_affairs">Phòng Công Tác Sinh Viên</option>
                                                    <option value="finance">Phòng Tài Chính</option>
                                                    <option value="it">Phòng IT</option>
                                                    <option value="other">Khác</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Số điện thoại</label>
                                                <input type="tel" name="phone" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Mật khẩu</label>
                                                <input type="password" name="password" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Xác nhận mật khẩu</label>
                                                <input type="password" name="confirm_password" class="form-control" required>
                                            </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>

            <div class="card p-3">
                <h5>Tin nhắn / Thông báo gần đây</h5>
                <ul class="list-group list-group-flush mt-2">
                    <?php foreach ($notes as $n): ?>
                        <li class="list-group-item">
                            <div class="small text-muted"><?= htmlspecialchars($n['created_at']) ?> — <?= htmlspecialchars($n['full_name']) ?></div>
                            <div class="fw-semibold"><?= htmlspecialchars($n['title']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars(mb_strimwidth($n['content'], 0, 150, '...')) ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-3 mb-3">
                <h5>Tỷ lệ theo ngành</h5>
                <canvas id="pieChart" height="220"></canvas>
            </div>

            <div class="card p-3">
                <h5>Gợi ý & Hành động</h5>
                <p class="small text-muted">Sử dụng các nút nhanh để truy cập tính năng thường dùng. Bạn có thể cấu hình thêm trong mục Cài đặt Hệ thống.</p>
            </div>
        </div>
    </div>
</div>

<script>
const labels = <?= json_encode($labels) ?>;
const dataLine = <?= json_encode($data) ?>;
const ctx = document.getElementById('lineChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Số hồ sơ nộp',
            data: dataLine,
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: { responsive: true }
});

const pieCtx = document.getElementById('pieChart');
const pieDataLabels = <?= json_encode(array_map(function($r){return $r['major']?:'Khác';}, $majData)) ?>;
const pieDataValues = <?= json_encode(array_map(function($r){return intval($r['cnt']);}, $majData)) ?>;
const pieChart = new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: pieDataLabels,
        datasets: [{
            data: pieDataValues,
            backgroundColor: ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796','#5a5c69','#20c9b1','#6f42c1','#fd7e14']
        }]
    },
    options: { responsive: true }
});

// Drill-down: clicking a pie slice filters applications by major
document.getElementById('pieChart').onclick = function(evt) {
    const points = pieChart.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
    if (points.length) {
        const firstPoint = points[0];
        const label = pieChart.data.labels[firstPoint.index];
        // redirect to manage-applications with major filter
        const url = new URL(window.location.origin + '/manage-applications.php');
        url.searchParams.set('major', label);
        window.location.href = url.toString();
    }
};
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
