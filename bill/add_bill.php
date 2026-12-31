<?php require_once __DIR__ . '/../php_compat.php';

include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_bill.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

$success = "none";
$bill_type = '';
$bill_date = '';
$bill_month = '';
$bill_year = '';
$total_amount = '';
$deposit_bank_name = '';
$bill_details = '';
$branch_id = '';
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['text_15'];
$form_url = WEB_URL . "bill/add_bill.php";
$id="";
$hdnid="0";
$rental_unit = $invoice_date = $invoice_details = $remarks = $action_token = $billing_detail = $payment_date = $settled_by = $payment_status = '';

if(isset($_POST['ddlBillType'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Bill'",$link);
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

		
		$in_date = str_replace('/', '-', $_POST['invoice_date']);
		$invoice_date = gw_date('Y-m-d', gw_strtotime($in_date));
		
		$pay_date = str_replace('/', '-', $_POST['payment_date']);
		$payment_date = gw_date('Y-m-d', gw_strtotime($pay_date));
		
		$sql = "INSERT INTO tbl_add_bill(bill_type,bill_date,bill_month,bill_year,total_amount,deposit_bank_name,bill_details,branch_id,rental_unit,  invoice_date, invoice_details, remarks, action_token, billing_detail, payment_date, settled_by, payment_status) values('$_POST[ddlBillType]','$_POST[txtBillDate]','$_POST[ddlBillMonth]','$_POST[ddlBillYear]','$_POST[txtTotalAmount]','$_POST[txtDepositBankName]','$_POST[txtBillDetails]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[rental_unit]','$invoice_date','$_POST[invoice_details]','$_POST[remarks]','$_POST[action_token]','$_POST[billing_detail]','$payment_date','$_POST[settled_by]','$_POST[payment_status]')";
		mysql_query($sql,$link);
		
		$last_id = mysql_insert_id();
		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'owner', $last_id, '../uploads/owner/', $link, 1);
		}
		
		//mysql_close($link);
		$url = WEB_URL . 'bill/bill_list.php?m=add';
		header("Location: $url");
		
	}	else{
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Bill'",$link);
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

		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'owner', $_GET['id'], '../uploads/owner/', $link, 1);
		}
		
		$in_date = str_replace('/', '-', $_POST['invoice_date']);
		$invoice_date = gw_date('Y-m-d', gw_strtotime($in_date));
		
		$pay_date = str_replace('/', '-', $_POST['payment_date']);
		$payment_date = gw_date('Y-m-d', gw_strtotime($pay_date));
		
		$sql = "UPDATE `tbl_add_bill` SET `bill_type`='".$_POST['ddlBillType']."',`bill_date`='".$_POST['txtBillDate']."',`bill_month`='".$_POST['ddlBillMonth']."',`bill_year`='".$_POST['ddlBillYear']."',`total_amount`='".$_POST['txtTotalAmount']."',`deposit_bank_name`='".$_POST['txtDepositBankName']."',`bill_details`='".$_POST['txtBillDetails']."',`rental_unit`='".$_POST['rental_unit']."',`invoice_date`='".$invoice_date."',`invoice_details`='".$_POST['invoice_details']."',`remarks`='".$_POST['remarks']."',`action_token`='".$_POST['action_token']."',`billing_detail`='".$_POST['billing_detail']."',`payment_date`='".$payment_date."',`settled_by`='".$_POST['settled_by']."',`payment_status`='".$_POST['payment_status']."' WHERE bill_id='".$_GET['id']."'";
		mysql_query($sql,$link);
		//mysql_close($link);
		$url = WEB_URL . 'bill/bill_list.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_bill where bill_id = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$bill_type = $row['bill_type'];
		$bill_date = $row['bill_date'];
		$bill_month = $row['bill_month'];
		$bill_year = $row['bill_year'];
		$total_amount = $row['total_amount'];
		$deposit_bank_name = $row['deposit_bank_name'];
		$bill_details = $row['bill_details'];
		$hdnid = $_GET['id'];
		$title = $_data['text_1_1'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['text_16'];
		$rental_unit = $_data['rental_unit'];
		$invoice_date = gw_date('d/m/Y',gw_strtotime($row['invoice_date']));
		$invoice_details = $_data['invoice_details'];
		$remarks = $_data['remarks'];
		$action_token = $_data['action_token'];
		$billing_detail = $_data['billing_detail'];
		$payment_date = gw_date('d/m/Y',gw_strtotime($row['payment_date']));
		$settled_by = $_data['settled_by'];
		$payment_status = $_data['payment_status'];
		$form_url = WEB_URL . "bill/add_bill.php?id=".$_GET['id'];
	}
	
	//mysql_close($link);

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
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_3'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bill/bill_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="ddlBillType"><span class="errorStar">*</span><?php echo $_data['text_5'];?> :</label>
            <select name="ddlBillType" id="ddlBillType" class="form-control">
              <option value="">--<?php echo $_data['text_6'];?>--</option>
              <?php 
				  	$result_unit = mysql_query("SELECT * FROM tbl_add_bill_type order by bt_id ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if(gw_eq($bill_type , $row_unit['bt_id'])){echo 'selected';}?> value="<?php echo $row_unit['bt_id'];?>"><?php echo $row_unit['bill_type'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="txtBillDate"><span class="errorStar">*</span><?php echo $_data['text_7'];?> :</label>
            <input type="text" name="txtBillDate" value="<?php echo $bill_date;?>" id="txtBillDate" class="form-control datepicker"/>
          </div>
          <div class="form-group">
            <label for="ddlBillMonth"><span class="errorStar">*</span><?php echo $_data['text_8'];?> :</label>
            <select name="ddlBillMonth" id="ddlBillMonth" class="form-control">
              <option value="">--<?php echo $_data['text_9'];?>--</option>
              <?php 
				  	$result_unit = mysql_query("SELECT * FROM tbl_add_month_setup order by m_id ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if(gw_eq($bill_month , $row_unit['m_id'])){echo 'selected';}?> value="<?php echo $row_unit['m_id'];?>"><?php echo $row_unit['month_name'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="ddlBillYear"><span class="errorStar">*</span><?php echo $_data['text_10'];?> :</label>
            <select name="ddlBillYear" id="ddlBillYear" class="form-control">
              <option value="">--<?php echo $_data['text_11'];?>--</option>
              <?php 
				  	$result_unit = mysql_query("SELECT * FROM tbl_add_year_setup order by y_id ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if(gw_eq($bill_year , $row_unit['y_id'])){echo 'selected';}?> value="<?php echo $row_unit['y_id'];?>"><?php echo $row_unit['xyear'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="txtTotalAmount"><span class="errorStar">*</span><?php echo $_data['text_12'];?> :</label>
            <div class="input-group">
              <input type="text" name="txtTotalAmount" value="<?php echo $total_amount;?>" id="txtTotalAmount" class="form-control"/>
              <div class="input-group-addon"><?php echo CURRENCY;?></div>
            </div>
          </div>
          
            <div class="form-group">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp; <br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>

          
          <div class="form-group uop">
            <label for="txtDepositBankName"><span class="errorStar">*</span><?php echo $_data['text_13'];?> :</label>
            <input type="text" name="txtDepositBankName" value="<?php echo $deposit_bank_name;?>" id="txtDepositBankName" class="form-control"/>
          </div>
          <div class="form-group">
            <label for="txtBillDetails"><span class="errorStar">*</span><?php echo $_data['text_14'];?> :</label>
            <textarea name="txtBillDetails" id="txtBillDetails" class="form-control wws"><?php echo $bill_details;?></textarea>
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
		  
		  <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>
				 <label for="txtRentedREFERENCE"><span class="errorStar">*</span><?php echo 'Document(Attach Pdf/document) <b class="errorStar kks">** Please download previously added files and reupload by choose file button to keep it else upload some other files to replace previously added file</b>';?> : </label>
				 <?php
			$related_id = $_GET['id'];
			$result2 = mysql_query("SELECT * FROM tbl_attachments where related_type='owner' AND related_id=$related_id AND status = 1");
			while($row2 = mysql_fetch_array($result2)){ ?>
			<div id="filediv" class="arrs"><input name="file[]" value="<?php echo WEB_URL; ?>uploads/owner<?php echo $row2['attachment_name'] ?>" type="file" id="file" required="required"/></div>
					   
				  <?php   
				echo '<a class="maxi" href="../uploads/owner/'.$row2['attachment_name'].'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>'.'&nbsp;';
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
<script type="text/javascript">
function validateMe(){
	if($("#ddlBillType").val() == ''){
		alert("Bill Type Required !!!");
		$("#ddlBillType").focus();
		return false;
	}
	else if($("#txtBillDate").val() == ''){
		alert("Date is Required !!!");
		$("#txtBillDate").focus();
		return false;
	}
	else if($("#ddlBillMonth").val() == ''){
		alert("Bill Month is Required !!!");
		$("#ddlBillMonth").focus();
		return false;
	}
	else if($("#ddlBillYear").val() == ''){
		alert("Bill Year is Required !!!");
		$("#ddlBillYear").focus();
		return false;
	}
	else if($("#txtTotalAmount").val() == ''){
		alert("Total is Required !!!");
		$("#txtTotalAmount").focus();
		return false;
	}
	else if($("#txtDepositBankName").val() == ''){
		alert("Bank Name is Required !!!");
		$("#txtDepositBankName").focus();
		return false;
	}
	else if($("#txtBillDetails").val() == ''){
		alert("Bill Details Required !!!");
		$("#txtBillDetails").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>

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
