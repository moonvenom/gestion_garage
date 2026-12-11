<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use DateTimeImmutable;
use RuntimeException;
use Throwable;

/**
 * Creation et consultation des commandes client.
 */
final class Commande
{
    /**
     * Cree une commande a partir des lignes du panier.
     *
     * @param array<int, array<string, mixed>> $items
     * @param array<string, mixed> $lieu
     */
    public static function createFromCart(int $userId, array $items, array $lieu): int
    {
        if ($items === []) {
            throw new RuntimeException('Votre panier est vide.');
        }

        $pdo = Database::get();
        $pdo->beginTransaction();

        try {
            $sousTotal = 0.0;
            $lignes = [];
            $verification = $pdo->prepare(
                'SELECT name, price, quantity FROM piece WHERE id = :id LIMIT 1'
            );

            foreach ($items as $item) {
                $pieceId = (int) ($item['id'] ?? 0);
                $quantite = (int) ($item['quantity'] ?? 0);

                $verification->execute([':id' => $pieceId]);
                $piece = $verification->fetch();

                if ($piece === false || $quantite < 1 || (int) $piece['quantity'] < $quantite) {
                    $nom = $piece === false ? (string) ($item['name'] ?? 'cette pièce') : (string) $piece['name'];
                    throw new RuntimeException('Stock insuffisant pour « ' . $nom . ' ».');
                }

                $prix = (float) $piece['price'];
                $sousTotal += $prix * $quantite;
                $lignes[] = [
                    'piece_id' => $pieceId,
                    'quantity' => $quantite,
                    'prix' => $prix,
                ];
            }

            $frais = (float) $lieu['frais'];
            $total = $sousTotal + $frais;

            $insertCommande = $pdo->prepare(
                'INSERT INTO commande (user_id, lieu_id, status, total)
                 VALUES (:user, :lieu, :status, :total)'
            );
            $insertCommande->execute([
                ':user' => $userId,
                ':lieu' => (int) $lieu['id'],
                ':status' => 'en attente',
                ':total' => $total,
            ]);
            $commandeId = (int) $pdo->lastInsertId();

            $insertLigne = $pdo->prepare(
                'INSERT INTO ligne_commande (commande_id, piece_id, quantity, prix_unitaire)
                 VALUES (:commande, :piece, :quantity, :prix)'
            );

            foreach ($lignes as $ligne) {
                $insertLigne->execute([
                    ':commande' => $commandeId,
                    ':piece' => $ligne['piece_id'],
                    ':quantity' => $ligne['quantity'],
                    ':prix' => $ligne['prix'],
                ]);
            }

            $jours = (float) $lieu['distance'] <= 50 ? 2 : 5;
            $dateLivraison = (new DateTimeImmutable('+' . $jours . ' days'))->format('Y-m-d');

            $insertLivraison = $pdo->prepare(
                'INSERT INTO livraison (commande_id, date_livraison, frais, status)
                 VALUES (:commande, :date_livraison, :frais, :status)'
            );
            $insertLivraison->execute([
                ':commande' => $commandeId,
                ':date_livraison' => $dateLivraison,
                ':frais' => $frais,
                ':status' => 'en attente',
            ]);

            $insertPaiement = $pdo->prepare(
                'INSERT INTO paiement (commande_id, date_paiement, montant, status)
                 VALUES (:commande, NULL, :montant, :status)'
            );
            $insertPaiement->execute([
                ':commande' => $commandeId,
                ':montant' => $total,
                ':status' => 'non payé',
            ]);

            $insertFacture = $pdo->prepare(
                'INSERT INTO facture (commande_id, montant_total)
                 VALUES (:commande, :montant)'
            );
            $insertFacture->execute([
                ':commande' => $commandeId,
                ':montant' => $total,
            ]);

            $insertHistorique = $pdo->prepare(
                'INSERT INTO historique (user_id, commande_id, action)
                 VALUES (:user, :commande, :action)'
            );
            $insertHistorique->execute([
                ':user' => $userId,
                ':commande' => $commandeId,
                ':action' => 'Commande créée',
            ]);

            $updateStock = $pdo->prepare(
                'UPDATE piece SET quantity = quantity - :quantity WHERE id = :id'
            );

            foreach ($lignes as $ligne) {
                $updateStock->execute([
                    ':quantity' => $ligne['quantity'],
                    ':id' => $ligne['piece_id'],
                ]);
            }

            Panier::clear($userId);

            $pdo->commit();

            return $commandeId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function forUser(int $userId): array
    {
        $statement = Database::get()->prepare(
            'SELECT c.id, c.date_commande, c.status, c.total,
                    l.name AS lieu,
                    (SELECT COALESCE(SUM(quantity), 0)
                     FROM ligne_commande
                     WHERE commande_id = c.id) AS articles
             FROM commande c
             INNER JOIN lieu l ON l.id = c.lieu_id
             WHERE c.user_id = :user
             ORDER BY c.date_commande DESC, c.id DESC'
        );
        $statement->execute([':user' => $userId]);

        return $statement->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function detailForUser(int $userId, int $commandeId): ?array
    {
        $pdo = Database::get();

        $statement = $pdo->prepare(
            'SELECT c.id, c.date_commande, c.status, c.total,
                    l.name AS lieu, l.distance, l.frais AS frais_livraison
             FROM commande c
             INNER JOIN lieu l ON l.id = c.lieu_id
             WHERE c.id = :id AND c.user_id = :user
             LIMIT 1'
        );
        $statement->execute([':id' => $commandeId, ':user' => $userId]);
        $commande = $statement->fetch();

        if ($commande === false) {
            return null;
        }

        $lignes = $pdo->prepare(
            'SELECT lc.quantity, lc.prix_unitaire, p.name, p.reference, p.image
             FROM ligne_commande lc
             INNER JOIN piece p ON p.id = lc.piece_id
             WHERE lc.commande_id = :id
             ORDER BY lc.id'
        );
        $lignes->execute([':id' => $commandeId]);
        $commande['lignes'] = $lignes->fetchAll();

        $livraison = $pdo->prepare(
            'SELECT date_livraison, frais, status FROM livraison WHERE commande_id = :id LIMIT 1'
        );
        $livraison->execute([':id' => $commandeId]);
        $commande['livraison'] = $livraison->fetch() ?: null;

        $paiement = $pdo->prepare(
            'SELECT date_paiement, montant, status FROM paiement WHERE commande_id = :id LIMIT 1'
        );
        $paiement->execute([':id' => $commandeId]);
        $commande['paiement'] = $paiement->fetch() ?: null;

        $facture = $pdo->prepare(
            'SELECT date_facture, montant_total FROM facture WHERE commande_id = :id LIMIT 1'
        );
        $facture->execute([':id' => $commandeId]);
        $commande['facture'] = $facture->fetch() ?: null;

        $historique = $pdo->prepare(
            'SELECT action, date_action FROM historique
             WHERE commande_id = :id
             ORDER BY date_action, id'
        );
        $historique->execute([':id' => $commandeId]);
        $commande['historique'] = $historique->fetchAll();

        return $commande;
    }

    public static function cancel(int $userId, int $commandeId): bool
    {
        $pdo = Database::get();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare(
                'SELECT status FROM commande WHERE id = :id AND user_id = :user LIMIT 1'
            );
            $statement->execute([':id' => $commandeId, ':user' => $userId]);
            $status = $statement->fetchColumn();

            if ($status === false || $status !== 'en attente') {
                $pdo->rollBack();

                return false;
            }

            $lignes = $pdo->prepare(
                'SELECT piece_id, quantity FROM ligne_commande WHERE commande_id = :id'
            );
            $lignes->execute([':id' => $commandeId]);

            $restaurer = $pdo->prepare(
                'UPDATE piece SET quantity = quantity + :quantity WHERE id = :id'
            );

            foreach ($lignes->fetchAll() as $ligne) {
                $restaurer->execute([
                    ':quantity' => (int) $ligne['quantity'],
                    ':id' => (int) $ligne['piece_id'],
                ]);
            }

            $pdo->prepare('UPDATE commande SET status = :status WHERE id = :id')->execute([
                ':status' => 'annulée',
                ':id' => $commandeId,
            ]);

            $pdo->prepare('UPDATE livraison SET status = :status WHERE commande_id = :id')->execute([
                ':status' => 'annulée',
                ':id' => $commandeId,
            ]);

            $pdo->prepare(
                'INSERT INTO historique (user_id, commande_id, action)
                 VALUES (:user, :commande, :action)'
            )->execute([
                ':user' => $userId,
                ':commande' => $commandeId,
                ':action' => 'Commande annulée',
            ]);

            $pdo->commit();

            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'en attente' => 'En attente',
            'en préparation' => 'En préparation',
            'expédiée' => 'Expédiée',
            'livrée' => 'Livrée',
            'annulée' => 'Annulée',
            default => ucfirst($status),
        };
    }

    public static function statusClass(string $status): string
    {
        return match ($status) {
            'en attente' => 'statut--attente',
            'en préparation' => 'statut--preparation',
            'expédiée' => 'statut--expediee',
            'livrée' => 'statut--livree',
            'annulée' => 'statut--annulee',
            default => 'statut--attente',
        };
    }
}
