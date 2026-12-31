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
    $property_code = isset($data->property_code) ? $data->property_code : null;

    $result = [];

    if (empty($property_code)) {
    $msg = "Property code is required";
    echo api_json([], $msg, 400);
    die();
}

if (!preg_match('/^PMS_DEV(\d+)_(\d+)$/', $property_code, $matches)) {
    $msg = "Invalid property code format.";
    echo api_json([], $msg, 400);
    die();
}

$developer_id = $matches[1]; 
$building_id = $matches[2]; 

$sql = "SELECT * FROM reservation 
        WHERE reservation.user_id = '$developer_id' 
        AND reservation.complex = '$building_id'";

$query = mysql_query($sql, $link);

if (!$query) {
    $msg = "Database query failed: " . mysql_error($link);
    echo api_json([], $msg, 400);
    die();
}

$reservation_ids = [];
while ($row = mysql_fetch_assoc($query)) {
    $reservation_ids[] = $row['reserve_id'];
}

if (empty($reservation_ids)) {
    $msg = "No reservations found for the provided property code.";
    echo api_json([], $msg, 200);
    die();
}

$reservation_ids_string = gw_implode(",", $reservation_ids);



    $sql = mysql_query("
    SELECT 
        tbl_call_checklist.call_checklist_id as deal_id, 
        CONCAT('DL', YEAR(tbl_call_checklist.added_date), '/', tbl_call_checklist.call_checklist_id) AS formatted_deal_id,
        tbl_call_checklist.lead_id,
        CONCAT('LD', YEAR(tbl_call_checklist.added_date), '/', tbl_call_checklist.lead_id) AS formatted_lead_id,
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
        tbl_add_building_info.bldid as complex_id,
        tbl_add_floor.floor_no as sub_division,
        tbl_add_floor.fid as sub_division_id,
        tbl_add_unit.unit_no as unit_number,
        tbl_add_unit.uid as unit_number_id,
        contract_dependencies.depen_name,
        contract_dependencies.depen_relation,
        contract_dependencies.depen_gender,
        contract_dependencies.depen_ph_no,
        contract_dependencies.depen_dob,
        contract_dependencies.depen_passport_no,
        contract_dependencies.depen_parking,
        contract_dependencies.depen_from_date,
        contract_dependencies.depen_to_date,
        contract_dependencies.status as depen_status,
        country.nicename as nationality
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
        contract_dependencies
    ON 
        tbl_checklist_history.checlist_his_id = contract_dependencies.contract_booking_id
    LEFT JOIN 
        country
    ON 
        contract_dependencies.depen_nationality = country.id
    WHERE 
        tbl_call_checklist.reservation_id IN ($reservation_ids_string)
    ORDER BY
        tbl_call_checklist.call_checklist_id
    ", $link);

    if (!$sql) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json([], $msg, 400);
        die();
    }

    $deals = [];
    while ($row = mysql_fetch_assoc($sql)) {
        $deal_id = $row['deal_id'];

        if (!isset($deals[$deal_id])) {
            $deals[$deal_id] = [
                'deal_id' => $row['deal_id'],
                'formatted_deal_id' => $row['formatted_deal_id'],
                'lead_id' => $row['lead_id'],
                'formatted_lead_id' => $row['formatted_lead_id'],
                'checklist_salutation' => $row['checklist_salutation'],
                'checklist_name' => $row['checklist_name'],
                'guest_name' => $row['guest_name'],
                'agency' => $row['agency'],
                'deal_type' => $row['deal_type'],
                'address' => $row['address'],
                'checklist_position' => $row['checklist_position'],
                'checklist_contact_no' => $row['checklist_contact_no'],
                'checklist_alter_mobile' => $row['checklist_alter_mobile'],
                'checklist__email' => $row['checklist__email'],
                'added_date' => $row['added_date'],
                'lead_dob' => $row['lead_dob'],
                'lead_id_no' => $row['lead_id_no'],
                'lead_address' => $row['lead_address'],
                'lead_city' => $row['lead_city'],
                'lead_state' => $row['lead_state'],
                'country' => $row['country'],
                'lead_pincode' => $row['lead_pincode'],
                'lead_bank' => $row['lead_bank'],
                'lead_account_no' => $row['lead_account_no'],
                'end_date' => $row['end_date'],
                'complex' => $row['complex'],
                'complex_id' => $row['complex_id'],
                'sub_division' => $row['sub_division'],
                'sub_division_id' => $row['sub_division_id'],
                'unit_number' => $row['unit_number'],
                'unit_number_id' => $row['unit_number_id'],
                'dependents' => [] 
            ];
        }

        if ($row['depen_name']) {
            $deals[$deal_id]['dependents'][] = [
                'depen_name' => $row['depen_name'],
                'depen_relation' => $row['depen_relation'],
                'depen_gender' => $row['depen_gender'],
                'depen_ph_no' => $row['depen_ph_no'],
                'depen_dob' => $row['depen_dob'],
                'depen_passport_no' => $row['depen_passport_no'],
                'depen_type' => $row['occ_type'],
                'depen_parking' => $row['depen_parking'],
                'depen_from_date' => $row['depen_from_date'],
                'depen_to_date' => $row['depen_to_date'],
                'depen_status' => $row['depen_status'],
                'nationality' => $row['nationality'],
                'qr_code' => [
                    'parking_code' => $row['depen_parking'],
                    'name' => $row['depen_name'],
                    'from_date' => $row['depen_from_date'],
                    'to_date' => $row['depen_to_date'],
                    'complex' => $row['complex'],
                ],
            ];
        }
    }

    $result = gw_array_values($deals);

    if (!empty($result)) {
        $msg = "Records fetched successfully";
        echo api_json($result, $msg, 200);
        die();
    } else {
        $msg = "No records found";
        echo api_json($result, $msg, 200);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg, 400);
    die();
}
?>
