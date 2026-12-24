<!DOCTYPE html>
<html lang="vi">

<head>
    <?php include TEMPLATE . LAYOUT . "head.php"; ?>
    <?php include TEMPLATE . LAYOUT . "css.php"; ?>
</head>

<body>
    <a class="skip-link" href="#main-content">Chuyển đến nội dung chính</a>

    <?php
        include TEMPLATE . LAYOUT . "menu.php";
    ?>

    <main id="main-content" class="<?= ($source != 'index') ? 'subpage-shell' : '' ?>">
        <?php if ($source != 'index') { ?>
            <?php include TEMPLATE . LAYOUT . "breadcrumb.php"; ?>
            <div class="subpage-container">
                <?php include TEMPLATE . $template . "_tpl.php"; ?>
            </div>
        <?php } else { ?>
            <?php include TEMPLATE . $template . "_tpl.php"; ?>
        <?php } ?>
    </main>

    <?php
        include TEMPLATE . LAYOUT . "footer.php";
        include TEMPLATE . LAYOUT . "modal.php";
        include TEMPLATE . LAYOUT . "js.php";
    ?>

    <?= htmlspecialchars_decode($setting['bodyjs'] ?? '') ?>
</body>

</html>
