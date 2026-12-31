<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$html ='';

if(isset($_POST['type']) && $_POST['type'] == "get_job_cards") {
	$html ='<option value="0">Select Job Card</option>';

	if(isset($_POST['wrk_fw_id']) && $_POST['wrk_fw_id']) {
		$res_jb = mysql_query("SELECT * FROM job_card_table WHERE job_cd_complete_percentage != 4 AND wrk_fw_id = '".$_POST['wrk_fw_id']."'",$link);
		while($row_jb=mysql_fetch_object($res_jb)) {
			if(isset($_POST['job_cd_id']) && gw_eq($_POST['job_cd_id'] , $row_jb->job_cd_id)) {
		  		$html.='<option selected value="'.$row_jb->job_cd_id.'">'.$row_jb->job_cd_code.'</option>';
			} else {
		  		$html.='<option value="'.$row_jb->job_cd_id.'">'.$row_jb->job_cd_code.'</option>';
			}
		}
	}
	
	echo $html;die();
}

?>