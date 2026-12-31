<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin'])){
				
				 $sqlupdate="UPDATE tbl_checklist_history SET history_status = '".$_POST['statustochange']."' WHERE checlist_his_id='$_POST[leadhisid]'";
        			$query= mysql_query($sqlupdate,$link);
				
			
					
	}
	else{
		echo '-99';
		die();
	}
?>
