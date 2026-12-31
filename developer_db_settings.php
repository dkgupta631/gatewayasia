<?php require_once __DIR__ . '/php_compat.php';

session_start();
include(__DIR__ . "/config.php");

if(isset($_GET['type']))
{
  
        $developer_id = $_POST['developer_id'];
        $database_name = $_POST['database_name'];
        $database_user_name = $_POST['database_user_name'];
        $database_password = $_POST['database_password'];
        $property_code = $_POST['property_code'];
      //  die("ok");
        $sql_update = "UPDATE `tbl_developer_db_settings` SET database_name = '$database_name', database_user_name = '$database_user_name', database_password = '$database_password'  WHERE developer_id = '$developer_id'";
        mysql_query($sql_update,$link);
        mysql_close($link);
  
       header("Location: https://epenhasia.com/developers.php");
}else{
    
   $developer_id = $_POST['developer_id'];
   $database_name = $_POST['database_name'];
   $database_user_name = $_POST['database_user_name'];
   $database_password = $_POST['database_password'];
   $property_code = $_POST['property_code'];
  $checkSql = "SELECT * FROM tbl_developer_db_settings WHERE developer_id = $developer_id AND property_code = '$property_code'";
$checkResult = mysql_query($checkSql, $link);

  if ($checkResult && mysql_num_rows($checkResult) > 0) {
     
         $_SESSION['recordExit'] ="yes";
    
       header("Location: " . WEB_URL . "developers.php");
   } else{
       $sql = "INSERT INTO `tbl_developer_db_settings`(`developer_id`,`database_name`,`database_user_name`,`database_password`,`property_code`) VALUES ('$developer_id','$database_name','$database_user_name','$database_password','$property_code')";
       mysql_query($sql, $link);
   }
  mysql_close($link);
      header("Location: https://epenhasia.com/developers.php");
    
}





?>