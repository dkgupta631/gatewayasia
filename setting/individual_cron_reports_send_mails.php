<?php require_once __DIR__ . '/../php_compat.php';
    include('../config.php');

    session_start();

    $all_reports = array('Visitors Reports', 'Asset Reports', 'Unit Status Reports', 'Contract Expiry Reports', 'Unit History Reports', 'Unit Maintenance Reports', 'Occupancy Reports', 'Collection Reports', 'Over Due Reports', 'Revenue Reports', 'Deposit Reports', 'Employee Target Reports', 'Contract Reports', 'Revenue Contract Reports', 'Invoice Detail Reports', 'Collection Summary Reports', 'Invoice Reports', 'Deposit Collection Report', 'Occupancy History Report', 'Invoice Summary Reports', 'Deposit Summary Reports', 'Financial Reports', 'Access Reports', 'Notification Reports', 'Agency Commision Reports', 'Occupancy View');

    $subject='All Reports';
    $message='';
    $role_id ='';
    $role_user ='';
    $role_email ='';
    $reports ='';
    $is_active ='';
    $ind_setting_id=0;

    $visitor_report_data='';
    $asset_report_data='';
    $unit_status_report_data='';
    $contract_expiry_report_data='';
    $unit_history_report_data='';
    $unit_maintain_report_data='';
    $occupancy_report_data='';
    $collection_report_data='';
    $over_due_report_data='';
    $revenue_report_data='';
    $deposit_report_data='';
    $employee_target_report_data='';
    $contract_report_data='';
    $revenue_contract_report_data='';
    $invoice_detail_report_data='';
    $collection_summary_report_data='';
    $invoice_report_data='';
    $deposit_collection_report_data='';
    $occupancy_history_report_data='';
    $monthly_revenue_report_data='';
    $invoice_summary_report_data='';
    $deposit_summary_report_data='';
    $financial_report_data='';
    $access_report_data='';
    $notification_report_data='';
    $agency_commis_report_data='';

    $occupancy_view_data='';

    $tot_csr = 0;
    $tot_inv = 0;
    $vi_i = 1;
    $ass_i = 1;
    $usr_i = 1;
    $cer_i = 1;
    $uhr_i = 1;
    $umr_i = 1;
    $odr_i = 1;
    $cl_i = 1;
    $cls_i = 1;
    $inv_i = 1;
    $invd_i = 1;
    $rcr_i = 1;

    $inv_stas = [1,2,3];

    $visit_dta = '';
    $s_date = str_replace('-', '/', gw_date('d-m-Y'));
    $hs_date_qry=" AND v.issue_date='".$s_date."'";
    $vis_result = mysql_query("Select *,v.name as v_name,v.mobile as v_mobile,v.address as v_address,fl.floor_no as fl_floor,u.unit_no from tbl_visitor v left join tbl_add_unit u on u.uid = v.unit_id LEFT JOIN tbl_building_floor as bf ON bf.building_floor_id = v.floor_id left join tbl_add_floor fl on fl.fid = bf.floor_id LEFT JOIN tbl_add_building_info as bi ON bi.bldid = v.complex_id where v.vid IS NOT NULL".$hs_date_qry,$link);

    while($vis_row = mysql_fetch_array($vis_result)){
        $visit_dta.='<tr>
            <td style="border: 1px solid;">'.$vis_row['issue_date'].'</td>
            <td style="border: 1px solid;">'.$vis_row['v_name'].'</td>
            <td style="border: 1px solid;">'.$vis_row['v_mobile'].'</td>
            <td style="border: 1px solid;">'.$vis_row['v_address'].'</td>
            <td style="border: 1px solid;">'.$vis_row['fl_floor'].'</td>
            <td style="border: 1px solid;">'.$vis_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$vis_row['intime'].'</td>
            <td style="border: 1px solid;">'.$vis_row['outtime'].'</td>
        </tr>';

        $vi_i = gw_num($vi_i) + 1;
    }

    $visitor_report_data.='<h3>Visitors Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Name</th>
              <th style="border: 1px solid;">Mobile</th>
              <th style="border: 1px solid;">Address</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">In Time</th>
              <th style="border: 1px solid;">Out Time</th>
            </tr>
        </thead>
        <tbody>
            '.$visit_dta.'
        </tbody>
    </table>';

    $asset_dta = '';
    $ass_result = mysql_query("SELECT tbl_unit_asset.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, tbl_asset_type.asset_type as ass_type, tbl_unit_asset.contact_no as con_no, tbl_unit_asset.amount as u_amount, tbl_unit_asset.remarks as u_remarks FROM tbl_unit_asset LEFT JOIN tbl_asset_type ON tbl_asset_type.asset_type_id = tbl_unit_asset.asset_type LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_unit_asset.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_unit_asset.unit_asset_id IS NOT NULL");

    while($ass_row = mysql_fetch_array($ass_result)){
        $asset_dta.='<tr>
            <td style="border: 1px solid;">'.$ass_i.'</td>
            <td style="border: 1px solid;">'.$ass_row['complex'].'</td>
            <td style="border: 1px solid;">'.$ass_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$ass_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$ass_row['ass_type'].'</td>
            <td style="border: 1px solid;">'.$ass_row['asset_name'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($ass_row['pur_date'])).'</td>
            <td style="border: 1px solid;">'.$ass_row['pur_place'].'</td>
            <td style="border: 1px solid;">'.$ass_row['con_no'].'</td>
            <td style="border: 1px solid;">'.$ass_row['con_no'].'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$ass_row['u_amount'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.$ass_row['u_remarks'].'</td>
        </tr>';

        $ass_i = gw_num($ass_i) + 1;
    }

    $asset_report_data.='<h3>Asset Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Asset Type</th>
              <th style="border: 1px solid;">Asset Name</th>
              <th style="border: 1px solid;">Pur.Date</th>
              <th style="border: 1px solid;">Pur.Place</th>
              <th style="border: 1px solid;">Contact No</th>
              <th style="border: 1px solid;">Bill No</th>
              <th style="border: 1px solid;">Amount</th>
              <th style="border: 1px solid;">Remarks</th>
            </tr>
        </thead>
        <tbody>
            '.$asset_dta.'
        </tbody>
    </table>';

    $unit_sts_dta = '';
    $usr_result = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.history_unit = tbl_add_unit.uid WHERE tbl_add_unit.uid IS NOT NULL");

    while($usr_row = mysql_fetch_array($usr_result)){
        $usr_sts = "------";
        if($usr_row['availability_status'] == "1") {
            $usr_sts = "Available"; 
          } else if($usr_row['availability_status'] == "2") {
            $usr_sts = "Tenanted"; 
          } else if($usr_row['availability_status'] == "3") {
            $usr_sts = "OOO-"; 
          } else if($usr_row['availability_status'] == "4") {
            $usr_sts = "Reserved"; 
          } else if($usr_row['availability_status'] == "5") {
            $usr_sts = "In House"; 
          }

        $unit_sts_dta.='<tr>
            <td style="border: 1px solid;">'.$usr_i.'</td>
            <td style="border: 1px solid;">'.$usr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$usr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$usr_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$usr_sts.'</td>
        </tr>';

        $usr_i = gw_num($usr_i) + 1;
    }

    $unit_status_report_data.='<h3>Unit Status Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Status</th>
            </tr>
        </thead>
        <tbody>
            '.$unit_sts_dta.'
        </tbody>
    </table>';

    $con_exp_dta = '';
    $con_exp_hs_sdate_qry=" AND tbl_contract.contract_check_out <='".gw_date('Y-m-d')."'";
    $con_exp_result = mysql_query("SELECT tbl_contract.*, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email, tbl_call_checklist.call_checklist_id as call_chk_id, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL".$con_exp_hs_sdate_qry." Order By tbl_contract.contract_check_out ASC");

    while($con_exp_row = mysql_fetch_array($con_exp_result)){
        $now = gw_date('Y-m-d');
        $now_7 = gw_date('Y-m-d',gw_strtotime('-7 days',gw_strtotime($con_exp_row['contract_check_out'])));
        $con_exp_date = gw_date('Y-m-d',gw_strtotime($con_exp_row['contract_check_out']));

        $con_exp_no = "------";
        if(gw_rel($now , '>=',  $con_exp_row['contract_check_out'])) {
          $con_exp_no = '<span class="gj_exp_date" style="color:red;">'.$con_exp_row['contreact_ref_no'].'</span>';

          $con_exp_no.= '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
        } else {
          $con_exp_no = '<span class="gj_nexp_date">'.$con_exp_row['contreact_ref_no'].'</span>';
        }

        if(gw_num($con_exp_row['contract_extension']) == 2){
          $con_exp_no.= '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';
        }

        $con_exp_sts = "------";
        if($con_exp_row['c_status']=='1'){
          $con_exp_sts = '<span class="label label-success">Open</span>';
        }elseif($con_exp_row['c_status']=='2'){ 
          $con_exp_sts = '<span class="label label-warning">Ended</span>';
        }elseif($con_exp_row['c_status']=='3'){ 
          $con_exp_sts = '<span class="label label-danger">Closed</span>';
        }

        $con_exp_dta.='<tr>
            <td style="border: 1px solid;">'.$cer_i.'</td>
            <td style="border: 1px solid;">'.$con_exp_no.'</td>
            <td style="border: 1px solid;">'.$con_exp_row['complex'].'</td>
            <td style="border: 1px solid;">'.$con_exp_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$con_exp_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$con_exp_row['checklist_name'].'</td>
            <td style="border: 1px solid;">'.$con_exp_row['checklist_contact_no'].'</td>
            <td style="border: 1px solid;">'.$con_exp_row['checklist__email'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($con_exp_row['contract_check_out'])).'</td>
            <td style="border: 1px solid;">'.$con_exp_sts.'</td>
        </tr>';

        $cer_i = gw_num($cer_i) + 1;
    }

    $contract_expiry_report_data.='<h3>Contract Expiry Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Contract No</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Customer Name</th>
              <th style="border: 1px solid;">Customer Contact No</th>
              <th style="border: 1px solid;">Customer Email</th>
              <th style="border: 1px solid;">Period To Date</th>
              <th style="border: 1px solid;">Status</th>
            </tr>
        </thead>
        <tbody>
            '.$con_exp_dta.'
        </tbody>
    </table>';

    $unit_his_dta = '';
    $uhr_date_qry=" AND tbl_contract.contract_check_out >='".gw_date('Y-m-d')."'";
    $uhr_result = mysql_query("SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as un_name, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL".$uhr_date_qry);

    while($uhr_row = mysql_fetch_array($uhr_result)){
        $uhr_sts = "------";
        if($uhr_row['contract_status']=='0'){
          $uhr_sts = 'Inactive';
        }elseif($uhr_row['contract_status']=='1'){ 
          $uhr_sts = 'Active';
        }

        $unit_his_dta.='<tr>
            <td style="border: 1px solid;">'.$uhr_i.'</td>
            <td style="border: 1px solid;">'.$uhr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$uhr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$uhr_row['un_name'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($uhr_row['contract_checkin'])).'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($uhr_row['contract_check_out'])).'</td>
            <td style="border: 1px solid;">'.$uhr_row['checklist_name'].'</td>
            <td style="border: 1px solid;">'.$uhr_row['checklist_contact_no'].'</td>
            <td style="border: 1px solid;">'.$uhr_row['checklist__email'].'</td>
            <td style="border: 1px solid;">'.$uhr_sts.'</td>
        </tr>';

        $uhr_i = gw_num($uhr_i) + 1;
    }

    $unit_history_report_data.='<h3>Unit History Report</h3>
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
            </tr>
        </thead>
        <tbody>
            '.$unit_his_dta.'
        </tbody>
    </table>';

    $unit_mainten_dta = '';
    $umr_result = mysql_query("SELECT tbl_add_unit.*, tbl_add_owner.o_name, tbl_add_owner.o_contact, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry);

    while($umr_row = mysql_fetch_array($umr_result)){
        $unit_mainten_dta.='<tr>
            <td style="border: 1px solid;">'.$umr_i.'</td>
            <td style="border: 1px solid;">'.$umr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$umr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$umr_row['un_name'].'</td>
            <td style="border: 1px solid;">'.$umr_row['at'].'</td>
            <td style="border: 1px solid;">'.$umr_row['ssq'].'</td>
            <td style="border: 1px solid;">'.$umr_row['frn'].'</td>
            <td style="border: 1px solid;">'.$umr_row['o_name'].'</td>
            <td style="border: 1px solid;">'.$umr_row['o_contact'].'</td>
        </tr>';

        $umr_i = gw_num($umr_i) + 1;
    }

    $unit_maintain_report_data.='<h3>Unit Maintenance Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Apartment Type</th>
              <th style="border: 1px solid;">Square Meter</th>
              <th style="border: 1px solid;">Furnished</th>
              <th style="border: 1px solid;">Owner Name</th>
              <th style="border: 1px solid;">Contact No</th>
            </tr>
        </thead>
        <tbody>
            '.$unit_mainten_dta.'
        </tbody>
    </table>';

    $occp_dta = '';
    $tot_occs = 0;
    $tot_tent = 0;
    $res_arr = [];

    $occ_resl = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.status <> 0");

    while($occp_row = mysql_fetch_array($occ_resl)){
      $keyy = $occp_row['complex'];
      if(isset($res_arr[$keyy]['tots'])) {
        $res_arr[$keyy]['tots'] = gw_num($res_arr[$keyy]['tots']) + 1;
      } else {
        $res_arr[$keyy]['tots'] = 1;
      }

      if($occp_row['availability_status'] == "1") {
        if(isset($res_arr[$keyy]['avl'])) {
          $res_arr[$keyy]['avl'] = gw_num($res_arr[$keyy]['avl']) + 1;
        } else {
          $res_arr[$keyy]['avl'] = 1;
        }
      } else if($occp_row['availability_status'] == "2") {
        $tot_tent = gw_num($tot_tent) + 1;

        if(isset($res_arr[$keyy]['ten'])) {
          $res_arr[$keyy]['ten'] = gw_num($res_arr[$keyy]['ten']) + 1;
        } else {
          $res_arr[$keyy]['ten'] = 1;
        }
      } else if($occp_row['availability_status'] == "3") {
        if(isset($res_arr[$keyy]['ooo'])) {
          $res_arr[$keyy]['ooo'] = gw_num($res_arr[$keyy]['ooo']) + 1;
        } else {
          $res_arr[$keyy]['ooo'] = 1;
        }
      } else if($occp_row['availability_status'] == "4") {
        if(isset($res_arr[$keyy]['rerv'])) {
          $res_arr[$keyy]['rerv'] = gw_num($res_arr[$keyy]['rerv']) + 1;
        } else {
          $res_arr[$keyy]['rerv'] = 1;
        }
      } else if($occp_row['availability_status'] == "5") {
        if(isset($res_arr[$keyy]['inh'])) {
          $res_arr[$keyy]['inh'] = gw_num($res_arr[$keyy]['inh']) + 1;
        } else {
          $res_arr[$keyy]['inh'] = 1;
        }
      }
    }

    if(isset($res_arr) && gw_count($res_arr) != 0) {
      foreach ($res_arr as $okey => $ovalue) {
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

    $coll_dta = '';
    $tot_col_amt = 0;
    $tot_bal_amt = 0;
    $col_tots = 0;
    $col_res_arr = [];
    $coll_rlt = mysql_query("SELECT receipt.*, receipt.created_user_type as role_id, receipt.created_user as role_user, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ") AND receipt.receipt_date >='".gw_date('Y-m-d')."'");

    while($coll_row = mysql_fetch_array($coll_rlt)){
        $tot_col_amt = gw_num($tot_col_amt) + gw_num($row_qry['amount_paid']);

        $amnt = '$ 0.00';
        if(gw_rel($coll_row['amount_paid'] , '>=',  $coll_row['invoice_net_total'])) {
          $amnt = '$ 0.00';
        } else if(gw_rel($coll_row['amount_paid'] , '<',  $coll_row['invoice_net_total'])) {
            $tot_bal_amt = gw_num($tot_bal_amt) + (gw_num($row_qry['invoice_net_total']) - gw_num($row_qry['amount_paid']));
            $amnt = '$ '.gw_round((gw_num($coll_row['invoice_net_total']) - gw_num($coll_row['amount_paid'])), 2);
        } else {
            $tot_bal_amt = gw_num($tot_bal_amt) + gw_num($row_qry['invoice_net_total']);
            $amnt = '$ '.gw_round(($coll_row['invoice_net_total']), 2);
        }

        $col_tots = gw_num($col_tots) + gw_num($coll_row['amount_paid']);

        $keyy = $coll_row['receipt_payment_method'];
        $col_res_arr[$keyy][] = $coll_row; 
        if(isset($col_res_arr[$keyy]['amount_val'])) {
            $col_res_arr[$keyy]['amount_val'] = gw_num($col_res_arr[$keyy]['amount_val']) + gw_num($coll_row['amount_paid']);
        } else {
            $col_res_arr[$keyy]['amount_val'] = $coll_row['amount_paid'];
        }

        $c_role_id=$coll_row['role_id'];
        $c_role_user=$coll_row['role_user'];

        $c_role_user_name='-----';
        if(gw_num($c_role_id) == 1) {
          $c_qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$c_role_user,$link);
        } else if(gw_num($c_role_id) == 2) {
          $c_qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$c_role_user,$link);
        } else if(gw_num($c_role_id) == 3) {
          $c_qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$c_role_user,$link);
        } else if(gw_num($c_role_id) == 4) {
          $c_qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$c_role_user,$link);
        }

        if($c_role_res = mysql_fetch_array($c_qry)) {
          $c_role_user_name = $c_role_res['u_name'];
        }

        $i_sts='-----';
        if($coll_row['inv_sts'] == "1") {
          $i_sts = '<span class="gj_usr_as_label label label-danger">Unpaid</span>';
        } else if($coll_row['inv_sts'] == "2") {
          $i_sts = '<span class="gj_usr_as_label label label-success">Paid</span>';
        } else if($coll_row['inv_sts'] == "3") {
          $i_sts = '<span class="gj_usr_as_label label label-warning">Partial</span>'; 
        } else if($coll_row['inv_sts'] == "4") {
          $i_sts = '<span class="gj_usr_as_label label label-primary">Bad Dept</span>'; 
        } else if($coll_row['inv_sts'] == "5") {
          $i_sts = '<span class="gj_usr_as_label label label-danger">Void</span>';
        }

        $coll_dta.='<tr><td style="border: 1px solid;">'.$cl_i.'</td>
            <td style="border: 1px solid;">'.$coll_row['receipt_no'].'</td>
            <td style="border: 1px solid;">'.$coll_row['invoice_no'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($coll_row['receipt_date'])).'</td>
            <td style="border: 1px solid;">'.$coll_row['complex'].'</td>
            <td style="border: 1px solid;">'.$coll_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$coll_row['receipt_customer_name'].'</td>
            <td style="border: 1px solid;">'.$coll_row['receipt_payment_method'].'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$coll_row['amount_paid'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.$coll_row['receipt_remarks'].'</td>
            <td style="border: 1px solid;">'.$role_user_name.'</td>
        </tr>';

        $cl_i = gw_num($cl_i) + 1;
    }

    if(isset($col_res_arr) && gw_count($col_res_arr) != 0) {
      $coll_dta.='<tr>
        <td style="border: 1px solid;" colspan="8" align="right">Total Collection for the Day</td>
        <td style="border: 1px solid;" align="right"></td>
        <td style="border: 1px solid;" align="right" colspan="2"></td>
      </tr>';

      foreach($col_res_arr as $rsk => $rsv){
        $coll_dta.='<tr>
          <td style="border: 1px solid;" colspan="8" align="right">'.$rsk.'</td>
          <td style="border: 1px solid;" align="right"><b>$ '.gw_number_format((float)$rsv['amount_val'], 2, '.', '').'</b></td>
          <td style="border: 1px solid;" align="right" colspan="2"></td>
        </tr>';
      }

      $coll_dta.='<tr>
          <td colspan="8" align="right">Total </td>
          <td align="right"><b>$ '.gw_number_format((float)$col_tots, 2, '.', '').'</b></td>
          <td style="border: 1px solid;" align="right" colspan="2"></td>
        </tr>';
    }

    $collection_report_data.='<h3>Collection Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">S/No</th>
              <th style="border: 1px solid;">Receipt No</th>
              <th style="border: 1px solid;">Invoice No</th>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Unit #</th>
              <th style="border: 1px solid;">Tenant\'s Name</th>
              <th style="border: 1px solid;">Payment Mode</th>
              <th style="border: 1px solid;">Amount</th>
              <th style="border: 1px solid;">Remarks</th>
              <th style="border: 1px solid;">User ID</th>
            </tr>
        </thead>
        <tbody>
            '.$coll_dta.'
        </tbody>
    </table>';

    $overdue_dta = '';
    $odr_tot_val = 0;
    $odr_result = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', [1,3]) . ")");

    while($odr_row = mysql_fetch_array($odr_result)){
      $odr_tot_val = gw_num($odr_tot_val) + gw_num($odr_row['invoice_net_total']);

      $now = time();
      $dde = 0;
      $overdue_dura_gap = "-----";
      $overdue_dura_gap_det = "-----";
      if(isset($odr_row['invoice_due_date']) && $odr_row['invoice_due_date']) {
        $exp = gw_strtotime($odr_row['invoice_due_date']);
        $datediff = gw_num($now) - gw_num($exp);
        $dde = gw_round(gw_div($datediff , (60 * 60 * 24)));
        if(gw_num($dde) > 0) {
          $overdue_dura_gap = $dde."Day(s)";
        }

        if(gw_num($dde) <= 30) {
          $overdue_dura_gap_det = "<span class='gj_exp_gap  label label-success'>< = 30</span>";
        } else if(gw_num($dde) <= 60) {
          $overdue_dura_gap_det = "<span class='gj_exp_gap  label label-warning'>< = 60</span>";
        } else if(gw_num($dde) <= 120) {
          $overdue_dura_gap_det = "<span class='gj_exp_gap  label label-danger'>< = 120</span>";
        } else {
          $overdue_dura_gap_det = "<span class='gj_exp_gap  label label-primary'>> 120</span>";
        }
      } 

      $odr_stats = '------';
      if($odr_row['status'] == "1") {
        $odr_stats = '<span class="gj_usr_as_label label label-danger">Unpaid</span>'; 
      } else if($odr_row['status'] == "2") {
        $odr_stats = '<span class="gj_usr_as_label label label-success">Paid</span>';
      } else if($odr_row['status'] == "3") {
        $odr_stats = '<span class="gj_usr_as_label label label-primary">Partial</span>'; 
      } else if($odr_row['status'] == "4") {
        $odr_stats = '<span class="gj_usr_as_label label label-warning">Bad Dept</span>'; 
      } else if($odr_row['status'] == "5") {
        $odr_stats = '<span class="gj_usr_as_label label label-danger">Void</span>'; 
      }

        $overdue_dta.='<tr>
            <td style="border: 1px solid;">'.$odr_i.'</td>
            <td style="border: 1px solid;">'.$odr_row['invoice_no'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($odr_row['invoice_date'])).'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($odr_row['invoice_due_date'])).'</td>
            <td style="border: 1px solid;">'.$overdue_dura_gap.'</td>
            <td style="border: 1px solid;">'.$overdue_dura_gap_det.'</td>
            <td style="border: 1px solid;">'.$odr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$odr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$odr_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$odr_row['invoice_customer_name'].'</td>
            <td style="border: 1px solid;">'.$odr_row['invoice_customer_contact'].'</td>
            <td style="border: 1px solid;">'.$odr_stats.'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$odr_row['invoice_net_total'], 2, '.', '').'</td>
        </tr>';

        $odr_i = gw_num($odr_i) + 1;
    }

    $over_due_report_data.='<h3>Over Due Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Invoice No</th>
              <th style="border: 1px solid;">Invoice Date</th>
              <th style="border: 1px solid;">Due Date</th>
              <th style="border: 1px solid;">Over Due Duration</th>
              <th style="border: 1px solid;">Duration Gap</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Customer Name</th>
              <th style="border: 1px solid;">Customer No</th>
              <th style="border: 1px solid;">Status</th>
              <th style="border: 1px solid;">Over Due Amount</th>
            </tr>
        </thead>
        <tbody>
            '.$overdue_dta.'

            <tr>
              <td style="border: 1px solid;" colspan="12" align="right">Total Collected Amount : </td>
              <td style="border: 1px solid;"><b>$ '.gw_round($odr_tot_val, 2).'</b></td>
            </tr>
        </tbody>
    </table>';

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
    $c_result_qry = mysql_query("SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1".$hs_sdate_qry);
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
        if(gw_num($c_row_qry['contract_billing_cycle']) == 1) {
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
        } else {
          $tot_rev = gw_num($tot_rev) + gw_num($c_row_qry['monthly_contract_rent']);
        }
        
        $tot_rev_rec = gw_num($tot_rev_rec) + 1;
        
        if(isset($complex_array[$c_row_qry['complex']]) && $complex_array[$c_row_qry['complex']]) {
          if(gw_num($c_row_qry['contract_billing_cycle']) == 1) {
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
          } else {
              $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + gw_num($c_row_qry['monthly_contract_rent']);
          }

          $complex_array[$c_row_qry['complex']]['c_rec'] = gw_num($complex_array[$c_row_qry['complex']]['c_rec']) + 1;
        } else {
          if(gw_num($c_row_qry['contract_billing_cycle']) == 1) {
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
          } else {
            $complex_array[$c_row_qry['complex']]['c_amt'] = $c_row_qry['monthly_contract_rent'];
          }

          $complex_array[$c_row_qry['complex']]['c_rec'] = 1;
        }
      }

      if($c_row_qry['unit_no']) {
        if(isset($unit_array[$c_row_qry['unit_no']]) && $unit_array[$c_row_qry['unit_no']]) {
          if(gw_num($c_row_qry['contract_billing_cycle']) == 1) {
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
          } else {
              $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + gw_num($c_row_qry['monthly_contract_rent']);
          }

          $unit_array[$c_row_qry['unit_no']]['c_rec'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_rec']) + 1;
        } else {
          if(gw_num($c_row_qry['contract_billing_cycle']) == 1) {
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
          } else {
              $unit_array[$c_row_qry['unit_no']]['c_amt'] = $c_row_qry['monthly_contract_rent'];
          }

          $unit_array[$c_row_qry['unit_no']]['c_rec'] = 1;
        }
      }
    }

    $rev_hs_iss_dte_qry=" AND invoice.invoice_date <='".gw_date('Y-m-d')."' AND invoice.invoice_date >='".gw_date('Y-m-d')."'";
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

    $dep_i = 1;
    $dep_tots = 0;
    $dep_res_arr = [];
    $dep_rep_dta = '';
    $dep_iss_dte_qry=" AND tbl_contract.contract_check_out >='".gw_date('Y-m-d')."'";
    $dep_resl = mysql_query("SELECT a.*, tbl_contract.*, tbl_checklist_history.checlist_his_id, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, tbl_contract.contract_deposit, tbl_contract.deposit_return, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.contract_deposit <> 0 AND tbl_contract.contract_status = 1".$dep_iss_dte_qry);

    while($dep_row = mysql_fetch_array($dep_resl)){
      $dep_stats = '------';
      if($dep_row['contract_status']=='0'){
        $dep_stats = 'Inactive';
      }elseif($dep_row['contract_status']=='1'){ 
         $dep_stats = 'Active';
      }

      $dep_tots = gw_num($dep_tots) + gw_num($dep_row['contract_deposit']);

      $keyy = $dep_row['deposit_pay_method'];
      $dep_res_arr[$keyy][] = $dep_row; 
      if(isset($dep_res_arr[$keyy]['amount_val'])) {
          $dep_res_arr[$keyy]['amount_val'] = gw_num($dep_res_arr[$keyy]['amount_val']) + gw_num($dep_row['contract_deposit']);
      } else {
          $dep_res_arr[$keyy]['amount_val'] = $dep_row['contract_deposit'];
      }

      $dep_role_id=$dep_row['contract_created_user_type'];
      $dep_role_user=$dep_row['contract_created_by'];

      $dep_role_user_name='-----';
      if(gw_num($dep_role_id) == 1) {
        $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$dep_role_user,$link);
      } else if(gw_num($dep_role_id) == 2) {
        $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$dep_role_user,$link);
      } else if(gw_num($dep_role_id) == 3) {
        $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$dep_role_user,$link);
      } else if(gw_num($dep_role_id) == 4) {
        $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$dep_role_user,$link);
      }

      if($role_res = mysql_fetch_array($qry)) {
        $dep_role_user_name = $role_res['u_name'];
      }

        $dep_rep_dta.='<tr>
            <td style="border: 1px solid;">'.$dep_i.'</td>
            <td style="border: 1px solid;">'.$dep_row['complex'].'</td>
            <td style="border: 1px solid;">'.$dep_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['contract_check_out'])).'</td>
            <td style="border: 1px solid;">'.$dep_row['checklist_name'].'</td>
            <td style="border: 1px solid;">'.$dep_row['deposit_pay_method'].'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$dep_row['contract_deposit'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.$dep_stats.'</td>
            <td style="border: 1px solid;">'.$dep_role_user_name.'</td>
        </tr>';

        $dep_i = gw_num($dep_i) + 1;
    }

    if(isset($dep_res_arr) && gw_count($dep_res_arr) != 0) {
      $dep_rep_dta.='<tr>
        <td style="border: 1px solid;" colspan="7" align="right">Total Collection for the Day</td>
        <td style="border: 1px solid;" align="right"></td>
        <td style="border: 1px solid;" colspan="2"></td>
      </tr>';

      foreach($dep_res_arr as $rsk => $rsv){
        $dep_rep_dta.='<tr>
          <td style="border: 1px solid;" colspan="7" align="right">'.$rsk.'</td>
          <td style="border: 1px solid;" align="right"><b>$ '.gw_number_format((float)$rsv['amount_val'], 2, '.', '').'</b></td>
          <td style="border: 1px solid;" style="border: 1px solid;" colspan="2"></td>
        </tr>';
      }

      $dep_rep_dta.='<tr>
        <td style="border: 1px solid;" colspan="7" align="right">Total Deposit</td>
        <td style="border: 1px solid;" align="right"><b>$ '.gw_number_format((float)$dep_tots, 2, '.', '').'</b></td>
        <td style="border: 1px solid;" style="border: 1px solid;" colspan="2"></td>
      </tr>';
    }

    $deposit_report_data.='<h3>Deposit Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Contract From</th>
              <th style="border: 1px solid;">Contract End</th>
              <th style="border: 1px solid;">Tenant\'s Name</th>
              <th style="border: 1px solid;">Payment Mode</th>
              <th style="border: 1px solid;">Deposit</th>
              <th style="border: 1px solid;">Status</th>
              <th style="border: 1px solid;">User ID</th>
            </tr>
        </thead>
        <tbody>
            '.$dep_rep_dta.'
        </tbody>
    </table>';

    $etr_i = 1;
    $etr_dta = '';
    $etr_result = mysql_query("SELECT tbl_call_checklist.*,tbl_checklist_history.checlist_his_id, tbl_checklist_history.checklist_lead_id as checklist_lead_id, tbl_checklist_history.history_date as history_date, tbl_checklist_history.history_status as history_status, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_checklist_history.checlist_his_id IS NOT NULL");

    while($etr_row = mysql_fetch_array($etr_result)){
        $etr_contract_id = "-----";
        $etr_amount = "-----";
        if($etr_row['history_status'] == "confirmed") {
          $selectcon=mysql_query("SELECT * FROM tbl_contract where contract_booking_id='".$etr_row['checlist_his_id']."'",$link); 
          $etr_row_con = mysql_fetch_array($selectcon);
          if($etr_row_con) {
            $etr_contract_id = $etr_row_con['contreact_ref_no'];

            $etr_amount = 0;
            $selectpayment=mysql_query("SELECT a.*,b.* FROM tbl_bill_details a LEFT JOIN tbl_bills b ON b.bill_id=a.bill_id where b.conract_id='".$etr_row_con['contract_id']."' AND a.bill_detail_type='payments'",$link); 

            while($etr_paymentlist = mysql_fetch_array($selectpayment)){
              $etr_amount = gw_num($etr_amount) + gw_num($etr_paymentlist['total_amount']);
            }

            $etr_amount = gw_number_format((float)$etr_amount, 2, '.', '');
          }
        }

        $etr_dta.='<tr>
            <td style="border: 1px solid;">'.$etr_i.'</td>
            <td style="border: 1px solid;">'.$etr_row['checklist_lead_id'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($row['history_date'])).'</td>
            <td style="border: 1px solid;">'.$etr_row['checklist_name'].'</td>
            <td style="border: 1px solid;">'.$etr_row['checklist_contact_no'].'</td>
            <td style="border: 1px solid;">'.$etr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$etr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$etr_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$etr_row['history_status'].'</td>
            <td style="border: 1px solid;">'.$etr_contract_id.'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$etr_amount, 2, '.', '').'</td>
        </tr>';

        $etr_i = gw_num($etr_i) + 1;
    }

    $employee_target_report_data.='<h3>Employee Target Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Lead ID</th>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Customer Name</th>
              <th style="border: 1px solid;">Customer Contact No</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Status</th>
              <th style="border: 1px solid;">Contract ID</th>
              <th style="border: 1px solid;">Amount</th>
            </tr>
        </thead>
        <tbody>
            '.$etr_dta.'
        </tbody>
    </table>';

    $con_i = 1;
    $cont_dta = '';
    $con_result = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no,tbl_add_unit.unit_no,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_add_owner.o_name FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status='confirmed' ORDER BY tbl_checklist_history.history_date DESC");

    while($con_row = mysql_fetch_array($con_result)){
        $con_stss = '------';
        if($con_row['contract_generated_status']=='0'){
          $con_stss = '<span class="label label-danger">Contract Not generated</span>';
        }elseif($con_row['contract_generated_status']=='1'){ 

           $con_stss = '<span class="label label-success">Contract gnerated</span>';
        }

        $con_ai_stss = '------';
        if($con_row['contract_status']=='0'){
          $con_ai_stss = '<span class="label label-danger">Expired</span>';
        }elseif($con_row['contract_status']=='1'){ 

           $con_ai_stss = '<span class="label label-success">Active</span>';
        }

        $cont_dta.='<tr>
            <td style="border: 1px solid;">'.$con_i.'</td>
            <td style="border: 1px solid;">'.$con_row['contreact_ref_no'].'</td>
            <td style="border: 1px solid;">'.$con_row['checklist_lead_id'].'</td>
            <td style="border: 1px solid;">'.$con_row['complex'].'</td>
            <td style="border: 1px solid;">'.$con_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$con_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$con_row['checklist_name'].'</td>
            <td style="border: 1px solid;">'.$con_stss.'</td>
            <td style="border: 1px solid;">'.$con_row['history_type'].'</td>
            <td style="border: 1px solid;">'.$con_ai_stss.'</td>
        </tr>';

        $con_i = gw_num($con_i) + 1;
    }

    $contract_report_data.='<h3>Contract Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Contract ID</th>
              <th style="border: 1px solid;">Lead ID</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Renter</th>
              <th style="border: 1px solid;">Status</th>
              <th style="border: 1px solid;">Type</th>
              <th style="border: 1px solid;">Active/Inactive</th>
            </tr>
        </thead>
        <tbody>
            '.$cont_dta.'
        </tbody>
    </table>';

    $rcr_tots = 0;
    $rcr_dta = '';
    $rcr_result = mysql_query("SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as un_name, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1 AND tbl_contract.contract_checkin <='".gw_date('Y-m-d')."' AND tbl_contract.contract_check_out >='".gw_date('Y-m-d')."'");

    while($rcr_row = mysql_fetch_array($rcr_result)){
        $rcr_sts = "-----";
        if($rcr_row['contract_status']=='0'){
          $rcr_sts = 'Inactive';
        }elseif($rcr_row['contract_status']=='1'){ 
           $rcr_sts = 'Active';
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

        $mon_rat = '$ '.gw_number_format((float)$rcr_row['rent_value_28'], 2, '.', '');
        if(gw_num($month_d) == 28) {
          $mon_rat = '$ '.gw_number_format((float)$rcr_row['rent_value_28'], 2, '.', '');
          $rcr_tots = gw_num($rcr_tots) + gw_num($rcr_row['rent_value_28']);
        } else if(gw_num($month_d) == 29) {
          $mon_rat = '$ '.gw_number_format((float)$rcr_row['rent_value_29'], 2, '.', '');
          $rcr_tots = gw_num($rcr_tots) + gw_num($rcr_row['rent_value_29']);
        } else if(gw_num($month_d) == 31) {
          $mon_rat = '$ '.gw_number_format((float)$rcr_row['rent_value_31'], 2, '.', '');
          $rcr_tots = gw_num($rcr_tots) + gw_num($rcr_row['rent_value_31']);
        } else {
          $mon_rat = '$ '.gw_number_format((float)$rcr_row['rent_value_30'], 2, '.', '');
          $rcr_tots = gw_num($rcr_tots) + gw_num($rcr_row['rent_value_30']);
        }

        $rcr_dta.='<tr><td style="border: 1px solid;">'.$rcr_i.'</td>
            <td style="border: 1px solid;">'.$rcr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$rcr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$rcr_row['un_name'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($rcr_row['contract_checkin'])).'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($rcr_row['contract_check_out'])).'</td>
            <td style="border: 1px solid;">'.$rcr_row['checklist_name'].'</td>
            <td style="border: 1px solid;">'.$rcr_row['checklist_contact_no'].'</td>
            <td style="border: 1px solid;">'.$rcr_row['checklist__email'].'</td>
            <td style="border: 1px solid;">'.$rcr_sts.'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$rcr_row['contract_deposit'], 2, '.', '').'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$rcr_row['monthly_contract_rent'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.$mon_rat.'</td></tr>';

        $rcr_i = gw_num($rcr_i) + 1;
    }

    $revenue_contract_report_data.='<h3>Revenue Contract Report</h3>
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
              <td style="border: 1px solid;" colspan="12" align="right"> Total Revenue : </td>
              <td style="border: 1px solid;">$ '.gw_number_format((float)$rcr_tots, 2, '.', '').'</td>
            </tr>
        </tbody>
    </table>';

    $invd_tot_val = 0;
    $inv_det_dta = '';
    $invd_result = mysql_query("SELECT invoice_details.*, invoice.invoice_date, invoice.invoice_due_date, invoice.invoice_unit, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ") AND invoice.invoice_date<='".gw_date('Y-m-d')."' AND invoice.invoice_date>='".gw_date('Y-m-d')."'");

    while($invd_row = mysql_fetch_array($invd_result)){
        $invd_tot_val = gw_num($invd_tot_val) + gw_num($invd_row['invoice_item_total']);
        $iitype = "-----";
        if($invd_row['invoice_item_type'] == "Utility") {
          if($invd_row['invoice_unit']) {
            $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$invd_row['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
            while($ut_invd_rows = mysql_fetch_array($unitutilityv)){
              if(gw_eq($ut_invd_rows['unit_utility_id'] , $invd_row['invoice_item'])) {
                $iitype = $ut_invd_rows['utility_master_name'];
              }
            }
          }
        } else if($invd_row['invoice_item_type'] == "Payment") {
            $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
            while($invd_rows_pay = mysql_fetch_array($payment)){
              if(gw_eq($invd_rows_pay['payment_type_id'] , $invd_row['invoice_item'])) {
                $iitype = $invd_rows_pay['type_name'];
              }
            }
        }

        $inv_det_dta.='<tr><td style="border: 1px solid;">'.$invd_i.'</td>
            <td style="border: 1px solid;">'.$invd_row['invoice_no'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($invd_row['invoice_date'])).'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($invd_row['invoice_due_date'])).'</td>
            <td style="border: 1px solid;">'.$invd_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.$invd_row['invoice_item_type'].'</td>
            <td style="border: 1px solid;">'.$iitype.'</td>
            <td style="border: 1px solid;">'.$invd_row['invoice_item_desc'].'</td>
            <td style="border: 1px solid;">'.$invd_row['invoice_item_unit'].'</td>
            <td style="border: 1px solid;">$ '.gw_round($invd_row['invoice_item_rate'], 2).'</td>
            <td style="border: 1px solid;">$ '.gw_round($invd_row['invoice_item_total'], 2).'</td></tr>';

        $invd_i = gw_num($invd_i) + 1;
    }

    $invoice_detail_report_data.='<h3>Invoice Detail Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Invoice No</th>
              <th style="border: 1px solid;">Invoice Issue Date</th>
              <th style="border: 1px solid;">Invoice Due Date</th>
              <th style="border: 1px solid;">Unit No</th>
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

            <tr>
              <td style="border: 1px solid;" colspan="10" align="right"> Net Total : </td>
              <td style="border: 1px solid;">$ '.gw_number_format((float)$invd_tot_val, 2, '.', '').'</td>
            </tr>
        </tbody>
    </table>';

    $c_s_tot_net = 0;
    $c_s_tot_recs = 0;
    $col_s_res_arr = [];
    $coll_sum_dta = '';
    $coll_s_resl = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ") AND receipt.receipt_date='".gw_date('Y-m-d')."'");

    while($col_s_row = mysql_fetch_array($coll_s_resl)){
      $keyy = $col_s_row['receipt_payment_method'];
      // print_r($col_s_row);
      $col_s_res_arr[$keyy][] = $col_s_row; 
      if(isset($col_s_res_arr[$keyy]['amount_val'])) {
          $col_s_res_arr[$keyy]['amount_val'] = gw_num($col_s_res_arr[$keyy]['amount_val']) + gw_num($col_s_row['amount_paid']);
      } else {
          $col_s_res_arr[$keyy]['amount_val'] = $col_s_row['amount_paid'];
      }
      // $col_s_res_arr = array_values($col_s_res_arr);

      $c_s_tot_net = gw_num($c_s_tot_net) + gw_num($col_s_row['amount_paid']);
      $c_s_tot_recs = gw_num($c_s_tot_recs) + 1;        
    }

    if(isset($col_s_res_arr) && gw_count($col_s_res_arr) != 0) {
      foreach($col_s_res_arr as $c_s_rsk => $c_s_rsv){ 
        $coll_sum_dta.='<tr><td style="border: 1px solid;">'.$cls_i.'</td>
            <td style="border: 1px solid;">'.$c_s_rsk.'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y').'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$c_s_rsv['amount_val'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.(gw_count($c_s_rsv) - 1).'</td>
        </tr>';

        $cls_i = gw_num($cls_i) + 1;
      }
    }

    $collection_summary_report_data.='<h3>Collection Summary Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Payment Method</th>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Amount</th>
              <th style="border: 1px solid;">No.of Receipts</th>
            </tr>
        </thead>
        <tbody>
            '.$coll_sum_dta.'
            <tr>
              <td style="border: 1px solid;" colspan="3" align="right">Net Total :</td>
              <td style="border: 1px solid;">$ '.gw_round($c_s_tot_net, 2).'</td>
            </tr>
        </tbody>
    </table>';

    $inv_dta = '';
    $inv_tot_val = 0;
    $inv_tot_invs = 0;
    $inv_result = mysql_query("SELECT invoice.*, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ") AND invoice.invoice_date<='".gw_date('Y-m-d')."' AND invoice.invoice_date>='".gw_date('Y-m-d')."'");

    while($inv_row = mysql_fetch_array($inv_result)){
        $inv_tot_val = gw_num($inv_tot_val) + gw_num($inv_row['invoice_net_total']);
        $inv_tot_invs = gw_num($inv_tot_invs) + 1;

        $inv_receipt_td = '--------';
        $receipt_amnt = 0;
        $bal_amnt = 0;
        $recinv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$inv_row[invoice_id]'");
        while ($recinv_all_row = mysql_fetch_array($recinv_all_qry)) {
          $receipt_amnt = gw_num($receipt_amnt) + gw_num($recinv_all_row['amount_paid']);
          $inv_receipt_td = gw_number_format((float)$receipt_amnt, 2, '.', '');
        }

        $bal_amnt = gw_num($inv_row['invoice_net_total']) - gw_num($receipt_amnt);

        $pay_sts = '------';
        if($row['inv_sts'] == "1") {
          $pay_sts = '<span class="gj_usr_as_label label label-danger">Unpaid</span>';
        } else if($row['inv_sts'] == "2") {
          $pay_sts = '<span class="gj_usr_as_label label label-success">Paid</span>';
        } else if($row['inv_sts'] == "3") {
          $pay_sts = '<span class="gj_usr_as_label label label-warning">Partial</span>'; 
        } else if($row['inv_sts'] == "4") {
          $pay_sts = '<span class="gj_usr_as_label label label-primary">Bad Dept</span>'; 
        } else if($row['inv_sts'] == "5") {
          $pay_sts = '<span class="gj_usr_as_label label label-danger">Void</span>';
        }

        $inv_dta.='<tr><td style="border: 1px solid;">'.$inv_i.'</td>
            <td style="border: 1px solid;">'.$inv_row['invoice_no'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($inv_row['invoice_date'])).'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($inv_row['invoice_due_date'])).'</td>
            <td style="border: 1px solid;">'.$pay_sts.'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$inv_row['invoice_net_total'], 2, '.', '').'</td>
            <td style="border: 1px solid;">$ '.$inv_receipt_td.'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$bal_amnt, 2, '.', '').'</td>
        </tr>';

        $inv_i = gw_num($inv_i) + 1;
    }

    $invoice_report_data.='<h3>Invoice Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Invoice No</th>
              <th style="border: 1px solid;">Invoice Issue Date</th>
              <th style="border: 1px solid;">Invoice Due Date</th>
              <th style="border: 1px solid;">Payment Status</th>
              <th style="border: 1px solid;">Invoice Amount</th>
              <th style="border: 1px solid;">Receipt Amount</th>
              <th style="border: 1px solid;">Over Due Amount</th>
            </tr>
        </thead>
        <tbody>
            '.$inv_dta.'
            <tr>
              <td style="border: 1px solid;" colspan="5" align="right">Net Total :</td>
              <td style="border: 1px solid;">$ '.gw_round($inv_tot_val, 2).'</td>
              <td style="border: 1px solid;" colspan="2"></td>
            </tr>
        </tbody>
    </table>';

    $dcr_dta = '';
    $dcr_i = 1;
    $dcr_result = mysql_query("SELECT a.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.deposit_id IS NOT NULL AND a.deposit_date<='".gw_date('Y-m-d')."' AND a.deposit_date>='".gw_date('Y-m-d')."'");

    while($dcr_row = mysql_fetch_array($dcr_result)){
        $dcr_stsss = "-------";
        if(gw_num($dcr_row['c_status']) == 1) {
          $dcr_stsss = '<p class="badge badge-pill badge-success label-success gj_inv_badge">Open</p>';
        } if(gw_num($dcr_row['c_status']) == 2) {
          $dcr_stsss = '<p class="badge badge-pill badge-success label-primary gj_inv_badge">Ended</p>';
        } if(gw_num($dcr_row['c_status']) == 3) {
          $dcr_stsss = '<p class="badge badge-pill badge-success label-danger gj_inv_badge">Closed</p>';
        }

        if(gw_num($dcr_row['contract_extension']) == 2) {
          $dcr_stsss.= '<p class="badge badge-pill badge-success label-warning gj_inv_badge">Contract Terminated</p>';
        }
        
        $dcr_dta.='<tr><td style="border: 1px solid;">'.$dcr_i.'</td>
            <td style="border: 1px solid;">'.$dcr_row['contreact_ref_no'].'</td>
            <td style="border: 1px solid;">'.$dcr_stsss.'</td>
            <td style="border: 1px solid;">'.$dcr_row['complex'].'</td>
            <td style="border: 1px solid;">'.$dcr_row['flr_no'].'</td>
            <td style="border: 1px solid;">'.$dcr_row['unit_no'].'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y', gw_strtotime($dcr_row['deposit_date'])).'</td>
            <td style="border: 1px solid;">'.$dcr_row['deposit_desc'].'</td>
            <td style="border: 1px solid;">'.$dcr_row['deposit_pay_method'].'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$dcr_row['depodit_amount'], 2, '.', '').'</td>
        </tr>';

        $dcr_i = gw_num($dcr_i) + 1;
    }

    $deposit_collection_report_data.='<h3>Deposit Collection Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Contract ID</th>
              <th style="border: 1px solid;">Contract Status</th>
              <th style="border: 1px solid;">Complex</th>
              <th style="border: 1px solid;">Sub Division</th>
              <th style="border: 1px solid;">Unit</th>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Description</th>
              <th style="border: 1px solid;">Payment Method</th>
              <th style="border: 1px solid;">Amount</th>
            </tr>
        </thead>
        <tbody>
            '.$dcr_dta.'
        </tbody>
    </table>';

    $ohr_dta = '';
    $ochr_resl = mysql_query("SELECT occupancy_history.* FROM occupancy_history WHERE occupancy_history.occ_his_id IS NOT NULL");

    while($ochr_row = mysql_fetch_array($ochr_resl)){
        $ohr_dta.='<tr>
          <td>
            <p class="gj_occp_complex">
            '.$ochr_row['complex'].'
            
            <span class="gj_occp_time pull-right" style="float:right;">
              '.gw_date('d F Y', gw_strtotime($ochr_row['his_date'])).'
            </span>
          </p>

          <ul class="gj_occp_ul">
            <li>
              <p>
                <span>Total Units (Active)</span>
                <span>'.$ochr_row['total_units'].'</span>
              </p>
            </li>

            <li>
              <p>
                <span>Total Units (Available)</span>
                <span>'.$ochr_row['unit_avil'].'</span>
              </p>
            </li>

            <li>
              <p>
                <span>Total Units (Tenanted)</span>
                <span>'.$ochr_row['unit_tenan'].'</span>
              </p>
            </li>

            <li>
              <p>
                <span>Total Units (Maintenance OOO)</span>
                <span>'.$ochr_row['unit_ooo'].'</span>
              </p>
            </li>

            <li>
              <p>
                <span>Total Units (Reserved)</span>
                <span>'.$ochr_row['unit_reserve'].'</span>
              </p>
            </li>

            <li>
              <p>
                <span>Total Units (Inhouse)</span>
                <span>'.$ochr_row['unit_inh'].'</span>
              </p>
            </li>

            <li>
              <p>
                <span>Total Occupancy </span>
                <span>
                  '.gw_number_format((float)$ochr_row['total_occupan'], 2, '.', '').'% Occupancy
                </span>
              </p>
            </li>
          </ul>
          </td>
        </tr>';

        $dcr_i = gw_num($dcr_i) + 1;
    }

    $occupancy_history_report_data.='<h3>Occupancy History Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;"></th>
            </tr>
        </thead>
        <tbody>
            '.$ohr_dta.'
        </tbody>
    </table>';

    $isr_dta = '';
    $isr_res_arr = [];
    $isr_tots = 0;
    $isr_i = 1;
    $isr_result = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ") AND invoice.invoice_date<='".gw_date('Y-m-d')."' AND invoice.invoice_date>='".gw_date('Y-m-d')."'");

    while($isr_row = mysql_fetch_array($isr_result)){
        $isr_tots = gw_num($isr_tots) + gw_num($isr_row['invoice_net_total']);

        // echo $isr_row['invoice_date'].'---'.$isr_row['invoice_due_date'];
        $keyy = $isr_row['invoice_payment_method'];
        $isr_res_arr[$keyy][] = $isr_row; 
        if(isset($isr_res_arr[$keyy]['amount_val'])) {
            $isr_res_arr[$keyy]['amount_val'] = gw_num($isr_res_arr[$keyy]['amount_val']) + gw_num($isr_row['invoice_net_total']);
        } else {
            $isr_res_arr[$keyy]['amount_val'] = $isr_row['invoice_net_total'];
        }
    }

    if(isset($isr_res_arr) && gw_count($isr_res_arr) != 0) {
      foreach($isr_res_arr as $isr_sk => $isr_sv){
        $isr_dta.='<tr><td style="border: 1px solid;">'.$isr_i.'</td>
            <td style="border: 1px solid;">'.$isr_sk.'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y').'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$isr_sv['amount_val'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.(gw_count($isr_sv) - 1).'</td>
        </tr>';

        $isr_i = gw_num($isr_i) + 1;
      }
    }

    $invoice_summary_report_data.='<h3>Invoice Summary Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Payment Method</th>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Amount</th>
              <th style="border: 1px solid;">No.of Invoices</th>
            </tr>
        </thead>
        <tbody>
            '.$isr_dta.'
            <tr>
              <td style="border: 1px solid;" colspan="3" align="right">Net Total:</td>
              <td style="border: 1px solid;">$ '.gw_number_format((float)$isr_tots, 2, '.', '').'</td>
              <td style="border: 1px solid;"></td>
            </tr>
        </tbody>
    </table>';

    $dsr_dta = '';
    $dsr_res_arr = [];
    $dsr_tots = 0;
    $dsr_i = 1;
    $dsr_result = mysql_query("SELECT a.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.deposit_id IS NOT NULL AND a.deposit_date<='".gw_date('Y-m-d')."' AND a.deposit_date>='".gw_date('Y-m-d')."'");

    while($dsr_row = mysql_fetch_array($dsr_result)){
        $dsr_tots = gw_num($dsr_tots) + gw_num($dsr_row['depodit_amount']);

        // echo $dsr_row['invoice_date'].'---'.$dsr_row['invoice_due_date'];
        $keyy = $dsr_row['deposit_pay_method'];
        $dsr_res_arr[$keyy][] = $dsr_row; 
        if(isset($dsr_res_arr[$keyy]['amount_val'])) {
            $dsr_res_arr[$keyy]['amount_val'] = gw_num($dsr_res_arr[$keyy]['amount_val']) + gw_num($dsr_row['depodit_amount']);
        } else {
            $dsr_res_arr[$keyy]['amount_val'] = $dsr_row['depodit_amount'];
        }
    }

    if(isset($dsr_res_arr) && gw_count($dsr_res_arr) != 0) {
      foreach($dsr_res_arr as $dsr_sk => $dsr_sv){
        $dsr_dta.='<tr><td style="border: 1px solid;">'.$dsr_i.'</td>
            <td style="border: 1px solid;">'.$dsr_sk.'</td>
            <td style="border: 1px solid;">'.gw_date('d-m-Y').'</td>
            <td style="border: 1px solid;">$ '.gw_number_format((float)$dsr_sv['amount_val'], 2, '.', '').'</td>
            <td style="border: 1px solid;">'.(gw_count($dsr_sv) - 1).'</td>
        </tr>';

        $dsr_i = gw_num($dsr_i) + 1;
      }
    }

    $deposit_summary_report_data.='<h3>Deposit Summary Report</h3>
    <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th style="border: 1px solid;">Sl.No</th>
              <th style="border: 1px solid;">Payment Method</th>
              <th style="border: 1px solid;">Date</th>
              <th style="border: 1px solid;">Amount</th>
              <th style="border: 1px solid;">No.of Receipts</th>
            </tr>
        </thead>
        <tbody>
            '.$dsr_dta.'
            <tr>
              <td style="border: 1px solid;" colspan="3" align="right">Net Total:</td>
              <td style="border: 1px solid;">$ '.gw_number_format((float)$dsr_tots, 2, '.', '').'</td>
              <td style="border: 1px solid;"></td>
            </tr>
        </tbody>
    </table>';

    $ov_date = gw_date('Y-m-d'); 
    $ov_com_qry='';
    $avls_ststs = [0,2];
    $avls_ststs = gw_implode("','", $avls_ststs);
    $ov_week_array = [];

    $period = new DatePeriod(
        new DateTime($ov_date),
        new DateInterval('P1D'),
        6
    );

    foreach ($period as $day)
    {
        $ov_week_array[$day->format('D')] = $day->format('Y-m-d');
    }

    $all_builds[] = 'All';
    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
    while($buildrow = mysql_fetch_array($buildings)){
      gw_array_push($all_builds, $buildrow['bldid']);
    }

    if(gw_count($all_builds) != 0) {
      foreach ($all_builds as $key => $value) {
        $Occupancy_perc = [];
        $complex_name = '';
            
        if($value == "All") {
          $complex_name = 'All';
        } else {
          $ov_com_qry=" AND tbl_add_unit.building_id='".$value."'";
          $cpm_buld = mysql_query("SELECT bldid, name FROM tbl_add_building_info WHERE bldid = ".$value);
          if($cpm_buld_row = mysql_fetch_array($cpm_buld)){
            $complex_name = $cpm_buld_row['name'];
          }
        }

        $net_act_room = 0;
        $net_act_room_zz = [];

        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
          $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
          if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
            if(isset($net_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
              $net_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
              $net_act_room = gw_num($net_act_room) + 1;
            }
          }
        }

        $net_in_act_room = 0;
        $net_in_act_room_zz = [];

        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
          if(isset($net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
            $net_in_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
            $net_in_act_room = gw_num($net_in_act_room) + 1;
          }
        }

        $net_ooo_room = 0;
        $net_ooo_room_zz = [];

        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
          if(isset($net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) && $net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
            $net_ooo_room_zz[$ov_tot_rm_row['unit_id']] = 1;
            $net_ooo_room = gw_num($net_ooo_room) + 1;
          }
        }

        $gj_net_val_div1 = '<table>
            <tbody>
                <tr>
                  <td style="background-color: #5d658c !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Complex : '.$complex_name.'</div></td>
                  <td></td>
                    
                  <td style="background-color: #22b14c !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Net Active Rooms : '.$net_act_room.'</div></td>
                  <td></td>

                  <td style="background-color: #ff7f27 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Net Inactive Rooms : '.$net_in_act_room.'</div></td>
                  <td></td>

                  <td style="background-color: #00a2e8 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Net OOO : '.$net_ooo_room.'</div></td>
                  <td></td>
                </tr>
            </tbody>
        </table>';

        $net_avl_room = 0;
        $net_avl_room_zz = [];

        $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1"); 
        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
              $net_avl_room = gw_num($net_avl_room) + 1;
            }
          }
        }

        $net_ten_room = 0;
        $net_ten_room_zz = [];

        $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2"); 
        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
              $net_ten_room = gw_num($net_ten_room) + 1;
            }
          }
        }

        $net_rerv_room = 0;
        $net_rerv_room_zz = [];

        $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=4"); 
        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
              $net_rerv_room = gw_num($net_rerv_room) + 1;
            }
          }
        }

        $net_ooo_room = 0;
        $net_ooo_room_zz = [];

        $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3"); 
        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
              $net_ooo_room = gw_num($net_ooo_room) + 1;
            }
          }
        }

        $net_inh_room = 0;
        $net_inh_room_zz = [];

        $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=5"); 
        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
              $net_inh_room = gw_num($net_inh_room) + 1;
            }
          }
        }

        $gj_net_val_div2 = '<table>
            <tbody>
                <tr>
                  <td style="background-color: #b97a57 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Available : '.$net_avl_room.'</div></td>
                  <td></td>

                  <td style="background-color: #364978 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Tenanted : '.$net_ten_room.'</div></td>
                  <td></td>

                  <td style="background-color: #ed1c24 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Reserved : '.$net_rerv_room.'</div></td>
                  <td></td>

                  <td style="background-color: #00a2e8 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>OOO- : '.$net_ooo_room.'</div></td>
                  <td></td>

                  <td style="background-color: #067139 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Inhouse : '.$net_inh_room.'</div></td>
                  <td></td>
                </tr>
            </tbody>
        </table>';

        $total_rooms = 0; 
        $tot_rm_result = mysql_query("SELECT COUNT(*) FROM tbl_add_unit");
        if($tot_rm_row = mysql_fetch_array($tot_rm_result)) {
          $total_rooms = $tot_rm_row[0];
        }

        $chk_weeks = [];

        $week_head_th = '';
        $obk_rms_td = '';
        $tot_rms_td = '';
        $ina_rms_td = '';
        $ooo_rms_td = '';
        $act_rms_td = '';
        $resv_rms_td = '';
        $ten_rms_td = '';
        $inh_rms_td = '';
        $ooo_at_rms_td = '';
        $avl_rms_td = '';
        if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
          foreach ($ov_week_array as $wakey => $wavalue) {
            if(gw_eq($ov_date , $wavalue)) {
              $week_head_th.='<th style="background: #364978 !important;color: #fff !important;border: 1px solid;">
                <span>'.$wakey.'</span>
                <p style="font-size: 25px; margin-left: 10px;">'.gw_date('d', gw_strtotime($wavalue)).'</p>
              </th>';
            } else {
              $week_head_th.='<th style="border: 1px solid;" class="gj_sv_hdng">
                <span>'.$wakey.'</span>
                <p style="font-size: 25px; margin-left: 10px;">'.gw_date('d', gw_strtotime($wavalue)).'</p>
              </th>';
            }

            $ov_chk_date=gw_date('Y-m-d', gw_strtotime($wavalue));
            $ov_ctt_act_rooms = 0;
            $tt_act_rms = []; 

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
              if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                if(isset($tt_act_rms[$ov_tot_rm_row['unit_id']]) && $tt_act_rms[$ov_tot_rm_row['unit_id']]) { } else {
                  $tt_act_rms[$ov_tot_rm_row['unit_id']] = 1;
                  $ov_ctt_act_rooms = gw_num($ov_ctt_act_rooms) + 1;
                }
              }
            } 

            $ov_ctenan_rooms = 0;

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $ov_ctenan_rooms = gw_num($ov_ctenan_rooms) + 1;
                }
              }
            }

            if(gw_eq($ov_ctt_act_rooms , $ov_ctenan_rooms)) {
                $obk_rms_td.= '<td style="background: #f10710 !important;color: #fff !important; border: 1px solid;">Over Booked</td>';
            } else {
                $obk_rms_td.= '<td></td>';
            }

            $ov_total_rooms = 0;
            $tot_rms = []; 

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                $ov_total_rooms = gw_num($ov_total_rooms) + 1;
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['tots']) && $Occupancy_perc[$ov_chk_date]['tots']) {
              $Occupancy_perc[$ov_chk_date]['tots'] = gw_num($Occupancy_perc[$ov_chk_date]['tots']) + gw_num($ov_total_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['tots'] = $ov_total_rooms; 
            }

            $tot_rms_td.='<td style="border: 1px solid;">'.$ov_total_rooms.'</td>';

            $ov_ina_rooms = 0;
            $ina_a_rms = []; 

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              if(isset($ina_a_rms[$ov_tot_rm_row['unit_id']]) && $ina_a_rms[$ov_tot_rm_row['unit_id']]) { } else {
                $ina_a_rms[$ov_tot_rm_row['unit_id']] = 1;
                $ov_ina_rooms = gw_num($ov_ina_rooms) + 1;
              }
            }

            $ina_rms_td.='<td style="border: 1px solid;">'.$ov_ina_rooms.'</td>';

            $ov_ooo_rooms = 0;
            $ooo_tzot_rms = []; 

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              if(isset($ooo_tzot_rms[$ov_tot_rm_row['unit_id']]) && $ooo_tzot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                $ooo_tzot_rms[$ov_tot_rm_row['unit_id']] = 1;
                $ov_ooo_rooms = gw_num($ov_ooo_rooms) + 1;
              }
            }

            $ooo_rms_td.='<td style="border: 1px solid;">'.$ov_ooo_rooms.'</td>';

            $ov_act_tt_rooms = 0;
            $act_ztot_rms = []; 

            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
            while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
              $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
              if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                if(isset($act_ztot_rms[$ov_tot_rm_row['unit_id']]) && $act_ztot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                  $act_ztot_rms[$ov_tot_rm_row['unit_id']] = 1;
                  $ov_act_tt_rooms = gw_num($ov_act_tt_rooms) + 1;
                }
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['tt_avl']) && $Occupancy_perc[$ov_chk_date]['tt_avl']) {
              $Occupancy_perc[$ov_chk_date]['tt_avl'] = gw_num($Occupancy_perc[$ov_chk_date]['tt_avl']) + gw_num($ov_act_tt_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['tt_avl'] = $ov_act_tt_rooms; 
            }

            $act_rms_td.='<td style="border: 1px solid;">'.$ov_act_tt_rooms.'</td>';

            $ov_resv_rooms = 0;

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=4".$ov_com_qry); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $ov_resv_rooms = gw_num($ov_resv_rooms) + 1;
                }
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['resv']) && $Occupancy_perc[$ov_chk_date]['resv']) {
              $Occupancy_perc[$ov_chk_date]['resv'] = gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($ov_resv_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['resv'] = $ov_resv_rooms; 
            }

            $resv_rms_td.='<td style="border: 1px solid;">
              <span class="gj_res_sts">'.$ov_resv_rooms.'</span>
            </td>';

            $ov_tenan_rooms = 0;

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $ov_tenan_rooms = gw_num($ov_tenan_rooms) + 1;
                }
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['tenan']) && $Occupancy_perc[$ov_chk_date]['tenan']) {
              $Occupancy_perc[$ov_chk_date]['tenan'] = gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($ov_tenan_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['tenan'] = $ov_tenan_rooms; 
            }

            $ten_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
              <span class="gj_ten_sts">'.$ov_tenan_rooms.'</span>
            </td>';

            $ov_inh_rooms = 0;

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=5".$ov_com_qry); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $ov_inh_rooms = gw_num($ov_inh_rooms) + 1;
                }
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['inh']) && $Occupancy_perc[$ov_chk_date]['inh']) {
              $Occupancy_perc[$ov_chk_date]['inh'] = gw_num($Occupancy_perc[$ov_chk_date]['inh']) + gw_num($ov_inh_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['inh'] = $ov_inh_rooms; 
            }

            $inh_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
              <span class="gj_inh_sts">'.$ov_inh_rooms.'</span>
            </td>';

            $at_ov_ooo_rooms = 0;

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3".$ov_com_qry); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $at_ov_ooo_rooms = gw_num($at_ov_ooo_rooms) + 1;
                }
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['ooo']) && $Occupancy_perc[$ov_chk_date]['ooo']) {
              $Occupancy_perc[$ov_chk_date]['ooo'] = gw_num($Occupancy_perc[$ov_chk_date]['ooo']) + gw_num($at_ov_ooo_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['ooo'] = $at_ov_ooo_rooms; 
            }

            $ooo_at_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
              <span class="gj_ooo_sts">'.$at_ov_ooo_rooms.'</span>
            </td>';

            $ov_avl_rooms = 0;

            $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1".$ov_com_qry); 
            while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
              $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
              if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                  $ov_avl_rooms = gw_num($ov_avl_rooms) + 1;
                }
              }
            }

            if(isset($Occupancy_perc[$ov_chk_date]['avl']) && $Occupancy_perc[$ov_chk_date]['avl']) {
              $Occupancy_perc[$ov_chk_date]['avl'] = gw_num($Occupancy_perc[$ov_chk_date]['avl']) + gw_num($ov_avl_rooms); 
            } else {
              $Occupancy_perc[$ov_chk_date]['avl'] = $ov_avl_rooms; 
            }

            $avl_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
              <span class="gj_avl_sts">'.$ov_avl_rooms.'</span>
            </td>';

            gw_array_push($chk_weeks, $ov_chk_date);
          } 
        }

        $occup_per_td='';
        if(isset($Occupancy_perc) && gw_count($Occupancy_perc) != 0) {
          foreach ($Occupancy_perc as $opkey => $opvalue) {
            if(gw_in_array($opkey, $chk_weeks)) {
              $resv_val = 0;
              $tena_val = 0;
              $inho_val = 0;
              $oooo_val = 0;
              $avla_val = 0;
              $tota_val = 0;
              $tact_val = 0;

              if(isset($opvalue['tots']) && $opvalue['tots']) {
                $tota_val = $opvalue['tots'];
              }

              if(isset($opvalue['tt_avl']) && $opvalue['tt_avl']) {
                $tact_val = $opvalue['tt_avl'];
              }

              if(isset($opvalue['resv']) && $opvalue['resv']) {
                $resv_val = $opvalue['resv'];
              }

              if(isset($opvalue['tenan']) && $opvalue['tenan']) {
                $tena_val = $opvalue['tenan'];
              }

              if(isset($opvalue['inh']) && $opvalue['inh']) {
                $inho_val = $opvalue['inh'];
              }

              if(isset($opvalue['ooo']) && $opvalue['ooo']) {
                $oooo_val = $opvalue['ooo'];
              }

              if(isset($opvalue['avl']) && $opvalue['avl']) {
                $avla_val = $opvalue['avl'];
              }

              // $tot_occ = (($tena_val + $inho_val) / ($tota_val - $oooo_val)) * 100;
              $tot_occ = (gw_div(($tena_val) , (gw_num($tact_val) - gw_num($inho_val)))) * 100;
              $tot_occ = gw_number_format((float)$tot_occ, 2, '.', '') .'%'; 

              $occup_per_td.= '<td style="border: 1px solid;"><span class="gj_occpan">'.$tot_occ.'</span></td>';
            }
          }
        }

        $occupancy_view_data.='<p></p><div class="gj_occp_vw_sec" id="gj_occp_vw_sec">
          <h3>Occupancy View</h3>

          '.$gj_net_val_div1.'
          <p></p>
          '.$gj_net_val_div2.'
          <p></p>

          <div class="gj_sty_vw_sec">
            <table style="width: 100%; border: 1px solid;">
              <thead>
                <tr>
                  <th style="border:1px solid;background: #2b8556 !important;color: #fff !important;">
                    <span>'.gw_date('M', gw_strtotime($ov_date)).'</span>
                    <p style="font-size: 25px; margin-left: 10px;">'.gw_date('Y', gw_strtotime($ov_date)).'</p>
                  </th>
                  '.$week_head_th.'
                </tr>
              </thead>

              <tbody>
                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span></span>
                  </td>

                  '.$obk_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Total Rooms</span>
                  </td>

                  '.$tot_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Inactive Rooms</span>
                  </td>

                  '.$ina_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>OOO</span>
                  </td>

                  '.$ooo_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Active Rooms</span>
                  </td>

                  '.$act_rms_td.'
                </tr>

                <tr>
                  <td colspan="8"></td>
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Reserved</span>
                  </td>

                  '.$resv_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Tenanted</span>
                  </td>

                  '.$ten_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Inhouse</span>
                  </td>

                  '.$inh_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>OOO-</span>
                  </td>

                  '.$ooo_at_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Available Rooms</span>
                  </td>

                  '.$avl_rms_td.'
                </tr>

                <tr>
                  <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
                    <span>Occupancy %</span>
                  </td>

                  '.$occup_per_td.'
                </tr>
              </tbody>
            </table>
          </div>
        </div><p></p>';
      }
    }
  
    $result_cron = mysql_query("SELECT * from individual_cron_job_settings a WHERE is_active=1 Order By ind_setting_id ASC",$link);
    while($row_cron = mysql_fetch_array($result_cron)) {
        $mail_visitor_report_data='';
        $mail_asset_report_data='';
        $mail_unit_status_report_data='';
        $mail_contract_expiry_report_data='';
        $mail_unit_history_report_data='';
        $mail_unit_maintain_report_data='';
        $mail_occupancy_report_data='';
        $mail_collection_report_data='';
        $mail_over_due_report_data='';
        $mail_revenue_report_data='';
        $mail_deposit_report_data='';
        $mail_employee_target_report_data='';
        $mail_contract_report_data='';
        $mail_revenue_contract_report_data='';
        $mail_invoice_detail_report_data='';
        $mail_collection_summary_report_data='';
        $mail_invoice_report_data='';
        $mail_deposit_collection_report_data='';
        $mail_occupancy_history_report_data='';
        $mail_invoice_summary_report_data='';
        $mail_deposit_summary_report_data='';
        $mail_financial_report_data='';
        $mail_access_report_data='';
        $mail_notification_report_data='';
        $mail_agency_commis_report_data='';
        $mail_occupancy_view_data='';

        $role_id=$row_cron['role_id'];
        $role_user=$row_cron['role_user'];
        $reports=$row_cron['reports'];
        $is_active=$row_cron['is_active'];
        $ind_setting_id=$row_cron['ind_setting_id'];

        $role_email='';
        if(gw_num($role_id) == 1) {
          $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
        } else if(gw_num($role_id) == 2) {
          $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
        } else if(gw_num($role_id) == 3) {
          $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
        } else if(gw_num($role_id) == 4) {
          $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
        }

        if($res = mysql_fetch_array($qry)) {
          $role_email = $res['u_email'];
        }

        $reports = json_decode($reports, true);
        foreach ($reports as $arpkey => $arpvalue) {
          if($arpvalue == "Visitors Reports") {
            $mail_visitor_report_data = $visitor_report_data;
          } else if($arpvalue == "Asset Reports") {
            $mail_asset_report_data = $asset_report_data;
          } else if($arpvalue == "Unit Status Reports") {
            $mail_unit_status_report_data = $unit_status_report_data;
          } else if($arpvalue == "Contract Expiry Reports") {
            $mail_contract_expiry_report_data = $contract_expiry_report_data;
          } else if($arpvalue == "Unit History Reports") {
            $mail_unit_history_report_data = $unit_history_report_data;
          } else if($arpvalue == "Unit Maintenance Reports") {
            $mail_unit_maintain_report_data = $unit_maintain_report_data;
          } else if($arpvalue == "Occupancy Reports") {
            $mail_occupancy_report_data = $occupancy_report_data;
          } else if($arpvalue == "Collection Reports") {
            $mail_collection_report_data = $collection_report_data;
          } else if($arpvalue == "Over Due Reports") {
            $mail_over_due_report_data = $over_due_report_data;
          } else if($arpvalue == "Revenue Reports") {
            $mail_revenue_report_data = $revenue_report_data;
          } else if($arpvalue == "Deposit Reports") {
            $mail_deposit_report_data = $deposit_report_data;
          } else if($arpvalue == "Employee Target Reports") {
            $mail_employee_target_report_data = $employee_target_report_data;
          } else if($arpvalue == "Contract Reports") {
            $mail_contract_report_data = $contract_report_data;
          } else if($arpvalue == "Revenue Contract Reports") {
            $mail_revenue_contract_report_data = $revenue_contract_report_data;
          } else if($arpvalue == "Invoice Detail Reports") {
            $mail_invoice_detail_report_data = $invoice_detail_report_data;
          } else if($arpvalue == "Collection Summary Reports") {
            $mail_collection_summary_report_data = $collection_summary_report_data;
          } else if($arpvalue == "Invoice Reports") {
            $mail_invoice_report_data = $invoice_report_data;
          } else if($arpvalue == "Deposit Collection Report") {
            $mail_deposit_collection_report_data = $deposit_collection_report_data;
          } else if($arpvalue == "Occupancy History Report") {
            $mail_occupancy_history_report_data = $occupancy_history_report_data;
          } else if($arpvalue == "Invoice Summary Reports") {
            $mail_invoice_summary_report_data = $invoice_summary_report_data;
          } else if($arpvalue == "Deposit Summary Reports") {
            $mail_deposit_summary_report_data = $deposit_summary_report_data;
          } else if($arpvalue == "Financial Reports") {
            $mail_financial_report_data = $financial_report_data;
          } else if($arpvalue == "Access Reports") {
            $mail_access_report_data = $access_report_data;
          } else if($arpvalue == "Notification Reports") {
            $mail_notification_report_data = $notification_report_data;
          } else if($arpvalue == "Agency Commision Reports") {
            $mail_agency_commis_report_data = $agency_commis_report_data;
          } else if($arpvalue == "Occupancy View") {
            $mail_occupancy_view_data = $occupancy_view_data;
          }
        }

        if(isset($role_email) && $role_email) {
            $subject="All Reports";
            $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
            $headers.= "MIME-Version: 1.0\r\n";
            $logo = WEB_URL."img/286-x-98.png";

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 100%;margin: auto;position: relative;background-color: white;">
                <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                <div style="padding: 20px;background-color: white;color: black;">
                    <h2 style="color: black;margin-top: 0px;">All Reports</h2>

                    <div></div>
                    <p></p>
                    '.$mail_visitor_report_data.'
                    <p></p>
                    '.$mail_asset_report_data.'
                    <p></p>
                    '.$mail_unit_status_report_data.'
                    <p></p>
                    '.$mail_contract_expiry_report_data.'
                    <p></p>
                    '.$mail_unit_history_report_data.'
                    <p></p>
                    '.$mail_unit_maintain_report_data.'
                    <p></p>
                    '.$mail_occupancy_report_data.'
                    <p></p>
                    '.$mail_collection_report_data.'
                    <p></p>
                    '.$mail_over_due_report_data.'
                    <p></p>
                    '.$mail_revenue_report_data.'
                    <p></p>
                    '.$mail_deposit_report_data.'
                    <p></p>
                    '.$mail_employee_target_report_data.'
                    <p></p>
                    '.$mail_contract_report_data.'
                    <p></p>
                    '.$mail_revenue_contract_report_data.'
                    <p></p>
                    '.$mail_invoice_detail_report_data.'
                    <p></p>
                    '.$mail_collection_summary_report_data.'
                    <p></p>
                    '.$mail_invoice_report_data.'
                    <p></p>
                    '.$mail_deposit_collection_report_data.'
                    <p></p>
                    '.$mail_occupancy_history_report_data.'
                    <p></p>
                    '.$mail_invoice_summary_report_data.'
                    <p></p>
                    '.$mail_deposit_summary_report_data.'
                    <p></p>
                    '.$mail_financial_report_data.'
                    <p></p>
                    '.$mail_access_report_data.'
                    <p></p>
                    '.$mail_notification_report_data.'
                    <p></p>
                    '.$mail_agency_commis_report_data.'
                    <p></p>
                    '.$mail_occupancy_view_data.'
                    <p></p>

                    <p>Thanks & Regards,</p>
                    <p><a href="'.WEB_URL.'" style="color: black;">Tkpay Support Team</a></p>
                </div>
            </div>';
            // die();

            if(mail($role_email,$subject,$txt,$headers)) { 
                $sr = 1;
                echo $msg="Mail Send Successfully";
            }
        }
    }
?>


