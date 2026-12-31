<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $result = [];

    $sql = "SELECT * FROM announcements WHERE status = 'active'";
    $query = mysql_query($sql, $link);

    if (!$query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo json_encode(["message" => $msg]);
        die();
    }
    
    while ($row = mysql_fetch_assoc($query)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        echo json_encode($result);
        die();
    } else {
        echo json_encode(["message" => "No announcements found"]);
        die();
    }
} else {
    echo json_encode(["message" => "Invalid request method."]);
    die();
}
?>
