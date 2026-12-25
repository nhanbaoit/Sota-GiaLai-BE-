<?php
if (!defined('SOURCES')) die("Error");
/* Query allpage */
$favicon = $d->rawQueryOne("select photo from #_photo where type = ? and act = ? and hienthi > 0 limit 0,1", array('favicon', 'photo_static'));
$logo = $d->rawQueryOne("select id, photo from #_photo where type = ? and act = ? limit 0,1", array('logo', 'photo_static'));

// $banner = $d->rawQueryOne("select id, photo from #_photo where type = ? and act = ? limit 0,1",array('banner','photo_static'));

$splistmenu = $d->rawQuery("select ten$lang, tenkhongdauvi, id,photo from #_product_list where type = ? and hienthi > 0 order by stt asc, id asc", array('san-pham'));
$dv_listmenu = $d->rawQuery("select ten$lang, tenkhongdauvi, id,photo from #_news_list where type = ? and hienthi > 0 order by stt asc, id asc", array('dich-vu'));

/* Menu dropdown động đồng bộ từ Admin (Dịch vụ & Sản phẩm) */
$dv_menu_all = $d->rawQuery("select id, id_list, ten$lang, tenkhongdauvi, noibat from #_news where type = ? and hienthi > 0 order by stt asc, id desc", array('dich-vu'));
$dv_menu_by_list = array();
if (!empty($dv_menu_all)) {
    foreach ($dv_menu_all as $dvRow) {
        $dv_menu_by_list[(int)$dvRow['id_list']][] = $dvRow;
    }
}

$brandingCatId = 0;
$quantriCatId = 0;
if (!empty($dv_listmenu)) {
    foreach ($dv_listmenu as $catIdx => $catRow) {
        if ($catIdx === 0) $brandingCatId = (int)$catRow['id'];
        if (($catRow['tenkhongdauvi'] ?? '') === 'branding-phat-trien') $brandingCatId = (int)$catRow['id'];
        if (($catRow['tenkhongdauvi'] ?? '') === 'quan-tri-van-hanh') $quantriCatId = (int)$catRow['id'];
    }
}

$brandingMenuItems = ($brandingCatId > 0 && !empty($dv_menu_by_list[$brandingCatId]))
    ? $dv_menu_by_list[$brandingCatId]
    : array();

$quantriMenuItems = ($quantriCatId > 0 && !empty($dv_menu_by_list[$quantriCatId]))
    ? $dv_menu_by_list[$quantriCatId]
    : array();

$qtFanpageRow = $d->rawQueryOne("select ten$lang, tenkhongdauvi from #_news where type = ? and tenkhongdauvi = ? and hienthi > 0 limit 0,1", array('tin-tuc', 'seo-fanpage-facebook-len-google'));
if (!empty($qtFanpageRow['tenkhongdauvi'])) {
    $hasFanpageSlug = false;
    foreach ($quantriMenuItems as $qm) {
        if (($qm['tenkhongdauvi'] ?? '') === 'seo-fanpage-facebook-len-google') {
            $hasFanpageSlug = true;
            break;
        }
    }
    if (!$hasFanpageSlug) {
        $quantriMenuItems[] = array(
            'ten' . $lang => 'Quản trị fanpage',
            'tenkhongdauvi' => $qtFanpageRow['tenkhongdauvi'],
        );
    }
}

$footer = $d->rawQueryOne("select ten$lang, noidung$lang, options, hienthi from #_static where type = ? limit 0,1", array('footer'));
$footerDefaults = $config['static']['footer']['default_links'] ?? array();
$footerOpt = (!empty($footer['options'])) ? json_decode($footer['options'], true) : null;
if (!is_array($footerOpt) && !empty($footer['options'])) {
    $footerOpt = json_decode(htmlspecialchars_decode($footer['options']), true);
}
$footerUseSaved = (is_array($footerOpt) && (!isset($footer['hienthi']) || (int)$footer['hienthi'] > 0));
$footerCols = array(
    array(
        'title' => ($footerUseSaved && isset($footerOpt['col1_title']) && trim((string)$footerOpt['col1_title']) !== '')
            ? trim((string)$footerOpt['col1_title'])
            : ($footerDefaults['col1_title'] ?? 'Dịch vụ cốt lõi'),
        'items' => ($footerUseSaved && isset($footerOpt['col1_items']) && is_array($footerOpt['col1_items']))
            ? $footerOpt['col1_items']
            : ($footerDefaults['col1_items'] ?? array()),
    ),
    array(
        'title' => ($footerUseSaved && isset($footerOpt['col2_title']) && trim((string)$footerOpt['col2_title']) !== '')
            ? trim((string)$footerOpt['col2_title'])
            : ($footerDefaults['col2_title'] ?? 'Thông tin & Hỗ trợ'),
        'items' => ($footerUseSaved && isset($footerOpt['col2_items']) && is_array($footerOpt['col2_items']))
            ? $footerOpt['col2_items']
            : ($footerDefaults['col2_items'] ?? array()),
    ),
);
$social1 = $d->rawQuery("select ten$lang, photo, link from #_photo where type = ? and hienthi > 0 order by stt,id desc", array('mxh'));
// $socialpage = $d->rawQuery("select ten$lang, photo, link,mota$lang from #_photo where type = ? and hienthi > 0 order by stt,id desc",array('social-page'));

