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


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Payments'",$link);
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
  $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Payments'",$link);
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
  <h1>Contract Payments</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Contract Payments</li>
  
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
        <h3 class="box-title">Contract Payments</h3>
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
            <?php

            if(gw_num($role_qu['role_id']) == 15){
                $q = " AND tbl_bills.user_id='".$user_id."' ";
                $result = mysql_query("SELECT tbl_contract.contreact_ref_no FROM  tbl_bills LEFT JOIN tbl_contract ON tbl_contract.contract_id = tbl_bills.conract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE bill_type='contract' where tbl_bills.user_id='$user_id' and (tbl_contract.contreact_ref_no is not null && tbl_contract.contreact_ref_no!='') ORDER BY tbl_bills.bill_id DESC",$link);
            }else{
                $result = mysql_query("SELECT tbl_contract.contreact_ref_no FROM  tbl_bills LEFT JOIN tbl_contract ON tbl_contract.contract_id = tbl_bills.conract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE bill_type='contract' and (tbl_contract.contreact_ref_no is not null && tbl_contract.contreact_ref_no!='') ORDER BY tbl_bills.bill_id DESC",$link);
            }
            ?>
          <div class="form-group contzluz">
            <select name="contractids" id="contractidsnewforbill">
              <option value="">All Contracts</option>
               <?php
     /*   $resultcnt = mysql_query("SELECT tbl_contract.* FROM  tbl_contract",$link);*/
        while($rowcnt = mysql_fetch_array($result)){ ?>

                <option value="<?php echo $rowcnt['contreact_ref_no']; ?>"><?php echo $rowcnt['contreact_ref_no']; ?></option>

        <?php } ?>
              
            </select>
          </div>

        </div>
        <table class="table invoicelist table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Invoice No</th>
              <th>Contract No</th>
              <th>Unit</th>
              <th>Payment Due date</th>
              <th>Payment Date</th>
              <th>Status</th>
               <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if(gw_num($role_qu['role_id']) == 15){
                $q = " AND tbl_bills.user_id='".$user_id."' ";
                $result = mysql_query("SELECT tbl_bills.*,tbl_contract.*,tbl_add_unit.* FROM  tbl_bills LEFT JOIN tbl_contract ON tbl_contract.contract_id = tbl_bills.conract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE bill_type='contract' where tbl_bills.user_id='$user_id' ORDER BY tbl_bills.bill_id DESC",$link);
            }else{
                $result = mysql_query("SELECT tbl_bills.*,tbl_contract.*,tbl_add_unit.* FROM  tbl_bills LEFT JOIN tbl_contract ON tbl_contract.contract_id = tbl_bills.conract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE bill_type='contract' ORDER BY tbl_bills.bill_id DESC",$link);
            }
        while($row = mysql_fetch_array($result)){ ?>
            <tr>


              
              <td><?php echo $row['bill_reference_no']; ?></td>
              <td><?php echo $row['contreact_ref_no']; ?></td>
              <td><a href="<?php echo WEB_URL.'/unit/viewunit.php?id='.$row['uid']; ?>"><?php echo $row['unit_no']; ?></a></td>
              
              <td><?php echo $row['due_date']; ?></td>
              <td><?php echo $row['bill_date']; ?></td>

             
              <td data-search="<?php if($row['bill_status']=='paid'){ echo '1'; }elseif($row['bill_status']=='unpaid'){ echo '0'; }else{ echo '2'; } ?>"><?php if($row['bill_status']=='paid'){echo '<span class="label label-success">Paid</span>';}else if($row['bill_status']=='unpaid'){echo '<span class="label label-danger">Unpaid</span>';}else if($row['bill_status']=='partial'){echo '<span class="label label-warning">Partial</span>';} ?></td>
              
             
              <td>
       <?php if($row['bill_status']!='paid'){ ?>
          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/edit_bills.php?id=<?php echo $row['bill_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>" <?php if($row['bill_status']=='paid'){echo 'disabled';}?>>Edit</a>           
       <?php } ?>
               <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/view_bill.php?id=<?php echo $row['bill_id']; ?>" data-original-title="Invoice View">View Invoice</a> 
               

                

                
              <?php if($row['bill_status']!='paid'){ ?>
                <a class="btn btn-success" target="" data-toggle="tooltip" onClick="notifycustomer(<?php echo $row['bill_id']; ?>);" href="javascript:;" data-original-title="Notify">Send Payment Remider </a>
            <?php } ?>
            
            
            <?php if($row['bill_status']!='paid'){ ?>
                <!--<a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/view_reciept.php?id=<?php echo $row['bill_id']; ?>" data-original-title="Bill View"><i class="fa fa-eye"></i>Bill</a>-->
                
                
                <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/make_payment.php?id=<?php echo $row['bill_id']; ?>" data-original-title="Make Payment">Make Payment</a>

              <?php } ?>
              
              
               <?php //if($row['bill_status']=='paid'){ ?>
                <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/view_transaction_payment.php?ids=<?php echo $row['bill_id']; ?>" data-original-title="Transaction Payments">Reciepts</a>
                
                
               

              <?php //} ?>
            
            
           <?php if($row['bill_status']!='paid'){ ?> 
            <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBill(<?php echo $row['bill_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>" <?php if($row['bill_status']=='paid'){echo 'disabled';} ?>><i class="fa fa-trash-o" ></i></a>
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
function deleteBill(Id){
    var iAnswer = confirm("Are you sure you want to delete this Bill ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>contractpayments/contract_payment_list.php?id=' + Id;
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
