<?php
/**
 * Database connection.
 *
 * Credentials are read from config.local.php, which is not committed to version
 * control. Copy config.example.php to config.local.php and fill in your own values.
 */

$localConfig = __DIR__ . '/config.local.php';

if (!file_exists($localConfig)) {
    exit('Missing config.local.php. Copy config.example.php to config.local.php and add your database credentials.');
}

$dbConfig = require $localConfig;

define('HOST', $dbConfig['host']);
define('DATABASE', $dbConfig['database']);
define('USER', $dbConfig['user']);
define('PASSWORD', $dbConfig['password']);

try {
    $connection = new PDO(
        'mysql:host=' . HOST . ';dbname=' . DATABASE . ';charset=utf8mb4',
        USER,
        PASSWORD,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Never echo the raw driver message to the browser: it leaks connection details.
    error_log('Database connection failed: ' . $e->getMessage());
    exit('Unable to connect to the database.');
}
