<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$r_name = '';
$rm_name = '';
$rl_name = '';
$r_email = '';
$r_contact = '';
$r_address = '';
$r_nid = '';
$r_emp ='';
$r_ecn ='';
$r_ee ='';
$r_visa = '';
$r_notes = '';
$r_dependence = '';
$r_file_name = '';
$r_reference = '';
$r_floor_no = 0;
$r_unit_no = 0;
$r_advance = '';
$r_rent_pm = '';
$r_refernce = '';
$r_date_to = '';
$r_date_from = '';
$r_date = '';
$r_month = '';
$r_password = '';
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent_bill/rent_bill_add.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if(isset($_POST['txtRName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		
	//	$sql = "INSERT INTO tbl_add_bills(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,r_status,image,branch_id,r_month) values('$_POST[txtRName]','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtRentedNID]','$_POST[txtRentedVISA]','$_POST[txtRentedNOTES]','$_POST[dependence]','$_POST[file_name]','$_POST[ddlFloorNo]','$_POST[txtRDate]','$r_password','$r_status','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]')";

		$sql = "INSERT INTO tbl_add_bills(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_emp,r_ecn,r_ee,r_nid,r_visa,r_notes,r_reference,r_dependence,branch_id) values('$_POST[txtRName]','$_POST[generate]','$_POST[bills]','$_POST[bill_unit]','$_POST[el_from]','$_POST[el_to]','$_POST[el_total]','$_POST[water_reading]','$_POST[water_reading_to]','$_POST[water_reading_total]','$_POST[other_charge]','$_POST[bills_due]','$_POST[bills_printed]','$_POST[bill_sett_receipt]','" . $_SESSION['objLogin']['branch_id'] . "')";
		

	//mysql_query($sql,$link);
		//query($sql);
 // print_r($sql);die;

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'rent_bill/rent_bill_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
	}
	else{
		
		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}
		$sql = "UPDATE `tbl_add_bills` SET `r_name`='".$_POST['txtRName']."',`rm_name`='".$_POST['generate']."',`rl_name`='".$_POST['bills']."',`r_email`='".$_POST['bill_unit']."',`r_contact`='".$_POST['el_from']."',`r_address`='".$_POST['el_to']."',`r_emp`='".$_POST['el_total']."',`r_ecn`='".$_POST['water_reading']."',`r_ee`='".$_POST['water_reading_to']."',`r_nid`='".$_POST['water_reading_total']."',`r_visa`='".$_POST['other_charge']."',`r_notes`='".$_POST['bills_due']."',`r_reference`='".$_POST['bills_printed']."',`r_dependence`='".$_POST['bill_sett_receipt']."' WHERE rid='".$_GET['id']."'";

		
if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'rent_bill/rent_bill_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
		///////////////////////////////////////////
		$url = WEB_URL . 'rent_bill/rent_bill_list.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_bills where rid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$r_name = $row['r_name'];
		$rm_name = $row['rm_name'];
		$rbills = $row['rl_name'];
		$r_email = $row['r_email'];
		$r_contact = $row['r_contact'];
		$r_address = $row['r_address'];
		$r_emp = $row['r_emp'];
		$r_ecn = $row['r_ecn'];
		$r_ee = $row['r_ee'];
		$r_nid = $row['r_nid'];
		$r_visa = $row['r_visa'];
		$r_notes = $row['r_notes'];
		$r_dependence = $row['r_dependence'];
		$r_floor_no = $row['rl_name'];
		$r_date_to = $row['r_email'];
  $r_refernce = $row['r_reference'];
  $r_date_from = $row['r_contact'];
		$r_status = $row['r_status'];
		
		$hdnid = $_GET['id'];
		$title = $_data['update_rent'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "rent_bill/rent_bill_add.php?id=".$_GET['id'];
	}
	
	//mysql_close($link);

}


function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}	
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Add Bill';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo 'Bill Information';?></li>
    <li class="active"><?php echo 'Add Bills';?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_bill/rent_bill_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Add Bills Information';?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtRName">As of the Date :</label>
            <input type="text" name="txtRName" value="<?php echo $r_name;?>" id="txtRDate" class="form-control datepicker"/>
          </div>

          <div class="form-group">
            <label for="txtRMName">Generate :</label>
            <input type="text" name="generate" value="<?php echo $rm_name;?>" id="txtRMName" class="form-control" />
          </div>

          <div class="form-group">
            <label for="txtRMName">Bills :</label>
            <input type="text" name="bills" value="<?php echo $rbills;?>" id="txtRMName" class="form-control" />
          </div>

          <div class="form-group">
            <label for="txtRMName">Unit :</label>
            <input type="text" name="bill_unit" value="<?php echo $r_email;?>" id="txtRMName" class="form-control" />
          </div>


       <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Electric Meter Reading From</label>
            <input type="text" name="el_from" value="<?php echo $r_contact;?>" id="txtRContact" class="form-control" />
          </div>
        
          <div class="form-group">
            <label for="txtRContact">To :</label>
            <input type="text" name="el_to" value="<?php echo $r_address;?>" id="txtRContact" class="form-control" />
          </div>
   
          <div class="form-group">
            <label for="txtRContact">Total :</label>
            <input type="text" name="el_total" value="<?php echo $r_emp;?>" id="txtRContact" class="form-control" />
          </div>
         </div>
        
         
           <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Water Meter Reading</label>
            <input type="text" name="water_reading" value="<?php echo $r_ecn;?>" id="txtRContact" class="form-control" />
          </div>
     
          <div class="form-group">
            <label for="txtRContact">To :</label>
            <input type="text" name="water_reading_to" value="<?php echo $r_ee;?>" id="txtRContact" class="form-control" />
          </div>
   
          <div class="form-group">
            <label for="txtRContact">Total :</label>
            <input type="text" name="water_reading_total" value="<?php echo $r_nid;?>" id="txtRContact" class="form-control" />
          </div>
         </div>
     
         
           <div class="form-group">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp;<br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>


          <div class="form-group">
            <label for="txtRAddress">Other Charges :</label>
            <textarea name="other_charge" id="txtRAddress" class="form-control wws"><?php echo $r_visa;?></textarea>
          </div>

          <div class="form-group">
            <label for="txtRContact">Bills Due :</label>
            <input type="text" name="bills_due" value="<?php echo $r_notes;?>" id="txtRContact" class="form-control" />
          </div>
        

          <div class="form-group">
            <label for="txtRContact">Bills to be printed :</label>
            <input type="text" name="bills_printed" value="<?php echo $r_refernce;?>" id="txtRContact" class="form-control" />
          </div>

          <div class="form-group">
            <label for="txtRContact">Bill Settled Reciept :</label>
            <input type="text" name="bill_sett_receipt" value="<?php echo $r_dependence;?>" id="txtRContact" class="form-control" />
          </div>
         
         
          <div class="form-group pull-right">
            <input type="submit" name="submit" class="btn btn-primary ouis " value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
        <input type="hidden" value="<?php echo $r_floor_no; ?>" name="hdnFloor"/>
        <input type="hidden" value="<?php echo $r_unit_no; ?>" name="hdnUnit"/>
      </form> <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<!--
