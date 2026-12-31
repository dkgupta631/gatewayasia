<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Revenue Report'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$v_date =  "";
$month_id = "";
$xyear = "";
$button_text=$_data['submit'];

if(isset($_GET['issue_date'])){
  $v_date = $_GET['issue_date'];
}
if(isset($_GET['mid'])){
  $month_id = $_GET['mid'];
}
if(isset($_GET['xyear'])){
  $xyear = $_GET['xyear'];
}

$rep_name="<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_".gw_date('dmY')."_revenue_report.doc";

$form_url = WEB_URL . "new_reports/revenue_report.php";
?>
<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
   
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;">Revenue Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/revenue_report.php">Report</a></li>
    <li class="active">Revenue Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>reports.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Revenue Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/revenue_report.php">Revenue Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date'] && (isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date'])){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_inv_issue_date'])).' - '.gw_date('d-m-Y', gw_strtotime($_GET['srh_inv_due_date'])).'</li>';
              } else if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_inv_issue_date'])).'</li>';                
              } else if(isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_inv_due_date'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                $_GET['srh_inv_issue_date'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <div class="row">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ 
                      if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow['bldid'])){ ?>
                        <option selected value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                      <?php } else { ?>
                        <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                      <?php } ?>
                  <?php
                    }
                    ?>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                      <div class=" table-form-inp">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="srh_inv_issue_date">Date :</label>

            <input type="date" id="srh_inv_issue_date" name="srh_inv_issue_date" value="<?php if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){ echo $_GET['srh_inv_issue_date']; } ?>" class="gj_srh_inv_issue_date form-control">
          </div>
                </div>
            </div>
          
          
        

          

          <!-- <div class="form-group">
            <label for="unitselect">Unit Profile :</label>
            <select id="srh_unit_profile" name="srh_unit_profile" class="gj_srh_unit_profile form-control">
                <option value="">All</option>
                <option value="">Select Unit Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ 
                    if(isset($_GET['srh_unit_profile']) && gw_eq($_GET['srh_unit_profile'],$u_p_row['unit_profile_id'])){ ?>
                      <option selected value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                    <?php } else { ?>
                      <option value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                    <?php } ?>
                  <?php } ?>
            </select>
          </div> -->

          

          <!-- <div class="form-group">
            <label for="srh_inv_due_date">To :</label>

            <input type="date" id="srh_inv_due_date" name="srh_inv_due_date" value="<?php if(isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date']){ echo $_GET['srh_inv_due_date']; } ?>" class="gj_srh_inv_due_date form-control">
          </div> -->

          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <div class="row" >
      <div class="col-md-12">
        <div class="gj_rev_rep_dwn_btns">
          <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

          <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

          <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a> 
        </div>
      </div>
    </div>

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_iss_dte_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $hs_oridate_qry='';
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".(int)$_GET['srh_complex']."'";
        }else{
            if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                if(!empty($_SESSION['building_id'])){
                    $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                }else{
                    $hs_clx_qry = (int)$_SESSION['login_type'] == 1 ? " AND (" . get_complex_query('tbl_add_building_info') . ")" : " AND tbl_add_building_info.bldid=0"; // developers see all their complexes when none is chosen (2026-12-25)
                }
            }
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        /*if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date'] && (isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date'])){
          $s_date = date("Y-m-d", strtotime($_GET['srh_inv_issue_date']));
          $e_date = date("Y-m-d", strtotime($_GET['srh_inv_due_date']));

          $hs_iss_dte_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_check_out >='".$e_date."'";
          // $hs_iss_dte_qry=" AND tbl_contract.contract_check_out BETWEEN '" . $s_date . "' AND  '" . $e_date . "'";
        } else if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){
          $s_date = date("Y-m-d", strtotime($_GET['srh_inv_issue_date']));
          // $hs_iss_dte_qry=" AND tbl_contract.contract_checkin ='".$s_date."'";
          $hs_iss_dte_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_check_out >='".$s_date."'";
        } else if(isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date']){
          $e_date = date("Y-m-d", strtotime($_GET['srh_inv_due_date']));
          // $hs_iss_dte_qry=" AND tbl_contract.contract_check_out ='".$e_date."'";
          $hs_iss_dte_qry=" AND tbl_contract.contract_checkin <='".$e_date."' AND tbl_contract.contract_check_out >='".$e_date."'";
        }*/

        if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){
          $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_inv_issue_date']));
          $hs_oridate_qry=" AND other_revenues.revenue_date <='".$s_date."' AND other_revenues.revenue_date >='".$s_date."'";

          $hs_iss_dte_qry=" AND invoice_details.invoice_item_date <='".$s_date."' AND invoice_details.invoice_item_date >='".$s_date."'";
          // $hs_iss_dte_qry=" AND invoice.invoice_date <='".$s_date."' AND invoice.invoice_date >='".$s_date."'";
          // $hs_iss_dte_qry=" AND invoice.invoice_due_date >='".$s_date."'";
          $hs_sdate_qry=" AND contract_billing.billing_from <='".$s_date."' AND contract_billing.billing_to >='".$s_date."'";
          // $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_check_out >='".$s_date."'";
          // $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_checkin >='".$s_date."'";
        }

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

        
        $c_result_qry = mysql_query("SELECT tbl_contract.*, contract_billing.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM contract_billing LEFT JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry.$hs_unt_pfl_qry);
        
        // echo "SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry;die();
        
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
          } else if(isset($c_row_qry['billing_from']) && $c_row_qry['billing_from']) {
            $month = gw_date('m', gw_strtotime($c_row_qry['billing_from']));
          }

          if($c_row_qry['complex']) {
            if(gw_num($c_row_qry['billing_daily_rate']) == 2) {
              if(gw_num($month) == 2) {
                if(gw_num($leep) == 1) {
                  $month_d = 29;
                  $tot_rev = gw_num($tot_rev) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/29);
                } else {
                  $month_d = 28;
                  $tot_rev = gw_num($tot_rev) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/28);
                }
              } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                $month_d = 31;
                $tot_rev = gw_num($tot_rev) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/31);
              } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                $month_d = 30;
                $tot_rev = gw_num($tot_rev) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/30);
              } 
            } else {
              $tot_rev = gw_num($tot_rev) + gw_num($c_row_qry['billing_monthly_contract_rent']);
            }
            
            $tot_rev_rec = gw_num($tot_rev_rec) + 1;
            
            if(isset($complex_array[$c_row_qry['complex']]) && $complex_array[$c_row_qry['complex']]) {
              if(gw_num($c_row_qry['billing_daily_rate']) == 2) {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/29);
                  } else {
                    $month_d = 28;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/28);
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/31);
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/30);
                }
              } else {
                  $complex_array[$c_row_qry['complex']]['c_amt'] = gw_num($complex_array[$c_row_qry['complex']]['c_amt']) + gw_num($c_row_qry['billing_monthly_contract_rent']);
              }

              $complex_array[$c_row_qry['complex']]['c_rec'] = gw_num($complex_array[$c_row_qry['complex']]['c_rec']) + 1;
            } else {
              if(gw_num($c_row_qry['billing_daily_rate']) == 2) {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/29);
                  } else {
                    $month_d = 28;
                    $complex_array[$c_row_qry['complex']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/28);
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/31);
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $complex_array[$c_row_qry['complex']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/30);
                }
              } else {
                $complex_array[$c_row_qry['complex']]['c_amt'] = $c_row_qry['billing_monthly_contract_rent'];
              }

              $complex_array[$c_row_qry['complex']]['c_rec'] = 1;
            }
          }

          if($c_row_qry['unit_no']) {
            if(isset($unit_array[$c_row_qry['unit_no']]) && $unit_array[$c_row_qry['unit_no']]) {
              if(gw_num($c_row_qry['billing_daily_rate']) == 2) {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/29);
                  } else {
                    $month_d = 28;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/28);
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/31);
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + (gw_num($c_row_qry['billing_monthly_contract_rent'])/30);
                }
              } else {
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_amt']) + gw_num($c_row_qry['billing_monthly_contract_rent']);
              }

              $unit_array[$c_row_qry['unit_no']]['c_rec'] = gw_num($unit_array[$c_row_qry['unit_no']]['c_rec']) + 1;
            } else {
              if(gw_num($c_row_qry['billing_daily_rate']) == 2) {
                if(gw_num($month) == 2) {
                  if(gw_num($leep) == 1) {
                    $month_d = 29;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/29);
                  } else {
                    $month_d = 28;
                    $unit_array[$c_row_qry['unit_no']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/28);
                  }
                } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                  $month_d = 31;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/31);
                } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                  $month_d = 30;
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = (gw_num($c_row_qry['billing_monthly_contract_rent'])/30);
                }
              } else {
                  $unit_array[$c_row_qry['unit_no']]['c_amt'] = $c_row_qry['billing_monthly_contract_rent'];
              }

              $unit_array[$c_row_qry['unit_no']]['c_rec'] = 1;
            }
          }
        }

        $result_qry = mysql_query("SELECT invoice.*, invoice_details.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice.invoice_id = invoice_details.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = invoice.deal_id LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_iss_dte_qry.$hs_unt_pfl_qry);
        while($row_res = mysql_fetch_array($result_qry)) { 
          /*$leep = 0;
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

          if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']) {
            $month = date('m', strtotime($_GET['srh_inv_issue_date']));
          } else if(isset($row_res['invoice_due_date']) && $row_res['invoice_due_date']) {
            $month = date('m', strtotime($row_res['invoice_due_date']));
          }

          if($row_res['contract_billing_cycle']==3) {
            $tot_crev = $tot_crev + $row_res['monthly_contract_rent'];
          } else {
            if($month == 2) {
              if($leep == 1) {
                $month_d = 29;
                $tot_crev = $tot_crev + $row_res['rent_value_29'];
              } else {
                $month_d = 28;
                $tot_crev = $tot_crev + $row_res['rent_value_28'];
              }
            } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
              $month_d = 31;
              $tot_crev = $tot_crev + $row_res['rent_value_31'];
            } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
              $month_d = 30;
              $tot_crev = $tot_crev + $row_res['rent_value_30'];
            }
          }*/

          $tot_irev = gw_num($tot_irev) + gw_num($row_res['invoice_item_total']);

          $Item_get = 1;
          $Item_name='';
          if($row_res['invoice_item_type'] == "Utility") {
              if($row_res['invoice_unit']) {
                  $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row_res['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$row_res['invoice_item']."'",$link);
                  if($ut_rows = mysql_fetch_array($unitutilityv)){
                      $Item_name = $ut_rows['utility_master_name'];
                  }
              }
          } else if($row_res['invoice_item_type'] == "Payment") {
              // $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.show_report = 1 AND tbl_payment_types.payment_type_id=".$row_res['invoice_item'],$link);
              $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id=".$row_res['invoice_item'],$link);
              if($rows_pay = mysql_fetch_array($payment)){
                  $Item_name = $rows_pay['type_name'];
                  $Item_get = $rows_pay['show_report'];
              }
          }

          /*if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
            $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
            $res_arr[$Item_name]['amt'] = $res_arr[$Item_name]['amt'] + $row_res['invoice_item_total'];
            $res_arr[$Item_name]['no_inv'] = $res_arr[$Item_name]['no_inv'] + 1;
          } else {
            $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
            $res_arr[$Item_name]['amt'] = $row_res['invoice_item_total'];
            $res_arr[$Item_name]['no_inv'] = 1;
          }*/

          if(isset($complex_array[$row_res['complex']]) && $complex_array[$row_res['complex']]) {
            $complex_array[$row_res['complex']]['amt'] = gw_num($complex_array[$row_res['complex']]['amt']) + gw_num($row_res['invoice_item_total']);
            $complex_array[$row_res['complex']]['no_inv'] = gw_num($complex_array[$row_res['complex']]['no_inv']) + 1;
            /*if($row_res['contract_billing_cycle']==3) {
              $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_30'];
              }
            }*/
          } else {
            $complex_array[$row_res['complex']]['amt'] = $row_res['invoice_item_total'];
            $complex_array[$row_res['complex']]['no_inv'] = 1;

            /*if($row_res['contract_billing_cycle']==3) {
              $complex_array[$row_res['complex']]['c_amt'] = $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_30'];
              }
            }*/
          }

          if(isset($unit_array[$row_res['unit_no']]) && $unit_array[$row_res['unit_no']]) {
            $unit_array[$row_res['unit_no']]['amt'] = gw_num($unit_array[$row_res['unit_no']]['amt']) + gw_num($row_res['invoice_item_total']);
            $unit_array[$row_res['unit_no']]['no_inv'] = gw_num($unit_array[$row_res['unit_no']]['no_inv']) + 1;

            /*if($row_res['contract_billing_cycle']==3) {
              $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_30'];
              }
            }*/
          } else {
            $unit_array[$row_res['unit_no']]['amt'] = $row_res['invoice_item_total'];
            $unit_array[$row_res['unit_no']]['no_inv'] = 1;

            /*if($row_res['contract_billing_cycle']==3) {
              $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_30'];
              }
            }*/
          }

          /*if(isset($res_array[$row_res['contreact_ref_no']])) {
            $res_array[$row_res['contreact_ref_no']]['deposit'] = $res_array[$row_res['contreact_ref_no']]['deposit'] + $row_res['contract_deposit'];
            $res_array[$row_res['contreact_ref_no']]['rent'] = $res_array[$row_res['contreact_ref_no']]['rent'] + $row_res['monthly_contract_rent'];
          } else {
            $res_array[$row_res['contreact_ref_no']]['deposit'] = $row_res['contract_deposit'];
            $res_array[$row_res['contreact_ref_no']]['rent'] = $row_res['monthly_contract_rent'];
          }*/

          /*if($Item_name == "Rental Fee") {
            $rental = $rental + $row_res['invoice_item_total'];
            $rental_inv_no = $rental_inv_no + 1;
          } else if($Item_name == "Deposit") {
            $tot_dep = $tot_dep + $row_res['invoice_item_total'];
            $tot_dep_inv_no = $tot_dep_inv_no + 1;
          } else if($Item_name == "Security deposit") {
            $sec_dep = $sec_dep + $row_res['invoice_item_total'];
            $sec_dep_inv_no = $sec_dep_inv_no + 1;
          } else {
            if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $res_arr[$Item_name]['amt'] + $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = $res_arr[$Item_name]['no_inv'] + 1;
            } else {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = 1;
            }
            
            $tot = $tot + $row_res['invoice_item_total'];
            $tot_inv_rev = $tot_inv_rev + $row_res['invoice_item_total'];
            $tot_inv_no = $tot_inv_no + 1;
          }*/

          if(gw_num($Item_get) == 1) {
            if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = gw_num($res_arr[$Item_name]['amt']) + gw_num($row_res['invoice_item_total']);
              $res_arr[$Item_name]['no_inv'] = gw_num($res_arr[$Item_name]['no_inv']) + 1;
            } else {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = 1;
            }
            
            $tot = gw_num($tot) + gw_num($row_res['invoice_item_total']);
            $tot_inv_rev = gw_num($tot_inv_rev) + gw_num($row_res['invoice_item_total']);
            $tot_inv_no = gw_num($tot_inv_no) + 1;
          }

          $net_tot = gw_num($net_tot) + gw_num($row_res['invoice_item_total']);
          $net_tot_inv_no = gw_num($net_tot_inv_no) + 1;
        }

        $tot_orevi = 0;
        $tot_orevi_no = 0;
        $ori_arr = [];
        $ori_result_qry = mysql_query("SELECT other_revenues.*, other_revenues_details.* FROM other_revenues_details LEFT JOIN other_revenues ON other_revenues.revenue_id = other_revenues_details.revenue_id WHERE other_revenues.revenue_id IS NOT NULL AND other_revenues.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_oridate_qry);
        while($ori_row = mysql_fetch_array($ori_result_qry)) { 
          $tot_orevi = gw_num($tot_orevi) + gw_num($ori_row['revenue_item_total']);
          $tot_orevi_no = gw_num($tot_orevi_no) + 1;

          $or_Item_name=$ori_row['revenue_item'];          

          if(isset($ori_arr[$or_Item_name]) && $ori_arr[$or_Item_name]) {
            $ori_arr[$or_Item_name]['amt'] = gw_num($ori_arr[$or_Item_name]['amt']) + gw_num($ori_row['revenue_item_total']);
            $ori_arr[$or_Item_name]['no_inv'] = gw_num($ori_arr[$or_Item_name]['no_inv']) + 1;
          } else {
            $ori_arr[$or_Item_name]['amt'] = $ori_row['revenue_item_total'];
            $ori_arr[$or_Item_name]['no_inv'] = 1;
          }
        }

        $net_tot_rev = gw_num($tot_inv_rev) + gw_num($tot_rev) + gw_num($tot_orevi);
        // $net_tot_rev = $tot_irev + $tot_rev;
        $tot_con_rev = (gw_num($net_tot) + gw_num($net_tot_inv_no)) - gw_num($tot_dep) - gw_num($sec_dep) - gw_num($rental);

        // print_r($res_arr);die();
        
        // echo "SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE invoice.invoice_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry;die();

      ?>

      <div class="row">
        <div class="col-md-12">
          <div class="gj_rev_rep_dwn_btns">
            <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

            <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

            <!-- <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a>  -->
          </div>
        </div>
      </div>

      <div class="gj_recrep_sec" id="gj_recrep_sec">
        <p class="gj_main_title"></p>

        <div class="row gj_recrep_addit_sec" >
          <div class="col-md-12">
            <div class="gj_recrep_sec_compl input-main" style="box-shadow:none !important; ">
              <h4 class="gj_recrep_title" style="color:#fff !important; ">Contract Revenue</h4>
              <div class="gj_rep_inv_data_div">
                <ul class="gj_rev_repc_ul">
                <?php if(isset($complex_array) && gw_count($complex_array) != 0) {
                  foreach ($complex_array as $ckey => $cvalue) { ?>
                    <li><?php echo $ckey; ?> - <?php echo $cvalue['c_rec']; ?> Contract : <b>$ <?php echo gw_number_format((float)$cvalue['c_amt'], 2, '.', ','); ?></b></li>
                  <?php } ?>

                    <li>Total - <?php echo $tot_rev_rec; ?> Contract : <b>$ <?php echo gw_number_format((float)$tot_rev, 2, '.', ','); ?></b></li>
                <?php } ?>
                </ul>
              </div>

              <div class="gj_rev_oth_div">
                <h4 class="gj_recrep_title" style="color:#fff !important; ">Other Revenue</h4>
                <div class="gj_rep_inv_data_div">
                  <ul class="gj_rev_repc_ul">
                  <?php if(isset($res_arr) && gw_count($res_arr) != 0) {
                    foreach ($res_arr as $tdkey => $tdvalue) { ?>
                      <li><?php echo $tdkey; ?> - <b>$ <?php echo gw_number_format((float)$tdvalue['amt'], 2, '.', ','); ?></b></li>
                    <?php } ?>

                    <li>Total - <?php echo $tot_inv_no; ?> Records : <b>$ <?php echo gw_number_format((float)$tot_inv_rev, 2, '.', ','); ?></b></li>
                  <?php } ?>
                  </ul>
                </div>
              </div>

              <div class="gj_rev_oth_div">
                <h4 class="gj_recrep_title" style="color:#fff !important; ">Other Bills Revenue</h4>
                <div class="gj_rep_inv_data_div">
                  <ul class="gj_rev_repc_ul">
                  <?php if(isset($ori_arr) && gw_count($ori_arr) != 0) {
                    foreach ($ori_arr as $orkey => $orvalue) { ?>
                      <li><?php echo $orkey; ?> - <b>$ <?php echo gw_number_format((float)$orvalue['amt'], 2, '.', ','); ?></b></li>
                    <?php } ?>

                    <li>Total - <?php echo $tot_orevi_no; ?> Records : <b>$ <?php echo gw_number_format((float)$tot_orevi, 2, '.', ','); ?></b></li>
                  <?php } ?>
                  </ul>
                </div>
              </div>
            </div>

            <?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ ?>
              <div class="gj_recrep_sec_unit">
                <div class="gj_rep_inv_data_div">
                  <h4 class="gj_recrep_title">Contract Revenue</h4>
                  <ul class="gj_rev_repc_ul">
                    <?php if(isset($unit_array) && gw_count($unit_array) != 0) {
                      foreach ($unit_array as $ukey => $uvalue) { ?>
                      <li><?php echo $ukey; ?> - <?php echo $cvalue['c_rec']; ?> Contract : <b>$ <?php echo gw_number_format((float)$cvalue['c_amt'], 2, '.', ','); ?></b></li>
                      <?php } ?>

                      <li>Total - <?php echo $tot_rev_rec; ?> Contract : <b>$ <?php echo gw_number_format((float)$tot_rev, 2, '.', ','); ?></b></li>
                    <?php } ?>
                  </ul>
                </div>
              </div>
            <?php } ?>

            <!-- <p class="gj_rep_rev_ctot">Total Invoice Records : <b><?php echo $net_tot_inv_no; ?></b></p> -->

            <!-- <p class="gj_rep_rev_ctot">Total Contract Revenue : <b>$ <?php echo gw_number_format((float)$tot_crev, 2, '.', ''); ?></b></p> -->

            <p class="gj_rep_rev_ctot input-main" style="box-shadow:none !important; color:#fff !important;">Total Revenue : <b>$ <?php echo gw_number_format((float)$net_tot_rev, 2, '.', ','); ?></b></p>

            <!-- <p class="gj_rep_rev_ctot">Net Total of Contract Revenue : <b>$ <?php echo gw_number_format((float)$tot_con_rev, 2, '.', ''); ?></b></p> -->
          </div>
        </div>

        <!-- <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Item Type</th>
                <th>Item</th>
                <th>Total Invoice Record</th>
                <th align="right">Amount</th>
                
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
              // $result = mysql_query("SELECT invoice_details.*, invoice.invoice_date, invoice.invoice_unit, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_edate_qry.$hs_sdate_qry);
              ?>
              <?php if(isset($res_arr) && gw_count($res_arr) != 0) {
                foreach ($res_arr as $tdkey => $tdvalue) { ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $tdvalue['i_type']; ?></td>
                      <td><?php echo $tdkey; ?></td>
                      <td><?php echo $tdvalue['no_inv']; ?></td>

                      <td align="right"><?php echo gw_number_format((float)$tdvalue['amt'], 2, '.', ''); ?></td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
                <?php } 
              } ?>
          </tbody>
        </table> -->
      </div>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_unt_qry || $hs_iss_dte_qry) {  ?>
      <?php } ?>
  </div>
