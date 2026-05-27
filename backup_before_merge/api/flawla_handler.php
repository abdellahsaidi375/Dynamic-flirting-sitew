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

$raw = (string)($_POST['rating_value'] ?? '');
$raw = trim($raw);

if ($raw === '' || !is_numeric($raw)) {
    respond([
        'status' => 'error',
        'code' => 'invalid_rating',
        'message' => 'rating_value must be numeric.',
    ], 400);
}

$ratingValue = $raw;

$text = 'ياك خبرتك ديك المرة كون يقولولي نقيمك على عشرة نقول مش ممكن ونعطيك 37 كتقييم موضوعي، ستغليتي روحك فالمراية كي دايرة؟ روحي روحي قال ' . $ratingValue;

respond([
    'status' => 'success',
    'route' => 'flawla',
    'rating_value' => $ratingValue,
    'text' => $text,
    'audio' => [
        'intro' => 'flawla_intro',
        'song' => 'flawla_song',
        'sequence' => ['intro', 'song'],
    ],
]);
