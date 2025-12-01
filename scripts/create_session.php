<?php
// Usage: php create_session.php <session_id> <user_id> <user_type>
$sessionId = $argv[1] ?? 'testsess';
$userId = isset($argv[2]) ? intval($argv[2]) : 1;
$userType = $argv[3] ?? 'student';
if (empty($sessionId)) {
    echo "missing session id\n";
    exit(1);
}
session_id($sessionId);
session_start();
$_SESSION['user_id'] = $userId;
$_SESSION['user_type'] = $userType;
session_write_close();
echo "created session $sessionId for user $userId ($userType)\n";
