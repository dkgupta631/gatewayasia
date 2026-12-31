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
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Deposit History'",$link);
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
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

$form_url = WEB_URL . "invoice/deposit_history.php";
?>
<!-- Content Header (Page header) -->
<style>
    .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 0.2em !important;
}
</style>
<section class="content-header gj_lead_sec">
  <h1>Deposit History</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Deposit History List</li>
  </ol>
  <div class="topbackplusadd">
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
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" style="display:flex; gap:15px; flex-wrap:wrap; " class="table-form input-main margin-top-50"> 
        <?php /* keep RCON / SCON type when filtering (2026-12-25) */ if(isset($_GET['type']) && gw_in_array($_GET['type'],array('rental','deal'),true)) { ?><input type="hidden" name="type" value="<?php echo $_GET['type']; ?>"><?php } ?>
        <!--<div class="gj_srh_complex_sec">-->
          <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:20%;">
              <option value="">Select Complex</option>
                <?php
                $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                  while($buildrow = mysql_fetch_array($buildings)){
                      $selected = false;
                      if(!empty($_GET["srh_complex"])&& gw_eq($_GET["srh_complex"],$buildrow['bldid'])){
                          $selected=true;
                      }
                      ?>
                  <option value="<?= $buildrow['bldid'] ?>" <?php if($selected){echo "selected";}?> ><?= $buildrow['name'] ?></option>
                <?php
                  }
                  ?>
          </select>

          <select id="floorselect" name="srh_section" class="srh_section" style="width:20%;">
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
          
          <select id="unitselect" name="srh_unit" class="gj_srh_unit" style="width:20%;">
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

        <!-- <input type="text" name="srh_cust_no" id="srh_cust_no" class="gj_srh_cust_no" placeholder="Contact No"> -->

        <input type="date" name="srh_date" id="srh_date" value="<?php if(!empty($_GET["srh_date"])){echo gw_htmlspecialchars((string)$_GET["srh_date"], ENT_QUOTES, 'UTF-8');}?>" class="gj_srh_date" placeholder="Date" style="width:20%;">


        <button type="submit" class="btn btn-success gj_srh_unit_but" style="border-radius:7px;">Submit</button>
      </form>
    </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Deposit History</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body bdr-0 input-main bdr-table dt-none  " >          
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th style="min-width:150px;">Contract ID</th>
              <th>Contract Status</th>
              <th>Unit No</th>
              <th>Date</th>
              <th>Description</th>
              <th style="min-width:150px;">Payment Method</th>
              <th>Amount</th>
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

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']) {
                $inv_compl_qry = " AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_section']) && $_GET['srh_section']) {
                $inv_sd_qry = " AND tbl_building_floor.building_floor_id='".$_GET['srh_section']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']) {
                $inv_unt_qry = " AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']) {
                $inv_date_qry = " AND a.deposit_date='".$_GET['srh_date']."'";
              }

              /*if(isset($_GET['srh_cust_no']) && $_GET['srh_cust_no']) {
                $inv_cn_qry = " AND a.invoice_customer_contact LIKE '%".$_GET['srh_cust_no']."%'";
              }*/
              $inv_type='';
              if (isset($_GET['type'])) {
    $inv_type = " and a.type='" . $_GET['type'] . "'";
}
              
              if(gw_num($role_qu['role_id']) == 15 OR gw_num($role_qu['asigned_role_id']) == 15){
            $where_user=" AND a.user_id='".$user_id."'";       

            $result = mysql_query("SELECT a.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.deposit_id IS NOT NULL".$where_user.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_date_qry.$inv_type);
              }else{
          $result = mysql_query("SELECT a.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.deposit_id IS NOT NULL".$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_date_qry.$inv_type);
        
              }
            while($row = mysql_fetch_array($result)){
              
            ?>
            <tr>
              <td>
                <?php echo $row['contreact_ref_no']; ?>
              </td>
                
              <td>
                <?php if(gw_num($row['c_status']) == 1) {
                  echo '<p class="badge badge-pill badge-success label-success gj_inv_badge">Open</p>';
                } if(gw_num($row['c_status']) == 2) {
                  echo '<p class="badge badge-pill badge-success label-primary gj_inv_badge">Ended</p>';
                } if(gw_num($row['c_status']) == 3) {
                  echo '<p class="badge badge-pill badge-success label-danger gj_inv_badge">Closed</p>';
                } ?>

                <?php if(gw_num($row['contract_extension']) == 2) {
                  echo '<p class="badge badge-pill badge-success label-warning gj_inv_badge">Contract Terminated</p>';
                } ?>
              </td>

              <td>
                <?php echo $row['unit_no']; ?>
              </td>

              <td>
                <?php if(isset($row['deposit_date']) && $row['deposit_date']) { 
                  echo gw_date('d-m-Y', gw_strtotime($row['deposit_date']));
                } else {
                  echo "------";
                } ?>
              </td>

              <td>
                <?php echo $row['deposit_desc']; ?>
              </td>

              <td>
                <?php echo $row['deposit_pay_method']; ?>
              </td>

              <td>
                $ <?php echo $row['depodit_amount']; ?>
              </td>  

              <td>
                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/con_deposit_receipt.php?c_id='.$row['contract_id']; ?>" data-original-title="View">View Receipt</a>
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
    window.location = '<?php echo WEB_URL; ?>invoice/deposit_history.php?id=' + Id;
  }
}

function VoidInvoice(Id){
    var iAnswer = confirm("Are you sure you want to void this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/deposit_history.php?v_id=' + Id;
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