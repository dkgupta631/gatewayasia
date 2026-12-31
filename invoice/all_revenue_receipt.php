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
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenue Receipt'",$link);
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
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenue Receipt'",$link);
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

  $sqlx= "DELETE FROM `other_revenues_receipt` WHERE revenue_receipt_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $sqlxx= "DELETE FROM `other_revenues_receipt_details` WHERE revenue_receipt_id = ".$_GET['id'];
  mysql_query($sqlxx,$link); 
    
  
  $delinfo = 'block';
}

if(isset($_GET['v_id']) && $_GET['v_id'] != '' && gw_num($_GET['v_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenue Receipt'",$link);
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

  $update_void = "UPDATE `other_revenues_receipt` SET `is_delete`=1 WHERE revenue_receipt_id='".$_GET['v_id']."'";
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

$form_url = WEB_URL . "invoice/all_revenue_receipt.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Other Revenue Receipt</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Other Revenue Receipt List</li>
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

    <div class="gj_filt_invoice">
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data"> 
        <select name="srh_inv_status" id="srh_inv_status" class="gj_srh_inv_status">
            <option value=""> Select Receipt Type</option>
            <option value="1"> Open</option>
            <option value="2"> Close</option>
        </select> 

        <input type="text" name="srh_cust_no" id="srh_cust_no" class="gj_srh_cust_no" placeholder="Contact No">

        <input type="hidden" name="inv_id" id="inv_id" class="gj_inv_id" value="<?php if(isset($_GET['inv_id']) && $_GET['inv_id']) { echo $_GET['inv_id']; } ?>" placeholder="Inv Id">

        <input type="date" name="srh_date" id="srh_date" class="gj_srh_date" placeholder="Date">

        <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
      </form>
    </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Other Revenue Receipt</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">         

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
       
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Receipt No</th>
              <th>Receipt Date</th>
              <th>Payment Method</th>
              <th>Remarks</th>
              <th>Amount</th>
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
              $rec_id_qry='';

              /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']) {
                $inv_compl_qry = " AND a.receipt_complex='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_section']) && $_GET['srh_section']) {
                $inv_sd_qry = " AND a.receipt_sub_division='".$_GET['srh_section']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']) {
                $inv_unt_qry = " AND a.receipt_unit='".$_GET['srh_unit']."'";
              }*/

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
                $rec_all_qry = mysql_query("SELECT a.* FROM other_revenues_receipt_details as a WHERE a.invoice_id='$_GET[inv_id]'");
                while ($rec_all_row = mysql_fetch_array($rec_all_qry)) {
                  gw_array_push($recs, $rec_all_row['revenue_receipt_id']);
                }
              }

              if(gw_count($recs) != 0) {
                $rec_id_qry = " AND a.revenue_receipt_id IN (" . gw_implode(',', $recs) . ")";
              }
           
            if(gw_num($role_qu['role_id']) == 15 OR gw_num($role_qu['asigned_role_id']) == 15){
            $where_user=" AND a.user_id='".$user_id."'";       

            $result = mysql_query("SELECT a.* FROM other_revenues_receipt as a WHERE a.revenue_receipt_id IS NOT NULL".$where_user.$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$rec_id_qry);
            }else{
              $result = mysql_query("SELECT a.* FROM other_revenues_receipt as a WHERE a.revenue_receipt_id IS NOT NULL".$inv_compl_qry.$inv_sd_qry.$inv_unt_qry.$inv_st_qry.$inv_it_qry.$inv_cn_qry.$hs_del_qry.$inv_date_qry.$rec_id_qry);
            }
            while($row = mysql_fetch_array($result)){
              $rec_avl = 0;
              $inv_all_qry = mysql_query("SELECT a.* FROM other_revenues_receipt_details as a WHERE a.revenue_receipt_id='$row[revenue_receipt_id]'");
              while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                  $rec_avl = 1;
              }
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

             
                <td>
                    <?php if(gw_num($row['status']) == 2) { ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_revenue_receipt.php?id='.$row['revenue_receipt_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } ?>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_revenue_receipt.php?id='.$row['revenue_receipt_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_revenue_receipt.php?pdf=1&id='.$row['revenue_receipt_id']; ?>" data-original-title="Generate PDF" target="_blank">Generate PDF</a>

                    <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteRecept(<?php echo $row['revenue_receipt_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    <?php } else { ?>
                      <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidRecept(<?php echo $row['revenue_receipt_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                    <?php } ?>
                    
                    <?php if(gw_num($rec_avl) == 1) { ?>
                      <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/other_revenue_list.php?rec_id='.$row['revenue_receipt_id']; ?>" data-original-title="View Other Revenue">View Other Revenue</a>

                      <?php  
                        if(isset($_GET['inv_id']) && $_GET['inv_id']) { 
                          $invs_all_qry = mysql_query("SELECT a.* FROM other_revenues as a WHERE a.status=3 AND a.revenue_id='$_GET[inv_id]'");
                          if ($invs_all_row = mysql_fetch_array($invs_all_qry)) { ?>
                            <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_revenue_receipt.php?lead_id='.$row['lead_id'].'&inv_id='.$_GET['inv_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a>
                          <?php }
                        }
                      ?>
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
function deleteRecept(Id){
    var iAnswer = confirm("Are you sure you want to delete this receipt ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/all_revenue_receipt.php?id=' + Id;
  }
}

function VoidInvoice(Id){
    var iAnswer = confirm("Are you sure you want to void this receipt ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/all_revenue_receipt.php?v_id=' + Id;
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