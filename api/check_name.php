<?php
declare(strict_types=1);

/* === <id=CHECK_NAME> === */
require_once __DIR__ . '/../session_init.php';
require_once __DIR__ . '/_http.php';

json_header();
require_method('POST', [
        'status' => 'error',
        'code' => 'method_not_allowed',
        'message' => 'POST required.',
    ]);

$sessionToken = session_id();

$stmt = $pdo->prepare(
    'SELECT is_trapped,
            has_visited_batoul,
            has_visited_flawla,
            has_visited_maizina,
            has_visited_sunshine
     FROM vip_sessions
     WHERE session_token = :t'
);
$stmt->execute([':t' => $sessionToken]);
$row = $stmt->fetch();

if ($row && (int)$row['is_trapped'] === 1) {
    respond([
        'status' => 'trap',
        'route' => 'batoul_trap',
    ]);
}

$rawName = (string)($_POST['name'] ?? '');
$name = trim(preg_replace('/\s+/u', ' ', $rawName));

$allowed = ['بتول', 'فلاولة', 'مايزينة', 'ماي سانشاين'];
if ($name === '' || !in_array($name, $allowed, true)) {
    respond([
        'status' => 'error',
        'code' => 'invalid_name',
        'message' => 'Name not allowed.',
        'allowed' => $allowed,
    ], 400);
}

if ($row && $name === 'بتول' && (int)$row['has_visited_batoul'] === 1) {
    $othersDone = (
        (int)$row['has_visited_flawla'] === 1
        && (int)$row['has_visited_maizina'] === 1
        && (int)$row['has_visited_sunshine'] === 1
    );

    if (!$othersDone) {
        respond([
            'status' => 'error',
            'code' => 'batoul_exhausted',
            'message' => 'Explore other spaces first before returning to بتول.',
        ], 409);
    }
}

$routeMap = [
    'بتول' => 'batoul',
    'فلاولة' => 'flawla',
    'مايزينة' => 'maizina',
    'ماي سانشاين' => 'sunshine',
];

respond([
    'status' => 'success',
    'route' => $routeMap[$name],
]);
/* === </id=CHECK_NAME> === */
