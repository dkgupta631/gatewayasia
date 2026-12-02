<?php
  include('../config.php');

  $hs_clx_qry='';
  $hs_flr_qry='';
  $hs_unt_qry='';
  $hs_sdate_qry='';
  $hs_edate_qry='';
  $hs_unt_pfl_qry='';

  $s_ok = 0;
  $f_ok = 0;

  $s_date = date("Y-m-d");
  $hs_sdate_qry=" AND contract_billing.billing_from <='".$s_date."' AND contract_billing.billing_to >='".$s_date."'";

  $result = mysql_query("SELECT tbl_contract.*, contract_billing.*, tbl_add_building_info.name as complex, tbl_add_building_info.bldid as complex_id, tbl_building_floor.building_floor_id as sub_division_id, tbl_add_floor.floor_no as flr_no, tbl_add_unit.uid as unit_id, tbl_add_unit.unit_no as un_name, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM contract_billing LEFT JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry.$hs_unt_pfl_qry);

  while($row = mysql_fetch_array($result)){ 
    $reven_amount = 0;
    $util_amount_fix = 0;
    $util_amount = 0;
    $rent_amount = 0;

    $leep = 0;
    $my_year = date('Y');
    if ($my_year % 400 == 0) {
      $leep = 1;
    } else {
      if ($my_year % 4 == 0) {
        $leep = 1;
      } else if ($my_year % 100 == 0) {
        $leep = 0;
      } else {
        $leep = 0;
      }
    }

    $month_d = 30;
    $month = 6;

    if(isset($s_date) && $s_date) {
      $month = date('m', strtotime($s_date));
    } else {
      $month = date('m');
    }

    if($month == 2) {
      if($leep == 1) {
        $month_d = 29;
      } else {
        $month_d = 28;
      }
    } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
      $month_d = 31;
    } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
      $month_d = 30;
    }

    $result_bill = mysql_query("SELECT tbl_bills.* FROM tbl_bills WHERE tbl_bills.conract_id=".$row['contract_id']);
    while($row_bill = mysql_fetch_array($result_bill)){ 
      $rent_amount = $rent_amount + $row_bill['total_amount'];
    }

    $result_util = mysql_query("SELECT tbl_utility_contract.* FROM tbl_utility_contract WHERE tbl_utility_contract.utility_contract_ids=".$row['contract_id']);
    while($row_util = mysql_fetch_array($result_util)){ 
      $util_amount = $util_amount + $row_util['utility_contract_amount_per_unit'];
    }

    $util_amount = $util_amount + $rent_amount;


    $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
    while($utilitycrowv=mysql_fetch_array($unitutilityv)) {
      $util_amount_fix = $util_amount_fix + $utilitycrowv['unit_u_amount_per_unit'];
    }


    $reven_amount = $util_amount_fix + $util_amount + $rent_amount;
    $util_tot = $util_amount_fix + $util_amount;                   

    $now = date('Y-m-d');
    $now_7 = date('Y-m-d',strtotime('-7 days',strtotime($row['contract_check_out'])));

    $period_from_date = date('Y-m-d', strtotime($row['billing_from']));
    $period_to_date = date('Y-m-d', strtotime($row['billing_to']));

    $status = 'Inactive';
    if($row['contract_status']=='1'){ 
      $status = 'Active';
    }

    $deposit = number_format((float)$row['contract_deposit'], 2, '.', '');
    $rent = number_format((float)$row['billing_monthly_contract_rent'], 2, '.', '');

    $revenue = 0.00;
    if($row['billing_daily_rate'] == 2) {
      if($month_d == 28) {
        $revenue = number_format((float)($row['billing_monthly_contract_rent']/28), 2, '.', '');
      } else if($month_d == 29) {
        $revenue = number_format((float)($row['billing_monthly_contract_rent']/29), 2, '.', '');
      } else if($month_d == 31) {
        $revenue = number_format((float)($row['billing_monthly_contract_rent']/31), 2, '.', '');
      } else {
        $revenue = number_format((float)($row['billing_monthly_contract_rent']/30), 2, '.', '');
      }
    } else {
      $revenue = number_format((float)$row['billing_monthly_contract_rent'], 2, '.', '');
    }

    $sqlquery= "INSERT INTO revenue_contact_report_history(rcrh_date,complex_id,sub_division_id,unit_id,complex,sub_division,unit,period_from_date,period_to_date, cus_name, cus_no, cus_email, status, deposit, rent, revenue) values('$s_date','$row[complex_id]','$row[sub_division_id]','$row[unit_id]','$row[complex]','$row[flr_no]','$row[un_name]','$period_from_date','$period_to_date','$row[checklist_name]','$row[checklist_contact_no]','$row[checklist__email]','$status','$deposit','$rent','$revenue')";
    // echo $sqlquery;
    // die();
     
    $query= mysql_query($sqlquery,$link);
    if($query) {
      $last_id = mysql_insert_id(); 
      $s_ok = 1;
    } else {
      $f_ok = 1;
    }
  }

  if($s_ok == 1 && $f_ok == 0) {
    echo "Success";
  } else {
    echo "Fail";
  }
?>
