<?php
// 35 Frames: B lighter homepage photos, C two SEO tags, D Facebook share buttons removed (15 Dec 2026).
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('6b8cd9c070f7d45846738333d847f8ed80747b2a43375a7b3161fb5c44368b41', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
@set_time_limit(150);
$mode = $_GET['mode'] ?? 'preview'; $apply = ($mode === 'apply');
$root = dirname(__DIR__); $here = __DIR__;
$bk = dirname($root) . '/_old_site_backups/bcd_dec15';
if ($mode === 'cleanup') {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($here, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); }
    @rmdir($here); echo is_dir($here) ? "cleanup incomplete\n" : "cleanup done\n"; exit;
}
if ($mode === 'restore') {
    $n = 0; $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($bk, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) { $rel = substr($f->getPathname(), strlen($bk) + 1); if (copy($f->getPathname(), $root . '/' . $rel)) $n++; }
    echo "Restored $n files from $bk\n"; exit;
}
$D = json_decode(file_get_contents($here . '/data.json'), true);
$log = []; $changed = []; $orig = []; $newfiles = [];
$get = function($rel) use (&$changed, &$orig, $root) { if (isset($changed[$rel])) return $changed[$rel]; $h = file_get_contents($root . '/' . $rel); $orig[$rel] = $h; return $h; };

// B: WebP copies + homepage src swap
foreach ($D['webp'] as $base) {
    $src = $here . '/files/' . $base . '.webp'; $dst = $root . '/' . $base . '.webp';
    if (is_file($dst)) { $log[] = (md5_file($dst) === md5_file($src) ? "webp already there " : "WEBP EXISTS (different), skipped ") . $base; continue; }
    $newfiles[$src] = $dst; $log[] = "new webp " . $base . ".webp (" . round(filesize($src)/1024) . " KB)";
}
foreach (['index.html', 'index.php'] as $hp) {
    if (!is_file($root . '/' . $hp)) continue;
    $h = $get($hp); $c0 = $h;
    foreach ($D['jpg'] as $base => $ext) {
        $n = substr_count($h, 'src="' . $base . $ext . '"');
        if ($n) { $h = str_replace('src="' . $base . $ext . '"', 'src="' . $base . '.webp"', $h); $log[] = "B $hp: $n x " . basename($base) . $ext . " -> .webp"; }
    }
    if ($h !== $c0) $changed[$hp] = $h;
}

// C: About description, Housewarming title
$rel = 'about.html'; $h = $get($rel); $n = substr_count($h, $D['about_old']);
if ($n) { $changed[$rel] = str_replace($D['about_old'], $D['about_new'], $h); $log[] = "C about.html: description shortened ($n places)"; } else $log[] = "C about.html: text not found";
$rel = 'housewarming-photography-bangalore.html'; $h = $get($rel); $n = substr_count($h, $D['title_old']);
if ($n === 1) { $changed[$rel] = str_replace($D['title_old'], $D['title_new'], $h); $log[] = "C housewarming: title shortened"; } else $log[] = "C housewarming: title count $n";

// D: Facebook share buttons, everywhere they appear
$skip = '#/(_old_site_backups|_backup|_fixer|_seo|_dec7|_pages|_photos|_telugu|_upanayanam|_babyshower|_stats|_sneakpeek|_prewed|_couplemerge|_preeng|_engagement|_engprice|preview|\.git|node_modules|vendor)#';
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$left = [];
foreach ($it as $f) {
    $p = $f->getPathname(); $rel = substr($p, strlen($root) + 1);
    if (preg_match($skip, '/' . $rel) || !preg_match('#\.(html|php|js)$#', $rel)) continue;
    if ($f->getSize() > 3000000) continue;
    $h = isset($changed[$rel]) ? $changed[$rel] : file_get_contents($p);
    if (strpos($h, 'facebook') === false) continue;
    if (strpos($h, "sharePost('facebook')") === false && strpos($h, 'facebook.com/sharer') === false && strpos($h, "sharePost(\\'facebook\\')") === false) continue;
    if (!isset($orig[$rel])) $orig[$rel] = $h;
    $h2 = preg_replace('#\s*<button class="share-btn" onclick="sharePost\(\'facebook\'\)"[^>]*>.*?</button>#s', '', $h, -1, $a);
    $h2 = preg_replace('#\s*<button class=\\\\"share-btn\\\\" onclick=\\\\"sharePost\(\\\\\'facebook\\\\\'\)\\\\"[^>]*>.*?</button>#s', '', $h2, -1, $a2);
    $h2 = preg_replace('#\n[ \t]*facebook:\s*\'https://www\.facebook\.com/sharer/sharer\.php\?u=\'\s*\+\s*url,#', '', $h2, -1, $b);
    $h2 = preg_replace('#\n[ \t]*facebook:\s*`https://www\.facebook\.com/sharer/sharer\.php\?u=\$\{url\}`,#', '', $h2, -1, $b2); $b += $b2;
    if ($h2 !== $h) { $changed[$rel] = $h2; $log[] = "D $rel: buttons " . ($a + $a2) . ", js $b"; }
    if (strpos($h2, 'facebook.com/sharer') !== false || strpos($h2, "sharePost('facebook')") !== false) $left[] = $rel;
}
foreach ($left as $l) $log[] = "D STILL HAS FACEBOOK SHARE: $l";

echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($changed) . ", new files: " . count($newfiles) . "\n";
if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }
foreach ($changed as $rel => $c) { $t = $bk . '/' . $rel; @mkdir(dirname($t), 0755, true); if (file_put_contents($t, $orig[$rel]) === false) { echo "BACKUP FAILED $rel\n"; exit; } }
echo "Backup: $bk\n";
foreach ($newfiles as $s => $d) { if (!copy($s, $d)) { echo "COPY FAILED $d\n"; exit; } }
$ok = 0; foreach ($changed as $rel => $c) { if (file_put_contents($root . '/' . $rel, $c) !== false) $ok++; else echo "WRITE FAILED $rel\n"; }
echo "New webp files: " . count($newfiles) . "\nFiles written: $ok\nDone.\n";
