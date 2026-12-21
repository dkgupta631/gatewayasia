<?php
header('Content-Type: text/plain');
$PEM="-----BEGIN PUBLIC KEY-----\nMFwwDQYJKoZIhvcNAQEBBQADSwAwSAJBAOM1fxZOPb2gv3mJnH1t4105CQyYuW2E\nuEPB1q1AvnkUtVydK53TLLSemmdF2qZipTyWIoyCpKv1Xn1Ocn3HoxsCAwEAAQ==\n-----END PUBLIC KEY-----\n";
$b='https://210.247.205.18';
$j=sys_get_temp_dir().'/i1739c2.txt';
$ua='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36';
function q($u,$j,$ua,$m='GET',$d=null){
 $ch=curl_init($u);
 $h=array('Referer: https://210.247.205.18/','User-Agent: '.$ua);
 if($d!==null){$h[]='Content-Type: text/plain';}
 curl_setopt_array($ch,array(CURLOPT_RETURNTRANSFER=>1,CURLOPT_SSL_VERIFYPEER=>0,CURLOPT_SSL_VERIFYHOST=>0,CURLOPT_TIMEOUT=>15,CURLOPT_HTTPHEADER=>$h,CURLOPT_COOKIEJAR=>$j,CURLOPT_COOKIEFILE=>$j));
 if($d!==null){curl_setopt($ch,CURLOPT_POST,1);curl_setopt($ch,CURLOPT_POSTFIELDS,$d);}
 $r=curl_exec($ch);$c=curl_getinfo($ch,CURLINFO_HTTP_CODE);$e=curl_error($ch);curl_close($ch);
 return array($c,$r,$e);
}
$pk=openssl_pkey_get_public($PEM);
echo "PK=".(int)(bool)$pk."\n";
if(!empty($_REQUEST['dry'])) exit;
@unlink($j);
$u=isset($_REQUEST['u'])?$_REQUEST['u']:'admin';
$p=isset($_REQUEST['p'])?$_REQUEST['p']:'admin';
list($c,$parm,$e)=q($b.'/cgi/getParm',$j,$ua);
echo "P code=$c err=$e [$parm]\n";
preg_match('/seq="(\d+)"/',$parm,$m); $seq=intval($m[1]);
$k='';$v='';for($i=0;$i<16;$i++){$k.=mt_rand(0,9);$v.=mt_rand(0,9);}
$h=md5($u.$p);
$at="username=$u\r\npassword=$p\r\n";
$cnt=substr_count($at,"\r\n");
$pl="8=/cgi/login\r\n[/cgi/login#0,0,0,0,0,0#0,0,0,0,0,0]0,$cnt\r\n".$at;
$ct=openssl_encrypt($pl,'aes-128-cbc',$k,OPENSSL_RAW_DATA,$v);
$b64=base64_encode($ct);
$sp="key=$k&iv=$v&h=$h&s=".($seq+strlen($b64));
$enc='';$ok=1;
foreach(str_split($sp,53) as $ch){$o='';if(!openssl_public_encrypt($ch,$o,$PEM,OPENSSL_PKCS1_PADDING)){$ok=0;break;}$enc.=bin2hex($o);}
if(!$ok){echo "RSAFAIL\n";exit;}
$sign=$enc;
$body="sign=$sign\r\ndata=$b64\r\n";
list($c2,$r2,$e2)=q($b.'/cgi_gdpr?8=/cgi/login',$j,$ua,'POST',$body);
echo "L code=$c2 err=$e2\n$r2\n";
list($c3,$r3,$e3)=q($b.'/cgi/info',$j,$ua);
echo "I code=$c3 [$r3]\n";
echo "JAR:\n".@file_get_contents($j);
