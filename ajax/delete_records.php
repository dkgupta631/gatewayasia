<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	
	$error = 1;
	if(isset($_POST['type']) && $_POST['type'] == 'invoice'){
		if(isset($_POST['ids']) && gw_count($_POST['ids']) != 0) {
            foreach ($_POST['ids'] as $key => $value) {
        		$sqlx= "DELETE FROM `invoice` WHERE invoice_id = ".$value;
				  mysql_query($sqlx,$link); 
				  $sqlxx= "DELETE FROM `invoice_details` WHERE invoice_id = ".$value;
				  mysql_query($sqlxx,$link); 

				  $d_r_ids = [];
				  $d_inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id=".$value);
				  while ($d_all_row = mysql_fetch_array($d_inv_all_qry)) {
				    gw_array_push($d_r_ids, $d_all_row['receipt_id']);
				  }

				  if(isset($d_r_ids) && gw_count($d_r_ids) != 0) {
				    $ids = gw_implode("','", $d_r_ids);
				    $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
				    mysql_query($d_r_sqlx,$link);

				    $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
				    mysql_query($d_rd_sqlx,$link); 
				  }
            }

            echo $error = 0;die();
        }
	} else if(isset($_POST['type']) && $_POST['type'] == 'contract'){
		if(isset($_POST['ids']) && gw_count($_POST['ids']) != 0) {
            foreach ($_POST['ids'] as $key => $value) {
        		$d_chk_qry = mysql_query("SELECT a.* FROM tbl_checklist_history as a WHERE a.checlist_his_id=".$value);
			  	if($d_all_row = mysql_fetch_array($d_chk_qry)) {
				    $sqlx= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$value;
				    mysql_query($sqlx,$link); 
				    $sqlxx= "DELETE FROM `tbl_contract` WHERE contract_booking_id = ".$value;
				    mysql_query($sqlxx,$link); 

				    $sqlxxx= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$d_all_row['checklist_forin_id'];
				    mysql_query($sqlxxx,$link);

				    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$d_all_row['history_unit']."'";  
				    mysql_query($sqllead_unt_up,$link);  

				    $d_i_ids = [];
				    $d_inv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.deal_id=".$value);
				    while ($d_iall_row = mysql_fetch_array($d_inv_all_qry)) {
				      gw_array_push($d_i_ids, $d_iall_row['invoice_id']);
				    }  

				    if(isset($d_i_ids) && gw_count($d_i_ids) != 0) {
				      $i_ids = gw_implode("','", $d_i_ids);
				      $d_i_sqlx= "DELETE FROM `invoice` WHERE invoice_id IN ('".$i_ids."')";
				      mysql_query($d_r_sqlx,$link);

				      $d_id_sqlx= "DELETE FROM `invoice_details` WHERE invoice_id IN ('".$i_ids."')";
				      mysql_query($d_rd_sqlx,$link); 

				      $d_r_ids = [];
				      $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id IN ('".$i_ids."')");
				      while ($d_rall_row = mysql_fetch_array($d_rec_all_qry)) {
				        gw_array_push($d_r_ids, $d_rall_row['receipt_id']);
				      }

				      if(isset($d_r_ids) && gw_count($d_r_ids) != 0) {
				        $ids = gw_implode("','", $d_r_ids);
				        $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
				        mysql_query($d_r_sqlx,$link);

				        $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
				        mysql_query($d_rd_sqlx,$link); 
				      }
				    }
			  	}
            }

            echo $error = 0;die();
        }
	}

	echo $error;			
?>
