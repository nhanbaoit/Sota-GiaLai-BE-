<?php
include "ajax_config.php";
header('Content-Type: application/json; charset=utf-8');

$raw = isset($_REQUEST['domain']) ? trim(strtolower($_REQUEST['domain'])) : '';
$raw = preg_replace('/^https?:\/\//i', '', $raw);
$raw = preg_replace('/\/.*$/', '', $raw);
$raw = preg_replace('/^www\./i', '', $raw);

if ($raw === '' || !preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+$/', $raw)) {
    echo json_encode(array(
        'ok' => false,
        'message' => 'Tên miền không hợp lệ. Vui lòng nhập dạng: tenmien.vn hoặc tenmien.com'
    ), JSON_UNESCAPED_UNICODE);
    exit;
}

$hasDns = @checkdnsrr($raw, 'A') || @checkdnsrr($raw, 'NS') || @checkdnsrr($raw, 'MX') || @checkdnsrr($raw, 'AAAA');

if ($hasDns) {
    echo json_encode(array(
        'ok' => true,
        'domain' => $raw,
        'available' => false,
        'message' => 'Tên miền "' . $raw . '" hiện đã có bản ghi DNS hoạt động. Bạn vẫn có thể để lại SĐT để Sota kiểm tra gia hạn / chuyển đổi hoặc gợi ý tên miền tương tự.'
    ), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(array(
        'ok' => true,
        'domain' => $raw,
        'available' => true,
        'message' => 'Tên miền "' . $raw . '" có thể đăng ký! Hãy giữ tên miền ngay với chuyên viên Sota Gia Lai.'
    ), JSON_UNESCAPED_UNICODE);
}
