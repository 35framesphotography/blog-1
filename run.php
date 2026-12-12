<?php
// 35 Frames SEO content plan, Phase 0 (12 Dec 2026). Preview by default; ?mode=apply writes; ?mode=cleanup removes this folder.
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_GET['key']) || !hash_equals('d202f2939cd698aea34075877dcd0c211c4347e7f80c61d9b62f51955c12da30', hash('sha256', (string)$_GET['key']))) { http_response_code(404); exit; }
@set_time_limit(120);
$mode  = $_GET['mode'] ?? 'preview';
$apply = ($mode === 'apply');
$root  = dirname(__DIR__);
$here  = __DIR__;

if ($mode === 'cleanup') {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($here, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); }
    @rmdir($here);
    echo is_dir($here) ? "cleanup incomplete\n" : "cleanup done\n";
    exit;
}

$D = json_decode(file_get_contents($here . '/data.json'), true);
if (!$D) { echo "data.json unreadable\n"; exit; }
$log = [];
$changed = [];   // rel => new content
$orig = [];      // rel => original content

function rd($rel) { global $root, $changed, $orig; if (isset($changed[$rel])) return $changed[$rel]; $p = $root . '/' . $rel; if (!is_file($p)) return null; $c = file_get_contents($p); $orig[$rel] = $c; return $c; }
function st($rel, $c) { global $changed; $changed[$rel] = $c; }

// 1. Related guides blocks before the FAQ section
foreach ($D['blocks'] as $rel => $html) {
    $h = rd($rel);
    if ($h === null) { $log[] = "MISSING $rel"; continue; }
    if (strpos($h, 'class="rg35"') !== false) { $log[] = "skip block (already there) $rel"; continue; }
    if (!preg_match('/<section class="(?:bl-faq|faq-section)"/', $h, $m, PREG_OFFSET_CAPTURE)) { $log[] = "NO FAQ SECTION $rel"; continue; }
    $pos = $m[0][1];
    $before = substr($h, 0, $pos);
    if (preg_match('/\n[ \t]*<!--[^\n]*-->[ \t]*\n[ \t]*$/', $before, $cm)) { $pos -= strlen($cm[0]) - 1; }
    else if (preg_match('/\n[ \t]*$/', $before, $wm)) { $pos -= strlen($wm[0]) - 1; }
    st($rel, substr($h, 0, $pos) . $html . substr($h, $pos));
    $log[] = "block added $rel";
}

// 2. FAQ link in footers
foreach ($D['footer_files'] as $rel) {
    $h = rd($rel);
    if ($h === null) { $log[] = "MISSING $rel"; continue; }
    $fi = strpos($h, '<footer');
    if ($fi === false) { $log[] = "no footer $rel"; continue; }
    $tail = substr($h, $fi);
    if (strpos($tail, 'href="/faq.html"') !== false) { $log[] = "skip footer (already) $rel"; continue; }
    if (preg_match('/\n([ \t]*)<li><a href="(?:\/|\.\.\/)?about\.html">About Us<\/a><\/li>/', $tail, $m, PREG_OFFSET_CAPTURE)
        || preg_match('/\n([ \t]*)<li><a href="\/contact\.html">Contact<\/a><\/li>/', $tail, $m, PREG_OFFSET_CAPTURE)) {
        $at = $m[0][1] + strlen($m[0][0]);
        $tail = substr($tail, 0, $at) . "\n" . $m[1][0] . '<li><a href="/faq.html">FAQs</a></li>' . substr($tail, $at);
        st($rel, substr($h, 0, $fi) . $tail);
        $log[] = "footer FAQ link $rel";
    } else { $log[] = "footer pattern not found $rel"; }
}

// 3. Hours wording sitewide
foreach ($D['global_replace_dirs'] as $dir) {
    foreach (glob($root . '/' . ($dir ? $dir . '/' : '') . '*.html') as $p) {
        $rel = ltrim(substr($p, strlen($root)), '/');
        $h = rd($rel); $n = 0;
        foreach ($D['global_replace'] as $pair) { $h = str_replace($pair[0], $pair[1], $h, $c); $n += $c; }
        if ($n) { st($rel, $h); $log[] = "hours x$n $rel"; }
    }
}

// 4. Unverified stats on the kids page
foreach ($D['file_replace'] as $r) {
    $h = rd($r['file']); $c = 0;
    if ($r['regex']) { $h = preg_replace('#' . $r['find'] . '#', $r['replace'], $h, -1, $c); }
    else { $h = str_replace($r['find'], $r['replace'], $h, $c); }
    if ($c) { st($r['file'], $h); }
    $log[] = "replace x$c " . $r['file'] . ' :: ' . substr($r['find'], 0, 50);
}

