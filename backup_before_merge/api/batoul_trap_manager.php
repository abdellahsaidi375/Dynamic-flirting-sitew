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

// //#explaining_the_function#
// Fetch current vip_sessions trap state for this session
function get_trap_state(PDO $pdo, string $sessionToken): ?array
{
    $stmt = $pdo->prepare('SELECT is_trapped FROM vip_sessions WHERE session_token = :t');
    $stmt->execute([':t' => $sessionToken]);
    $row = $stmt->fetch();
    return $row ?: null;
}

$sessionToken = session_id();
$actionType = trim((string)($_POST['action_type'] ?? ''));

if ($actionType === '') {
    respond([
        'status' => 'error',
        'code' => 'missing_action_type',
        'message' => 'action_type is required.',
    ], 400);
}

if ($actionType === 'request_recovery') {
    $answer = trim((string)($_POST['answer'] ?? ''));
    $isYes = in_array($answer, ['Yes', 'yes', 'نعم'], true);

    if (!$isYes) {
        respond([
            'status' => 'success',
            'action_type' => 'request_recovery',
            'action' => 'no_op',
        ]);
    }

    $state = get_trap_state($pdo, $sessionToken);
    if (!$state || (int)$state['is_trapped'] !== 1) {
        respond([
            'status' => 'error',
            'code' => 'not_trapped',
            'message' => 'Trap is not active.',
        ], 409);
    }

    respond([
        'status' => 'success',
        'action_type' => 'request_recovery',
        'message' => 'عرفي شا ديري دوكا',
        'action' => 'reveal_unstable_no_button',
    ]);
}

if ($actionType === 'trigger_stickman') {
    $state = get_trap_state($pdo, $sessionToken);
    if (!$state || (int)$state['is_trapped'] !== 1) {
        respond([
            'status' => 'error',
            'code' => 'not_trapped',
            'message' => 'Trap is not active.',
        ], 409);
    }

    $stmt = $pdo->prepare('UPDATE vip_sessions SET is_trapped = 0 WHERE session_token = :t');
    $stmt->execute([':t' => $sessionToken]);

    respond([
        'status' => 'success',
        'action_type' => 'trigger_stickman',
        'action' => 'stickman_sequence',
        'sequence' => [
            'fade_out',
            'stickman_door_animation',
            'blink_transition',
            'return_to_unstable_phase',
        ],
        'released' => 1,
    ]);
}

if ($actionType === 'random_no_click') {
    if (!isset($_SESSION['batoul_no_clicks'])) {
        $_SESSION['batoul_no_clicks'] = 0;
    }
    $_SESSION['batoul_no_clicks'] = (int)$_SESSION['batoul_no_clicks'] + 1;
    $count = (int)$_SESSION['batoul_no_clicks'];

    $phrases = [
        'لا تلوموني وشمسي بعيد',
        'عبالي تخدمي هاد الصيف مام أنا، بصح لازم نفوت عليك، وخودي راحتك مع زر لا',
    ];
    $modifiers = ['hide_button', 'disable_button', 'explode_button', 'stickman_swimming'];

    $text = $phrases[($count - 1) % count($phrases)];
    $modifier = $modifiers[($count - 1) % count($modifiers)];

    respond([
        'status' => 'success',
        'action_type' => 'random_no_click',
        'count' => $count,
        'text' => $text,
        'modifier' => $modifier,
    ]);
}

respond([
    'status' => 'error',
    'code' => 'invalid_action_type',
    'message' => 'Unknown action_type.',
    'allowed' => ['request_recovery', 'trigger_stickman', 'random_no_click'],
], 400);
