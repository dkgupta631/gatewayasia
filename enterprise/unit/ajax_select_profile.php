<?php require_once __DIR__ . '/../../php_compat.php';
require "../Common.php";
$error = 0;
if(isset($_POST['type']) && $_POST['type'] == "get_profile_details") {
	if(isset($_POST['unit_profile_id']) && $_POST['unit_profile_id']) {
		$result_all_cust = mysql_query("SELECT * FROM unit_profiles WHERE unit_profile_id = ".$_POST['unit_profile_id'],$link);
		$cust_row=array();
		while($row=mysql_fetch_object($result_all_cust)) {
		  $cust_row=$row;
		}

		echo json_encode($cust_row);die();
	}
}
echo $error;die();
?>