<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Auth;
use App\Support\View;

/**
 * Espace administrateur.
 */
final class AdminController
{
    public function dashboard(): void
    {
        Auth::requireRole([1]);

        $this->render(
            'Tableau de bord administrateur',
            'admin',
            'Vue d\'ensemble de l\'application et acces rapide aux fonctions d\'administration.',
            [['label' => 'Administration']]
        );
    }

    public function utilisateurs(): void
    {
        $this->render(
            'Utilisateurs',
            'utilisateurs',
            'Liste des comptes, modification des informations et gestion des acces.',
            [['label' => 'Administration', 'url' => '/admin'], ['label' => 'Utilisateurs']]
        );
    }

    public function roles(): void
    {
        $this->render(
            'Rôles',
            'roles',
            'Attribution et modification des rôles des utilisateurs.',
            [['label' => 'Administration', 'url' => '/admin'], ['label' => 'Rôles']]
        );
    }

    public function journal(): void
    {
        $this->render(
            'Journal',
            'journal',
            'Historique des actions sensibles effectuees dans l\'application.',
            [['label' => 'Administration', 'url' => '/admin'], ['label' => 'Journal']]
        );
    }

    /**
     * @param array<int, array{label: string, url?: string}> $breadcrumbs
     */
    private function render(string $pageTitle, string $active, string $description, array $breadcrumbs): void
    {
        Auth::requireRole([1]);

        View::page('pages/placeholder', [
            'title' => $pageTitle . ' - MADA PIECE',
            'pageTitle' => $pageTitle,
            'description' => $description,
            'active' => $active,
            'breadcrumbs' => $breadcrumbs,
            'backUrl' => '/admin',
            'backLabel' => 'Retour au tableau de bord',
        ], 'staff');
    }
}
