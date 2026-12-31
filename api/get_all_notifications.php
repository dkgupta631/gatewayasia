<?php require_once __DIR__ . '/../php_compat.php';
include "status.php";
include "../config.php";
include "middleware.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        http_response_code(403);
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    $role_id = isset($_GET['role_id']) ? intval($_GET['role_id']) : null;
    $status = isset($_GET['status']) ? $_GET['status'] : 'all';

    if (!$user_id || !$role_id) {
        http_response_code(400);
        echo json_encode(["message" => "User ID and Role ID are required."]);
        exit();
    }

    $query = "SELECT * FROM notifications WHERE user_id = '$user_id' AND role_id = '$role_id'";

    if ($status === 'unread') {
        $query .= " AND read_status = 0";
    } elseif ($status === 'read') {
        $query .= " AND read_status = 1";
    }

    $result = mysql_query($query, $link);

    if (!$result) {
        http_response_code(500);
        echo json_encode(["message" => "Database query failed: " . mysql_error($link)]);
        exit();
    }

    $notifications = [];
    while ($row = mysql_fetch_assoc($result)) {
        $notifications[] = $row;
    }

    http_response_code(200);
    echo json_encode(["notifications" => $notifications]);
} else {
    http_response_code(403);
    echo json_encode(["message" => "Invalid request method."]);
}
