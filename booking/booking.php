<?php require_once __DIR__ . '/../php_compat.php'; 

include('../config.php');
session_start();
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

if(isset($_POST['submit'])){
	//$sqlx = "DELETE FROM `tbl_add_building_info`";
	//mysql_query($sqlx,$link);
	//$image_url = uploadImage();
	$date = str_replace('/', '-', $_POST['txtcheckin']);
		$checkin_date = gw_date('Y-m-d', gw_strtotime($date));
		
		$date1 = str_replace('/', '-', $_POST['txtcheckout']);
		$checkout_date = gw_date('Y-m-d', gw_strtotime($date1));
		$bookingstatus="onprocess";

	$sql = "INSERT INTO tbl_booking(renter_id,booking_block_id,block_status,check_in,check_out,price,notes,status,created_by,created_by_type,created_date) values('$_POST[txtRName]','$_GET[id]','$_GET[status]','$checkin_date','$checkout_date','$_POST[txtprice]','$_POST[txtnotes]','$bookingstatus','" . $_SESSION['objLogin']['user_id'] . "','" . $_SESSION['login_type'] . "','" .gw_date("Y-m-d"). "')";
	//mysql_query($sql,$link);
	//mysql_close($link);
		if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		//mysql_close($link);
		//$addinfo = 'block';
	//$msg = $_data['added_building_successfully'];
		$url = WEB_URL . 'booking/booking_list.php?m=add';
		header("Location: $url");

}

	
}
?>
        <div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
 <form name="form" method="post" >
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Modal Header</h4>
      </div>
      <div class="modal-body">
       <?php 

$ridd = $_GET['id'];

 

$result = mysql_query("SELECT a.*,b.xyear,c.o_name FROM tbl_add_building_info AS a INNER JOIN tbl_add_year_setup AS b ON a.building_make_year  = b.y_id INNER JOIN tbl_add_owner AS c ON a.ownername  = c.ownid where a.bldid=$ridd");

//$result = mysql_query("SELECT a.* FROM tbl_add_building_info a where a.bldid=$ridd");
  //print_r($result);  

while($row = mysql_fetch_array($result)){
?>

<div class="col-md-8" style="background: white;">

 <h4 style="font-weight:600;">Booking Details:</h4></br>
 
<?php 
$option="";
       $result_rent = mysql_query("SELECT * FROM tbl_add_rent order by rid ASC",$link);

	while($row_floor = mysql_fetch_array($result_rent)){
            $option .=  '<option value='.$row_floor['rid'].'>'.$row_floor['r_full_name'].'</option>';
              }

     
   echo  '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td width="117"><b>Building Name : </b></td>
        <td width="171">'.$row['name'].'</td>
        <td width="10">&nbsp;</td>
        <td width="114"><b>Total Sqft:</b></td>
        <td width="157">'.$row['totalsqft'].'</td>
      </tr>
      <tr>
        <td><b>Make Year : </b></td>
        <td>'.$row['xyear'].'</td>
        <td>&nbsp;</td>
        <td><b>Total Floor:</b></td>
        <td>'.$row['totalfloor'].'</td>
      </tr>
      <tr>
        <td><strong>Check In : </strong></td>
        <td> <input type="text" name="txtcheckin"  id="txtRDate" class="form-control datepicker"/></td>
        <td>&nbsp;</td>
        <td><b>Total Units:</b></td>
        <td>'.$row['totalunits'].'</td>
      </tr>
       <tr>
        <td><strong>Check Out : </strong></td>
        <td><input type="text" name="txtcheckout" id="txtRDate" class="form-control datepicker"/></td>
        <td>&nbsp;</td>
        <td><b>Price :</b></td>
        <td><input type="hidden" name="txtprice" id="txtprice" value="'.$row['building_price'].'" class="form-control datepicker"/>'.$row['building_price'].'</td>
      </tr>
        <tr>
        <td><b>Notes</b></td>
        <td><textarea name="txtnotes"></textarea></td>
        <td>&nbsp;</td>
        <td><b>Specification :  </b></td>
        <td>'.$row['specification'].'</td>
      </tr>
	   <tr>
        <td><b>Select Renter</b></td>
        <td> <select name="txtRName" id="txtRName" class="form-control" required="required">
              <option value="">---Renter---</option>
              '.$option.'
          
         
            </select></td>
        <td>&nbsp;</td>
        <td><b> </b></td>
        <td></td>
      </tr>
      
    </thead></table>';



    ?>

  <?php } ?> 
  
      </div>
      <div class="modal-footer">
	   <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Book Now"/>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>  
  </div>
</div>



