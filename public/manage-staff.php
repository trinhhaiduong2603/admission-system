<?php
session_start();
require_once('../config/database.php');

// Check admin permission
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getPDO();

$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $department = trim($_POST['department'] ?? '');
        
        if (empty($full_name) || empty($email) || empty($password)) {
            $error = 'Họ tên, email và mật khẩu là bắt buộc';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email không hợp lệ';
        } elseif (strlen($password) < 6) {
            $error = 'Mật khẩu phải có ít nhất 6 ký tự';
        } else {
            try {
                // Check if email exists
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Email đã tồn tại trong hệ thống';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert into users table
                    $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, user_type) VALUES (?, ?, ?, ?, 'staff')");
                    $stmt->execute([$full_name, $email, $phone, $hashed_password]);
                    
                    $user_id = $conn->lastInsertId();
                    
                    // Insert into staff table
                    $stmt = $conn->prepare("INSERT INTO staff (user_id, department) VALUES (?, ?)");
                    $stmt->execute([$user_id, $department]);
                    
                    $success = 'Thêm nhân viên thành công!';
                }
            } catch (PDOException $e) {
                $error = 'Có lỗi xảy ra: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $status = $_POST['status'] ?? 'active';
        $password = $_POST['password'] ?? '';
        
        if (empty($full_name) || empty($email)) {
            $error = 'Họ tên và email là bắt buộc';
        } else {
            try {
                // Update users table
                if (!empty($password)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
                    $stmt->execute([$full_name, $email, $phone, $hashed_password, $id]);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
                    $stmt->execute([$full_name, $email, $phone, $id]);
                }
                
                // Update staff table
                $stmt = $conn->prepare("UPDATE staff SET department = ? WHERE user_id = ?");
                $stmt->execute([$department, $id]);
                
                $success = 'Cập nhật nhân viên thành công!';
            } catch (PDOException $e) {
                $error = 'Có lỗi xảy ra: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        
        try {
            // Check if staff has applications assigned
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM applications WHERE reviewed_by = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                $error = 'Không thể xóa nhân viên này vì đã có ' . $result['count'] . ' hồ sơ được phân công';
            } else {
                // Delete staff record first (foreign key)
                $stmt = $conn->prepare("DELETE FROM staff WHERE user_id = ?");
                $stmt->execute([$id]);
                
                // Delete user record
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);
                
                $success = 'Xóa nhân viên thành công!';
            }
        } catch (PDOException $e) {
            $error = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}

// Get all staff with statistics
$stmt = $conn->query("
    SELECT 
        u.id, u.full_name, u.email, u.phone, u.created_at,
        s.department,
        (SELECT COUNT(*) FROM applications WHERE reviewer_id = u.id) as total_reviewed,
        (SELECT COUNT(*) FROM applications WHERE reviewer_id = u.id AND status IN ('approved', 'passed')) as total_approved
    FROM users u
    LEFT JOIN staff s ON u.id = s.user_id
    WHERE u.user_type = 'staff'
    ORDER BY u.created_at DESC
");
$staff_list = $stmt->fetchAll();

// Get statistics
$stmt = $conn->query("
    SELECT 
        COUNT(*) as total_staff,
        (SELECT COUNT(*) FROM applications WHERE reviewer_id IS NOT NULL) as total_applications_reviewed,
        (SELECT COUNT(*) FROM applications WHERE status IN ('approved', 'passed')) as total_approved
    FROM users 
    WHERE user_type = 'staff'
");
$stats = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Nhân viên - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard-admin.php">
                <i class="bi bi-mortarboard-fill"></i> Hệ thống Tuyển sinh
            </a>
            <div class="d-flex">
                <a href="dashboard-admin.php" class="btn btn-light me-2">
                    <i class="bi bi-house-fill"></i> Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="bi bi-people-fill"></i> Quản lý Nhân viên</h2>
                <p class="text-muted">Quản lý tài khoản và phân quyền nhân viên</p>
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
            <div class="col-md-4">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= $stats['total_staff'] ?? 0 ?></h3>
                        <p class="mb-0"><i class="bi bi-people-fill"></i> Tổng nhân viên</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['total_applications_reviewed'] ?? 0) ?></h3>
                        <p class="mb-0"><i class="bi bi-file-earmark-check-fill"></i> Hồ sơ đã xét duyệt</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['total_approved'] ?? 0) ?></h3>
                        <p class="mb-0"><i class="bi bi-check-circle-fill"></i> Đã phê duyệt</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row mb-3">
            <div class="col-12">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="bi bi-plus-circle"></i> Thêm nhân viên mới
                </button>
            </div>
        </div>

        <!-- Staff List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Danh sách nhân viên</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Họ tên</th>
                                        <th>Email</th>
                                        <th>Điện thoại</th>
                                        <th>Phòng ban</th>
                                        <th>Đã xét</th>
                                        <th>Đã duyệt</th>
                                        <th>Ngày tạo</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($staff_list)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Chưa có nhân viên nào</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($staff_list as $staff): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($staff['full_name']) ?></strong></td>
                                            <td><?= htmlspecialchars($staff['email']) ?></td>
                                            <td><?= htmlspecialchars($staff['phone'] ?? 'N/A') ?></td>
                                            <td>
                                                <?php if ($staff['department']): ?>
                                                    <span class="badge bg-info"><?= htmlspecialchars($staff['department']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">Chưa có</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= number_format($staff['total_reviewed']) ?></td>
                                            <td><?= number_format($staff['total_approved']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($staff['created_at'])) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning" onclick="editStaff(<?= htmlspecialchars(json_encode($staff)) ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="deleteStaff(<?= $staff['id'] ?>, '<?= htmlspecialchars($staff['full_name']) ?>')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Staff Modal -->
    <div class="modal fade" id="addStaffModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus-fill"></i> Thêm nhân viên mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Điện thoại</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required minlength="6">
                            <div class="form-text">Ít nhất 6 ký tự</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phòng ban</label>
                            <select class="form-select" name="department">
                                <option value="">-- Chọn phòng ban --</option>
                                <option value="Tuyển sinh">Tuyển sinh</option>
                                <option value="Đào tạo">Đào tạo</option>
                                <option value="Hành chính">Hành chính</option>
                                <option value="Kế toán">Kế toán</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Thêm nhân viên
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Staff Modal -->
    <div class="modal fade" id="editStaffModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Chỉnh sửa nhân viên</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="full_name" id="edit_full_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="edit_email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Điện thoại</label>
                            <input type="text" class="form-control" name="phone" id="edit_phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control" name="password" minlength="6">
                            <div class="form-text">Để trống nếu không đổi mật khẩu</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phòng ban</label>
                            <select class="form-select" name="department" id="edit_department">
                                <option value="">-- Chọn phòng ban --</option>
                                <option value="Tuyển sinh">Tuyển sinh</option>
                                <option value="Đào tạo">Đào tạo</option>
                                <option value="Hành chính">Hành chính</option>
                                <option value="Kế toán">Kế toán</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <form method="POST" id="deleteForm">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" id="delete_id">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editStaff(staff) {
            document.getElementById('edit_id').value = staff.id;
            document.getElementById('edit_full_name').value = staff.full_name;
            document.getElementById('edit_email').value = staff.email;
            document.getElementById('edit_phone').value = staff.phone || '';
            document.getElementById('edit_department').value = staff.department || '';
            
            new bootstrap.Modal(document.getElementById('editStaffModal')).show();
        }
        
        function deleteStaff(id, name) {
            if (confirm('Bạn có chắc chắn muốn xóa nhân viên "' + name + '"?\n\nLưu ý: Không thể xóa nếu đã có hồ sơ được phân công.')) {
                document.getElementById('delete_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
