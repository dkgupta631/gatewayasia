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
    if (!isset($data->lead_id)) {
        echo json_encode(["message" => "lead_id is required"]);
        exit();
    }
    $lead_id = $data->lead_id;

    $sql_checklist = "SELECT user_id FROM tbl_call_checklist WHERE call_checklist_id = '$lead_id'";
    $query_checklist = mysql_query($sql_checklist, $link);

    if (!$query_checklist) {
        $msg = "Database query failed: " . mysql_error($link);
        echo json_encode(["message" => $msg]);
        die();
    }

    $checklist_row = mysql_fetch_assoc($query_checklist);

    if (!$checklist_row) {
        echo json_encode(["message" => "No user found for the provided lead_id"]);
        exit();
    }

    $user_id = $checklist_row['user_id'];

    $result = [];
    $sql_announcements = "SELECT * FROM announcements WHERE status != 'inactive' AND owner = '$user_id'";
    $query_announcements = mysql_query($sql_announcements, $link);

    if (!$query_announcements) {
        $msg = "Database query failed: " . mysql_error($link);
        echo json_encode(["message" => $msg]);
        die();
    }

    while ($row = mysql_fetch_assoc($query_announcements)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        echo json_encode($result);
    } else {
        echo json_encode(["message" => "No announcements found for the provided user"]);
    }

} else {
    echo json_encode(["message" => "Invalid request method."]);
    die();
}
?>
