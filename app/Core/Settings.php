<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Key/value settings stored in the `settings` table.
 */
final class Settings
{
    /** @var array<string, string>|null */
    private static ?array $cache = null;

    /** @return array<string, string> */
    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            try {
                foreach (DB::all('SELECT `key`, `value` FROM settings') as $row) {
                    self::$cache[$row['key']] = (string) $row['value'];
                }
            } catch (\Throwable) {
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $all = self::all();
        if (array_key_exists($key, $all) && $all[$key] !== '') {
            return $all[$key];
        }

        // Sensible fallbacks from config/config.php
        return match ($key) {
            'site_name'    => config('app.name'),
            'tagline'      => config('app.tagline'),
            'phone'        => config('business.phone'),
            'phone_alt'    => config('business.phone_alt'),
            'whatsapp'     => config('business.whatsapp'),
            'email'        => config('business.email'),
            'address_line' => config('business.address_line'),
            'city'         => config('business.city'),
            'state'        => config('business.state'),
            'pincode'      => config('business.pincode'),
            'hours'        => config('business.hours'),
            'map_query'    => config('business.map_query'),
            default        => $default,
        };
    }

    public static function set(string $key, string $value): void
    {
        // Update first, insert when the key is new: works on MySQL (production)
        // and on the SQLite preview database without dialect-specific upserts.
        $updated = DB::run('UPDATE settings SET `value` = ? WHERE `key` = ?', [$value, $key])->rowCount();
        if ($updated === 0) {
            $exists = DB::value('SELECT `key` FROM settings WHERE `key` = ?', [$key]);
            if ($exists === null) {
                DB::run('INSERT INTO settings (`key`, `value`) VALUES (?, ?)', [$key, $value]);
            }
        }
        if (self::$cache !== null) {
            self::$cache[$key] = $value;
        }
    }

    /** @param array<string, string> $values */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            self::set($key, $value);
        }
    }

    public static function forget(): void
    {
        self::$cache = null;
    }
}
