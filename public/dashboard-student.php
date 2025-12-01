<?php
// Dashboard for students - safe UTF-8 output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

// Access control: only students
if (!isset($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'student' && ($_SESSION['user_type'] ?? '') !== 'applicant')) {
    header('Location: login.php');
    exit;
}


$db = new Database();
$pdo = $db->getPDO();
$uid = (int) $_SESSION['user_id'];

// Fetch user
$stmt = $pdo->prepare('SELECT id, full_name, email, student_id FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$uid]);
$user = $stmt->fetch();

// Latest application for this student
$appStmt = $pdo->prepare('SELECT a.*, d.file_path FROM applications a LEFT JOIN documents d ON d.application_id = a.id WHERE a.student_id = ? ORDER BY a.created_at DESC LIMIT 1');
$appStmt->execute([$uid]);
$latest = $appStmt->fetch();

// Notifications count
$noteStmt = $pdo->prepare('SELECT COUNT(*) as c FROM notifications WHERE user_id = ? AND is_read = 0');
$noteStmt->execute([$uid]);
$unread = (int) ($noteStmt->fetch()['c'] ?? 0);

// Determine status badge with detailed tracking
$applicationStatus = 'Chưa tạo hồ sơ';
$statusBadgeClass = 'bg-secondary';
$statusIcon = 'bi-file-earmark';
$statusDescription = 'Bạn chưa có hồ sơ nào trong hệ thống';
$cta = ['text'=>'Tạo hồ sơ mới','url'=>'application-form.php','class'=>'btn-primary'];

if ($latest) {
    switch ($latest['status'] ?? '') {
        case 'draft':
        case 'incomplete':
            $applicationStatus = 'Lưu tạm';
            $statusBadgeClass = 'bg-secondary';
            $statusIcon = 'bi-file-earmark-text';
            $statusDescription = 'Hồ sơ đang được lưu tạm, chưa nộp chính thức';
            $cta = ['text'=>'Tiếp tục chỉnh sửa','url'=>'application-form.php?id=' . ($latest['id'] ?? ''),'class'=>'btn-primary'];
            break;
        
        case 'submitted':
        case 'pending':
            $applicationStatus = 'Đã nộp';
            $statusBadgeClass = 'bg-info';
            $statusIcon = 'bi-file-earmark-check';
            $statusDescription = 'Hồ sơ đã được nộp thành công, đang chờ xử lý';
            $cta = ['text'=>'Xem hồ sơ','url'=>'application-status.php?id=' . $latest['id'],'class'=>'btn-info'];
            break;
        
        case 'reviewing':
        case 'under_review':
            $applicationStatus = 'Đang xét duyệt';
            $statusBadgeClass = 'bg-warning';
            $statusIcon = 'bi-hourglass-split';
            $statusDescription = 'Hồ sơ đang được cán bộ xem xét và đánh giá';
            $cta = ['text'=>'Xem chi tiết','url'=>'application-status.php?id=' . $latest['id'],'class'=>'btn-warning'];
            break;
        
        case 'need_supplement':
        case 'require_update':
            $applicationStatus = 'Yêu cầu bổ sung';
            $statusBadgeClass = 'bg-orange';
            $statusIcon = 'bi-exclamation-triangle';
            $statusDescription = 'Hồ sơ cần bổ sung thêm tài liệu hoặc thông tin';
            $cta = ['text'=>'Bổ sung hồ sơ','url'=>'application-form.php?id=' . ($latest['id'] ?? ''),'class'=>'btn-warning'];
            break;
        
        case 'approved':
        case 'passed':
        case 'accepted':
            $applicationStatus = 'Đậu';
            $statusBadgeClass = 'bg-success';
            $statusIcon = 'bi-check-circle-fill';
            $statusDescription = 'Chúc mừng! Hồ sơ của bạn đã được duyệt thành công';
            $cta = ['text'=>'Xem kết quả','url'=>'student-results.php?id=' . $latest['id'],'class'=>'btn-success'];
            break;
        
        case 'rejected':
        case 'failed':
            $applicationStatus = 'Rớt';
            $statusBadgeClass = 'bg-danger';
            $statusIcon = 'bi-x-circle-fill';
            $statusDescription = 'Rất tiếc, hồ sơ của bạn chưa đạt yêu cầu';
            $cta = ['text'=>'Xem lý do','url'=>'application-status.php?id=' . $latest['id'],'class'=>'btn-danger'];
            break;
        
        default:
            $applicationStatus = 'Chưa rõ';
            $statusBadgeClass = 'bg-secondary';
            $statusIcon = 'bi-question-circle';
            $statusDescription = 'Trạng thái hồ sơ chưa được xác định';
            $cta = ['text'=>'Xem hồ sơ','url'=>'application-status.php?id=' . ($latest['id'] ?? ''),'class'=>'btn-secondary'];
            break;
    }
}

// Checklist
$check = [
    ['done'=>true,'text'=>'Tạo tài khoản'],
    ['done'=>!empty($latest),'text'=>'Điền hồ sơ'],
    ['done'=>!empty($latest['file_path'] ?? ''),'text'=>'Tải tài liệu'],
    ['done'=>($latest['status'] ?? '') === 'submitted','text'=>'Nộp hồ sơ']
];

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Thí sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Roboto, 'Noto Sans', sans-serif; }
        .navbar-custom { background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); }
        .status-card { border-left: 5px solid; transition: transform 0.2s; }
        .status-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .progress-item { padding: 0.75rem 0; display: flex; align-items: center; }
        .progress-item i { margin-right: 0.5rem; min-width: 20px; }
        .card { box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .card:hover { box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
        .badge-custom { padding: 0.5rem 1rem; font-size: 0.95rem; }
        .btn-action { border-radius: 0.375rem; }
    </style>
</head>
<body>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="dashboard-student.php">
            <i class="bi bi-mortarboard me-2"></i>Hệ Thống Tuyển Sinh
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard-student.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="profile.php">Hồ sơ</a></li>
                <li class="nav-item"><a class="nav-link" href="notifications.php">Thông báo <span class="badge bg-danger ms-2"><?php echo $unread; ?></span></a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Đăng xuất</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h2 class="mb-1">Chào, <?php echo htmlspecialchars($user['full_name'] ?? 'Thí sinh'); ?></h2>
            <p class="text-muted mb-0">
                <i class="bi bi-person-badge me-1"></i>
                Mã thí sinh: <strong><?php echo htmlspecialchars($user['student_id'] ?? 'TS' . date('Y') . '-' . str_pad($uid,5,'0',STR_PAD_LEFT)); ?></strong>
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-inline-flex align-items-center gap-2">
                <i class="<?php echo $statusIcon; ?> fs-3"></i>
                <span class="badge <?php echo $statusBadgeClass; ?> badge-custom"><?php echo $applicationStatus; ?></span>
            </div>
        </div>
    </div>

    <!-- Status Card with Border Color -->
    <div class="card status-card mb-4" style="border-left-color: <?php 
        echo match($statusBadgeClass) {
            'bg-success' => '#198754',
            'bg-info' => '#0dcaf0',
            'bg-warning' => '#ffc107',
            'bg-danger' => '#dc3545',
            'bg-secondary' => '#6c757d',
            default => '#6c757d'
        };
    ?>">
        <div class="card-body">
            <h5 class="card-title mb-3">
                <i class="<?php echo $statusIcon; ?> me-2"></i><?php echo $applicationStatus; ?>
            </h5>
            <p class="text-muted mb-0"><?php echo $statusDescription; ?></p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4">
        <!-- Column 1: Progress Checklist -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-list-check me-2"></i>Tiến độ hoàn thành
                    </h5>
                    <?php 
                    $totalSteps = count($check);
                    $completedSteps = count(array_filter($check, fn($s) => $s['done']));
                    $progressPercent = $totalSteps > 0 ? round(($completedSteps / $totalSteps) * 100) : 0;
                    ?>
                    
                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small">Hoàn thành</span>
                            <span class="small fw-bold"><?php echo $progressPercent; ?>%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: <?php echo $progressPercent; ?>%"></div>
                        </div>
                    </div>

                    <!-- Checklist Items -->
                    <?php foreach ($check as $item): ?>
                        <div class="progress-item">
                            <i class="bi <?php echo $item['done'] ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted'; ?>"></i>
                            <span class="<?php echo $item['done'] ? 'text-success' : 'text-muted'; ?>">
                                <?php echo htmlspecialchars($item['text']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>

                    <hr class="my-3">
                    <a href="<?php echo $cta['url']; ?>" class="btn <?php echo $cta['class']; ?> w-100 btn-action">
                        <i class="bi bi-arrow-right-circle me-2"></i><?php echo $cta['text']; ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- Column 2: Application Details & Notifications -->
        <div class="col-md-4">
            <!-- Application Details Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-file-earmark-text me-2"></i>Chi tiết hồ sơ
                    </h5>
                    
                    <?php if ($latest): ?>
                        <div class="mb-3">
                            <div class="d-flex align-items-start mb-3">
                                <i class="bi bi-hash text-primary me-2 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Mã hồ sơ</small>
                                    <strong><?php echo htmlspecialchars($latest['application_code'] ?? 'HS-' . $latest['id']); ?></strong>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-3">
                                <i class="bi bi-calendar-check text-info me-2 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Ngày nộp</small>
                                    <strong><?php echo $latest['submitted_at'] ? date('d/m/Y H:i', strtotime($latest['submitted_at'])) : 'Chưa nộp'; ?></strong>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-3">
                                <i class="bi bi-mortarboard text-success me-2 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Ngành đăng ký</small>
                                    <strong><?php echo htmlspecialchars($latest['major'] ?? 'Chưa chọn'); ?></strong>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">
                                <i class="bi bi-file-earmark-arrow-up text-warning me-2 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Tài liệu</small>
                                    <?php if (!empty($latest['file_path'])): ?>
                                        <a href="download.php?file=<?php echo rawurlencode($latest['file_path']); ?>" target="_blank" class="text-decoration-none">
                                            <i class="bi bi-download me-1"></i>Tải xuống
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Chưa có tài liệu</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <a href="application-status.php?id=<?php echo $latest['id']; ?>" class="btn btn-primary btn-sm btn-action">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                            <?php if (in_array($latest['status'] ?? '', ['draft', 'incomplete', 'need_supplement', 'require_update'])): ?>
                                <a href="application-form.php?id=<?php echo $latest['id']; ?>" class="btn btn-warning btn-sm btn-action">
                                    <i class="bi bi-pencil-square me-1"></i>Chỉnh sửa
                                </a>
                            <?php endif; ?>
                            <a href="download.php?type=application&id=<?php echo $latest['id']; ?>" class="btn btn-outline-secondary btn-sm btn-action">
                                <i class="bi bi-printer me-1"></i>In hồ sơ
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-3">Bạn chưa có hồ sơ nào</p>
                            <a href="application-form.php" class="btn btn-primary btn-action">
                                <i class="bi bi-plus-circle me-1"></i>Tạo hồ sơ mới
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Notifications Card -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-bell me-2"></i>Thông báo
                        </h5>
                        <span class="badge <?php echo $unread > 0 ? 'bg-danger' : 'bg-secondary'; ?> rounded-pill">
                            <?php echo $unread; ?>
                        </span>
                    </div>
                    
                    <?php if ($unread > 0): ?>
                        <div class="alert alert-info mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Bạn có <strong><?php echo $unread; ?></strong> thông báo chưa đọc
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-3">Bạn không có thông báo mới</p>
                    <?php endif; ?>

                    <div class="d-grid">
                        <a href="notifications.php" class="btn btn-outline-primary btn-action">
                            <i class="bi bi-envelope-open me-1"></i>Xem tất cả thông báo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Quick Actions -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-lightning-charge me-2"></i>Thao tác nhanh
                    </h5>
                    <div class="d-grid gap-2">
                        <a href="application-form.php" class="btn btn-outline-primary btn-action">
                            <i class="bi bi-file-earmark-plus me-1"></i>Hồ sơ của tôi
                        </a>
                        <a href="payments.php" class="btn btn-outline-success btn-action">
                            <i class="bi bi-credit-card me-1"></i>Thanh toán
                        </a>
                        <a href="exam-schedule.php" class="btn btn-outline-info btn-action">
                            <i class="bi bi-calendar-event me-1"></i>Lịch thi
                        </a>
                        <a href="profile.php" class="btn btn-outline-secondary btn-action">
                            <i class="bi bi-person-circle me-1"></i>Hồ sơ cá nhân
                        </a>
                        <a href="student-support.php" class="btn btn-outline-warning btn-action">
                            <i class="bi bi-question-circle me-1"></i>Hỗ trợ
                        </a>
                    </div>
                </div>
            </div>

            <!-- Payment Status Card -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-cash-coin me-2"></i>Thanh toán
                    </h5>
                    <?php if ($latest): ?>
                        <?php if (($latest['status'] ?? '') === 'submitted' || ($latest['status'] ?? '') === 'reviewing'): ?>
                            <p class="text-muted mb-3">Hồ sơ của bạn đã nộp, vui lòng hoàn thành thanh toán</p>
                            <a href="payments.php" class="btn btn-success w-100 btn-action">
                                <i class="bi bi-credit-card me-1"></i>Thanh toán ngay
                            </a>
                        <?php else: ?>
                            <p class="text-muted mb-3">Vui lòng nộp hồ sơ trước khi thanh toán</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted mb-3">Tạo hồ sơ để bắt đầu quy trình tuyển sinh</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Reason Alert (if applicable) -->
    <?php if ($latest && isset($latest['rejection_reason']) && !empty($latest['rejection_reason'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
            <h5 class="alert-heading">
                <i class="bi bi-exclamation-triangle me-2"></i>Lý do từ chối
            </h5>
            <p class="mb-0"><?php echo htmlspecialchars($latest['rejection_reason']); ?></p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="bg-light border-top mt-5 py-4">
    <div class="container-fluid px-4">
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
ob_end_flush();
?>