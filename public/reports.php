<?php
session_start();
require_once('../config/database.php');

// Check admin/staff permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getPDO();

// Get filter parameters
$filter_major = $_GET['major'] ?? '';
$filter_province = $_GET['province'] ?? '';
$filter_status = $_GET['status'] ?? '';
$filter_method = $_GET['method'] ?? '';
$filter_year = $_GET['year'] ?? date('Y');

// Build query
$where = [];
$params = [];

if (!empty($filter_major)) {
    $where[] = "a.major_id = ?";
    $params[] = $filter_major;
}

if (!empty($filter_province)) {
    $where[] = "s.province = ?";
    $params[] = $filter_province;
}

if (!empty($filter_status)) {
    $where[] = "a.status = ?";
    $params[] = $filter_status;
}

if (!empty($filter_method)) {
    $where[] = "a.admission_method = ?";
    $params[] = $filter_method;
}

if (!empty($filter_year)) {
    $where[] = "YEAR(a.created_at) = ?";
    $params[] = $filter_year;
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Get statistics
$query = "
    SELECT 
        COUNT(*) as total_applications,
        COUNT(CASE WHEN a.status = 'submitted' THEN 1 END) as submitted,
        COUNT(CASE WHEN a.status = 'pending' THEN 1 END) as pending,
        COUNT(CASE WHEN a.status = 'reviewing' THEN 1 END) as reviewing,
        COUNT(CASE WHEN a.status = 'approved' THEN 1 END) as approved,
        COUNT(CASE WHEN a.status = 'rejected' THEN 1 END) as rejected,
        COUNT(CASE WHEN a.status = 'passed' THEN 1 END) as passed,
        COUNT(CASE WHEN a.status = 'failed' THEN 1 END) as failed
    FROM applications a
    LEFT JOIN students s ON a.student_id = s.id
    $whereClause
";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$stats = $stmt->fetch();

// Get data by major
$query = "
    SELECT 
        m.code,
        m.name as major_name,
        m.quota,
        COUNT(a.id) as total_apps,
        COUNT(CASE WHEN a.status = 'approved' OR a.status = 'passed' THEN 1 END) as approved_count,
        AVG(a.total_score) as avg_score,
        m.min_score
    FROM majors m
    LEFT JOIN applications a ON m.id = a.major_id " . 
    (!empty($filter_year) ? "AND YEAR(a.created_at) = ?" : "") . "
    GROUP BY m.id, m.code, m.name, m.quota, m.min_score
    ORDER BY m.code
";

$stmt = $conn->prepare($query);
if (!empty($filter_year)) {
    $stmt->execute([$filter_year]);
} else {
    $stmt->execute();
}
$major_stats = $stmt->fetchAll();

// Get data by province
$query = "
    SELECT 
        s.province,
        COUNT(a.id) as total_apps,
        COUNT(CASE WHEN a.status = 'approved' OR a.status = 'passed' THEN 1 END) as approved_count
    FROM applications a
    LEFT JOIN students s ON a.student_id = s.id
    $whereClause
    GROUP BY s.province
    ORDER BY total_apps DESC
    LIMIT 10
";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$province_stats = $stmt->fetchAll();

// Get all majors for filter
$majors = $conn->query("SELECT id, code, name FROM majors ORDER BY code")->fetchAll();

// Get provinces
$provinces = $conn->query("SELECT DISTINCT province FROM students WHERE province IS NOT NULL ORDER BY province")->fetchAll();

// Export function
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    exportToExcel($major_stats, $stats, $filter_year);
}

