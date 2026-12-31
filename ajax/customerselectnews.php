<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$result = mysql_query("SELECT tbl_call_checklist.* FROM tbl_call_checklist WHERE call_checklist_id='$_POST[checkval]'");
$resultfinal=mysql_fetch_array($result);


echo json_encode($resultfinal);
?>
