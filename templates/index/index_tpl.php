<?php
$heroKicker = !empty($heroStatic['mota' . $lang]) ? $heroStatic['mota' . $lang] : 'Nhập tên miền doanh nghiệp của bạn...';
$heroTitle = !empty($heroStatic['ten' . $lang]) ? htmlspecialchars_decode($heroStatic['ten' . $lang]) : 'Khởi tạo thương hiệu trực tuyến.<br />Đăng ký tên miền &amp; Website chuẩn SEO.';
$heroBtn = !empty($heroStatic['noidung' . $lang]) ? $heroStatic['noidung' . $lang] : 'Kiểm tra ngay';

$typewriterDomains = array('Nhập tên miền của bạn...', 'sotagialai.vn', 'thuonghieu.com', 'quynhon.com.vn', 'doanhnghiep.io.vn');
if (!empty($heroStatic['options'])) {
    $rawDomains = preg_split('/[\r\n,]+/', htmlspecialchars_decode($heroStatic['options']));
    $parsedDomains = array_values(array_filter(array_map('trim', $rawDomains), function ($v) { return $v !== ''; }));
    if (!empty($parsedDomains)) {
        $typewriterDomains = $parsedDomains;
    }
}
$typewriterJson = htmlspecialchars(json_encode($typewriterDomains, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8', false);

$ctaText = !empty($ctaStatic['ten' . $lang]) ? htmlspecialchars_decode($ctaStatic['ten' . $lang]) : 'Bạn cần tư vấn giải pháp phù hợp? Liên hệ ngay đội ngũ<br />chuyên gia tên miền &amp; website SOTA Gia Lai.';
$ctaBtn = !empty($ctaStatic['mota' . $lang]) ? $ctaStatic['mota' . $lang] : 'Liên hệ ngay';
?>

<!-- 2. Hero Domain-First kiểu Spaceship -->
<section class="hero-spaceship" id="hero">
    <div class="container">
        <div class="spaceship-hero-center" id="domain-search">
            <label class="spaceship-kicker" for="domain-input"><?= htmlspecialchars($heroKicker, ENT_QUOTES, 'UTF-8', false) ?></label>

            <form class="spaceship-giant-form" id="domain-search-form">
                <div class="spaceship-input-box">
                    <input type="text" id="domain-input" class="spaceship-giant-input" placeholder="sotagialai.vn" data-typewriter='<?= $typewriterJson ?>' autocomplete="off" spellcheck="false" />
                    <span class="spaceship-input-tooltip" id="domain-tooltip" role="status" aria-live="polite">
                        Vui lòng nhập tên miền (vd: sotagialai.vn)
                    </span>
                </div>

                <h1 class="spaceship-tagline"><?= $heroTitle ?></h1>

                <div class="spaceship-cta-group">
                    <button type="submit" class="btn btn-gold spaceship-search-btn"><?= htmlspecialchars($heroBtn, ENT_QUOTES, 'UTF-8', false) ?></button>
                </div>
            </form>

            <p class="domain-result spaceship-domain-result" id="domain-result" aria-live="polite"></p>
        </div>
    </div>
</section>

<!-- Dải thẻ giá nhanh TLD trên nền trắng sạch -->
<section class="tld-strip-section">
    <div class="container">
        <div class="domain-carousel-wrap">
            <button type="button" class="tld-nav tld-prev" id="tld-prev" aria-label="Tên miền trước">‹</button>
            <div class="domain-marquee" aria-label="Bảng giá nhanh tên miền">
                <div class="marquee-track">
                    <?php for ($loop = 0; $loop < 2; $loop++) { ?>
                    <div class="marquee-group" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                        <?php foreach ($domainsMarquee as $dm) {
                            $opt = $dm['_opt'];
                            $tldName = $dm['ten' . $lang];
                            $priceInit = $opt['gia_khoitao'] ?? '';
                            $priceOld = $opt['gia_cu'] ?? '';
                        ?>
                        <div class="tld-card">
                            <strong><?= htmlspecialchars($tldName, ENT_QUOTES, 'UTF-8', false) ?></strong>
                            <span class="tld-price"><?= htmlspecialchars($priceInit, ENT_QUOTES, 'UTF-8', false) ?></span>
                            <?php if ($priceOld !== '') { ?><del><?= htmlspecialchars($priceOld, ENT_QUOTES, 'UTF-8', false) ?></del><?php } ?>
                            <span class="tld-tag">Tên miền <?= htmlspecialchars($tldName, ENT_QUOTES, 'UTF-8', false) ?></span>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <button type="button" class="tld-nav tld-next" id="tld-next" aria-label="Tên miền tiếp theo">›</button>
        </div>
    </div>
</section>

<!-- Vùng nội dung chính có Sticky Floating Sub-Nav -->
<div class="subnav-scope">
    <div class="floating-subnav-wrap">
        <nav class="floating-subnav" id="floating-subnav" aria-label="Điều hướng nhanh theo mục">
            <span class="fnav-glider" aria-hidden="true"></span>
            <a href="#domain-pricing" class="fnav-item is-active" data-section="domain-pricing">Tên miền</a>
            <a href="#projects" class="fnav-item" data-section="projects">Giao diện</a>
            <a href="#pricing" class="fnav-item" data-section="pricing">Hosting</a>
            <a href="#services-showcase" class="fnav-item" data-section="services-showcase">Dịch vụ</a>
            <a href="#process" class="fnav-item" data-section="process">Quy trình</a>
            <a href="#partners" class="fnav-item" data-section="partners">Đối tác</a>
            <a href="#reviews" class="fnav-item" data-section="reviews">Đánh giá</a>
            <a href="#contact" class="fnav-item" data-section="contact">Tư vấn</a>
        </nav>
    </div>

    <!-- 3. Bảng giá Tên miền (6 thẻ nổi bật) -->
    <section class="section" id="domain-pricing">
        <div class="container">
            <div class="section-center">
                <h2>Bảng giá <span class="text-gold">tên miền</span> Quốc tế &amp; Việt Nam</h2>
            </div>

            <div class="domain-featured-grid">
                <?php foreach ($domainsFeatured as $dm) {
                    $opt = $dm['_opt'];
                    $tldName = $dm['ten' . $lang];
                ?>
                <article class="domain-feat-card">
                    <div class="domain-feat-top">
                        <h3><?= htmlspecialchars($tldName, ENT_QUOTES, 'UTF-8', false) ?></h3>
                        <?php if (!empty($opt['badge'])) { ?>
                        <span class="domain-feat-badge"><?= htmlspecialchars($opt['badge'], ENT_QUOTES, 'UTF-8', false) ?></span>
                        <?php } ?>
                    </div>
                    <p class="domain-feat-desc"><?= htmlspecialchars($dm['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></p>
                    <div class="domain-feat-price">
                        <strong><?= htmlspecialchars($opt['gia_khoitao'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></strong>
                        <span>Gia hạn <?= htmlspecialchars($opt['gia_duytri'] ?? '', ENT_QUOTES, 'UTF-8', false) ?>/năm</span>
                    </div>
                    <button type="button" class="domain-feat-btn" data-tld="<?= htmlspecialchars(strtolower($tldName), ENT_QUOTES, 'UTF-8', false) ?>">
                        Kiểm tra <?= htmlspecialchars($tldName, ENT_QUOTES, 'UTF-8', false) ?>
                    </button>
                </article>
                <?php } ?>
            </div>

            <div class="domain-feat-dots" id="domain-feat-dots" aria-label="Chọn thẻ tên miền"></div>

            <div class="domain-more-wrap">
                <a href="#domain-full-pricing" class="btn btn-hero-secondary domain-more-btn">Xem tất cả &darr;</a>
            </div>
        </div>
    </section>

    <!-- 3B. Bảng giá đầy đủ 41 đuôi tên miền -->
    <section class="section section-domain-full" id="domain-full-pricing">
        <div class="container">
            <div class="section-center">
                <h2>Bảng giá <span class="text-gold">tên miền</span> chính thức</h2>
                <p>Minh bạch phí khởi tạo, phí duy trì hàng năm và miễn phí chuyển đổi (Transfer)</p>
            </div>

            <div class="domain-full-panel domain-full-panel--page" id="domain-full-panel">
                <div class="domain-full-head">
                    <div class="domain-full-search">
                        <label class="sr-only" for="tld-search-input">Tìm kiếm đuôi tên miền</label>
                        <input type="text" id="tld-search-input" placeholder="Tìm nhanh đuôi tên miền (vd: .vn, .com, .tech)..." />
                    </div>
                    <div class="domain-full-filters" role="tablist" aria-label="Nhóm tên miền">
                        <button type="button" class="domain-group-btn is-active" data-group="all" role="tab" aria-selected="true">Tất cả</button>
                        <button type="button" class="domain-group-btn" data-group="vn" role="tab" aria-selected="false">Việt Nam</button>
                        <button type="button" class="domain-group-btn" data-group="intl" role="tab" aria-selected="false">Quốc tế</button>
                    </div>
                </div>

                <div class="domain-full-table-wrap">
                    <table class="domain-full-table">
                        <thead>
                            <tr>
                                <th>Tên miền</th>
                                <th>Phí khởi tạo</th>
                                <th>Phí duy trì hàng năm</th>
                                <th>Phí Transfer</th>
                            </tr>
                        </thead>
                        <tbody id="domain-full-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Các dự án đã thực hiện -->
    <section class="section section-muted" id="projects">
        <div class="container">
            <div class="section-center section-projects-head">
                <h2>Các <span class="text-gold">dự án</span> đã thực hiện</h2>
                <p>Các dự án &amp; giao diện mẫu tiêu biểu do SOTA triển khai</p>
            </div>

            <div class="filter-scroll-wrap">
                <div class="filter-bar filter-bar--sota" role="tablist" aria-label="Lọc dự án theo ngành">
                    <button type="button" class="filter-btn is-active" data-filter="all">Tất cả</button>
                    <?php foreach ($duan_list as $dl) { ?>
                    <button type="button" class="filter-btn" data-filter="<?= htmlspecialchars($dl['tenkhongdauvi'], ENT_QUOTES, 'UTF-8', false) ?>">
                        <?= htmlspecialchars($dl['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>
                    </button>
                    <?php } ?>
                </div>
            </div>

            <div class="projects-stage">
                <div class="projects-carousel" id="projects-carousel">
                    <?php foreach ($duan as $p) {
                        $catSlug = $duan_list_map[$p['id_list']] ?? 'all';
                        $projImg = !empty($p['photo']) ? UPLOAD_NEWS_L . $p['photo'] : 'assets/images/noimage.png';
                    ?>
                    <article class="project-card" data-category="<?= htmlspecialchars($catSlug, ENT_QUOTES, 'UTF-8', false) ?>">
                        <div class="project-screen">
                            <img src="<?= $projImg ?>" onerror="this.src='assets/images/noimage.png';" alt="<?= htmlspecialchars($p['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>" class="project-scroll-img" />
                        </div>
                        <div class="project-body">
                            <h3><?= htmlspecialchars($p['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></h3>
                            <p><?= htmlspecialchars($p['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></p>
                        </div>
                    </article>
                    <?php } ?>
                </div>
                <div class="projects-empty" id="projects-empty" hidden>
                    <p class="projects-empty-title">Chưa có dự án mẫu cho lĩnh vực <strong id="projects-empty-cat">này</strong>.</p>
                    <p class="projects-empty-desc">Bạn có thể xem tất cả dự án hoặc nhắn SOTA gửi thêm mẫu phù hợp.</p>
                    <div class="projects-empty-actions">
                        <button type="button" class="projects-reset-btn">Xem tất cả dự án</button>
                        <button type="button" class="projects-consult-btn">Nhận mẫu phù hợp &rarr;</button>
                    </div>
                </div>
            </div>

            <div class="projects-nav" id="projects-nav">
                <button type="button" class="projects-nav-btn" id="proj-prev" aria-label="Dự án trước">←</button>
                <span class="projects-nav-count" id="proj-counter">01 / <?= str_pad((string)count($duan), 2, '0', STR_PAD_LEFT) ?></span>
                <button type="button" class="projects-nav-btn" id="proj-next" aria-label="Dự án sau">→</button>
            </div>
        </div>
    </section>

    <!-- 5. Bảng giá Hosting (4 Tabs) -->
    <section class="section" id="pricing">
        <div class="container">
            <div class="section-center">
                <h2><span class="text-gold">Hosting</span> chất lượng cao cho Website</h2>
                <div class="pricing-tabs" role="tablist">
                    <span class="pricing-tab-glider" aria-hidden="true"></span>
                    <?php foreach ($hosting_list as $idx => $hl) { ?>
                    <button type="button" class="tab-btn <?= ($idx === 0) ? 'is-active' : '' ?>" data-tab="<?= htmlspecialchars($hl['tenkhongdauvi'], ENT_QUOTES, 'UTF-8', false) ?>">
                        <?= htmlspecialchars($hl['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>
                    </button>
                    <?php } ?>
                </div>
            </div>

            <?php foreach ($hosting_list as $idx => $hl) {
                $pkgs = $hosting_by_list[$hl['id']] ?? array();
                $hasEmailRow = false;
                foreach ($pkgs as $pk) {
                    if (!empty($pk['_opt']['email_dn'])) {
                        $hasEmailRow = true;
                        break;
                    }
                }
            ?>
            <div class="pricing-panel <?= ($idx === 0) ? 'is-active' : '' ?>" id="tab-<?= htmlspecialchars($hl['tenkhongdauvi'], ENT_QUOTES, 'UTF-8', false) ?>">
                <div class="hosting-matrix-wrap">
                    <table class="hosting-matrix" aria-label="Bảng so sánh gói Hosting <?= htmlspecialchars($hl['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>">
                        <thead>
                            <tr>
                                <th class="hm-feature-head">
                                    <span class="hm-eyebrow">SO SÁNH CHI TIẾT</span>
                                    <strong>Thông số kỹ thuật</strong>
                                </th>
                                <?php foreach ($pkgs as $pk) {
                                    $opt = $pk['_opt'];
                                    $isFeat = !empty($pk['noibat']);
                                ?>
                                <th class="<?= $isFeat ? 'is-col-featured' : '' ?>">
                                    <?php if (!empty($opt['badge'])) { ?>
                                    <span class="hm-badge"><?= htmlspecialchars($opt['badge'], ENT_QUOTES, 'UTF-8', false) ?></span>
                                    <?php } ?>
                                    <h3><?= htmlspecialchars($pk['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></h3>
                                    <p class="hm-sub"><?= htmlspecialchars($pk['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></p>
                                    <div class="hm-price"><?= htmlspecialchars($opt['gia'] ?? '', ENT_QUOTES, 'UTF-8', false) ?><span><?= htmlspecialchars($opt['donvi'] ?? '/tháng', ENT_QUOTES, 'UTF-8', false) ?></span></div>
                                    <a href="#contact" class="btn <?= $isFeat ? 'btn-gold' : 'btn-outline' ?> btn-full">Đăng ký ngay</a>
                                </th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Dung lượng NVMe</td>
                                <?php foreach ($pkgs as $pk) { ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>"><strong><?= htmlspecialchars($pk['_opt']['nvme'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></strong></td>
                                <?php } ?>
                            </tr>
                            <tr>
                                <td>Băng thông</td>
                                <?php foreach ($pkgs as $pk) { ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>"><?= htmlspecialchars($pk['_opt']['bandwidth'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></td>
                                <?php } ?>
                            </tr>
                            <?php if ($hasEmailRow) { ?>
                            <tr>
                                <td>Email doanh nghiệp</td>
                                <?php foreach ($pkgs as $pk) {
                                    $em = $pk['_opt']['email_dn'] ?? '';
                                ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>">
                                    <?= ($em === '—' || $em === '') ? '<span class="hm-dash">—</span>' : htmlspecialchars($em, ENT_QUOTES, 'UTF-8', false) ?>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td>Sub Domain</td>
                                <?php foreach ($pkgs as $pk) { ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>"><?= htmlspecialchars($pk['_opt']['subdomain'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></td>
                                <?php } ?>
                            </tr>
                            <tr>
                                <td>MySQL Database</td>
                                <?php foreach ($pkgs as $pk) { ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>"><?= htmlspecialchars($pk['_opt']['mysql'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></td>
                                <?php } ?>
                            </tr>
                            <tr>
                                <td>Addon Domain</td>
                                <?php foreach ($pkgs as $pk) { ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>"><?= htmlspecialchars($pk['_opt']['addon_domain'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></td>
                                <?php } ?>
                            </tr>
                            <tr>
                                <td>Park Domain</td>
                                <?php foreach ($pkgs as $pk) { ?>
                                <td class="<?= !empty($pk['noibat']) ? 'is-col-featured' : '' ?>"><?= htmlspecialchars($pk['_opt']['park_domain'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></td>
                                <?php } ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>

            <div class="pricing-footer-actions">
                <button type="button" class="pricing-all-link" id="toggle-hosting-specs" aria-expanded="false" aria-controls="hosting-specs-drawer">
                    Xem tất cả thông số kỹ thuật <span aria-hidden="true">↗</span>
                </button>

                <div class="hosting-specs-drawer" id="hosting-specs-drawer" hidden>
                    <div class="specs-grid">
                        <?php foreach ($hosting_specs as $spec) { ?>
                        <div class="spec-item">
                            <strong><?= htmlspecialchars($spec['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></strong>
                            <span><?= htmlspecialchars($spec['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></span>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5B. Dịch vụ Mở rộng (Bento Grid 2x2) -->
    <section class="section section-svc-bento" id="services-showcase">
        <div class="container">
            <div class="section-center svc-bento-head">
                <h2>Dịch vụ <span class="text-gold">mở rộng</span></h2>
                <p>Hệ sinh thái giải pháp số đồng bộ từ thiết kế website, thương hiệu đến vận hành và tăng trưởng doanh thu.</p>
            </div>

            <div class="svc-bento-grid">
                <?php foreach ($bento_services as $bs) {
                    $opt = (!empty($bs['options'])) ? json_decode($bs['options'], true) : array();
                    $sizeClass = (!empty($opt['card_size']) && $opt['card_size'] === 'lg') ? 'svc-bento-card--lg' : 'svc-bento-card--sm';
                    $iconKey = $opt['icon_key'] ?? 'web';
                    $ctaLabel = !empty($opt['cta_text']) ? $opt['cta_text'] : ('Tư vấn ' . $bs['ten' . $lang]);
                ?>
                <article class="svc-bento-card <?= $sizeClass ?>">
                    <div class="svc-bento-visual<?= !empty($bs['photo']) ? ' has-photo' : '' ?>" aria-hidden="true">
                        <?php if (!empty($bs['photo'])) { ?>
                        <img src="<?= UPLOAD_NEWS_L . $bs['photo'] ?>" alt="<?= htmlspecialchars($bs['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>" />
                        <?php } else { ?>
                        <div class="bento-icon-stage">
                            <?php if ($iconKey === 'branding') { ?>
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2L2 7l10 5 10-5-10-5z" /><path d="M2 12l10 5 10-5" /><path d="M2 17l10 5 10-5" />
                            </svg>
                            <?php } elseif ($iconKey === 'manage') { ?>
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2.5" /><line x1="8" y1="21" x2="16" y2="21" /><line x1="12" y1="17" x2="12" y2="21" /><path d="M7 11l3-3 3 2 4-4" />
                            </svg>
                            <?php } elseif ($iconKey === 'ads') { ?>
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 11l18-5v12L3 14v-3z" /><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6" />
                            </svg>
                            <?php } else { ?>
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2.5" /><line x1="3" y1="9" x2="21" y2="9" /><path d="M9 14l-2 2 2 2" /><path d="M15 14l2 2-2 2" /><line x1="12.5" y1="13.5" x2="11.5" y2="18.5" />
                            </svg>
                            <?php } ?>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="svc-bento-body">
                        <h3><?= htmlspecialchars($bs['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></h3>
                        <p><?= htmlspecialchars($bs['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></p>
                        <a href="#contact" class="svc-bento-link"><?= htmlspecialchars($ctaLabel, ENT_QUOTES, 'UTF-8', false) ?> <span aria-hidden="true">&rsaquo;</span></a>
                    </div>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- 6. Quy trình thiết kế 6 bước dạng Hover Morph Panels -->
    <section class="section section-cream" id="process">
        <div class="container">
            <div class="section-center">
                <h2>Quy trình <span class="text-gold">thiết kế Website</span></h2>
            </div>

            <div class="process-morph-grid" id="process-morph">
                <?php foreach ($quytrinh as $i => $qt) {
                    $stepNum = str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT);
                ?>
                <article class="morph-step <?= ($i === 0) ? 'is-active' : '' ?>" tabindex="0" data-step="<?= $i ?>">
                    <div class="morph-bg-art" aria-hidden="true">
                        <?php if (!empty($qt['photo'])) { ?>
                        <img src="<?= UPLOAD_NEWS_L . $qt['photo'] ?>" alt="<?= htmlspecialchars($qt['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>" style="width:100%;height:100%;object-fit:cover;display:block;" />
                        <?php } else { ?>
                        <svg viewBox="0 0 420 260" preserveAspectRatio="xMaxYMax slice">
                            <path fill="currentColor" fill-opacity="0.16" d="M0,185 C110,145 210,220 320,170 C365,150 395,162 420,152 L420,260 L0,260 Z" />
                            <text x="388" y="138" text-anchor="end" fill="currentColor" fill-opacity="0.14" font-size="96" font-weight="800"><?= $stepNum ?></text>
                            <path fill="currentColor" fill-opacity="0.24" d="M0,220 C140,185 260,245 420,202 L420,260 L0,260 Z" />
                        </svg>
                        <?php } ?>
                    </div>
                    <div class="morph-step-head">
                        <span class="morph-num"><?= $stepNum ?></span>
                        <h3><?= htmlspecialchars($qt['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></h3>
                    </div>
                    <div class="morph-step-body">
                        <p><?= htmlspecialchars($qt['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></p>
                    </div>
                </article>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- 7. Stats Banner -->
    <section class="stats-banner" id="why-sota" aria-label="Thành tựu Sota Group">
        <div class="container stats-banner-head">
            <h2>Những con số khẳng định uy tín <span class="text-gold">Sota Group</span></h2>
            <p>Đồng hành cùng doanh nghiệp tại TP.HCM và Chi nhánh Gia Lai bằng hạ tầng ổn định và đội ngũ kỹ thuật thực chiến.</p>
        </div>
        <div class="container stats-row">
            <?php foreach ($thanhtuu as $st) {
                $opt = (!empty($st['options'])) ? json_decode($st['options'], true) : array();
                $target = (int)($opt['target'] ?? 0);
                $suffix = $opt['suffix'] ?? '';
                $pad = (int)($opt['pad'] ?? 0);
            ?>
            <div class="stat-col">
                <strong class="count-num" data-target="<?= $target ?>" <?= $suffix !== '' ? 'data-suffix="' . htmlspecialchars($suffix, ENT_QUOTES, 'UTF-8', false) . '"' : '' ?> <?= $pad > 0 ? 'data-pad="' . $pad . '"' : '' ?>>
                    <?= ($pad > 0) ? str_repeat('0', $pad) : '0' ?>
                </strong>
                <span><?= htmlspecialchars($st['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></span>
            </div>
            <?php } ?>
        </div>
    </section>

    <!-- Orbit Đối tác & Hoạt động -->
    <section class="section section-compact" id="partners">
        <div class="container logos-band">
            <div class="orbit-header">
                <span class="orbit-kicker">SOTA GROUP · HỆ SINH THÁI ĐỐI TÁC</span>
                <h2 class="orbit-title"><span class="text-gold">12.000+</span> KHÁCH HÀNG &amp; ĐỐI TÁC CHIẾN LƯỢC</h2>
                <p class="orbit-sub">Đồng hành cùng doanh nghiệp đa lĩnh vực và các trường đại học, cao đẳng uy tín.</p>
            </div>

            <div class="orbit-stage" aria-label="Hệ sinh thái khách hàng và đối tác SOTA">
                <div class="orbit-rings" aria-hidden="true">
                    <div class="orbit-ring orbit-ring--2"></div>
                    <div class="orbit-ring orbit-ring--1"></div>
                </div>

                <div class="orbit-center">
                    <img src="<?= !empty($logo['photo']) ? UPLOAD_PHOTO_L . $logo['photo'] : 'assets/images/sota/sota-logo.png' ?>" alt="Sota Group" />
                </div>

                <div class="orbit-nodes">
                    <?php
                    $orbitRings = array(
                        array('trackClass' => 'orbit-track--1', 'nodeClass' => 'orbit-r1', 'offset' => 0, 'items' => $doitac_truong_orbit),
                        array('trackClass' => 'orbit-track--2', 'nodeClass' => 'orbit-r2', 'offset' => -75, 'items' => $doitac_dn_orbit),
                    );
                    foreach ($orbitRings as $ring) {
                        $cntRing = max(1, count($ring['items']));
                    ?>
                    <div class="orbit-track <?= $ring['trackClass'] ?>">
                        <?php
                        foreach ($ring['items'] as $idx => $dt) {
                            $angle = round($ring['offset'] + ($idx * 360) / $cntRing, 1);
                            $partnerLabel = htmlspecialchars($dt['ten' . $lang] ?? '', ENT_QUOTES, 'UTF-8', false);
                        ?>
                        <div class="orbit-node <?= $ring['nodeClass'] ?>" style="--a: <?= $angle ?>deg">
                            <div class="orbit-badge" data-label="<?= $partnerLabel ?>">
                                <img src="<?= UPLOAD_PHOTO_L . $dt['photo'] ?>" onerror="this.src='assets/images/noimage.png';" alt="<?= $partnerLabel ?>" loading="lazy" />
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <?php if ($partners_has_overflow) { ?>
            <div class="orbit-more-wrap">
                <button type="button" class="orbit-more-btn" id="open-partners-modal" aria-haspopup="dialog" aria-controls="partners-modal">
                    <span>Xem tất cả <?= (int)$partners_total ?> đối tác</span>
                    <span class="orbit-more-count"><?= count($doitac_truong) ?> Trường học · <?= count($doitac_dn) ?> Doanh nghiệp</span>
                </button>
            </div>
            <?php } ?>

            <div class="logos-head logos-head--sub">
                <h2 class="logos-title">Hoạt động &amp; đội ngũ <span class="text-gold">SOTA</span></h2>
                <span class="logos-note">Hình ảnh thực tế từ Sota Group</span>
            </div>
            <div class="sota-gallery-grid">
                <?php foreach ($hoatdong as $hd) { ?>
                <figure class="sota-gallery-card">
                    <div class="sota-gallery-thumb">
                        <img src="<?= UPLOAD_PHOTO_L . $hd['photo'] ?>" onerror="this.src='assets/images/noimage.png';" alt="<?= htmlspecialchars($hd['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?>" loading="lazy" />
                    </div>
                    <figcaption><?= htmlspecialchars($hd['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></figcaption>
                </figure>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- 8. Cảm nhận khách hàng (3 cột chạy dọc) -->
    <section class="section section-muted" id="reviews">
        <div class="container">
            <div class="section-center">
                <h2>Doanh nghiệp nói gì về <span class="text-gold">SOTA</span></h2>
            </div>

            <div class="reviews-wall">
                <?php foreach ($review_cols as $colIdx => $colItems) { ?>
                <div class="reviews-col">
                    <div class="reviews-track speed-<?= ($colIdx + 1) ?>">
                        <?php for ($loop = 0; $loop < 2; $loop++) { ?>
                        <div class="reviews-group" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                            <?php foreach ($colItems as $rev) {
                                $authorName = $rev['ten' . $lang];
                                $words = preg_split('/\s+/', trim($authorName));
                                $lastWord = end($words);
                                $avatarChar = function_exists('mb_substr') ? mb_strtoupper(mb_substr($lastWord, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($lastWord, 0, 1));
                                $stars = str_repeat('★', $rev['_stars']);
                            ?>
                            <article class="review-card">
                                <div class="review-stars" <?= $loop === 0 ? 'aria-label="' . $rev['_stars'] . ' sao"' : '' ?>><?= $stars ?></div>
                                <p><?= htmlspecialchars($rev['mota' . $lang], ENT_QUOTES, 'UTF-8', false) ?></p>
                                <div class="reviewer">
                                    <span class="rev-avatar"><?= htmlspecialchars($avatarChar, ENT_QUOTES, 'UTF-8', false) ?></span>
                                    <div>
                                        <strong><?= htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8', false) ?></strong>
                                        <span><?= htmlspecialchars($rev['diachi'], ENT_QUOTES, 'UTF-8', false) ?></span>
                                    </div>
                                </div>
                            </article>
                            <?php } ?>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
            <p class="reviews-summary">
                <strong>12.000+ đánh giá &amp; khách hàng doanh nghiệp</strong> tin tưởng sử dụng dịch vụ tại Sota Group
            </p>
        </div>
    </section>

    <!-- 9. CTA 1 hàng gọn -->
    <section class="cta-strip" id="contact">
        <div class="container cta-strip-inner">
            <p class="cta-strip-text"><?= $ctaText ?></p>
            <button type="button" class="btn-cta-dark" id="open-contact-modal">
                <?= htmlspecialchars($ctaBtn, ENT_QUOTES, 'UTF-8', false) ?> <span aria-hidden="true">&rsaquo;</span>
            </button>
        </div>
    </section>
</div>

<script>
window.SOTA_DOMAINS = <?= json_encode($domainsJsList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
