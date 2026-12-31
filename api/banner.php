<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    $data=mysql_query('SELECT * from banners a  order by a.ban_id DESC', $link);
    $i=1;
    while($result=mysql_fetch_array($data)){
        //echo $result;
      $datax[] =   $result;
      $image_banns = WEB_URL . 'img/upload/' . $result['banner_image'];
      $datax[$i]['image_url'] = $image_banns;
      $i++;
      
    
    }
    
    if($datax){
        echo api_json($datax);
        die();
    }else{
        echo api_json("","No data found");
    }