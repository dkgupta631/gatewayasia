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
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Discperancy  Records'",$link);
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
if(isset($_GET['inv_id']) && $_GET['inv_id'] != '' && gw_num($_GET['inv_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Discperancy  Records'",$link);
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

  $sqlx= "DELETE FROM `invoice` WHERE invoice_id = ".$_GET['inv_id'];
  mysql_query($sqlx,$link); 
  $sqlxx= "DELETE FROM `invoice_details` WHERE invoice_id = ".$_GET['inv_id'];
  mysql_query($sqlxx,$link); 

  $d_r_ids = [];
  $d_inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id=".$_GET['inv_id']);
  while ($d_all_row = mysql_fetch_array($d_inv_all_qry)) {
    gw_array_push($d_r_ids, $d_all_row['receipt_id']);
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

if(isset($_GET['chk_id']) && $_GET['chk_id'] != '' && gw_num($_GET['chk_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Discperancy  Records'",$link);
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
  
  $d_chk_qry = mysql_query("SELECT a.* FROM tbl_checklist_history as a WHERE a.checlist_his_id=".$_GET['chk_id']);
  if($d_all_row = mysql_fetch_array($d_chk_qry)) {
    $sqlx= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$_GET['chk_id'];
    mysql_query($sqlx,$link); 
    $sqlxx= "DELETE FROM `tbl_contract` WHERE contract_booking_id = ".$_GET['chk_id'];
    mysql_query($sqlxx,$link); 

    $sqlxxx= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$d_all_row['checklist_forin_id'];
    mysql_query($sqlxxx,$link);

    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$d_all_row['history_unit']."'";  
    mysql_query($sqllead_unt_up,$link);  

    $d_i_ids = [];
    $d_inv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.deal_id=".$_GET['chk_id']);
    while ($d_iall_row = mysql_fetch_array($d_inv_all_qry)) {
      gw_array_push($d_i_ids, $d_iall_row['invoice_id']);
    }  

    if(isset($d_i_ids) && gw_count($d_i_ids) != 0) {
      $i_ids = gw_implode("','", $d_i_ids);
      $d_i_sqlx= "DELETE FROM `invoice` WHERE invoice_id IN ('".$i_ids."')";
      mysql_query($d_r_sqlx,$link);

      $d_id_sqlx= "DELETE FROM `invoice_details` WHERE invoice_id IN ('".$i_ids."')";
      mysql_query($d_rd_sqlx,$link); 

      $d_r_ids = [];
      $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id IN ('".$i_ids."')");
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
    }
  }    
  
  $delinfo = 'block';
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

$form_url = WEB_URL . "invoice/discperancy_records.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Discrepancy  Records</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Discrepancy  Records List</li>
  </ol>
  <div class="topbackplusadd andisplkiprecrdz " style="position:unset; display:flex; justify-content:flex-start; margin-top:10px !important;">
    <a class="btn btn-primary  gj_Delete_Invoice" style="width:fit-content; padding:2px 10px !important; font-size:14px !important;" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Delete Invoice" data-gw-own-confirm id="gj_Delete_Invoice" style="position:unset;">Delete Invoice</a>

    <a class="btn btn-primary  gj_Delete_Contract" style="width:fit-content; padding:2px 10px !important; font-size:14px !important;" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Delete Contract" data-gw-own-confirm id="gj_Delete_Contract" style="position:unset;">Delete Contract</a>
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
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" class="table-form input-main "> 
        <!--<div class="gj_srh_complex_sec">-->
          <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:28%;">
              <option value="">Select Complex</option>
              <?php
              $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
              while($buildrow = mysql_fetch_array($buildings)){
                  $selected = false;
                  if(!empty($_GET["srh_complex"])&& gw_eq($_GET["srh_complex"],$buildrow['bldid'])){
                      $selected=true;
                  }
                  ?>
                  <option value="<?= $buildrow['bldid'] ?>" <?php if($selected){echo "selected";}?>><?= $buildrow['name'] ?></option>
                  <?php
              }
              ?>
          </select>

          <select id="floorselect" name="srh_section" class="srh_section" style="width:28%;">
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
          
          <select id="unitselect" name="srh_unit" class="gj_srh_unit" style="width:28%;">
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

        <!-- <input type="date" name="srh_date" id="srh_date" class="gj_srh_date" placeholder="Date"> -->


        <button type="submit" class="btn btn-primary gj_srh_unit_but anjkldpsdkddjddj">Submit</button>
      </form>
    </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Invoice Discperancy  Records</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">          
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>
                <span class="gj_chkall_spn">
                    <input type="checkbox" id="ckbCheckAll" name="ckbCheckAll" />
                    <!--<label for="ckbCheckAll">Check all</label>-->
                </span>
              </th>
              <th>Invoice No</th>
              <th >Issue Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Invoice Amount</th>
              <th style="min-width:150px;">Balance Amount Paid</th>
              <th>Status</th>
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

              $hs_clx_qry='';
              $hs_flr_qry='';
              $hs_unt_qry='';

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']) {
                $inv_compl_qry = " AND a.invoice_complex='".$_GET['srh_complex']."'";
                $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_section']) && $_GET['srh_section']) {
                $inv_sd_qry = " AND a.invoice_sub_division='".$_GET['srh_section']."'";
                $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_section']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']) {
                $inv_unt_qry = " AND a.invoice_unit='".$_GET['srh_unit']."'";
                $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_sale_type']) && $_GET['srh_sale_type']) {
                if($_GET['srh_sale_type'] != "Both") {
                  $inv_st_qry = " AND a.invoice_sale_type='".$_GET['srh_sale_type']."'";
                }
              }

              if(isset($_GET['srh_inv_status']) && $_GET['srh_inv_status']) {
                $inv_it_qry = " AND a.status='".$_GET['srh_inv_status']."'";
              }

              if(isset($_GET['inv_type']) && $_GET['inv_type']) {
                if($_GET['inv_type'] == "Void") {
                  $inv_type_qry = " AND a.status=5";
                }
              }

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
            $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.invoice_id IS NOT NULL".$where_user.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$inv_id_qry.$inv_type_qry);
           // die();
               
           }else{
          $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.invoice_id IS NOT NULL".$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$inv_id_qry.$inv_type_qry);
           }
            while($row = mysql_fetch_array($result)){
              if(!isset($row['unit_no']) && !$row['unit_no']) {
                $rec_avl = 0;
                $inv_net_total  = 0;
                $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row[invoice_id]'");
                while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                    $rec_avl = 1;
                    $inv_net_total = gw_num($inv_net_total) + gw_num($inv_all_row['amount_paid']);
                }

                $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
                $res_row = mysql_fetch_array($res_qry);
                // print_r($res_row);die(); ?>
                <tr>
                  <td><input type="checkbox" name="check[]" value="<?php echo $row['invoice_id']; ?>" class="checkBoxClass"></td>
                  <td>
                    <?php echo $row['invoice_no']; ?>

                    <?php if(gw_num($row['cron_invoice']) == 1){echo '<span class="badge badge-pill badge-success gj_inv_badge">Contract</span>';} ?>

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
                      <div style="display:flex;">
                            <?php if(gw_num($row['invoice_complete']) == 1) { ?>
                            <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_invoice.php?id='.$row['invoice_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                        <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_invoice.php?id='.$row['invoice_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_invoice.php?pdf=1&id='.$row['invoice_id']; ?>" data-original-title="Generate PDF" target="_blank">Generate PDF</a>

                        <?php if(gw_num($row['invoice_complete']) == 1) { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteInvoice(<?php echo $row['invoice_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                            <a class="btn btn-warning gj_inv_sndml" data-id="<?php echo $row['invoice_id']; ?>" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Send Mail">Send Mail</a>
                        <?php } else { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteInvoice(<?php echo $row['invoice_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                            <a class="btn btn-warning" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Send Mail">Send Mail</a>
                        <?php } ?>

                        <?php if(gw_num($row['status']) == 1) { ?>
                            <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?lead_id='.$_GET['lead_id'].'&inv_id='.$row['invoice_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a>
                        <?php } else { ?>
                          <?php if(gw_num($rec_avl) == 1) { ?>
                            <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/all_receipt.php?inv_id='.$row['invoice_id']; ?>" data-original-title="View Receipt">View Receipt</a>
                          <?php } ?>
                        <?php } ?>
                      </div>
                    </td>  
                 
                </tr>
              <?php } 
            }
            ?>
          </tbody>
        </table>
     
      </div>
      <!-- /.box-body -->

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; margin-top:15px;">
        <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th>
                <span class="gj_chkall_spn">
                    <input type="checkbox" id="gj_con_chkCheckAll" name="gj_con_chkCheckAll" />
                    <!--<label for="gj_con_chkCheckAll">Check all</label>-->
                </span>
              </th>
              <th>Contract ID</th>
              <th style="min-width:80px;">Total Days to Expire</th>
              <!--<th>Book Id</th>-->
              <th>Lead ID</th>
              <!--<th>Renter</th>-->
              
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
                           
              <th>Renter</th>
              <th>Owner</th>
              <!-- <th>Employee</th> -->
              <th>Status</th>
              <th>Type</th>
              <th>Active/Inactive</th>
              <th>Generate Contract</th>
            </tr>
          </thead>
          <tbody>
            <?php
               if(gw_num($role_qu['role_id']) == 15 OR gw_num($role_qu['asigned_role_id']) == 15){
               $qa = " AND tbl_checklist_history.user_id='$user_id' ";
              $result_qry = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_add_owner.o_name, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status='confirmed' AND tbl_checklist_history.contract_generated_status=1".$qa.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.history_date DESC");
               }else{
                $result_qry = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_add_owner.o_name, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status='confirmed' AND tbl_checklist_history.contract_generated_status=1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.history_date DESC");
               }
              while($row = mysql_fetch_array($result_qry)){ 
                if(!$row['contreact_ref_no']){        
                  $table = 'tbl_add_unit';
                  $idcolumn = 'uid';
                  $itemurl='unit/viewunit.php?id=';
                  $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row['history_unit']."'");
                  $blockdetail = mysql_fetch_array($blokandowner);

                  $now = gw_date('Y-m-d');
                  $now_7 = gw_date('Y-m-d',gw_strtotime('-7 days',gw_strtotime($row['contract_check_out'])));
                  
                  $swch_url = $switch_url.'&chk_his='.$row['checklist_forin_id'].'&type='.$row['history_type']; ?>
                  <tr>
                    <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                    <td><input type="checkbox" name="con_check[]" value="<?php echo $row['checlist_his_id']; ?>" class="gj_con_checkBoxClass"></td>
                    <td>
                      <?php  
                        if(isset($row['contract_check_out']) && $row['contract_check_out'] && gw_rel($now , '>=',  $row['contract_check_out'])) {
                          echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                          echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                        } else {
                          echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                        }
                      ?>

                      <?php if(gw_num($row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                    </td>

                    <td>
                      <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        $now_time = time(); // or your date as well
                        $con_exp = gw_strtotime($row['contract_check_out']);
                        $exp_con = gw_num($con_exp) - gw_num($now_time);
                        $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                        echo $exp_con.'Days(s)';
                        /*if($exp_con > 0) {
                        } else {
                          echo "------";
                        }*/
                      } else {
                        echo "------";
                      }
                      ?>

                      <p>
                        <?php  
                        if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                          echo gw_date('d-m-Y', gw_strtotime($row['contract_checkin'])).' / ';
                        }

                        if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                          echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out']));                  
                        }
                        ?>
                      </p>
                    </td>
                    <!-- <td>
                      <?php echo $row['checklist_lead_id']; ?>
                     </td> -->                  

                    <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank" class="td-a-hover"><?php echo $row['checklist_lead_id']; ?></a></td>

                    <td ><?php echo $row['complex']; ?></td>
                    
                    <td ><?php echo $row['flr_no']; ?></td>

                    <td><a class="td-a-hover" href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                    
                    <td ><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                    <td ><?php echo $row['o_name']; ?></td>


                    
                    
                    <!-- <td ><?php echo $row['e_name']; ?></td> -->
                    <td>
                      <?php if($row['contract_generated_status']=='0'){
                        echo '<span class="label label-danger">Contract Not generated</span>';
                      }elseif($row['contract_generated_status']=='1'){ 

                         echo '<span class="label label-success">Contract gnerated</span>';
                      }

                      ?>
                    </td>

                    <td>
                      <?php echo $row['history_type']; ?>
                     </td>

                    <td>
                      <?php if($row['contract_status']=='0'){
                        echo '<span class="label label-danger">Expired</span>';
                      }elseif($row['contract_status']=='1'){ 

                         echo '<span class="label label-success">Active</span>';
                      }
                      ?>

                      <?php if($row['c_status']=='1'){
                         echo '<span class="label label-success">Open</span>';
                      }elseif($row['c_status']=='2'){ 
                         echo '<span class="label label-warning">Ended</span>';
                      }elseif($row['c_status']=='3'){ 
                        echo '<span class="label label-danger">Closed</span>';
                      }
                      ?>
                    </td>
                    <td>
                      <?php if($row['contract_generated_status']=='0'){  ?>
                          <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                            <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                          <?php } else { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                          <?php } ?>
                     <?php }else if($row['contract_generated_status']=='1'){ ?>
                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a> -->

                          <a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['checlist_his_id']; ?>);">Delete Contract</a>
                    <?php } ?>
                     <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>

                            <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">Print</a>

                            <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a>

                            <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>

                            <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                              <i class="fa fa-file" aria-hidden="true"></i>

                            </a>

                            <?php if($row['deposit_avilable']=='1'){  ?>
                                <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                            <?php } ?>


                            <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                                <div class="modal-dialog">

                                  <!-- Modal content-->
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                                      <h4 class="modal-title">Contract Documents</h4>
                                    </div>
                                    <div class="modal-body">
                                      <div class="row">
                                        <div class="col-md-6">
                                      <div class="form-group">
                                            <label for="txtFBuilding">Contract Document</label>
                                            <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                          </div>
                                        </div>
                                        <div class="col-md-6">
                                          <div class="form-group">
                                                <label for="txtFBuilding">Witness Document</label>
                                                <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                              </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                  </div>

                                </div>
                              </div>


                     <?php } ?>
                        <?php if((gw_num($row['contract_extension']) == 2) || (gw_num($row['c_status']) == 3)){ ?>
                          <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                        <?php } ?>
                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->
                    </td>  
                    
                  </tr>
                <?php } 
              } mysql_close($link); ?>
          </tbody>
        </table>
      </div>
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteInvoice(Id){
    var iAnswer = confirm("Are you sure you want to delete this Invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/discperancy_records.php?inv_id=' + Id;
  }
}

function deleteContract(Id){
    var iAnswer = confirm("Are you sure you want to delete this Contract ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/discperancy_records.php?chk_id=' + Id;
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

<script>
  $(document).ready(function () {
      $("#ckbCheckAll").click(function () {
          $(".checkBoxClass").prop('checked', $(this).prop('checked'));
      });
      
      $(".checkBoxClass").change(function(){
          if (!$(this).prop("checked")){
              $("#ckbCheckAll").prop("checked",false);
          }
      });

      $('#gj_Delete_Invoice').on('click',function(){
          var all = [];
          $("input:checkbox[class=checkBoxClass]:checked").each(function () {
              all.push($(this).val());
          });
          if (all.length === 0) {
              alert('Please Select atleast one check box');
          } else {
              var iiAnswer = confirm("Are you sure you want to delete this Invoices ?");
              if(iiAnswer){
                $.ajax({
                    type: 'post',
                    url : '<?php echo WEB_URL."ajax/delete_records.php"; ?>',
                    data: {ids: all, type: 'invoice'},
                    success: function(data){
                        if(data == 0){
                            alert('Records Deleted Successfully!');
                            window.location.reload();
                        } else {
                            alert('Deleted Failed');
                        }
                    }
                });
              }
          }
      });

      $("#gj_con_chkCheckAll").click(function () {
          $(".gj_con_checkBoxClass").prop('checked', $(this).prop('checked'));
      });
      
      $(".gj_con_checkBoxClass").change(function(){
          if (!$(this).prop("checked")){
              $("#gj_con_chkCheckAll").prop("checked",false);
          }
      });

      $('#gj_Delete_Contract').on('click',function(){
          var con_all = [];
          $("input:checkbox[class=gj_con_checkBoxClass]:checked").each(function () {
              con_all.push($(this).val());
          });
          if (con_all.length === 0) {
              alert('Please Select atleast one check box');
          } else {
              var iiAnswer = confirm("Are you sure you want to delete this Contracts ?");
              if(iiAnswer){
                $.ajax({
                    type: 'post',
                    url : '<?php echo WEB_URL."ajax/delete_records.php"; ?>',
                    data: {ids: con_all, type: 'contract'},
                    success: function(data){
                        if(data == 0){
                            alert('Records Deleted Successfully!');
                            window.location.reload();
                        } else {
                            alert('Deleted Failed');
                        }
                    }
                });
              }
          }
      });
  });
</script>

<?php include('../footer.php'); ?>