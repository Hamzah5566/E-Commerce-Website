<?php

declare(strict_types=1);

namespace SellitZA\Repository;

use PDO;
use SellitZA\Database;

/**
 * User accounts and credentials.
 */
final class UserRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE Email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM users ORDER BY Created DESC')->fetchAll();
    }

    /**
     * Verifies an email and password pair.
     *
     * Returns the user on success and null on failure, without revealing which of
     * the two was wrong.
     */
    public function verify(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);

        if ($user === null || !password_verify($password, $user['Password'])) {
            return null;
        }

        return $user;
    }

    public function create(array $user): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (Name, Surname, Email, Password, image, role, Created)
             VALUES (?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $user['Name'],
            $user['Surname'],
            $user['Email'],
            // Always stored as a hash; the plain password is never persisted.
            password_hash($user['Password'], PASSWORD_DEFAULT),
            $user['image'] ?? '',
            $user['role'] ?? 'user',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $fields): void
    {
        $stmt = $this->db->prepare('UPDATE users SET Name = ?, Surname = ?, Email = ? WHERE id = ?');
        $stmt->execute([$fields['Name'], $fields['Surname'], $fields['Email'], $id]);
    }

    public function updatePassword(int $id, string $newPassword): void
    {
        $stmt = $this->db->prepare('UPDATE users SET Password = ? WHERE id = ?');
        $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
    }

    public function updateAvatar(int $id, string $filename): void
    {
        $stmt = $this->db->prepare('UPDATE users SET Image = ? WHERE id = ?');
        $stmt->execute([$filename, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }
}
