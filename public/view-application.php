<?php
session_start();
require_once('../config/database.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'student') {
    header('Location: login.php');
    exit;
}

$error = '';
$application = null;
$documents = [];

// Lấy ID hồ sơ từ URL
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $db = new Database();
        $pdo = $db->getPDO();

        // Kiểm tra xem hồ sơ có thuộc về sinh viên hiện tại không
        $stmt = $pdo->prepare("
            SELECT a.*, 
                   d.id as doc_id,
                   d.document_type, 
                   d.file_path,
                   d.file_name
            FROM applications a
            LEFT JOIN documents d ON a.id = d.application_id
            WHERE a.id = ? AND a.student_id = ?
        ");
        
        $stmt->execute([$id, $_SESSION['user_id']]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($result) {
            // Lấy thông tin cơ bản của hồ sơ
            $application = array_merge($result[0], [
                'documents' => []
            ]);
            
            // Gom nhóm các documents
            foreach ($result as $row) {
                if ($row['document_type']) {
                    $application['documents'][] = [
                        'type' => $row['document_type'],
                        'file_path' => $row['file_path'],
                        'file_name' => $row['file_name']
                    ];
                }
            }
        } else {
            $error = 'Không tìm thấy hồ sơ hoặc bạn không có quyền xem hồ sơ này.';
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
        $error = 'Đã có lỗi xảy ra khi tải thông tin hồ sơ.';
    }
} else {
    $error = 'Không tìm thấy ID hồ sơ.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết Hồ Sơ - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="dashboard-student.php">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($application): ?>
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Chi tiết hồ sơ #<?= htmlspecialchars($application['id']) ?>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Thông tin cơ bản</h5>
                            <table class="table">
                                <tr>
                                    <th>Ngành đăng ký:</th>
                                    <td><?= htmlspecialchars($application['major']) ?></td>
                                </tr>
                                <tr>
                                    <th>Phương thức TS:</th>
                                    <td><?= htmlspecialchars($application['admission_method']) ?></td>
                                </tr>
                                <tr>
                                    <th>Ngày sinh:</th>
                                    <td><?= htmlspecialchars($application['birth_date']) ?></td>
                                </tr>
                                <tr>
                                    <th>Giới tính:</th>
                                    <td><?= htmlspecialchars($application['gender']) ?></td>
                                </tr>
                                <tr>
                                    <th>Địa chỉ:</th>
                                    <td><?= htmlspecialchars($application['address']) ?></td>
                                </tr>
                                <tr>
                                    <th>Trường THPT:</th>
                                    <td><?= htmlspecialchars($application['high_school']) ?></td>
                                </tr>
                                <tr>
                                    <th>Năm tốt nghiệp:</th>
                                    <td><?= htmlspecialchars($application['graduation_year']) ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Điểm số</h5>
                            <table class="table">
                                <tr>
                                    <th>Toán:</th>
                                    <td><?= number_format($application['math_score'], 2) ?></td>
                                </tr>
                                <tr>
                                    <th>Lý:</th>
                                    <td><?= number_format($application['physics_score'], 2) ?></td>
                                </tr>
                                <tr>
                                    <th>Hóa:</th>
                                    <td><?= number_format($application['chemistry_score'], 2) ?></td>
                                </tr>
                                <tr>
                                    <th>Văn:</th>
                                    <td><?= number_format($application['literature_score'], 2) ?></td>
                                </tr>
                                <tr>
                                    <th>Tiếng Anh:</th>
                                    <td><?= number_format($application['english_score'], 2) ?></td>
                                </tr>
                            </table>

                            <h5 class="mt-4">Tài liệu đã nộp</h5>
                            <div class="list-group">
                                <?php foreach ($application['documents'] as $doc): 
                                    $encodedPath = rtrim(strtr(base64_encode(rawurlencode($doc['file_path'])), '+/', '-_'), '=');
                                ?>
                                    <a href="download.php?file=<?= $encodedPath ?>" 
                                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <div>
                                            <?php
                                            $docTypes = [
                                                'academic_transcript' => ['icon' => 'bi-file-earmark-text', 'name' => 'Học bạ THPT'],
                                                'birth_certificate' => ['icon' => 'bi-file-earmark-pdf', 'name' => 'Giấy khai sinh'],
                                                'photo' => ['icon' => 'bi-person-square', 'name' => 'Ảnh 3x4'],
                                                'health_certificate' => ['icon' => 'bi-file-earmark-medical', 'name' => 'Giấy khám sức khỏe']
                                            ];
                                            $docInfo = $docTypes[$doc['type']] ?? ['icon' => 'bi-file-earmark', 'name' => $doc['type']];
                                            ?>
                                            <i class="bi <?= $docInfo['icon'] ?> me-2"></i>
                                            <?= htmlspecialchars($docInfo['name']) ?>
                                        </div>
                                        <span class="badge bg-success">
                                            <i class="bi bi-download me-1"></i>Tải xuống
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <h5 class="mt-4">Tài liệu đính kèm</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Loại tài liệu</th>
                                    <th>Tệp</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($application['documents'] as $doc): ?>
                                <tr>
                                    <td><?= htmlspecialchars($doc['type']) ?></td>
                                    <td>
                                        <a href="<?= htmlspecialchars($doc['file_path']) ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           target="_blank">
                                            <i class="bi bi-file-earmark"></i> Xem tài liệu
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <a href="dashboard-student.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Quay lại
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-success">
                            <i class="bi bi-printer"></i> In hồ sơ
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>