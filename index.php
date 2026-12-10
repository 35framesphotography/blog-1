<?php
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '0e082d60aec92882a65ed8b3') { http_response_code(404); exit; }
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
