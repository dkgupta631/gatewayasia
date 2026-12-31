<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    $id = $data->deal_id;

    if (empty($id)) {
        $msg = "Deal ID is required";
        echo api_json([], $msg);
        die();
    }

    $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, 
                           tbl_add_floor.floor_no as flr_no, 
                           tbl_add_unit.unit_no 
                           FROM receipt as a 
                           LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.receipt_unit 
                           LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id 
                           LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
                           LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id 
                           WHERE a.deal_id = '$id'");

    $data = array(); 
    while ($row = mysql_fetch_assoc($result)) {
        $data[] = $row;
    }

    if (empty($data)) {
        echo api_json([], 'No data found');
        die();
    } else {
        echo api_json($data);
    }
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
