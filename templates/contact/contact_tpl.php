<?php
    $ctHotline = !empty($optsetting['hotline']) ? $optsetting['hotline'] : '0939.857.111';
    $ctEmail = !empty($optsetting['email']) ? $optsetting['email'] : 'info@sotagroup.vn';
    $ctAddress = !empty($optsetting['diachi']) ? $optsetting['diachi'] : '02 Trần Bình Trọng, P. Quy Nhơn, Tỉnh Gia Lai';
    $ctWorktime = !empty($optsetting['worktime']) ? $optsetting['worktime'] : 'Thứ 2 – Thứ 7 (08:00 – 17:30)';

    $ctBadgeRaw = (!empty($lienhe['options'])) ? trim(strip_tags(htmlspecialchars_decode($lienhe['options'], ENT_QUOTES))) : '';
    $ctBadge = ($ctBadgeRaw !== '') ? $ctBadgeRaw : 'Hỗ trợ nhanh chóng 24/7';
    $ctTitleRaw = (!empty($lienhe['ten' . $lang])) ? trim(strip_tags(htmlspecialchars_decode($lienhe['ten' . $lang], ENT_QUOTES))) : '';
    $ctTitle = ($ctTitleRaw !== '') ? $ctTitleRaw : 'Kết nối với SOTA Gia Lai';
    $ctLeadRaw = (!empty($lienhe['mota' . $lang])) ? trim(strip_tags(htmlspecialchars_decode($lienhe['mota' . $lang], ENT_QUOTES))) : '';
    $ctLead = ($ctLeadRaw !== '') ? $ctLeadRaw : 'Để lại thông tin hoặc ghé trực tiếp văn phòng — đội ngũ tư vấn & kỹ thuật của SOTA sẽ hỗ trợ bạn nhanh nhất.';
?>
<h1 class="title"><?= (@$title_cat != '') ? $title_cat : @$title_crumb ?></h1>

<div class="content-main w-clear">
    <div class="wrap-contact">
        <div class="article-contact">
            <span class="contact-badge"><?= htmlspecialchars($ctBadge, ENT_QUOTES, 'UTF-8') ?></span>
            <h2 class="contact-panel-title"><?= htmlspecialchars($ctTitle, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="contact-panel-lead"><?= nl2br(htmlspecialchars($ctLead, ENT_QUOTES, 'UTF-8')) ?></p>

            <?php
                $lienheHtml = !empty($lienhe['noidung' . $lang]) ? htmlspecialchars_decode($lienhe['noidung' . $lang]) : '';
                $lienhePlain = trim(str_replace(array("\xc2\xa0", '&nbsp;'), ' ', strip_tags($lienheHtml)));
                if ($lienhePlain !== '') {
            ?>
                <div class="contact-cms-content">
                    <?= $lienheHtml ?>
                </div>
            <?php } ?>

            <div class="contact-info-list">
                <div class="contact-info-item">
                    <span class="contact-info-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </span>
                    <div class="contact-info-text">
                        <strong>Hotline tư vấn</strong>
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $ctHotline) ?>"><?= htmlspecialchars($ctHotline, ENT_QUOTES, 'UTF-8', false) ?></a>
                    </div>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <div class="contact-info-text">
                        <strong>Email liên hệ</strong>
                        <a href="mailto:<?= htmlspecialchars($ctEmail, ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($ctEmail, ENT_QUOTES, 'UTF-8', false) ?></a>
                    </div>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    <div class="contact-info-text">
                        <strong>Văn phòng Gia Lai</strong>
                        <span><?= htmlspecialchars($ctAddress, ENT_QUOTES, 'UTF-8', false) ?></span>
                    </div>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </span>
                    <div class="contact-info-text">
                        <strong>Thời gian làm việc</strong>
                        <span><?= htmlspecialchars($ctWorktime, ENT_QUOTES, 'UTF-8', false) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <form class="form-contact validation-contact" method="post" action="" enctype="multipart/form-data" autocomplete="on">
            <div class="contact-form-grid">
                <div class="contact-field">
                    <label for="ten"><?= hoten ?> <span class="req">*</span></label>
                    <input type="text" class="form-control" id="ten" name="ten" autocomplete="name" placeholder="Nhập họ và tên..." pattern=".*\S.*" title="Vui lòng nhập họ tên hợp lệ (không chỉ khoảng trắng)" required />
                </div>
                <div class="contact-field">
                    <label for="dienthoai"><?= sodienthoai ?> <span class="req">*</span></label>
                    <input type="tel" class="form-control" id="dienthoai" name="dienthoai" autocomplete="tel" placeholder="09xx xxx xxx" pattern="[0-9+][0-9\s.\-]{7,17}[0-9]" title="Nhập số điện thoại hợp lệ (9–15 chữ số)" required />
                </div>
                <div class="contact-field">
                    <label for="diachi"><?= diachi ?> <span class="req">*</span></label>
                    <input type="text" class="form-control" id="diachi" name="diachi" autocomplete="street-address" placeholder="Địa chỉ / Công ty" pattern=".*\S.*" title="Vui lòng nhập địa chỉ hợp lệ (không chỉ khoảng trắng)" required />
                </div>
                <div class="contact-field">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="email" placeholder="email@congty.vn" required />
                </div>
            </div>

            <div class="contact-field">
                <label for="tieude"><?= chude ?> <span class="req">*</span></label>
                <input type="text" class="form-control" id="tieude" name="tieude" placeholder="Bạn cần tư vấn về dịch vụ nào?" pattern=".*\S.*" title="Vui lòng nhập tiêu đề hợp lệ (không chỉ khoảng trắng)" required />
            </div>

            <div class="contact-field">
                <label for="noidung"><?= noidung ?> <span class="req">*</span></label>
                <textarea class="form-control" id="noidung" name="noidung" rows="4" placeholder="Mô tả chi tiết nhu cầu của bạn..." required></textarea>
            </div>

            <div class="contact-field">
                <label><?= dinhkemtaptin ?> (tùy chọn)</label>
                <label class="career-dropzone" for="contact-file-input">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span id="contact-file-label">Nhấn để đính kèm tài liệu (PDF, Word, Ảnh)</span>
                </label>
                <input type="file" class="career-file-hidden" name="file" id="contact-file-input" onchange="var lbl=document.getElementById('contact-file-label');if(lbl&&this.files&&this.files[0])lbl.textContent='Đã chọn: '+this.files[0].name;">
            </div>

            <?php if (!empty($config['googleAPI']['recaptcha']['active'])) { ?>
                <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($config['googleAPI']['recaptcha']['sitekey'], ENT_QUOTES, 'UTF-8') ?>"></div>
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            <?php } ?>

            <div class="contact-form-actions">
                <button type="submit" class="contact-submit-btn" name="submit-contact" value="1"><?= gui ?> liên hệ</button>
                <button type="reset" class="contact-reset-btn" onclick="var lbl=document.getElementById('contact-file-label');if(lbl)lbl.textContent='Nhấn để đính kèm tài liệu (PDF, Word, Ảnh)';"><?= nhaplai ?></button>
            </div>
        </form>
    </div>

    <?php if (!empty($optsetting['toado_iframe'])) { ?>
        <div class="bottom-contact"><?= htmlspecialchars_decode($optsetting['toado_iframe']) ?></div>
    <?php } ?>
</div>