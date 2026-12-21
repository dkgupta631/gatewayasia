<?php
header('Content-Type: text/plain');
function der_len($len){ if($len<128) return chr($len); $s=ltrim(pack('N',$len),"\0"); return chr(0x80|strlen($s)).$s; }
function der_tlv($tag,$val){ return chr($tag).der_len(strlen($val)).$val; }
function der_int($hex){
  $hex=ltrim($hex,'0'); if($hex==='') $hex='0';
  if(strlen($hex)%2) $hex='0'.$hex;
  $b=hex2bin($hex);
  if(ord($b[0])>=0x80) $b="\x00".$b;
  return der_tlv(0x02,$b);
}
function rsa_pem($nn,$ee){
  $alg=der_tlv(0x30, der_tlv(0x06,"\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01").der_tlv(0x05,""));
  $rsa=der_tlv(0x30, der_int($nn).der_int($ee));
  $spki=der_tlv(0x30, $alg.der_tlv(0x03,"\x00".$rsa));
  return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($spki),64,"\n")."-----END PUBLIC KEY-----\n";
}
$base='https://210.247.205.18';
$jar=sys_get_temp_dir().DIRECTORY_SEPARATOR.'i1739c.txt';
$UA='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36';
function req($url,$method='GET',$body=null,$jar=null,$UA='Mozilla/5.0'){
  $ch=curl_init($url);
  curl_setopt_array($ch,array(
    CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_SSL_VERIFYPEER=>false,
    CURLOPT_SSL_VERIFYHOST=>0,
    CURLOPT_TIMEOUT=>15,
    CURLOPT_HTTPHEADER=>array('Referer: https://210.247.205.18/','User-Agent: '.$UA),
    CURLOPT_COOKIEJAR=>$jar,
    CURLOPT_COOKIEFILE=>$jar,
    CURLOPT_HEADER=>false,
  ));
  if($method==='POST'){ curl_setopt($ch,CURLOPT_POST,1); curl_setopt($ch,CURLOPT_POSTFIELDS,$body); curl_setopt($ch,CURLOPT_HTTPHEADER,array('Referer: https://210.247.205.18/','User-Agent: '.$UA,'Content-Type: text/plain')); }
  $r=curl_exec($ch); $code=curl_getinfo($ch,CURLINFO_HTTP_CODE); $err=curl_error($ch); curl_close($ch);
  return array($code,$r,$err);
}
@unlink($jar);
$user=isset($_REQUEST['u'])?$_REQUEST['u']:'admin';
$pass=isset($_REQUEST['p'])?$_REQUEST['p']:'admin';
list($c,$parm,$e)=req($base.'/cgi/getParm','GET',null,$jar,$UA);
echo "GETPARM code=$c err=$e parm=$parm\n";
if(!preg_match('/nn="([0-9A-Fa-f]+)"/',$parm,$m1)||!preg_match('/ee="([0-9A-Fa-f]+)"/',$parm,$m2)||!preg_match('/seq="(\d+)"/',$parm,$m3)){
  echo "PARSE_FAIL\n"; exit;
}
$nn=$m1[1]; $ee=$m2[1]; $seq=intval($m3[1]);
echo "nn=$nn\nee=$ee\nseq=$seq\n";
$key=''; $iv=''; for($i=0;$i<16;$i++){$key.=mt_rand(0,9);$iv.=mt_rand(0,9);}
$hash=md5($user.$pass);
$attrs="username=$user\r\npassword=$pass\r\n";
$count=substr_count($attrs,"\r\n");
$oid='/cgi/login';
$plain="8=$oid\r\n[$oid#0,0,0,0,0,0#0,0,0,0,0,0]0,$count\r\n".$attrs;
$ct=openssl_encrypt($plain,'aes-128-cbc',$key,OPENSSL_RAW_DATA,$iv);
if($ct===false){echo "AES_FAIL\n";exit;}
$b64=base64_encode($ct);
$dataLen=strlen($b64);
$signPlain="key=$key&iv=$iv&h=$hash&s=".($seq+$dataLen);
$pem=rsa_pem($nn,$ee);
$enc='';
if(!openssl_public_encrypt($signPlain,$enc,$pem,OPENSSL_PKCS1_PADDING)){echo "RSA_FAIL ".openssl_error_string()."\n";exit;}
$sign=bin2hex($enc);
echo "key=$key iv=$iv hash=$hash dataLen=$dataLen signPlain=$signPlain signlen=".strlen($sign)."\n";
$body="sign=$sign\r\ndata=$b64\r\n";
list($c2,$resp,$e2)=req($base.'/cgi_gdpr?8=/cgi/login','POST',$body,$jar,$UA);
echo "LOGIN code=$c2 err=$e2\nRESP<<$resp>>\n";
list($c3,$info,$e3)=req($base.'/cgi/info','GET',null,$jar,$UA);
echo "AFTER_INFO code=$c3 info=$info\n";
echo "CTUGTLIEKJAR:\n".@file_get_contents($jar)."\n";
