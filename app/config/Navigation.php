<?php

declare(strict_types=1);

namespace App\Config;

/**
 * Entrees de navigation par role.
 *
 * role_id : 1 = admin, 2 = gestionnaire, 3 = client.
 */
final class Navigation
{
    private function __construct()
    {
    }

    /**
     * @return array<int, array{label: string, url: string, key: string}>
     */
    public static function client(): array
    {
        return [
            ['label' => 'Accueil', 'url' => '/', 'key' => 'accueil'],
            ['label' => 'Historique', 'url' => '/historique', 'key' => 'historique'],
            ['label' => 'Contact', 'url' => '/contact', 'key' => 'contact'],
        ];
    }

    /**
     * @return array<int, array{label: string, url: string, key: string, group?: string}>
     */
    public static function forRole(int $roleId): array
    {
        return match ($roleId) {
            1 => self::admin(),
            2 => self::gestionnaire(),
            default => self::client(),
        };
    }

    /**
     * @return array<int, array{label: string, url: string, key: string, group?: string}>
     */
    public static function gestionnaire(): array
    {
        return [
            ['label' => 'Tableau de bord', 'url' => '/gestion', 'key' => 'gestion', 'group' => 'Gestion'],
            ['label' => 'Commandes', 'url' => '/gestion/commandes', 'key' => 'commandes'],
            ['label' => 'Avancement', 'url' => '/gestion/avancement', 'key' => 'avancement'],
            ['label' => 'Pièces', 'url' => '/gestion/pieces', 'key' => 'pieces'],
            ['label' => 'Catégories', 'url' => '/gestion/categories', 'key' => 'categories'],
            ['label' => 'Marques et modèles', 'url' => '/gestion/vehicules', 'key' => 'vehicules'],
            ['label' => 'Clients', 'url' => '/gestion/clients', 'key' => 'clients'],
        ];
    }

    /**
     * @return array<int, array{label: string, url: string, key: string, group?: string}>
     */
    public static function admin(): array
    {
        return [
            ['label' => 'Tableau de bord', 'url' => '/admin', 'key' => 'admin', 'group' => 'Gestion'],
            ['label' => 'Commandes', 'url' => '/gestion/commandes', 'key' => 'commandes'],
            ['label' => 'Avancement', 'url' => '/gestion/avancement', 'key' => 'avancement'],
            ['label' => 'Pièces', 'url' => '/gestion/pieces', 'key' => 'pieces'],
            ['label' => 'Catégories', 'url' => '/gestion/categories', 'key' => 'categories'],
            ['label' => 'Marques et modèles', 'url' => '/gestion/vehicules', 'key' => 'vehicules'],
            ['label' => 'Clients', 'url' => '/gestion/clients', 'key' => 'clients'],
            ['label' => 'Utilisateurs', 'url' => '/admin/utilisateurs', 'key' => 'utilisateurs', 'group' => 'Administration'],
            ['label' => 'Rôles', 'url' => '/admin/roles', 'key' => 'roles'],
            ['label' => 'Journal', 'url' => '/admin/journal', 'key' => 'journal'],
        ];
    }

    public static function roleLabel(int $roleId): string
    {
        return match ($roleId) {
            1 => 'Administrateur',
            2 => 'Gestionnaire',
            3 => 'Client',
            default => 'Visiteur',
        };
    }
}
