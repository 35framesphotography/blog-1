<?php
// 35 Frames: Product Photography is not offered - redirect its page to Corporate and remove its links. Deployed into _fixer_dec9p/.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec9p-0efc4f15f77e') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$apply = (($_GET['go'] ?? '') === 'apply');
$files = [
    'about.html',
    'baby-shower-photography-bangalore.html',
    'bangalore/index.html',
    'bangalore/wedding-photographer-electronic-city.html',
    'bangalore/wedding-photographer-hsr-layout.html',
    'bangalore/wedding-photographer-indiranagar.html',
    'bangalore/wedding-photographer-jayanagar.html',
    'bangalore/wedding-photographer-koramangala.html',
    'bangalore/wedding-photographer-sarjapur-road.html',
    'bangalore/wedding-photographer-whitefield.html',
    'birthday-photography-bangalore.html',
    'blog-post.html',
    'blog-post.php',
    'blog.html',
    'candid-photography-bangalore.html',
    'contact.html',
    'corporate-photography-in-bangalore.html',
    'couple-photoshoot-in-bangalore.html',
    'engagement-photography-bangalore.html',
    'family-photoshoot-in-bangalore.html',
    'gallery.html',
    'haldi-photography-bangalore.html',
    'housewarming-photography-bangalore.html',
    'index.html',
    'kannada-wedding-photography-bangalore.html',
    'kids-photoshoot-bangalore.html',
    'maternity-photoshoot-in-bangalore.html',
    'naming-ceremony-photography-bangalore.html',
    'pre-engagement-photoshoot-in-bangalore.html',
    'pre-wedding-photoshoot-in-bangalore.html',
    'privacy-policy.html',
    'seemantham-photography-bangalore.html',
    'services/index.html',
    'tamil-wedding-photography-bangalore.html',
    'telugu-wedding-photography-bangalore.html',
    'terms-of-service.html',
    'upanayanam-photography-bangalore.html',
    'wedding-photography-bangalore.html',
    'sitemap.xml'
];
$patterns = [
    '~\n[ \t]*<li><a href="(\.\./)?product-photography-in-bangalore\.html">Product Photography</a></li>[ \t]*(?=\n)~',
    '~\n[ \t]*<a href="\.\./product-photography-in-bangalore\.html" class="svc-card">.*?\n[ \t]*</a>[ \t]*(?=\n)~s',
    '~\n?<url>\s*<loc>https://35framesphotography\.com/product-photography-in-bangalore\.html</loc>.*?</url>~s',
];
$anchor = "    # SEO-friendly blog post URLs:";
$rule = "    # Product Photography is not offered (Dec 2026)\n    RewriteRule ^product-photography-in-bangalore(\\.html|\\.php|/)?$ /corporate-photography-in-bangalore.html [L,R=301]\n\n";

echo $apply ? "APPLY\n" : "PREVIEW (add &go=apply to write)\n";
$plan = [];
foreach ($files as $f) {
    $p = "$root/$f";
    if (!is_file($p)) { echo str_pad($f, 54) . " missing\n"; continue; }
    $src = file_get_contents($p); $new = $src; $n = 0;
    foreach ($patterns as $re) { $new = preg_replace($re, '', $new, -1, $c); $n += $c; }
    $left = substr_count($new, 'product-photography-in-bangalore');
    if ($n === 0) { echo str_pad($f, 54) . " no links" . ($left ? " (but $left mention(s) left!)" : "") . "\n"; continue; }
    $plan[$f] = [$src, $new];
    echo str_pad($f, 54) . " remove $n" . ($left ? "  WARNING: $left left" : "") . "\n";
}
$ht = file_get_contents("$root/.htaccess");
$hn = substr_count($ht, $anchor); $hdone = strpos($ht, 'product-photography-in-bangalore(') !== false;
echo ".htaccess: anchor $hn" . ($hdone ? " (rule already present)" : "") . "\n";
if (!$hdone && $hn === 1) $plan['.htaccess'] = [$ht, str_replace($anchor, $rule . $anchor, $ht)];
echo count($plan) . " file(s) to change\n";
if (!$apply) exit;

function status($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 20, CURLOPT_USERAGENT => 'Mozilla/5.0 35F-selfcheck']);
    curl_exec($ch); $c = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch); return $c;
}
$bk = "$root/_backup_dec9_product"; if (is_dir($bk)) $bk .= '_' . date('His');
if (!@mkdir($bk, 0755)) { echo "Could not create backup folder; nothing changed.\n"; exit; }
$written = [];
foreach ($plan as $f => [$src, $new]) {
    $p = "$root/$f";
    if (file_get_contents($p) !== $src) { echo "changed meanwhile, skip $f\n"; continue; }
    $b = "$bk/" . ($f === '.htaccess' ? 'htaccess.txt' : $f);
    if (!is_dir(dirname($b))) @mkdir(dirname($b), 0755, true);
    if (!copy($p, $b)) { echo "backup failed, skip $f\n"; continue; }
    $tmp = "$p.tmp-dec9p";
    if (file_put_contents($tmp, $new) === strlen($new) && rename($tmp, $p)) $written[$f] = $b; else { @unlink($tmp); echo "write failed $f\n"; }
}
sleep(2);
$home = status('https://35framesphotography.com/?selfcheck=' . mt_rand());
$corp = status('https://35framesphotography.com/corporate-photography-in-bangalore.html?selfcheck=' . mt_rand());
$prod = status('https://35framesphotography.com/product-photography-in-bangalore.html?selfcheck=' . mt_rand());
echo "self-check: homepage $home, corporate $corp, product $prod\n";
if (($home !== 200 && $home !== 0) || ($corp !== 200 && $corp !== 0)) {
    foreach ($written as $f => $b) copy($b, "$root/$f");
    echo "Site check failed - ALL FILES RESTORED from backup.\n";
} else {
    echo "Done: " . count($written) . " file(s) updated. Backup: /" . basename($bk) . "/\n";
}
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : @unlink($q); } @rmdir($d); };
$rm(__DIR__); echo is_dir(__DIR__) ? "fixer folder not fully removed\n" : "fixer folder deleted itself\n";
