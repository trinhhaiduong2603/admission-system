<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}
$db = new Database();
$pdo = $db->getPDO();
// Duyệt/từ chối hồ sơ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {
  $id = intval($_POST['id']);
  $action = $_POST['action'];
  $newStatus = ($action === 'approve') ? 'approved' : (($action === 'reject') ? 'rejected' : 'reviewing');
  $review_notes = trim($_POST['review_notes'] ?? '');
  $reviewer_id = $_SESSION['user_id'];

  // Lấy trạng thái cũ và student_id để ghi audit + thông báo
  $sel = $db->getPDO()->prepare("SELECT status, student_id, application_code FROM applications WHERE id = ?");
  $sel->execute([$id]);
  $appRow = $sel->fetch();
  $oldStatus = $appRow ? $appRow['status'] : null;
  $studentId = $appRow ? $appRow['student_id'] : null;
  $appCode = $appRow ? $appRow['application_code'] : null;

  // Cập nhật trạng thái
  $stmt = $db->getPDO()->prepare("UPDATE applications SET status = ?, reviewed_at = datetime('now'), reviewer_id = ?, review_notes = ? WHERE id = ?");
  $stmt->execute([$newStatus, $reviewer_id, $review_notes, $id]);

  // Ghi audit
  $audit = $db->getPDO()->prepare("INSERT INTO application_audit (application_id, reviewer_id, reviewer_type, old_status, new_status, notes) VALUES (?, ?, ?, ?, ?, ?)");
  $reviewerType = $_SESSION['user_type'] ?? $_SESSION['role'] ?? null;
  $audit->execute([$id, $reviewer_id, $reviewerType, $oldStatus, $newStatus, $review_notes]);

  // Tạo thông báo cho thí sinh
  if (!empty($studentId)) {
    $title = ($newStatus === 'approved') ? 'Hồ sơ đã được duyệt' : (($newStatus === 'rejected') ? 'Hồ sơ bị từ chối' : 'Cập nhật trạng thái hồ sơ');
    $content = "Hồ sơ {$appCode} của bạn đã thay đổi trạng thái: {$newStatus}.";
    if (!empty($review_notes)) {
      $content .= " Ghi chú: {$review_notes}";
    }
    $ins = $db->getPDO()->prepare("INSERT INTO notifications (user_id, title, content, type) VALUES (?, ?, ?, 'info')");
    $ins->execute([$studentId, $title, $content]);
  }
}

// Build filters (search, status, major, date range)
$filters = [];
$params = [];
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
  $filters[] = "(a.application_code LIKE :q OR u.full_name LIKE :q OR u.phone LIKE :q OR u.email LIKE :q OR u.id_number LIKE :q)";
  $params[':q'] = "%{$q}%";
}
$status = trim($_GET['status'] ?? '');
if ($status !== '') {
  $filters[] = "a.status = :status";
  $params[':status'] = $status;
}
$major = trim($_GET['major'] ?? '');
if ($major !== '') {
  $filters[] = "a.major = :major";
  $params[':major'] = $major;
}
$from = trim($_GET['from_date'] ?? '');
$to = trim($_GET['to_date'] ?? '');
if ($from !== '') {
  $filters[] = "date(a.submitted_at) >= :from_date";
  $params[':from_date'] = $from;
}
if ($to !== '') {
  $filters[] = "date(a.submitted_at) <= :to_date";
  $params[':to_date'] = $to;
}

$where = '';
if (count($filters) > 0) {
  $where = 'WHERE ' . implode(' AND ', $filters);
}

// Prepare majors for filter select
$majors = $pdo->query("SELECT DISTINCT major FROM applications WHERE major IS NOT NULL AND TRIM(major) <> '' ORDER BY major ASC")->fetchAll(PDO::FETCH_COLUMN);

