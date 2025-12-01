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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: applications.php'); exit;
}

$id = intval($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$internal_notes = trim($_POST['internal_notes'] ?? '');
$template_reason = trim($_POST['template_reason'] ?? '');

if ($id <= 0) { header('Location: applications.php'); exit; }

// Load current app
$sel = $pdo->prepare('SELECT * FROM applications WHERE id = ?');
$sel->execute([$id]);
$app = $sel->fetch();
if (!$app) { header('Location: applications.php'); exit; }

$oldStatus = $app['status'];

try {
    if ($action === 'approve') {
        $newStatus = 'approved';
        $stmt = $pdo->prepare("UPDATE applications SET status = ?, reviewed_at = datetime('now'), reviewer_id = ?, review_notes = ?, internal_notes = ? WHERE id = ?");
        $stmt->execute([$newStatus, $uid, '', $internal_notes, $id]);
        // notification to student
        $ins = $pdo->prepare('INSERT INTO notifications (user_id, title, content, type) VALUES (?, ?, ?, "success")');
        $ins->execute([$app['student_id'], 'Hồ sơ đã được duyệt', 'Hồ sơ ' . $app['application_code'] . ' đã được duyệt.']);
    } elseif ($action === 'reject') {
        $newStatus = 'rejected';
        $stmt = $pdo->prepare("UPDATE applications SET status = ?, reviewed_at = datetime('now'), reviewer_id = ?, review_notes = ?, internal_notes = ? WHERE id = ?");
        $stmt->execute([$newStatus, $uid, '', $internal_notes, $id]);
        $ins = $pdo->prepare('INSERT INTO notifications (user_id, title, content, type) VALUES (?, ?, ?, "error")');
        $ins->execute([$app['student_id'], 'Hồ sơ bị từ chối', 'Hồ sơ ' . $app['application_code'] . ' đã bị từ chối.']);
    } elseif ($action === 'request_info') {
        $newStatus = 'needs_info';
        $reason = $template_reason ?: 'Yêu cầu bổ sung tài liệu';
        $stmt = $pdo->prepare("UPDATE applications SET status = ?, internal_notes = ? WHERE id = ?");
        $stmt->execute([$newStatus, $internal_notes, $id]);
        $ins = $pdo->prepare('INSERT INTO notifications (user_id, title, content, type) VALUES (?, ?, ?, "warning")');
        $content = "Yêu cầu bổ sung cho hồ sơ {$app['application_code']}: {$reason}.";
        $ins->execute([$app['student_id'], 'Yêu cầu bổ sung hồ sơ', $content]);
    } elseif ($action === 'escalate') {
        $newStatus = 'reviewing';
        // set a flag or leave status but notify admin
        $stmt = $pdo->prepare("UPDATE applications SET internal_notes = ? WHERE id = ?");
        $stmt->execute([$internal_notes, $id]);
        // send notification to admins
        $admins = $pdo->query("SELECT id FROM users WHERE user_type = 'admin'")->fetchAll();
        $ins = $pdo->prepare('INSERT INTO notifications (user_id, title, content, type) VALUES (?, ?, ?, "info")');
        foreach ($admins as $a) {
            $ins->execute([$a['id'], 'Hồ sơ cần xem xét', 'Hồ sơ ' . $app['application_code'] . ' yêu cầu chuyển tiếp.']);
        }
        $newStatus = $oldStatus;
    } else {
        // unknown action: save internal notes only
        $newStatus = $oldStatus;
        $stmt = $pdo->prepare("UPDATE applications SET internal_notes = ? WHERE id = ?");
        $stmt->execute([$internal_notes, $id]);
    }

    // audit
    $audit = $pdo->prepare('INSERT INTO application_audit (application_id, reviewer_id, reviewer_type, old_status, new_status, notes) VALUES (?, ?, ?, ?, ?, ?)');
    $audit->execute([$id, $uid, $_SESSION['user_type'], $oldStatus, $newStatus, $internal_notes ?: $template_reason]);

    $_SESSION['flash'] = ['type'=>'success','message'=>'Đã xử lý hồ sơ'];
} catch (PDOException $e) {
    $_SESSION['flash'] = ['type'=>'danger','message'=>'Lỗi khi xử lý: ' . $e->getMessage()];
}

header('Location: application-view.php?id=' . $id);
exit;
