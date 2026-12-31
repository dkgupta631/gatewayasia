<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$error = 0;
if((isset($_POST['rep_id']) && $_POST['rep_id']) && (isset($_POST['sel']) && $_POST['sel'])) {
	$sql_update="UPDATE `cron_report_mails` set select_email = '".$_POST['sel']."' where report_mail_id= '" . (int)$_POST['rep_id'] . "'"; 
  	if(mysql_query($sql_update, $link)) {
		$error = 1;
  	}
}

echo $error;die();
?>
