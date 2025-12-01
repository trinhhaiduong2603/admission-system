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
$userId = (int)$_SESSION['user_id'];

// Đánh dấu đã đọc khi mở trang
if (isset($_GET['mark_read'])) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND id = ?");
    $stmt->execute([$userId, (int)$_GET['mark_read']]);
    header('Location: student-notifications.php');
    exit;
}

// Đánh dấu tất cả đã đọc
if (isset($_GET['mark_all_read'])) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$userId]);
    header('Location: student-notifications.php');
    exit;
}

// Xóa thông báo
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ? AND id = ?");
    $stmt->execute([$userId, (int)$_GET['delete']]);
    header('Location: student-notifications.php');
    exit;
}

// Lấy danh sách thông báo
$stmt = $pdo->prepare(
    "SELECT id, title, content, type, is_read, created_at 
     FROM notifications 
     WHERE user_id = ? 
     ORDER BY created_at DESC 
     LIMIT 50"
);
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Đếm số thông báo chưa đọc
$unreadCount = 0;
foreach ($notifications as $notif) {
    if (!$notif['is_read']) $unreadCount++;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo - Hệ thống tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .notification-item {
            border-left: 4px solid transparent;
            margin-bottom: 1rem;
            transition: all 0.2s;
            background: white;
            padding: 1rem;
            border-radius: 8px;
        }
        .notification-item:hover {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .notification-item.unread {
            border-left-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .notification-type-info { border-left-color: #0dcaf0; }
        .notification-type-success { border-left-color: #198754; }
        .notification-type-warning { border-left-color: #ffc107; }
        .notification-type-error { border-left-color: #dc3545; }
        .notification-type-application { border-left-color: #667eea; }
        .notification-type-payment { border-left-color: #ff6b6b; }
        .notification-type-system { border-left-color: #ffa94d; }
        .header-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard-student.php">
                            <i class="bi bi-house-fill me-1"></i>Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Header -->
        <div class="header-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">
                        <i class="bi bi-bell me-2"></i>Thông báo
                    </h3>
                </div>
                <div>
                    <?php if ($unreadCount > 0): ?>
                        <span class="badge bg-warning text-dark me-2">
                            <?= $unreadCount ?> chưa đọc
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Các nút hành động -->
        <?php if (!empty($notifications)): ?>
            <div class="mb-3">
                <?php if ($unreadCount > 0): ?>
                    <a href="?mark_all_read" class="btn btn-sm btn-outline-primary me-2">
                        <i class="bi bi-check-all me-1"></i>Đánh dấu tất cả đã đọc
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Danh sách thông báo -->
        <?php if (empty($notifications)): ?>
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mt-3 mb-0">Bạn chưa có thông báo nào</p>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $notif): 
                $typeClass = 'notification-type-info';
                $typeIcon = 'bi-info-circle';
                $typeLabel = 'Thông tin';
                
                switch($notif['type']) {
                    case 'application':
                        $typeClass = 'notification-type-application';
                        $typeIcon = 'bi-file-earmark-check';
                        $typeLabel = 'Hồ sơ';
                        break;
                    case 'payment':
                        $typeClass = 'notification-type-payment';
                        $typeIcon = 'bi-credit-card';
                        $typeLabel = 'Thanh toán';
                        break;
                    case 'success':
                        $typeClass = 'notification-type-success';
                        $typeIcon = 'bi-check-circle';
                        $typeLabel = 'Thành công';
                        break;
                    case 'warning':
                        $typeClass = 'notification-type-warning';
                        $typeIcon = 'bi-exclamation-circle';
                        $typeLabel = 'Cảnh báo';
                        break;
                    case 'error':
                        $typeClass = 'notification-type-error';
                        $typeIcon = 'bi-x-circle';
                        $typeLabel = 'Lỗi';
                        break;
                    case 'system':
                        $typeClass = 'notification-type-system';
                        $typeIcon = 'bi-gear';
                        $typeLabel = 'Hệ thống';
                        break;
                }
            ?>
                <div class="notification-item <?= $typeClass ?> <?= !$notif['is_read'] ? 'unread' : '' ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div style="flex: 1;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi <?= $typeIcon ?> me-2"></i>
                                <h6 class="mb-0"><?= htmlspecialchars($notif['title']) ?></h6>
                                <?php if (!$notif['is_read']): ?>
                                    <span class="badge bg-primary ms-2">Mới</span>
                                <?php endif; ?>
                            </div>
                            <p class="mb-2 text-muted" style="margin-left: 1.5rem;">
                                <?= htmlspecialchars($notif['content']) ?>
                            </p>
                            <small class="text-muted" style="margin-left: 1.5rem;">
                                <i class="bi bi-clock me-1"></i>
                                <?php
                                $datetime = new DateTime($notif['created_at']);
                                $now = new DateTime();
                                $interval = $now->diff($datetime);
                                
                                if ($interval->days > 0) {
                                    echo $datetime->format('d/m/Y H:i');
                                } elseif ($interval->h > 0) {
                                    echo $interval->h . ' giờ trước';
                                } elseif ($interval->i > 0) {
                                    echo $interval->i . ' phút trước';
                                } else {
                                    echo 'Vừa xong';
                                }
                                ?>
                            </small>
                        </div>
                        <div class="ms-2">
                            <?php if (!$notif['is_read']): ?>
                                <a href="?mark_read=<?= $notif['id'] ?>" class="btn btn-sm btn-outline-primary" title="Đánh dấu đã đọc">
                                    <i class="bi bi-check"></i>
                                </a>
                            <?php endif; ?>
                            <a href="?delete=<?= $notif['id'] ?>" class="btn btn-sm btn-outline-danger" title="Xóa" onclick="return confirm('Xóa thông báo này?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
