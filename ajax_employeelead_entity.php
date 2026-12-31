<?php require_once __DIR__ . '/php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . gw_const('WEB_URL') . "logout.php");
	die();
}


$hisid = $_GET['id'];
$entcomplex=$_POST['entitycomplex'];
$entdivision=$_POST['entitydivision'];
$entunit=$_POST['entityunit'];
//echo $music_number;
$sql = "UPDATE `tbl_lead_history` SET `complex_details`='".$entcomplex."',`subdivision_details`='".$entdivision."',`floor_details`='".$entunit."' WHERE history_id='".$hisid."'";
	mysql_query($sql,$link);




?>
