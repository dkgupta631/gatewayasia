<?php require_once __DIR__ . '/../../php_compat.php'; 
include('../header.php');
include(gw_const('ROOT_PATH').'language/'.$lang_code_global.'/lang_add_unit.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . gw_const('WEB_URL') . "logout.php");
	die();
}
$success = "none";
$floor_no = '';
$unit_no = '';
$branch_id = '';
$title = $_data['add_new_unit'];
$unit_gd = '';
$unit_sd = '';
$unit_at = '';
$unit_lt = '';
$unit_bedn = '';
$unit_batn = '';
$unit_baln = '';
$unit_stn = '';
$unit_ssq = '';
$unit_gyn = '';
$unit_tyn = '';
$unit_cpn = '';
$unit_wmc = '';
$unit_frn = '';
$unit_ovn = '';
$unit_ac = '';
$unit_hp = '';
$unit_cp = '';
$unit_in = '';
$unit_sec = '';
$unit_ct = '';
$unit_wyn = '';
$unit_myn = '';
$unit_pic = '';
$unit_ras = '';
$unit_rra = '';
$unit_sta = '';
$unit_rti = '';
$car_parking_no = $car_parking_desc = '';




$button_text = $_data['save_button_text'];
$successful_msg = $_data['add_unit_successfully'];
$form_url = gw_const('WEB_URL') . "unit/addunit.php";
$id="";
$hdnid="0";

