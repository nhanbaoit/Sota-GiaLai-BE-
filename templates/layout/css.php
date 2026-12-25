<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
/>

<!-- Css Files -->
<?php
    $css->setCache(($source != 'index') ? "cached_sub" : "cached");
    $css->setCss("./assets/css/sota-gialai.css");
    if ($source != 'index') {
        $css->setCss("./assets/css/font-awesome.css");
        $css->setCss("./assets/css/subpages.css");
    }
    echo $css->getCss();
?>
<?php
    $rawH1Color = trim($optsetting['background']['color_main'] ?? '');
    if ($rawH1Color === '' || strtolower(ltrim($rawH1Color, '#')) === '000000') {
        $h1Color = '#b4852a';
    } else {
        $h1Color = (strpos($rawH1Color, '#') === 0) ? $rawH1Color : ('#' . $rawH1Color);
    }
?>
<style>:root { --sota-h1-color: <?= htmlspecialchars($h1Color, ENT_QUOTES, 'UTF-8') ?>; }</style>

<!-- Js Google Analytic -->
<?= htmlspecialchars_decode($setting['analytics'] ?? '') ?>

<!-- Js Head -->
<?= htmlspecialchars_decode($setting['headjs'] ?? '') ?>
