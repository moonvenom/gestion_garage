<?php
$items = $items ?? [];
$total = (float) ($total ?? 0);
$csrf = $csrf ?? '';
$nombreArticles = 0;

foreach ($items as $item) {
    $nombreArticles += (int) $item['quantity'];
}
?>
<section class="page-head">
    <h1 class="titre-page">Mon panier</h1>
    <p class="page-desc">Vérifiez vos pièces, ajustez les quantités puis validez votre commande.</p>
</section>

<?php if ($items === []): ?>
    <div class="placeholder">
        <div class="placeholder__icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 5h7l5 24h24l5-17H11"/>
                <circle cx="18" cy="39" r="3"/>
                <circle cx="35" cy="39" r="3"/>
            </svg>
        </div>
        <h2>Votre panier est vide</h2>
        <p>Parcourez le catalogue et ajoutez les pièces qui vous intéressent.</p>
        <a class="btn-contour" href="/">Voir les produits</a>
    </div>
<?php else: ?>
    <div class="panier">
        <div class="panier__lignes">
            <?php foreach ($items as $item): ?>
                <?php
                $quantite = (int) $item['quantity'];
                $prixUnitaire = (float) $item['price'];
                $ligneTotal = $prixUnitaire * $quantite;
                $stock = (int) $item['stock'];
                ?>
                <article class="ligne-panier">
                    <div class="ligne-panier__visuel">
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <span class="produit__placeholder" aria-hidden="true">
                                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M24 6l4 3 5-1 2 5 4 3-2 5 2 5-4 3-2 5-5-1-4 3-4-3-5 1-2-5-4-3 2-5-2-5 4-3 2-5 5 1z"/>
                                    <circle cx="24" cy="24" r="6"/>
                                </svg>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="ligne-panier__infos">
                        <span class="ligne-panier__cat"><?= e($item['categorie']) ?></span>
                        <h3><?= e($item['name']) ?></h3>
                        <p class="ligne-panier__ref">Réf. <?= e($item['reference']) ?></p>
                        <p class="ligne-panier__prix"><?= e(number_format($prixUnitaire, 0, ',', ' ')) ?> Ar / unité</p>
                    </div>

                    <div class="ligne-panier__actions">
                        <div class="qte">
                            <form method="post" action="/panier/quantite">
                                <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="piece_id" value="<?= (int) $item['id'] ?>">
                                <input type="hidden" name="delta" value="-1">
                                <button type="submit" aria-label="Diminuer la quantité">−</button>
                            </form>

                            <strong><?= $quantite ?></strong>

                            <form method="post" action="/panier/quantite">
                                <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="piece_id" value="<?= (int) $item['id'] ?>">
                                <input type="hidden" name="delta" value="1">
                                <button type="submit" aria-label="Augmenter la quantité"<?= $quantite >= $stock ? ' disabled' : '' ?>>+</button>
                            </form>
                        </div>

                        <strong class="ligne-panier__total">
                            <?= e(number_format($ligneTotal, 0, ',', ' ')) ?> Ar
                        </strong>

                        <form method="post" action="/panier/supprimer">
                            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="piece_id" value="<?= (int) $item['id'] ?>">
                            <button class="suppr" type="submit">Retirer</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <aside class="panier__recap" aria-label="Récapitulatif du panier">
            <h2>Récapitulatif</h2>

            <div class="panier__ligne">
                <span>Articles</span>
                <span><?= $nombreArticles ?></span>
            </div>

            <div class="panier__total">
                <span>Total</span>
                <strong><?= e(number_format($total, 0, ',', ' ')) ?> Ar</strong>
            </div>

            <a class="btn-rouge" href="/commande">Passer la commande</a>
            <p class="panier__note">Paiement à la livraison. Les frais de livraison sont ajoutés à l'étape suivante.</p>
        </aside>
    </div>
<?php endif; ?>
