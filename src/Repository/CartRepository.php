<?php

declare(strict_types=1);

namespace SellitZA\Repository;

use PDO;
use SellitZA\Database;

/**
 * The signed-in shopper's cart.
 */
final class CartRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /** @return array<int, array<string, mixed>> */
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM cart WHERE userID = ?');
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function contains(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM cart WHERE userID = ? AND ProductID = ?');
        $stmt->execute([$userId, $productId]);

        return $stmt->fetch() !== false;
    }

    /** Adds a product, doing nothing when it is already in the cart. */
    public function add(int $userId, array $product): bool
    {
        if ($this->contains($userId, (int) $product['id'])) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO cart (userID, Name, Price, Image, ProductID) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $product['title'],
            $product['price'],
            $product['image'],
            $product['id'],
        ]);

        return true;
    }

    /** Removes one line, scoped to its owner so ids cannot be guessed. */
    public function remove(int $userId, int $cartId): void
    {
        $stmt = $this->db->prepare('DELETE FROM cart WHERE id = ? AND userID = ?');
        $stmt->execute([$cartId, $userId]);
    }

    public function clear(int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM cart WHERE userID = ?');
        $stmt->execute([$userId]);
    }

    public function count(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM cart WHERE userID = ?');
        $stmt->execute([$userId]);

        return (int) ($stmt->fetch()['total'] ?? 0);
    }

    /** Sum of price multiplied by quantity across the cart. */
    public function total(int $userId): float
    {
        $total = 0.0;

        foreach ($this->forUser($userId) as $line) {
            $total += (float) $line['Price'];
        }

        return $total;
    }
}
