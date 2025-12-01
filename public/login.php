<?php
session_start();
require_once('../config/database.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Log login attempt
    error_log("[Login Attempt] Email: $email, Time: " . date('Y-m-d H:i:s'));
    
    if (empty($email) || empty($password)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
        error_log("[Login Failed] Empty credentials");
    } else {
    $db = new Database();
    $conn = $db->getPDO();
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            error_log("[Login Failed] User not found: $email");
            $error = 'Email hoặc mật khẩu không chính xác';
        } else if (!password_verify($password, $user['password'])) {
            error_log("[Login Failed] Wrong password for: $email");
            $error = 'Email hoặc mật khẩu không chính xác';
        } else {
            error_log("[Login Success] User: {$user['email']}, Type: {$user['user_type']}, ID: {$user['id']}");
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            // Hỗ trợ cả key 'user_type' và 'role' vì các file khác dùng khác nhau
            $userType = $user['user_type'] ?? $user['role'] ?? 'student';
            $_SESSION['user_type'] = $userType;
            $_SESSION['role'] = $userType;
            $_SESSION['email'] = $user['email'] ?? null;
            $_SESSION['logged_in'] = true; // Thêm trạng thái đăng nhập
            
            // Chuyển hướng dựa vào role và thiết lập quyền truy cập
            switch($userType) {
                case 'admin':
                    $_SESSION['permissions'] = [
                        'manage_users' => true,      // Quản lý tài khoản người dùng
                        'view_all_apps' => true,     // Xem tất cả hồ sơ
                        'manage_staff' => true,      // Quản lý nhân viên
                        'system_settings' => true,   // Cài đặt hệ thống
                        'view_reports' => true,      // Xem báo cáo thống kê
                        'manage_templates' => true   // Quản lý mẫu thông báo
                    ];
                    header('Location: dashboard-admin.php');
                    break;
                case 'staff':
                    $_SESSION['permissions'] = [
                        'view_assigned_apps' => true,    // Chỉ xem hồ sơ được phân công
                        'process_applications' => true,  // Xử lý hồ sơ
                        'add_notes' => true,            // Thêm ghi chú nội bộ
                        'send_notifications' => true,    // Gửi thông báo cho sinh viên
                        'view_own_stats' => true        // Xem thống kê cá nhân
                    ];
                    header('Location: dashboard-staff.php');
                    break;
                default:
                    $_SESSION['permissions'] = [
                        'view_own_app' => true,     // Chỉ xem hồ sơ của bản thân
                        'submit_app' => true        // Nộp hồ sơ
                    ];
                    header('Location: dashboard-student.php');
                    break;
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Hệ thống tuyển sinh</title>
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
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.3);
            animation: cardFloat 0.8s ease-out forwards;
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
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
        .login-card:hover::before {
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
            background: rgba(220,53,69,0.1);
            color: #dc3545;
            padding: 1rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert::before {
            content: "⚠️";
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
        .input-group {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .input-group:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card p-4">
                    <a href="index.php" class="site-logo">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="logo" width="40" height="40">
                        <div>
                            <div style="font-size:1rem">Đại học X</div>
                            <div style="font-size:0.85rem;color:#666">Cổng thông tin Tuyển sinh</div>
                        </div>
                    </a>

                    <h4 class="text-center mb-4">Đăng nhập</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required
                                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Đăng nhập</button>
                            <a href="register.php" class="btn btn-outline-secondary">Đăng ký tài khoản mới</a>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="forgot-password.php" class="text-decoration-none text-muted small">Quên mật khẩu?</a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="index.php" class="btn btn-sm btn-light">← Về trang chủ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
