<?php
/**
 * Create an additional administrator.
 *
 *   php database/create-admin.php "Full Name" you@example.com [password]
 *
 * Also works in the browser (XAMPP is usually driven from a browser):
 *   http://localhost/bmmulay/database/create-admin.php?name=Full+Name&email=you@example.com&password=secret123
 * Delete or rename this file once your administrators exist.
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
    echo '<!doctype html><meta charset="utf-8"><title>Create administrator</title>'
        . '<body style="font-family:system-ui;max-width:640px;margin:8vh auto;line-height:1.6;color:#0A2540">'
        . '<h1 style="font-size:20px">Create an administrator</h1>';
}

$configFile = dirname(__DIR__) . '/config/config.php';
if (!is_file($configFile)) {
    say('config/config.php is missing — copy config/config.example.php first.', true);
    exit(1);
}
$config = require $configFile;

$name = $isCli ? ($argv[1] ?? null) : ($_GET['name'] ?? $_POST['name'] ?? null);
$email = $isCli ? ($argv[2] ?? null) : ($_GET['email'] ?? $_POST['email'] ?? null);
$password = $isCli ? ($argv[3] ?? null) : ($_GET['password'] ?? $_POST['password'] ?? null);

if (!$name || !$email) {
    say('Usage: php database/create-admin.php "Full name" you@example.com', true);
    if (!$isCli) {
        echo '<p>Or open this page with <code>?name=Full+Name&amp;email=you@example.com&amp;password=your-password</code>.</p>';
    }
    exit(1);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    say('That does not look like a valid email address.', true);
    exit(1);
}
if ($password === null) {
    if (!$isCli) {
        say('A password is required in browser mode (add &password=… to the URL).', true);
        exit(1);
    }
    $password = readline('Password (min 10 characters): ');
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
} catch (PDOException $e) {
    say('Could not connect to MySQL: ' . $e->getMessage(), true);
    exit(1);
}

try {
    $existing = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $existing->execute([$email]);
    if ($existing->fetch()) {
        say('A user with that email already exists.', true);
        exit(1);
    }

    $pdo->prepare('INSERT INTO users (name, email, password_hash, role, is_active, created_at) VALUES (?, ?, ?, "admin", 1, NOW())')
        ->execute([$name, $email, password_hash((string) $password, PASSWORD_DEFAULT)]);
} catch (PDOException $e) {
    say('Could not create the user: ' . $e->getMessage(), true);
    say('Has the installer been run yet? (php database/install.php)', true);
    exit(1);
}

say("Administrator created: {$name} <{$email}>");
if (!$isCli) {
    echo '<p style="color:#b45309">Delete or rename <code>database/create-admin.php</code> now.</p>'
        . '<p><a href="../admin/login" style="display:inline-block;background:#0A2540;color:#fff;padding:10px 16px;'
        . 'border-radius:8px;text-decoration:none">Go to the CMS login</a></p></body>';
}
