<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin'])){

			if($_POST['type']=='getutilmast'){
				$result_utility = mysql_query("SELECT tbl_unit_utility.*,tbl_utility_master.utility_master_name from tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_unit_utility.utility_mastr_id = tbl_utility_master.utility_master_id where  utility_unit_primary_id='".(int)$_POST['unitid']."' AND unit_u_fixed_flag='0'",$link);
					
					$html='<option value="">--Select Utility--</option>';
					while($row_emp = mysql_fetch_array($result_utility)){ 
						
						$html.='<option value="'.$row_emp['utility_mastr_id'].'">'.$row_emp['utility_master_name'].'</option>';

					}

					echo $html;
				}
			if($_POST['type']=='getunitutil'){
				$result_utility = mysql_query("SELECT * from tbl_unit_utility where utility_mastr_id = '" . (int)$_POST['utility'] . "' AND utility_unit_primary_id='".(int)$_POST['unit']."' AND unit_u_fixed_flag='0'",$link);
					$row_emp = mysql_fetch_array($result_utility);

					echo json_encode($row_emp);

			}
			
			if($_POST['type']=='getdateinvoice'){
				
				$result_invoice = mysql_query("SELECT * from tbl_bills where  tbl_bills.bill_id='".(int)$_POST['invoceid']."'",$link);
				    
					
				$row_invo = mysql_fetch_array($result_invoice); ?>
				<label for=""> Invoice Date : </label>
                <span ><?= $row_invo['bill_date'] ?></span>

		<?php	}


		}
			
?>
