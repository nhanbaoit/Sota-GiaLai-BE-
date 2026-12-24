<?php
if (!defined('SOURCES')) die("Error");

/* SEO */
$seopage = $d->rawQueryOne("select * from #_seopage where type = ? limit 0,1", array('tuyen-dung'));
$seo->setSeo('h1', 'Tuyển dụng — Gia nhập SOTA Gia Lai');
if (!empty($seopage['title' . $seolang])) $seo->setSeo('title', $seopage['title' . $seolang]);
else $seo->setSeo('title', 'Tuyển dụng — Gia nhập đội ngũ SOTA Gia Lai');
if (!empty($seopage['keywords' . $seolang])) $seo->setSeo('keywords', $seopage['keywords' . $seolang]);
if (!empty($seopage['description' . $seolang])) $seo->setSeo('description', $seopage['description' . $seolang]);
else $seo->setSeo('description', 'Cơ hội nghề nghiệp tại SOTA Gia Lai: Phát triển Web, Kinh doanh B2B, Sale Marketing, Content SEO và Thực tập sinh. Môi trường trẻ trung, thu nhập hấp dẫn.');
$seo->setSeo('url', $func->getPageURL());

/* Breadcrumbs */
if (isset($title_crumb) && $title_crumb != '') $breadcr->setBreadCrumbs($com, $title_crumb);
$breadcrumbs = $breadcr->getBreadCrumbs();

/* Danh mục nhóm vị trí */
$job_lists = $d->rawQuery("select id, ten$lang, tenkhongdauvi from #_news_list where type = ? and hienthi > 0 order by stt, id asc", array('tuyen-dung'));

/* Danh sách vị trí đang tuyển */
$jobs_all = $d->rawQuery("select id, id_list, ten$lang, tenkhongdauvi, mota$lang, options, noibat from #_news where type = ? and hienthi > 0 order by stt, id desc", array('tuyen-dung'));

$jobs_by_list = array();
foreach ($jobs_all as $job) {
    $lid = (int)$job['id_list'];
    if (!isset($jobs_by_list[$lid])) $jobs_by_list[$lid] = array();
    $jobs_by_list[$lid][] = $job;
}
