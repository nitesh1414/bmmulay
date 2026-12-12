<?php
/**
 * B M Mulay & Co. — front controller / router.
 *
 * Every request (except real files in /assets and /uploads) is rewritten here
 * by the .htaccess rules in the project root.
 */

declare(strict_types=1);

define('BMM_ROOT', __DIR__);
define('BMM_START', microtime(true));

require BMM_ROOT . '/app/bootstrap.php';

\App\Core\Router::dispatch();
