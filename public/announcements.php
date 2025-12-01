<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo - Tuyển sinh 2026</title>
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
        <h2 class="mb-4"><i class="bi bi-megaphone me-2"></i>Tin tức & Thông báo</h2>
        
        <div class="list-group">
            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Hướng dẫn chi tiết điền hồ sơ</h5>
                    <small class="text-muted">28/05/2026</small>
                </div>
                <p class="mb-1">Nhà trường hướng dẫn chi tiết các bước điền hồ sơ trực tuyến. Thí sinh vui lòng đọc kỹ trước khi nộp hồ sơ.</p>
                <a href="guide.php" class="small">Xem chi tiết →</a>
            </div>

            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Danh sách hồ sơ hợp lệ đợt 1</h5>
                    <small class="text-muted">02/06/2026</small>
                </div>
                <p class="mb-1">Công bố danh sách thí sinh có hồ sơ hợp lệ trong đợt xét tuyển thứ nhất.</p>
                <small class="text-info"><i class="bi bi-info-circle me-1"></i>Thí sinh kiểm tra bằng cách đăng nhập vào tài khoản</small>
            </div>

            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Thông báo lịch phỏng vấn</h5>
                    <small class="text-muted">15/06/2026</small>
                </div>
                <p class="mb-1">Lịch phỏng vấn cho các ngành Y khoa, Điều dưỡng sẽ được tổ chức vào ngày 25-27/06/2026.</p>
                <small class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Chỉ áp dụng cho một số ngành đặc thù</small>
            </div>

            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Cập nhật điểm chuẩn năm trước</h5>
                    <small class="text-muted">10/05/2026</small>
                </div>
                <p class="mb-1">Điểm chuẩn các ngành năm 2025 để thí sinh tham khảo.</p>
                <small>Công nghệ TT: 24.5 | Quản trị KD: 22.0 | Y khoa: 27.5</small>
            </div>

            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Học bổng toàn phần cho thí sinh xuất sắc</h5>
                    <small class="text-muted">01/05/2026</small>
                </div>
                <p class="mb-1">Nhà trường trao 10 suất học bổng toàn phần cho thí sinh có điểm thi cao nhất.</p>
                <small class="text-success"><i class="bi bi-trophy me-1"></i>Giá trị: 100% học phí toàn khóa</small>
            </div>

            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Ngày hội tư vấn tuyển sinh</h5>
                    <small class="text-muted">15/04/2026</small>
                </div>
                <p class="mb-1">Sự kiện tư vấn trực tiếp tại trường vào ngày 20/04/2026. Tất cả thí sinh và phụ huynh được mời tham dự.</p>
                <small>Địa điểm: Hội trường A - Cơ sở 1</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
