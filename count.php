<?php
// KradasSor "documents created" counter.
// GET  /count.php        -> {"count":N}
// POST /count.php?up=1   -> adds 1, returns {"count":N}
// Data is kept outside public_html so it is never overwritten by a deploy.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('X-Accel-Expires: 0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$dir = dirname(__DIR__) . '/kradassor_data';
if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
$file = $dir . '/count.json';
$ips  = $dir . '/ips.json';

$up = isset($_GET['up']) && $_SERVER['REQUEST_METHOD'] === 'POST';

$fh = @fopen($file, 'c+');
if (!$fh) { http_response_code(500); echo '{"count":null}'; exit; }
flock($fh, $up ? LOCK_EX : LOCK_SH);
$raw  = stream_get_contents($fh);
$data = json_decode($raw ?: '{}', true);
$n    = isset($data['count']) ? (int)$data['count'] : 0;

if ($up) {
  // simple abuse guard: at most 1 count per 3 seconds and 300 per day for each visitor IP
  $ip  = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|kradassor');
  $now = time();
  $day = gmdate('Ymd');
  $log = json_decode(@file_get_contents($ips) ?: '{}', true);
  if (!is_array($log) || ($log['_d'] ?? '') !== $day) { $log = ['_d' => $day]; }
  $e = $log[$ip] ?? ['t' => 0, 'c' => 0];
  if ($now - $e['t'] >= 3 && $e['c'] < 300) {
    $n++;
    $log[$ip] = ['t' => $now, 'c' => $e['c'] + 1];
    ftruncate($fh, 0); rewind($fh);
    fwrite($fh, json_encode(['count' => $n, 'updated' => gmdate('c')]));
    fflush($fh);
    @file_put_contents($ips, json_encode($log), LOCK_EX);
  }
}
flock($fh, LOCK_UN);
fclose($fh);
echo json_encode(['count' => $n]);
