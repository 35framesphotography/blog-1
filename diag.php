<?php
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== '35F-dec9i-d0678388a070') { http_response_code(404); exit; }
$root = dirname(__DIR__);
echo 'gd=', extension_loaded('gd') ? 'yes' : 'no', ' imagick=', extension_loaded('imagick') ? 'yes' : 'no', ' exif=', function_exists('exif_read_data') ? 'yes' : 'no', ' mem=', ini_get('memory_limit'), ' php=', PHP_VERSION, "\n";
$paths = [
  'assets/uploads/img_6acda0e0eaa4f9.39348074.jpg',
  'assets/uploads/img_6acda13bc4f414.32683363.jpg',
  'assets/uploads/img_6acda15824a343.94116096.jpg',
  'assets/images/wedding/wedding-1.JPG',
  'assets/uploads/img_6a4d074891bdd9.29725385.jpg',
  'assets/uploads/img_6a4d0734ecac74.41783252.jpg',
  'assets/uploads/img_6a4d0724e3c5f9.56812502.jpg',
  'assets/uploads/img_6a4d06d96f4af1.09998129.jpg',
  'assets/uploads/img_6a4d070223b211.63477460.jpg',
  'assets/images/birthday/birthday-6.jpg',
  'assets/images/family/family-10.JPG',
  'assets/images/corporate/corporate-12.JPG',
  'assets/images/engagement/Engagement-1.JPG',
  'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__3_.jpeg',
  'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__4_.jpeg',
  'assets/images/35F00167.JPG',
  'assets/images/05.jpg',
  'assets/images/35F00173.JPG',
  'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__5_.jpeg',
  'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__7_.jpeg',
  'assets/images/family/family-8.JPG',
  'assets/uploads/img_6acfa0113e9198.90908733.jpg',
  'assets/uploads/img_6acf9f82565c98.18173332.jpg',
  'assets/uploads/img_6a9c51ad841832.18560383.jpg',
  'assets/uploads/img_6a9c4e82bff8c1.34302676.jpg',
  'assets/uploads/img_6a9c4ffc115e58.57688953.jpg',
  'assets/uploads/img_6a9c49cad689f6.12313655.jpg',
  'assets/uploads/img_6a9c410a99bc71.72567635.jpg',
  'assets/images/wedding/wedding-13.JPG'
];
foreach ($paths as $p) {
  $f = "$root/$p";
  if (!is_file($f)) { echo "$p MISSING\n"; continue; }
  $s = @getimagesize($f);
  $o = '-';
  if (function_exists('exif_read_data')) { $e = @exif_read_data($f); if ($e && isset($e['Orientation'])) $o = $e['Orientation']; }
  printf("%-62s %7d KB %5dx%-5d orient=%s md5=%s\n", $p, filesize($f)/1024, $s[0] ?? 0, $s[1] ?? 0, $o, md5_file($f));
}
