<?php
/*
 * 35 Frames — rebuild of the 29 Nov clean-up on top of the 5 Dec fixes. Prices untouched.
 * Lives in public_html/_fixer2/ (deployed from GitHub). Open:
 *   /_fixer2/fix-35frames-nov29.php?k=35F-nov29-rebuild            preview
 *   /_fixer2/fix-35frames-nov29.php?k=35F-nov29-rebuild&go=apply   apply (backs up, then removes /_fixer2/)
 *   /_fixer2/fix-35frames-nov29.php?k=35F-nov29-rebuild&go=restore restore from /_backup_nov29_rebuild/
 */
@set_time_limit(120);
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-nov29-rebuild') { http_response_code(404); exit; }
$root   = is_file(dirname(__DIR__) . '/.htaccess') || is_dir(dirname(__DIR__) . '/bangalore') ? dirname(__DIR__) : __DIR__;
$backup = $root . '/_backup_nov29_rebuild';
$mode   = $_GET['go'] ?? 'preview';
const SITE = 'https://35framesphotography.com/';

if ($mode === 'restore') {
    if (!is_dir($backup)) exit("No backup folder found.\n");
    $n = 0;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($backup, FilesystemIterator::SKIP_DOTS)) as $f) {
        $rel = substr($f->getPathname(), strlen($backup) + 1);
        copy($f->getPathname(), "$root/$rel"); $n++;
    }
    exit("Restored $n files.\n");
}

$GOOGLE_REVIEWS = 'https://www.google.com/maps/place/35Frames+Photography/@12.9169458,77.6339,17z/data=!3m1!4b1!4m6!3m5!1s0x3bae15a655035843:0x290611fd5c224f3e!8m2!3d12.9169458!4d77.6339!16s%2Fg%2F11qs6spd3m';
$REVIEWS_BTN = '<div style="text-align:center; margin-top:32px;"><a href="' . $GOOGLE_REVIEWS . '" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:10px;background:#fff;border:2px solid #e0e0e0;border-radius:8px;padding:12px 24px;text-decoration:none;color:#333;font-weight:600;font-size:0.95rem;box-shadow:0 2px 8px rgba(0,0,0,0.08);">Read Our Client Reviews on Google</a></div>';

/* real Google reviews: keep only on the page they belong to */
$keepReview = [
    'birthday-photography-bangalore.html'        => ['Sowmya S'],
    'naming-ceremony-photography-bangalore.html' => ['Devtha Kumar'],
];

