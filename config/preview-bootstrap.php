<?php
/**
 * Preview-only bootstrap.
 *
 * The preview server (tools/preview/server.mjs) runs the real application under
 * PHP-WASM with SQLite in place of MySQL so the site can be checked locally.
 *
 * This file deliberately delegates to app/bootstrap.php instead of repeating
 * its logic: an earlier copy duplicated the autoloader, routing table and
 * session handling but not the base-path detection, so preview requests
 * behaved differently from real ones. Only the preview-specific bits below
 * are applied before and after the shared bootstrap runs.
 */
declare(strict_types=1);

define('BMM_ROOT', dirname(__DIR__));
define('BMM_PREVIEW_SQLITE', true);

// PHP-WASM has no writable system temp dir for session files; keep them on
// disk inside the project so logins survive between preview requests.
@ini_set('session.save_path', BMM_ROOT . '/storage/sessions');

require BMM_ROOT . '/app/bootstrap.php';
