<?php
// 35 Frames: from 1 Jan 2027 the studio is shown as open 9 AM-9 PM instead of "by appointment" (agreed by Somu 15 Dec 2026).
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('87d4c87ed015ecc412fbbae10918f3de540f87935200909f6ad0b8c5ae4492f4', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
$mode = $_GET['mode'] ?? 'preview'; $apply = ($mode === 'apply');
$root = dirname(__DIR__); $here = __DIR__;
$bk = dirname($root) . '/_old_site_backups/appt_jan2027';
if ($mode === 'cleanup') {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($here, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); }
    @rmdir($here); echo is_dir($here) ? "cleanup incomplete\n" : "cleanup done\n"; exit;
}
if ($mode === 'restore') { $n = 0; foreach (['index.html', 'contact.html'] as $r) if (is_file("$bk/$r") && copy("$bk/$r", "$root/$r")) $n++; echo "Restored $n files\n"; exit; }
$now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
if ($apply && $now < new DateTime('2027-01-01 00:00:00', new DateTimeZone('Asia/Kolkata'))) { echo "Not before 1 January 2027 (now " . $now->format('Y-m-d H:i') . " IST). Nothing written.\n"; exit; }
$R = json_decode(file_get_contents($here . '/data.json'), true);
$log = []; $out = []; $orig = []; $okAll = true;
foreach ($R as $rel => $reps) {
    $h = file_get_contents("$root/$rel"); $orig[$rel] = $h;
    foreach ($reps as [$a, $b, $want]) {
        $n = substr_count($h, $a);
        if ($n === 0 && substr_count($h, $b) >= 1) { $log[] = "already done in $rel: " . substr($b, 0, 50); continue; }
        if ($n !== $want) { $log[] = "COUNT $n (expected $want), skipped in $rel: " . substr($a, 0, 50); $okAll = false; continue; }
        $h = str_replace($a, $b, $h); $log[] = "ok $rel ($n): " . substr($b, 0, 60);
    }
    if ($h !== $orig[$rel]) $out[$rel] = $h;
}
echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($out) . ($okAll ? "" : "  (some text had changed on the site and was skipped)") . "\n";
if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }
@mkdir($bk, 0755, true);
foreach ($out as $rel => $c) { if (file_put_contents("$bk/$rel", $orig[$rel]) === false) { echo "BACKUP FAILED $rel\n"; exit; } }
$w = 0; foreach ($out as $rel => $c) { if (file_put_contents("$root/$rel", $c) !== false) $w++; }
echo "Backup: $bk\nFiles written: $w\nDone.\n";
