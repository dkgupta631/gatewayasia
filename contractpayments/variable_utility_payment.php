<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php')?>
<?php
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Variable Utility Service'",$link);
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

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_bill_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Variable Utility Service'",$link);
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

  $sqlx= "DELETE FROM `tbl_variable_utility_data` WHERE variable_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Information Successfully";
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Variable Utility Service</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Variable Utility Service</li>

  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>contractpayments/addvariableutility.php" data-original-title="Add variable"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
   
   
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['text_17'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Variable Utility Service</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body ">
        <div class="invoiceno classforfilterserach">
          <div class="form-group">
            <input style="width: 101px;" placeholder="Invoice Id" type="text" id="transactionid" name="transactionid">
          </div>
          <div class="form-group">
            <input placeholder="Date" id="invoicedate" type="text" name="invoicedate">
          </div>
          <div class="form-group">
            <select name="stausinvoice" id="stausinvoice">
              <option value="">All Status</option>
              <option value="1">Paid</option>
              <option value="0">Unpaid</option>
              <option value="2">Partial</option>
            </select>
          </div>

          <div class="form-group">
            <select name="contractids" id="contractidsnewforbill">
              <option value="">All Contracts</option>
               <?php
        $resultcnt = mysql_query("SELECT tbl_contract.* FROM  tbl_contract",$link);
        while($rowcnt = mysql_fetch_array($resultcnt)){ ?>

                <option value="<?php echo $rowcnt['contreact_ref_no']; ?>"><?php echo $rowcnt['contreact_ref_no']; ?></option>

        <?php } ?>
              
            </select>
          </div>

        </div>
        <table class="table invoicelist table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Entity</th>
              <th>Utility</th>
              <th>Meter No</th>
              <th>Bill</th>
              <th>Amount/unit</th>
              
              <th>Amount</th>
               <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            
        if(gw_num($role_qu['role_id']) == 15){   
            
        $result = mysql_query("SELECT tbl_variable_utility_data.*,tbl_add_unit.*,tbl_utility_master.utility_master_name,tbl_bills.bill_reference_no FROM  tbl_variable_utility_data LEFT JOIN tbl_add_unit ON tbl_variable_utility_data.v_unit_id = tbl_add_unit.uid LEFT JOIN tbl_utility_master ON tbl_variable_utility_data.v_utility_id = tbl_utility_master.utility_master_id LEFT JOIN tbl_bills ON tbl_bills.bill_id = tbl_variable_utility_data.invoice_id where tbl_variable_utility_data.user_id='$user_id'  ORDER BY tbl_variable_utility_data.variable_id DESC",$link);
        }else{
       $result = mysql_query("SELECT tbl_variable_utility_data.*,tbl_add_unit.*,tbl_utility_master.utility_master_name,tbl_bills.bill_reference_no FROM  tbl_variable_utility_data LEFT JOIN tbl_add_unit ON tbl_variable_utility_data.v_unit_id = tbl_add_unit.uid LEFT JOIN tbl_utility_master ON tbl_variable_utility_data.v_utility_id = tbl_utility_master.utility_master_id LEFT JOIN tbl_bills ON tbl_bills.bill_id = tbl_variable_utility_data.invoice_id  ORDER BY tbl_variable_utility_data.variable_id DESC",$link);
        }
        
        while($row = mysql_fetch_array($result)){ ?>
            <tr>


              
              <td>
                <a href="<?php echo WEB_URL.'unit/viewunit.php?id='.$row['uid'] ?>"><?php echo $row['unit_no']; ?></a>
              </td>
              <td><?php echo $row['utility_master_name']; ?></td>
              <td><?php echo $row['v_meter_no']; ?></td>
              <td><?php echo $row['v_amount_per_unit']; ?></td>
              <td><?php echo $row['bill_reference_no']; ?></td>
              <td><?php echo $row['v_amount']; ?></td>

             
              
              
             
              <td>
               


               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/updatevariableutility.php?id=<?php echo $row['variable_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>" ><i class="fa fa-pencil"></i></a>

                <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBill(<?php echo $row['variable_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>" <?php if($row['bill_status']=='paid'){echo 'disabled';} ?>><i class="fa fa-trash-o" ></i></a>

                

                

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
function deleteBill(Id){
    var iAnswer = confirm("Are you sure you want to delete this meter reading ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>contractpayments/variable_utility_payment.php?id=' + Id;
  }
  }

  function notifycustomer(billid){
     $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."contractpayments/sendbillnotifictioncustomer.php"; ?>',
          
          data: {id : billid},
          success: function(data){
            alert('Successfully Notified..');
          },
         
        });
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});


$(document).ready(function() {
    
    
    var tableinvoicelist=$('.invoicelist').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#transactionid').on( 'keyup', function () {
    tableinvoicelist
        .columns( 0 )
        .search( this.value )
        .draw();
} );
   $('#invoicedate').on( 'change', function () {
    tableinvoicelist
        .columns( 4 )
        .search( this.value )
        .draw();
} );
   $('#stausinvoice').on( 'change', function () {
    tableinvoicelist
        .columns( 5 )
        .search( this.value )
        .draw();
} );

   $('#contractidsnewforbill').on( 'change', function () {
    tableinvoicelist
        .columns( 1 )
        .search( this.value )
        .draw();
} );
//    $('#statusfilyerlead').on( 'change', function () {
//     tableinvoicelist
//         .columns( 6 )
//         .search( this.value )
//         .draw();
// } );

//    $('#datefilternew').on( 'change', function () {
//     tableinvoicelist
//         .columns( 4 )
//         .search( this.value )
//         .draw();
// } );

} );


</script>
<?php include('../footer.php'); ?>
