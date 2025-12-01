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

$q = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';

$where = [];
$params = [];
// Hiển thị tất cả hồ sơ đã nộp
$where[] = "a.status IN ('submitted','reviewing','needs_info','approved','rejected')";

if ($q !== '') {
    $where[] = '(a.application_code LIKE :q OR u.full_name LIKE :q OR u.phone LIKE :q)';
    $params[':q'] = "%{$q}%";
}

$sql = 'SELECT a.*, u.full_name, u.email FROM applications a JOIN users u ON a.student_id = u.id WHERE ' . implode(' AND ', $where) . ' ORDER BY a.submitted_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Danh sách hồ sơ - Nhân viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách hồ sơ</h3>
    <div>
      <a href="../dashboard-staff.php" class="btn btn-outline-secondary">Quay lại</a>
    </div>
  </div>

  <form class="row g-2 mb-3">
    <div class="col-md-6"><input name="q" class="form-control" placeholder="Tìm mã/ tên/ sđt" value="<?= htmlspecialchars($q) ?>"></div>
    <div class="col-md-2"><button class="btn btn-primary">Tìm</button></div>
    <div class="col-md-4 text-end">
      <a href="applications.php" class="btn btn-primary">Tất cả hồ sơ</a>
    </div>
  </form>

  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr><th>Mã</th><th>Thí sinh</th><th>Ngành</th><th>Ngày nộp</th><th>Trạng thái</th><th>Hành động</th></tr>
    </thead>
    <tbody>
      <?php foreach ($applications as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['application_code']) ?></td>
          <td><?= htmlspecialchars($a['full_name']) ?></td>
          <td><?= htmlspecialchars($a['major']) ?></td>
          <td><?= htmlspecialchars($a['submitted_at']) ?></td>
          <td><?= htmlspecialchars($a['status']) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="application-view.php?id=<?= $a['id'] ?>">Xem / Xử lý</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
