<?php
$bodyClass = 'page-auth';
require __DIR__ . '/../partials/head.php';
$emailError = $errors['email'] ?? '';
$globalError = $errors['global'] ?? '';
$emailValue = $old['email'] ?? '';
?>
<main class="auth">
    <?php require __DIR__ . '/../partials/hero.php'; ?>

    <section class="auth__panel">
        <h1 class="auth__title">Bienvenue</h1>

        <?php require __DIR__ . '/../partials/flash.php'; ?>

        <?php if ($globalError !== ''): ?>
            <div class="alert alert--error" role="alert"><?= e($globalError) ?></div>
        <?php endif; ?>

        <form class="auth__form" method="post" action="/login" novalidate>
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">

            <div class="field">
                <label class="sr-only" for="email">Email</label>
                <input
                    class="field__input<?= $emailError !== '' ? ' field__input--invalid' : '' ?>"
                    id="email"
                    type="email"
                    name="email"
                    placeholder="Email"
                    value="<?= e($emailValue) ?>"
                    autocomplete="email"
                    aria-invalid="<?= $emailError !== '' ? 'true' : 'false' ?>"
                    <?= $emailError !== '' ? 'aria-describedby="email-error"' : '' ?>
                    required
                    autofocus
                >
                <?php if ($emailError !== ''): ?>
                    <p class="field__error" id="email-error"><?= e($emailError) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label class="sr-only" for="password">Mot de passe</label>
                <input
                    class="field__input"
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Mot de passe"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button class="btn" type="submit">Se connecter</button>

            <a class="auth__link" href="/register">Créer un compte</a>
        </form>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
