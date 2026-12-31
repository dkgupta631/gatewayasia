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
$id = $data->lead_id;

$inv_stas = [1,2,3];
$hs_del_qry = '';
$inv_id_qry='';

//$id = $_POST['lead_id'];
//echo $post;
// die();


if(empty($id)){
    $msg = "Lead_id is required ";
    echo api_json([],$msg);
    die();
}

 
// echo $id;
 $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no,tbl_contract.available_credit_limit FROM invoice as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = a.deal_id WHERE a.lead_id=".$id." AND a.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_del_qry.$inv_id_qry);

$data = array();

while($row = mysql_fetch_array($result)){
    $data[] = $row;
    $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
    $res_row = mysql_fetch_array($res_qry);
    $data[gw_count($data)-1]['tbl_checklist_history'] = $res_row;

    $rec_avl = 0;
    $recp_amt = 0;
}

if(empty($data)){
    echo api_json("",'No data found');
    die();
}else{
    echo api_json($data);  
}

}else{
     $msg = "Invalid request method.";
      echo api_json([],$msg);
     die();
}
        
  
        
        
        
        
        
        