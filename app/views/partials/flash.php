<?php
if (isset($_SESSION['flash']) && is_array($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $flashType = (string) ($flash['type'] ?? 'info');
    $flashType = in_array($flashType, ['success', 'error', 'info'], true) ? $flashType : 'info';
    $flashMessage = (string) ($flash['message'] ?? '');
    ?>
    <?php if ($flashMessage !== ''): ?>
        <div class="alert alert--<?= e($flashType) ?>" role="status">
            <?= e($flashMessage) ?>
        </div>
    <?php endif; ?>
    <?php
}
?>
