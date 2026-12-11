<?php
$bodyClass = 'page-home';
require __DIR__ . '/../partials/head.php';
?>
<header class="home__header">
    <a class="home__brand" href="/">MADA PIECE</a>
</header>

<main class="home__main">
    <section class="home__card">
        <p class="error-code">404</p>
        <h1>Page introuvable</h1>
        <p>La page demandée n'existe pas ou a été déplacée.</p>
        <a class="btn btn--small" href="/">Retour à l'accueil</a>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
