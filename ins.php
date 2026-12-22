<?php
chdir('/home/'.get_current_user().'/domains/35framesphotography.com/public_html');
require 'api/config.php'; $d=getDB(); $d->set_charset('utf8mb4');
$r=json_decode(file_get_contents($argv[1]),true)['row'];
if(!$r||empty($r['slug'])) exit("bad row\n");
$q=$d->prepare('SELECT COUNT(*) c FROM blog_posts WHERE slug=?'); $q->bind_param('s',$r['slug']); $q->execute(); if($q->get_result()->fetch_assoc()['c']) exit("exists\n");
$r=['id'=>uniqid('post_',true)]+$r; $k=array_keys($r); $v=array_values($r);
$s=$d->prepare('INSERT INTO blog_posts (`'.implode('`,`',$k).'`) VALUES ('.implode(',',array_fill(0,count($k),'?')).')');
$s->bind_param(str_repeat('s',count($k)),...$v); $s->execute(); echo 'inserted ',$s->affected_rows,"\n";
$f='pre-wedding-photoshoot-in-bangalore.html'; $h=file_get_contents($f);
$old='<p class="rg35-more">Questions about booking';
if(substr_count($h,$old)===1){ $h=str_replace($old,'<p class="rg35-more">See a real pre-wedding shoot: <a href="/blog/'.$r['slug'].'/">Abhinesh &amp; Akanksha at Elements Resort, in four looks</a>. Questions about booking',$h); echo 'main ',file_put_contents($f,$h),"\n"; } else echo "main not added\n";
