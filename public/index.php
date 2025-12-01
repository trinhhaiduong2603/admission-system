<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cổng thông tin Tuyển sinh Đại học X 2026</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
        <style>
            :root{--primary:#0d6efd;--accent:#1976d2;--muted:#6c757d}
            body{font-family:'Roboto',sans-serif;background-image: url('assets/bg-mint.jpg');background-size:cover;background-position:center center; background-repeat:no-repeat; color:#213547;}
            /* Fallback gradient if image missing */
            body:before{content:"";position:fixed;inset:0;z-index:-1;background:linear-gradient(120deg,#dff6f0 0%, #c9efe6 40%, #eafbf9 100%);opacity:1}
            .site-header{background:#fff;border-bottom:1px solid #eef3f8;position:sticky;top:0;z-index:1030}
            .site-logo{display:flex;align-items:center;gap:.6rem;font-weight:700;color:var(--accent)}
            .hero{background:linear-gradient(90deg, rgba(255,255,255,0.75), rgba(255,255,255,0.6));padding:3.5rem 0}
            .hero .headline{font-size:2.1rem;font-weight:700;color:#07203a}
            .cta-primary{background:var(--primary);border:none}
            .timeline .step{background:#fff;border-radius:12px;padding:1rem;border:1px solid #eef3f8}
            .card-grid .card{border-radius:12px}
            .program-card img{height:140px;object-fit:cover;border-top-left-radius:12px;border-top-right-radius:12px}
            .how-steps .step{display:flex;gap:1rem;align-items:flex-start}
            footer.site-footer{background:#0b1b2b;color:#cfe8ff;padding:2rem 0;margin-top:2rem}
            @media(max-width:767px){.hero{padding:2rem 0}.hero .headline{font-size:1.5rem}}
        </style>
    </head>
    <body>

        <!-- Header -->
        <header class="site-header shadow-sm">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light p-3">
                    <a class="site-logo navbar-brand" href="#">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="logo" width="40" height="40">
                        <div>
                            <div style="font-size:1rem">Đại học X</div>
                            <div style="font-size:0.85rem;color:var(--muted)">Cổng thông tin Tuyển sinh 2026</div>
                        </div>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="mainNav">
                        <ul class="navbar-nav ms-auto align-items-lg-center">
                            <li class="nav-item"><a class="nav-link" href="#home">Trang chủ</a></li>
                            <li class="nav-item"><a class="nav-link" href="announcements.php">Thông báo</a></li>
                            <li class="nav-item"><a class="nav-link" href="programs.php">Các ngành đào tạo</a></li>
                            <li class="nav-item"><a class="nav-link" href="guide.php">Hướng dẫn</a></li>
                            <li class="nav-item"><a class="nav-link" href="contact.php">Liên hệ / FAQ</a></li>
                            <li class="nav-item ms-3 d-flex gap-2">
                                <a href="login.php" class="btn btn-outline-primary">Đăng nhập</a>
                                <a href="register.php" class="btn btn-primary text-white">Đăng ký</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Hero -->
        <section id="home" class="hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <h1 class="headline">Mở Cổng Đăng ký Xét tuyển Trực tuyến 2026</h1>
                        <p class="lead text-muted">Nộp hồ sơ nhanh chóng, theo dõi tiến trình, và nhận kết quả chính xác từ hệ thống.</p>
                        <div class="d-flex gap-3 mt-3">
                            <a href="application-form.php" class="btn btn-lg btn-primary cta-primary">Nộp hồ sơ ngay</a>
                            <a href="guide.php" class="btn btn-lg btn-outline-secondary">Tìm hiểu thêm</a>
                        </div>
                    </div>
                    <div class="col-lg-5 mt-4 mt-lg-0">
                        <div class="ratio ratio-16x9 rounded shadow-sm overflow-hidden">
                            <img src="assets/images/banner.jpg" alt="banner" class="w-100 h-100" style="object-fit:cover">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key info: timeline + quick cards -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <h4 class="mb-3">Mốc thời gian quan trọng</h4>
                        <div class="d-flex flex-column gap-3 timeline">
                            <div class="step d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Ngày bắt đầu nhận hồ sơ</strong>
                                    <div class="text-muted">01/06/2026</div>
                                </div>
                                <span class="badge bg-success">Đang mở</span>
                            </div>
                            <div class="step d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Ngày kết thúc nhận hồ sơ</strong>
                                    <div class="text-muted">31/07/2026</div>
                                </div>
                                <span class="badge bg-danger">Hạn chót</span>
                            </div>
                            <div class="step d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Ngày công bố kết quả</strong>
                                    <div class="text-muted">10/08/2026</div>
                                </div>
                                <span class="badge bg-info">Dự kiến</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h4 class="mb-3">Truy cập nhanh</h4>
                        <div class="row row-cols-2 g-3 card-grid">
                            <div class="col">
                                <a href="programs.php" class="card p-3 text-decoration-none text-dark h-100">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="bi bi-journal-text fs-2 text-primary"></i>
                                        <div>
                                            <strong>Phương thức xét tuyển</strong>
                                            <div class="text-muted small">Xem chi tiết các phương thức</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col">
                                <a href="programs.php" class="card p-3 text-decoration-none text-dark h-100">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="bi bi-book fs-2 text-success"></i>
                                        <div>
                                            <strong>Các ngành đào tạo</strong>
                                            <div class="text-muted small">Khám phá chương trình</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col">
                                <a href="scholarships.php" class="card p-3 text-decoration-none text-dark h-100">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="bi bi-gift fs-2 text-warning"></i>
                                        <div>
                                            <strong>Học phí & Học bổng</strong>
                                            <div class="text-muted small">Thông tin hỗ trợ tài chính</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col">
                                <a href="guide.php" class="card p-3 text-decoration-none text-dark h-100">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="bi bi-info-circle fs-2 text-info"></i>
                                        <div>
                                            <strong>Hướng dẫn nộp hồ sơ</strong>
                                            <div class="text-muted small">Các bước chi tiết</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- News & Announcements -->
        <section class="py-4 bg-white">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Tin tức & Thông báo</h4>
                    <a href="announcements.php" class="small">Xem tất cả</a>
                </div>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">Hướng dẫn chi tiết điền hồ sơ - 28/05/2025</a>
                    <a href="#" class="list-group-item list-group-item-action">Danh sách hồ sơ hợp lệ đợt 1 - 02/06/2025</a>
                    <a href="#" class="list-group-item list-group-item-action">Thông báo lịch phỏng vấn - 15/06/2025</a>
                </div>
            </div>
        </section>

        <!-- Program Highlights -->
        <section class="py-5">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Ngành học nổi bật</h4>
                    <a href="programs.php" class="small">Xem tất cả ngành</a>
                </div>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col">
                        <div class="card program-card h-100 shadow-sm">
                            <img src="https://images.unsplash.com/photo-1529070538774-1843cb3265df?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" class="card-img-top" alt="CN Thông tin">
                            <div class="card-body">
                                <h5 class="card-title">Công nghệ Thông tin</h5>
                                <p class="card-text text-muted small">Chương trình đào tạo kỹ sư phần mềm, trí tuệ nhân tạo.</p>
                                <a href="programs.php#it" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card program-card h-100 shadow-sm">
                            <img src="assets/images/business.jpg" class="card-img-top" alt="Kinh tế">
                            <div class="card-body">
                                <h5 class="card-title">Quản trị Kinh doanh</h5>
                                <p class="card-text text-muted small">Đào tạo chuyên gia quản trị, khởi nghiệp và quản lý.</p>
                                <a href="programs.php#business" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card program-card h-100 shadow-sm">
                            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" class="card-img-top" alt="Kỹ thuật">
                            <div class="card-body">
                                <h5 class="card-title">Kỹ thuật Điện</h5>
                                <p class="card-text text-muted small">Đào tạo kỹ sư điện tử, hệ thống năng lượng.</p>
                                <a href="programs.php#ee" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How it works -->
        <section class="py-5 bg-light">
            <div class="container">
                <h4 class="mb-4">Quy trình nộp hồ sơ</h4>
                <div class="row g-4 how-steps">
                    <div class="col-md-3">
                        <div class="p-3 text-center">
                            <div class="mb-2 display-6 text-primary"><i class="bi bi-person-plus"></i></div>
                            <strong>Bước 1</strong>
                            <div class="text-muted small">Đăng ký tài khoản</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 text-center">
                            <div class="mb-2 display-6 text-primary"><i class="bi bi-file-earmark-arrow-up"></i></div>
                            <strong>Bước 2</strong>
                            <div class="text-muted small">Điền thông tin & Tải tài liệu</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 text-center">
                            <div class="mb-2 display-6 text-primary"><i class="bi bi-credit-card-2-front"></i></div>
                            <strong>Bước 3</strong>
                            <div class="text-muted small">Nộp lệ phí (nếu có)</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 text-center">
                            <div class="mb-2 display-6 text-primary"><i class="bi bi-search"></i></div>
                            <strong>Bước 4</strong>
                            <div class="text-muted small">Tra cứu kết quả</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <h6>Liên hệ</h6>
                        <p class="small mb-1">Địa chỉ: 123 Đường A, Thành phố X</p>
                        <p class="small mb-1">Hotline: 0123 456 789</p>
                        <p class="small">Email: tuyensinh@daihochx.edu.vn</p>
                    </div>
                    <div class="col-md-4">
                        <h6>Liên kết</h6>
                        <ul class="list-unstyled small">
                            <li><a href="privacy.php">Chính sách bảo mật</a></li>
                            <li><a href="terms.php">Điều khoản sử dụng</a></li>
                            <li><a href="contact.php">Hỗ trợ / FAQ</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <h6>Mạng xã hội</h6>
                        <a href="#" class="me-2 text-decoration-none text-muted"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="me-2 text-decoration-none text-muted"><i class="bi bi-youtube fs-4"></i></a>
                        <a href="#" class="me-2 text-decoration-none text-muted"><i class="bi bi-zalo fs-4"></i></a>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

