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
// Read vip_status for current session
function get_vip_status(PDO $pdo, string $sessionToken): ?string
{
    $stmt = $pdo->prepare('SELECT vip_status FROM vip_sessions WHERE session_token = :t');
    $stmt->execute([':t' => $sessionToken]);
    $row = $stmt->fetch();
    return $row ? (string)$row['vip_status'] : null;
}

// //#explaining_the_function#
// Basic MIME detection for uploaded temp file
function detect_mime(string $tmpPath): string
{
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    return is_string($mime) ? $mime : 'application/octet-stream';
}

$sessionToken = session_id();
$vipStatus = get_vip_status($pdo, $sessionToken);

if ($vipStatus === null) {
    respond([
        'status' => 'error',
        'code' => 'session_row_missing',
        'message' => 'Session state missing in database.',
    ], 500);
}

if ($vipStatus === 'locked') {
    respond([
        'status' => 'error',
        'code' => 'vip_locked',
        'message' => 'VIP is locked.',
    ], 403);
}

if (!isset($_FILES['audio_blob'])) {
    respond([
        'status' => 'error',
        'code' => 'missing_file',
        'message' => 'audio_blob is required.',
    ], 400);
}

$file = $_FILES['audio_blob'];
if (!is_array($file) || !isset($file['error'], $file['tmp_name'], $file['size'], $file['name'])) {
    respond([
        'status' => 'error',
        'code' => 'invalid_upload',
        'message' => 'Upload payload invalid.',
    ], 400);
}

if ((int)$file['error'] !== UPLOAD_ERR_OK) {
    respond([
        'status' => 'error',
        'code' => 'upload_error',
        'message' => 'Upload failed.',
        'upload_error' => (int)$file['error'],
    ], 400);
}

$maxBytes = 5 * 1024 * 1024;
if ((int)$file['size'] <= 0 || (int)$file['size'] > $maxBytes) {
    respond([
        'status' => 'error',
        'code' => 'file_too_large',
        'message' => 'File exceeds 5MB limit.',
    ], 413);
}

$tmpPath = (string)$file['tmp_name'];
$mime = detect_mime($tmpPath);
$allowedMimes = ['audio/webm', 'audio/ogg'];
if (!in_array($mime, $allowedMimes, true)) {
    respond([
        'status' => 'error',
        'code' => 'unsupported_mime',
        'message' => 'Unsupported audio type.',
        'mime' => $mime,
        'allowed' => $allowedMimes,
    ], 415);
}

$ext = $mime === 'audio/ogg' ? 'ogg' : 'webm';
$safeToken = preg_replace('/[^a-zA-Z0-9_-]/', '_', $sessionToken);
$stamp = gmdate('Ymd_His');
$rand = bin2hex(random_bytes(4));
$filename = $safeToken . '_' . $stamp . '_' . $rand . '.' . $ext;

$targetDir = realpath(__DIR__ . '/../uploads/audio');
if ($targetDir === false) {
    $targetDir = __DIR__ . '/../uploads/audio';
}

if (!is_dir($targetDir) && !mkdir($targetDir, 0700, true)) {
    respond([
        'status' => 'error',
        'code' => 'storage_unavailable',
        'message' => 'Audio storage directory missing.',
    ], 500);
}

$targetPath = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

if (!move_uploaded_file($tmpPath, $targetPath)) {
    respond([
        'status' => 'error',
        'code' => 'store_failed',
        'message' => 'Failed to store uploaded audio.',
    ], 500);
}

respond([
    'status' => 'success',
    'route' => 'vip',
    'message' => 'Voice note received.',
    'vip_status' => $vipStatus,
    'file' => [
        'stored_name' => $filename,
        'mime' => $mime,
        'size_bytes' => (int)$file['size'],
    ],
    'next' => 'await_admin_approval',
]);
