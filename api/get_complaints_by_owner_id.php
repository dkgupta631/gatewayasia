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
    $lead_id = empty($data->lead_id) ? '':$data->lead_id;

    if (empty($lead_id)) {
        $msg = "Call Checklist ID is required";
        echo api_json([], $msg);
        exit();
    }

    $query = "
        SELECT 
            complaints.*,
            tbl_call_checklist.checklist_name AS owner_name
        FROM 
            complaints
        INNER JOIN 
            tbl_contract ON complaints.contract_id = tbl_contract.contract_id
        INNER JOIN 
            tbl_checklist_history ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id
        INNER JOIN 
            tbl_call_checklist ON tbl_checklist_history.checklist_forin_id = tbl_call_checklist.call_checklist_id
        WHERE 
            tbl_call_checklist.lead_id = '" . mysql_real_escape_string($lead_id) . "'
    ";
    
    $result_complaints = mysql_query($query, $link);

    $result = [];
    while ($row = mysql_fetch_assoc($result_complaints)) {
        $result[] = $row;
    }

    $msg = !empty($result) ? "Records fetched successfully" : "No records found";
    echo api_json($result, $msg);

    mysql_close($link);
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    exit();
}
?>
