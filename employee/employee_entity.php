<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}


$empid = $_GET['id'];
$entcomplex=$_POST['entitycomplex'];
$entdivision=$_POST['entitydivision'];
$entunit=$_POST['entityunit'];
//echo $music_number;
$sql = "UPDATE `tbl_add_employee` SET `complex_details`='".$entcomplex."',`subdivision_details`='".$entdivision."',`floor_details`='".$entunit."' WHERE eid='".$empid."'";
	mysql_query($sql,$link);




?>
