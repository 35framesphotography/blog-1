<?php
// 35 Frames: add GA4 + Microsoft Clarity to every public page. Deployed into public_html/_fixer_dec9t/.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec9t-995c057cde53') { http_response_code(404); exit; }
$root  = dirname(__DIR__);
$apply = (($_GET['go'] ?? '') === 'apply');
$snippet = <<<'SNIP'
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Q0H5S1P984"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-Q0H5S1P984');
    // Count taps on call and WhatsApp links as leads
    document.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('a[href^="tel:"], a[href*="wa.me"]');
        if (!a) return;
        gtag('event', 'generate_lead', { method: a.getAttribute('href').indexOf('tel:') === 0 ? 'call' : 'whatsapp' });
    });
    </script>
    <!-- Microsoft Clarity -->
    <script>
    (function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
    t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
    y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","y3ptjpqoj0");
    </script>
SNIP;
$pages = [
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
    'product-photography-in-bangalore.html',
    'seemantham-photography-bangalore.html',
    'services/index.html',
    'tamil-wedding-photography-bangalore.html',
    'telugu-wedding-photography-bangalore.html',
    'terms-of-service.html',
    'upanayanam-photography-bangalore.html',
    'wedding-photography-bangalore.html'
];

function add_tracking($src, $file, $snippet, &$why) {
    if (stripos($src, 'G-Q0H5S1P984') !== false || stripos($src, 'clarity.ms') !== false) { $why = 'already-has-tracking'; return null; }
    if (substr($file, -4) === '.php') {
        $out = ''; $hits = 0;
        foreach (token_get_all($src) as $t) {
            if (is_array($t) && $t[0] === T_INLINE_HTML && substr_count(strtolower($t[1]), '</head>') === 1) {
                $pos = stripos($t[1], '</head>');
                $t[1] = substr($t[1], 0, $pos) . $snippet . substr($t[1], $pos); $hits++;
            }
            $out .= is_array($t) ? $t[1] : $t;
        }
        if ($hits !== 1) { $why = "php-head-found-$hits"; return null; }
        return $out;
    }
    if (substr_count(strtolower($src), '</head>') !== 1) { $why = 'head-count-' . substr_count(strtolower($src), '</head>'); return null; }
    $pos = stripos($src, '</head>');
    return substr($src, 0, $pos) . $snippet . substr($src, $pos);
}

echo $apply ? "APPLY\n" : "PREVIEW (add &go=apply to write)\n";
$plan = [];
foreach ($pages as $f) {
    $p = "$root/$f";
    if (!is_file($p)) { echo str_pad($f, 54) . " missing\n"; continue; }
    $src = file_get_contents($p); $why = '';
    $new = add_tracking($src, $f, $snippet, $why);
    if ($new === null) { echo str_pad($f, 54) . " skip ($why)\n"; continue; }
    $plan[$f] = [$src, $new];
    echo str_pad($f, 54) . " ready\n";
}
echo count($plan) . " page(s) ready\n";
if (!$apply) exit;

$bk = "$root/_backup_dec9_tracking";
if (is_dir($bk)) $bk .= '_' . date('His');
if (!@mkdir($bk, 0755)) { echo "Could not create backup folder; nothing changed.\n"; exit; }
$done = 0;
foreach ($plan as $f => [$src, $new]) {
    $p = "$root/$f";
    if (file_get_contents($p) !== $src) { echo "changed meanwhile, skip $f\n"; continue; }
    if (!is_dir(dirname("$bk/$f"))) @mkdir(dirname("$bk/$f"), 0755, true);
    if (!copy($p, "$bk/$f")) { echo "backup failed, skip $f\n"; continue; }
    $tmp = "$p.tmp-dec9t";
    if (file_put_contents($tmp, $new) === strlen($new) && rename($tmp, $p)) { $done++; }
    else { @unlink($tmp); echo "write failed $f (original kept)\n"; }
}
echo "Done: $done page(s) updated. Backup: /" . basename($bk) . "/\n";
$rm = function ($d) use (&$rm) {
    foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : @unlink($q); }
    @rmdir($d);
};
$rm(__DIR__);
echo is_dir(__DIR__) ? "Note: fixer folder could not be fully removed.\n" : "The /_fixer_dec9t/ folder has deleted itself.\n";
