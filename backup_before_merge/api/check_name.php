<?php
declare(strict_types=1);

require_once __DIR__ . '/../session_init.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'code' => 'method_not_allowed',
        'message' => 'POST required.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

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
    echo json_encode([
        'status' => 'trap',
        'route' => 'batoul_trap',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$rawName = (string)($_POST['name'] ?? '');
$name = trim(preg_replace('/\s+/u', ' ', $rawName));

$allowed = ['بتول', 'فلاولة', 'مايزينة', 'ماي سانشاين'];
if ($name === '' || !in_array($name, $allowed, true)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'code' => 'invalid_name',
        'message' => 'Name not allowed.',
        'allowed' => $allowed,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($row && $name === 'بتول' && (int)$row['has_visited_batoul'] === 1) {
    $othersDone = (
        (int)$row['has_visited_flawla'] === 1
        && (int)$row['has_visited_maizina'] === 1
        && (int)$row['has_visited_sunshine'] === 1
    );

    if (!$othersDone) {
        http_response_code(409);
        echo json_encode([
            'status' => 'error',
            'code' => 'batoul_exhausted',
            'message' => 'Explore other spaces first before returning to بتول.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$routeMap = [
    'بتول' => 'batoul',
    'فلاولة' => 'flawla',
    'مايزينة' => 'maizina',
    'ماي سانشاين' => 'sunshine',
];

echo json_encode([
    'status' => 'success',
    'route' => $routeMap[$name],
], JSON_UNESCAPED_UNICODE);
