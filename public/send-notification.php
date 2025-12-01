<?php
session_start();
require_once('../config/database.php');

// Check đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Chỉ admin và staff được phép gửi thông báo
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

// Xử lý gửi thông báo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_id = intval($_POST['recipient_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    if (empty($recipient_id) || empty($title) || empty($content)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
    } else {
        // Kiểm tra quyền gửi thông báo
        $stmt = $conn->prepare("SELECT user_type FROM users WHERE id = ?");
        $stmt->execute([$recipient_id]);
        $recipient = $stmt->fetch();
        
        if (!$recipient) {
            $error = 'Người nhận không tồn tại';
        } else {
            $recipientType = $recipient['user_type'];
            $canSend = false;
            
            // Admin có thể gửi cho staff và student
            if ($userType === 'admin' && in_array($recipientType, ['staff', 'student'])) {
                $canSend = true;
            }
            // Staff có thể gửi cho student và admin
            elseif ($userType === 'staff' && in_array($recipientType, ['student', 'admin'])) {
                $canSend = true;
            }
            
            if (!$canSend) {
                $error = 'Bạn không có quyền gửi thông báo cho đối tượng này';
            } else {
                try {
                    $stmt = $conn->prepare("
                        INSERT INTO notifications (user_id, title, content, type, created_at)
                        VALUES (?, ?, ?, 'info', datetime('now'))
                    ");
                    $stmt->execute([$recipient_id, $title, $content]);
                    $success = 'Thông báo đã được gửi thành công!';
                } catch (PDOException $e) {
                    $error = 'Lỗi: ' . $e->getMessage();
                }
            }
        }
    }
}

// Lấy danh sách người nhận có quyền
$recipients = [];
if ($userType === 'admin') {
    // Admin gửi cho Staff và Student
    $stmt = $conn->query("
        SELECT id, full_name, user_type 
        FROM users 
        WHERE user_type IN ('staff', 'student')
        ORDER BY user_type DESC, full_name ASC
    ");
    $recipients = $stmt->fetchAll();
} elseif ($userType === 'staff') {
    // Staff gửi cho Student và Admin
    $stmt = $conn->query("
        SELECT id, full_name, user_type 
        FROM users 
        WHERE user_type IN ('student', 'admin')
        ORDER BY user_type DESC, full_name ASC
    ");
    $recipients = $stmt->fetchAll();
}

// Lịch sử thông báo đã gửi
$stmt = $conn->prepare("
    SELECT n.id, n.title, n.content, n.created_at, u.full_name as recipient_name
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    WHERE n.title IN (
        SELECT title FROM notifications 
        WHERE user_id IN (SELECT id FROM users WHERE id != ?)
    )
    ORDER BY n.created_at DESC
    LIMIT 20
");
$stmt->execute([$userId]);
$sentNotifications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi Thông báo</title>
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
        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
                <a href="notifications.php" class="btn btn-light me-2">
                    <i class="bi bi-bell-fill"></i> Thông báo
                </a>
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Form gửi thông báo -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-send-fill"></i> Gửi Thông báo</h5>
                    </div>
                    <div class="card-body">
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

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Gửi đến: <span class="text-danger">*</span></label>
                                <select class="form-select" name="recipient_id" required>
                                    <option value="">-- Chọn người nhận --</option>
                                    <?php 
                                    $groupedRecipients = [];
                                    foreach ($recipients as $recipient) {
                                        $type = $recipient['user_type'];
                                        if (!isset($groupedRecipients[$type])) {
                                            $groupedRecipients[$type] = [];
                                        }
                                        $groupedRecipients[$type][] = $recipient;
                                    }
                                    
                                    if ($userType === 'admin') {
                                        if (isset($groupedRecipients['staff'])) {
                                            echo '<optgroup label="Nhân viên">';
                                            foreach ($groupedRecipients['staff'] as $r) {
                                                echo '<option value="' . $r['id'] . '">' . htmlspecialchars($r['full_name']) . '</option>';
                                            }
                                            echo '</optgroup>';
                                        }
                                        if (isset($groupedRecipients['student'])) {
                                            echo '<optgroup label="Thí sinh">';
                                            foreach ($groupedRecipients['student'] as $r) {
                                                echo '<option value="' . $r['id'] . '">' . htmlspecialchars($r['full_name']) . '</option>';
                                            }
                                            echo '</optgroup>';
                                        }
                                    } elseif ($userType === 'staff') {
                                        if (isset($groupedRecipients['student'])) {
                                            echo '<optgroup label="Thí sinh">';
                                            foreach ($groupedRecipients['student'] as $r) {
                                                echo '<option value="' . $r['id'] . '">' . htmlspecialchars($r['full_name']) . '</option>';
                                            }
                                            echo '</optgroup>';
                                        }
                                        if (isset($groupedRecipients['admin'])) {
                                            echo '<optgroup label="Admin">';
                                            foreach ($groupedRecipients['admin'] as $r) {
                                                echo '<option value="' . $r['id'] . '">' . htmlspecialchars($r['full_name']) . '</option>';
                                            }
                                            echo '</optgroup>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tiêu đề: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" placeholder="Nhập tiêu đề thông báo" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nội dung: <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="content" rows="6" placeholder="Nhập nội dung thông báo" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-send-fill"></i> Gửi Thông báo
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hướng dẫn quyền gửi -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle-fill"></i> Quyền Gửi Thông báo</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($userType === 'admin'): ?>
                            <div class="alert alert-primary">
                                <h6 class="mb-3"><i class="bi bi-shield-check"></i> Admin có thể gửi thông báo đến:</h6>
                                <ul class="mb-0">
                                    <li><strong>Nhân viên</strong> - Gửi yêu cầu, hướng dẫn, thông tin</li>
                                    <li><strong>Thí sinh</strong> - Gửi thông báo tuyển sinh, kết quả, hướng dẫn</li>
                                </ul>
                            </div>
                        <?php elseif ($userType === 'staff'): ?>
                            <div class="alert alert-success">
                                <h6 class="mb-3"><i class="bi bi-person-badge"></i> Nhân viên có thể gửi thông báo đến:</h6>
                                <ul class="mb-0">
                                    <li><strong>Thí sinh</strong> - Gửi kết quả xét duyệt, yêu cầu bổ sung hồ sơ</li>
                                    <li><strong>Admin</strong> - Báo cáo, yêu cầu, thông tin cần xác nhận</li>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-warning">
                            <h6 class="mb-2"><i class="bi bi-exclamation-circle"></i> Lưu ý:</h6>
                            <small>
                                - Thông báo sẽ được gửi ngay lập tức<br>
                                - Người nhận sẽ nhận được thông báo trong mục "Thông báo"<br>
                                - Không thể thu hồi thông báo đã gửi
                            </small>
                        </div>

                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-people-fill"></i> Số người nhận khả dụng</h6>
                                <p class="mb-0"><strong><?= count($recipients) ?></strong> người có thể nhận thông báo</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
