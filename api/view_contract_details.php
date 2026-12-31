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
    $deal_id = $data->deal_id;
    

    $result = [];

    if (empty($deal_id)) {
        $msg = "Deal ID is required";
        echo api_json($result, $msg);
        die();
    }

    $sql = mysql_query("
    SELECT 
        tbl_call_checklist.call_checklist_id, 
        tbl_call_checklist.checklist_salutation, 
        tbl_call_checklist.checklist_name, 
        tbl_call_checklist.guest_name, 
        tbl_call_checklist.agency,
        tbl_call_checklist.deal_type, 
        tbl_call_checklist.address, 
        tbl_call_checklist.checklist_position, 
        tbl_call_checklist.checklist_contact_no, 
        tbl_call_checklist.checklist_alter_mobile, 
        tbl_call_checklist.checklist__email, 
        tbl_call_checklist.added_date, 
        tbl_call_checklist.lead_dob, 
        tbl_call_checklist.lead_id_no, 
        tbl_call_checklist.lead_address, 
        tbl_call_checklist.lead_city, 
        tbl_call_checklist.lead_state, 
        tbl_call_checklist.lead_country as country, 
        tbl_call_checklist.lead_pincode, 
        tbl_call_checklist.lead_bank, 
        tbl_call_checklist.lead_account_no,
        tbl_checklist_history.history_to_date as end_date,
        tbl_add_building_info.name as complex,
        tbl_add_floor.floor_no as sub_division,
        tbl_add_unit.unit_no as unit_number,
        tbl_contract.contreact_ref_no,
        tbl_call_checklist.guest_name as guest_name
    FROM 
        tbl_call_checklist
    LEFT JOIN 
        tbl_checklist_history 
    ON 
        tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id
    LEFT JOIN 
        tbl_add_building_info 
    ON 
        tbl_checklist_history.histor_building = tbl_add_building_info.bldid
    LEFT JOIN 
        tbl_building_floor 
    ON 
        tbl_checklist_history.history_floor = tbl_building_floor.building_floor_id
    LEFT JOIN 
        tbl_add_floor 
    ON 
        tbl_building_floor.floor_id = tbl_add_floor.fid
    LEFT JOIN 
        tbl_add_unit 
    ON 
        tbl_checklist_history.history_unit = tbl_add_unit.uid
    LEFT JOIN 
        tbl_contract 
    ON 
        tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id
    WHERE 
        tbl_checklist_history.checklist_forin_id = '$deal_id'
    AND 
        tbl_contract.contreact_ref_no IS NOT NULL
", $link);



 
    if (!$sql) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    while ($row = mysql_fetch_assoc($sql)) {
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
