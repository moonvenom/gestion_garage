<section class="page-head">
    <p class="page-eyebrow">Bienvenue</p>
    <h1 class="titre-page">Bonjour <?= e($utilisateur['prenom']) ?></h1>
    <p class="page-desc">Retrouvez vos commandes, votre panier et les pièces disponibles pour votre véhicule.</p>
</section>

<div class="quick-links">
    <a class="quick-card" href="/historique">
        <span class="quick-card__title">Historique</span>
        <span class="quick-card__text">Consulter vos anciennes commandes et vos factures.</span>
    </a>
    <a class="quick-card" href="/panier">
        <span class="quick-card__title">Panier</span>
        <span class="quick-card__text">Vérifier les pièces sélectionnées avant de commander.</span>
    </a>
    <a class="quick-card" href="/contact">
        <span class="quick-card__title">Contact</span>
        <span class="quick-card__text">Une question ? Retrouvez les coordonnées du magasin.</span>
    </a>
</div>

<div class="placeholder">
    <div class="placeholder__icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
            <circle cx="20" cy="20" r="14"/>
            <path d="M31 31l13 13"/>
        </svg>
    </div>
    <h2>Le catalogue arrive prochainement</h2>
    <p>La recherche par marque, modèle et catégorie ainsi que l'ajout au panier seront disponibles dans la prochaine étape.</p>
    <a class="btn-contour" href="/contact">Contacter le magasin</a>
</div>
