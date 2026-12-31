<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");

	$data = '<option value="">Select Item</option>';
	
	if(isset($_POST['type']) && $_POST['type'] == "Utility") {
		if(isset($_POST['unit']) && $_POST['unit']) {
			$unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$_POST['unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);

			while($rows = mysql_fetch_array($unitutilityv)){
				$data.= '<option value="'.$rows['unit_utility_id'].'">'.$rows['utility_master_name'].'</option>';
			}			
		}
	} else if(isset($_POST['type']) && $_POST['type'] == "Payment") {
		$payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
		while($rows = mysql_fetch_array($payment)){
			$data.= '<option value="'.$rows['payment_type_id'].'">'.$rows['type_name'].'</option>';
		}
	} else if(isset($_POST['type']) && $_POST['type'] == "Laundry") {
		$l_itms = mysql_query("SELECT ldy_items_table.* FROM ldy_items_table",$link);
        while($rows_l_itms = mysql_fetch_array($l_itms)){
			$data.= '<option value="'.$rows_l_itms['ldy_itm_id'].'">'.$rows_l_itms['ldy_itm_name'].'</option>';
		}
	}

	echo $data;
?>
