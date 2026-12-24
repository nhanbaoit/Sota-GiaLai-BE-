<?php
    if($act=="add") $labelAct = "Thêm mới";
    else if($act=="edit") $labelAct = "Chỉnh sửa";
    else if($act=="copy")  $labelAct = "Sao chép";

    $linkMan = "index.php?com=news&act=man&type=".$type."&p=".$curPage;
    if($act=='add') $linkFilter = "index.php?com=news&act=add&type=".$type."&p=".$curPage;
    else if($act=='edit') $linkFilter = "index.php?com=news&act=edit&type=".$type."&p=".$curPage."&id=".$id;
    if($act=="copy") $linkSave = "index.php?com=news&act=save_copy&type=".$type."&p=".$curPage;
    else $linkSave = "index.php?com=news&act=save&type=".$type."&p=".$curPage;

    $itemOptions = (!empty($item['options'])) ? json_decode($item['options'], true) : array();
    if(!is_array($itemOptions)) $itemOptions = array();

    /* Check cols */
    if(isset($config['news'][$type]['gallery']) && count($config['news'][$type]['gallery']) > 0)
    {
        foreach($config['news'][$type]['gallery'] as $key => $value)
        {
            if($key == $type)
            {
                $flagGallery = true;
                break;
            }
        }
    }

    if(
        (isset($config['news'][$type]['dropdown']) && $config['news'][$type]['dropdown'] == true) || 
        (isset($config['news'][$type]['tags']) && $config['news'][$type]['tags'] == true) || 
        (isset($config['news'][$type]['images']) && $config['news'][$type]['images'] == true))
    {
        $colLeft = "col-xl-8 left_content align-self-start";
        $colRight = "col-xl-4 right_content align-self-start";
    }
    else
    {
        $colLeft = "col-12";
        $colRight = "d-none";   
    }
