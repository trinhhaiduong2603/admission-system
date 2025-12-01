<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['staff','admin'])) {
    header('Location: ../login.php');
    exit;
}
$db = new Database();
$pdo = $db->getPDO();
$uid = $_SESSION['user_id'];

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: applications.php');
    exit;
}

$stmt = $pdo->prepare('SELECT a.*, u.full_name, u.email, u.phone FROM applications a JOIN users u ON a.student_id = u.id WHERE a.id = ?');
$stmt->execute([$id]);
$app = $stmt->fetch();
if (!$app) {
    header('Location: applications.php');
    exit;
}

// Files: assume documents column stores filename(s) or documents table exists
$docsStmt = $pdo->prepare('SELECT d.*, a.student_id FROM documents d JOIN applications a ON d.application_id = a.id WHERE d.application_id = ?');
$docsStmt->execute([$id]);
$docs = $docsStmt->fetchAll();
// uploads directory (filesystem)
$uploadsDir = realpath(__DIR__ . '/../../uploads');

// Audit logs
$auditStmt = $pdo->prepare('SELECT aa.*, u.full_name as actor FROM application_audit aa LEFT JOIN users u ON aa.reviewer_id = u.id WHERE aa.application_id = ? ORDER BY aa.created_at DESC');
$auditStmt->execute([$id]);
$audits = $auditStmt->fetchAll();

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chi tiết hồ sơ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .col-left{min-width:260px}
    .doc-viewer{height:500px;border:1px solid #eee}
  </style>
</head>
<body class="bg-light">
<div class="container-fluid py-3">
  <?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show">
      <?= htmlspecialchars($_SESSION['flash']['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>
  
  <div class="d-flex justify-content-between mb-3">
    <h4>Chi tiết hồ sơ: <?= htmlspecialchars($app['application_code']) ?></h4>
    <div>
      <a href="applications.php" class="btn btn-outline-secondary">Quay lại</a>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-3 col-left">
      <div class="card p-3 mb-3">
        <h6>Thông tin thí sinh</h6>
        <p><strong><?= htmlspecialchars($app['full_name']) ?></strong></p>
        <p>Ngày sinh: <?= htmlspecialchars($app['birth_date']) ?></p>
        <p>SĐT: <?= htmlspecialchars($app['phone']) ?></p>
        <p>Email: <?= htmlspecialchars($app['email']) ?></p>
        <p>Ngành: <?= htmlspecialchars($app['major']) ?></p>
      </div>

      <div class="card p-3">
        <h6>Hồ sơ đính kèm</h6>
        <?php if (count($docs) === 0): ?>
          <div class="small text-muted">Chưa có file đính kèm</div>
        <?php else: ?>
          <div class="list-group">
            <?php 
            $docTypes = [
              'academic_transcript' => ['icon' => 'mortarboard', 'label' => 'Học bạ'],
              'birth_certificate' => ['icon' => 'person-vcard', 'label' => 'Giấy khai sinh'],
              'photo' => ['icon' => 'person-square', 'label' => 'Ảnh thẻ'],
              'health_certificate' => ['icon' => 'heart-pulse', 'label' => 'Giấy khám sức khỏe'],
              'other' => ['icon' => 'file-earmark', 'label' => 'Tài liệu khác']
            ];
            foreach ($docs as $d): 
              $type = $d['document_type'] ?? 'other';
              $docInfo = $docTypes[$type] ?? $docTypes['other'];
              
              // Xác định đường dẫn file - sử dụng file_path từ database
              $candidate = $d['file_path'] ?? $d['file_name'];
              
              // Kiểm tra xem file có tồn tại không
              if ($uploadsDir) {
                  $testPath = $uploadsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $candidate);
                  if (!file_exists($testPath)) {
                      // Thử các biến thể khác
                      $basename = basename($d['file_name']);
                      $alternatives = [
                          'applications/' . $id . '/' . $basename,
                          'applications/' . $d['student_id'] . '/' . $basename,
                          $basename
                      ];
                      foreach ($alternatives as $alt) {
                          if (file_exists($uploadsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $alt))) {
                              $candidate = $alt;
                              break;
                          }
                      }
                  }
              }
              $enc = rtrim(strtr(base64_encode(rawurlencode($candidate)), '+/', '-_'), '=');
              $isPdf = strtolower(pathinfo($d['file_name'], PATHINFO_EXTENSION)) === 'pdf';
              $isImage = preg_match('/\.(jpg|jpeg|png|gif)$/i', $d['file_name']);
            ?>
              <div class="list-group-item">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <i class="bi bi-<?= $docInfo['icon'] ?> me-2"></i>
                    <strong><?= htmlspecialchars($docInfo['label']) ?></strong>
                    <div class="small text-muted"><?= htmlspecialchars($d['file_name']) ?></div>
                  </div>
                  <div class="btn-group">
                    <?php $viewType = $isPdf ? 'pdf' : ($isImage ? 'image' : 'other'); ?>
                    <button type="button" class="btn btn-sm btn-outline-primary" 
                            onclick="showFileViewer('<?= $enc ?>', '<?= htmlspecialchars($docInfo['label']) ?>', '<?= $viewType ?>')"
                            data-bs-toggle="modal" data-bs-target="#fileViewerModal">
                      <i class="bi bi-eye me-1"></i>Xem
                    </button>
                    <a href="../download.php?file=<?= $enc ?>" class="btn btn-sm btn-outline-secondary" target="_blank">
                      <i class="bi bi-download me-1"></i>Tải về
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Modal xem file -->
      <div class="modal fade" id="fileViewerModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Xem file: <span id="fileViewerTitle"></span></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
              <div id="fileViewer" style="height:80vh"></div>
            </div>
          </div>
        </div>
      </div>

      <script>
      function showFileViewer(encodedPath, title, type) {
        const viewerDiv = document.getElementById('fileViewer');
        const titleSpan = document.getElementById('fileViewerTitle');
        titleSpan.textContent = title;
        viewerDiv.innerHTML = '';
        const fileUrl = '../download.php?file=' + encodedPath;
        if (type === 'pdf') {
          viewerDiv.innerHTML = `<iframe src="${fileUrl}" style="width:100%;height:100%;border:0"></iframe>`;
        } else if (type === 'image') {
          viewerDiv.innerHTML = `<div style="display:flex;align-items:center;justify-content:center;height:100%;background:#111"><img src="${fileUrl}" style="max-width:100%;max-height:100%;object-fit:contain"></div>`;
        } else {
          viewerDiv.innerHTML = `<div class="p-3 text-center"><p>Không thể xem trực tiếp định dạng này.</p><a class="btn btn-primary" href="${fileUrl}" target="_blank" rel="noopener">Tải về</a></div>`;
        }
      }

      // Clear viewer content when modal is closed to free memory
      document.addEventListener('DOMContentLoaded', function(){
        var modalEl = document.getElementById('fileViewerModal');
        if (modalEl) {
          modalEl.addEventListener('hidden.bs.modal', function () {
            var viewerDiv = document.getElementById('fileViewer');
            if (viewerDiv) viewerDiv.innerHTML = '';
            var titleSpan = document.getElementById('fileViewerTitle');
            if (titleSpan) titleSpan.textContent = '';
          });
        }
      });
      </script>
    </div>

    <div class="col-lg-6">
      <div class="card p-3 mb-3">
        <h6>Bảng điểm</h6>
        <table class="table table-bordered">
          <tr class="table-light">
            <th colspan="2" class="text-center">Điểm các môn thi</th>
          </tr>
          <tr>
            <th style="width: 120px">Toán</th>
            <td><?= number_format($app['math_score'] ?? 0, 1) ?></td>
          </tr>
          <tr>
            <th>Lý</th>
            <td><?= number_format($app['physics_score'] ?? 0, 1) ?></td>
          </tr>
          <tr>
            <th>Hóa</th>
            <td><?= number_format($app['chemistry_score'] ?? 0, 1) ?></td>
          </tr>
          <tr>
            <th>Văn</th>
            <td><?= number_format($app['literature_score'] ?? 0, 1) ?></td>
          </tr>
          <tr>
            <th>Anh</th>
            <td><?= number_format($app['english_score'] ?? 0, 1) ?></td>
          </tr>
          <tr class="table-light fw-bold">
            <th>Tổng điểm</th>
            <td><?= number_format(
              ($app['math_score'] ?? 0) + 
              ($app['physics_score'] ?? 0) + 
              ($app['chemistry_score'] ?? 0) + 
              ($app['literature_score'] ?? 0) + 
              ($app['english_score'] ?? 0), 1) 
            ?></td>
          </tr>
        </table>
        <div class="mt-3">
          <h6>Trình xem file</h6>
          <div class="doc-viewer">
            <?php if (isset($docs[0])): ?>
              <?php
                // Determine viewer URL for first document (try various possible stored formats)
                $candidate = $docs[0]['file_name'];
                if ($uploadsDir && !file_exists($uploadsDir . DIRECTORY_SEPARATOR . $candidate)) {
                    $basename = basename($docs[0]['file_name']);
                    $alt = 'applications/' . $id . '/' . $basename;
                    if (file_exists($uploadsDir . DIRECTORY_SEPARATOR . $alt)) {
                        $candidate = $alt;
                    } elseif (file_exists($uploadsDir . DIRECTORY_SEPARATOR . $basename)) {
                        $candidate = $basename;
                    }
                }
                $enc = rtrim(strtr(base64_encode(rawurlencode($candidate)), '+/', '-_'), '=');
                $f = '../download.php?file=' . $enc;
              ?>
              <?php if (preg_match('/\.pdf$/i', $candidate)): ?>
                <iframe src="<?= $f ?>" width="100%" height="100%"></iframe>
              <?php else: ?>
                <img src="<?= $f ?>" alt="file" style="max-width:100%;max-height:100%">
              <?php endif; ?>
            <?php else: ?>
              <div class="small text-muted">Không có file để xem</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3">
      <div class="card p-3 mb-3">
        <h6>Quyết định & Ghi chú</h6>
        <form method="POST" action="process_action.php">
          <input type="hidden" name="id" value="<?= $app['id'] ?>">
          <div class="mb-2">
            <label class="form-label">Ghi chú nội bộ</label>
            <textarea name="internal_notes" class="form-control" rows="4"><?= htmlspecialchars($app['internal_notes'] ?? '') ?></textarea>
          </div>
          <div class="mb-2">
            <label class="form-label">Mẫu yêu cầu bổ sung</label>
            <select name="template_reason" class="form-select">
              <option value="">-- Chọn lý do nhanh --</option>
              <option value="Thiếu học bạ">Thiếu học bạ</option>
              <option value="Ảnh mờ">Ảnh mờ</option>
              <option value="Sai thông tin">Sai thông tin</option>
            </select>
          </div>
          <div class="d-grid gap-2">
            <button type="submit" name="action" value="approve" class="btn btn-success">Duyệt</button>
            <button type="submit" name="action" value="reject" class="btn btn-danger">Từ chối</button>
            <button type="submit" name="action" value="request_info" class="btn btn-warning">Yêu cầu bổ sung</button>
            <button type="submit" name="action" value="escalate" class="btn btn-outline-secondary">Chuyển tiếp / Cần xem xét</button>
          </div>
        </form>
      </div>

      <div class="card p-3">
        <h6>Lịch sử</h6>
        <?php if (count($audits)===0): ?>
          <div class="small text-muted">Chưa có lịch sử</div>
        <?php else: ?>
          <ul class="list-group small">
            <?php foreach ($audits as $au): ?>
              <li class="list-group-item">
                <div class="fw-semibold"><?= htmlspecialchars($au['actor'] ?? 'Hệ thống') ?> <span class="text-muted small"><?= htmlspecialchars($au['created_at']) ?></span></div>
                <div><?= htmlspecialchars($au['old_status'] ?? '') ?> → <?= htmlspecialchars($au['new_status'] ?? '') ?></div>
                <div class="text-muted"><?= htmlspecialchars($au['notes'] ?? '') ?></div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
