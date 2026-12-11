<?php
$bodyClass = 'page-client';
$css = '/assets/css/app.css';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/flash.php';

if (!empty($breadcrumbs)) {
    require __DIR__ . '/../partials/breadcrumb.php';
}
?>
<main class="client-main" id="contenu">
    <?= $content ?>
</main>
<script src="/assets/js/menu.js"></script>
<?php require __DIR__ . '/../partials/footer.php'; ?>