?>
<!-- Content Header -->
<section class="content-header text-sm">
    <div class="container-fluid">
        <div class="row">
            <ol class="breadcrumb float-sm-left">
                <li class="breadcrumb-item"><a href="index.php" title="Bảng điều khiển">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active"><?=$labelAct?> <?=$config['news'][$type]['title_main']?></li>
            </ol>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <form class="validation-form" novalidate method="post" action="<?=$linkSave?>" enctype="multipart/form-data">
        <div class="card-footer text-sm sticky-top">
            <button type="submit" class="btn btn-sm bg-gradient-primary submit-check"><i
                    class="far fa-save mr-2"></i>Lưu</button>
            <button type="submit" class="btn btn-sm bg-gradient-success submit-check" name="save-here"><i
                    class="far fa-save mr-2"></i>Lưu tại trang</button>
            <button type="reset" class="btn btn-sm bg-gradient-secondary"><i class="fas fa-redo mr-2"></i>Làm
                lại</button>
            <a class="btn btn-sm bg-gradient-danger" href="<?=$linkMan?>" title="Thoát"><i
                    class="fas fa-sign-out-alt mr-2"></i>Thoát</a>
        </div>
        <div class="row">
            <div class="<?=$colLeft?>">
                <div id="scroll-left">
                    <?php
                    if(isset($config['news'][$type]['slug']) && $config['news'][$type]['slug'] == true)
                    {
                        $slugchange = ($act=='edit') ? 1 : 0;
                        $copy = ($act!='copy') ? 0 : 1;
                        include TEMPLATE.LAYOUT."slug.php";
                    }
                ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Nội dung <?=$config['news'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card card-primary card-outline card-outline-tabs">
                                <div class="card-header p-0 border-bottom-0">
                                    <ul class="nav nav-tabs" id="custom-tabs-three-tab-lang" role="tablist">
                                        <?php foreach($config['website']['lang'] as $k => $v) { ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?=($k=='vi')?'active':''?>" id="tabs-lang"
                                                data-toggle="pill" href="#tabs-lang-<?=$k?>" role="tab"
                                                aria-controls="tabs-lang-<?=$k?>" aria-selected="true"><?=$v?></a>
                                        </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <div class="card-body card-article">
                                    <div class="tab-content" id="custom-tabs-three-tabContent-lang">
                                        <?php foreach($config['website']['lang'] as $k => $v) { ?>
                                        <div class="tab-pane fade show <?=($k=='vi')?'active':''?>"
                                            id="tabs-lang-<?=$k?>" role="tabpanel" aria-labelledby="tabs-lang">
                                            <div class="form-group">
                                                <label for="ten<?=$k?>">Tiêu đề (<?=$k?>):</label>
                                                <input type="text" class="form-control for-seo" name="data[ten<?=$k?>]"
                                                    id="ten<?=$k?>" placeholder="Tiêu đề (<?=$k?>)"
                                                    value="<?=@$item['ten'.$k]?>" <?=($k=='vi')?'required':''?>>
                                            </div>
                                            <?php if(isset($config['news'][$type]['solieu']) && $config['news'][$type]['solieu'] == true && $k=='vi') { ?>
                                            <div class="form-group">
                                                <label for="solieu">Số liệu:</label>
                                                <input type="text" onkeyup="this.value=this.value.replace(/[^\d]/,'')"
                                                    class="form-control for-seo" name="data[solieu]" id="solieu"
                                                    placeholder="Nhập số liệu" value="<?=@$item['solieu']?>" required>
                                            </div>
                                            <?php }?>
                                            <?php if(isset($config['news'][$type]['nghenghiep']) && $config['news'][$type]['nghenghiep'] == true && $k=='vi') { ?>
                                            <div class="form-group">
                                                <label for="nghenghiep">Nghề Nghiệp:</label>
                                                <input type="text" class="form-control for-seo" name="data[nghenghiep]"
                                                    id="nghenghiep" placeholder="Nhập Nghề Nghiệp khách hàng"
                                                    value="<?=@$item['nghenghiep']?>" required>
                                            </div>
                                            <?php }?>
                                            <?php if(isset($config['news'][$type]['diachi']) && $config['news'][$type]['diachi'] == true && $k=='vi') { ?>
                                            <div class="form-group">
                                                <label for="diachi"><?= ($type == 'feedback') ? 'Nguồn & Thời gian (vd: Google • 2 tháng trước):' : 'Địa chỉ:' ?></label>
                                                <input type="text" class="form-control for-seo" name="data[diachi]"
                                                    id="diachi" placeholder="<?= ($type == 'feedback') ? 'Google • 2 tháng trước' : 'Nhập địa chỉ' ?>" value="<?=@$item['diachi']?>">
                                            </div>
                                            <?php }?>
                                            <?php if(isset($config['news'][$type]['mota']) && $config['news'][$type]['mota'] == true) { ?>
                                            <div class="form-group">
                                                <label for="mota<?=$k?>">Mô tả (<?=$k?>):</label>
                                                <textarea
                                                    class="form-control for-seo <?=(isset($config['news'][$type]['mota_cke']) && $config['news'][$type]['mota_cke'] == true)?'form-control-ckeditor':''?>"
                                                    name="data[mota<?=$k?>]" id="mota<?=$k?>" rows="5"
                                                    placeholder="Mô tả (<?=$k?>)"><?=htmlspecialchars_decode(@$item['mota'.$k])?></textarea>
                                            </div>
                                            <?php } ?>
                                            <?php if(isset($config['news'][$type]['bando']) && $config['news'][$type]['bando'] == true) { ?>
                                            <div class="form-group">
                                                <label for="bando">Iframe bản đồ:</label>
                                                <textarea class="form-control for-seo" name="data[bando]" id="bando"
                                                    rows="5"
                                                    placeholder="Nhập iframe bản đồ"><?=htmlspecialchars_decode(@$item['bando'])?></textarea>
                                            </div>
                                            <?php } ?>
                                            <!-- <?php if(isset($config['news'][$type]['noidung']) && $config['news'][$type]['noidung'] == true) { ?>
                                            <div class="form-group">
                                                <label for="noidung<?=$k?>">Nội dung (<?=$k?>):</label>
                                                <textarea
                                                    class="form-control for-seo <?=(isset($config['news'][$type]['noidung_cke']) && $config['news'][$type]['noidung_cke'] == true)?'form-control-ckeditor':''?>"
                                                    name="data[noidung<?=$k?>]" id="noidung<?=$k?>" rows="5"
                                                    placeholder="Nội dung (<?=$k?>)"><?=htmlspecialchars_decode(@$item['noidung'.$k])?></textarea>
                                            </div>
                                            <?php } ?> -->
                                            <?php if (isset($config['news'][$type]['ai']) && $config['news'][$type]['ai'] == true) { ?>
                                            <!-- <div class="form-group">
                                                        <label for="tukhoaai">Từ khóa AI:</label>
                                                        <div class=" btn_chat_ai"><i class="far fa-keyboard mr-2"></i>Tạo AI</div>
                                                        <input type="text" class="form-control for-seo" id="tukhoaai" placeholder="Từ khóa AI">
                                                    </div> -->
                                            <!-- Button trigger modal -->


                                            <!-- Modal -->
                                            <div class="modal fade" id="exampleModal" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-xl">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-warning">
                                                            <h5 class="modal-title" id="exampleModalLabel">Cấu hình
                                                                thông tin</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="box_resquet">
                                                                <div class="row">
                                                                    <div class="col-md-12 pl-2 pr-2 mb-3">
                                                                        <label for="">Từ khóa mục tiêu (*):</label>
                                                                        <input type="text" class="form-control"
                                                                            id="tukhoa__ai">
                                                                    </div>
                                                                    <div class="col-md-12 pl-2 pr-2 mb-3">
                                                                        <label for="">Tiêu đề bài viết (*):</label>
                                                                        <input type="text" class="form-control"
                                                                            id="tieude__ai">
                                                                    </div>
                                                                    <div class="col-md-6 pl-2 pr-2 mb-3">
                                                                        <label for="">Phong cách viết:</label>
                                                                        <select name="" id="phongcach__ai"
                                                                            class="form-control">
                                                                            <option value="Thân thiện">Thân thiện
                                                                            </option>
                                                                            <option value="Chuyên nghiệp">Chuyên nghiệp
                                                                            </option>
                                                                            <option value="Tối ưu hóa SEO">Tối ưu hóa
                                                                                SEO</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-6 pl-2 pr-2 mb-3">
                                                                        <label for="">Độ dài:</label>
                                                                        <select name="" id="ddoai__ai"
                                                                            class="form-control">
                                                                            <option value="Từ 800 đến 1000 từ">Từ 800
                                                                                đến 1000 từ</option>
                                                                            <option value="Từ 1000 đến 1500 từ">Từ 1000
                                                                                đến 1500 từ</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="box_dany">
                                                                <div class="row">
                                                                    <div class="col-md-6 pl-2 pr-2 mb-3 col-12">
                                                                        <div
                                                                            class="d-flex align-items-center justify-content-between">
                                                                            <div class="title_dany">Dàn ý bài viết:
                                                                            </div>
                                                                            <div
                                                                                class="d-flex align-items-center justify-content-between">
                                                                                <span
                                                                                    style="position: relative;top: -3px;left: -4px;font-size: 13px;">Chỉnh
                                                                                    sửa dàn ý</span>
                                                                                <label class="switch">
                                                                                    <input type="checkbox"
                                                                                        id="check_dany">
                                                                                    <span class="slider"></span>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="box_ai_re"></div>
                                                                        <a class="btn btn-sm bg-gradient-success p-2 d-block text-white submit__ai"
                                                                            title=""><i
                                                                                class="far fa-keyboard mr-2"></i>Viết
                                                                            bài</a>
                                                                    </div>
                                                                    <div class="col-md-6 pl-2 pr-2 mb-3 col-12">
                                                                        <div class="title_dany">Nội dung bài viết:
                                                                        </div>
                                                                        <div class="noidung__ai"></div>
                                                                        <div class="mota__ai d-none"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary close_modal"
                                                                data-dismiss="modal">Hủy</button>
                                                            <button type="button"
                                                                class="btn btn-secondary reset_modal">Làm lại</button>
                                                            <button type="button" class="btn btn-primary submit_ai">Viết
                                                                bài</button>
                                                            <button type="button"
                                                                class="btn btn-primary submit_apdung">Áp dụng</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <?php if (isset($config['news'][$type]['noidung']) && $config['news'][$type]['noidung'] == true) { ?>
                                            <div class="form-group">
                                                <label for="noidung<?= $k ?>">Nội dung (<?= $k ?>):</label>
                                                <?php if (isset($config['news'][$type]['ai']) && $config['news'][$type]['ai'] == true) { ?>
                                                <button type="button" class="btn_chat_ai" data-toggle="modal"
                                                    data-target="#exampleModal">
                                                    Tạo AI
                                                </button>
                                                <?php } ?>
                                                <textarea
                                                    class="form-control for-seo <?= (isset($config['news'][$type]['noidung_cke']) && $config['news'][$type]['noidung_cke'] == true) ? 'form-control-ckeditor' : '' ?>"
                                                    name="data[noidung<?= $k ?>]" id="noidung<?= $k ?>" rows="5"
                                                    placeholder="Nội dung (<?= $k ?>)"><?= htmlspecialchars_decode(@$item['noidung' . $k]) ?></textarea>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <?php if(isset($config['news'][$type]['video']) && $config['news'][$type]['video'] == true) { ?>
                                    <div class="form-group">
                                        <label for="link_video">Link video youtube:</label>
                                        <input type="text" class="form-control" name="data[video]" id="link_video"
                                            onchange="youtubePreview(this.value,'#loadVideo');" placeholder="Video"
                                            value="<?=@$item['video']?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="link_video">Video preview:</label>
                                        <div><iframe id="loadVideo" width="250"
                                                src="//www.youtube.com/embed/<?=$func->getYoutube($item['video'])?>"
                                                <?=(@$item["video"] == '')?"height='0'":"height='150'";?>
                                                frameborder="0" allowfullscreen></iframe></div>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if(isset($config['news'][$type]['custom_options']) && $config['news'][$type]['custom_options'] == 'domain') { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Thông số bảng giá Tên miền</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="opt_nhom">Nhóm tên miền:</label>
                                    <select class="form-control" name="options[nhom]" id="opt_nhom">
                                        <option value="vn" <?=(@$itemOptions['nhom']=='vn')?'selected':''?>>Việt Nam (.vn, .com.vn...)</option>
                                        <option value="intl" <?=(@$itemOptions['nhom']=='intl')?'selected':''?>>Quốc tế (.com, .net...)</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_gia_khoitao">Phí khởi tạo (hiển thị):</label>
                                    <input type="text" class="form-control" name="options[gia_khoitao]" id="opt_gia_khoitao" placeholder="825.000đ" value="<?=@$itemOptions['gia_khoitao']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_gia_duytri">Phí duy trì hàng năm:</label>
                                    <input type="text" class="form-control" name="options[gia_duytri]" id="opt_gia_duytri" placeholder="480.000đ" value="<?=@$itemOptions['gia_duytri']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_gia_cu">Giá gạch ngang (Marquee):</label>
                                    <input type="text" class="form-control" name="options[gia_cu]" id="opt_gia_cu" placeholder="900.000đ" value="<?=@$itemOptions['gia_cu']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_gia_transfer">Phí Transfer:</label>
                                    <input type="text" class="form-control" name="options[gia_transfer]" id="opt_gia_transfer" placeholder="Miễn phí" value="<?=(@$itemOptions['gia_transfer']!='')?$itemOptions['gia_transfer']:'Miễn phí'?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_badge">Nhãn thẻ nổi bật (nếu có):</label>
                                    <input type="text" class="form-control" name="options[badge]" id="opt_badge" placeholder="Phổ biến / Doanh nghiệp" value="<?=@$itemOptions['badge']?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if(isset($config['news'][$type]['custom_options']) && $config['news'][$type]['custom_options'] == 'hosting') { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Thông số kỹ thuật Gói Hosting</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="opt_gia">Giá gói (vd: 279.000đ):</label>
                                    <input type="text" class="form-control" name="options[gia]" id="opt_gia" placeholder="279.000đ" value="<?=@$itemOptions['gia']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_donvi">Đơn vị (vd: /tháng):</label>
                                    <input type="text" class="form-control" name="options[donvi]" id="opt_donvi" placeholder="/tháng" value="<?=(@$itemOptions['donvi']!='')?$itemOptions['donvi']:'/tháng'?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_badge">Badge (vd: BEST SELLER):</label>
                                    <input type="text" class="form-control" name="options[badge]" id="opt_badge" placeholder="BEST SELLER" value="<?=@$itemOptions['badge']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_nvme">Dung lượng NVMe:</label>
                                    <input type="text" class="form-control" name="options[nvme]" id="opt_nvme" placeholder="3GB" value="<?=@$itemOptions['nvme']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_bandwidth">Băng thông:</label>
                                    <input type="text" class="form-control" name="options[bandwidth]" id="opt_bandwidth" placeholder="70GB hoặc Không giới hạn" value="<?=@$itemOptions['bandwidth']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_email_dn">Email doanh nghiệp (nếu có):</label>
                                    <input type="text" class="form-control" name="options[email_dn]" id="opt_email_dn" placeholder="Không giới hạn hoặc để trống" value="<?=@$itemOptions['email_dn']?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="opt_subdomain">Sub Domain:</label>
                                    <input type="text" class="form-control" name="options[subdomain]" id="opt_subdomain" placeholder="30" value="<?=@$itemOptions['subdomain']?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="opt_mysql">MySQL Database:</label>
                                    <input type="text" class="form-control" name="options[mysql]" id="opt_mysql" placeholder="3" value="<?=@$itemOptions['mysql']?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="opt_addon">Addon Domain:</label>
                                    <input type="text" class="form-control" name="options[addon_domain]" id="opt_addon" placeholder="Có hỗ trợ" value="<?=@$itemOptions['addon_domain']?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="opt_park">Park Domain:</label>
                                    <input type="text" class="form-control" name="options[park_domain]" id="opt_park" placeholder="Có hỗ trợ" value="<?=@$itemOptions['park_domain']?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if(isset($config['news'][$type]['custom_options']) && $config['news'][$type]['custom_options'] == 'bento') { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Cấu hình Thẻ Dịch vụ Mở rộng</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="opt_size">Kích thước ô Bento:</label>
                                    <select class="form-control" name="options[card_size]" id="opt_size">
                                        <option value="sm" <?=(@$itemOptions['card_size']=='sm')?'selected':''?>>Ô nhỏ (5/12)</option>
                                        <option value="lg" <?=(@$itemOptions['card_size']=='lg')?'selected':''?>>Ô lớn (7/12)</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_icon">Biểu tượng SVG:</label>
                                    <select class="form-control" name="options[icon_key]" id="opt_icon">
                                        <option value="web" <?=(@$itemOptions['icon_key']=='web')?'selected':''?>>Thiết kế Web (Code)</option>
                                        <option value="branding" <?=(@$itemOptions['icon_key']=='branding')?'selected':''?>>Branding (Layers)</option>
                                        <option value="manage" <?=(@$itemOptions['icon_key']=='manage')?'selected':''?>>Quản trị (Monitor)</option>
                                        <option value="ads" <?=(@$itemOptions['icon_key']=='ads')?'selected':''?>>Quảng cáo (Megaphone)</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_cta">Chữ link CTA:</label>
                                    <input type="text" class="form-control" name="options[cta_text]" id="opt_cta" placeholder="Nhận tư vấn Thiết kế Web" value="<?=@$itemOptions['cta_text']?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if(isset($config['news'][$type]['custom_options']) && $config['news'][$type]['custom_options'] == 'stat') { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Cấu hình Số liệu Thành tựu (Count-Up)</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="opt_target">Số mục tiêu (vd: 11000):</label>
                                    <input type="number" class="form-control" name="options[target]" id="opt_target" placeholder="11000" value="<?=@$itemOptions['target']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_suffix">Hậu tố (vd: +):</label>
                                    <input type="text" class="form-control" name="options[suffix]" id="opt_suffix" placeholder="+" value="<?=@$itemOptions['suffix']?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="opt_pad">Số chữ số đệm 0 (vd: 2 -> 02):</label>
                                    <input type="number" class="form-control" name="options[pad]" id="opt_pad" placeholder="0" value="<?=@$itemOptions['pad']?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if(isset($config['news'][$type]['custom_options']) && $config['news'][$type]['custom_options'] == 'feedback') { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Cấu hình Đánh giá</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="opt_stars">Số sao (1 - 5):</label>
                                    <input type="number" min="1" max="5" class="form-control" name="options[stars]" id="opt_stars" value="<?=(@$itemOptions['stars']!='')?$itemOptions['stars']:5?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="<?=$colRight?>">
                <div id="scroll-right">
                    <?php if(
                    (isset($config['news'][$type]['dropdown']) && $config['news'][$type]['dropdown'] == true) || 
                    (isset($config['news'][$type]['tags']) && $config['news'][$type]['tags'] == true)
                ) { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Danh mục <?=$config['news'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group-category row">
                                <?php if(isset($config['news'][$type]['dropdown']) && $config['news'][$type]['dropdown'] == true) { ?>
                                <?php if(isset($config['news'][$type]['list']) && $config['news'][$type]['list'] == true) { ?>
                                <div class="form-group col-xl-6 col-sm-4">
                                    <label class="d-block" for="id_list">Danh mục cấp 1:</label>
                                    <?=$func->get_ajax_category('news', 'list', $type)?>
                                </div>
                                <?php } ?>
                                <?php if(isset($config['news'][$type]['cat']) && $config['news'][$type]['cat'] == true) { ?>
                                <div class="form-group col-xl-6 col-sm-4">
                                    <label class="d-block" for="id_cat">Danh mục cấp 2:</label>
                                    <?=$func->get_ajax_category('news', 'cat', $type)?>
                                </div>
                                <?php } ?>
                                <?php if(isset($config['news'][$type]['item']) && $config['news'][$type]['item'] == true) { ?>
                                <div class="form-group col-xl-6 col-sm-4">
                                    <label class="d-block" for="id_item">Danh mục cấp 3:</label>
                                    <?=$func->get_ajax_category('news', 'item', $type)?>
                                </div>
                                <?php } ?>
                                <?php if(isset($config['news'][$type]['sub']) && $config['news'][$type]['sub'] == true) { ?>
                                <div class="form-group col-xl-6 col-sm-4">
                                    <label class="d-block" for="id_sub">Danh mục cấp 4:</label>
                                    <?=$func->get_ajax_category('news', 'sub', $type)?>
                                </div>
                                <?php } ?>
                                <?php } ?>
                                <?php if(isset($config['news'][$type]['tags']) && $config['news'][$type]['tags'] == true) { ?>
                                <div class="form-group col-xl-6 col-sm-4">
                                    <label class="d-block" for="id_tags">Danh mục tags:</label>
                                    <?=$func->get_tags(@$item['id'], 'tags_group', 'news', $type)?>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if($type == 'tin-tuc-hen-gio'){ ?>
                    <?php if(isset($config['news'][$type]['henlichdang']) && $config['news'][$type]['henlichdang'] == true) { ?>
                    <div class="form-group">
                        <label for="scheduled_time">Đăng vào lúc:</label>
                        <input type="datetime-local" name="data[scheduled_time]" id="scheduled_time"
                            value="<?=@$item['scheduled_time']?>" onchange="validateDateTime()" required
                            class="form-control for-seo">
                        <p id="error-message" style="color: red; margin-left: 2px; margin-top: 5px;"></p>
                    </div>
                    <?php }?>
                    <?php }?>

                    <?php if(isset($config['news'][$type]['icon']) && $config['news'][$type]['icon'] == true) { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Hình ảnh <?=$config['news'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                                $photoDetail = ($act != 'copy') ? UPLOAD_NEWS.@$item['icon'] : '';
                                $dimension = "Width: ".$config['news'][$type]['width_icon']." px - Height: ".$config['news'][$type]['height_icon']." px (".$config['news'][$type]['img_type'].")";
                                include TEMPLATE.LAYOUT."image1.php";
                            ?>
                        </div>
                    </div>
                    <?php } ?>
                    <?php if(isset($config['news'][$type]['images']) && $config['news'][$type]['images'] == true) { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Hình ảnh <?=$config['news'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                                $photoDetail = ($act != 'copy') ? UPLOAD_NEWS.@$item['photo'] : '';
                                $dimension = "Width: ".$config['news'][$type]['width']." px - Height: ".$config['news'][$type]['height']." px (".$config['news'][$type]['img_type'].")";
                                include TEMPLATE.LAYOUT."image.php";
                            ?>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Thông tin <?=$config['news'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="hienthi" class="d-inline-block align-middle mb-0 mr-2">Hiển thị:</label>
                                <div class="custom-control custom-checkbox d-inline-block align-middle">
                                    <input type="checkbox" class="custom-control-input hienthi-checkbox"
                                        name="data[hienthi]" id="hienthi-checkbox"
                                        <?=(!isset($item['hienthi']) || $item['hienthi']==1)?'checked':''?>>
                                    <label for="hienthi-checkbox" class="custom-control-label"></label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="stt" class="d-inline-block align-middle mb-0 mr-2">Số thứ tự:</label>
                                <input type="number" class="form-control form-control-mini d-inline-block align-middle"
                                    min="0" name="data[stt]" id="stt" placeholder="Số thứ tự"
                                    value="<?=isset($item['stt']) ? $item['stt'] : 1?>">
                            </div>
                        </div>
                    </div>
                    <?php if(isset($flagGallery) && $flagGallery == true) { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Bộ sưu tập <?=$config['news'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                        class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="filer-gallery" class="label-filer-gallery mb-3">Album hình:
                                    (<?=$config['news'][$type]['gallery'][$key]['img_type_photo']?>)</label>
                                <input type="file" name="files[]" id="filer-gallery" multiple="multiple">
                                <input type="hidden" class="col-filer"
                                    value="col-xl-2 col-lg-3 col-md-3 col-sm-4 col-6">
                                <input type="hidden" class="act-filer" value="man">
                                <input type="hidden" class="folder-filer" value="news">
                            </div>
                            <?php if(isset($gallery) && count($gallery) > 0) { ?>
                            <div class="form-group form-group-gallery">
                                <label class="label-filer">Album hiện tại:</label>
                                <div class="action-filer mb-3">
                                    <a class="btn btn-sm bg-gradient-primary text-white check-all-filer mr-1"><i
                                            class="far fa-square mr-2"></i>Chọn tất cả</a>
                                    <button type="button"
                                        class="btn btn-sm bg-gradient-success text-white sort-filer mr-1"><i
                                            class="fas fa-random mr-2"></i>Sắp xếp</button>
                                    <a class="btn btn-sm bg-gradient-danger text-white delete-all-filer"><i
                                            class="far fa-trash-alt mr-2"></i>Xóa tất cả</a>
                                </div>
                                <div
                                    class="alert my-alert alert-sort-filer alert-info text-sm text-white bg-gradient-info">
                                    <i class="fas fa-info-circle mr-2"></i>Có thể chọn nhiều hình để di chuyển
                                </div>
                                <div class="jFiler-items my-jFiler-items jFiler-row">
                                    <ul class="jFiler-items-list jFiler-items-grid row scroll-bar" id="jFilerSortable">
                                        <?php foreach($gallery as $v) echo $func->galleryFiler($v['stt'],$v['id'],$v['photo'],$v['tenvi'],'news','col-xl-4 col-lg-4 col-md-4 col-sm-4 col-6'); ?>
                                    </ul>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <?php } ?>
                    <?php if(isset($config['news'][$type]['seo']) && $config['news'][$type]['seo'] == true) { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Nội dung SEO</h3>
                            <a class="btn btn-sm bg-gradient-success d-inline-block text-white float-right create-seo"
                                title="Tạo SEO">Tạo SEO</a>
                        </div>
                        <div class="card-body">
                            <?php
                                $seoDB = $seo->getSeoDB($id,$com,'man',$type);
                                include TEMPLATE.LAYOUT."seo.php";
                            ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>


        <div class="card-footer text-sm bottom_height">
            <button type="submit" class="btn btn-sm bg-gradient-primary submit-check"><i
                    class="far fa-save mr-2"></i>Lưu</button>
            <button type="submit" class="btn btn-sm bg-gradient-success submit-check" name="save-here"><i
                    class="far fa-save mr-2"></i>Lưu tại trang</button>
            <button type="reset" class="btn btn-sm bg-gradient-secondary"><i class="fas fa-redo mr-2"></i>Làm
                lại</button>
            <a class="btn btn-sm bg-gradient-danger" href="<?=$linkMan?>" title="Thoát"><i
                    class="fas fa-sign-out-alt mr-2"></i>Thoát</a>
            <input type="hidden" name="id" value="<?=@$item['id']?>">
        </div>
    </form>
</section>