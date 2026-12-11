<?php
$bodyClass = 'page-home';
require __DIR__ . '/../partials/head.php';
?>
<header class="home__header">
    <a class="home__brand" href="/">MADA PIECE</a>
</header>

<main class="home__main">
    <section class="home__card">
        <p class="error-code">500</p>
        <h1>Une erreur est survenue</h1>
        <p>Le service est momentanément indisponible. Merci de réessayer plus tard.</p>
        <a class="btn btn--small" href="/">Retour à l'accueil</a>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
