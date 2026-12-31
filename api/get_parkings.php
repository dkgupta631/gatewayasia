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
        echo json_encode(["status" => "fail", "message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"), true);
    
    $park_code = $data['park_code'];

    if (empty($park_code)) {
        $msg = "Park code is required";
        echo json_encode(["status" => "fail", "message" => $msg, "data" => [], "code" => 400]);
        die();
    }

    // Initialize result array
    $result = [];

    $sql = "
        SELECT 
            * 
        FROM 
            parkings
        WHERE 
            park_code = '".mysql_real_escape_string($park_code)."'
    ";

    $query = mysql_query($sql, $link);

    if (!$query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo json_encode(["status" => "fail", "message" => $msg, "data" => $result, "code" => 500]);
        die();
    }

    while ($row = mysql_fetch_assoc($query)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        $msg = "Parking details fetched successfully";
        echo json_encode(["status" => "success", "message" => $msg, "data" => $result, "code" => 200]);
        die();
    } else {
        $msg = "No records found";
        echo json_encode(["status" => "fail", "message" => $msg, "data" => $result, "code" => 404]);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo json_encode(["status" => "fail", "message" => $msg, "data" => [], "code" => 405]);
    die();
}
?>
