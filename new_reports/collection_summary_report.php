<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}


      $session = $_SESSION['objLogin'];
      $user_id = $session['user_id'];
      $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
      $role_qu = mysql_fetch_array($role_query);
      
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Collection Summary Report'",$link);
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

$inv_pm = [];
$pay_med='<option value=""> Select Payment Method</option>';
$con_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
while($con_pm_row = mysql_fetch_array($con_pm_result)){
  $pay_med.='<option value="'.$con_pm_row['mode_name'].'"> '.$con_pm_row['mode_name'].' </option>';
  $inv_pm[] = $con_pm_row['mode_name'];
}

$form_url = WEB_URL . "new_reports/collection_summary_report.php";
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
  <h1 style="margin-left:40px;">Collection Summary Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/collection_summary_report.php">Report</a></li>
    <li class="active">Collection Summary Report</li>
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
        <h3 class="box-title">Collection Summary Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/collection_summary_report.php">Collection Summary Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_date'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                $_GET['srh_date'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            
            <div class="row">
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control" style=" box-shadow:none;">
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
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control" style=" box-shadow:none;">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
                </div>
                <div class="col-lg-4">
                     <div class="table-form-inp">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control" style=" box-shadow:none;">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>
                </div>
                
            </div>
            
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="unitselect">Unit Profile :</label>
            <select id="srh_unit_profile" name="srh_unit_profile" class="gj_srh_unit_profile form-control" style=" box-shadow:none;">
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
          </div>
                </div>
                <div class="col-lg-4">
                    <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
          <div class="table-form-inp">
            <label for="gj_srh_pm">Payment Method :</label>
            <select id="gj_srh_pm" name="srh_pm" class="gj_srh_pm form-control" style=" box-shadow:none;">
              <option value="">Select Payment Method</option>
              <?php 
                foreach ($inv_pm as $pkey => $pvalue) {
                  if(isset($_GET['srh_pm']) && gw_eq($_GET['srh_pm'],$pvalue)){
                    echo '<option selected value="'.$pvalue.'">'.$pvalue.'</option>';
                  } else {
                    echo '<option value="'.$pvalue.'">'.$pvalue.'</option>';
                  }
                }
              ?>
            </select>
          </div>
                </div>
                <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control" style=" box-shadow:none;">
          </div>
                </div>
                
            </div>
            
            
            
          
          
          

         

          

          

          <!-- <div class="form-group">
            <label for="gj_srh_status">Status :</label>
            <select id="gj_srh_status" name="srh_status" class="gj_srh_status form-control">
              <option value="">Select Status</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==1){ echo "selected"; } ?> value="1">Open</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==2){ echo "selected"; } ?> value="2">Close</option>
            </select>
          </div> -->

          

          <!-- <div class="form-group">
            <label for="gj_srh_date">Customer Phone Number :</label>
            <input type="text" id="gj_srh_ph_no" name="srh_ph_no" value="<?php if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){ echo $_GET['srh_ph_no']; } ?>" class="gj_srh_ph_no form-control">
          </div> -->

          <?php include __DIR__ . '/type_filter_field.php'; ?>
          <div class="dash-inp-bx fars buttonrightclass" >
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_sts_qry='';
        $hs_unt_qry='';
        $hs_phn_qry='';
        $hs_pm_qry='';
        $hs_unt_pfl_qry='';
        $hs_type_qry='';

        if(isset($_GET['srh_type']) && $_GET['srh_type'] === 'sales'){
          $hs_type_qry = " AND receipt.type IN ('deal','sale')";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'rental'){
          $hs_type_qry = " AND receipt.type IN ('rental','rent')";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'hotel'){ // Hotel had no condition and showed everything (2026-12-25)
          $hs_type_qry = " AND receipt.type IN ('hotel')";
        }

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

        /*if(isset($_GET['srh_status']) && $_GET['srh_status']){
          $hs_sts_qry=" AND receipt.status='".$_GET['srh_status']."'";
        }*/

        if(isset($_GET['srh_pm']) && $_GET['srh_pm']){
          $hs_pm_qry=" AND receipt.receipt_payment_method='".$_GET['srh_pm']."'";
        }

        if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $hs_date_qry=" AND receipt.receipt_date='".$_GET['srh_date']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        /*if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){
          $hs_phn_qry=" AND tbl_call_checklist.checklist_contact_no LIKE '%".$_GET['srh_ph_no']."%'";
        }*/

        $inv_ids = [];
        $rec_ids = [];
        $sts_array = [2,3];
        $result_inv = mysql_query("SELECT invoice.* FROM invoice WHERE invoice.status IN (" . gw_implode(',', $sts_array) . ")");
        while($row_inv = mysql_fetch_array($result_inv)){
          if($row_inv) {
            gw_array_push($inv_ids, $row_inv['invoice_id']);
          }
        }

        if(gw_count($inv_ids) != 0) {
          $result_recp = mysql_query("SELECT * FROM receipt_details WHERE invoice_id IN (" . gw_implode(',', $inv_ids) . ")");
          while($row_recp = mysql_fetch_array($result_recp)){
            if($row_recp) {
              if(gw_in_array($row_recp['receipt_id'], $rec_ids)) {
              } else {
                gw_array_push($rec_ids, $row_recp['receipt_id']);
              }
            }
          }
        }
        
        // print_r($inv_ids);
        // print_r($rec_ids);
        // die();
        $tot_net = 0;
        $tot_recs = 0;
        $res_arr = [];
        $inv_stas = [1,2,3];
        
              $user ='';
                if(gw_num($role_qu['role_id']) == 15){
                    $user = " AND receipt.user_id= '".$user_id."'";
                }
          $result_qry = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$user.$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_pm_qry.$hs_unt_pfl_qry.$hs_type_qry);
          if(gw_num($role_qu['asigned_role_id']) == 15){
                    $user = " AND receipt.user_id= '".$role_qu['user_id']."'";
                    $result_qry = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_clx_qry.$user.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_pm_qry.$hs_unt_pfl_qry.$hs_type_qry);
                }
        //   echo "SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_pm_qry;die();

        $pmv = [];
        foreach ($inv_pm as $key => $value) {
          $pmv[$value]['no'] = 0;
          $pmv[$value]['amt'] = 0;
        }

        while($row_qry = mysql_fetch_array($result_qry)){ 
           $keyy = $row_qry['receipt_payment_method'];
          // print_r($row_qry);
          $res_arr[$keyy][] = $row_qry; 
          if(isset($res_arr[$keyy]['amount_val'])) {
              $res_arr[$keyy]['amount_val'] = gw_num($res_arr[$keyy]['amount_val']) + gw_num($row_qry['amount_paid']);
          } else {
              $res_arr[$keyy]['amount_val'] = $row_qry['amount_paid'];
          }
          // $res_arr = array_values($res_arr);

         $tot_net = gw_num($tot_net) + gw_num($row_qry['amount_paid']);
          $tot_recs = gw_num($tot_recs) + 1;

          /*$inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund');
          foreach ($pmv as $key => $value) {
            if($row_qry['receipt_payment_method'] = $key) {
              $pmv[$key]['no'] = $value + 1;
              $pmv[$key]['amt'] = $pmv[$key]['amt'] + $row_qry['amount_paid'];
            }
          }*/
        }

        // print_r($pmv);
        // print_r($res_arr);die();

        if(gw_count($rec_ids) != 0) {

          // $result = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt_details LEFT JOIN receipt ON receipt_details.receipt_id = receipt.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND receipt.receipt_id IN (" . implode(',', $rec_ids) . ")".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry);
        } else {
          // $result = '';
        }
        
      ?>

      <h4 class="gj_tot_detal text-right" style="margin-right:22px;">Net Total : <b>$ <?php echo gw_round($tot_net, 2); ?></b></h4>
      <!-- <h4 class="gj_tot_recs text-right">No.of Receipts : <b> <?php echo gw_round($tot_recs, 2); ?></b></h4> -->

     <div  class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Payment Method</th>
                <th>Date</th>
                <th align="right">Amount</th>
                <th>No.of Receipts</th>
                <!-- <th>Invoice No</th> -->
                <!-- <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Remarks</th>
                <th>Balance Amount</th> -->
                <!-- <th>Invoice Payment Status</th> -->
              </tr>
          </thead>
          <tbody>
              <?php $i = 1;
              $tot = 0; 

              // $result = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_pm_qry);
              // echo "SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_pm_qry." Group By receipt.receipt_payment_method";die();
              ?>


              <?php 
                if(isset($res_arr) && gw_count($res_arr) != 0) {
                foreach($res_arr as $rsk => $rsv){ 
                  // $tot = $tot + $row['amount_paid'];
                

                ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $rsk; ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($_GET['srh_date'])); ?></td>
                      <td align="right"> <?php echo gw_number_format((float)$rsv['amount_val'], 2, '.', ''); ?></td>
                      <td><?php echo gw_count($rsv) - 1; ?></td>
                      <!-- <td><?php echo $row['invoice_no']; ?></td> -->
                      <!-- <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['receipt_remarks']; ?></td> -->
                      <!-- <td>
                        <?php  
                          if(gw_rel($row['amount_paid'] , '>=',  $row['invoice_net_total'])) {
                            echo '$ 0.00';
                          } else if(gw_rel($row['amount_paid'] , '<',  $row['invoice_net_total'])) {
                            echo '$ '.gw_round((gw_num($row['invoice_net_total']) - gw_num($row['amount_paid'])), 2);
                          } else {
                            echo '$ '.gw_round(($row['invoice_net_total']), 2);
                          }
                        ?>                            
                        </td> -->

                      <!-- <td>
                        <?php 
                          if($row['status'] == "1") {
                            echo '<span class="gj_usr_as_label label label-success">Open</span>';
                          } else if($row['status'] == "2") {
                            echo '<span class="gj_usr_as_label label label-danger">Close</span>'; 
                          }
                        ?>                              
                      </td> -->

                      <!-- <td>
                        <?php 
                          if($row['inv_sts'] == "1") {
                            echo '<span class="gj_usr_as_label label label-danger">Unpaid</span>';
                          } else if($row['inv_sts'] == "2") {
                            echo '<span class="gj_usr_as_label label label-success">Paid</span>';
                          } else if($row['inv_sts'] == "3") {
                            echo '<span class="gj_usr_as_label label label-warning">Partial</span>'; 
                          } else if($row['inv_sts'] == "4") {
                            echo '<span class="gj_usr_as_label label label-primary">Bad Dept</span>'; 
                          } else if($row['inv_sts'] == "5") {
                            echo '<span class="gj_usr_as_label label label-danger">Void</span>';
                          }
                        ?>                              
                      </td> -->
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
                <?php } ?>
              <?php } ?>

              <!-- <tr>
                <td colspan="9" class="text-right">Net Total :</td>
                <td>$ <?php echo gw_round($tot, 2); ?></td>
              </tr> -->
          </tbody>
      </table>
     </div>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry || $hs_pm_qry) { ?>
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


  var ttttt = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";
  var bot_msg = "";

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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_collection_summary_report";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_detal').text()) {
    // ttttt+='</br>'+$('.gj_tot_detal').text();
    bot_msg=$('.gj_tot_detal').text();
  }

  if($('.gj_tot_recs').text()) {
    // ttttt+='</br>'+$('.gj_tot_recs').text();
    bot_msg+='</br>'+$('.gj_tot_recs').text();
  }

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

<?php include('../footer.php'); ?>