if(isset($_POST['ddlFloor'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$sql = "INSERT INTO `tbl_add_unit`(floor_no,unit_no,branch_id,gd,sd,at,lt,bedn,batn,baln,stn,ssq,gyn,tyn,cpn,wmc,frn,ovn,ac,hp,cp,unit_in,sec,ct,wyn,myn,ras,rra,sta,rti,car_parking_no,car_parking_desc) values('$_POST[ddlFloor]','$_POST[txtUnit]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[txtgd]','$_POST[txtsd]','$_POST[txtat]','$_POST[txtlt]','$_POST[txtbedn]','$_POST[txtbatn]','$_POST[txtbaln]','$_POST[txtstn]','$_POST[txtssq]','$_POST[txtbgyn]','$_POST[txtbtyn]','$_POST[txtcpn]','$_POST[txtwmc]','$_POST[txtfrn]','$_POST[txtovn]','$_POST[txtac]','$_POST[txthp]','$_POST[txtcp]','$_POST[txtin]','$_POST[txtsec]','$_POST[txtct]','$_POST[txtwyn]','$_POST[txtmyn]','$_POST[txtras]','$_POST[txtrra]','$_POST[txtsta]','$_POST[txtrti]','$_POST[car_parking_no]','$_POST[car_parking_desc]')";


if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = gw_const('WEB_URL') . 'unit/unitlist.php?m=add';
		header("Location: $url");;

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
	}
	else{
		$sql = "UPDATE `tbl_add_unit` SET `floor_no`='".$_POST['ddlFloor']."',`unit_no`='".$_POST['txtUnit']."',`gd`='".$_POST['txtgd']."',`sd`='".$_POST['txtsd']."',`at`='".$_POST['txtat']."',`lt`='".$_POST['txtlt']."',`bedn`='".$_POST['txtbedn']."',`batn`='".$_POST['txtbatn']."',`baln`='".$_POST['txtbaln']."',`stn`='".$_POST['txtstn']."',`ssq`='".$_POST['txtssq']."',`gyn`='".$_POST['txtbgyn']."',`tyn`='".$_POST['txtbtyn']."',`cpn`='".$_POST['txtcpn']."',`wmc`='".$_POST['txtwmc']."',`frn`='".$_POST['txtfrn']."',`ovn`='".$_POST['txtovn']."',`ac`='".$_POST['txtac']."',`hp`='".$_POST['txthp']."',`cp`='".$_POST['txtcp']."',`unit_in`='".$_POST['txtin']."',`sec`='".$_POST['txtsec']."',`ct`='".$_POST['txtct']."',`wyn`='".$_POST['txtwyn']."',`myn`='".$_POST['txtmyn']."',`ras`='".$_POST['txtras']."',`rra`='".$_POST['txtrra']."',`sta`='".$_POST['txtsta']."',`rti`='".$_POST['txtrti']."',`car_parking_no`='".$_POST['car_parking_no']."',`car_parking_desc`='".$_POST['car_parking_desc']."' WHERE uid='".$_GET['id']."'";
		

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = gw_const('WEB_URL') . 'unit/unitlist.php?m=up';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
		
	
	}
	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_unit where uid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$floor_no = $row['floor_no'];
		$unit_no = $row['unit_no'];
		$hdnid = $_GET['id'];
		$title = 'Update Floor';

$unit_gd = $row['gd'];
$unit_sd = $row['sd'];
$unit_at = $row['at'];
$unit_lt = $row['lt'];
$unit_bedn = $row['bedn'];
$unit_batn = $row['batn'];
$unit_baln = $row['baln'];
$unit_stn = $row['stn'];
$unit_ssq = $row['ssq'];
$unit_gyn = $row['gyn'];
$unit_tyn = $row['tyn'];
$unit_cpn = $row['cpn'];
$unit_wmc = $row['wmc'];
$unit_frn = $row['frn'];
$unit_ovn = $row['ovn'];
$unit_ac = $row['ac'];
$unit_hp = $row['hp'];
$unit_cp = $row['cp'];
$unit_in = $row['unit_in'];
$unit_sec = $row['sec'];
$unit_ct = $row['ct'];
$unit_wyn = $row['wyn'];
$unit_myn = $row['myn'];
$unit_pic = $row['pic'];
$unit_ras = $row['ras'];
$unit_rra = $row['rra'];
$unit_sta = $row['sta'];
$unit_rti = $row['rti'];
$car_parking_no = $row['car_parking_no'];
$car_parking_desc = $row['car_parking_desc'];

		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_unit_successfully'];
		$form_url = gw_const('WEB_URL') . "unit/addunit.php?id=".$_GET['id'];
	}
}
if(isset($_GET['mode']) && $_GET['mode'] == 'view'){
	$title = 'View Unit Details';
}	
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $_data['add_new_unit'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo gw_const('WEB_URL')?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['add_new_unit_breadcam'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo gw_const('WEB_URL'); ?>unit/unitlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_unit_entry_form'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="ddlFloor"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_1'];?> :</label>
            <select name="ddlFloor" id="ddlFloor" class="form-control">
              <option value="">--<?php echo $_data['select_floor'];?>--</option>
              <?php 
				  	$result_floor = mysql_query("SELECT * FROM tbl_add_floor order by fid ASC",$link);
					while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if(gw_eq($floor_no , $row_floor['fid'])){echo 'selected';}?> value="<?php echo $row_floor['fid'];?>"><?php echo $row_floor['floor_no'];?></option>
              <?php } mysql_close($link); ?>
            </select>
          </div>
          <div class="form-group">
            <label for="txtUnit"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_2'];?> :</label>
            <input type="text" name="txtUnit" value="<?php echo $unit_no;?>" id="txtUnit" class="form-control" />
          </div>
           <div class="form-group">
            <label for="txtUnit"><?php echo 'General Description';?> :</label>
            <input type="text" name="txtgd" value="<?php echo $unit_gd;?>" id="txtUnit" class="form-control" />
          </div>
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Specific Details';?> :</label>
            <input type="text" name="txtsd" value="<?php echo $unit_sd;?>" id="txtUnit" class="form-control" />
          </div>
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Apartment Type (Serviced/Normal)';?> :</label>
            <input type="text" name="txtat" value="<?php echo $unit_at;?>" id="txtUnit" class="form-control" />
          </div>
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Listing Type';?> :</label>
            <input type="text" name="txtlt" value="<?php echo $unit_lt;?>" id="txtUnit" class="form-control" />
          </div>

    <div class="rr">
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Bedrooms No';?> :</label>
            <input type="text" name="txtbedn" value="<?php echo $unit_bedn;?>" id="txtUnit" class="form-control" />
          </div>
         
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Bathrooms No';?> :</label>
            <input type="text" name="txtbatn" value="<?php echo $unit_batn;?>" id="txtUnit" class="form-control" />
          </div>
          
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Balcony No';?> :</label>
            <input type="text" name="txtbaln" value="<?php echo $unit_baln;?>" id="txtUnit" class="form-control" />
          </div>
         
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Store No';?> :</label>
            <input type="text" name="txtstn" value="<?php echo $unit_stn;?>" id="txtUnit" class="form-control" />
          </div>
        
  </div>

  <div class="rr">
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Size in sq ft';?> :</label>
            <input type="text" name="txtssq" value="<?php echo $unit_ssq;?>" id="txtUnit" class="form-control" />
          </div>
        
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Garden (Yes/No)';?> :</label>
            <input type="text" name="txtbgyn" value="<?php echo $unit_gyn;?>" id="txtUnit" class="form-control" />
          </div>
      
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Terrace (Yes/No)';?> :</label>
            <input type="text" name="txtbtyn" value="<?php echo $unit_tyn;?>" id="txtUnit" class="form-control" />
          </div>
          
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Car Park (Yes/No)';?> :</label>
            <input type="text" name="txtcpn" value="<?php echo $unit_cpn;?>" id="txtUnit" class="form-control" />
          </div>
  </div>

  <div class="rr">
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Washing Machine (Yes/No)';?> :</label>
            <input type="text" name="txtwmc" value="<?php echo $unit_wmc;?>" id="txtUnit" class="form-control" />
          </div>
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Furnished (furnished/semi-furnished/non-furnished)';?> :</label>
            <input type="text" name="txtfrn" value="<?php echo $unit_frn;?>" id="txtUnit" class="form-control" />
          </div>
         
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Oven (Yes/No)';?> :</label>
            <input type="text" name="txtovn" value="<?php echo $unit_ovn;?>" id="txtUnit" class="form-control" />
          </div>
         
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Air Conditioning (Yes/No)';?> :</label>
            <input type="text" name="txtac" value="<?php echo $unit_ac;?>" id="txtUnit" class="form-control" />
          </div>
       
  </div>


