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
            <a href="<?= $anchorPrefix ?>#why-sota">Về Sota</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#domain-pricing">Tiện Ích</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#projects">Case Study</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#process">Kiến Thức</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#partners">Tuyển Dụng</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#partners">Hoạt Động</a>
            <span>|</span>
            <a href="<?= $anchorPrefix ?>#contact">Liên Hệ</a>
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
                    <a href="<?= $anchorPrefix ?>#services-showcase" class="nav-link" aria-haspopup="true" aria-expanded="false">BRANDING</a>
                    <ul class="nav-dropdown" aria-label="Menu con Branding">
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Phát Triển Web</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Cải tạo Website cũ</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Thiết kế hồ sơ năng lực</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Phát triển App</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Quảng Cáo</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Build Social</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Quảng cáo thương hiệu</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Ấn phẩm Marketing</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Digital Marketing</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#projects" class="nav-link" aria-haspopup="true" aria-expanded="false">GIẢI PHÁP +</a>
                    <ul class="nav-dropdown nav-dropdown--caps" aria-label="Menu con Giải pháp">
                        <li><a href="<?= $anchorPrefix ?>#projects">THIẾT KẾ WEBSITE</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">THIẾT KẾ HỒ SƠ NĂNG LỰC</a></li>
                        <li><a href="<?= $anchorPrefix ?>#projects">THIẾT KẾ PHẦN MỀM</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">TIẾP THỊ SỐ AI</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#domain-pricing" class="nav-link" aria-haspopup="true" aria-expanded="false">TÊN MIỀN</a>
                    <ul class="nav-dropdown" aria-label="Menu con Tên miền">
                        <li><a href="<?= $anchorPrefix ?>#domain-pricing">Đăng ký tên miền .edu.vn</a></li>
                        <li><a href="<?= $anchorPrefix ?>#domain-pricing">Gia hạn tên miền</a></li>
                        <li><a href="<?= $anchorPrefix ?>#domain-search">Đặt tên miền chuẩn SEO</a></li>
                        <li><a href="<?= $anchorPrefix ?>#domain-pricing">Vòng đời của tên miền Quốc tế</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#pricing" class="nav-link" aria-haspopup="true" aria-expanded="false">HOSTING</a>
                    <ul class="nav-dropdown nav-dropdown--compact" aria-label="Menu con Hosting">
                        <li><a href="<?= $anchorPrefix ?>#pricing">Hosting Pro</a></li>
                        <li><a href="<?= $anchorPrefix ?>#pricing">Email Server</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown has-mega">
                    <a href="<?= $anchorPrefix ?>#services-showcase" class="nav-link" aria-haspopup="true" aria-expanded="false">MARCOM</a>
                    <div class="nav-dropdown nav-dropdown--mega" role="region" aria-label="Menu con Marcom">
                        <a href="<?= $anchorPrefix ?>#services-showcase" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">TOTAL MARKETING</span>
                        </a>
                        <a href="<?= $anchorPrefix ?>#services-showcase" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">DỊCH VỤ SEO</span>
                        </a>
                        <a href="<?= $anchorPrefix ?>#services-showcase" class="mega-card">
                            <span class="mega-card-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" fill="#e5e7eb" />
                                    <path d="M3 12L12 16.5L21 12" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 16.5L12 21L21 16.5" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mega-card-label">QUẢNG CÁO GOOGLE</span>
                        </a>
                        <a href="<?= $anchorPrefix ?>#services-showcase" class="mega-card">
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
                    <a href="<?= $anchorPrefix ?>#process" class="nav-link" aria-haspopup="true" aria-expanded="false">QUẢN TRỊ</a>
                    <ul class="nav-dropdown nav-dropdown--compact" aria-label="Menu con Quản trị">
                        <li><a href="<?= $anchorPrefix ?>#process">Quản trị website</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Quản trị fanpage</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Quản trị Zalo OA</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#why-sota" class="nav-link" aria-haspopup="true" aria-expanded="false">TÀI NGUYÊN</a>
                    <ul class="nav-dropdown" aria-label="Menu con Tài nguyên">
                        <li><a href="<?= $anchorPrefix ?>#contact">Tin tuyển dụng</a></li>
                        <li><a href="<?= $anchorPrefix ?>#why-sota">Diễn đàn SOTA</a></li>
                        <li><a href="<?= $anchorPrefix ?>#domain-pricing">Khuyến Mãi</a></li>
                        <li><a href="<?= $anchorPrefix ?>#process">Blog</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Nhận diện thương hiệu</a></li>
                        <li><a href="<?= $anchorPrefix ?>#why-sota">Thẻ thành viên</a></li>
                        <li><a href="<?= $anchorPrefix ?>#reviews">Thông Báo</a></li>
                        <li><a href="<?= $anchorPrefix ?>#process">Hướng dẫn</a></li>
                        <li><a href="<?= $anchorPrefix ?>#contact">Cẩm nang Sales</a></li>
                    </ul>
                </li>

                <li class="nav-item has-dropdown">
                    <a href="<?= $anchorPrefix ?>#pricing" class="nav-link" aria-haspopup="true" aria-expanded="false">BẢNG GIÁ</a>
                    <ul class="nav-dropdown nav-dropdown--right" aria-label="Menu con Bảng giá">
                        <li><a href="<?= $anchorPrefix ?>#pricing">Bảng giá dịch vụ Website</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng giá dịch vụ App</a></li>
                        <li><a href="<?= $anchorPrefix ?>#pricing">Bảng giá dịch vụ Mail Server</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng giá dịch vụ Zalo OA</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng giá dịch vụ Google Maps</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng giá dịch vụ Facebook</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng giá phần mềm</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng Giá Dịch Vụ In Profile</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng giá chụp ảnh sản phẩm</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng Giá Dịch Vụ Tik Tok</a></li>
                        <li><a href="<?= $anchorPrefix ?>#services-showcase">Bảng Giá Dịch Vụ Folder</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div class="nav-backdrop" id="nav-backdrop" aria-hidden="true"></div>

        <div class="header-actions">
            <a href="tel:<?= preg_replace('/[^0-9]/', '', $hotlineMain) ?>" class="header-hotline" title="Hotline tư vấn Gia Lai">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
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
