<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hướng dẫn nộp hồ sơ - Tuyển sinh 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Tuyển sinh 2026
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4"><i class="bi bi-info-circle me-2"></i>Hướng dẫn nộp hồ sơ</h2>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Các bước nộp hồ sơ trực tuyến</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6 class="text-primary"><i class="bi bi-1-circle-fill me-2"></i>Bước 1: Đăng ký tài khoản</h6>
                            <ul class="small">
                                <li>Truy cập trang chủ và nhấn nút "Đăng ký"</li>
                                <li>Điền đầy đủ thông tin: Họ tên, Email, Số điện thoại</li>
                                <li>Tạo mật khẩu mạnh (tối thiểu 6 ký tự)</li>
                                <li>Xác nhận email để kích hoạt tài khoản</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-success"><i class="bi bi-2-circle-fill me-2"></i>Bước 2: Đăng nhập và điền thông tin</h6>
                            <ul class="small">
                                <li>Đăng nhập bằng email và mật khẩu đã tạo</li>
                                <li>Chọn "Nộp hồ sơ" từ dashboard</li>
                                <li>Điền đầy đủ thông tin cá nhân và học vấn</li>
                                <li>Chọn ngành đăng ký và phương thức xét tuyển</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-warning"><i class="bi bi-3-circle-fill me-2"></i>Bước 3: Upload hồ sơ</h6>
                            <p class="small text-muted">Chuẩn bị các file sau (định dạng PDF, JPG, PNG, tối đa 5MB/file):</p>
                            <ul class="small">
                                <li><strong>Học bạ THPT</strong> (bắt buộc) - Bản scan có công chứng</li>
                                <li><strong>Giấy khai sinh</strong> (bắt buộc) - Bản scan rõ nét</li>
                                <li><strong>Ảnh thẻ 3x4</strong> (bắt buộc) - Chụp trong vòng 6 tháng</li>
                                <li><strong>Giấy khám sức khỏe</strong> (không bắt buộc)</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-info"><i class="bi bi-4-circle-fill me-2"></i>Bước 4: Xác nhận và nộp</h6>
                            <ul class="small">
                                <li>Kiểm tra kỹ tất cả thông tin đã điền</li>
                                <li>Đọc và đồng ý với điều khoản</li>
                                <li>Nhấn nút "Nộp hồ sơ"</li>
                                <li>Lưu lại mã hồ sơ để tra cứu</li>
                            </ul>
                        </div>

                        <div>
                            <h6 class="text-danger"><i class="bi bi-5-circle-fill me-2"></i>Bước 5: Theo dõi kết quả</h6>
                            <ul class="small mb-0">
                                <li>Đăng nhập vào tài khoản để xem trạng thái hồ sơ</li>
                                <li>Nhận thông báo qua email khi có cập nhật</li>
                                <li>Kiểm tra kết quả xét tuyển vào ngày công bố</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Lưu ý quan trọng</h5>
                    </div>
                    <div class="card-body">
                        <ul class="small mb-0">
                            <li>Hồ sơ phải hoàn chỉnh và chính xác 100%</li>
                            <li>File upload phải rõ ràng, không bị mờ hoặc lỗi</li>
                            <li>Một thí sinh chỉ được nộp tối đa 3 nguyện vọng</li>
                            <li>Không thể chỉnh sửa hồ sơ sau khi đã nộp</li>
                            <li>Liên hệ hotline 1900xxxx nếu gặp vấn đề kỹ thuật</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-question-circle me-2"></i>Câu hỏi thường gặp</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Tôi có thể nộp hồ sơ giấy không?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body small">
                                        Năm 2026, nhà trường chỉ nhận hồ sơ trực tuyến. Mọi thí sinh phải đăng ký qua website.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Tôi quên mật khẩu thì làm sao?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body small">
                                        Nhấn "Quên mật khẩu" ở trang đăng nhập và làm theo hướng dẫn gửi về email.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        File upload bị lỗi phải làm sao?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body small">
                                        Kiểm tra dung lượng file (tối đa 5MB), định dạng (PDF/JPG/PNG), và kết nối internet. Nếu vẫn lỗi, liên hệ hotline hỗ trợ.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="application-form.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-send me-2"></i>Bắt đầu nộp hồ sơ ngay
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
