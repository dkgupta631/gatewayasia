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
$stageid="";
if(empty($data->stage_id)) {
    $leadhisid = "stage id Field is Required";
} 


// make sure data is not empty
if(($userid == "") && ($authenticationcode == "") && ($stageid=="")) { 
    
    
    
    $stmt = $admin->get_single_stage_details($data->stage_id);
    $num = $stmt->rowCount();
   
    if(gw_num($num)>0) {

         //$lead_arr=array();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($row);
                extract($row);
 

                $stagedetails=array(
                        "stage_id"          => $detail_table_id,
                         "main_stage_code"        => $his_cat_code,
                        "main_stage_name"        => $his_cat_name,
                        "sub_stage"              => $l_cat_name,
                        "value"        => $value_1,
                        "remark"        => $remark,
                        "status"        => $status,
                        
            
                    );
                    
            $stmt1 = $admin->get_callplan_with_type_id('stage',$detail_table_id);
            $num1 = $stmt1->rowCount();
            if(gw_num($num1)>0) {
                
                 $callplan_array=array();
                 
                  while ($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)){
                      extract($row1);
                      
                      
                       
                    
                   
                
 

                $callplan_item=array(
                         "call_plan_id"          => $call_plan_id,
                        "call_plan_type"        => $type_name,
                        "date"              => $call_plan_date,
                        "time"        => $call_plan_time,
                        "status"        => $call_plan_status,
                        
            
                    );
             
                    gw_array_push($callplan_array, $callplan_item);
                    
                    
                    
                    
            
                 }
                 
            }
             
                    
            
                
                  http_response_code(201);
                    echo json_encode(array("status" => 1, "stagedetails"=>$stagedetails,"callplan_details"=>$callplan_array));
             }else{
                 
                 echo json_encode(array("status" => 0,"message" => 'No Data Found'));
                 
             }
                
        
         
        
        
}else{
    $error = array(
        "userid" => $userid,
        "authenticationcode"   => $authenticationcode,
        "stageid" => $stageid
         
    );
 
    // set response code - 400 bad request
    http_response_code(200);
 
    // tell the user
    $username = $password="";
    echo json_encode(array("status" => 2, "error" => $error));
}
?>