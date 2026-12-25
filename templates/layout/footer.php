<?php
    $anchorPrefix = ($source == 'index') ? '' : $config_base;
    $logoSrc = !empty($logo['photo']) ? UPLOAD_PHOTO_L . $logo['photo'] : 'assets/images/sota/sota-logo.png';
    $siteName = $setting['ten' . $lang] ?? 'THIẾT KẾ WEBSITE GIA LAI — SOTA GROUP';
    $hotlineMain = !empty($optsetting['hotline']) ? $optsetting['hotline'] : '0939.857.111';
    $hotlineKt = !empty($optsetting['hotline_kythuat']) ? $optsetting['hotline_kythuat'] : '028.6279.8839';
    $hotlineKetoan = !empty($optsetting['hotline_ketoan']) ? $optsetting['hotline_ketoan'] : '0962.630.824';
    $hotlineCskh = !empty($optsetting['hotline_cskh']) ? $optsetting['hotline_cskh'] : '0985.528.427';
    $hotlineTd = !empty($optsetting['hotline_tuyendung']) ? $optsetting['hotline_tuyendung'] : '0961.72.73.70';
    $email = !empty($optsetting['email']) ? $optsetting['email'] : 'info@sotagroup.vn';
    $website = !empty($optsetting['website']) ? $optsetting['website'] : 'sotagroup.vn';
    $websiteUrl = (strpos($website, 'http') === 0) ? $website : 'https://' . $website . '/';
    $mst = !empty($optsetting['mst']) ? $optsetting['mst'] : '0317108429';
    $truso = !empty($optsetting['truso']) ? $optsetting['truso'] : 'Tòa nhà T&M Building, 160 Đường số 20, P. An Nhơn';
    $diachi = !empty($optsetting['diachi']) ? $optsetting['diachi'] : '02 Trần Bình Trọng, P. Quy Nhơn, Tỉnh Gia Lai';
    $worktime = !empty($optsetting['worktime']) ? $optsetting['worktime'] : 'T2–T6 (08h–17h30) • T7 (08h–12h) • Kỹ thuật 24/7';
    $copyright = !empty($optsetting['copyright']) ? $optsetting['copyright'] : '© 2015 – 2026 SOTA Co.,LTD — Chi nhánh Gia Lai.';
?>

