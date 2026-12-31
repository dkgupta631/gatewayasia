<?php require_once __DIR__ . '/../php_compat.php'; 
include( "../config.php");

$meter_no = $_GET['id'];
//echo $meter_no;


$sql = "UPDATE meter_setting SET d_status= 'inactive' WHERE meter_no = $meter_no";
$result = mysql_query($sql) or die(mysql_error());

echo 'success';
//echo $meter_no;


// $query = mysql_query("SELECT * FROM meter_setting WHERE meter_no = '$meter_no'");
// // die(json_encode($query));
//           while($row = mysql_fetch_array($query)){
//             //  die(json_encode($row));
//               $meter_no =  $row['meter_no'];
//               $id =  $row['id'];
//               $meter_type = $row['meter_type'];
//           }
          
//           if(empty($meter_type)){
//               echo 'fail';
//           }else{
//               echo $meter_type;
//           }
          
          
          //echo $meter_type;