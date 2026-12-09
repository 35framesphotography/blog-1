<?php
// 35 Frames — Pre-Engagement address renamed to Pre-Wedding, 9 Dec 2026. Preview by default; &go=apply writes. Backs up first, then removes itself.
if (($_GET['k'] ?? '') !== '77b71662759eabbf87d5c67a') { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
$root  = dirname(__DIR__);
$apply = ($_GET['go'] ?? '') === 'apply';
$bk    = $root . '/_backup_prewedurl_dec9';
$data  = json_decode(gzdecode(base64_decode(file_get_contents(__DIR__ . '/payload.b64'))), true);
if (!$data) { echo "payload unreadable\n"; exit; }
$db = $data['__db__'] ?? null; unset($data['__db__']);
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
if ($db) {
    require_once $root . '/api/config.php';
    $conn = getDB();
    $res = $conn->query("SELECT id, slug, content FROM blog_posts");
    $changed = [];
    while ($r = $res->fetch_assoc()) {
        $n = str_replace(array_column($db, 0), array_column($db, 1), $r['content']);
        if ($n !== $r['content']) $changed[] = [$r, $n];
    }
    if ($apply && $changed) {
        if (!is_dir($bk)) mkdir($bk, 0755, true);
        file_put_contents($bk . '/blog_posts_before.json', json_encode(array_map(function ($c) { return $c[0]; }, $changed)));
        $st = $conn->prepare("UPDATE blog_posts SET content = ? WHERE id = ?");
    }
    foreach ($changed as $c) {
        list($r, $n) = $c;
        $left = (stripos($n, 'pre-engagement') !== false || strpos($n, 'couple-photoshoot-in-bangalore') !== false) ? '  (old text still inside)' : '';
        if ($apply) { $id = (string)$r['id']; $st->bind_param('ss', $n, $id); $ok2 = $st->execute(); echo ($ok2 ? "DB-UPDATED" : "DB-FAILED") . "  blog/{$r['slug']}$left\n"; }
        else echo "DB-WILL-UPDATE  blog/{$r['slug']}$left\n";
    }
    if (!$changed) echo "DB  nothing to change\n";
}
echo "\n" . ($apply ? "updated" : "to update") . ": $ok   already done: $done   skipped: $skip\n";
if ($apply) {
    echo "backup: /_backup_prewedurl_dec9/\n";
    $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : unlink($q); } rmdir($d); };
    $rm(__DIR__);
    echo "fixer removed itself\n";
}
