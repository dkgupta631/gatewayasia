<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$ridd = $_GET['id'];
$booking = mysql_query("SELECT tbl_booking.* FROM tbl_booking WHERE tbl_booking.booking_id ='".$ridd."'");
$submitmessage = '';
if(isset($_POST['submit_status'])){

    if($_POST['status']=='onprocess'){  
      $statusbuild = 'available';
   }elseif($_POST['status']=='approved'){  
      $statusbuild = 'unavailable';
   }elseif($_POST['status']=='expired'){  
      $statusbuild = 'available';
   }
   

  $upresult = mysql_query("UPDATE tbl_booking SET status ='".$_POST['status']."' WHERE booking_id='".$ridd."'"); 
 if(gw_num($upresult) == 1){


      if($_POST['blocktype']=='complex'){
       $upresult = mysql_query("UPDATE tbl_add_building_info SET building_availability ='".$statusbuild."' WHERE bldid='".$bookingdetail['booking_block_id']."'"); 
      }elseif($_POST['blocktype']=='floor'){
       $upresult = mysql_query("UPDATE tbl_building_floor SET floor_availability ='".$statusbuild."' WHERE building_floor_id='".$bookingdetail['booking_block_id']."'"); 
      }elseif($_POST['blocktype']=='unit'){
       $upresult = mysql_query("UPDATE tbl_add_unit SET unit_availability ='".$statusbuild."' WHERE uid='".$bookingdetail['booking_block_id']."'"); 
      }


  $submitmessage = '<div class="alert alert-success"><strong>Success!</strong> Booking successfully Updated.. </div>';
 }else{
    $submitmessage = '<div class="alert alert-danger"><strong>Error!</strong> Booking Not Updated.. </div>';
 }
}


?>

<div id="content">
 <?php echo $submitmessage; ?>
<?php 


        
        while($bookingdet = mysql_fetch_array($booking)){ 
          $itemid = $bookingdet['booking_block_id'];
          $renterid = $bookingdet['renter_id'];
          ?>

              <div class="col-md-12" style="background: white;">

              <h4 style="font-weight:600;">Update Status</h4></br>
              <form action="" name="submitstat" method="post" accept-charset="utf-8">
                 <div class="col-md-12">
                   <div class="col-md-4">
                     <input type="hidden" name="blocktype" value="<?php echo $bookingdet['block_status']; ?>" >
                    <select class="form-control" name="status" >
                      <option value="onprocess" <?php if($bookingdet['status']=='onprocess'){ echo 'selected'; } ?>>Onprocess</option>
                      <option value="approved" <?php if($bookingdet['status']=='approved'){ echo 'selected'; } ?>>Approved</option>
                      <option value="expired" <?php if($bookingdet['status']=='expired'){ echo 'selected'; } ?>>Expired</option>
                    </select>
                   </div>
                   <div class="col-md-4">
                    <input  type="submit" value="Update Status" name="submit_status">
                   </div>
                 </div>
              </form>
            </div>

            <div class="col-md-12" style="background: white;">

              <h4 style="font-weight:600;">Booking Details:</h4></br>
              <?php
                echo  '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td width="152"><b>Booking Id : </b></td>
        <td width="141">'.$bookingdet['booking_id'].'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Check In : </b></td>
        <td width="148">'.$bookingdet['check_in'].'</td>
      </tr>
      <tr>
        <td><b>Check Out : </b></td>
        <td>'.$bookingdet['check_out'].'</td>
        <td>&nbsp;</td>
        <td><b>Price : </b></td>
        <td>'.$bookingdet['price'].'</td>
      </tr>
      <tr>
        <td><b>Notes :</b></td>
        <td>'.$bookingdet['notes'].'</td>
        <td>&nbsp;</td>
        <td><b>Created Date : </b></td>
        <td>'.$bookingdet['created_date'].'</td>
      </tr>
       
      
    </thead></table>';




    ?>

            </div>

     <?php    }

     $renter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$renterid."'");
    
    while($renterdetail = mysql_fetch_array($renter)){ ?>
      <div class="col-md-12" style="background: white;">

              <h4 style="font-weight:600;">Renter Details:</h4></br>
              <?php
                echo  '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td width="152"><b>Name : </b></td>
        <td width="141">'.$renterdetail['r_full_name'].'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Email : </b></td>
        <td width="148">'.$renterdetail['r_email'].'</td>
      </tr>
      <tr>
        <td><b>Telephone : </b></td>
        <td>'.$renterdetail['r_tel'].'</td>
        <td>&nbsp;</td>
        <td><b>Emergency Contact No : </b></td>
        <td>'.$renterdetail['r_contact'].'</td>
      </tr>
      <tr>
        <td><b>Company :</b></td>
        <td>'.$renterdetail['r_company'].'</td>
        <td>&nbsp;</td>
        <td><b>DOB : </b></td>
        <td>'.$renterdetail['r_dob'].'</td>
      </tr>
       
      
    </thead></table>'; ?>

</div>
   <?php  } ?>



  
 



     

  
         
                   
<div class="clearfix"></div>
</div>
<script>
function myFunction() {
    window.print();
}
</script>
   



<?php include('../footer.php'); ?>
