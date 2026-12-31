<?php require_once __DIR__ . '/../../../php_compat.php';
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
// get database connection
include_once '../../config/database.php';
 
// instantiate product object
include_once '../../objects/admin.php';

// instantiate database and Customers object 
$database = new Database();
$db = $database->getConnection();
 
// initialize object
$admin = new Admin($db);
 
// get posted data
$data = json_decode(file_get_contents("php://input"));

$userid = "";
$authenticationcode = "";
$complaintid="";

if(empty($data->userid)) {
    $userid = "User id Field is Required";
} 

if(empty($data->complain_id)) {
    $complaintid = "Complain id Field is Required";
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



// make sure data is not empty
if(($userid == "") && ($authenticationcode == "") && ($complaintid=="")) { 
    
  
    $stmt = $admin->get_single_complaint_details($data->complain_id);
    $num = $stmt->rowCount();
    if(gw_num($num)>0) {

         

     while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){

                extract($row);
 
                
                    
                $complain_item=array(
                        "complain_id"          => $complain_id,
                        "complexname"        => $builldingname,
                        "floorname"        => $floorname,
                        "unitname"        => $unitname,
                        "is_resolved"    => $c_re,
                        "complain_date"        => $c_date,
                        "name"              => $c_title,
                        "complain_description" => $c_description,
                        "complaint_detail" => $complain_details,
                        "action_taken"    => $c_at,
                        "solution_remark" => $solution_remark,
                        "closed_date"     => $date_closed,
                        "complain_status"        => $status,
                        
                        
                      );
             
                   
            
                 }
                  http_response_code(201);
                    echo json_encode(array("status" => 1, "data" => $complain_item));
             }else{
                 
                 echo json_encode(array("status" => 0,"message" => 'No Data Found'));
                 
             }
                
        
         
        
        
}else{
    $error = array(
        "userid" => $userid,
        "complain_id" => $complaintid,
        "authenticationcode"   => $authenticationcode,
         
    );
 
    // set response code - 400 bad request
    http_response_code(200);
 
    // tell the user
    $username = $authenticationcode="";
    echo json_encode(array("status" => 2, "error" => $error));
}
?>