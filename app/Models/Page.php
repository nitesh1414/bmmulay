<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class Page
{
    public static function findBySlug(string $slug): ?array
    {
        return DB::get("SELECT * FROM pages WHERE slug = ? AND status = 'published'", [$slug]);
    }

    public static function find(int $id): ?array
    {
        return DB::get('SELECT * FROM pages WHERE id = ?', [$id]);
    }

    public static function all(): array
    {
        return DB::all('SELECT * FROM pages ORDER BY sort_order, title');
    }

    public static function footerLinks(): array
    {
        return DB::all(
            "SELECT title, slug FROM pages WHERE status = 'published' AND show_in_footer = 1 ORDER BY sort_order, title"
        );
    }

    public static function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = slugify($base);
        $candidate = $slug;
        $i = 2;
        while (true) {
            $sql = 'SELECT id FROM pages WHERE slug = ?' . ($ignoreId ? ' AND id <> ?' : '');
            $params = $ignoreId ? [$candidate, $ignoreId] : [$candidate];
            if (!DB::value($sql, $params)) {
                return $candidate;
            }
            $candidate = $slug . '-' . $i++;
        }
    }
}
