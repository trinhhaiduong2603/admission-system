<?php
session_start();
require_once('../config/database.php');

// Redirect nếu chưa đăng nhập
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Danh sách câu hỏi thường gặp
$faqs = [
    [
        'question' => 'Làm thế nào để nộp hồ sơ xét tuyển?',
        'answer' => 'Để nộp hồ sơ xét tuyển, bạn cần:<br>
                    1. Đăng nhập vào tài khoản<br>
                    2. Chọn "Nộp hồ sơ" từ dashboard<br>
                    3. Điền đầy đủ thông tin trong form<br>
                    4. Tải lên các giấy tờ cần thiết<br>
                    5. Kiểm tra lại thông tin và nhấn "Nộp hồ sơ"'
    ],
    [
        'question' => 'Tôi cần những giấy tờ gì để xét tuyển?',
        'answer' => 'Các giấy tờ cần thiết bao gồm:<br>
                    - Học bạ THPT (bản scan)<br>
                    - Bằng tốt nghiệp THPT hoặc Giấy chứng nhận tốt nghiệp tạm thời<br>
                    - CMND/CCCD (bản scan)<br>
                    - Ảnh 3x4 chụp trong vòng 6 tháng<br>
                    - Các giấy tờ ưu tiên (nếu có)'
    ],
    [
        'question' => 'Làm sao để thanh toán lệ phí xét tuyển?',
        'answer' => 'Bạn có thể thanh toán lệ phí xét tuyển qua các hình thức:<br>
                    1. Chuyển khoản ngân hàng<br>
                    2. Ví điện tử MoMo<br>
                    3. VNPay QR<br>
                    Sau khi nộp hồ sơ, hệ thống sẽ hướng dẫn bạn đến trang thanh toán.'
    ],
    [
        'question' => 'Tôi có thể chỉnh sửa hồ sơ sau khi đã nộp không?',
        'answer' => 'Bạn chỉ có thể chỉnh sửa hồ sơ khi hồ sơ chưa được duyệt. Nếu hồ sơ đã được duyệt và bạn cần thay đổi thông tin, vui lòng liên hệ với phòng tuyển sinh để được hướng dẫn.'
    ],
    [
        'question' => 'Làm sao để biết kết quả xét tuyển?',
        'answer' => 'Kết quả xét tuyển sẽ được thông báo qua:<br>
                    1. Email đăng ký của bạn<br>
                    2. Tin nhắn SMS (nếu có đăng ký)<br>
                    3. Trực tiếp trên hệ thống (phần "Kết quả xét tuyển")<br>
                    Bạn có thể theo dõi trạng thái hồ sơ trong phần Dashboard của mình.'
    ]
];

// Thông tin liên hệ hỗ trợ
$supportInfo = [
    'phone' => '1900 1234',
    'email' => 'tuyensinh@example.edu.vn',
    'facebook' => 'fb.com/tuyensinh.example',
    'zalo' => 'zalo.me/tuyensinh.example',
    'address' => 'Phòng Tuyển sinh - Tầng 1, Nhà A1, Số 1 Đại Cồ Việt, Hà Nội',
    'working_hours' => 'Thứ 2 - Thứ 6: 8:00 - 17:00'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trợ giúp - Hệ thống tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .help-section { background: #fff; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); margin-bottom: 1rem; }
        .faq-item { border: none; background: transparent; }
        .faq-item .accordion-button:not(.collapsed) {
            background-color: #f8f9fa;
            color: #0d6efd;
        }
        .contact-icon {
            width: 48px;
            height: 48px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        .quick-guide-card {
            transition: transform 0.2s;
            cursor: pointer;
        }
        .quick-guide-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard-student.php">
                            <i class="bi bi-house-fill me-1"></i>Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h3 class="mb-4">
            <i class="bi bi-question-circle me-2"></i>Trung tâm trợ giúp
        </h3>

        <!-- Hướng dẫn nhanh -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card quick-guide-card h-100" onclick="document.getElementById('faq-1').click()">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-text display-4 text-primary mb-3"></i>
                        <h5>Nộp hồ sơ</h5>
                        <p class="text-muted mb-0">Hướng dẫn quy trình nộp hồ sơ</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card quick-guide-card h-100" onclick="document.getElementById('faq-3').click()">
                    <div class="card-body text-center">
                        <i class="bi bi-credit-card display-4 text-success mb-3"></i>
                        <h5>Thanh toán</h5>
                        <p class="text-muted mb-0">Các hình thức thanh toán lệ phí</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card quick-guide-card h-100" onclick="document.getElementById('faq-5').click()">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle display-4 text-info mb-3"></i>
                        <h5>Kết quả</h5>
                        <p class="text-muted mb-0">Cách xem kết quả xét tuyển</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- FAQ Section -->
            <div class="col-md-8">
                <div class="help-section">
                    <h4 class="mb-4">Câu hỏi thường gặp</h4>
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($faqs as $index => $faq): ?>
                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#faq-<?php echo $index + 1; ?>"
                                            id="faq-<?php echo $index + 1; ?>">
                                        <?php echo htmlspecialchars($faq['question']); ?>
                                    </button>
                                </h2>
                                <div id="faq-<?php echo $index + 1; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <?php echo $faq['answer']; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-md-4">
                <div class="help-section">
                    <h4 class="mb-4">Thông tin liên hệ</h4>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="contact-icon">
                            <i class="bi bi-telephone text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Hotline</h6>
                            <p class="mb-0"><?php echo $supportInfo['phone']; ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="contact-icon">
                            <i class="bi bi-envelope text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Email</h6>
                            <p class="mb-0"><?php echo $supportInfo['email']; ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="contact-icon">
                            <i class="bi bi-facebook text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Facebook</h6>
                            <p class="mb-0"><?php echo $supportInfo['facebook']; ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="contact-icon">
                            <i class="bi bi-chat-dots text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Zalo</h6>
                            <p class="mb-0"><?php echo $supportInfo['zalo']; ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Địa chỉ</h6>
                            <p class="mb-0"><?php echo $supportInfo['address']; ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="contact-icon">
                            <i class="bi bi-clock text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Giờ làm việc</h6>
                            <p class="mb-0"><?php echo $supportInfo['working_hours']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>