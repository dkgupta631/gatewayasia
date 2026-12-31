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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Adjustment Receipt'",$link);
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

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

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
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Adjustment Receipt</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Adjustment Receipt List</li>
  </ol>
  <div class="topbackplusadd">
    <?php if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){ ?>
        <!-- <a class="btn btn-primary gj_add_deal_but" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?lead_id='.$_GET['lead_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a> -->
    <?php } ?>

          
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
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Adjustment Receipt</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>

            <?php 
              $lead_id = 0;
              if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
                $lead_id = $_GET['lead_id'];
              }

              $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') and $_g_cmplx_qry ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
              $row_deal = mysql_fetch_array($result_deal);
              
              if(isset($row_deal['complex']) && $row_deal['complex']) {
                echo '<li class="active"><a href="javascript:void(0);">'.$row_deal['complex'].'</a></li>';
              }

              if(isset($row_deal['sub_division']) && $row_deal['sub_division']) {
                echo '<li class="active"><a href="javascript:void(0);">'.$row_deal['sub_division'].'</a></li>';
              }

              if(isset($row_deal['unit_no']) && $row_deal['unit_no']) {
                echo '<li class="active"><a href="javascript:void(0);">'.$row_deal['unit_no'].'</a></li>';
              }
            ?>
          </ol>
        </div>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">       
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Receipt No</th>
              <th>Receipt Date</th>
              <th>Invoice No</th>
              <th>Receipt Amount</th>
              <th>Invoice Amount</th>
              <th>Remark</th>
              <th>Adjust Amount</th>
              <!-- <th>Action</th>               -->
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_del_qry = '';
              if(gw_num($_SESSION['login_type']) != 5) {
                // $hs_del_qry=" AND a.is_delete<>1";
              }

              $rec_id_qry='';

              $recs = [];

              /*if(sizeof($recs) != 0) {
                $rec_id_qry = " AND a.receipt_id IN (" . implode(',', $recs) . ")";
              }*/
              
              $result = mysql_query("SELECT a.*, receipt.*, receipt_details.*, invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt_adjustment as a LEFT JOIN receipt ON receipt.receipt_id = a.receipt_id LEFT JOIN receipt_details ON receipt_details.receipt_detail_id = a.receipt_detail_id LEFT JOIN invoice ON invoice.invoice_id = a.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.receipt_id IS NOT NULL AND a.lead_id=".$lead_id);
              
              while($row = mysql_fetch_array($result)){
                /*$rec_avl = 0;

                $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
                $res_row = mysql_fetch_array($res_qry);
                // print_r($res_row);die();

                $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.receipt_id='$row[receipt_id]'");
                while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                    $rec_avl = 1;
                }*/
              ?>
            <tr>
              <td>
                <?php echo $row['receipt_no']; ?>
              </td>

              <td>
                <?php if($row['receipt_date']) {
                  echo gw_date('d-m-Y', gw_strtotime($row['receipt_date']));
                } else {
                  echo "-----";
                } ?>
              </td>

              <td>
                <?php echo $row['invoice_no']; ?>
              </td>  

              <td>
                $ <?php echo $row['amount_paid']; ?>
              </td>                

              <td>
                $ <?php echo $row['invoice_net_total']; ?>
              </td>

              <td>
                <?php echo $row['adj_remark']; ?>
              </td>

              <td>
                <?php if(gw_num($row['adj_action']) == 1) {
                  echo "Add : ";
                } else {
                  echo "Deducted : ";
                } ?>
                $ <?php echo str_replace('-', '', $row['adj_amount']); ?>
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
function deleteRecept(Id, lead_id){
    var iAnswer = confirm("Are you sure you want to delete this receipt ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/receipt_list.php?id=' + Id + '&lead_id=' + lead_id;
  }
}

function VoidRecept(Id, lead_id){
    var iAnswer = confirm("Are you sure you want to void this receipt ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/receipt_list.php?v_id=' + Id + '&lead_id=' + lead_id;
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

   $('#recp_no_filter').on( 'keyup', function () {
    tablecheck
        .columns( 0 )
        .search( this.value )
        .draw();
} );

 $('#recp_date_filter').on( 'change', function () {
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
<?php include('../footer.php'); ?>