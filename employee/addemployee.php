<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_employee.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$e_name = '';
$e_email = '';
$e_contact = '';
$e_pre_address = '';
$e_per_address = '';
$e_nid = '';
$e_designation = 0;
$e_date = '';
$ending_date = '';
$e_status = 0;
$e_password = '';
$branch_id = '';
$title = $_data['add_new_employee'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_employee_successfully'];
$form_url = WEB_URL . "employee/addemployee.php";
$id="";
$hdnid="0";
$image_emp = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if(isset($_POST['txtEmpName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Management'",$link);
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
	$e_password = $_POST['txtPassword'];
	$image_url = uploadImage();
	if(isset($_POST['chkEmpStaus'])){
			$e_status = 1;
	}


	// $sql = "INSERT INTO tbl_add_employee(e_name,e_email, e_contact, e_pre_address,e_per_address,e_nid,e_designation,e_date,ending_date,e_password,e_status,image) values('$_POST[txtEmpName]','$_POST[txtEmpEmail]','$_POST[txtEmpContact]','$_POST[txtEmpPreAddress]','$_POST[txtEmpPerAddress]','$_POST[txtEmpNID]','$_POST[ddlMemberType]','$_POST[txtEmpDate]','$_POST[txtEndingDate]','$e_password','$e_status','$image_url')";
	$sql = "INSERT INTO tbl_add_employee(e_name,e_email, e_contact, e_pre_address,e_per_address,e_nid,e_date,ending_date,e_password,e_status,image) values('$_POST[txtEmpName]','$_POST[txtEmpEmail]','$_POST[txtEmpContact]','$_POST[txtEmpPreAddress]','$_POST[txtEmpPerAddress]','$_POST[txtEmpNID]','$_POST[txtEmpDate]','$_POST[txtEndingDate]','$e_password','$e_status','$image_url')";
	// echo $sql;die();
	mysql_query($sql,$link);
	 $last_id = mysql_insert_id();
		if(isset($_FILES['file'])){
		$files	=	$_FILES['file'];
		add_attachments($files, 'employee', $last_id, '../uploads/employee/', $link, 1);
	}
	mysql_close($link);
	redirectTo(WEB_URL . 'employee/employeelist.php?m=add');
	
} else{
	$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Management'",$link);
	if(gw_num($_SESSION['login_type']) != 5) {
	  if($accs_row = mysql_fetch_array($accs_qry)){
	    // print_r($accs_row);die();
	    if(gw_num($accs_row['edit']) == 1) {      
	    } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
	    }
	  } else {
          redirectTo(WEB_URL . "dashboard.php?ad=acd");
	  }
	}

	$image_url = uploadImage();
	if($image_url == ''){
		$image_url = $_POST['img_exist'];
	}
	if(isset($_POST['chkEmpStaus'])){
			$e_status = 1;
	}
	if(isset($_FILES['file'])){
		$files	=	$_FILES['file'];
		add_attachments($files, 'employee', $_GET['id'], '../uploads/employee/', $link, 1);
	}
	// $sql = "UPDATE `tbl_add_employee` SET `e_name`='".$_POST['txtEmpName']."',`e_email`='".$_POST['txtEmpEmail']."',`e_password`='".$_POST['txtPassword']."',`e_contact`='".$_POST['txtEmpContact']."',`e_pre_address`='".$_POST['txtEmpPreAddress']."',`e_per_address`='".$_POST['txtEmpPerAddress']."',`e_nid`='".$_POST['txtEmpNID']."',`e_designation`='".$_POST['ddlMemberType']."',`e_date`='".$_POST['txtEmpDate']."',`ending_date`='".$_POST['txtEndingDate']."',`e_status`='".$e_status."',`image`='".$image_url."' WHERE eid='".$_GET['id']."'";
	$sql = "UPDATE `tbl_add_employee` SET `e_name`='".$_POST['txtEmpName']."',`e_email`='".$_POST['txtEmpEmail']."',`e_password`='".$_POST['txtPassword']."',`e_contact`='".$_POST['txtEmpContact']."',`e_pre_address`='".$_POST['txtEmpPreAddress']."',`e_per_address`='".$_POST['txtEmpPerAddress']."',`e_nid`='".$_POST['txtEmpNID']."',`e_date`='".$_POST['txtEmpDate']."',`ending_date`='".$_POST['txtEndingDate']."',`e_status`='".$e_status."',`image`='".$image_url."' WHERE eid='".$_GET['id']."'";
	mysql_query($sql,$link);
        redirectTo(WEB_URL . 'employee/employeelist.php?m=up');
}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_employee where eid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		
		$e_name = $row['e_name'];
		$e_email = $row['e_email'];
		$e_contact = $row['e_contact'];
		$e_pre_address = $row['e_pre_address'];
		$e_per_address = $row['e_per_address'];
		$e_nid = $row['e_nid'];
		$e_designation = $row['e_designation'];
		$e_date = $row['e_date'];
		$ending_date = $row['ending_date'];
		$e_status = $row['e_status'];
		$e_password = $row['e_password'];
		if($row['image'] != ''){
			$image_emp = WEB_URL . 'img/upload/' . $row['image'];
			$img_track = $row['image'];
		}
		$hdnid = $_GET['id'];
		$title = $_data['update_employee'];
		$button_text =$_data['update_button_text'];
		$successful_msg="Update Employee Successfully";
		$form_url = WEB_URL . "employee/addemployee.php?id=".$_GET['id'];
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
	

	//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0) {
	
	//$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

	//mysql_query($sql_d,$link);
    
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
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>/dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_employee_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['add_new_employee_breadcam'];?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>employee/employeelist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_employee_entry_form'];?></h3>
      </div>
      <form  action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtEmpName"><?php echo $_data['add_new_form_field_text_1'];?> <span style="color:red;">*</span> :</label>
            <input type="text" name="txtEmpName" value="<?php echo $e_name;?>" id="txtEmpName" class="form-control" required="required" />
          </div>
          <div class="form-group">
            <label for="txtEmpEmail"><?php echo $_data['add_new_form_field_text_2'];?> <span style="color:red;">*</span> :</label>
            <input type="email" name="txtEmpEmail" value="<?php echo $e_email;?>" id="txtEmpEmail" class="form-control" required="required" />
          </div>
          <div class="form-group">
            <label for="txtPassword"><?php echo $_data['add_new_form_field_text_3'];?> <span style="color:red;">*</span> :</label>
            <input type="password" name="txtPassword" value="<?php echo $e_password;?>" id="txtPassword" class="form-control" required="required" />
          </div>
          <div class="form-group">
            <label for="txtEmpContact"><?php echo $_data['add_new_form_field_text_4'];?> <span style="color:red;">*</span> :</label>
            <input type="number" name="txtEmpContact" value="<?php echo $e_contact;?>" id="txtEmpContact" class="form-control" required="required" />
          </div>
          <!--<div class="form-group" style="display:none">-->
          <!--  <label for="txtEmpPreAddress"><?php //echo $_data['add_new_form_field_text_5'];?> <span style="color:red;">*</span> :</label>-->
          <!--  <textarea name="txtEmpPreAddress" id="txtEmpPreAddress" class="form-control" required="required"><?php //echo $e_pre_address;?></textarea>-->
          <!--</div>-->
          <!--<div class="form-group formrel" style="display:none">-->
          <!--  <label for="txtEmpPerAddress"><?php //echo $_data['add_new_form_field_text_6'];?><span style="color:red;">*</span> : <input id="sameadd" name="sameadd" type="checkbox" value="Sameadd" onchange="CopyAdd();"/>Check  Same as Present Address</label>-->
			 
          <!--  <textarea name="txtEmpPerAddress" id="txtEmpPerAddress" class="form-control" required="required"><?php //echo $e_per_address;?></textarea>-->
          <!--</div>-->
          <!--<div class="form-group" style="display:none">-->
          <!--  <label for="txtEmpNID"><?php //echo $_data['add_new_form_field_text_7'];?> <span style="color:red;">*</span> :</label>-->
          <!--    <select name="txtEmpNID" id="txtEmpNID" class="form-control" required="required">-->
          <!--    <option value="">--Select--</option>-->
          
          <!--    <option value="passport" <?php //if($e_nid == "passport"){echo 'selected';}?>>Passport</option>-->
          <!--    <option value="drivinglicense" <?php //if($e_nid == "drivinglicense"){echo 'selected';}?>>Driving License</option>-->
             
          <!--  </select>-->

          <!--</div>-->
          <!-- <div class="form-group">
            <label for="ddlMemberType"><?php echo 'Employee Position';?> <span style="color:red;">*</span> :</label>
            <select name="ddlMemberType" id="ddlMemberType" class="form-control" required="required">
              <option value="">--<?php echo $_data['add_new_form_field_text_15'];?>--</option>
              <?php 
				  	$result_type = mysql_query("SELECT * FROM tbl_add_member_type order by member_id ASC",$link);
					while($row_type = mysql_fetch_array($result_type)){
				  ?>
              <option <?php if(gw_eq($e_designation , $row_type['member_id'])){echo 'selected';}?> value="<?php echo $row_type['member_id'];?>"><?php echo $row_type['member_type'];?></option>
              <?php }?>
            </select>
          </div> -->
          <div class="form-group">
            <label for="txtEmpDate">Date of Joining <span style="color:red;">*</span> :</label>
            <input type="text" name="txtEmpDate" value="<?php echo $e_date;?>" id="txtEmpDate" class="form-control datepicker" required="required"/>
          </div>
          <div class="form-group">
            <label for="txtEndingDate">Date of Ending :</label>
            <input type="text" name="txtEndingDate" value="<?php echo $ending_date;?>" id="txtEndingDate" class="form-control datepicker" />
          </div>
          <div class="form-group">
            <label for="chkRStaus"><?php echo $_data['add_new_form_field_text_11'];?> :</label>
            &nbsp;&nbsp; <br>
            <input type="checkbox" name="chkEmpStaus" id="chkEmpStaus" <?php if($e_status == '1'){echo 'checked';}?> value="<?php echo $e_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($e_status == '1'){echo $_data['add_new_form_field_text_12'];} else{echo 'Click to Inactive';}?>
          </div>
          
             <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>
				 <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Document(Attach Pdf/document) <b class="errorStar kks">** Please download previously added files and reupload by choose file button to keep it else upload some other files to replace previously added file</b>';?> : </label>
               <table width="791" class="table table-striped tablcss ">
   
      <tr>

           <?php
           
	$related_id = $_GET['id'];
			$result2 = mysql_query("SELECT *,id as attachid FROM tbl_attachments where related_type='employee' AND related_id=$related_id AND status = 1");
     	while($row2 = mysql_fetch_array($result2)){ ?>
        <td>
          
           <?php   
        echo '<a class="maxi" href="../uploads/employee/'.$row2['attachment_name'].'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>'.'&nbsp;';

					echo '<a id="'.$row2['id'].'" href="#" class="trash">Delete</a>'.'&nbsp;';
            ?>
        </td>
        <?php  }  ?>
      </tr>
    
  </table>
   <input type="button" id="add_more" class="upload iq" value="Add More Files"/>  
   <?php   } else { ?>
			  
			  
					  <div class="form-group">
						<label for="txtRentedREFERENCE"><?php echo 'Document(Attach Pdf/document)';?> : </label>

			<div id="filediv" class="arra"><input name="file[]" type="file" id="file" /></div>

					   
								<input type="button" id="add_more" class="upload" value="Add More Files"/>

					  </div>
			  
			<?php }?>
			
			
			<div class="form-group clear">
            <label for="Prsnttxtarea"><?php echo $_data['add_new_form_field_text_14'];?> :</label>
            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
        <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
            
           
          <div class="form-group buttonrightclass">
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

	 
	function CopyAdd() {
  
  var cb1 = document.getElementById('sameadd');

    var a1 = document.getElementById('txtEmpPreAddress');
  var al1 = document.getElementById('txtEmpPerAddress');
  if (cb1.checked) {
    al1.value = a1.value;
  } else {
    al1.value = '';
  }
}


$(function(){
        $('.trash').click(function(){
            var del_id= $(this).attr('id');
            
          // var ownid= $("#hdn").val()
          //  var $ele = $(this).parent().parent();
           // var el = this;
           var iAnswer = confirm("Are you sure you want to delete this Unit ?");
    if(iAnswer){
            $.ajax({
                type:'POST',
                url:'../owner/delete_attachment.php?id='+del_id,
                data:del_id,
                success: function(data){
                    location.reload();
                    }

                })
          }
            })
    });
function validateMe(){
	if($("#txtEmpName").val() == ''){
		alert("Employee Name Required !!!");
		$("#txtEmpName").focus();
		return false;
	}
	else if($("#txtEmpEmail").val() == ''){
		alert("Email Required !!!");
		$("#txtEmpEmail").focus();
		return false;
	}
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
		return false;
	}
	else if($("#txtEmpContact").val() == ''){
		alert("Contact Number Required !!!");
		$("#txtEmpContact").focus();
		return false;
	}
	//else if($("#txtEmpPreAddress").val() == ''){
	//	alert("Present Address Required !!!");
	//	$("#txtEmpPreAddress").focus();
	//	return false;
	//}
	//else if($("#txtEmpPerAddress").val() == ''){
		//alert("Permanent Address Required !!!");
		//$("#txtEmpPerAddress").focus();
	//	return false;
//	}
//	else if($("#txtEmpNID").val() == ''){
	//	alert("NID Required !!!");
	//	$("#txtEmpNID").focus();
	//	return false;
	//}
	else if($("#ddlMemberType").val() == ''){
		alert("Designation Required !!!");
		$("#ddlMemberType").focus();
		return false;
	}
	else if($("#txtEmpDate").val() == ''){
		alert("Joining Date Required !!!");
		$("#txtEmpDate").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>
<?php include('../footer.php'); ?>
