<?php
if (!defined('SOURCES')) die("Error");

/* 1. Trang tĩnh trang chủ */
$heroStatic = $d->rawQueryOne("select ten$lang, mota$lang, noidung$lang, options from #_static where type = ? and hienthi > 0 limit 0,1", array('hero-home'));
$ctaStatic = $d->rawQueryOne("select ten$lang, mota$lang, noidung$lang from #_static where type = ? and hienthi > 0 limit 0,1", array('cta-strip'));

/* 2. Bảng giá tên miền */
$domainsAll = $d->rawQuery("select id, ten$lang, mota$lang, options, noibat from #_news where type = ? and hienthi > 0 order by stt, id asc", array('bang-gia-ten-mien'));
$domainsFeatured = array();
$domainsMarquee = array();
$domainsJsList = array();

foreach ($domainsAll as $dm) {
    $opt = (!empty($dm['options'])) ? json_decode($dm['options'], true) : array();
    if (!is_array($opt)) $opt = array();
    $dm['_opt'] = $opt;

    if (!empty($dm['noibat']) && count($domainsFeatured) < 6) {
        $domainsFeatured[] = $dm;
    }
    if (!empty($dm['noibat']) || !empty($opt['gia_cu'])) {
        $domainsMarquee[] = $dm;
    }
    $domainsJsList[] = array(
        'tld' => strtoupper($dm['ten' . $lang]),
        'init' => $opt['gia_khoitao'] ?? '',
        'renew' => $opt['gia_duytri'] ?? '',
        'transfer' => !empty($opt['gia_transfer']) ? $opt['gia_transfer'] : 'Miễn phí',
        'group' => $opt['nhom'] ?? 'intl',
    );
}

/* 3. Dự án đã thực hiện */
$duan_list = $d->rawQuery("select id, ten$lang, tenkhongdauvi from #_news_list where type = ? and hienthi > 0 order by stt, id asc", array('du-an'));
$duan_list_map = array();
foreach ($duan_list as $dl) {
    $duan_list_map[$dl['id']] = $dl['tenkhongdauvi'];
}
$duan = $d->rawQuery("select id, id_list, ten$lang, tenkhongdau$lang, mota$lang, photo from #_news where type = ? and hienthi > 0 order by stt, id asc", array('du-an'));

/* 4. Gói Hosting (4 tabs) & Thông số kỹ thuật */
$hosting_list = $d->rawQuery("select id, ten$lang, tenkhongdauvi from #_news_list where type = ? and hienthi > 0 order by stt, id asc", array('goi-hosting'));
$hosting_raw = $d->rawQuery("select id, id_list, ten$lang, mota$lang, options, noibat from #_news where type = ? and hienthi > 0 order by stt, id asc", array('goi-hosting'));
$hosting_by_list = array();
foreach ($hosting_raw as $hr) {
    $opt = (!empty($hr['options'])) ? json_decode($hr['options'], true) : array();
    if (!is_array($opt)) $opt = array();
    $hr['_opt'] = $opt;
    $hosting_by_list[$hr['id_list']][] = $hr;
}
$hosting_specs = $d->rawQuery("select ten$lang, mota$lang from #_news where type = ? and hienthi > 0 order by stt, id asc", array('thong-so-hosting'));

/* 5. Dịch vụ mở rộng (Bento Grid) */
$bento_services = $d->rawQuery("select id, ten$lang, mota$lang, photo, options from #_news where type = ? and hienthi > 0 order by stt, id asc", array('dich-vu-mo-rong'));

/* 6. Quy trình thiết kế */
$quytrinh = $d->rawQuery("select id, ten$lang, mota$lang, photo from #_news where type = ? and hienthi > 0 order by stt, id asc", array('quy-trinh'));

/* 7. Thành tựu (Stats) */
$thanhtuu = $d->rawQuery("select id, ten$lang, options from #_news where type = ? and hienthi > 0 order by stt, id asc", array('thanh-tuu'));

/* 8. Đối tác & Hoạt động */
$doitac_truong = $d->rawQuery("select ten$lang, photo from #_photo where type = ? and act <> ? and hienthi > 0 and photo <> '' order by stt, id asc", array('doi-tac-truong', 'photo_static'));
$doitac_dn = $d->rawQuery("select ten$lang, photo from #_photo where type = ? and act <> ? and hienthi > 0 and photo <> '' order by stt, id asc", array('doi-tac-dn', 'photo_static'));
$orbitSchoolCap = 12;
$orbitBizCap = 16;
$doitac_truong_orbit = array_slice($doitac_truong, 0, $orbitSchoolCap);
$doitac_dn_orbit = array_slice($doitac_dn, 0, $orbitBizCap);
$partners_total = count($doitac_truong) + count($doitac_dn);
$partners_has_overflow = (count($doitac_truong) > $orbitSchoolCap || count($doitac_dn) > $orbitBizCap);
$hoatdong = $d->rawQuery("select ten$lang, photo from #_photo where type = ? and act <> ? and hienthi > 0 and photo <> '' order by stt, id asc", array('hoat-dong', 'photo_static'));

/* 9. Cảm nhận khách hàng (chia 3 cột) */
$kh = $d->rawQuery("select ten$lang, mota$lang, diachi, options from #_news where type = ? and hienthi > 0 order by stt, id asc", array('feedback'));
$review_cols = array(0 => array(), 1 => array(), 2 => array());
foreach ($kh as $idx => $rev) {
    $opt = (!empty($rev['options'])) ? json_decode($rev['options'], true) : array();
    $rev['_stars'] = max(1, min(5, (int)($opt['stars'] ?? 5)));
    $review_cols[$idx % 3][] = $rev;
}

/* SEO */
$seoDB = $seo->getSeoDB(0, 'setting', 'capnhat', 'setting');
if (!empty($seoDB['title' . $seolang])) $seo->setSeo('h1', $seoDB['title' . $seolang]);
if (!empty($seoDB['title' . $seolang])) $seo->setSeo('title', $seoDB['title' . $seolang]);
if (!empty($seoDB['keywords' . $seolang])) $seo->setSeo('keywords', $seoDB['keywords' . $seolang]);
if (!empty($seoDB['description' . $seolang])) $seo->setSeo('description', $seoDB['description' . $seolang]);
$seo->setSeo('url', $func->getPageURL());
$img_json_bar = (isset($logo['options']) && $logo['options'] != '') ? json_decode($logo['options'], true) : null;
if ($img_json_bar == null || ($img_json_bar['p'] != $logo['photo'])) {
    $img_json_bar = $func->getImgSize($logo['photo'], UPLOAD_PHOTO_L . $logo['photo']);
    if (!empty($logo['id'])) {
        $seo->updateSeoDB(json_encode($img_json_bar), 'photo', $logo['id']);
    }
}
if (is_array($img_json_bar) && count($img_json_bar) > 0) {
    $seo->setSeo('photo', $config_base . THUMBS . '/' . $img_json_bar['w'] . 'x' . $img_json_bar['h'] . 'x2/' . UPLOAD_PHOTO_L . $logo['photo']);
    $seo->setSeo('photo:width', $img_json_bar['w']);
    $seo->setSeo('photo:height', $img_json_bar['h']);
    $seo->setSeo('photo:type', $img_json_bar['m']);
}