// 5. Contact page: link to the FAQ page after its short FAQ
$h = rd('contact.html');
if ($h !== null && strpos($h, 'See all FAQs') === false) {
    $p = strpos($h, '    <!-- Footer -->');
    if ($p !== false) { st('contact.html', substr($h, 0, $p) . $D['contact_faq_link'] . substr($h, $p)); $log[] = "contact FAQ link added"; }
    else $log[] = "contact footer marker not found";
}

// 6. Sitemap + llms.txt
$h = rd('sitemap.xml');
if ($h !== null && strpos($h, 'faq.html') === false) {
    $p = strpos($h, "<url>\n  <loc>https://35framesphotography.com/contact.html</loc>");
    if ($p !== false) { st('sitemap.xml', substr($h, 0, $p) . $D['sitemap_entry'] . substr($h, $p)); $log[] = "sitemap faq added"; } else $log[] = "sitemap marker not found";
}
$h = rd('llms.txt');
if ($h !== null && strpos($h, 'faq.html') === false) {
    $c1 = 0; $c2 = 0;
    $h = str_replace($D['llms_after'], $D['llms_after'] . "\n" . $D['llms_guides'], $h, $c1);
    $h = str_replace($D['llms_more_find'], $D['llms_more_replace'], $h, $c2);
    st('llms.txt', $h); $log[] = "llms.txt guides x$c1 faq x$c2";
}

// 7. New FAQ page
$faqNew = !is_file($root . '/faq.html');
$log[] = $faqNew ? "faq.html will be created" : "faq.html exists (left as is)";

// 8. Blog posts in the database
require_once $root . '/api/config.php';
$db = getDB();
$rows = [];
$slugs = array_unique(array_merge(array_keys($D['post_fields']), array_map(function($r){return $r[0];}, $D['post_replace'])));
foreach ($slugs as $s) {
    $st = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? LIMIT 1"); $st->bind_param('s', $s); $st->execute();
    $row = $st->get_result()->fetch_assoc(); $st->close();
    if ($row) $rows[$s] = $row; else $log[] = "POST MISSING $s";
}
$newRows = $rows;
foreach ($D['post_fields'] as $s => $f) { if (isset($newRows[$s])) foreach ($f as $k => $v) $newRows[$s][$k] = $v; }
foreach ($D['post_replace'] as $r) {
    if (!isset($newRows[$r[0]])) continue;
    $newRows[$r[0]]['content'] = str_replace($r[1], $r[2], $newRows[$r[0]]['content'], $c);
    $log[] = "post replace x$c " . $r[0] . ' :: ' . substr($r[1], 0, 40);
}

echo "MODE: $mode\n\n" . implode("\n", $log) . "\n\nFiles to change: " . count($changed) . "\n";
foreach ($changed as $rel => $c) { echo "  $rel  (" . strlen($orig[$rel] ?? '') . " -> " . strlen($c) . " bytes)\n"; }

if (!$apply) { echo "\nPreview only. Nothing written.\n"; exit; }

// Backups first
$bk = dirname($root) . '/_old_site_backups/seo_plan_dec12';
if (!is_dir($bk) && !@mkdir($bk, 0755, true)) { $bk = $root . '/_backup_seo_plan_dec12'; @mkdir($bk, 0755, true); }
foreach ($orig as $rel => $c) { if (!isset($changed[$rel])) continue; $t = $bk . '/' . $rel; @mkdir(dirname($t), 0755, true); if (file_put_contents($t, $c) === false) { echo "BACKUP FAILED $rel - stopping\n"; exit; } }
file_put_contents($bk . '/blog_posts_before.json', json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "\nBackup: $bk\n";

$ok = 0;
foreach ($changed as $rel => $c) { if (file_put_contents($root . '/' . $rel, $c) !== false) $ok++; else echo "WRITE FAILED $rel\n"; }
echo "Files written: $ok\n";
if ($faqNew) { echo copy($here . '/faq.html', $root . '/faq.html') ? "faq.html created\n" : "faq.html COPY FAILED\n"; }

$up = 0;
foreach ($newRows as $s => $n) {
    $o = $rows[$s];
    if ($n['content'] === $o['content'] && $n['seo_title'] === $o['seo_title'] && $n['focus_keyword'] === $o['focus_keyword']) continue;
    $st = $db->prepare("UPDATE blog_posts SET content = ?, seo_title = ?, focus_keyword = ?, updated_at = NOW() WHERE id = ?");
    $st->bind_param('ssss', $n['content'], $n['seo_title'], $n['focus_keyword'], $o['id']);
    if ($st->execute()) $up++; else echo "DB UPDATE FAILED $s\n";
    $st->close();
}
$db->close();
echo "Posts updated: $up\nDone.\n";
