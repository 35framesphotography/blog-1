<?php
/* 35 Frames — Terms of Service delivery times aligned with the site. /_fixer8/fix-tos.php?k=35F-tos8&go=apply */
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-tos8') { http_response_code(404); exit; }
$root = dirname(__DIR__); $f = "$root/terms-of-service.html"; $s = file_get_contents($f); $o = $s;
$s = str_replace('<li>Edited photos will be delivered in <strong>JPEG format</strong> via cloud/drive link within <strong>3–4 weeks</strong>.</li>',
  '<li>Edited photos will be delivered in <strong>JPEG format</strong> via cloud/drive link within <strong>15–30 days</strong> for weddings, and within <strong>1 week</strong> for kids, family, portrait and ceremony shoots.</li>', $s, $a);
$s = str_replace('<li>Edited videos (teaser & full film) will be delivered within <strong>4–6 weeks</strong>.</li>',
  '<li>Edited videos (teaser & full film) will be delivered within <strong>15–30 days</strong>.</li>', $s, $b);
echo "photos: $a, videos: $b\n";
if (($_GET['go'] ?? '') !== 'apply' || $s === $o) exit("not applied\n");
@mkdir("$root/_backup_tos8", 0755, true); copy($f, "$root/_backup_tos8/terms-of-service.html");
file_put_contents($f, $s, LOCK_EX); echo "updated\n";
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { is_dir("$d/$x") && !is_link("$d/$x") ? $rm("$d/$x") : @unlink("$d/$x"); } @rmdir($d); };
if (basename(__DIR__) === '_fixer8') { $rm(__DIR__); echo "/_fixer8/ removed\n"; }
