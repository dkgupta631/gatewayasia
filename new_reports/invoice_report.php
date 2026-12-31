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
      
      
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice Report'",$link);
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

$form_url = WEB_URL . "new_reports/invoice_report.php";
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
  <h1 style="margin-left:40px;">Invoice Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>report/invoice_report.php">Report</a></li>
    <li class="active">Invoice Report</li>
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
        <h3 class="box-title">Invoice Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>report/invoice_report.php">Invoice Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }
              
              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])).' - '.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])).'</li>';                
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                $_GET['hs_sdate_qry'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            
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
          <div class="row" style="margin-top:10px;">
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>
                </div>
                <div class="col-lg-2">
                    <div class="table-form-inp">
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
          </div>
                </div>
                <div class="col-lg-1">
                    <div class="table-form-inp">
            <label for="tax_type">Tax Type :</label>
            <select id="tax_type" name="tax_type" class="gj_srh_tax_type form-control">
                <?php $tax_type_selected = isset($_GET['tax_type']) ? (int)$_GET['tax_type'] : 0; /* keep choice after Search (2026-12-25) */ ?>
                <option value="0">All</option>
                <option value="1"<?php echo $tax_type_selected === 1 ? ' selected' : ''; ?>>With Tax</option>
                <option value="2"<?php echo $tax_type_selected === 2 ? ' selected' : ''; ?>>Without Tax</option>
                
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="gj_srh_status">Status :</label>
            <select id="gj_srh_status" name="srh_status" class="gj_srh_status form-control">
              <option value="">Select Status</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==1){echo 'selected';}?> value="1"> Unpaid</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==2){echo 'selected';}?> value="2"> Paid</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==3){echo 'selected';}?> value="3"> Partial</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==4){echo 'selected';}?> value="4"> Bad Dept</option>
              <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==5){echo 'selected';}?> value="5"> Void</option>
            </select>
          </div>
                </div>
            </div>
            
         

         

          

          

          <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
         <div class="row" style="margin-top:10px;">
            <div class="col-lg-3">
                <div class="table-form-inp">
            <label for="gj_srh_pm">Payment Method :</label>
            <select id="gj_srh_pm" name="srh_pm" class="gj_srh_pm form-control">
              <option value="">Select Payment Method</option>
              <option value="">All</option>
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
            <div class="col-lg-3">
                <div class="table-form-inp">
            <label for="hs_sdate_qry">From Date :</label>
            <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" value="<?php if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){ echo $_GET['hs_sdate_qry']; } ?>" class="gj_srh_sdate form-control">
          </div>
            </div>
            <div class="col-lg-3">
                  <div class="table-form-inp">
            <label for="hs_edate_qry">To Date :</label>
            <input type="date" name="hs_edate_qry" id="hs_edate_qry" value="<?php if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){ echo $_GET['hs_edate_qry']; } ?>" class="gj_srh_edate form-control">
          </div>

            </div>
             <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="gj_srh_ph_no">Customer Phone Number :</label>
            <input type="text" id="gj_srh_ph_no" name="srh_ph_no" value="<?php if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){ echo $_GET['srh_ph_no']; } ?>" class="gj_srh_ph_no form-control">
          </div>
             </div>
        </div>
         
          

          

        
        

          <?php include __DIR__ . '/type_filter_field.php'; ?>
          <div class="dash-inp-bx fars buttonrightclass">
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
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $hs_pm_qry='';
        $hs_unt_pfl_qry='';
        $hs_type_qry='';

        if(isset($_GET['srh_type']) && $_GET['srh_type'] === 'sales'){
          $hs_type_qry = " AND invoice.invoice_sale_type IN ('Sale','Sales','deal')";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'rental'){
          $hs_type_qry = " AND invoice.invoice_sale_type IN ('Rent','Rental','rental')";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'hotel'){ // Hotel had no condition and showed everything (2026-12-25)
          $hs_type_qry = " AND invoice.invoice_sale_type IN ('Hotel','hotel')";
        }

        $hs_clx_qry = ' AND (' . get_complex_query() . ')';
        if (!empty($_GET['srh_complex'])) {
          $hs_clx_qry .= ' AND tbl_add_building_info.bldid=' . (int)$_GET['srh_complex'];
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_status']) && $_GET['srh_status']){
          $hs_sts_qry=" AND invoice.status='".$_GET['srh_status']."'";
        }

        if(isset($_GET['srh_pm']) && $_GET['srh_pm']){
          $hs_pm_qry=" AND invoice.invoice_payment_method='".$_GET['srh_pm']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        // Invoice reports filter issue dates, inclusively, independently of due dates.
        foreach (array('hs_sdate_qry' => '>=', 'hs_edate_qry' => '<=') as $date_key => $comparison) {
          if (!empty($_GET[$date_key])) {
            $date_value = DateTime::createFromFormat('!Y-m-d', $_GET[$date_key]);
            if ($date_value && $date_value->format('Y-m-d') === $_GET[$date_key]) {
              $hs_sdate_qry .= " AND invoice.invoice_date " . $comparison . " '" . $date_value->format('Y-m-d') . "'";
            }
          }
        }

        if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){
          $hs_phn_qry=" AND tbl_call_checklist.checklist_contact_no LIKE '%".$_GET['srh_ph_no']."%'";
        }

        $tot_val = 0;
        $tot_invs = 0;
        $inv_stas = [1,2,3];
        
        $user = '';
        if (gw_num($role_qu['asigned_role_id']) == 15) $user = " AND invoice.user_id='" . (int)$role_qu['user_id'] . "'";
        if (gw_num($role_qu['role_id']) == 15) $user = " AND invoice.user_id='" . (int)$user_id . "'";
        $tax_filter_query = '';
        $tax_type = isset($_GET['tax_type']) ? (int)$_GET['tax_type'] : 0;
        if ($tax_type === 1) $tax_filter_query = " AND (COALESCE(invoice.invoice_tax,0)>0 OR COALESCE(invoice.invoice_tax_percentage,0)>0)";
        if ($tax_type === 2) $tax_filter_query = " AND COALESCE(invoice.invoice_tax,0)=0 AND COALESCE(invoice.invoice_tax_percentage,0)=0";
        $invoice_report_sql = "SELECT invoice.*, COALESCE(NULLIF(TRIM(tbl_call_checklist.checklist_name),''),invoice.invoice_customer_name) AS report_customer_name, COALESCE(NULLIF(TRIM(tbl_call_checklist.checklist_contact_no),''),NULLIF(invoice.invoice_customer_contact,''),invoice.invoice_contact_no) AS report_customer_phone, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history report_current_booking ON report_current_booking.checlist_his_id=invoice.lead_id AND (invoice.deal_id=report_current_booking.checklist_forin_id OR invoice.deal_id=report_current_booking.checlist_his_id OR COALESCE(invoice.deal_id,0)=0) LEFT JOIN tbl_checklist_history report_legacy_booking ON report_legacy_booking.checlist_his_id=invoice.deal_id AND (COALESCE(invoice.lead_id,0)=0 OR invoice.lead_id=report_legacy_booking.checklist_forin_id) LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id=COALESCE(report_current_booking.checklist_forin_id,report_legacy_booking.checklist_forin_id,invoice.lead_id) WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$user.$tax_filter_query.$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_edate_qry.$hs_sdate_qry.$hs_pm_qry.$hs_unt_pfl_qry.$hs_type_qry;
        $result_qry = mysql_query($invoice_report_sql, $link);
        while($row_qry = mysql_fetch_array($result_qry)){ 
          $tot_val = gw_num($tot_val) + gw_num($row_qry['invoice_net_total']);
          $tot_invs = gw_num($tot_invs) + 1;
        }
      ?>

      <div class="gj_rep_tot_div text-center">
        <span class="gj_tot_detal label label-primary" style="font-size:14px;">Net Total : <b>$ <?php echo gw_number_format((float)$tot_val, 2, '.', ','); ?></b></span>
        <span class="gj_tot_invs label label-primary" style="font-size:14px;">Total Invoice : <b> <?php echo gw_round($tot_invs, 2); ?></b></span>
      </div>

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  margin-top:10px">
          <table class="table sakotable_x_gj table-bordered table-striped " style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Invoice No</th>
                <th>Source</th>
                <th>Customer Name</th>
                <th>Phone No</th>
                <th>Unit No</th>
                <th>Invoice Issue Date</th>
                <th>Invoice Due Date</th>
                <!-- <th>Payment Method</th> -->
                <!-- <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th> -->
                <!-- <th>Item Type</th>
                <th>Item</th>
                <th>Description</th> -->
                <!-- <th>Units</th> -->
                <!-- <th>Rate</th> -->
                <th>Payment Status</th>
                <th align="right" class="label-success" style="background-color:green !important; color:#fff !important;">Invoice Amount</th>
                <th align="right" class="label-warning">Receipt Amount</th>
                <th align="right" class="label-danger" style="background-color:red !important; color:#fff !important;">Over Due Amount</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
              $tot = 0;
                $result = mysql_query($invoice_report_sql, $link);
              ?>
              
              <?php while($row = mysql_fetch_array($result)){ 
                $receipt_td = '--------';
                $receipt_amnt = 0;
                $bal_amnt = 0;
                $recinv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row[invoice_id]'");
                while ($recinv_all_row = mysql_fetch_array($recinv_all_qry)) {
                  $receipt_amnt = gw_num($receipt_amnt) + gw_num($recinv_all_row['amount_paid']);
                  $receipt_td = '<a href="'.WEB_URL.'invoice/view_receipt.php?id='.$recinv_all_row['receipt_id'].'" target="_blank">'.gw_number_format((float)$receipt_amnt, 2, '.', '').'</a>';
                }

                $bal_amnt = gw_num($row['invoice_net_total']) - gw_num($receipt_amnt);

                $tot = gw_num($tot) + gw_num($row['invoice_net_total']);
                ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><a href="<?php echo WEB_URL.'invoice/view_invoice.php?id='.$row['invoice_id']; ?>" target="_blank"><?php echo $row['invoice_no']; ?></a></td>
                      <td><?php echo gw_in_array($row['invoice_type'],array('auto_invoice','auto_bill_invoice'),true) ? 'Auto' : 'Manual'; ?></td>
                      <td><?php echo gw_htmlspecialchars((string)$row['report_customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo gw_htmlspecialchars((string)$row['report_customer_phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo gw_htmlspecialchars((string)$row['unit_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['invoice_date'])); ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['invoice_due_date'])); ?></td>
                      <!-- <td><?php echo $row['invoice_payment_method']; ?></td> -->
                      <!-- <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td> -->
                      <!-- <td><?php echo $row['invoice_item_type']; ?></td> -->

                      <!-- <td>
                        <?php  
                          if($row['invoice_item_type'] == "Utility") {
                            if($row['invoice_unit']) {
                              $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                              while($ut_rows = mysql_fetch_array($unitutilityv)){
                                if(gw_eq($ut_rows['unit_utility_id'] , $row['invoice_item'])) {
                                  echo $ut_rows['utility_master_name'];
                                }
                              }
                            }
                          } else if($row['invoice_item_type'] == "Payment") {
                              $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
                              while($rows_pay = mysql_fetch_array($payment)){
                                if(gw_eq($rows_pay['payment_type_id'] , $row['invoice_item'])) {
                                  echo $rows_pay['type_name'];
                                }
                              }
                          }
                        ?>                            
                      </td> -->

                      <!-- <td><?php echo $row['invoice_item_desc']; ?></td> -->

                      <!-- <td><?php echo $row['invoice_item_unit']; ?></td> -->

                      <!-- <td> <?php echo gw_round($row['invoice_item_rate'], 2); ?></td> -->

                      <!-- <td>
                        <?php 
                          if($row['status'] == "1") {
                            echo '<span class="gj_usr_as_label label label-success">Open</span>';
                          } else if($row['status'] == "2") {
                            echo '<span class="gj_usr_as_label label label-danger">Close</span>'; 
                          }
                        ?>                              
                      </td> -->

                      <td>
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
                      </td>

                      <td align="right" class="label-success"> <?php echo gw_number_format((float)$row['invoice_net_total'], 2, '.', ''); ?></td>

                      <td align="right" class="label-warning"> <?php echo $receipt_td; ?></td>

                      <td align="right" class="label-danger"> <?php echo gw_number_format((float)$bal_amnt, 2, '.', ''); ?></td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>

              <!-- <tr>
                <td class="text-right" colspan="9">Net Total :</td>
                <td>$ <?php echo gw_round($tot, 2); ?></td>
              </tr> -->
          </tbody>
      </table>
      </div>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry || $hs_edate_qry || $hs_sdate_qry || $hs_pm_qry) { ?>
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

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_detal').text()) {
    // ttttt+='</br>'+$('.gj_tot_detal').text();
    bot_msg=$('.gj_tot_detal').text();
  }

  if($('.gj_tot_invs').text()) {
    // ttttt+='</br>'+$('.gj_tot_invs').text();
    bot_msg+='</br>'+$('.gj_tot_invs').text();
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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_invoice_report";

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
      scrollX: true,
      responsive: false,
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<?php include('../footer.php'); ?>
