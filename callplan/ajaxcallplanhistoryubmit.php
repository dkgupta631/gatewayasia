<?php require_once __DIR__ . '/../php_compat.php';


include('../config.php');

session_start();

$date = '';
    $checkin_date = '';
    
    $date1 = '';
    $checkout_date = '';
    
  if(isset($_POST['historydate']) && $_POST['historydate']) {
    $_POST['historydate'] = gw_date('Y-m-d', gw_strtotime($_POST['historydate']));
  } else {
    $_POST['historydate'] = gw_date('Y-m-d');
  }

/*$result = mysql_query("SELECT * FROM tbl_booking ORDER BY booking_id DESC LIMIT 1",$link);
  while($row = mysql_fetch_array($result)){

  }*/ 
  

 // $empl = implode(',',$_POST['txtempid']);
  

if($_POST['leadhisid']!="")
{
  $sql="UPDATE `tbl_call_plan` set call_plan_type = '$_POST[historytypes]',call_plan_date = '$_POST[historydate]',call_plan_time = '$_POST[historytime]',call_plan_description = '$_POST[remarkhistory]',call_plan_status = '$_POST[historystatus]' where call_plan_id= '".$_POST['leadhisid']."'";  
        
   if(mysql_query($sql,$link)){
       
    //update unit status
    ////////////////////////
    //mysql_close($link);

      mysql_query($sqlnew,$link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      //$last_id = mysql_insert_id();
      echo true;
      }else{
        echo false;
      }

}
else
{
  $sql = "INSERT INTO tbl_call_plan(call_plan_checklist_id,call_plan_type,call_plan_date,call_plan_time,call_plan_description,call_plan_status,call_plan_flag_choose) values('$_POST[txtcallplanid]','$_POST[historytypes]','$_POST[historydate]','$_POST[historytime]','$_POST[remarkhistory]','$_POST[historystatus]','$_POST[flag_for_identifycallplan]')";
  // echo $sql;die();

   if(mysql_query($sql,$link)){
       echo mysql_info();
    //update unit status
    ////////////////////////
    //mysql_close($link);

      
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      $last_id = mysql_insert_id();
        echo $sql;
     

      echo true;
      }else{
        echo false;
      }

}

// if($_POST['historytypes']=='5'){
 
//   $sqlnew="UPDATE `tbl_leads` set lead_status = '4' WHERE lead_id='".$_POST['txtleadid']."'";  
// mysql_query($sqlnew,$link);
// }

  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
   




?>