<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Tiny file cache used for the dynamic service-worker shell and RSS feed.
 */
final class Cache
{
    private static function dir(): string
    {
        // Runtime data belongs in storage/, which is writable and never served.
        $dir = BMM_ROOT . '/storage/cache';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }

    public static function get(string $key, int $ttl = 300): ?string
    {
        $file = self::dir() . '/' . md5($key) . '.cache';
        if (!is_file($file) || (time() - (int) filemtime($file)) > $ttl) {
            return null;
        }
        $data = @file_get_contents($file);
        return $data === false ? null : $data;
    }

    public static function put(string $key, string $value): void
    {
        @file_put_contents(self::dir() . '/' . md5($key) . '.cache', $value, LOCK_EX);
    }

    public static function forget(string $key): void
    {
        @unlink(self::dir() . '/' . md5($key) . '.cache');
    }

    public static function flush(): void
    {
        foreach (glob(self::dir() . '/*.cache') ?: [] as $file) {
            @unlink($file);
        }
    }

    /** Version string that changes whenever content changes (used for SW + asset busting). */
    public static function version(): string
    {
        $stamps = [
            (string) DB::value('SELECT MAX(updated_at) FROM pages'),
            (string) DB::value('SELECT MAX(updated_at) FROM posts'),
            (string) DB::value('SELECT MAX(updated_at) FROM services'),
            (string) DB::value('SELECT MAX(updated_at) FROM settings'),
        ];
        $latest = max($stamps) ?: date('Y-m-d H:i:s');
        return (string) (strtotime($latest) ?: time());
    }
}
