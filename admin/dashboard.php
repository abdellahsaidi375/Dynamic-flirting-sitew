<?php
declare(strict_types=1);

/* === <id=ADMIN_DASHBOARD> === */
require_once __DIR__ . '/../session_init.php';

// //#explaining_the_function#
// Find the most recent uploaded audio file for a session token
function find_latest_audio_for_token(string $sessionToken): ?array
{
    $safeToken = preg_replace('/[^a-zA-Z0-9_-]/', '_', $sessionToken);
    $dir = __DIR__ . '/../uploads/audio';
    if (!is_dir($dir)) {
        return null;
    }

    $pattern = $dir . '/' . $safeToken . '_*.*';
    $matches = glob($pattern);
    if (!$matches) {
        return null;
    }

    usort($matches, static function (string $a, string $b): int {
        return filemtime($b) <=> filemtime($a);
    });

    $path = $matches[0];
    $name = basename($path);

    return [
        'fs_path' => $path,
        'name' => $name,
        // Assumes uploads/ is web-accessible from document root.
        'public_url' => '../uploads/audio/' . rawurlencode($name),
    ];
}

$stmt = $pdo->query(
    'SELECT session_token,
            has_visited_batoul,
            has_visited_flawla,
            has_visited_maizina,
            has_visited_sunshine,
            is_trapped,
            batoul_attempts,
            vip_status,
            updated_at
     FROM vip_sessions
     ORDER BY updated_at DESC'
);
$rows = $stmt->fetchAll();

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>VIP Admin Dashboard</title>
    <style>
      body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 16px; background: #0b0f14; color: #e6edf3; }
      h1 { margin: 0 0 12px 0; font-size: 18px; }
      .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 12px; }
      .card { background: #111826; border: 1px solid #223044; border-radius: 12px; padding: 12px; }
      .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
      .row { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
      .badge { padding: 2px 8px; border-radius: 999px; border: 1px solid #2a3a52; background: #0f1624; font-size: 12px; }
      .muted { color: #9fb0c3; font-size: 12px; }
      .btn { border: 1px solid #2a3a52; background: #0f1624; color: #e6edf3; border-radius: 10px; padding: 8px 10px; cursor: pointer; }
      .btn:hover { background: #121c2e; }
      .btn-approve { border-color: #2f7d4a; }
      .btn-lock { border-color: #9b2c2c; }
      form { margin: 0; }
      audio { width: 100%; margin-top: 8px; }
      .flags { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-top: 8px; }
      .flags div { font-size: 12px; color: #c9d6e2; }
    </style>
  </head>
  <body>
    <h1>VIP Admin Dashboard</h1>
    <div class="muted">Shows all sessions (latest updated first). Use approve/lock to control VIP access.</div>
    <div style="height: 12px"></div>

    <div class="grid">
      <?php foreach ($rows as $r): ?>
        <?php $audio = find_latest_audio_for_token((string)$r['session_token']); ?>
        <div class="card">
          <div class="row">
            <span class="badge mono"><?php echo htmlspecialchars((string)$r['session_token'], ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="badge"><?php echo htmlspecialchars((string)$r['vip_status'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php if ((int)$r['is_trapped'] === 1): ?>
              <span class="badge">trapped</span>
            <?php endif; ?>
          </div>

          <div class="flags">
            <div>batoul: <span class="mono"><?php echo (int)$r['has_visited_batoul']; ?></span></div>
            <div>flawla: <span class="mono"><?php echo (int)$r['has_visited_flawla']; ?></span></div>
            <div>maizina: <span class="mono"><?php echo (int)$r['has_visited_maizina']; ?></span></div>
            <div>sunshine: <span class="mono"><?php echo (int)$r['has_visited_sunshine']; ?></span></div>
            <div>attempts: <span class="mono"><?php echo (int)$r['batoul_attempts']; ?></span></div>
            <div>updated: <span class="mono"><?php echo htmlspecialchars((string)$r['updated_at'], ENT_QUOTES, 'UTF-8'); ?></span></div>
          </div>

          <?php if ($audio): ?>
            <audio controls preload="metadata" src="<?php echo htmlspecialchars($audio['public_url'], ENT_QUOTES, 'UTF-8'); ?>"></audio>
            <div class="muted">Audio file: <span class="mono"><?php echo htmlspecialchars($audio['name'], ENT_QUOTES, 'UTF-8'); ?></span></div>
          <?php else: ?>
            <div class="muted" style="margin-top: 8px">No audio uploaded.</div>
          <?php endif; ?>

          <div style="height: 10px"></div>
          <div class="row">
            <form method="post" action="change_status.php">
              <input type="hidden" name="target_session_token" value="<?php echo htmlspecialchars((string)$r['session_token'], ENT_QUOTES, 'UTF-8'); ?>" />
              <input type="hidden" name="new_status" value="approved" />
              <button class="btn btn-approve" type="submit">Approve Access ✅</button>
            </form>
            <form method="post" action="change_status.php">
              <input type="hidden" name="target_session_token" value="<?php echo htmlspecialchars((string)$r['session_token'], ENT_QUOTES, 'UTF-8'); ?>" />
              <input type="hidden" name="new_status" value="locked" />
              <button class="btn btn-lock" type="submit">Revoke/Lock ❌</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </body>
</html>
/* === </id=ADMIN_DASHBOARD> === */
