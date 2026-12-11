<?php
$produits = $produits ?? [];
$categories = $categories ?? [];
$total = count($produits);
$csrf = $csrf ?? '';
?>
<section class="page-head">
    <p class="page-eyebrow">Bienvenue</p>
    <h1 class="titre-page">Bonjour <?= e($utilisateur['prenom']) ?></h1>
    <p class="page-desc">Recherchez une pièce, filtrez le catalogue et ajoutez vos articles au panier.</p>
</section>

<section class="catalogue" aria-labelledby="catalogue-title">
    <form class="recherche" role="search" onsubmit="return false">
        <label>
            <input
                id="catalogue-search"
                type="search"
                placeholder="Rechercher une pièce ou une référence..."
                aria-label="Rechercher un produit"
                data-catalogue-search
                autocomplete="off"
            >
            <span class="recherche__loupe" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <circle cx="20" cy="20" r="14"/>
                    <path d="M31 31l13 13"/>
                </svg>
            </span>
        </label>

        <button
            class="btn-filtre"
            type="button"
            data-filtre-toggle
            aria-controls="filtres"
            aria-expanded="true"
            aria-label="Afficher ou masquer les filtres"
        >
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true">
                <path d="M4 10h40M4 24h40M4 38h40"/>
                <circle cx="30" cy="10" r="5" fill="#ffffff"/>
                <circle cx="16" cy="24" r="5" fill="#ffffff"/>
                <circle cx="32" cy="38" r="5" fill="#ffffff"/>
            </svg>
        </button>
    </form>

    <div class="filtres ouvert" id="filtres" data-filtres>
        <label>
            Catégorie
            <select data-filtre-categorie>
                <option value="">Toutes</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>"><?= e($categorie['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Disponibilité
            <select data-filtre-stock>
                <option value="">Toutes</option>
                <option value="1">En stock</option>
                <option value="0">Épuisé</option>
            </select>
        </label>

        <label>
            Trier par
            <select data-filtre-tri>
                <option value="">Par défaut</option>
                <option value="asc">Prix croissant</option>
                <option value="desc">Prix décroissant</option>
            </select>
        </label>

        <button class="reset" type="button" data-filtre-reset>Réinitialiser</button>
    </div>

    <div class="catalogue__entete">
        <h2 class="titre-section" id="catalogue-title">Nos pièces</h2>
        <p class="catalogue__count" data-catalogue-count>
            <?= $total ?> <?= $total > 1 ? 'pièces disponibles' : 'pièce disponible' ?>
        </p>
    </div>

    <?php if ($produits === []): ?>
        <p class="catalogue__vide">Aucune pièce n'est disponible pour le moment.</p>
    <?php else: ?>
        <div class="produits" data-catalogue>
            <?php foreach ($produits as $produit): ?>
                <?php
                $enStock = (int) $produit['quantity'] > 0;
                $recherche = mb_strtolower(
                    $produit['name'] . ' ' . $produit['reference'] . ' ' . $produit['categorie'],
                    'UTF-8'
                );
                ?>
                <article
                    class="produit"
                    data-produit
                    data-categorie="<?= (int) $produit['categorie_id'] ?>"
                    data-stock="<?= $enStock ? '1' : '0' ?>"
                    data-prix="<?= e((string) (float) $produit['price']) ?>"
                    data-search="<?= e($recherche) ?>"
                >
                    <div class="produit__visuel">
                        <?php if (!empty($produit['image'])): ?>
                            <img
                                src="<?= e($produit['image']) ?>"
                                alt="<?= e($produit['name']) ?>"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <span class="produit__placeholder" aria-hidden="true">
                                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M24 6l4 3 5-1 2 5 4 3-2 5 2 5-4 3-2 5-5-1-4 3-4-3-5 1-2-5-4-3 2-5-2-5 4-3 2-5 5 1z"/>
                                    <circle cx="24" cy="24" r="6"/>
                                </svg>
                            </span>
                        <?php endif; ?>
                        <span class="produit__categorie"><?= e($produit['categorie']) ?></span>
                    </div>

                    <div class="produit__corps">
                        <h3 class="produit__nom"><?= e($produit['name']) ?></h3>
                        <p class="produit__ref">Réf. <?= e($produit['reference']) ?></p>
                        <p class="produit__desc"><?= e($produit['description'] ?? '') ?></p>

                        <div class="produit__pied">
                            <span class="produit__prix"><?= e(number_format((float) $produit['price'], 0, ',', ' ')) ?> Ar</span>
                            <span class="produit__stock<?= $enStock ? '' : ' produit__stock--rupture' ?>">
                                <?= $enStock ? 'En stock' : 'Épuisé' ?>
                            </span>
                        </div>

                        <form method="post" action="/panier/ajouter" class="produit__form">
                            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="piece_id" value="<?= (int) $produit['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button class="produit__acheter" type="submit"<?= $enStock ? '' : ' disabled' ?>>
                                Ajouter au panier
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="catalogue__vide" data-catalogue-empty hidden>
            Aucun produit ne correspond à votre recherche.
        </p>
    <?php endif; ?>

    <p class="catalogue__note">
        La recherche par marque et modèle sera disponible prochainement.
    </p>
</section>

<script src="/assets/js/catalogue.js" defer></script>
