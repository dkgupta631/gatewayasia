<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();


$sql="UPDATE tbl_checklist_history SET history_status = '$_POST[txtstatus]', check_his_status_remark='$_POST[txtnotestatus]' WHERE checlist_his_id='$_POST[leadmainid]'";
print_r($_POST);
  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";
  //echo $sql;
  //mysql_close($link);
    if(mysql_query($sql,$link)){
    //update unit status
    ////////////////////////
    //mysql_close($link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      
     
       
        
        echo true;
      
      }else{
        echo false;
      }




?>