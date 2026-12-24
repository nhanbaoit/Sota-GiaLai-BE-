<h1 class="title"><?= (@$title_cat != '') ? $title_cat : @$title_crumb ?></h1>

<?php
    $badgeLabel = (@$title_cat != '') ? $title_cat : ((@$title_crumb != '') ? $title_crumb : 'Tin tức');
    $isFirstPage = empty($_GET['p']) || (int)$_GET['p'] <= 1;
?>

<div class="content-main w-clear">
    <?php if (isset($news) && count($news) > 0) { ?>
        <?php if ($isFirstPage && count($news) >= 5) {
            $featured = $news[0];
            $latestList = array_slice($news, 1, 4);
            $gridList = array_slice($news, 5);
        ?>
            <section class="editorial-hero">
                <a class="editorial-featured" href="<?= $featured[$sluglang] ?>" title="<?= htmlspecialchars($featured['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                    <img onerror="this.src='<?= THUMBS ?>/760x480x1/assets/images/noimage.png';"
                         src="<?= THUMBS ?>/760x480x1/<?= UPLOAD_NEWS_L . $featured['photo'] ?>"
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
                                    <img onerror="this.src='<?= THUMBS ?>/160x160x1/assets/images/noimage.png';"
                                         src="<?= THUMBS ?>/160x160x1/<?= UPLOAD_NEWS_L . $item['photo'] ?>"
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

            <?php if (count($gridList) > 0) { ?>
                <div class="editorial-section-head">
                    <h2>Khám phá thêm</h2>
                </div>
            <?php } ?>
        <?php } else {
            $gridList = $news;
        } ?>

        <?php if (count($gridList) > 0) { ?>
            <div class="editorial-grid">
                <?php foreach ($gridList as $v) { ?>
                    <article class="editorial-card">
                        <a class="editorial-card-thumb" href="<?= $v[$sluglang] ?>" title="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                            <img onerror="this.src='<?= THUMBS ?>/420x260x1/assets/images/noimage.png';"
                                 src="<?= THUMBS ?>/420x260x1/<?= UPLOAD_NEWS_L . $v['photo'] ?>"
                                 alt="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                        </a>
                        <div class="editorial-card-body">
                            <span class="editorial-pill is-light"><i class="dot"></i><?= htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8', false) ?></span>
                            <h3 class="editorial-card-title">
                                <a href="<?= $v[$sluglang] ?>" title="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>"><?= $v['ten' . $lang] ?></a>
                            </h3>
                            <p class="editorial-card-desc"><?= htmlspecialchars(strip_tags(htmlspecialchars_decode($v['mota' . $lang])), ENT_QUOTES, 'UTF-8', false) ?></p>
                            <div class="editorial-card-foot">
                                <span class="editorial-meta"><?= date('d/m/Y', $v['ngaytao']) ?> • <?= number_format((int)$v['luotxem']) ?> lượt xem</span>
                                <a class="editorial-readmore" href="<?= $v[$sluglang] ?>">Đọc tiếp &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>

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
