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

$form_url = WEB_URL . "invoice/item_summary.php";

if(isset($_GET['con_sts']) && $_GET['con_sts']) {} else {
  $_GET['con_sts'] = "All";
}

$inv_stas = [1,2,3];

$inv_id_qry = '';
$hs_del_qry = '';
if(gw_num($_SESSION['login_type']) != 5) {
  $hs_del_qry=" AND a.is_delete<>1";
}


$available_credit_limit = 0;
$inv_net_total = 0;
$rec_total = 0;
$out_stand_bal = 0;
  
$deal_id = 0;


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);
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
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Item Summary Balance</h1>

  <!-- <div class="gj_filt_contract_div gj_filt_folio_div">
    <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" id="gj_d_main_filtz">
      <button type="button" data-val="Balance" class="btn btn-danger gj_res_bals <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Balance") { echo 'gj_btn_actived'; } ?>">Balance</button>
      <button type="button" data-val="Paid" class="btn btn-warning gj_res_paid <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Paid") { echo 'gj_btn_actived'; } ?>">Paid</button>
      <button type="button" data-val="All" class="btn btn-success gj_res_all <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="All") { echo 'gj_btn_actived'; } ?>">All</button>

      <input type="hidden" name="con_sts" value="<?php if(isset($_GET['con_sts']) && $_GET['con_sts']) { echo $_GET['con_sts']; } ?>" class="gj_srh_con_sts">

      <input type="hidden" name="lead_id" value="<?php if(isset($_GET['lead_id']) && $_GET['lead_id']) { echo $_GET['lead_id']; } ?>" class="gj_srh_lead_id">
    </form>
  </div> -->

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Item Summary</li>
  </ol>
  <div class="topbackplusaddzzq gj_gen_invs">
    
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
    
    <div class="box box-info input-main">
      <div class="box-header">
        <h3 class="box-title">Item Summary Balance</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <!-- <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li> -->
          </ol>
        </div>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">
        <?php 
        $cus_name = '';
        $con_no = '';
        $unit_no = '';
        $unit_profs = '';
        if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){ 
          $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division,unit_profiles.profile_name FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id=tbl_add_unit.unit_profile_id WHERE tbl_checklist_history.checklist_forin_id='$_GET[lead_id]' and $_g_cmplx_qry ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
          $row_deal = mysql_fetch_array($result_deal);

          if($row_deal) {
            $cus_name = $row_deal['checklist_name'];
            $con_no = $row_deal['contreact_ref_no'];
            $unit_no = $row_deal['unit_no'];
            $unit_profs = $row_deal['profile_name'];
          }
        }
        ?>

        <div class="row gj_folio_det_sec">
          <div class="col-xs-4">
            <p class="gj_fo_det_para">Date : <?php echo gw_date('d-m-Y'); ?></p>
          </div>

          <div class="col-xs-4">
            <p class="gj_fo_det_para">Name : <?php echo $cus_name; ?></p>
          </div>

          <div class="col-xs-4">
            <p class="gj_fo_det_para">Contract No : <?php echo $con_no; ?></p>
          </div>

          <div class="col-xs-4">
            <p class="gj_fo_det_para">Unit No : <?php echo $unit_no; ?></p>
          </div>

          <div class="col-xs-4">
            <p class="gj_fo_det_para">Unit Profile : <?php echo $unit_profs; ?></p>
          </div>
        </div>


        <table class="table table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Item</th>
              <th>Invoice No</th>
              <th>Invoice Date</th>
              <th>Invoice Amount</th>
              <!-- <th>Status</th> -->
              <!-- <th>Paid Amount</th> -->
              <!-- <th>Balance Due</th> -->
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
            $tot_invs = 0;
            $tot_recs = 0;
            $tot_bals = 0;

            $inv_bals = [1,3];

            $sts_qry = '';
            if(isset($_GET['con_sts']) && $_GET['con_sts'] == "Balance"){
              $sts_qry=" AND a.status IN (" . gw_implode(',', $inv_bals) . ")";
            } else if(isset($_GET['con_sts']) && $_GET['con_sts'] == "Paid"){
              $sts_qry=" AND a.status=2";
            } else if(isset($_GET['con_sts']) && $_GET['con_sts'] == "All"){
              $sts_qry="";
            }

        $result = mysql_query("SELECT invd.*, a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no,tbl_contract.available_credit_limit FROM invoice_details as invd LEFT JOIN invoice as a ON invd.invoice_id = a.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = a.deal_id WHERE a.lead_id=".$_GET['lead_id']." AND a.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_del_qry.$inv_id_qry.$sts_qry);
        
        while($row = mysql_fetch_array($result)){
          $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
          $res_row = mysql_fetch_array($res_qry);
          // print_r($res_row);die();
          $rec_avl = 0;
          $recp_amt = 0;
          $recinv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row[invoice_id]'");
          while ($recinv_all_row = mysql_fetch_array($recinv_all_qry)) {
              $rec_avl = 1;
              $recp_amt = gw_num($recp_amt) + gw_num($recinv_all_row['amount_paid']);
          }

          $tot_invs = gw_num($tot_invs) + gw_num($row['invoice_item_total']);
          $tot_recs = gw_num($tot_recs) + gw_num($recp_amt);
          $tot_bals = gw_num($tot_bals) + (gw_num($row['invoice_item_total']) - gw_num($recp_amt));
        ?>
            <tr>
              <td>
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
              </td>

              <td>
                <?php echo $row['invoice_no']; ?>
              </td>
                
              <td>
                <?php if($row['invoice_item_date']) {
                  echo gw_date('d-m-Y', gw_strtotime($row['invoice_item_date']));
                } else {
                  echo "-----";
                } ?>
              </td>

              <!-- <td>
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
              </td>  -->

              <td>
                $ <?php echo gw_number_format((float)$row['invoice_item_total'], 2, '.', ','); ?>
              </td> 
             
            </tr>
            <?php } mysql_close($link); ?>

            <tr>
              <td colspan="3" align="right">Total :</td>
              <td>$ <?php echo gw_number_format((float)$tot_invs, 2, '.', ','); ?></td>
            </tr>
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

        $('body').on('click', '.gj_res_bals, .gj_res_paid, .gj_res_all', function(){
          if($(this).attr('data-val')) {
            $('.gj_srh_con_sts').val($(this).attr('data-val'));
            $(this).closest('form').submit();
          }
        });
</script>
<?php include('../footer.php'); ?>