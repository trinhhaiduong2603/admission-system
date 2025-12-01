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

// Xóa thông báo
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ? AND id = ?");
    $stmt->execute([$userId, (int)$_GET['delete']]);
    header('Location: notifications.php');
    exit;
}

// Xóa tất cả thông báo
if (isset($_GET['delete_all'])) {
    $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
    $stmt->execute([$userId]);
    header('Location: notifications.php');
    exit;
}

// Đánh dấu đã đọc khi mở trang
if (isset($_GET['mark_read'])) {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND id = ?");
    $stmt->execute([$userId, (int)$_GET['mark_read']]);
    header('Location: notifications.php');
    exit;
}

// Đánh dấu tất cả đã đọc
if (isset($_GET['mark_all_read'])) {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$userId]);
    header('Location: notifications.php');
    exit;
}

// Lấy danh sách thông báo
$stmt = $conn->prepare(
    "SELECT id, title, content, type, is_read, created_at 
     FROM notifications 
     WHERE user_id = ? 
     ORDER BY created_at DESC"
);
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll();

// Đếm số thông báo chưa đọc
$unreadCount = array_reduce($notifications, function($carry, $item) {
    return $carry + ($item['is_read'] ? 0 : 1);
}, 0);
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
        }
        .notification-item:hover {
            background-color: #f8f9fa;
        }
        .notification-item.unread {
            border-left-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .notification-type-info { border-left-color: #0dcaf0; }
        .notification-type-success { border-left-color: #198754; }
        .notification-type-warning { border-left-color: #ffc107; }
        .notification-type-error { border-left-color: #dc3545; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php 
                $dashboardUrl = 'dashboard-student.php';
                if (isset($_SESSION['user_type'])) {
                    if ($_SESSION['user_type'] === 'admin') $dashboardUrl = 'dashboard-admin.php';
                    elseif ($_SESSION['user_type'] === 'staff') $dashboardUrl = 'dashboard-staff.php';
                }
                echo $dashboardUrl;
            ?>">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $dashboardUrl; ?>">
                            <i class="bi bi-house-fill me-1"></i>Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>
                <i class="bi bi-bell me-2"></i>
                Thông báo
                <?php if ($unreadCount > 0): ?>
                    <span class="badge bg-danger"><?php echo $unreadCount; ?> mới</span>
                <?php endif; ?>
            </h3>
            <?php if ($unreadCount > 0): ?>
                <a href="?mark_all_read=1" class="btn btn-outline-primary">
                    <i class="bi bi-check2-all me-2"></i>Đánh dấu tất cả đã đọc
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($notifications)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>Bạn chưa có thông báo nào
            </div>
        <?php else: ?>
            <div class="card">
                <div class="list-group list-group-flush">
                    <?php foreach ($notifications as $notification): ?>
                        <div class="list-group-item notification-item <?php echo $notification['is_read'] ? '' : 'unread'; ?> notification-type-<?php echo $notification['type']; ?>">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                    <p class="mb-1"><?php echo htmlspecialchars($notification['content']); ?></p>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i><?php echo date('d/m/Y H:i', strtotime($notification['created_at'])); ?>
                                    </small>
                                </div>
                                <div class="ms-2 flex-shrink-0">
                                    <div class="btn-group-vertical" role="group">
                                        <?php if (!$notification['is_read']): ?>
                                            <a href="?mark_read=<?php echo $notification['id']; ?>" class="btn btn-sm btn-outline-success" title="Đánh dấu đã đọc">
                                                <i class="bi bi-check2"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete=<?php echo $notification['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa thông báo này?');" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="list-group-item text-center py-3 border-top">
                        <a href="?delete_all=1" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa tất cả thông báo?');">
                            <i class="bi bi-trash me-1"></i>Xóa tất cả
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>