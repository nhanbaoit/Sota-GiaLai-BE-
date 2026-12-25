<?php
    $detailTitle = htmlspecialchars($row_detail['ten' . $lang], ENT_QUOTES, 'UTF-8', false);
    $hasMainPhoto = (!empty($row_detail['photo']) && is_file(UPLOAD_PRODUCT_L . $row_detail['photo']));
    $priceLabel = (!empty($row_detail['gia']) && (float)$row_detail['gia'] > 0) ? $func->format_money($row_detail['gia']) : 'Liên hệ báo giá';
    $zaloNumber = preg_replace('/[^0-9]/', '', !empty($optsetting['zalo']) ? $optsetting['zalo'] : ($optsetting['hotline'] ?? '0939857111'));
    $hotlineNumber = !empty($optsetting['hotline']) ? $optsetting['hotline'] : '0939.857.111';
    $hotlineTel = preg_replace('/[^0-9]/', '', $hotlineNumber);
    $detailDesc = !empty($row_detail['mota' . $lang]) ? htmlspecialchars_decode($row_detail['mota' . $lang]) : '';
    $detailBody = !empty($row_detail['noidung' . $lang]) ? htmlspecialchars_decode($row_detail['noidung' . $lang]) : '';
    if ($detailBody !== '') {
        $detailBody = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($detailTitle) {
            $tag = $m[0];
            if (!preg_match('/\balt\s*=/i', $tag)) {
                return preg_replace('/\/?>$/', ' alt="' . $detailTitle . '"$0', $tag);
            }
            return preg_replace('/\balt\s*=\s*(["\'])\s*\1/i', 'alt="' . $detailTitle . '"', $tag);
        }, $detailBody);
    }
