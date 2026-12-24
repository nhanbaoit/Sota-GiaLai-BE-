<header class="article-header">
    <h1 class="article-title"><?= $row_detail['ten' . $lang] ?></h1>
    <div class="article-meta">
        <span><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', $row_detail['ngaytao']) ?></span>
        <?php if (!empty($row_detail['luotxem'])) { ?>
        <span><i class="far fa-eye"></i> Lượt xem: <?= number_format($row_detail['luotxem']) ?></span>
        <?php } ?>
    </div>
</header>
<?php if (isset($row_detail['noidung' . $lang]) && $row_detail['noidung' . $lang] != '') { ?>
<div class="meta-toc">
    <div class="box-readmore">
        <div class="icon_open"><i class="far fa-bars mr-2"></i>Nội dung bài viết</div>
        <ul class="toc-list toc_news" data-toc="article" data-toc-headings="h1, h2, h3"></ul>
    </div>
</div>
<?php
    $articleContent = htmlspecialchars_decode($row_detail['noidung' . $lang]);
    $fallbackAlt = htmlspecialchars($row_detail['ten' . $lang], ENT_QUOTES, 'UTF-8', false);
    $articleContent = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($fallbackAlt) {
        $tag = $m[0];
        if (!preg_match('/\balt\s*=/i', $tag)) {
            return preg_replace('/\/?>$/', ' alt="' . $fallbackAlt . '"$0', $tag);
        }
        return preg_replace('/\balt\s*=\s*(["\'])\s*\1/i', 'alt="' . $fallbackAlt . '"', $tag);
    }, $articleContent);
?>
<div class="content-main w-clear" id="toc-content"><?= $articleContent ?></div>
<div>
    <!-- <img src="<?= $qrFile ?>" alt="" srcset=""> -->
</div>
<div class="share">
    <b><?= chiase ?>:</b>
    <div class="social-plugin w-clear">
        <div class="website_share d-flex align-items-center pr-2">
            <div class="zalo-share-button" data-href="<?= $func->getCurrentPageURL() ?>"
                data-oaid="<?= ($optsetting['oaidzalo'] != '') ? $optsetting['oaidzalo'] : '579745863508352884' ?>"
                data-layout="1" data-color="blue" data-customize=true>
                <img width="20" height="20" src="../../assets/images/zalo1.png" alt="Chia sẻ Zalo">
                <span style="color: #fff; font-size: 11px; font-weight: 500;letter-spacing: 0.5px">Share</span>
            </div>
        </div>
        <div class="sharethis-inline-share-buttons"></div>
    </div>
</div>
<?php } else { ?>
<div class="alert alert-warning" role="alert">
    <strong><?= noidungdangcapnhat ?></strong>
</div>
<?php } ?>
<div class="share othernews">
    <b><?= baivietkhac ?>:</b>
    <ul class="list-news-other">
        <?php if (isset($news) && count($news) > 0) {
            for ($i = 0; $i < count($news); $i++) { ?>
        <li><a class="text-decoration-none" href="<?= $news[$i][$sluglang] ?>" title="<?= $news[$i]['ten' . $lang] ?>">
                <?= $news[$i]['ten' . $lang] ?> <?php /*- <?=date("d/m/Y",$news[$i]['ngaytao'])*/ ?>
            </a></li>
        <?php }
        } ?>
    </ul>
    <div class="pagination-home"><?= (isset($paging) && $paging != '') ? $paging : '' ?></div>
</div>