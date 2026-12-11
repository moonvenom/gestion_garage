<?php

use App\Config\Navigation;
use App\Support\Auth;

$utilisateur = Auth::user();
$links = Navigation::client();
$activeKey = $active ?? '';
$cartCount = Auth::cartCount();
?>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="top">
    <button
        class="burger"
        type="button"
        data-menu-toggle
        aria-controls="main-nav"
        aria-expanded="false"
        aria-label="Ouvrir le menu"
    >
        <span></span><span></span><span></span>
    </button>

    <nav class="top__nav" id="main-nav" aria-label="Navigation principale">
        <?php foreach ($links as $link): ?>
            <a
                href="<?= e($link['url']) ?>"
                class="<?= $activeKey === $link['key'] ? 'actif' : '' ?>"
                <?= $activeKey === $link['key'] ? 'aria-current="page"' : '' ?>
            ><?= e($link['label']) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="icones">
        <a class="icone" href="/panier" aria-label="Panier">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 5h7l5 24h24l5-17H11"/>
                <circle cx="18" cy="39" r="3"/>
                <circle cx="35" cy="39" r="3"/>
            </svg>
            <span class="badge" data-n="<?= $cartCount ?>"><?= $cartCount > 0 ? $cartCount : '' ?></span>
        </a>
        <a class="icone" href="/profil" aria-label="Mon profil">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                <circle cx="24" cy="24" r="21"/>
                <circle cx="24" cy="19" r="7"/>
                <path d="M10 38c3-7 8-9 14-9s11 2 14 9"/>
            </svg>
        </a>
    </div>
</header>
