<?php
chdir('/home/'.get_current_user().'/domains/35framesphotography.com/public_html');
require 'api/config.php'; $d=getDB(); $d->set_charset('utf8mb4');
$r=json_decode(file_get_contents($argv[1]),true)['row'];
if(!$r||empty($r['slug'])) exit("bad row\n");
$q=$d->prepare('SELECT COUNT(*) c FROM blog_posts WHERE slug=?'); $q->bind_param('s',$r['slug']); $q->execute(); if($q->get_result()->fetch_assoc()['c']) exit("exists\n");
$r=['id'=>uniqid('post_',true)]+$r; $k=array_keys($r); $v=array_values($r);
$s=$d->prepare('INSERT INTO blog_posts (`'.implode('`,`',$k).'`) VALUES ('.implode(',',array_fill(0,count($k),'?')).')');
$s->bind_param(str_repeat('s',count($k)),...$v); $s->execute(); echo 'inserted ',$s->affected_rows,"\n";
$f='kannada-wedding-photography-bangalore.html'; $h=file_get_contents($f);
$old='See our real <a href="/blog/kannada-wedding-taralabalu-kendra-rt-nagar/">Kannada wedding at Taralabalu Kendra, RT Nagar</a>.';
if(substr_count($h,$old)===1){ $h=str_replace($old,'See our real Kannada weddings: <a href="/blog/kannada-wedding-taralabalu-kendra-rt-nagar/">Keerthi &amp; Yasaswani at Taralabalu Kendra, RT Nagar</a> and <a href="/blog/'.$r['slug'].'/">Naresh &amp; Yaswani at KMM Royal Convention Centre</a>.',$h); echo 'link bytes ',file_put_contents($f,$h),"\n"; } else echo "link not added\n";
