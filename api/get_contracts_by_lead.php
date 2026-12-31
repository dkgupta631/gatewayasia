<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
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
    $lead_id = empty($data->lead_id) ? '' : $data->lead_id;

    if (empty($lead_id)) {
        echo json_encode(["message" => "Lead ID is required."]);
        exit();
    }

    $current_date = gw_date('Y-m-d');


    $query = "
        SELECT c.contract_id, c.contreact_ref_no 
        FROM tbl_contract c
        INNER JOIN tbl_checklist_history ch ON c.contract_booking_id = ch.checlist_his_id
        INNER JOIN tbl_call_checklist cc ON ch.checklist_forin_id = cc.call_checklist_id
        WHERE c.contract_check_out >= '$current_date' 
        AND c.contreact_ref_no IS NOT NULL 
        AND cc.lead_id = '" . mysql_real_escape_string($lead_id) . "'
    ";
    $result = mysql_query($query, $link);

    $contracts = [];
    while ($row = mysql_fetch_assoc($result)) {
        $contracts[] = [
            'contract_id' => $row['contract_id'],
            'contract_ref_no' => $row['contreact_ref_no']
        ];
    }

    if (empty($contracts)) {
        echo json_encode(["message" => "No active contracts found for the provided lead ID."]);
    } else {
        echo json_encode(["contracts" => $contracts]);
    }

    mysql_close($link);
} else {
    echo json_encode(["message" => "Invalid request method."]);
    exit();
}
?>
