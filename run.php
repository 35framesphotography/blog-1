<?php
// 35 Frames SEO plan: remaining posts + refreshes (12 Dec 2026).
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('175e148787089a6136ace743858978f27af00a3d571d0302579ebabf19c1db60', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
@set_time_limit(120);
$mode = $_GET['mode'] ?? 'preview'; $apply = ($mode === 'apply');
$root = dirname(__DIR__); $here = __DIR__;
if ($mode === 'cleanup') {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($here, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); }
    @rmdir($here); echo is_dir($here) ? "cleanup incomplete\n" : "cleanup done\n"; exit;
}
$D = json_decode(file_get_contents($here . '/data.json'), true);
$log = []; $changed = []; $orig = [];
foreach ($D['blocks'] as $rel => $html) {
    $p = $root . '/' . $rel; if (!is_file($p)) { $log[] = "MISSING $rel"; continue; }
    $h = file_get_contents($p); $orig[$rel] = $h;
    $new = preg_replace('#<!-- Related guides \(SEO content plan, Dec 2026\) -->\n<section class="rg35".*?</section>\n\n#s', str_replace(['\\', '$'], ['\\\\', '\\$'], $html), $h, 1, $c);
    if ($c !== 1) { $log[] = "block not found $rel"; continue; }
    if ($new === $h) { $log[] = "block unchanged $rel"; continue; }
    $changed[$rel] = $new; $log[] = "block updated $rel";
}
$rel = 'llms.txt'; $h = file_get_contents($root . '/' . $rel); $orig[$rel] = $h;
if (strpos($h, 'oonjal-ceremony') === false) {
    $n = substr_count($h, $D['llms_after']);
    if ($n === 1) { $changed[$rel] = str_replace($D['llms_after'], $D['llms_after'] . "\n" . $D['llms_add'], $h); $log[] = "llms.txt guides added"; } else $log[] = "llms marker count $n";
}
require_once $root . '/api/config.php';
$db = getDB();
function getPost($db, $slug) { $st = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? LIMIT 1"); $st->bind_param('s', $slug); $st->execute(); $r = $st->get_result()->fetch_assoc(); $st->close(); return $r; }
$toInsert = [];
foreach ($D['inserts'] as $ins) { if (getPost($db, $ins['slug'])) $log[] = "exists, skip insert: " . $ins['slug']; else { $toInsert[] = $ins; $log[] = "will insert: " . $ins['slug']; } }
$rows = []; $before = [];
foreach ($D['post_replace'] as $r) {
    if (!isset($rows[$r[0]])) { $row = getPost($db, $r[0]); if (!$row) { $log[] = "POST MISSING " . $r[0]; continue; } $rows[$r[0]] = $row; $before[$r[0]] = $row; }
    $n = substr_count($rows[$r[0]]['content'], $r[1]);
    if ($n !== 1) { $log[] = "post replace count $n (skipped) " . $r[0] . ' :: ' . substr($r[1], 0, 40); continue; }
    $rows[$r[0]]['content'] = str_replace($r[1], $r[2], $rows[$r[0]]['content']);
    $log[] = "post replace ok " . $r[0] . ' :: ' . substr($r[1], 0, 40);
}
echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($changed) . "\n";
if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }
$bk = dirname($root) . '/_old_site_backups/seo_posts_dec12';
if (!is_dir($bk) && !@mkdir($bk, 0755, true)) { $bk = $root . '/_backup_seo_posts_dec12'; @mkdir($bk, 0755, true); }
foreach ($changed as $rel => $c) { $t = $bk . '/' . $rel; @mkdir(dirname($t), 0755, true); if (file_put_contents($t, $orig[$rel]) === false) { echo "BACKUP FAILED $rel\n"; exit; } }
file_put_contents($bk . '/blog_posts_before.json', json_encode(array_values($before), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Backup: $bk\n";
$ok = 0; foreach ($changed as $rel => $c) { if (file_put_contents($root . '/' . $rel, $c) !== false) $ok++; else echo "WRITE FAILED $rel\n"; }
echo "Files written: $ok\n";
foreach ($toInsert as $ins) {
    $id = uniqid('post_', true);
    $st = $db->prepare("INSERT INTO blog_posts (id,title,slug,content,excerpt,cover_image,category,tags,status,seo_title,seo_description,canonical,og_image,focus_keyword,h1,schema_type,author,views) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)");
    $st->bind_param('sssssssssssssssss', $id, $ins['title'], $ins['slug'], $ins['content'], $ins['excerpt'], $ins['cover_image'], $ins['category'], $ins['tags'], $ins['status'], $ins['seo_title'], $ins['seo_description'], $ins['canonical'], $ins['og_image'], $ins['focus_keyword'], $ins['h1'], $ins['schema_type'], $ins['author']);
    echo $st->execute() ? "Inserted: " . $ins['slug'] . "\n" : "INSERT FAILED " . $ins['slug'] . ": " . $st->error . "\n"; $st->close();
    usleep(300000);
}
foreach ($rows as $slug => $row) {
    if ($row['content'] === $before[$slug]['content']) continue;
    $st = $db->prepare("UPDATE blog_posts SET content = ?, updated_at = NOW() WHERE id = ?");
    $st->bind_param('ss', $row['content'], $row['id']);
    echo $st->execute() ? "Refreshed: $slug\n" : "UPDATE FAILED $slug\n"; $st->close();
}
$db->close(); echo "Done.\n";
