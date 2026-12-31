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

$username = "";
$password = "";

if(empty($data->username)) {
    $username = "Username Field is Required";
} 
else if (!$admin->usernamecheck($data->username)) {
    
    $username ="Username does not Exists";
}  
/*else if($customers->email_check($data->email_mob)) {
    $em = 1;
    $em_data = $customers->email_check($data->email_mob);
}*/


if(empty($data->password)) {
    $password = "Passwords Field is Required";
} 



// make sure data is not empty
if(($password == "") && ($username == "")) { 
    $log_id = 0;
    
    if($admin->usernamecheck($data->username)) {
        
         
        if($admin->signinadmin( $data->username,$data->password )) {
            
            $pw_data = $admin->signinadmin( $data->username,$data->password );
            $log_id  = $pw_data['user_id'];
            $authenticationcode=$admin->updateauthenticationcode($log_id);
            $name=$pw_data['name'];
            $email = $pw_data['email'];
            $logpassword=$pw_data['password'];
            $registerd=$pw_data['added_date'];
            
             
         
       /*     $customers_arr = array(
        "id"         => $pw_data['id'],
        "first_name" => $pw_data['first_name'],
        "last_name"  => $pw_data['last_name'],
        "mobile"     => $pw_data['mobile']
    );*/
    
    
        } else {
            $customers_arr = ""; 
        }
    }
    if(gw_num($log_id) != 0) {
        http_response_code(201);
        
        
        echo json_encode(array("status" => 1, "id" => $log_id,"name" => $name,"email"=>$email,"registeredon" => $registerd,"authenticationcode" =>$authenticationcode));
    } else {
       // http_response_code(503);
        echo json_encode(array("status" => 0));
    }
} else {
    $error = array(
        "username" => $username,
        "password"   => $password,
         
    );
 
    // set response code - 400 bad request
    http_response_code(200);
 
    // tell the user
    $username = $password="";
    echo json_encode(array("status" => 2, "error" => $error));
}
?>