<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php')?>
<?php
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Bill'",$link);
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
  <h1><?php echo $_data['text_1'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
  <li class="active"><?php echo $_data['text_1'];?></li>
  </ol>
  
   <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bill/billgeneration.php" data-original-title="<?php echo $_data['text_3'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
   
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
        <h3 class="box-title"><?php echo $_data['text_1'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body ">
        <div class="invoiceno classforfilterserach">
          <div class="form-group">
            <input placeholder="Invoice Id" type="text" id="transactionid" name="transactionid">
          </div>
          <div class="form-group">
            <input placeholder="Date" id="invoicedate" type="text" name="invoicedate">
          </div>
          <div class="form-group">
            <select name="stausinvoice" id="stausinvoice">
              <option value="">All Status</option>
              <option value="1">Paid</option>
              <option value="0">Not Paid</option>
            </select>
          </div>
        </div>
        <table class="table invoicelist table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Invoice No</th>
              <th>Unit</th>
              <th>Amount</th>
              <th>Amount Paid</th>
              <th>Invoice date</th>
              <th>Status</th>
               <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $result = mysql_query("SELECT tbl_bills.*,tbl_add_unit.* FROM tbl_bills LEFT JOIN tbl_add_unit ON tbl_bills.bill_unit_no = tbl_add_unit.uid ORDER BY bill_id DESC",$link);
        while($row = mysql_fetch_array($result)){ ?>
            <tr>
               <td><?php echo $row['bill_reference_no']; ?></td>
              <td><a href="<?php echo WEB_URL.'/unit/viewunit.php?id='.$row['uid']; ?>"><?php echo $row['unit_no']; ?></a></td>
              <td><?php echo $row['total_amount']; ?></td>
              <td><?php echo $row['bill_amount_paid']; ?></td>
              <td><?php 

              $date = $row['bill_date'];
              $sec = gw_strtotime($date); 
  
        // convert seconds into a specific format 
                $date = gw_date("d/m/Y", $sec); 
           echo $date; ?></td>
              <td><?php if($row['bill_status']=='0'){echo '<span class="label label-danger">Not Paid</span><span style="display:none">0</span>';}else{echo '<span class="label label-success">Paid</span><span style="display:none">1</span>';} ?></td>
              
             
              <td>
               <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL;?>bill/view_bill.php?id=<?php echo $row['bill_id']; ?>" data-original-title="Invoice View"><i class="fa fa-eye"></i>Invoice</a> 
               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bill/edit_bills.php?id=<?php echo $row['bill_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>" <?php if($row['bill_status']=='1'){echo 'disabled';}?>><i class="fa fa-pencil"></i></a>

                <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBill(<?php echo $row['bill_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>" <?php if($row['bill_status']=='1'){echo 'disabled';} ?>><i class="fa fa-trash-o" ></i></a>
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
