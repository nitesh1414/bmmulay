<?php
/**
 * B M Mulay & Co. — bootstrap.
 * Loads configuration, registers the autoloader and starts the session.
 */

declare(strict_types=1);

if (!defined('BMM_ROOT')) {
    define('BMM_ROOT', dirname(__DIR__));
}

// ---------------------------------------------------------------------------
// Configuration
// ---------------------------------------------------------------------------
$configFile = BMM_ROOT . '/config/config.php';
if (!is_file($configFile)) {
    // Friendly hint instead of a blank page
    http_response_code(503);
    echo '<!doctype html><meta charset="utf-8"><title>Setup required</title>'
       . '<body style="font-family:system-ui;max-width:640px;margin:12vh auto;padding:0 24px;line-height:1.6;color:#0A2540">'
       . '<h1 style="font-size:22px">Configuration needed</h1>'
       . '<p>Copy <code>config/config.example.php</code> to <code>config/config.php</code>, '
       . 'add your MySQL credentials, then run <code>php database/install.php</code>.</p></body>';
    exit;
}
$GLOBALS['bmm_config'] = require $configFile;

date_default_timezone_set($GLOBALS['bmm_config']['app']['timezone'] ?? 'Asia/Kolkata');

// ---------------------------------------------------------------------------
// PSR-4 style autoloader for the App\ namespace
// ---------------------------------------------------------------------------
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = BMM_ROOT . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// ---------------------------------------------------------------------------
// Session (only when not running from the CLI installer)
// ---------------------------------------------------------------------------
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    $app = $GLOBALS['bmm_config']['app'];
    session_name($app['session_name'] ?? 'bmm_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require BMM_ROOT . '/app/helpers.php';

// Errors: show a readable page in development, keep production quiet.
$debug = (bool) config('app.debug', false);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

set_exception_handler(static function (\Throwable $e) use ($debug): void {
    error_log('[bmm] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent() && PHP_SAPI !== 'cli') {
        http_response_code(500);
    }
    if (PHP_SAPI === 'cli') {
        // CLI scripts (installer, admin tools) get a plain-text report.
        fwrite(STDERR, 'Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL);
        return;
    }
    if ($debug) {
        echo '<div style="font-family:ui-monospace,monospace;padding:24px;max-width:900px;margin:40px auto;background:#fff5f5;border:1px solid #f3c1c1;border-radius:10px;color:#7f1d1d">'
           . '<h1 style="font-size:18px;margin:0 0 12px">' . htmlspecialchars(get_class($e)) . '</h1>'
           . '<p style="font-weight:600">' . htmlspecialchars($e->getMessage()) . '</p>'
           . '<p style="color:#9a3412">' . htmlspecialchars($e->getFile()) . ':' . $e->getLine() . '</p>'
           . '<pre style="white-space:pre-wrap;font-size:12px;color:#7c2d12">' . htmlspecialchars($e->getTraceAsString()) . '</pre></div>';
        return;
    }
    \App\Core\View::render('errors/500', ['title' => 'Something went wrong'], 'layouts/site');
});

register_shutdown_function(static function () use ($debug): void {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true) && !$debug) {
        error_log('[bmm] fatal: ' . $error['message']);
    }
});

// Routing table + remember-me session restore
require BMM_ROOT . '/app/routes.php';
if (PHP_SAPI !== 'cli') {
    \App\Core\Auth::attemptRemember();
    \App\Core\View::share('currentUser', \App\Core\Auth::user());
    \App\Core\View::share('flashMessages', flash());
}
