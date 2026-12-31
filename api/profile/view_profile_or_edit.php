<?php require_once __DIR__ . '/../../php_compat.php'; 
include("../status.php");
include("../../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$data = json_decode(file_get_contents("php://input"));
// 2026-12-26: user_id was concatenated into SQL unescaped; an injected user_id rewrote the
// name/email/password of every lead in one request. Only a positive integer id is accepted now.
$user_id = (is_object($data) && isset($data->user_id) && ctype_digit((string)$data->user_id)) ? (int)$data->user_id : 0;
$edit = is_object($data) && isset($data->is_editable) ? $data->is_editable : false;

$result=[];

 if(gw_num($user_id) < 1){
    $msg = "Userid is requiered ";
    echo api_json($result,$msg);
    die();
 }
if($edit == true){
    
    $name = isset($data->name) ? gw_trim((string)$data->name) : '';
    $email = isset($data->email) ? gw_trim((string)$data->email) : '';
    $pass = isset($data->password) ? (string)$data->password : '';
    if($name === ''){
        echo api_json([],"Name is required");
        die();
    }
    $name = mysql_real_escape_string($name, $link);
    $email = mysql_real_escape_string($email, $link);
    $pass = mysql_real_escape_string($pass, $link);

     $update = "UPDATE `tbl_call_checklist` set checklist_password = '$pass', checklist_name = '$name', checklist__email = '$email'  where  call_checklist_id= ".$user_id." LIMIT 1";
     $query= mysql_query($update, $link);
     mysql_close($link); 
     if($query){
       echo api_json($query,"Profile update successfully");
       die();  
     }else{
         echo api_json([],"Update fail please try again");  
     }
    
    
}

 
 $sql=mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id = ".$user_id,$link);
 $row = mysql_fetch_array($sql);
 
  //echo api_json($row);
 if($row){
     $result = [
         'user_id' => $row['call_checklist_id'],
         'name' =>  $row['checklist_name'],
         'email' =>  $row['checklist__email'],
         'password' => $row['checklist_password'],
         'contact' => $row['checklist_contact_no'],
         'address' => $row['lead_address'],
         'national_id' => $row['lead_id_no'],
         'country' => $row['lead_country'],
         ];
     $msg = "Fetch Profile Details Successfully";
      echo api_json($result,$msg);
      die();
   
 }else{
      $msg = "User not found";
       echo api_json($result,$msg);
     die();
    
 }
}else{
     $msg = "Invalid request method.";
      echo api_json($result,$msg);
     die();
}

