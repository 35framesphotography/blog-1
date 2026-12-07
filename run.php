<?php
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== 'b8d21e6f4a937c05e133') { http_response_code(404); exit("Not found\n"); }
$go = isset($_GET['go']) && $_GET['go'] === '1';
$ROOT = getenv('FIX_ROOT') ?: dirname(__DIR__); chdir($ROOT);
$B = "$ROOT/_backup_dec7_parks"; $N = 0; $log = [];
$NOTE = ' Cubbon Park and Lalbagh need a paid photography pass, booked before the shoot.';
foreach (array_merge(glob('*.html'), glob('bangalore/*.html'), glob('services/*.html')) as $f) {
    $s = file_get_contents($f); $o = $s;
    if ($f === 'bangalore/wedding-photographer-koramangala.html')   // put the parks back (they are allowed with a pass)
        $s = str_replace(['Koramangala Lake, rooftop venues, Agara Lake and Nandi Hills.', '<li>Agara Lake (HSR Layout)</li><li>Nandi Hills</li>'],
                         ['Koramangala Lake, rooftop venues, Cubbon Park and Lalbagh.', '<li>Cubbon Park Nearby</li><li>Lalbagh Nearby</li>'], $s);
    if (stripos($s, 'paid pass') === false && stripos($s, 'photography pass') === false) {
        // add the note once, to the first paragraph that recommends either park
        $s = preg_replace_callback('#(<p(?:\s[^>]*)?>)((?:(?!</p>).)*?(?:Cubbon Park|Lalbagh)(?:(?!</p>).)*?)(</p>)#s',
            function ($m) use ($NOTE) { return $m[1] . rtrim($m[2]) . $NOTE . $m[3]; }, $s, 1);
    }
    if ($s === $o) continue;
    $N++; $log[] = "  $f";
    if ($go) { @mkdir(dirname("$B/$f"), 0755, true); if (!file_exists("$B/$f")) copy($f, "$B/$f"); file_put_contents($f, $s); }
}
echo implode("\n", $log) . "\n";
if ($go) {
    if (is_dir($B)) file_put_contents("$B/.htaccess", "Require all denied\n");
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $x) $x->isDir() ? @rmdir($x) : @unlink($x);
    @rmdir(__DIR__);
    echo "\nDONE: $N files updated. Backup in /_backup_dec7_parks/. Fixer folder deleted.\n";
} else echo "\nPREVIEW: $N files.\n";
