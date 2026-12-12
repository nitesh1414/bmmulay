<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Cache;
use App\Core\DB;
use App\Core\Upload;

final class Media
{
    public static function record(array $file, string $storedPath, ?int $userId = null): int
    {
        return DB::insert('media', [
            'filename'    => mb_substr((string) ($file['name'] ?? 'image'), 0, 250),
            'path'        => $storedPath,
            'mime'        => (string) ($file['type'] ?? 'image/jpeg'),
            'size_bytes'  => (int) ($file['size'] ?? 0),
            'alt_text'    => null,
            'uploaded_by' => $userId,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public static function paginate(int $page = 1, string $search = ''): array
    {
        $sql = 'SELECT * FROM media WHERE 1 = 1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND filename LIKE ?';
            $params[] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY created_at DESC';
        return DB::paginate($sql, $params, 24, $page);
    }

    public static function find(int $id): ?array
    {
        return DB::get('SELECT * FROM media WHERE id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        $media = self::find($id);
        if ($media) {
            Upload::delete($media['path']);
            DB::delete('media', 'id = ?', [$id]);
            Cache::flush();
        }
    }
}
