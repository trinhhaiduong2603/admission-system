<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Điều khoản sử dụng - Cổng thông tin Tuyển sinh</title>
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
                <i class="bi bi-file-text-fill text-primary me-2"></i>Điều khoản sử dụng
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Điều khoản sử dụng</li>
                </ol>
            </nav>
        </div>
    </nav>

    <!-- Terms Content -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <p class="text-muted mb-4">
                            <i class="bi bi-calendar-event me-2"></i>Cập nhật lần cuối: 01/12/2025
                        </p>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Vui lòng đọc kỹ các điều khoản sử dụng trước khi sử dụng Cổng thông tin Tuyển sinh. Việc sử dụng hệ thống đồng nghĩa với việc bạn chấp nhận các điều khoản này.
                        </div>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-1-circle-fill text-primary me-2"></i>Chấp nhận điều khoản
                        </h3>
                        <p>Khi truy cập và sử dụng Cổng thông tin Tuyển sinh của Trường Đại học X ("chúng tôi", "của chúng tôi"), bạn đồng ý tuân thủ và bị ràng buộc bởi các điều khoản và điều kiện sau đây.</p>
                        <p>Nếu bạn không đồng ý với bất kỳ phần nào của các điều khoản này, vui lòng không sử dụng hệ thống.</p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-2-circle-fill text-primary me-2"></i>Đăng ký tài khoản
                        </h3>
                        <p>Để sử dụng các tính năng của hệ thống, bạn cần:</p>
                        <ul>
                            <li>Cung cấp thông tin chính xác, đầy đủ và cập nhật</li>
                            <li>Duy trì bảo mật mật khẩu và thông tin đăng nhập</li>
                            <li>Thông báo ngay cho chúng tôi nếu phát hiện truy cập trái phép</li>
                            <li>Chịu trách nhiệm về mọi hoạt động dưới tài khoản của bạn</li>
                            <li>Đảm bảo đủ 18 tuổi hoặc có sự đồng ý của phụ huynh/người giám hộ</li>
                        </ul>
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle-fill me-2"></i>
                            <strong>Nghiêm cấm:</strong> Tạo nhiều tài khoản, sử dụng thông tin giả mạo, hoặc chia sẻ tài khoản cho người khác.
                        </div>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-3-circle-fill text-primary me-2"></i>Sử dụng hệ thống
                        </h3>
                        <p>Khi sử dụng hệ thống, bạn cam kết:</p>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-success text-white h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="bi bi-check-circle-fill me-2"></i>Được phép
                                        </h5>
                                        <ul class="mb-0">
                                            <li>Nộp hồ sơ xét tuyển trung thực</li>
                                            <li>Tra cứu thông tin của chính mình</li>
                                            <li>Liên hệ hỗ trợ khi cần thiết</li>
                                            <li>Cập nhật thông tin cá nhân</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-danger text-white h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="bi bi-x-circle-fill me-2"></i>Nghiêm cấm
                                        </h5>
                                        <ul class="mb-0">
                                            <li>Tấn công, hack vào hệ thống</li>
                                            <li>Gửi mã độc, virus, spam</li>
                                            <li>Cung cấp thông tin sai lệch</li>
                                            <li>Truy cập dữ liệu người khác</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-4-circle-fill text-primary me-2"></i>Nội dung và tài liệu
                        </h3>
                        <p><strong>Nội dung bạn cung cấp:</strong></p>
                        <ul>
                            <li>Bạn giữ quyền sở hữu đối với nội dung bạn tải lên</li>
                            <li>Bạn cấp cho chúng tôi quyền sử dụng nội dung cho mục đích tuyển sinh</li>
                            <li>Bạn đảm bảo có quyền hợp pháp đối với mọi nội dung đã tải lên</li>
                            <li>Bạn chịu trách nhiệm về tính chính xác của thông tin</li>
                        </ul>
                        <p><strong>Nội dung của chúng tôi:</strong></p>
                        <ul>
                            <li>Tất cả nội dung trên website thuộc quyền sở hữu của Trường Đại học X</li>
                            <li>Không được sao chép, phân phối mà không có sự cho phép</li>
                            <li>Được phép chia sẻ thông tin tuyển sinh cho mục đích cá nhân</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-5-circle-fill text-primary me-2"></i>Quy trình xét tuyển
                        </h3>
                        <p>Về việc nộp hồ sơ và xét tuyển:</p>
                        <ul>
                            <li><strong>Thời hạn:</strong> Hồ sơ phải được nộp trong thời gian quy định (01/06/2026 - 31/07/2026)</li>
                            <li><strong>Tính chính xác:</strong> Mọi thông tin phải chính xác và có thể xác minh</li>
                            <li><strong>Tài liệu:</strong> Tải lên đúng định dạng và đầy đủ tài liệu theo yêu cầu</li>
                            <li><strong>Kết quả:</strong> Quyết định tuyển sinh là quyết định cuối cùng của nhà trường</li>
                            <li><strong>Khiếu nại:</strong> Mọi khiếu nại phải được gửi trong vòng 15 ngày sau khi công bố kết quả</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-6-circle-fill text-primary me-2"></i>Trách nhiệm và miễn trừ
                        </h3>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Trách nhiệm của Nhà trường</th>
                                        <th>Trách nhiệm của Thí sinh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <ul class="mb-0">
                                                <li>Cung cấp hệ thống ổn định, bảo mật</li>
                                                <li>Xử lý hồ sơ công bằng, minh bạch</li>
                                                <li>Bảo mật thông tin cá nhân</li>
                                                <li>Hỗ trợ kỹ thuật trong giờ hành chính</li>
                                            </ul>
                                        </td>
                                        <td>
                                            <ul class="mb-0">
                                                <li>Kiểm tra thông tin trước khi nộp</li>
                                                <li>Chuẩn bị tài liệu đầy đủ, đúng hạn</li>
                                                <li>Bảo mật thông tin đăng nhập</li>
                                                <li>Tuân thủ quy chế tuyển sinh</li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Chúng tôi không chịu trách nhiệm cho việc gián đoạn dịch vụ do sự cố kỹ thuật, thiên tai, hoặc các yếu tố bất khả kháng.
                        </p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-7-circle-fill text-primary me-2"></i>Chấm dứt sử dụng
                        </h3>
                        <p>Chúng tôi có quyền tạm ngưng hoặc chấm dứt quyền truy cập của bạn nếu:</p>
                        <ul>
                            <li>Vi phạm bất kỳ điều khoản nào trong tài liệu này</li>
                            <li>Cung cấp thông tin sai lệch hoặc gian lận</li>
                            <li>Có hành vi gây hại đến hệ thống hoặc người dùng khác</li>
                            <li>Theo yêu cầu của cơ quan nhà nước có thẩm quyền</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-8-circle-fill text-primary me-2"></i>Giới hạn trách nhiệm
                        </h3>
                        <p>Trong phạm vi luật pháp cho phép:</p>
                        <ul>
                            <li>Chúng tôi không chịu trách nhiệm về thiệt hại gián tiếp, ngẫu nhiên, hoặc hậu quả</li>
                            <li>Trách nhiệm tối đa của chúng tôi không vượt quá lệ phí xét tuyển bạn đã thanh toán</li>
                            <li>Hệ thống được cung cấp "nguyên trạng" không có bảo đảm cụ thể nào</li>
                        </ul>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-9-circle-fill text-primary me-2"></i>Luật áp dụng
                        </h3>
                        <p>Các điều khoản này được điều chỉnh bởi:</p>
                        <ul>
                            <li>Pháp luật nước Cộng hòa Xã hội Chủ nghĩa Việt Nam</li>
                            <li>Quy chế tuyển sinh của Bộ Giáo dục và Đào tạo</li>
                            <li>Quy định nội bộ của Trường Đại học X</li>
                        </ul>
                        <p>Mọi tranh chấp sẽ được giải quyết thông qua thương lượng. Nếu không đạt được thỏa thuận, tranh chấp sẽ được giải quyết tại Tòa án có thẩm quyền tại TP. Hồ Chí Minh.</p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-arrow-clockwise text-primary me-2"></i>Thay đổi điều khoản
                        </h3>
                        <p>Chúng tôi có quyền cập nhật các điều khoản này bất cứ lúc nào. Những thay đổi quan trọng sẽ được thông báo qua:</p>
                        <ul>
                            <li>Thông báo nổi bật trên trang chủ</li>
                            <li>Email đến địa chỉ đã đăng ký</li>
                            <li>Tin nhắn trong hệ thống</li>
                        </ul>
                        <p>Việc tiếp tục sử dụng hệ thống sau khi có thay đổi đồng nghĩa với việc bạn chấp nhận điều khoản mới.</p>

                        <h3 class="mt-4 mb-3">
                            <i class="bi bi-telephone-fill text-primary me-2"></i>Thông tin liên hệ
                        </h3>
                        <div class="alert alert-primary">
                            <p class="mb-2">Nếu có câu hỏi về Điều khoản sử dụng, vui lòng liên hệ:</p>
                            <ul class="mb-0">
                                <li><strong>Phòng Đào tạo - Trường Đại học X</strong></li>
                                <li><strong>Địa chỉ:</strong> Số 123, Đường Đại học, Quận 1, TP. Hồ Chí Minh</li>
                                <li><strong>Email:</strong> tuyensinh@university.edu.vn</li>
                                <li><strong>Điện thoại:</strong> (028) 1234 5678</li>
                            </ul>
                        </div>

                        <div class="card bg-light mt-4">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-check2-square text-success me-2"></i>Xác nhận
                                </h5>
                                <p class="mb-0">
                                    Bằng việc sử dụng Cổng thông tin Tuyển sinh, bạn xác nhận rằng đã đọc, hiểu và đồng ý tuân thủ tất cả các điều khoản và điều kiện được nêu trong tài liệu này.
                                </p>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary">
                                <i class="bi bi-house-door me-2"></i>Quay về Trang chủ
                            </a>
                            <a href="privacy.php" class="btn btn-outline-primary">
                                <i class="bi bi-shield-lock me-2"></i>Chính sách bảo mật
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
