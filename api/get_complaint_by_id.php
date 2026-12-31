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
    $complaint_id = isset($data['complaint_id']) ? intval($data['complaint_id']) : null;

    if (is_null($complaint_id)) {
        http_response_code(400);
        echo json_encode(["message" => "Complaint ID is required."]);
        exit();
    }

    $query = "SELECT * FROM complaints WHERE complaint_id = '$complaint_id'";
    $result = mysql_query($query, $link);

    if (!$result) {
        http_response_code(500);
        echo json_encode(["message" => "Database query failed: " . mysql_error($link)]);
        exit();
    }

    if (mysql_num_rows($result) > 0) {
        $complaintData = mysql_fetch_assoc($result);
        http_response_code(200);
        echo json_encode(["complaint" => $complaintData]);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Complaint not found."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid request method."]);
}
?>
