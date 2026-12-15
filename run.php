<?php
// 35 Frames: location pages made distinct, venue lists replaced (15 Dec 2026).
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('a0193c798db93c027e69067fc0f1db8a3d057658a3eb9bfd9ad50db158b2b74d', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
@set_time_limit(120);
$mode = $_GET['mode'] ?? 'preview'; $apply = ($mode === 'apply');
$root = dirname(__DIR__); $here = __DIR__;
if ($mode === 'cleanup') {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($here, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); }
    @rmdir($here); echo is_dir($here) ? "cleanup incomplete\n" : "cleanup done\n"; exit;
}
$bk = dirname($root) . '/_old_site_backups/locations_dec15';
if ($mode === 'restore') {
    $n = 0; foreach (glob($bk . '/bangalore/*.html') as $f) { if (copy($f, $root . '/bangalore/' . basename($f))) $n++; }
    echo "Restored $n files from $bk\n"; exit;
}
$D = json_decode(file_get_contents($here . '/data.json'), true);
$log = []; $todo = [];
foreach ($D as $rel => $x) {
    $p = $root . '/' . $rel;
    if (!is_file($p)) { $log[] = "MISSING $rel"; continue; }
    $m = md5_file($p);
    if ($m === $x['md5_new']) { $log[] = "already updated $rel"; continue; }
    if ($m !== $x['md5_old']) { $log[] = "CHANGED ON SERVER, skipped $rel ($m)"; continue; }
    if (md5($x['new']) !== $x['md5_new']) { $log[] = "DATA CHECK FAILED $rel"; continue; }
    $todo[$rel] = $x['new']; $log[] = "ready $rel";
}
echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($todo) . "\n";
if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }
if (!is_dir($bk . '/bangalore') && !@mkdir($bk . '/bangalore', 0755, true)) { echo "BACKUP DIR FAILED\n"; exit; }
foreach ($todo as $rel => $c) { if (!copy($root . '/' . $rel, $bk . '/' . $rel)) { echo "BACKUP FAILED $rel\n"; exit; } }
echo "Backup: $bk\n";
$ok = 0; foreach ($todo as $rel => $c) { if (file_put_contents($root . '/' . $rel, $c) !== false) $ok++; else echo "WRITE FAILED $rel\n"; }
echo "Files written: $ok\nDone.\n";
