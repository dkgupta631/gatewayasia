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
$r_date = '';

$r_month = '';
$r_password = '';
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent/add-dependencies.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$r_tel = $r_passport_expire = $r_visa_expire = '';

if(isset($_POST['name_d'])){

$d_name = $_POST['name_d'];
$d_contact = $_POST['contact_d'];
$d_email = $_POST['email_d'];
$d_gender = $_POST['gender_d'];
$d_blood = $_POST['blood_d'];
$d_visa = $_POST['visa_d'];
$d_passport = $_POST['passport_d'];
$d_relation = $_POST['relation_d'];
$r_tel = $_POST['txtTel'];

$d_nationality = $_POST['txtnationality'];
//$d_dob = $_POST['txtdob'];
$d_company = $_POST['txtcompany'];
$d_fax = $_POST['txtfax']?:"";




    
		  
$pass_date = str_replace('/', '-', $_POST['txtRentedPassportExpire']);
$txtRentedPassportExpire = gw_date('Y-m-d', gw_strtotime($pass_date));
		
$visa_date = str_replace('/', '-', $_POST['txtRentedVisaExpire']);
$txtRentedVisaExpire = gw_date('Y-m-d', gw_strtotime($visa_date));

$d_date = str_replace('/', '-', $_POST['txtdob']);
$d_dob = gw_date('Y-m-d', gw_strtotime($d_date));



	   $ridd = $_POST['hdn'];
		$image_url = uploadImage();
		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}
		$sql = "INSERT INTO tbl_add_rent_dependencies(d_img,rid,d_name,d_contact,d_email,d_gender,d_blood,d_visa,d_pass,d_relation,d_tel,d_passport_expire,d_visa_expire,d_nationality,d_dob,d_company,d_fax) values('$image_url','$ridd','$d_name','$d_contact','$d_email','$d_gender','$d_blood','$d_visa','$d_passport','$d_relation','$r_tel','$txtRentedPassportExpire','$txtRentedVisaExpire','$d_nationality','$d_dob','$d_company','$d_fax')";

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
// echo 'Data Added Succesfully';
$last_id = mysql_insert_id();
//upload attachments
	if(isset($_FILES['file'])){
		$files	=	$_FILES['file'];
		add_attachments($files, 'rent_dependencies', $last_id, '../uploads/rent_dependencies/', $link, 1);
	}

redirectTo(WEB_URL . "rent/viewdependencies.php?m=add&id=".$ridd);

} 
		else {
			//print_r($sql);
			die(mysql_error());
		}
  
	
}

//for image upload
function uploadImage(){
	if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
	  $filename = basename($_FILES['uploaded_file']['name']);
	  $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
	  if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
	  	$temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
	  	$newfilename = NewGuid() . '.' .gw_end($temp);
		move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/uploads/' . $newfilename);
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

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0) {
	
	$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

	mysql_query($sql_d,$link);
    
	$errors= array();
	foreach($files['tmp_name'] as $key => $tmp_name ){
		$file_name 	= 	$key.$files['name'][$key];
		$file_size 	=	$files['size'][$key];
		$file_tmp 	=	$files['tmp_name'][$key];
		$file_type	=	$files['type'][$key];

		if(gw_num($file_size) > 2097152){
			$errors[]='File size must be less than 2 MB';
		}   
				
		$sql = "INSERT INTO tbl_attachments(attachment_name,related_type,related_id,status) values('$file_name','$related_type', '$related_id', '$status')";

		mysql_query($sql,$link);

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				 rename($file_tmp,$new_dir) ;       
			}
			mysql_query($query);      
		}else{
			print_r($errors);
		}  
	}
}		
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Add Dependence';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
    <li class="active"><?php echo 'Add Dependence';?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent/viewdependencies.php?id=<?php echo $_GET['id']; ?>" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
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
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
        
      
        


<?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>

 <div class="form-group">
            <label for="name_d"><span class="errorStar">*</span>Name :</label>
            <input type="text" name="name_d" class="form-control" required="required" />
          </div>

