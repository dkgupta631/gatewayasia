<?php require_once __DIR__ . '/../../php_compat.php';

include("../status.php");
include("../../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


$rs_cnty = mysql_query("SELECT * FROM country order by id ASC",$link);
while($rows_cnty = mysql_fetch_array($rs_cnty)){
   $data[] = $rows_cnty;
}

echo api_json($data);