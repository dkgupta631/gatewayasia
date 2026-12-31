<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();

if($_POST['leadid']!=null){
  if($_POST['selectedstatus']=='book'){
  $sql = mysql_query("SELECT tbl_leads.* FROM tbl_leads WHERE tbl_leads.lead_id='".$_POST['leadid']."'");
  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
  while($rows = mysql_fetch_array($sql)){ 

    $genresult=generatemultiplebokingrows($rows['lead_id']);
    if($genresult){
      echo true;
    }
}
}elseif($_POST['selectedstatus']=='cancel'){
    $changeleadstatus ="UPDATE tbl_leads SET lead_status='expired' WHERE lead_id='".$_POST['leadid']."'";
    mysql_query($changeleadstatus,$link);
    echo true;
}
}

function generatemultiplebokingrows($leadidss){


    $sqlnew = "INSERT INTO tbl_booking(booking_lead_id,status,created_by,created_by_type,created_date) values('".$leadidss."','not_confirmed', '".$_SESSION['objLogin']['user_id']."', '".$_SESSION['login_type']."','".gw_date('Y-m-d')."' )";

    if(mysql_query($sqlnew,$link)){
    //update unit status
    ////////////////////////
    //mysql_close($link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      
    
      $last_id = mysql_insert_id();
      if($last_id!='0'){
        $up ="UPDATE tbl_booking SET booking_ref_no='BK000".$last_id."' WHERE booking_id=".$last_id;
        mysql_query($up,$link);
        $changeleadstatus ="UPDATE tbl_leads SET lead_status='booked' WHERE lead_id='".$_leadidss."'";
      mysql_query($changeleadstatus,$link);
        return true;
      }
  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
   }else{
      return false;
   }


}



?>