<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
/>

<!-- Css Files -->
<?php
    $css->setCache("cached");
    $css->setCss("./assets/css/sota-gialai.css");
    if ($source != 'index') {
        $css->setCss("./assets/css/font-awesome.css");
        $css->setCss("./assets/css/subpages.css");
    }
    echo $css->getCss();
?>

<!-- Js Google Analytic -->
<?= htmlspecialchars_decode($setting['analytics'] ?? '') ?>

<!-- Js Head -->
<?= htmlspecialchars_decode($setting['headjs'] ?? '') ?>
