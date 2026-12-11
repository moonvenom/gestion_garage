<?php

use App\Models\Commande;

$commandes = $commandes ?? [];
?>
<section class="page-head">
    <h1 class="titre-page">Historique des commandes</h1>
    <p class="page-desc">Retrouvez vos commandes passées, leur statut et le détail de chaque livraison.</p>
</section>

<?php if ($commandes === []): ?>
    <div class="placeholder">
        <div class="placeholder__icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 6h28v36l-5-3-4 3-5-3-5 3-4-3-5 3z"/>
                <path d="M16 16h16M16 24h16M16 32h10"/>
            </svg>
        </div>
        <h2>Aucune commande pour le moment</h2>
        <p>Vos commandes apparaîtront ici dès que vous aurez validé votre panier.</p>
        <a class="btn-contour" href="/">Voir les produits</a>
    </div>
<?php else: ?>
    <div class="commandes">
        <?php foreach ($commandes as $commande): ?>
            <?php
            $numero = 'CMD-' . str_pad((string) $commande['id'], 6, '0', STR_PAD_LEFT);
            $statut = (string) $commande['status'];
            ?>
            <article class="commande-carte">
                <header class="commande-carte__entete">
                    <div class="commande-carte__identite">
                        <span class="commande-carte__numero"><?= e($numero) ?></span>
                        <span class="statut <?= e(Commande::statusClass($statut)) ?>">
                            <?= e(Commande::statusLabel($statut)) ?>
                        </span>
                    </div>
                    <time class="commande-carte__date" datetime="<?= e((string) $commande['date_commande']) ?>">
                        <?= e(date_fr((string) $commande['date_commande'], true)) ?>
                    </time>
                </header>

                <dl class="commande-carte__meta">
                    <div>
                        <dt>Articles</dt>
                        <dd><?= (int) $commande['articles'] ?></dd>
                    </div>
                    <div>
                        <dt>Livraison</dt>
                        <dd><?= e((string) $commande['lieu']) ?></dd>
                    </div>
                    <div>
                        <dt>Total</dt>
                        <dd class="commande-carte__total"><?= e(ariary((float) $commande['total'])) ?></dd>
                    </div>
                </dl>

                <a class="btn-contour btn-contour--petit" href="/historique/commande/<?= (int) $commande['id'] ?>">
                    Voir le détail
                </a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
