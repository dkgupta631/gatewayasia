<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$inv_stas = [1,2,3];
require_once __DIR__.'/contract_client_cell.php';
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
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

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `receipt` WHERE receipt_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $sqlxx= "DELETE FROM `receipt_details` WHERE receipt_id = ".$_GET['id'];
  mysql_query($sqlxx,$link); 
    
  
  $delinfo = 'block';
}

if(isset($_GET['v_id']) && $_GET['v_id'] != '' && gw_num($_GET['v_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $update_void = "UPDATE `receipt` SET `is_delete`=1 WHERE receipt_id='".$_GET['v_id']."'";
  mysql_query($update_void,$link); 

  /*$update_void = "UPDATE `invoice_details` SET `is_delete`=1 WHERE invoice_id='".$_GET['v_id']."'";
  mysql_query($update_void,$link); */
    
  
  $voidinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

$form_url = WEB_URL . "invoice/all_receipt.php";
?>
<!-- Content Header (Page header) -->

<style>
/*            .dt-none .dataTables_wrapper {*/
/*    overflow: unset !important;*/
/*    overflow-x: auto !important;*/
/*}*/

.dt-none .dataTables_wrapper::-webkit-scrollbar {
  width: 20px;
}

/* Track */
.dt-none .dataTables_wrapper::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey; 
  border-radius: 10px;
}
 
/* Handle */
.dt-none .dataTables_wrapper::-webkit-scrollbar-thumb {
  background: #3e618c; 
  border-radius: 10px;
}
/*.bdr-table tr th{*/
/*    min-width:180px;*/
/*}*/
</style>
<section class="content-header gj_lead_sec">
    <?php
    $title = "All Receipts";
    if(!empty($_GET['dealtype'])){
        if($_GET['dealtype']=="rental"){
            $title = "Rentals Receipts";
        }else if($_GET['dealtype']=="deal"){
            $title = "Sale Receipts";
        }
    }
    echo " <h1>$title</h1>";
    ?>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Receipt List</li>
  </ol>
  <div class="topbackplusadd">
    <!-- <a class="btn btn-primary gj_add_deal_but" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/generate_invoice.php'; ?>" data-original-title="Generate Receipt">Generate Receipt</a> -->
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>

      <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo 'Void';?> !</h4>
      Void Receipt successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>

    <style>
      /* Filter bar: every control the same height, on one centre line (2026-12-28) */
      .gj_filt_invoice form.input-main{align-items:center}
      .gj_filt_invoice form.input-main select,.gj_filt_invoice form.input-main input:not([type=hidden]){flex:1 1 130px;width:auto!important;min-width:0;height:40px!important;margin:0!important;box-sizing:border-box}
      .gj_filt_invoice .gj_srh_unit_but{display:inline-flex!important;align-items:center;justify-content:center;gap:8px;height:40px!important;min-width:110px;margin:0!important;padding:0 20px!important;border:0!important;border-radius:7px!important;background:#364978!important;color:#fff!important;font-size:13px!important;font-weight:600;line-height:1!important;position:static!important;float:none!important;transform:none!important}
      .inv_lists td:nth-child(2){white-space:nowrap}
      .dt-none .dataTables_wrapper{overflow-x:auto!important}
      .inv_lists td:last-child>div{flex-wrap:wrap;min-width:150px}
      .inv_lists td.gw-cc{min-width:140px}
      .inv_lists td.gw-cc a.gw-cc-no{display:block;margin:0 0 3px!important;color:#364978;font-weight:700;white-space:nowrap}
      .inv_lists td.gw-cc a.gw-cc-no:hover{text-decoration:underline}
      .inv_lists td.gw-cc .gw-cc-name{display:block;color:#475569}
      .inv_lists td.gw-cc .gw-cc-none{display:block;margin-bottom:3px;color:#94a3b8;font-style:italic}
      .gj_filt_invoice .gj_srh_unit_but:hover,.gj_filt_invoice .gj_srh_unit_but:focus{background:#2a3a62!important;color:#fff!important}
    </style>
    <div class="gj_filt_invoice">
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" style="display:flex; gap:15px; flex-wrap:wrap;" class="input-main margin-top-50"> 
        <?php /* keep RCON / SCON type when filtering (2026-12-25) */ if(isset($_GET['dealtype']) && gw_in_array($_GET['dealtype'],array('rental','deal'),true)) { ?><input type="hidden" name="dealtype" value="<?php echo $_GET['dealtype']; ?>"><?php } ?>
        <!--<div class="gj_srh_complex_sec">-->
          <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:14%;">
              <option value="">Select Complex</option>
                <?php
                $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                  while($buildrow = mysql_fetch_array($buildings)){
                      $selected = false;
                      if(!empty($_GET["srh_complex"])&& gw_eq($_GET["srh_complex"],$buildrow['bldid'])){
                          $selected=true;
                      }?>
                  <option value="<?= $buildrow['bldid'] ?>" <?php  if($selected){echo "selected";}?>><?= $buildrow['name'] ?></option>
                <?php
                  }
                  ?>
          </select>

          <select id="floorselect" name="srh_section" class="srh_section" style="width:14%;">
            <option value="">Select Sub Division</option>
              <?php
              if(!empty($_GET["srh_complex"])){
                  $floors_all = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = ".(int)$_GET["srh_complex"],$link);
                  while($row = mysql_fetch_array($floors_all)){
                      $selected = false;
                      if(!empty($_GET["srh_section"])&&gw_eq($_GET["srh_section"],$row['building_floor_id'])){
                          $selected=true;
                      }
                      ?>
                      <option value="<?= $row['building_floor_id'] ?>" <?php  if($selected==true){echo "selected";}?>><?= $row['floor_no'] ?></option>
                      <?php
                  }
              }
              ?>
          </select>
          
          <select id="unitselect" name="srh_unit" class="gj_srh_unit" style="width:14%;">
            <option value="">Select Unit</option>
              <?php
              if(!empty($_GET["srh_section"])){
                  $units_all =  mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".(int)$_GET["srh_section"],$link);;
                  while($row = mysql_fetch_array($units_all)){
                      $selected = false;
                      if(!empty($_GET["srh_unit"])&&gw_eq($_GET["srh_unit"],$row['uid'])){
                          $selected=true;
                      }
                      ?>
                      <option value="<?= $row['uid'] ?>" <?php  if($selected==true){echo "selected";}?>><?= $row['unit_no'] ?></option>
                      <?php
                  }
              }
              ?>
          </select>
        <!--</div>-->

        <select name="srh_inv_status" id="srh_inv_status" class="gj_srh_inv_status" style="width:14%;">
            <option value=""> Select Receipt Type</option>
            <option value="1" <?php  if(!empty($_GET["srh_inv_status"])&&$_GET["srh_inv_status"]=="1"){echo "selected";}?>> Open</option>
            <option value="2" <?php  if(!empty($_GET["srh_inv_status"])&&$_GET["srh_inv_status"]=="2"){echo "selected";}?>> Close</option>
        </select> 

        <input type="text" name="srh_cust_no" id="srh_cust_no" value="<?php  if(!empty($_GET["srh_cust_no"])){echo gw_htmlspecialchars($_GET["srh_cust_no"],ENT_QUOTES,'UTF-8');}?>" class="gj_srh_cust_no" placeholder="Contact No" style="width:14%;">

        <input type="hidden" name="inv_id" id="inv_id" class="gj_inv_id" value="<?php if(isset($_GET['inv_id']) && $_GET['inv_id']) { echo $_GET['inv_id']; } ?>" placeholder="Inv Id" style="width:14%;">

        <input type="date" name="srh_date" id="srh_date" value="<?php  if(!empty($_GET["srh_date"])){echo gw_htmlspecialchars($_GET["srh_date"],ENT_QUOTES,'UTF-8');}?>" class="gj_srh_date" placeholder="Date" style="width:14%;">

        <button type="submit" class="btn gj_srh_unit_but"><i class="fa fa-search"></i> Submit</button>
      </form>
    </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Receipt</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:7px !important; ">         

          <!-- <div class="row classforfilterserach">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">
              <input placeholder="Invoice No" class="form-control" type="text" name="inv_no_filter" id="inv_no_filter">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Date" class="form-control" type="date" data-date-format="DD MMMM YYYY" name="inv_date_filter" id="inv_date_filter">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div>
        </div> -->
       
        <table class="table checklists inv_lists table-bordered table-striped" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Receipt No</th>
              <th>Receipt Date</th>
              <th>Unit Details</th>
              <th>Contract / Client</th>
              <th>Payment Mode</th>
              <th>Remarks</th>
              <th>Amount</th>
              <th>Status</th>
              <!-- <th>Balance</th> -->
              <th>Action</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_del_qry = '';
              $inv_compl_qry='';
              $inv_sd_qry='';
              $inv_unt_qry='';
              $inv_st_qry='';
              $inv_it_qry='';
              $inv_cn_qry='';
              $inv_date_qry='';
              $rec_id_qry='';
              
              $dealtype_qry = '';
              
              if(isset($_GET['dealtype']) && $_GET['dealtype']){
                $dealtype_qry = " AND che.history_type='".$_GET['dealtype']."'";
              }

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']) {
                $inv_compl_qry = " AND a.receipt_complex='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_section']) && $_GET['srh_section']) {
                $inv_sd_qry = " AND a.receipt_sub_division='".$_GET['srh_section']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']) {
                $inv_unt_qry = " AND a.receipt_unit='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_inv_status']) && $_GET['srh_inv_status']) {
                $inv_it_qry = " AND a.status='".$_GET['srh_inv_status']."'";
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']) {
                $inv_date_qry = " AND a.receipt_date='".$_GET['srh_date']."'";
              }

              if(isset($_GET['srh_cust_no']) && $_GET['srh_cust_no']) {
                $inv_cn_qry = " AND a.receipt_customer_contact LIKE '%".$_GET['srh_cust_no']."%'";
              }

              if(gw_num($_SESSION['login_type']) != 5) {
                $hs_del_qry=" AND a.is_delete<>1";
              }

              $recs = [];
              if(isset($_GET['inv_id']) && $_GET['inv_id']) {
                $rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$_GET[inv_id]'");
                while ($rec_all_row = mysql_fetch_array($rec_all_qry)) {
                  gw_array_push($recs, $rec_all_row['receipt_id']);
                }
              }

              if(gw_count($recs) != 0) {
                $rec_id_qry = " AND a.receipt_id IN (" . gw_implode(',', $recs) . ")";
              }
              $inv_type='';
              if (isset($_GET['type'])) {
    $inv_type = " and a.type='" . $_GET['type'] . "'";
}
            if(gw_num($role_qu['role_id']) == 15 OR gw_num($role_qu['asigned_role_id']) == 15){
            $where_user=" AND a.user_id='".$user_id."'";  
            
            $result = mysql_query("SELECT  a.*,che.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt as a LEFT JOIN tbl_checklist_history as che ON a.deal_id = che.checlist_his_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.receipt_id IS NOT NULL and $_g_cmplx_qry ".$dealtype_qry.$where_user.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$rec_id_qry.$inv_type." order by receipt_date Desc");
            }else{
            $result = mysql_query("SELECT  a.*,che.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt as a LEFT JOIN tbl_checklist_history as che ON a.deal_id = che.checlist_his_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.receipt_id IS NOT NULL and $_g_cmplx_qry ".$dealtype_qry.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$rec_id_qry.$inv_type." order by receipt_date Desc");
            }
            while($row = mysql_fetch_array($result)){
              $rec_avl = 0;
              $inv_amont = 0;
              $rec_amont = 0;
              $inv_r_ids = [];
              $rec_r_ids = [];

              $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
                $res_row = mysql_fetch_array($res_qry);
              // print_r($res_row);die();

              $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.receipt_id='$row[receipt_id]'");
              while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                  $rec_avl = 1;
                  gw_array_push($inv_r_ids, $inv_all_row['invoice_id']);
              }

              if(gw_count($inv_r_ids) != 0) {
                $inv_id_qry = " AND a.invoice_id IN (" . gw_implode(',', $inv_r_ids) . ")";
                $result_iv = mysql_query("SELECT a.* FROM invoice as a WHERE a.status IN (" . gw_implode(',', $inv_stas) . ")".$inv_id_qry);
                while($row_iv = mysql_fetch_array($result_iv)){
                  $inv_amont = gw_num($inv_amont) + gw_num($row_iv['invoice_net_total']);

                  $inv_r_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row_iv[invoice_id]'");
                  while ($inv_r_all_row = mysql_fetch_array($inv_r_all_qry)) {
                      gw_array_push($rec_r_ids, $inv_r_all_row['receipt_id']);
                  }
                }
              }

              if(gw_count($rec_r_ids) != 0) {
                $result_rc = mysql_query("SELECT a.* FROM receipt as a WHERE a.receipt_id IN (" . gw_implode(',', $rec_r_ids) . ")");
                while($row_rc = mysql_fetch_array($result_rc)){
                  $rec_amont = gw_num($rec_amont) + gw_num($row_rc['receipt_net_amount_paid']);
                }
              }
            ?>
            <tr>
              <td>
                <?php echo $row['receipt_no']; ?>

                <?php if(gw_num($res_row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>
                
              <td>
                <?php if($row['receipt_date']) {
                  echo gw_date('d-m-Y', gw_strtotime($row['receipt_date']));
                } else {
                  echo "-----";
                } ?>
              </td>

              <?php // Complex / Sub Division / Unit in one column, same format as contract_list.php (2026-12-28)
              $unit_details = array();
              foreach (array('complex', 'flr_no', 'unit_no') as $unit_part) { $unit_details[] = gw_trim((string)$row[$unit_part]) !== '' ? gw_trim((string)$row[$unit_part]) : '---'; } ?>
              <td><?php echo gw_htmlspecialchars(gw_implode(' / ', $unit_details), ENT_QUOTES, 'UTF-8'); ?></td>
              <?php echo gateway_contract_client_cell($row['checlist_his_id'], $row['receipt_customer_name'], $link); ?>

              <td><?php echo $row['receipt_payment_method']; ?></td>
              <td><?php echo $row['receipt_remarks']; ?></td>

              <td>
                $ <?php echo gw_round($row['receipt_net_amount_paid'], 2); ?>
              </td>

              <td>
                <?php 
                if(gw_num($row['status']) == 1) {
                  echo "Open";
                } else if(gw_num($row['status']) == 2) {
                  echo "Close";
                } else {
                  echo "-----";
                }
                ?>                  
              </td>  

              <!-- <td>
                $ <?php echo gw_round(gw_num($inv_amont) - gw_num($rec_amont), 2); ?>
              </td> -->  
             
                <td>
                  <div style="display:flex;">
                        <?php if(gw_num($row['status']) == 2) { ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?id='.$row['receipt_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } ?>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_receipt.php?id='.$row['receipt_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_receipt.php?pdf=1&id='.$row['receipt_id']; ?>" data-original-title="Generate PDF" target="_blank">Generate PDF</a>

                    <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteRecept(<?php echo $row['receipt_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    <?php } else { ?>
                      <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidRecept(<?php echo $row['receipt_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                    <?php } ?>
                    
                    <?php if(gw_num($rec_avl) == 1) { ?>
                      <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/all_invoice.php?rec_id='.$row['receipt_id']; ?>" data-original-title="View Invoice">View Invoice</a>

                      <?php  
                        if(isset($_GET['inv_id']) && $_GET['inv_id']) { 
                          $invs_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.status=3 AND a.invoice_id='$_GET[inv_id]'");
                          if ($invs_all_row = mysql_fetch_array($invs_all_qry)) { ?>
                            <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?lead_id='.$row['lead_id'].'&inv_id='.$_GET['inv_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a>
                          <?php }
                        }
                      ?>
                    <?php } ?>
                      
                  </div>
                </td>  
             
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
     
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteRecept(Id){
    var iAnswer = confirm("Are you sure you want to delete this receipt ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/all_receipt.php?id=' + Id;
  }
}

function VoidInvoice(Id){
    var iAnswer = confirm("Are you sure you want to void this receipt ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/all_receipt.php?v_id=' + Id;
  }
}
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
      $("#me_void").hide(700);
  }, 7000);

var tablecheck=$('.inv_lists').DataTable( {
        responsive: false, // keep the Action buttons visible; narrow screens scroll sideways
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#inv_no_filter').on( 'keyup', function () {
    tablecheck
        .columns( 0 )
        .search( this.value )
        .draw();
} );

 $('#inv_date_filter').on( 'change', function () {
    var d = new Date(this.value),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

    if (month.length < 2) 
        month = '0' + month;
    if (day.length < 2) 
        day = '0' + day;

    var fd = [day, month, year].join('-');

    // alert(fd);

    tablecheck
        .columns( 1 )
        .search( fd )
        .draw();
} );

});
 
 /*$('#searchleed').on('click', function () {

          var agentid = $('#txtagent').val();
          var checklistdate =$('#datefilterforchecklist').val();
        var contact = $('#txtcontactno').val();
         // alert(agentid);
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."booking/ajax_agent_search.php"; ?>',
          
          data: {agentid : agentid,checklistdate : checklistdate,contact : contact},
          success: function(data){
            $('#searchchecklist').html(data);
           
          },
         
        });
        });*/


</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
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

    $('body').on('click', '.gj_inv_sndml', function(){
      if($(this).attr('data-id')) {
        var inv_id = $(this).attr('data-id');
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."invoice/ajax_send_mail.php"; ?>',
          
          data: {inv_id : inv_id, type : 'send_mail'},
          success: function(data){
            // $('#unitselect').html(data);
            if(data == 1) {
              alert('Mail Send Successfully')
            } else if(data == 2) {
              alert('Mail Send Failed')
            } else {
              alert('No Action Performed, Please try after sometime')
            }           
          },         
        });
      }
    });
  });
</script>

<?php include('../footer.php'); ?>
