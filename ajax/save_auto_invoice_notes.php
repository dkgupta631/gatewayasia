<?php require_once __DIR__ . '/../php_compat.php';
session_start();
header('Content-Type: application/json; charset=utf-8');
function notes_reply($status,$message){http_response_code($status);echo json_encode(array('message'=>$message));exit;}
if(empty($_SESSION['objLogin']) || !isset($_SESSION['login_type']) || !gw_in_array((int)$_SESSION['login_type'],array(1,5),true) || !empty($_SESSION['objLogin']['subadmin']))notes_reply(403,'Access denied.');
if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['csrf']) || empty($_SESSION['auto_invoice_notes_csrf']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['auto_invoice_notes_csrf'],$_POST['csrf']))notes_reply(403,'Reload the contract and try again.');
require '../config.php';
if((int)$_SESSION['login_type']!==5){
    $q=mysql_query("SELECT p.edit FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Contract'",$link);
    $p=$q ? mysql_fetch_assoc($q) : false;if(!$p || (int)$p['edit']!==1)notes_reply(403,'Access denied.');
}
$uid=isset($_POST['uid']) && is_string($_POST['uid']) ? $_POST['uid'] : '';
if(!preg_match('/^[a-f0-9]{32}$/D',$uid) || !isset($_POST['notes']) || !is_string($_POST['notes']) || gw_strlen($_POST['notes'])>10000)notes_reply(422,'Enter valid invoice notes (up to 10,000 bytes).');
$owner=(int)$_SESSION['objLogin']['user_id'];
$scope=(int)$_SESSION['login_type']===5 ? '' : ' AND a.user_id='.$owner;
mysql_query('START TRANSACTION',$link);
$q=mysql_query("SELECT ci.auto_invoice_id FROM contract_invoice ci JOIN tbl_contract c ON c.contract_id=ci.contract_id JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id JOIN tbl_call_checklist a ON a.call_checklist_id=h.checklist_forin_id WHERE ci.type=1 AND ci.schedule_uid='".mysql_real_escape_string($uid,$link)."'".$scope.' FOR UPDATE',$link);
if(!$q || !mysql_num_rows($q)){mysql_query('ROLLBACK',$link);notes_reply(403,'The auto invoice setup is unavailable.');}
$row=mysql_fetch_assoc($q);$notes=mysql_real_escape_string($_POST['notes'],$link);
$saved=mysql_query("UPDATE contract_invoice SET invoice_notes='$notes' WHERE auto_invoice_id=".(int)$row['auto_invoice_id'],$link);
if($saved)$saved=mysql_query("UPDATE cron_invoice SET invoice_notes='$notes' WHERE invoice_schedule_uid='".mysql_real_escape_string($uid,$link)."'",$link);
if(!$saved || !mysql_query('COMMIT',$link)){mysql_query('ROLLBACK',$link);notes_reply(500,'Unable to save invoice notes.');}
notes_reply(200,'Auto invoice notes saved.');
