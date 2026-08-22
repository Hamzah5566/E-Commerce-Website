<?php

declare(strict_types=1);

namespace SellitZA\Support;

use RuntimeException;

/**
 * Handles image uploads for product listings and profile pictures.
 *
 * Uploads are the most common way a PHP application gets compromised, so the
 * type is verified from the file contents rather than the supplied name, the
 * extension is taken from a fixed allow-list, and the stored filename is
 * generated rather than derived from user input.
 */
final class Upload
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /**
     * Validates and stores one uploaded image.
     *
     * @param array<string, mixed> $file  one entry from $_FILES
     * @param string               $subdirectory either products or avatars
     * @return string the generated filename to persist in the database
     */
    public static function storeImage(array $file, string $subdirectory): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('The file could not be uploaded.');
        }

        if (($file['size'] ?? 0) > self::MAX_BYTES) {
            throw new RuntimeException('Images must be 5 MB or smaller.');
        }

        // Trusting $_FILES["type"] is unsafe: it comes from the browser.
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('Only JPEG, PNG, WebP and GIF images are accepted.');
        }

        $filename  = bin2hex(random_bytes(16)) . '.' . self::ALLOWED[$mime];
        $directory = dirname(__DIR__, 2) . '/public/uploads/' . $subdirectory;

        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Upload directory is not writable.');
        }

        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            throw new RuntimeException('The file could not be saved.');
        }

        return $filename;
    }
}
