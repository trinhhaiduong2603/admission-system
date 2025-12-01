<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'student') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $major = trim($_POST['major'] ?? '');
    $admission_method = $_POST['admission_method'] ?? '';
    $birth_date = $_POST['birth_date'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $high_school = trim($_POST['high_school'] ?? '');
    $graduation_year = $_POST['graduation_year'] ?? '';
    
    // Scores
    $math_score = $_POST['math_score'] ?? null;
    $physics_score = $_POST['physics_score'] ?? null;
    $chemistry_score = $_POST['chemistry_score'] ?? null;
    $literature_score = $_POST['literature_score'] ?? null;
    $english_score = $_POST['english_score'] ?? null;
    
    // Basic validation
    if (empty($major) || empty($admission_method) || empty($birth_date) ||
        empty($gender) || empty($address) || empty($high_school) || empty($graduation_year)) {
        $error = 'Vui lòng điền đầy đủ các thông tin bắt buộc!';
    } else if ($graduation_year < 2020 || $graduation_year > date('Y')+1) {
        $error = 'Năm tốt nghiệp không hợp lệ!';
    } else {
        // Normalize gender (allow Vietnamese labels but store 'male'/'female')
        $genderMap = [
            'Nam' => 'male', 'Nữ' => 'female', 'Male' => 'male', 'Female' => 'female',
            'male' => 'male', 'female' => 'female'
        ];
        if (isset($genderMap[$gender])) {
            $gender = $genderMap[$gender];
        }

        if (!in_array($gender, ['male', 'female'], true)) {
            $error = 'Giới tính không hợp lệ!';
        }

        // Handle file uploads
        $uploadedFiles = [];
        $uploadDir = __DIR__ . '/../uploads/applications/' . $_SESSION['user_id'] . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileFields = ['academic_transcript', 'birth_certificate', 'photo', 'health_certificate'];
        foreach ($fileFields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $safeName = time() . '_' . basename($_FILES[$field]['name']);
                $targetPath = $uploadDir . $safeName;
                if (move_uploaded_file($_FILES[$field]['tmp_name'], $targetPath)) {
                    $uploadedFiles[$field] = $safeName;
                } else {
                    $error = "Lỗi upload file: " . $field;
                    break;
                }
            }
        }

        if (!$error) {
            try {
                $db = new Database();
                $pdo = $db->getPDO();

                //Generate application code
                $applicationCode = 'APP' . time() . rand(100, 999);

                // Insert application record
                $status = 'submitted';
                $stmt = $pdo->prepare('
                    INSERT INTO applications (
                        student_id, application_code, major, admission_method,
                        birth_date, gender, address, high_school, graduation_year,
                        math_score, physics_score, chemistry_score, literature_score,
                        english_score, documents, status, submitted_at,
                        created_at, updated_at
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP,
                        CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
                    )
                ');

                $documents = json_encode($uploadedFiles);
                $stmt->execute([
                    $_SESSION['user_id'],
                    $applicationCode,
                    $major,
                    $admission_method,
                    $birth_date,
                    $gender,
                    $address,
                    $high_school,
                    $graduation_year,
                    $math_score,
                    $physics_score,
                    $chemistry_score,
                    $literature_score,
                    $english_score,
                    $documents,
                    $status
                ]);

                $appId = $pdo->lastInsertId();

                // Insert documents records
                foreach ($uploadedFiles as $field => $fileName) {
                    $stmt = $pdo->prepare('
                        INSERT INTO documents (
                            application_id, document_type, file_name,
                            file_path, file_size, mime_type, uploaded_at
                        ) VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
                    ');

                    $relativeFilePath = 'applications/' . $_SESSION['user_id'] . '/' . $fileName;
                    $fullPath = $uploadDir . $fileName;
                    $fileSize = filesize($fullPath);
                    $mimeType = mime_content_type($fullPath);

                    $stmt->execute([
                        $appId,
                        $field,
                        $fileName,
                        $relativeFilePath,
                        $fileSize,
                        $mimeType
                    ]);
                }

                // Send notifications if email helper exists
                if (file_exists(__DIR__ . '/../config/email.php')) {
                    require_once __DIR__ . '/../config/email.php';
                    if (class_exists('EmailNotification')) {
                        $emailNotification = new EmailNotification();
                        $emailData = [
                            'application_code' => $applicationCode,
                            'student_email' => $_SESSION['email'],
                            'student_name' => $_SESSION['user_name'],
                            'major' => $major,
                            'admission_method' => $admission_method,
                            'submitted_at' => date('Y-m-d H:i:s')
                        ];
                        $emailNotification->notifyApplicationSubmitted($emailData);
                        $emailNotification->notifyNewApplication($emailData);
                    }
                }

                $success = "Hồ sơ đã nộp thành công! Mã hồ sơ: <strong>$applicationCode</strong><br>
                            <small class='text-muted'>Email xác nhận sẽ được gửi tới email đã đăng ký.</small>";

            } catch (Exception $e) {
                error_log('[ApplicationForm Error] ' . date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
                // Log detailed error info to file for debugging
                file_put_contents(__DIR__ . '/../logs/form_submission.log', 
                    '[' . date('Y-m-d H:i:s') . '] Error: ' . $e->getMessage() . "\nSQL: " . print_r($stmt, true) . "\n" . 
                    "Parameters: " . print_r([
                        $_SESSION['user_id'],
                        $applicationCode,
                        $major,
                        $admission_method,
                        $birth_date,
                        $gender,
                        $address,
                        $high_school,
                        $graduation_year,
                        $math_score,
                        $physics_score,
                        $chemistry_score,
                        $literature_score,
                        $english_score,
                        $documents,
                        $status
                    ], true) . "\n\n",
                    FILE_APPEND
                );
                $error = 'Có lỗi xảy ra khi nộp hồ sơ. Vui lòng thử lại!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nộp Hồ Sơ - Hệ Thống Tuyển Sinh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .form-section { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .section-header { background: linear-gradient(135deg, #287a45, #2c997); color: white; padding: 1rem; border-radius: 10px 10px 0 0; margin: 0; }
        .file-upload { border: 2px dashed #ddd; border-radius: 10px; padding: 2rem; text-align: center; transition: all 0.3s ease; }
        .file-upload:hover { border-color: #287a45; background-color: #f8f9fa; }
        .progress-steps { display: flex; justify-content: space-between; margin-bottom: 2rem;}
        .step { flex: 1; text-align: center; padding: 1rem; position: relative; }
        .step.active { color: #287a45; font-weight: bold;}
        .step:not(:last-child):after { content: ''; position: absolute; top: 1.5rem; right: -50%; width: 100%; height: 2px; background: #ddd; z-index: -1; }
        .step.active:not(:last-child):after { background: #287a45; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="dashboard-student.php">
                <i class="bi bi-mortarboard me-2"></i>Hệ Thống Tuyển Sinh
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="dashboard-student.php">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="progress-steps">
            <div class="step active">
                <i class="bi bi-1-circle-fill fs-3 d-block mb-2"></i>
                <span>Thông tin cơ bản</span>
            </div>
            <div class="step">
                <i class="bi bi-2-circle fs-3 d-block mb-2"></i>
                <span>Điểm thi & lý lịch</span>
            </div>
            <div class="step">
                <i class="bi bi-3-circle fs-3 d-block mb-2"></i>
                <span>Upload hồ sơ</span>
            </div>
            <div class="step">
                <i class="bi bi-4-circle fs-3 d-block mb-2"></i>
                <span>Xác nhận & Nộp</span>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <hr>
                <p class="mb-0">
                    <a href="dashboard-student.php" class="btn btn-success">Về Dashboard</a>
                    <button onclick="window.print()" class="btn btn-outline-success">In Phiếu Nộp</button>
                </p>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="applicationForm">
            <div class="form-section">
                <h4 class="section-header">
                    <i class="bi bi-person-badge me-2"></i>1. Thông tin cơ bản
                </h4>
                <div class="p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Ngành đăng ký <span class="text-danger">*</span></label>
                                <select class="form-select" name="major" required>
                                    <option value="">Chọn ngành</option>
                                    <option value="Công nghệ thông tin">Công nghệ Thông tin</option>
                                    <option value="Kỹ thuật Điện - điện tử">Kỹ thuật Điện - điện tử</option>
                                    <option value="Kỹ thuật Mật mã">Kỹ thuật Mật mã</option>
                                    <option value="Quản trị Kinh doanh">Quản trị Kinh doanh</option>
                                    <option value="Y khoa">Y khoa</option>
                                    <option value="Điều dưỡng">Điều dưỡng</option>
                                    <option value="Kỹ thuật Xây dựng">Kỹ thuật Xây dựng</option>
                                    <option value="Luật">Luật</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phương thức tuyển sinh <span class="text-danger">*</span></label>
                                <select class="form-select" name="admission_method" required>
                                    <option value="">Chọn phương thức</option>
                                    <option value="Xét tuyển theo điểm thi THPT">Xét tuyển theo điểm thi THPT</option>
                                    <option value="Xét tuyển học bạ lớp 12">Xét tuyển học bạ lớp 12</option>
                                    <option value="Xét tuyển thẳng">Xét tuyển thẳng</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="birth_date" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                                <select class="form-select" name="gender" required>
                                    <option value="">Chọn giới tính</option>
                                    <option value="Nam">Nam</option>
                                    <option value="Nữ">Nữ</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Năm tốt nghiệp <span class="text-danger">*</span></label>
                                <select class="form-select" name="graduation_year" required>
                                    <option value="">Chọn năm</option>
                                    <?php for($year = date('Y')+1; $year >= 2020; $year--): ?>
                                        <option value="<?= $year ?>"><?= $year ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" rows="3" required
                                    placeholder="Nhập địa chỉ đầy đủ (Số nhà, Phố/Thôn, Phường/Xã, Quận/Huyện)"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Trường THPT <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="high_school" required
                                    placeholder="Tên trường THPT">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="section-header">
                    <i class="bi bi-bar-chart me-2"></i>2. Điểm Học Tập
                </h4>
                <div class="p-4">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Nhập điểm theo thang điểm 10. 
                        Điều kiện: Điểm thi được tính theo thang điểm 10 (bấm số phẩy).
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Toán</label>
                                <input type="number" class="form-control" name="math_score"
                                    min="0" max="10" step="0.1" placeholder="0.0 - 10.0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Lý</label>
                                <input type="number" class="form-control" name="physics_score"
                                    min="0" max="10" step="0.1" placeholder="0.0 - 10.0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Hóa học</label>
                                <input type="number" class="form-control" name="chemistry_score"
                                    min="0" max="10" step="0.1" placeholder="0.0 - 10.0">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Ngữ văn</label>
                                <input type="number" class="form-control" name="literature_score"
                                    min="0" max="10" step="0.1" placeholder="0.0 - 10.0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tiếng Anh</label>
                                <input type="number" class="form-control" name="english_score"
                                    min="0" max="10" step="0.1" placeholder="0.0 - 10.0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="section-header">
                    <i class="bi bi-cloud-upload me-2"></i>3. Upload hồ sơ
                </h4>
                <div class="p-4">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Chỉ chấp nhận file PDF, JPG, PNG. Kích thước tối đa 5MB mỗi file.
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Học bạ THPT <span class="text-danger">*</span></label>
                                <div class="file-upload" onclick="document.getElementById('academic_transcript').click()">
                                    <i class="bi bi-file-earmark-arrow-up fs-1 text-muted d-block mb-2"></i>
                                    <p class="mb-0">Chọp để upload học bạ</p>
                                    <small class="text-muted">PDF, JPG, PNG tối đa 5MB</small>
                                </div>
                                <input type="file" id="academic_transcript" name="academic_transcript"
                                    class="d-none" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="mt-2" id="academic_transcript_preview"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Giấy khai sinh <span class="text-danger">*</span></label>
                                <div class="file-upload" onclick="document.getElementById('birth_certificate').click()">
                                    <i class="bi bi-file-earmark-arrow-up fs-1 text-muted d-block mb-2"></i>
                                    <p class="mb-0">Nhấn để upload giấy khai sinh</p>
                                    <small class="text-muted">PDF, JPG, PNG tối đa 5MB</small>
                                </div>
                                <input type="file" id="birth_certificate" name="birth_certificate"
                                    class="d-none" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="mt-2" id="birth_certificate_preview"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Ảnh 3x4 <span class="text-danger">*</span></label>
                                <div class="file-upload" onclick="document.getElementById('photo').click()">
                                    <i class="bi bi-person-square fs-1 text-muted d-block mb-2"></i>
                                    <p class="mb-0">Chọp để upload file ảnh 3x4</p>
                                    <small class="text-muted">JPG, PNG tối đa 2MB</small>
                                </div>
                                <input type="file" id="photo" name="photo"
                                    class="d-none" accept=".jpg,.jpeg,.png" required>
                                <div class="mt-2" id="photo_preview"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Giấy khám sức khỏe</label>
                                <div class="file-upload" onclick="document.getElementById('health_certificate').click()">
                                    <i class="bi bi-file-earmark-medical fs-1 text-muted d-block mb-2"></i>
                                    <p class="mb-0">Chọp để upload giấy khám sức khỏe</p>
                                    <small class="text-muted">PDF, JPG, PNG tối đa 5MB (Không bắt buộc)</small>
                                </div>
                                <input type="file" id="health_certificate" name="health_certificate"
                                    class="d-none" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="mt-2" id="health_certificate_preview"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="section-header">
                    <i class="bi bi-check-circle me-2"></i>4. Xác nhận & Nộp Hồ Sơ
                </h4>
                <div class="p-4">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirm_info" required>
                        <label class="form-check-label" for="confirm_info">
                            Tôi cam kết thông tin đã cung cấp là chính xác và hoàn toàn chịu trách nhiệm về tính chân thực của hồ sơ.
                        </label>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="accept_terms" required>
                        <label class="form-check-label" for="accept_terms">
                            Đồng ý với <a href="#" class="text-decoration-none">Quy chế tuyển sinh</a> và 
                            <a href="#" class="text-decoration-none">Điều khoản về việc</a>.
                        </label>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-outline-secondary me-md-2" onclick="window.history.back()">
                            <i class="bi bi-arrow-left"></i> Quay lại
                        </button>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-send"></i> Nộp Hồ Sơ
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleFilePreview(input, previewId) {
            if (!input) return;
            input.addEventListener('change', function() {
                const file = this.files[0];
                const preview = document.getElementById(previewId);
                if (file) {
                    const fileName = file.name;
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    preview.innerHTML = `
                        <div class="alert alert-success alert-sm">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>${fileName}</strong> (${fileSize} MB)
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2"
                                onclick="clearFile('${input.id}', '${previewId}')">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>`;
                } else {
                    preview.innerHTML = '';
                }
            });
        }

        function clearFile(inputId, previewId) {
            document.getElementById(inputId).value = '';
            document.getElementById(previewId).innerHTML = '';
        }

        handleFilePreview(document.getElementById('academic_transcript'), 'academic_transcript_preview');
        handleFilePreview(document.getElementById('birth_certificate'), 'birth_certificate_preview');
        handleFilePreview(document.getElementById('photo'), 'photo_preview');
        handleFilePreview(document.getElementById('health_certificate'), 'health_certificate_preview');

        document.getElementById('applicationForm').addEventListener('submit', function(e) {
            const requiredFiles = ['academic_transcript', 'birth_certificate', 'photo'];
            let allFilesUploaded = true;

            requiredFiles.forEach(fieldName => {
                const input = document.getElementById(fieldName);
                if (!input || !input.files[0]) {
                    allFilesUploaded = false;
                }
            });

            if (!allFilesUploaded) {
                e.preventDefault();
                alert('Vui lòng upload tất cả file bắt buộc (học bạ, Giấy khai sinh, ảnh 3x4).');
                return false;
            }
        });
    </script>
</body>
</html>