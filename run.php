<?php
// 35 Frames — SEO update (Dec 7). Preview by default; ?go=1 applies.
// Lives in /_seo_dec7/ ; works on the site root one level up.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== 'a71c9e0d4b28f6e35d10') { http_response_code(404); exit("Not found\n"); }
$go   = isset($_GET['go']) && $_GET['go'] === '1';
$ROOT = getenv('FIX_ROOT') ?: dirname(__DIR__);
$B    = $ROOT . '/_backup_seo_dec7';
$N = 0; $log = [];
chdir($ROOT);

function W($f, $s) {
    global $go, $B, $N, $log, $ROOT;
    $old = file_get_contents("$ROOT/$f");
    if ($old === $s) return;
    $N++; $log[] = "  changed: $f";
    if (!$go) return;
    @mkdir(dirname("$B/$f"), 0755, true);
    if (!file_exists("$B/$f")) copy("$ROOT/$f", "$B/$f");
    file_put_contents("$ROOT/$f", $s);
}
function setHead($s, $title, $desc) {
    $t = htmlspecialchars($title, ENT_QUOTES); $d = htmlspecialchars($desc, ENT_QUOTES);
    $s = preg_replace('#<title>[^<]*</title>#', "<title>$t</title>", $s, 1);
    $s = preg_replace('#<meta name="description" content="[^"]*"#', "<meta name=\"description\" content=\"$d\"", $s, 1);
    $s = preg_replace('#<meta property="og:title" content="[^"]*"#', "<meta property=\"og:title\" content=\"$t\"", $s, 1);
    $s = preg_replace('#<meta property="og:description" content="[^"]*"#', "<meta property=\"og:description\" content=\"$d\"", $s, 1);
    return $s;
}
// replace terms everywhere except the meta keywords line (kept for searchers using those words)
function terms($s, $map) {
    $kw = '';
    if (preg_match('#<meta name="keywords" content="[^"]*">#', $s, $m)) { $kw = $m[0]; $s = str_replace($kw, '%%KW%%', $s); }
    $s = str_replace(array_keys($map), array_values($map), $s);
    return str_replace('%%KW%%', $kw, $s);
}
function faqItem($q, $a) {
    return "\n          <div class=\"bl-faq-item\">\n            <button class=\"bl-faq-q\">$q<div class=\"bl-faq-chevron\"><svg viewBox=\"0 0 24 24\" fill=\"none\"><path d=\"M6 9l6 6 6-6\" stroke=\"currentColor\" stroke-width=\"2.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/></svg></div></button>\n            <div class=\"bl-faq-a\"><p>$a</p></div>\n          </div>";
}
function addFaqs($s, $faqs) {
    if (strpos($s, $faqs[0][0]) !== false) return $s; // already added
    $html = ''; $json = '';
    foreach ($faqs as $f) {
        $html .= faqItem($f[0], $f[1]);
        $json .= json_encode(['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ', ';
    }
    $anchor = "\n        </div>\n      </div>\n      <div class=\"bl-faq-img\">";
    if (strpos($s, $anchor) !== false) $s = str_replace($anchor, $html . $anchor, $s);
    if (strpos($s, '"mainEntity": [{') !== false) $s = preg_replace('#"mainEntity": \[\{#', '"mainEntity": [' . $json . '{', $s, 1);
    return $s;
}
function addSection($s, $id, $label, $title, $body) {
    $html = section($id, $label, $title, $body);
    if (strpos($s, "id=\"$id\"") !== false) return $s;
    return preg_replace('#\n<!-- FAQ -->\n<section class="bl-faq">#', "\n" . $html . "\n<!-- FAQ -->\n<section class=\"bl-faq\">", $s, 1);
}
function section($id, $label, $title, $body) {
    return "<!-- TRADITIONS -->\n<section class=\"bl-about\" id=\"$id\">\n  <div class=\"container\" style=\"max-width:900px\">\n    <span class=\"bl-section-label\">$label</span>\n    <h2 class=\"bl-section-title\">$title</h2>\n$body\n  </div>\n</section>\n";
}
function P($t) { return "    <p class=\"bl-section-body\">$t</p>"; }

/* ---------- 1. Ceremony pages ---------- */
$f = 'naming-ceremony-photography-bangalore.html';
if (is_file($f)) {
    $s = file_get_contents($f);
    $s = terms($s, ['Namkaran / Naamkaran' => 'Namakaranam / Barasala', 'Naamkaran' => 'Namakaranam', 'Namkaran' => 'Namakaranam', 'namkaran' => 'Namakaranam']);
    $s = setHead($s, 'Naming Ceremony Photography Bangalore | Namakaranam & Barasala | 35 Frames',
        'Naming ceremony photography in Bangalore for Tamil, Telugu and Kannada families — Namakaranam, Barasala, the cradle ceremony and family blessings. Call +91 99004 91382.');
    $s = addSection($s, 'naming-traditions', 'South Indian Traditions', 'Namakaranam, Barasala &amp; <span>the Cradle Ceremony</span>', implode("\n", [
        P('In Tamil and Kannada homes the naming ceremony is usually called Namakaranam (Namakarana), and in Telugu homes Barasala. The day and the order of rituals follow your family\'s custom and your priest, so we ask about both when you book and plan the coverage around them.'),
        P('The moments families ask us for most: the father softly saying the baby\'s name into the baby\'s ear, the name written in rice or paddy on a plate, the puja itself, the first time the baby is laid in the decorated cradle while the women of the family sing, and the grandparents\' blessings. We keep flash off near the baby and work quietly around the priest.'),
        P('Planning a related ceremony? See our <a href="baby-shower-photography-bangalore.html">Seemantham &amp; Valaikaappu photography</a>, <a href="kids-photoshoot-bangalore.html">kids photoshoots</a> and our guide to <a href="/blog/namakaranam-naming-ceremony-photography-guide/">photographing a naming ceremony</a>.'),
    ]));
    $s = addFaqs($s, [
        ['Do you photograph Namakaranam and Barasala ceremonies?', 'Yes. We photograph Tamil and Kannada Namakaranam and Telugu Barasala ceremonies in homes, halls and temples across Bangalore. Tell us your family\'s order of rituals and we plan the coverage around it.'],
        ['Can you capture the name-whispering and cradle moments?', 'Yes. These are the moments we plan around: the name said into the baby\'s ear, the name written in rice, and the baby\'s first time in the cradle. We stay close but quiet, without flash near the baby.'],
    ]);
    W($f, $s);
}

$f = 'baby-shower-photography-bangalore.html';
if (is_file($f)) {
    $s = file_get_contents($f);
    $s = terms($s, ['Godh Bharai' => 'Valaikaappu', 'godh bharai' => 'Valaikaappu']);
    $s = setHead($s, 'Seemantham & Valaikaappu Photography Bangalore | Baby Shower | 35 Frames',
        'Seemantham, Valaikaappu and baby shower photography in Bangalore — the rituals, the bangle ceremony, family blessings and mother-to-be portraits. Call +91 99004 91382.');
    $s = addSection($s, 'babyshower-traditions', 'South Indian Traditions', 'Seemantham &amp; <span>Valaikaappu</span>', implode("\n", [
        P('Valaikaappu is the Tamil bangle ceremony: elder women of the family slide glass bangles onto the mother-to-be\'s wrists and bless her and the baby. Seemantham (Seemantha in Kannada homes) is the ceremony of prayers for the mother and baby led by the priest. Many families hold both on the same day; the timing and rituals follow your family\'s custom.'),
        P('We photograph the bangles going on one by one, the aarti, the blessings from each elder, the decorated seat and the mother-to-be\'s portraits, and we keep the pace gentle so she can rest between rituals.'),
        P('See also our <a href="maternity-photoshoot-in-bangalore.html">maternity photoshoots</a>, <a href="naming-ceremony-photography-bangalore.html">naming ceremony photography</a> and our <a href="/blog/seemantham-valaikaappu-photography-guide/">Seemantham &amp; Valaikaappu photography guide</a>.'),
    ]));
    $s = addFaqs($s, [
        ['Can you photograph the Valaikaappu bangle ceremony close up?', 'Yes. We cover the bangles going on with close-ups of the hands and wider frames of the elders blessing the mother-to-be, so you have both the detail and the family around her.'],
        ['Is the session comfortable for the mother-to-be?', 'Yes. Portraits are short and seated where possible, we work around her rest breaks, and nothing is rushed between rituals.'],
    ]);
    W($f, $s);
}

$f = 'housewarming-photography-bangalore.html';
if (is_file($f)) {
    $s = file_get_contents($f);
    $s = terms($s, ['Griha Pravesh' => 'Gruhapravesham', 'griha pravesh' => 'Gruhapravesham']);
    $s = setHead($s, 'Gruhapravesham Photography Bangalore | Housewarming | 35 Frames',
        'Gruhapravesham and housewarming photography in Bangalore — the muhurtham entry, Ganapathi Homa, milk-boiling ritual and family moments in your new home. Call +91 99004 91382.');
    $s = addSection($s, 'housewarming-traditions', 'South Indian Traditions', 'Gruhapravesham, <span>Ritual by Ritual</span>', implode("\n", [
        P('A Gruhapravesham is planned around the muhurtham. The family enters the new home at the auspicious time, often with the kalasham, and the day usually includes a Ganapathi Homa or Vastu puja and boiling milk until it overflows in the new kitchen. Which rituals you hold, and in what order, follows your family and your priest.'),
        P('We arrive before the muhurtham so the entry is never missed, then photograph the homa, the milk-boiling, the decorated entrance and kolam, the family portraits in the new home and the guests who come to bless it.'),
        P('Read our <a href="/blog/housewarming-gruhapravesham-photography-guide/">Gruhapravesham photography guide</a>, or see our <a href="family-photoshoot-in-bangalore.html">family photoshoots</a> and <a href="naming-ceremony-photography-bangalore.html">naming ceremony photography</a>.'),
    ]));
    $s = addFaqs($s, [
        ['Do you photograph the Ganapathi Homa and the milk-boiling ritual?', 'Yes. We cover the homa from the first offering, and we position for the milk-boiling in the kitchen so the moment it overflows is captured along with the family around the stove.'],
        ['Can relatives who could not attend see the photos quickly?', 'Yes. We share sneak peek photos within 48–72 hours, and the full edited gallery follows online, easy to share with family in other cities or abroad.'],
    ]);
    W($f, $s);
}

/* ---------- 2. Titles and descriptions ---------- */
$heads = [
    'wedding-photography-bangalore.html' => ['Wedding Photographer in Bangalore | Tamil, Telugu & Kannada | 35 Frames',
        'Wedding photographer in Bangalore for Tamil, Telugu and Kannada weddings — candid and traditional coverage from our HSR Layout studio since 2004. Call +91 99004 91382.'],
    'bangalore/wedding-photographer-hsr-layout.html' => ['Wedding Photographer in HSR Layout, Bangalore | 35 Frames Studio',
        'Our studio is in HSR Layout 5th Sector, Bangalore. Candid and traditional South Indian wedding photography since 2004, 1,500+ weddings covered. Call +91 99004 91382.'],
    'pre-engagement-photoshoot-in-bangalore.html' => ['Pre-Wedding Photoshoot in Bangalore | Couple Shoots | 35 Frames',
        'Pre-wedding and couple photoshoots in and around Bangalore, including Nandi Hills, with photo and couple film options. Planned by our HSR Layout studio. Call +91 99004 91382.'],
];
foreach ($heads as $f => $h) if (is_file($f)) W($f, setHead(file_get_contents($f), $h[0], $h[1]));

/* ---------- 3. Sitewide wording ---------- */
$pages = array_merge(glob('*.html'), glob('bangalore/*.html'), glob('services/*.html'));
foreach ($pages as $f) {
    if (strpos($f, '.bak') !== false) continue;
    $s = file_get_contents($f); $o = $s;
    if (isset($heads[$f]) || in_array($f, ['naming-ceremony-photography-bangalore.html','baby-shower-photography-bangalore.html','housewarming-photography-bangalore.html'])) {
        // pages already handled above: re-read so we don't lose changes in preview mode
    }
    $s = str_replace(['20+ Years', '20+ years'], ['22+ Years', '22+ years'], $s);
    $s = preg_replace('#Sneak Peeks (?:in )?<span>(?:24|48) Hours</span>#', 'Sneak Peeks <span>48–72 Hours</span>', $s);
    $s = preg_replace('#Sneak Peek in (?:24|48) Hours#', 'Sneak Peek within 48–72 Hours', $s);
    $s = preg_replace('#\b(sneak peeks?(?: photos)?(?: are shared)?) (?:with)?in (?:24|48|48-72) hours#i', '$1 within 48–72 hours', $s);
    $s = preg_replace('#Same-day sneak peeks via WhatsApp#', 'Sneak peeks via WhatsApp within 48–72 hours', $s);
    $s = preg_replace('#10–15 same-day sneak peek photos via WhatsApp right after the (event|party|ceremony)#', '10–15 sneak peek photos via WhatsApp within 48–72 hours of the $1', $s);
    $s = str_replace('35framesphotography@gmail.com', 'info@35framesphotography.com', $s);
    if ($f === 'services/index.html') $s = terms($s, ['Godh Bharai' => 'Valaikaappu', 'Griha Pravesh' => 'Gruhapravesham', 'Namkaran' => 'Namakaranam']);
    if ($s !== $o) {
        if ($go) { W($f, $s); }
        else { $N++; $log[] = "  wording: $f"; }
    }
}

/* ---------- 4. Blog posts (database) ---------- */
$posts = [
 ['namakaranam-naming-ceremony-photography-guide', 'Namakaranam & Barasala: A Naming Ceremony Photography Guide',
  'Naming Ceremony Photography Guide | Namakaranam & Barasala | 35 Frames',
  'How to plan photos for a South Indian naming ceremony in Bangalore — Namakaranam, Barasala, the cradle ceremony and the moments families treasure.',
  'assets/images/family/family-4.JPG', 'naming ceremony photography bangalore', ['Naming Ceremony','Namakaranam','Barasala'],
  <<<'H'
<p>A baby's naming ceremony is often the first time the whole family gathers around the new arrival. In Tamil and Kannada homes it is usually called Namakaranam (Namakarana); in Telugu homes, Barasala. The rituals and the day follow each family's custom and the priest, but the moments worth photographing are much the same. Here is how we plan them at 35 Frames Photography.</p>
<h2>Before the ceremony</h2>
<p>Share the order of rituals with your photographer a few days ahead, along with the muhurtham time and who will be doing what: the parents, grandparents and the person who will name the baby. Choose a spot with soft window light for the main ritual if you can, and keep the cradle somewhere guests can gather around it.</p>
<h2>The moments to capture</h2>
<ul>
<li><strong>The decorated setting</strong> — the cradle, the kolam, the flowers and the plate of rice for writing the name.</li>
<li><strong>The puja</strong> — the priest, the offerings and the parents with the baby.</li>
<li><strong>The naming</strong> — the father saying the name softly into the baby's ear, and the name written in rice or paddy.</li>
<li><strong>The cradle ceremony</strong> — the baby laid in the cradle for the first time while the women of the family sing.</li>
<li><strong>Blessings</strong> — each grandparent and elder with the baby, which become the most-shared photos.</li>
</ul>
<h2>Keeping the baby comfortable</h2>
<p>We do not use flash near a newborn, we keep portraits short, and we work around feeds and naps rather than asking the family to wait for the camera. Candid frames of the baby asleep in the cradle are often the favourites.</p>
<h2>After the ceremony</h2>
<p>Family portraits work best straight after the rituals, while everyone is still dressed and together. We share sneak peeks within 48–72 hours so relatives in other cities can see the day.</p>
<p>Planning a naming ceremony in Bangalore? See our <a href="/naming-ceremony-photography-bangalore.html">naming ceremony photography</a> page or WhatsApp us on <a href="https://wa.me/919900491382">+91 99004 91382</a>.</p>
H
 ],
 ['seemantham-valaikaappu-photography-guide', 'Seemantham & Valaikaappu: A Photography Guide for Families',
  'Seemantham & Valaikaappu Photography Guide | 35 Frames Bangalore',
  'Planning a Seemantham or Valaikaappu in Bangalore? The rituals and moments to photograph, and how to keep the day comfortable for the mother-to-be.',
  'assets/images/maternity/Maternity-6.JPG', 'seemantham photography bangalore', ['Seemantham','Valaikaappu','Baby Shower'],
  <<<'H'
<p>Seemantham and Valaikaappu are South Indian celebrations for the mother-to-be and the baby. Valaikaappu is the Tamil bangle ceremony; Seemantham (Seemantha in Kannada homes) is the ritual of prayers for mother and baby led by the priest. Many families hold both on the same day. Customs and timing differ from family to family, so this guide focuses on planning the photos.</p>
<h2>Plan around the mother-to-be</h2>
<p>Her comfort comes first. Keep the ritual seat in a well-lit, airy spot, plan short breaks between rituals, and keep portraits brief and seated where possible. Tell your photographer the order of rituals in advance so nothing has to be repeated.</p>
<h2>The moments to capture</h2>
<ul>
<li><strong>The bangles</strong> — glass bangles going on one by one, with close-ups of the hands and the elder women blessing her.</li>
<li><strong>The rituals</strong> — the priest, the aarti and the prayers for mother and baby.</li>
<li><strong>The couple</strong> — a few quiet frames of the parents-to-be together.</li>
<li><strong>Family blessings</strong> — each elder with the mother-to-be.</li>
<li><strong>Details</strong> — the decorated seat, the sweets and fruits, the saree and jewellery.</li>
</ul>
<h2>Combining with a maternity shoot</h2>
<p>Some families add a short maternity portrait session on the same day or a few days before. If you plan to, keep it separate from the rituals so the mother-to-be is not tired out.</p>
<p>See our <a href="/baby-shower-photography-bangalore.html">Seemantham &amp; Valaikaappu photography</a> and <a href="/maternity-photoshoot-in-bangalore.html">maternity photoshoot</a> pages, or WhatsApp us on <a href="https://wa.me/919900491382">+91 99004 91382</a>.</p>
H
 ],
 ['upanayanam-thread-ceremony-photography-guide', 'Upanayanam: A Photography Guide to the Sacred Thread Ceremony',
  'Upanayanam Photography Guide | Thread Ceremony Bangalore | 35 Frames',
  'How to plan photos for an Upanayanam (sacred thread ceremony) in Bangalore — the key rituals, early-morning timings and family moments.',
  'assets/images/family/family-3.JPG', 'upanayanam photography bangalore', ['Upanayanam','Thread Ceremony','Family Ceremony'],
  <<<'H'
<p>Upanayanam, the sacred thread ceremony, is one of the most important family ceremonies in many South Indian households. It usually starts early in the morning and runs through several rituals led by the priest, so good planning makes all the difference to the photographs.</p>
<h2>Before the day</h2>
<p>Ask your priest for the order of rituals and the muhurtham, and share it with your photographer. Upanayanam often begins before sunrise, so we plan the arrival time and lighting in advance. Let us know which relatives have special roles so we can be in the right place for them.</p>
<h2>The moments to capture</h2>
<ul>
<li><strong>The homam</strong> — the sacred fire, the priest and the family seated around it.</li>
<li><strong>The sacred thread</strong> — the moment the thread is placed on the boy.</li>
<li><strong>The father and son</strong> — the father imparting the Gayatri mantra, a quiet and private moment we photograph discreetly.</li>
<li><strong>Bhiksha</strong> — the boy receiving alms, first from his mother, then from relatives.</li>
<li><strong>Blessings and portraits</strong> — the boy with parents, grandparents and the wider family.</li>
</ul>
<h2>Respecting the rituals</h2>
<p>Some moments are private; we follow the priest's and family's guidance on where to stand and when not to photograph. We work without flash during the rituals wherever the light allows.</p>
<p>Planning an Upanayanam in Bangalore? WhatsApp us on <a href="https://wa.me/919900491382">+91 99004 91382</a> or see our <a href="/services/">services</a>.</p>
H
 ],
];
$newUrls = [];
if (is_file("$ROOT/api/config.php")) {
    require_once "$ROOT/api/config.php";
    $db = getDB();
    foreach ($posts as $p) {
        [$slug, $title, $seoT, $seoD, $cover, $kw, $tags, $html] = $p;
        $c = $db->prepare('SELECT id FROM blog_posts WHERE slug = ?'); $c->bind_param('s', $slug); $c->execute(); $c->store_result();
        $exists = $c->num_rows > 0; $c->close();
        if ($exists) { $log[] = "  blog exists, skipped: $slug"; continue; }
        $N++; $log[] = "  new blog post: /blog/$slug/"; $newUrls[] = $slug;
        if (!$go) continue;
        $id = uniqid('post_', true); $ex = $seoD; $cat = 'Ceremonies'; $tg = json_encode($tags); $st = 'published';
        $canon = "https://35framesphotography.com/blog/$slug/"; $h1 = $title; $sch = 'Article'; $au = 'Somu, 35 Frames Photography';
        $q = $db->prepare("INSERT INTO blog_posts (id,title,slug,content,excerpt,cover_image,category,tags,status,seo_title,seo_description,canonical,og_image,focus_keyword,h1,schema_type,author,views) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)");
        $q->bind_param('sssssssssssssssss', $id, $title, $slug, $html, $ex, $cover, $cat, $tg, $st, $seoT, $seoD, $canon, $cover, $kw, $h1, $sch, $au);
        $q->execute(); $q->close();
    }
    $db->close();
}

/* ---------- 5. Sitemap ---------- */
$s = file_get_contents('sitemap.xml'); $add = '';
foreach (array_column($posts, 0) as $slug) if (strpos($s, "/blog/$slug/") === false)
    $add .= "<url>\n  <loc>https://35framesphotography.com/blog/$slug/</loc>\n  <lastmod>2026-12-07T12:00:00+00:00</lastmod>\n  <priority>0.60</priority>\n</url>\n";
if ($add) W('sitemap.xml', str_replace('</urlset>', $add . '</urlset>', $s));

echo implode("\n", $log) . "\n";
if ($go) {
    if (is_dir($B)) file_put_contents("$B/.htaccess", "Require all denied\n");
    // remove this deploy folder
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $x) $x->isDir() ? @rmdir($x) : @unlink($x);
    @rmdir(__DIR__);
    echo "\nDONE: $N changes applied. Backup in /_backup_seo_dec7/. This fixer folder deleted itself.\n";
} else {
    echo "\nPREVIEW: $N changes ready. Nothing saved yet. Add &go=1 to the address to apply.\n";
}
