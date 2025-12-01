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
        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $quota = intval($_POST['quota'] ?? 0);
        $tuition_fee = floatval($_POST['tuition_fee'] ?? 0);
        $min_score = floatval($_POST['min_score'] ?? 0);
        
        if (empty($code) || empty($name)) {
            $error = 'Mã ngành và tên ngành là bắt buộc';
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO majors (code, name, description, quota, tuition_fee, min_score, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
                $stmt->execute([$code, $name, $description, $quota, $tuition_fee, $min_score]);
                $success = 'Thêm ngành học thành công!';
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error = 'Mã ngành đã tồn tại';
                } else {
                    $error = 'Có lỗi xảy ra: ' . $e->getMessage();
                }
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $quota = intval($_POST['quota'] ?? 0);
        $tuition_fee = floatval($_POST['tuition_fee'] ?? 0);
        $min_score = floatval($_POST['min_score'] ?? 0);
        $status = $_POST['status'] ?? 'active';
        
        if (empty($code) || empty($name)) {
            $error = 'Mã ngành và tên ngành là bắt buộc';
        } else {
            try {
                $stmt = $conn->prepare("UPDATE majors SET code = ?, name = ?, description = ?, quota = ?, tuition_fee = ?, min_score = ?, status = ? WHERE id = ?");
                $stmt->execute([$code, $name, $description, $quota, $tuition_fee, $min_score, $status, $id]);
                $success = 'Cập nhật ngành học thành công!';
            } catch (PDOException $e) {
                $error = 'Có lỗi xảy ra: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        
        try {
            // Check if major has applications
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM applications WHERE major_id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                $error = 'Không thể xóa ngành này vì đã có ' . $result['count'] . ' hồ sơ đăng ký';
            } else {
                $stmt = $conn->prepare("DELETE FROM majors WHERE id = ?");
                $stmt->execute([$id]);
                $success = 'Xóa ngành học thành công!';
            }
        } catch (PDOException $e) {
            $error = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}

// Get all majors
$stmt = $conn->query("SELECT m.*, 
    (SELECT COUNT(*) FROM applications WHERE major_id = m.id) as total_applications,
    (SELECT COUNT(*) FROM applications WHERE major_id = m.id AND status = 'approved') as approved_count
    FROM majors m ORDER BY m.code");
$majors = $stmt->fetchAll();

// Get statistics
$stmt = $conn->query("SELECT 
    COUNT(*) as total_majors,
    SUM(quota) as total_quota,
    (SELECT COUNT(*) FROM applications) as total_applications,
    (SELECT COUNT(*) FROM applications WHERE status = 'approved') as total_approved
    FROM majors WHERE status = 'active'");
$stats = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý ngành học - Admin</title>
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
        .major-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .major-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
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
                <h2><i class="bi bi-journal-text"></i> Quản lý Ngành học & Chỉ tiêu</h2>
                <p class="text-muted">Quản lý thông tin các ngành học và chỉ tiêu tuyển sinh</p>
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
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= $stats['total_majors'] ?? 0 ?></h3>
                        <p class="mb-0"><i class="bi bi-journal-text"></i> Tổng số ngành</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['total_quota'] ?? 0) ?></h3>
                        <p class="mb-0"><i class="bi bi-people-fill"></i> Tổng chỉ tiêu</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['total_applications'] ?? 0) ?></h3>
                        <p class="mb-0"><i class="bi bi-file-earmark-text-fill"></i> Tổng hồ sơ</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['total_approved'] ?? 0) ?></h3>
                        <p class="mb-0"><i class="bi bi-check-circle-fill"></i> Đã duyệt</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row mb-3">
            <div class="col-12">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMajorModal">
                    <i class="bi bi-plus-circle"></i> Thêm ngành học mới
                </button>
            </div>
        </div>

        <!-- Majors List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Danh sách ngành học</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mã ngành</th>
                                        <th>Tên ngành</th>
                                        <th>Chỉ tiêu</th>
                                        <th>Học phí</th>
                                        <th>Điểm chuẩn</th>
                                        <th>Hồ sơ</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($majors as $major): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($major['code']) ?></strong></td>
                                        <td><?= htmlspecialchars($major['name']) ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= number_format($major['quota']) ?></span>
                                        </td>
                                        <td><?= number_format($major['tuition_fee']) ?> VNĐ</td>
                                        <td><?= number_format($major['min_score'], 2) ?></td>
                                        <td>
                                            <?= $major['total_applications'] ?> 
                                            <small class="text-success">(<?= $major['approved_count'] ?> duyệt)</small>
                                        </td>
                                        <td>
                                            <?php if ($major['status'] === 'active'): ?>
                                                <span class="badge bg-success">Đang tuyển</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Tạm dừng</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" onclick="editMajor(<?= htmlspecialchars(json_encode($major)) ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteMajor(<?= $major['id'] ?>, '<?= htmlspecialchars($major['name']) ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Major Modal -->
    <div class="modal fade" id="addMajorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Thêm ngành học mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mã ngành <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="code" required placeholder="VD: CNTT">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tên ngành <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required placeholder="VD: Công nghệ thông tin">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Chỉ tiêu</label>
                                <input type="number" class="form-control" name="quota" value="0" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Học phí (VNĐ)</label>
                                <input type="number" class="form-control" name="tuition_fee" value="0" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Điểm chuẩn dự kiến</label>
                                <input type="number" class="form-control" name="min_score" value="0" min="0" max="30" step="0.1">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Thêm ngành học
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Major Modal -->
    <div class="modal fade" id="editMajorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Chỉnh sửa ngành học</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mã ngành <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="code" id="edit_code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tên ngành <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="edit_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Chỉ tiêu</label>
                                <input type="number" class="form-control" name="quota" id="edit_quota" min="0">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Học phí (VNĐ)</label>
                                <input type="number" class="form-control" name="tuition_fee" id="edit_tuition_fee" min="0">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Điểm chuẩn</label>
                                <input type="number" class="form-control" name="min_score" id="edit_min_score" min="0" max="30" step="0.1">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-select" name="status" id="edit_status">
                                    <option value="active">Đang tuyển</option>
                                    <option value="inactive">Tạm dừng</option>
                                </select>
                            </div>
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
        function editMajor(major) {
            document.getElementById('edit_id').value = major.id;
            document.getElementById('edit_code').value = major.code;
            document.getElementById('edit_name').value = major.name;
            document.getElementById('edit_description').value = major.description || '';
            document.getElementById('edit_quota').value = major.quota || 0;
            document.getElementById('edit_tuition_fee').value = major.tuition_fee || 0;
            document.getElementById('edit_min_score').value = major.min_score || 0;
            document.getElementById('edit_status').value = major.status || 'active';
            
            new bootstrap.Modal(document.getElementById('editMajorModal')).show();
        }
        
        function deleteMajor(id, name) {
            if (confirm('Bạn có chắc chắn muốn xóa ngành "' + name + '"?\n\nLưu ý: Không thể xóa nếu đã có hồ sơ đăng ký.')) {
                document.getElementById('delete_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
