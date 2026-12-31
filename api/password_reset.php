<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
  
  
$data = json_decode(file_get_contents("php://input"));

$old_password = $data->old_pass;
$new_pass = $data->new_pass;
$user_id = $data->user_id;


if(empty($old_password)){
    $msg = "Please enter old password ";
    echo api_json([],$msg);
    die();
 }
 
  if(empty($new_pass)){
    $msg = "Please enter new password ";
    echo api_json([],$msg);
    die();
 }
 
   if(empty($user_id)){
    $msg = "User id is required..";
    echo api_json([],$msg);
    die();
 }
 
  $sql=mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id = '".$user_id."' and checklist_password = '".$old_password."'",$link);
  $row = mysql_fetch_array($sql);
  
  if($row){
  
  $update = "UPDATE `tbl_call_checklist` set checklist_password = '$new_pass' where  call_checklist_id= '".$user_id."'";  
     $query= mysql_query($update, $link);
      mysql_close($link); 
      
  $msg = "Password Changed Successfully..";    
  echo api_json($query,$msg);    
  die();
  }else{
  $msg = "Old password is incorrect please try again..";
  echo api_json("",$msg);    
  }
 // die(json_encode($row));
  
  
  
  
  
  
  
  
  
  
  