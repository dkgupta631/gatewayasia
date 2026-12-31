<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$id=$_GET['id'];

$sql_query = "DELETE FROM manage_groups WHERE group_id=$id";
$query= mysql_query($sql_query,$link);
if($query) {

    $msg="Deleted Successfully";
    
    $a_url = WEB_URL . 'setting/manage_group.php';
    header("Location: $a_url");
    echo "<script>window.location.href='".$a_url."';</script>";
    exit;
} else {
  $msg="Cannot Delete";
  $a_url = WEB_URL . 'setting/manage_group.php';
    header("Location: $a_url");
    echo "<script>window.location.href='".$a_url."';</script>";
 
}
?>
