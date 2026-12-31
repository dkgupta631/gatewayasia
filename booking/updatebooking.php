<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$ridd = $_GET['id'];

if(isset($_POST['updatebook'])){
  $up ="UPDATE tbl_booking SET renter_id='".$_POST['txtrenter']."',check_in='".$_POST['txtcheckin']."', check_out='".$_POST['txtcheckout']."', price = '".$_POST['txtFPrice']."', status='".$_POST['txtstatus']."' WHERE booking_id='".$ridd."'";
        mysql_query($up,$link);
     
}

$booking = mysql_query("SELECT tbl_booking.*, tbl_add_employee.*, tbl_leads.* FROM tbl_booking  INNER JOIN tbl_leads ON tbl_booking.booking_lead_id = tbl_leads.lead_id INNER JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_leads.lead_employee WHERE tbl_leads.lead_status='booked' AND tbl_booking.booking_id ='".$ridd."' ORDER BY tbl_booking.booking_id DESC");


?>

<section class="content-header">
  <h1>Manage Booking</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Manage Booking</li>
    
  </ol>
</section>
<?php while($rows = mysql_fetch_array($booking)){ 
  
  if($rows['lead_block_status']=='complex'){
            $table = 'tbl_add_building_info';
            $itemnamecolumn = 'name';
            $idcolumn = 'bldid';
            $itemurl='building/viewbuilding.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_building_info.*,tbl_add_building_info.name AS name, tbl_add_building_info.building_image AS image, tbl_add_building_info.building_price AS rentprice, tbl_add_building_info.building_sale_price AS saleprice FROM tbl_add_building_info WHERE bldid='".$rows['lead_block_id']."'");
          }elseif($rows['lead_block_status']=='floor'){
            $table = 'tbl_building_floor';
             $idcolumn = 'building_floor_id';
             $itemurl='building/viewbuilding_floor.php?id=';
             $blokandowner = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.floor_no AS name, tbl_building_floor.floor_image AS image, tbl_building_floor.price AS rentprice, tbl_building_floor.floor_sale_price AS saleprice FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE building_floor_id='".$rows['lead_block_id']."'");
          }elseif($rows['lead_block_status']=='unit'){
            $table = 'tbl_add_unit';
            $idcolumn = 'uid';
            $itemurl='unit/viewunit.php?id=';
            $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image, tbl_add_unit.price AS rentprice, tbl_add_unit.unit_sale_price AS saleprice FROM tbl_add_unit WHERE uid='".$rows['lead_block_id']."'");
          }
            $blockdetail = mysql_fetch_array($blokandowner);
            
  ?>
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
      </div>
      <form onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
   
    
        <div class="box-body">
          <div class="form-group">
            <label>
              Booking Id :
            </label>
            <label>
              <?php echo $rows['booking_ref_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Lead Id :
            </label>
            <label>
              <?php echo $rows['lead_ref_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Booking for :
            </label>
            <label>
              <?php echo $rows['lead_block_status']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Name :
            </label>
            <label>
              <?php echo $blockdetail['name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Employee :
            </label>
            <label>
              <?php echo $rows['e_name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Booking type
            </label>
            <label>
              <?php echo $rows['lead_type']; ?>
            </label>
          </div>
          
     <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Renter :</label>
          <select name="txtrenter" id="txtFBuilding" class="form-control" required="required">
            <option value="">Select</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_rent",$link);
          while($rownew = mysql_fetch_array($rs)){?>
            <option  value="<?php echo $rownew['rid'];?>" <?php if(gw_eq($rownew['rid'],$rows['renter_id'])){ echo 'selected'; } ?>  ><?php echo $rownew['r_full_name'];?></option>
            <?php }//mysql_close($link); ?>
          </select>
        </div>
    
      <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Checkin :</label>
          <input type="date" value="<?php echo $rows['check_in']; ?>" name="txtcheckin" required="">
        </div>
        <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Checkout :</label>
          <input value="<?php echo $rows['check_out']; ?>" type="date" name="txtcheckout" required="">
        </div>
    
        <div class="form-group">
          <label for="txtFPrice"><span style="color:red;">*</span>Price(<?php echo $rows['lead_type']; ?>) :</label>
          <input type="text" name="txtFPrice"  id="txtFPrice" class="form-control" required="required" value="<?php if($rows['lead_type']=='rent') { echo $blockdetail['rentprice'];}else{echo $blockdetail['saleprice'];} ?>" />
        </div>
        <div class="form-group">
          <label for="txtFSqft"><span style="color:red;">*</span>Status :</label>
           <select name="txtstatus" required="" >
             <option value="confirmed">Confirm</option>
             <option value="not_confirm">Not Confirm</option>
             <option value="cancelled">Cancel</option>
            
           </select>
        </div>
    
    
        <div class="form-group">
          <button type="submit" name="updatebook" >Update</button>
        </div>
    
       </div>
        
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<?php } ?>



<?php include('../footer.php'); ?>
