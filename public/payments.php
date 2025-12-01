<?php
session_start();
require_once('../config/database.php');

// Redirect nếu chưa đăng nhập
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getPDO();
$userId = (int) $_SESSION['user_id'];

// Lấy thông tin lệ phí cần thanh toán
$stmt = $conn->prepare(
    "SELECT a.id, a.application_code, a.created_at, a.status, a.major as major_name
     FROM applications a 
     WHERE a.student_id = ? 
     ORDER BY a.created_at DESC"
);
$stmt->execute([$userId]);
$applications = $stmt->fetchAll();

// Mô phỏng thông tin thanh toán - trong thực tế sẽ lấy từ cấu hình hệ thống
$feeInfo = [
    'amount' => 100000,
    'description' => 'Lệ phí xét tuyển năm học 2025-2026',
    'payment_methods' => [
        ['id' => 'bank', 'name' => 'Chuyển khoản ngân hàng', 'description' => 'Chuyển khoản qua tài khoản ngân hàng'],
        ['id' => 'momo', 'name' => 'Ví MoMo', 'description' => 'Thanh toán qua ví điện tử MoMo'],
        ['id' => 'vnpay', 'name' => 'VNPay QR', 'description' => 'Quét mã QR để thanh toán qua VNPay']
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - Hệ thống tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .payment-method-card {
            cursor: pointer;
            transition: all 0.2s;
        }
        .payment-method-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
        }
        .payment-method-card.selected {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
        }
        .status-paid { background-color: #d1e7dd; color: #0f5132; }
        .status-pending { background-color: #fff3cd; color: #664d03; }
        .status-unpaid { background-color: #f8d7da; color: #842029; }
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
            <i class="bi bi-credit-card me-2"></i>Thanh toán lệ phí
        </h3>

        <div class="row">
            <div class="col-md-8">
                <!-- Danh sách hồ sơ cần thanh toán -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Danh sách hồ sơ</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($applications)): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>Bạn chưa có hồ sơ nào
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Mã hồ sơ</th>
                                            <th>Ngành</th>
                                            <th>Ngày tạo</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applications as $app): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($app['application_code']); ?></td>
                                                <td><?php echo htmlspecialchars($app['major_name']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($app['created_at'])); ?></td>
                                                <td>
                                                    <?php
                                                    $status = $app['status'] ?? 'draft';
                                                    $statusClass = match($status) {
                                                        'paid' => 'status-paid',
                                                        'submitted', 'pending' => 'status-pending',
                                                        default => 'status-unpaid'
                                                    };
                                                    $statusText = match($status) {
                                                        'submitted', 'pending' => 'Đang xử lý',
                                                        'reviewing' => 'Đang xét duyệt',
                                                        'approved' => 'Đã duyệt',
                                                        'rejected' => 'Bị từ chối',
                                                        default => 'Chưa nộp'
                                                    };
                                                    ?>
                                                    <span class="status-badge <?php echo $statusClass; ?>">
                                                        <?php echo $statusText; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Phương thức thanh toán -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Chọn phương thức thanh toán</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php foreach ($feeInfo['payment_methods'] as $method): ?>
                                <div class="col-md-6">
                                    <div class="card payment-method-card h-100" data-method="<?php echo $method['id']; ?>">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo $method['name']; ?></h6>
                                            <p class="card-text small text-muted"><?php echo $method['description']; ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tóm tắt thanh toán -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Tóm tắt thanh toán</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Lệ phí xét tuyển:</span>
                                <strong><?php echo number_format($feeInfo['amount'], 0, ',', '.'); ?> VNĐ</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Phí giao dịch:</span>
                                <strong>0 VNĐ</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Tổng cộng:</span>
                                <strong class="text-primary"><?php echo number_format($feeInfo['amount'], 0, ',', '.'); ?> VNĐ</strong>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary" id="paymentButton" disabled>
                                <i class="bi bi-credit-card me-2"></i>Thanh toán ngay
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Xử lý chọn phương thức thanh toán
        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.addEventListener('click', function() {
                // Bỏ chọn tất cả các card khác
                document.querySelectorAll('.payment-method-card').forEach(c => {
                    c.classList.remove('selected');
                });
                // Chọn card hiện tại
                this.classList.add('selected');
                // Kích hoạt nút thanh toán
                document.getElementById('paymentButton').disabled = false;
            });
        });

        // Xử lý nút thanh toán
        document.getElementById('paymentButton').addEventListener('click', function() {
            const selectedMethod = document.querySelector('.payment-method-card.selected');
            if (selectedMethod) {
                const method = selectedMethod.dataset.method;
                // Trong thực tế, sẽ chuyển hướng đến trang thanh toán tương ứng
                alert('Đang chuyển hướng đến cổng thanh toán ' + method);
            }
        });
    </script>
</body>
</html>