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

// Atomically select next submitted application (first by submitted_at) that is not assigned
$pdo->beginTransaction();
try {
    $sel = $pdo->prepare("SELECT id FROM applications WHERE status = 'submitted' AND (reviewer_id IS NULL OR reviewer_id = 0) ORDER BY submitted_at ASC LIMIT 1");
    $sel->execute();
    $row = $sel->fetch();
    if (!$row) {
        // no available
        $_SESSION['flash'] = ['type'=>'info','message'=>'Không còn hồ sơ mới trong hàng đợi.'];
        $pdo->commit();
        header('Location: ../dashboard-staff.php');
        exit;
    }
    $appid = $row['id'];
    // assign to current staff and set status to reviewing
    $upd = $pdo->prepare("UPDATE applications SET reviewer_id = ?, status = 'reviewing', reviewed_at = datetime('now') WHERE id = ?");
    $upd->execute([$uid, $appid]);
    // insert audit
    $audit = $pdo->prepare("INSERT INTO application_audit (application_id, reviewer_id, reviewer_type, old_status, new_status, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $audit->execute([$appid, $uid, $_SESSION['user_type'], 'submitted', 'reviewing', 'Assigned to staff via claim_next']);
    $pdo->commit();
    header('Location: ../staff/application-view.php?id=' . intval($appid));
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash'] = ['type'=>'danger','message'=>'Lỗi khi lấy hồ sơ: ' . $e->getMessage()];
    header('Location: ../dashboard-staff.php');
    exit;
}
