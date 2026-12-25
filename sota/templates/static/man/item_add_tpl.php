<?php
$linkSave = "index.php?com=static&act=save&type=".$type;

if(isset($config['static'][$type]['images']) && $config['static'][$type]['images'] == true)
{
    $colLeft = "col-xl-8 left_content align-self-start";
    $colRight = "col-xl-4 right_content align-self-start";
}
else
{
    $colLeft = "col-12";
    $colRight = "d-none";
}

/* Check cols */
if(isset($config['static'][$type]['gallery']) && count($config['static'][$type]['gallery']) > 0){
    foreach($config['static'][$type]['gallery'] as $key => $value){
        if($key == $type){
            $flagGallery = true;
            break;
        }
    }
}
?>
<!-- Content Header -->
<section class="content-header text-sm">
    <div class="container-fluid">
        <div class="row">
            <ol class="breadcrumb float-sm-left">
                <li class="breadcrumb-item"><a href="index.php" title="Bảng điều khiển">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active">Quản lý trang tĩnh</li>
            </ol>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <form class="validation-form" novalidate method="post" action="<?=$linkSave?>" enctype="multipart/form-data">
        <div class="card-footer text-sm sticky-top">
            <button type="submit" class="btn btn-sm bg-gradient-primary submit-check"><i class="far fa-save mr-2"></i>Lưu</button>
            <button type="reset" class="btn btn-sm bg-gradient-secondary"><i class="fas fa-redo mr-2"></i>Làm lại</button>
        </div>
        <div class="row">
            <div class="<?=$colLeft?>"><div id="scroll-left">
                <?php if(isset($flagGallery) && $flagGallery == true) { ?>
                    <div class="card card-primary card-outline text-sm">
                        <div class="card-header">
                            <h3 class="card-title">Danh sách chứng nhận <?=$config['static'][$type]['title_main']?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="filer-gallery" class="label-filer-gallery mb-3">Album hình: (<?=$config['static'][$type]['gallery'][$key]['img_type_photo']?>)</label>
                                <input type="file" name="files[]" id="filer-gallery" multiple="multiple">
                                <input type="hidden" class="col-filer" value="col-xl-2 col-lg-3 col-md-3 col-sm-4 col-6">
                                <input type="hidden" class="act-filer" value="man">
                                <input type="hidden" class="folder-filer" value="static">
                            </div>
                            <?php if(isset($gallery) && count($gallery) > 0) { ?>
                                <div class="form-group form-group-gallery">
                                    <label class="label-filer">Album hiện tại:</label>
                                    <div class="action-filer mb-3">
                                        <a class="btn btn-sm bg-gradient-primary text-white check-all-filer mr-1"><i class="far fa-square mr-2"></i>Chọn tất cả</a>
                                        <button type="button" class="btn btn-sm bg-gradient-success text-white sort-filer mr-1"><i class="fas fa-random mr-2"></i>Sắp xếp</button>
                                        <a class="btn btn-sm bg-gradient-danger text-white delete-all-filer"><i class="far fa-trash-alt mr-2"></i>Xóa tất cả</a>
                                    </div>
                                    <div class="alert my-alert alert-sort-filer alert-info text-sm text-white bg-gradient-info"><i class="fas fa-info-circle mr-2"></i>Có thể chọn nhiều hình để di chuyển</div>
                                    <div class="jFiler-items my-jFiler-items jFiler-row">
                                        <ul class="jFiler-items-list jFiler-items-grid row scroll-bar" id="jFilerSortable">
                                            <?php foreach($gallery as $v) echo $func->galleryFiler($v['stt'],$v['id'],$v['photo'],$v['tenvi'],'static','col-xl-2 col-lg-3 col-md-3 col-sm-4 col-6'); ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
                <div class="card card-primary card-outline text-sm">
                    <div class="card-header">
                        <h3 class="card-title">Nội dung <?=$config['static'][$type]['title_main']?></h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if(isset($config['static'][$type]['file']) && $config['static'][$type]['file'] == true) { ?>
                            <div class="form-group">
                                <label class="change-file mb-1 mr-2" for="file-taptin">
                                    <p>Upload tập tin:</p>
                                    <strong class="ml-2">
                                        <span class="btn btn-sm bg-gradient-success"><i class="fas fa-file-upload mr-2"></i>Chọn tập tin</span>
                                        <div><b class="text-sm text-split"></b></div>
                                    </strong>
                                </label>
                                <strong class="d-block mt-2 mb-2 text-sm"><?php echo $config['static'][$type]['file_type']; ?></strong>
                                <div class="custom-file my-custom-file d-none">
                                    <input type="file" class="custom-file-input" name="file-taptin" id="file-taptin">
                                    <label class="custom-file-label" for="file-taptin">Chọn file</label>
                                </div>
                                <?php if(isset($item['taptin']) && $item['taptin'] != '') { ?>
                                    <a class="btn btn-sm bg-gradient-primary text-white d-inline-block align-middle p-2 rounded mb-1" href="<?=UPLOAD_FILE.@$item['taptin']?>" title="Download tập tin hiện tại"><i class="fas fa-download mr-2"></i>Download tập tin hiện tại</a>
                                <?php } ?>
                            </div>
                        <?php } ?>
                        <div class="form-group">
                            <label for="hienthi" class="d-inline-block align-middle mb-0 mr-2">Hiển thị:</label>
                            <div class="custom-control custom-checkbox d-inline-block align-middle">
                                <input type="checkbox" class="custom-control-input hienthi-checkbox" name="data[hienthi]" id="hienthi-checkbox" <?=(!isset($item['hienthi']) || $item['hienthi']==1)?'checked':''?>>
                                <label for="hienthi-checkbox" class="custom-control-label"></label>
                            </div>
                        </div>
                        <?php if(isset($config['static'][$type]['typewriter_domains']) && $config['static'][$type]['typewriter_domains'] == true) { ?>
                            <div class="form-group">
                                <label for="typewriter_domains">Danh sách tên miền chạy chữ Typewriter:</label>
                                <textarea class="form-control" name="data[options]" id="typewriter_domains" rows="3" placeholder="Nhập tên miền của bạn..., sotagialai.vn, thuonghieu.com, quynhon.com.vn, doanhnghiep.io.vn"><?=htmlspecialchars_decode(@$item['options'])?></textarea>
                                <small class="form-text text-muted">Nhập các tên miền mẫu cách nhau bởi <strong>dấu phẩy (,)</strong> hoặc <strong>xuống dòng</strong>. Để trống sẽ dùng danh sách mặc định.</small>
                            </div>
                        <?php } ?>
                        <?php if(isset($config['static'][$type]['lienhe_badge']) && $config['static'][$type]['lienhe_badge'] == true) { ?>
                            <div class="form-group">
                                <label for="lienhe_badge">Nhãn nổi bật phía trên tiêu đề (Badge):</label>
                                <input type="text" class="form-control" name="data[options]" id="lienhe_badge" placeholder="Hỗ trợ nhanh chóng 24/7" value="<?=htmlspecialchars_decode(@$item['options'])?>">
                                <small class="form-text text-muted">Hiển thị dạng nhãn nhỏ phía trên tiêu đề chính ở trang <code>/lien-he</code>.</small>
                            </div>
                        <?php } ?>
                        <?php if(
                            (isset($config['static'][$type]['tieude']) && $config['static'][$type]['tieude'] == true) || 
                            (isset($config['static'][$type]['mota']) && $config['static'][$type]['mota'] == true) || 
                            (isset($config['static'][$type]['noidung']) && $config['static'][$type]['noidung'] == true)
                        ) { ?>
                            <div class="card card-primary card-outline card-outline-tabs">
                                <div class="card-header p-0 border-bottom-0">
                                    <ul class="nav nav-tabs" id="custom-tabs-three-tab-lang" role="tablist">
                                        <?php foreach($config['website']['lang'] as $k => $v) { ?>
                                            <li class="nav-item">
                                                <a class="nav-link <?=($k=='vi')?'active':''?>" id="tabs-lang" data-toggle="pill" href="#tabs-lang-<?=$k?>" role="tab" aria-controls="tabs-lang-<?=$k?>" aria-selected="true"><?=$v?></a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <div class="card-body card-article">
                                    <div class="tab-content" id="custom-tabs-three-tabContent-lang">
                                        <?php foreach($config['website']['lang'] as $k => $v) { ?>
                                            <div class="tab-pane fade show <?=($k=='vi')?'active':''?>" id="tabs-lang-<?=$k?>" role="tabpanel" aria-labelledby="tabs-lang">
                                                <?php if(isset($config['static'][$type]['tieude']) && $config['static'][$type]['tieude'] == true) { ?>
                                                    <div class="form-group">
                                                        <label for="ten<?=$k?>">Tiêu đề (<?=$k?>):</label>
                                                        <input type="text" class="form-control for-seo" name="data[ten<?=$k?>]" id="ten<?=$k?>" placeholder="Tiêu đề (<?=$k?>)" value="<?=@$item['ten'.$k]?>" <?=($k=='vi')?'required':''?>>
                                                    </div>
                                                <?php } ?>
                                                <?php if(isset($config['static'][$type]['mota']) && $config['static'][$type]['mota'] == true) { ?>
                                                    <div class="form-group">
                                                        <label for="mota<?=$k?>">Mô tả (<?=$k?>):</label>
                                                        <textarea class="form-control for-seo <?=(isset($config['static'][$type]['mota_cke']) && $config['static'][$type]['mota_cke'] == true)?'form-control-ckeditor':''?>" name="data[mota<?=$k?>]" id="mota<?=$k?>" rows="5" placeholder="Mô tả (<?=$k?>)"><?=htmlspecialchars_decode(@$item['mota'.$k])?></textarea>
                                                    </div>
                                                <?php } ?>
                                                <?php if(isset($config['static'][$type]['noidung']) && $config['static'][$type]['noidung'] == true) { ?>
                                                    <div class="form-group">
                                                        <label for="noidung<?=$k?>">Nội dung (<?=$k?>):</label>
                                                        <textarea class="form-control for-seo <?=(isset($config['static'][$type]['noidung_cke']) && $config['static'][$type]['noidung_cke'] == true)?'form-control-ckeditor':''?>" name="data[noidung<?=$k?>]" id="noidung<?=$k?>" rows="5" placeholder="Nội dung (<?=$k?>)"><?=htmlspecialchars_decode(@$item['noidung'.$k])?></textarea>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if(isset($config['static'][$type]['lienhe_summary']) && $config['static'][$type]['lienhe_summary'] == true) { ?>
                            <div class="callout callout-warning mt-4 mb-0">
                                <h6 class="font-weight-bold mb-2"><i class="fas fa-info-circle mr-1 text-warning"></i> Thông tin hiển thị kèm &amp; Bản đồ Google Maps (đồng bộ từ Cài đặt cấu hình)</h6>
                                <p class="text-sm text-muted mb-2">4 dòng thông tin liên hệ và bản đồ phía dưới form trên trang <code>/lien-he</code> được dùng chung toàn website từ <strong>Cài đặt cấu hình</strong>:</p>
                                <ul class="text-sm mb-3 pl-3">
                                    <li><strong>Hotline tư vấn:</strong> <?=htmlspecialchars(@$optsetting['hotline'] ?: 'Chưa nhập', ENT_QUOTES, 'UTF-8')?></li>
                                    <li><strong>Email liên hệ:</strong> <?=htmlspecialchars(@$optsetting['email'] ?: 'Chưa nhập', ENT_QUOTES, 'UTF-8')?></li>
                                    <li><strong>VP Chi nhánh (Gia Lai):</strong> <?=htmlspecialchars(@$optsetting['diachi'] ?: 'Chưa nhập', ENT_QUOTES, 'UTF-8')?></li>
                                    <li><strong>Giờ làm việc:</strong> <?=htmlspecialchars(@$optsetting['worktime'] ?: 'Chưa nhập', ENT_QUOTES, 'UTF-8')?></li>
                                    <li><strong>Bản đồ Google Maps:</strong> <?=(!empty($optsetting['toado_iframe'])) ? '<span class="badge badge-success">Đã gắn mã nhúng</span>' : '<span class="badge badge-secondary">Chưa gắn iframe bản đồ</span>'?></li>
                                </ul>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    <a href="index.php?com=setting&act=capnhat" class="btn btn-sm bg-gradient-primary text-white"><i class="fas fa-cogs mr-1"></i> Chỉnh Hotline, Địa chỉ &amp; Bản đồ</a>
                                    <a href="index.php?com=contact&act=man&type=contact" class="btn btn-sm bg-gradient-info text-white"><i class="fas fa-envelope-open-text mr-1"></i> Xem khách gửi form Liên hệ</a>
                                    <a href="index.php?com=seopage&act=capnhat&type=lien-he" class="btn btn-sm btn-outline-secondary"><i class="fas fa-search mr-1"></i> Cài đặt SEO trang Liên hệ</a>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if(isset($config['static'][$type]['footer_links']) && $config['static'][$type]['footer_links'] == true) {
                            $footerDefaults = $config['static']['footer']['default_links'] ?? array();
                            $footerSaved = (!empty($item['options'])) ? json_decode($item['options'], true) : null;
                            if(!is_array($footerSaved)) {
                                $footerSaved = (!empty($item['options'])) ? json_decode(htmlspecialchars_decode($item['options']), true) : null;
                            }
                            $footerPresetRoutes = array(
                                'Trang chủ (các mục trên Trang chủ)' => array(
                                    '#projects' => 'Trang chủ → Giao diện / Dự án mẫu',
                                    '#domain-pricing' => 'Trang chủ → Tra cứu & Bảng giá Tên miền',
                                    '#pricing' => 'Trang chủ → Bảng giá Hosting NVMe',
                                    '#process' => 'Trang chủ → Quy trình thiết kế 6 bước',
                                    '#services-showcase' => 'Trang chủ → Dịch vụ mở rộng',
                                    '#partners' => 'Trang chủ → Đối tác & Khách hàng',
                                ),
                                'Các trang con trên website' => array(
                                    'gioi-thieu' => 'Trang Giới thiệu (Về SOTA Group)',
                                    'dich-vu' => 'Trang Dịch vụ (Branding & Giải pháp)',
                                    'san-pham' => 'Trang Sản phẩm & Bảng giá',
                                    'tin-tuc' => 'Trang Tin tức & Kiến thức',
                                    'tuyen-dung' => 'Trang Tuyển dụng Gia Lai',
                                    'lien-he' => 'Trang Liên hệ & Báo giá',
                                ),
                                'Danh mục sản phẩm' => array(
                                    'goi-thiet-ke-website' => 'Danh mục: Gói Thiết kế Website',
                                    'hosting-email-server' => 'Danh mục: Hosting & Email Server',
                                    'combo-thuong-hieu' => 'Danh mục: Combo Thương hiệu & Profile',
                                    'phan-mem-giai-phap' => 'Danh mục: Phần mềm & Giải pháp Số',
                                ),
                            );
                            $flatPresetUrls = array();
                            foreach($footerPresetRoutes as $grpRoutes) {
                                foreach($grpRoutes as $rVal => $rText) {
                                    $flatPresetUrls[$rVal] = $rText;
                                }
                            }
                            $footerEditorCols = array(
                                array(
                                    'titleName' => 'col1_title',
                                    'itemsName' => 'col1_items',
                                    'badge' => 'Cột Footer 1 (Dịch vụ)',
                                    'hint' => 'Hiển thị ở cột trái giữa chân trang',
                                    'title' => (is_array($footerSaved) && isset($footerSaved['col1_title']) && trim($footerSaved['col1_title']) !== '') ? $footerSaved['col1_title'] : ($footerDefaults['col1_title'] ?? 'Dịch vụ cốt lõi'),
                                    'items' => (is_array($footerSaved) && array_key_exists('col1_items', $footerSaved)) ? $footerSaved['col1_items'] : ($footerDefaults['col1_items'] ?? array()),
                                ),
                                array(
                                    'titleName' => 'col2_title',
                                    'itemsName' => 'col2_items',
                                    'badge' => 'Cột Footer 2 (Thông tin & Hỗ trợ)',
                                    'hint' => 'Hiển thị ở cột phải giữa chân trang',
                                    'title' => (is_array($footerSaved) && isset($footerSaved['col2_title']) && trim($footerSaved['col2_title']) !== '') ? $footerSaved['col2_title'] : ($footerDefaults['col2_title'] ?? 'Thông tin & Hỗ trợ'),
                                    'items' => (is_array($footerSaved) && array_key_exists('col2_items', $footerSaved)) ? $footerSaved['col2_items'] : ($footerDefaults['col2_items'] ?? array()),
                                ),
                            );
                        ?>
                            <style>
                            .footer-admin-card { border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; background: #fff; margin-bottom: 20px; }
                            .footer-admin-head { background: #f8f9fa; padding: 12px 16px; border-bottom: 1px solid #e9ecef; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
                            .footer-admin-table th { background: #fcfcfd; font-size: 12px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.03em; vertical-align: middle !important; }
                            .footer-admin-table td { vertical-align: middle !important; padding: 10px 12px !important; }
                            .footer-admin-stt { width: 52px; text-align: center; font-weight: 700; color: #6c757d; }
                            .footer-admin-actions { width: 126px; text-align: center; white-space: nowrap; }
                            .footer-admin-actions .btn { padding: 4px 8px; }
                            </style>

                            <div class="mt-2">
                                <?php foreach($footerEditorCols as $col) { ?>
                                <div class="footer-admin-card">
                                    <div class="footer-admin-head">
                                        <div>
                                            <span class="font-weight-bold text-dark" style="font-size: 15px;"><i class="fas fa-columns mr-1 text-primary"></i> <?=$col['badge']?></span>
                                            <small class="text-muted ml-2 d-none d-sm-inline">(<?=$col['hint']?>)</small>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-success text-white js-footer-add" data-target="<?=$col['itemsName']?>">
                                            <i class="fas fa-plus mr-1"></i> Thêm mục mới
                                        </button>
                                    </div>
                                    <div class="p-3">
                                        <div class="form-group row align-items-center mb-3">
                                            <label class="col-md-3 col-lg-2 col-form-label font-weight-bold mb-1 mb-md-0">Tiêu đề cột:</label>
                                            <div class="col-md-6 col-lg-5">
                                                <input type="text" class="form-control font-weight-bold" name="footer_cfg[<?=$col['titleName']?>]" value="<?=htmlspecialchars($col['title'], ENT_QUOTES, 'UTF-8', false)?>" placeholder="Nhập tiêu đề cột..." required>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover footer-admin-table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="footer-admin-stt">#</th>
                                                        <th style="width: 34%;">Chữ hiển thị ở Footer</th>
                                                        <th>Trang đích khi khách bấm vào</th>
                                                        <th class="footer-admin-actions">Sắp xếp / Xóa</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="js-footer-list" data-col="<?=$col['itemsName']?>">
                                                    <?php if(!empty($col['items'])) { $sttRow = 0; foreach($col['items'] as $rowItem) {
                                                        $sttRow++;
                                                        $rLabel = trim((string)($rowItem['label'] ?? ''));
                                                        $rUrl = trim((string)($rowItem['url'] ?? ''));
                                                        $normUrl = ($rUrl !== '' && $rUrl[0] !== '#' && stripos($rUrl, 'http') !== 0) ? ltrim($rUrl, '/') : $rUrl;
                                                        $isCustom = ($normUrl !== '' && !isset($flatPresetUrls[$normUrl]));
                                                    ?>
                                                    <tr class="js-footer-row">
                                                        <td class="footer-admin-stt js-footer-stt"><?=$sttRow?></td>
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm" name="footer_cfg[<?=$col['itemsName']?>][label][]" value="<?=htmlspecialchars($rLabel, ENT_QUOTES, 'UTF-8', false)?>" placeholder="Ví dụ: Về SOTA Group">
                                                        </td>
                                                        <td>
                                                            <select class="form-control form-control-sm js-footer-preset">
                                                                <option value="">-- Chọn trang muốn mở --</option>
                                                                <?php foreach($footerPresetRoutes as $grpName => $grpRoutes) { ?>
                                                                    <optgroup label="<?=htmlspecialchars($grpName, ENT_QUOTES, 'UTF-8', false)?>">
                                                                        <?php foreach($grpRoutes as $optVal => $optLabel) { ?>
                                                                            <option value="<?=htmlspecialchars($optVal, ENT_QUOTES, 'UTF-8', false)?>" <?=($normUrl === $optVal)?'selected':''?>><?=htmlspecialchars($optLabel, ENT_QUOTES, 'UTF-8', false)?></option>
                                                                        <?php } ?>
                                                                    </optgroup>
                                                                <?php } ?>
                                                                <option value="__custom__" <?=$isCustom?'selected':''?>>Tự nhập link riêng (URL / https://...)</option>
                                                            </select>
                                                            <input type="text" class="form-control form-control-sm mt-2 js-footer-url-input <?=$isCustom?'':'d-none'?>" name="footer_cfg[<?=$col['itemsName']?>][url][]" value="<?=htmlspecialchars($rUrl, ENT_QUOTES, 'UTF-8', false)?>" placeholder="Nhập đường dẫn (vd: https://facebook.com/... hoặc dich-vu)">
                                                        </td>
                                                        <td class="footer-admin-actions">
                                                            <div class="btn-group btn-group-sm" role="group">
                                                                <button type="button" class="btn btn-outline-secondary js-footer-up" title="Đưa lên trên"><i class="fas fa-arrow-up"></i></button>
                                                                <button type="button" class="btn btn-outline-secondary js-footer-down" title="Đưa xuống dưới"><i class="fas fa-arrow-down"></i></button>
                                                                <button type="button" class="btn btn-outline-danger js-footer-del" title="Xóa dòng này"><i class="fas fa-trash"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php } } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>

                            <div class="callout callout-info mt-1 mb-0">
                                <h6 class="font-weight-bold mb-2"><i class="fas fa-lightbulb mr-1 text-info"></i> Mẹo sử dụng nhanh</h6>
                                <p class="text-sm text-muted mb-3">Bạn chỉ cần sửa cột <strong>Chữ hiển thị</strong> và chọn sẵn trang muốn mở ở cột <strong>Trang đích</strong> (không cần nhớ mã đường dẫn). Nếu muốn gắn link Facebook hoặc website khác, chọn dòng cuối <em>“Tự nhập link riêng”</em> rồi dán <code>https://...</code> vào. Sau khi xong nhớ bấm nút <strong>Lưu</strong>.</p>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    <a href="index.php?com=setting&act=capnhat" class="btn btn-sm bg-gradient-primary text-white"><i class="fas fa-cogs mr-1"></i> Sửa Hotline, Địa chỉ, Văn phòng &amp; Bản quyền</a>
                                    <a href="index.php?com=photo&act=man_photo&type=mxh" class="btn btn-sm bg-gradient-info text-white"><i class="fas fa-share-alt mr-1"></i> Sửa icon Mạng xã hội Footer</a>
                                </div>
                            </div>

                            <script>
                            (function(){
                                var PRESET_GROUPS = <?=json_encode($footerPresetRoutes, JSON_UNESCAPED_UNICODE)?>;

                                function renumberRows(tbody) {
                                    if (!tbody) return;
                                    var cells = tbody.querySelectorAll('.js-footer-stt');
                                    for (var i = 0; i < cells.length; i++) {
                                        cells[i].textContent = String(i + 1);
                                    }
                                }

                                function buildPresetSelect() {
                                    var sel = document.createElement('select');
                                    sel.className = 'form-control form-control-sm js-footer-preset';
                                    var opt0 = document.createElement('option');
                                    opt0.value = '';
                                    opt0.textContent = '-- Chọn trang muốn mở --';
                                    sel.appendChild(opt0);

                                    Object.keys(PRESET_GROUPS).forEach(function(grpLabel) {
                                        var og = document.createElement('optgroup');
                                        og.label = grpLabel;
                                        var routes = PRESET_GROUPS[grpLabel];
                                        Object.keys(routes).forEach(function(val) {
                                            var o = document.createElement('option');
                                            o.value = val;
                                            o.textContent = routes[val];
                                            og.appendChild(o);
                                        });
                                        sel.appendChild(og);
                                    });

                                    var optCustom = document.createElement('option');
                                    optCustom.value = '__custom__';
                                    optCustom.textContent = 'Tự nhập link riêng (URL / https://...)';
                                    sel.appendChild(optCustom);
                                    return sel;
                                }

                                function buildFooterRow(colName, nextNum) {
                                    var tr = document.createElement('tr');
                                    tr.className = 'js-footer-row';

                                    var tdStt = document.createElement('td');
                                    tdStt.className = 'footer-admin-stt js-footer-stt';
                                    tdStt.textContent = String(nextNum);

                                    var tdLbl = document.createElement('td');
                                    var inLabel = document.createElement('input');
                                    inLabel.type = 'text';
                                    inLabel.className = 'form-control form-control-sm';
                                    inLabel.name = 'footer_cfg[' + colName + '][label][]';
                                    inLabel.placeholder = 'Ví dụ: Về SOTA Group';
                                    tdLbl.appendChild(inLabel);

                                    var tdUrl = document.createElement('td');
                                    var sel = buildPresetSelect();
                                    var inUrl = document.createElement('input');
                                    inUrl.type = 'text';
                                    inUrl.className = 'form-control form-control-sm mt-2 js-footer-url-input d-none';
                                    inUrl.name = 'footer_cfg[' + colName + '][url][]';
                                    inUrl.placeholder = 'Nhập đường dẫn (vd: https://facebook.com/... hoặc dich-vu)';
                                    tdUrl.appendChild(sel);
                                    tdUrl.appendChild(inUrl);

                                    var tdAct = document.createElement('td');
                                    tdAct.className = 'footer-admin-actions';
                                    var grp = document.createElement('div');
                                    grp.className = 'btn-group btn-group-sm';
                                    grp.setAttribute('role', 'group');

                                    var btns = [
                                        ['btn btn-outline-secondary js-footer-up', 'Đưa lên trên', 'fas fa-arrow-up'],
                                        ['btn btn-outline-secondary js-footer-down', 'Đưa xuống dưới', 'fas fa-arrow-down'],
                                        ['btn btn-outline-danger js-footer-del', 'Xóa dòng này', 'fas fa-trash']
                                    ];
                                    btns.forEach(function(b) {
                                        var btn = document.createElement('button');
                                        btn.type = 'button';
                                        btn.className = b[0];
                                        btn.title = b[1];
                                        var ic = document.createElement('i');
                                        ic.className = b[2];
                                        btn.appendChild(ic);
                                        grp.appendChild(btn);
                                    });
                                    tdAct.appendChild(grp);

                                    tr.appendChild(tdStt);
                                    tr.appendChild(tdLbl);
                                    tr.appendChild(tdUrl);
                                    tr.appendChild(tdAct);
                                    return tr;
                                }

                                document.addEventListener('change', function(e) {
                                    var sel = e.target.closest('.js-footer-preset');
                                    if (!sel) return;
                                    var row = sel.closest('.js-footer-row');
                                    if (!row) return;
                                    var urlInput = row.querySelector('.js-footer-url-input');
                                    if (!urlInput) return;
                                    if (sel.value === '__custom__') {
                                        urlInput.classList.remove('d-none');
                                        urlInput.focus();
                                    } else {
                                        urlInput.classList.add('d-none');
                                        urlInput.value = sel.value;
                                    }
                                });

                                document.addEventListener('click', function(e) {
                                    var addBtn = e.target.closest('.js-footer-add');
                                    if (addBtn) {
                                        var col = addBtn.getAttribute('data-target');
                                        var list = document.querySelector('.js-footer-list[data-col="' + col + '"]');
                                        if (list) {
                                            var nextNum = list.querySelectorAll('.js-footer-row').length + 1;
                                            var row = buildFooterRow(col, nextNum);
                                            list.appendChild(row);
                                            var first = row.querySelector('input');
                                            if (first) first.focus();
                                        }
                                        return;
                                    }
                                    var row = e.target.closest('.js-footer-row');
                                    if (!row) return;
                                    var tbody = row.parentNode;
                                    if (e.target.closest('.js-footer-del')) {
                                        row.remove();
                                        renumberRows(tbody);
                                    } else if (e.target.closest('.js-footer-up') && row.previousElementSibling) {
                                        tbody.insertBefore(row, row.previousElementSibling);
                                        renumberRows(tbody);
                                    } else if (e.target.closest('.js-footer-down') && row.nextElementSibling) {
                                        tbody.insertBefore(row.nextElementSibling, row);
                                        renumberRows(tbody);
                                    }
                                });
                            })();
                            </script>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="<?=$colRight?>"><div id="scroll-right">
            <?php if(isset($config['static'][$type]['images']) && $config['static'][$type]['images'] == true) { ?>
                <div class="card card-primary card-outline text-sm">
                    <div class="card-header">
                        <h3 class="card-title">Hình ảnh <?=$config['static'][$type]['title_main']?></h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        $photoDetail = UPLOAD_NEWS.@$item['photo'];
                        $dimension = "Width: ".$config['static'][$type]['width']." px - Height: ".$config['static'][$type]['height']." px (".$config['static'][$type]['img_type'].")";
                        include TEMPLATE.LAYOUT."image.php";
                        ?>
                    </div>
                </div>
            <?php } ?>
            <?php if(isset($config['static'][$type]['images2']) && $config['static'][$type]['images2'] == true) { ?>
                <div class="card card-primary card-outline text-sm">
                    <div class="card-header">
                        <h3 class="card-title">Hình ảnh <?=$config['static'][$type]['title_main']?></h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        $photoDetail = UPLOAD_NEWS.@$item['photo1'];
                        $dimension = "Width: ".$config['static'][$type]['width1']." px - Height: ".$config['static'][$type]['height1']." px (".$config['static'][$type]['img_type'].")";
                        include TEMPLATE.LAYOUT."image1.php";
                        ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php if(isset($config['static'][$type]['seo']) && $config['static'][$type]['seo'] == true) { ?>
    <div class="card card-primary card-outline text-sm">
        <div class="card-header">
            <h3 class="card-title">Nội dung SEO</h3>
            <a class="btn btn-sm bg-gradient-success d-inline-block text-white float-right create-seo" title="Tạo SEO">Tạo SEO</a>
        </div>
        <div class="card-body">
            <?php
            $seoDB = $seo->getSeoDB(0,$com,'capnhat',$type);
            include TEMPLATE.LAYOUT."seo.php";
            ?>
        </div>
    </div>
<?php } ?>
<div class="card-footer text-sm bottom_height">
    <button type="submit" class="btn btn-sm bg-gradient-primary submit-check"><i class="far fa-save mr-2"></i>Lưu</button>
    <button type="reset" class="btn btn-sm bg-gradient-secondary"><i class="fas fa-redo mr-2"></i>Làm lại</button>
</div>
</form>
</section>