<?php

declare(strict_types=1);

/**
 * PSR-4 autoloader for the SellitZA namespace.
 *
 * Composer is the preferred way to autoload, but shared hosting does not always
 * allow running it, so this fallback keeps the project deployable by upload alone.
 */
spl_autoload_register(static function (string $class): void {
    $prefix  = 'SellitZA\\';
    $baseDir = __DIR__ . '/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file     = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});
