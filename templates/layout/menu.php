<?php
    $anchorPrefix = ($source == 'index') ? '' : $config_base;
    $logoSrc = !empty($logo['photo']) ? UPLOAD_PHOTO_L . $logo['photo'] : 'assets/images/sota/sota-logo.png';
    $siteName = $setting['ten' . $lang] ?? 'Sota Group';
    $hotlineMain = !empty($optsetting['hotline']) ? $optsetting['hotline'] : '0939.857.111';
    $hotlineKt = !empty($optsetting['hotline_kythuat']) ? $optsetting['hotline_kythuat'] : '028.6279.8839';
    $hotlineKetoan = !empty($optsetting['hotline_ketoan']) ? $optsetting['hotline_ketoan'] : '0962.630.824';
    $tuvanBtnText = !empty($optsetting['tuvan_btn_text']) ? $optsetting['tuvan_btn_text'] : 'Tư vấn ngay';
?>

<!-- Topbar thông tin liên hệ & điều hướng nhanh -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineKt) ?>">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
                </svg>
                Kỹ thuật: <?= htmlspecialchars($hotlineKt, ENT_QUOTES, 'UTF-8', false) ?>
            </a>
            <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineKetoan) ?>">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
                </svg>
                Kế toán: <?= htmlspecialchars($hotlineKetoan, ENT_QUOTES, 'UTF-8', false) ?>
            </a>
        </div>
        <nav class="topbar-right" aria-label="Liên kết nhanh">
            <a href="gioi-thieu">Về Sota</a>
            <span>|</span>
            <a href="san-pham">Sản Phẩm</a>
            <span>|</span>
            <a href="dich-vu">Dịch Vụ</a>
            <span>|</span>
            <a href="tin-tuc">Kiến Thức</a>
            <span>|</span>
            <a href="tuyen-dung">Tuyển Dụng</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#partners">Hoạt Động</a>
            <span>|</span>
            <a href="lien-he">Liên Hệ</a>
        </nav>
    </div>
</div>

