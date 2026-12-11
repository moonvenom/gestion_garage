<?php

use App\Config\Navigation;
use App\Support\Auth;

$bodyClass = 'page-staff';
$css = '/assets/css/app.css';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/flash.php';
?>
<div class="staff">
    <?php require __DIR__ . '/../partials/sidebar.php'; ?>

    <div class="staff__main">
        <header class="staff__topbar">
            <button
                class="burger burger--staff"
                type="button"
                data-menu-toggle
                aria-controls="staff-nav"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
            >
                <span></span><span></span><span></span>
            </button>

            <div class="staff__crumb">
                <?php if (!empty($breadcrumbs)): ?>
                    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
                <?php else: ?>
                    <span>MADA PIECE</span>
                <?php endif; ?>
            </div>

            <div class="staff__topbar-right">
                <span class="staff__role"><?= e(Navigation::roleLabel(Auth::roleId())) ?></span>
                <a class="icone" href="/profil" aria-label="Mon profil">
                    <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                        <circle cx="24" cy="24" r="21"/>
                        <circle cx="24" cy="19" r="7"/>
                        <path d="M10 38c3-7 8-9 14-9s11 2 14 9"/>
                    </svg>
                </a>
            </div>
        </header>

        <main class="staff__content" id="contenu">
            <?= $content ?>
        </main>
    </div>
</div>
<script src="/assets/js/menu.js"></script>
<?php require __DIR__ . '/../partials/footer.php'; ?>
