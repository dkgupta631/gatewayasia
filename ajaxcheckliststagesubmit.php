<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();



/*$result = mysql_query("SELECT * FROM tbl_booking ORDER BY booking_id DESC LIMIT 1",$link);
  while($row = mysql_fetch_array($result)){

  }*/ 
  

 // $empl = implode(',',$_POST['txtempid']);
  $empl = $_POST['txtempid'];

if($_POST['stageid']!="")
{
  
  if($_POST['txtstage']=='2'){
        
        
        $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]',s1_txtstagelevel1 = '$_POST[txtstagelevel1]' where stage_detail_id= '".$_POST['stageid']."'";

        

      }elseif($_POST['txtstage']=='3'){

        $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]',s2_showshophousesalechat = '$_POST[showshophousesalechat]',s2_showfloorplanplot = '$_POST[showfloorplanplot]',s2_showpaymentoption = '$_POST[showpaymentoption]',s2_txtobjection = '$_POST[txtobjection]' where stage_detail_id= '".$_POST['stageid']."'";
     

      }elseif($_POST['txtstage']=='4'){



          $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]',s3_findbudget4 = '$_POST[findbudget4]',s3_loan4 = '$_POST[loan4]',s3_addfavrt4 = '$_POST[addfavrt4]',s3_budgetamnt4 = '$_POST[budgetamnt4]',s3_asset4 = '$_POST[asset4]',s3_txtrequiremnt = '$_POST[txtrequiremnt]',s3_txtcpurpose = '$_POST[txtcpurpose]',s3_txtplocation = '$_POST[txtplocation]' where stage_detail_id= '".$_POST['stageid']."'";


        
       
      }elseif($_POST['txtstage']=='5'){



          $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]',s4_interestreserveproperty = '$_POST[interestreserveproperty]',s4_followupconfirmyesorno = '$_POST[followupconfirmyesorno]',s4_releasereservedyesno = '$_POST[releasereservedyesno]',followupconfirm = '$_POST[followupconfirm]',s4_releasereserved = '$_POST[releasereserved]',s4_reservedshophouse = '$_POST[reservedshophouse]' where stage_detail_id= '".$_POST['stageid']."'";
        
        
      }elseif($_POST['txtstage']=='6'){


          $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]',s5_negotiatediscount = '$_POST[negotiatediscount]',s5_firstfollowup = '$_POST[firstfollowup]',s5_secondfolllowup = '$_POST[secondfolllowup]',s5_txtnextcall = '$_POST[txtnextcall]',s5_txtnxtComment = '$_POST[txtnxtComment]' where stage_detail_id= '".$_POST['stageid']."'";

       
      }elseif($_POST['txtstage']=='7'){


         $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]',s6_markonsaleconfirmation = '$_POST[markonsaleconfirmation]',s6_confirmpaymentoptions = '$_POST[confirmpaymentoptions]',s6_bringcustomerardpayment = '$_POST[bringcustomerardpayment]',s6_close_deal_flag = '$_POST[closedealstatus]' where stage_detail_id= '".$_POST['stageid']."'";

        
      }elseif($_POST['txtstage']=='8'){
         $sqlstage = "UPDATE `checklist_history_stage_details` set main_stage_id = '$_POST[txtstage]' where stage_detail_id= '".$_POST['stageid']."'";
      }

      mysql_query($sqlstage,$link);




      $sqlupdatedateandstatus = "UPDATE `checklist_history_stage_details` set status = '$_POST[statusforstages]', stage_remark ='".$_POST['stage_remark']."' where stage_detail_id= '".$_POST['stageid']."'";

       mysql_query($sqlupdatedateandstatus,$link);

      echo true;
   

}
else
{
    
    //update unit status
    ////////////////////////
    //mysql_close($link);

      
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      $last_id = $_POST['leadhisid'];

      if($_POST['txtstage']=='2'){
        
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id,s1_txtstagelevel1) values('$last_id','$_POST[txtstage]','$_POST[txtstagelevel1]')";
      }elseif($_POST['txtstage']=='3'){
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id,s2_showshophousesalechat,s2_showfloorplanplot,s2_showpaymentoption,s2_txtobjection) values('$last_id','$_POST[txtstage]','$_POST[showshophousesalechat]','$_POST[showfloorplanplot]','$_POST[showpaymentoption]','$_POST[txtobjection]')";

      }elseif($_POST['txtstage']=='4'){
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id,s3_findbudget4,s3_loan4,s3_addfavrt4,s3_budgetamnt4,s3_asset4,s3_txtrequiremnt,s3_txtcpurpose,s3_txtplocation) values('$last_id','$_POST[txtstage]','$_POST[findbudget4]','$_POST[loan4]','$_POST[addfavrt4]','$_POST[budgetamnt4]','$_POST[asset4]','$_POST[txtrequiremnt]','$_POST[txtcpurpose]','$_POST[txtplocation]')";
       
      }elseif($_POST['txtstage']=='5'){
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id,s4_interestreserveproperty,s4_followupconfirmyesorno,followupconfirm,s4_releasereservedyesno,s4_releasereserved,s4_reservedshophouse) values('$last_id','$_POST[txtstage]','$_POST[interestreserveproperty]','$_POST[followupconfirmyesorno]','$_POST[followupconfirm]','$_POST[releasereservedyesno]','$_POST[releasereserved]','$_POST[reservedshophouse]')";
        
      }elseif($_POST['txtstage']=='6'){
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id,s5_negotiatediscount,s5_firstfollowup,s5_secondfolllowup,s5_txtnextcall,s5_txtnxtComment) values('$last_id','$_POST[txtstage]','$_POST[negotiatediscount]','$_POST[firstfollowup]','$_POST[secondfolllowup]','$_POST[txtnextcall]','$_POST[txtnxtComment]')";
      }elseif($_POST['txtstage']=='7'){
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id,s6_markonsaleconfirmation,s6_confirmpaymentoptions,s6_bringcustomerardpayment,s6_close_deal_flag) values('$last_id','$_POST[txtstage]','$_POST[markonsaleconfirmation]','$_POST[confirmpaymentoptions]','$_POST[bringcustomerardpayment]','$_POST[closedealstatus]')";
      }elseif($_POST['txtstage']=='8'){
        $sqlstage = "INSERT INTO checklist_history_stage_details(lead_history_ids,main_stage_id) values('$last_id','$_POST[txtstage]')";
      }

      mysql_query($sqlstage,$link);

      $idforup =mysql_insert_id();
       $sqlupdatedateandstatus = "UPDATE `checklist_history_stage_details` set status = '$_POST[statusforstages]',time = '".gw_date('H:i:s')."',date = '".gw_date('Y-m-d')."', stage_remark ='".$_POST['stage_remark']."' where stage_detail_id= '".$idforup."'";

       mysql_query($sqlupdatedateandstatus,$link);

      echo true;
      

}

// if($_POST['historytypes']=='5'){
 
//   $sqlnew="UPDATE `tbl_leads` set lead_status = '4' WHERE lead_id='".$_POST['txtleadid']."'";  
// mysql_query($sqlnew,$link);
// }

  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
   




?>