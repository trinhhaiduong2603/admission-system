<?php
session_start();
require_once '../config/database.php';

// Chỉ admin mới có thể chỉnh sửa người dùng
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$userId = $_GET['id'] ?? null;
if (!$userId) {
    header('Location: manage-users.php');
    exit;
}

$db = new Database();
$pdo = $db->getPDO();

// Lấy thông tin người dùng
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: manage-users.php');
    exit;
}

$error = '';
$success = '';

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($user_name) || empty($email)) {
        $error = 'Vui lòng điền đầy đủ các trường bắt buộc!';
    } else {
        try {
            // Kiểm tra email đã tồn tại ở user khác
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $checkStmt->execute([$email, $userId]);
            
            if ($checkStmt->rowCount() > 0) {
                $error = 'Email này đã được sử dụng!';
            } else {
                if (!empty($password)) {
                    // Cập nhật với mật khẩu mới
                    if (strlen($password) < 6) {
                        $error = 'Mật khẩu phải có ít nhất 6 ký tự!';
                    } else {
                        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                        $updateStmt = $pdo->prepare("
                            UPDATE users SET user_name = ?, email = ?, department = ?, phone = ?, password = ?
                            WHERE id = ?
                        ");
                        if ($updateStmt->execute([$user_name, $email, $department, $phone, $hashedPassword, $userId])) {
                            $success = 'Cập nhật thông tin thành công!';
                            $user['user_name'] = $user_name;
                            $user['email'] = $email;
                            $user['department'] = $department;
                            $user['phone'] = $phone;
                        } else {
                            $error = 'Lỗi khi cập nhật thông tin!';
                        }
                    }
                } else {
                    // Cập nhật mà không thay đổi mật khẩu
                    $updateStmt = $pdo->prepare("
                        UPDATE users SET user_name = ?, email = ?, department = ?, phone = ?
                        WHERE id = ?
                    ");
                    if ($updateStmt->execute([$user_name, $email, $department, $phone, $userId])) {
                        $success = 'Cập nhật thông tin thành công!';
                        $user['user_name'] = $user_name;
                        $user['email'] = $email;
                        $user['department'] = $department;
                        $user['phone'] = $phone;
                    } else {
                        $error = 'Lỗi khi cập nhật thông tin!';
                    }
                }
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = 'Đã xảy ra lỗi!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh Sửa Tài Khoản - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 2rem;
        }
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
        }
        .form-body {
            padding: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-card">
                    <div class="form-header">
                        <h2 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i>Chỉnh Sửa Tài Khoản
                        </h2>
                    </div>

                    <div class="form-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="user_name" class="form-label">Họ tên *</label>
                                <input type="text" class="form-control" id="user_name" name="user_name" 
                                       value="<?= htmlspecialchars($user['user_name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Loại Tài Khoản</label>
                                <input type="text" class="form-control" disabled 
                                       value="<?= ucfirst($user['user_type']) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="department" class="form-label">Phòng Ban</label>
                                <input type="text" class="form-control" id="department" name="department" 
                                       value="<?= htmlspecialchars($user['department'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Số Điện Thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mật Khẩu Mới (để trống nếu không đổi)</label>
                                <input type="password" class="form-control" id="password" name="password">
                                <small class="text-muted">Ít nhất 6 ký tự nếu thay đổi</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>Cập Nhật
                                </button>
                                <a href="manage-users.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Quay Lại
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
