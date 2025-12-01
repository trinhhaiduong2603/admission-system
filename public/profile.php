<?php
session_start();
require_once('../config/database.php');

// Redirect nếu chưa đăng nhập
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getPDO();
$userId = (int) $_SESSION['user_id'];

// Lấy thông tin người dùng
$stmt = $conn->prepare("SELECT id, full_name, email, phone, user_type as role, created_at FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Lấy danh sách hồ sơ của user
$stmt = $conn->prepare("SELECT a.*, d.file_path FROM applications a LEFT JOIN documents d ON d.application_id = a.id WHERE a.student_id = ? ORDER BY a.created_at DESC");
$stmt->execute([$userId]);
$applications = $stmt->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hồ sơ của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">Đại học X</a>
        <div class="ms-auto d-flex gap-2">
            <a href="application-form.php" class="btn btn-primary">Nộp hồ sơ</a>
            <a href="logout.php" class="btn btn-outline-secondary">Đăng xuất</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Thông tin cá nhân</h5>
                    <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($user['full_name'] ?? ''); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                    <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($user['phone'] ?? ''); ?></p>
                    <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role'] ?? ''); ?></p>
                    <p class="text-muted small">Tạo lúc: <?php echo htmlspecialchars($user['created_at'] ?? ''); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <h4>Hồ sơ đã nộp</h4>
            <?php if (empty($applications)): ?>
                <div class="alert alert-info">Bạn chưa nộp hồ sơ nào.</div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($applications as $app): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold">Hồ sơ #<?php echo $app['id']; ?> - <?php echo htmlspecialchars($app['major'] ?? ''); ?></div>
                                <div class="small text-muted">Nộp lúc: <?php echo htmlspecialchars($app['created_at']); ?></div>
                                <div class="mt-2">Trạng thái: 
                                    <?php
                                        $status = $app['status'] ?? 'pending';
                                        $badge = 'secondary';
                                        if ($status === 'approved') $badge = 'success';
                                        if ($status === 'rejected') $badge = 'danger';
                                    ?>
                                    <span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars(ucfirst($status)); ?></span>
                                </div>
                            </div>
                            <div class="text-end">
                                <?php if (!empty($app['file_path'])): ?>
                                    <a href="<?php echo htmlspecialchars($app['file_path']); ?>" class="btn btn-sm btn-outline-primary" target="_blank">Tải xuống</a>
                                <?php endif; ?>
                                <a href="application-details.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary ms-2">Xem</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>