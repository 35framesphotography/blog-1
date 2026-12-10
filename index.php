<?php
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '70c8c99fdbd24badf32ce220') { http_response_code(404); exit; }
$go = isset($_GET['go']);
$P = json_decode(gzdecode(base64_decode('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')), true);
if (!is_array($P) || empty($P['pages'])) { echo "PLAN UNREADABLE - NOT APPLIED\n"; exit; }
$site = dirname(__DIR__); $src = __DIR__ . '/img'; $dst = $site . '/' . $P['imgdir'];
$ok = true; $copy = [];
foreach ($P['imgs'] as $fn => $md5) {
  $a = "$src/$fn"; $b = "$dst$fn";
  if (!is_file($a) || md5_file($a) !== $md5) { echo "IMAGE MISSING/BAD $fn\n"; $ok = false; continue; }
  if (is_file($b)) { if (md5_file($b) === $md5) { echo "already there $fn\n"; continue; } echo "NAME TAKEN $fn\n"; $ok = false; continue; }
  $copy[] = [$a, $b, $fn];
}
echo count($copy) . " photos to add\n";
$out = [];
foreach ($P['pages'] as $f) {
  $path = $site . '/' . $f['path']; $s = @file_get_contents($path);
  if ($s === false) { echo "MISSING {$f['path']}\n"; $ok = false; continue; }
  if (md5($s) !== $f['md5_before']) { echo "CHANGED SINCE CHECK {$f['path']}\n"; $ok = false; continue; }
  $t = $s;
  foreach ($f['subs'] as $i => $r) { $n = substr_count($t, $r[0]); if ($n !== $r[2]) { echo "MISMATCH {$f['path']} #$i ($n)\n"; $ok = false; } $t = str_replace($r[0], $r[1], $t); }
  if (md5($t) !== $f['md5_after']) { echo "RESULT DIFFERS {$f['path']}\n"; $ok = false; }
  $out[] = [$path, $s, $t, $f['path']]; echo "checked {$f['path']} (" . count($f['subs']) . " edits)\n";
}
if (!$ok) { echo "NOT APPLIED\n"; exit; }
if (!$go) { echo "PREVIEW OK\n"; exit; }
foreach ($copy as $c) { if (!copy($c[0], $c[1]) || md5_file($c[1]) !== md5_file($c[0])) { echo "COPY FAILED {$c[2]}\n"; exit; } }
echo count($copy) . " photos added\n";
foreach ($out as $o) { $bak = $o[0] . '.20261210img.bak'; if (!file_exists($bak) && file_put_contents($bak, $o[1]) === false) { echo "BACKUP FAILED {$o[3]}\n"; exit; } }
foreach ($out as $o) { $w = file_put_contents($o[0], $o[2]); echo ($w === strlen($o[2]) ? "written" : "WRITE FAILED") . " {$o[3]}\n"; }
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $p = "$d/$x"; (is_dir($p) && !is_link($p)) ? $rm($p) : @unlink($p); } @rmdir($d); };
$rm(__DIR__);
echo "DONE - temp folder removed: " . (is_dir(__DIR__) ? "no" : "yes") . "\n";
