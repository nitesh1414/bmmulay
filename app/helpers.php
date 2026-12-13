<?php
/**
 * Global helper functions.
 */

declare(strict_types=1);

use App\Core\DB;
use App\Core\Settings;

if (!function_exists('config')) {
    /** Read a value from config/config.php using dot notation. */
    function config(?string $key = null, mixed $default = null): mixed
    {
        $config = $GLOBALS['bmm_config'] ?? [];
        if ($key === null) {
            return $config;
        }
        $value = $config;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}

if (!function_exists('e')) {
    /** Escape for HTML output. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('site_base_path')) {
    /**
     * Path the app is served from, '' at the document root or
     * '/LIVEpro/bmmulay' when installed in a subdirectory (see bootstrap).
     */
    function site_base_path(): string
    {
        $base = defined('BMM_BASE') ? (string) BMM_BASE : '';
        // Never hand back a bare "/": callers join with "/" and would emit "//".
        return $base === '/' ? '' : rtrim($base, '/');
    }
}

if (!function_exists('site_origin')) {
    /**
     * Scheme + host the request arrived on.
     *
     * Derived from the request rather than `app.url` so a site installed in a
     * subdirectory keeps working when the host or path changes (localhost,
     * XAMPP's /LIVEpro/bmmulay, a LAN address …). `app.url` is only a fallback
     * for CLI runs, where there is no request to inspect.
     */
    function site_origin(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if ($host === '') {
            return rtrim((string) config('app.url', ''), '/');
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

        return ($https ? 'https://' : 'http://') . $host;
    }
}

if (!function_exists('base_url')) {
    /** Absolute site URL with an optional path, e.g. base_url('blog'). */
    function base_url(string $path = ''): string
    {
        $base = site_origin() . site_base_path();
        return $path === '' ? $base : $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /** URL for a file inside /assets, with cache busting. */
    function asset(string $path): string
    {
        $relative = 'assets/' . ltrim($path, '/');
        $file = BMM_ROOT . '/' . $relative;
        $version = is_file($file) ? substr((string) filemtime($file), -6) : '1';
        return base_url($relative) . '?v=' . $version;
    }
}

if (!function_exists('upload_url')) {
    /** Public URL for a file inside /uploads. */
    function upload_url(string $path): string
    {
        return base_url('uploads/' . ltrim($path, '/'));
    }
}

if (!function_exists('url')) {
    /** Internal site URL (used for links so the host stays correct behind proxies). */
    function url(string $path = ''): string
    {
        return base_url($path);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $to, int $status = 302): never
    {
        $to = preg_match('#^https?://#i', $to) ? $to : url($to);
        header('Location: ' . $to, true, $status);
        exit;
    }
}

if (!function_exists('old')) {
    /** Previously submitted form value. */
    function old(string $key, string $default = ''): string
    {
        $old = $_SESSION['_old'] ?? [];
        return isset($old[$key]) ? (string) $old[$key] : $default;
    }
}

if (!function_exists('flash')) {
    /**
     * flash('success', 'Saved') queues a message; flash() reads and clears all.
     */
    function flash(?string $type = null, ?string $message = null): array
    {
        if ($type !== null && $message !== null) {
            $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
            return [];
        }
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(?string $token): bool
    {
        return is_string($token) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }
}

if (!function_exists('setting')) {
    /** Read a CMS setting (cached per request), with config fallback. */
    function setting(string $key, ?string $default = null): ?string
    {
        return Settings::get($key, $default);
    }
}

if (!function_exists('excerpt')) {
    /** Plain-text excerpt from HTML content. */
    function excerpt(string $html, int $chars = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
        if (mb_strlen($text) <= $chars) {
            return $text;
        }
        $cut = mb_substr($text, 0, $chars);
        $space = mb_strrpos($cut, ' ');
        return rtrim($space ? mb_substr($cut, 0, $space) : $cut, " \t\n\r\0\x0B.,;:") . '…';
    }
}

if (!function_exists('read_time')) {
    function read_time(string $html): int
    {
        $words = str_word_count(strip_tags($html));
        return max(1, (int) ceil($words / 220));
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'j M Y'): string
    {
        if (!$date) {
            return '';
        }
        try {
            return (new DateTimeImmutable($date))->format($format);
        } catch (Exception) {
            return '';
        }
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = trim($text);
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
            if ($converted !== false) {
                $text = $converted;
            }
        }
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        return trim($text, '-') ?: 'item';
    }
}

if (!function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $out = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $out .= mb_strtoupper(mb_substr($part, 0, 1));
            }
            if (mb_strlen($out) >= 2) {
                break;
            }
        }
        return $out ?: 'CA';
    }
}

if (!function_exists('active_path')) {
    /** Returns 'is-active' when the current path matches. */
    function active_path(string $path, string $class = 'is-active'): string
    {
        $current = current_path();
        $path = trim($path, '/');
        if ($path === '') {
            return $current === '' ? $class : '';
        }
        return ($current === $path || str_starts_with($current, $path . '/')) ? $class : '';
    }
}

if (!function_exists('current_path')) {
    /** Request path relative to the install directory, without leading/trailing slashes. */
    function current_path(): string
    {
        $uri = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $base = site_base_path();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        return trim($uri, '/');
    }
}

if (!function_exists('str_limit')) {
    function str_limit(string $value, int $limit): string
    {
        return mb_strlen($value) > $limit ? mb_substr($value, 0, $limit - 1) . '…' : $value;
    }
}

if (!function_exists('require_admin')) {
    /** Guard used by admin routes: bounce anonymous visitors to the login page. */
    function require_admin(): void
    {
        \App\Core\Auth::attemptRemember();
        if (!\App\Core\Auth::check()) {
            $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? '/admin';
            header('Location: ' . url('admin/login'));
            exit;
        }
    }
}

if (!function_exists('money_inr')) {
    function money_inr(float $amount): string
    {
        return '₹' . number_format($amount, 0, '.', ',');
    }
}

if (!function_exists('render_hero_title')) {
    /**
     * Wrap the tail of a hero heading in a highlight span so the design
     * language ("…handled with care.") survives copy edits made in the CMS.
     */
    function render_hero_title(string $title): string
    {
        $escaped = e($title);
        $parts = preg_split('/\s+/', $escaped);
        if (!is_array($parts) || count($parts) < 3) {
            return $escaped;
        }
        $tail = array_splice($parts, -2);
        return implode(' ', $parts) . ' <em>' . implode(' ', $tail) . '</em>';
    }
}