function exportToExcel($data, $stats, $year) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="bao_cao_tuyen_sinh_' . $year . '.xls"');
    header('Cache-Control: max-age=0');
    
    echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
    echo '<head>';
    echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
    echo '<style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; }
        th { background-color: #4472C4; color: white; font-weight: bold; }
        .header { font-size: 18px; font-weight: bold; text-align: center; margin: 20px 0; }
    </style>';
    echo '</head><body>';
    
    echo '<div class="header">BÁO CÁO THỐNG KÊ TUYỂN SINH NĂM ' . htmlspecialchars($year) . '</div>';
    
    // Summary statistics
    echo '<h3>THỐNG KÊ TỔNG QUAN</h3>';
    echo '<table>';
    echo '<tr><th>Chỉ tiêu</th><th>Số lượng</th></tr>';
    echo '<tr><td>Tổng số hồ sơ</td><td>' . $stats['total_applications'] . '</td></tr>';
    echo '<tr><td>Đã nộp</td><td>' . $stats['submitted'] . '</td></tr>';
    echo '<tr><td>Đang chờ xét duyệt</td><td>' . $stats['pending'] . '</td></tr>';
    echo '<tr><td>Đang xem xét</td><td>' . $stats['reviewing'] . '</td></tr>';
    echo '<tr><td>Đã duyệt</td><td>' . $stats['approved'] . '</td></tr>';
    echo '<tr><td>Từ chối</td><td>' . $stats['rejected'] . '</td></tr>';
    echo '<tr><td>Đậu</td><td>' . $stats['passed'] . '</td></tr>';
    echo '<tr><td>Rớt</td><td>' . $stats['failed'] . '</td></tr>';
    echo '</table><br><br>';
    
    // By major
    echo '<h3>THỐNG KÊ THEO NGÀNH</h3>';
    echo '<table>';
    echo '<tr>
        <th>Mã ngành</th>
        <th>Tên ngành</th>
        <th>Chỉ tiêu</th>
        <th>Tổng HS</th>
        <th>Đã duyệt</th>
        <th>Tỷ lệ</th>
        <th>Điểm TB</th>
        <th>Điểm chuẩn</th>
    </tr>';
    
    foreach ($data as $row) {
        $rate = $row['quota'] > 0 ? round(($row['total_apps'] / $row['quota']) * 100, 1) : 0;
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['code']) . '</td>';
        echo '<td>' . htmlspecialchars($row['major_name']) . '</td>';
        echo '<td>' . $row['quota'] . '</td>';
        echo '<td>' . $row['total_apps'] . '</td>';
        echo '<td>' . $row['approved_count'] . '</td>';
        echo '<td>' . $rate . '%</td>';
        echo '<td>' . ($row['avg_score'] ? number_format($row['avg_score'], 2) : 'N/A') . '</td>';
        echo '<td>' . number_format($row['min_score'], 2) . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
    echo '</body></html>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo thống kê - Hệ thống tuyển sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .chart-container {
            position: relative;
            height: 400px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= $_SESSION['user_type'] === 'admin' ? 'dashboard-admin.php' : 'dashboard-staff.php' ?>">
                <i class="bi bi-mortarboard-fill"></i> Hệ thống Tuyển sinh
            </a>
            <div class="d-flex">
                <a href="<?= $_SESSION['user_type'] === 'admin' ? 'dashboard-admin.php' : 'dashboard-staff.php' ?>" class="btn btn-light me-2">
                    <i class="bi bi-house-fill"></i> Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h2><i class="bi bi-bar-chart-fill"></i> Báo cáo Thống kê Tuyển sinh</h2>
                <p class="text-muted">Thống kê chi tiết theo ngành, tỉnh thành và trạng thái</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="?export=excel&<?= http_build_query($_GET) ?>" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i> Xuất Excel
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> In báo cáo
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Năm</label>
                        <select name="year" class="form-select">
                            <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>" <?= $filter_year == $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Ngành học</label>
                        <select name="major" class="form-select">
                            <option value="">Tất cả</option>
                            <?php foreach ($majors as $major): ?>
                                <option value="<?= $major['id'] ?>" <?= $filter_major == $major['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($major['code'] . ' - ' . $major['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="submitted" <?= $filter_status == 'submitted' ? 'selected' : '' ?>>Đã nộp</option>
                            <option value="pending" <?= $filter_status == 'pending' ? 'selected' : '' ?>>Chờ xét</option>
                            <option value="approved" <?= $filter_status == 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
                            <option value="rejected" <?= $filter_status == 'rejected' ? 'selected' : '' ?>>Từ chối</option>
                            <option value="passed" <?= $filter_status == 'passed' ? 'selected' : '' ?>>Đậu</option>
                            <option value="failed" <?= $filter_status == 'failed' ? 'selected' : '' ?>>Rớt</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Phương thức</label>
                        <select name="method" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="regular" <?= $filter_method == 'regular' ? 'selected' : '' ?>>Xét điểm thi</option>
                            <option value="transcript" <?= $filter_method == 'transcript' ? 'selected' : '' ?>>Xét học bạ</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-funnel"></i> Lọc
                        </button>
                        <a href="reports.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Xóa lọc
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics Overview -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['total_applications']) ?></h3>
                        <p class="mb-0"><i class="bi bi-file-earmark-text-fill"></i> Tổng hồ sơ</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['approved']) ?></h3>
                        <p class="mb-0"><i class="bi bi-check-circle-fill"></i> Đã duyệt</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['pending']) ?></h3>
                        <p class="mb-0"><i class="bi bi-clock-fill"></i> Chờ xét</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-danger text-white">
                    <div class="card-body">
                        <h3 class="mb-0"><?= number_format($stats['rejected']) ?></h3>
                        <p class="mb-0"><i class="bi bi-x-circle-fill"></i> Từ chối</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-pie-chart-fill"></i> Phân bố trạng thái</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-bar-chart-fill"></i> Top 5 ngành nhiều hồ sơ nhất</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="majorChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- By Major Table -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5><i class="bi bi-journal-text"></i> Thống kê theo Ngành học</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã ngành</th>
                                <th>Tên ngành</th>
                                <th>Chỉ tiêu</th>
                                <th>Tổng HS</th>
                                <th>Đã duyệt</th>
                                <th>Tỷ lệ</th>
                                <th>Điểm TB</th>
                                <th>Điểm chuẩn</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($major_stats as $row): 
                                $rate = $row['quota'] > 0 ? round(($row['total_apps'] / $row['quota']) * 100, 1) : 0;
                                $progress_class = $rate >= 100 ? 'bg-success' : ($rate >= 80 ? 'bg-warning' : 'bg-info');
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['code']) ?></strong></td>
                                <td><?= htmlspecialchars($row['major_name']) ?></td>
                                <td><?= number_format($row['quota']) ?></td>
                                <td><?= number_format($row['total_apps']) ?></td>
                                <td><?= number_format($row['approved_count']) ?></td>
                                <td>
                                    <div class="progress" style="min-width: 100px;">
                                        <div class="progress-bar <?= $progress_class ?>" role="progressbar" 
                                             style="width: <?= min($rate, 100) ?>%" 
                                             aria-valuenow="<?= $rate ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?= $rate ?>%
                                        </div>
                                    </div>
                                </td>
                                <td><?= $row['avg_score'] ? number_format($row['avg_score'], 2) : 'N/A' ?></td>
                                <td><?= number_format($row['min_score'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- By Province Table -->
        <?php if (!empty($province_stats)): ?>
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5><i class="bi bi-geo-alt-fill"></i> Top 10 Tỉnh/Thành có nhiều thí sinh</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tỉnh/Thành</th>
                                <th>Tổng hồ sơ</th>
                                <th>Đã duyệt</th>
                                <th>Tỷ lệ duyệt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($province_stats as $row): 
                                $approve_rate = $row['total_apps'] > 0 ? round(($row['approved_count'] / $row['total_apps']) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['province']) ?></td>
                                <td><?= number_format($row['total_apps']) ?></td>
                                <td><?= number_format($row['approved_count']) ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= $approve_rate ?>%</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: ['Đã nộp', 'Chờ xét', 'Đang xem', 'Đã duyệt', 'Từ chối', 'Đậu', 'Rớt'],
                datasets: [{
                    data: [
                        <?= $stats['submitted'] ?>,
                        <?= $stats['pending'] ?>,
                        <?= $stats['reviewing'] ?>,
                        <?= $stats['approved'] ?>,
                        <?= $stats['rejected'] ?>,
                        <?= $stats['passed'] ?>,
                        <?= $stats['failed'] ?>
                    ],
                    backgroundColor: [
                        '#17a2b8',
                        '#ffc107',
                        '#6c757d',
                        '#28a745',
                        '#dc3545',
                        '#20c997',
                        '#e83e8c'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        // Top Majors Chart
        const majorCtx = document.getElementById('majorChart').getContext('2d');
        const topMajors = <?= json_encode(array_slice($major_stats, 0, 5)) ?>;
        new Chart(majorCtx, {
            type: 'bar',
            data: {
                labels: topMajors.map(m => m.code),
                datasets: [{
                    label: 'Tổng hồ sơ',
                    data: topMajors.map(m => m.total_apps),
                    backgroundColor: '#667eea'
                }, {
                    label: 'Đã duyệt',
                    data: topMajors.map(m => m.approved_count),
                    backgroundColor: '#28a745'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
