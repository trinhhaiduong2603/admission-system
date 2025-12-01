<?php
session_start();
require_once('../config/database.php');

$error = '';
$success = '';
$validToken = false;
$email = '';

// Check if token is provided
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = 'Token không hợp lệ';
} else {
    $db = new Database();
    $conn = $db->getPDO();
    
    // Verify token
    $stmt = $conn->prepare("SELECT email, expires_at FROM password_resets WHERE token = ? AND used = 0 ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$token]);
    $resetRequest = $stmt->fetch();
    
    if (!$resetRequest) {
        $error = 'Token không tồn tại hoặc đã được sử dụng';
    } elseif (strtotime($resetRequest['expires_at']) < time()) {
        $error = 'Token đã hết hạn. Vui lòng yêu cầu đặt lại mật khẩu mới.';
    } else {
        $validToken = true;
        $email = $resetRequest['email'];
    }
}

// Process password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($password) || empty($confirm_password)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
    } elseif ($password !== $confirm_password) {
        $error = 'Mật khẩu xác nhận không khớp';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự';
    } else {
        try {
            // Update password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->execute([$hashed_password, $email]);
            
            // Mark token as used
            $stmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
            $stmt->execute([$token]);
            
            $success = true;
        } catch (PDOException $e) {
            $error = 'Có lỗi xảy ra, vui lòng thử lại sau';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Hệ thống tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .reset-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 450px;
            width: 100%;
        }
        .reset-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }
        .reset-header i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .reset-body {
            padding: 2rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .password-strength {
            height: 5px;
            border-radius: 3px;
            background: #e0e0e0;
            margin-top: 5px;
            overflow: hidden;
        }
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <i class="bi bi-shield-lock-fill"></i>
            <h3 class="mb-0">Đặt lại mật khẩu</h3>
            <p class="mb-0 mt-2">Tạo mật khẩu mới cho tài khoản</p>
        </div>
        <div class="reset-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?>
                </div>
                <div class="text-center mt-3">
                    <a href="forgot-password.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-clockwise"></i> Yêu cầu lại
                    </a>
                    <a href="login.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Đăng nhập
                    </a>
                </div>
            <?php elseif ($success): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i> Đặt lại mật khẩu thành công!
                </div>
                <p class="text-center">Bạn có thể đăng nhập với mật khẩu mới</p>
                <a href="login.php" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Đăng nhập ngay
                </a>
            <?php elseif ($validToken): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill"></i> Đặt lại mật khẩu cho: <strong><?= htmlspecialchars($email) ?></strong>
                </div>
                
                <form method="POST" action="" id="resetForm">
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Mật khẩu mới
                        </label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" 
                               placeholder="Nhập mật khẩu mới" required minlength="6">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                        <div class="form-text" id="strengthText">Ít nhất 6 ký tự</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">
                            <i class="bi bi-lock-fill"></i> Xác nhận mật khẩu
                        </label>
                        <input type="password" class="form-control form-control-lg" id="confirm_password" 
                               name="confirm_password" placeholder="Nhập lại mật khẩu mới" required>
                        <div class="invalid-feedback">Mật khẩu không khớp</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-check-circle-fill"></i> Đặt lại mật khẩu
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 6) strength += 25;
                if (password.length >= 10) strength += 25;
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
                if (/[0-9]/.test(password)) strength += 15;
                if (/[^a-zA-Z0-9]/.test(password)) strength += 10;
                
                strengthBar.style.width = strength + '%';
                
                if (strength < 25) {
                    strengthBar.style.background = '#dc3545';
                    strengthText.textContent = 'Yếu';
                } else if (strength < 50) {
                    strengthBar.style.background = '#fd7e14';
                    strengthText.textContent = 'Trung bình';
                } else if (strength < 75) {
                    strengthBar.style.background = '#ffc107';
                    strengthText.textContent = 'Khá';
                } else {
                    strengthBar.style.background = '#28a745';
                    strengthText.textContent = 'Mạnh';
                }
            });
        }
        
        // Check password match
        if (confirmInput) {
            confirmInput.addEventListener('input', function() {
                if (this.value !== passwordInput.value) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        }
    </script>
</body>
</html>
