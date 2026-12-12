<?php
/**
 * Create an additional administrator.
 *
 *   php database/create-admin.php "Name" you@example.com
 */

declare(strict_types=1);

$configFile = dirname(__DIR__) . '/config/config.php';
if (!is_file($configFile)) {
    fwrite(STDERR, "config/config.php is missing.\n");
    exit(1);
}
$config = require $configFile;
$db = $config['db'];
$name = $argv[1] ?? null;
$email = $argv[2] ?? null;
if (!$name || !$email) {
    fwrite(STDERR, "Usage: php database/create-admin.php \"Full name\" you@example.com\n");
    exit(1);
}

$pdo = new PDO(
    "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}",
    $db['user'],
    $db['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

$existing = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$existing->execute([$email]);
if ($existing->fetch()) {
    fwrite(STDERR, "A user with that email already exists.\n");
    exit(1);
}

$password = readline('Password (min 10 characters): ');
if (strlen((string) $password) < 10) {
    fwrite(STDERR, "Password must be at least 10 characters.\n");
    exit(1);
}

$pdo->prepare('INSERT INTO users (name, email, password_hash, role, is_active, created_at) VALUES (?, ?, ?, "admin", 1, NOW())')
    ->execute([$name, $email, password_hash((string) $password, PASSWORD_DEFAULT)]);

echo "Administrator created: {$name} <{$email}>\n";
