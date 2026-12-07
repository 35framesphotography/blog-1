<?php
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== 'e5a90f3c71b24d8e6f22') { http_response_code(404); exit("Not found\n"); }
$go = isset($_GET['go']) && $_GET['go'] === '1';
$ROOT = getenv('FIX_ROOT') ?: dirname(__DIR__); chdir($ROOT);
$B = "$ROOT/_backup_dec7_years"; $N = 0; $log = [];
foreach (array_merge(glob('*.html'), glob('bangalore/*.html'), glob('services/*.html')) as $f) {
    $s = file_get_contents($f); $o = $s; $why = [];
    $t = preg_replace('#>20\+(</(?:span|div|b)>\s*<(?:span|div)[^>]*>\s*(?:Years|years))#', '>22+$1', $s);
    if ($t !== $s) { $s = $t; $why[] = '20+ -> 22+ years'; }
    if ($f === 'bangalore/wedding-photographer-koramangala.html') {
        $t = str_replace(['Koramangala Lake, rooftop venues, Cubbon Park nearby, and Lalbagh.', '<li>Cubbon Park Nearby</li><li>Lalbagh Nearby</li>'],
                         ['Koramangala Lake, rooftop venues, Agara Lake and Nandi Hills.', '<li>Agara Lake (HSR Layout)</li><li>Nandi Hills</li>'], $s);
        if ($t !== $s) { $s = $t; $why[] = 'Cubbon Park / Lalbagh removed'; }
    }
    if ($s === $o) continue;
    $N++; $log[] = "  $f — " . implode(', ', $why);
    if ($go) { @mkdir(dirname("$B/$f"), 0755, true); if (!file_exists("$B/$f")) copy($f, "$B/$f"); file_put_contents($f, $s); }
}
echo implode("\n", $log) . "\n";
if ($go) {
    if (is_dir($B)) file_put_contents("$B/.htaccess", "Require all denied\n");
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $x) $x->isDir() ? @rmdir($x) : @unlink($x);
    @rmdir(__DIR__);
    echo "\nDONE: $N files updated. Backup in /_backup_dec7_years/. Fixer folder deleted.\n";
} else echo "\nPREVIEW: $N files.\n";
