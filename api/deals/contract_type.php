<?php require_once __DIR__ . '/../../php_compat.php';

include("../status.php");
include("../../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


  $contacttypes = mysql_query("SELECT tbl_lead_contact_type.* FROM tbl_lead_contact_type ORDER BY tbl_lead_contact_type.contact_type_id ASC"); 
  while($contacttype = mysql_fetch_array($contacttypes)){
              $data[] = $contacttype;
          }
          
           echo api_json($data);