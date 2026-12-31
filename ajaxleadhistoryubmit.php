<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();

$date = '';
    $checkin_date = '';
    
    $date1 = '';
    $checkout_date = '';
    

/*$result = mysql_query("SELECT * FROM tbl_booking ORDER BY booking_id DESC LIMIT 1",$link);
  while($row = mysql_fetch_array($result)){

  }*/ 
  

 // $empl = implode(',',$_POST['txtempid']);
  $empl = $_POST['txtempid'];

if($_POST['leadhisid']!="")
{
  $sql="UPDATE `tbl_lead_history` set history_date = '$_POST[historydate]',history_time = '$_POST[historytime]',history_remark = '$_POST[remarkhistory]',history_type = '$_POST[historytypes]',employee_id = '$empl',complex_details = '$_POST[entitycomplex]',subdivision_details = '$_POST[entitydivision]',floor_details = '$_POST[entityunit]' where history_id= '".$_POST['leadhisid']."'";  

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
  $sql = "INSERT INTO tbl_lead_history(history_lead_id,history_date,history_time,history_remark,history_entity_type,history_entity_id,history_type,employee_id,history_status,complex_details,subdivision_details,floor_details) values('$_POST[txtleadid]','$_POST[historydate]','$_POST[historytime]','$_POST[remarkhistory]','unit','29','$_POST[historytypes]','$empl','active','$_POST[entitycomplex]','$_POST[entityfloor]','$_POST[entityunit]')";

   if(mysql_query($sql,$link)){
    //update unit status
    ////////////////////////
    //mysql_close($link);

      
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      $last_id = mysql_insert_id();

      if($_POST['txtstage']=='2'){
        
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id,s1_txtstagelevel1) values('$last_id','$_POST[txtstage]','$_POST[txtstagelevel1]')";
      }elseif($_POST['txtstage']=='3'){
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id,s2_showshophousesalechat,s2_showfloorplanplot,s2_showpaymentoption,s2_txtobjection) values('$last_id','$_POST[txtstage]','$_POST[showshophousesalechat]','$_POST[showfloorplanplot]','$_POST[showpaymentoption]','$_POST[txtobjection]')";

      }elseif($_POST['txtstage']=='4'){
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id,s3_findbudget4,s3_loan4,s3_addfavrt4,s3_budgetamnt4,s3_asset4,s3_txtrequiremnt,s3_txtcpurpose,s3_txtplocation) values('$last_id','$_POST[txtstage]','$_POST[findbudget4]','$_POST[loan4]','$_POST[addfavrt4]','$_POST[budgetamnt4]','$_POST[asset4]','$_POST[txtrequiremnt]','$_POST[txtcpurpose]','$_POST[txtplocation]')";
       
      }elseif($_POST['txtstage']=='5'){
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id,s4_interestreserveproperty,s4_followupconfirmyesorno,followupconfirm,s4_releasereservedyesno,s4_releasereserved,s4_reservedshophouse) values('$last_id','$_POST[txtstage]','$_POST[interestreserveproperty]','$_POST[followupconfirmyesorno]','$_POST[followupconfirm]','$_POST[releasereservedyesno]','$_POST[releasereserved]','$_POST[reservedshophouse]')";
        
      }elseif($_POST['txtstage']=='6'){
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id,s5_negotiatediscount,s5_firstfollowup,s5_secondfolllowup,s5_txtnextcall,s5_txtnxtComment) values('$last_id','$_POST[txtstage]','$_POST[negotiatediscount]','$_POST[firstfollowup]','$_POST[secondfolllowup]','$_POST[txtnextcall]','$_POST[txtnxtComment]')";
      }elseif($_POST['txtstage']=='7'){
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id,s6_markonsaleconfirmation,s6_confirmpaymentoptions,s6_bringcustomerardpayment,s6_close_deal_flag) values('$last_id','$_POST[txtstage]','$_POST[markonsaleconfirmation]','$_POST[confirmpaymentoptions]','$_POST[bringcustomerardpayment]','$_POST[closedealstatus]')";
      }elseif($_POST['txtstage']=='8'){
        $sqlstage = "INSERT INTO lead_history_stage_details(lead_history_ids,main_stage_id) values('$last_id','$_POST[txtstage]')";
      }

      mysql_query($sqlstage,$link);

      echo true;
      }else{
        echo false;
      }

}

if($_POST['historytypes']=='5'){
 
  $sqlnew="UPDATE `tbl_leads` set lead_status = '4' WHERE lead_id='".$_POST['txtleadid']."'";  
mysql_query($sqlnew,$link);
}

  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
   




?>