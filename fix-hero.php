<?php
/* 35 Frames — homepage slide 3: corporate photo -> South Indian wedding ritual photo.
   /_fixer4/fix-hero.php?k=35F-hero3&go=apply  (backs up index.html, updates admin DB + page, then removes /_fixer4/) */
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-hero3') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$new  = 'assets/images/wedding/wedding-13.JPG';
$alt  = 'Bride and groom performing a South Indian wedding ritual surrounded by family';
$f = "$root/index.html"; $s = file_get_contents($f);
$s2 = preg_replace('~<img data-src="[^"]*" alt="[^"]*"( decoding="async" data-img-id="hero_2">)~', '<img data-src="' . $new . '" alt="' . $alt . '"$1', $s, 1, $c);
echo "index.html slide 3: " . ($c ? "will change" : "pattern NOT found") . "\n";
if (!is_file("$root/$new")) exit("image missing: $new\n");
if (($_GET['go'] ?? '') !== 'apply') exit("preview only\n");
@mkdir("$root/_backup_hero3", 0755, true); copy($f, "$root/_backup_hero3/index.html");
if ($c) file_put_contents($f, $s2, LOCK_EX);
require_once "$root/api/config.php";
$db = getDB(); $st = $db->prepare("UPDATE home_images SET src=? WHERE id='hero_2'"); $st->bind_param('s', $new); $st->execute();
echo "admin image setting updated: " . $st->affected_rows . " row\n"; $st->close(); $db->close();
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); };
if (basename(__DIR__) === '_fixer4') { $rm(__DIR__); echo "/_fixer4/ removed\n"; }
