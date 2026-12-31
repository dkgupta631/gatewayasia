<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin'])){
				
				 $sqlx= "DELETE FROM `checklist_history_stage_details` WHERE stage_detail_id = ".$_POST['id'];
  					mysql_query($sqlx,$link); 
				
			
					
	}
	else{
		echo '-99';
		die();
	}
?>
