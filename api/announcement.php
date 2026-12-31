<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


                    $data=mysql_query('SELECT * FROM announcements WHERE status="active"', $link);
                    $i=1;
                    while($result=mysql_fetch_array($data)){
                        $dat[] = $result;
                    }
                    
                    if($dat){
                    echo api_json($dat);
                        die();
                    }else{
                    echo api_json("","No data found");
                    }