// Export CSV if requested
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  $sqlExport = "SELECT a.*, u.full_name, u.email, u.phone FROM applications a JOIN users u ON a.student_id = u.id {$where} ORDER BY a.submitted_at DESC";
  $s = $pdo->prepare($sqlExport);
  $s->execute($params);
  $rows = $s->fetchAll();
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=applications_export.csv');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['application_code','full_name','email','phone','major','status','submitted_at']);
  foreach ($rows as $r) {
    fputcsv($out, [$r['application_code'],$r['full_name'],$r['email'],$r['phone'],$r['major'],$r['status'],$r['submitted_at']]);
  }
  fclose($out);
  exit;
}

// Export Excel-compatible (HTML table) if requested
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
  $sqlExport = "SELECT a.*, u.full_name, u.email, u.phone FROM applications a JOIN users u ON a.student_id = u.id {$where} ORDER BY a.submitted_at DESC";
  $s = $pdo->prepare($sqlExport);
  $s->execute($params);
  $rows = $s->fetchAll();
  header('Content-Type: application/vnd.ms-excel; charset=utf-8');
  header('Content-Disposition: attachment; filename=applications_export.xls');
  echo "<table border='1'><tr><th>Mã hồ sơ</th><th>Họ tên</th><th>Email</th><th>Phone</th><th>Ngành</th><th>Trạng thái</th><th>Thời gian nộp</th></tr>";
  foreach ($rows as $r) {
    echo "<tr>";
    echo "<td>".htmlspecialchars($r['application_code'])."</td>";
    echo "<td>".htmlspecialchars($r['full_name'])."</td>";
    echo "<td>".htmlspecialchars($r['email'])."</td>";
    echo "<td>".htmlspecialchars($r['phone'])."</td>";
    echo "<td>".htmlspecialchars($r['major'])."</td>";
    echo "<td>".htmlspecialchars($r['status'])."</td>";
    echo "<td>".htmlspecialchars($r['submitted_at'])."</td>";
    echo "</tr>";
  }
  echo "</table>";
  exit;
}

// Lấy danh sách hồ sơ theo filter
$sql = "SELECT a.*, u.full_name FROM applications a JOIN users u ON a.student_id = u.id {$where} ORDER BY a.submitted_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();

// Lấy documents cho mỗi application
$documentsStmt = $pdo->prepare("SELECT id, file_path, file_name, document_type FROM documents WHERE application_id = ?");

