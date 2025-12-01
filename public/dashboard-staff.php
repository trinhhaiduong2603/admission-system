<?php
// Ensure file is executed as PHP and output is UTF-8
// Start output buffering to avoid accidental raw PHP being sent to client
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

// Access control: only staff
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'staff') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$pdo = $db->getPDO();
$uid = $_SESSION['user_id'];

// Simple helper to safely fetch a single count
function fetch_count($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $r = $stmt->fetch();
    return $r ? (int)$r['c'] : 0;
}

$newCount = fetch_count($pdo, "SELECT COUNT(*) as c FROM applications WHERE status = 'submitted'");
$assigned  = fetch_count($pdo, "SELECT COUNT(*) as c FROM applications WHERE reviewer_id = ? AND status IN ('reviewing','submitted')", [$uid]);
$inprogress = fetch_count($pdo, "SELECT COUNT(*) as c FROM applications WHERE reviewer_id = ? AND status = 'reviewing'", [$uid]);
$responded = fetch_count($pdo, "SELECT COUNT(*) as c FROM applications WHERE status = 'needs_info' AND reviewer_id = ?", [$uid]);

// Get notifications
$stmt = $pdo->prepare("SELECT id, title, content, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 8");
$stmt->execute([$uid]);
$notes = $stmt->fetchAll();

// Get assigned applications with grades
$appStmt = $pdo->prepare("
    SELECT a.*, u.full_name, 
           a.math_score, a.physics_score, a.chemistry_score,
           a.literature_score, a.english_score,
           (COALESCE(a.math_score,0) + COALESCE(a.physics_score,0) + COALESCE(a.chemistry_score,0) + 
            COALESCE(a.literature_score,0) + COALESCE(a.english_score,0)) as total_score,
           d.file_name, d.file_path, d.document_type
    FROM applications a 
    JOIN users u ON a.student_id = u.id 
    LEFT JOIN documents d ON d.application_id = a.id
    WHERE a.reviewer_id = ? AND a.status IN ('reviewing', 'submitted')
    ORDER BY a.submitted_at DESC 
    LIMIT 5
");
$appStmt->execute([$uid]);
$assignedApps = $appStmt->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Nhân viên</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{
            --bg:#f5f7fa;
            --card:#ffffff;
            --muted:#6c757d;
        }
        html,body{height:100%;}
        body{
            margin:0; background:var(--bg); font-family: 'Noto Sans', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif; color:#222;
            -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
        }
        .app-nav{box-shadow:0 2px 8px rgba(20,24,30,.06);}
        .container-main{max-width:1100px; margin-top:28px; margin-bottom:48px}
        .card-ghost{background:var(--card); border-radius:12px; box-shadow:0 6px 18px rgba(18,22,28,.06);}
        .stat .value{font-size:1.6rem; font-weight:700}
        .stat .label{color:var(--muted); font-size:.9rem}
        .quick-actions .btn{border-radius:10px; padding:10px 14px}
        .note-item{padding:14px; border-bottom:1px solid rgba(0,0,0,.04)}
        .note-item:last-child{border-bottom: none}
        @media (max-width:767px){.container-main{padding:0 16px}}
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white app-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <div class="bg-primary text-white rounded-2 d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div>
                    <div style="font-weight:700">Nhân viên</div>
                    <small class="text-muted">Bảng điều khiển</small>
                </div>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="text-end me-2">
                    <div style="font-weight:600"><?php echo htmlspecialchars($_SESSION['name'] ?? $_SESSION['email']); ?></div>
                    <small class="text-muted"><?php echo htmlspecialchars($_SESSION['email']); ?></small>
                </div>
                <a class="btn btn-outline-secondary btn-sm" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container container-main">
        <div class="row g-3 mb-3">
            <div class="col-md-3 col-6">
                <div class="p-3 card-ghost stat">
                    <div class="label text-muted">Hồ sơ mới</div>
                    <div class="value"><?php echo $newCount; ?></div>
                    <div class="small text-muted">Chưa ai xử lý</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 card-ghost stat">
                    <div class="label text-muted">Được gán</div>
                    <div class="value"><?php echo $assigned; ?></div>
                    <div class="small text-muted">Trong hàng của bạn</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 card-ghost stat">
                    <div class="label text-muted">Đang xử lý</div>
                    <div class="value"><?php echo $inprogress; ?></div>
                    <div class="small text-muted">Đang xem xét</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 card-ghost stat">
                    <div class="label text-muted">Phản hồi</div>
                    <div class="value"><?php echo $responded; ?></div>
                    <div class="small text-muted">Cần xem lại</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card-ghost p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Tác vụ nhanh</h6>
                        <small class="text-muted">Tiết kiệm thời gian</small>
                    </div>
                    <div class="d-flex gap-2 quick-actions flex-wrap">
                        <a class="btn btn-primary" href="staff/applications.php"><i class="bi bi-list-ul me-2"></i>Danh sách hồ sơ</a>
                        <a class="btn btn-outline-success" href="send-notification.php"><i class="bi bi-chat-dots me-2"></i>Gửi thông báo</a>
                        <a class="btn btn-outline-warning" href="notification-history.php"><i class="bi bi-clock-history me-2"></i>Lịch sử gửi</a>
                    </div>
                </div>

                <div class="card-ghost p-0">
                    <div class="p-3 border-bottom">
                        <strong>Thông báo gần đây</strong>
                    </div>
                    <?php if (!empty($notes)): ?>
                        <?php foreach ($notes as $note): ?>
                            <div class="note-item d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div style="font-weight:600"><?php echo htmlspecialchars($note['title']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars(mb_substr($note['content'], 0, 120, 'UTF-8')); ?><?php if (mb_strlen($note['content'], 'UTF-8')>120) echo '...'; ?></div>
                                    </div>
                                    <div class="small text-muted ms-2 text-end" style="min-width:95px"><?php echo htmlspecialchars($note['created_at']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">Không có thông báo mới</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-ghost p-3 mb-3">
                    <h6>Hướng dẫn nhanh</h6>
                    <ul class="small text-muted">
                        <li>Nhấn "Nhận hồ sơ tiếp theo" để lấy hồ sơ chưa ai xử lý.</li>
                        <li>Sử dụng bộ lọc trên trang hồ sơ để xem các trạng thái khác nhau.</li>
                        <li>Mọi hành động sẽ được ghi lại trong nhật ký hệ thống.</li>
                    </ul>
                </div>

                <div class="card-ghost p-3">
                    <h6>Trợ giúp</h6>
                    <p class="small text-muted mb-0">Nếu chữ hiển thị sai, vui lòng đảm bảo tệp PHP được lưu bằng UTF-8 (không BOM) và trình duyệt đang sử dụng font hệ thống hỗ trợ tiếng Việt như 'Segoe UI' hoặc 'Noto Sans'.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>