<?php

declare(strict_types=1);

namespace SellitZA;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Creates and shares a single PDO connection for the request.
 *
 * Credentials are loaded from config/config.local.php, which is excluded from
 * version control. See config/config.example.php for the expected shape.
 */
final class Database
{
    private static ?PDO $connection = null;

    /** Returns the shared connection, opening it on first use. */
    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $configFile = dirname(__DIR__) . '/config/config.local.php';

        if (!is_file($configFile)) {
            throw new RuntimeException(
                'Missing config/config.local.php. Copy config/config.example.php and add your credentials.'
            );
        }

        $config = require $configFile;

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['database']
        );

        try {
            self::$connection = new PDO($dsn, $config['user'], $config['password'], [
                // Surface failures as exceptions rather than silent false returns.
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Use real prepared statements so parameters are never interpolated.
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // The driver message can contain the host and username, so it is logged
            // rather than shown to the visitor.
            error_log('Database connection failed: ' . $e->getMessage());
            throw new RuntimeException('Unable to connect to the database.');
        }

        return self::$connection;
    }
}