<!-- Footer (Opnest style: Chữ SOTA mọc lên từ sau đồi sóng Gold) -->
<footer class="site-footer footer-theme-gold" id="site-footer">
    <div class="footer-bg-waves" aria-hidden="true">
        <svg viewBox="0 0 1440 340" preserveAspectRatio="xMidYMax slice">
            <path class="footer-wave footer-wave--1" fill="#f7ebd0"
                d="M0,232 C100,214 190,246 290,224 C390,204 480,244 580,224 C680,206 770,242 870,224 C970,208 1070,244 1170,222 C1270,204 1360,238 1440,222 L1440,340 L0,340 Z" />
            <text x="50%" y="268" text-anchor="middle" class="footer-svg-word">SOTA</text>
            <path class="footer-wave footer-wave--2" fill="#deb96a"
                d="M0,264 C95,246 180,278 280,258 C380,238 475,276 580,254 C685,234 785,276 890,256 C995,236 1095,274 1200,254 C1305,234 1375,268 1440,252 L1440,340 L0,340 Z" />
            <path class="footer-wave footer-wave--3" fill="#b8903e"
                d="M0,292 C90,278 165,304 260,286 C355,268 440,302 540,284 C640,268 725,302 825,284 C925,268 1015,300 1115,282 C1215,266 1325,298 1440,280 L1440,340 L0,340 Z" />
            <path class="footer-wave footer-wave--4" fill="#1b1710"
                d="M0,320 C115,308 215,328 330,314 C445,302 555,328 670,312 C785,300 895,326 1015,312 C1135,300 1285,326 1440,310 L1440,340 L0,340 Z" />
        </svg>
    </div>

    <div class="container footer-content-layer">
        <div class="footer-top-bar">
            <div class="footer-top-brand">
                <a href="<?= ($source == 'index') ? '#hero' : $config_base ?>" class="footer-logo-wrap" aria-label="Trang chủ Sota Group">
                    <img src="<?= $logoSrc ?>" onerror="this.src='assets/images/sota/sota-logo.png';" alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8', false) ?>" class="footer-logo" loading="lazy" />
                </a>
                <div>
                    <strong><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8', false) ?></strong>
                </div>
            </div>
        </div>

        <div class="footer-grid">
            <div>
                <div class="footer-col-title">Tổng đài hỗ trợ</div>
                <ul class="footer-hotlines">
                    <li>
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineMain) ?>"><span>Hotline</span><strong><?= htmlspecialchars($hotlineMain, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                    <li>
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineKt) ?>"><span>Hotline kỹ thuật</span><strong><?= htmlspecialchars($hotlineKt, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                    <li>
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineKetoan) ?>"><span>Hotline kế toán</span><strong><?= htmlspecialchars($hotlineKetoan, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                    <li>
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineCskh) ?>"><span>Hotline CSKH</span><strong><?= htmlspecialchars($hotlineCskh, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                    <li>
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineTd) ?>"><span>Hotline tuyển dụng</span><strong><?= htmlspecialchars($hotlineTd, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                    <li>
                        <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8', false) ?>"><span>Email</span><strong><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                    <li>
                        <a href="<?= htmlspecialchars($websiteUrl, ENT_QUOTES, 'UTF-8', false) ?>" target="_blank" rel="noopener noreferrer"><span>Website</span><strong><?= htmlspecialchars($website, ENT_QUOTES, 'UTF-8', false) ?></strong></a>
                    </li>
                </ul>
            </div>

            <?php foreach ($footerCols as $fCol) { ?>
            <div>
                <div class="footer-col-title"><?= htmlspecialchars($fCol['title'], ENT_QUOTES, 'UTF-8', false) ?></div>
                <ul>
                    <?php if (!empty($fCol['items']) && is_array($fCol['items'])) { foreach ($fCol['items'] as $fItem) {
                        $fLabel = trim((string)($fItem['label'] ?? ''));
                        $fRawUrl = trim((string)($fItem['url'] ?? ''));
                        if ($fLabel === '' || $fRawUrl === '') continue;
                        $fIsExt = (stripos($fRawUrl, 'http://') === 0 || stripos($fRawUrl, 'https://') === 0);
                        $fIsSpec = ($fIsExt || stripos($fRawUrl, 'mailto:') === 0 || stripos($fRawUrl, 'tel:') === 0);
                        if ($fRawUrl[0] === '#') {
                            $fHref = $anchorPrefix . $fRawUrl;
                        } elseif ($fIsSpec) {
                            $fHref = $fRawUrl;
                        } else {
                            $fHref = ltrim($fRawUrl, '/');
                        }
                    ?>
                    <li><a href="<?= htmlspecialchars($fHref, ENT_QUOTES, 'UTF-8', false) ?>"<?= $fIsExt ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= htmlspecialchars($fLabel, ENT_QUOTES, 'UTF-8', false) ?></a></li>
                    <?php } } ?>
                </ul>
            </div>
            <?php } ?>

            <div>
                <div class="footer-col-title">Hệ thống văn phòng</div>
                <ul>
                    <li><strong>MST / GPKD:</strong> <?= htmlspecialchars($mst, ENT_QUOTES, 'UTF-8', false) ?></li>
                    <li><strong>Trụ sở TP.HCM:</strong> <?= htmlspecialchars($truso, ENT_QUOTES, 'UTF-8', false) ?></li>
                    <li><strong>VP Chi nhánh:</strong> <?= htmlspecialchars($diachi, ENT_QUOTES, 'UTF-8', false) ?></li>
                    <li><strong>Giờ làm việc:</strong> <?= htmlspecialchars($worktime, ENT_QUOTES, 'UTF-8', false) ?></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span><?= htmlspecialchars($copyright, ENT_QUOTES, 'UTF-8', false) ?> Design by
                <a href="https://sotagroup.vn/thiet-ke-website" target="_blank" rel="noopener noreferrer" class="footer-credit-link">Thiết kế Web SOTA</a>
            </span>

            <div class="footer-connect">
                <span class="footer-connect-label">Kết nối với chúng tôi</span>
                <div class="footer-social-list" aria-label="Kênh mạng xã hội SOTA Group">
                    <?php if (!empty($social1)) { foreach ($social1 as $v) {
                        $isExternal = (strpos($v['link'], 'http') === 0);
                    ?>
                    <a href="<?= htmlspecialchars($v['link'], ENT_QUOTES, 'UTF-8', false) ?>"
                        <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                        class="footer-social-btn"
                        title="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>"
                        aria-label="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                        <img src="<?= UPLOAD_PHOTO_L . $v['photo'] ?>" onerror="this.src='assets/images/sota/sota-logo.png';" alt="<?= htmlspecialchars($v['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>" loading="lazy" />
                    </a>
                    <?php } } ?>
                </div>
            </div>
        </div>
    </div>
</footer>
