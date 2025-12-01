<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Học phí & Học bổng - Tuyển sinh 2026</title>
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
        <h2 class="mb-4"><i class="bi bi-gift me-2"></i>Học phí & Học bổng</h2>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Học phí các ngành</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ngành học</th>
                                    <th class="text-end">Học phí/năm</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Y khoa</td>
                                    <td class="text-end">20.000.000 VNĐ</td>
                                </tr>
                                <tr>
                                    <td>Điều dưỡng</td>
                                    <td class="text-end">16.000.000 VNĐ</td>
                                </tr>
                                <tr>
                                    <td>Công nghệ Thông tin</td>
                                    <td class="text-end">15.000.000 VNĐ</td>
                                </tr>
                                <tr>
                                    <td>Kỹ thuật Điện</td>
                                    <td class="text-end">14.000.000 VNĐ</td>
                                </tr>
                                <tr>
                                    <td>Kỹ thuật Xây dựng</td>
                                    <td class="text-end">13.000.000 VNĐ</td>
                                </tr>
                                <tr>
                                    <td>Quản trị Kinh doanh</td>
                                    <td class="text-end">12.000.000 VNĐ</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="alert alert-warning small mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Học phí có thể thay đổi theo quyết định của Nhà trường
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Các loại học bổng</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6><i class="bi bi-trophy text-warning me-2"></i>Học bổng Học lực xuất sắc</h6>
                            <ul class="small">
                                <li>Giá trị: 100% học phí (toàn khóa)</li>
                                <li>Điều kiện: Điểm thi THPT ≥ 28/30</li>
                                <li>Số lượng: 10 suất</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h6><i class="bi bi-award text-primary me-2"></i>Học bổng Khuyến khích học tập</h6>
                            <ul class="small">
                                <li>Giá trị: 50% học phí (năm đầu)</li>
                                <li>Điều kiện: Điểm thi THPT ≥ 25/30</li>
                                <li>Số lượng: 50 suất</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h6><i class="bi bi-heart text-danger me-2"></i>Học bổng Chính sách xã hội</h6>
                            <ul class="small">
                                <li>Giá trị: 30-50% học phí</li>
                                <li>Điều kiện: Con em gia đình chính sách, vùng khó khăn</li>
                                <li>Số lượng: Không giới hạn (theo quy định)</li>
                            </ul>
                        </div>

                        <div>
                            <h6><i class="bi bi-people text-info me-2"></i>Học bổng Doanh nghiệp</h6>
                            <ul class="small mb-0">
                                <li>Giá trị: Thay đổi theo từng doanh nghiệp</li>
                                <li>Điều kiện: Cam kết làm việc sau tốt nghiệp</li>
                                <li>Liên hệ: Phòng Quan hệ Doanh nghiệp</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Hỗ trợ tài chính khác</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-clock text-primary me-2"></i>Trả góp học phí</h6>
                        <p class="small text-muted mb-0">Hỗ trợ trả góp học phí theo học kỳ hoặc theo tháng. Không lãi suất trong năm đầu tiên.</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-briefcase text-success me-2"></i>Việc làm thêm</h6>
                        <p class="small text-muted mb-0">Giới thiệu việc làm thêm tại trường và doanh nghiệp đối tác. Thu nhập 3-5 triệu/tháng.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
