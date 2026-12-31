<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php')?>
<?php
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_bill_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
	$sqlx= "DELETE FROM `maintanance_bill` WHERE m_bill_id = ".$_GET['id'];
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
  <h1>Maintenance Bills</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo 'Maintenance Bills';?></li>
	
  </ol>
  
  <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>maintanancebill/maintanancebillgeneration.php" data-original-title="<?php echo $_data['text_3'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
  
  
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
      <div class="box-body">
        <div class="invoiceno classforfilterserach">
          <div class="form-group">
            <input placeholder="Invoice Id" type="text" id="invoicenos" name="invoicenos">
          </div>
          <div class="form-group">
            <input placeholder="Reciept No" type="text" id="recieptno" name="recieptno">
          </div>
          
          <div class="form-group">
            <select name="stausinvoice" id="stausinvoice">
              <option value="">All Status</option>
              <option value="closed">Closed</option>
              <option value="open">Open</option>
            </select>
          </div>
          <div class="form-group">
            <select name="stauspaid" id="stauspaid">
              <option value="">All Status</option>
              <option value="paid">Paid</option>
              <option value="unpaid">Unpaid</option>
            </select>
          </div>
        </div>
        <table class="table invoicelists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
			        <th>Invoice Id</th>
              <th>Reciept No</th>
              <th>Complex</th>
              <th>Year</th>
              <th>Amount</th>
              <th>Paid By</th>
              <th>Status</th>
              <th>Paid Status</th>
			        <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
				$result = mysql_query("SELECT maintanance_bill.*,tbl_add_building_info.* FROM maintanance_bill LEFT JOIN tbl_add_building_info ON maintanance_bill.m_bill_complex = tbl_add_building_info.bldid and $_g_cmplx_qry ORDER BY m_bill_id DESC",$link);
				while($row = mysql_fetch_array($result)){ ?>
            <tr>
			         <td><?php echo $row['m_bill_reference_no']; ?></td>
               <td><?php echo $row['m_bill_reciept_no']; ?></td>
              <td><a href="<?php echo WEB_URL.'/building/viewbuilding.php?id='.$row['bldid']; ?>"><?php echo $row['name']; ?></a></td>
              <td><?php echo $row['m_bill_year']; ?></td>
              
              <td><?php echo $row['m_bill_amount']; ?></td>
              <td></td>
              <td><?php if($row['m_bill_maintanance_status']=='1'){echo 'Closed';}else{echo 'Open';} ?></td>
              <td><?php if($row['m_bill_paid_status']=='1'){echo 'Paid';}else{echo 'Unpaid';} ?></td>
              
                          
             
			        <td>
               <?php if($row['m_bill_paid_status']=='1'){ ?>
               <a target="_blank" class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>maintanancebill/view_reciept_mb.php?id=<?php echo $row['m_bill_id']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i>View reciept</a> 
             <?php } ?> 
               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>maintanancebill/maintanancebillgeneration.php?id=<?php echo $row['m_bill_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>" ><i class="fa fa-pencil"></i></a>

                <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBill(<?php echo $row['m_bill_id']; ?>);" href="javascript:;" data-original-title=""><i class="fa fa-trash-o" ></i></a>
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
		window.location = '<?php echo WEB_URL; ?>maintanancebill/maintanance_bill_list.php?id=' + Id;
	}
  }
  
  $( document ).ready(function() {
	setTimeout(function() {
		  $("#me").hide(300);
		  $("#you").hide(300);
	}, 3000);
});


$(document).ready(function() {
    
    
    var tableinvoicelist=$('.invoicelists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#invoicenos').on( 'keyup', function () {
    tableinvoicelist
        .columns( 0 )
        .search( this.value )
        .draw();
} );
   $('#recieptno').on( 'keyup', function () {
    tableinvoicelist
        .columns( 1 )
        .search( this.value )
        .draw();
} );
   
   $('#stausinvoice').on( 'change', function () {
    tableinvoicelist
        .columns( 6 )
        .search( this.value )
        .draw();
} ); 

$('#stauspaid').on( 'change', function () {
    tableinvoicelist
        .columns( 7 )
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
