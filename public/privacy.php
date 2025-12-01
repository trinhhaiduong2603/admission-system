<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chính sách bảo mật - Cổng thông tin Tuyển sinh</title>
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
                <i class="bi bi-shield-lock-fill text-primary me-2"></i>Chính sách bảo mật
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Chính sách bảo mật</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Privacy Policy Content -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <p class="text-muted mb-4">
                            <i class="bi bi-calendar-event me-2"></i>Cập nhật lần cuối: 01/12/2025
                        </p>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Trường Đại học X cam kết bảo vệ quyền riêng tư và thông tin cá nhân của thí sinh. Chính sách này giải thích cách chúng tôi thu thập, sử dụng và bảo vệ thông tin của bạn.
                        </div>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-1-circle-fill text-primary me-2"></i>Thu thập thông tin
                        </h3>
                        <p>Chúng tôi thu thập các loại thông tin sau khi bạn sử dụng Cổng thông tin Tuyển sinh:</p>
                        <ul>
                            <li><strong>Thông tin cá nhân:</strong> Họ tên, ngày sinh, giới tính, CMND/CCCD, địa chỉ, số điện thoại, email</li>
                            <li><strong>Thông tin học vấn:</strong> Thông tin trường lớp, kết quả học tập, bằng cấp, chứng chỉ</li>
                            <li><strong>Thông tin gia đình:</strong> Thông tin người thân (nếu có), địa chỉ liên hệ</li>
                            <li><strong>Tài liệu đính kèm:</strong> Bản sao giấy tờ, ảnh chân dung, các tài liệu liên quan</li>
                            <li><strong>Thông tin kỹ thuật:</strong> Địa chỉ IP, loại trình duyệt, thời gian truy cập, cookie</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-2-circle-fill text-primary me-2"></i>Mục đích sử dụng thông tin
                        </h3>
                        <p>Thông tin của bạn được sử dụng cho các mục đích sau:</p>
                        <ul>
                            <li>Xử lý hồ sơ đăng ký xét tuyển và đánh giá năng lực ứng viên</li>
                            <li>Liên hệ, thông báo kết quả tuyển sinh và các thông tin liên quan</li>
                            <li>Quản lý hồ sơ sinh viên sau khi trúng tuyển</li>
                            <li>Thống kê, phân tích để cải thiện chất lượng dịch vụ</li>
                            <li>Tuân thủ các quy định pháp luật và yêu cầu của cơ quan có thẩm quyền</li>
                            <li>Gửi thông tin về các chương trình học bổng, sự kiện của trường (nếu bạn đồng ý)</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-3-circle-fill text-primary me-2"></i>Bảo vệ thông tin
                        </h3>
                        <p>Chúng tôi áp dụng các biện pháp bảo mật kỹ thuật và tổ chức để bảo vệ thông tin của bạn:</p>
                        <ul>
                            <li><strong>Mã hóa dữ liệu:</strong> Sử dụng SSL/TLS để mã hóa dữ liệu truyền tải</li>
                            <li><strong>Quản lý truy cập:</strong> Chỉ nhân viên được ủy quyền mới có quyền truy cập thông tin</li>
                            <li><strong>Hệ thống bảo mật:</strong> Tường lửa, phần mềm diệt virus, và giám sát bảo mật 24/7</li>
                            <li><strong>Sao lưu dữ liệu:</strong> Định kỳ sao lưu để phòng ngừa mất mát dữ liệu</li>
                            <li><strong>Đào tạo nhân viên:</strong> Đào tạo về bảo mật thông tin và quyền riêng tư</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-4-circle-fill text-primary me-2"></i>Chia sẻ thông tin
                        </h3>
                        <p>Chúng tôi không bán hoặc cho thuê thông tin cá nhân của bạn. Thông tin có thể được chia sẻ trong các trường hợp:</p>
                        <ul>
                            <li><strong>Bộ Giáo dục và Đào tạo:</strong> Báo cáo theo quy định về tuyển sinh</li>
                            <li><strong>Cơ quan nhà nước:</strong> Khi có yêu cầu hợp pháp từ cơ quan có thẩm quyền</li>
                            <li><strong>Đối tác tin cậy:</strong> Các đơn vị hỗ trợ kỹ thuật (với thỏa thuận bảo mật)</li>
                            <li><strong>Trường hợp đặc biệt:</strong> Bảo vệ quyền lợi của trường hoặc ngăn chặn hành vi gian lận</li>
                        </ul>
                        <p class="text-muted">
                            <i class="bi bi-exclamation-triangle me-1"></i>Chúng tôi yêu cầu các bên nhận thông tin tuân thủ nghiêm ngặt chính sách bảo mật.
                        </p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-5-circle-fill text-primary me-2"></i>Quyền của thí sinh
                        </h3>
                        <p>Bạn có các quyền sau đối với thông tin cá nhân của mình:</p>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="bi bi-eye-fill text-primary me-2"></i>Quyền truy cập
                                        </h5>
                                        <p class="card-text mb-0">Xem và kiểm tra thông tin cá nhân đã cung cấp</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="bi bi-pencil-fill text-success me-2"></i>Quyền chỉnh sửa
                                        </h5>
                                        <p class="card-text mb-0">Yêu cầu cập nhật hoặc sửa đổi thông tin không chính xác</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="bi bi-trash-fill text-danger me-2"></i>Quyền xóa
                                        </h5>
                                        <p class="card-text mb-0">Yêu cầu xóa thông tin (trong phạm vi luật pháp cho phép)</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="bi bi-x-circle-fill text-warning me-2"></i>Quyền từ chối
                                        </h5>
                                        <p class="card-text mb-0">Từ chối nhận thông tin quảng cáo, marketing</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-6-circle-fill text-primary me-2"></i>Cookie và công nghệ theo dõi
                        </h3>
                        <p>Website sử dụng cookie để cải thiện trải nghiệm người dùng:</p>
                        <ul>
                            <li><strong>Cookie cần thiết:</strong> Duy trì phiên đăng nhập, lưu trữ tùy chọn ngôn ngữ</li>
                            <li><strong>Cookie phân tích:</strong> Thu thập thông tin về cách sử dụng website (Google Analytics)</li>
                            <li><strong>Cookie chức năng:</strong> Ghi nhớ tùy chọn và cải thiện tính năng</li>
                        </ul>
                        <p>Bạn có thể quản lý cookie thông qua cài đặt trình duyệt của mình.</p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-7-circle-fill text-primary me-2"></i>Lưu trữ thông tin
                        </h3>
                        <p>Thông tin của bạn được lưu trữ theo quy định:</p>
                        <ul>
                            <li>Hồ sơ xét tuyển: Lưu trữ tối thiểu 05 năm theo quy định của Bộ Giáo dục</li>
                            <li>Thông tin sinh viên trúng tuyển: Lưu trữ vĩnh viễn trong hệ thống quản lý</li>
                            <li>Dữ liệu kỹ thuật: Lưu trữ 12 tháng cho mục đích bảo mật và phân tích</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-8-circle-fill text-primary me-2"></i>Liên kết bên thứ ba
                        </h3>
                        <p>Website có thể chứa liên kết đến các trang web bên thứ ba. Chúng tôi không chịu trách nhiệm về chính sách bảo mật của các trang web đó. Vui lòng đọc kỹ chính sách của họ trước khi cung cấp thông tin.</p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-9-circle-fill text-primary me-2"></i>Thay đổi chính sách
                        </h3>
                        <p>Chúng tôi có thể cập nhật chính sách bảo mật định kỳ. Mọi thay đổi quan trọng sẽ được thông báo qua:</p>
                        <ul>
                            <li>Email đến địa chỉ bạn đã đăng ký</li>
                            <li>Thông báo trên website</li>
                            <li>Tin nhắn trong hệ thống khi đăng nhập</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-telephone-fill text-primary me-2"></i>Liên hệ
                        </h3>
                        <div class="alert alert-primary">
                            <p class="mb-2">Nếu bạn có câu hỏi hoặc thắc mắc về chính sách bảo mật, vui lòng liên hệ:</p>
                            <ul class="mb-0">
                                <li><strong>Email:</strong> privacy@university.edu.vn</li>
                                <li><strong>Điện thoại:</strong> (028) 1234 5678</li>
                                <li><strong>Địa chỉ:</strong> Phòng Đào tạo, Trường Đại học X</li>
                            </ul>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary">
                                <i class="bi bi-house-door me-2"></i>Quay về Trang chủ
                            </a>
                            <a href="terms.php" class="btn btn-outline-primary">
                                <i class="bi bi-file-text me-2"></i>Điều khoản sử dụng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container text-center">
            <p class="mb-2">Trường Đại học X - Cổng thông tin Tuyển sinh</p>
            <p class="mb-2">
                <a href="privacy.php" class="text-white text-decoration-none me-3">Chính sách bảo mật</a>
                <a href="terms.php" class="text-white text-decoration-none">Điều khoản sử dụng</a>
            </p>
            <p class="mb-0 text-muted small">Email: tuyensinh@university.edu.vn | Hotline: (028) 1234 5678</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
