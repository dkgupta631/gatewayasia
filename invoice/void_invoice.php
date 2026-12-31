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
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Void Invoice'",$link);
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
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Void Invoice'",$link);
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

  $sqlx= "DELETE FROM `invoice` WHERE invoice_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $sqlxx= "DELETE FROM `invoice_details` WHERE invoice_id = ".$_GET['id'];
  mysql_query($sqlxx,$link); 

  $d_r_ids = [];
  $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id =".$_GET['id']);
  while ($d_rall_row = mysql_fetch_array($d_rec_all_qry)) {
    gw_array_push($d_r_ids, $d_rall_row['receipt_id']);
  }

  if(isset($d_r_ids) && gw_count($d_r_ids) != 0) {
    $ids = gw_implode("','", $d_r_ids);
    $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
    mysql_query($d_r_sqlx,$link);

    $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
    mysql_query($d_rd_sqlx,$link); 
  }
    
  
  $delinfo = 'block';
}

if(isset($_GET['v_id']) && $_GET['v_id'] != '' && gw_num($_GET['v_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Void Invoice'",$link);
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

  $update_void = "UPDATE `invoice` SET `is_delete`=1 WHERE invoice_id='".$_GET['v_id']."'";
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

$form_url = WEB_URL . "invoice/void_invoice.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
    <?php
    $title = "Void";
    if(!empty($_GET['dealtype'])){
        if($_GET['dealtype']=="rental"){
            $title = "$title Rentals";
        }else if($_GET['dealtype']=="deal"){
            $title = "$title Sale Invoice";
        }

    }
    echo " <h1>$title</h1>";
    ?>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Void Invoice List</li>
  </ol>
  <div class="topbackplusadd">
    <!-- <a class="btn btn-primary gj_add_deal_but" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/generate_invoice.php'; ?>" data-original-title="Generate Invoice">Generate Invoice</a> -->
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
      Void Invoice successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>

    <div class="gj_filt_invoice">
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" class="table-form input-main margin-top-50"> 
        <!--<div class="gj_srh_complex_sec">-->
          <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:17%;">
              <option value="">Select Complex</option>
                <?php
                $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                  while($buildrow = mysql_fetch_array($buildings)){
                      $selected = false;
                      if(!empty($_GET["srh_complex"])&&gw_eq($_GET["srh_complex"],$buildrow['bldid'])){
                          $selected=true;
                      }
                      ?>
                  <option value="<?= $buildrow['bldid'] ?>" <?php if($selected==true){echo "selected";}?>><?= $buildrow['name'] ?></option>
                <?php
                  }
                  ?>
          </select>

          <select id="floorselect" name="srh_section" class="srh_section" style="width:17%;">
            <option value="">Select Sub Division</option>
              <?php
              if(!empty($_GET["srh_complex"])&&!empty($_GET["srh_section"])){
                  $floors_all = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$_GET["srh_complex"]."'",$link);
                  while($row = mysql_fetch_array($floors_all)){
                      $selected = false;
                      if(!empty($_GET["srh_section"])&&gw_eq($_GET["srh_section"],$row['building_floor_id'])){
                          $selected=true;
                      }
                      ?>
                      <option value="<?= $row['building_floor_id'] ?>" <?php if($selected==true){echo "selected";}?>><?= $row['floor_no'] ?></option>
                      <?php
                  }
              }
              ?>
          </select>
          
          <select id="unitselect" name="srh_unit" class="gj_srh_unit" style="width:17%;">
            <option value="">Select Unit</option>
              <?php
              if(!empty($_GET["srh_section"])&&!empty($_GET["srh_unit"])){
                  $units_all =  mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".$_GET["srh_section"],$link);;
                   while($row = mysql_fetch_array($units_all)){
                      $selected = false;
                      if(!empty($_GET["srh_unit"])&&gw_eq($_GET["srh_unit"],$row['uid'])){
                          $selected=true;
                      }
                      ?>
                      <option value="<?= $row['uid'] ?>" <?php if($selected==true){echo "selected";}?>><?= $row['unit_no'] ?></option>
                      <?php
                  }
              }
              ?>
          </select>
        <!--</div>-->

        <select name="srh_sale_type" id="srh_sale_type" class="gj_srh_sale_type">
          <option value=""> Select Type</option>
            <option value="Rent" <?php if(!empty($_GET["srh_sale_type"])&&$_GET["srh_sale_type"]=="Rent"){echo "selected";}?>> Rent </option>
            <option value="Sale" <?php if(!empty($_GET["srh_sale_type"])&&$_GET["srh_sale_type"]=="Sale"){echo "selected";}?>> Sale </option>
            <option value="Both" <?php if(!empty($_GET["srh_sale_type"])&&$_GET["srh_sale_type"]=="Both"){echo "selected";}?>> Both </option>
        </select>

        <input type="text" name="srh_cust_no" id="srh_cust_no" value="<?php if(!empty($_GET["srh_cust_no"])){echo $_GET["srh_cust_no"];}?>" class="gj_srh_cust_no" placeholder="Contact No" style="width:17%;">

        <input type="hidden" name="rec_id" id="rec_id" class="gj_rec_id" value="<?php if(isset($_GET['rec_id']) && $_GET['rec_id']) { echo $_GET['rec_id']; } ?>" placeholder="Rec Id">

        <input type="hidden" name="inv_type" id="inv_type" class="gj_inv_type" value="<?php if(isset($_GET['inv_type']) && $_GET['inv_type']) { echo $_GET['inv_type']; } ?>" placeholder="Inv Type Id">

        <!-- <input type="date" name="srh_date" id="srh_date" class="gj_srh_date" placeholder="Date"> -->


        <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
      </form>
    </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Void Invoice</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">         

          <div class="row classforfilterserach">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <input placeholder="Invoice No" class="form-control" type="text" name="inv_no_filter" id="inv_no_filter">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Date" class="form-control" type="date" data-date-format="DD MMMM YYYY" name="inv_date_filter" id="inv_date_filter">
            </div>
            <!--  <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div> -->
        </div>
       
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Invoice No</th>
              <th>Issue Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Invoice Amount</th>
              <th>Balance Amount Paid</th>
              <th>Status</th>
              <th>Balance</th>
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
              $inv_id_qry='';
              $inv_type_qry='';
              $dealtype_qry = '';
              
              if(isset($_GET['dealtype']) && $_GET['dealtype']){
                $dealtype_qry = " AND che.history_type='".$_GET['dealtype']."'";
              }

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']) {
                $inv_compl_qry = " AND a.invoice_complex='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_section']) && $_GET['srh_section']) {
                $inv_sd_qry = " AND a.invoice_sub_division='".$_GET['srh_section']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']) {
                $inv_unt_qry = " AND a.invoice_unit='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_sale_type']) && $_GET['srh_sale_type']) {
                if($_GET['srh_sale_type'] != "Both") {
                  $inv_st_qry = " AND a.invoice_sale_type='".$_GET['srh_sale_type']."'";
                }
              }

              if(isset($_GET['srh_inv_status']) && $_GET['srh_inv_status']) {
                $inv_it_qry = " AND a.status='".$_GET['srh_inv_status']."'";
              }

              $inv_type_qry = " AND a.status=5";

              if(isset($_GET['srh_date']) && $_GET['srh_date']) {
                $inv_date_qry = " AND a.invoice_date='".$_GET['srh_date']."'";
              }

              if(isset($_GET['srh_cust_no']) && $_GET['srh_cust_no']) {
                $inv_cn_qry = " AND a.invoice_customer_contact LIKE '%".$_GET['srh_cust_no']."%'";
              }

              if(gw_num($_SESSION['login_type']) != 5) {
                $hs_del_qry=" AND a.is_delete<>1";
              }

              $invs = [];
              if(isset($_GET['rec_id']) && $_GET['rec_id']) {
                $rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.receipt_id='$_GET[rec_id]'");
                while ($rec_all_row = mysql_fetch_array($rec_all_qry)) {
                  gw_array_push($invs, $rec_all_row['invoice_id']);
                }
              }

              if(gw_count($invs) != 0) {
                $inv_id_qry = " AND a.invoice_id IN (" . gw_implode(',', $invs) . ")";
              }
            
            if(gw_num($role_qu['role_id']) == 15 OR gw_num($role_qu['asigned_role_id']) == 15){
            $where_user=" AND a.user_id='".$user_id."'";  
            
            $result = mysql_query("SELECT  a.*,che.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice as a LEFT JOIN tbl_checklist_history as che ON a.deal_id = che.checlist_his_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.invoice_id IS NOT NULL and $_g_cmplx_qry ".$dealtype_qry.$where_user.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$inv_id_qry.$inv_type_qry);
            }else{
            $result = mysql_query("SELECT  a.*,che.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice as a LEFT JOIN tbl_checklist_history as che ON a.deal_id = che.checlist_his_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.invoice_id IS NOT NULL and $_g_cmplx_qry ".$dealtype_qry.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$inv_id_qry.$inv_type_qry);
            }
            while($row = mysql_fetch_array($result)){
              $rec_avl = 0;
              $inv_net_total  = 0;
              $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row[invoice_id]'");
              while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                  $rec_avl = 1;
                  $inv_net_total = gw_num($inv_net_total) + gw_num($inv_all_row['amount_paid']);
              }

              $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
              $res_row = mysql_fetch_array($res_qry);
              // print_r($res_row);die();
            ?>
            <tr>
              <td>
                <?php echo $row['invoice_no']; ?>

                <?php if(gw_num($row['cron_invoice']) == 1){echo '<span class="badge badge-pill badge-success gj_inv_badge">Auto Invoice</span>';} ?>

                <?php if(gw_num($res_row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>
                
              <td>
                <?php if($row['invoice_date']) {
                  echo gw_date('d-m-Y', gw_strtotime($row['invoice_date']));
                } else {
                  echo "-----";
                } ?>
              </td>

              <td>
                <?php echo $row['complex']; ?>
              </td>

              <td>
                <?php echo $row['flr_no']; ?>
              </td>

              <td>
                <?php echo $row['unit_no']; ?>
              </td>

              <td>
                $ <?php echo $row['invoice_net_total']; ?>
              </td>

              <td>
                <span>$ <?php echo $inv_net_total; ?></span>

                <?php  
                  if(gw_rel($inv_net_total , '>=',  $row['invoice_net_total'])) {
                    echo '<span class="badge badge-pill badge-success label-success gj_inv_badge_paid">Paid</span>';
                  } else if(gw_num($inv_net_total) == 0) {
                    echo '<span class="badge badge-pill badge-danger label-danger gj_inv_badge_paid">Unpaid</span>';                    
                  } else {
                    echo '<span class="badge badge-pill badge-warning label-warning gj_inv_badge_paid">Partial</span>';                    
                  }
                ?>
              </td>   

               <td>
                <?php 
                if(gw_num($row['status']) == 1) {
                  echo "Unpaid";
                } else if(gw_num($row['status']) == 2) {
                  echo "Paid";
                } else if(gw_num($row['status']) == 3) {
                  echo "Partial";
                } else if(gw_num($row['status']) == 4) {
                  echo "Bad Dept";
                } else if(gw_num($row['status']) == 5) {
                  echo "Void";
                } else {
                  echo "-----";
                }
                ?>                  
                </td>   
                             
                <td>
                  $ <?php echo gw_round(gw_num($row['invoice_net_total']) - gw_num($inv_net_total), 2); ?>
                </td> 
             
                <td>
                    <?php if(gw_num($row['invoice_complete']) == 1) { ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_invoice.php?id='.$row['invoice_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } ?>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_invoice.php?id='.$row['invoice_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_invoice.php?pdf=1&id='.$row['invoice_id']; ?>" data-original-title="Generate PDF" target="_blank">Generate PDF</a>

                    <?php if(gw_num($row['invoice_complete']) == 1) { ?>
                        <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                          <!-- <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                        <?php } ?>

                        <a class="btn btn-warning gj_inv_sndml" data-id="<?php echo $row['invoice_id']; ?>" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Send Mail">Send Mail</a>
                    <?php } else { ?>
                        <?php if(gw_num($rec_avl) == 1) {
                          if(gw_num($_SESSION['login_type']) == 5) { ?>
                            <!-- <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php }

                          if(gw_num($_SESSION['login_type']) == 5) { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                          <?php } else { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                          <?php }
                        } else { ?>
                          <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                          <?php } else { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                          <?php } ?>
                        <?php } ?>

                        <a class="btn btn-warning" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Send Mail">Send Mail</a>
                    <?php } ?>

                    <?php if(gw_num($row['status']) == 1) { ?>
                        <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?lead_id='.$_GET['lead_id'].'&inv_id='.$row['invoice_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a>
                    <?php } else { ?>
                      <?php if(gw_num($rec_avl) == 1) { ?>
                        <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/all_receipt.php?inv_id='.$row['invoice_id']; ?>" data-original-title="View Receipt">View Receipt</a>
                      <?php } ?>
                    <?php } ?>

                    <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                      <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_user_log.php?inv_id='.$row['invoice_id']; ?>" data-original-title="User Log">User Log</a>
                    <?php } ?>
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
function deleteInvoice(Id){
    var iAnswer = confirm("Are you sure you want to delete this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/void_invoice.php?id=' + Id;
  }
}

function VoidInvoice(Id){
    var iAnswer = confirm("Are you sure you want to void this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/void_invoice.php?v_id=' + Id;
  }
}
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
      $("#me_void").hide(700);
  }, 7000);

var tablecheck=$('.inv_lists').DataTable( {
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