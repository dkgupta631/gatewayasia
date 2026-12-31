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
?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
	$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
	mysql_query($sqlx,$link); 
		$sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
	mysql_query($sqly,$link); 
		$sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
	mysql_query($sqlz,$link); 
	$delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
	$addinfo = 'block';
	$msg = $_data['added_building_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
	$addinfo = 'block';
	$msg = $_data['update_building_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Contract Bills</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
	<li class="active">Contract Bills</li>
  </ol>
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
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="box-body">
         <div class="row">
        
         
         <div class="form-group"> 
          <label>
            Contract or Lead Plan
          </label>

         <select id="contractbillingselect" name="" class="form-control" required="required">

            <option value="">
              Select Contract/Leadplan
            </option>

            <?php


                $result = mysql_query("SELECT tbl_checklist_history.*, tbl_contract.* FROM tbl_checklist_history INNER JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_status='1' AND tbl_call_checklist.call_checklist_id='".$_GET['bill_id']."'");

                while($rowforcontractid= mysql_fetch_array($result)){ ?>

                    <option value="<?php echo $rowforcontractid['contract_entity_id']; ?>">
                      <?php echo $rowforcontractid['contreact_ref_no'].' | '.$rowforcontractid['checklist_lead_id']; ?>
                    </option>

           <?php     }

             ?>


                  
          </select>
         </div>
         
       
        
         </div>

        
        
        <div id="contractbilling">
         
      

       
        </div>
    </div>
                
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteBuilding(Id){
  	var iAnswer = confirm("Are you sure you want to delete this Building ?");
	if(iAnswer){
		window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
	}
  }
  
  $( document ).ready(function() {
	setTimeout(function() {
		  $("#me").hide(300);
		  $("#you").hide(300);
	}, 3000);


$('body').on('change', '#contractbillingselect', function(){
          //$(this).attr('disabled','');
          var unitid = $(this).val();
          
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."bill/ajax_contractbill.php"; ?>',
          
          data: {unitid : unitid},
          success: function(data){
           $('#contractbilling').html(data);
           
          },
         
        });
        
        });


});
</script>
<?php include('../footer.php'); ?>
