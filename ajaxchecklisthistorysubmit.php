<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();

$last_chk_list = '';
$date = '';
    $checkin_date = '';
    
    $date1 = '';
    $checkout_date = '';

  if(isset($_POST['historydate']) && $_POST['historydate']) {
    $_POST['historydate'] = gw_date('Y-m-d', gw_strtotime($_POST['historydate']));
  } else {
    $_POST['historydate'] = gw_date('Y-m-d');
  }

  if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {} else {
    $_POST['ddlUnitNo'] = 0;
  }

  if(isset($_POST['txtstage']) && $_POST['txtstage']) {} else {
    $_POST['txtstage'] = 0;
  }
    
  $empl = $_POST['txtempid'];

if($_POST['leadhisid']!="")
{
  $sql="UPDATE `tbl_checklist_history` set history_date = '$_POST[historydate]',history_remark = '$_POST[remarkhistory]',history_type = '$_POST[historytypes]',histor_building = '$_POST[complex]',history_floor = '$_POST[ddlFloorNo]',history_unit = '$_POST[ddlUnitNo]',history_stage = '$_POST[txtstage]',history_remark = '$_POST[remarkhistory]',history_status = '$_POST[historystatus]',entity_type = '$_POST[entity_type]',checklisthistory_name = '$_POST[txtchecklistname]',checklisthistory_company = '$_POST[txtchecklisthistory_company]' where checlist_his_id= '".$_POST['leadhisid']."'";  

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

} else {
  $last_chk_list_res = mysql_query("SELECT * FROM tbl_checklist_history Order By checlist_his_id DESC LIMIT 1",$link);
  if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
    $last_chk_list = $last_chk_list_row['checklist_lead_id'];
  }

  $year = gw_date('Y');
  $max_id = "000001";
  $max_st = "LEAD/";
  $max_st = $max_st.$year.'-';
  $new_checklist_lead_id = $max_st.$max_id;
  if($last_chk_list) {
    $max = $last_chk_list;
    // echo $max;
    if(($max)) {
        $max_no = gw_substr($max, 10);
        $max_y = gw_substr($max, 5);
        $max_yr = gw_explode('-', $max_y);

        if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
          $increment = (int)$max_no + 1;
          $new_checklist_lead_id = $max_st.sprintf("%06d", $increment);
        }
    }
  }
  $checklist_forin_id = $_POST['txtleadid'];
$history_date = $_POST['historydate'];
$history_type = $_POST['historytypes'];
$entity_type = $_POST['entity_type'];
$complex = $_POST['complex'];
$floor = $_POST['ddlFloorNo'];
$unit = $_POST['ddlUnitNo'];
$history_stage = isset($_POST['txtstage']) ? $_POST['txtstage'] : '';
$history_remark = $_POST['remarkhistory'];
$history_status = $_POST['historystatus'];
$checklist_name = $_POST['txtchecklistname'];
$company = $_POST['txtchecklisthistory_company'];
$activity_record_date = $_POST['activity_record_date'];
$activity_date = $_POST['activity_date'];
$activity_close_date = $_POST['activity_close_date'];
$close_status = isset($_POST['close']) ? 1 : 0; 
$assigned_to = $_POST['assigned_to'];
$properties = $_POST['ddlUnitNo'];

  $sql = "INSERT INTO tbl_checklist_history (
            checklist_forin_id, history_date, history_type, histor_building, 
            history_floor, history_stage, history_remark, 
            history_status, checklisthistory_name, checklisthistory_company,entity_type,
            activity_record_date, activity_date, activity_close_date, contract_generated_status
        ) VALUES (
            '$checklist_forin_id', '$history_date', '$history_type', '$complex', 
            '$floor', '$history_stage', '$history_remark', '$history_status',
            '$checklist_name', '$company','$entity_type', '$activity_record_date', '$activity_date', 
            '$activity_close_date', '$close_status'
        )";
   //echo $sql;die;

   if(mysql_query($sql,$link)){
       $checklist_history_id = mysql_insert_id(); 

    if (!empty($assigned_to)) {
        foreach ($assigned_to as $employee_id) {
            $assigned_sql = "INSERT INTO tbl_checklist_assigned_to (checklist_history_id, employee_id) 
                             VALUES ('$checklist_history_id', '$employee_id')";
            mysql_query($assigned_sql, $link);
        }
    }

    if (!empty($properties)) {
        foreach ($properties as $property_id) {
            $property_sql = "INSERT INTO tbl_checklist_properties (checklist_history_id, property_id) 
                             VALUES ('$checklist_history_id', '$property_id')";
            mysql_query($property_sql, $link);
        }
    }
    //update unit status
    ////////////////////////
    //mysql_close($link);
    $last_id = mysql_insert_id();
    $sqllead_cp="UPDATE `tbl_checklist_history` set checklist_lead_id = '".$new_checklist_lead_id."' where checlist_his_id= '".$last_id."'";  
    mysql_query($sqllead_cp,$link);
      
      if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
        if($_POST['historystatus'] == "confirmed") {
          $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
          mysql_query($sqllead_unt_up,$link);
        }
      }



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

      // echo $sqlstage;die();

      mysql_query($sqlstage,$link);

      echo true;
      }else{
        echo false;
      }

}

echo $sqlstage;

?>