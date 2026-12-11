<?php
$bodyClass = 'page-home';
require __DIR__ . '/../partials/head.php';
?>
<header class="home__header">
    <a class="home__brand" href="/login">MADA PIECE</a>
</header>

<main class="home__main">
    <section class="home__card">
        <p class="error-code">403</p>
        <h1>Accès refusé</h1>
        <p>Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
        <a class="btn btn--small" href="<?= e(\App\Support\Auth::homeUrl()) ?>">Retour à mon espace</a>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
