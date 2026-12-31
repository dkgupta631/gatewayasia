<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin'])){


			$result_utility = mysql_query("SELECT * from tbl_unit_utility where utility_mastr_id = '" . (int)$_POST['utiltyid'] . "' AND utility_unit_primary_id='".(int)$_POST['units']."'",$link);
				$row_emp = mysql_fetch_array($result_utility);

				echo json_encode($row_emp);


		}
			
?>
