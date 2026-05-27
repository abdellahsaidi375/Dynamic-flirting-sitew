<?php
declare(strict_types=1);

require_once __DIR__ . '/../session_init.php';
require_once __DIR__ . '/_http.php';

json_header();
require_method('POST', [
    'status' => 'error',
    'code' => 'method_not_allowed',
    'message' => 'POST required.',
]);

function route_to_flag(string $route): ?string
{
    static $map = [
        'batoul' => 'has_visited_batoul',
        'flawla' => 'has_visited_flawla',
        'maizina' => 'has_visited_maizina',
        'sunshine' => 'has_visited_sunshine',
    ];

    return $map[$route] ?? null;
}

$route = (string)($_POST['route'] ?? '');
$route = trim($route);

$flagColumn = route_to_flag($route);
if ($flagColumn === null) {
    respond([
        'status' => 'error',
        'code' => 'invalid_route',
        'message' => 'Route not allowed.',
        'allowed' => ['batoul', 'flawla', 'maizina', 'sunshine'],
    ], 400);
}

$sessionToken = session_id();

$stmt = $pdo->prepare(
    'SELECT has_visited_batoul,
            has_visited_flawla,
            has_visited_maizina,
            has_visited_sunshine,
            vip_status
     FROM vip_sessions
     WHERE session_token = :t'
);
$stmt->execute([':t' => $sessionToken]);
$row = $stmt->fetch();

if (!$row) {
    respond([
        'status' => 'error',
        'code' => 'session_row_missing',
        'message' => 'Session state missing in database.',
    ], 500);
}

// Mark this route as visited.
$sql = "UPDATE vip_sessions SET {$flagColumn} = 1 WHERE session_token = :t";
$stmt = $pdo->prepare($sql);
$stmt->execute([':t' => $sessionToken]);

// Recompute completion and unlock VIP when all four are visited.
$stmt = $pdo->prepare(
    'SELECT has_visited_batoul,
            has_visited_flawla,
            has_visited_maizina,
            has_visited_sunshine,
            vip_status
     FROM vip_sessions
     WHERE session_token = :t'
);
$stmt->execute([':t' => $sessionToken]);
$row = $stmt->fetch();

$allVisited = (
    (int)$row['has_visited_batoul'] === 1
    && (int)$row['has_visited_flawla'] === 1
    && (int)$row['has_visited_maizina'] === 1
    && (int)$row['has_visited_sunshine'] === 1
);

if ($allVisited && (string)$row['vip_status'] === 'locked') {
    $stmt = $pdo->prepare(
        "UPDATE vip_sessions SET vip_status = 'pending' WHERE session_token = :t"
    );
    $stmt->execute([':t' => $sessionToken]);
    $row['vip_status'] = 'pending';
}

respond([
    'status' => 'success',
    'route' => $route,
    'progress' => [
        'has_visited_batoul' => (int)$row['has_visited_batoul'],
        'has_visited_flawla' => (int)$row['has_visited_flawla'],
        'has_visited_maizina' => (int)$row['has_visited_maizina'],
        'has_visited_sunshine' => (int)$row['has_visited_sunshine'],
    ],
    'vip_status' => (string)$row['vip_status'],
    'vip_unlocked' => ((string)$row['vip_status'] !== 'locked'),
]);
