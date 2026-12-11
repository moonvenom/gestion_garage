<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Panier;
use App\Models\Produit;
use App\Support\Auth;
use App\Support\View;
use Flight;

/**
 * Pages accessibles au client connecte.
 */
final class PageController
{
    public function accueil(): void
    {
        $this->requireClient();

        View::page('pages/accueil', [
            'title' => 'Accueil - MADA PIECE',
            'active' => 'accueil',
            'utilisateur' => Auth::user(),
            'produits' => Produit::all(),
            'categories' => Produit::categories(),
            'csrf' => Auth::csrfToken(),
            'breadcrumbs' => [],
        ]);
    }

    public function historique(): void
    {
        $this->requireClient();

        View::page('pages/historique', [
            'title' => 'Historique - MADA PIECE',
            'active' => 'historique',
            'utilisateur' => Auth::user(),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Historique'],
            ],
        ]);
    }

    public function panier(): void
    {
        $this->requireClient();

        $items = Panier::items(self::userId());
        $total = 0.0;

        foreach ($items as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        View::page('pages/panier', [
            'title' => 'Panier - MADA PIECE',
            'active' => '',
            'utilisateur' => Auth::user(),
            'items' => $items,
            'total' => $total,
            'csrf' => Auth::csrfToken(),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Panier'],
            ],
        ]);
    }

    public function ajouterAuPanier(): void
    {
        $this->requireClient();

        if (!Auth::csrfIsValid()) {
            Auth::flash('error', 'Votre session a expiré. Merci de réessayer.');
            Flight::redirect('/');
            return;
        }

        $pieceId = (int) (Flight::request()->data->piece_id ?? 0);
        $produit = $pieceId > 0 ? Produit::findById($pieceId) : null;

        if ($produit === null) {
            Auth::flash('error', 'Cette pièce est introuvable.');
            Flight::redirect('/');
            return;
        }

        if ((int) $produit['quantity'] < 1) {
            Auth::flash('error', 'Cette pièce est en rupture de stock.');
            Flight::redirect('/');
            return;
        }

        $quantity = max(1, (int) (Flight::request()->data->quantity ?? 1));
        Panier::add(self::userId(), $pieceId, $quantity);

        Auth::flash('success', '« ' . $produit['name'] . ' » a été ajouté à votre panier.');
        Flight::redirect('/');
    }

    public function modifierQuantite(): void
    {
        $this->requireClient();

        if (!Auth::csrfIsValid()) {
            Auth::flash('error', 'Votre session a expiré. Merci de réessayer.');
            Flight::redirect('/panier');
            return;
        }

        $pieceId = (int) (Flight::request()->data->piece_id ?? 0);
        $delta = (int) (Flight::request()->data->delta ?? 0);

        if ($pieceId > 0 && in_array($delta, [-1, 1], true)) {
            Panier::adjust(self::userId(), $pieceId, $delta);
        }

        Flight::redirect('/panier');
    }

    public function supprimerDuPanier(): void
    {
        $this->requireClient();

        if (!Auth::csrfIsValid()) {
            Auth::flash('error', 'Votre session a expiré. Merci de réessayer.');
            Flight::redirect('/panier');
            return;
        }

        $pieceId = (int) (Flight::request()->data->piece_id ?? 0);

        if ($pieceId > 0) {
            Panier::remove(self::userId(), $pieceId);
        }

        Auth::flash('success', 'La pièce a été retirée de votre panier.');
        Flight::redirect('/panier');
    }

    public function contact(): void
    {
        $this->requireClient();

        View::page('pages/contact', [
            'title' => 'Contact - MADA PIECE',
            'active' => 'contact',
            'utilisateur' => Auth::user(),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Contact'],
            ],
        ]);
    }

    public function profil(): void
    {
        Auth::requireLogin();

        $layout = Auth::isStaff() ? 'staff' : 'client';

        View::page('pages/profil', [
            'title' => 'Mon profil - MADA PIECE',
            'active' => 'profil',
            'utilisateur' => Auth::user(),
            'csrf' => Auth::csrfToken(),
            'breadcrumbs' => [
                ['label' => 'Mon profil'],
            ],
        ], $layout);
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
