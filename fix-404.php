<?php
/* 35 Frames — 301 redirects for old URLs that return 404. Auto-reverts if the site breaks.
   /_fixer11/fix-404.php?k=35F-404&go=apply */
@set_time_limit(90);
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-404') { http_response_code(404); exit; }
$root = dirname(__DIR__); $f = "$root/.htaccess"; $s = file_get_contents($f);
$block = <<<'HT'
    # Old URLs still known to Google (Dec 2026) -> current pages
    RewriteRule ^about(-us)?/?$ /about.html [L,R=301]
    RewriteRule ^contacts?/?$ /contact.html [L,R=301]
    RewriteRule ^gallery/?$ /gallery.html [L,R=301]
    RewriteRule ^services/wedding/?$ /wedding-photography-bangalore.html [L,R=301]
    RewriteRule ^product-photography-bangalore/?$ /corporate-photography-in-bangalore.html [L,R=301]
    RewriteRule ^portfolio-(category|tag)/.*$ /gallery.html [L,R=301]
    RewriteRule ^type/gallery/?$ /gallery.html [L,R=301]
    RewriteRule ^blog/wedding-photography-cost-bangalore\.html$ /blog/how-much-does-wedding-photography-cost/ [L,R=301]
    RewriteRule ^blog/product-photography-for-small-businesses/?$ /blog.html [L,R=301]
    RewriteRule ^blogs/top-10-best-wedding-photographers-bangalore-2026\.php$ /wedding-photography-bangalore.html [L,R=301]
    RewriteRule ^blogs/choose-the-pregnancy-photoshoot-bangaloreguide\.php$ /maternity-photoshoot-in-bangalore.html [L,R=301]
    RewriteRule ^layouts/ - [G,L]
    # Page addresses typed without .html -> the .html page
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{DOCUMENT_ROOT}/$1.html -f
    RewriteRule ^([a-z0-9-]+)/?$ /$1.html [L,R=301]

HT;
$anchor = "    # SEO-friendly blog post URLs";
echo strpos($s, 'Old URLs still known to Google') !== false ? "already present\n" : (strpos($s, $anchor) === false ? "anchor NOT found\n" : "anchor found\n");
if (($_GET['go'] ?? '') === 'restore') { copy("$root/_backup_404/htaccess.txt", $f); exit("restored\n"); }
if (($_GET['go'] ?? '') === 'finish') { $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); }; if (basename(__DIR__) === '_fixer11') $rm(__DIR__); exit("removed\n"); }
if (($_GET['go'] ?? '') !== 'apply' || strpos($s, 'Old URLs still known to Google') !== false || strpos($s, $anchor) === false) exit;
@mkdir("$root/_backup_404", 0755, true); copy($f, "$root/_backup_404/htaccess.txt");
file_put_contents($f, str_replace($anchor, $block . $anchor, $s), LOCK_EX);
$ctx = stream_context_create(['http' => ['timeout' => 15, 'ignore_errors' => true, 'follow_location' => 0], 'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
$bad = 0;
foreach (['/' => '200', '/wedding-photography-bangalore.html' => '200', '/blog/what-is-maternity-photography/' => '200', ] as $p => $want) {
  @file_get_contents('https://35framesphotography.com' . $p . (strpos($p, '?') ? '&' : '?') . 'chk=' . mt_rand(), false, $ctx);
  $code = isset($http_response_header[0]) ? $http_response_header[0] : 'none'; echo "$p => $code\n";
  if (strpos($code, $want) === false) $bad++;
}
if ($bad) { copy("$root/_backup_404/htaccess.txt", $f); echo "CHECK FAILED - .htaccess restored\n"; }
else echo "all checks OK\n";
echo "kept for verification\n";
