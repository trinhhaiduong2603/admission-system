<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Các ngành đào tạo - Tuyển sinh 2026</title>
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
        <h2 class="mb-4">Các ngành đào tạo</h2>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-cpu text-primary me-2"></i>Công nghệ Thông tin</h5>
                        <p class="card-text text-muted">Chương trình đào tạo kỹ sư phần mềm, trí tuệ nhân tạo.</p>
                        <ul class="small">
                            <li>Thời gian đào tạo: 4 năm</li>
                            <li>Học phí: 15.000.000 VNĐ/năm</li>
                            <li>Điểm chuẩn dự kiến: 24-25</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-briefcase text-success me-2"></i>Quản trị Kinh doanh</h5>
                        <p class="card-text text-muted">Đào tạo chuyên gia quản trị, khởi nghiệp và quản lý.</p>
                        <ul class="small">
                            <li>Thời gian đào tạo: 4 năm</li>
                            <li>Học phí: 12.000.000 VNĐ/năm</li>
                            <li>Điểm chuẩn dự kiến: 22-23</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-lightning text-warning me-2"></i>Kỹ thuật Điện</h5>
                        <p class="card-text text-muted">Đào tạo kỹ sư điện tử, hệ thống năng lượng.</p>
                        <ul class="small">
                            <li>Thời gian đào tạo: 4 năm</li>
                            <li>Học phí: 14.000.000 VNĐ/năm</li>
                            <li>Điểm chuẩn dự kiến: 23-24</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-building text-info me-2"></i>Kỹ thuật Xây dựng</h5>
                        <p class="card-text text-muted">Chương trình đào tạo kỹ sư xây dựng dân dụng và công nghiệp.</p>
                        <ul class="small">
                            <li>Thời gian đào tạo: 5 năm</li>
                            <li>Học phí: 13.000.000 VNĐ/năm</li>
                            <li>Điểm chuẩn dự kiến: 21-22</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-hospital text-danger me-2"></i>Y khoa</h5>
                        <p class="card-text text-muted">Đào tạo bác sĩ đa khoa, chuyên khoa.</p>
                        <ul class="small">
                            <li>Thời gian đào tạo: 6 năm</li>
                            <li>Học phí: 20.000.000 VNĐ/năm</li>
                            <li>Điểm chuẩn dự kiến: 26-28</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-heart-pulse text-primary me-2"></i>Điều dưỡng</h5>
                        <p class="card-text text-muted">Đào tạo điều dưỡng viên chuyên nghiệp.</p>
                        <ul class="small">
                            <li>Thời gian đào tạo: 4 năm</li>
                            <li>Học phí: 16.000.000 VNĐ/năm</li>
                            <li>Điểm chuẩn dự kiến: 20-21</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-5">
            <h5><i class="bi bi-info-circle me-2"></i>Phương thức xét tuyển</h5>
            <ul class="mb-0">
                <li><strong>Xét tuyển theo điểm thi THPT:</strong> Sử dụng tổng điểm 3 môn thi THPT</li>
                <li><strong>Xét tuyển học bạ lớp 12:</strong> Xét điểm trung bình các môn học bạ</li>
                <li><strong>Xét tuyển thẳng:</strong> Dành cho học sinh giỏi quốc gia, khu vực</li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
