<?php
$bodyClass = 'page-auth';
require __DIR__ . '/../partials/head.php';
$emailError = $errors['email'] ?? '';
$prenomError = $errors['prenom'] ?? '';
$passwordError = $errors['password'] ?? '';
$passwordConfirmError = $errors['password_confirm'] ?? '';
$globalError = $errors['global'] ?? '';
$emailValue = $old['email'] ?? '';
$prenomValue = $old['prenom'] ?? '';
?>
<main class="auth">
    <?php require __DIR__ . '/../partials/hero.php'; ?>

    <section class="auth__panel">
        <h1 class="sr-only">Créer un compte</h1>

        <?php require __DIR__ . '/../partials/flash.php'; ?>

        <?php if ($globalError !== ''): ?>
            <div class="alert alert--error" role="alert"><?= e($globalError) ?></div>
        <?php endif; ?>

        <form class="auth__form" method="post" action="/register" novalidate>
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
                <label class="sr-only" for="prenom">Prénom</label>
                <input
                    class="field__input<?= $prenomError !== '' ? ' field__input--invalid' : '' ?>"
                    id="prenom"
                    type="text"
                    name="prenom"
                    placeholder="Prénom"
                    value="<?= e($prenomValue) ?>"
                    autocomplete="given-name"
                    aria-invalid="<?= $prenomError !== '' ? 'true' : 'false' ?>"
                    <?= $prenomError !== '' ? 'aria-describedby="prenom-error"' : '' ?>
                    required
                >
                <?php if ($prenomError !== ''): ?>
                    <p class="field__error" id="prenom-error"><?= e($prenomError) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label class="sr-only" for="password">Mot de passe</label>
                <input
                    class="field__input<?= $passwordError !== '' ? ' field__input--invalid' : '' ?>"
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Mot de passe"
                    autocomplete="new-password"
                    aria-invalid="<?= $passwordError !== '' ? 'true' : 'false' ?>"
                    <?= $passwordError !== '' ? 'aria-describedby="password-error"' : '' ?>
                    required
                >
                <?php if ($passwordError !== ''): ?>
                    <p class="field__error" id="password-error"><?= e($passwordError) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label class="sr-only" for="password_confirm">Confirmer le mot de passe</label>
                <input
                    class="field__input<?= $passwordConfirmError !== '' ? ' field__input--invalid' : '' ?>"
                    id="password_confirm"
                    type="password"
                    name="password_confirm"
                    placeholder="Confirmer le mot de passe"
                    autocomplete="new-password"
                    aria-invalid="<?= $passwordConfirmError !== '' ? 'true' : 'false' ?>"
                    <?= $passwordConfirmError !== '' ? 'aria-describedby="password-confirm-error"' : '' ?>
                    required
                >
                <?php if ($passwordConfirmError !== ''): ?>
                    <p class="field__error" id="password-confirm-error"><?= e($passwordConfirmError) ?></p>
                <?php endif; ?>
            </div>

            <button class="btn" type="submit">Créer le compte</button>

            <a class="auth__link" href="/login">Retour</a>
        </form>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
