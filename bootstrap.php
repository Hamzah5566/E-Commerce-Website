<?php

declare(strict_types=1);

/**
 * Shared entry point for every page.
 *
 * Registers autoloading, starts the session and applies error handling. Each page
 * in public/ requires this file first and then does only its own work.
 */

// Prefer Composer's autoloader when dependencies have been installed.
$composerAutoload = __DIR__ . '/vendor/autoload.php';

if (is_file($composerAutoload)) {
    require $composerAutoload;
} else {
    require __DIR__ . '/src/autoload.php';
}

// Show errors while developing, log them in production. Set APP_DEBUG in the
// server environment to switch behaviour.
$debug = filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOL);

ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

SellitZA\Auth::start();
