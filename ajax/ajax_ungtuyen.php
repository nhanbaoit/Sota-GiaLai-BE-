<?php
include "ajax_config.php";
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(array('ok' => false, 'message' => 'Phương thức không hợp lệ.'), JSON_UNESCAPED_UNICODE);
    exit;
}

$name = isset($_POST['ten']) ? trim(htmlspecialchars($_POST['ten'])) : '';
$phone = isset($_POST['dienthoai']) ? trim(htmlspecialchars($_POST['dienthoai'])) : '';
$email = isset($_POST['email']) ? trim(htmlspecialchars($_POST['email'])) : '';
$position = isset($_POST['chude']) ? trim(htmlspecialchars($_POST['chude'])) : '';
$intro = isset($_POST['noidung']) ? trim(htmlspecialchars($_POST['noidung'])) : '';

if ($name === '' || $phone === '' || $email === '' || $position === '') {
    echo json_encode(array('ok' => false, 'message' => 'Vui lòng nhập đầy đủ Họ tên, Số điện thoại, Email và Vị trí ứng tuyển.'), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$func->isValidPhone($phone)) {
    echo json_encode(array('ok' => false, 'message' => 'Số điện thoại không hợp lệ. Vui lòng nhập đúng 9–15 chữ số.'), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(array('ok' => false, 'message' => 'Địa chỉ email không hợp lệ.'), JSON_UNESCAPED_UNICODE);
    exit;
}

$taptin = '';
if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['cv_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(array('ok' => false, 'message' => 'Tải lên file CV không thành công (dung lượng vượt giới hạn hoặc bị gián đoạn).'), JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($_FILES['cv_file']['size'] > 5 * 1024 * 1024) {
        echo json_encode(array('ok' => false, 'message' => 'File CV vượt quá dung lượng tối đa 5MB.'), JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ext = strtolower(pathinfo((string)$_FILES['cv_file']['name'], PATHINFO_EXTENSION));
    $allowedExts = array('doc', 'docx', 'pdf', 'jpg', 'jpeg', 'png');
    if (!in_array($ext, $allowedExts, true)) {
        echo json_encode(array('ok' => false, 'message' => 'Định dạng CV không hợp lệ (chỉ hỗ trợ PDF, DOC, DOCX, JPG, PNG).'), JSON_UNESCAPED_UNICODE);
        exit;
    }

    $tmpPath = $_FILES['cv_file']['tmp_name'];
    if (function_exists('finfo_open') && is_uploaded_file($tmpPath)) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? @finfo_file($finfo, $tmpPath) : '';
        if ($finfo) @finfo_close($finfo);
        $blockedMimes = array('text/x-php', 'application/x-httpd-php', 'text/html', 'application/javascript', 'text/javascript', 'application/x-executable');
        if ($mime && in_array(strtolower($mime), $blockedMimes, true)) {
            echo json_encode(array('ok' => false, 'message' => 'Nội dung file CV không hợp lệ hoặc bị từ chối vì lý do bảo mật.'), JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    $uploadDir = '../upload/file/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }
    $baseName = $func->uploadName($_FILES['cv_file']['name']);
    if ($baseName === '' || $baseName[0] === '-') {
        $baseName = 'cv-' . rand(1000, 9999);
    }
    $targetName = $baseName . '.' . $ext;
    if (is_uploaded_file($tmpPath) && @move_uploaded_file($tmpPath, $uploadDir . $targetName)) {
        $taptin = $targetName;
    } else {
        echo json_encode(array('ok' => false, 'message' => 'Không thể lưu file CV lên máy chủ. Vui lòng thử lại sau.'), JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$data = array(
    'ten' => $name,
    'dienthoai' => $phone,
    'email' => $email,
    'chude' => $position,
    'noidung' => $intro,
    'taptin' => $taptin,
    'tinhtrang' => '1',
    'type' => 'ung-tuyen',
    'stt' => 1,
    'hienthi' => 1,
    'ngaytao' => time()
);

if ($d->insert('newsletter', $data)) {
    echo json_encode(array(
        'ok' => true,
        'message' => 'Đã gửi hồ sơ ứng tuyển vị trí "' . $position . '" thành công! Bộ phận nhân sự SOTA Gia Lai sẽ liên hệ bạn trong 24h.'
    ), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(array(
        'ok' => false,
        'message' => 'Không thể gửi hồ sơ lúc này. Vui lòng liên hệ hotline tuyển dụng để được hỗ trợ.'
    ), JSON_UNESCAPED_UNICODE);
}
