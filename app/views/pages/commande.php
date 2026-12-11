<?php
$items = $items ?? [];
$lieux = $lieux ?? [];
$sousTotal = (float) ($sousTotal ?? 0);
$csrf = $csrf ?? '';
$fraisInitial = $lieux === [] ? 0.0 : (float) $lieux[0]['frais'];
?>
<section class="page-head">
    <p class="page-eyebrow">Commande</p>
    <h1 class="titre-page">Valider ma commande</h1>
    <p class="page-desc">Choisissez votre lieu de livraison, vérifiez le total puis confirmez votre commande.</p>
</section>

<div class="checkout" data-checkout data-sous-total="<?= e((string) $sousTotal) ?>">
    <form class="checkout__form" method="post" action="/commande">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">

        <div class="checkout__bloc">
            <h2>Lieu de livraison</h2>

            <label class="field" for="lieu-id">
                <span class="field__label">Zone de livraison</span>
                <select class="champ champ--select" id="lieu-id" name="lieu_id" data-lieu-select required>
                    <?php foreach ($lieux as $lieu): ?>
                        <option value="<?= (int) $lieu['id'] ?>" data-frais="<?= e((string) (float) $lieu['frais']) ?>">
                            <?= e($lieu['name']) ?> — <?= (int) $lieu['distance'] ?> km — <?= e(ariary((float) $lieu['frais'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <p class="checkout__hint">
                La date de livraison est estimée selon la distance : +2 jours pour Antananarivo, +5 jours pour les autres zones.
            </p>
        </div>

        <div class="checkout__bloc">
            <h2>Paiement</h2>
            <p class="checkout__paiement">Paiement à la livraison (espèces)</p>
            <p class="checkout__hint">Aucun paiement n'est demandé en ligne.</p>
        </div>

        <button class="btn-rouge" type="submit">Confirmer la commande</button>
        <a class="checkout__retour" href="/panier">Retour au panier</a>
    </form>

    <aside class="checkout__recap" aria-label="Récapitulatif de la commande">
        <h2>Votre commande</h2>

        <ul class="checkout__lignes">
            <?php foreach ($items as $item): ?>
                <li>
                    <span>
                        <?= e($item['name']) ?>
                        <small>× <?= (int) $item['quantity'] ?></small>
                    </span>
                    <strong>
                        <?= e(ariary((float) $item['price'] * (int) $item['quantity'])) ?>
                    </strong>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="checkout__total">
            <span>Sous-total</span>
            <span data-sous-total><?= e(ariary($sousTotal)) ?></span>
        </div>

        <div class="checkout__total">
            <span>Livraison</span>
            <span data-livraison><?= e(ariary($fraisInitial)) ?></span>
        </div>

        <div class="checkout__total checkout__total--grand">
            <span>Total</span>
            <strong data-total><?= e(ariary($sousTotal + $fraisInitial)) ?></strong>
        </div>
    </aside>
</div>

<script src="/assets/js/commande.js" defer></script>
