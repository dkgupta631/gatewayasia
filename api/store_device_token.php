<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $decoded = verify_jwt_token();
    if (!$decoded) {
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    if (!isset($data->user_id) || !isset($data->role_id) || !isset($data->device_token)) {
        echo json_encode(["message" => "user_id, role_id, and device_token are required"]);
        exit();
    }

    $user_id = intval($data->user_id);
    $role_id = intval($data->role_id);
    $device_token = mysql_real_escape_string($data->device_token);

    $sql_insert = "INSERT INTO user_device_tokens (user_id, role_id, device_token, created_at, updated_at) 
                   VALUES ('$user_id', '$role_id', '$device_token', NOW(), NOW())";
                   
    if (mysql_query($sql_insert, $link)) {
        http_response_code(200);
        echo json_encode(["message" => "Device token stored successfully."]);
    } else {
        http_response_code(403);
        echo json_encode(["message" => "Failed to store device token: " . mysql_error($link)]);
    }
} else {
    http_response_code(500);
    echo json_encode(["message" => "Invalid request method."]);
    die();
}
