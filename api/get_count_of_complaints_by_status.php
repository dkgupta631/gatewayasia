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
    $staff_id = isset($data->staff_id) ? $data->staff_id : null;

    $result = [];

    if (empty($staff_id)) {
        $msg = "Staff ID is required";
        echo api_json($result, $msg);
        die();
    }

    $open_count_query = mysql_query(
        "SELECT COUNT(*) as open_count FROM complaints 
         WHERE assigned_to_user = '$staff_id' AND resolved_status = 'Open'",
        $link
    );

    if (!$open_count_query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $open_count_row = mysql_fetch_assoc($open_count_query);
    $open_count = $open_count_row['open_count'] ? $open_count_row['open_count']:0;

    $closed_count_query = mysql_query(
        "SELECT COUNT(*) as closed_count FROM complaints 
         WHERE assigned_to_user = '$staff_id' AND resolved_status = 'Close'",
        $link
    );

    if (!$closed_count_query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $closed_count_row = mysql_fetch_assoc($closed_count_query);
    $closed_count = $closed_count_row['closed_count'] ? $closed_count_row['closed_count'] :0;

    $result = [
        'staff_id' => $staff_id,
        'open_count' => $open_count,
        'closed_count' => $closed_count
    ];

    $msg = "Complaint counts fetched successfully";
    echo api_json($result, $msg);
    die();
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
?>
