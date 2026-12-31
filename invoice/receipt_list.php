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
require_once __DIR__.'/../contract/grouped_invoice_helpers.php';
require_once __DIR__.'/contract_client_banner.php';
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$inv_stas = [1,2,3];

function gateway_receipt_list_filter($params) {
  $booking=isset($params['deal_id']) ? gw_max(0,(int)$params['deal_id']) : 0;
  $lead=isset($params['lead_id']) ? gw_max(0,(int)$params['lead_id']) : 0;
  $where=array();
  if($booking)$where[]='a.deal_id='.$booking;
  if($lead)$where[]='a.lead_id='.$lead;
  return $where ? gw_implode(' AND ',$where) : '1=0';
}
$gatewayReceiptListWhere=gateway_receipt_list_filter($_GET);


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

  /*$update_void = "UPDATE `receipt_details` SET `is_delete`=1 WHERE receipt_id='".$_GET['v_id']."'";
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
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Receipt</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Receipt List</li>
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
    <?php echo gateway_contract_client_banner($_GET, $link); ?>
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
        <h3 class="box-title">Receipt</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>

            <?php 
              $lead_id = 0;
              if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
                $lead_id = $_GET['lead_id'];
              }

              $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status='confirmed' and $_g_cmplx_qry ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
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
      

      <div class="box-body input-main dt-none">
          <div class="row classforfilterserach gj_invlst_classforfilterserach abhchcjccjx">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <input placeholder="Receipt No" class="form-control" type="text" name="recp_no_filter" id="recp_no_filter">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Date" class="form-control" type="date" data-date-format="DD MMMM YYYY" name="recp_date_filter" id="recp_date_filter">
            </div>
            <!--  <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div> -->
        </div>

        <input type="hidden" name="inv_id" id="inv_id" class="gj_inv_id" value="<?php if(isset($_GET['inv_id']) && $_GET['inv_id']) { echo $_GET['inv_id']; } ?>" placeholder="Inv Id">
       
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Receipt No</th>
              <th>Issue Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Payment Method</th>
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
              if(gw_num($_SESSION['login_type']) != 5) {
                $hs_del_qry=" AND a.is_delete<>1";
              }

              $rec_id_qry='';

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
              $rqry = "SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no 
FROM receipt as a 
LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.receipt_unit 
LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id 
LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id 
WHERE ($_g_cmplx_qry) AND " . $gatewayReceiptListWhere . $hs_del_qry . $rec_id_qry;
//echo $rqry; die;
              $result = mysql_query($rqry, $link);

              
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

                $agj_recp = 0;
                $adj_rec_qry = mysql_query("SELECT a.* FROM receipt_adjustment as a WHERE a.receipt_id='$row[receipt_id]'");
                if ($adj_row = mysql_fetch_array($adj_rec_qry)) {
                    $agj_recp = 1;
                }
              ?>
            <tr>
              <td>
                <?php echo $row['receipt_no']; ?>

                <?php if(gw_num($res_row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>

                <?php if(gw_num($agj_recp) == 1){echo '<span class="badge badge-pill badge-warning label-success gj_adjrecp_badge">Adjustment Receipt</span>';} ?>
              </td>
                
              <td>
                <?php if($row['receipt_date']) {
                  echo gateway_invoice_format_date($row['receipt_date']);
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

              <td><?php echo $row['receipt_payment_method']; ?></td>
              <td><?php echo $row['receipt_remarks']; ?></td>

              <td>
                $ <?php echo $row['receipt_net_amount_paid']; ?>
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
                </td>  -->             

             
                <td>
                  <?php if(gw_num($row['status']) == 2) { ?>
                    <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                  <?php } else { ?>
                    <?php if((gw_num($res_row['contract_extension']) == 2) || (gw_num($res_row['c_status']) == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?id='.$row['receipt_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } ?>
                  <?php } ?>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_receipt.php?id='.$row['receipt_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_receipt.php?pdf=1&id='.$row['receipt_id']; ?>" data-original-title="Generate PDF" target="_blank">Generate PDF</a>

                    <?php if((gw_num($res_row['contract_extension']) == 2) || (gw_num($res_row['c_status']) == 3)){ ?>
                      <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                        <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                      <?php } ?>
                    <?php } else { ?>
                      <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                        <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteRecept(<?php echo $row['receipt_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidRecept(<?php echo $row['receipt_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                      <?php } ?>
                    <?php } ?>

                    <?php if(gw_num($rec_avl) == 1) { ?>
                    
                       <?php
                       $receipt_id = $row['receipt_id'];
                       $invoice_query = mysql_query("SELECT invoice_no FROM receipt WHERE receipt_id = '$receipt_id'");
                       $invoice_row = mysql_fetch_assoc($invoice_query);
                       if ($invoice_row) {
                             $invoice_id = $invoice_row['invoice_no']; 

                            $viewInvoiceLink = WEB_URL . 'invoice/view_invoice.php?id=' . $invoice_id;
                       }
                       ?>
                      <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo $viewInvoiceLink ?>" data-original-title="View Invoice">View Invoice</a>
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