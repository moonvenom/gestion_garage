<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

/**
 * Acces aux lieux de livraison.
 */
final class Lieu
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return Database::get()
            ->query('SELECT id, name, distance, frais FROM lieu ORDER BY id')
            ->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(int $id): ?array
    {
        $statement = Database::get()->prepare(
            'SELECT id, name, distance, frais FROM lieu WHERE id = :id LIMIT 1'
        );
        $statement->execute([':id' => $id]);
        $lieu = $statement->fetch();

        return $lieu === false ? null : $lieu;
    }
}