$plain = [
    // homepage meta / schema / OG
    'content="35 Frames Photography - Premium photography services for weddings, couples, engagements, maternity, and family portraits in Bangalore."' =>
        'content="35 Frames Photography — South Indian wedding and ceremony photographers in HSR Layout, Bengaluru since 2004. Tamil, Telugu and Kannada weddings, Seemantham, naming ceremonies and family portraits. 1,500+ weddings covered."',
    'content="photography, wedding photography, couple photography, maternity photography, professional photographer, luxury photography"' =>
        'content="south indian wedding photographer bangalore, tamil wedding photography bangalore, telugu wedding photographer bangalore, kannada wedding photography, seemantham photography, wedding photographer hsr layout"',
    'content="35 Frames Photography | Luxury Photography Services"' => 'content="35 Frames Photography | South Indian Wedding &amp; Ceremony Photography, Bangalore"',
    'content="Premium photography that transforms your most cherished moments into works of art."' =>
        'content="Tamil, Telugu and Kannada wedding and ceremony photography from our HSR Layout studio in Bengaluru — since 2004, 1,500+ weddings covered."',
    '"description": "Premium photography studio in Bangalore offering wedding, couple, maternity, kids, corporate, and event photography."' =>
        '"description": "South Indian wedding and ceremony photography studio in HSR Layout, Bengaluru, since 2004 — Tamil, Telugu and Kannada weddings, Seemantham, naming ceremonies, maternity, kids, family and corporate photography."',
    // homepage FAQ
    'We specialize in wedding photography, couple photography, engagement shoots, maternity photography, and kid photography. Each service' =>
        'We specialize in South Indian wedding photography — Tamil, Telugu and Kannada weddings, from Nalangu and Kashi Yatra to Muhurtham and reception — along with Seemantham, naming ceremonies, couple, maternity, kids and family shoots. Each service',
    'We deliver sneak peeks within 48-72 hours. Complete edited galleries are typically ready within 3-4 weeks for standard sessions and 4-6 weeks for weddings.' =>
        'We deliver sneak peeks within 48-72 hours. Full edited galleries for kids, family, portrait and ceremony shoots are delivered within 1 week, and wedding galleries within 15–30 days.',
    // About page — generic luxury copy
    "Today, we're proud to be one of Bangalore's most sought-after luxury photography studios, trusted by clients across the city." =>
        "Today, we're a South Indian wedding and ceremony photography studio in HSR Layout, Bengaluru, with 1,500+ weddings covered for Tamil, Telugu and Kannada families.",
    "To be the world's most trusted luxury photography brand, recognized for transforming ordinary moments into extraordinary art." =>
        "To be Bengaluru's most trusted studio for South Indian weddings and family ceremonies, recognized for transforming ordinary moments into extraordinary art.",
    'makes us the preferred choice for luxury photography' => 'makes us the preferred choice for South Indian wedding and ceremony photography',
    'professional photographers, luxury photography services"' => 'professional photographers, south indian wedding photography bangalore"',
    // unverified stat
    '<span>500–1200+</span> Edited Photos' => '<span>Professionally</span> Edited Photos',
    // broken call-click tracking selector (contains a TAB instead of ="t)
    "querySelectorAll('a[href^\tel:]')" => "querySelectorAll('a[href^=\"tel:\"]')",
    // schema map pin -> studio
    '"latitude": "12.9116", "longitude": "77.6412"' => '"latitude": "12.9169458", "longitude": "77.6339"',
    '"latitude":"12.9082","longitude":"77.6476"'     => '"latitude":"12.9169458","longitude":"77.6339"',
    '"latitude":"12.9698","longitude":"77.7499"'     => '"latitude":"12.9169458","longitude":"77.6339"',
    '"latitude": "12.9716", "longitude": "77.5946"' => '"latitude": "12.9169458", "longitude": "77.6339"',
];
$regex = [
    // absolute OG / schema images
    '~(og:image" content=")(?:\.\./)?(assets/images/[^"]+")~' => '$1' . SITE . '$2',
    '~("image"\s*:\s*")(?:\.\./)?(assets/images/[^"]+")~'     => '$1' . SITE . '$2',
    // phone inputs: mobile keypad + autofill
    '~<input type="tel"(?![^>]*inputmode)~' => '<input type="tel" inputmode="tel" autocomplete="tel"',
];

