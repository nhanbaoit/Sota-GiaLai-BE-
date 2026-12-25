<?php
	include "ajax_config.php";

	if(isset($_POST['id']))
	{
		$flag = 1;
		$slug = (isset($_POST['slug'])) ? trim(htmlspecialchars($_POST['slug'])) : '';
		$id = (isset($_POST['id'])) ? (int)$_POST['id'] : 0;
		$copy = (isset($_POST['copy'])) ? (int)$_POST['copy'] : 0;
		$where = ($id && !$copy) ? "id <> $id AND " : "";

		$reserved_slugs = array(
			'lien-he', 'gioi-thieu', 'tin-tuc', 'du-an', 'dich-vu',
			'tuyen-dung', 'video', 'san-pham', 'tim-kiem', 'tags-tin-tuc',
			'gio-hang', 'ngon-ngu', 'vi', 'en', 'sitemap', 'index', 'account'
		);
		if($slug === '' || in_array($slug, $reserved_slugs, true))
		{
			$flag = 0;
		}

		$table = array(
			"#_product_list",
			"#_product_cat",
			"#_product_item",
			"#_product_sub",
			"#_product_brand",
			"#_product",
			"#_news_list",
			"#_news_cat",
			"#_news_item",
			"#_news_sub",
			"#_news",
			"#_tags"
		);

		if($flag && isset($table) && count($table) > 0)
		{
			foreach($table as $v)
			{
				$check = $d->rawQueryOne("select id from $v where $where (tenkhongdauvi = ? or tenkhongdauen = ?) limit 0,1",array($slug,$slug));
				if($check['id'])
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