<?php require_once __DIR__ . '/../php_compat.php';


include('../config.php');

session_start();


if($_POST['callid']){    

    $sqlx= "DELETE FROM `tbl_call_plan` WHERE call_plan_id = '".$_POST['callid']."'";
    mysql_query($sqlx,$link); 
    

  }

 
   




?>