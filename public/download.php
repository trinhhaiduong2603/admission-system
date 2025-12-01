<?php
// Safe downloader for uploads stored outside webroot (../uploads)
// Usage: download.php?file=<base64url>
// Pass the original filename base64url-encoded: e.g. base64_encode(rawurlencode($filename))

session_start();

if (!isset($_GET['file'])) {
    http_response_code(400);
    echo 'Missing file parameter';
    exit;
}

function base64url_decode($data){
    $remainder = strlen($data) % 4;
    if ($remainder) $data .= str_repeat('=', 4 - $remainder);
    return base64_decode(strtr($data, '-_', '+/'), true);
}

$uploadsDir = realpath(__DIR__ . '/../uploads');
if ($uploadsDir === false) {
    http_response_code(500);
    echo 'Uploads directory not found';
    exit;
}

$encoded = $_GET['file'];
$decoded = base64url_decode($encoded);
if ($decoded === false) {
    http_response_code(400);
    echo 'Invalid file parameter';
    exit;
}

// decoded should be URL-encoded filename possibly; decode it
$requestedName = rawurldecode($decoded);

// Try multiple path variations
$pathVariations = [
    $uploadsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $requestedName),
    $uploadsDir . DIRECTORY_SEPARATOR . basename($requestedName),
];

// If it looks like applications/ID/filename, try that too
if (preg_match('#applications/(\d+)/#', $requestedName)) {
    $parts = explode('/', $requestedName);
    foreach ($parts as $part) {
        // Try to find file in different student IDs
        if (is_numeric($part)) {
            $pathVariations[] = $uploadsDir . DIRECTORY_SEPARATOR . 'applications' . DIRECTORY_SEPARATOR . $part . DIRECTORY_SEPARATOR . basename($requestedName);
        }
    }
}

$requestedPath = null;
foreach ($pathVariations as $path) {
    $realPath = @realpath($path);
    if ($realPath && strpos($realPath, $uploadsDir) === 0 && is_file($realPath) && is_readable($realPath)) {
        $requestedPath = $realPath;
        break;
    }
}

if ($requestedPath === null) {
    // Log the requested path for debugging
    error_log("=== FILE DOWNLOAD ERROR ===");
    error_log("Requested: " . $requestedName);
    error_log("Uploads dir: " . $uploadsDir);
    error_log("Tried paths:");
    foreach ($pathVariations as $path) {
        error_log("  - " . $path . " (exists: " . (file_exists($path) ? 'yes' : 'no') . ")");
    }
    
    http_response_code(404);
    echo '<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lỗi - File Không Tìm Thấy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="alert alert-danger" role="alert">
            <h4 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Lỗi: File Không Tìm Thấy</h4>
            <p>File yêu cầu không tồn tại trên server: <strong>' . htmlspecialchars(basename($requestedName)) . '</strong></p>
            <hr>
            <p class="mb-0">
                Vui lòng liên hệ với quản trị viên để được hỗ trợ.
            </p>
        </div>
    </div>
</body>
</html>';
    exit;
}

$mime = mime_content_type($requestedPath) ?: 'application/octet-stream';
$basename = basename($requestedPath);

// Serve inline for common displayable types (pdf, images), otherwise force download
$inlineExt = ['pdf','png','jpg','jpeg','gif','webp'];
$ext = strtolower(pathinfo($basename, PATHINFO_EXTENSION));
$disposition = in_array($ext, $inlineExt) ? 'inline' : 'attachment';

header('Content-Description: File Transfer');
header('Content-Type: ' . $mime);
header('Content-Disposition: ' . $disposition . '; filename="' . rawurlencode($basename) . '"');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($requestedPath));
header('Cache-Control: public, must-revalidate, max-age=0');
header('Pragma: public');

// Output the file
readfile($requestedPath);
exit;
