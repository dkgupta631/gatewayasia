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
      
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Collection Report'",$link);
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

if(isset($_GET['pdf']) && $_GET['pdf']){ } else {
  $_GET['pdf'] = 3;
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

$form_url = WEB_URL . "new_reports/collection_report.php";
?>

<section class="content-header">
  <h1 style="margin-left:40px;">Daily Collection Report</h1>
  <ol class="breadcrumb" >
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/collection_report.php">Report</a></li>
    <li class="active">Daily Collection Report</li>
  </ol>
  
     <div class="topbackplusadd"   align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>report/report.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info" style="margin-bottom:0;">
      <div class="box-header">
        <h3 class="box-title">Daily Collection Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb" >
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/collection_report.php">Daily Collection Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }


              if(isset($_GET['srh_date']) && $_GET['srh_date'] && (isset($_GET['srh_to_date']) && $_GET['srh_to_date'])){
                echo '<li class="active"> Period Date ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_date'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_to_date'])).') </li>';
              } else if(isset($_GET['srh_date']) && $_GET['srh_date']){
                echo '<li class="active"> Period Date ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_date'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_date'])).') </li>';
              } else if(isset($_GET['srh_to_date']) && $_GET['srh_to_date']){
                echo '<li class="active"> Period Date ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_to_date'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_to_date'])).') </li>';
              } else {
                echo '<li class="active"> Period Date ('.gw_date('d/m/Y').') to ('.gw_date('d/m/Y').') </li>';
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']){
                // echo '<li class="active">'.date('d-m-Y', strtotime($_GET['srh_date'])).'</li>';                
              } else {
                // echo '<li class="active">'.date('d-m-Y').'</li>';
                $_GET['srh_date'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>

      <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 2){ } else { ?>
        <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" id="gj_coll_rep_form" >
          <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
              <div class="row">
                    <div class="col-lg-3">
                         <div class=" table-form-inp">
              <label for="srh_complex" >Complex :</label>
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
                         <div class="table-form-inp">
              <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

              <label for="floorselect" >Sub Division :</label>
              <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
                <option value="">All</option>
                <option value="">Select Sub Division</option>
              </select>
            </div>
                    </div>
                    <div class="col-lg-3">
                        <div class=" table-form-inp">
                
              <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

              <label for="unitselect" > Unit :</label>
              <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
                <option value="">All</option>
                <option value="">Select Unit</option>
              </select>
            </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="table-form-inp">
              <label for="unitselect" >Unit Profile :</label>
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
                </div>
                
                
           <div class="row" style="margin-top:20px;">
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="gj_srh_status" >Status :</label>
              <select id="gj_srh_status" name="srh_status" class="gj_srh_status form-control">
                <option value="">Select Status</option>
                <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==1){ echo "selected"; } ?> value="1">Open</option>
                <option <?php if(isset($_GET['srh_status']) && gw_num($_GET['srh_status'])==2){ echo "selected"; } ?> value="2">Close</option>
              </select>
            </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
              <label for="gj_srh_date" >From Date :</label>
              <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
            </div>
               </div>
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="gj_srh_to_date">To Date :</label>
              <input type="date" id="gj_srh_to_date" name="srh_to_date" value="<?php if(isset($_GET['srh_to_date']) && $_GET['srh_to_date']){ echo $_GET['srh_to_date']; } ?>" class="gj_srh_to_date form-control">
            </div>
               </div>
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="gj_srh_ph_no" >Customer Phone Number :</label>
              <input type="text" id="gj_srh_ph_no" name="srh_ph_no" value="<?php if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){ echo $_GET['srh_ph_no']; } ?>" class="gj_srh_ph_no form-control">
            </div>
               </div>
               
           </div>
            
           

            

            

            

            

            

            

            <?php include __DIR__ . '/type_filter_field.php'; ?>
            <div class=" fars buttonrightclass " style="width:100% !important; display:flex; justify-content:flex-end; align-items-center">
              <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn  ouis ppp" s/>
            </div> 
          </div>
          <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>

          <input type="hidden" value="3" class="gj_pdf_input" name="pdf"/>
        </form>
      <?php } ?>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $hs_date_qry='';
        $hs_date_to_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_sts_qry='';
        $hs_unt_qry='';
        $hs_unt_pfl_qry='';
        $hs_phn_qry='';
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

        if(isset($_GET['srh_status']) && $_GET['srh_status']){
          $hs_sts_qry=" AND receipt.status='".$_GET['srh_status']."'";
        }

        if(isset($_GET['srh_date']) && $_GET['srh_date'] && (isset($_GET['srh_to_date']) && $_GET['srh_to_date'])){
          $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_date']));
          $e_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_to_date']));

          $hs_date_qry=" AND receipt.receipt_due_date BETWEEN '" . $s_date . "' AND  '" . $e_date . "'";
        } else if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_date']));
          $hs_date_qry=" AND receipt.receipt_date >='".$s_date."'";
        } else if(isset($_GET['srh_to_date']) && $_GET['srh_to_date']){
          $e_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_to_date']));
          $hs_date_qry=" AND receipt.receipt_due_date <='".$e_date."'";
        }

        /*if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $hs_date_qry=" AND receipt.receipt_date='".$_GET['srh_date']."'";
        }*/

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){
          $hs_phn_qry=" AND tbl_call_checklist.checklist_contact_no LIKE '%".$_GET['srh_ph_no']."%'";
        }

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

        $tot_col_amt = 0;
        $tot_bal_amt = 0;
        $inv_stas = [1,2,3];

          /*$result_qry = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . implode(',', $inv_stas) . ")".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry);

          while($row_qry = mysql_fetch_array($result_qry)){ 
            $tot_col_amt = $tot_col_amt + $row_qry['amount_paid'];

            if($row_qry['amount_paid'] >= $row_qry['invoice_net_total']) {
              
            } else if($row_qry['amount_paid'] < $row_qry['invoice_net_total']) {
              $tot_bal_amt = $tot_bal_amt + ($row_qry['invoice_net_total'] - $row_qry['amount_paid']);
            } else {
              $tot_bal_amt = $tot_bal_amt + $row_qry['invoice_net_total'];
            }
          }*/

        if(gw_count($rec_ids) != 0) {

          // $result = mysql_query("SELECT receipt.*, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt_details LEFT JOIN receipt ON receipt_details.receipt_id = receipt.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND receipt.receipt_id IN (" . implode(',', $rec_ids) . ")".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry);
        } else {
          $result = '';
        }
        
      ?>


      <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 1){ ?>
        <!-- <button type="button" class="btn btn-primary gj_print_c_but">Print</button> -->
      <?php } else if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 2){ ?>
        <a href="<?php echo $form_url; ?>"><button type="button" class="btn btn-primary gj_back_but">Back</button></a>

        <button type="button" class="btn btn-primary gj_print_but">Print</button>
      <?php } else { ?>
        <button type="button" class="btn btn-primary gj_pdf_c_but" >PDF</button>
        <button type="button" class="btn btn-primary gj_print_c_but" >Print Preview</button>
      <?php } ?>

      <div class="gj_dep_rep_sec" id="gj_dep_rep_sec" >
        <h4 class="gj_report_title text-center" >Daily Collection Report</h4>
        <!--<h5 class="gj_report_date text-left"></h5>-->
        
        <!-- <h5 class="gj_report_date text-left">
          Period Date
          <?php  
            if(isset($_GET['srh_date']) && $_GET['srh_date'] && (isset($_GET['srh_to_date']) && $_GET['srh_to_date'])){
              echo '('.gw_date('d/m/Y', gw_strtotime($_GET['srh_date'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_to_date'])).')';
            } else if(isset($_GET['srh_date']) && $_GET['srh_date']){
              echo '('.gw_date('d/m/Y', gw_strtotime($_GET['srh_date'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_date'])).')';
            } else if(isset($_GET['srh_to_date']) && $_GET['srh_to_date']){
              echo '('.gw_date('d/m/Y', gw_strtotime($_GET['srh_to_date'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['srh_to_date'])).')';
            } else {
              echo '('.gw_date('d/m/Y').') to ('.gw_date('d/m/Y').')';
            }
          ?>
        </h5> -->

        <!-- <h4 class="gj_tot_col_amt text-right">Total Collected Amount : <b>$ <?php echo gw_round($tot_col_amt, 2); ?></b></h4>

        <h4 class="gj_tot_bal_amt text-right">Total Balance : <b>$ <?php echo gw_round($tot_bal_amt, 2); ?></b></h4> -->

        <div  class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 3){ ?>
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive "   style="border:0 !important;border:1px solid #cccccc2e !important;">
        <?php } else { ?>
          <table class="table sakotable_xvw_gj table-bordered table-striped dt-responsive " style="border:0 !important;border:1px solid #cccccc2e !important;">
        <?php } ?>
            <thead>
                <tr>
                  <th>S/No</th>
                  <th>Receipt No</th>
                  <th>Invoice No</th>
                  <th>Date</th>
                  <th>Complex</th>
                  <!-- <th>Sub Division</th> -->
                  <th>Unit #</th>
                  <th>Tenant's Name</th>
                  <th>Payment Mode</th>
                  <th align="right">Amount</th>
                  <th>Remarks</th>
                  <th>User ID</th>
                  <!-- <th align="right">Balance Amount</th> -->
                  <!-- <th>Invoice Payment Status</th> -->
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; 
                $col_tots = 0;
                $col_res_arr = [];
                
                $user ='';
                if(gw_num($role_qu['role_id']) == 15){
                    $user = " AND receipt.user_id= '".$user_id."'";
                }

                $result = mysql_query("SELECT receipt.*, receipt.created_user_type as role_id, receipt.created_user as role_user, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$user.$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry.$hs_type_qry);
                if(gw_num($role_qu['asigned_role_id']) == 15){
                    $user = " AND receipt.user_id= '".$role_qu['user_id']."'";
                    $result = mysql_query("SELECT receipt.*, receipt.created_user_type as role_id, receipt.created_user as role_user, receipt_details.amount_paid, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt LEFT JOIN receipt_details ON receipt.receipt_id = receipt_details.receipt_id LEFT JOIN invoice ON receipt_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON receipt.lead_id=tbl_call_checklist.call_checklist_id WHERE receipt.receipt_id IS NOT NULL AND invoice.status IN (" . gw_implode(',', $inv_stas) . ")".$user.$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry.$hs_type_qry);
                    }
                ?>
                <?php while($row = mysql_fetch_array($result)){ 
                  $col_tots = gw_num($col_tots) + gw_num($row['amount_paid']);

                  $keyy = $row['receipt_payment_method'];
                  $col_res_arr[$keyy][] = $row; 
                  if(isset($col_res_arr[$keyy]['amount_val'])) {
                      $col_res_arr[$keyy]['amount_val'] = gw_num($col_res_arr[$keyy]['amount_val']) + gw_num($row['amount_paid']);
                  } else {
                      $col_res_arr[$keyy]['amount_val'] = $row['amount_paid'];
                  }

                  $role_id=$row['role_id'];
                  $role_user=$row['role_user'];

                  $role_user_name='-----';
                  if(gw_num($role_id) == 1) {
                    $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                  } else if(gw_num($role_id) == 2) {
                    $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                  } else if(gw_num($role_id) == 3) {
                    $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                  } else if(gw_num($role_id) == 4) {
                    $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                  } else if(gw_num($role_id) == 5) {
                    $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                  }

                  if($role_res = mysql_fetch_array($qry)) {
                    $role_user_name = $role_res['u_name'];
                  }
                  ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['receipt_no']; ?></td>
                        <td><?php echo $row['invoice_no']; ?></td>
                        <td><?php echo gw_date('d-m-Y', gw_strtotime($row['receipt_date'])); ?></td>
                        <td><?php echo $row['complex']; ?></td>
                        <!-- <td><?php echo $row['flr_no']; ?></td> -->
                        <td><?php echo $row['unit_no']; ?></td>
                        <td><?php echo $row['receipt_customer_name']; ?></td>
                        <td><?php echo $row['receipt_payment_method']; ?></td>
                        <td align="right"><?php echo gw_number_format((float)$row['amount_paid'], 2, '.', ','); ?></td>
                        <td><?php echo $row['receipt_remarks']; ?></td>

                        <td>
                          <?php echo $role_user_name; ?>
                        </td>
                        <!-- <td align="right">
                          <?php  
                            if(gw_rel($row['amount_paid'] , '>=',  $row['invoice_net_total'])) {
                              echo '0.00';
                            } else if(gw_rel($row['amount_paid'] , '<',  $row['invoice_net_total'])) {
                              echo gw_number_format((float)(gw_num($row['invoice_net_total']) - gw_num($row['amount_paid'])), 2, '.', '');
                            } else {
                              echo gw_number_format((float)$row['invoice_net_total'], 2, '.', '');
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
            </tbody>
        </table>
        </div>

        <div class="row">
          <div class="col-md-12">
            <table class="gj_col_rep_tabl table table-bordered table-striped dt-responsive">
              <?php  if(isset($col_res_arr) && gw_count($col_res_arr) != 0) { ?>
                <tr>
                  <td colspan="" align="right">Total Collection for the Day</td>
                  <td align="right"></td>
                </tr>
                <?php foreach($col_res_arr as $rsk => $rsv){  ?>
                  <tr>
                    <td colspan="" align="right"><?php echo $rsk; ?> : </td>
                    <td align="right"><b>$ <?php echo gw_number_format((float)$rsv['amount_val'], 2, '.', ','); ?></b></td>
                  </tr>
                <?php } ?>
                  <tr>
                    <td colspan="" align="right">Total : </td>
                    <td align="right"><b>$ <?php echo gw_number_format((float)$col_tots, 2, '.', ','); ?></b></td>
                  </tr>
              <?php } ?>
            </table>          
          </div>
        </div>

        <h4 class="gj_rep_issued text-right">Report Printed By : <b><?php echo $_SESSION['objLogin']['name']; ?></b></h4>
        
        <style type="text/css" media="print">
            @media print {
                @page {
                    size: auto;
                    margin: 30px;
                }
            }
        </style>
      </div>

      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry) { ?>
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

  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });

  /*if($(".gj_report_date").text()) {
    ttttt+=$(".gj_report_date").text()+' / ';
  }*/
  // alert(ttttt);

  
  if($('.gj_col_rep_tabl').text()) {
    // ttttt+='</br>'+$('.gj_tot_col_amt').text();
    bot_msg=$('.gj_col_rep_tabl').text().replaceAll(' ','');
    // bot_msg+='\r\n'+$('.gj_col_rep_tabl').text();
  }

  if($('.gj_rep_issued').text()) {
    // ttttt+='</br>'+$('.gj_tot_bal_amt').text();
    bot_msg+=$('.gj_rep_issued').text();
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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_collection_report";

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
        }/*,
        {
          extend: 'print',
          customize: function ( win ) {
            $(win.document.body).find( 'th' )
              .addClass( 'compact' )
              .css( 'font-size', '12pt' );
          },
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        }*/
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script> -->
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

<script>
  function GPDF() {
    $('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);

    var HTML_Width = $(".gj_dep_rep_sec").width();
    var HTML_Height = $(".gj_dep_rep_sec").height();
    var top_left_margin = 15;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".gj_dep_rep_sec")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_collection_report");
    });

    /*const doc = new jsPDF('l', 'mm', 'legal');

    var options = {
      pagesplit: true
    };

    doc.addHTML( $('.gj_dep_rep_sec'), options, function() {
      doc.save("<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_collection_report");
    });*/
  }

  function Print() {
    var printContents = document.getElementById('gj_dep_rep_sec').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;

    // $('.gj_pdf_input').val(3);
    // $('#gj_coll_rep_form').submit();
  }
</script>

<script>
  $('body').on('click', '.gj_print_but', function(){
    $('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);
    $('.gj_pdf_c_but').hide();
    Print();
  });

  $('body').on('click', '.gj_print_c_but', function(){
    $('.gj_pdf_input').val(2);
    $('#gj_coll_rep_form').submit();
  });

  $('body').on('click', '.gj_pdf_c_but', function(){
    $('.gj_pdf_input').val(1);
    $('#gj_coll_rep_form').submit();
  });

  <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 1){ ?>
    $('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);
    $('.gj_pdf_c_but').hide();
    GPDF();
    $('.gj_pdf_input').val(3);
    $('#gj_coll_rep_form').submit();
  <?php } ?>

  <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 2){ ?>
    /*$('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);
    $('.gj_pdf_c_but').hide();
    Print();*/
    // $('.gj_pdf_input').val(3);
    // $('#gj_coll_rep_form').submit();
  <?php } ?>
</script>

<?php include('../footer.php'); ?>
