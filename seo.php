<?php
// 35 Frames — Couple page merged into Pre-Wedding, 9 Dec 2026. Preview by default; &go=apply writes. Backs up first, then removes itself.
if (($_GET['k'] ?? '') !== '474ff775f96b00bb169073db') { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
$root  = dirname(__DIR__);
$apply = ($_GET['go'] ?? '') === 'apply';
$bk    = $root . '/_backup_couplemerge_dec9';
$data  = json_decode(gzdecode(base64_decode(file_get_contents(__DIR__ . '/payload.b64'))), true);
if (!$data) { echo "payload unreadable\n"; exit; }
$ok = 0; $skip = 0; $done = 0;
$backup = function ($rel) use ($root, $bk) {
    $dst = $bk . '/' . $rel;
    if (!is_dir(dirname($dst))) mkdir(dirname($dst), 0755, true);
    if (!file_exists($dst)) copy($root . '/' . $rel, $dst);
};
foreach ($data as $rel => $f) {
    $p = $root . '/' . $rel;
    if (isset($f['patch'])) {
        if (!is_file($p)) { echo "MISSING  $rel\n"; $skip++; continue; }
        $cur = file_get_contents($p); $new = $cur; $bad = '';
        foreach ($f['patch'] as $pr) {
            if (strpos($new, $pr[1]) !== false && $pr[1] !== '' && substr_count($new, $pr[0]) === 0) continue;
            if (substr_count($new, $pr[0]) !== 1) { $bad = substr($pr[0], 0, 60); break; }
            $new = str_replace($pr[0], $pr[1], $new);
        }
        if ($bad !== '') { echo "PATCH-NO-MATCH (left alone)  $rel  [$bad]\n"; $skip++; continue; }
        if ($new === $cur) { echo "ALREADY  $rel\n"; $done++; continue; }
        if ($apply) { $backup($rel); if (file_put_contents($p, $new) === false) { echo "WRITE-FAILED  $rel\n"; $skip++; continue; } echo "PATCHED  $rel\n"; }
        else echo "WILL-PATCH  $rel\n";
        $ok++; continue;
    }
    if ($f['old'] === 'NEW') {
        if (is_file($p)) { echo (md5_file($p) === $f['new'] ? "ALREADY  $rel\n" : "EXISTS (left alone)  $rel\n"); is_file($p) && md5_file($p) === $f['new'] ? $done++ : $skip++; continue; }
        if ($apply) { file_put_contents($p, base64_decode($f['b64'])); echo (md5_file($p) === $f['new'] ? "CREATED  $rel\n" : "WRITE-FAILED  $rel\n"); }
        else echo "WILL-CREATE  $rel\n";
        $ok++; continue;
    }
    if (!is_file($p)) { echo "MISSING  $rel\n"; $skip++; continue; }
    $cur = md5_file($p);
    if ($cur === $f['new']) { echo "ALREADY  $rel\n"; $done++; continue; }
    if ($cur !== $f['old']) { echo "CHANGED-ON-SERVER (left alone)  $rel\n"; $skip++; continue; }
    if ($apply) {
        $backup($rel);
        $new = base64_decode($f['b64']);
        if (file_put_contents($p, $new) === false || md5_file($p) !== $f['new']) { echo "WRITE-FAILED  $rel\n"; $skip++; continue; }
        echo "UPDATED  $rel\n";
    } else echo "WILL-UPDATE  $rel\n";
    $ok++;
}
echo "\n" . ($apply ? "updated" : "to update") . ": $ok   already done: $done   skipped: $skip\n";
if ($apply) {
    echo "backup: /_backup_couplemerge_dec9/\n";
    $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : unlink($q); } rmdir($d); };
    $rm(__DIR__);
    echo "fixer removed itself\n";
}
