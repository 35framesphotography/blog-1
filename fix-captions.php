<?php
/* 35 Frames — remaining invented venue captions/placeholders. /_fixer10/fix-captions.php?k=35F-cap10&go=apply */
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-cap10') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$R = [
 'wedding-photography-bangalore.html' => [
   'preview-venue">ITC Gardenia<' => 'preview-venue">Muhurtham<',
   'preview-venue">Taj West End<' => 'preview-venue">Candid Moments<',
   'preview-venue">Leela Palace<' => 'preview-venue">Reception<',
   'placeholder="e.g., Taj West End, Bangalore"' => 'placeholder="e.g., Kalyana Mantapa, Bangalore"'],
 'family-photoshoot-in-bangalore.html' => [
   'placeholder="e.g., Cubbon Park, Home, JP Nagar Studio"' => 'placeholder="e.g., Cubbon Park, Home, HSR Layout Studio"'],
];
$go = ($_GET['go'] ?? '') === 'apply';
foreach ($R as $f => $pairs) { $s = file_get_contents("$root/$f"); $o = $s;
  foreach ($pairs as $a => $b) { $s = str_replace($a, $b, $s, $c); echo "$f: $c x " . strip_tags($b) . "\n"; }
  if ($go && $s !== $o) { @mkdir("$root/_backup_cap10", 0755, true); copy("$root/$f", "$root/_backup_cap10/$f"); file_put_contents("$root/$f", $s, LOCK_EX); } }
if ($go) { $rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); };
  if (basename(__DIR__) === '_fixer10') { $rm(__DIR__); echo "applied, /_fixer10/ removed\n"; } }
