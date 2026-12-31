<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$result_all_cust = mysql_query("SELECT * FROM customer  WHERE cust_id = ".$_POST['cust'],$link);
$cust_row=array();
while($row=mysql_fetch_object($result_all_cust))
{
  $cust_row=$row;
}


echo json_encode($cust_row);
?>