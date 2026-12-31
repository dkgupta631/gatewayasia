<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
header('Content-Type: application/json');
$unit_id = isset($_POST['unit_id']) ? (int)$_POST['unit_id'] : 0;
$contracts = array();
if(gw_num($unit_id) > 0){
  $result = mysql_query("SELECT contract_id, contreact_ref_no FROM tbl_contract WHERE contract_entity_id='".$unit_id."' ORDER BY contract_id DESC", $link);
  while($row = mysql_fetch_assoc($result)){
    $reference = gw_trim((string)$row['contreact_ref_no']);
    if($reference === '') $reference = 'CON/' . gw_date('Y') . '/' . str_pad((int)$row['contract_id'], 3, '0', STR_PAD_LEFT);
    $contracts[] = array('id'=>(int)$row['contract_id'], 'reference'=>$reference);
  }
}
echo json_encode($contracts);
