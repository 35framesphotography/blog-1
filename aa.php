<?php
// Fetches the approved Abhinesh & Akanksha photos from the owner's shared Drive folder and saves web copies.
$j=json_decode(file_get_contents(__DIR__.'/aa.json'),true); $o=$argv[1]; @mkdir($o,0755,true);
foreach($j['photos'] as $k=>$p){ $u='https://lh3.googleusercontent.com/d/'.$p[0].'=w'.$p[1];
 $c=curl_init($u); curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_FOLLOWLOCATION=>1,CURLOPT_TIMEOUT=>40]); $d=curl_exec($c);
 $i=$d?@imagecreatefromstring($d):false; if(!$i){echo "FAIL $k ",curl_getinfo($c,CURLINFO_HTTP_CODE),"\n";continue;}
 imagepalettetotruecolor($i); $f="$o/pre-wedding-elements-resort-abhinesh-akanksha-$k.webp"; imagewebp($i,$f,80);
 if($k==='hero') imagejpeg(imagescale($i,1200),"$o/pre-wedding-elements-resort-abhinesh-akanksha-og.jpg",82);
 echo $k,' ',imagesx($i),'x',imagesy($i),' ',round(filesize($f)/1024),"KB\n"; }
echo "DONE\n";
