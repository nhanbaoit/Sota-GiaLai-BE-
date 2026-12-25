<?php
	include "ajax_config.php";

	if(isset($_POST['id']))
	{
		$flag = 1;
		$slug = (isset($_POST['slug'])) ? trim(htmlspecialchars($_POST['slug'])) : '';
		$id = (isset($_POST['id'])) ? (int)$_POST['id'] : 0;
		$copy = (isset($_POST['copy'])) ? (int)$_POST['copy'] : 0;
		$com = (isset($_POST['com'])) ? trim(htmlspecialchars($_POST['com'])) : '';
		$act = (isset($_POST['act'])) ? trim(htmlspecialchars($_POST['act'])) : '';

		$reserved_slugs = array(
			'lien-he', 'gioi-thieu', 'tin-tuc', 'du-an', 'dich-vu',
			'tuyen-dung', 'video', 'san-pham', 'tim-kiem', 'tags-tin-tuc',
			'gio-hang', 'ngon-ngu', 'vi', 'en', 'sitemap', 'index', 'account',
			'sota', 'assets', 'upload', 'libraries', 'sources', 'templates',
			'images', 'thumbs', 'api', 'ajax'
		);
		if($slug === '' || in_array($slug, $reserved_slugs, true))
		{
			$flag = 0;
		}

		// Xác định bảng hiện tại để chỉ bỏ qua chính record đang sửa (tránh bỏ sót nhầm ID trùng ở bảng khác)
		$currentTable = '';
		if($com === 'product')
		{
			if(strpos($act, '_list') !== false) $currentTable = '#_product_list';
			elseif(strpos($act, '_cat') !== false) $currentTable = '#_product_cat';
			elseif(strpos($act, '_item') !== false) $currentTable = '#_product_item';
			elseif(strpos($act, '_sub') !== false) $currentTable = '#_product_sub';
			elseif(strpos($act, '_brand') !== false) $currentTable = '#_product_brand';
			else $currentTable = '#_product';
		}
		elseif($com === 'news')
		{
			if(strpos($act, '_list') !== false) $currentTable = '#_news_list';
			elseif(strpos($act, '_cat') !== false) $currentTable = '#_news_cat';
			elseif(strpos($act, '_item') !== false) $currentTable = '#_news_item';
			elseif(strpos($act, '_sub') !== false) $currentTable = '#_news_sub';
			else $currentTable = '#_news';
		}
		elseif($com === 'tags')
		{
			$currentTable = '#_tags';
		}

		// Chỉ kiểm tra trùng với các bảng/type thực sự được router.php định tuyến URL công khai
		$routable_checks = array(
			'#_product_list' => array('san-pham'),
			'#_product_cat'  => array('san-pham'),
			'#_product_item' => array('san-pham'),
			'#_product'      => array('san-pham'),
			'#_news_list'    => array('dich-vu'),
			'#_news'         => array('video', 'dich-vu', 'tuyen-dung', 'du-an', 'tin-tuc')
		);

		if($flag)
		{
			foreach($routable_checks as $tbl => $allowedTypes)
			{
				$placeholders = implode(',', array_fill(0, count($allowedTypes), '?'));
				$params = $allowedTypes;
				$excludeSql = '';
				if($id && !$copy && $tbl === $currentTable)
				{
					$excludeSql = " AND id <> ?";
					$params[] = $id;
				}
				$params[] = $slug;
				$params[] = $slug;

				$check = $d->rawQueryOne(
					"select id from $tbl where type in ($placeholders)$excludeSql and (tenkhongdauvi = ? or tenkhongdauen = ?) limit 0,1",
					$params
				);
				if(!empty($check['id']))
				{
					$flag = 0;
					break;
				}
			}
		}

		echo $flag;
	}
	else
	{
		echo 0;
	}
?>