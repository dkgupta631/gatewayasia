<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Monthly Revenue Report'",$link);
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

$rep_name="<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_".gw_date('dmY')."_monthly_revenue_report.doc";

$form_url = WEB_URL . "new_reports/monthly_revenue_report.php";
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
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
    </style>

<section class="content-header">
  <h1 style="margin-left:40px;">Monthly Revenue Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/monthly_revenue_report.php">Report</a></li>
    <li class="active">Monthly Revenue Report</li>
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
        <h3 class="box-title">Monthly Revenue Report</h3>

        <div class="gj_filter_brd_crmb"  >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/monthly_revenue_report.php">Monthly Revenue Report</a></li>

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
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
          <!-- <div class="form-group">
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
          
          <div class="form-group">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <div class="form-group">
            <label for="srh_inv_issue_date">Date :</label>

            <input type="date" id="srh_inv_issue_date" name="srh_inv_issue_date" value="<?php if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){ echo $_GET['srh_inv_issue_date']; } ?>" class="gj_srh_inv_issue_date form-control">
          </div> -->

          <!-- <div class="form-group">
            <label for="srh_inv_due_date">To :</label>

            <input type="date" id="srh_inv_due_date" name="srh_inv_due_date" value="<?php if(isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date']){ echo $_GET['srh_inv_due_date']; } ?>" class="gj_srh_inv_due_date form-control">
          </div> -->

          <?php  
            $start_year = 2020;
            $end_year = 2100;
            $current_year = gw_date('Y');
            $current_month = gw_date('m');

            if(isset($_GET['srh_year']) && $_GET['srh_year']) {
              $current_year = $_GET['srh_year'];
            } else {
              $_GET['srh_year'] = $current_year;
            }

            if(isset($_GET['srh_month']) && $_GET['srh_month']) {
              $current_month = $_GET['srh_month'];
            } else {
              $_GET['srh_month'] = $current_month;
            }

            $leep = 0;
            $my_year = $current_year;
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

            $year_array = [];

            for($y=$start_year; gw_rel($y , '<=',  $end_year); $y++) {
              $year_array[] = $y;
            }

            $leep_day = 28;
            if(gw_num($leep) == 1) {
              $leep_day = 29;
            }

            $current_month_d = 28;
            if(gw_num($current_month) == 2) {
              $current_month_d = $leep_day;
            } else if(gw_num($current_month) == 1 || gw_num($current_month) == 3 || gw_num($current_month) == 5 || gw_num($current_month) == 7 || gw_num($current_month) == 8 || gw_num($current_month) == 10 || gw_num($current_month) == 12) {
              $current_month_d = 31;
            } else if(gw_num($current_month) == 4 || gw_num($current_month) == 6 || gw_num($current_month) == 9 || gw_num($current_month) == 11) {
              $current_month_d = 30;
            }

            $month_array = array(
              '01' => array(
                'm_no' => '01',
                'm_name' => 'JAN',
                'm_day' => 31,
              ),
              '02' => array(
                'm_no' => '02',
                'm_name' => 'FEB',
                'm_day' => $leep_day,
              ),
              '03' => array(
                'm_no' => '03',
                'm_name' => 'MAR',
                'm_day' => 31,
              ),
              '04' => array(
                'm_no' => '04',
                'm_name' => 'APR',
                'm_day' => 30,
              ),
              '05' => array(
                'm_no' => '05',
                'm_name' => 'MAY',
                'm_day' => 31,
              ),
              '06' => array(
                'm_no' => '06',
                'm_name' => 'JUN',
                'm_day' => 30,
              ),
              '07' => array(
                'm_no' => '07',
                'm_name' => 'JUL',
                'm_day' => 31,
              ),
              '08' => array(
                'm_no' => '08',
                'm_name' => 'AUG',
                'm_day' => 31,
              ),
              '09' => array(
                'm_no' => '09',
                'm_name' => 'SEP',
                'm_day' => 30,
              ),
              '10' => array(
                'm_no' => '10',
                'm_name' => 'OCT',
                'm_day' => 31,
              ),
              '11' => array(
                'm_no' => '11',
                'm_name' => 'NOV',
                'm_day' => '30',
              ),
              '12' => array(
                'm_no' => '12',
                'm_name' => 'DEC',
                'm_day' => 31,
              )
            );
          ?>

          <div class="col-md-5">
           <div class="table-form-inp">
                <label for="srh_year">Year :</label>
            <select id="srh_year" name="srh_year" class="gj_srh_year form-control">
                <!-- <option value="">All</option> -->
                <?php  
                  foreach ($year_array as $ykey => $yvalue) {
                    if(isset($_GET['srh_year']) && gw_eq($_GET['srh_year'] , $yvalue)) {
                      echo '<option selected value="'.$yvalue.'">'.$yvalue.'</option>';
                    } else {
                      echo '<option value="'.$yvalue.'">'.$yvalue.'</option>';
                    }
                  }
                ?>
            </select>
           </div>
          </div>

          <div class="col-md-5">
            <div class="table-form-inp">
                <label for="srh_month">Month :</label>
            <select id="srh_month" name="srh_month" class="gj_srh_month form-control">
                <!-- <option value="">All</option> -->
                <?php  
                  foreach ($month_array as $mkey => $mvalue) {
                    if(isset($_GET['srh_month']) && gw_eq($_GET['srh_month'] , $mvalue['m_no'])) {
                      echo '<option data-day="'.$mvalue['m_day'].'" selected value="'.$mvalue['m_no'].'">'.$mvalue['m_name'].'</option>';
                    } else {
                      echo '<option data-day="'.$mvalue['m_day'].'" value="'.$mvalue['m_no'].'">'.$mvalue['m_name'].'</option>';
                    }
                  }
                ?>
            </select>
            </div>
          </div>

          <!--<div class="col-md-3 gj_tot_day_div" style="display: none !important;">-->
          <!--  <label for="srh_month">Total Days : <span class="gj_tot_day_span">0</span> Days</label>-->
          <!--</div>-->

          <div class="col-md-2 gj_buton_div"  style="display:flex; justify-content:center; align-items:center; flex-direction:column;">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn" style="width:100%;  margin-top:5px;"/>

            <a class="table-form-reset-btn gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Download Word" style="width:100%; display:flex; justify-content:center;align-items:center; margin-top:5px;">Download</a> 
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <div class="row">
      <div class="col-md-12">
        <div class="gj_rev_rep_dwn_btns">
          <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

          <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

          <!-- <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a>  -->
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

        /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }*/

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

        /*if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){
          $s_date = date("Y-m-d", strtotime($_GET['srh_inv_issue_date']));
          $hs_iss_dte_qry=" AND invoice.invoice_date <='".$s_date."' AND invoice.invoice_date >='".$s_date."'";
          // $hs_iss_dte_qry=" AND invoice.invoice_due_date >='".$s_date."'";
          $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_check_out >='".$s_date."'";
        }*/

        /*if(isset($_GET['srh_month']) && $_GET['srh_month']){
          $hs_iss_dte_qry=" AND MONTH(invoice.invoice_date) = ".$_GET['srh_month'];
          $hs_sdate_qry=" AND MONTH(tbl_contract.contract_checkin) = ".$_GET['srh_month'];
          // $hs_sdate_qry=" AND MONTH(tbl_contract.contract_checkin) <= ".$_GET['srh_month'];
          // $hs_sdate_qry.=" AND MONTH(tbl_contract.contract_check_out) >= ".$_GET['srh_month'];
        }

        if(isset($_GET['srh_year']) && $_GET['srh_year']){
          $hs_iss_dte_qry.=" AND YEAR(invoice.invoice_date) = ".$_GET['srh_year'];
          $hs_sdate_qry.=" AND YEAR(tbl_contract.contract_checkin) = ".$_GET['srh_year'];
          // $hs_sdate_qry.=" AND YEAR(tbl_contract.contract_checkin) <= ".$_GET['srh_year'];
          // $hs_sdate_qry.=" AND YEAR(tbl_contract.contract_check_out) >= ".$_GET['srh_year'];
        }*/

        if((isset($_GET['srh_month']) && $_GET['srh_month']) && (isset($_GET['srh_year']) && $_GET['srh_year'])){
          $day_srh = '28';
          if(isset($month_array) && gw_count($month_array) != 0) {
            foreach ($month_array as $mkey => $mvalue) {
              if(isset($_GET['srh_month']) && gw_eq($_GET['srh_month'] , $mvalue['m_no'])) {
                $day_srh = $mvalue['m_day'];
              }
            }
          }

          $srh_my1 = $_GET['srh_year'].'-'.$_GET['srh_month'].'-01';
          $srh_my2 = $_GET['srh_year'].'-'.$_GET['srh_month'].'-'.$day_srh;

          $s_date = gw_date("Y-m-d", gw_strtotime($srh_my1));
          $e_date = gw_date("Y-m-d", gw_strtotime($srh_my2));
          // $hs_iss_dte_qry=" AND invoice.invoice_date <='".$s_date."' AND invoice.invoice_date >='".$e_date."'";
          $hs_sdate_qry=" AND contract_billing.billing_from <='".$e_date."' AND contract_billing.billing_to >='".$e_date."'";
          // $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$e_date."' AND tbl_contract.contract_check_out >='".$e_date."'";
          // $hs_iss_dte_qry=" AND MONTH(invoice.invoice_date) = ".$_GET['srh_month'];
          // $hs_iss_dte_qry.=" AND YEAR(invoice.invoice_date) = ".$_GET['srh_year'];
          $hs_iss_dte_qry=" AND MONTH(invoice_details.invoice_item_date) = ".$_GET['srh_month'];
          $hs_iss_dte_qry.=" AND YEAR(invoice_details.invoice_item_date) = ".$_GET['srh_year'];

          $hs_oridate_qry=" AND MONTH(other_revenues.revenue_date) = ".$_GET['srh_month'];
          $hs_oridate_qry.=" AND YEAR(other_revenues.revenue_date) = ".$_GET['srh_year'];

          // $srh_my1 = $_GET['srh_year'].'-'.$_GET['srh_month'].'-01';
          // $srh_my2 = $_GET['srh_year'].'-'.$_GET['srh_month'].'-'.$day_srh;

          // $hs_sdate_qry=" AND DATE_FORMAT(tbl_contract.contract_checkin,'%Y%m') <= DATE_FORMAT('$srh_my1','%Y%m')";
          // $hs_sdate_qry.=" AND DATE_FORMAT(tbl_contract.contract_check_out,'%Y%m') >= DATE_FORMAT('$srh_my2','%Y%m')";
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

        $month_revs = [];
        $month_others = [];

        
        $c_result_qry = mysql_query("SELECT tbl_contract.*, contract_billing.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM contract_billing LEFT JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry);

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

            /*if(isset($month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]) && $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]) {
              $mon_hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$e_date."' AND tbl_contract.contract_check_out >='".$e_date."'";
              $mon_result_qry = mysql_query("SELECT tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM tbl_contract LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$mon_hs_sdate_qry.$hs_edate_qry);
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] + $c_row_qry['rent_value_29'];
                } else {
                  $month_d = 28;
                  $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] + $c_row_qry['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] + $c_row_qry['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] + $c_row_qry['rent_value_30'];
              }

              $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_rec'] = $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_rec'] + 1;
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_29'];
                } else {
                  $month_d = 28;
                  $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_amt'] = $c_row_qry['rent_value_30'];
              }

              $month_revs[$c_row_qry['contract_checkin']]['contracts'][$c_row_qry['complex']]['c_rec'] = 1;
            }*/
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

        $mon_tot_revs = [];

        for ($mi=1; gw_rel($mi , '<=',  $current_month_d); $mi++) { 
          if((isset($_GET['srh_month']) && $_GET['srh_month']) && (isset($_GET['srh_year']) && $_GET['srh_year'])){
            $srh_ym1 = $_GET['srh_year'].'-'.$_GET['srh_month'].'-01';
            $srh_ym2 = $_GET['srh_year'].'-'.$_GET['srh_month'].'-'.$mi;

            $srt_date = gw_date("Y-m-d", gw_strtotime($srh_ym1));
            $end_date = gw_date("Y-m-d", gw_strtotime($srh_ym2));
            
            $mon_hs_sdate_qry=" AND contract_billing.billing_from <='".$end_date."' AND contract_billing.billing_to >='".$end_date."'";
            $mon_result_qry = mysql_query("SELECT tbl_contract.*, contract_billing.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as unit_no, tbl_checklist_history.history_unit, tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM contract_billing LEFT JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$mon_hs_sdate_qry.$hs_edate_qry);
            while($mon_row_qry = mysql_fetch_array($mon_result_qry)){ 
              if(isset($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]) && $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]) {
                if(gw_num($mon_row_qry['billing_daily_rate']) == 2) {
                  if(gw_num($current_month_d) == 28) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = gw_num($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt']) + (gw_num($mon_row_qry['billing_monthly_contract_rent'])/28);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = gw_num($mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date]) +  (gw_num($mon_row_qry['billing_monthly_contract_rent'])/28);
                  } else if(gw_num($current_month_d) == 29) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = gw_num($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt']) + (gw_num($mon_row_qry['billing_monthly_contract_rent'])/29);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = gw_num($mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date]) +  (gw_num($mon_row_qry['billing_monthly_contract_rent'])/29);
                  } else if(gw_num($current_month_d) == 30) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = gw_num($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt']) + (gw_num($mon_row_qry['billing_monthly_contract_rent'])/30);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = gw_num($mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date]) +  (gw_num($mon_row_qry['billing_monthly_contract_rent'])/30);
                  } else if(gw_num($current_month_d) == 31) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = gw_num($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt']) + (gw_num($mon_row_qry['billing_monthly_contract_rent'])/31);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = gw_num($mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date]) +  (gw_num($mon_row_qry['billing_monthly_contract_rent'])/31);
                  }
                } else {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = gw_num($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt']) + gw_num($mon_row_qry['billing_monthly_contract_rent']);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = gw_num($mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date]) +  gw_num($mon_row_qry['billing_monthly_contract_rent']);
                }

                $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_rec'] = gw_num($month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_rec']) + 1;
              } else {
                if(gw_num($mon_row_qry['contract_billing_cycle']) == 1) {
                  if(gw_num($current_month_d) == 28) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/28);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/28);
                  } else if(gw_num($current_month_d) == 29) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/29);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/29);
                  } else if(gw_num($current_month_d) == 30) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/30);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/30);
                  } else if(gw_num($current_month_d) == 31) {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/31);

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = (gw_num($mon_row_qry['billing_monthly_contract_rent'])/31);
                  }
                } else {
                    $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_amt'] = $mon_row_qry['billing_monthly_contract_rent'];

                    $mon_tot_revs['contracts'][$mon_row_qry['complex']][$end_date] = $mon_row_qry['billing_monthly_contract_rent'];
                }

                $month_revs[$end_date]['contracts'][$mon_row_qry['complex']]['c_rec'] = 1;
              }
            }
          }
        }

        // print_r($month_revs);die();

        $invs_qry = "SELECT invoice.*, invoice_details.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice.invoice_id = invoice_details.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = invoice.deal_id LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_iss_dte_qry;
        $result_qry = mysql_query($invs_qry);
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

          $Item_get='';
          $Item_name='';
          if($row_res['invoice_item_type'] == "Utility") {
              if($row_res['invoice_unit']) {
                  $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row_res['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$row_res['invoice_item']."'",$link);
                  if($ut_rows = mysql_fetch_array($unitutilityv)){
                      $Item_name = $ut_rows['utility_master_name'];
                  }
              }
          } else if($row_res['invoice_item_type'] == "Payment") {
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

            if(isset($month_revs[$row_res['invoice_date']]['invoice'][$Item_name]) && $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]) {
              $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['amt'] = $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['amt'] + $row_res['invoice_item_total'];
              $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['no_inv'] = $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['no_inv'] + 1;

              // $mon_tot_revs['invoice'][$Item_name] = $mon_tot_revs['invoice'][$Item_name] + $row_res['invoice_item_total'];
            } else {
              $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['amt'] = $row_res['invoice_item_total'];
              $month_revs[$row_res['invoice_date']]['invoice'][$Item_name]['no_inv'] = 1;

              // $mon_tot_revs['invoice'][$Item_name] = $row_res['invoice_item_total'];
            }

            if(isset($mon_tot_revs['invoice'][$Item_name]) && $mon_tot_revs['invoice'][$Item_name]) {
              $mon_tot_revs['invoice'][$Item_name] = $mon_tot_revs['invoice'][$Item_name] + $row_res['invoice_item_total'];
            } else {
              $mon_tot_revs['invoice'][$Item_name] = $row_res['invoice_item_total'];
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

            if(isset($month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]) && $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]) {
              $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['amt'] = gw_num($month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['amt']) + gw_num($row_res['invoice_item_total']);
              $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['no_inv'] = gw_num($month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['no_inv']) + 1;

              // $mon_tot_revs['invoice'][$Item_name] = $mon_tot_revs['invoice'][$Item_name] + $row_res['invoice_item_total'];
            } else {
              $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['amt'] = $row_res['invoice_item_total'];
              $month_revs[$row_res['invoice_item_date']]['invoice'][$Item_name]['no_inv'] = 1;

              // $mon_tot_revs['invoice'][$Item_name] = $row_res['invoice_item_total'];
            }

            if(isset($mon_tot_revs['invoice'][$Item_name]) && $mon_tot_revs['invoice'][$Item_name]) {
              $mon_tot_revs['invoice'][$Item_name] = gw_num($mon_tot_revs['invoice'][$Item_name]) + gw_num($row_res['invoice_item_total']);
            } else {
              $mon_tot_revs['invoice'][$Item_name] = $row_res['invoice_item_total'];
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

          if(isset($month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]) && $month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]) {
            $month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]['amt'] = gw_num($month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]['amt']) + gw_num($ori_row['revenue_item_total']);
            $month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]['no_inv'] = gw_num($month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]['no_inv']) + 1;
          } else {
            $month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]['amt'] = $ori_row['revenue_item_total'];
            $month_revs[$ori_row['revenue_date']]['other'][$or_Item_name]['no_inv'] = 1;

            // $mon_tot_revs['invoice'][$or_Item_name] = $ori_row['invoice_item_total'];
          }

          if(isset($mon_tot_revs['other'][$or_Item_name]) && $mon_tot_revs['other'][$or_Item_name]) {
            $mon_tot_revs['other'][$or_Item_name] = gw_num($mon_tot_revs['other'][$or_Item_name]) + gw_num($ori_row['revenue_item_total']);
          } else {
            $mon_tot_revs['other'][$or_Item_name] = $ori_row['revenue_item_total'];
          }
        }

        $net_tot_rev = gw_num($tot_inv_rev) + gw_num($tot_rev) + gw_num($tot_orevi);
        // $net_tot_rev = $tot_irev + $tot_rev;
        $tot_con_rev = (gw_num($net_tot) + gw_num($net_tot_inv_no)) - gw_num($tot_dep) - gw_num($sec_dep) - gw_num($rental);

        // print_r($res_arr);die();
        // print_r($month_revs);die();
        
        // echo "SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE invoice.invoice_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry;die();

          // die();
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
            <div class="gj_recrep_sec_compl input-main" >
              <h4 class="gj_recrep_title" style="color:#fff !important;">Contract Revenue</h4>
              <div class="gj_rep_inv_data_div">
                <ul class="gj_rev_repc_ul">
                <?php 
                $mon_nt = 0;
                $mon_t = 0;
                $mon_it = 0;
                $mon_or = 0;
                if(isset($mon_tot_revs['contracts']) && gw_count($mon_tot_revs['contracts']) != 0) {
                  foreach ($mon_tot_revs['contracts'] as $ckey => $cvalue) { 
                    $mon_c = 0; ?>
                    <li >
                      <?php echo $ckey; ?> : 

                      <b >
                        $ 
                        <?php  if(isset($cvalue) && gw_count($cvalue) != 0) {
                          foreach ($cvalue as $cckey => $ccvalue) {
                            $mon_c = gw_num($mon_c) + gw_num($ccvalue);
                          }
                        } 

                        echo gw_number_format((float)$mon_c, 2, '.', ','); ?>
                      </b>
                    </li>
                    <?php 
                    $mon_t = gw_num($mon_t) + gw_num($mon_c);
                    $mon_nt = gw_num($mon_nt) + gw_num($mon_c);
                  } ?>

                    <li >Total : <b>$ <?php echo gw_number_format((float)$mon_t, 2, '.', ','); ?></b></li>
                <?php } ?>
                </ul>
              </div>

              <div class="gj_rev_oth_div">
                <h4 class="gj_recrep_title" style="color:#fff !important;">Other Revenue</h4>
                <div class="gj_rep_inv_data_div">
                  <ul class="gj_rev_repc_ul">
                  <?php if(isset($mon_tot_revs['invoice']) && gw_count($mon_tot_revs['invoice']) != 0) {
                    foreach ($mon_tot_revs['invoice'] as $tdkey => $tdvalue) { ?>
                      <li ><?php echo $tdkey; ?> - <b>$ <?php echo gw_number_format((float)$tdvalue, 2, '.', ','); ?></b></li>
                      <?php 
                      $mon_it = gw_num($mon_it) + gw_num($tdvalue);
                      $mon_nt = gw_num($mon_nt) + gw_num($tdvalue);
                    } ?>

                    <li >Total : <b>$ <?php echo gw_number_format((float)$mon_it, 2, '.', ','); ?></b></li>
                  <?php } ?>
                  </ul>
                </div>
              </div>

              <div class="gj_rev_oth_div">
                <h4 class="gj_recrep_title" style="color:#fff !important;">Other Bills Revenue</h4>
                <div class="gj_rep_inv_data_div">
                  <ul class="gj_rev_repc_ul">
                  <?php if(isset($mon_tot_revs['other']) && gw_count($mon_tot_revs['other']) != 0) {
                    foreach ($mon_tot_revs['other'] as $orkey => $orvalue) { ?>
                      <li ><?php echo $orkey; ?> - <b>$ <?php echo gw_number_format((float)$orvalue, 2, '.', ','); ?></b></li>
                      <?php 
                      $mon_or = gw_num($mon_or) + gw_num($orvalue);
                      $mon_nt = gw_num($mon_nt) + gw_num($orvalue);
                    } ?>

                    <li >Total : <b>$ <?php echo gw_number_format((float)$mon_or, 2, '.', ','); ?></b></li>
                  <?php } ?>
                  </ul>
                </div>
              </div>
            </div>

            <p class="gj_rep_rev_ctot gj_rep_rev_nctot input-main" style="box-shadow:none !important; color:#fff !important;">Net Total Revenue : <b>$ <?php echo gw_number_format((float)$mon_nt, 2, '.', ','); ?></b></p>
          </div>
        </div>

        <div class="dt-none" >
            <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th></th>                
            </tr>
          </thead>
          <tbody>
            <?php if(isset($month_revs) && gw_count($month_revs) != 0) { ?>
              <?php foreach ($month_revs as $mokey => $movalue) { ?>
                <tr>
                  <td>
                    <div class="row gj_daily_rep_div"> 
                      <div class="col-md-12">
                        <div class="gj_recrep_sec_compl">
                          <h4 class="gj_recrep_title">Contract Revenue <span class="gj_rev_date pull-right"><?php echo gw_date('d F Y', gw_strtotime($mokey)); ?></span></h4>
                          <div class="gj_rep_inv_data_div">
                            <ul class="gj_rev_repc_ul">
                              <?php 
                              $tot_d_rec = 0;
                              $tot_d_tot = 0;
                              $con_d_rec = 0;
                              $con_d_tot = 0;
                              if(isset($movalue['contracts']) && gw_count($movalue['contracts']) != 0) {
                              foreach ($movalue['contracts'] as $ckey => $cvalue) { ?>
                                <li><?php echo $ckey; ?> - <?php echo $cvalue['c_rec']; ?> Contract : <b>$ <?php echo gw_number_format((float)$cvalue['c_amt'], 2, '.', ','); ?></b></li>
                              <?php 
                                $con_d_rec = gw_num($con_d_rec) + gw_num($cvalue['c_rec']);
                                $con_d_tot = gw_num($con_d_tot) + gw_num($cvalue['c_amt']);
                                $tot_d_rec = gw_num($tot_d_rec) + gw_num($cvalue['c_rec']);
                                $tot_d_tot = gw_num($tot_d_tot) + gw_num($cvalue['c_amt']);
                              } ?>

                                <li>Total - <?php echo $con_d_rec; ?> Contract : <b>$ <?php echo gw_number_format((float)$con_d_tot, 2, '.', ','); ?></b></li>
                            <?php } ?>
                            </ul>
                          </div>

                          <div class="gj_rev_oth_div">
                            <h4 class="gj_recrep_title">Other Revenue</h4>
                            <div class="gj_rep_inv_data_div">
                              <ul class="gj_rev_repc_ul">
                              <?php 
                              $inv_d_rec = 0;
                              $inv_d_tot = 0;
                              if(isset($movalue['invoice']) && gw_count($movalue['invoice']) != 0) {
                                foreach ($movalue['invoice'] as $tdkey => $tdvalue) { ?>
                                  <li><?php echo $tdkey; ?> - <b>$ <?php echo gw_number_format((float)$tdvalue['amt'], 2, '.', ','); ?></b></li>
                                <?php 
                                $inv_d_rec = gw_num($inv_d_rec) + gw_num($tdvalue['no_inv']);
                                $inv_d_tot = gw_num($inv_d_tot) + gw_num($tdvalue['amt']);
                                $tot_d_rec = gw_num($tot_d_rec) + gw_num($tdvalue['no_inv']);
                                $tot_d_tot = gw_num($tot_d_tot) + gw_num($tdvalue['amt']);
                                } ?>

                                <li>Total - <?php echo $inv_d_rec; ?> Records : <b>$ <?php echo gw_number_format((float)$inv_d_tot, 2, '.', ','); ?></b></li>
                              <?php } ?>
                              </ul>
                            </div>
                          </div>

                          <div class="gj_rev_oth_div">
                            <h4 class="gj_recrep_title">Other Bills Revenue</h4>
                            <div class="gj_rep_inv_data_div">
                              <ul class="gj_rev_repc_ul">
                              <?php 
                              $or_d_rec = 0;
                              $or_d_tot = 0;
                              if(isset($movalue['other']) && gw_count($movalue['other']) != 0) {
                                foreach ($movalue['other'] as $orkey => $orvalue) { ?>
                                  <li><?php echo $orkey; ?> - <b>$ <?php echo gw_number_format((float)$orvalue['amt'], 2, '.', ','); ?></b></li>
                                <?php 
                                $or_d_rec = gw_num($or_d_rec) + gw_num($orvalue['no_inv']);
                                $or_d_tot = gw_num($or_d_tot) + gw_num($orvalue['amt']);
                                $tot_d_rec = gw_num($tot_d_rec) + gw_num($orvalue['no_inv']);
                                $tot_d_tot = gw_num($tot_d_tot) + gw_num($orvalue['amt']);
                                } ?>

                                <li>Total - <?php echo $or_d_rec; ?> Records : <b>$ <?php echo gw_number_format((float)$or_d_tot, 2, '.', ','); ?></b></li>
                              <?php } ?>
                              </ul>
                            </div>
                          </div>
                        </div>

                        <p class="gj_rep_rev_ctot">Total Revenue : <b>$ <?php echo gw_number_format((float)$tot_d_tot, 2, '.', ','); ?></b></p>
                      </div>
                    </div>
                  </td>                
                </tr>
              <?php } ?>
            <?php } ?>
          </tbody>
        </table>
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
  var bot_msg = "";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });

  /*$(".gj_rev_repc_ul li").each(function(){
    ttttt+='</br>'+$(this).text();
  });*/
  // alert(ttttt);

  if($('.gj_rep_rev_nctot').text()) {
    // ttttt+='</br>'+$('.gj_rep_rev_ctot').text();
    bot_msg=$('.gj_rep_rev_nctot').text();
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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_monthly_revenue_report";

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
        doc.save('monthly_revenue_report.pdf');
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

<script>
  $('body').on('change', '.gj_srh_year', function(event){
    if($(this).val() && $('.gj_srh_month').val() == 2) {
      var year = $(this).val();
      /*$leep = 0;
      $my_year = $current_year;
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
      }*/

      if(((year % 4 == 0) && (year % 100 != 0)) || (year % 400 == 0)) {
        $('.gj_tot_day_span').text(29);
        $('.gj_tot_day_div').slideDown();
      } else {
        $('.gj_tot_day_span').text(28);
        $('.gj_tot_day_div').slideDown();
      }
    }
  });

  $('body').on('change', '.gj_srh_month', function(event){
    if($(this).val() == 2 && $('.gj_srh_year').val()) {
      var year = $('.gj_srh_year').val();
      if(((year % 4 == 0) && (year % 100 != 0)) || (year % 400 == 0)) {
        $('.gj_tot_day_span').text(29);
        $('.gj_tot_day_div').slideDown();
      } else {
        $('.gj_tot_day_span').text(28);
        $('.gj_tot_day_div').slideDown();
      }
    } else {
      if($('option:selected', this).attr('data-day')) {
        $('.gj_tot_day_span').text($('option:selected', this).attr('data-day'));
        $('.gj_tot_day_div').slideDown();
      }      
    }
  });

  if($('.gj_srh_month option:selected').attr('data-day')) {
    $('.gj_tot_day_span').text($('.gj_srh_month option:selected').attr('data-day'));
    $('.gj_tot_day_div').slideDown();
  }
</script>

<?php include('../footer.php'); ?>
