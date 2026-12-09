<?php
// 35 Frames: add 301 redirects for 5 old addresses that return 404. Deployed into _fixer_dec9r/.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec9r-7cf975ff053f') { http_response_code(404); exit; }
$root = dirname(__DIR__); $p = "$root/.htaccess";
$anchor = "    # SEO-friendly blog post URLs:";
$block = <<<'RULES'
    # Old addresses Google still shows that returned "not found" (Dec 2026)
    RewriteRule ^about-us/?$ /about.html [L,R=301]
    RewriteRule ^contact/?$ /contact.html [L,R=301]
    RewriteRule ^blog/wedding-photography-cost-bangalore\.html$ /wedding-photography-bangalore.html [L,R=301]
    RewriteRule ^blogs/top-10-best-wedding-photographers-bangalore-2026\.php$ /wedding-photography-bangalore.html [L,R=301]
    RewriteRule ^blogs/choose-the-pregnancy-photoshoot-bangaloreguide\.php$ /maternity-photoshoot-in-bangalore.html [L,R=301]


RULES;
$src = file_get_contents($p);
$n = substr_count($src, $anchor);
$done = strpos($src, 'about-us/?') !== false;
echo ".htaccess: anchor found $n time(s)" . ($done ? " (rules already present)" : "") . "\n";
if (($_GET['go'] ?? '') !== 'apply' || $n !== 1 || $done) exit;

function status($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 20, CURLOPT_USERAGENT => 'Mozilla/5.0 35F-selfcheck']);
    curl_exec($ch); $c = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch); return $c;
}
@mkdir("$root/_backup_dec9_redirects", 0755);
if (!copy($p, "$root/_backup_dec9_redirects/htaccess.txt")) { echo "backup failed; nothing changed\n"; exit; }
$new = str_replace($anchor, $block . $anchor, $src);
$tmp = "$p.tmp-dec9r";
if (!(file_put_contents($tmp, $new) === strlen($new) && rename($tmp, $p))) { @unlink($tmp); echo "write failed (original kept)\n"; exit; }
sleep(2);
$home = status('https://35framesphotography.com/?selfcheck=' . mt_rand());
$test = status('https://35framesphotography.com/about-us/?selfcheck=' . mt_rand());
echo "self-check: homepage $home, /about-us/ $test\n";
if ($home !== 200 && $home !== 0) {
    copy("$root/_backup_dec9_redirects/htaccess.txt", $p);
    echo "Homepage did not return 200 - ORIGINAL .htaccess RESTORED.\n";
} else {
    echo "updated .htaccess. Backup: /_backup_dec9_redirects/htaccess.txt\n";
}
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : @unlink($q); } @rmdir($d); };
$rm(__DIR__); echo is_dir(__DIR__) ? "fixer folder not fully removed\n" : "fixer folder deleted itself\n";
