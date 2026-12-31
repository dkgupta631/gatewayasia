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


?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Notification</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
	<li class="active">Notification </li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
 
  
      <div align="right" style="margin-bottom:1%;">
    
    </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
          <?php

              $unitfields = mysql_query("SELECT a.*,b.*,c.*,d.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id");


           ?>
        <table class="table sakotable table-bordered table-striped dt-responsive">
         <thead>
            
              <tr>
                <th>Sub Division</th>
                <th>Unit</th>
                
                
                <th> Checkout</th>
               
                <th> Renter</th>
               
               <!-- <th>Sale Status</th>
                <th>Rent Status</th>
                <th>Owner</th>-->
               
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
               while($rowsfds= mysql_fetch_array($unitfields)){ ?>
              <tr>
           <td><?php echo $rowsfds['floor_no']; ?></td>
                <td><?php echo $rowsfds['unit_no']; ?></td>
                
               
               
                <td><?php //echo $rowsfds['price']; ?></td>
                <td><?php //echo $rowsfds['unit_sale_price']; ?></td>

                
                   <td><button> View Details</button></td>
              </tr>
            <?php $i++; } ?>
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

$('body').on('change', '[name=leadstatuschange]', function(){
          var leadid = $(this).attr('data-leadid');
          var selectedstatus = $(this).val();
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxstatuschangelead.php"; ?>',
          
          data: {leadid : leadid, selectedstatus : selectedstatus},
          success: function(data){
           if(data){
            location.reload(); 
           }
           
          },
         
        });
        
        });



});
</script>
<?php include('../footer.php'); ?>
