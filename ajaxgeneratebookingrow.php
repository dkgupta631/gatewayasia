<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();

if($_POST['leadid']!=null){
 
  $sql = mysql_query("SELECT tbl_leads.*,tbl_lead_history.* FROM tbl_leads INNER JOIN tbl_lead_history ON tbl_lead_history.history_lead_id = tbl_leads.lead_id WHERE tbl_leads.lead_id='".$_POST['leadid']."' AND tbl_lead_history.history_type='5' AND tbl_leads.lead_status='4'");
  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);

  while($rows = mysql_fetch_array($sql)){ 
    print_r($rows);
    if($rows['complex_details']!=''){
        $cmplx=gw_explode(",",$rows['complex_details']);
        foreach($cmplx as $coplexvar){
          $genresult=generatemultiplebokingrows($rows['lead_id'],'complex',$coplexvar);
        }
        }

        if($rows['subdivision_details']!=''){
        $subdivs=gw_explode(",",$rows['subdivision_details']);
        foreach($subdivs as $subdivisions){
          $genresult=generatemultiplebokingrows($rows['lead_id'],'subdivision',$subdivisions);
        }
        }

        if($rows['floor_details']!=''){
        $unitsn=gw_explode(",",$rows['floor_details']);
        foreach($unitsn as $unitvar){
          $genresult=generatemultiplebokingrows($rows['lead_id'],'unit',$unitvar);
        }
        }

            if($genresult){
            
    
      $changeleadbookingstatus ="UPDATE tbl_leads SET lead_booking_generated_status='1' WHERE lead_id='".$_POST['leadid']."'";
       
      mysql_query($changeleadbookingstatus,$link);
          echo true;
        }else{
          echo false;
        }

      }
       


    

}else{
  echo false;
}







function generatemultiplebokingrows($leadidss, $entity_type, $entity_id){


     $sqlnew = "INSERT INTO tbl_booking(booking_lead_id,status,created_by,created_by_type,created_date,entity_type,entity_id) values('".$leadidss."','2', '".$_SESSION['objLogin']['user_id']."', '".$_SESSION['login_type']."','".gw_date('Y-m-d')."','".$entity_type."','".$entity_id."')";
echo "INSERT INTO tbl_booking(booking_lead_id,status,created_by,created_by_type,created_date,entity_type,entity_id) values('".$leadidss."','2', '".$_SESSION['objLogin']['user_id']."', '".$_SESSION['login_type']."','".gw_date('Y-m-d')."','".$entity_type."','".$entity_id."')";
    if(mysql_query($sqlnew)){
    //update unit status
    ////////////////////////
    //mysql_close($link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      
    
      $last_id = mysql_insert_id();
      if($last_id!='0'){
        $up ="UPDATE tbl_booking SET booking_ref_no='BK000".$last_id."' WHERE booking_id=".$last_id;
        mysql_query($up);
        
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