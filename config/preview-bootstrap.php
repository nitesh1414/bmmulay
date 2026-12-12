<?php
/**
 * Preview-only bootstrap: runs the real application with SQLite in place of
 * MySQL so the site can be checked locally. Not used in production.
 */
define('BMM_ROOT', dirname(__DIR__));
define('BMM_PREVIEW_SQLITE', true);
// PHP-WASM has no writable system temp dir for session files; keep them on
// disk inside the project so logins survive between preview requests.
@ini_set('session.save_path', BMM_ROOT . '/storage/sessions');
define('BMM_START', microtime(true));
$GLOBALS['bmm_config'] = require BMM_ROOT . '/config/config.php';

// Autoloader + helpers without starting PHP's session start twice
spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $file = BMM_ROOT . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});
require BMM_ROOT . '/app/helpers.php';
require BMM_ROOT . '/app/routes.php';
if (PHP_SAPI !== 'cli' || isset($_SERVER['REQUEST_METHOD'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('PHPSESSID');
        session_start();
    }
    \App\Core\Auth::attemptRemember();
    \App\Core\View::share('currentUser', \App\Core\Auth::user());
    \App\Core\View::share('flashMessages', flash());
}