<script type="text/javascript">
function validateMe(){
	if($("#txtRName").val() == ''){
		alert("Rented Name Required !!!");
		$("#txtRName").focus();
		return false;
	}
	if($("#txtRMName").val() == ''){
		alert("Rented Middle Required !!!");
		$("#txtRMName").focus();
		return false;
	}
	if($("#txtRLName").val() == ''){
		alert("Rented Last Required !!!");
		$("#txtRLName").focus();
		return false;
	}
	else if($("#txtREmail").val() == ''){
		alert("Email Required !!!");
		$("#txtREmail").focus();
		return false;
	}
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
		return false;
	}
	else if($("#txtRContact").val() == ''){
		alert("Contact Number Required !!!");
		$("#txtRContact").focus();
		return false;
	}
	else if($("#txtRAddress").val() == ''){
		alert("Address Required !!!");
		$("#txtRAddress").focus();
		return false;
	}
	else if($("#txtRentedNID").val() == ''){
		alert("Passport No/ ID Number !!!");
		$("#txtRentedNID").focus();
		return false;
	}
	else if($("#ddlFloorNo").val() == ''){
		alert("Agency Required !!!");
		$("#ddlFloorNo").focus();
		return false;
	}
	else if($("#txtRentPerMonth").val() == ''){
		alert("Rent Per Month Required !!!");
		$("#txtRentPerMonth").focus();
		return false;
	}
	else if($("#txtRDate").val() == ''){
		alert("Birth Date Required !!!");
		$("#txtRDate").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>  -->
<?php include('../footer.php'); ?>
