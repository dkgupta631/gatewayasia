<?php require_once __DIR__ . '/../php_compat.php';
    include('../config.php');

    session_start();

    $message='';
    $collection_report='';
    $collection_summary_report='';
    $invoice_report='';
    $invoice_detail_report='';
    $revenue_contract_report='';
    $occupancy_report='';
    $revenue_report='';
    $setting_id=0;
  
    $result_cron = mysql_query("SELECT * from cron_job_settings a Order By setting_id ASC LIMIT 1",$link);
    if($row_cron = mysql_fetch_array($result_cron)){
        $message=$row_cron['message'];
        $collection_report=$row_cron['collection_report'];
        $collection_summary_report=$row_cron['collection_summary_report'];
        $invoice_report=$row_cron['invoice_report'];
        $invoice_detail_report=$row_cron['invoice_detail_report'];
        $revenue_contract_report=$row_cron['revenue_contract_report'];
        $occupancy_report=$row_cron['occupancy_report'];
        $revenue_report=$row_cron['revenue_report'];
        $setting_id=$row_cron['setting_id'];

        $collection_report_data='';
        $collection_summary_report_data='';
        $invoice_report_data='';
        $invoice_detail_report_data='';
        $revenue_contract_report_data='';
        $occupancy_report_data='';
        $revenue_report_data='';

        $tot_csr = 0;
        $tot_inv = 0;
        $cl_i = 1;
        $cls_i = 1;
        $inv_i = 1;
        $invd_i = 1;
        $rcr_i = 1;

        $tot_occs = 0;
        $tot_tent = 0;
        $occ_res_arr = [];

        if(gw_num($collection_report) == 1) {
            $coll_dta = '';
            $result = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND receipt.receipt_date='".gw_date('Y-m-d')."'");

            while($row = mysql_fetch_array($result)){
                $amnt = '$ 0.00';
                if(gw_rel($row['amount_paid'] , '>=',  $row['invoice_net_total'])) {
                  $amnt = '$ 0.00';
                } else if(gw_rel($row['amount_paid'] , '<',  $row['invoice_net_total'])) {
                    $amnt = '$ '.gw_round((gw_num($row['invoice_net_total']) - gw_num($row['amount_paid'])), 2);
                } else {
                    $amnt = '$ '.gw_round(($row['invoice_net_total']), 2);
                }

                $i_sts='-----';
                if($row['inv_sts'] == "1") {
                  $i_sts = '<span class="gj_usr_as_label label label-danger">Unpaid</span>';
                } else if($row['inv_sts'] == "2") {
                  $i_sts = '<span class="gj_usr_as_label label label-success">Paid</span>';
                } else if($row['inv_sts'] == "3") {
                  $i_sts = '<span class="gj_usr_as_label label label-warning">Partial</span>'; 
                } else if($row['inv_sts'] == "4") {
                  $i_sts = '<span class="gj_usr_as_label label label-primary">Bad Dept</span>'; 
                } else if($row['inv_sts'] == "5") {
                  $i_sts = '<span class="gj_usr_as_label label label-danger">Void</span>';
                }

                $coll_dta.='<tr><td style="border: 1px solid;">'.$cl_i.'</td>
                    <td style="border: 1px solid;">'.$row['receipt_no'].'</td>
                    <td style="border: 1px solid;">'.$row['invoice_no'].'</td>
                    <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['receipt_date'])).'</td>
                    <td style="border: 1px solid;">'.$row['complex'].'</td>
                    <td style="border: 1px solid;">'.$row['flr_no'].'</td>
                    <td style="border: 1px solid;">'.$row['unit_no'].'</td>
                    <td style="border: 1px solid;">'.$row['receipt_payment_method'].'</td>
                    <td style="border: 1px solid;">'.$row['receipt_remarks'].'</td>
                    <td style="border: 1px solid;">$ '.gw_round($row['amount_paid'], 2).'</td>
                    <td style="border: 1px solid;">'.$amnt.'</td>
                    <td style="border: 1px solid;">'.$i_sts.'</td></tr>';

                $cl_i = gw_num($cl_i) + 1;
            }

            $collection_report_data.='<h3>Collection Report</h3>
            <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                      <th style="border: 1px solid;">Sl.No</th>
                      <th style="border: 1px solid;">Receipt No</th>
                      <th style="border: 1px solid;">Invoice No</th>
                      <th style="border: 1px solid;">Date</th>
                      <th style="border: 1px solid;">Complex</th>
                      <th style="border: 1px solid;">Sub Division</th>
                      <th style="border: 1px solid;">Unit</th>
                      <th style="border: 1px solid;">Payment Method</th>
                      <th style="border: 1px solid;">Remarks</th>
                      <th style="border: 1px solid;">Collected Amount</th>
                      <th style="border: 1px solid;">Balance Amount</th>
                      <th style="border: 1px solid;">Invoice Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    '.$coll_dta.'
                </tbody>
            </table>';
        }

        if(gw_num($collection_summary_report) == 1) {
            $coll_sum_dta = '';
            $result = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND receipt.receipt_date='".gw_date('Y-m-d')."'");

            while($row = mysql_fetch_array($result)){
                $tot_csr = gw_num($tot_csr) + gw_num($row['amount_paid']);

                $amnt = '$ 0.00';
                if(gw_rel($row['amount_paid'] , '>=',  $row['invoice_net_total'])) {
                  $amnt = '$ 0.00';
                } else if(gw_rel($row['amount_paid'] , '<',  $row['invoice_net_total'])) {
                    $amnt = '$ '.gw_round((gw_num($row['invoice_net_total']) - gw_num($row['amount_paid'])), 2);
                } else {
                    $amnt = '$ '.gw_round(($row['invoice_net_total']), 2);
                }

                $i_sts='-----';
                if($row['inv_sts'] == "1") {
                  $i_sts = '<span class="gj_usr_as_label label label-danger">Unpaid</span>';
                } else if($row['inv_sts'] == "2") {
                  $i_sts = '<span class="gj_usr_as_label label label-success">Paid</span>';
                } else if($row['inv_sts'] == "3") {
                  $i_sts = '<span class="gj_usr_as_label label label-warning">Partial</span>'; 
                } else if($row['inv_sts'] == "4") {
                  $i_sts = '<span class="gj_usr_as_label label label-primary">Bad Dept</span>'; 
                } else if($row['inv_sts'] == "5") {
                  $i_sts = '<span class="gj_usr_as_label label label-danger">Void</span>';
                }

                $coll_sum_dta.='<tr><td style="border: 1px solid;">'.$cls_i.'</td>
                    <td style="border: 1px solid;">'.$row['receipt_no'].'</td>
                    <td style="border: 1px solid;">'.$row['invoice_no'].'</td>
                    <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['receipt_date'])).'</td>
                    <td style="border: 1px solid;">'.$row['complex'].'</td>
                    <td style="border: 1px solid;">'.$row['flr_no'].'</td>
                    <td style="border: 1px solid;">'.$row['unit_no'].'</td>
                    <td style="border: 1px solid;">'.$row['receipt_payment_method'].'</td>
                    <td style="border: 1px solid;">'.$row['receipt_remarks'].'</td>
                    <td style="border: 1px solid;">$ '.gw_round($row['amount_paid'], 2).'</td>
                    <td style="border: 1px solid;">'.$amnt.'</td>
                    <td style="border: 1px solid;">'.$i_sts.'</td></tr>';

                $cls_i = gw_num($cls_i) + 1;
            }

            $collection_summary_report_data.='<h3>Collection Summary Report</h3>
            <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                      <th style="border: 1px solid;">Sl.No</th>
                      <th style="border: 1px solid;">Receipt No</th>
                      <th style="border: 1px solid;">Invoice No</th>
                      <th style="border: 1px solid;">Date</th>
                      <th style="border: 1px solid;">Complex</th>
                      <th style="border: 1px solid;">Sub Division</th>
                      <th style="border: 1px solid;">Unit</th>
                      <th style="border: 1px solid;">Payment Method</th>
                      <th style="border: 1px solid;">Remarks</th>
                      <th style="border: 1px solid;">Collected Amount</th>
                      <th style="border: 1px solid;">Balance Amount</th>
                      <th style="border: 1px solid;">Invoice Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    '.$coll_sum_dta.'
                    <tr>
                      <td colspan="9" align="right">Net Total :</td>
                      <td style="border: 1px solid;">$ '.gw_round($tot_csr, 2).'</td>
                    </tr>
                </tbody>
            </table>';
        }

        if(gw_num($invoice_report) == 1) {
            $inv_dta = '';
            $result = mysql_query("SELECT invoice_details.*, invoice.invoice_date, invoice.invoice_payment_method, invoice.invoice_unit, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.invoice_date='".gw_date('Y-m-d')."'");

            while($row = mysql_fetch_array($result)){
                $tot_inv = gw_num($tot_inv) + gw_num($row['invoice_item_total']);

                $iitype = "-----";
                if($row['invoice_item_type'] == "Utility") {
                  if($row['invoice_unit']) {
                    $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                    while($ut_rows = mysql_fetch_array($unitutilityv)){
                      if(gw_eq($ut_rows['unit_utility_id'] , $row['invoice_item'])) {
                        $iitype = $ut_rows['utility_master_name'];
                      }
                    }
                  }
                } else if($row['invoice_item_type'] == "Payment") {
                    $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
                    while($rows_pay = mysql_fetch_array($payment)){
                      if(gw_eq($rows_pay['payment_type_id'] , $row['invoice_item'])) {
                        $iitype = $rows_pay['type_name'];
                      }
                    }
                }

                $inv_dta.='<tr><td style="border: 1px solid;">'.$inv_i.'</td>
                    <td style="border: 1px solid;">'.$row['invoice_no'].'</td>
                    <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['invoice_date'])).'</td>
                    <td style="border: 1px solid;">'.$row['invoice_payment_method'].'</td>
                    <td style="border: 1px solid;">'.$row['invoice_item_type'].'</td>
                    <td style="border: 1px solid;">'.$iitype.'</td>
                    <td style="border: 1px solid;">'.$row['invoice_item_desc'].'</td>
                    <td style="border: 1px solid;">'.$row['invoice_item_unit'].'</td>
                    <td style="border: 1px solid;">$ '.gw_round($row['invoice_item_rate'], 2).'</td>
                    <td style="border: 1px solid;">$ '.gw_round($row['invoice_item_total'], 2).'</td></tr>';

                $inv_i = gw_num($inv_i) + 1;
            }

            $invoice_report_data.='<h3>Invoice Report</h3>
            <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                      <th style="border: 1px solid;">Sl.No</th>
                      <th style="border: 1px solid;">Invoice No</th>
                      <th style="border: 1px solid;">Invoice Date</th>
                      <th style="border: 1px solid;">Payment Method</th>
                      <th style="border: 1px solid;">Item Type</th>
                      <th style="border: 1px solid;">Item</th>
                      <th style="border: 1px solid;">Description</th>
                      <th style="border: 1px solid;">Units</th>
                      <th style="border: 1px solid;">Rate</th>
                      <th style="border: 1px solid;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    '.$inv_dta.'
                    <tr>
                      <td colspan="9" align="right">Net Total :</td>
                      <td style="border: 1px solid;">$ '.gw_round($tot_inv, 2).'</td>
                    </tr>
                </tbody>
            </table>';
        }

        if(gw_num($invoice_detail_report) == 1) {
            $inv_det_dta = '';
            $result = mysql_query("SELECT invoice_details.*, invoice.invoice_payment_method, invoice.invoice_date, invoice.invoice_unit, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.invoice_date='".gw_date('Y-m-d')."'");

            while($row = mysql_fetch_array($result)){
                $iitype = "-----";
                if($row['invoice_item_type'] == "Utility") {
                  if($row['invoice_unit']) {
                    $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                    while($ut_rows = mysql_fetch_array($unitutilityv)){
                      if(gw_eq($ut_rows['unit_utility_id'] , $row['invoice_item'])) {
                        $iitype = $ut_rows['utility_master_name'];
                      }
                    }
                  }
                } else if($row['invoice_item_type'] == "Payment") {
                    $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
                    while($rows_pay = mysql_fetch_array($payment)){
                      if(gw_eq($rows_pay['payment_type_id'] , $row['invoice_item'])) {
                        $iitype = $rows_pay['type_name'];
                      }
                    }
                }

                $inv_det_dta.='<tr><td style="border: 1px solid;">'.$invd_i.'</td>
                    <td style="border: 1px solid;">'.$row['invoice_no'].'</td>
                    <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['invoice_date'])).'</td>
                    <td style="border: 1px solid;">'.$row['invoice_item_type'].'</td>
                    <td style="border: 1px solid;">'.$iitype.'</td>
                    <td style="border: 1px solid;">'.$row['invoice_item_desc'].'</td>
                    <td style="border: 1px solid;">'.$row['invoice_item_unit'].'</td>
                    <td style="border: 1px solid;">$ '.gw_round($row['invoice_item_rate'], 2).'</td>
                    <td style="border: 1px solid;">$ '.gw_round($row['invoice_item_total'], 2).'</td></tr>';

                $invd_i = gw_num($invd_i) + 1;
            }

            $invoice_detail_report_data.='<h3>Invoice Detail Report</h3>
            <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                      <th style="border: 1px solid;">Sl.No</th>
                      <th style="border: 1px solid;">Invoice No</th>
                      <th style="border: 1px solid;">Invoice Date</th>
                      <th style="border: 1px solid;">Item Type</th>
                      <th style="border: 1px solid;">Item</th>
                      <th style="border: 1px solid;">Description</th>
                      <th style="border: 1px solid;">Units</th>
                      <th style="border: 1px solid;">Rate</th>
                      <th style="border: 1px solid;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    '.$inv_det_dta.'
                </tbody>
            </table>';
        }

        $tot_rev_cons = 0;
        if(gw_num($revenue_contract_report) == 1) {
            $rcr_dta = '';
            $result = mysql_query("SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as un_name, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.contract_checkin <='".gw_date('Y-m-d')."' AND tbl_contract.contract_check_out >='".gw_date('Y-m-d')."'");

            while($row = mysql_fetch_array($result)){
                $c_sts = "-----";
                if($row['contract_status']=='0'){
                  $c_sts = 'Inactive';
                }elseif($row['contract_status']=='1'){ 
                   $c_sts = 'Active';
                }

                $leep = 0;
                  $my_year = gw_date('Y');
                  if (gw_num($my_year) % 400 == 0) {
                    $leep = 1;
                  } else {
                    if (gw_num($my_year) % 4 == 0) {
                      $leep = 1;
                    } else if (gw_num($my_year) % 100 == 0) {
                      $leep = 0;
                    } else {
                      $leep = 0;
                    }
                  }

                  $month_d = 30;
                  $month = 6;

                $month = gw_date('m');

                if(gw_num($month) == 2) {
                    if(gw_num($leep) == 1) {
                      $month_d = 29;
                    } else {
                      $month_d = 28;
                    }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                    $month_d = 31;
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                    $month_d = 30;
                }

                $mon_rat = '$ '.$row['rent_value_28'];
                if(gw_num($month_d) == 28) {
                  $mon_rat = '$ '.$row['rent_value_28'];
                  $tot_rev_cons = gw_num($tot_rev_cons) + gw_num($row['rent_value_28']);
                } else if(gw_num($month_d) == 29) {
                  $mon_rat = '$ '.$row['rent_value_29'];
                  $tot_rev_cons = gw_num($tot_rev_cons) + gw_num($row['rent_value_29']);
                } else if(gw_num($month_d) == 31) {
                  $mon_rat = '$ '.$row['rent_value_31'];
                  $tot_rev_cons = gw_num($tot_rev_cons) + gw_num($row['rent_value_31']);
                } else {
                  $mon_rat = '$ '.$row['rent_value_30'];
                  $tot_rev_cons = gw_num($tot_rev_cons) + gw_num($row['rent_value_30']);
                }

                $rcr_dta.='<tr><td style="border: 1px solid;">'.$rcr_i.'</td>
                    <td style="border: 1px solid;">'.$row['complex'].'</td>
                    <td style="border: 1px solid;">'.$row['flr_no'].'</td>
                    <td style="border: 1px solid;">'.$row['un_name'].'</td>
                    <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).'</td>
                    <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['contract_check_out'])).'</td>
                    <td style="border: 1px solid;">'.$row['checklist_name'].'</td>
                    <td style="border: 1px solid;">'.$row['checklist_contact_no'].'</td>
                    <td style="border: 1px solid;">'.$row['checklist__email'].'</td>
                    <td style="border: 1px solid;">'.$c_sts.'</td>
                    <td style="border: 1px solid;">$ '.$row['contract_deposit'].'</td>
                    <td style="border: 1px solid;">$ '.$row['monthly_contract_rent'].'</td>
                    <td style="border: 1px solid;">'.$mon_rat.'</td></tr>';

                $rcr_i = gw_num($rcr_i) + 1;
            }

            $revenue_contract_report_data.='<h3>Revenue Contact Report</h3>
            <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                      <th style="border: 1px solid;">Sl.No</th>
                      <th style="border: 1px solid;">Complex</th>
                      <th style="border: 1px solid;">Sub Division</th>
                      <th style="border: 1px solid;">Unit</th>
                      <th style="border: 1px solid;">Period From Date</th>
                      <th style="border: 1px solid;">Period To Date</th>
                      <th style="border: 1px solid;">Customer Name</th>
                      <th style="border: 1px solid;">Customer Contact No</th>
                      <th style="border: 1px solid;">Customer Email</th>
                      <th style="border: 1px solid;">Status</th>
                      <th style="border: 1px solid;">Deposit</th>
                      <th style="border: 1px solid;">Rent</th>
                      <th style="border: 1px solid;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    '.$rcr_dta.'
                    <tr>
                      <td style="border: 1px solid;" colspan="12" align="right">Total Revenue :</td>
                      <td style="border: 1px solid;">$ '.gw_round($tot_rev_cons, 2).'</td>
                    </tr>
                </tbody>
            </table>';
        }

        if(gw_num($occupancy_report) == 1) {
          $occp_dta = '';
          $occ_resl = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid IS NOT NULL");

          while($occp_row = mysql_fetch_array($occ_resl)){
            $keyy = $occp_row['complex'];
            if(isset($occ_res_arr[$keyy]['tots'])) {
              $occ_res_arr[$keyy]['tots'] = gw_num($occ_res_arr[$keyy]['tots']) + 1;
            } else {
              $occ_res_arr[$keyy]['tots'] = 1;
            }

            if($occp_row['availability_status'] == "1") {
              if(isset($occ_res_arr[$keyy]['avl'])) {
                $occ_res_arr[$keyy]['avl'] = gw_num($occ_res_arr[$keyy]['avl']) + 1;
              } else {
                $occ_res_arr[$keyy]['avl'] = 1;
              }
            } else if($occp_row['availability_status'] == "2") {
              $tot_tent = gw_num($tot_tent) + 1;

              if(isset($occ_res_arr[$keyy]['ten'])) {
                $occ_res_arr[$keyy]['ten'] = gw_num($occ_res_arr[$keyy]['ten']) + 1;
              } else {
                $occ_res_arr[$keyy]['ten'] = 1;
              }
            } else if($occp_row['availability_status'] == "3") {
              if(isset($occ_res_arr[$keyy]['ooo'])) {
                $occ_res_arr[$keyy]['ooo'] = gw_num($occ_res_arr[$keyy]['ooo']) + 1;
              } else {
                $occ_res_arr[$keyy]['ooo'] = 1;
              }
            } else if($occp_row['availability_status'] == "4") {
              if(isset($occ_res_arr[$keyy]['rerv'])) {
                $occ_res_arr[$keyy]['rerv'] = gw_num($occ_res_arr[$keyy]['rerv']) + 1;
              } else {
                $occ_res_arr[$keyy]['rerv'] = 1;
              }
            } else if($occp_row['availability_status'] == "5") {
              if(isset($occ_res_arr[$keyy]['inh'])) {
                $occ_res_arr[$keyy]['inh'] = gw_num($occ_res_arr[$keyy]['inh']) + 1;
              } else {
                $occ_res_arr[$keyy]['inh'] = 1;
              }
            }
          }

          if(isset($occ_res_arr) && gw_count($occ_res_arr) != 0) {
            foreach ($occ_res_arr as $okey => $ovalue) {
              $acts_occp = 0;
              $avl_occp = 0;
              $ten_occp = 0;
              $ooo_occp = 0;
              $resr_occp = 0;
              $inh_occp = 0;
              if(isset($ovalue['tots']) && $ovalue['tots']){ 
                $acts_occp = $ovalue['tots']; 
              }

              if(isset($ovalue['avl']) && $ovalue['avl']){ 
                $avl_occp = $ovalue['avl']; 
              }

              if(isset($ovalue['ten']) && $ovalue['ten']){ 
                $ten_occp = $ovalue['ten']; 
              }

              if(isset($ovalue['ooo']) && $ovalue['ooo']){ 
                $ooo_occp = $ovalue['ooo']; 
              }

              if(isset($ovalue['rerv']) && $ovalue['rerv']){ 
                $resr_occp = $ovalue['rerv']; 
              }

              if(isset($ovalue['inh']) && $ovalue['inh']){ 
                $inh_occp = $ovalue['inh']; 
              }

              $tot_occ = (gw_div((gw_num($ten_occp) + gw_num($inh_occp)) , (gw_num($acts_occp) - gw_num($ooo_occp)))) * 100;

              $occp_dta.= '<tr>
                <td>
                  <p class="gj_occp_complex">'.$okey.'</p>
                  <ul class="gj_occp_ul">
                    <li>
                      <span class="gj_occp_time">'.gw_date('d F Y').'</span>
                    </li>

                    <li>
                      <p>
                        <span>Total Units (Active)</span>
                        <span>'.$acts_occp.'</span>
                      </p>
                    </li>

                    <li>
                      <p>
                        <span>Total Units (Available)</span>
                        <span>'.$avl_occp.'</span>
                      </p>
                    </li>

                    <li>
                      <p>
                        <span>Total Units (Tenanted)</span>
                        <span>'.$ten_occp.'</span>
                      </p>
                    </li>

                    <li>
                      <p>
                        <span>Total Units (Maintenance OOO)</span>
                        <span>'.$ooo_occp.'</span>
                      </p>
                    </li>

                    <li>
                      <p>
                        <span>Total Units (Reserved)</span>
                        <span>'.$resr_occp.'</span>
                      </p>
                    </li>

                    <li>
                      <p>
                        <span>Total Units (Inhouse)</span>
                        <span>'.$inh_occp.'</span>
                      </p>
                    </li>

                    <li>
                      <p>
                        <span>Total Occupancy </span>
                        <span>'.gw_number_format((float)$tot_occ, 2, '.', '').'% Occupancy</span>
                      </p>
                    </li>
                  </ul>
                </td>
              </tr>';        
            }
          }

          $occupancy_report_data.='<h3>Occupancy Report</h3>
          <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
              <tbody>
                  '.$occp_dta.'
              </tbody>
          </table>';
        } 

        if(gw_num($revenue_report) == 1) {
          $reven_dta = '';
          $res_arr = [];
          $res_array = [];
          $complex_array = [];
          $unit_array = [];
          $rental = 0;
          $rental_inv_no = 0;
          $sec_dep = 0;
          $sec_dep_inv_no = 0;
          $tot_dep = 0;
          $tot_dep_inv_no = 0;
          $tot = 0;
          $tot_inv_no = 0;
          $net_tot = 0;
          $net_tot_inv_no = 0;
          $tot_crev = 0;
          $tot_irev = 0;
          $tot_con_rev = 0;

          $inv_stas = [1,2,3];

          $net_tot_rev = 0;
          $tot_inv_rev = 0;
          $tot_rev = 0;
          $tot_rev_rec = 0;
          $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".gw_date('Y-m-d')."' AND tbl_contract.contract_check_out >='".gw_date('Y-m-d')."'";
          $c_result_qry = mysql_query("SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL".$hs_sdate_qry);
          while($c_row_qry = mysql_fetch_array($c_result_qry)){ 
            $reven_amount = 0;
            $util_amount_fix = 0;
            $util_amount = 0;
            $rent_amount = 0;

            $leep = 0;
            $my_year = gw_date('Y');
            if (gw_num($my_year) % 400 == 0) {
              $leep = 1;
            } else {
              if (gw_num($my_year) % 4 == 0) {
                $leep = 1;
              } else if (gw_num($my_year) % 100 == 0) {
                $leep = 0;
              } else {
                $leep = 0;
              }
            }

            $month_d = 30;
            $month = 6;

            if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']) {
              $month = gw_date('m', gw_strtotime($_GET['srh_inv_issue_date']));
            } else if(isset($c_row_qry['contract_checkin']) && $c_row_qry['contract_checkin']) {
              $month = gw_date('m', gw_strtotime($c_row_qry['contract_checkin']));
            }

            if($c_row_qry['complex']) {
              if(gw_num($month) == 2) {
                if(gw_num($leep) == 1) {
                  $month_d = 29;
                  $tot_rev = gw_num($tot_rev) + gw_num($c_row_qry['rent_value_29']);
                } else {
                  $month_d = 28;
                  $tot_rev = gw_num($tot_rev) + gw_num($c_row_qry['rent_value_28']);
                }
              } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                $month_d = 31;
                $tot_rev = gw_num($tot_rev) + gw_num($c_row_qry['rent_value_31']);
              } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                $month_d = 30;
                $tot_rev = gw_num($tot_rev) + gw_num($c_row_qry['rent_value_30']);
              }
              
              $tot_rev_rec = gw_num($tot_rev_rec) + 1;
              
              if(isset($complex_array[$c_row_qry['complex']]) && $complex_array[$c_row_qry['complex']]) {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + gw_num($c_row_qry['rent_value_29']);
                  } else {
                    $month_d = 28;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + gw_num($c_row_qry['rent_value_28']);
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + gw_num($c_row_qry['rent_value_31']);
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + gw_num($c_row_qry['rent_value_30']);
                }

                $complex_array[$c_row_qry['complex']]['c_rec'] = gw_num($complex_array[$c_row_qry['complex']]['c_rec']) + 1;
              } else {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_29'];
                  } else {
                    $month_d = 28;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_28'];
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_31'];
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_30'];
                }

                $complex_array[$c_row_qry['complex']]['c_rec'] = 1;
              }
            }

            if($c_row_qry['unit_no']) {
              if(isset($unit_array[$c_row_qry['unit_no']]) && $unit_array[$c_row_qry['unit_no']]) {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + gw_num($c_row_qry['rent_value_29']);
                  } else {
                    $month_d = 28;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + gw_num($c_row_qry['rent_value_28']);
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + gw_num($c_row_qry['rent_value_31']);
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + gw_num($c_row_qry['rent_value_30']);
                }

                $unit_array[$c_row_qry['unit_no']]['c_rec'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_rec']) + 1;
              } else {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = $c_row_qry['rent_value_29'];
                  } else {
                    $month_d = 28;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = $c_row_qry['rent_value_28'];
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = $c_row_qry['rent_value_31'];
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = $c_row_qry['rent_value_30'];
                }

                $unit_array[$c_row_qry['unit_no']]['c_rec'] = 1;
              }
            }
          }

          $rev_hs_iss_dte_qry=" AND invoice.invoice_date <='".$s_date."' AND invoice.invoice_date >='".$s_date."'";
          $rev_resl = mysql_query("SELECT invoice.*, invoice_details.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice.invoice_id = invoice_details.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = invoice.deal_id LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$rev_hs_iss_dte_qry);

          while($rev_row = mysql_fetch_array($rev_resl)){
            $tot_irev = gw_num($tot_irev) + gw_num($rev_row['invoice_item_total']); 

            $Item_name='';
            if($rev_row['invoice_item_type'] == "Utility") {
                if($rev_row['invoice_unit']) {
                    $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$rev_row['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$rev_row['invoice_item']."'",$link);
                    if($ut_rows = mysql_fetch_array($unitutilityv)){
                        $Item_name = $ut_rows['utility_master_name'];
                    }
                }
            } else if($rev_row['invoice_item_type'] == "Payment") {
                $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id=".$rev_row['invoice_item'],$link);
                if($rows_pay = mysql_fetch_array($payment)){
                    $Item_name = $rows_pay['type_name'];
                }
            }

            if(isset($complex_array[$rev_row['complex']]) && $complex_array[$rev_row['complex']]) {
              $complex_array[$rev_row['complex']]['amt'] = gw_num($complex_array[$rev_row['complex']]['amt']) + gw_num($rev_row['invoice_item_total']);
              $complex_array[$rev_row['complex']]['no_inv'] = gw_num($complex_array[$rev_row['complex']]['no_inv']) + 1;
            } else {
              $complex_array[$rev_row['complex']]['amt'] = $rev_row['invoice_item_total'];
              $complex_array[$rev_row['complex']]['no_inv'] = 1;
            }

            if(isset($unit_array[$rev_row['unit_no']]) && $unit_array[$rev_row['unit_no']]) {
              $unit_array[$rev_row['unit_no']]['amt'] = gw_num($unit_array[$rev_row['unit_no']]['amt']) + gw_num($rev_row['invoice_item_total']);
              $unit_array[$rev_row['unit_no']]['no_inv'] = gw_num($unit_array[$rev_row['unit_no']]['no_inv']) + 1;
            } else {
              $unit_array[$rev_row['unit_no']]['amt'] = $rev_row['invoice_item_total'];
              $unit_array[$rev_row['unit_no']]['no_inv'] = 1;
            }

            if(isset($res_array[$rev_row['contreact_ref_no']])) {
              $res_array[$rev_row['contreact_ref_no']]['deposit'] = gw_num($res_array[$rev_row['contreact_ref_no']]['deposit']) + gw_num($rev_row['contract_deposit']);
              $res_array[$rev_row['contreact_ref_no']]['rent'] = gw_num($res_array[$rev_row['contreact_ref_no']]['rent']) + gw_num($rev_row['monthly_contract_rent']);
            } else {
              $res_array[$rev_row['contreact_ref_no']]['deposit'] = $rev_row['contract_deposit'];
              $res_array[$rev_row['contreact_ref_no']]['rent'] = $rev_row['monthly_contract_rent'];
            }

            if($Item_name == "Rental Fee") {
              $rental = gw_num($rental) + gw_num($rev_row['invoice_item_total']);
              $rental_inv_no = gw_num($rental_inv_no) + 1;
            } else if($Item_name == "Deposit") {
              $tot_dep = gw_num($tot_dep) + gw_num($rev_row['invoice_item_total']);
              $tot_dep_inv_no = gw_num($tot_dep_inv_no) + 1;
            } else if($Item_name == "Security deposit") {
              $sec_dep = gw_num($sec_dep) + gw_num($rev_row['invoice_item_total']);
              $sec_dep_inv_no = gw_num($sec_dep_inv_no) + 1;
            } else {
              if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
                $res_arr[$Item_name]['i_type'] = $rev_row['invoice_item_type'];
                $res_arr[$Item_name]['amt'] = gw_num($res_arr[$Item_name]['amt']) + gw_num($rev_row['invoice_item_total']);
                $res_arr[$Item_name]['no_inv'] = gw_num($res_arr[$Item_name]['no_inv']) + 1;
              } else {
                $res_arr[$Item_name]['i_type'] = $rev_row['invoice_item_type'];
                $res_arr[$Item_name]['amt'] = $rev_row['invoice_item_total'];
                $res_arr[$Item_name]['no_inv'] = 1;
              }

              $tot = gw_num($tot) + gw_num($rev_row['invoice_item_total']);
              $tot_inv_rev = gw_num($tot_inv_rev) + gw_num($rev_row['invoice_item_total']);
              $tot_inv_no = gw_num($tot_inv_no) + 1;
            }

            $net_tot = gw_num($net_tot) + gw_num($rev_row['invoice_item_total']);
            $net_tot_inv_no = gw_num($net_tot_inv_no) + 1;
          }

          // $tot_con_rev = ($net_tot + $net_tot_inv_no) - $tot_dep - $sec_dep - $rental;
          $tot_con_rev = gw_num($tot_inv_rev) + gw_num($tot_rev);

          $rev_i= 1;
          if(isset($res_arr) && gw_count($res_arr) != 0) {
            foreach ($res_arr as $tdkey => $tdvalue) { 
              $reven_dta.='<tr>
                  <td style="border: 1px solid;">'.$rev_i.'</td>
                  <td style="border: 1px solid;">'.$tdvalue['i_type'].'</td>
                  <td style="border: 1px solid;">'.$tdkey.'</td>
                  <td style="border: 1px solid;">'.$tdvalue['no_inv'].'</td>

                  <td style="border: 1px solid;">'.gw_number_format((float)$tdvalue['amt'], 2, '.', '').'</td>
              </tr>';

              $rev_i = gw_num($rev_i) + 1;
            } 
          }

          $complex_rev_data = '';
          if(isset($complex_array) && gw_count($complex_array) != 0) {
            foreach ($complex_array as $ckey => $cvalue) {
              $complex_rev_data.='<li>'.$ckey.' - '.$cvalue['c_rec'].' Contract : <b>$ '.$cvalue['c_amt'].'</b></li>';
            }
          }

          $other_rev_data = '';
          if(isset($res_arr) && gw_count($res_arr) != 0) {
            foreach ($res_arr as $tdkey => $tdvalue) {
              $other_rev_data.='<li>'.$tdkey.' - <b>$ '.gw_number_format((float)$tdvalue['amt'], 2, '.', '').'</b></li>';
            }
          }
            

          $unit_rev_data = '';
          if(isset($unit_array) && gw_count($unit_array) != 0) {
              foreach ($unit_array as $ukey => $uvalue) {
                $unit_rev_data.= '<div class="gj_rep_inv_data_div">
                  <p class="gj_recrep_title">Unit - '.$ukey.'</p>
                  <ul class="gj_rev_repc_ul">
                    <li>'.$ukey.' - (Total Count of Record = <b>'.$uvalue['no_inv'].'</b>) = <b>$ '.gw_number_format((float)$uvalue['amt'], 2, '.', '').'</b> Total Amount</li>
                  </ul>
                </div>';
              }
            }

          $revenue_report_data.='<h3>Revenue Report</h3>
          <div class="gj_recrep_sec_compl">
            <h4 class="gj_recrep_title">Contract Revenue</h4>
            <div class="gj_rep_inv_data_div">
              <ul class="gj_rev_repc_ul">
                '.$complex_rev_data.'

                <li>Total - '.$tot_rev_rec.' Contract : <b>$ '.$tot_rev.'</b></li>
              </ul>
            </div>
          </div>

          <p></p>

          <div class="gj_rev_oth_div">
            <h4 class="gj_recrep_title">Other Revenue</h4>
            <div class="gj_rep_inv_data_div">
              <ul class="gj_rev_repc_ul">
                '.$other_rev_data.'
                <li>Total - '.$tot_inv_no.' Records : <b>$ '.$tot_inv_rev.'</b></li>
              </ul>
            </div>
          </div>
          
          <p></p>

          <p class="gj_rep_rev_ctot">Total Contract Revenue : <b>$ '.gw_number_format((float)$tot_con_rev, 2, '.', '').'</b></p>
          <p></p>';
        }
        
        $resulting = mysql_query("SELECT * from cron_report_mails a WHERE a.select_email=1 order by a.report_mail_id ASC",$link);
        while($rowcheck = mysql_fetch_array($resulting)) {
            if(isset($rowcheck['email']) && $rowcheck['email']) {

                $subject="Reports";
                $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
                $headers.= "MIME-Version: 1.0\r\n";
                $logo = WEB_URL."img/286-x-98.png";

                $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 100%;margin: auto;position: relative;background-color: white;">
                    <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                    <div style="padding: 20px;background-color: white;color: black;">
                        <h2 style="color: black;margin-top: 0px;">Reports</h2>

                        <div>'.$message.'</div>
                        <p></p>
                        '.$collection_report_data.'
                        <p></p>
                        '.$collection_summary_report_data.'
                        <p></p>
                        '.$invoice_report_data.'
                        <p></p>
                        '.$invoice_detail_report_data.'
                        <p></p>
                        '.$revenue_contract_report_data.'
                        <p></p>
                        '.$occupancy_report_data.'
                        <p></p>
                        '.$revenue_report_data.'
                        <p></p>

                        <p>Thanks & Regards,</p>
                        <p><a href="'.WEB_URL.'" style="color: black;">Tkpay Support Team</a></p>
                    </div>
                </div>';
                // die();

                if(mail($rowcheck['email'],$subject,$txt,$headers)) { 
                    $sr = 1;
                    echo $msg="Mail Send Successfully";
                }
            }
        }
    }
?>