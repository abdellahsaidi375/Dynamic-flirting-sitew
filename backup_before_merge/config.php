<?php
declare(strict_types=1);

return [
    'db' => [
        'dsn' => getenv('DYNAMIC_VIP_DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=dynamic_vip_db;charset=utf8mb4',
        'user' => getenv('DYNAMIC_VIP_DB_USER') ?: 'root',
        'pass' => getenv('DYNAMIC_VIP_DB_PASS') ?: '',
    ],
    'session' => [
        'cookie_httponly' => true,
        'cookie_secure' => false,
        'cookie_samesite' => 'Lax',
    ],
];
