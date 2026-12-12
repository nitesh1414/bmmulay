<?php
/**
 * Reset an administrator's password.
 *
 *   php database/reset-password.php you@example.com 'NewPass@123'
 *
 * Also works in the browser:
 *   http://localhost/bmmulay/database/reset-password.php?email=you@example.com&password=NewPass%40123
 * Delete or rename this file once the password is reset.
 */

declare(strict_types=1);

$isCli = PHP_SAPI === 'cli';

/** Print a message in CLI or browser mode. */
function say(string $message, bool $isError = false): void
{
    if (PHP_SAPI === 'cli') {
        fwrite($isError ? STDERR : STDOUT, $message . PHP_EOL);
        return;
    }
    echo '<p style="font-family:system-ui;' . ($isError ? 'color:#b91c1c' : 'color:#0a7d4f') . '">'
        . htmlspecialchars($message) . '</p>';
}

if (!$isCli) {
    echo '<!doctype html><meta charset="utf-8"><title>Reset password</title>'
        . '<body style="font-family:system-ui;max-width:640px;margin:8vh auto;line-height:1.6;color:#0A2540">'
        . '<h1 style="font-size:20px">Reset an administrator password</h1>';
}

$configFile = dirname(__DIR__) . '/config/config.php';
if (!is_file($configFile)) {
    say('config/config.php is missing — copy config/config.example.php first.', true);
    exit(1);
}
$config = require $configFile;

$email = $isCli ? ($argv[1] ?? null) : ($_GET['email'] ?? $_POST['email'] ?? null);
$password = $isCli ? ($argv[2] ?? null) : ($_GET['password'] ?? $_POST['password'] ?? null);

if (!$email) {
    say('Usage: php database/reset-password.php <email> [new-password]', true);
    if (!$isCli) {
        echo '<p>Or open this page with <code>?email=you@example.com&amp;password=NewPass%40123</code>.</p>';
    }
    exit(1);
}
if ($password === null) {
    if (!$isCli) {
        say('A new password is required in browser mode (add &password=… to the URL).', true);
        exit(1);
    }
    $password = readline('New password (min 10 characters): ');
}
if (strlen((string) $password) < 10) {
    say('Password must be at least 10 characters.', true);
    exit(1);
}

$db = $config['db'];
try {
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
        say('No user found with that email.', true);
        exit(1);
    }

    $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
        ->execute([password_hash((string) $password, PASSWORD_DEFAULT), $user['id']]);
    $pdo->prepare('DELETE FROM login_attempts WHERE email = ?')->execute([$email]);
} catch (PDOException $e) {
    say('Could not reset the password: ' . $e->getMessage(), true);
    exit(1);
}

say("Password updated for {$user['name']} <{$email}>.");
if (!$isCli) {
    echo '<p style="color:#b45309">Delete or rename <code>database/reset-password.php</code> now.</p>'
        . '<p><a href="../admin/login" style="display:inline-block;background:#0A2540;color:#fff;padding:10px 16px;'
        . 'border-radius:8px;text-decoration:none">Go to the CMS login</a></p></body>';
}
