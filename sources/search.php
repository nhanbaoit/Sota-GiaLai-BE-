<?php  
	if(!defined('SOURCES')) die("Error");

	/* Tìm kiếm sản phẩm */
	$keywordRaw = isset($_GET['keyword']) ? trim(strip_tags($_GET['keyword'])) : '';
	if($keywordRaw !== ''){
		$tukhoa = htmlspecialchars($keywordRaw);
		$tukhoaSlug = $func->changeTitle($tukhoa);
		$likeRaw = '%' . $func->escapeLike($keywordRaw) . '%';

		if($tukhoaSlug !== ''){
			$likeSlug = '%' . $func->escapeLike($tukhoaSlug) . '%';
			$where = " (ten$lang LIKE ? or tenkhongdauvi LIKE ? or tenkhongdauen LIKE ? or mota$lang LIKE ?) and hienthi > 0";
			$params = array($likeRaw, $likeSlug, $likeSlug, $likeRaw);
		}else{
			$where = " (ten$lang LIKE ? or mota$lang LIKE ?) and hienthi > 0";
			$params = array($likeRaw, $likeRaw);
		}

		$curPage = $get_page;
		$per_page = 12;
		$startpoint = ($curPage * $per_page) - $per_page;
		$limit = " limit ".$startpoint.",".$per_page;
		$sql = "select id, id_list, photo, ten$lang, tenkhongdauvi, tenkhongdauen, mota$lang, gia, noibat from #_product where $where order by stt,id desc $limit";
		$product = $d->rawQuery($sql,$params);
		$sqlNum = "select count(*) as 'num' from #_product where $where order by stt,id desc";
		$count = $d->rawQueryOne($sqlNum,$params);
		$total = $count['num'];
		$url = $func->getCurrentPageURL();
		$paging = $func->pagination($total,$per_page,$curPage,$url);
	}

	$seopage = $d->rawQueryOne("select * from #_seopage where type = ? limit 0,1",array('tim-kiem'));
	$banner = $seopage['banner'] ?? '';
	/* SEO */
	$searchTitle = ($keywordRaw !== '') ? ('Tìm kiếm: ' . $keywordRaw . ' | SOTA Gia Lai') : ($title_crumb . ' | SOTA Gia Lai');
	$seo->setSeo('h1', $title_crumb);
	$seo->setSeo('title', $searchTitle);
	$seo->setSeo('description', 'Tìm kiếm sản phẩm, dịch vụ thiết kế website, hosting, tên miền và phần mềm tại SOTA Gia Lai.');

	/* breadCrumbs */
	$breadcr->setBreadCrumbs('',$title_crumb);
	$breadcrumbs = $breadcr->getBreadCrumbs();
?>