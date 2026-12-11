<?php

use App\Config\Navigation;
use App\Support\Auth;

$utilisateur = Auth::user();
$menu = Navigation::forRole(Auth::roleId());
$activeKey = $active ?? '';
$csrfToken = Auth::csrfToken();
$previousGroup = null;
?>
<aside class="staff__sidebar" id="staff-nav">
    <a class="staff__brand" href="<?= e(Auth::homeUrl()) ?>">MADA PIECE</a>

    <nav class="staff__nav" aria-label="Navigation gestion">
        <?php foreach ($menu as $item): ?>
            <?php
            $group = $item['group'] ?? null;
            if ($group !== null && $group !== $previousGroup) {
                $previousGroup = $group;
                ?>
                <p class="staff__group"><?= e($group) ?></p>
                <?php
            }
            ?>
            <a
                class="staff__link<?= $activeKey === $item['key'] ? ' actif' : '' ?>"
                href="<?= e($item['url']) ?>"
                <?= $activeKey === $item['key'] ? 'aria-current="page"' : '' ?>
            ><?= e($item['label']) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="staff__user">
        <a class="staff__user-name" href="/profil"><?= e($utilisateur['prenom'] ?? '') ?></a>
        <span class="staff__user-email"><?= e($utilisateur['email'] ?? '') ?></span>
        <form method="post" action="/logout">
            <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
            <button class="staff__logout" type="submit">Se déconnecter</button>
        </form>
    </div>
</aside>
