<?php
// 35 Frames — Dec 7 fix pass (rebuilt for the current site) + package sneak-peek wording.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== 'c39e81b7f20d4a6e5c11') { http_response_code(404); exit("Not found\n"); }
$go   = isset($_GET['go']) && $_GET['go'] === '1';
$ROOT = getenv('FIX_ROOT') ?: dirname(__DIR__);
$B    = $ROOT . '/_backup_dec7_fixes';
$N = 0; $log = [];
chdir($ROOT);
function W($f, $s, $why) {
    global $go, $B, $N, $log, $ROOT;
    if (file_get_contents("$ROOT/$f") === $s) return;
    $N++; $log[] = "  $f — $why";
    if (!$go) return;
    @mkdir(dirname("$B/$f"), 0755, true);
    if (!file_exists("$B/$f")) copy("$ROOT/$f", "$B/$f");
    file_put_contents("$ROOT/$f", $s);
}

// review cards on the area pages, keyed by the start of the review text
$K = ['N1' => 'We hired Somshekar', 'N2' => 'Somu did a great job', 'H1' => 'We hired them for our housewarming', 'H2' => 'Hired Somu for house warming',
      'A' => 'Amazing photos!', 'B' => 'Over the last four years', 'C' => 'Thank u for making', 'D' => 'Professional photography.', 'E' => 'Absolutely love their work'];
$cardRe = '#      <div class="bl-testi-card">\n.*?\n      </div>\n#s';
$cards = [];
foreach (glob('bangalore/wedding-photographer-*.html') as $f) {
    preg_match_all($cardRe, file_get_contents($f), $m);
    foreach ($m[0] as $c) foreach ($K as $k => $start) if (strpos($c, '<p class="bl-testi-text">' . $start) !== false) $cards[$k] = $c;
}
$swap = ['electronic-city' => ['N1' => 'D'], 'indiranagar' => ['N2' => 'A', 'H2' => 'B'],
         'koramangala' => ['N1' => 'A', 'H1' => 'D'], 'sarjapur-road' => ['H1' => 'E', 'N2' => 'C', 'H2' => 'D']];

$pages = array_merge(glob('*.html'), glob('bangalore/*.html'), glob('services/*.html'));
foreach ($pages as $f) {
    $s = file_get_contents($f); $o = $s; $why = [];
    // 1. package sneak-peek wording
    $t = str_replace('Same-Day Sneak Peek</li>', 'Sneak Peek within 48–72 Hours</li>', $s);
    $t = str_replace(' Our premium package includes same-day sneak peeks on the evening of the ceremony.', '', $t);
    if ($t !== $s) { $s = $t; $why[] = 'sneak peek in packages'; }
    // 2. contact form budget options
    if ($f === 'contact.html' && strpos($s, 'value="under-25k"') === false) {
        $s = str_replace('<option value="">Select budget</option>', '<option value="">Select budget</option>
                                    <option value="under-25k">Under ₹25,000</option>
                                    <option value="25k-50k">₹25,000 - ₹50,000</option>', $s);
        $why[] = 'budget options';
    }
    // 3. wedding page: Haldi out of the footer (service card stays)
    if ($f === 'wedding-photography-bangalore.html') {
        $t = preg_replace('#\n\s*<li><a href="haldi-photography-bangalore\.html">Haldi Photography</a></li>#', '', $s, 1);
        if ($t !== $s) { $s = $t; $why[] = 'Haldi removed from footer'; }
    }
    // 4. area pages: reviews that are about other ceremonies
    foreach ($swap as $a => $map) if ($f === "bangalore/wedding-photographer-$a.html")
        foreach ($map as $from => $to) if (isset($cards[$from], $cards[$to]) && strpos($s, $cards[$from]) !== false && strpos($s, $cards[$to]) === false) {
            $s = str_replace($cards[$from], $cards[$to], $s); $why[] = 'mismatched review replaced';
        }
    // 5. area badge
    if (strpos($f, 'bangalore/') === 0) {
        $t = preg_replace('#Based in (<span>[A-Za-z ]+</span>) Area#', 'Serving $1', $s);
        if ($t !== $s) { $s = $t; $why[] = 'area badge'; }
    }
    // 6. pre-wedding footnote
    $t = str_replace('*Photography service only — travel/location charges extra.', '*Pre-wedding shoot: photography service only — travel/location charges for the shoot are extra.', $s);
    if ($t !== $s) { $s = $t; $why[] = 'pre-wedding footnote'; }
    // 7. footer links that point at anchors missing on this page
    preg_match_all('/id="([^"]+)"/', $s, $m); $ids = array_flip($m[1]);
    foreach (['home' => '/', 'portfolio' => '/#portfolio', 'gallery' => '/gallery.html', 'about' => '/about.html'] as $a => $u)
        if (!isset($ids[$a]) && strpos($s, "href=\"#$a\"") !== false) { $s = str_replace("href=\"#$a\"", "href=\"$u\"", $s); $why[] = "#$a link"; }
    // 8. repeated image descriptions numbered (not on gallery page)
    if ($f !== 'gallery.html') {
        preg_match_all('/<img[^>]*?alt="([^"]*)"/', $s, $m); $d = array_count_values($m[1]); $seen = [];
        $t = preg_replace_callback('/(<img[^>]*?)alt="([^"]*)"/', function ($x) use ($d, &$seen) {
            $a = $x[2]; if ($a === '' || $d[$a] < 3 || preg_match('/ – photo \d+$/', $a)) return $x[0];
            $seen[$a] = ($seen[$a] ?? 0) + 1; return $seen[$a] == 1 ? $x[0] : $x[1] . 'alt="' . $a . ' – photo ' . $seen[$a] . '"';
        }, $s);
        if ($t !== $s) { $s = $t; $why[] = 'image descriptions numbered'; }
    }
    if ($s !== $o) W($f, $s, implode(', ', array_unique($why)));
}

// 9. sitemap: published blog posts missing from it
if (is_file("$ROOT/api/config.php")) {
    require_once "$ROOT/api/config.php";
    $db = getDB(); $r = $db->query("SELECT slug FROM blog_posts WHERE status='published'");
    $s = file_get_contents('sitemap.xml'); $add = ''; $c = 0;
    while ($row = $r->fetch_assoc()) { $slug = $row['slug'];
        if (preg_match('/^[a-z0-9-]+$/', $slug) && strpos($s, "/blog/$slug/") === false) {
            $add .= "<url>\n  <loc>https://35framesphotography.com/blog/$slug/</loc>\n  <lastmod>2026-12-07T12:00:00+00:00</lastmod>\n  <priority>0.60</priority>\n</url>\n"; $c++; } }
    $db->close();
    if ($add) W('sitemap.xml', str_replace('</urlset>', $add . '</urlset>', $s), "$c missing blog posts added");
}

echo implode("\n", $log) . "\n";
if ($go) {
    if (is_dir($B)) file_put_contents("$B/.htaccess", "Require all denied\n");
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $x) $x->isDir() ? @rmdir($x) : @unlink($x);
    @rmdir(__DIR__);
    echo "\nDONE: $N files updated. Backup in /_backup_dec7_fixes/. This fixer folder deleted itself.\n";
} else echo "\nPREVIEW: $N files to update. Nothing saved yet.\n";