<div class="rr">
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Have Pets (Yes/No)';?> :</label>
            <input type="text" name="txthp" value="<?php echo $unit_hp;?>" id="txtUnit" class="form-control" />
          </div>
        
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Cleaning Provided (Yes/No)';?> :</label>
            <input type="text" name="txtcp" value="<?php echo $unit_cp;?>" id="txtUnit" class="form-control" />
          </div>
       
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Wifi/Intenet (Yes/No)';?> :</label>
            <input type="text" name="txtin" value="<?php echo $unit_in;?>" id="txtUnit" class="form-control" />
          </div>
         
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Security (Yes/No)';?> :</label>
            <input type="text" name="txtsec" value="<?php echo $unit_sec;?>" id="txtUnit" class="form-control" />
          </div>
        
  </div>

  <div class="rr">
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Cable (Yes/No)';?> :</label>
            <input type="text" name="txtct" value="<?php echo $unit_ct;?>" id="txtUnit" class="form-control" />
          </div>
    
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Washing Service (Yes/No)';?> :</label>
            <input type="text" name="txtwyn" value="<?php echo $unit_wyn;?>" id="txtUnit" class="form-control" />
          </div>
         
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Maintenance (Yes/No)';?> :</label>
            <input type="text" name="txtmyn" value="<?php echo $unit_myn;?>" id="txtUnit" class="form-control" />
          </div>
        
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Pictures (for more than 1 pic upload it via zip folder)';?> :</label>
            <input type="file" name="txt_pic" value="<?php echo $unit_pic;?>" id="txt_pic" class="form-control" style="position: inherit;opacity: 1;font-size: 12px;"/>
          </div>
  </div>


 <div class="rr">
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Rental Assets';?> :</label>
            <input type="text" name="txtras" value="<?php echo $unit_ras;?>" id="txtUnit" class="form-control" />
          </div>
       
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Rental Range';?> :</label>
            <input type="text" name="txtrra" value="<?php echo $unit_rra;?>" id="txtUnit" class="form-control" />
          </div>
          
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Status (Active/Inactive)';?> :</label>
            <input type="text" name="txtsta" value="<?php echo $unit_sta;?>" id="txtUnit" class="form-control" />
          </div>
        
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Rented Till';?> :</label>
            <input type="text" name="txtrti" value="<?php echo $unit_rti;?>" id="txt_pic" class="form-control"/>
          </div>
  </div>
  
  <div class="rr">
           <div class="form-group">
            <label for="car_parking_no"><?php echo 'Car Parking No';?> :</label>
            <input type="text" name="car_parking_no" value="<?php echo $car_parking_no;?>" id="car_parking_no" class="form-control" />
          </div>
       
           <div class="form-group">
            <label for="txtUnit"><?php echo 'Car Parking Description';?> :</label>
            <textarea name="car_parking_desc" class="form-control"><?php echo $car_parking_desc;?></textarea>
          </div>
  </div>

        
          <div class="form-group pull-right fars">
            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
function validateMe(){
	if($("#ddlFloor").val() == ''){
		alert("Select Floor !!!");
		$("#ddlFloor").focus();
		return false;
	}
	else if($("#txtUnit").val() == ''){
		alert("Unit Required !!!");
		$("#txtUnit").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>
<?php include('../footer.php'); ?>
