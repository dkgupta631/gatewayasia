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
$leadid="";
if(empty($data->leadid)) {
    $leadid = "Lead id Field is Required";
} 


// make sure data is not empty
if(($userid == "") && ($authenticationcode == "") && ($leadid=="")) { 
    
    
    
    $stmt = $admin->getleaddetails($data->leadid);
    $num = $stmt->rowCount();
    
    if(gw_num($num)>0) {

         //$lead_arr=array();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

                extract($row);
 

                $lead_item=array(
                         "lead_id"          => $call_checklist_id,
                        "salutation"        => $checklist_salutation,
                        "name"              => $checklist_name,
                        "agent_name"        => $agentname,
                        "contact_no"        => $checklist_contact_no,
                        "assigned_employee" => $employeename,
                        "status"            => $checklist_status
                        
            
                    );
                    
            $stmt1 = $admin->get_all_leadhistory($data->leadid);
            $num1 = $stmt1->rowCount();
            if(gw_num($num1)>0) {
        
                 $leadhis_arr=array();
                 
                  while ($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)){

                extract($row1);
 

                $lead_his_item=array(
                         "lead_history_id"          => $checlist_his_id,
                        "leadreference_no"        => $checklist_lead_id,
                        "name"              => $checklisthistory_name,
                        "history_type"        => $history_type,
                        "Status"        => $history_status,
                        
            
                    );
             
                    gw_array_push($leadhis_arr, $lead_his_item);
            
                 }
                 
            }
             
                    
            
                
                  http_response_code(201);
                    echo json_encode(array("status" => 1, "leaddetails"=>$lead_item,"lead_history_details"=>$leadhis_arr));
             }else{
                 
                 echo json_encode(array("status" => 0,"message" => 'No Data Found'));
                 
             }
                
        
         
        
        
}else{
    $error = array(
        "userid" => $userid,
        "authenticationcode"   => $authenticationcode,
        "leadid" => $leadid
         
    );
 
    // set response code - 400 bad request
    http_response_code(200);
 
    // tell the user
    $username = $password="";
    echo json_encode(array("status" => 2, "error" => $error));
}
?>