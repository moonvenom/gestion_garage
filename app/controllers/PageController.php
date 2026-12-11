<?php

declare(strict_types=1);

namespace App\Controllers;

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

        View::page('pages/panier', [
            'title' => 'Panier - MADA PIECE',
            'active' => '',
            'utilisateur' => Auth::user(),
            'breadcrumbs' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Panier'],
            ],
        ]);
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
}
