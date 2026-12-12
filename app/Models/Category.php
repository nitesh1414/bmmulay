<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class Category
{
    public static function all(): array
    {
        return DB::all('SELECT * FROM categories ORDER BY name');
    }

    public static function withCounts(): array
    {
        return DB::all(
            "SELECT c.*, COUNT(p.id) AS post_count
             FROM categories c
             LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published' AND p.published_at <= ?
             GROUP BY c.id
             ORDER BY post_count DESC, c.name",
            [date('Y-m-d H:i:s')]
        );
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::get('SELECT * FROM categories WHERE slug = ?', [$slug]);
    }

    public static function find(int $id): ?array
    {
        return DB::get('SELECT * FROM categories WHERE id = ?', [$id]);
    }

    public static function uniqueSlug(string $base): string
    {
        $slug = slugify($base);
        $candidate = $slug;
        $i = 2;
        while (DB::value('SELECT id FROM categories WHERE slug = ?', [$candidate])) {
            $candidate = $slug . '-' . $i++;
        }
        return $candidate;
    }
}
