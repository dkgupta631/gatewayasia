<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin'])){
				$html = '<option value="">--Choose Agent Rep--</option>';
				$result = mysql_query("SELECT * from tbl_add_agency_reps where rid = '" . (int)$_POST['agentid'] . "' order by sno asc",$link);
				while($rows = mysql_fetch_array($result)){
					$html .= '<option value="'.$rows['sno'].'">'.$rows['d_name'] . '</option>';
				}
				echo $html;
				
			
					
	}
	else{
		echo '-99';
		die();
	}
?>
