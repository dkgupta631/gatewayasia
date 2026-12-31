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
        echo json_encode(["message" => "Token verification failed.", "status" => "fail", "code" => 400, "data" => []]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $lead_id = isset($data->lead_id) ? $data->lead_id : null;
    $property_code = isset($data->property_code) ? $data->property_code : null;
    $result = [];

    if (empty($lead_id)) {
        $msg = "Lead ID is required";
        http_response_code(400);
        echo api_json([], $msg, 400);
        die();
    }
    if (!gw_is_numeric($lead_id)) {
        $msg = "Lead ID must be number";
        http_response_code(400);
        echo api_json([], $msg, 400);
        die();
}


    $lead_sql = mysql_query("SELECT building_id FROM tbl_call_checklist WHERE call_checklist_id = '".$lead_id."'", $link);

    if (!$lead_sql || mysql_num_rows($lead_sql) == 0) {
        $msg = "No lead found for the provided call_checklist_id.";
        http_response_code(200);
        echo api_json([], $msg, 200);
        die();
    }

    $lead_row = mysql_fetch_assoc($lead_sql);
    $lead_building_id_fetched = $lead_row['building_id'];

    $deal_sql = mysql_query("SELECT * FROM tbl_call_checklist WHERE lead_id = '".$lead_id."' AND reservation_id IS NOT NULL", $link);
    
    if (!$deal_sql) {
        $msg = "Failed to fetch deals: " . mysql_error($link);
        http_response_code(400);
        echo api_json([], $msg, 400);
        die();
    }

    $deals = [];
    while ($row = mysql_fetch_assoc($deal_sql)) {
        $deals[] = $row;
    }

    if (empty($deals)) {
        $msg = "No valid deals found for this lead_id.";
        http_response_code(200);
        echo api_json([], $msg, 200);
        die();
    }

    if (!empty($property_code)) {
        foreach ($deals as $deal_row) {

            $property_check = mysql_query("SELECT * FROM dev_properties WHERE property_code = '".$property_code."'", $link);
            if (mysql_num_rows($property_check) == 0) {
                $msg = "Invalid property code.";
                http_response_code(400);
                echo api_json([], $msg, 400);
                die();
            }
        }
    }

    $reservation_ids = [];
    foreach ($deals as $deal_row) {
        $reservation_ids[] = $deal_row['reservation_id'];
    }

    $reservation_ids_str = gw_implode("','", $reservation_ids);
    $reservation_sql = "SELECT * FROM reservation WHERE reserve_id IN ('$reservation_ids_str')";
    $reservation_query = mysql_query($reservation_sql, $link);

    if (!$reservation_query) {
        $msg = "Failed to fetch reservations: " . mysql_error($link);
        http_response_code(400);
        echo api_json([], $msg, 400);
        die();
    }

    while ($reservation_row = mysql_fetch_assoc($reservation_query)) {
        $result[] = $reservation_row;
    }

    if (!empty($result)) {
        $msg = "Reservations fetched successfully";
        http_response_code(200);
        echo api_json($result, $msg, 200);
    } else {
        $msg = "No reservations found.";
        echo api_json([], $msg, 200);
    }

} else {
    $msg = "Invalid request method.";
    http_response_code(400);
    echo api_json([], $msg, 400);
}
?>
