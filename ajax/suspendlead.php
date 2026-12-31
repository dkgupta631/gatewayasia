<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin'])){
				
				 $sqlupdate="UPDATE tbl_call_checklist SET checklist_status = '".$_POST['statustochange']."' WHERE call_checklist_id='$_POST[leadid]'";
        			$query= mysql_query($sqlupdate,$link);
				
			
					
	}
	else{
		echo '-99';
		die();
	}
?>
