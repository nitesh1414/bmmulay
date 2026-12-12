<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Core\Request;

final class Enquiry
{
    public const STATUSES = [
        'new'         => 'New',
        'in_progress' => 'In progress',
        'closed'      => 'Closed',
        'spam'        => 'Spam',
    ];

    public static function create(array $data): int
    {
        return DB::insert('enquiries', [
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'service'    => $data['service'] ?? null,
            'subject'    => $data['subject'],
            'message'    => $data['message'],
            'status'     => 'new',
            'ip'         => Request::ip(),
            'user_agent' => mb_substr(Request::userAgent(), 0, 250),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function paginate(?string $status = null, int $page = 1, int $perPage = 20): array
    {
        $sql = 'SELECT * FROM enquiries WHERE 1 = 1';
        $params = [];
        if ($status && isset(self::STATUSES[$status])) {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC';
        return DB::paginate($sql, $params, $perPage, $page);
    }

    public static function find(int $id): ?array
    {
        return DB::get('SELECT * FROM enquiries WHERE id = ?', [$id]);
    }

    public static function newCount(): int
    {
        return (int) DB::value("SELECT COUNT(*) FROM enquiries WHERE status = 'new'");
    }

    /** Basic flood control: max 3 enquiries from an IP in 15 minutes. */
    public static function isRateLimited(string $ip): bool
    {
        $count = (int) DB::value(
            'SELECT COUNT(*) FROM enquiries WHERE ip = ? AND created_at > ?',
            [$ip, date('Y-m-d H:i:s', time() - 900)]
        );
        return $count >= 3;
    }
}
