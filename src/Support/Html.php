<?php

declare(strict_types=1);

namespace SellitZA\Support;

/**
 * Output helpers.
 */
final class Html
{
    /**
     * Escapes a value for safe interpolation into HTML.
     *
     * Every dynamic value rendered into a template goes through this, so that
     * product titles and descriptions supplied by sellers cannot inject markup.
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Formats an amount in rand, for example {@code R 1 250.00}. */
    public static function money(float|string|null $amount): string
    {
        return 'R ' . number_format((float) $amount, 2, '.', ' ');
    }
}
