<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_fund.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$owner_id = '';
$month_id = '';
$xyear = '';
$total_amount = '0.00';
$f_date = '';
$purpose = '';
$branch_id = '';
$title = $_data['add_new_fund'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_fund_successfully'];
$form_url = WEB_URL . "fund/add_fund.php";
$id="";
$hdnid="0";
$rental_unit = $invoice_date = $invoice_details = $remarks = $action_token = $billing_detail = $payment_date = $settled_by = $payment_status = '';

//
$owner_name = '';
$ownid = 0;
//

if(isset($_POST['ddlOwnerName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
	
	$in_date = str_replace('/', '-', $_POST['invoice_date']);
	$invoice_date = gw_date('Y-m-d', gw_strtotime($in_date));
	
	$pay_date = str_replace('/', '-', $_POST['payment_date']);
	$payment_date = gw_date('Y-m-d', gw_strtotime($pay_date));
	
	$sql = "INSERT INTO tbl_add_fund(owner_id,month_id,xyear,f_date,total_amount,purpose,branch_id,rental_unit,  invoice_date, invoice_details, remarks, action_token, billing_detail, payment_date, settled_by, payment_status) values('$_POST[ddlOwnerName]','$_POST[ddlMonth]','$_POST[ddlYear]','$_POST[txtDate]','$_POST[txtTotalAmount]','$_POST[txtPurpose]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[rental_unit]','$invoice_date','$_POST[invoice_details]','$_POST[remarks]','$_POST[action_token]','$_POST[billing_detail]','$payment_date','$_POST[settled_by]','$_POST[payment_status]')";
	mysql_query($sql,$link);
	
	$last_id = mysql_insert_id();
	//upload attachments
	if(isset($_FILES['file'])){
		$files	=	$_FILES['file'];
		add_attachments($files, 'add_fund', $last_id, '../uploads/add_fund/', $link, 1);
	}
	
	mysql_close($link);
	$url = WEB_URL . 'fund/fund_list.php?m=add';
	header("Location: $url");
	
}
else{
	
	if(isset($_FILES['file'])){
		$files	=	$_FILES['file'];
		add_attachments($files, 'add_fund', $_GET['id'], '../uploads/add_fund/', $link, 1);
	}
	
	$in_date = str_replace('/', '-', $_POST['invoice_date']);
	$invoice_date = gw_date('Y-m-d', gw_strtotime($in_date));
	
	$pay_date = str_replace('/', '-', $_POST['payment_date']);
	$payment_date = gw_date('Y-m-d', gw_strtotime($pay_date));
	
	$sql = "UPDATE `tbl_add_fund` SET `owner_id`='".$_POST['ddlOwnerName']."',`month_id`='".$_POST['ddlMonth']."',`xyear`='".$_POST['ddlYear']."',`f_date`='".$_POST['txtDate']."',`total_amount`='".$_POST['txtTotalAmount']."',`purpose`='".$_POST['txtPurpose']."',`rental_unit`='".$_POST['rental_unit']."',`invoice_date`='".$invoice_date."',`invoice_details`='".$_POST['invoice_details']."',`remarks`='".$_POST['remarks']."',`action_token`='".$_POST['action_token']."',`billing_detail`='".$_POST['billing_detail']."',`payment_date`='".$payment_date."',`settled_by`='".$_POST['settled_by']."',`payment_status`='".$_POST['payment_status']."' WHERE fund_id='".$_GET['id']."'";
	
	mysql_query($sql,$link);
	mysql_close($link);
	$url = WEB_URL . 'fund/fund_list.php?m=up';
	header("Location: $url");
}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT *,o.o_name,o.ownid FROM tbl_add_fund fu inner join tbl_add_owner o on o.ownid = fu.owner_id where fu.fund_id = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
	
		$owner_id = $row['owner_id'];
		$month_id = $row['month_id'];
		$xyear = $row['xyear'];
		$f_date = $row['f_date'];
		$total_amount = $row['total_amount'];
		$purpose = $row['purpose'];
		$hdnid = $_GET['id'];
		$owner_name = $row['o_name'];
		$ownid = $row['ownid'];
		$title = $_data['update_fund'];
		$button_text = $_data['update_button_text'] ;
		$successful_msg = $_data['update_fund_successfully'];
		$rental_unit = $_data['rental_unit'];
		$invoice_date = gw_date('d/m/Y',gw_strtotime($row['invoice_date']));
		$invoice_details = $_data['invoice_details'];
		$remarks = $_data['remarks'];
		$action_token = $_data['action_token'];
		$billing_detail = $_data['billing_detail'];
		$payment_date = gw_date('d/m/Y',gw_strtotime($row['payment_date']));
		$settled_by = $_data['settled_by'];
		$payment_status = $_data['payment_status'];
		$form_url = WEB_URL . "fund/add_fund.php?id=".$_GET['id'];
	}
	
	//mysql_close($link);
}
else{
}
//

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
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['fund'];?></li>
    <li class="active"><?php echo $_data['add_new_fund_breadcam'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>fund/fund_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_fund_entry_form'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="ddlOwnerName"><?php echo $_data['add_new_form_field_text_1'];?> :</label>
            <select name="ddlOwnerName" id="ddlOwnerName" class="form-control">
              <option value="">--<?php echo $_data['add_new_form_field_text_2'];?>--</option>
              <?php 
				  	$result_owner = mysql_query("SELECT * FROM tbl_add_owner order by ownid ASC",$link);
					while($row_owner = mysql_fetch_array($result_owner)){?>
              <option <?php if(gw_eq($owner_id , $row_owner['ownid'])){echo 'selected';}?> value="<?php echo $row_owner['ownid'];?>"><?php echo $row_owner['o_name'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="ddlMonth"><?php echo $_data['add_new_form_field_text_3'];?> :</label>
            <select name="ddlMonth" id="ddlMonth" class="form-control">
              <option value="">--<?php echo $_data['add_new_form_field_text_3'];?>--</option>
              <?php 
				  	$result_month = mysql_query("SELECT * FROM tbl_add_month_setup order by m_id ASC",$link);
					while($row_month = mysql_fetch_array($result_month)){?>
              <option <?php if(gw_eq($month_id , $row_month['m_id'])){echo 'selected';}?> value="<?php echo $row_month['m_id'];?>"><?php echo $row_month['month_name'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="ddlYear"><?php echo $_data['add_new_form_field_text_5'];?> :</label>
            <select name="ddlYear" id="ddlYear" class="form-control">
              <option value="">--<?php echo $_data['add_new_form_field_text_5'];?>--</option>
              <?php 
				  	$result_month = mysql_query("SELECT * FROM tbl_add_year_setup order by y_id ASC",$link);
					while($row_month = mysql_fetch_array($result_month)){?>
              <option <?php if(gw_eq($xyear , $row_month['y_id'])){echo 'selected';}?> value="<?php echo $row_month['y_id'];?>"><?php echo $row_month['xyear'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="txtDate"><?php echo $_data['add_new_form_field_text_6'];?> :</label>
            <input type="text" name="txtDate" value="<?php echo $f_date;?>" id="txtDate" class="form-control datepicker"/>
          </div>
          
            <div class="form-group">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp; <br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>

          
          <div class="form-group">
            <label for="txtTotalAmount"><?php echo $_data['add_new_form_field_text_7'];?> :</label>
            <div class="input-group">
              <input type="text" name="txtTotalAmount" value="<?php echo $total_amount;?>" id="txtTotalAmount" class="form-control" />
              <div class="input-group-addon"> <?php echo CURRENCY;?> </div>
            </div>
          </div>
		  
		  <div class="form-group">
            <label for="rental_unit">Rental Unit :</label>
            <input type="text" name="rental_unit" value="<?php echo $rental_unit;?>" id="rental_unit" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="invoice_date">Date of Invoice :</label>
            <input type="text" name="invoice_date" value="<?php echo $invoice_date;?>" id="invoice_date" class="form-control datepicker" />
          </div>
		  
		  <div class="form-group">
            <label for="invoice_details">Invoice Details :</label>
            <textarea name="invoice_details" id="invoice_details" class="form-control"><?= $invoice_details ?></textarea>
          </div>
		  
		  <div class="form-group">
            <label for="remarks">Remarks :</label>
			<textarea name="remarks" id="remarks" class="form-control"><?= $remarks ?></textarea>
          </div>
		  
		  <div class="form-group">
            <label for="action_token">Action Taken :</label>
            <input type="text" name="action_token" value="<?php echo $action_token;?>" id="action_token" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="billing_detail">Billing and Payment Details :</label>
            <textarea name="billing_detail" id="billing_detail" class="form-control"><?= $billing_detail ?></textarea>
          </div>
		  
		  <div class="form-group">
            <label for="payment_date">Payment Date :</label>
            <input type="text" name="payment_date" value="<?php echo $payment_date;?>" id="payment_date" class="form-control datepicker" />
          </div>
		  
		  <div class="form-group">
			<?php $settled_by_values = array('Owner', 'Tenant', 'Management'); ?>
            <label for="settled_by">Settled by :</label>
			<select name="settled_by" class="form-control">
				<?php foreach($settled_by_values as $settled): ?>
					<option value="<?= $settled ?>" <?php if(gw_eq($settled , $settled_by)) echo 'selected'; ?>><?= $settled ?></option>
				<?php endforeach; ?>
			</select>
          </div>
		  
		  <div class="form-group">
			<?php $payment_status_values = array('unpaid', 'paid'); ?>
            <label for="payment_status">Payment Status :</label>
			<select name="payment_status" class="form-control">
				<?php foreach($payment_status_values as $payment): ?>
					<option value="<?= $payment ?>" <?php if(gw_eq($payment , $payment_status)) echo 'selected'; ?>><?= ucwords($payment) ?></option>
				<?php endforeach; ?>
			</select>
          </div>
		  
          <div class="form-group">
            <label for="txtPurpose"><?php echo $_data['add_new_form_field_text_8'];?> :</label>
            <textarea name="txtPurpose" id="txtPurpose" class="form-control"><?php echo $purpose;?></textarea>
          </div>
		  
		  <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>
				 <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Document(Attach Pdf/document) <b class="errorStar kks">** Please download previously added files and reupload by choose file button to keep it else upload some other files to replace previously added file</b>';?> : </label>
				 <?php
			$related_id = $_GET['id'];
			$result2 = mysql_query("SELECT * FROM tbl_attachments where related_type='add_fund' AND related_id=$related_id AND status = 1");
			while($row2 = mysql_fetch_array($result2)){ ?>
			<div id="filediv" class="arrs"><input name="file[]" value="<?php echo WEB_URL; ?>uploads/add_fund<?php echo $row2['attachment_name'] ?>" type="file" id="file" required="required"/></div>
					   
				  <?php   
				echo '<a class="maxi" href="../uploads/add_fund/'.$row2['attachment_name'].'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>'.'&nbsp;';
			}  ?>
			  <input type="button" id="add_more" class="upload iq" value="Add More Files"/>  
				
			  <?php   } else { ?>
			  
			  
					  <div class="form-group">
						<label for="txtRentedREFERENCE"><span class="errorStar kks">*</span><?php echo 'Document(Attach Pdf/document)';?> : </label>

			<div id="filediv" class="arra"><input name="file[]" type="file" id="file" required="required"/></div>

					   
								<input type="button" id="add_more" class="upload" value="Add More Files"/>

					  </div>
			  
			<?php }?>
		  
          <div class="form-group pull-right">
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
