<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$res_chk_unit = array('error' => 0);

if(isset($_POST['type']) && $_POST['type'] == "check_unit") {
	if(isset($_POST['dev']) && $_POST['dev'] && isset($_POST['unit']) && $_POST['unit']) {
		$result_dev = mysql_query("SELECT * FROM tbl_add_admin WHERE aid ='".$_POST['dev']."'",$link);
		if($row_dev = mysql_fetch_array($result_dev)){
			if(gw_rel($row_dev['applicable_unit'] , '>=',  $_POST['unit'])) {
				$res_chk_unit = array('error' => 1, 'applicable_unit' => $row_dev['applicable_unit']);
			} else {
				$res_chk_unit = array('error' => 2, 'applicable_unit' => $row_dev['applicable_unit']);
			}
		}
	}

	echo json_encode($res_chk_unit);die();
}
?>