$cs = $d->rawQuery("select ten$lang, tenkhongdau$lang from #_news where type = ? and hienthi > 0 order by stt,id desc ", array('chinh-sach'));

//$tagsProduct = $d->rawQuery("select ten$lang, tenkhongdauvi, tenkhongdauen, id from #_tags where type = ? and noibat > 0 order by stt,id desc",array('san-pham'));

/* Get statistic */
$counter = $statistic->getCounter();
$online = $statistic->getOnline();

/* Newsletter */
if (isset($_POST['submit-newsletter'])) {
    if ($func->verifyRecaptchaPost('recaptcha_response_newsletter', 'newsletter')) {
        $data = array();
        $data['ten'] = (isset($_REQUEST['name-newsletter']) && $_REQUEST['name-newsletter'] != '') ? htmlspecialchars($_REQUEST['name-newsletter']) : '';
        $data['dienthoai'] = (isset($_REQUEST['phone-newsletter']) && $_REQUEST['phone-newsletter'] != '') ? htmlspecialchars($_REQUEST['phone-newsletter']) : '';
        $data['email'] = (isset($_REQUEST['email-newsletter']) && $_REQUEST['email-newsletter'] != '') ? htmlspecialchars($_REQUEST['email-newsletter']) : '';
        $data['diachi'] = (isset($_REQUEST['diachi-newsletter']) && $_REQUEST['diachi-newsletter'] != '') ? htmlspecialchars($_REQUEST['diachi-newsletter']) : '';
        $data['noidung'] = (isset($_REQUEST['noidung-newsletter']) && $_REQUEST['noidung-newsletter'] != '') ? htmlspecialchars($_REQUEST['noidung-newsletter']) : '';
        $data['ngaytao'] = time();
        $data['type'] = 'newsletter';
        $d->insert('newsletter', $data);

        /* Gán giá trị gửi email */
        $strThongtin = '';
        $emailer->setEmail('tennguoigui', $data['ten']);
        $emailer->setEmail('emailnguoigui', $data['email']);
        $emailer->setEmail('dienthoainguoigui', $data['dienthoai']);
        $emailer->setEmail('diachinguoigui', $data['diachi']);
        $emailer->setEmail('tieudelienhe', 'Thư đăng ký');
        $emailer->setEmail('noidunglienhe', $data['noidung']);
        if ($emailer->getEmail('tennguoigui')) {
            $strThongtin .= '<span style="text-transform:capitalize">' . $emailer->getEmail('tennguoigui') . '</span><br>';
        }
        if ($emailer->getEmail('emailnguoigui')) {
            $strThongtin .= '<a href="mailto:' . $emailer->getEmail('emailnguoigui') . '" target="_blank">' . $emailer->getEmail('emailnguoigui') . '</a><br>';
        }
        if ($emailer->getEmail('dienthoainguoigui')) {
            $strThongtin .= 'Tel: ' . $emailer->getEmail('dienthoainguoigui') . '';
        }
        if ($emailer->getEmail('diachinguoigui')) {
            $strThongtin .= 'Địa chỉ: ' . $emailer->getEmail('diachinguoigui') . '';
        }
        $emailer->setEmail('thongtin', $strThongtin);

        /* Nội dung gửi email cho admin */
        $contentAdmin = '
            <table align="center" bgcolor="#dcf0f8" border="0" cellpadding="0" cellspacing="0" style="margin:0;padding:0;background-color:#f2f2f2;width:100%!important;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px" width="100%">
                <tbody>
                    <tr>
                        <td align="center" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal" valign="top">
                            <table border="0" cellpadding="0" cellspacing="0" style="margin-top:15px" width="600">
                                <tbody>
                                    <tr>
                                        <td align="center" id="m_-6357629121201466163headerImage" valign="bottom">
                                            <table cellpadding="0" cellspacing="0" style="border-bottom:3px solid ' . $emailer->getEmail('color') . ';padding-bottom:10px;background-color:#fff" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td bgcolor="#FFFFFF" style="padding:0" valign="top" width="100%">
                                                            <div style="color:#fff;background-color:f2f2f2;font-size:11px">&nbsp;</div>
                                                            <table style="width:100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>
                                                                            <a href="' . $emailer->getEmail('home') . '" style="border:medium none;text-decoration:none;color:#007ed3;margin:0px 0px 0px 20px" target="_blank">' . $emailer->getEmail('logo') . '</a>
                                                                        </td>
                                                                        <td style="padding:15px 20px 0 0;text-align:right">' . $emailer->getEmail('social') . '</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr style="background:#fff">
                                        <td align="left" height="auto" style="padding:15px" width="600">
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <h1 style="font-size:17px;font-weight:bold;color:#444;padding:0 0 5px 0;margin:0">Kính chào</h1>
                                                            <p style="margin:4px 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal">Bạn nhận được thư liên hệ từ khách hàng <span style="text-transform:capitalize">' . $emailer->getEmail('tennguoigui') . '</span> tại website ' . $emailer->getEmail('company:website') . '.</p>
                                                            <h3 style="font-size:13px;font-weight:bold;color:' . $emailer->getEmail('color') . ';text-transform:uppercase;margin:20px 0 0 0;padding: 0 0 5px;border-bottom:1px solid #ddd">Thông tin liên hệ <span style="font-size:12px;color:#777;text-transform:none;font-weight:normal">(Ngày ' . date('d', $emailer->getEmail('datesend')) . ' tháng ' . date('m', $emailer->getEmail('datesend')) . ' năm ' . date('Y H:i:s', $emailer->getEmail('datesend')) . ')</span></h3>
                                                        </td>
                                                    </tr>
                                                <tr>
                                                <td style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px">
                                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding:3px 0px;border-top:0;border-left:0;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal" valign="top">' . $emailer->getEmail('thongtin') . '</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="border-top:0;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444" valign="top">&nbsp;
                                                            <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal;margin-top:0"><strong>Tiêu đề: </strong> ' . $emailer->getEmail('tieudelienhe') . '<br>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                <p style="margin:4px 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal"><i>' . $emailer->getEmail('noidunglienhe') . '</i></p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>&nbsp;
                                                    <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal;border:1px ' . $emailer->getEmail('color') . ' dashed;padding:10px;list-style-type:none">Bạn cần được hỗ trợ ngay? Chỉ cần gửi mail về <a href="mailto:' . $emailer->getEmail('company:email') . '" style="color:' . $emailer->getEmail('color') . ';text-decoration:none" target="_blank"> <strong>' . $emailer->getEmail('company:email') . '</strong> </a>, hoặc gọi về hotline <strong style="color:' . $emailer->getEmail('color') . '">' . $emailer->getEmail('company:hotline') . '</strong> ' . $emailer->getEmail('company:worktime') . '. ' . $emailer->getEmail('company:website') . ' luôn sẵn sàng hỗ trợ bạn bất kì lúc nào.</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>&nbsp;
                                                <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;margin:0;padding:0;line-height:18px;color:#444;font-weight:bold">Một lần nữa ' . $emailer->getEmail('company:website') . ' cảm ơn quý khách.</p>
                                                <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal;text-align:right"><strong><a href="' . $emailer->getEmail('home') . '" style="color:' . $emailer->getEmail('color') . ';text-decoration:none;font-size:14px" target="_blank">' . $emailer->getEmail('company') . '</a> </strong></p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center">
                        <table width="600">
                            <tbody>
                                <tr>
                                    <td>
                                    <p align="left" style="font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:18px;color:#4b8da5;padding:10px 0;margin:0px;font-weight:normal">Quý khách nhận được email này vì đã liên hệ tại ' . $emailer->getEmail('company:website') . '.<br>
                                    Để chắc chắn luôn nhận được email thông báo, phản hồi từ ' . $emailer->getEmail('company:website') . ', quý khách vui lòng thêm địa chỉ <strong><a href="mailto:' . $emailer->getEmail('email') . '" target="_blank">' . $emailer->getEmail('email') . '</a></strong> vào số địa chỉ (Address Book, Contacts) của hộp email.<br>
                                    <b>Địa chỉ:</b> ' . $emailer->getEmail('company:address') . '</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        </td>
                    </tr>
                </tbody>
            </table>';

        /* Send email admin */
        $arrayEmail = null;
        $subject = "Thư liên hệ từ " . $setting['ten' . $lang];
        $message = $contentAdmin;
        $file = 'file';

        if (!empty($config['website']['sendmail'])) {
            $emailer->sendEmail("admin", $arrayEmail, $subject, $message, $file);
        }
        $func->transfer("Đăng ký nhận tin thành công!", $config_base);
    } else {
        $func->transfer("Đăng ký nhận tin thất bại. Vui lòng thử lại sau.", $config_base, false);
    }
}