<div class="form-group">
            <label for="contact_d"><span class="errorStar">*</span>Contact :</label>
            <input type="text" name="contact_d" class="form-control" required="required" />
          </div>

           <div class="form-group">
            <label for="email_d"><span class="errorStar">*</span>Email :</label>
            <input type="text" name="email_d" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtTel"><span class="errorStar">*</span>Tel :</label>
            <input type="text" name="txtTel" id="txtTel" class="form-control" required="required" />
          </div>

 <div class="form-group">
            <label for="gender_d"><span class="errorStar">*</span>Gender :</label>
            <select name="gender_d"  class="form-control" required="required">
                <option value="">--Sex--</option>
                <?php 
				  	$result_unit = mysql_query("SELECT * FROM tbl_add_sex where m_id in (1,2) order by m_id ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
                <option <?php if(gw_eq($r_month , $row_unit['m_id'])){echo 'selected';}?> value="<?php echo $row_unit['month_name'];?>"><?php echo $row_unit['month_name'];?></option>
                <?php } ?>
              </select>
     
          </div>
          <div class="form-group">
            <label for="blood_d"><span class="errorStar">*</span>Blood Group :</label>
            <input type="text" name="blood_d" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="passport_d"><span class="errorStar">*</span>Passport :</label>
            <input type="text" name="passport_d" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRentedPassportExpire"><span class="errorStar">*</span>Passport Expiry Date :</label>
            <input type="text" name="txtRentedPassportExpire" value="<?php echo $r_passport_expire;?>" id="txtRentedPassportExpire" class="form-control datepicker" required="required" />
          </div>

          <div class="form-group">
            <label for="visa_d"><span class="errorStar">*</span>Visa :</label>
            <input type="text" name="visa_d" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRentedVisaExpire"><span class="errorStar">*</span>Visa Expiry Date :</label>
            <input type="text" name="txtRentedVisaExpire" value="<?php echo $r_visa_expire;?>" id="txtRentedVisaExpire" class="form-control datepicker" required="required" />
          </div>

          <div class="form-group">
            <label for="relation_d"><span class="errorStar">*</span>Relation :</label>
            <input type="text" name="relation_d" class="form-control" required="required" />
          </div>
		      <div class="form-group">
            <label for="txtnationality"><span class="errorStar">*</span>Nationality :</label>
            <input type="text" name="txtnationality" class="form-control" required="required" />
          </div>
		   <div class="form-group">
            <label for="txtdob"><span class="errorStar">*</span>Date of Birth :</label>
            <input type="text" name="txtdob" value="<?php //echo $r_visa_expire;?>" id="txtdob" class="form-control datepicker" required="required" />
          </div>
		  <div class="form-group">
            <label for="txtcompany"><span class="errorStar">*</span>Company :</label>
            <input type="text" name="txtcompany" class="form-control" required="required" />
          </div>
		  <div class="form-group">
            <label for="txtfax">Fax :</label>
            <input type="text" name="txtfax" class="form-control"/>
          </div>


 <?php  } ?>

          <div class="form-group">
            <label for="chkRStaus"><?php echo $_data['add_new_form_field_text_14'];?> :</label>
            &nbsp;&nbsp;<br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo $_data['add_new_form_field_text_16'];} else{echo 'Click to Inactive';}?>
          </div>

            <div class="form-group clear">
            <label for="Prsnttxtarea"><?php echo $_data['add_new_form_field_text_15'];?> :</label>
            <img class="form-control" required="required" src="<?php echo $image_rnt; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
        <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
          
		  <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>
				 <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Document(Attach Pdf/document) <b class="errorStar kks">** Please download previously added files and reupload by choose file button to keep it else upload some other files to replace previously added file</b>';?> : </label>
				 <?php
			$related_id = $_GET['id'];
			$result2 = mysql_query("SELECT * FROM tbl_attachments where related_type='rent_dependencies' AND related_id=$related_id AND status = 1");
			while($row2 = mysql_fetch_array($result2)){ ?>
			<div id="filediv" class="arrs"><input name="file[]" value="<?php echo WEB_URL; ?>uploads/rent_dependencies<?php echo $row2['attachment_name'] ?>" type="file" id="file" required="required"/></div>
					   
				  <?php   
				echo '<a class="maxi" href="../uploads/rent_dependencies/'.$row2['attachment_name'].'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>'.'&nbsp;';
			}  ?>
			  <input type="button" id="add_more" class="upload iq" value="Add More Files"/>  
				
			  <?php   } else { ?>
			  
			  
					  <div class="form-group">
						<label for="txtRentedREFERENCE"><span class="errorStar kks">*</span><?php echo 'Document(Attach Pdf/document)';?> : </label>

			<div id="filediv" class="arra"><input name="file[]" type="file" id="file" required="required"/></div>

					   
								<input type="button" id="add_more" class="upload" value="Add More Files"/>

					  </div>
			  
			<?php }?>
		  
          <div class="form-group buttonrightclass">
          <input type="submit" value="<?php echo $button_text; ?>" name="submit" id="upload" class="upload ouis ppp"/>
          <!--  <input type="submit" name="submit" class="btn btn-primary" value="<?php echo $button_text; ?>"/>  -->
          </div>
        </div>
        <input type="hidden" value="<?php echo $_GET['id']; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div></section>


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


 
<?php include('../footer.php'); ?>
