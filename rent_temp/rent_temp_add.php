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
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent_temp/rent_temp_add.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if(isset($_POST['txtRMName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$image_url = uploadImage();
	//	$sql = "INSERT INTO tbl_add_rent_temp(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,r_status,image,branch_id,r_month) values('$_POST[uploaded_file]','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtRentedNID]','$_POST[txtRentedVISA]','$_POST[txtRentedNOTES]','$_POST[dependence]','$_POST[file_name]','$_POST[ddlFloorNo]','$_POST[txtRDate]','$r_password','$r_status','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]')";

		$sql = "INSERT INTO tbl_add_rent_temp(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_emp,branch_id) values('$image_url','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','" . $_SESSION['objLogin']['branch_id'] . "')";
		

	//mysql_query($sql,$link);
		//query($sql);

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'rent_temp/rent_temp_list.php?m=add';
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
		$image_url = uploadImage();
	if($image_url == ''){
	//	$image_url = $_POST['img_exist'];
		$sql = "UPDATE `tbl_add_rent_temp` SET `rm_name`='".$_POST['txtRMName']."',`rl_name`='".$_POST['txtRLName']."',`r_email`='".$_POST['txtREmail']."',`r_contact`='".$_POST['txtRContact']."',`r_address`='".$_POST['txtRAddress']."',`r_emp`='".$_POST['txtEMP']."',`branch_id`='".$_SESSION['objLogin']['branch_id']."' WHERE rid='".$_GET['id']."'";
		
	}
	else {
		$sql = "UPDATE `tbl_add_rent_temp` SET `r_name`='".$image_url."',`rm_name`='".$_POST['txtRMName']."',`rl_name`='".$_POST['txtRLName']."',`r_email`='".$_POST['txtREmail']."',`r_contact`='".$_POST['txtRContact']."',`r_address`='".$_POST['txtRAddress']."',`r_emp`='".$_POST['txtEMP']."',`branch_id`='".$_SESSION['objLogin']['branch_id']."' WHERE rid='".$_GET['id']."'";
		
	}

		
if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'rent_temp/rent_temp_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
		///////////////////////////////////////////
		$url = WEB_URL . 'rent_temp/rent_temp_list.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_rent_temp where rid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$r_name = $row['r_name'];
		$rm_name = $row['rm_name'];
		$rl_name = $row['rl_name'];
		$r_email = $row['r_email'];
		$r_contact = $row['r_contact'];
		$r_address = $row['r_address'];
		$r_emp = $row['r_emp'];
		$r_status = $row['r_status'];
		$hdnid = $_GET['id'];
		$title = $_data['update_rent'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "rent_temp/rent_temp_add.php?id=".$_GET['id'];
	}
	
	//mysql_close($link);

}

//for image upload
function uploadImage(){
	if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
	  $filename = basename($_FILES['uploaded_file']['name']);
	  $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
	  if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
	  	$temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
	  	$newfilename = NewGuid() . '.' .gw_end($temp);
		move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
		return $newfilename;
	  }
	  else{
	  	return '';
	  }
	}
	return '';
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
  <h1><?php echo 'Add New Template';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['add_new_renter_breadcam'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_temp/rent_temp_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Template Entry Form';?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group fars">
            
          <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?> 
          <label for="uploaded_file"><span class="errorStar">*</span>Header and Logo :</label>
             <input class="risp" type="file" name="uploaded_file" id="uploaded_file" />
            <input class="risp" type="hidden" name="filetest" id="filetest" value="<?php echo $r_name;?>" />
             <div><img  style="max-width:250px;" src="<?php echo WEB_URL; ?>img/upload/<?php echo $r_name;?>"></div>
           <?php  } else {?>
           <label for="uploaded_file"><span class="errorStar">*</span>Header and Logo :</label>
             <input type="file" name="uploaded_file" id="uploaded_file" />
			 <input class="risp" type="hidden" name="filetest" id="filetest" value="<?php echo $r_name;?>" />
           <?php }?>
          </div>
          <div class="form-group fars">
            <label for="txtRMName"><span class="errorStar">*</span>Part 1 :</label>
            <textarea class="ckeditor" name="txtRMName" id="txtRMName" value="<?php echo $rm_name;?>"><?php echo $rm_name;?></textarea> 
          </div>

          <div class="form-group fars">
            <label for="txtRlName"><span class="errorStar">*</span>Part 2 :</label>
             <textarea class="ckeditor"  name="txtRLName" id="txtRLName" value="<?php echo $rl_name;?>"><?php echo $rl_name;?></textarea> 
          </div>

          <div class="form-group fars">
            <label for="txtREmail"><span class="errorStar">*</span>Part 3 :</label>
            <textarea class="ckeditor" name="txtREmail" id="txtREmail" value="<?php echo $r_email;?>"><?php echo $r_email;?></textarea> 
          </div>
          <div class="form-group fars">
            <label for="txtPassword"><span class="errorStar">*</span>Terms and Conditions :</label>
            <textarea class="ckeditor"  name="txtEMP" value="<?php echo $r_emp;?>"><?php echo $r_emp;?></textarea> 
          </div>
            <div class="form-group fars">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp;
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>

          <div class="form-group fars">
            <label for="txtRContact"><span class="errorStar">*</span>Deposit Receipt :</label>
            <textarea class="ckeditor"  name="txtRContact" id="txtRContact" value="<?php echo $r_contact;?>"><?php echo $r_contact;?></textarea> 
          </div>
          <div class="form-grou farsp">
            <label for="txtRAddress"><span class="errorStar">*</span>Agency Commission Contract :</label>
            <textarea name="txtRAddress" id="txtRAddress" class="ckeditor" id="txtRAddress" value="<?php echo $r_address; ?>"><?php echo $r_address;?></textarea>
          </div>
          <div class="form-group pull-right">
            <input type="submit" name="submit" class="btn btn-primary ouis vvc" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
        <input type="hidden" value="<?php echo $r_floor_no; ?>" name="hdnFloor"/>
        <input type="hidden" value="<?php echo $r_unit_no; ?>" name="hdnUnit"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->

<script type="text/javascript">
function validateMe(){

if($("#filetest").val() == ''){
		if($("#uploaded_file").val() == ''){
		alert("Header and Logo Required !!!");
		$("#uploaded_file").focus();
		return false;
		}
	}

 if($("#txtRMName").val() == ''){
		alert("Part 1 Required !!!");
		$("#txtRMName").focus();
		return false;
	}
	else if($("#txtRLName").val() == ''){
		alert("Part 2 Required !!!");
		$("#txtRLName").focus();
		return false;
	}
	else if($("#txtREmail").val() == ''){
		alert("Part 3 Required !!!");
		$("#txtREmail").focus();
		return false;
	}
	
	else if($("#txtRContact").val() == ''){
		alert("Deposit Required !!!");
		$("#txtRContact").focus();
		return false;
	}
	else if($("#txtRAddress").val() == ''){
		alert("Agency Commission Required !!!");
		$("#txtRAddress").focus();
		return false;
	}
	
	/*
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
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
	}*/
	else{
		return true;
	}
}
</script> 
<?php include('../footer.php'); ?>
