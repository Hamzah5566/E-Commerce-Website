<?php

declare(strict_types=1);

namespace SellitZA\Support;

/**
 * The product categories.
 *
 * These previously existed only as a magic number repeated across seven
 * near-identical page files. There is no categories table in the schema, so the
 * mapping lives here as the single source of truth.
 */
final class Categories
{
    /** @var array<int, array{slug: string, name: string}> */
    private const ALL = [
        1 => ['slug' => 'electronics',      'name' => 'Electronics'],
        2 => ['slug' => 'clothing',         'name' => 'Clothing'],
        3 => ['slug' => 'health-beauty',    'name' => 'Health & Beauty'],
        4 => ['slug' => 'jewelry',          'name' => 'Jewelry'],
        5 => ['slug' => 'toys-games',       'name' => 'Toys & Games'],
        6 => ['slug' => 'automotive',       'name' => 'Automotive'],
        7 => ['slug' => 'daily-essentials', 'name' => 'Daily Essentials'],
    ];

    /** @return array<int, array{slug: string, name: string}> */
    public static function all(): array
    {
        return self::ALL;
    }

    /** Resolves a category id, or null when the id is not a real category. */
    public static function find(int $id): ?array
    {
        return self::ALL[$id] ?? null;
    }

    /** Resolves a slug such as "health-beauty" to its category id. */
    public static function idForSlug(string $slug): ?int
    {
        foreach (self::ALL as $id => $category) {
            if ($category['slug'] === $slug) {
                return $id;
            }
        }

        return null;
    }

    public static function name(int $id): string
    {
        return self::ALL[$id]['name'] ?? 'Products';
    }
}
