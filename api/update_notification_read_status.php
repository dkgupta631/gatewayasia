<?php require_once __DIR__ . '/../php_compat.php';
include "status.php";
include "../config.php";
include "middleware.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        http_response_code(403);
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"), true);
    $notification_id = isset($data['notification_id']) ? intval($data['notification_id']) : null;
    $read_status = isset($data['read_status']) ? (bool) $data['read_status'] : null;


    if (is_null($notification_id) || is_null($read_status)) {
        http_response_code(400);
        echo json_encode(["message" => "Notification ID and Read Status are required."]);
        exit();
    }

    $query = "UPDATE notifications SET read_status = '$read_status' WHERE id = '$notification_id'";

    if (mysql_query($query, $link)) {
        http_response_code(200);
        echo json_encode(["message" => "Notification read status updated successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update notification status: " . mysql_error($link)]);
    }
} else {
    http_response_code(403);
    echo json_encode(["message" => "Invalid request method."]);
}
