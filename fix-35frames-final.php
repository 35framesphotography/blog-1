<?php
/*
 * 35 Frames Photography — final clean-up for 35framesphotography.com
 * Deployed into public_html/_fixer/ from GitHub, then open:
 *   https://35framesphotography.com/_fixer/fix-35frames-final.php?k=35F-dec5-final          (preview, changes nothing)
 *   https://35framesphotography.com/_fixer/fix-35frames-final.php?k=35F-dec5-final&go=apply (apply; backs up first, then deletes itself)
 *   https://35framesphotography.com/_fixer/fix-35frames-final.php?k=35F-dec5-final&go=restore (put the backed-up files back)
 * Prices, colours and layout are not touched.
 */
@set_time_limit(120);
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec5-final') { http_response_code(404); exit; }

$root   = dirname(__DIR__);   // fixer lives in /_fixer/, site is its parent
$backup = $root . '/_backup_final_dec5';
$mode   = $_GET['go'] ?? 'preview';

/* ---------- restore ---------- */
if ($mode === 'restore') {
    if (!is_dir($backup)) exit("No backup folder found.\n");
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($backup, FilesystemIterator::SKIP_DOTS));
    $n = 0;
    foreach ($it as $f) {
        $rel = substr($f->getPathname(), strlen($backup) + 1);
        @mkdir(dirname("$root/$rel"), 0755, true);
        copy($f->getPathname(), "$root/$rel"); $n++;
    }
    exit("Restored $n files from _backup_final_dec5.\n");
}

/* ---------- rules ---------- */
$GA = '<!-- Google tag (GA4) + Microsoft Clarity -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Q0H5S1P984"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config","G-Q0H5S1P984");</script>
<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","y3ptjpqoj0");</script>
<script>document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[href]");if(!a)return;var h=a.getAttribute("href")||"";var m=h.indexOf("tel:")===0?"call":(h.indexOf("wa.me")>-1||h.indexOf("whatsapp")>-1?"whatsapp":"");if(m&&window.gtag)gtag("event","generate_lead",{method:m,page_path:location.pathname});},true);document.addEventListener("submit",function(e){if(window.gtag)gtag("event","generate_lead",{method:"form",form_id:(e.target&&e.target.id)||"",page_path:location.pathname});},true);</script>
';

$plain = [
    // email
    '35framesphotography@gmail.com' => 'info@35framesphotography.com',
    // hours
    'Mon–Sat: 10 AM – 7 PM'                => 'Open Daily: 9 AM – 9 PM',
    'Available Mon–Sat, 10 AM – 7 PM'      => 'Available daily, 9 AM – 9 PM',
    "We're open Monday to Saturday, 10:00 AM to 7:00 PM. Sundays are by appointment only." =>
        "We're open every day, 9:00 AM to 9:00 PM. Studio visits are by appointment.",
    // wrong founder name
    'Rajesh Kumar' => 'Somu',
    // North Indian rituals -> South Indian
    'Mehendi, Haldi, Sangeet, and the wedding ceremony'       => 'Nalangu, Haldi, Kashi Yatra, and the wedding ceremony',
    'Haldi + Mehendi + Sangeet'                               => 'Haldi + Nalangu + Reception',
    'combine with Mehendi, Sangeet, and Wedding day'          => 'combine with Nalangu, Reception, and Wedding day',
    'cover Haldi, Mehendi, Sangeet, and the Wedding Day'      => 'cover Haldi, Nalangu, Reception, and the Wedding Day',
    'including Mehendi, Sangeet, Haldi, and wedding ceremony' => 'including Nalangu, Kashi Yatra, Haldi, and wedding ceremony',
    'Mehendi Function' => 'Nalangu Ceremony',
    'Sangeet Night'    => 'Reception Night',
    // wedding-count / photo-count stats (only 1,500+ weddings and 2004 are confirmed)
    'blhero-stat-num">200+</span><span class="blhero-stat-lbl">Weddings'  => 'blhero-stat-num">1,500+</span><span class="blhero-stat-lbl">Weddings',
    'blhero-stat-num">5000+</span><span class="blhero-stat-lbl">Photos'   => 'blhero-stat-num">2004</span><span class="blhero-stat-lbl">Established',
    'badge-num">200+</div><div class="bl-contact-img-badge-txt">Telugu Weddings Covered' => 'badge-num">1,500+</div><div class="bl-contact-img-badge-txt">Weddings Covered',
];
$regex = [
    // remove hireseopro footer credit
    '~\s*Design (?:&amp;|&) Develop By <a href="https://hireseopro\.com/"[^>]*>[^<]*</a>~i' => '',
    '~\s*Design by <a href="https://hireseopro\.com/"[^>]*>[^<]*</a>~i' => '',
    // remove Facebook icons (Instagram only)
    '~\s*<a href="https://www\.facebook\.com/p/35-Frames-Photography-61566864526921/?"[^>]*>.*?</a>~s' => '',
    '~,\s*"https://www\.facebook\.com/p/35-Frames-Photography-61566864526921/?"~' => '',
    // remove Product Photography menu/footer links
    '~\n?[ \t]*<li><a href="(?:\.\./|/)?product-photography-in-bangalore\.html"[^>]*>[^<]*</a></li>~' => '',
    // wedding stats with whitespace between tags
    '~(bl-contact-img-badge-num">)200\+(</div>\s*<div class="bl-contact-img-badge-txt">Weddings Captured)~' => '${1}1,500+$2',
    '~(stat-number">)200\+(</span>\s*<span class="stat-label">)Weddings in Bangalore~' => '${1}1,500+${2}Weddings Covered',
    '~(stat-number">)5000\+(</span>\s*<span class="stat-label">)Photos Delivered~' => '${1}2004${2}Established',
    // ritual names in photo alt text / FAQ
    '~alt="Mehendi ~' => 'alt="Nalangu ',
    '~alt="Sangeet ~' => 'alt="Reception ',
    '~Multi-day packages also available for Mehendi, Haldi, and Sangeet\.~' => 'Multi-day packages also available for Nalangu, Haldi, and Kashi Yatra.',
    // Product card on the Services page
    '~\s*<a href="(?:\.\./)?product-photography-in-bangalore\.html" class="svc-card">.*?</a>~s' => '',
    // schema opening hours -> daily 9-9
    '~"dayOfWeek":\s*\["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"\],\s*"opens":\s*"10:00",\s*"closes":\s*"19:00"~' =>
        '"dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"], "opens": "09:00", "closes": "21:00"',
];
$haldiLi = '~\n?[ \t]*<li><a href="(?:\.\./|/)?haldi-photography-bangalore\.html"[^>]*>[^<]*</a></li>~';

