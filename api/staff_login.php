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

    $mobile = isset($data->mobile) ? $data->mobile : null;
    $password = isset($data->password) ? $data->password : null;
    $developer_property_code = isset($data->property_code) ? $data->property_code : null;

    if (empty($mobile)) {
        $msg = "Please enter mobile number";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    if (empty($developer_property_code)) {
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

    $sql = mysql_query(
    "SELECT staff.*, roles.role_name 
     FROM staff 
     JOIN roles ON staff.role_id = roles.role_id 
     WHERE staff.s_contact = '".$mobile."' 
       AND staff.s_password = '".$password."' 
       AND staff.developer_property_code = '".$developer_property_code."'",
    $link
);


    if ($row = mysql_fetch_array($sql)) {

        $msg = "Login Successful";
        $data = [
        'staff_id' => $row['staff_id'],
        'staff_name' => $row['s_name'],
        'mobile' => $row['s_contact'],
        'developer_property_code' => $row['developer_property_code'],
        'role_id' => $row['role_id'],
        'role_name' => $row['role_name']
    ];

        $token = [
            "iss" => $issuer,
            "aud" => $issuer,
            "iat" => time(),
            "nbf" => time(),
            "data" => [
                "staff_id" => $row['staff_id'],
                "mobile" => $row['s_contact']
            ]
        ];

        $jwt = JWT::encode($token, $secret_key);
        $data['token'] = $jwt;
        http_response_code(200);
        echo api_json($data, $msg);
        die();
    } else {

        $msg = "Invalid login credentials";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }
} else {

    $msg = "Invalid request method.";
    http_response_code(500);
    echo api_json([], $msg);
    die();
}
?>
