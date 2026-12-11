<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

/**
 * Acces aux donnees des produits (table piece).
 */
final class Produit
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return Database::get()
            ->query(
                'SELECT p.id, p.reference, p.name, p.description, p.price, p.quantity, p.image,
                        p.categorie_id, c.name AS categorie
                 FROM piece p
                 INNER JOIN categorie c ON c.id = p.categorie_id
                 ORDER BY c.id, p.name'
            )
            ->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array
    {
        $statement = Database::get()->prepare(
            'SELECT p.id, p.reference, p.name, p.price, p.quantity, p.image,
                    p.categorie_id, c.name AS categorie
             FROM piece p
             INNER JOIN categorie c ON c.id = p.categorie_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $statement->execute([':id' => $id]);
        $produit = $statement->fetch();

        return $produit === false ? null : $produit;
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    public static function categories(): array
    {
        return Database::get()
            ->query('SELECT id, name FROM categorie ORDER BY id')
            ->fetchAll();
    }
}
