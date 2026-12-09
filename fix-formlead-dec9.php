<?php
// 35 Frames: count enquiry-form submissions as GA4 leads (assets/js/blog-data.js). Deployed into _fixer_dec9f/.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec9f-8aa5d8d13fae') { http_response_code(404); exit; }
$root = dirname(__DIR__); $f = 'assets/js/blog-data.js'; $p = "$root/$f";
$old = base64_decode('ICAgICAgICBpZiAoci5vaykgcmV0dXJuIHIuZGF0YTsKICAgICAgICAvLyBQYXNzIHRoZSBzZXJ2ZXIncyByZWFzb24gYmFjaw=='); $new = base64_decode('ICAgICAgICBpZiAoci5vaykgewogICAgICAgICAgICAvLyBDb3VudCBhIHN1Y2Nlc3NmdWwgZW5xdWlyeSBmb3JtIGFzIGEgbGVhZCBpbiBHQTQKICAgICAgICAgICAgaWYgKChkYXRhLnR5cGUgfHwgJ2Zvcm0nKSA9PT0gJ2Zvcm0nICYmIHIuZGF0YSAmJiByLmRhdGEuc3VjY2VzcyAhPT0gZmFsc2UgJiYgdHlwZW9mIGd0YWcgPT09ICdmdW5jdGlvbicpIHsKICAgICAgICAgICAgICAgIGd0YWcoJ2V2ZW50JywgJ2dlbmVyYXRlX2xlYWQnLCB7IG1ldGhvZDogJ2Zvcm0nIH0pOwogICAgICAgICAgICB9CiAgICAgICAgICAgIHJldHVybiByLmRhdGE7CiAgICAgICAgfQogICAgICAgIC8vIFBhc3MgdGhlIHNlcnZlcidzIHJlYXNvbiBiYWNr');
$src = file_get_contents($p);
$n = substr_count($src, $old);
echo "$f: anchor found $n time(s)" . (strpos($src, "method: 'form'") !== false ? ' (already applied)' : '') . "\n";
if (($_GET['go'] ?? '') !== 'apply' || $n !== 1) exit;
$bk = "$root/_backup_dec9_formlead"; @mkdir("$bk/assets/js", 0755, true);
if (!copy($p, "$bk/$f")) { echo "backup failed; nothing changed\n"; exit; }
$out = str_replace($old, $new, $src); $tmp = "$p.tmp-dec9f";
if (file_put_contents($tmp, $out) === strlen($out) && rename($tmp, $p)) echo "updated $f. Backup: /_backup_dec9_formlead/\n"; else { @unlink($tmp); echo "write failed (original kept)\n"; }
$rm = function ($d) use (&$rm) { foreach (array_diff(scandir($d), ['.', '..']) as $x) { $q = "$d/$x"; (is_dir($q) && !is_link($q)) ? $rm($q) : @unlink($q); } @rmdir($d); };
$rm(__DIR__); echo is_dir(__DIR__) ? "fixer folder not fully removed\n" : "fixer folder deleted itself\n";
