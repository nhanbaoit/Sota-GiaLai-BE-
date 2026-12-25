<?php
    /* Hero trang chủ */
    $nametype = "hero-home";
    $config['static'][$nametype]['title_main'] = "Hero Trang chủ (Tìm tên miền)";
    $config['static'][$nametype]['tieude'] = true;
    $config['static'][$nametype]['mota'] = true;
    $config['static'][$nametype]['mota_cke'] = false;
    $config['static'][$nametype]['noidung'] = true;
    $config['static'][$nametype]['noidung_cke'] = false;
    $config['static'][$nametype]['typewriter_domains'] = true;

    /* Khối CTA cuối trang */
    $nametype = "cta-strip";
    $config['static'][$nametype]['title_main'] = "Khối CTA cuối trang";
    $config['static'][$nametype]['tieude'] = true;
    $config['static'][$nametype]['mota'] = true;
    $config['static'][$nametype]['mota_cke'] = false;
    $config['static'][$nametype]['noidung'] = true;
    $config['static'][$nametype]['noidung_cke'] = false;

    /* Giới thiệu */
    $nametype = "gioi-thieu";
    $config['static'][$nametype]['title_main'] = "Giới thiệu";
    $config['static'][$nametype]['images'] = true;
    $config['static'][$nametype]['images2'] = false;
    $config['static'][$nametype]['file'] = false;
    $config['static'][$nametype]['tieude'] = true;
    $config['static'][$nametype]['mota'] = true;
    $config['static'][$nametype]['mota_cke'] = true;
    $config['static'][$nametype]['noidung'] = true;
    $config['static'][$nametype]['noidung_cke'] = true;
    $config['static'][$nametype]['seo'] = false;
    $config['static'][$nametype]['width'] = 465;
    $config['static'][$nametype]['height'] = 315;    
    $config['static'][$nametype]['width1'] = 440;
    $config['static'][$nametype]['height1'] = 325;
    /*$config['static'][$nametype]['gallery'] = array(
        $nametype => array(
            "title_main_photo" => "Hình ảnh chứng nhận",
            "title_sub_photo" => "Hình ảnh",
            "number_photo" => 3,
            "images_photo" => true,
            "cart_photo" => true,
            "avatar_photo" => true,
            "tieude_photo" => true,
            "width_photo" => 560,
            "height_photo" => 560,
            "thumb_photo" => '100x100x1',
            "img_type_photo" => '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF'
        ),
        
    );*/
    $config['static'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';
    $config['static'][$nametype]['file_type'] = 'doc|docx|pdf|rar|zip|ppt|pptx|DOC|DOCX|PDF|RAR|ZIP|PPT|PPTX|xls|jpg|png|gif|JPG|PNG|GIF|xls|XLS';

 
    /* Slogan */
    /*$nametype = "slogan";
    $config['static'][$nametype]['title_main'] = "Slogan";
    $config['static'][$nametype]['tieude'] = true;*/

    /* Liên hệ */
    $nametype = "lienhe";
    $config['static'][$nametype]['title_main'] = "Liên hệ";
    $config['static'][$nametype]['lienhe_badge'] = true;
    $config['static'][$nametype]['tieude'] = true;
    $config['static'][$nametype]['mota'] = true;
    $config['static'][$nametype]['mota_cke'] = false;
    $config['static'][$nametype]['noidung'] = true;
    $config['static'][$nametype]['noidung_cke'] = true;
    $config['static'][$nametype]['lienhe_summary'] = true;
 
    /* Footer */
    $nametype = "footer";
    $config['static'][$nametype]['title_main'] = "Footer";
    $config['static'][$nametype]['tieude'] = false;
    $config['static'][$nametype]['noidung'] = false;
    $config['static'][$nametype]['noidung_cke'] = false;
    $config['static'][$nametype]['footer_links'] = true;
    $config['static'][$nametype]['default_links'] = array(
        'col1_title' => 'Dịch vụ cốt lõi',
        'col1_items' => array(
            array('label' => 'Thiết kế Website chuẩn SEO', 'url' => '#projects'),
            array('label' => 'Đăng ký Tên miền chính chủ', 'url' => '#domain-pricing'),
            array('label' => 'Hosting NVMe SSD', 'url' => '#pricing'),
            array('label' => 'Branding & Quảng cáo Google', 'url' => 'dich-vu'),
            array('label' => 'Sản phẩm & Bảng giá', 'url' => 'san-pham'),
        ),
        'col2_title' => 'Thông tin & Hỗ trợ',
        'col2_items' => array(
            array('label' => 'Về SOTA Group', 'url' => 'gioi-thieu'),
            array('label' => 'Quy trình thiết kế 6 bước', 'url' => '#process'),
            array('label' => 'Tin tức & Kiến thức', 'url' => 'tin-tuc'),
            array('label' => 'Tuyển dụng Gia Lai', 'url' => 'tuyen-dung'),
            array('label' => 'Liên hệ & Báo giá', 'url' => 'lien-he'),
        ),
    );
?>