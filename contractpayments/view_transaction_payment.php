<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php')?>
<?php
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Payments'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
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
  $sqlx= "DELETE FROM `tbl_bills` WHERE bill_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Bill Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Bill Information Successfully";
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Contract Payments Reciepts</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Contract Payments Reciepts</li>
  
  </ol>
  
   
   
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
        <h3 class="box-title">Contract Payments Reciepts</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body ">
       
        <table class="table invoicelist table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Reciept No</th>
              <th>Payment Date</th>
              <th>Amount</th>
              <th>Mode</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $result = mysql_query("SELECT payment_transactions.* FROM  payment_transactions WHERE payment_bill_id='$_GET[ids]' AND payment_bill_type='contract_payment' ORDER BY payment_transactions.payment_id DESC",$link);
        while($row = mysql_fetch_array($result)){ ?>
            <tr>


              
              <td><?php echo $row['payment_reference_no']; ?></td>
              <td><?php echo $row['payment_reciept_date']; ?></td>
               <td><?php echo $row['payment_amount_paid']; ?></td>
              <td><?php echo $row['payment_mode']; ?></td>

             
             
              
             
              <td>
      
               <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/view_reciept_single.php?id=<?php echo $row['payment_id']; ?>" data-original-title="Reciept View">View Reciept</a> 
               

                

                
              
            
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
    var iAnswer = confirm("Are you sure you want to delete this Bill ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>bill/bill_list.php?id=' + Id;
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
