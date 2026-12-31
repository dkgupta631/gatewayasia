<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include(__DIR__ . "/config_secret.php"); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/php-jwt/Authentication/JWT.php");

use JWT;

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

    $email = isset($data->email) ? $data->email : null;
    $password = isset($data->password) ? $data->password : null;
    $property_code = isset($data->property_code) ? $data->property_code : null;

    if (empty($email)) {
        $msg = "Please enter email address";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }
    
    if (empty($property_code)) {
        $msg = "Please enter property code";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    if (empty($password)) {
        $msg = "Please enter password";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    $sql = mysql_query("SELECT * FROM tbl_call_checklist WHERE checklist__email = '".$email."' AND checklist_password = '".$password."'", $link);
    
    if ($row = mysql_fetch_array($sql)) {


        if (!empty($property_code)) {
            $deal_check = mysql_query("SELECT * FROM tbl_call_checklist WHERE lead_id = '".$row['call_checklist_id']."' AND reservation_id IS NOT NULL", $link);
            
            if ($deal_row = mysql_fetch_array($deal_check)) {

                $property_check = mysql_query("SELECT * FROM dev_properties WHERE property_code = '".$property_code."'", $link);

                if (mysql_num_rows($property_check) == 0) {

                    $msg = "Invalid property code.";
                    http_response_code(400);
                    echo api_json([], $msg);
                    die();
                }
            } else {

                $msg = "No valid deals found for this lead_id.";
                http_response_code(400);
                echo api_json([], $msg);
                die();
            }
        }


        $msg = "Login Successfull";
        $data = [
            'lead_id' => $row['call_checklist_id'],
            'developer_id' => $row['user_id'],
            'checklist_name' => $row['checklist_name'],
            'checklist__email' =>  $row['checklist__email'],
            'property_code' => $property_code,
            'property_id' => $row['building_id'],
            'role_id' => 2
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
        http_response_code(200);
        echo api_json($data, $msg);
        die(); 
    } else {

        $msg = "Login information can't match our database";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }
} else {

    $msg = "Invalid request method.";
    http_response_code(400);
    echo api_json([], $msg);
    die();
}
?>
