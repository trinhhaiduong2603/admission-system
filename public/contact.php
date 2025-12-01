<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Cổng thông tin Tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Tuyển sinh 2026
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Trang chủ
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="bg-light py-4 mb-4">
        <div class="container">
            <h1 class="mb-0">
                <i class="bi bi-envelope-fill text-primary me-2"></i>Liên hệ với chúng tôi
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Liên hệ</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Contact Content -->
    <div class="container mb-5">
        <div class="row">
            <!-- Contact Information -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-4">
                            <i class="bi bi-info-circle text-primary me-2"></i>Thông tin liên hệ
                        </h3>
                        
                        <div class="mb-4">
                            <h5 class="text-primary">
                                <i class="bi bi-building me-2"></i>Phòng Đào tạo
                            </h5>
                            <p class="mb-1">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <strong>Địa chỉ:</strong> Số 123, Đường Đại học, Quận 1, TP. Hồ Chí Minh
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-telephone-fill text-success me-2"></i>
                                <strong>Điện thoại:</strong> <a href="tel:02812345678">(028) 1234 5678</a>
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-envelope-fill text-primary me-2"></i>
                                <strong>Email:</strong> <a href="mailto:daotao@university.edu.vn">daotao@university.edu.vn</a>
                            </p>
                        </div>

                        <div class="mb-4">
                            <h5 class="text-primary">
                                <i class="bi bi-person-badge me-2"></i>Phòng Tuyển sinh
                            </h5>
                            <p class="mb-1">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <strong>Địa chỉ:</strong> Tòa nhà A, Tầng 2, Phòng 201
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-telephone-fill text-success me-2"></i>
                                <strong>Điện thoại:</strong> <a href="tel:02812345679">(028) 1234 5679</a>
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-envelope-fill text-primary me-2"></i>
                                <strong>Email:</strong> <a href="mailto:tuyensinh@university.edu.vn">tuyensinh@university.edu.vn</a>
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-facebook text-primary me-2"></i>
                                <strong>Facebook:</strong> <a href="#" target="_blank">fb.com/tuyensinh.university</a>
                            </p>
                        </div>

                        <div class="mb-3">
                            <h5 class="text-primary">
                                <i class="bi bi-clock-fill me-2"></i>Thời gian làm việc
                            </h5>
                            <p class="mb-1"><strong>Thứ 2 - Thứ 6:</strong> 7:30 - 11:30 | 13:30 - 17:00</p>
                            <p class="mb-1"><strong>Thứ 7:</strong> 7:30 - 11:30</p>
                            <p class="mb-0"><strong>Chủ nhật:</strong> Nghỉ</p>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Lưu ý:</strong> Trong mùa tuyển sinh (tháng 6-8), chúng tôi làm việc cả Chủ nhật để hỗ trợ thí sinh tốt nhất.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-4">
                            <i class="bi bi-send text-primary me-2"></i>Gửi câu hỏi cho chúng tôi
                        </h3>
                        
                        <form id="contactForm">
                            <div class="mb-3">
                                <label for="fullName" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="fullName" name="fullName" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">Chủ đề <span class="text-danger">*</span></label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="">-- Chọn chủ đề --</option>
                                    <option value="admissions">Tuyển sinh</option>
                                    <option value="programs">Ngành học</option>
                                    <option value="scholarships">Học bổng</option>
                                    <option value="application">Hồ sơ đăng ký</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Nội dung câu hỏi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>

                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <small>Vui lòng kiểm tra kỹ thông tin trước khi gửi. Chúng tôi sẽ phản hồi trong vòng 24-48 giờ.</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-send-fill me-2"></i>Gửi câu hỏi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-3">
                            <i class="bi bi-map text-primary me-2"></i>Bản đồ vị trí
                        </h3>
                        <div class="ratio ratio-21x9">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4948307745326!2d106.69545731528854!3d10.776889392320542!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4b3330bcc7%3A0x8f72d428b2b8cf03!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBLaG9hIGjhu41jIFThu7Egbmhpw6puIC0gxJDhuqFpIGjhu41jIFF14buRYyBnaWEgVFAuSENN!5e0!3m2!1svi!2s!4v1648123456789!5m2!1svi!2s" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy">
                            </iframe>
                        </div>
                        <p class="text-muted mt-2 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Bản đồ minh họa. Vui lòng liên hệ để biết thông tin chính xác.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-3">
                            <i class="bi bi-question-circle text-primary me-2"></i>Câu hỏi thường gặp
                        </h3>
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Làm thế nào để đăng ký xét tuyển?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Bạn có thể đăng ký trực tuyến qua hệ thống của chúng tôi. Vui lòng truy cập trang <a href="application-form.php">Đăng ký xét tuyển</a> và điền đầy đủ thông tin theo hướng dẫn.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Thời gian xét tuyển là khi nào?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Thời gian nhận hồ sơ: <strong>01/06/2026 - 31/07/2026</strong><br>
                                        Công bố kết quả: <strong>10/08/2026</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Tôi có thể theo dõi trạng thái hồ sơ ở đâu?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Sau khi đăng ký tài khoản và nộp hồ sơ, bạn có thể đăng nhập vào hệ thống và kiểm tra tại trang <a href="application-status.php">Tra cứu kết quả</a>.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0">Trường Đại học X - Cổng thông tin Tuyển sinh</p>
            <p class="mb-0">Email: tuyensinh@university.edu.vn | Hotline: (028) 1234 5678</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Contact form submission handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would typically send the form data to a server
            // For now, we'll just show a success message
            alert('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
            this.reset();
        });
    </script>
</body>
</html>
