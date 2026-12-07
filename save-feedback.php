<?php
// Stores feedback from the ADES sustainability challenge (SOG 2026).
// Each entry is appended as one row to feedback-data/feedback.csv next to this file.
header('Content-Type: text/plain; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST only'); }
$raw = file_get_contents('php://input', false, null, 0, 20000);
$d = json_decode($raw, true);
if (!is_array($d)) { http_response_code(400); exit('bad request'); }

function clean($v, $max) {
  if (is_array($v)) { $v = implode('; ', array_map('strval', $v)); }
  $v = trim(preg_replace('/[\r\n\t]+/', ' ', (string)$v));
  $v = function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max * 2);
  if ($v !== '' && strpbrk($v[0], '=+-@') !== false) { $v = "'" . $v; } // stop spreadsheet formulas
  return $v;
}

$dir = __DIR__ . '/feedback-data';
if (!is_dir($dir) && !@mkdir($dir, 0750, true)) { http_response_code(500); exit('cannot create folder'); }
if (!file_exists($dir . '/.htaccess')) { file_put_contents($dir . '/.htaccess', "Require all denied\n"); }
if (!file_exists($dir . '/index.html')) { file_put_contents($dir . '/index.html', ''); }

$file = $dir . '/feedback.csv';
$isNew = !file_exists($file);
$fh = fopen($file, 'a');
if (!$fh) { http_response_code(500); exit('cannot write'); }
flock($fh, LOCK_EX);
if ($isNew) {
  fwrite($fh, "\xEF\xBB\xBF"); // so Excel reads Arabic correctly
  fputcsv($fh, ['Received (server)', 'Submitted (visitor)', 'Language', 'Name', 'Company', 'Rating (1-5)', 'Pillar', 'Comment', 'Choices', 'Credits used', 'Ref']);
}
fputcsv($fh, [
  gmdate('Y-m-d H:i:s') . ' UTC',
  clean($d['submittedAt'] ?? '', 40),
  clean($d['language'] ?? '', 5),
  clean($d['name'] ?? '', 80),
  clean($d['company'] ?? '', 100),
  clean($d['rating'] ?? '', 2),
  clean($d['pillar'] ?? '', 60),
  clean($d['comment'] ?? '', 600),
  clean($d['choices'] ?? [], 400),
  clean($d['creditsUsed'] ?? '', 5),
  clean($d['ref'] ?? '', 20),
]);
flock($fh, LOCK_UN);
fclose($fh);
echo 'ok';
