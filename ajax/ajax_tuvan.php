<?php
include "ajax_config.php";
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(array('ok' => false, 'message' => 'Phương thức không hợp lệ.'), JSON_UNESCAPED_UNICODE);
    exit;
}

$name = isset($_POST['name']) ? trim(htmlspecialchars($_POST['name'])) : '';
$phone = isset($_POST['phone']) ? trim(htmlspecialchars($_POST['phone'])) : '';
$service = isset($_POST['service']) ? trim(htmlspecialchars($_POST['service'])) : 'Tư vấn dịch vụ';
$domain = isset($_POST['domain']) ? trim(htmlspecialchars($_POST['domain'])) : '';

if ($name === '' || $phone === '') {
    echo json_encode(array('ok' => false, 'message' => 'Vui lòng nhập đầy đủ Họ tên và Số điện thoại.'), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$func->isValidPhone($phone)) {
    echo json_encode(array('ok' => false, 'message' => 'Số điện thoại không hợp lệ. Vui lòng nhập đúng 9–15 chữ số.'), JSON_UNESCAPED_UNICODE);
    exit;
}

$data = array(
    'ten' => $name,
    'dienthoai' => $phone,
    'chude' => $service,
    'noidung' => ($domain !== '') ? ('Tên miền quan tâm: ' . $domain) : ('Đăng ký tư vấn dịch vụ: ' . $service),
    'tinhtrang' => '1',
    'type' => 'tu-van',
    'stt' => 1,
    'hienthi' => 1,
    'ngaytao' => time()
);

if ($d->insert('newsletter', $data)) {
    echo json_encode(array(
        'ok' => true,
        'message' => 'Cảm ơn ' . $name . '! Yêu cầu tư vấn tại Gia Lai đã được ghi nhận.'
    ), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(array(
        'ok' => false,
        'message' => 'Không thể lưu yêu cầu lúc này. Vui lòng gọi hotline để được hỗ trợ ngay.'
    ), JSON_UNESCAPED_UNICODE);
}
