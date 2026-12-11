<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Auth;
use App\Support\View;

/**
 * Espace gestionnaire (egalement accessible a l'administrateur).
 */
final class GestionController
{
    public function dashboard(): void
    {
        Auth::requireRole([1, 2]);

        $this->render(
            'Tableau de bord',
            'gestion',
            'Vue d\'ensemble des commandes, du chiffre d\'affaires et de l\'activite du magasin.',
            [['label' => 'Tableau de bord']]
        );
    }

    public function commandes(): void
    {
        $this->render(
            'Commandes',
            'commandes',
            'Validation, suivi et detail des commandes clients.',
            [['label' => 'Tableau de bord', 'url' => '/gestion'], ['label' => 'Commandes']]
        );
    }

    public function avancement(): void
    {
        $this->render(
            'Avancement',
            'avancement',
            'Suivi de l\'avancement des commandes et des livraisons.',
            [['label' => 'Tableau de bord', 'url' => '/gestion'], ['label' => 'Avancement']]
        );
    }

    public function pieces(): void
    {
        $this->render(
            'Pièces',
            'pieces',
            'Ajout, modification, suppression et gestion du stock des pièces automobiles.',
            [['label' => 'Tableau de bord', 'url' => '/gestion'], ['label' => 'Pièces']]
        );
    }

    public function categories(): void
    {
        $this->render(
            'Catégories',
            'categories',
            'Gestion des catégories de pièces automobiles.',
            [['label' => 'Tableau de bord', 'url' => '/gestion'], ['label' => 'Catégories']]
        );
    }

    public function vehicules(): void
    {
        $this->render(
            'Marques et modèles',
            'vehicules',
            'Gestion des marques et des modèles de véhicules compatibles.',
            [['label' => 'Tableau de bord', 'url' => '/gestion'], ['label' => 'Marques et modèles']]
        );
    }

    public function clients(): void
    {
        $this->render(
            'Clients',
            'clients',
            'Liste des clients, details et historique de leurs commandes.',
            [['label' => 'Tableau de bord', 'url' => '/gestion'], ['label' => 'Clients']]
        );
    }

    /**
     * @param array<int, array{label: string, url?: string}> $breadcrumbs
     */
    private function render(string $pageTitle, string $active, string $description, array $breadcrumbs): void
    {
        Auth::requireRole([1, 2]);

        View::page('pages/placeholder', [
            'title' => $pageTitle . ' - MADA PIECE',
            'pageTitle' => $pageTitle,
            'description' => $description,
            'active' => $active,
            'breadcrumbs' => $breadcrumbs,
            'backUrl' => '/gestion',
            'backLabel' => 'Retour au tableau de bord',
        ], 'staff');
    }
}
