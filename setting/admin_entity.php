<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}


$empid = $_GET['id'];
$entcomplex=str_replace(" ","",gw_trim($_POST['entitycomplex']));
$entdivision=str_replace(" ","",gw_trim($_POST['entitydivision']));
$entunit=str_replace(" ","",gw_trim($_POST['entityunit']));
//echo $music_number;
$sql = "UPDATE `tbl_add_admin` SET `complex_details`='".$entcomplex."',`subdivision_details`='".$entdivision."',`floor_details`='".$entunit."' WHERE aid='".$empid."'";
	mysql_query($sql,$link);




?>
