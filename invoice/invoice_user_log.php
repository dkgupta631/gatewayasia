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

$form_url = WEB_URL . "invoice/invoice_user_log.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>User Log</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">User Log List</li>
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

    <!-- <div class="gj_filt_invoice">
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data"> 
        <div class="gj_srh_complex_sec">
          <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
              <option value="">Select Complex</option>
                <?php
                $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                  while($buildrow = mysql_fetch_array($buildings)){ ?>
                  <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                <?php
                  }
                  ?>
          </select>

          <select id="floorselect" name="srh_section" class="srh_section">
            <option value="">Select Sub Division</option>
          </select>
          
          <select id="unitselect" name="srh_unit" class="gj_srh_unit">
            <option value="">Select Unit</option>
          </select>
        </div>

        <select name="srh_sale_type" id="srh_sale_type" class="gj_srh_sale_type">
          <option value=""> Select Type</option>
          <option value="Rent"> Rent </option>
          <option value="Sale"> Sale </option>
          <option value="Both"> Both </option>
        </select>

        <select name="srh_inv_status" id="srh_inv_status" class="gj_srh_inv_status">
            <option value=""> Select Invoice Type</option>
            <option value="1"> Unpaid</option>
            <option value="2"> Paid</option>
            <option value="3"> Partial</option>
            <option value="4"> Bad Dept</option>
            <option value="5"> Void</option>
        </select> 

        <input type="text" name="srh_cust_no" id="srh_cust_no" class="gj_srh_cust_no" placeholder="Contact No">

        <input type="hidden" name="rec_id" id="rec_id" class="gj_rec_id" value="<?php if(isset($_GET['rec_id']) && $_GET['rec_id']) { echo $_GET['rec_id']; } ?>" placeholder="Rec Id">

        <input type="hidden" name="inv_type" id="inv_type" class="gj_inv_type" value="<?php if(isset($_GET['inv_type']) && $_GET['inv_type']) { echo $_GET['inv_type']; } ?>" placeholder="Inv Type Id">

        <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
      </form>
    </div> -->
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">User Log</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">           
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Item</th>
              <th>User Role</th>
              <th>User Name</th>
              <th>Date</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_inv_qry = '';

              if(isset($_GET['inv_id']) && $_GET['inv_id']) {
                $hs_inv_qry = " AND a.invoice_id='".$_GET['inv_id']."'";
              }
              
            // $result = mysql_query("SELECT a.*, a.created_at as ius_date, invoice.*, invoice_details.* FROM invoice_user_stamp as a LEFT JOIN invoice ON invoice.invoice_id = a.invoice_id LEFT JOIN invoice_details ON invoice_details.invoice_detail_id = a.invoice_detail_id WHERE a.inv_user_stamp_id IS NOT NULL".$hs_inv_qry);

            $result = mysql_query("SELECT a.*, a.created_at as ius_date, invoice.*, invoice_details.* FROM invoice_user_stamp as a LEFT JOIN invoice ON invoice.invoice_id = a.invoice_id JOIN invoice_details ON invoice_details.invoice_detail_id = a.invoice_detail_id WHERE a.inv_user_stamp_id IS NOT NULL".$hs_inv_qry);
            
            while($row = mysql_fetch_array($result)){
              $role_id=$row['created_user_type'];
              $role_user=$row['created_user'];

              $user_role='-----';
              $role_user_name='-----';
              if(gw_num($role_id) == 1) {
                $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                $user_role = "Developer";
              } else if(gw_num($role_id) == 2) {
                $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                $user_role = "Owner";
              } else if(gw_num($role_id) == 3) {
                $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                $user_role = "Employee";
              } else if(gw_num($role_id) == 4) {
                $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                $user_role = "Renter";
              } else if(gw_num($role_id) == 5) {
                $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                $user_role = "Super Admin";
              }

              if($role_res = mysql_fetch_array($qry)) {
                $role_user_name = $role_res['u_name'];
              }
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

              <td><?php echo $user_role; ?></td>

              <td><?php echo $role_user_name; ?></td>
                
              <td>
                <?php if($row['invoice_date']) {
                  echo gw_date('d-m-Y h:i a', gw_strtotime($row['ius_date']));
                } else {
                  echo "-----";
                } ?>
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
    window.location = '<?php echo WEB_URL; ?>invoice/invoice_user_log.php?id=' + Id;
  }
}

function VoidInvoice(Id){
    var iAnswer = confirm("Are you sure you want to void this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/invoice_user_log.php?v_id=' + Id;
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