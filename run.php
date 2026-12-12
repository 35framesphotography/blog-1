<?php
// 35 Frames SEO plan, Week 1 (12 Dec 2026): Kashi Yatra post, Haldi & Nalangu rewrite, contact FAQ wording.
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('38b66134d00bb67341821824a313716cf48103869cf4f98fea06514ad4e56e12', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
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
function rd($rel) { global $root, $changed, $orig; if (isset($changed[$rel])) return $changed[$rel]; $p = $root . '/' . $rel; if (!is_file($p)) return null; $c = file_get_contents($p); $orig[$rel] = $c; return $c; }

// Cards on language pages
foreach ($D['card_pages'] as $rel) {
    $h = rd($rel);
    if ($h === null) { $log[] = "MISSING $rel"; continue; }
    if (strpos($h, 'kashi-yatra-ceremony-wedding-guide') !== false) { $log[] = "skip card (already) $rel"; continue; }
    $marker = "\n</div>\n<p class=\"rg35-more\">";
    $p = strpos($h, $marker);
    if ($p === false) { $log[] = "rg35 marker not found $rel"; continue; }
    $changed[$rel] = substr($h, 0, $p) . "\n" . $D['card'] . substr($h, $p);
    $log[] = "card added $rel";
}
// File text replacements with expected counts
foreach ($D['file_replace'] as $r) {
    list($rel, $find, $rep, $want) = $r;
    $h = rd($rel);
    if ($h === null) { $log[] = "MISSING $rel"; continue; }
    $n = substr_count($h, $find);
    if ($n !== $want) { $log[] = "count mismatch ($n, wanted $want) $rel :: " . substr($find, 0, 40); continue; }
    $changed[$rel] = str_replace($find, $rep, $h);
    $log[] = "replace x$n $rel :: " . substr($find, 0, 40);
}
// Database
require_once $root . '/api/config.php';
$db = getDB();
function getPost($db, $slug) { $st = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? LIMIT 1"); $st->bind_param('s', $slug); $st->execute(); $r = $st->get_result()->fetch_assoc(); $st->close(); return $r; }
$before = [];
$ins = $D['insert_post'];
$exists = getPost($db, $ins['slug']);
$log[] = $exists ? "post exists, insert skipped: " . $ins['slug'] : "post will be inserted: " . $ins['slug'];
foreach ($D['update_post'] as $slug => $f) { $row = getPost($db, $slug); if ($row) { $before[$slug] = $row; $log[] = "post will be updated: $slug (" . implode(', ', array_keys($f)) . ")"; } else $log[] = "POST MISSING $slug"; }
$repl = [];
foreach ($D['post_replace'] as $r) {
    $row = $repl[$r[0]] ?? ($before[$r[0]] ?? getPost($db, $r[0]));
    if (!$row) { $log[] = "POST MISSING " . $r[0]; continue; }
    if (!isset($before[$r[0]])) $before[$r[0]] = $row;
    $n = substr_count($row['content'], $r[1]);
    $row['content'] = str_replace($r[1], $r[2], $row['content']);
    $repl[$r[0]] = $row; $log[] = "post replace x$n " . $r[0];
}
echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($changed) . "\n";
if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }

$bk = dirname($root) . '/_old_site_backups/seo_week1_dec12';
if (!is_dir($bk) && !@mkdir($bk, 0755, true)) { $bk = $root . '/_backup_seo_week1_dec12'; @mkdir($bk, 0755, true); }
foreach ($changed as $rel => $c) { $t = $bk . '/' . $rel; @mkdir(dirname($t), 0755, true); if (file_put_contents($t, $orig[$rel]) === false) { echo "BACKUP FAILED $rel\n"; exit; } }
file_put_contents($bk . '/blog_posts_before.json', json_encode(array_values($before), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Backup: $bk\n";
$ok = 0; foreach ($changed as $rel => $c) { if (file_put_contents($root . '/' . $rel, $c) !== false) $ok++; else echo "WRITE FAILED $rel\n"; }
echo "Files written: $ok\n";
if (!$exists) {
    $id = uniqid('post_', true);
    $st = $db->prepare("INSERT INTO blog_posts (id,title,slug,content,excerpt,cover_image,category,tags,status,seo_title,seo_description,canonical,og_image,focus_keyword,h1,schema_type,author,views) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)");
    $st->bind_param('sssssssssssssssss', $id, $ins['title'], $ins['slug'], $ins['content'], $ins['excerpt'], $ins['cover_image'], $ins['category'], $ins['tags'], $ins['status'], $ins['seo_title'], $ins['seo_description'], $ins['canonical'], $ins['og_image'], $ins['focus_keyword'], $ins['h1'], $ins['schema_type'], $ins['author']);
    echo $st->execute() ? "Post inserted: " . $ins['slug'] . "\n" : "INSERT FAILED: " . $st->error . "\n"; $st->close();
}
foreach ($D['update_post'] as $slug => $f) {
    if (!isset($before[$slug])) continue;
    $sets = []; $vals = [];
    foreach ($f as $k => $v) { if (!preg_match('/^[a-z_0-9]+$/', $k)) continue; $sets[] = "$k = ?"; $vals[] = $v; }
    $vals[] = $before[$slug]['id'];
    $st = $db->prepare("UPDATE blog_posts SET " . implode(', ', $sets) . ", updated_at = NOW() WHERE id = ?");
    $st->bind_param(str_repeat('s', count($vals)), ...$vals);
    echo $st->execute() ? "Post updated: $slug\n" : "UPDATE FAILED $slug\n"; $st->close();
}
foreach ($repl as $slug => $row) {
    $st = $db->prepare("UPDATE blog_posts SET content = ?, updated_at = NOW() WHERE id = ?");
    $st->bind_param('ss', $row['content'], $row['id']);
    echo $st->execute() ? "Post links updated: $slug\n" : "UPDATE FAILED $slug\n"; $st->close();
}
$db->close();
echo "Done.\n";
