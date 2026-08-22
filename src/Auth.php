<?php

declare(strict_types=1);

namespace SellitZA;

use SellitZA\Repository\UserRepository;

/**
 * Session-backed authentication: who is signed in, and what they may reach.
 */
final class Auth
{
    private const SESSION_KEY = 'UserID';

    /** Starts the session if it has not already been started. */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Records a successful sign-in, regenerating the id to prevent fixation. */
    public static function login(int $userId): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = $userId;
    }

    /** Clears the session entirely. */
    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool
    {
        self::start();
        return isset($_SESSION[self::SESSION_KEY]);
    }

    /** The signed-in user's id, or null when nobody is signed in. */
    public static function id(): ?int
    {
        self::start();
        return isset($_SESSION[self::SESSION_KEY]) ? (int) $_SESSION[self::SESSION_KEY] : null;
    }

    /** The signed-in user's record, or null. */
    public static function user(): ?array
    {
        $id = self::id();
        return $id === null ? null : (new UserRepository())->find($id);
    }

    /** Sends guests to the login page; returns the id for signed-in users. */
    public static function requireLogin(): int
    {
        $id = self::id();

        if ($id === null) {
            header('Location: login.php');
            exit;
        }

        return $id;
    }

    /** Restricts a page to administrators. */
    public static function requireAdmin(): int
    {
        $id   = self::requireLogin();
        $user = (new UserRepository())->find($id);

        if (($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('You do not have permission to view this page.');
        }

        return $id;
    }
}
