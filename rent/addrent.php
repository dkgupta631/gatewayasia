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
$r_passport ='';
$r_notes = '';
$r_dependence = '';
$r_file_name = '';
$r_reference = '';
$r_floor_no = 0;
$r_unit_no = 0;
$r_advance = '';
$r_rent_pm = '';
$r_date = '';
$r_month = '';
$r_password = '';
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent/addrent.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$r_full_name = $r_tel = $r_contact_no = $r_passport_expire = $r_visa_expire = $r_nid = $r_nid_expire = $blood_group = $nationality = $fax ='';

if(isset($_POST['txtFName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
		if(gw_num($_SESSION['login_type']) != 5) {
		  if($accs_row = mysql_fetch_array($accs_qry)){
		    // print_r($accs_row);die();
		    if(gw_num($accs_row['add']) == 1) {      
		    } else {
		      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
		    }
		  } else {
		    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
		  }
		}

		$r_password = $_POST['txtPassword'];
		$image_url = uploadImage();
		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}
	//	$sql = "INSERT INTO tbl_add_rent(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,r_status,image,branch_id,r_month) values('$_POST[txtRName]','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtRentedNID]','$_POST[txtRentedVISA]','$_POST[txtRentedNOTES]','$_POST[dependence]','$_POST[file_name]','$_POST[ddlFloorNo]','$_POST[txtRDate]','$r_password','$r_status','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]')";

		
		$pass_date = str_replace('/', '-', $_POST['txtRentedPassportExpire']);
		$txtRentedPassportExpire = gw_date('Y-m-d', gw_strtotime($pass_date));
		
		$visa_date = str_replace('/', '-', $_POST['txtRentedVisaExpire']);
		$txtRentedVisaExpire = gw_date('Y-m-d', gw_strtotime($visa_date));

		$nid_date = str_replace('/', '-', $_POST['txtNIDExpire']);
		$txtNIDExpire = gw_date('Y-m-d', gw_strtotime($nid_date));


		$sql = "INSERT INTO tbl_add_rent(r_full_name,r_email,r_contact,r_address,r_emp,r_ecn,r_ee,r_passport,r_visa,r_notes,r_date,r_password,image,branch_id,r_month,r_reference,r_floor_no,r_tel,r_contact_no,r_passport_expire,r_visa_expire,r_nid,r_nid_expire,blood_group,r_nationality,r_fax) values('$_POST[txtFName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtPassport]','$_POST[txtRentedVISA]','".($_POST["txtRentedNOTES"]?:"")."','$_POST[txtRDate]','$_POST[txtPassword]','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]','$_POST[txtRentedREFERENCE]','$_POST[ddlFloorNo]','$_POST[txtTel]','$_POST[txtRContactNo]','$txtRentedPassportExpire','$txtRentedVisaExpire','$_POST[txtNID]','$txtNIDExpire','$_POST[blood_group]','$_POST[txtnationality]','$_POST[txtfax]')";
		// echo $sql;die();
		

		//mysql_query($sql,$link);
				//query($sql);

		if(mysql_query($sql,$link)){
			$last_id = mysql_insert_id();
				//update unit status
				////////////////////////
				// echo 'Data Added Succesfully';
			if(isset($_FILES['file'])){
		    	$errors= array();
			  	foreach($_FILES['file']['tmp_name'] as $key => $tmp_name ){
				    $file_name = $key.$_FILES['file']['name'][$key];
				    $file_size =$_FILES['file']['size'][$key];
				    $file_tmp =$_FILES['file']['tmp_name'][$key];
				    $file_type=$_FILES['file']['type'][$key];  

			       	if(gw_num($file_size) > 2097152){
			        	$errors[]='File size must be less than 2 MB';
			        }  

			        $desired_dir="../uploads/";
			        if(empty($errors)==true){
			            if(is_dir($desired_dir)==false){
			                mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			            }
			            if(is_dir("$desired_dir/".$file_name)==false){
			                move_uploaded_file($file_tmp,"../uploads/".$file_name);
			            }else{                  //rename the file if another one exist
			                $new_dir="../uploads/".$file_name.time();
			                 rename($file_tmp,$new_dir) ;       
			            }

			            $sql_img = "INSERT INTO tbl_add_rent_img(rid,img_up,r_email) values('$last_id','$file_name','$_POST[txtREmail]')";
			            // echo $sql_img;die();

						mysql_query($sql_img,$link);
			        }else{
			                print_r($errors);
	                }
                }
            }
				  

			$url = WEB_URL . 'rent/rentlist.php?m=add';
			header("Location: $url");

		} else {
			//print_r($sql);
			die(mysql_error());
		}
  
	}	else{
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
		if(gw_num($_SESSION['login_type']) != 5) {
		  if($accs_row = mysql_fetch_array($accs_qry)){
		    // print_r($accs_row);die();
		    if(gw_num($accs_row['edit']) == 1) {      
		    } else {
		      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
		    }
		  } else {
		    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
		  }
		}

		$image_url = uploadImage();
		if($image_url == ''){
			$image_url = $_POST['img_exist'];
		}
		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}


if(isset($_FILES['file'])){

$sql_d ="DELETE FROM `tbl_add_rent_img` WHERE rid='".$_GET['id']."'";

mysql_query($sql_d,$link);

    $errors= array();
  foreach($_FILES['file']['tmp_name'] as $key => $tmp_name ){
    $file_name = $key.$_FILES['file']['name'][$key];
    $file_size =$_FILES['file']['size'][$key];
    $file_tmp =$_FILES['file']['tmp_name'][$key];
    $file_type=$_FILES['file']['type'][$key];  

       if(gw_num($file_size) > 2097152){
        $errors[]='File size must be less than 2 MB';
        }   
        
$sql = "INSERT INTO tbl_add_rent_img(img_up,r_email) values('$file_name','$_POST[txtREmail]')";

mysql_query($sql,$link);
 $sql_u= "UPDATE tbl_add_rent_img INNER JOIN tbl_add_rent
    ON tbl_add_rent_img.r_email = tbl_add_rent.r_email
SET tbl_add_rent_img.rid = tbl_add_rent.rid";
 
        mysql_query($sql_u,$link);

        $desired_dir="../uploads/";
        if(empty($errors)==true){
            if(is_dir($desired_dir)==false){
                mkdir("$desired_dir", 0700);    // Create directory if it does not exist
            }
            if(is_dir("$desired_dir/".$file_name)==false){
                move_uploaded_file($file_tmp,"../uploads/".$file_name);
            }else{                  //rename the file if another one exist
                $new_dir="../uploads/".$file_name.time();
                 rename($file_tmp,$new_dir) ;       
            }
            mysql_query($query);      
        }else{
                print_r($errors);
        }  
    }
}


		$pass_date = str_replace('/', '-', $_POST['txtRentedPassportExpire']);
		$txtRentedPassportExpire = gw_date('Y-m-d', gw_strtotime($pass_date));
		
		$visa_date = str_replace('/', '-', $_POST['txtRentedVisaExpire']);
		$txtRentedVisaExpire = gw_date('Y-m-d', gw_strtotime($visa_date));

		$nid_date = str_replace('/', '-', $_POST['txtNIDExpire']);
		$txtNIDExpire = gw_date('Y-m-d', gw_strtotime($nid_date));

		$sql = "UPDATE `tbl_add_rent` SET `r_full_name`='".$_POST['txtFName']."',`r_email`='".$_POST['txtREmail']."',`r_contact`='".$_POST['txtRContact']."',`r_address`='".$_POST['txtRAddress']."',`r_emp`='".$_POST['txtEMP']."',`r_ecn`='".$_POST['txtECN']."',`r_ee`='".$_POST['txtEE']."',`r_passport`='".$_POST['txtPassport']."',`r_visa`='".$_POST['txtRentedVISA']."',`r_notes`='".($_POST['txtRentedNOTES']?:"")."',`r_date`='".$_POST['txtRDate']."',`r_month`='".$_POST['ddlMonth']."',`r_status`='".$r_status."',`image`='".$image_url."',`r_password`='".$_POST['txtPassword']."',`branch_id`='".$_SESSION['objLogin']['branch_id']."',`r_reference`='".$_POST['txtRentedREFERENCE']."',`r_floor_no`='".$_POST['ddlFloorNo']."',`r_tel`='".$_POST['txtTel']."',`r_contact_no`='".$_POST['txtRContactNo']."',`r_passport_expire`='".$txtRentedPassportExpire."',`r_visa_expire`='".$txtRentedVisaExpire."',`r_nid`='".$_POST['txtNID']."',`r_nid_expire`='".$txtNIDExpire."',`blood_group`='".$_POST['blood_group']."',`r_nationality`='".$_POST['txtnationality']."',`r_fax`='".$_POST['txtfax']."' WHERE rid='".$_GET['id']."'";

		
if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		redirectTo(WEB_URL . 'rent/rentlist.php?m=up');

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
		///////////////////////////////////////////
		redirectTo(WEB_URL . 'rent/rentlist.php?m=up');
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_rent where rid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$r_full_name = $row['r_full_name'];
		$r_name = $row['r_name'];
		$rm_name = $row['rm_name'];
		$rl_name = $row['rl_name'];
		$r_email = $row['r_email'];
		$r_contact = $row['r_contact'];
		$r_address = $row['r_address'];
		$r_emp = $row['r_emp'];
		$r_ecn = $row['r_ecn'];
		$r_ee = $row['r_ee'];
		$r_nid = $row['r_nid'];
		$r_visa = $row['r_visa'];
		$r_passport = $row['r_passport'];
		$r_notes = $row['r_notes'];
		$r_dependence = $row['r_dependence'];
		//$r_file_name = $row['r_file_name'];
		$r_reference = $row['r_reference'];
		$r_floor_no = $row['r_floor_no'];
		$r_unit_no = $row['r_unit_no'];
		$r_advance = $row['r_advance'];
		$r_rent_pm = $row['r_rent_pm'];
		$r_month = $row['r_month'];
		$r_date = $row['r_date'];
		$r_status = $row['r_status'];
		$r_password = $row['r_password'];
		$r_tel = $row['r_tel'];
		$r_contact_no = $row['r_contact_no'];
		$r_passport_expire = gw_date('d/m/Y',gw_strtotime($row['r_passport_expire']));
		$r_visa_expire = gw_date('d/m/Y',gw_strtotime($row['r_visa_expire']));
		$r_nid = $row['r_nid'];
		$r_nid_expire = gw_date('d/m/Y',gw_strtotime($row['r_nid_expire']));
		$blood_group = $row['blood_group'];
		$nationality =  $row['r_nationality'];
		$fax = $row['r_fax'];
		
		if($row['image'] != ''){
			$image_rnt = WEB_URL . 'img/upload/' . $row['image'];
			$img_track = $row['image'];
		}
		$hdnid = $_GET['id'];
		$title = $_data['update_rent'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "rent/addrent.php?id=".$_GET['id'];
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

<style>
input[type=file] {
    position: inherit;
    font-size: 15px;
    text-align: right;
    opacity: 1;
    outline: none;
    background: white;
    cursor: inherit;
    display: block;
}
</style>
<section class="content-header">
  <h1><?php echo $_data['add_new_renter'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['add_new_renter_breadcam'];?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent/rentlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_renter_entry_form'];?></h3>
      </div>
      <!--<form onSubmit="return validateMe();" action="<?php //echo $form_url; ?>" method="post" enctype="multipart/form-data">-->
	  <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          
		  <!--<div class="form-group">
            <label for="txtRName"><span class="errorStar">*</span>First Name :</label>
            <input type="text" name="txtRName" value="<?php //echo $r_name;?>" id="txtRName" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="txtRMName"><span class="errorStar">*</span>Middle Name :</label>
            <input type="text" name="txtRMName" value="<?php //echo $rm_name;?>" id="txtRMName" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="txtRlName"><span class="errorStar">*</span>Last Name :</label>
            <input type="text" name="txtRLName" value="<?php //echo $rl_name;?>" id="txtRLName" class="form-control" required="required" />
          </div>-->
		  
		  <div class="form-group">
            <label for="txtFName"><span class="errorStar">*</span>Full Name :</label>
            <input type="text" name="txtFName" value="<?php echo $r_full_name;?>" id="txtFName" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="txtREmail"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_2'];?> :</label>
            <input type="text" name="txtREmail" value="<?php echo $r_email;?>" id="txtREmail" class="form-control" required="required"/>
          </div>
          <div class="form-group">
            <label for="txtPassword"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_3'];?> :</label>
            <input type="password" name="txtPassword" autocomplete="new-password" value="<?php echo $r_password;?>" id="txtPassword" class="form-control" required="required" />
          </div>
          
		  <div class="form-group">
            <label for="txtTel"><span class="errorStar">*</span>Tel :</label>
            <input type="text" name="txtTel" value="<?php echo $r_tel;?>" id="txtTel" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRContact"><span class="errorStar">*</span>Emergency Contact :</label>
            <input type="text" name="txtRContact" value="<?php echo $r_contact;?>" id="txtRContact" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRContactNo"><span class="errorStar">*</span>Emergency Contact Number :</label>
            <input type="text" name="txtRContactNo" value="<?php echo $r_contact_no;?>" id="txtRContactNo" class="form-control" required="required" />
          </div>
          
		  <div class="form-group">
            <label for="txtRAddress"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_5'];?> :</label>
            <textarea name="txtRAddress" id="txtRAddress" class="qq form-control" required="required"><?php echo $r_address;?></textarea>
          </div>

          <div class="form-group">
            <label for="txtEMP"><span class="errorStar">*</span><?php echo 'Company ';?> :</label>
            <input type="text" name="txtEMP" value="<?php echo $r_emp;?>" id="txtEMP" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="txtECN"><span class="errorStar">*</span><?php echo 'Company Contact Number';?> :</label>
            <input type="text" name="txtECN" value="<?php echo $r_ecn;?>" id="txtECN" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="txtEE"><span class="errorStar">*</span><?php echo 'Company Email';?> :</label>
            <input type="text" name="txtEE" value="<?php echo $r_ee;?>" id="txtEE" class="form-control" required="required" />
          </div>


          <div class="form-group">
            <label for="txtPassport"><span class="errorStar">*</span><?php echo 'Passport No/ ID Number';?> :</label>
            <input type="text" name="txtPassport" value="<?php echo $r_passport;?>" id="txtPassport" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRentedPassportExpire"><span class="errorStar">*</span>Passport Expiry Date :</label>
            <input type="text" name="txtRentedPassportExpire" value="<?php echo $r_passport_expire;?>" id="txtRentedPassportExpire" class="form-control datepicker" required="required" />
          </div>
		  
          <div class="form-group">
            <label for="txtRentedVISA"><span class="errorStar">*</span><?php echo 'VISA';?> :</label>
            <input type="text" name="txtRentedVISA" value="<?php echo $r_visa;?>" id="txtRentedVISA" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRentedVisaExpire"><span class="errorStar">*</span>Visa Expiry Date :</label>
            <input type="text" name="txtRentedVisaExpire" value="<?php echo $r_visa_expire;?>" id="txtRentedVisaExpire" class="form-control datepicker" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtNID"><span class="errorStar">*</span>NID :</label>
            <input type="text" name="txtNID" value="<?php echo $r_nid;?>" id="txtNID" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtNIDExpire"><span class="errorStar">*</span>NID Expire Date :</label>
            <input type="text" name="txtNIDExpire" value="<?php echo $r_nid_expire;?>" id="txtNIDExpire" class="form-control datepicker" required="required" />
          </div>
		  
          <div class="form-group">
            <label for="txtRentedNOTES"><?php echo 'NOTES';?> :</label>
            <input type="text" name="txtRentedNOTES" value="<?php echo $r_notes;?>" id="txtRentedNOTES" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Reference';?> :</label>
            <input type="text" name="txtRentedREFERENCE" value="<?php echo $r_reference;?>" id="txtRentedREFERENCE" class="form-control" required="required" />
          </div>



          <div class="form-group">
            <label for="ddlFloorNo"><span class="errorStar">*</span>Agency :</label>
            <select onchange="getUnit(this.value)" name="ddlFloorNo" id="ddlFloorNo" class="form-control" required="required">
              <option value="">--<?php echo 'Agency';?>--</option>
              <?php 
				  	$result_floor = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
					while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if(gw_eq($r_floor_no , $row_floor['fid'])){echo 'selected';}?> value="<?php echo $row_floor['fid'];?>"><?php echo $row_floor['floor_no'];?></option>
              <?php } ?>
            </select>
          </div>
         
         
          <div class="form-group">
        
              <label for="ddlMonth"><span class="errorStar">*</span>Sex :</label>
              <select name="ddlMonth" id="ddlMonth" class="form-control" required="required">
                <option value="">--Sex--</option>
                <?php 
				  	$result_unit = mysql_query("SELECT * FROM tbl_add_sex where m_id in (1,2) order by m_id ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
                <option <?php if(gw_eq($r_month , $row_unit['m_id'])){echo 'selected';}?> value="<?php echo $row_unit['m_id'];?>"><?php echo $row_unit['month_name'];?></option>
                <?php } ?>
              </select>
        </div>
           
		 <div class="form-group">
            <label for="blood_group">Blood Group :</label>
            <input type="text" name="blood_group" value="<?php echo $blood_group;?>" id="blood_group" class="form-control" />
          </div>
		   <div class="form-group">
            <label for="txtnationality">Nationality :</label>
            <input type="text" name="txtnationality" value="<?php echo $nationality;?>" id="txtnationality" class="form-control" />
          </div>
		   <div class="form-group">
            <label for="txtfax">Fax :</label>
            <input type="text" name="txtfax" value="<?php echo $fax;?>" id="txtfax" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="chkRStaus"><?php echo $_data['add_new_form_field_text_14'];?> :</label>
            &nbsp;&nbsp;<br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo $_data['add_new_form_field_text_16'];} else{echo 'Click to Inactive';}?>
          </div>
          
          <div class="clearfix"></div>

          <div class="form-group">
            <label for="txtRDate"><span class="errorStar">*</span><?php echo 'Date Of Birth';?> :</label>
            <input type="text" name="txtRDate" value="<?php echo $r_date;?>" id="txtRDate" class="form-control datepicker" required="required"/>
          </div>


<?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>
     <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Document(Attach Pdf/document) <b class="errorStar kks">** Please download previously added files and reupload by choose file button to keep it else upload some other files to replace previously added file</b>';?> : </label>
     <?php
$ridd = $_GET['id'];
$result2 = mysql_query("SELECT * FROM tbl_add_rent_img where rid=$ridd");
while($row2 = mysql_fetch_array($result2)){ ?>
<div id="filediv" class="arrs"><input name="file[]" value="<?php echo WEB_URL; ?>uploads/<?php echo $row2['img_up'] ?>" type="file" id="file" /></div>
           
                    
      <?php   
echo '<a class="maxi" href="../uploads/'.$row2['img_up'].'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>'.'&nbsp;';
}  ?>
  <input type="button" id="add_more" class="upload iq" value="Add More Files"/>  
    
  <?php   } else { ?>
  
  
          <div class="form-group">
            <label for="txtRentedREFERENCE"><span class="errorStar kks">*</span><?php echo 'Document(Attach Pdf/document)';?> : </label>

<div id="filediv" class="arra"><input name="file[]" type="file" id="file" required="required"/></div>

           
                    <input type="button" id="add_more" class="upload" value="Add More Files"/>

          </div>
  
  <?php }?>




          <div class="form-group fars">
            <label for="Prsnttxtarea"><?php echo $_data['add_new_form_field_text_15'];?> :</label>
            <img class="form-control" required="required" src="<?php echo $image_rnt; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
        <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
          <div class="form-group buttonrightclass">
          <input type="submit" value="<?php echo $button_text; ?>" name="submit" id="upload" class="upload ouis"/>
          <!--  <input type="submit" name="submit" class="btn btn-primary" value="<?php echo $button_text; ?>"/>  -->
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
    </section>

