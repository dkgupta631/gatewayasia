<?php require_once __DIR__ . '/../../php_compat.php';

include("../status.php");
include("../../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


 $rs = mysql_query("SELECT * FROM tbl_add_employee order by e_name ASC",$link);
          while($rows = mysql_fetch_array($rs)){
              $data[] = $rows;
          }
          
           echo api_json($data);