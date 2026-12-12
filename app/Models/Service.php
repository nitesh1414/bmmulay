<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class Service
{
    public const CATEGORIES = [
        'income-tax' => 'Income Tax',
        'gst'        => 'GST',
        'appeals'    => 'Appeals & Litigation',
        'audit'      => 'Audit & Assurance',
        'accounting' => 'Accounting & Advisory',
        'compliance' => 'Registrations & Compliance',
    ];

    public const ICONS = [
        'document' => 'Document',
        'receipt'  => 'Receipt',
        'scales'   => 'Scales of justice',
        'shield'   => 'Shield check',
        'ledger'   => 'Ledger book',
        'building' => 'Building',
        'users'    => 'People',
        'chart'    => 'Growth chart',
    ];

    public static function active(): array
    {
        return DB::all('SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order, title');
    }

    public static function featured(int $limit = 6): array
    {
        return DB::all(
            'SELECT * FROM services WHERE is_active = 1 ORDER BY is_featured DESC, sort_order, title LIMIT ' . $limit
        );
    }

    public static function all(): array
    {
        return DB::all('SELECT * FROM services ORDER BY sort_order, title');
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::get('SELECT * FROM services WHERE slug = ? AND is_active = 1', [$slug]);
    }

    public static function find(int $id): ?array
    {
        return DB::get('SELECT * FROM services WHERE id = ?', [$id]);
    }

    public static function grouped(): array
    {
        $grouped = [];
        foreach (self::active() as $service) {
            $grouped[$service['category']][] = $service;
        }
        return $grouped;
    }

    public static function bullets(array $service): array
    {
        if (empty($service['bullet_points'])) {
            return [];
        }
        return array_filter(array_map('trim', explode('|', (string) $service['bullet_points'])));
    }

    public static function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = slugify($base);
        $candidate = $slug;
        $i = 2;
        while (true) {
            $sql = 'SELECT id FROM services WHERE slug = ?' . ($ignoreId ? ' AND id <> ?' : '');
            $params = $ignoreId ? [$candidate, $ignoreId] : [$candidate];
            if (!DB::value($sql, $params)) {
                return $candidate;
            }
            $candidate = $slug . '-' . $i++;
        }
    }
}
