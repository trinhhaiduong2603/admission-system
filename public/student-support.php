<?php
session_start();
require_once('../config/database.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$message_sent = false;
$error_message = '';

// Xử lý form gửi câu hỏi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($subject) || empty($category) || empty($message)) {
        $error_message = 'Vui lòng điền đầy đủ tất cả các trường.';
    } else {
        try {
            $db = new Database();
            $pdo = $db->getPDO();
            
            $stmt = $pdo->prepare("
                INSERT INTO support_tickets (user_id, subject, category, message, status, created_at)
                VALUES (?, ?, ?, ?, 'open', NOW())
            ");
            
            if ($stmt->execute([$_SESSION['user_id'], $subject, $category, $message])) {
                $message_sent = true;
            } else {
                $error_message = 'Lỗi khi gửi câu hỏi. Vui lòng thử lại.';
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error_message = 'Đã xảy ra lỗi. Vui lòng thử lại sau.';
        }
    }
}

// Lấy danh sách câu hỏi của người dùng
try {
    $db = new Database();
    $pdo = $db->getPDO();
    
    $stmt = $pdo->prepare("
        SELECT id, subject, category, message, status, created_at, response, responded_at
        FROM support_tickets
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $tickets = [];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hỗ Trợ - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .support-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 10px;
        }
        .faq-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .accordion-button {
            font-weight: 500;
            color: #333;
        }
        .accordion-button:not(.collapsed) {
            background-color: #e7f1ff;
            color: #667eea;
        }
        .ticket-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: white;
        }
        .ticket-item:hover {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status-open {
            background-color: #cfe2ff;
            color: #084298;
        }
        .status-replied {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status-closed {
            background-color: #f8d7da;
            color: #842029;
        }
        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .contact-info a {
            color: #fff;
            text-decoration: none;
            border-bottom: 2px solid #fff;
        }
        .contact-info a:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="dashboard-student.php">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Header -->
        <div class="support-header">
            <h1 class="mb-2">
                <i class="bi bi-question-circle me-2"></i>Trung Tâm Hỗ Trợ
            </h1>
            <p class="mb-0">Chúng tôi sẵn sàng giúp đỡ bạn. Gửi câu hỏi của bạn hoặc xem câu hỏi thường gặp</p>
        </div>

        <div class="row">
            <!-- Cột chính -->
            <div class="col-lg-8">
                <!-- Thông báo thành công -->
                <?php if ($message_sent): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>Thành công!</strong> Câu hỏi của bạn đã được gửi. Chúng tôi sẽ trả lời sớm nhất có thể.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Lỗi -->
                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error_message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Form gửi câu hỏi -->
                <div class="faq-section">
                    <h5 class="mb-4">
                        <i class="bi bi-chat-dots me-2"></i>Gửi Câu Hỏi
                    </h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="category" class="form-label">Chủ đề *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">-- Chọn chủ đề --</option>
                                <option value="application">Hồ sơ & Nộp đơn</option>
                                <option value="payment">Thanh toán & Lệ phí</option>
                                <option value="result">Kết quả xét tuyển</option>
                                <option value="document">Tài liệu & File</option>
                                <option value="account">Tài khoản & Đăng nhập</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Tiêu đề *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required placeholder="Viết tiêu đề câu hỏi">
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Chi tiết câu hỏi *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Mô tả chi tiết vấn đề của bạn..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Gửi câu hỏi
                        </button>
                    </form>
                </div>

                <!-- Danh sách câu hỏi đã gửi -->
                <?php if (!empty($tickets)): ?>
                    <div class="faq-section">
                        <h5 class="mb-4">
                            <i class="bi bi-clock-history me-2"></i>Câu Hỏi Của Bạn
                        </h5>
                        
                        <?php foreach ($tickets as $ticket): ?>
                            <div class="ticket-item">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($ticket['subject']) ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($ticket['created_at'])) ?>
                                        </small>
                                    </div>
                                    <span class="badge status-<?= $ticket['status'] ?>">
                                        <?php 
                                        $statusMap = [
                                            'open' => 'Đang chờ',
                                            'replied' => 'Đã trả lời',
                                            'closed' => 'Đã đóng'
                                        ];
                                        echo $statusMap[$ticket['status']] ?? $ticket['status'];
                                        ?>
                                    </span>
                                </div>

                                <p class="mb-2 text-muted">
                                    <strong>Danh mục:</strong> 
                                    <?php
                                    $categoryMap = [
                                        'application' => 'Hồ sơ & Nộp đơn',
                                        'payment' => 'Thanh toán & Lệ phí',
                                        'result' => 'Kết quả xét tuyển',
                                        'document' => 'Tài liệu & File',
                                        'account' => 'Tài khoản & Đăng nhập',
                                        'other' => 'Khác'
                                    ];
                                    echo $categoryMap[$ticket['category']] ?? $ticket['category'];
                                    ?>
                                </p>

                                <p class="mb-0"><?= htmlspecialchars(substr($ticket['message'], 0, 200)) ?>...</p>

                                <?php if ($ticket['response']): ?>
                                    <hr class="my-2">
                                    <div class="alert alert-info mb-0 py-2">
                                        <strong>Trả lời:</strong>
                                        <p class="mb-0 mt-2"><?= htmlspecialchars($ticket['response']) ?></p>
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Ngày trả lời: <?= date('d/m/Y H:i', strtotime($ticket['responded_at'])) ?>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- FAQ -->
                <div class="faq-section">
                    <h5 class="mb-4">
                        <i class="bi bi-question-lg me-2"></i>Câu Hỏi Thường Gặp
                    </h5>

                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Tôi quên mật khẩu, làm sao để lấy lại?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bạn có thể bấm vào link "Quên mật khẩu" trên trang đăng nhập. Hệ thống sẽ gửi hướng dẫn đặt lại mật khẩu đến email đăng ký của bạn.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Tôi có thể nộp hồ sơ bao nhiêu lần?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bạn có thể nộp nhiều hồ sơ cho các ngành khác nhau. Mỗi hồ sơ sẽ được xem xét độc lập theo quy định của nhà trường.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Nộp lệ phí sau khi được duyệt bao lâu?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bạn cần thanh toán lệ phí trong vòng 7 ngày kể từ khi hồ sơ được duyệt. Sau thời gian này, hồ sơ của bạn có thể bị hủy.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Tôi không có đủ tài liệu, có thể nộp sau không?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bạn cần nộp đầy đủ tài liệu theo yêu cầu. Nếu bạn gặp khó khăn, vui lòng liên hệ với bộ phận hỗ trợ để được tư vấn.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    Khi nào tôi sẽ biết kết quả xét tuyển?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Kết quả xét tuyển sẽ được công bố trong vòng 30 ngày kể từ khi nộp hồ sơ. Bạn sẽ nhận được thông báo qua email và có thể xem trên hệ thống.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Thông tin liên hệ -->
                <div class="contact-info">
                    <h5 class="mb-3">
                        <i class="bi bi-telephone me-2"></i>Liên Hệ Trực Tiếp
                    </h5>
                    <p class="mb-2">
                        <i class="bi bi-telephone-fill me-2"></i>
                        <a href="tel:0238888888">0238888888</a>
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-envelope-fill me-2"></i>
                        <a href="mailto:support@university.edu.vn">support@university.edu.vn</a>
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-clock-fill me-2"></i>
                        Thứ 2 - Thứ 6: 08:00 - 17:00<br>
                        <span style="margin-left: 1.5rem;">Thứ 7: 09:00 - 12:00</span>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-geo-alt-fill me-2"></i>
                        123 Đường ABC, Quận XYZ, TP.HCM
                    </p>
                </div>

                <!-- Hướng dẫn nhanh -->
                <div class="faq-section">
                    <h6 class="mb-3">
                        <i class="bi bi-lightning-charge me-2"></i>Hướng Dẫn Nhanh
                    </h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="application-form.php" class="text-decoration-none">
                                <i class="bi bi-file-earmark-plus me-2"></i>Nộp hồ sơ mới
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="view-application.php" class="text-decoration-none">
                                <i class="bi bi-file-earmark-check me-2"></i>Xem hồ sơ của tôi
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="payments.php" class="text-decoration-none">
                                <i class="bi bi-credit-card me-2"></i>Thanh toán lệ phí
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="help.php" class="text-decoration-none">
                                <i class="bi bi-book me-2"></i>Tài liệu hướng dẫn
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
