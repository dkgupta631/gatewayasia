<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$code = $_POST["group_code"];
$title  =   $_POST["group_title"];
$icon   =   $_POST['group_icon'];

//echo $code;
//echo $title;
//echo $icon;

                            
$sql_query = "INSERT INTO manage_groups(group_code, group_title, group_icon, status) values('$code', '$title', '$icon', 'active')";
$query= mysql_query($sql_query,$link);
if($query) {

    $msg="Added Successfully";
    
    $a_url = WEB_URL . 'setting/manage_group.php';
    header("Location: $a_url");
    echo "<script>window.location.href='".$a_url."';</script>";
    exit;
} else {
  $msg="Error in Adding";
  $a_url = WEB_URL . 'setting/manage_group.php';
    header("Location: $a_url");
    echo "<script>window.location.href='".$a_url."';</script>";
 
}
?>
