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
