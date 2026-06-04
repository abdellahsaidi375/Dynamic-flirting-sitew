<?php
declare(strict_types=1);

/* === <id=BATOUL_HANDLER> === */
require_once __DIR__ . '/../session_init.php';
require_once __DIR__ . '/_http.php';

json_header();
require_method('POST', [
    'status' => 'error',
    'code' => 'method_not_allowed',
    'message' => 'POST required.',
]);

function normalize_answer(string $answer): string
{
    $answer = trim(preg_replace('/\s+/u', ' ', $answer));
    return mb_strtolower($answer, 'UTF-8');
}

function validate_yes_no(string $answer): ?string
{
    if (in_array($answer, ['نعم', 'yes'], true)) return 'yes';
    if (in_array($answer, ['لا', 'no'], true)) return 'no';
    return null;
}

$sessionToken = session_id();

$stmt = $pdo->prepare('SELECT is_trapped FROM vip_sessions WHERE session_token = :t');
$stmt->execute([':t' => $sessionToken]);
$row = $stmt->fetch();

if ($row && (int)$row['is_trapped'] === 1) {
    respond([
        'status' => 'trap',
        'action' => 'trigger_black_screen',
        'text' => 'زعما نتي مريضة ايا هاكي',
    ]);
}

$stage = trim((string)($_POST['stage'] ?? ''));
$answer = normalize_answer((string)($_POST['answer'] ?? ''));

if ($stage === '') {
    respond([
        'status' => 'error',
        'code' => 'missing_stage',
        'message' => 'stage is required.',
    ], 400);
}

if ($stage === 'q1_name_check') {
    respond([
        'status' => 'success',
        'stage' => 'q1_name_check',
        'question' => 'هل تعلمين مدى قيمة هذا الاسم عندي؟',
        'buttons' => ['نعم'],
        'response' => 'صحيح هذا سبب سحر b-magic',
    ]);
}

if ($stage === 'q2_first_meet') {
    $result = validate_yes_no($answer);
    if ($result === null) {
        respond([
            'status' => 'error',
            'code' => 'invalid_answer',
            'message' => 'answer must be yes/no.',
        ], 400);
    }

    $response = ($result === 'yes')
        ? ['response' => 'مازلت اضحك على ذلك اليوم']
        : ['meme' => 'angry_cat', 'text' => 'نجري وراك'];

    respond([
        'status' => 'success',
        'stage' => 'q2_first_meet',
        'question' => 'هل تذكرين اول يوم التقينا؟',
        ...$response
    ]);
}

if ($stage === 'q3_time_passed') {
    if (in_array($answer, ['لا', 'no'], true)) {
        respond([
            'status' => 'success',
            'stage' => 'q3_time_passed',
            'question' => 'كم مر من الوقت؟',
            'text' => 'ولاك!!!!! (حتى انا نسيته ToT)',
            'delayed' => [
                'ms' => 2500,
                'text' => 'انا لا احسب الوقت عندما اكون سعيد، ;)',
            ],
        ]);
    }

    // Any non-empty text answer is accepted.
    if ($answer === '') {
        respond([
            'status' => 'error',
            'code' => 'missing_answer',
            'message' => 'answer is required.',
        ], 400);
    }

    respond([
        'status' => 'success',
        'stage' => 'q3_time_passed',
        'question' => 'كم مر من الوقت؟',
        'text' => 'ذا هو الصح',
    ]);
}

if ($stage === 'q4_tlemcen') {
    $isYes = in_array($answer, ['نعم', 'قطعا نعم', 'yes', 'definitely yes'], true);
    $isNo = in_array($answer, ['لا', 'no'], true);

    if (!$isYes && !$isNo) {
        respond([
            'status' => 'error',
            'code' => 'invalid_answer',
            'message' => 'answer must be نعم/لا.',
        ], 400);
    }

    if ($isYes) {
        respond([
            'status' => 'success',
            'stage' => 'q4_tlemcen',
            'action' => 'confirm_promise',
            'text' => 'انت متأكد ميةمية؟ يعني ذا وعد؟',
        ]);
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'UPDATE vip_sessions
             SET batoul_attempts = batoul_attempts + 1
             WHERE session_token = :t'
        );
        $stmt->execute([':t' => $sessionToken]);

        $stmt = $pdo->prepare(
            'SELECT batoul_attempts FROM vip_sessions WHERE session_token = :t'
        );
        $stmt->execute([':t' => $sessionToken]);
        $attempts = (int)($stmt->fetch()['batoul_attempts'] ?? 0);

        if ($attempts >= 3) {
            $stmt = $pdo->prepare(
                'UPDATE vip_sessions SET is_trapped = 1 WHERE session_token = :t'
            );
            $stmt->execute([':t' => $sessionToken]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        respond([
            'status' => 'error',
            'code' => 'db_error',
            'message' => 'Database error.',
        ], 500);
    }

    if ($attempts === 1) {
        respond([
            'status' => 'success',
            'stage' => 'q4_tlemcen',
            'action' => 'crash_1',
            'text' => 'تم كسر شعور النظام، يرجى الرفرش من اجل فرصة ثانية',
            'batoul_attempts' => $attempts,
        ]);
    }

    if ($attempts === 2) {
        respond([
            'status' => 'success',
            'stage' => 'q4_tlemcen',
            'action' => 'crash_2',
            'text' => 'يلعن ابليس',
            'alert' => 'جرب واش درت وراح تستغل مليح',
            'batoul_attempts' => $attempts,
        ]);
    }

    respond([
        'status' => 'trap',
        'stage' => 'q4_tlemcen',
        'action' => 'trigger_black_screen',
        'text' => 'زعما نتي مريضة ايا هاكي',
        'batoul_attempts' => $attempts,
    ]);
}

respond([
    'status' => 'error',
    'code' => 'invalid_stage',
    'message' => 'Unknown stage.',
    'allowed' => ['q1_name_check', 'q2_first_meet', 'q3_time_passed', 'q4_tlemcen'],
], 400);
/* === </id=BATOUL_HANDLER> === */
