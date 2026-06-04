<?php
declare(strict_types=1);

/* === <id=CHANGE_STATUS> === */
require_once __DIR__ . '/../session_init.php';
require_once __DIR__ . '/../api/_http.php';

json_header();
require_method('POST', [
    'status' => 'error',
    'code' => 'method_not_allowed',
    'message' => 'POST required.',
]);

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
/* === </id=CHANGE_STATUS> === */
