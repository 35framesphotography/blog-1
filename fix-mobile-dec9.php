<?php
// 35 Frames: add phone readability/tap-size CSS to every public page. Deployed into public_html/_fixer_dec9mob/.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec9m2-a3db067b003e') { http_response_code(404); exit; }
$root  = dirname(__DIR__);
$apply = (($_GET['go'] ?? '') === 'apply');
$snippet = <<<'SNIP'
    <style id="mobile-fixes">
    /* 35 Frames: phone readability and tap-size fixes (Dec 2026). Phones/tablets only; desktop unchanged. */
    @media (max-width: 768px) {
      .btn, .hero-cta .btn { font-size: 13px; letter-spacing: 1.5px; min-height: 46px; }
      .btn .btn-text { font-size: inherit; }
      .btn-fire { min-height: 46px; }
      .filter-btn { font-size: 12px; letter-spacing: 1.2px; min-height: 40px; }
      .section-subtitle, .hero-subtitle, .svc-section-label { font-size: 12px; }
      .form-group label, .bl-form-group label { font-size: 13px; }
      .portfolio-category, .portfolio-view, .achievement-label, .svc-card-cat, .svc-card-badge, .svc-stat-label,
      .blog-detail-category, .pricing-badge, .bl-price-badge, .bl-svc-tag, .blhero-stat-lbl { font-size: 12px; }
      .footer-menu li { margin-bottom: 0; }
      .footer-menu a, .bl-footer-links a { display: inline-block; padding: 10px 0; }
      .bl-footer-links li { margin-bottom: 0; }
      .footer-bottom-links { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 6px; }
      .footer-bottom-links a { display: inline-block; padding: 10px 4px; }
      .bl-footer-social a { width: 44px; height: 44px; }
    }
    </style>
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
    'seemantham-photography-bangalore.html',
    'services/index.html',
    'tamil-wedding-photography-bangalore.html',
    'telugu-wedding-photography-bangalore.html',
    'terms-of-service.html',
    'upanayanam-photography-bangalore.html',
    'wedding-photography-bangalore.html'
];

function add_tracking($src, $file, $snippet, &$why) {
    if (strpos($src, 'id="mobile-fixes"') !== false) { $why = 'already-has-mobile-fixes'; return null; }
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

$bk = "$root/_backup_dec9_mobile";
if (is_dir($bk)) $bk .= '_' . date('His');
if (!@mkdir($bk, 0755)) { echo "Could not create backup folder; nothing changed.\n"; exit; }
$done = 0;
foreach ($plan as $f => [$src, $new]) {
    $p = "$root/$f";
    if (file_get_contents($p) !== $src) { echo "changed meanwhile, skip $f\n"; continue; }
    if (!is_dir(dirname("$bk/$f"))) @mkdir(dirname("$bk/$f"), 0755, true);
    if (!copy($p, "$bk/$f")) { echo "backup failed, skip $f\n"; continue; }
    $tmp = "$p.tmp-dec9mob";
    if (file_put_contents($tmp, $new) === strlen($new) && rename($tmp, $p)) { $done++; }
    else { @unlink($tmp); echo "write failed $f (original kept)\n"; }
}
$ch = curl_init('https://35framesphotography.com/?selfcheck=' . mt_rand()); curl_setopt_array($ch, [CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20]); curl_exec($ch); $hc = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
echo "self-check homepage: $hc\n";
if ($hc !== 200 && $hc !== 0) { foreach ($plan as $f => [$s0, $n0]) { if (is_file("$bk/$f")) copy("$bk/$f", "$root/$f"); } echo "Homepage check failed - ALL PAGES RESTORED.\n"; }
echo "Done: $done page(s) updated. Backup: /" . basename($bk) . "/\n";
$rm = function ($d) use (&$rm) {
    foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : @unlink($q); }
    @rmdir($d);
};
$rm(__DIR__);
echo is_dir(__DIR__) ? "Note: fixer folder could not be fully removed.\n" : "The /_fixer_dec9mob/ folder has deleted itself.\n";
