<?php
declare(strict_types=1);

/* === <id=SESSION_INIT> === */
$config = require __DIR__ . '/config.php';

// //#explaining_the_function#
// Create (and reuse) a PDO connection with sane defaults
function db(array $config): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO(
        $config['db']['dsn'],
        $config['db']['user'],
        $config['db']['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $pdo;
}

// //#explaining_the_function#
// Start the PHP session with consistent cookie settings
function start_app_session(array $config): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $params = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $params['path'] ?? '/',
        'domain' => $params['domain'] ?? '',
        'secure' => (bool)($config['session']['cookie_secure'] ?? false),
        'httponly' => (bool)($config['session']['cookie_httponly'] ?? true),
        'samesite' => (string)($config['session']['cookie_samesite'] ?? 'Lax'),
    ]);

    session_start();
}

// //#explaining_the_function#
// Ensure there is a vip_sessions row for this session_token
function ensure_vip_session(PDO $pdo, string $sessionToken): void
{
    $sql = "INSERT INTO vip_sessions (session_token) VALUES (:t)
            ON DUPLICATE KEY UPDATE session_token = session_token";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':t' => $sessionToken]);
}

start_app_session($config);
$pdo = db($config);
ensure_vip_session($pdo, session_id());
/* === </id=SESSION_INIT> === */