<?php

if(isset($_FILES['file'])){
    $errors= array();
  foreach($_FILES['file']['tmp_name'] as $key => $tmp_name ){
    $file_name = $key.$_FILES['file']['name'][$key];
    $file_size =$_FILES['file']['size'][$key];
    $file_tmp =$_FILES['file']['tmp_name'][$key];
    $file_type=$_FILES['file']['type'][$key];  

       if(gw_num($file_size) > 2097152){
        $errors[]='File size must be less than 2 MB';
        }   
        
$sql = "INSERT INTO tbl_add_rent_img(img_up,r_email) values('$file_name','$_POST[txtREmail]')";

mysql_query($sql,$link);
 $sql_u= "UPDATE tbl_add_rent_img INNER JOIN tbl_add_rent
    ON tbl_add_rent_img.r_email = tbl_add_rent.r_email
SET tbl_add_rent_img.rid = tbl_add_rent.rid";
 
        mysql_query($sql_u,$link);

        $desired_dir="../uploads/";
        if(empty($errors)==true){
            if(is_dir($desired_dir)==false){
                mkdir("$desired_dir", 0700);    // Create directory if it does not exist
            }
            if(is_dir("$desired_dir/".$file_name)==false){
                move_uploaded_file($file_tmp,"../uploads/".$file_name);
            }else{                  //rename the file if another one exist
                $new_dir="../uploads/".$file_name.time();
                 rename($file_tmp,$new_dir) ;       
            }
            mysql_query($query);      
        }else{
                print_r($errors);
        }  
    }
}

?>


<!-- /.row -->


 
<?php include('../footer.php'); ?>

<style>
input[type=file] {
    font-size: 10px;
    }
td>input[type="text"] {
    max-width: 150px;
}

.bs input[type="text"] {width:50px;}

.bs select{width:50px;}



</style>

 <script>
$('.add_new2').click(function(){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   if ($('.add_new2').length<10){
   $(this).closest('tr').after(row);
   $('input[type="button"]', row).removeClass('add_new').addClass('RemoveRow').val('Remove item');
}
else {
  alert('maximum limit is 10');
}
});

$('table').on('click', '.RemoveRow', function(){
  $(this).closest('tr').remove();
});
  </script>