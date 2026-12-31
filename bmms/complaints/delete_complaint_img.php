<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

$delid = $_GET['id'];
//echo $music_number;
$qry = "DELETE FROM tbl_image_uploads WHERE upload_id ='$delid'";
$result=mysql_query($qry);
if(isset($result)) {

  
   echo "YES";
} else {
   echo "NO";
}
?>
