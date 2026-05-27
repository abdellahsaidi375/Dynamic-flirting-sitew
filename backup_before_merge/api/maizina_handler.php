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
// Normalize yes/no input to a strict value
function normalize_yes_no(string $answer): ?string
{
    $answer = trim(mb_strtolower($answer, 'UTF-8'));
    if ($answer === 'yes' || $answer === 'نعم') {
        return 'yes';
    }
    if ($answer === 'no' || $answer === 'لا') {
        return 'no';
    }
    return null;
}

$stepId = trim((string)($_POST['step_id'] ?? ''));
$userAnswer = normalize_yes_no((string)($_POST['user_answer'] ?? ''));

if ($stepId === '') {
    respond([
        'status' => 'error',
        'code' => 'missing_step_id',
        'message' => 'step_id is required.',
    ], 400);
}

if ($userAnswer === null) {
    respond([
        'status' => 'error',
        'code' => 'invalid_user_answer',
        'message' => 'user_answer must be yes/no.',
    ], 400);
}

if ($stepId === 'q1_confirm') {
    respond([
        'status' => 'success',
        'route' => 'maizina',
        'step_id' => 'q1_confirm',
        'question' => 'صحيح لكن متأكدة؟',
        'answer' => 'نعم متأكدة',
    ]);
}

if ($stepId === 'q2_sure') {
    respond([
        'status' => 'success',
        'route' => 'maizina',
        'step_id' => 'q2_sure',
        'question' => 'يعني متأكدة ميةمية؟؟؟',
        'answer' => 'هيه متأكدة ميةمية',
    ]);
}

if ($stepId !== 'q3_game') {
    respond([
        'status' => 'error',
        'code' => 'invalid_step_id',
        'message' => 'Unknown step_id.',
        'allowed' => ['q1_confirm', 'q2_sure', 'q3_game'],
    ], 400);
}

// q3_game
if ($userAnswer === 'yes') {
    respond([
        'status' => 'success',
        'route' => 'maizina',
        'step_id' => 'q3_game',
        'question' => 'وود يو بي ماي زينة؟',
        'result' => 'accepted',
    ]);
}

if (!isset($_SESSION['maizina_no_clicks'])) {
    $_SESSION['maizina_no_clicks'] = 0;
}
$_SESSION['maizina_no_clicks'] = (int)$_SESSION['maizina_no_clicks'] + 1;
$clicks = (int)$_SESSION['maizina_no_clicks'];

if ($clicks === 1) {
    respond([
        'status' => 'success',
        'route' => 'maizina',
        'step_id' => 'q3_game',
        'question' => 'وود يو بي ماي زينة؟',
        'result' => 'rejected',
        'no_clicks' => $clicks,
        'message' => 'لازم فرصة ثانية بسيف عليه',
    ]);
}

if ($clicks === 2 || $clicks === 3) {
    $themes = [
        ['id' => 'theme_neon_arcade', 'label' => 'Neon Arcade'],
        ['id' => 'theme_pastel_glitch', 'label' => 'Pastel Glitch'],
        ['id' => 'theme_desert_night', 'label' => 'Desert Night'],
    ];
    $theme = $themes[($clicks - 2) % count($themes)];

    respond([
        'status' => 'success',
        'route' => 'maizina',
        'step_id' => 'q3_game',
        'question' => 'وود يو بي ماي زينة؟',
        'result' => 'rejected',
        'no_clicks' => $clicks,
        'theme' => $theme,
        'action' => 'change_theme',
    ]);
}

if ($clicks === 4) {
    respond([
        'status' => 'success',
        'route' => 'maizina',
        'step_id' => 'q3_game',
        'question' => 'وود يو بي ماي زينة؟',
        'result' => 'rejected',
        'no_clicks' => $clicks,
        'action' => 'game_overlay',
        'overlay' => [
            'style' => 'translucent_black_rect',
            'lines' => ['تمت المهمة بنجاح', 'تم قبول التحدي'],
            'alt_lines' => ['إخفاق...', 'تم قبول التحدي'],
        ],
    ]);
}

// clicks >= 5: Infinite autonomous AI persona phase
$speechBubbles = [
    'امرني عبدو',
    'الله غالب',
    'حتى انا سامط',
    'تكرهيش؟',
    'هههه',
    'ههههه',
    'هههههههه',
];

$emojiStates = [
    'purple_devil',
    'pleading',
    'angry',
    'crying',
];

$bubble = $speechBubbles[random_int(0, count($speechBubbles) - 1)];
$emoji = $emojiStates[random_int(0, count($emojiStates) - 1)];

respond([
    'status' => 'success',
    'route' => 'maizina',
    'step_id' => 'q3_game',
    'question' => 'وود يو بي ماي زينة؟',
    'result' => 'rejected',
    'no_clicks' => $clicks,
    'action' => 'ai_persona',
    'persona' => [
        'bubble' => $bubble,
        'emoji_state' => $emoji,
        'visual' => [
            'type' => 'floating_avatar_button',
            'features' => ['blinking_eyes', 'mouth', 'smart_expressions'],
        ],
        'evasion' => [
            'mode' => 'cursor_escape',
            'shift_times' => 3,
            'return_to_origin' => 1,
        ],
    ],
]);
