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



// make sure data is not empty
if(($userid == "") && ($authenticationcode == "")) { 
    
    $date="";
   
    
    if(!empty($data->date)){
        $date_filter=$data->date;
    }
    
    $stmt = $admin->get_all_complaint_list($date_filter);
    $num = $stmt->rowCount();
    if(gw_num($num)>0) {

         $complainarray=array();

     while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){

                extract($row);
 

                $complain_item=array(
                         "complain_id"          => $complain_id,
                        "complain_date"        => $c_date,
                        "name"              => $c_title,
                        "complain_status"        => $status,
                        "complexname"        => $builldingname,
                        "floorname"        => $floorname,
                        "unitname"        => $unitname,
                        
                      );
             
                    gw_array_push($complainarray, $complain_item);
            
                 }
                  http_response_code(201);
                    echo json_encode(array("status" => 1, "data" => $complainarray));
             }else{
                 
                 echo json_encode(array("status" => 0,"message" => 'No Data Found'));
                 
             }
                
        
         
        
        
}else{
    $error = array(
        "userid" => $userid,
        "authenticationcode"   => $authenticationcode,
         
    );
 
    // set response code - 400 bad request
    http_response_code(200);
 
    // tell the user
    $username = $authenticationcode="";
    echo json_encode(array("status" => 2, "error" => $error));
}
?>