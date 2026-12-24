<!-- Js Config -->
<script type="text/javascript">
var NN_FRAMEWORK = NN_FRAMEWORK || {};
var CONFIG_BASE = '<?= $config_base ?>';
var WEBSITE_NAME = <?= json_encode($setting['ten' . $lang] ?? 'Sota Group', JSON_UNESCAPED_UNICODE) ?>;
</script>

<!-- Js Files -->
<?php
$js->setCache("cached");
$js->setJs("./assets/js/sota-gialai.js");
echo $js->getJs();
?>
