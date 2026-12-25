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
    $curPageNum = max(1, (int)($curPage ?? 1));
    $totalVisibleProducts = (isset($product) && is_array($product)) ? count($product) : 0;
    $useFeaturedFirst = ($source !== 'search' && empty($pro_list) && $curPageNum === 1 && $totalVisibleProducts >= 4 && ($totalVisibleProducts % 3 === 1));

    $buildPlaceholderMeta = function ($catBadge, $titleText) {
        $haystack = mb_strtolower($catBadge . ' ' . $titleText, 'UTF-8');
        if (strpos($haystack, 'email') !== false || strpos($haystack, 'hosting') !== false || strpos($haystack, 'server') !== false) {
            return array(
                'svg' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>',
                'title' => $catBadge !== '' ? $catBadge : 'Hosting & Email Server',
                'sub' => 'Hạ tầng Cloud & Email doanh nghiệp',
            );
        }
        if (strpos($haystack, 'phần mềm') !== false || strpos($haystack, 'app') !== false || strpos($haystack, 'giải pháp') !== false) {
            return array(
                'svg' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
                'title' => $catBadge !== '' ? $catBadge : 'Phần mềm & Giải pháp Số',
                'sub' => 'Phát triển theo quy trình riêng',
            );
        }
        if (strpos($haystack, 'thương hiệu') !== false || strpos($haystack, 'branding') !== false || strpos($haystack, 'profile') !== false) {
            return array(
                'svg' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
                'title' => $catBadge !== '' ? $catBadge : 'Combo Thương hiệu & Profile',
                'sub' => 'Thiết kế nhận diện chuyên nghiệp',
            );
        }
        return array(
            'svg' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
            'title' => $catBadge !== '' ? $catBadge : 'SOTA GIA LAI',
            'sub' => 'Giải pháp website & chuyển đổi số',
        );
    };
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
                $isFeaturedCard = ($useFeaturedFirst && (int)$k === 0);
                $phMeta = $buildPlaceholderMeta($catBadge, (string)($v['ten' . $lang] ?? ''));
            ?>
                <article class="boxproduct_item<?= $isFeaturedCard ? ' is-featured' : '' ?>">
                    <a class="boxproduct_img<?= $hasPhoto ? '' : ' is-placeholder' ?>" href="<?= $v['tenkhongdauvi'] ?>" title="<?= $safeTitle ?>">
                        <?php if ($hasPhoto) { ?>
                            <img onerror="this.style.display='none';var p=this.closest('.boxproduct_img');if(p)p.classList.add('is-placeholder');if(this.nextElementSibling)this.nextElementSibling.style.display='flex';"
                                 src="<?= THUMBS ?>/540x360x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>"
                                 alt="<?= $safeTitle ?>" loading="lazy" />
                            <div class="boxproduct_placeholder" style="display:none;" aria-hidden="true">
                                <span class="boxproduct_ph_icon"><?= $phMeta['svg'] ?></span>
                                <strong class="boxproduct_ph_title"><?= htmlspecialchars($phMeta['title'], ENT_QUOTES, 'UTF-8', false) ?></strong>
                                <span class="boxproduct_ph_sub"><?= htmlspecialchars($phMeta['sub'], ENT_QUOTES, 'UTF-8', false) ?></span>
                            </div>
                        <?php } else { ?>
                            <div class="boxproduct_placeholder" aria-hidden="true">
                                <span class="boxproduct_ph_icon"><?= $phMeta['svg'] ?></span>
                                <strong class="boxproduct_ph_title"><?= htmlspecialchars($phMeta['title'], ENT_QUOTES, 'UTF-8', false) ?></strong>
                                <span class="boxproduct_ph_sub"><?= htmlspecialchars($phMeta['sub'], ENT_QUOTES, 'UTF-8', false) ?></span>
                            </div>
                        <?php } ?>
                    </a>
                    <div class="boxproduct_info">
                        <?php if ($showEyebrow || $isFeaturedCard) { ?>
                            <div class="boxproduct_meta_top">
                                <?php if ($isFeaturedCard) { ?>
                                    <span class="boxproduct_featured_tag">Gói tiêu biểu</span>
                                <?php } ?>
                                <?php if ($showEyebrow) { ?>
                                    <span class="boxproduct_eyebrow"><?= htmlspecialchars($catBadge, ENT_QUOTES, 'UTF-8', false) ?></span>
                                <?php } ?>
                            </div>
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
