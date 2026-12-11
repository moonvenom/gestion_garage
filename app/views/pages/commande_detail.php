<?php

use App\Models\Commande;

$commande = $commande ?? [];
$lignes = $commande['lignes'] ?? [];
$livraison = $commande['livraison'] ?? null;
$paiement = $commande['paiement'] ?? null;
$facture = $commande['facture'] ?? null;
$historique = $commande['historique'] ?? [];
$csrf = $csrf ?? '';
$numero = 'CMD-' . str_pad((string) ($commande['id'] ?? 0), 6, '0', STR_PAD_LEFT);
$numeroFacture = 'FAC-' . str_pad((string) ($commande['id'] ?? 0), 6, '0', STR_PAD_LEFT);
$statut = (string) ($commande['status'] ?? 'en attente');
$sousTotal = 0.0;

foreach ($lignes as $ligne) {
    $sousTotal += (float) $ligne['prix_unitaire'] * (int) $ligne['quantity'];
}

$frais = $livraison === null ? 0.0 : (float) $livraison['frais'];
?>
<section class="page-head commande-entete">
    <div>
        <p class="page-eyebrow">Commande</p>
        <h1 class="titre-page"><?= e($numero) ?></h1>
        <p class="page-desc">
            Passée le <?= e(date_fr((string) $commande['date_commande'], true)) ?>
            · Livraison : <?= e((string) $commande['lieu']) ?>
        </p>
    </div>

    <span class="statut statut--grand <?= e(Commande::statusClass($statut)) ?>">
        <?= e(Commande::statusLabel($statut)) ?>
    </span>
</section>

<div class="commande-detail">
    <div class="commande-detail__principal">
        <section class="bloc">
            <h2>Articles commandés</h2>

            <ul class="detail-lignes">
                <?php foreach ($lignes as $ligne): ?>
                    <li class="detail-ligne">
                        <div class="detail-ligne__visuel">
                            <?php if (!empty($ligne['image'])): ?>
                                <img src="<?= e($ligne['image']) ?>" alt="<?= e($ligne['name']) ?>" loading="lazy">
                            <?php else: ?>
                                <span class="produit__placeholder" aria-hidden="true">
                                    <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M24 6l4 3 5-1 2 5 4 3-2 5 2 5-4 3-2 5-5-1-4 3-4-3-5 1-2-5-4-3 2-5-2-5 4-3 2-5 5 1z"/>
                                        <circle cx="24" cy="24" r="6"/>
                                    </svg>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="detail-ligne__infos">
                            <h3><?= e($ligne['name']) ?></h3>
                            <p>Réf. <?= e($ligne['reference']) ?></p>
                            <p><?= e(ariary((float) $ligne['prix_unitaire'])) ?> × <?= (int) $ligne['quantity'] ?></p>
                        </div>

                        <strong class="detail-ligne__total">
                            <?= e(ariary((float) $ligne['prix_unitaire'] * (int) $ligne['quantity'])) ?>
                        </strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="bloc">
            <h2>Livraison</h2>

            <dl class="detail-infos">
                <div>
                    <dt>Zone</dt>
                    <dd><?= e((string) $commande['lieu']) ?></dd>
                </div>
                <div>
                    <dt>Frais</dt>
                    <dd><?= e(ariary($frais)) ?></dd>
                </div>
                <div>
                    <dt>Date estimée</dt>
                    <dd><?= e(date_fr($livraison['date_livraison'] ?? null)) ?></dd>
                </div>
                <div>
                    <dt>Statut</dt>
                    <dd><?= e(ucfirst((string) ($livraison['status'] ?? 'en attente'))) ?></dd>
                </div>
            </dl>
        </section>

        <?php if ($historique !== []): ?>
            <section class="bloc">
                <h2>Suivi de la commande</h2>

                <ol class="timeline">
                    <?php foreach ($historique as $etape): ?>
                        <li>
                            <span><?= e($etape['action']) ?></span>
                            <time datetime="<?= e((string) $etape['date_action']) ?>">
                                <?= e(date_fr((string) $etape['date_action'], true)) ?>
                            </time>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
    </div>

    <aside class="commande-detail__recap">
        <h2>Récapitulatif</h2>

        <div class="checkout__total">
            <span>Sous-total</span>
            <span><?= e(ariary($sousTotal)) ?></span>
        </div>

        <div class="checkout__total">
            <span>Livraison</span>
            <span><?= e(ariary($frais)) ?></span>
        </div>

        <div class="checkout__total checkout__total--grand">
            <span>Total</span>
            <strong><?= e(ariary((float) $commande['total'])) ?></strong>
        </div>

        <div class="detail-bloc">
            <h3>Paiement</h3>
            <p>
                <?php if ($paiement !== null && $paiement['status'] === 'payé'): ?>
                    Payé<?= !empty($paiement['date_paiement']) ? ' le ' . e(date_fr((string) $paiement['date_paiement'])) : '' ?>
                <?php else: ?>
                    Non payé — règlement à la livraison
                <?php endif; ?>
            </p>
        </div>

        <div class="detail-bloc">
            <h3>Facture</h3>
            <p>
                <?= e($numeroFacture) ?>
                <?php if ($facture !== null): ?>
                    · <?= e(date_fr((string) $facture['date_facture'])) ?>
                    <br><?= e(ariary((float) $facture['montant_total'])) ?>
                <?php endif; ?>
            </p>
        </div>

        <button class="btn-contour commande-imprimer" type="button" onclick="window.print()">
            Imprimer la facture
        </button>

        <?php if ($statut === 'en attente'): ?>
            <form
                method="post"
                action="/historique/commande/<?= (int) $commande['id'] ?>/annuler"
                onsubmit="return confirm('Annuler définitivement cette commande ? Le stock sera restitué.');"
            >
                <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                <button class="commande-annuler" type="submit">Annuler la commande</button>
            </form>
        <?php endif; ?>
    </aside>
</div>
