<h1 class="title"><?= (@$title_cat != '') ? $title_cat : @$title_crumb ?></h1>

<?php
    $isServiceType = (isset($type) && $type === 'dich-vu');
    $badgeLabel = (@$title_cat != '') ? $title_cat : ((@$title_crumb != '') ? $title_crumb : 'Tin tức');
    $isFirstPage = empty($_GET['p']) || (int)$_GET['p'] <= 1;

    $dvCatMap = [];
    if ($isServiceType && !empty($dv_listmenu)) {
        foreach ($dv_listmenu as $catItem) {
            $dvCatMap[(int)$catItem['id']] = $catItem['ten' . $lang];
        }
    }
?>

<?php if ($isServiceType && !empty($dv_listmenu)) { ?>
    <nav class="subpage-filter-pills" aria-label="Danh mục dịch vụ">
        <a class="filter-pill <?= empty($news_list) ? 'is-active' : '' ?>" href="dich-vu">Tất cả</a>
        <?php foreach ($dv_listmenu as $cat) { ?>
            <a class="filter-pill <?= (!empty($news_list) && (int)$news_list['id'] === (int)$cat['id']) ? 'is-active' : '' ?>"
               href="<?= $cat['tenkhongdauvi'] ?>"><?= htmlspecialchars($cat['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></a>
        <?php } ?>
    </nav>
<?php } ?>

<div class="content-main w-clear">
    <?php if (isset($news) && count($news) > 0) { ?>
        <?php if (!$isServiceType && $isFirstPage && isset($news_featured) && count($news_featured) >= 5) {
            $featured = $news_featured[0];
            $latestList = array_slice($news_featured, 1, 4);
        ?>
            <section class="editorial-hero">
                <a class="editorial-featured" href="<?= $featured[$sluglang] ?>" title="<?= htmlspecialchars($featured['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                    <img onerror="this.src='<?= THUMBS ?>/760x480x2/assets/images/noimage.png';"
                         src="<?= THUMBS ?>/760x480x2/<?= UPLOAD_NEWS_L . $featured['photo'] ?>"
                         alt="<?= htmlspecialchars($featured['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                    <div class="editorial-featured-overlay">
                        <span class="editorial-pill"><i class="dot"></i><?= htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8', false) ?></span>
                        <h2 class="editorial-featured-title"><?= $featured['ten' . $lang] ?></h2>
                        <div class="editorial-meta">
                            <span><?= date('d/m/Y', $featured['ngaytao']) ?></span>
                            <span>•</span>
                            <span><?= number_format((int)$featured['luotxem']) ?> lượt xem</span>
                        </div>
                    </div>
                </a>

                <aside class="editorial-latest">
                    <h2 class="editorial-latest-heading">Bài viết mới nhất</h2>
                    <div class="editorial-latest-list">
                        <?php foreach ($latestList as $item) { ?>
                            <a class="editorial-latest-item" href="<?= $item[$sluglang] ?>" title="<?= htmlspecialchars($item['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                                <div class="editorial-latest-thumb">
                                    <img onerror="this.src='<?= THUMBS ?>/160x160x2/assets/images/noimage.png';"
                                         src="<?= THUMBS ?>/160x160x2/<?= UPLOAD_NEWS_L . $item['photo'] ?>"
                                         alt="<?= htmlspecialchars($item['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                                </div>
                                <div class="editorial-latest-info">
                                    <h3 class="editorial-latest-title"><?= $item['ten' . $lang] ?></h3>
                                    <div class="editorial-meta">
                                        <span><?= date('d/m/Y', $item['ngaytao']) ?></span>
                                        <span>•</span>
                                        <span><?= number_format((int)$item['luotxem']) ?> lượt xem</span>
                                    </div>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </aside>
            </section>

            <div class="editorial-section-head">
                <h2>Tất cả bài viết</h2>
            </div>
        <?php } ?>

        <div class="editorial-grid">
            <?php foreach ($news as $v) {
                $cardBadge = ($isServiceType && !empty($v['id_list']) && isset($dvCatMap[(int)$v['id_list']])) ? $dvCatMap[(int)$v['id_list']] : '';
                $safeTitle = htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false);
                $hasThumb = (!empty($v['photo']) && is_file(UPLOAD_NEWS_L . $v['photo']));
            ?>
                <article class="editorial-card">
                    <a class="editorial-card-thumb" href="<?= $v[$sluglang] ?>" title="<?= $safeTitle ?>">
                        <?php if ($hasThumb) { ?>
                            <img onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';"
                                 src="<?= THUMBS ?>/420x260x2/<?= UPLOAD_NEWS_L . $v['photo'] ?>"
                                 alt="<?= $safeTitle ?>">
                            <div class="boxproduct_placeholder" style="display:none;" aria-hidden="true">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>SOTA GIA LAI</span>
                            </div>
                        <?php } else { ?>
                            <div class="boxproduct_placeholder" aria-hidden="true">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>SOTA GIA LAI</span>
                            </div>
                        <?php } ?>
                    </a>
                        <div class="editorial-card-body">
                            <?php if ($cardBadge !== '') { ?>
                            <span class="editorial-pill is-light"><i class="dot"></i><?= htmlspecialchars($cardBadge, ENT_QUOTES, 'UTF-8', false) ?></span>
                            <?php } ?>
                            <h3 class="editorial-card-title">
                                <a href="<?= $v[$sluglang] ?>" title="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>"><?= $v['ten' . $lang] ?></a>
                            </h3>
                            <p class="editorial-card-desc"><?= htmlspecialchars(strip_tags(htmlspecialchars_decode($v['mota' . $lang])), ENT_QUOTES, 'UTF-8', false) ?></p>
                            <div class="editorial-card-foot">
                                <span class="editorial-meta"><?= date('d/m/Y', $v['ngaytao']) ?> • <?= number_format((int)$v['luotxem']) ?> lượt xem</span>
                                <a class="editorial-readmore" href="<?= $v[$sluglang] ?>"><?= $isServiceType ? 'Xem chi tiết' : 'Đọc tiếp' ?> &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>

        <div class="clear"></div>
        <div class="pagination-home"><?= (isset($paging) && $paging != '') ? $paging : '' ?></div>
    <?php } else { ?>
        <div class="alert alert-warning" role="alert">
            <strong><?= khongtimthayketqua ?></strong>
        </div>
    <?php } ?>
</div>

<?php if ($noidung_page != '') { ?>
<div class="noidung_page">
    <div class="meta-toc">
        <div class="box-readmore">
            <ul class="toc-list" data-toc="article" data-toc-headings="h1, h2, h3"></ul>
        </div>
    </div>
    <div id="toc-content"><?= htmlspecialchars_decode($noidung_page) ?></div>
</div>
<?php } ?>
