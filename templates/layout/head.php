<!-- Basehref -->
<base href="<?= $config_base ?>" />

<!-- UTF-8 -->
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<!-- Title, Keywords, Description -->
<title><?= $seo->getSeo('title') ?: ($setting['ten' . $lang] ?? 'Sota Group') ?></title>
<meta name="keywords" content="<?= $seo->getSeo('keywords') ?>" />
<meta name="description" content="<?= $seo->getSeo('description') ?>" />
<meta name="robots" content="index, follow" />
<link rel="canonical" href="<?= $func->getCurrentPageURL() ?>" />

<!-- Favicon -->
<?php $faviconUrl = !empty($favicon['photo']) ? UPLOAD_PHOTO_L . $favicon['photo'] : 'assets/images/sota/sota-logo.png'; ?>
<link rel="icon" type="image/png" href="<?= $faviconUrl ?>" />
<link rel="apple-touch-icon" href="<?= $faviconUrl ?>" />

<!-- Webmaster Tool -->
<?= htmlspecialchars_decode($setting['mastertool'] ?? '') ?>

<!-- Open Graph / Social Share -->
<meta property="og:type" content="<?= $seo->getSeo('type') ?: 'website' ?>" />
<meta property="og:locale" content="vi_VN" />
<meta property="og:site_name" content="<?= htmlspecialchars($setting['ten' . $lang] ?? 'Sota Group', ENT_QUOTES, 'UTF-8', false) ?>" />
<meta property="og:title" content="<?= $seo->getSeo('title') ?: htmlspecialchars($setting['ten' . $lang] ?? '', ENT_QUOTES, 'UTF-8', false) ?>" />
<meta property="og:description" content="<?= $seo->getSeo('description') ?>" />
<meta property="og:url" content="<?= $seo->getSeo('url') ?: $func->getCurrentPageURL() ?>" />
<meta property="og:image" content="<?= $seo->getSeo('photo') ?>" />
<meta property="og:image:alt" content="<?= $seo->getSeo('title') ?>" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= $seo->getSeo('title') ?: htmlspecialchars($setting['ten' . $lang] ?? '', ENT_QUOTES, 'UTF-8', false) ?>" />
<meta name="twitter:description" content="<?= $seo->getSeo('description') ?>" />
<meta name="twitter:image" content="<?= $seo->getSeo('photo') ?>" />

<!-- Schema.org JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "name": <?= json_encode($setting['ten' . $lang] ?? 'CÔNG TY TNHH CÔNG NGHỆ SOTA GROUP - Chi nhánh Gia Lai', JSON_UNESCAPED_UNICODE) ?>,
  "url": <?= json_encode($config_base, JSON_UNESCAPED_SLASHES) ?>,
  "logo": <?= json_encode($config_base . (!empty($logo['photo']) ? UPLOAD_PHOTO_L . $logo['photo'] : 'assets/images/sota/sota-logo.png'), JSON_UNESCAPED_SLASHES) ?>,
  "description": <?= json_encode($seo->getSeo('description') ?: 'Thiết kế Website chuẩn SEO, Hosting NVMe tốc độ cao và đăng ký Tên miền chính chủ tại Gia Lai.', JSON_UNESCAPED_UNICODE) ?>,
  "telephone": <?= json_encode($optsetting['hotline'] ?? '0939.857.111', JSON_UNESCAPED_UNICODE) ?>,
  "email": <?= json_encode($optsetting['email'] ?? 'info@sotagroup.vn', JSON_UNESCAPED_UNICODE) ?>,
  "taxID": <?= json_encode($optsetting['mst'] ?? '0317108429', JSON_UNESCAPED_UNICODE) ?>,
  "address": {
    "@type": "PostalAddress",
    "streetAddress": <?= json_encode($optsetting['diachi'] ?? '02 Trần Bình Trọng, P. Quy Nhơn', JSON_UNESCAPED_UNICODE) ?>,
    "addressRegion": "Gia Lai",
    "addressCountry": "VN"
  },
  "areaServed": ["Gia Lai", "Tây Nguyên", "Việt Nam"]
}
</script>
