<?php
session_start();
require_once '../config/database.php';

// Chỉ admin mới có thể quản lý người dùng
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$pdo = $db->getPDO();

// Xử lý xóa người dùng
if (isset($_GET['delete']) && isset($_GET['confirm'])) {
    $userId = (int)$_GET['delete'];
    if ($userId !== $_SESSION['user_id']) { // Không được xóa chính mình
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        header('Location: manage-users.php?message=deleted');
        exit;
    }
}

// Xử lý thay đổi trạng thái người dùng
if (isset($_GET['toggle']) && isset($_GET['confirm'])) {
    $userId = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if ($user) {
        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        $updateStmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $updateStmt->execute([$newStatus, $userId]);
        header('Location: manage-users.php?message=updated');
        exit;
    }
}

// Lấy danh sách người dùng
$filterType = $_GET['type'] ?? 'all';
$searchQuery = $_GET['search'] ?? '';

$query = "SELECT id, full_name, email, user_type, phone, status, created_at FROM users WHERE 1=1";
$params = [];

if ($filterType !== 'all') {
    $query .= " AND user_type = ?";
    $params[] = $filterType;
}

if (!empty($searchQuery)) {
    $query .= " AND (full_name LIKE ? OR email LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Tài Khoản - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .user-table { background: white; border-radius: 10px; overflow: hidden; }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .status-active { color: #198754; }
        .status-inactive { color: #dc3545; }
        .badge-admin { background-color: #667eea; }
        .badge-staff { background-color: #17a2b8; }
        .badge-student { background-color: #28a745; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-lg">
            <a class="navbar-brand" href="dashboard-admin.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container-lg py-4">
        <!-- Thông báo -->
        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= $_GET['message'] === 'deleted' ? 'Đã xóa người dùng' : 'Cập nhật thành công' ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-people me-2"></i>Quản Lý Tài Khoản
            </h2>
            <a href="create-staff.php" class="btn btn-primary">
                <i class="bi bi-person-plus me-2"></i>Tạo Nhân Viên
            </a>
        </div>

        <!-- Filter và Search -->
        <div class="row mb-4">
            <div class="col-md-4">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm theo tên hoặc email..." 
                           value="<?= htmlspecialchars($searchQuery) ?>">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-md-4">
                <form method="GET">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="all" <?= $filterType === 'all' ? 'selected' : '' ?>>Tất cả loại</option>
                        <option value="admin" <?= $filterType === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="staff" <?= $filterType === 'staff' ? 'selected' : '' ?>>Nhân viên</option>
                        <option value="student" <?= $filterType === 'student' ? 'selected' : '' ?>>Thí sinh</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Bảng người dùng -->
        <div class="user-table">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Thông Tin</th>
                        <th>Loại Tài Khoản</th>
                        <th>Phòng Ban</th>
                        <th>Trạng Thái</th>
                        <th>Ngày Tạo</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Không tìm thấy người dùng nào</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar">
                                            <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($user['full_name']) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $user['user_type'] ?>">
                                        <?php 
                                        $typeMap = ['admin' => 'Quản Trị', 'staff' => 'Nhân Viên', 'student' => 'Thí Sinh'];
                                        echo $typeMap[$user['user_type']] ?? $user['user_type'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <?= !empty($user['department']) ? htmlspecialchars($user['department']) : '-' ?>
                                </td>
                                <td>
                                    <span class="status-<?= $user['status'] ?>">
                                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        <?= $user['status'] === 'active' ? 'Hoạt động' : 'Tạm khóa' ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="edit-user.php?id=<?= $user['id'] ?>" class="btn btn-outline-primary" title="Chỉnh sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                            <a href="?toggle=<?= $user['id'] ?>&confirm=1" 
                                               class="btn btn-outline-warning" 
                                               title="<?= $user['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?>"
                                               onclick="return confirm('<?= $user['status'] === 'active' ? 'Khóa tài khoản này?' : 'Mở khóa tài khoản này?' ?>')">
                                                <i class="bi bi-lock"></i>
                                            </a>
                                            <a href="?delete=<?= $user['id'] ?>&confirm=1" 
                                               class="btn btn-outline-danger" 
                                               title="Xóa"
                                               onclick="return confirm('Chắc chắn xóa người dùng này? Hành động này không thể hoàn tác!')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="dashboard-admin.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Quay lại Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
