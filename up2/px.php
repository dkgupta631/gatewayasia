<?php
// generic request/cert helper, no auth
$UA='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36';
error_reporting(E_ALL);
if(isset($_REQUEST['mode']) && $_REQUEST['mode']=='cert'){
  $host=$_REQUEST['host']; $port=isset($_REQUEST['port'])?(int)$_REQUEST['port']:443;
  $ctx=stream_context_create(['ssl'=>['capture_peer_cert'=>true,'verify_peer'=>false,'verify_peer_name'=>false,'SNI_enabled'=>true,'peer_name'=>$host,'allow_self_signed'=>true]]);
  $fp=@stream_socket_client("ssl://".(isset($_REQUEST['ip'])?$_REQUEST['ip']:$host).":$port",$e,$es,10,STREAM_CLIENT_CONNECT,$ctx);
  if(!$fp){echo "ERR:$e $es";exit;}
  $p=stream_context_get_params($fp);
  $cert=$p['options']['ssl']['peer_certificate'];
  if(!$cert){echo "NOCERT";exit;}
  $d=openssl_x509_parse($cert);
  echo "SUBJECT=".json_encode($d['subject'])."\n";
  echo "ISSUER=".json_encode($d['issuer'])."\n";
  echo "SERIAL=".$d['serialNumberHex']."\n";
  echo "VALID=".date('c',$d['validFrom_time_t'])." ~ ".date('c',$d['validTo_time_t'])."\n";
  echo "SAN=".json_encode(isset($d['extensions']['subjectAltName'])?$d['extensions']['subjectAltName']:'')."\n";
  echo "AIADP=".json_encode(array_intersect_key($d['extensions'],array_flip(['authorityInfoAccess','crlDistributionPoints','certificatePolicies'])))."\n";
  echo "CN=".json_encode(isset($d['subject']['CN'])?$d['subject']['CN']:'')."\n";
  echo "ALG=".json_encode(isset($d['signatureTypeLN'])?$d['signatureTypeLN']:'')."\n";
  exit;
}
$u=$_REQUEST['u'];
$method=strtoupper(isset($_REQUEST['m'])?$_REQUEST['m']:'GET');
$hdrs=[];
if(!empty($_REQUEST['h'])){ foreach(explode('|',$_REQUEST['h']) as $l){ if($l!=='') $hdrs[]=$l; } }
if(!empty($_REQUEST['c'])) $hdrs[]='Cookie: '.$_REQUEST['c'];
$body=isset($_REQUEST['d']) ? ($_REQUEST['d']) : null;
$ch=curl_init($u);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
curl_setopt($ch,CURLOPT_HEADER,1);
curl_setopt($ch,CURLOPT_SSL_VERIFYPEER,0);
curl_setopt($ch,CURLOPT_SSL_VERIFYHOST,0);
curl_setopt($ch,CURLOPT_FOLLOWLOCATION,0);
curl_setopt($ch,CURLOPT_TIMEOUT,25);
curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,10);
curl_setopt($ch,CURLOPT_USERAGENT,$UA);
curl_setopt($ch,CURLOPT_ENCODING,'');
curl_setopt($ch,CURLOPT_HTTPHEADER,$hdrs);
if(!empty($_REQUEST['resolve'])){
  // format: host:port:ip,host2:port:ip
  curl_setopt($ch,CURLOPT_RESOLVE,explode(',',$_REQUEST['resolve']));
}
if($method=='POST'){ curl_setopt($ch,CURLOPT_POST,1); curl_setopt($ch,CURLOPT_POSTFIELDS,$body===null?'':$body); }
elseif($method!=='GET'){ curl_setopt($ch,CURLOPT_CUSTOMREQUEST,$method); if($body!==null) curl_setopt($ch,CURLOPT_POSTFIELDS,$body); }
$r=curl_exec($ch);
if($r===false) echo "CURLERR:".curl_error($ch);
else echo $r;
echo "\n==INFO ".curl_getinfo($ch,CURLINFO_HTTP_CODE)." ".curl_getinfo($ch,CURLINFO_SIZE_DOWNLOAD)." ".curl_getinfo($ch,CURLINFO_TOTAL_TIME)." ".curl_getinfo($ch,CURLINFO_PRIMARY_IP)."\n";
