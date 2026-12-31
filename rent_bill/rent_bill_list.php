<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
	$sqlx= "DELETE FROM `tbl_add_bills` WHERE rid = ".$_GET['id'];
	mysql_query($sqlx,$link); 
	$delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
	$addinfo = 'block';
	$msg = $_data['added_renter_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
	$addinfo = 'block';
	$msg = $_data['update_renter_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Bills List';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo 'Rental Bills';?></li>
	<li class="active"><?php echo 'Bills List';?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-times-circle"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_renter_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-times-circle"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_bill/rent_bill_add.php" data-original-title="<?php echo $_data['add_new_rent_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Bills List';?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th><?php echo 'As of the Date';?></th>
              <th><?php echo 'Unit';?></th>
              <th><?php echo 'Generate';;?></th>
              <th><?php echo 'Bills'?></th>
            </tr>
          </thead>
          <tbody>
            <?php
				$result = mysql_query("SELECT * FROM tbl_add_bills where r_status=1");;
				while($row = mysql_fetch_array($result)){
					
				
				?>
            <tr>
              <td><?php echo $row['r_name']; ?></td>
              <td><?php echo $row['r_email'] ?></td>
             <td><?php echo $row['rm_name']; ?></td>
              <td><?php echo $row['rl_name']; ?></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onClick="$('#nurse_view_<?php echo $row['rid']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent_bill/rent_bill_add.php?id=<?php echo $row['rid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteRent(<?php echo $row['rid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                <div id="nurse_view_<?php echo $row['rid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title"><?php echo 'Bills Details';?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div><img style="width:100px;height:100px;border-radius:100px;" src="<?php echo $image;  ?>" /></div>
                        <div class="model_title"><?php echo $row['r_name']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz"> 
                          <table class="table tablcss">
 
    <tbody>
      <tr>
        <td><b><?php echo 'As of the Date';?> :</b></td>
        <td> <?php echo $row['r_name']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Unit';?>:</b></td>
        <td><?php echo $row['r_email']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Generate';?> :</b></td>
        <td> <?php echo $row['rm_name']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Bills';?> :</b></td>
        <td> <?php echo $row['rl_name']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Electric Meter Reading From';?> :</b></td>
        <td> <?php echo $row['r_contact']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Electric Meter Reading to';?> :</b></td>
        <td> <?php echo $row['r_address']; ?></td>
      </tr>
       <tr>
        <td><b><?php echo 'Electric Meter Reading total';?> :</b></td>
        <td> <?php echo $row['r_emp']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Water Meter Reading From';?> :</b></td>
        <td> <?php echo $row['r_ecn']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Water Meter Reading to';?> :</b></td>
        <td> <?php echo $row['r_ee']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Water Meter Reading total';?> :</b></td>
        <td> <?php echo $row['r_nid']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Other Charges ';?> :</b></td>
        <td> <?php echo $row['r_visa']; ?></td>
      </tr>
      <tr>
        <td><b><?php echo 'Bills Due';?> :</b></td>
        <td> <?php echo $row['r_notes']; ?></td>
      </tr>
       <tr>
        <td><b><?php echo 'Bills to be printed ';?> :</b></td>
        <td> <?php echo $row['r_reference']; ?></td>
      </tr>
       <tr>
        <td><b><?php echo 'Bill Settled Reciept ';?> :</b></td>
        <td> <?php echo $row['r_dependence']; ?></td>
      </tr>
   
    </tbody>
  </table>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- /.modal-content -->
                  </div>
                </div></td>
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
function deleteRent(Id){
  	var iAnswer = confirm("Are you sure you want to delete this Contract ?");
	if(iAnswer){
		window.location = '<?php echo WEB_URL; ?>rent_bill/rent_bill_list.php?id=' + Id;
	}
  }
  
  $( document ).ready(function() {
	setTimeout(function() {
		  $("#me").hide(300);
		  $("#you").hide(300);
	}, 3000);
});
</script>
<?php include('../footer.php'); ?>
