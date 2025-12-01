<?php
session_start();
require_once '../config/database.php';

// Chỉ admin mới có thể tạo nhân viên
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Validation
    if (empty($user_name) || empty($email) || empty($password) || empty($department)) {
        $error = 'Vui lòng điền đầy đủ các trường bắt buộc!';
    } elseif ($password !== $confirm_password) {
        $error = 'Mật khẩu không khớp!';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự!';
    } else {
        try {
            $db = new Database();
            $pdo = $db->getPDO();

            // Kiểm tra email đã tồn tại
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkStmt->execute([$email]);
            
            if ($checkStmt->rowCount() > 0) {
                $error = 'Email này đã được sử dụng!';
            } else {
                // Bắt đầu transaction
                $pdo->beginTransaction();
                
                try {
                    // Tạo tài khoản user
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    $insertUserStmt = $pdo->prepare("
                        INSERT INTO users (full_name, email, password, user_type, phone, status, created_at, updated_at)
                        VALUES (?, ?, ?, 'staff', ?, 'active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
                    ");
                    $insertUserStmt->execute([$user_name, $email, $hashedPassword, $phone]);
                    $userId = $pdo->lastInsertId();
                    
                    // Tạo bản ghi trong bảng staff
                    $insertStaffStmt = $pdo->prepare("
                        INSERT INTO staff (user_id, department, role, hire_date, created_at, updated_at)
                        VALUES (?, ?, 'staff', date('now'), CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
                    ");
                    $insertStaffStmt->execute([$userId, $department]);
                    
                    // Commit transaction
                    $pdo->commit();
                    
                    $success = 'Tài khoản nhân viên đã được tạo thành công!';
                    // Reset form
                    $_POST = [];
                } catch (Exception $e) {
                    // Rollback nếu có lỗi
                    $pdo->rollBack();
                    error_log('Error creating staff: ' . $e->getMessage());
                    $error = 'Lỗi khi tạo tài khoản: ' . $e->getMessage();
                }
            }
        } catch (Exception $e) {
            error_log('Database error: ' . $e->getMessage());
            $error = 'Đã xảy ra lỗi kết nối. Vui lòng thử lại sau.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo Tài Khoản Nhân Viên - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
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
            text-align: center;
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
                            <i class="bi bi-person-plus me-2"></i>Tạo Tài Khoản Nhân Viên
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
                                       value="<?= htmlspecialchars($_POST['user_name'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="department" class="form-label">Phòng ban *</label>
                                <select class="form-select" id="department" name="department" required>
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
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu *</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <small class="text-muted">Ít nhất 6 ký tự</small>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Xác nhận mật khẩu *</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>Tạo Tài Khoản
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