function fixPage(string $rel, string $s, array &$log): string {
    global $plain, $regex, $keepReview, $REVIEWS_BTN;
    foreach ($plain as $a => $b) { $c = substr_count($s, $a); if ($c) { $s = str_replace($a, $b, $s); $log[] = "{$c}x " . mb_substr(strip_tags($a), 0, 50); } }
    foreach ($regex as $a => $b) { $s = preg_replace($a, $b, $s, -1, $c); if ($c) $log[] = "{$c}x " . mb_substr($a, 0, 40); }

    // og:url = canonical
    if (preg_match('~<link rel="canonical" href="([^"]+)"~', $s, $m)) {
        $s = preg_replace('~(<meta property="og:url" content=")[^"]*(")~', '${1}' . $m[1] . '$2', $s, 1, $c);
        if ($c) $log[] = "og:url = canonical";
    }

    // testimonials: drop invented / off-topic quotes, keep matching real Google reviews
    $keep = $keepReview[$rel] ?? [];
    $removed = 0;
    $s = preg_replace_callback('~\s*<div class="bl-testi-card">(?:(?!bl-testi-card).)*?bl-testi-name">([^<]*)</div>(?:(?!bl-testi-card).)*?bl-testi-loc">[^<]*</div>\s*</div>\s*</div>\s*</div>~s',
        function ($m) use ($keep, &$removed) { if (in_array(html_entity_decode($m[1]), $keep, true)) return $m[0]; $removed++; return ''; }, $s);
    if ($removed) {
        $log[] = "$removed testimonial card(s) removed";
        $s = preg_replace('~<div class="bl-testi-grid">\s*</div>~', '', $s);
        if (strpos($s, 'bl-testimonials') !== false && strpos($s, 'reviews on Google') === false && strpos($s, 'Reviews on Google') === false) {
            $s = preg_replace('~(<section class="bl-testimonials">.*?)(\s*</div>\s*</section>)~s', '$1' . "\n    " . str_replace('$', '\$', $REVIEWS_BTN) . '$2', $s, 1, $c);
            if ($c) $log[] = 'Google reviews link added';
        }
    }

    // venue lists on location pages: invented venue names -> what we actually cover
    $i = 0;
    $s = preg_replace_callback('~<div class="bl-cov-card"><div class="bl-cov-icon">([^<]*)</div><div class="bl-cov-title">([^<]*)</div><ul class="bl-cov-list">.*?</ul></div>~s',
        function ($m) use (&$i) {
            if (in_array($m[2], ['Outdoor Spots', 'Nearby Areas'], true)) return $m[0];
            $i++;
            if ($i === 1) return '<div class="bl-cov-card"><div class="bl-cov-icon">' . $m[1] . '</div><div class="bl-cov-title">Venues We Cover</div><ul class="bl-cov-list"><li>Kalyana Mantapas</li><li>Temple Weddings</li><li>Banquet Halls</li><li>Hotels &amp; Resorts</li><li>Home Ceremonies</li></ul></div>';
            if ($i === 3) return '<div class="bl-cov-card"><div class="bl-cov-icon">' . $m[1] . '</div><div class="bl-cov-title">Ceremonies We Cover</div><ul class="bl-cov-list"><li>Seemantham</li><li>Namakaranam</li><li>Upanayanam</li><li>Gruhapravesham</li><li>Birthdays</li></ul></div>';
            return '<div class="bl-cov-card"><div class="bl-cov-icon">' . $m[1] . '</div><div class="bl-cov-title">Rituals We Photograph</div><ul class="bl-cov-list"><li>Nalangu</li><li>Kashi Yatra</li><li>Oonjal</li><li>Muhurtham</li><li>Reception</li></ul></div>';
        }, $s);
    if ($i) $log[] = "$i venue list(s) replaced";

    // duplicate "Reception Night" portfolio label -> Kashi Yatra
    if (substr_count($s, 'bl-port-label">Reception Night') > 1) {
        $p = strrpos($s, 'bl-port-label">Reception Night');
        $s = substr_replace($s, 'bl-port-label">Kashi Yatra', $p, strlen('bl-port-label">Reception Night'));
        $log[] = 'duplicate portfolio label renamed';
    }

    // menu: Corporate moves into "More"; dropdown ordered
    $pre = (strpos($rel, '/') !== false) ? '../' : '';
    if (preg_match('~\n?[ \t]*<li><a href="(?:\.\./|/)?corporate-photography-in-bangalore\.html" class="nav-link">Corporate</a></li>~', $s, $m)
        && preg_match('~(<ul class="nav-dropdown">)(.*?)(\s*</ul>)~s', $s, $dd)) {
        $s = str_replace($m[0], '', $s);
        preg_match_all('~<li><a href="([^"]+)">([^<]*)</a></li>~', $dd[2], $items, PREG_SET_ORDER);
        $items[] = [null, $pre . 'corporate-photography-in-bangalore.html', 'Corporate Photography'];
        $order = ['telugu-wedding', 'candid', 'family', 'baby-shower', 'naming', 'housewarming', 'birthday', 'haldi', 'corporate', 'about'];
        usort($items, function ($a, $b) use ($order) {
            $ia = 99; $ib = 99;
            foreach ($order as $k => $o) { if ($ia === 99 && strpos($a[1], $o) !== false) $ia = $k; if ($ib === 99 && strpos($b[1], $o) !== false) $ib = $k; }
            return $ia <=> $ib;
        });
        $ind = "\n                        ";
        $html = '';
        foreach ($items as $it) $html .= $ind . '<li><a href="' . $it[1] . '">' . $it[2] . '</a></li>';
        $s = str_replace($dd[0], $dd[1] . $html . $dd[3], $s);
        $log[] = 'menu: Corporate moved into More, dropdown ordered';
    }

    // enquiry forms (homepage + contact): South Indian ceremony options
    if (in_array($rel, ['index.html', 'contact.html'], true) && strpos($s, 'value="seemantham"') === false) {
        $opts = '<option value="south-indian-wedding">South Indian Wedding (Muhurtham)</option>'
              . '<option value="seemantham">Seemantham / Valaikaappu / Baby Shower</option>'
              . '<option value="naming">Naming Ceremony (Namakaranam)</option>'
              . '<option value="upanayanam">Upanayanam</option>'
              . '<option value="housewarming">Housewarming (Gruhapravesham)</option>'
              . '<option value="birthday">Birthday / Family Event</option>';
        $s = preg_replace('~(<option value="wedding">Wedding Photography</option>)~', '$1' . $opts, $s, 1, $c);
        if ($c) $log[] = 'enquiry form: 6 ceremony options added';
    }
    return $s;
}

