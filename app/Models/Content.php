<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Home page blocks, team, testimonials, FAQs and announcements.
 */
final class Content
{
    public static function homeBlock(string $key): ?array
    {
        return DB::get('SELECT * FROM home_blocks WHERE block_key = ? AND is_active = 1', [$key]);
    }

    public static function homeBlocks(): array
    {
        return DB::all('SELECT * FROM home_blocks WHERE is_active = 1 ORDER BY sort_order');
    }

    public static function team(bool $activeOnly = true): array
    {
        return DB::all('SELECT * FROM team_members' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, name');
    }

    public static function testimonials(bool $activeOnly = true): array
    {
        return DB::all('SELECT * FROM testimonials' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, id');
    }

    public static function faqs(?string $category = null, bool $activeOnly = true): array
    {
        $sql = 'SELECT * FROM faqs WHERE 1 = 1';
        $params = [];
        if ($activeOnly) {
            $sql .= ' AND is_active = 1';
        }
        if ($category) {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY sort_order, id';
        return DB::all($sql, $params);
    }

    public static function faqCategories(): array
    {
        return DB::all('SELECT category, COUNT(*) AS total FROM faqs WHERE is_active = 1 GROUP BY category ORDER BY category');
    }

    public static function announcements(bool $activeOnly = true): array
    {
        return DB::all('SELECT * FROM announcements' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, id');
    }

    public static function stats(): array
    {
        $stats = [];
        for ($i = 1; $i <= 4; $i++) {
            $value = setting('stat_' . $i . '_value');
            $label = setting('stat_' . $i . '_label');
            if ($value && $label) {
                $stats[] = ['value' => $value, 'label' => $label];
            }
        }
        return $stats;
    }
}
