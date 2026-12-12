<?php
/**
 * Reset an administrator's password.
 *
 *   php database/reset-password.php you@example.com
 *   php database/reset-password.php you@example.com 'NewPass@123'
 */

declare(strict_types=1);

$configFile = dirname(__DIR__) . '/config/config.php';
if (!is_file($configFile)) {
    fwrite(STDERR, "config/config.php is missing.\n");
    exit(1);
}
$config = require $configFile;
$GLOBALS['bmm_config'] = $config;
$email = $argv[1] ?? null;
if (!$email) {
    fwrite(STDERR, "Usage: php database/reset-password.php <email> [new-password]\n");
    exit(1);
}

$db = $config['db'];
$pdo = new PDO(
    "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}",
    $db['user'],
    $db['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

$statement = $pdo->prepare('SELECT id, name FROM users WHERE email = ?');
$statement->execute([$email]);
$user = $statement->fetch();
if (!$user) {
    fwrite(STDERR, "No user found with that email.\n");
    exit(1);
}

$password = $argv[2] ?? null;
if (!$password) {
    $password = readline('New password (min 10 characters): ');
}
if (strlen((string) $password) < 10) {
    fwrite(STDERR, "Password must be at least 10 characters.\n");
    exit(1);
}

$pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
    ->execute([password_hash((string) $password, PASSWORD_DEFAULT), $user['id']]);
$pdo->prepare('DELETE FROM login_attempts WHERE email = ?')->execute([$email]);

echo "Password updated for {$user['name']} <{$email}>.\n";