// Prepare audit statement for modals
$auditStmt = $pdo->prepare("SELECT aa.*, u.full_name as reviewer_name FROM application_audit aa LEFT JOIN users u ON aa.reviewer_id = u.id WHERE aa.application_id = ? ORDER BY aa.created_at DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý hồ sơ xét tuyển</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f5f7fa; }
        .main-section { background: #fff; border-radius: 18px; box-shadow: 0 4px 24px rgba(25,118,210,0.10); padding: 2rem; margin-top: 2rem; }
        .table th, .table td { vertical-align: middle; }
        .status-badge { font-size: 0.95rem; padding: 0.5em 1em; border-radius: 12px; }
        .status-submitted { background: #e3f2fd; color: #1976d2; }
        .status-reviewing { background: #fff3cd; color: #856404; }
        .status-approved { background: #c8e6c9; color: #388e3c; }
        .status-rejected { background: #ffcdd2; color: #d32f2f; }
    </style>
</head>
<body>
  <div class="container main-section">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0"><i class="bi bi-folder-check me-2"></i>Quản lý hồ sơ xét tuyển</h2>
      <a href="dashboard-admin.php" class="btn btn-outline-primary btn-main">
        <i class="bi bi-arrow-left-circle me-1"></i> Quay về Dashboard
      </a>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
      <input type="text" name="q" class="form-control" placeholder="Tìm: mã/ tên/ sđt/ email/ cccd" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="">-- Trạng thái --</option>
        <option value="submitted" <?= (($_GET['status'] ?? '')==='submitted')? 'selected':'' ?>>Chờ xử lý</option>
        <option value="reviewing" <?= (($_GET['status'] ?? '')==='reviewing')? 'selected':'' ?>>Đang xem</option>
        <option value="approved" <?= (($_GET['status'] ?? '')==='approved')? 'selected':'' ?>>Đã duyệt</option>
        <option value="rejected" <?= (($_GET['status'] ?? '')==='rejected')? 'selected':'' ?>>Từ chối</option>
        <option value="draft" <?= (($_GET['status'] ?? '')==='draft')? 'selected':'' ?>>Cần bổ sung</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="major" class="form-select">
        <option value="">-- Ngành --</option>
        <?php foreach ($majors as $m): ?>
          <option value="<?= htmlspecialchars($m) ?>" <?= (($_GET['major'] ?? '')===$m)? 'selected':'' ?>><?= htmlspecialchars($m) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
    </div>
    <div class="col-md-2">
      <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
    </div>
    <div class="col-md-12 d-flex gap-2 mt-2">
      <button class="btn btn-primary">Lọc</button>
      <a href="manage-applications.php" class="btn btn-outline-secondary">Đặt lại</a>
      <?php
      // build current query string for export
      $qs = $_GET;
      $qs['export'] = 'csv';
      $exportUrl = 'manage-applications.php?' . http_build_query($qs);
      ?>
      <a href="<?= $exportUrl ?>" class="btn btn-success">Xuất CSV</a>
    </div>
  </form>

  <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Mã hồ sơ</th>
                    <th>Thí sinh</th>
                    <th>Ngành</th>
                    <th>Ngày sinh</th>
                    <th>Trạng thái</th>
                    <th>Thời gian nộp</th>
                    <th>Tác vụ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['application_code']) ?></td>
                    <td><?= htmlspecialchars($app['full_name']) ?></td>
                    <td><?= htmlspecialchars($app['major']) ?></td>
                    <td><?= htmlspecialchars($app['birth_date']) ?></td>
                    <td><span class="status-badge status-<?= htmlspecialchars($app['status']) ?>"><?= htmlspecialchars($app['status']) ?></span></td>
                    <td><?= htmlspecialchars($app['submitted_at']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $app['id'] ?>">Chi tiết</button>
                    </td>
                </tr>
                <!-- Modal chi tiết -->
                <div class="modal fade" id="detailModal<?= $app['id'] ?>" tabindex="-1" aria-labelledby="detailModalLabel<?= $app['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel<?= $app['id'] ?>">Chi tiết hồ sơ: <?= htmlspecialchars($app['application_code']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <ul class="list-group mb-3">
                          <li class="list-group-item"><strong>Thí sinh:</strong> <?= htmlspecialchars($app['full_name']) ?></li>
                          <li class="list-group-item"><strong>Ngành xét tuyển:</strong> <?= htmlspecialchars($app['major']) ?></li>
                          <li class="list-group-item"><strong>Ngày sinh:</strong> <?= htmlspecialchars($app['birth_date']) ?></li>
                          <li class="list-group-item"><strong>Giới tính:</strong> <?= htmlspecialchars($app['gender']) ?></li>
                          <li class="list-group-item"><strong>Trường THPT:</strong> <?= htmlspecialchars($app['high_school']) ?></li>
                          <li class="list-group-item"><strong>Năm tốt nghiệp:</strong> <?= htmlspecialchars($app['graduation_year']) ?></li>
                          <li class="list-group-item"><strong>Địa chỉ:</strong> <?= htmlspecialchars($app['address']) ?></li>
                          <li class="list-group-item"><strong>Điểm Toán:</strong> <?= htmlspecialchars($app['math_score']) ?></li>
                          <li class="list-group-item"><strong>Điểm Lý:</strong> <?= htmlspecialchars($app['physics_score']) ?></li>
                          <li class="list-group-item"><strong>Điểm Hóa:</strong> <?= htmlspecialchars($app['chemistry_score']) ?></li>
                          <li class="list-group-item"><strong>Tổng điểm:</strong> <?= htmlspecialchars($app['total_score']) ?></li>
                        </ul>

                        <?php 
                        // Lấy documents cho hồ sơ này
                        $documentsStmt->execute([$app['id']]);
                        $docs = $documentsStmt->fetchAll();
                        if (!empty($docs)):
                        ?>
                          <div class="card mb-3">
                            <div class="card-header">
                              <strong>Tài liệu đính kèm</strong>
                            </div>
                            <div class="list-group list-group-flush">
                              <?php 
                              $uploadsDir = realpath(__DIR__ . '/../uploads');
                              $docTypes = [
                                'academic_transcript' => 'Học bạ THPT',
                                'birth_certificate' => 'Giấy khai sinh',
                                'photo' => 'Ảnh 3x4',
                                'health_certificate' => 'Giấy khám sức khỏe'
                              ];
                              foreach ($docs as $doc): 
                                $candidate = $doc['file_path'];
                                if ($uploadsDir && !file_exists($uploadsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $candidate))) {
                                    $basename = basename($doc['file_name']);
                                    $alt = 'applications/' . $app['student_id'] . '/' . $basename;
                                    if (file_exists($uploadsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $alt))) {
                                        $candidate = $alt;
                                    } elseif (file_exists($uploadsDir . DIRECTORY_SEPARATOR . $basename)) {
                                        $candidate = $basename;
                                    }
                                }
                                $enc = rtrim(strtr(base64_encode(rawurlencode($candidate)), '+/', '-_'), '=');
                                $docLabel = $docTypes[$doc['document_type']] ?? htmlspecialchars($doc['document_type']);
                              ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                  <div>
                                    <i class="bi bi-file-earmark me-2"></i>
                                    <strong><?= $docLabel ?></strong>
                                    <div class="small text-muted"><?= htmlspecialchars($doc['file_name']) ?></div>
                                  </div>
                                  <a href="download.php?file=<?= $enc ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="bi bi-download me-1"></i>Tải
                                  </a>
                                </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        <?php endif; ?>

                        <form method="POST">
                          <input type="hidden" name="id" value="<?= $app['id'] ?>">
                          <div class="mb-3">
                            <label for="review_notes<?= $app['id'] ?>" class="form-label">Ghi chú duyệt hồ sơ / Ghi chú nội bộ</label>
                            <textarea class="form-control" name="review_notes" id="review_notes<?= $app['id'] ?>" rows="2"><?= htmlspecialchars($app['review_notes']) ?></textarea>
                          </div>
                          <div class="d-flex gap-2">
                            <button type="submit" name="action" value="approve" class="btn btn-success">Duyệt hồ sơ</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger">Từ chối</button>
                            <button type="submit" name="action" value="review" class="btn btn-outline-secondary">Lưu ghi chú</button>
                          </div>
                        </form>

                        <hr>
                        <h6>Lịch sử thay đổi</h6>
                        <?php
                        $auditStmt->execute([$app['id']]);
                        $audits = $auditStmt->fetchAll();
                        if (count($audits) === 0) {
                            echo '<div class="small text-muted">Chưa có lịch sử</div>';
                        } else {
                            echo '<ul class="list-group small">';
                            foreach ($audits as $au) {
                                $who = htmlspecialchars($au['reviewer_name'] ?? 'Hệ thống');
                                $time = htmlspecialchars($au['created_at'] ?? $au['updated_at'] ?? '');
                                $note = htmlspecialchars($au['notes'] ?? '');
                                $old = htmlspecialchars($au['old_status'] ?? '');
                                $new = htmlspecialchars($au['new_status'] ?? '');
                                echo "<li class=\"list-group-item\"><div class=\"fw-semibold\">{$who} <span class=\"text-muted small\">{$time}</span></div><div>Trạng thái: {$old} → {$new}</div><div class=\"text-muted\">{$note}</div></li>";
                            }
                            echo '</ul>';
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
