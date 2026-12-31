<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

if (isset($_POST['contract_id'])) {
    $contract_id = intval($_POST['contract_id']);

    $query = "
        SELECT 
            tbl_add_building_info.name as building_info,
            tbl_add_floor.floor_no as floor_info,
            tbl_add_unit.unit_no as unit_info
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
            tbl_contract.contract_id = '$contract_id'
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
            'building_info' => '',
            'floor_info' => '',
            'unit_info' => ''
        ];
    }

    echo json_encode($response);
}
?>
