<h1 class="title"><?= (@$title_cat != '') ? $title_cat : @$title_crumb ?></h1>

<?php if (!empty($static['noidung' . $lang])) {
    $staticTitle = htmlspecialchars((@$title_cat != '') ? $title_cat : (@$title_crumb ?? 'SOTA Gia Lai'), ENT_QUOTES, 'UTF-8', false);
    $staticContent = htmlspecialchars_decode($static['noidung' . $lang]);
    $staticContent = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($staticTitle) {
        $tag = $m[0];
        if (!preg_match('/\balt\s*=/i', $tag)) {
            return preg_replace('/\/?>$/', ' alt="' . $staticTitle . '"$0', $tag);
        }
        return preg_replace('/\balt\s*=\s*(["\'])\s*\1/i', 'alt="' . $staticTitle . '"', $tag);
    }, $staticContent);
?>
    <div class="content-main w-clear static-article-card" id="toc-content"><?= $staticContent ?></div>
<?php } else { ?>
    <div class="alert alert-warning" role="alert">
        <strong><?= noidungdangcapnhat ?></strong>
    </div>
<?php } ?>

<div class="share">
    <b><?= chiase ?>:</b>
    <div class="social-plugin w-clear">
        <div class="website_share">
            <div class="zalo-share-button" data-href="<?= $func->getCurrentPageURL() ?>" data-oaid="<?= ($optsetting['oaidzalo'] != '') ? $optsetting['oaidzalo'] : '579745863508352884' ?>" data-layout="1" data-color="blue" data-customize=true>
                <img width="20" height="20" src="assets/images/zalo1.png" alt="Chia sẻ Zalo">
                <span style="color: #fff; font-size: 11px; font-weight: 500;letter-spacing: 0.5px">Share</span>
            </div>
        </div>
        <div class="sharethis-inline-share-buttons"></div>
    </div>
</div>