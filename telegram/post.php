<?php
// KradasSor Telegram auto-poster.
// Runs from cron on the cPanel server (not web-accessible: lives in ~/repositories).
// Reads telegram/queue.json and posts every item whose time has come, once.
// Secrets live outside the repo:  ~/kradassor_data/tg.json  {"token":"123:ABC","chat":"@kradassor"}
if (php_sapi_name() !== 'cli') { http_response_code(404); exit; }
date_default_timezone_set('Asia/Phnom_Penh');
$home = getenv('HOME') ?: dirname(__DIR__, 3);
$data = $home . '/kradassor_data';
$repo = dirname(__DIR__);
@mkdir($data, 0700, true);
$log = function ($m) use ($data) { file_put_contents("$data/tg_log.txt", date('Y-m-d H:i:s') . "  $m\n", FILE_APPEND); };

$lock = fopen("$data/tg.lock", 'c');
if (!flock($lock, LOCK_EX | LOCK_NB)) exit;            // another run is still going

$cfg = json_decode(@file_get_contents("$data/tg.json"), true);
if (empty($cfg['token']) || empty($cfg['chat'])) { $log('missing ~/kradassor_data/tg.json'); exit; }
$queue = json_decode(@file_get_contents("$repo/telegram/queue.json"), true);
if (!is_array($queue)) { $log('queue.json missing or invalid'); exit; }
$sent = json_decode(@file_get_contents("$data/tg_sent.json"), true) ?: [];

function tg($token, $method, $fields) {
  $ch = curl_init("https://api.telegram.org/bot$token/$method");
  curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $fields, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 120]);
  $r = curl_exec($ch); $err = curl_error($ch); curl_close($ch);
  $j = json_decode($r ?: '', true);
  return [$j && !empty($j['ok']), $j['description'] ?? $err ?: 'unknown error'];
}

$now = time();
foreach ($queue as $p) {
  $id = $p['id'] ?? ''; if ($id === '' || isset($sent[$id])) continue;
  $at = strtotime($p['at'] ?? ''); if (!$at) { $log("$id: bad time"); continue; }
  if ($at > $now) continue;                              // not yet
  if ($now - $at > 6 * 3600) { $sent[$id] = 'skipped-late'; $log("$id: more than 6h late, skipped"); continue; }
  $f = ['chat_id' => $cfg['chat'], 'parse_mode' => 'HTML'];
  // Buttons: the item's own "buttons", else telegram/buttons.json. Each row is a list of {text,url}; "buttons":false turns them off.
  $rows = array_key_exists('buttons', $p) ? $p['buttons'] : (json_decode(@file_get_contents("$repo/telegram/buttons.json"), true) ?: []);
  if ($rows) {
    $kb = [];
    foreach ($rows as $row) { if (isset($row['url'])) $row = [$row]; $r = [];
      foreach ($row as $b) if (!empty($b['text']) && preg_match('~^https://~', $b['url'] ?? '')) $r[] = ['text' => $b['text'], 'url' => $b['url']];
      if ($r) $kb[] = $r; }
    if ($kb) $f['reply_markup'] = json_encode(['inline_keyboard' => $kb], JSON_UNESCAPED_UNICODE);
  }
  $media = $p['photo'] ?? $p['video'] ?? null;
  if ($media) {
    $path = realpath("$repo/" . $media);
    if (!$path || strpos($path, realpath("$repo/telegram/media")) !== 0) { $log("$id: media not found"); continue; }
    $kind = isset($p['photo']) ? 'photo' : 'video';
    $f[$kind] = new CURLFile($path); $f['caption'] = $p['text'] ?? '';
    if ($kind === 'video') { $f['supports_streaming'] = 'true';
      foreach (['width','height','duration'] as $k) if (!empty($p[$k])) $f[$k] = (string)$p[$k];
      if (!empty($p['cover']) && ($c = realpath("$repo/" . $p['cover'])) && strpos($c, realpath("$repo/telegram/media")) === 0) { $f['thumbnail'] = new CURLFile($c); $f['cover'] = new CURLFile($c); } }
    [$ok, $msg] = tg($cfg['token'], $kind === 'photo' ? 'sendPhoto' : 'sendVideo', $f);
  } else {
    $f['text'] = $p['text'] ?? ''; $f['link_preview_options'] = json_encode(['is_disabled' => empty($p['preview'])]);
    [$ok, $msg] = tg($cfg['token'], 'sendMessage', $f);
  }
  if ($ok) { $sent[$id] = date('c'); $log("$id: posted"); }
  else { $log("$id: FAILED $msg"); }
  file_put_contents("$data/tg_sent.json", json_encode($sent, JSON_PRETTY_PRINT));
  sleep(2);
}
file_put_contents("$data/tg_sent.json", json_encode($sent, JSON_PRETTY_PRINT));
