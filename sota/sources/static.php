<?php
	if(!defined('SOURCES')) die("Error");

	/* Kiểm tra active static */
	if(isset($config['static']))
	{
		$arrCheck = array();
		foreach($config['static'] as $k => $v) $arrCheck[] = $k;
		if(!count($arrCheck) || !in_array($type,$arrCheck)) $func->transfer("Trang không tồn tại", "index.php", false);
	}
	else
	{
		$func->transfer("Trang không tồn tại", "index.php", false);
	}

	switch($act)
	{
		case "capnhat":
			get_static();
			$template = "static/man/item_add";
			break;
		case "save":
			save_static();
			break;

		default:
			$template = "404";
	}

	/* Get static */
	function get_static()
	{
		global $d, $item, $type;

		$item = $d->rawQueryOne("select * from #_static where type = ? limit 0,1",array($type));
	}

	/* Save static */
	function save_static()
	{
		global $d, $config, $func, $com, $type;
		
		if(empty($_POST)) $func->transfer("Không nhận được dữ liệu", "index.php?com=static&act=capnhat&type=".$type, false);

		$static = $d->rawQueryOne("select * from #_static where type = ? limit 0,1",array($type));

		/* Post dữ liệu */
		$data = (isset($_POST['data'])) ? $_POST['data'] : array();
		foreach($data as $column => $value)
		{
			$data[$column] = htmlspecialchars($value);
		}

		$data['tenkhongdauvi'] = (isset($data['tenvi'])) ? $func->changeTitle($data['tenvi']) : '';
		$data['tenkhongdauen'] = (isset($data['tenen'])) ? $func->changeTitle($data['tenen']) : '';
		$data['hienthi'] = (isset($data['hienthi'])) ? 1 : 0;
		$data['type'] = $type;

		/* Footer Links JSON config (stored cleanly outside htmlspecialchars loop) */
		if(isset($config['static'][$type]['footer_links']) && $config['static'][$type]['footer_links'] == true)
		{
			$footerCfgPost = (isset($_POST['footer_cfg']) && is_array($_POST['footer_cfg'])) ? $_POST['footer_cfg'] : array();
			$parseFooterCol = function($titleKey, $itemsKey) use ($footerCfgPost) {
				$title = trim((string)($footerCfgPost[$titleKey] ?? ''));
				$labels = (isset($footerCfgPost[$itemsKey]['label']) && is_array($footerCfgPost[$itemsKey]['label'])) ? $footerCfgPost[$itemsKey]['label'] : array();
				$urls = (isset($footerCfgPost[$itemsKey]['url']) && is_array($footerCfgPost[$itemsKey]['url'])) ? $footerCfgPost[$itemsKey]['url'] : array();
				$items = array();
				$max = max(count($labels), count($urls));
				for($i = 0; $i < $max; $i++)
				{
					$lbl = trim((string)($labels[$i] ?? ''));
					$u = trim((string)($urls[$i] ?? ''));
					if($lbl !== '' && $u !== '')
					{
						$items[] = array('label' => $lbl, 'url' => $u);
					}
				}
				return array($title, $items);
			};
			list($c1Title, $c1Items) = $parseFooterCol('col1_title', 'col1_items');
			list($c2Title, $c2Items) = $parseFooterCol('col2_title', 'col2_items');
			$data['options'] = json_encode(array(
				'col1_title' => $c1Title,
				'col1_items' => $c1Items,
				'col2_title' => $c2Title,
				'col2_items' => $c2Items,
			), JSON_UNESCAPED_UNICODE);
		}

		/* Post Seo */
		if(isset($config['static'][$type]['seo']) && $config['static'][$type]['seo'] == true)
		{
			$dataSeo = (isset($_POST['dataSeo'])) ? $_POST['dataSeo'] : null;
			if($dataSeo)
			{
				foreach($dataSeo as $column => $value)
				{
					$dataSeo[$column] = htmlspecialchars($value);
				}
			}
		}

		if(isset($_FILES['file']))
		{
			$file_name = $func->uploadName($_FILES['file']["name"]);
			if($photo = $func->uploadImage("file", $config['static'][$type]['img_type'],UPLOAD_NEWS,$file_name))
			{
				$data['photo'] = $photo;
				$row = $d->rawQueryOne("select id, photo from #_static where type = ? limit 0,1",array($type));
				if($row['id']) $func->delete_file(UPLOAD_NEWS.$row['photo']);
			}
		}

		if(isset($_FILES['file1']))
		{
			$file_name1 = $func->uploadName($_FILES['file1']["name"]);
			if($photo1 = $func->uploadImage("file1", $config['static'][$type]['img_type'],UPLOAD_NEWS,$file_name1))
			{
				$data['photo1'] = $photo1;
				$row = $d->rawQueryOne("select id, photo1 from #_static where type = ? limit 0,1",array($type));
				if($row['id']) $func->delete_file(UPLOAD_NEWS.$row['photo1']);
			}
		}

		if(isset($_FILES['file-taptin']))
		{
			$file_name = $func->uploadName($_FILES['file-taptin']["name"]);
			if($taptin = $func->uploadImage("file-taptin", $config['static'][$type]['file_type'],UPLOAD_FILE,$file_name))
			{
				$data['taptin'] = $taptin;
				$row = $d->rawQueryOne("select id, taptin from #_static where type = ? limit 0,1",array($type));
				if($row['id']) $func->delete_file(UPLOAD_FILE.$row['taptin']);
			}
		}

		if($static['id'])
		{
			$data['ngaysua'] = time();

			$d->where('type',$type);
			if($d->update('static',$data))
			{
				/* SEO */
				if(isset($config['static'][$type]['seo']) && $config['static'][$type]['seo'] == true)
				{
					$d->rawQuery("delete from #_seo where com = ? and act = ? and type = ?",array($com,'capnhat',$type));

					$dataSeo['idmuc'] = 0;
					$dataSeo['com'] = $com;
					$dataSeo['act'] = 'capnhat';
					$dataSeo['type'] = $type;
					$d->insert('seo',$dataSeo);
				}

				$func->redirect("index.php?com=static&act=capnhat&type=".$type);
			}
			else $func->transfer("Cập nhật dữ liệu bị lỗi", "index.php?com=static&act=capnhat&type=".$type, false);
		}
		else
		{
			if(
				(isset($data['tenvi']) && $data['tenvi'] != '') || 
				(isset($data['motavi']) && $data['motavi'] != '') || 
				(isset($data['noidungvi']) && $data['noidungvi'] != '') ||
				(isset($data['options']) && $data['options'] != ''))
			{
				$data['ngaytao'] = time();

				if($d->insert('static',$data))
				{
					/* SEO */
					if(isset($config['static'][$type]['seo']) && $config['static'][$type]['seo'] == true)
					{
						$dataSeo['idmuc'] = 0;
						$dataSeo['com'] = $com;
						$dataSeo['act'] = 'capnhat';
						$dataSeo['type'] = $type;
						$d->insert('seo',$dataSeo);
					}

					$func->redirect("index.php?com=static&act=capnhat&type=".$type);
				}
				else $func->transfer("Lưu dữ liệu bị lỗi", "index.php?com=static&act=capnhat&type=".$type, false);
			}
			$func->transfer("Dữ liệu rỗng", "index.php?com=static&act=capnhat&type=".$type, false);
		}
	}
?>