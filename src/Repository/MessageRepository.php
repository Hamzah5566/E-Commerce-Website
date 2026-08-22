<?php

declare(strict_types=1);

namespace SellitZA\Repository;

use PDO;
use SellitZA\Database;

/**
 * Buyer to seller messages about a listing.
 */
final class MessageRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * The conversation between two people about one product, oldest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public function conversation(int $productId, int $userA, int $userB): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM messages
             WHERE product_id = ?
               AND ((sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?))
             ORDER BY sent_at ASC'
        );
        $stmt->execute([$productId, $userA, $userB, $userB, $userA]);

        return $stmt->fetchAll();
    }

    /**
     * Messages addressed to a seller, newest first, with the product title and
     * sender name joined on so the inbox does not need a query per row.
     *
     * @return array<int, array<string, mixed>>
     */
    public function forSeller(int $sellerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, p.title AS ProductTitle, u.Name AS SenderName
             FROM messages m
             LEFT JOIN products p ON p.id = m.product_id
             LEFT JOIN users u    ON u.id = m.sender_id
             WHERE m.receiver_id = ?
             ORDER BY m.sent_at DESC'
        );
        $stmt->execute([$sellerId]);

        return $stmt->fetchAll();
    }

    public function send(int $productId, int $senderId, int $receiverId, string $body): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (product_id, sender_id, receiver_id, message_text, sent_at)
             VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$productId, $senderId, $receiverId, $body]);
    }
}
