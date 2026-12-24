<?php
    /* Dự án đã thực hiện */
    $nametype = "du-an";
    $config['news'][$nametype]['title_main'] = "Dự án đã thực hiện";
    $config['news'][$nametype]['check'] = array('noibat' => 'Nổi bật');
    $config['news'][$nametype]['dropdown'] = true;
    $config['news'][$nametype]['list'] = true;
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['slug'] = true;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = true;
    $config['news'][$nametype]['noidung_cke'] = true;
    $config['news'][$nametype]['seo'] = true;
    $config['news'][$nametype]['width'] = 600;
    $config['news'][$nametype]['height'] = 450;
    $config['news'][$nametype]['thumb'] = '320x240x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.webp|.JPG|.PNG|.JPEG|.WEBP';

    /* Ngành dự án (List) */
    $config['news'][$nametype]['title_main_list'] = "Ngành dự án";
    $config['news'][$nametype]['images_list'] = false;
    $config['news'][$nametype]['show_images_list'] = false;
    $config['news'][$nametype]['slug_list'] = true;
    $config['news'][$nametype]['check_list'] = array();
    $config['news'][$nametype]['mota_list'] = false;
    $config['news'][$nametype]['noidung_list'] = false;
    $config['news'][$nametype]['seo_list'] = false;
    $config['news'][$nametype]['width_list'] = 300;
    $config['news'][$nametype]['height_list'] = 200;
    $config['news'][$nametype]['thumb_list'] = '100x100x1';
    $config['news'][$nametype]['img_type_list'] = '.jpg|.gif|.png|.jpeg|.webp';

    /* Bảng giá Tên miền */
    $nametype = "bang-gia-ten-mien";
    $config['news'][$nametype]['title_main'] = "Bảng giá tên miền";
    $config['news'][$nametype]['check'] = array('noibat' => 'Nổi bật (Hiện 6 thẻ & Marquee)');
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['list'] = false;
    $config['news'][$nametype]['view'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = false;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;
    $config['news'][$nametype]['custom_options'] = 'domain';

    /* Gói Hosting */
    $nametype = "goi-hosting";
    $config['news'][$nametype]['title_main'] = "Gói Hosting";
    $config['news'][$nametype]['check'] = array('noibat' => 'Cột nổi bật (Vàng)');
    $config['news'][$nametype]['dropdown'] = true;
    $config['news'][$nametype]['list'] = true;
    $config['news'][$nametype]['view'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = false;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;
    $config['news'][$nametype]['custom_options'] = 'hosting';

    /* Nhóm Hosting (List) */
    $config['news'][$nametype]['title_main_list'] = "Nhóm gói Hosting (Tab)";
    $config['news'][$nametype]['images_list'] = false;
    $config['news'][$nametype]['show_images_list'] = false;
    $config['news'][$nametype]['slug_list'] = true;
    $config['news'][$nametype]['check_list'] = array();
    $config['news'][$nametype]['mota_list'] = false;
    $config['news'][$nametype]['noidung_list'] = false;
    $config['news'][$nametype]['seo_list'] = false;
    $config['news'][$nametype]['width_list'] = 300;
    $config['news'][$nametype]['height_list'] = 200;
    $config['news'][$nametype]['thumb_list'] = '100x100x1';
    $config['news'][$nametype]['img_type_list'] = '.jpg|.gif|.png|.jpeg|.webp';

    /* Thông số kỹ thuật Hosting */
    $nametype = "thong-so-hosting";
    $config['news'][$nametype]['title_main'] = "Thông số kỹ thuật Hosting";
    $config['news'][$nametype]['check'] = array();
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = false;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;

    /* Dịch vụ mở rộng (Bento Grid) */
    $nametype = "dich-vu-mo-rong";
    $config['news'][$nametype]['title_main'] = "Dịch vụ mở rộng (Bento)";
    $config['news'][$nametype]['check'] = array();
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['width'] = 480;
    $config['news'][$nametype]['height'] = 280;
    $config['news'][$nametype]['thumb'] = '480x280x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.webp|.JPG|.PNG|.JPEG|.WEBP';
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;
    $config['news'][$nametype]['custom_options'] = 'bento';

    /* Quy trình thiết kế 6 bước */
    $nametype = "quy-trinh";
    $config['news'][$nametype]['title_main'] = "Quy trình thiết kế";
    $config['news'][$nametype]['check'] = array();
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['width'] = 420;
    $config['news'][$nametype]['height'] = 260;
    $config['news'][$nametype]['thumb'] = '420x260x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.webp|.JPG|.PNG|.JPEG|.WEBP';
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;

    /* Thành tựu / Con số ấn tượng */
    $nametype = "thanh-tuu";
    $config['news'][$nametype]['title_main'] = "Con số thành tựu";
    $config['news'][$nametype]['check'] = array();
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = false;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['mota'] = false;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;
    $config['news'][$nametype]['custom_options'] = 'stat';

    /* Cảm nhận khách hàng */
    $nametype = "feedback";
    $config['news'][$nametype]['title_main'] = "Cảm nhận khách hàng";
    $config['news'][$nametype]['check'] = array();
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = false;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['diachi'] = true;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['seo'] = false;
    $config['news'][$nametype]['custom_options'] = 'feedback';

    /* dịch vụ */
    $nametype = "dich-vu";
    $config['news'][$nametype]['title_main'] = "Dịch vụ";
    $config['news'][$nametype]['check'] = array('noibat'=> 'Nổi bật');
    $config['news'][$nametype]['dropdown'] = true;
    $config['news'][$nametype]['ai'] = false;
    $config['news'][$nametype]['list'] = true;
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['slug'] = true;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['icon'] = false;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = true;
    $config['news'][$nametype]['noidung_cke'] = true;
    $config['news'][$nametype]['seo'] = true;
    $config['news'][$nametype]['width'] = 240;
    $config['news'][$nametype]['height'] = 200;
    $config['news'][$nametype]['width_icon'] = 80;
    $config['news'][$nametype]['height_icon'] = 80;
    $config['news'][$nametype]['thumb'] = '240x200x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';

    /* Công trình (List) */
    $config['news'][$nametype]['title_main_list'] = "Danh mục cấp 1";
    $config['news'][$nametype]['images_list'] = true;
    $config['news'][$nametype]['show_images_list'] = false;
    $config['news'][$nametype]['slug_list'] = true;
    $config['news'][$nametype]['check_list'] = array();
    $config['news'][$nametype]['gallery_list'] = array();
    $config['news'][$nametype]['mota_list'] = false;
    $config['news'][$nametype]['mota_cke_list'] = false;
    $config['news'][$nametype]['noidung_list'] = false;
    $config['news'][$nametype]['noidung_cke_list'] = false;
    $config['news'][$nametype]['seo_list'] = true;
    $config['news'][$nametype]['width_list'] = 380;
    $config['news'][$nametype]['height_list'] = 270;
    $config['news'][$nametype]['thumb_list'] = '100x100x1';
    $config['news'][$nametype]['img_type_list'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';

    /* tin tức */
    $nametype = "tin-tuc";
    $config['news'][$nametype]['title_main'] = "Tin tức";
    $config['news'][$nametype]['check'] = array('noibat'=> 'Nổi bật');
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['list'] = false;
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['slug'] = true;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['bando'] = false;
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = true;
    $config['news'][$nametype]['noidung_cke'] = true;
    $config['news'][$nametype]['seo'] = true;
    $config['news'][$nametype]['width'] = 240;
    $config['news'][$nametype]['height'] = 200;
    $config['news'][$nametype]['thumb'] = '240x200x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';
  
    /* Công trình (List) */
    $config['news'][$nametype]['title_main_list'] = "Danh mục cấp 1";
    $config['news'][$nametype]['images_list'] = false;
    $config['news'][$nametype]['show_images_list'] = false;
    $config['news'][$nametype]['slug_list'] = true;
    $config['news'][$nametype]['check_list'] = array();
    $config['news'][$nametype]['gallery_list'] = array();
    $config['news'][$nametype]['mota_list'] = false;
    $config['news'][$nametype]['mota_cke_list'] = false;
    $config['news'][$nametype]['noidung_list'] = false;
    $config['news'][$nametype]['noidung_cke_list'] = false;
    $config['news'][$nametype]['seo_list'] = false;
    $config['news'][$nametype]['width_list'] = 380;
    $config['news'][$nametype]['height_list'] = 270;
    $config['news'][$nametype]['thumb_list'] = '100x100x1';
    $config['news'][$nametype]['img_type_list'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';
    
    // TIN TỨC HẸN GIỜ
    // $nametype = "tin-tuc-hen-gio";
    // $config['news'][$nametype]['title_main'] = "Tin tức hẹn giờ";
    // $config['news'][$nametype]['check'] = array('noibat'=> 'Nổi bật');
    // $config['news'][$nametype]['dropdown'] = false;
    // $config['news'][$nametype]['henlichdang'] = true;
    // $config['news'][$nametype]['list'] = false;
    // $config['news'][$nametype]['view'] = true;
    // $config['news'][$nametype]['slug'] = true;
    // $config['news'][$nametype]['copy'] = true;
    // $config['news'][$nametype]['bando'] = false;
    // $config['news'][$nametype]['images'] = true;
    // $config['news'][$nametype]['show_images'] = true;
    // $config['news'][$nametype]['mota'] = true;
    // $config['news'][$nametype]['noidung'] = true;
    // $config['news'][$nametype]['noidung_cke'] = true;
    // $config['news'][$nametype]['seo'] = true;
    // $config['news'][$nametype]['width'] = 300;
    // $config['news'][$nametype]['height'] = 180;
    // $config['news'][$nametype]['thumb'] = '300x180x1';
    // $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';

    /* tin tức */
    $nametype = "chinh-sach";
    $config['news'][$nametype]['title_main'] = "Chính sách";
    $config['news'][$nametype]['check'] = array('noibat'=> 'Nổi bật');
    $config['news'][$nametype]['dropdown'] = false;
    $config['news'][$nametype]['list'] = false;
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['slug'] = true;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['bando'] = false;
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = true;
    $config['news'][$nametype]['noidung_cke'] = true;
    $config['news'][$nametype]['seo'] = true;
    $config['news'][$nametype]['width'] = 240;
    $config['news'][$nametype]['height'] = 200;
    $config['news'][$nametype]['thumb'] = '240x200x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';

    /* tin tức */
    $nametype = "video";
    $config['news'][$nametype]['title_main'] = "Video";
    $config['news'][$nametype]['check'] = array('noibat'=> 'Nổi bật');
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['slug'] = false;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['video'] = true;
    $config['news'][$nametype]['bando'] = false;
    $config['news'][$nametype]['images'] = false;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['mota'] = false;
    $config['news'][$nametype]['noidung'] = false;
    $config['news'][$nametype]['noidung_cke'] = false;
    $config['news'][$nametype]['seo'] = false;
    $config['news'][$nametype]['width'] = 240;
    $config['news'][$nametype]['height'] = 200;
    $config['news'][$nametype]['thumb'] = '240x200x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';
  

    /* Tin tức */
    /*$nametype = "tin-tuc";
    $config['news'][$nametype]['title_main'] = "Tin tức";
    $config['news'][$nametype]['dropdown'] = true;
    $config['news'][$nametype]['list'] = true;
    $config['news'][$nametype]['cat'] = false;
    $config['news'][$nametype]['item'] = false;
    $config['news'][$nametype]['sub'] = false;
    $config['news'][$nametype]['tags'] = false;
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['copy_image'] = false;
    $config['news'][$nametype]['slug'] = true;
    $config['news'][$nametype]['check'] = array('noibat' => 'Nổi bật');
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = true;
    $config['news'][$nametype]['gallery'] = array();
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = true;
    $config['news'][$nametype]['noidung_cke'] = true;
    $config['news'][$nametype]['seo'] = true;
    $config['news'][$nametype]['width'] = 547;
    $config['news'][$nametype]['height'] = 241;
    $config['news'][$nametype]['thumb'] = '100x100x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';

    /* Tin tức (List) * /
    $config['news'][$nametype]['title_main_list'] = "Danh mục cấp 1";
    $config['news'][$nametype]['images_list'] = true;
    $config['news'][$nametype]['show_images_list'] = true;
    $config['news'][$nametype]['slug_list'] = true;
    $config['news'][$nametype]['check_list'] = array();
    $config['news'][$nametype]['gallery_list'] = array();
    $config['news'][$nametype]['mota_list'] = false;
    $config['news'][$nametype]['mota_cke_list'] = false;
    $config['news'][$nametype]['noidung_list'] = false;
    $config['news'][$nametype]['noidung_cke_list'] = false;
    $config['news'][$nametype]['seo_list'] = true;
    $config['news'][$nametype]['width_list'] = 320;
    $config['news'][$nametype]['height_list'] = 240;
    $config['news'][$nametype]['thumb_list'] = '100x100x1';
    $config['news'][$nametype]['img_type_list'] = '.jpg|.gif|.png|.jpeg|.gif|.JPG|.PNG|.JPEG|.Png|.GIF';*/

    

    /* Hình thức thanh toán *-/
    $nametype = "hinh-thuc-thanh-toan";
    $config['news']['hinh-thuc-thanh-toan']['title_main'] = "Hình thức thanh toán";
    $config['news']['hinh-thuc-thanh-toan']['check'] = array();
    $config['news']['hinh-thuc-thanh-toan']['mota'] = true;

    /* Tuyển dụng */
    $nametype = "tuyen-dung";
    $config['news'][$nametype]['title_main'] = "Tuyển dụng";
    $config['news'][$nametype]['dropdown'] = true;
    $config['news'][$nametype]['list'] = true;
    $config['news'][$nametype]['cat'] = false;
    $config['news'][$nametype]['item'] = false;
    $config['news'][$nametype]['sub'] = false;
    $config['news'][$nametype]['tags'] = false;
    $config['news'][$nametype]['view'] = true;
    $config['news'][$nametype]['copy'] = true;
    $config['news'][$nametype]['copy_image'] = false;
    $config['news'][$nametype]['slug'] = true;
    $config['news'][$nametype]['check'] = array('noibat' => 'Nổi bật');
    $config['news'][$nametype]['images'] = true;
    $config['news'][$nametype]['show_images'] = false;
    $config['news'][$nametype]['gallery'] = array();
    $config['news'][$nametype]['mota'] = true;
    $config['news'][$nametype]['noidung'] = true;
    $config['news'][$nametype]['noidung_cke'] = true;
    $config['news'][$nametype]['seo'] = true;
    $config['news'][$nametype]['width'] = 420;
    $config['news'][$nametype]['height'] = 260;
    $config['news'][$nametype]['thumb'] = '100x100x1';
    $config['news'][$nametype]['img_type'] = '.jpg|.gif|.png|.jpeg|.webp|.JPG|.PNG|.JPEG|.WEBP';
    $config['news'][$nametype]['title_main_list'] = "Nhóm vị trí";
    $config['news'][$nametype]['images_list'] = false;
    $config['news'][$nametype]['show_images_list'] = false;
    $config['news'][$nametype]['slug_list'] = true;
    $config['news'][$nametype]['check_list'] = array();
    $config['news'][$nametype]['gallery_list'] = array();
    $config['news'][$nametype]['mota_list'] = false;
    $config['news'][$nametype]['noidung_list'] = false;
    $config['news'][$nametype]['seo_list'] = false;

    /* Quản lý mục (Không cấp) */
    if(isset($config['news']))
    {
        foreach($config['news'] as $key => $value)
        {
            if(!isset($value['dropdown']) || (isset($value['dropdown']) && $value['dropdown'] == false))
            { 
                $config['shownews'] = 1;
                break;
            }
        }
    }
?>