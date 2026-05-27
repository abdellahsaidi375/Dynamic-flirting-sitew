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

// //#explaining_the_function#
// Quick JSON response helper
function respond(array $payload, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$token = trim((string)($_POST['target_session_token'] ?? ''));
$newStatus = trim((string)($_POST['new_status'] ?? ''));

if ($token === '' || $newStatus === '') {
    respond([
        'status' => 'error',
        'code' => 'missing_params',
        'message' => 'target_session_token and new_status are required.',
    ], 400);
}

$allowed = ['approved', 'locked'];
if (!in_array($newStatus, $allowed, true)) {
    respond([
        'status' => 'error',
        'code' => 'invalid_status',
        'message' => 'new_status must be approved or locked.',
        'allowed' => $allowed,
    ], 400);
}

$stmt = $pdo->prepare('UPDATE vip_sessions SET vip_status = :s WHERE session_token = :t');
$stmt->execute([
    ':s' => $newStatus,
    ':t' => $token,
]);

respond([
    'status' => 'success',
    'updated_token' => $token,
    'new_status' => $newStatus,
]);
