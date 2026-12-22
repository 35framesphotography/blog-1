<?php
chdir('/home/'.get_current_user().'/domains/35framesphotography.com/public_html');
require 'api/config.php'; $d=getDB(); $d->set_charset('utf8mb4');
$r=json_decode(file_get_contents($argv[1]),true)['row'];
if(!$r||empty($r['slug'])) exit("bad row\n");
$q=$d->prepare('SELECT COUNT(*) c FROM blog_posts WHERE slug=?'); $q->bind_param('s',$r['slug']); $q->execute(); if($q->get_result()->fetch_assoc()['c']) exit("exists\n");
$r=['id'=>uniqid('post_',true)]+$r; $k=array_keys($r); $v=array_values($r);
$s=$d->prepare('INSERT INTO blog_posts (`'.implode('`,`',$k).'`) VALUES ('.implode(',',array_fill(0,count($k),'?')).')');
$s->bind_param(str_repeat('s',count($k)),...$v); $s->execute(); echo 'inserted ',$s->affected_rows,"\n";
$f='telugu-wedding-photography-bangalore.html'; $h=file_get_contents($f);
$old='See our real <a href="/blog/telugu-wedding-country-club-bagalur-bangalore/">Telugu wedding at Country Club, Bagalur</a>.';
if(substr_count($h,$old)===1){ $h=str_replace($old,'See our real Telugu weddings: <a href="/blog/'.$r['slug'].'/">Dileep &amp; Bhavani in Mantralayam, Kurnool</a> and <a href="/blog/telugu-wedding-country-club-bagalur-bangalore/">a wedding at Country Club, Bagalur</a>.',$h); echo 'link bytes ',file_put_contents($f,$h),"\n"; } else echo "link not added\n";
$f='wedding-photography-bangalore.html'; $h=file_get_contents($f);
$old=' and <a href="/blog/kannada-wedding-kmm-royal-convention-centre-hoskote/" style="color:#FF6B35;text-decoration:underline">Naresh &amp; Yaswani</a>.';
if(substr_count($h,$old)===1){ $h=str_replace($old,str_replace(' and <a',', <a',rtrim($old,'.')).' and <a href="/blog/'.$r['slug'].'/" style="color:#FF6B35;text-decoration:underline">Dileep &amp; Bhavani</a>.',$h); echo 'main ',file_put_contents($f,$h),"\n"; } else echo "main not added\n";
