<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_unit_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
	$sqlx= "DELETE FROM `tbl_add_unit_assets` WHERE uid = ".$_GET['id'];
	mysql_query($sqlx,$link); 
	$delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
	$addinfo = 'block';
	$msg = $_data['add_unit_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
	$addinfo = 'block';
	$msg = $_data['update_unit_successfully'];
}
$unit_id = (isset($_GET['uid']) && $_GET['uid'] != '' && gw_num($_GET['uid']) > 0);
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $_data['unit_list_title'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['unit_list_title'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?>!</h4>
      <?php echo $_data['delete_unit_information'];?></div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i><?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>unit/addunit.php" data-original-title="<?php echo $_data['add_unit'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['unit_list_title'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Asset Name</th>
              <th>Asset Location</th>
              <th>Asset Value</th>
            </tr>
          </thead>
          <tbody>
            <?php
				$result = mysql_query("Select a.* from tbl_add_unit_assets a inner join tbl_add_unit u on u.uid = a.id where u.uid = " . $unit_id . " order by a.asset_name ASC",$link);
				while($row = mysql_fetch_array($result)){?>
            <tr>
              <td><?php echo $row['asset_name']; ?></td>
              <td><?php echo $row['asset_location']; ?></td>
			  <td><?php echo $row['asset_value']; ?></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onclick="$('#nurse_view_<?php echo $row['uid']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/addunitasset.php?id=<?php echo $row['uid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteUnit(<?php echo $row['uid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                <div id="nurse_view_<?php echo $row['uid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title"><?php echo $_data['unit_details'];?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div>&nbsp;</div>
                        <div class="model_title"><?php echo $row['unit_id']; ?></div>
                      </div>
                      <div class="modal-body">
                       <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz">
                          
                           <table class="table tablcss">
    <tbody>    
                              
                       <tr><td>    <b>Asset Name :</b> </td>
                      <td>  <?php echo $row['asset_name']; ?>  </td></tr>
                        <tr><td>    <b>Asset Description:</b>  </td>
                       <td> <?php echo $row['asset_desc']; ?> </td></tr>
                         <tr><td>       <b>Serial Number:</b>  </td>
                       <td>  <?php echo $row['asset_sl_no']; ?> </td></tr>
                        <tr><td>   <b>Location:</b>  </td>
                      <td>  <?php echo $row['asset_location']; ?> </td></tr>
                        <tr><td>     <b>Asset Value:</b>  </td>
                      <td>  <?php echo $row['asset_value']; ?> </td></tr>
                     <tr><td>   <b>Condition:</b>  </td>
                    <td> <?php echo $row['asset_condition']; ?> </td></tr>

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
          <tfoot>
            <tr>
              <th>Asset Name</th>
              <th>Asset Location</th>
              <th>Asset Value</th>
            </tr>
          </tfoot>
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
function deleteUnit(Id){
  	var iAnswer = confirm("Are you sure you want to delete this Unit ?");
	if(iAnswer){
		window.location = '<?php echo WEB_URL; ?>unit/unitassetlist.php?id=' + Id;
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
