<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include(__DIR__ . "/config_secret.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

function make_safe($variable) {
   return strip_tags(mysql_real_escape_string(gw_trim($variable)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    $staff_id = isset($data->staff_id) ? $data->staff_id : null;
    $from_date = isset($data->from_date) ? $data->from_date : null;
    $to_date = isset($data->to_date) ? $data->to_date : null;

    if (empty($staff_id)) {
        $msg = "Please provide a valid staff ID.";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    if ($from_date && $to_date && gw_strtotime($to_date) < gw_strtotime($from_date)) {
        $msg = "To date cannot be earlier than from date.";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    $date_filter = "";

    if ($from_date && !$to_date) {
        $to_date = $from_date;
        $date_filter = "AND date_posted BETWEEN '$from_date' AND '$to_date'";
    } elseif (!$from_date && $to_date) {
        $from_date = $to_date;
        $date_filter = "AND date_posted BETWEEN '$from_date' AND '$to_date'";
    } elseif ($from_date && $to_date) {
        $date_filter = "AND date_posted BETWEEN '$from_date' AND '$to_date'";
    }

    $sql = mysql_query(
        "SELECT complaint_id,date_posted, building_info, floor_info, unit_info, is_closed 
         FROM complaints 
         WHERE assigned_to_user = '".make_safe($staff_id)."' $date_filter",
        $link
    );

    $complaints = [];
    while ($row = mysql_fetch_assoc($sql)) {
        $complaints[] = [
            'complaint_id' => $row['complaint_id'],
            'date_posted' => $row['date_posted'],
            'building_info' => $row['building_info'],
            'floor_info' => $row['floor_info'],
            'unit_info' => $row['unit_info'],
            'is_closed' => $row['is_closed']
        ];
    }

    if (empty($complaints)) {
        $msg = "No complaints found for the specified criteria.";
        http_response_code(404);
        echo api_json([], $msg);
    } else {
        $msg = "Complaints fetched successfully.";
        http_response_code(200);
        echo api_json($complaints, $msg);
    }
} else {
    $msg = "Invalid request method.";
    http_response_code(400);
    echo api_json([], $msg);
}
?>