<!-- Navbar 1 hàng -->
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= ($source == 'index') ? '#hero' : $config_base ?>" class="brand" aria-label="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8', false) ?>">
            <img src="<?= $logoSrc ?>" onerror="this.src='assets/images/sota/sota-logo.png';" alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8', false) ?>" class="brand-logo" />
        </a>

        <nav class="main-nav" id="main-nav" aria-label="Menu chính">
            <div class="mobile-drawer-head">
                <img src="<?= $logoSrc ?>" alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8', false) ?>" class="drawer-logo" />
                <button type="button" class="drawer-back-btn" id="drawer-back" aria-label="Quay lại menu chính">
                    <span aria-hidden="true">&#8249;</span>
                    <span id="drawer-back-label"></span>
                </button>
                <button type="button" class="drawer-close-btn" id="drawer-close" aria-label="Đóng menu">&times;</button>
            </div>
            <ul class="nav-list">
                <li class="nav-item has-dropdown">
                    <a href="dich-vu" class="nav-link" aria-haspopup="true" aria-expanded="false">BRANDING</a>
                    <ul class="nav-dropdown" aria-label="Menu con Branding">
                        <?php if (!empty($brandingMenuItems)) {
                            foreach ($brandingMenuItems as $bm) { ?>
                            <li><a href="<?= htmlspecialchars($bm['tenkhongdauvi'], ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($bm['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></a></li>
                        <?php } } else { ?>
                            <li><a href="phat-trien-web">Phát Triển Web</a></li>
                            <li><a href="cai-tao-website-cu">Cải tạo Website cũ</a></li>
                            <li><a href="dich-vu-thiet-ke-profile-cong-ty">Thiết kế hồ sơ năng lực</a></li>
                            <li><a href="phat-trien-app">Phát triển App</a></li>
                            <li><a href="dich-vu-quang-cao">Quảng Cáo</a></li>
                            <li><a href="build-social">Build Social</a></li>
                            <li><a href="tu-van-quang-cao-thuong-hieu">Quảng cáo thương hiệu</a></li>
                            <li><a href="an-pham-marketing">Ấn phẩm Marketing</a></li>
                            <li><a href="digital-marketing">Digital Marketing</a></li>
                        <?php } ?>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="san-pham" class="nav-link" aria-haspopup="true" aria-expanded="false">GIẢI PHÁP +</a>
                    <ul class="nav-dropdown nav-dropdown--caps" aria-label="Menu con Giải pháp">
                        <?php if (!empty($splistmenu)) {
                            foreach ($splistmenu as $spCat) { ?>
                            <li><a href="<?= htmlspecialchars($spCat['tenkhongdauvi'], ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($spCat['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></a></li>
                        <?php } } else { ?>
                            <li><a href="thiet-ke-web-tron-goi-sota-group">THIẾT KẾ WEBSITE</a></li>
                            <li><a href="thiet-ke-profile-cong-ty">THIẾT KẾ HỒ SƠ NĂNG LỰC</a></li>
                            <li><a href="thiet-ke-phan-mem">THIẾT KẾ PHẦN MỀM</a></li>
                            <li><a href="dich-vu-thiet-ke-app-di-dong-tron-goi">PHÁT TRIỂN APP MOBILE</a></li>
                        <?php } ?>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#domain-pricing" class="nav-link" aria-haspopup="true" aria-expanded="false">TÊN MIỀN</a>
                    <ul class="nav-dropdown" aria-label="Menu con Tên miền">
                        <li><a href="dich-vu-dang-ky-ten-mien-edu-vn">Đăng ký tên miền .edu.vn</a></li>
                        <li><a href="gia-han-ten-mien">Gia hạn tên miền</a></li>
                        <li><a href="dat-ten-mien-chuan-seo">Đặt tên miền chuẩn SEO</a></li>
                        <li><a href="vong-doi-cua-ten-mien-quoc-te-moi-nhat-2024">Vòng đời của tên miền Quốc tế</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#pricing" class="nav-link" aria-haspopup="true" aria-expanded="false">HOSTING</a>
                    <ul class="nav-dropdown nav-dropdown--compact" aria-label="Menu con Hosting">
                        <li><a href="mua-hosting-gia-re-tang-website-mien-phi">Hosting Pro</a></li>
                        <li><a href="email-server">Email Server</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown has-mega">
                    <a href="digital-marketing" class="nav-link" aria-haspopup="true" aria-expanded="false">MARCOM</a>
                    <div class="nav-dropdown nav-dropdown--mega" role="region" aria-label="Menu con Marcom">
                        <a href="digital-marketing" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">TOTAL MARKETING</span>
                        </a>
                        <a href="dich-vu-viet-bai-chuan-seo-gia-re-sota-group" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">DỊCH VỤ SEO</span>
                        </a>
                        <a href="quang-cao-google" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">QUẢNG CÁO GOOGLE</span>
                        </a>
                        <a href="kien-thuc-google-maps" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">DỊCH VỤ GOOGLE MAPS</span>
                        </a>
                    </div>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="quan-tri" class="nav-link" aria-haspopup="true" aria-expanded="false">QUẢN TRỊ</a>
                    <ul class="nav-dropdown nav-dropdown--compact" aria-label="Menu con Quản trị">
                        <?php if (!empty($quantriMenuItems)) {
                            foreach ($quantriMenuItems as $qm) { ?>
                            <li><a href="<?= htmlspecialchars($qm['tenkhongdauvi'], ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($qm['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></a></li>
                        <?php } } else { ?>
                            <li><a href="quan-tri">Quản trị website</a></li>
                            <li><a href="seo-fanpage-facebook-len-google">Quản trị fanpage</a></li>
                            <li><a href="quan-tri-zalo-oa">Quản trị Zalo OA</a></li>
                        <?php } ?>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="tin-tuc" class="nav-link" aria-haspopup="true" aria-expanded="false">TÀI NGUYÊN</a>
                    <ul class="nav-dropdown" aria-label="Menu con Tài nguyên">
                        <li><a href="tuyen-dung">Tin tuyển dụng</a></li>
                        <li><a href="tin-tuc">Blog & Kiến thức</a></li>
                        <li><a href="goi-dich-vu-xay-dung-thuong-hieu-doanh-nghiep">Nhận diện thương hiệu</a></li>
                        <li><a href="gioi-thieu">Về SOTA Group</a></li>
                        <li><a href="khach-che-gia-cao-thi-phai-lam-sao-15-cach-xu-ly-khi-khach-che-gia-cao">Cẩm nang Sales</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="san-pham" class="nav-link" aria-haspopup="true" aria-expanded="false">BẢNG GIÁ</a>
                    <ul class="nav-dropdown nav-dropdown--right" aria-label="Menu con Bảng giá">
                        <li><a href="thiet-ke-web-tron-goi-sota-group">Bảng giá dịch vụ Website</a></li>
                        <li><a href="dich-vu-thiet-ke-app-di-dong-tron-goi">Bảng giá dịch vụ App</a></li>
                        <li><a href="email-server">Bảng giá dịch vụ Mail Server</a></li>
                        <li><a href="dich-vu-tao-zalo-oa">Bảng giá dịch vụ Zalo OA</a></li>
                        <li><a href="kien-thuc-google-maps">Bảng giá dịch vụ Google Maps</a></li>
                        <li><a href="dich-vu-quang-cao-cua-facebook">Bảng giá dịch vụ Facebook</a></li>
                        <li><a href="thiet-ke-phan-mem">Bảng giá phần mềm</a></li>
                        <li><a href="bang-gia-in-hosonangluc">Bảng Giá Dịch Vụ In Profile</a></li>
                        <li><a href="dich-vu-quang-cao-tiktok">Bảng Giá Dịch Vụ Tik Tok</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div class="nav-backdrop" id="nav-backdrop" aria-hidden="true"></div>

        <div class="header-actions">
            <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineMain) ?>" class="header-hotline" title="Hotline tư vấn Gia Lai">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
                <span><?= htmlspecialchars($hotlineMain, ENT_QUOTES, 'UTF-8', false) ?></span>
            </a>
            <a href="<?= $anchorPrefix ?>#contact" class="header-cta"><?= htmlspecialchars($tuvanBtnText, ENT_QUOTES, 'UTF-8', false) ?></a>
            <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Mở menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
