<h1 class="title"><?= (@$title_cat != '') ? $title_cat : @$title_crumb ?></h1>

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
                $descText = !empty($v['mota' . $lang]) ? trim(strip_tags(htmlspecialchars_decode($v['mota' . $lang]))) : '';
                $priceHtml = (!empty($v['gia']) && (float)$v['gia'] > 0) ? $func->format_money($v['gia']) : 'Liên hệ báo giá';
            ?>
                <article class="boxproduct_item">
                    <a class="boxproduct_img" href="<?= $v['tenkhongdauvi'] ?>" title="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                        <?php if ($catBadge !== '') { ?>
                            <span class="boxproduct_badge"><?= htmlspecialchars($catBadge, ENT_QUOTES, 'UTF-8', false) ?></span>
                        <?php } elseif (!empty($v['noibat'])) { ?>
                            <span class="boxproduct_badge">Nổi bật</span>
                        <?php } ?>
                        <img onerror="this.src='<?= THUMBS ?>/480x300x2/assets/images/noimage.png';"
                             src="<?= THUMBS ?>/480x300x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>"
                             alt="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>" />
                    </a>
                    <div class="boxproduct_info">
                        <h2 class="boxproduct_name">
                            <a href="<?= $v['tenkhongdauvi'] ?>" title="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>"><?= $v['ten' . $lang] ?></a>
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
