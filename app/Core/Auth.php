<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Administrator authentication with brute-force throttling.
 */
final class Auth
{
    private const MAX_ATTEMPTS = 6;
    private const LOCK_MINUTES = 10;

    /** Memoised current user; cleared whenever the session identity changes. */
    private static ?array $cachedUser = null;
    private static bool $userLoaded = false;

    public static function user(): ?array
    {
        if (self::$userLoaded) {
            return self::$cachedUser;
        }
        self::$userLoaded = true;

        $id = $_SESSION['admin_id'] ?? null;
        if (!$id) {
            return null;
        }
        self::$cachedUser = DB::get('SELECT * FROM users WHERE id = ? AND is_active = 1', [(int) $id]);
        return self::$cachedUser;
    }

    /**
     * Forget the memoised user. Must be called after the session identity
     * changes, otherwise a request that resolved "no user" before login would
     * keep reporting check() === false for the rest of that request.
     */
    public static function forgetUser(): void
    {
        self::$cachedUser = null;
        self::$userLoaded = false;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function attempt(string $email, string $password, bool $remember = false): bool
    {
        $email = mb_strtolower(trim($email));
        if (self::isLocked($email)) {
            return false;
        }

        $user = DB::get('SELECT * FROM users WHERE email = ?', [$email]);
        if (!$user || !$user['is_active'] || !password_verify($password, (string) $user['password_hash'])) {
            self::recordFailure($email);
            return false;
        }

        // Transparently upgrade legacy hashes
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            DB::update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = :id', ['id' => $user['id']]);
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $user['id'];
        self::forgetUser();
        DB::delete('login_attempts', 'email = ?', [$email]);
        DB::update('users', ['last_login_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $user['id']]);

        if ($remember) {
            self::issueRememberToken((int) $user['id']);
        }
        return true;
    }

    public static function logout(): void
    {
        if (!empty($_COOKIE['bmm_remember'])) {
            [$selector] = explode(':', (string) $_COOKIE['bmm_remember'], 2) + [''];
            if ($selector !== '') {
                DB::delete('remember_tokens', 'selector = ?', [$selector]);
            }
            setcookie('bmm_remember', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        }
        unset($_SESSION['admin_id']);
        self::forgetUser();
        session_regenerate_id(true);
    }

    /** Called from bootstrap on every request to restore a remember-me session. */
    public static function attemptRemember(): void
    {
        if (!empty($_SESSION['admin_id']) || empty($_COOKIE['bmm_remember'])) {
            return;
        }
        $parts = explode(':', (string) $_COOKIE['bmm_remember'], 2);
        if (count($parts) !== 2) {
            return;
        }
        [$selector, $validator] = $parts;
        $row = DB::get('SELECT * FROM remember_tokens WHERE selector = ?', [$selector]);
        if (!$row || strtotime((string) $row['expires_at']) < time()) {
            return;
        }
        if (!hash_equals((string) $row['validator_hash'], hash('sha256', $validator))) {
            DB::delete('remember_tokens', 'selector = ?', [$selector]);
            return;
        }
        $user = DB::get('SELECT * FROM users WHERE id = ? AND is_active = 1', [(int) $row['user_id']]);
        if (!$user) {
            return;
        }
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $user['id'];
        DB::delete('remember_tokens', 'selector = ?', [$selector]);
        self::issueRememberToken((int) $user['id']);
    }

    private static function issueRememberToken(int $userId): void
    {
        $selector = bin2hex(random_bytes(8));
        $validator = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);
        DB::insert('remember_tokens', [
            'user_id'        => $userId,
            'selector'       => $selector,
            'validator_hash' => hash('sha256', $validator),
            'expires_at'     => $expires,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
        setcookie('bmm_remember', $selector . ':' . $validator, [
            'expires'  => time() + 60 * 60 * 24 * 30,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
    }

    private static function recordFailure(string $email): void
    {
        DB::insert('login_attempts', [
            'email'      => $email,
            'ip'         => Request::ip(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function isLocked(string $email): bool
    {
        $count = (int) DB::value(
            'SELECT COUNT(*) FROM login_attempts WHERE email = ? AND created_at > ?',
            [$email, date('Y-m-d H:i:s', time() - self::LOCK_MINUTES * 60)]
        );
        return $count >= self::MAX_ATTEMPTS;
    }

    public static function lockMinutes(): int
    {
        return self::LOCK_MINUTES;
    }
}
