<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Acces aux donnees de la table utilisateur.
 */
final class Utilisateur
{
    /**
     * @return array<string, mixed>|null
     */
    public static function findByEmail(string $email): ?array
    {
        $statement = Database::get()->prepare(
            'SELECT id, email, password, prenom, number, role_id
             FROM utilisateur
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute([':email' => $email]);

        $utilisateur = $statement->fetch();

        return $utilisateur === false ? null : $utilisateur;
    }

    public static function emailExists(string $email): bool
    {
        $statement = Database::get()->prepare(
            'SELECT 1 FROM utilisateur WHERE email = :email LIMIT 1'
        );
        $statement->execute([':email' => $email]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Cree un utilisateur avec le role « client » et retourne son identifiant.
     */
    public static function create(string $email, string $prenom, string $passwordHash): int
    {
        $pdo = Database::get();
        $statement = $pdo->prepare(
            'INSERT INTO utilisateur (email, password, prenom, role_id)
             VALUES (:email, :password, :prenom, (SELECT id FROM role WHERE name = :role LIMIT 1))'
        );
        $statement->execute([
            ':email' => $email,
            ':password' => $passwordHash,
            ':prenom' => $prenom,
            ':role' => 'client',
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function verifyPassword(string $password, string $passwordHash): bool
    {
        return password_verify($password, $passwordHash);
    }
}
