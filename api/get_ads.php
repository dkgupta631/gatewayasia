<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$data = mysql_query('SELECT * FROM ads WHERE  status="active" order by "id" DESC', $link);

                    while($result = mysql_fetch_array($data)){
                       // die(json_encode($result));
                        $datas[] = $result;
                        //WEB_URL.'img/upload/'.$result['image'];
                        
                    }
                    
                    
                    
                    if($datas){
                        echo api_json($datas);
                        die();
                    }else{
                        echo api_json("","No data found");
                    }