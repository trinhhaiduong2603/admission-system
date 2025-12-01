<?php
// application-details.php - Redirect đến view-application.php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard-student.php');
    exit;
}

// Redirect theo loại user
if ($_SESSION['user_type'] === 'student') {
    header('Location: view-application.php?id=' . intval($id));
} elseif (in_array($_SESSION['user_type'], ['staff', 'admin'])) {
    header('Location: staff/application-view.php?id=' . intval($id));
} else {
    header('Location: dashboard-student.php');
}
exit;
?>
