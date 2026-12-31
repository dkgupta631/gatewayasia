<?php require_once __DIR__ . '/../../php_compat.php';
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
// get database connection
include_once '../config/database.php';
 
// instantiate product object
include_once '../objects/admin.php';

// instantiate database and Customers object 
$database = new Database();
$db = $database->getConnection();
 
// initialize object
$admin = new Admin($db);
 
// get posted data
$data = json_decode(file_get_contents("php://input"));

$userid = "";
$authenticationcode = "";

if(empty($data->userid)) {
    $userid = "User id Field is Required";
} 

/*else if($customers->email_check($data->email_mob)) {
    $em = 1;
    $em_data = $customers->email_check($data->email_mob);
}*/


if(empty($data->authenticationcode)) {
    $authenticationcode = "Authenticationcode is Required";
}else if(!$admin->authenticationcheck($data->userid,$data->authenticationcode)){
    $authenticationcode = 'Authentication Failed.';
} 

$moduletype = "";
if(empty($data->module_type)) {
    $moduletype = "Module type is Required";
}else if($data->module_type=='mainlead' || $data->module_type=='lead_history' || $data->module_type=='stage'){
    $moduletype = "";
}else{
    $moduletype = "Invalid module type";
}
$moduleid="";
if(empty($data->module_id)) {
    $moduleid = "Module id is Required";
}



// make sure data is not empty
if(($userid == "") && ($authenticationcode == "") && ($moduletype=='') && ($moduleid=="")) { 
    
    
    
    $stmt = $admin->get_callplan_with_type_id($data->module_type,$data->module_id);
    $num = $stmt->rowCount();
    if(gw_num($num)>0) {

         $callplan_array=array();

     while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){

                extract($row);
 

                $callplan_item=array(
                         "call_plan_id"          => $call_plan_id,
                        "call_plan_type"        => $type_name,
                        "date"              => $call_plan_date,
                        "time"        => $call_plan_time,
                        "status"        => $call_plan_status,
                        
            
                    );
             
                    gw_array_push($callplan_array, $callplan_item);
            
                 }
                  http_response_code(201);
                    echo json_encode(array("status" => 1, "data" => $callplan_array));
             }else{
                 
                 echo json_encode(array("status" => 0,"message" => 'No Data Found'));
                 
             }
                
        
         
        
        
}else{
    $error = array(
        "userid" => $userid,
        "authenticationcode"   => $authenticationcode,
        "module_type" => $moduletype,
        "module_id" => $moduleid
         
    );
 
    // set response code - 400 bad request
    http_response_code(200);
 
    // tell the user
    $username = $password="";
    echo json_encode(array("status" => 2, "error" => $error));
}
?>