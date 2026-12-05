<?php
/* 35 Frames — homepage title + hero/about wording: generic luxury -> South Indian specialist.
   /_fixer5/fix-home-copy.php?k=35F-homecopy&go=apply */
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-homecopy') { http_response_code(404); exit; }
$root = dirname(__DIR__); $f = "$root/index.html"; $s = file_get_contents($f); $o = $s;
$r = [
 '<title>35 Frames Photography | Luxury Photography Services</title>' =>
   '<title>35 Frames Photography | South Indian Wedding Photographer in Bangalore</title>',
 'Premium photography that transforms your most cherished moments into works of art. Based in Bangalore, trusted by discerning clients across the city.' =>
   'Tamil, Telugu and Kannada wedding and ceremony photography from our HSR Layout studio in Bengaluru — since 2004, with 1,500+ weddings covered.',
 "we've had the privilege of serving discerning clients across Bangalore." =>
   "we've had the privilege of photographing 1,500+ South Indian weddings and family ceremonies across Bangalore.",
];
foreach ($r as $a => $b) { $c = substr_count($s, $a); echo ($c ? "OK  " : "MISS ") . mb_substr($a, 0, 60) . "\n"; $s = str_replace($a, $b, $s); }
if (($_GET['go'] ?? '') !== 'apply' || $s === $o) exit("not applied\n");
@mkdir("$root/_backup_homecopy", 0755, true); copy($f, "$root/_backup_homecopy/index.html");
file_put_contents($f, $s, LOCK_EX); echo "index.html updated\n";
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); };
if (basename(__DIR__) === '_fixer5') { $rm(__DIR__); echo "/_fixer5/ removed\n"; }
