<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Commande;
use App\Models\Lieu;
use App\Models\Panier;
use App\Support\Auth;
use App\Support\View;
use Flight;
use RuntimeException;

/**
 * Validation des commandes et historique client.
 */
final class CommandeController
{
    public function showCheckout(): void
    {
        $this->requireClient();

        $items = Panier::items(self::userId());

        if ($items === []) {
            Auth::flash('info', 'Votre panier est vide.');
            Flight::redirect('/panier');
            return;
        }

        $sousTotal = 0.0;

        foreach ($items as $item) {
            $sousTotal += (float) $item['price'] * (int) $item['quantity'];
        }

        View::page('pages/commande', [
            'title' => 'Valider ma commande - MADA PIECE',
            'active' => '',
            'utilisateur' => Auth::user(),
            'items' => $items,
            'lieux' => Lieu::all(),
            'sousTotal' => $sousTotal,
            'csrf' => Auth::csrfToken(),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Panier', 'url' => '/panier'],
                ['label' => 'Commande'],
            ],
        ]);
    }

    public function store(): void
    {
        $this->requireClient();

        if (!Auth::csrfIsValid()) {
            Auth::flash('error', 'Votre session a expiré. Merci de réessayer.');
            Flight::redirect('/panier');
            return;
        }

        $lieuId = (int) (Flight::request()->data->lieu_id ?? 0);
        $lieu = Lieu::find($lieuId);

        if ($lieu === null) {
            Auth::flash('error', 'Veuillez choisir un lieu de livraison.');
            Flight::redirect('/commande');
            return;
        }

        $items = Panier::items(self::userId());

        if ($items === []) {
            Auth::flash('info', 'Votre panier est vide.');
            Flight::redirect('/panier');
            return;
        }

        try {
            $commandeId = Commande::createFromCart(self::userId(), $items, $lieu);
        } catch (RuntimeException $exception) {
            Auth::flash('error', $exception->getMessage());
            Flight::redirect('/panier');
            return;
        }

        Auth::flash('success', 'Votre commande a bien été enregistrée.');
        Flight::redirect('/historique/commande/' . $commandeId);
    }

    public function historique(): void
    {
        $this->requireClient();

        View::page('pages/historique', [
            'title' => 'Historique - MADA PIECE',
            'active' => 'historique',
            'utilisateur' => Auth::user(),
            'commandes' => Commande::forUser(self::userId()),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Historique'],
            ],
        ]);
    }

    public function detail(string $id): void
    {
        $this->requireClient();

        $commandeId = (int) $id;
        $commande = $commandeId > 0
            ? Commande::detailForUser(self::userId(), $commandeId)
            : null;

        if ($commande === null) {
            Flight::response()->status(404);
            Flight::render('errors/404', [
                'title' => 'Commande introuvable - MADA PIECE',
                'bodyClass' => 'page-home',
            ]);
            return;
        }

        View::page('pages/commande_detail', [
            'title' => 'Commande CMD-' . str_pad((string) $commande['id'], 6, '0', STR_PAD_LEFT) . ' - MADA PIECE',
            'active' => 'historique',
            'utilisateur' => Auth::user(),
            'commande' => $commande,
            'csrf' => Auth::csrfToken(),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Historique', 'url' => '/historique'],
                ['label' => 'Commande CMD-' . str_pad((string) $commande['id'], 6, '0', STR_PAD_LEFT)],
            ],
        ]);
    }

    public function cancel(string $id): void
    {
        $this->requireClient();

        $commandeId = (int) $id;

        if (!Auth::csrfIsValid()) {
            Auth::flash('error', 'Votre session a expiré. Merci de réessayer.');
            Flight::redirect('/historique/commande/' . $commandeId);
            return;
        }

        if (Commande::cancel(self::userId(), $commandeId)) {
            Auth::flash('success', 'Votre commande a été annulée et le stock a été restitué.');
        } else {
            Auth::flash('error', 'Cette commande ne peut plus être annulée.');
        }

        Flight::redirect('/historique/commande/' . $commandeId);
    }

    private function requireClient(): void
    {
        Auth::requireLogin();

        if (!Auth::isClient()) {
            Flight::redirect(Auth::homeUrl());
            exit;
        }
    }

    private static function userId(): int
    {
        return (int) (Auth::user()['id'] ?? 0);
    }
}
