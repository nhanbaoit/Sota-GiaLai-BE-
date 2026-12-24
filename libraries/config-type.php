<?php
    /* Config type - Group */
    $config['group'] = array(
        "Nội dung Trang chủ" => array(
            "static" => array("hero-home", "cta-strip"),
            "news" => array("dich-vu-mo-rong", "quy-trinh", "thanh-tuu")
        ),
        "Tên miền & Hosting" => array(
            "news" => array( "goi-hosting", "thong-so-hosting", "bang-gia-ten-mien")
        ),
        "Trang tĩnh" => array(
            "static" => array("gioi-thieu", "lienhe", "footer")
        ),
        "Quản lý Dự án" => array(
            "news" => array("du-an")
        ),
        "Đối tác & Khách hàng" => array(
            "news" => array("feedback"),
            "photo" => array("doi-tac-truong", "doi-tac-dn", "hoat-dong")
        ),
        "Hình ảnh & Mạng xã hội" => array(
            "photo" => array("mxh", "slider"),
            "photo_static" => array("logo", "favicon")
        ),
        "Khách hàng đăng ký" => array(
            "newsletter" => array("tu-van", "ung-tuyen", "newsletter")
        )
    );

    /* Config type - Product */
    require_once LIBRARIES.'type/config-type-product.php';

    /* Config type - Tags */
    //require_once LIBRARIES.'type/config-type-tags.php';

    /* Config type - Newsletter */
    require_once LIBRARIES.'type/config-type-newsletter.php';

    /* Config type - News */
    require_once LIBRARIES.'type/config-type-news.php';

    /* Config type - Static */
    require_once LIBRARIES.'type/config-type-static.php';

    /* Config type - Photo */
    require_once LIBRARIES.'type/config-type-photo.php';

    /* Seo page */
    $config['seopage']['page'] = array(
        "gioi-thieu" => "Giới thiệu",
        "san-pham" => "Sản phẩm",
        "dich-vu" => "Dịch vụ",     
        "du-an" => "Dự án",              
        "tin-tuc" => "Tin tức",        
        "lien-he" => "Liên hệ",
        // "video" => "Video",        
        // "tim-kiem" => "Tìm kiếm"
    );
    $config['seopage']['width'] = 300;
    $config['seopage']['height'] = 200;
    $config['seopage']['thumb'] = '300x200x1';
    $config['seopage']['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';

    /* Setting */
    $config['setting']['diachi'] = true;
    $config['setting']['truso'] = true;
    $config['setting']['mst'] = true;
    $config['setting']['worktime'] = true;
    $config['setting']['dienthoai'] = true;
    $config['setting']['hotline'] = true;
    $config['setting']['hotline_kythuat'] = true;
    $config['setting']['hotline_ketoan'] = true;
    $config['setting']['hotline_cskh'] = true;
    $config['setting']['hotline_tuyendung'] = true;
    $config['setting']['tuvan_btn_text'] = true;
    $config['setting']['zalo'] = true;
    $config['setting']['oaidzalo'] = false;
    $config['setting']['copyright'] = true;
    $config['setting']['email'] = true;
    $config['setting']['website'] = true;
    $config['setting']['fanpage'] = true;
    $config['setting']['tiktok'] = false;
    $config['setting']['toado'] = true;
    $config['setting']['slogan'] = false;
    $config['setting']['toado_iframe'] = true;
    $config['setting']['mausac'] = true;

    /* Quản lý import */
    $config['import']['images'] = false;
    $config['import']['thumb'] = '100x100x1';
    $config['import']['img_type'] = ".jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF";

    /* Quản lý export */
    $config['export']['category'] = false;

    /* Quản lý tài khoản */
    $config['user']['active'] = true;
    $config['user']['admin'] = false;
    $config['user']['visitor'] = false;

    /* Quản lý phân quyền */
    $config['permission'] = false;

    /* Quản lý địa điểm */
    $config['places']['active'] = false;
    $config['places']['placesship'] = false;

    /* Quản lý giỏ hàng */
    $config['order']['active'] = true;
    $config['order']['search'] = true;
    $config['order']['excel'] = true;
    $config['order']['word'] = true;
    $config['order']['excelall'] = true;
    $config['order']['wordall'] = true;
    $config['order']['thumb'] = '100x100x1';

    /* Quản lý thông báo đẩy */
    $config['onesignal'] = false;
?>