<?php
// 35 Frames: Seemantham title, homepage description, Services pre-wedding paid-pass note (15 Dec 2026 evening).
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('0cf3dd07a43ecc0a86c9f1f9421dac808b429335effc8b66e3102ded70b78dc9', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
$mode = $_GET['mode'] ?? 'preview'; $apply = ($mode === 'apply');
$root = dirname(__DIR__); $here = __DIR__;
$bk = dirname($root) . '/_old_site_backups/fix3_dec15';
if ($mode === 'cleanup') {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($here, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); }
    @rmdir($here); echo is_dir($here) ? "cleanup incomplete\n" : "cleanup done\n"; exit;
}
if ($mode === 'restore') {
    $n = 0; $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($bk, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) { $rel = substr($f->getPathname(), strlen($bk) + 1); if (copy($f->getPathname(), "$root/$rel")) $n++; }
    echo "Restored $n files\n"; exit;
}
$R = json_decode(file_get_contents("$here/data.json"), true);
$log = []; $out = []; $orig = [];
foreach ($R as $r) {
    $done = false;
    foreach ($r['files'] as $rel) {
        if (!is_file("$root/$rel")) continue;
        $h = $out[$rel] ?? file_get_contents("$root/$rel"); if (!isset($orig[$rel])) $orig[$rel] = $h;
        $n = substr_count($h, $r['find']);
        if ($n === 0) { if (strpos($h, $r['replace']) !== false) { $log[] = "already done in $rel"; $done = true; break; } continue; }
        if ($n !== $r['count']) { $log[] = "COUNT $n (expected {$r['count']}) in $rel, skipped"; $done = true; break; }
        $out[$rel] = str_replace($r['find'], $r['replace'], $h); $log[] = "ok $rel: " . mb_substr(strip_tags($r['replace']), 0, 70); $done = true; break;
    }
    if (!$done) $log[] = "NOT FOUND in " . implode(' / ', $r['files']);
}
echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($out) . "\n";
if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }
foreach ($out as $rel => $c) { $t = "$bk/$rel"; @mkdir(dirname($t), 0755, true); if (file_put_contents($t, $orig[$rel]) === false) { echo "BACKUP FAILED $rel\n"; exit; } }
$w = 0; foreach ($out as $rel => $c) { if (file_put_contents("$root/$rel", $c) !== false) $w++; }
echo "Backup: $bk\nFiles written: $w\nDone.\n";
