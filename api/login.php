<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include(__DIR__ . "/config_secret.php"); 
include(__DIR__ . "/php-jwt/Authentication/JWT.php"); 

use \JWT;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$issuer = "https://gatewayasia.epenhasia.com"; 

function make_safe($variable) {
   $variable = strip_tags(mysql_real_escape_string(gw_trim($variable)));
   return $variable; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $data = json_decode(file_get_contents("php://input"));
    $email = $data->email;
    $password = $data->password;
    $property_code = isset($data->property_code) ? $data->property_code : null; 
    
    if(empty($email)){
        $msg = "Please enter email address ";
        echo api_json([], $msg);
        die();
    }
    
    if(empty($password)){
        $msg = "Please enter password ";
        echo api_json([], $msg);
        die();
    }
    
    $type = isset($_GET['type']) ? $_GET['type'] : 'default';

    if ($type == 'owner') {
        if ($property_code && preg_match('/^PMS_DEV(\d+)_(\d+)$/', $property_code, $matches)) {
            $developer_id = $matches[1]; 
            $building_id = $matches[2];
            
            $sql_query = "SELECT tbl_add_owner.* 
                          FROM tbl_add_owner 
                          JOIN tbl_add_building_info ON tbl_add_owner.ownid = tbl_add_building_info.ownername 
                          WHERE tbl_add_building_info.bldid = '" . $building_id . "' 
                          AND tbl_add_owner.o_email = '" . $email . "' 
                          AND tbl_add_owner.o_password = '" . $password . "'";
                          
            $sql = mysql_query($sql_query, $link);

            if($row = mysql_fetch_array($sql)) {
                $msg = "Login Successfully";
                
                $data = [
                    'user_id' => $row['ownid'],
                    'owner_name' => $row['o_name'],
                    'email' => $row['o_email'],
                    'property_code' => $property_code,
                ];

                $token = [
                    "iss" => $issuer,
                    "aud" => $issuer,
                    "iat" => time(),
                    "nbf" => time(),
                    "data" => [
                        "user_id" => $row['ownid'],
                        "email" => $row['o_email']
                    ]
                ];

                $jwt = JWT::encode($token, $secret_key);

                $data['token'] = $jwt;
                http_response_code(200);
                echo api_json($data, $msg);
                die(); 
            } else {
                $msg = "Login information doesn't match our database or you don't have permission for this property.";
                http_response_code(400);
                echo api_json([], $msg);
                die(); 
            }
        } else {
            $msg = "Invalid property code format.";
            http_response_code(400);
            echo api_json([], $msg);
            die();
        }
    } else {

        $id = $data->deal_id;
        $sql = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id = '".$id."' 
                            AND checklist__email = '".$email."' 
                            AND checklist_password = '".$password."'", $link);

        if($row = mysql_fetch_array($sql)) {
            $msg = "Login Successfully";
            
            $data = [
                'user_id' => $row['call_checklist_id'],
                'checklist_name' => $row['checklist_name'],
                'checklist__email' =>  $row['checklist__email'],
            ];

            $token = [
                "iss" => $issuer,
                "aud" => $issuer,
                "iat" => time(),
                "nbf" => time(),
                "data" => [
                    "user_id" => $row['call_checklist_id'],
                    "email" => $row['checklist__email']
                ]
            ];

            $jwt = JWT::encode($token, $secret_key);

            $data['token'] = $jwt;

            echo api_json($data, $msg);
            die(); 
        } else {
            $msg = "Login information doesn't match our database";
            echo api_json([], $msg);
            die(); 
        }
    }
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
?>
