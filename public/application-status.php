<?php
// Application Status Detail Page - Track application progress
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

// Access control: only students can view their own applications
if (!isset($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'student' && ($_SESSION['user_type'] ?? '') !== 'applicant')) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$pdo = $db->getPDO();
$uid = (int) $_SESSION['user_id'];
$appId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$appId) {
    header('Location: dashboard-student.php');
    exit;
}

// Fetch application details
$stmt = $pdo->prepare('
    SELECT 
        a.*,
        u.full_name as student_name,
        u.email as student_email
    FROM applications a
    LEFT JOIN users u ON a.student_id = u.id
    WHERE a.id = ? AND a.student_id = ?
    LIMIT 1
');
$stmt->execute([$appId, $uid]);
$app = $stmt->fetch();

if (!$app) {
    $_SESSION['error'] = 'Không tìm thấy hồ sơ hoặc bạn không có quyền xem';
    header('Location: dashboard-student.php');
    exit;
}

// Fetch status history if table exists
$history = [];
try {
    $historyStmt = $pdo->prepare('
        SELECT 
            ash.*,
            u.full_name as changed_by_name
        FROM application_status_history ash
        LEFT JOIN users u ON ash.changed_by = u.id
        WHERE ash.application_id = ?
        ORDER BY ash.created_at DESC
    ');
    $historyStmt->execute([$appId]);
    $history = $historyStmt->fetchAll();
} catch (Exception $e) {
    // Table doesn't exist yet, no problem
}

// Fetch documents
$documents = [];
try {
    $docsStmt = $pdo->prepare('
        SELECT 
            d.*,
            dt.type_name,
            dt.is_required
        FROM documents d
        LEFT JOIN document_types dt ON d.document_type_id = dt.id
        WHERE d.application_id = ?
        ORDER BY dt.display_order, d.upload_date DESC
    ');
    $docsStmt->execute([$appId]);
    $documents = $docsStmt->fetchAll();
} catch (Exception $e) {
    // Documents table issue
}

// Status configuration
function getStatusConfig($status) {
    $configs = [
        'draft' => [
            'label' => 'Lưu tạm',
            'badge' => 'secondary',
            'icon' => 'bi-file-earmark-text',
            'description' => 'Hồ sơ đang được lưu tạm, chưa nộp chính thức'
        ],
        'incomplete' => [
            'label' => 'Chưa hoàn thành',
            'badge' => 'secondary',
            'icon' => 'bi-file-earmark-minus',
            'description' => 'Hồ sơ chưa đầy đủ thông tin'
        ],
        'submitted' => [
            'label' => 'Đã nộp',
            'badge' => 'info',
            'icon' => 'bi-file-earmark-check',
            'description' => 'Hồ sơ đã được nộp thành công, đang chờ xử lý'
        ],
        'pending' => [
            'label' => 'Chờ xử lý',
            'badge' => 'info',
            'icon' => 'bi-hourglass',
            'description' => 'Hồ sơ đang trong hàng đợi chờ xét duyệt'
        ],
        'reviewing' => [
            'label' => 'Đang xét duyệt',
            'badge' => 'warning',
            'icon' => 'bi-hourglass-split',
            'description' => 'Hồ sơ đang được cán bộ xem xét và đánh giá'
        ],
        'under_review' => [
            'label' => 'Đang xem xét',
            'badge' => 'warning',
            'icon' => 'bi-search',
            'description' => 'Hồ sơ đang được xem xét kỹ lưỡng'
        ],
        'need_supplement' => [
            'label' => 'Yêu cầu bổ sung',
            'badge' => 'warning',
            'icon' => 'bi-exclamation-triangle',
            'description' => 'Hồ sơ cần bổ sung thêm tài liệu hoặc thông tin'
        ],
        'require_update' => [
            'label' => 'Cần cập nhật',
            'badge' => 'warning',
            'icon' => 'bi-arrow-repeat',
            'description' => 'Hồ sơ cần được cập nhật lại'
        ],
        'approved' => [
            'label' => 'Đã duyệt',
            'badge' => 'success',
            'icon' => 'bi-check-circle-fill',
            'description' => 'Chúc mừng! Hồ sơ đã được duyệt thành công'
        ],
        'passed' => [
            'label' => 'Đậu',
            'badge' => 'success',
            'icon' => 'bi-trophy-fill',
            'description' => 'Chúc mừng! Bạn đã trúng tuyển'
        ],
        'rejected' => [
            'label' => 'Bị từ chối',
            'badge' => 'danger',
            'icon' => 'bi-x-circle-fill',
            'description' => 'Rất tiếc, hồ sơ chưa đạt yêu cầu'
        ],
        'failed' => [
            'label' => 'Rớt',
            'badge' => 'danger',
            'icon' => 'bi-x-octagon-fill',
            'description' => 'Rất tiếc, bạn chưa đạt điểm chuẩn'
        ]
    ];
    
    return $configs[$status] ?? [
        'label' => ucfirst($status),
        'badge' => 'secondary',
        'icon' => 'bi-question-circle',
        'description' => 'Trạng thái: ' . $status
    ];
}

$currentStatus = getStatusConfig($app['status']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theo dõi tình trạng hồ sơ - <?php echo htmlspecialchars($app['application_code'] ?? ''); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .status-badge-lg { font-size: 1.25rem; padding: 0.75rem 1.5rem; }
        .timeline { position: relative; padding-left: 40px; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #0d6efd, #dee2e6);
        }
        .timeline-item {
            position: relative;
            padding-bottom: 30px;
        }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-icon {
            position: absolute;
            left: -28px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .doc-item { transition: all 0.2s; }
        .doc-item:hover { background: #f8f9fa; transform: translateX(5px); }
        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }
        .progress-step::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #dee2e6;
            z-index: -1;
        }
        .progress-step.active::before { background: #0d6efd; }
        .progress-step.completed::before { background: #198754; }
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dee2e6;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .progress-step.active .step-circle { background: #0d6efd; color: white; }
        .progress-step.completed .step-circle { background: #198754; color: white; }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Hệ thống tuyển sinh
        </a>
        <div class="ms-auto">
            <a href="dashboard-student.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-1">
                <i class="bi bi-file-earmark-text me-2"></i>
                Theo dõi tình trạng hồ sơ
            </h2>
            <p class="text-muted mb-0">
                Mã hồ sơ: <strong><?php echo htmlspecialchars($app['application_code'] ?? 'HS-' . $app['id']); ?></strong>
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-inline-flex align-items-center gap-2">
                <i class="<?php echo $currentStatus['icon']; ?> fs-3"></i>
                <span class="badge bg-<?php echo $currentStatus['badge']; ?> status-badge-lg">
                    <?php echo $currentStatus['label']; ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-4"><i class="bi bi-diagram-3 me-2"></i>Quy trình xét duyệt</h5>
            <div class="d-flex justify-content-between mb-4">
                <?php
                $steps = [
                    ['status' => ['draft', 'incomplete'], 'label' => 'Tạo hồ sơ', 'icon' => 'bi-file-earmark-plus'],
                    ['status' => ['submitted', 'pending'], 'label' => 'Đã nộp', 'icon' => 'bi-send-check'],
                    ['status' => ['reviewing', 'under_review'], 'label' => 'Xét duyệt', 'icon' => 'bi-search'],
                    ['status' => ['approved', 'passed'], 'label' => 'Đậu', 'icon' => 'bi-check-circle'],
                ];
                
                $currentIndex = 0;
                foreach ($steps as $idx => $step) {
                    if (in_array($app['status'], $step['status'])) {
                        $currentIndex = $idx;
                        break;
                    }
                }
                
                foreach ($steps as $idx => $step):
                    $stepClass = '';
                    if ($idx < $currentIndex) $stepClass = 'completed';
                    elseif ($idx === $currentIndex) $stepClass = 'active';
                ?>
                    <div class="progress-step <?php echo $stepClass; ?>">
                        <div class="step-circle">
                            <i class="<?php echo $step['icon']; ?>"></i>
                        </div>
                        <div class="small"><?php echo $step['label']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="alert alert-<?php echo $currentStatus['badge']; ?> mb-0">
                <i class="<?php echo $currentStatus['icon']; ?> me-2"></i>
                <strong><?php echo $currentStatus['description']; ?></strong>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Application Details -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Thông tin hồ sơ</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted">Họ và tên</label>
                            <p class="fw-semibold"><?php echo htmlspecialchars($app['student_name'] ?? ''); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Email</label>
                            <p class="fw-semibold"><?php echo htmlspecialchars($app['student_email'] ?? ''); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Ngành đăng ký</label>
                            <p class="fw-semibold">
                                <i class="bi bi-mortarboard text-primary me-1"></i>
                                <?php echo htmlspecialchars($app['major_name'] ?? 'Chưa chọn'); ?>
                                <?php if (!empty($app['major_code'])): ?>
                                    <small class="text-muted">(<?php echo htmlspecialchars($app['major_code']); ?>)</small>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Phương thức xét tuyển</label>
                            <p class="fw-semibold">
                                <?php 
                                $method = $app['admission_method'] ?? '';
                                echo $method === 'exam' ? 'Xét tuyển bằng kỳ thi' : 'Xét học bạ THPT';
                                ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Trường THPT</label>
                            <p class="fw-semibold"><?php echo htmlspecialchars($app['school_name'] ?? 'Chưa có'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Năm tốt nghiệp</label>
                            <p class="fw-semibold"><?php echo htmlspecialchars($app['graduation_year'] ?? ''); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Ngày nộp hồ sơ</label>
                            <p class="fw-semibold">
                                <?php 
                                echo $app['submitted_at'] 
                                    ? date('d/m/Y H:i', strtotime($app['submitted_at'])) 
                                    : '<span class="text-muted">Chưa nộp</span>';
                                ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">Cán bộ đánh giá</label>
                            <p class="fw-semibold">
                                <?php 
                                echo !empty($app['reviewer_name']) 
                                    ? '<i class="bi bi-person-check text-success me-1"></i>' . htmlspecialchars($app['reviewer_name'])
                                    : '<span class="text-muted">Chưa có</span>';
                                ?>
                            </p>
                        </div>
                    </div>

                    <?php if (!empty($app['rejection_reason'])): ?>
                        <hr>
                        <div class="alert alert-danger mb-0">
                            <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Lý do từ chối</h6>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($app['rejection_reason'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($app['supplement_note'])): ?>
                        <hr>
                        <div class="alert alert-warning mb-0">
                            <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Yêu cầu bổ sung</h6>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($app['supplement_note'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Documents -->
            <?php if (count($documents) > 0): ?>
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-paperclip me-2"></i>Tài liệu đính kèm (<?php echo count($documents); ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php foreach ($documents as $doc): ?>
                            <div class="list-group-item doc-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                            <?php echo htmlspecialchars($doc['type_name'] ?? 'Tài liệu'); ?>
                                            <?php if ($doc['is_required']): ?>
                                                <span class="badge bg-danger ms-2">Bắt buộc</span>
                                            <?php endif; ?>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?php echo date('d/m/Y H:i', strtotime($doc['upload_date'])); ?>
                                            <?php if (!empty($doc['file_size'])): ?>
                                                <span class="mx-2">•</span>
                                                <i class="bi bi-hdd me-1"></i>
                                                <?php echo number_format($doc['file_size'] / 1024, 2); ?> KB
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div>
                                        <?php if ($doc['status'] === 'approved'): ?>
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Đã duyệt</span>
                                        <?php elseif ($doc['status'] === 'rejected'): ?>
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Từ chối</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning"><i class="bi bi-hourglass me-1"></i>Chờ duyệt</span>
                                        <?php endif; ?>
                                        <a href="download.php?file=<?php echo rawurlencode($doc['file_path']); ?>" 
                                           class="btn btn-sm btn-outline-primary ms-2" target="_blank">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Status History -->
            <?php if (count($history) > 0): ?>
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Lịch sử trạng thái (<?php echo count($history); ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php foreach ($history as $h): 
                            $hConfig = getStatusConfig($h['new_status']);
                        ?>
                            <div class="timeline-item">
                                <div class="timeline-icon bg-<?php echo $hConfig['badge']; ?>">
                                    <i class="<?php echo $hConfig['icon']; ?> text-white small"></i>
                                </div>
                                <div class="card">
                                    <div class="card-body py-2">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong><?php echo $hConfig['label']; ?></strong>
                                                <?php if ($h['old_status']): ?>
                                                    <small class="text-muted">
                                                        từ <em><?php echo getStatusConfig($h['old_status'])['label']; ?></em>
                                                    </small>
                                                <?php endif; ?>
                                                <?php if ($h['changed_by_name']): ?>
                                                    <div class="small text-muted">
                                                        <i class="bi bi-person me-1"></i>
                                                        <?php echo htmlspecialchars($h['changed_by_name']); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($h['change_note']): ?>
                                                    <div class="small mt-1">
                                                        <i class="bi bi-chat-left-text me-1"></i>
                                                        <?php echo nl2br(htmlspecialchars($h['change_note'])); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted">
                                                    <?php echo date('d/m/Y', strtotime($h['created_at'])); ?>
                                                    <br>
                                                    <?php echo date('H:i', strtotime($h['created_at'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Actions -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Thao tác</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if (in_array($app['status'], ['draft', 'incomplete', 'need_supplement', 'require_update'])): ?>
                            <a href="application-form.php?id=<?php echo $app['id']; ?>" class="btn btn-warning">
                                <i class="bi bi-pencil-square me-1"></i>Chỉnh sửa hồ sơ
                            </a>
                        <?php endif; ?>
                        
                        <?php if (in_array($app['status'], ['approved', 'passed'])): ?>
                            <a href="student-results.php?id=<?php echo $app['id']; ?>" class="btn btn-success">
                                <i class="bi bi-trophy me-1"></i>Xem kết quả
                            </a>
                        <?php endif; ?>
                        
                        <a href="download.php?type=application&id=<?php echo $app['id']; ?>" class="btn btn-outline-primary">
                            <i class="bi bi-printer me-1"></i>In hồ sơ
                        </a>
                        
                        <a href="dashboard-student.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Support -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-question-circle me-2"></i>Cần hỗ trợ?</h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        Nếu bạn có thắc mắc hoặc cần hỗ trợ về hồ sơ, vui lòng liên hệ:
                    </p>
                    <div class="d-grid gap-2">
                        <a href="help.php" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-book me-1"></i>Hướng dẫn
                        </a>
                    </div>
                    <hr>
                    <div class="small">
                        <p class="mb-1"><i class="bi bi-telephone me-2"></i>Hotline: 1900-xxx-xxx</p>
                        <p class="mb-0"><i class="bi bi-envelope me-2"></i>Email: tuyensinh@university.edu.vn</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
