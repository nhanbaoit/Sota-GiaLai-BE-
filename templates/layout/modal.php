<div class="contact-modal" id="contact-modal" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title" hidden>
    <div class="contact-modal-backdrop" id="contact-modal-backdrop"></div>
    <div class="contact-modal-dialog">
        <button type="button" class="contact-modal-close" id="close-contact-modal" aria-label="Đóng hộp thoại">&times;</button>
        <h3 id="contact-modal-title">Nhận tư vấn &amp; Báo giá miễn phí</h3>
        <p class="modal-sub">Chuyên viên SOTA Chi nhánh Gia Lai sẽ liên hệ lại trong 15 phút.</p>
        <form class="contact-form" id="contact-form" method="post" action="ajax/ajax_tuvan.php">
            <input type="hidden" id="c-domain" name="domain" value="" />
            <label for="c-name">Họ và tên</label>
            <input type="text" id="c-name" name="name" placeholder="Nguyễn Văn A" pattern=".*\S.*" title="Vui lòng nhập họ tên hợp lệ (không chỉ khoảng trắng)" required />

            <label for="c-phone">Số điện thoại / Zalo</label>
            <input type="tel" id="c-phone" name="phone" placeholder="0939 857 111" pattern="[0-9+][0-9\s.\-]{7,17}[0-9]" title="Nhập số điện thoại hợp lệ (9–15 chữ số, không bắt đầu bằng dấu trừ)" required />

            <label for="c-service">Dịch vụ quan tâm</label>
            <select id="c-service" name="service">
                <option value="Thiết kế Website chuẩn SEO">Thiết kế Website chuẩn SEO</option>
                <option value="Đăng ký Tên miền chính chủ">Đăng ký Tên miền chính chủ</option>
                <option value="Hosting NVMe tốc độ cao">Hosting NVMe tốc độ cao</option>
                <option value="Branding & Quảng cáo Google">Branding &amp; Quảng cáo Google</option>
            </select>

            <button type="submit" class="btn btn-gold btn-full">Gửi yêu cầu tư vấn</button>
            <p class="form-status" id="form-status" aria-live="polite"></p>
        </form>
    </div>
</div>

<?php if (!empty($partners_has_overflow)) { ?>
<div class="contact-modal partners-modal" id="partners-modal" role="dialog" aria-modal="true" aria-labelledby="partners-modal-title" hidden>
    <div class="contact-modal-backdrop" id="partners-modal-backdrop"></div>
    <div class="contact-modal-dialog partners-modal-dialog">
        <button type="button" class="contact-modal-close" id="close-partners-modal" aria-label="Đóng danh sách đối tác">&times;</button>
        <h3 id="partners-modal-title">Hệ sinh thái Đối tác SOTA</h3>
        <p class="modal-sub">Tổng hợp <?= (int)$partners_total ?> đơn vị đồng hành (<?= count($doitac_truong) ?> Trường học &amp; <?= count($doitac_dn) ?> Doanh nghiệp).</p>
        <div class="partners-modal-controls">
            <div class="partners-filter-tabs" role="tablist" aria-label="Lọc nhóm đối tác">
                <button type="button" class="partners-filter-tab is-active" data-partner-filter="all" role="tab" aria-selected="true">Tất cả (<?= (int)$partners_total ?>)</button>
                <button type="button" class="partners-filter-tab" data-partner-filter="school" role="tab" aria-selected="false">Trường học (<?= count($doitac_truong) ?>)</button>
                <button type="button" class="partners-filter-tab" data-partner-filter="business" role="tab" aria-selected="false">Doanh nghiệp (<?= count($doitac_dn) ?>)</button>
            </div>
            <input type="search" class="partners-modal-search" id="partners-modal-search" placeholder="Tìm nhanh tên trường, doanh nghiệp..." aria-label="Tìm đối tác" autocomplete="off" />
        </div>
        <div class="partners-modal-body">
            <div class="partners-modal-grid" id="partners-modal-grid">
                <?php
                $partnerModalGroups = array(
                    array('key' => 'school', 'tag' => 'Trường học', 'items' => $doitac_truong),
                    array('key' => 'business', 'tag' => 'Doanh nghiệp', 'items' => $doitac_dn),
                );
                foreach ($partnerModalGroups as $grp) {
                    foreach ($grp['items'] as $dt) {
                        $pName = trim((string)($dt['ten' . $lang] ?? ''));
                        $pEsc = htmlspecialchars($pName, ENT_QUOTES, 'UTF-8', false);
                        $pLower = function_exists('mb_strtolower') ? mb_strtolower($pName, 'UTF-8') : strtolower($pName);
                ?>
                <div class="partner-grid-card" data-partner-group="<?= $grp['key'] ?>" data-partner-name="<?= htmlspecialchars($pLower, ENT_QUOTES, 'UTF-8', false) ?>">
                    <div class="partner-grid-thumb">
                        <img src="<?= UPLOAD_PHOTO_L . $dt['photo'] ?>" onerror="this.src='assets/images/noimage.png';" alt="<?= $pEsc ?>" loading="lazy" />
                    </div>
                    <div class="partner-grid-name"><?= $pEsc !== '' ? $pEsc : $grp['tag'] ?></div>
                    <span class="partner-grid-tag partner-grid-tag--<?= $grp['key'] ?>"><?= $grp['tag'] ?></span>
                </div>
                <?php } } ?>
            </div>
            <p class="partners-modal-empty" id="partners-modal-empty" hidden>Không tìm thấy đối tác phù hợp.</p>
        </div>
    </div>
</div>
<?php } ?>

<button type="button" class="back-to-top" id="back-to-top" aria-label="Lên đầu trang" title="Lên đầu trang">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15" />
    </svg>
</button>
