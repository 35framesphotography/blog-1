<?php
// 35 Frames — SEO pass, 9 Dec 2026. Preview by default; &go=apply writes. Backs up first, then removes itself.
if (($_GET['k'] ?? '') !== 'c52db17cb3de6dc924e169ff') { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
$root  = dirname(__DIR__);
$apply = ($_GET['go'] ?? '') === 'apply';
$bk    = $root . '/_backup_seo_dec9';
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
// blog post template: home links, footer legal links, public email
$rel = 'blog-post.php'; $p = $root . '/' . $rel;
if (is_file($p)) {
    $s = file_get_contents($p); $n = 0;
    $t = str_replace('href="/index.html"', 'href="/"', $s, $c); $n += $c;
    $t = str_replace('<a href="#">Privacy Policy</a>', '<a href="/privacy-policy.html">Privacy Policy</a>', $t, $c); $n += $c;
    $t = str_replace('<a href="#">Terms of Service</a>', '<a href="/terms-of-service.html">Terms of Service</a>', $t, $c); $n += $c;
    $t = str_replace('mailto:35framesphotography@gmail.com">35framesphotography@gmail.com<', 'mailto:info@35framesphotography.com">info@35framesphotography.com<', $t, $c); $n += $c;
    if ($n === 0) echo "ALREADY  $rel\n";
    elseif ($apply) { $backup($rel); file_put_contents($p, $t); echo "UPDATED  $rel ($n edits)\n"; $ok++; }
    else { echo "WILL-UPDATE  $rel ($n edits)\n"; $ok++; }
}
echo "\n" . ($apply ? "updated" : "to update") . ": $ok   already done: $done   skipped: $skip\n";
if ($apply) {
    echo "backup: /_backup_seo_dec9/\n";
    $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : unlink($q); } rmdir($d); };
    $rm(__DIR__);
    echo "fixer removed itself\n";
}
