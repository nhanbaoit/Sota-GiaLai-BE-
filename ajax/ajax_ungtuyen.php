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

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(array('ok' => false, 'message' => 'Địa chỉ email không hợp lệ.'), JSON_UNESCAPED_UNICODE);
    exit;
}

$taptin = '';
if (isset($_FILES['cv_file']) && !empty($_FILES['cv_file']['name']) && $_FILES['cv_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../upload/file/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }
    if ($_FILES['cv_file']['size'] > 5 * 1024 * 1024) {
        echo json_encode(array('ok' => false, 'message' => 'File CV vượt quá dung lượng tối đa 5MB.'), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $file_name = $func->uploadName($_FILES['cv_file']['name']);
    $allowed = 'doc|docx|pdf|jpg|png|jpeg|DOC|DOCX|PDF|JPG|PNG|JPEG';
    $uploaded = $func->uploadImage('cv_file', $allowed, $uploadDir, $file_name);
    if ($uploaded) {
        $taptin = $uploaded;
    } else {
        echo json_encode(array('ok' => false, 'message' => 'Định dạng CV không hợp lệ (chỉ hỗ trợ PDF, DOC, DOCX, JPG, PNG).'), JSON_UNESCAPED_UNICODE);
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
