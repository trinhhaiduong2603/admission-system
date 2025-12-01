<?php
session_start();
require_once('../config/database.php');

// Check đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Chỉ admin và staff được phép xem lịch sử
if (!in_array($_SESSION['user_type'], ['admin', 'staff'])) {
    if ($_SESSION['user_type'] === 'student') {
        header('Location: dashboard-student.php');
    } else {
        header('Location: login.php');
    }
    exit;
}

$db = new Database();
$conn = $db->getPDO();
$userId = (int)$_SESSION['user_id'];
$userType = $_SESSION['user_type'];

$error = '';
$success = '';

// Xử lý xóa thông báo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $notification_id = intval($_POST['notification_id'] ?? 0);
    
    if ($action === 'delete' && $notification_id > 0) {
        try {
            // Kiểm tra quyền xóa (chỉ xóa được thông báo mà mình gửi)
            $stmt = $conn->prepare("
                SELECT n.id FROM notifications n
                WHERE n.id = ? AND n.user_id IN (
                    SELECT id FROM users WHERE id = ?
                )
            ");
            $stmt->execute([$notification_id, $userId]);
            
            if ($stmt->fetch()) {
                $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ?");
                $stmt->execute([$notification_id]);
                $success = 'Thông báo đã được xóa thành công!';
            } else {
                $error = 'Bạn không có quyền xóa thông báo này';
            }
        } catch (PDOException $e) {
            $error = 'Lỗi: ' . $e->getMessage();
        }
    }
}

// Lấy danh sách thông báo đã gửi
$stmt = $conn->prepare("
    SELECT n.id, n.title, n.content, n.type, n.created_at, 
           u.full_name as recipient_name, u.email as recipient_email, u.user_type as recipient_type
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    WHERE n.id IN (
        SELECT id FROM notifications 
        WHERE user_id IN (
            SELECT id FROM users WHERE id = ?
        )
    )
    ORDER BY n.created_at DESC
");
$stmt->execute([$userId]);
$sentNotifications = $stmt->fetchAll();

// Đếm theo loại
$stats = [
    'total' => count($sentNotifications),
    'today' => 0,
    'this_week' => 0
];

$today = date('Y-m-d');
$weekAgo = date('Y-m-d', strtotime('-7 days'));

foreach ($sentNotifications as $notif) {
    $notifDate = substr($notif['created_at'], 0, 10);
    if ($notifDate === $today) {
        $stats['today']++;
    }
    if ($notifDate >= $weekAgo) {
        $stats['this_week']++;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử Thông báo đã gửi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .notification-item {
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .notification-item:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            background: #fff;
        }
        .badge-type {
            font-size: 0.75rem;
        }
        .stats-box {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .stats-box .number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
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
            <div class="d-flex">
                <a href="send-notification.php" class="btn btn-light me-2">
                    <i class="bi bi-send-fill"></i> Gửi thông báo
                </a>
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="bi bi-clock-history"></i> Lịch sử Thông báo đã gửi</h2>
                <p class="text-muted">Quản lý và xem tất cả thông báo bạn đã gửi</p>
            </div>
        </div>

        <!-- Alerts -->
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-box">
                    <div class="number"><?= $stats['total'] ?></div>
                    <div class="text-muted">Tổng thông báo</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-box">
                    <div class="number"><?= $stats['today'] ?></div>
                    <div class="text-muted">Hôm nay</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-box">
                    <div class="number"><?= $stats['this_week'] ?></div>
                    <div class="text-muted">Tuần này</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-box">
                    <a href="send-notification.php" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle"></i> Gửi mới
                    </a>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Danh sách thông báo đã gửi</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($sentNotifications)): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Bạn chưa gửi thông báo nào.
                                <a href="send-notification.php" class="alert-link">Gửi thông báo ngay</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($sentNotifications as $notif): ?>
                            <div class="notification-item">
                                <div class="row align-items-start">
                                    <div class="col">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <h6 class="mb-0"><?= htmlspecialchars($notif['title']) ?></h6>
                                            <span class="badge badge-type bg-primary"><?= htmlspecialchars($notif['type']) ?></span>
                                            <span class="badge badge-type bg-secondary">
                                                <?php 
                                                $roleMap = ['student' => 'Thí sinh', 'staff' => 'Nhân viên', 'admin' => 'Admin'];
                                                echo $roleMap[$notif['recipient_type']] ?? $notif['recipient_type'];
                                                ?>
                                            </span>
                                        </div>
                                        <p class="text-muted small mb-2">
                                            <strong>Gửi đến:</strong> <?= htmlspecialchars($notif['recipient_name']) ?> 
                                            (<?= htmlspecialchars($notif['recipient_email']) ?>)
                                        </p>
                                        <p class="mb-2"><?= htmlspecialchars(substr($notif['content'], 0, 150)) ?>
                                            <?= strlen($notif['content']) > 150 ? '...' : '' ?></p>
                                        <small class="text-muted">
                                            <i class="bi bi-clock"></i> <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?>
                                        </small>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteNotification(<?= $notif['id'] ?>, '<?= htmlspecialchars($notif['title']) ?>')">
                                            <i class="bi bi-trash"></i> Xóa
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form method="POST" id="deleteForm" style="display:none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="notification_id" id="deleteNotificationId">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteNotification(notificationId, title) {
            if (confirm('Bạn có chắc chắn muốn xóa thông báo "' + title + '"?')) {
                document.getElementById('deleteNotificationId').value = notificationId;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
