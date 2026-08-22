<?php

declare(strict_types=1);

namespace SellitZA\Repository;

use PDO;
use SellitZA\Database;

/**
 * Reads and writes product listings.
 */
final class ProductRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * Products in one category.
     *
     * This single method replaces the identical query that was duplicated across
     * seven separate category page files, each differing only by the id.
     *
     * @return array<int, array<string, mixed>>
     */
    public function byCategory(int $categoryId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM products WHERE categoryID = ? ORDER BY created DESC'
        );
        $stmt->execute([$categoryId]);

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM products ORDER BY created DESC')->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public function bySeller(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE userID = ? ORDER BY created DESC');
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    /** Free-text search across titles and descriptions. */
    public function search(string $term): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM products WHERE title LIKE ? OR description LIKE ? ORDER BY created DESC'
        );
        $like = '%' . $term . '%';
        $stmt->execute([$like, $like]);

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $product): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (userID, title, description, price, discounted_price, image, categoryID, created)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $product['userID'],
            $product['title'],
            $product['description'],
            $product['price'],
            $product['discounted_price'] ?: null,
            $product['image'],
            $product['categoryID'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $product): void
    {
        $stmt = $this->db->prepare(
            'UPDATE products SET title = ?, description = ?, price = ?, discounted_price = ?, categoryID = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $product['title'],
            $product['description'],
            $product['price'],
            $product['discounted_price'] ?: null,
            $product['categoryID'],
            $id,
        ]);
    }

    /**
     * Deletes a listing.
     *
     * When an owner id is supplied the delete only succeeds for that owner, so a
     * seller cannot remove somebody else's listing by guessing an id.
     */
    public function delete(int $id, ?int $ownerId = null): bool
    {
        if ($ownerId === null) {
            $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
            $stmt->execute([$id]);
        } else {
            $stmt = $this->db->prepare('DELETE FROM products WHERE id = ? AND userID = ?');
            $stmt->execute([$id, $ownerId]);
        }

        return $stmt->rowCount() > 0;
    }
}
