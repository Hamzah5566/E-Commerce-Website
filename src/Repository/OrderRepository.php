<?php

declare(strict_types=1);

namespace SellitZA\Repository;

use PDO;
use SellitZA\Database;

/**
 * Placed orders, from both the buyer and the seller side.
 *
 * One checkout produces one row per product, tied together by CheckoutID, because
 * a single basket can contain items belonging to several different sellers.
 */
final class OrderRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /** @return array<int, array<string, mixed>> */
    public function forBuyer(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE BuyerID = ? ORDER BY OrderDate DESC');
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public function forSeller(int $sellerId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE SellerID = ? ORDER BY OrderDate DESC');
        $stmt->execute([$sellerId]);

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM orders ORDER BY OrderDate DESC')->fetchAll();
    }

    /**
     * Orders placed today, used by the admin dashboard.
     *
     * @return array<int, array<string, mixed>>
     */
    public function placedToday(): array
    {
        return $this->db
            ->query('SELECT * FROM orders WHERE DATE(OrderDate) = CURDATE() ORDER BY OrderDate DESC')
            ->fetchAll();
    }

    /**
     * Every line belonging to one checkout.
     *
     * @return array<int, array<string, mixed>>
     */
    public function byCheckoutId(string $checkoutId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE CheckoutID = ?');
        $stmt->execute([$checkoutId]);

        return $stmt->fetchAll();
    }

    /**
     * Records one order line.
     *
     * @return int the new order id
     */
    public function create(array $order): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO orders
                (ProductID, ProductName, SellerID, BuyerID, Quantity, TotalAmount, PaymentMethod,
                 OrderDate, FirstName, LastName, Email, ContactNumber, FullAddress, Street, Suburb,
                 City, Province, Country, PostalCode, Apartment, CheckoutID)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $order['ProductID'],
            $order['ProductName'],
            $order['SellerID'],
            $order['BuyerID'],
            $order['Quantity'],
            $order['TotalAmount'],
            $order['PaymentMethod'],
            $order['FirstName'],
            $order['LastName'],
            $order['Email'],
            $order['ContactNumber'],
            $order['FullAddress'],
            $order['Street'],
            $order['Suburb'],
            $order['City'],
            $order['Province'],
            $order['Country'],
            $order['PostalCode'],
            $order['Apartment'],
            $order['CheckoutID'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}
