<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


// $data = json_decode(file_get_contents("php://input"));
// $id = $data->checklist_id;

$id = $_GET['checklist_id'];

if(empty($id)){
    $msg = "Check list is requred ";
    echo api_json([],$msg);
    die();
}


if($id){
  $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$id'",$link);
  $rowcheck = mysql_fetch_array($resulting);
  echo api_json($rowcheck);
}else{
    echo api_json("","No data found"); 
}