<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function isPost(): bool
    {
        return self::method() === 'POST';
    }

    public static function input(string $key, ?string $default = null): ?string
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? null;
        if ($value === null) {
            return $default;
        }
        return is_string($value) ? trim($value) : $default;
    }

    public static function raw(string $key, ?string $default = null): ?string
    {
        $value = $_POST[$key] ?? null;
        return is_string($value) ? $value : $default;
    }

    public static function int(string $key, int $default = 0): int
    {
        $value = self::input($key);
        return $value === null || $value === '' ? $default : (int) $value;
    }

    public static function bool(string $key): bool
    {
        $value = self::input($key);
        return in_array($value, ['1', 'on', 'true', 'yes'], true);
    }

    public static function array(string $key): array
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? [];
        return is_array($value) ? $value : [];
    }

    public static function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    /** Verify the CSRF token of the current POST request or abort. */
    public static function verifyCsrf(): void
    {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!csrf_verify(is_string($token) ? $token : null)) {
            http_response_code(419);
            View::render('errors/419', ['title' => 'Session expired'], 'layouts/site');
            exit;
        }
    }

    public static function ip(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public static function userAgent(): string
    {
        return (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    /** Remember form input + validation errors and go back. */
    public static function backWithErrors(array $errors, array $input, string $fallback = '/'): never
    {
        $_SESSION['_errors'] = $errors;
        $_SESSION['_old'] = $input;
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $target = $referer && str_starts_with($referer, base_url()) ? $referer : url($fallback);
        header('Location: ' . $target);
        exit;
    }

    /** @return array<string, string> */
    public static function errors(): array
    {
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        return $errors;
    }
}
