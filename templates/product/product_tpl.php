<h1 class="title"><?= (@$title_cat != '') ? $title_cat : @$title_crumb ?></h1>

<?php if ($source === 'search') { ?>
    <form class="subpage-search-bar" action="tim-kiem" method="get" role="search">
        <input type="text" name="keyword" value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8', false) ?>" placeholder="Nhập từ khóa sản phẩm, dịch vụ (vd: website, hosting, app...)" aria-label="Từ khóa tìm kiếm" />
        <button type="submit">Tìm kiếm</button>
    </form>
<?php } ?>

<?php
    $catNameMap = [];
    if (!empty($splistmenu)) {
        foreach ($splistmenu as $catItem) {
            $catNameMap[(int)$catItem['id']] = $catItem['ten' . $lang];
        }
    }
?>

<?php if (!empty($splistmenu)) { ?>
    <nav class="subpage-filter-pills" aria-label="Danh mục sản phẩm">
        <a class="filter-pill <?= empty($pro_list) ? 'is-active' : '' ?>" href="san-pham">Tất cả</a>
        <?php foreach ($splistmenu as $cat) { ?>
            <a class="filter-pill <?= (!empty($pro_list) && (int)$pro_list['id'] === (int)$cat['id']) ? 'is-active' : '' ?>"
               href="<?= $cat['tenkhongdauvi'] ?>"><?= htmlspecialchars($cat['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></a>
        <?php } ?>
    </nav>
<?php } ?>

<div class="content-main w-clear">
    <?php if (isset($product) && count($product) > 0) { ?>
        <div class="loadkhung_product1 mainkhung_product">
            <?php foreach ($product as $k => $v) {
                $catBadge = (!empty($v['id_list']) && isset($catNameMap[(int)$v['id_list']])) ? $catNameMap[(int)$v['id_list']] : '';
                $showEyebrow = (empty($pro_list) && $catBadge !== '');
                $descText = !empty($v['mota' . $lang]) ? trim(strip_tags(htmlspecialchars_decode($v['mota' . $lang]))) : '';
                $priceHtml = (!empty($v['gia']) && (float)$v['gia'] > 0) ? $func->format_money($v['gia']) : 'Liên hệ báo giá';
                $hasPhoto = (!empty($v['photo']) && is_file(UPLOAD_PRODUCT_L . $v['photo']));
                $safeTitle = htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false);
            ?>
                <article class="boxproduct_item">
                    <a class="boxproduct_img" href="<?= $v['tenkhongdauvi'] ?>" title="<?= $safeTitle ?>">
                        <?php if ($hasPhoto) { ?>
                            <img onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';"
                                 src="<?= THUMBS ?>/480x300x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>"
                                 alt="<?= $safeTitle ?>" />
                            <div class="boxproduct_placeholder" style="display:none;" aria-hidden="true">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>SOTA GIA LAI</span>
                            </div>
                        <?php } else { ?>
                            <div class="boxproduct_placeholder" aria-hidden="true">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>SOTA GIA LAI</span>
                            </div>
                        <?php } ?>
                    </a>
                    <div class="boxproduct_info">
                        <?php if ($showEyebrow) { ?>
                            <span class="boxproduct_eyebrow"><?= htmlspecialchars($catBadge, ENT_QUOTES, 'UTF-8', false) ?></span>
                        <?php } ?>
                        <h2 class="boxproduct_name">
                            <a href="<?= $v['tenkhongdauvi'] ?>" title="<?= $safeTitle ?>"><?= $v['ten' . $lang] ?></a>
                        </h2>
                        <?php if ($descText !== '') { ?>
                            <p class="boxproduct_desc"><?= htmlspecialchars($descText, ENT_QUOTES, 'UTF-8', false) ?></p>
                        <?php } ?>
                        <div class="boxproduct_foot">
                            <div class="boxproduct_price">
                                <span class="price-label">Chi phí</span>
                                <span class="price-value"><?= $priceHtml ?></span>
                            </div>
                            <a class="boxproduct_cta" href="<?= $v['tenkhongdauvi'] ?>">Chi tiết &rarr;</a>
                        </div>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="alert alert-warning" role="alert">
            <strong><?= khongtimthayketqua ?></strong>
        </div>
    <?php } ?>
    <div class="clear"></div>
    <div class="pagination-home"><?= (isset($paging) && $paging != '') ? $paging : '' ?></div>
</div>

<?php if ($noidung_page != '') { ?>
<div class="noidung_page_product">
    <div class="meta-toc">
        <div class="box-readmore">
            <ul class="toc-list" data-toc="article" data-toc-headings="h1, h2, h3"></ul>
        </div>
    </div>
    <div id="toc-content"><?= htmlspecialchars_decode($noidung_page) ?></div>
</div>
<?php } ?>
