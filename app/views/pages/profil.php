<?php

use App\Support\Auth;
?>
<section class="page-head">
    <h1 class="titre-page">Mon profil</h1>
    <p class="page-desc">Vos informations de compte MADA PIECE.</p>
</section>

<div class="profil">
    <div class="field">
        <label class="field__label" for="profil-email">Email</label>
        <input class="champ" id="profil-email" type="email" value="<?= e($utilisateur['email']) ?>" disabled>
    </div>

    <div class="field">
        <label class="field__label" for="profil-prenom">Prénom</label>
        <input class="champ" id="profil-prenom" type="text" value="<?= e($utilisateur['prenom']) ?>" disabled>
    </div>

    <?php if (Auth::isClient()): ?>
        <a class="btn-rouge" href="/historique">Mes commandes</a>
    <?php endif; ?>

    <form method="post" action="/logout">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <button class="btn-contour" type="submit">Se déconnecter</button>
    </form>
</div>
