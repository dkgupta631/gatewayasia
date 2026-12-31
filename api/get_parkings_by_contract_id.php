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
    $contract_id = $data->contract_id;

    $result = [];

    if (empty($contract_id)) {
        $msg = "Contract ID is required";
        echo api_json($result, $msg);
        die();
    }

    $sql = "SELECT contractid,from_slot,to_slot
            FROM parking_allocations 
            WHERE contractid = '$contract_id'";

    $query = mysql_query($sql, $link);

    if (!$query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    while ($row = mysql_fetch_assoc($query)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        $msg = "Records fetched successfully";
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "No records found";
        echo api_json($result, $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json($result, $msg);
    die();
}
?>