</div>  
<!-- /.row -->

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });

    if($('#srh_complex').val()) {
      var buildid = $('#srh_complex').val();
      var floor = $('.gj_srh_floor_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#floorselect').html(data);
          
          if($('.gj_srh_floor_hdn').val()) {
            var floorid = $('.gj_srh_floor_hdn').val();
            var unit = $('.gj_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#unitselect').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });

  /*$(".gj_rev_repc_ul li").each(function(){
    ttttt+='</br>'+$(this).text();
  });*/
  // alert(ttttt);

  if($('.gj_rep_rev_ctot').text()) {
    // ttttt+='</br>'+$('.gj_rep_rev_ctot').text();
    bot_msg=$('.gj_rep_rev_ctot').text();
  }

  var d = gwNow(),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

  if (month.length < 2) {
      month = '0' + month;
  }

  if (day.length < 2) { 
      day = '0' + day;
  }

  var n_date = day+month+year;
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_revenue_report";

  $('.sakotable_x_gj').DataTable( {
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'csv',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'print',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'pdf',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        }
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<script>
  $('body').on('click', '.gj_recrep_print', function(event){
      $('.gj_main_title').text(ttttt);
      var printContents = document.getElementById('gj_recrep_sec').innerHTML;
      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;

      $('.gj_main_title').text('');
      /*w=window.open();
      w.document.write($('.gj_vwinv_sec').html());
      w.print();
      w.close();*/
  });

  $('body').on('click', '.gj_recrep_pdf', function(event){
    pdfgenerates();
  });

  $('body').on('click', '.gj_recrep_doc', function(event){
    exportHTML();
  });

  function pdfgenerates() {     
    $('.gj_main_title').text(ttttt);

    const doc = new jsPDF('p', 'mm', [297, 210]);

    doc.addHTML( document.getElementById("gj_recrep_sec"),function() {
        doc.save('revenue_report.pdf');
    });  

    $('.gj_main_title').text('');
  }

  function exportHTML(){
    $('.gj_main_title').text(ttttt);
     var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
          "xmlns:w='urn:schemas-microsoft-com:office:word' "+
          "xmlns='http://www.w3.org/TR/REC-html40'>"+
          "<head><meta charset='utf-8'><title>Contract</title></head><body>";
     var footer = "</body></html>";
     var sourceHTML = header+document.getElementById("gj_recrep_sec").innerHTML+footer;
     
     var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
     var fileDownload = document.createElement("a");
     document.body.appendChild(fileDownload);
     fileDownload.href = source;
     fileDownload.download = '<?php echo $rep_name; ?>';
     fileDownload.click();
     document.body.removeChild(fileDownload);
     $('.gj_main_title').text('');
  }
</script>

<?php include('../footer.php'); ?>
