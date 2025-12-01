<?php
session_start();
require_once('../config/database.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    // Validate input
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
    } elseif ($password !== $confirm_password) {
        $error = 'Mật khẩu xác nhận không khớp';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự';
    } else {
    $db = new Database();
    $conn = $db->getPDO();
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email này đã được đăng ký';
        } else {
            // Create new user
            try {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                // Lưu theo cấu trúc bảng users (full_name, email, password, phone, user_type)
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, user_type) VALUES (?, ?, ?, ?, 'student')");
                $stmt->execute([$name, $email, $hashed_password, $phone]);
                
                $success = 'Đăng ký thành công! Vui lòng đăng nhập.';
                
                // Redirect to login after 2 seconds
                header("refresh:2;url=login.php");
            } catch (PDOException $e) {
                $error = 'Có lỗi xảy ra, vui lòng thử lại sau';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Hệ thống tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Roboto', sans-serif;
                background-image: url('assets/bg-mint.jpg');
                background-size: cover;
                background-position: center;
                min-height: 100vh;
                display: flex;
                align-items: center;
                padding: 2rem 0;
                position: relative;
                overflow-x: hidden;
            }
            body::before {
                content: "";
                position: fixed;
                inset: 0;
                z-index: -1;
                background: linear-gradient(135deg, rgba(223,246,240,0.95) 0%, rgba(201,239,230,0.95) 50%, rgba(234,251,249,0.95) 100%);
            }
            .register-card {
                background: rgba(255, 255, 255, 0.95);
                border-radius: 24px;
                box-shadow: 0 20px 50px rgba(0,0,0,0.1);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255,255,255,0.3);
                animation: cardFloat 0.8s ease-out forwards;
                position: relative;
                overflow: hidden;
            }
            .register-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(
                    90deg,
                    transparent,
                    rgba(255,255,255,0.2),
                    transparent
                );
                transition: 0.5s;
            }
            .register-card:hover::before {
                left: 100%;
            }
            .site-logo {
                display: flex;
                align-items: center;
                gap: 0.8rem;
                font-weight: 700;
                color: #1976d2;
                text-decoration: none;
                margin-bottom: 2rem;
                transition: transform 0.3s ease;
            }
            .site-logo:hover {
                transform: scale(1.02);
            }
            .form-control {
                border-radius: 12px;
                padding: 0.85rem 1.2rem;
                border: 2px solid #e0e0e0;
                background: rgba(255,255,255,0.9);
                transition: all 0.3s ease;
                font-size: 1rem;
            }
            .form-control:focus {
                box-shadow: 0 0 0 4px rgba(25,118,210,0.1);
                border-color: #1976d2;
                transform: translateY(-2px);
            }
            .input-group-text {
                border-radius: 12px;
                border: 2px solid #e0e0e0;
                background: rgba(25,118,210,0.05);
                color: #1976d2;
                padding: 0.85rem 1.2rem;
            }
            .btn {
                border-radius: 12px;
                padding: 0.85rem 2rem;
                font-weight: 500;
                letter-spacing: 0.3px;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                font-size: 1rem;
            }
            .btn-primary {
                background: linear-gradient(135deg, #1976d2, #2196f3);
                border: none;
                box-shadow: 0 4px 15px rgba(25,118,210,0.2);
            }
            .btn-primary:hover {
                background: linear-gradient(135deg, #1565c0, #1976d2);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(25,118,210,0.3);
            }
            .btn-outline-secondary {
                border: 2px solid #e0e0e0;
                background: transparent;
                color: #666;
            }
            .btn-outline-secondary:hover {
                border-color: #1976d2;
                color: #1976d2;
                background: rgba(25,118,210,0.05);
            }
            @keyframes cardFloat {
                0% { opacity: 0; transform: translateY(20px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            .alert {
                border-radius: 12px;
                border: none;
                padding: 1rem 1.2rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1.5rem;
            }
            .alert-danger {
                background: rgba(220,53,69,0.1);
                color: #dc3545;
            }
            .alert-success {
                background: rgba(40,167,69,0.1);
                color: #28a745;
            }
            .alert-danger::before {
                content: "⚠️";
            }
            .alert-success::before {
                content: "✅";
            }
            h4 {
                background: linear-gradient(135deg, #1976d2, #2196f3);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                font-weight: 700;
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }
            .form-label {
                font-weight: 500;
                color: #37474f;
                margin-bottom: 0.5rem;
            }
            .form-text {
                color: #666;
                font-size: 0.85rem;
                margin-top: 0.5rem;
            }
            .input-group {
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                border-radius: 12px;
                transition: all 0.3s ease;
            }
            .input-group:focus-within {
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            /* Thêm hiệu ứng hover cho các input icon */
            .input-group:hover .input-group-text {
                color: #2196f3;
                background: rgba(25,118,210,0.1);
            }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="register-card p-4">
                    <a href="index.php" class="site-logo">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="logo" width="40" height="40">
                        <div>
                            <div style="font-size:1rem">Đại học X</div>
                            <div style="font-size:0.85rem;color:#666">Cổng thông tin Tuyển sinh</div>
                        </div>
                    </a>

                    <h4 class="text-center mb-4">Đăng ký tài khoản</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Họ và tên</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="name" name="name" required
                                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required
                                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                <input type="tel" class="form-control" id="phone" name="phone"
                                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required
                                    minlength="6">
                            </div>
                            <div class="form-text">Mật khẩu phải có ít nhất 6 ký tự</div>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Xác nhận mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                    required minlength="6">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Đăng ký</button>
                            <a href="login.php" class="btn btn-outline-secondary">Đã có tài khoản? Đăng nhập</a>
                        </div>
                    
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-sm btn-light">← Về trang chủ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
