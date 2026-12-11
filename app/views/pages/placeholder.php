<section class="page-head">
    <h1 class="titre-page"><?= e($pageTitle) ?></h1>
    <p class="page-desc"><?= e($description) ?></p>
</section>

<div class="placeholder">
    <div class="placeholder__icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="7" y="7" width="34" height="34" rx="7"/>
            <path d="M17 17h14M17 24h14M17 31h9"/>
        </svg>
    </div>
    <h2>Section en préparation</h2>
    <p>Cette partie sera disponible prochainement.</p>
    <a class="btn-contour" href="<?= e($backUrl ?? '/') ?>"><?= e($backLabel ?? 'Retour') ?></a>
</div>