/* ---------- collect files ---------- */
$files = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $rel = substr($f->getPathname(), strlen($root) + 1);
    if (preg_match('~^(_backup|_bk|admin/|api/|assets/|\.)~', $rel)) continue;
    if (substr($rel, -5) === '.html') $files[] = $rel;
}
sort($files);

$changes = []; $report = [];
foreach ($files as $rel) {
    $old = file_get_contents("$root/$rel"); $new = $old; $log = [];
    foreach ($plain as $a => $b) { $c = substr_count($new, $a); if ($c) { $new = str_replace($a, $b, $new); $log[] = "{$c}× " . mb_substr($a, 0, 45); } }
    foreach ($regex as $a => $b) { $new = preg_replace($a, $b, $new, -1, $c); if ($c) $log[] = "{$c}× " . mb_substr($a, 0, 45); }
    if ($rel !== 'wedding-photography-bangalore.html') { $new = preg_replace($haldiLi, '', $new, -1, $c); if ($c) $log[] = "{$c}× Haldi menu/footer link removed"; }
    if (strpos($new, 'G-Q0H5S1P984') === false && stripos($new, '</head>') !== false) { $new = preg_replace('~</head>~i', $GA . '</head>', $new, 1); $log[] = '1× GA4 + Clarity + lead tracking added'; }
    if ($new !== $old) { $changes[$rel] = $new; $report[] = "$rel\n   - " . implode("\n   - ", $log); }
}

/* .htaccess: Product page -> Corporate page (301) */
$ht = file_get_contents("$root/.htaccess");
if (strpos($ht, 'product-photography-in-bangalore') === false) {
    $ht2 = str_replace("    # PHP to HTML redirects\n",
        "    # Product photography is not offered - send old links to Corporate\n    RewriteRule ^product-photography-in-bangalore(\\.html)?/?$ /corporate-photography-in-bangalore.html [L,R=301]\n\n    # PHP to HTML redirects\n", $ht);
    if ($ht2 !== $ht) { $changes['.htaccess'] = $ht2; $report[] = ".htaccess\n   - Product page 301 -> Corporate page"; }
}
/* sitemap: drop Product page */
if (is_file("$root/sitemap.xml")) {
    $sm = file_get_contents("$root/sitemap.xml");
    $sm2 = preg_replace('~\s*<url>(?:(?!</url>).)*product-photography(?:(?!</url>).)*</url>~s', '', $sm);
    if ($sm2 !== $sm) { $changes['sitemap.xml'] = $sm2; $report[] = "sitemap.xml\n   - Product page removed"; }
}

echo ($mode === 'apply' ? "APPLYING" : "PREVIEW (nothing changed yet)") . " — " . count($changes) . " files\n\n" . implode("\n", $report) . "\n";

if ($mode !== 'apply') { echo "\nTo apply, add &go=apply to this address.\n"; exit; }

/* ---------- backup + write ---------- */
foreach ($changes as $rel => $content) {
    @mkdir(dirname("$backup/$rel"), 0755, true);
    if (!is_file("$backup/$rel")) copy("$root/$rel", "$backup/$rel");
}
$ok = 0;
foreach ($changes as $rel => $content) { if (file_put_contents("$root/$rel", $content) !== false) $ok++; else echo "FAILED: $rel\n"; }
echo "\nDone: $ok of " . count($changes) . " files updated. Backup: /_backup_final_dec5/\n";
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); };
$rm(__DIR__);
echo "The /_fixer/ folder has deleted itself.\n";