?>
<div class="clearfix">
    <div class="wrap_right_detail w-100">
        <div class="grid-pro-detail w-clear">
            <div class="left-pro-detail w-clear">
                <div class="pro-main-media">
                    <?php if ($hasMainPhoto) { ?>
                        <a id="Zoom-1" class="pro-main-link" href="<?= THUMBS ?>/760x540x2/<?= UPLOAD_PRODUCT_L . $row_detail['photo'] ?>" title="<?= $detailTitle ?>">
                            <img onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';"
                                 src="<?= THUMBS ?>/760x540x2/<?= UPLOAD_PRODUCT_L . $row_detail['photo'] ?>"
                                 alt="<?= $detailTitle ?>">
                            <div class="boxproduct_placeholder" style="display:none;" aria-hidden="true">
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>SOTA GIA LAI</span>
                            </div>
                        </a>
                    <?php } else { ?>
                        <div class="boxproduct_placeholder pro-placeholder-lg" aria-hidden="true">
                            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            <span>SOTA GIA LAI</span>
                        </div>
                    <?php } ?>
                </div>

                <?php if (!empty($hinhanhsp) && count($hinhanhsp) > 0 && $hasMainPhoto) { ?>
                    <div class="gallery-thumb-pro">
                        <div class="gallery-thumb-list">
                            <button type="button" class="thumb-pro-detail is-active"
                                    data-src="<?= THUMBS ?>/760x540x2/<?= UPLOAD_PRODUCT_L . $row_detail['photo'] ?>"
                                    aria-label="Xem ảnh chính">
                                <img src="<?= THUMBS ?>/160x160x2/<?= UPLOAD_PRODUCT_L . $row_detail['photo'] ?>" alt="<?= $detailTitle ?>">
                            </button>
                            <?php foreach ($hinhanhsp as $v) { ?>
                                <button type="button" class="thumb-pro-detail"
                                        data-src="<?= THUMBS ?>/760x540x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>"
                                        aria-label="Xem ảnh chi tiết">
                                    <img onerror="this.parentElement.style.display='none';"
                                         src="<?= THUMBS ?>/160x160x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>"
                                         alt="<?= $detailTitle ?>">
                                </button>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="right-pro-detail w-clear">
                <h1 class="title-pro-detail"><?= $row_detail['ten' . $lang] ?></h1>

                <div class="social-plugin social-plugin-pro-detail w-clear">
                    <div class="website_share">
                        <div class="zalo-share-button" data-href="<?= $func->getCurrentPageURL() ?>"
                             data-oaid="<?= ($optsetting['oaidzalo'] != '') ? $optsetting['oaidzalo'] : '579745863508352884' ?>"
                             data-layout="1" data-color="blue" data-customize="true">
                            <img width="20" height="20" src="assets/images/zalo1.png" alt="Chia sẻ Zalo">
                            <span style="color: #fff; font-size: 11px; font-weight: 500; letter-spacing: 0.5px">Share</span>
                        </div>
                    </div>
                    <div class="sharethis-inline-share-buttons"></div>
                </div>

                <ul class="attr-pro-detail">
                    <?php if (!empty($row_detail['masp'])) { ?>
                        <li>
                            <label class="attr-label-pro-detail">Mã dịch vụ:</label>
                            <div class="attr-content-pro-detail"><?= htmlspecialchars($row_detail['masp'], ENT_QUOTES, 'UTF-8', false) ?></div>
                        </li>
                    <?php } ?>
                    <?php if (!empty($pro_list['ten' . $lang])) { ?>
                        <li>
                            <label class="attr-label-pro-detail">Danh mục:</label>
                            <div class="attr-content-pro-detail">
                                <a class="attr-cat-link" href="<?= $pro_list[$sluglang] ?>"><?= htmlspecialchars($pro_list['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></a>
                            </div>
                        </li>
                    <?php } ?>
                    <li>
                        <label class="attr-label-pro-detail">Chi phí:</label>
                        <div class="attr-content-pro-detail">
                            <span class="price-new-pro-detail"><?= $priceLabel ?></span>
                        </div>
                    </li>
                    <li>
                        <label class="attr-label-pro-detail"><?= luotxem ?>:</label>
                        <div class="attr-content-pro-detail"><?= number_format((int)$row_detail['luotxem']) ?> lượt xem</div>
                    </li>
                </ul>

                <?php if ($detailDesc !== '') { ?>
                    <div class="desc-pro-detail"><?= $detailDesc ?></div>
                <?php } ?>

                <div class="pro-action-buttons">
                    <a class="pro-btn pro-btn-zalo" href="https://zalo.me/<?= $zaloNumber ?>" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-comments"></i> Chat Zalo tư vấn
                    </a>
                    <a class="pro-btn pro-btn-hotline" href="tel:<?= $hotlineTel ?>">
                        <i class="fas fa-phone-alt"></i> Gọi <?= htmlspecialchars($hotlineNumber, ENT_QUOTES, 'UTF-8', false) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="tabs-pro-detail">
            <ul class="ul-tabs-pro-detail w-clear" role="tablist">
                <li class="active transition" role="tab" tabindex="0" aria-selected="true" data-tabs="info-pro-detail">Thông tin chi tiết</li>
                <li class="transition" role="tab" tabindex="0" aria-selected="false" data-tabs="commentfb-pro-detail"><?= binhluan ?></li>
                <?php if (isset($config['product'][$type]['danhgia']) && $config['product'][$type]['danhgia'] == true) { ?>
                    <li class="transition" role="tab" tabindex="0" aria-selected="false" data-tabs="rating-pro-detail">Đánh giá</li>
                <?php } ?>
            </ul>

            <div class="content-tabs-pro-detail info-pro-detail active" id="toc-content">
                <?= ($detailBody !== '') ? $detailBody : '<p>Nội dung chi tiết đang được SOTA Gia Lai cập nhật. Vui lòng liên hệ hotline để nhận báo giá và tư vấn trực tiếp.</p>' ?>
            </div>

            <div class="content-tabs-pro-detail commentfb-pro-detail">
                <div class="fb-comments" data-href="<?= $func->getCurrentPageURL() ?>" data-numposts="3" data-colorscheme="light" data-width="100%"></div>
            </div>

            <?php if (isset($config['product'][$type]['danhgia']) && $config['product'][$type]['danhgia'] == true) { ?>
                <div class="content-tabs-pro-detail rating-pro-detail">
                    <div class="result_danhgia">
                        <?php if (!empty($getRating)) { foreach ($getRating as $value) { ?>
                            <div class="rating-row">
                                <strong>Người dùng sản phẩm</strong>
                                <span>
                                    <?php for ($i = 0; $i < (int)$value['rating']; $i++) { ?><i class="fas fa-star"></i><?php } ?>
                                </span>
                            </div>
                        <?php } } else { ?>
                            <p>Chưa có đánh giá nào cho sản phẩm này.</p>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<h2 class="title">Sản phẩm cùng loại</h2>
<div class="content-main w-clear">
    <?php if (isset($product) && count($product) > 0) { ?>
        <div class="loadkhung_product1 mainkhung_product">
            <?php foreach ($product as $k => $v) {
                $relTitle = htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false);
                $relDesc = !empty($v['mota' . $lang]) ? trim(strip_tags(htmlspecialchars_decode($v['mota' . $lang]))) : '';
                $relPrice = (!empty($v['gia']) && (float)$v['gia'] > 0) ? $func->format_money($v['gia']) : 'Liên hệ báo giá';
                $relHasPhoto = (!empty($v['photo']) && is_file(UPLOAD_PRODUCT_L . $v['photo']));
            ?>
                <article class="boxproduct_item">
                    <a class="boxproduct_img" href="<?= $v['tenkhongdauvi'] ?>" title="<?= $relTitle ?>">
                        <?php if ($relHasPhoto) { ?>
                            <img onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';"
                                 src="<?= THUMBS ?>/480x300x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>"
                                 alt="<?= $relTitle ?>" />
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
                        <h3 class="boxproduct_name">
                            <a href="<?= $v['tenkhongdauvi'] ?>" title="<?= $relTitle ?>"><?= $v['ten' . $lang] ?></a>
                        </h3>
                        <?php if ($relDesc !== '') { ?>
                            <p class="boxproduct_desc"><?= htmlspecialchars($relDesc, ENT_QUOTES, 'UTF-8', false) ?></p>
                        <?php } ?>
                        <div class="boxproduct_foot">
                            <div class="boxproduct_price">
                                <span class="price-label">Chi phí</span>
                                <span class="price-value"><?= $relPrice ?></span>
                            </div>
                            <a class="boxproduct_cta" href="<?= $v['tenkhongdauvi'] ?>">Chi tiết &rarr;</a>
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
