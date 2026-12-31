<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../config.php');
session_start();
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>








<?php


error_reporting(-1);
ini_set('display_errors', 'On');
set_error_handler("var_dump");

   // ob_start();
    
    //$output_buffer = ob_get_contents();
   // ob_end_clean();
   echo mail('teamadsdev2@gmail.com', 'Report', 'hi fdfdfd');






?>