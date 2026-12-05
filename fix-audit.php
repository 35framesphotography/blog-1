<?php
/* 35 Frames — URL audit fixes: blog template, sitemap, titles, descriptions, gallery canonical, /index.html links.
   /_fixer6/fix-audit.php?k=35F-audit6 (preview)  &go=apply */
@set_time_limit(120);
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-audit6') { http_response_code(404); exit; }
$root = (basename(__DIR__) === '_fixer6') ? dirname(__DIR__) : __DIR__;
$backup = "$root/_backup_audit6"; $mode = $_GET['go'] ?? 'preview';
$META = json_decode('{"index.html": ["South Indian Wedding Photographer Bangalore | 35 Frames", "Tamil, Telugu & Kannada wedding and ceremony photography from our HSR Layout studio, Bengaluru. Since 2004, 1,500+ weddings covered. Call +91 99004 91382."], "baby-shower-photography-bangalore.html": ["Baby Shower Photography Bangalore | 35 Frames", "Baby shower, Seemantham and Godh Bharai photography in Bangalore — rituals, family moments and mama-to-be portraits. Call +91 99004 91382."], "bangalore/index.html": ["Wedding Photographer in Bangalore – All Areas | 35 Frames", "Wedding photography across Bangalore — HSR Layout, Koramangala, Indiranagar, Jayanagar, Whitefield, Electronic City and Sarjapur Road."], "bangalore/wedding-photographer-electronic-city.html": ["Wedding Photographer Electronic City | 35 Frames", "Candid and traditional wedding photography in Electronic City, Bangalore. South Indian wedding specialists since 2004. Call +91 99004 91382."], "bangalore/wedding-photographer-hsr-layout.html": ["Wedding Photographer HSR Layout | 35 Frames", "Wedding photographers based in HSR Layout, Bangalore. Candid and traditional South Indian wedding photography since 2004. Call +91 99004 91382."], "bangalore/wedding-photographer-indiranagar.html": ["Wedding Photographer Indiranagar | 35 Frames", "Candid and traditional wedding photography in Indiranagar, Bangalore. South Indian wedding specialists since 2004. Call +91 99004 91382."], "bangalore/wedding-photographer-jayanagar.html": ["Wedding Photographer Jayanagar | 35 Frames", "Candid and traditional wedding photography in Jayanagar, Bangalore. South Indian wedding specialists since 2004. Call +91 99004 91382."], "bangalore/wedding-photographer-koramangala.html": ["Wedding Photographer Koramangala | 35 Frames", "Candid and traditional wedding photography in Koramangala, Bangalore. South Indian wedding specialists since 2004. Call +91 99004 91382."], "bangalore/wedding-photographer-sarjapur-road.html": ["Wedding Photographer Sarjapur Road | 35 Frames", "Candid and traditional wedding photography on Sarjapur Road, Bangalore. South Indian wedding specialists since 2004. Call +91 99004 91382."], "bangalore/wedding-photographer-whitefield.html": ["Wedding Photographer Whitefield | 35 Frames", "Candid and traditional wedding photography in Whitefield, Bangalore. South Indian wedding specialists since 2004. Call +91 99004 91382."], "birthday-photography-bangalore.html": ["Birthday Photography Bangalore | 35 Frames", "Birthday party photography in Bangalore — kids, first birthdays and milestone celebrations, with candid moments and reels. Call +91 99004 91382."], "candid-photography-bangalore.html": ["Candid Photography Bangalore | 35 Frames", "Natural, unposed candid photography in Bangalore for weddings, ceremonies and family events. Real emotions, real stories. Call +91 99004 91382."], "corporate-photography-in-bangalore.html": ["Corporate Photography Bangalore | Headshots & Events", "Corporate photography in Bangalore — professional headshots, LinkedIn portraits, team photos, office branding and corporate events."], "couple-photoshoot-in-bangalore.html": ["Couple Photoshoot in Bangalore | 35 Frames", "Romantic, candid couple photoshoots in Bangalore for anniversaries, pre-wedding and post-wedding sessions. Call +91 99004 91382."], "family-photoshoot-in-bangalore.html": ["Family Photoshoot in Bangalore | 35 Frames", "Family photoshoots in Bangalore — outdoor portraits, home sessions and family ceremonies, with galleries delivered in 1 week. Call +91 99004 91382."], "haldi-photography-bangalore.html": ["Haldi Photography Bangalore | 35 Frames", "Haldi and Nalangu ceremony photography in Bangalore — vibrant colours, candid emotions and family moments. Call +91 99004 91382."], "housewarming-photography-bangalore.html": ["Housewarming Photography Bangalore | 35 Frames", "Gruhapravesham and housewarming photography in Bangalore — pooja rituals, family moments and new-home portraits. Call +91 99004 91382."], "kannada-wedding-photography-bangalore.html": ["Kannada Wedding Photography Bangalore | 35 Frames", "Kannada wedding photography in Bangalore — Nischitartha, Kashi Yatre, Dhare Herdu and Mangalya Dharane, candid and traditional. Call +91 99004 91382."], "kids-photoshoot-bangalore.html": ["Kids Photoshoot in Bangalore | 35 Frames", "Kids and baby photoshoots in Bangalore — toddler portraits, birthday shoots and outdoor sessions, with galleries in 1 week. Call +91 99004 91382."], "maternity-photoshoot-in-bangalore.html": ["Maternity Photoshoot in Bangalore | 35 Frames", "Maternity photoshoots in Bangalore — indoor and outdoor sessions with designer gowns and professional makeup provided. Call +91 99004 91382."], "naming-ceremony-photography-bangalore.html": ["Naming Ceremony Photography Bangalore | 35 Frames", "Namakaranam and naming ceremony photography in Bangalore — the rituals, the cradle ceremony and your family\'s blessings. Call +91 99004 91382."], "pre-engagement-photoshoot-in-bangalore.html": ["Pre-Wedding Photoshoot in Bangalore | 35 Frames", "Cinematic pre-wedding photoshoots in Bangalore at Nandi Hills, Cubbon Park, Lalbagh and more. Photo and couple film options. Call +91 99004 91382."], "services/index.html": ["All Photography Services in Bangalore | 35 Frames", "Wedding, ceremony, maternity, kids, family, couple, candid and corporate photography in Bangalore from 35 Frames, HSR Layout, since 2004."], "tamil-wedding-photography-bangalore.html": ["Tamil Wedding Photography Bangalore | 35 Frames", "Tamil wedding photography in Bangalore — Nichayathartham, Kashi Yatra, Oonjal, Muhurtham and Nalangu, candid and traditional. Call +91 99004 91382."], "telugu-wedding-photography-bangalore.html": ["Telugu Wedding Photography Bangalore | 35 Frames", "Telugu wedding photography in Bangalore — Pellikuthuru, Mangalasnanam, Jeelakarra Bellam and Talambralu, candid and traditional. Call +91 99004 91382."], "wedding-photography-bangalore.html": ["Wedding Photography in Bangalore | 35 Frames", "South Indian wedding photography in Bangalore — Tamil, Telugu and Kannada weddings, candid and traditional, since 2004. Call +91 99004 91382."]}', true);
$MISSING = json_decode('["https://35framesphotography.com/blog/pre-wedding-photoshoot-one-location-or-two/", "https://35framesphotography.com/blog/maternity-photoshoot-outfits-clothing-change-plan/", "https://35framesphotography.com/blog/maternity-photoshoot-location-readiness-guide/", "https://35framesphotography.com/blog/maternity-photoshoot-props-personal-details/", "https://35framesphotography.com/blog/tamil-wedding-rituals-photography-guide/", "https://35framesphotography.com/blog/kannada-wedding-rituals-photography-guide/", "https://35framesphotography.com/blog/kids-photography-relaxed-portraits-birthday-moments/", "https://35framesphotography.com/blog/baby-shower-photography-bangalore-family-moments/", "https://35framesphotography.com/blog/maternity-photography-references-visual-brief/", "https://35framesphotography.com/blog/maternity-photo-gallery-selection-sharing-guide/", "https://35framesphotography.com/blog/baby-shower-reels-highlight-planning/"]', true);
$GA = '<!-- Google tag (GA4) + Microsoft Clarity -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Q0H5S1P984"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config","G-Q0H5S1P984");</script>
<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","y3ptjpqoj0");</script>
<script>document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[href]");if(!a)return;var h=a.getAttribute("href")||"";var m=h.indexOf("tel:")===0?"call":(h.indexOf("wa.me")>-1||h.indexOf("whatsapp")>-1?"whatsapp":"");if(m&&window.gtag)gtag("event","generate_lead",{method:m,page_path:location.pathname});},true);document.addEventListener("submit",function(e){if(window.gtag)gtag("event","generate_lead",{method:"form",form_id:(e.target&&e.target.id)||"",page_path:location.pathname});},true);</script>
';
$changes = []; $report = [];
$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $fi) {
  $rel = substr($fi->getPathname(), strlen($root) + 1);
  if (preg_match('~^(_|admin/|api/|assets/|\.)~', $rel)) continue;
  if (substr($rel, -5) === '.html') $files[] = $rel;
}
sort($files);
foreach ($files as $rel) {
  $s = file_get_contents("$root/$rel"); $o = $s; $log = [];
  if (isset($META[$rel])) {
    [$t, $d] = $META[$rel];
    $s = preg_replace('~<title>.*?</title>~s', '<title>' . htmlspecialchars($t, ENT_QUOTES) . '</title>', $s, 1, $c1);
    $s = preg_replace('~<meta name="description" content="[^"]*">~', '<meta name="description" content="' . htmlspecialchars($d, ENT_QUOTES) . '">', $s, 1, $c2);
    $log[] = "title $c1, description $c2";
  }
  if ($rel === 'gallery.html' && strpos($s, 'rel="canonical"') === false) {
    $s = preg_replace('~(</title>)~', '$1' . "\n    " . '<link rel="canonical" href="https://35framesphotography.com/gallery.html" />', $s, 1, $c); if ($c) $log[] = 'canonical added';
  }
  if ($rel === 'blog.html') { $s = str_replace('<link rel="canonical" href="https://35framesphotography.com/blog"', '<link rel="canonical" href="https://35framesphotography.com/blog.html"', $s, $c); if ($c) $log[] = 'canonical -> blog.html'; }
  $sub = strpos($rel, '/') !== false;
  $pat = $sub ? '~href="(?:\.\./|/)index\.html"~' : '~href="/?index\.html"~';
  $s = preg_replace($pat, 'href="/"', $s, -1, $c); if ($c) $log[] = "$c home links -> /";
  if ($s !== $o) { $changes[$rel] = $s; $report[] = "$rel: " . implode('; ', $log); }
}
/* blog post template */
$bp = file_get_contents("$root/blog-post.php"); $o = $bp;
$bp = str_replace('35framesphotography@gmail.com', 'info@35framesphotography.com', $bp);
$bp = str_replace('href="/index.html"', 'href="/"', $bp);
$bp = str_replace('<a href="#">Privacy Policy</a><span>|</span><a href="#">Terms of Service</a>', '<a href="/privacy-policy.html">Privacy Policy</a><span>|</span><a href="/terms-of-service.html">Terms of Service</a>', $bp);
$bp = str_replace('<meta property="og:image"       content="<?= $og_image ?>">', '<meta property="og:image"       content="<?= ($og_image && !preg_match(\'~^https?://~\', $og_image)) ? \'https://35framesphotography.com/\' . ltrim($og_image, \'/\') : $og_image ?>">', $bp);
if (strpos($bp, 'G-Q0H5S1P984') === false) $bp = str_replace('</head>', $GA . '</head>', $bp);
if ($bp !== $o) { $changes['blog-post.php'] = $bp; $report[] = 'blog-post.php: info@ email, GA4 + Clarity + lead tracking, home links, footer links, absolute share image'; }
/* sitemap */
$sm = file_get_contents("$root/sitemap.xml"); $add = '';
foreach ($MISSING as $u) if (strpos($sm, "<loc>$u</loc>") === false) $add .= "<url>\n  <loc>$u</loc>\n  <lastmod>" . gmdate('Y-m-d\TH:i:s+00:00') . "</lastmod>\n  <priority>0.60</priority>\n</url>\n";
if ($add) { $changes['sitemap.xml'] = str_replace('</urlset>', $add . '</urlset>', $sm); $report[] = 'sitemap.xml: ' . substr_count($add, '<url>') . ' blog posts added'; }
echo ($mode === 'apply' ? 'APPLYING' : 'PREVIEW') . ' — ' . count($changes) . " files\n" . implode("\n", $report) . "\n";
if ($mode === 'test') { foreach ($changes as $r => $c) { @mkdir(dirname("$root/_out/$r"), 0755, true); file_put_contents("$root/_out/$r", $c); } exit; }
if ($mode !== 'apply') exit;
if (php_sapi_name() !== 'cli' && isset($changes['blog-post.php'])) {
  $tmp = tempnam(sys_get_temp_dir(), 'bp'); file_put_contents($tmp, $changes['blog-post.php']);
  exec('php -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $rc); @unlink($tmp);
  if ($rc !== 0 && $out) { echo "blog-post.php lint: " . implode(' ', $out) . "\n"; }
}
foreach ($changes as $rel => $c) { @mkdir(dirname("$backup/$rel"), 0755, true); if (!is_file("$backup/$rel")) copy("$root/$rel", "$backup/$rel"); }
$ok = 0; foreach ($changes as $rel => $c) if (file_put_contents("$root/$rel", $c, LOCK_EX) !== false) $ok++;
echo "Done: $ok of " . count($changes) . " written. Backup: /_backup_audit6/\n";
if (isset($changes['blog-post.php'])) {
  $ctx = stream_context_create(['http' => ['timeout' => 20, 'ignore_errors' => true], 'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
  $body = @file_get_contents(($MISSING[0] ?? 'https://35framesphotography.com/blog/what-is-maternity-photography/') . '?chk=' . time(), false, $ctx);
  $code = isset($http_response_header[0]) ? $http_response_header[0] : 'no response';
  if (strpos($code, '200') === false || strpos((string)$body, '</html>') === false) {
    copy("$backup/blog-post.php", "$root/blog-post.php"); echo "blog post check FAILED ($code) - blog-post.php restored\n";
  } else echo "blog post check OK ($code)\n";
}
if (basename(__DIR__) === '_fixer6') { $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); }; $rm(__DIR__); echo "/_fixer6/ removed\n"; }
