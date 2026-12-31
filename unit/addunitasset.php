<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_unit.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$title = '';

$unit_id = (isset($_GET['unit_id']) && $_GET['unit_id'] != '') ? $_GET['unit_id'] : 0;
$asset_name = '';
$asset_desc = '';
$asset_type = '';
$asset_sl_no = '';
$asset_location = '';
$asset_value = '';
$asset_condition = '';
$asset_pictures = '';

$form_url = WEB_URL . "unit/addunitasset.php";
$id="";
$hdnid="0";

if(isset($_POST['asset_name'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$sql = "INSERT INTO `tbl_add_unit_assets`(unit_id,asset_name,asset_desc,asset_type,asset_sl_no,asset_location,asset_value,asset_condition) values('$_POST[unit_id]','$_POST[asset_name]','$_POST[asset_desc]','$_POST[asset_type]','$_POST[asset_sl_no]','$_POST[asset_location]','$_POST[asset_value]','$_POST[asset_condition]')";
		

		if(mysql_query($sql,$link)){
				
				$last_id = mysql_insert_id();
				
				//upload attachments
				if(isset($_FILES['file'])){
					$files	=	$_FILES['file'];
					add_attachments($files, 'unitasset', $last_id, '../uploads/unitasset/', $link, 1);
				}
				
				mysql_close($link);
				$url = WEB_URL . 'unit/unitassetlist.php?m=add';
				header("Location: $url");;

		}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
	}
	else{
		
		$image_url = uploadImage();
		if($image_url == ''){
			$image_url = $_POST['img_exist'];
		}
		
		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'unitasset', $_GET['id'], '../uploads/unitasset/', $link, 1);
		}
		
		$sql = "UPDATE `tbl_add_unit_assets` SET `asset_name`='".$_POST['asset_name']."',`asset_desc`='".$_POST['asset_desc']."',`asset_type`='".$_POST['asset_type']."',`asset_sl_no`='".$_POST['asset_sl_no']."',`asset_location`='".$_POST['asset_location']."',`asset_value`='".$_POST['asset_value']."',`asset_condition`='".$_POST['asset_condition']."' WHERE id='".$_GET['id']."'";
		

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'unit/unitassetlist.php?m=up';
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
	$result = mysql_query("SELECT * FROM tbl_add_unit_assets where id = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$hdnid = $_GET['id'];
		$title = 'Update Asset';

		$asset_name = $row['asset_name'];
		$asset_desc = $row['asset_desc'];
		$asset_type = $row['asset_type'];
		$asset_sl_no = $row['asset_sl_no'];
		$asset_location = $row['asset_location'];
		$asset_value = $row['asset_value'];
		$asset_condition = $row['asset_condition'];

		$successful_msg = 'Asset updated successfully';
		$form_url = WEB_URL . "unit/addunitasset.php?id=".$_GET['id'];
	}
}
if(isset($_GET['mode']) && $_GET['mode'] == 'view'){
	$title = 'View Asset Details';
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
  <h1>Asset</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['add_new_unit_breadcam'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>unit/unitlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_unit_entry_form'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
		<input type="hidden" name="unit_id" value="<?= $unit_id ?>">
        <div class="box-body">
          <div class="form-group">
            <label for="asset_name"><span class="errorStar">*</span>Asset Name :</label>
            <input type="text" name="asset_name" value="<?php echo $asset_name;?>" id="asset_name" class="form-control" />
          </div>
          <div class="form-group">
            <label for="asset_desc"><span class="errorStar">*</span>Asset Description :</label>
            <textarea name="asset_desc" class="form-control" /><?php echo $asset_desc;?></textarea>
          </div>
		  <div class="form-group">
			<?php $asset_types = array('Furniture','TV\’s','Kitchen','Computer','Electronics','Other'); ?>
            <label for="asset_sl_no">Asset Type :</label>
            <select name="asset_type" class="form-control">
				<?php foreach($asset_types as $type): ?>
					<option value="<?= $type ?>" <?= (gw_eq($asset_type , $type)) ? 'selected' : '' ?>><?= $type ?></option>
				<?php endforeach; ?>
			</select>
          </div>
		  
          <div class="form-group">
            <label for="asset_sl_no">Serial Number :</label>
            <input type="text" name="asset_sl_no" value="<?php echo $asset_sl_no;?>" id="asset_sl_no" class="form-control" />
          </div>
           <div class="form-group">
            <label for="asset_location">Location :</label>
            <input type="text" name="asset_location" value="<?php echo $asset_location;?>" id="asset_location" class="form-control" />
          </div>
           <div class="form-group">
            <label for="asset_value">Asset Value :</label>
            <input type="text" name="asset_value" value="<?php echo $asset_value;?>" id="asset_value" class="form-control" />
          </div>
           <div class="form-group">
            <label for="asset_condition">Condition :</label>
            <textarea name="asset_condition" class="form-control" /><?php echo $asset_condition;?></textarea>
          </div>
		  
		  <div class="form-group">
		  <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>
				 <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Document(Attach Pdf/document) <b class="errorStar kks">** Please download previously added files and reupload by choose file button to keep it else upload some other files to replace previously added file</b>';?> : </label>
				 <?php
			$related_id = $_GET['id'];
			$result2 = mysql_query("SELECT * FROM tbl_attachments where related_type='unitasset' AND related_id=$related_id AND status = 1");
			while($row2 = mysql_fetch_array($result2)){ ?>
			<div id="filediv" class="arrs"><input name="file[]" value="<?php echo WEB_URL; ?>uploads/unitasset<?php echo $row2['attachment_name'] ?>" type="file" id="file" required="required"/></div>
					   
				  <?php   
				echo '<a class="maxi" href="../uploads/unitasset/'.$row2['attachment_name'].'" download><img src="../unitasset/'.$row2['attachment_name'].'" style="max-width:100px;"></a>'.'&nbsp;';
			}  ?>
			  <input type="button" id="add_more" class="upload iq" value="Add More Files"/>  
				
			  <?php   } else { ?>
			  
			  
					  <div class="form-group">
						<label for="txtRentedREFERENCE"><span class="errorStar kks">*</span><?php echo 'Document(Attach Pdf/document)';?> : </label>

			<div id="filediv" class="arra"><input name="file[]" type="file" id="file" required="required"/></div>

					   
								<input type="button" id="add_more" class="upload" value="Add More Files"/>

					  </div>
			  
			<?php }?>
		  </div>
		  
		  
          <div class="form-group pull-right fars">
            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Save"/>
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
	return true;
}
</script>
<?php include('../footer.php'); ?>
