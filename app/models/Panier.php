<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

/**
 * Gestion du panier persistant d'un utilisateur (tables panier / ligne_panier).
 */
final class Panier
{
    private static function panierId(int $userId, bool $create = false): ?int
    {
        $pdo = Database::get();

        $statement = $pdo->prepare('SELECT id FROM panier WHERE user_id = :user LIMIT 1');
        $statement->execute([':user' => $userId]);
        $id = $statement->fetchColumn();

        if ($id !== false) {
            return (int) $id;
        }

        if (!$create) {
            return null;
        }

        $insert = $pdo->prepare('INSERT INTO panier (user_id) VALUES (:user)');
        $insert->execute([':user' => $userId]);

        return (int) $pdo->lastInsertId();
    }

    public static function add(int $userId, int $pieceId, int $quantity = 1): void
    {
        $pdo = Database::get();

        $stockStatement = $pdo->prepare('SELECT quantity FROM piece WHERE id = :piece LIMIT 1');
        $stockStatement->execute([':piece' => $pieceId]);
        $stock = $stockStatement->fetchColumn();

        if ($stock === false || (int) $stock <= 0) {
            return;
        }

        $panierId = self::panierId($userId, true);

        $existing = $pdo->prepare(
            'SELECT quantity FROM ligne_panier
             WHERE panier_id = :panier AND piece_id = :piece
             LIMIT 1'
        );
        $existing->execute([':panier' => $panierId, ':piece' => $pieceId]);
        $current = $existing->fetchColumn();
        $newQuantity = min((int) $stock, ($current === false ? 0 : (int) $current) + max(1, $quantity));

        $upsert = $pdo->prepare(
            'INSERT INTO ligne_panier (panier_id, piece_id, quantity)
             VALUES (:panier, :piece, :quantity)
             ON CONFLICT(panier_id, piece_id)
             DO UPDATE SET quantity = excluded.quantity'
        );
        $upsert->execute([
            ':panier' => $panierId,
            ':piece' => $pieceId,
            ':quantity' => $newQuantity,
        ]);
    }

    public static function adjust(int $userId, int $pieceId, int $delta): void
    {
        $panierId = self::panierId($userId);

        if ($panierId === null) {
            return;
        }

        $pdo = Database::get();

        $statement = $pdo->prepare(
            'SELECT lp.quantity, p.quantity AS stock
             FROM ligne_panier lp
             INNER JOIN piece p ON p.id = lp.piece_id
             WHERE lp.panier_id = :panier AND lp.piece_id = :piece
             LIMIT 1'
        );
        $statement->execute([':panier' => $panierId, ':piece' => $pieceId]);
        $ligne = $statement->fetch();

        if ($ligne === false) {
            return;
        }

        $newQuantity = (int) $ligne['quantity'] + $delta;

        if ($newQuantity < 1) {
            self::remove($userId, $pieceId);
            return;
        }

        $newQuantity = min($newQuantity, max(0, (int) $ligne['stock']));

        if ($newQuantity < 1) {
            self::remove($userId, $pieceId);
            return;
        }

        $update = $pdo->prepare(
            'UPDATE ligne_panier SET quantity = :quantity
             WHERE panier_id = :panier AND piece_id = :piece'
        );
        $update->execute([
            ':quantity' => $newQuantity,
            ':panier' => $panierId,
            ':piece' => $pieceId,
        ]);
    }

    public static function remove(int $userId, int $pieceId): void
    {
        $panierId = self::panierId($userId);

        if ($panierId === null) {
            return;
        }

        $delete = Database::get()->prepare(
            'DELETE FROM ligne_panier WHERE panier_id = :panier AND piece_id = :piece'
        );
        $delete->execute([':panier' => $panierId, ':piece' => $pieceId]);
    }

    public static function clear(int $userId): void
    {
        $panierId = self::panierId($userId);

        if ($panierId === null) {
            return;
        }

        $pdo = Database::get();
        $pdo->prepare('DELETE FROM ligne_panier WHERE panier_id = :panier')
            ->execute([':panier' => $panierId]);
        $pdo->prepare('DELETE FROM panier WHERE id = :panier')
            ->execute([':panier' => $panierId]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function items(int $userId): array
    {
        $statement = Database::get()->prepare(
            'SELECT p.id, p.reference, p.name, p.price, p.quantity AS stock, p.image,
                    c.name AS categorie, lp.quantity
             FROM ligne_panier lp
             INNER JOIN panier pa ON pa.id = lp.panier_id
             INNER JOIN piece p ON p.id = lp.piece_id
             INNER JOIN categorie c ON c.id = p.categorie_id
             WHERE pa.user_id = :user
             ORDER BY lp.id'
        );
        $statement->execute([':user' => $userId]);

        return $statement->fetchAll();
    }

    public static function count(int $userId): int
    {
        $statement = Database::get()->prepare(
            'SELECT COALESCE(SUM(lp.quantity), 0)
             FROM ligne_panier lp
             INNER JOIN panier pa ON pa.id = lp.panier_id
             WHERE pa.user_id = :user'
        );
        $statement->execute([':user' => $userId]);

        return (int) $statement->fetchColumn();
    }
}
