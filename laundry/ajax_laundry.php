<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$html ='';

if(isset($_POST['type']) && $_POST['type'] == "get_owner_details") {
  	$error = array('error' => '0', 'msg' => 'Data not found');

  	$complex = '';
  	$subdivis = '';
  	$unit = '';

  	if(isset($_POST['complex']) && $_POST['complex']) {
	    $complex = $_POST['complex'];
  	}

  	if(isset($_POST['subdivis']) && $_POST['subdivis']) {
	    $subdivis = $_POST['subdivis'];
	}

	if(isset($_POST['unit']) && $_POST['unit']) {
	    $unit = $_POST['unit'];
	}

  	if($complex && $subdivis && $unit) {
	    $contract_id = 0;
	    $contract_ID = '';
	    $owner_id = 0;
	    $owner_name = '';
	    $owner_email = '';
	    $owner_contact = '';
	    $unit_owner_type = 0;

	    $now = gw_date('Y-m-d');

	    $his_ststs = ['confirmed', 'reserved'];
	    $his_ststs = gw_implode("','", $his_ststs);

	    $hs_clx_qry='';
	    $hs_flr_qry='';
	    $hs_unt_qry='';

	    if(isset($complex) && $complex){
	      $hs_clx_qry=" AND tbl_add_building_info.bldid='".$complex."'";
	    }

	    if(isset($subdivis) && $subdivis){
	      $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$subdivis."'";
	    }

	    if(isset($unit) && $unit){
	      $hs_unt_qry=" AND tbl_add_unit.uid='".$unit."'";
	    }

	    $con_qry = "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name, tbl_add_building_info.name as complex,tbl_add_building_info.ownername, tbl_add_floor.floor_no as flr_no,tbl_add_owner.ownid as owner_id_con,tbl_add_owner.o_name,tbl_add_owner.o_email,tbl_add_owner.o_contact,tbl_add_unit.unit_owner_type FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."')".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.history_date DESC";
	    // echo $con_qry; die();
	    $result_qry = mysql_query($con_qry);
	      
	    while($row = mysql_fetch_array($result_qry)){
	      if((gw_num($row['contract_extension']) != 2) && (gw_num($row['c_status']) != 3) && $row['contract_generated_status']=='1' && $row['contract_id']){
	        if(isset($row['contract_check_out']) && gw_rel($now , '>',  gw_date('Y-m-d', gw_strtotime($row['contract_check_out'])))) {} else {
	          $contract_ID = $row['contreact_ref_no'];
	          $contract_id = $row['contract_id'];
	          $owner_id = $row['owner_id_con'];
	          $owner_name = $row['o_name'];
	          $owner_email = $row['o_email'];
	          $owner_contact = $row['o_contact'];
	          $unit_owner_type = $row['unit_owner_type'];

	          if(gw_num($row['unit_owner_type']) == 0) {
	            $resultdeveloper = mysql_query("SELECT * FROM tbl_add_admin WHERE aid='".$row['ownername']."'");  
	            if($rowdev = mysql_fetch_array($resultdeveloper)) {
	              $owner_id = $rowdev['aid'];
	              $owner_name = $rowdev['name'];
	              $owner_email = $rowdev['email'];
	              $owner_contact = $rowdev['contactno'];
	            }
	          }
	        }
	      }
	    }

	    $error = array('error' => '1', 'data' => $row, 'contract_ID' => $contract_ID, 'contract_id' => $contract_id, 'owner_id' => $owner_id, 'owner_name' => $owner_name, 'owner_email' => $owner_email, 'owner_contact' => $owner_contact, 'unit_owner_type' => $unit_owner_type, 'msg' => 'Data Fetched');
  	}

  	echo json_encode($error);die();
} else if(isset($_POST['type']) && $_POST['type'] == "get_unit_price") {
	$item_id = 0;
	$data = 0;
	if(isset($_POST['item_id']) && $_POST['item_id']) {
		$item_id = $_POST['item_id'];

		$result_pricing = mysql_query("SELECT * FROM ldy_item_price_table where ldy_itm_id= '" . (int)$item_id . "'",$link);
    	if($row_pricing = mysql_fetch_array($result_pricing)){
    		$data = $row_pricing['ldy_itm_unit_price'];
    	}
	} 

	echo $data;die();
}

echo $html;
?>