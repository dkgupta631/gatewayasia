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
    $contract_id = empty($data->contract_id) ? '' : intval($data->contract_id);

    if (empty($contract_id)) {
        echo json_encode(["message" => "Contract ID is required."]);
        exit();
    }

    $query = "
        SELECT 
            tbl_add_building_info.name AS building_info,
            tbl_add_floor.floor_no AS floor_info,
            tbl_add_unit.unit_no AS unit_info
        FROM 
            tbl_contract
        LEFT JOIN 
            tbl_checklist_history 
        ON 
            tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id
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
        WHERE 
            tbl_contract.contract_id = '" . mysql_real_escape_string($contract_id) . "'
    ";
    
    $result = mysql_query($query, $link);

    if ($row = mysql_fetch_assoc($result)) {
        $response = [
            'building_info' => $row['building_info'],
            'floor_info' => $row['floor_info'],
            'unit_info' => $row['unit_info']
        ];
    } else {
        $response = [
            'message' => 'No data found for the provided Contract ID.'
        ];
    }

    echo json_encode($response);
    mysql_close($link);
} else {
    echo json_encode(["message" => "Invalid request method."]);
    exit();
}
?>