$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $f) {
    $rel = substr($f->getPathname(), strlen($root) + 1);
    if (preg_match('~^(_|admin/|api/|assets/|\.)~', $rel)) continue;
    if (substr($rel, -5) === '.html') $files[] = $rel;
}
sort($files);

$changes = []; $report = [];
foreach ($files as $rel) {
    $old = file_get_contents("$root/$rel"); $log = [];
    $new = fixPage($rel, $old, $log);
    if ($new !== $old) { $changes[$rel] = $new; $report[] = "$rel\n   - " . implode("\n   - ", $log); }
}
if (is_file("$root/sitemap.xml")) {
    $sm = file_get_contents("$root/sitemap.xml");
    $sm2 = preg_replace('~<\?xml-stylesheet[^>]*\?>\s*~', '', $sm);
    if ($sm2 !== $sm) { $changes['sitemap.xml'] = $sm2; $report[] = "sitemap.xml\n   - external stylesheet line removed"; }
}
foreach (['.DS_Store', 'assets/.DS_Store', 'assets/images/.DS_Store'] as $ds) if (is_file("$root/$ds")) $report[] = "$ds (will be deleted)";

echo ($mode === 'apply' ? 'APPLYING' : 'PREVIEW (nothing changed yet)') . ' — ' . count($changes) . " files\n\n" . implode("\n", $report) . "\n";
if ($mode !== 'apply') exit("\nTo apply, add &go=apply\n");

foreach ($changes as $rel => $c) { @mkdir(dirname("$backup/$rel"), 0755, true); if (!is_file("$backup/$rel")) copy("$root/$rel", "$backup/$rel"); }
$ok = 0;
foreach ($changes as $rel => $c) { if (file_put_contents("$root/$rel", $c) !== false) $ok++; else echo "FAILED: $rel\n"; }
foreach (['.DS_Store', 'assets/.DS_Store', 'assets/images/.DS_Store'] as $ds) @unlink("$root/$ds");
echo "\nDone: $ok of " . count($changes) . " files updated. Backup: /_backup_nov29_rebuild/\n";
if (basename(__DIR__) === '_fixer2') {
    $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); };
    $rm(__DIR__);
    echo "The /_fixer2/ folder has deleted itself.\n";
}
