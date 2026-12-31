<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$error = 0;
if(isset($_POST['type']) && $_POST['type'] == "cancel") {
	if(isset($_POST['chk_id']) && $_POST['chk_id']) {
		$last_chk_list_res = mysql_query("SELECT * FROM tbl_checklist_history WHERE checlist_his_id=".$_POST['chk_id']." ORDER BY checlist_his_id DESC LIMIT 1",$link);
	    if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
			$sql_callp_up="UPDATE tbl_checklist_history SET reserve_status = 2 WHERE checlist_his_id='$_POST[chk_id]'";	  
            // echo $sql_callp_up;die;
			if(mysql_query($sql_callp_up,$link)){
				echo $error = 1;die();
			}    
	    }
	}
} else if(isset($_POST['type']) && $_POST['type'] == "reactivate") {
	if(isset($_POST['chk_id']) && $_POST['chk_id']) {
		$last_chk_list_res = mysql_query("SELECT * FROM tbl_checklist_history WHERE checlist_his_id=".$_POST['chk_id']." ORDER BY checlist_his_id DESC LIMIT 1",$link);
	    if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
			$sql_callp_up="UPDATE tbl_checklist_history SET reserve_status = 1 WHERE checlist_his_id='$_POST[chk_id]'";	  
            // echo $sql_callp_up;die;
			if(mysql_query($sql_callp_up,$link)){
				echo $error = 1;die();
			}    
	    }
	}
} else if(isset($_POST['type']) && $_POST['type'] == "confirm") {
	if(isset($_POST['chk_id']) && $_POST['chk_id']) {
		$last_chk_list_res = mysql_query("SELECT * FROM tbl_checklist_history WHERE checlist_his_id=".$_POST['chk_id']." ORDER BY checlist_his_id DESC LIMIT 1",$link);
	    if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
			if(isset($last_chk_list_row['history_unit']) && $last_chk_list_row['history_unit']) {
				$unit_dets = mysql_query("SELECT * FROM tbl_add_unit WHERE uid=".$last_chk_list_row['history_unit'],$link);
				if($u_row = mysql_fetch_array($unit_dets)) {
					if(gw_num($u_row['availability_status']) == 1 || gw_num($u_row['availability_status']) == 4) {
						$sql_callp_up="UPDATE tbl_checklist_history SET history_status = 'confirmed' WHERE checlist_his_id='$_POST[chk_id]'";	  
		            	// echo $sql_callp_up;die;
						if(mysql_query($sql_callp_up,$link)){
			                $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$last_chk_list_row['history_unit']."'";  
			                mysql_query($sqllead_unt_up,$link);

			                $sqllead_con_up="UPDATE `tbl_contract` set reserved = '2' where contract_booking_id= '".$last_chk_list_row['checlist_his_id']."'";  
			                mysql_query($sqllead_con_up,$link);

							echo $error = 1;die();
						} 
					} else {
						echo $error = 2;die();
					}
				}
            }			
	    }
	}
} else if(isset($_POST['type']) && $_POST['type'] == "archive_reactivate") {
	if(isset($_POST['checlist_his_id']) && $_POST['checlist_his_id']) {
		$chk_qry = mysql_query("SELECT * FROM tbl_checklist_history WHERE checlist_his_id=".$_POST['checlist_his_id'],$link);
	    if($chk_row = mysql_fetch_array($chk_qry)) {
			$sql_chk_up="UPDATE tbl_checklist_history SET history_status = 'close' WHERE checlist_his_id='$_POST[checlist_his_id]'";	  
            // echo $sql_chk_up;die;
			if(mysql_query($sql_chk_up,$link)){
				if(isset($_POST['unit_id']) && $_POST['unit_id']) {
					$unit_dets = mysql_query("SELECT * FROM tbl_add_unit WHERE uid=".$_POST['unit_id'],$link);
				    if($unit_row = mysql_fetch_array($unit_dets)) {
						$sql_unt_up="UPDATE tbl_add_unit SET availability_status = 1 WHERE uid='$_POST[unit_id]'";	  
			            // echo $sql_unt_up;die;
						if(mysql_query($sql_unt_up,$link)){
							echo $error = 1;die();
						}    
				    }
				}
			}    
	    }
	}
}
?>