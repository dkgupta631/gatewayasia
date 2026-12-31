<?php require_once __DIR__ . '/../../php_compat.php';

include("../status.php");
include("../../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


$employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
                       while($emp = mysql_fetch_array($employees)){ 
                           $data[] = $emp;
                       }
                       
                       echo api_json($data);