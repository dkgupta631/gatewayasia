<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
error_reporting(E_ALL);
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
$ownid= 0;
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent_contract/rent_cont_add.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$contract_date = $contract_no = $witness_name = $witness_tel = $witness_doc_details = $memo = $others_1 = $others_2 = $agent_rep_name = $agent_tel = $agent_email = $contract_place = $contract_type = $rent_per_peroid = $tax = $status = $witness_document = $contract_document = $r_eim = $r_wim=$r_cleancharge=$r_carparking_charge=$r_gym_charge=$r_security_charge=$r_cable_tv='';

$owner_id = $agent_id = 0;

if(isset($_POST['txtbookingid'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		
	//	$sql = "INSERT INTO tbl_add_contract(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,r_status,image,branch_id,r_month) values('$_POST[txtRName]','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtRentedNID]','$_POST[txtRentedVISA]','$_POST[txtRentedNOTES]','$_POST[dependence]','$_POST[file_name]','$_POST[ddlFloorNo]','$_POST[txtRDate]','$r_password','$r_status','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]')";
		
		$date = str_replace('/', '-', $_POST['contract_date']);
		$contract_date = gw_date('Y-m-d', gw_strtotime($date));
		
		//upload attachments
		if(isset($_FILES['witness_document'])){
			$file	=	$_FILES['witness_document'];
			$witness_document	=	upload_file($file, '../uploads/contract/');
		}
		
		if(isset($_FILES['contract_document'])){
			$file2	=	$_FILES['witness_document'];
			$contract_document	=	upload_file($file2, '../uploads/contract/');
		}
		     
		$sql = "INSERT INTO tbl_add_contract(booking_id,r_contract_from,r_contract_to,r_address,r_emp,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,branch_id,r_reference,contract_date,contract_no,witness_name,witness_tel,witness_doc_details,memo,others_1,others_2,owner_id,agent_id,agent_rep_name,agent_tel,agent_email,contract_place,contract_type, rent_per_peroid, tax, status, witness_document, contract_document,electric_indexmeter,water_indexmeter,clean_charge,carpark_charge,gym_charge,security_charge,cable_tv) values
		('$_POST[txtbookingid]','$_POST[cfrom]','$_POST[cto]','$_POST[cdes]','$_POST[cbill]','$_POST[crent]','$_POST[celec]','$_POST[cwater]','$_POST[cint]','$_POST[cservice]','$_POST[claundary]','$_POST[cdeposit]','$_POST[cot1]','$_POST[cd1]','$_POST[cot2]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[cd2]','$contract_date','$_POST[contract_no]','$_POST[witness_name]','$_POST[witness_tel]','$_POST[witness_doc_details]','$_POST[memo]','$_POST[others_1]','$_POST[others_2]','$_POST[txtowner]','$_POST[agent_id]','$_POST[agent_rep_name]','$_POST[agent_tel]','$_POST[agent_email]','$_POST[contract_place]','$_POST[contract_type]','$_POST[rent_per_peroid]','$_POST[tax]','$_POST[status]','$witness_document','$contract_document','$_POST[txtREle_indexmeter]','$_POST[txtWater_index]','$_POST[txtClean_charge]','$_POST[txtCarparking_charge]','$_POST[txtgym_charge]','$_POST[txtsecurity_charge]','$_POST[txtcabletv]')";
		

	//mysql_query($sql,$link);
		//query($sql);
 // print_r($sql);die;

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		$last_id = mysql_insert_id();
		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'add_fund', $last_id, '../uploads/add_fund/', $link, 1);
		}
		mysql_close($link);
		$url = WEB_URL . 'rent_contract/rent_contract.php?id='.$last_id;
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
		
		if(isset($_FILES['witness_document'])){
			$file	=	$_FILES['witness_document'];
			$witness_document	=	upload_file($file, '../uploads/contract/');
		}
		
		if(isset($_FILES['contract_document'])){
			$file2	=	$_FILES['witness_document'];
			$contract_document	=	upload_file($file2, '../uploads/contract/');
		}
		
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'add_fund', $_GET['id'], '../uploads/add_fund/', $link, 1);
		}
		
		$date = str_replace('/', '-', $_POST['contract_date']);
		$contract_date = gw_date('Y-m-d', gw_strtotime($date));
		
		$sql = "UPDATE `tbl_add_contract` SET `r_contract_from`='".$_POST['cfrom']."',`r_contract_to`='".$_POST['cto']."',`r_address`='".$_POST['cdes']."',`r_emp`='".$_POST['cbill']."',`r_ee`='".$_POST['crent']."',`r_ecn`='".$_POST['celec']."',`r_nid`='".$_POST['cwater']."',`r_visa`='".$_POST['cint']."',`r_notes`='".$_POST['cservice']."',`r_dependence`='".$_POST['claundary']."',`r_file_name`='".$_POST['cdeposit']."',`r_rent_pm`='".$_POST['cot1']."',`r_date`='".$_POST['cd1']."',`r_password`='".$_POST['cot2']."',`r_reference`='".$_POST['cd2']."',`contract_date`='".$contract_date."',`contract_no`='".$_POST['contract_no']."',`witness_name`='".$_POST['witness_name']."',`witness_tel`='".$_POST['witness_tel']."',`witness_doc_details`='".$_POST['witness_doc_details']."',`memo`='".$_POST['memo']."',`others_1`='".$_POST['others_1']."',`others_2`='".$_POST['others_2']."',`owner_id`='".$_POST['txtowner']."',`agent_id`='".$_POST['agent_id']."',`agent_rep_name`='".$_POST['agent_rep_name']."',`agent_tel`='".$_POST['agent_tel']."',`agent_email`='".$_POST['agent_email']."',`contract_place`='".$_POST['contract_place']."',`contract_type`='".$_POST['contract_type']."',`rent_per_peroid`='".$_POST['rent_per_peroid']."',`tax`='".$_POST['tax']."',`status`='".$_POST['status']."',`electric_indexmeter`='".$_POST['txtREle_indexmeter']."',`water_indexmeter`='".$_POST['txtWater_index']."',`clean_charge`='".$_POST['txtClean_charge']."',`carpark_charge`='".$_POST['txtCarparking_charge']."',`gym_charge`='".$_POST['txtgym_charge']."',`security_charge`='".$_POST['txtsecurity_charge']."',`cable_tv`='".$_POST['txtcabletv']."' WHERE rid='".$_GET['id']."'";

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		
		if(!empty($witness_document)){
			$sql2 = "UPDATE `tbl_add_contract` SET `witness_document`='".$witness_document."' WHERE rid='".$_GET['id']."'";
			mysql_query($sql2,$link);
		}
		
		if(!empty($contract_document)){
			$sql3 = "UPDATE `tbl_add_contract` SET `contract_document`='".$contract_document."' WHERE rid='".$_GET['id']."'";
			mysql_query($sql3,$link);
		}
		
		mysql_close($link);
		$url = WEB_URL . 'rent_contract/rent_cont_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
		///////////////////////////////////////////
		$url = WEB_URL . 'rent_contract/rent_cont_list.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['eid']) && $_GET['eid'] != ''){

$result = mysql_query("SELECT * FROM tbl_add_contract AS a INNER JOIN tbl_booking AS b ON a.booking_id   = b.booking_id INNER JOIN tbl_add_rent AS c ON b.renter_id   = c.rid   where a.rid='".$_GET['eid']."'");

	//$result = mysql_query("SELECT * FROM tbl_add_contract where rid = '" . $_GET['eid'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		//$r_name = $row['r_name'];
		//$rm_name = $row['rm_name'];
		//$rl_name = $row['rl_name'];
		//$r_email = $row['r_email'];
		//$r_contact = $row['r_contact'];
		 $r_address = $row['r_address'];
		$r_emp = $row['r_emp'];
		$r_ecn = $row['r_ecn'];
		$r_ee = $row['r_ee'];
		$r_nid = $row['r_nid'];
		$r_visa = $row['r_visa'];
		$r_notes = $row['r_notes'];
		$r_dependence = $row['r_dependence'];
		$r_file_name = $row['r_file_name'];
		$r_reference = $row['r_reference'];
		$r_floor_no = $row['rl_name'];
		$r_unit_no = $row['r_unit_no'];
		$r_advance = $row['r_advance'];
		$r_rent_pm = $row['r_rent_pm'];
		$r_month = $row['r_month'];
		$r_date_to = $row['r_contract_to'];
		$r_date = $row['r_date'];
		$r_refernce = $row['r_reference'];
		$r_date_from = $row['r_contract_from'];
		$r_status = $row['r_status'];
		$r_password = $row['r_password'];

		$contract_date = gw_date('d/m/Y',gw_strtotime($row['contract_date']));
		$contract_no = $row['contract_no'];
		$witness_name = $row['witness_name'];
		$witness_tel = $row['witness_tel'];
		$witness_doc_details = $row['witness_doc_details'];
		$memo = $row['memo'];
		$others_1 = $row['others_1'];
		$others_2 = $row['others_2'];
		//$owner_id = $row['owner_id'];
		$agent_id = $row['agent_id'];
		$agent_rep_name = $row['agent_rep_name'];
		$agent_tel = $row['agent_tel'];
		$agent_email = $row['agent_email'];
		$contract_place = $row['contract_place'];
		$contract_type = $row['contract_type'];
		$rent_per_peroid = $row['rent_per_peroid'];
		$tax = $row['tax'];
		$status = $row['status'];
		$witness_document = $row['witness_document'];
		$contract_document = $row['contract_document'];
		
		
		 $r_eim = $row['electric_indexmeter'];
		$r_wim = $row['water_indexmeter'];
		$r_cleancharge = $row['clean_charge'];
		$r_carparking_charge = $row['carpark_charge'];
		$r_gym_charge = $row['gym_charge'];
		$r_security_charge = $row['security_charge'];
		$r_cable_tv = $row['cable_tv'];
		
		$hdnid = $_GET['eid'];
		$title = $_data['update_rent'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "rent_contract/rent_cont_add.php?id=".$_GET['eid'];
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


function upload_file($file = null, $desired_dir = null) {
	
		$file_name 	= 	$files['name'];
		$file_size 	=	$files['size'];
		$file_tmp 	=	$files['tmp_name'];
		$file_type	=	$files['type'];

		if(gw_num($file_size) > 5097152){
			$errors[]='File size must be less than 5 MB';
		}

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				rename($file_tmp,$new_dir);       
			}
			return $file_name;
		}else{
			return '';
		}
}

if(isset($_GET['eid']) && $_GET['eid'] != ''){

$result = mysql_query("SELECT * FROM tbl_add_contract AS a INNER JOIN tbl_booking AS b ON a.booking_id   = b.booking_id INNER JOIN tbl_add_rent AS c ON b.renter_id   = c.rid   where a.rid='".$_GET['eid']."'");

}
else if(isset($_GET['id']) && $_GET['id'] != '')
{
	$result = mysql_query("SELECT a.*,b.*,c.* FROM tbl_booking a left join tbl_add_rent b on b.rid = a.renter_id left join tbl_leads c on c.lead_id = a.booking_lead_id where a.booking_id='".$_GET["id"].
	"'",$link);
}

  while($row = mysql_fetch_array($result)){



?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Add New Contract';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo 'Contract Information';?></li>
    <li class="active"><?php echo 'Add Contract';?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
 <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <h4 class="box-title"><?php echo 'Owner Details';?></h4>
	<div class="box box-info">
	<input type="hidden" name="txtbookingid" value=" <?php echo $row['booking_id'];?>" id="txtbookingid" class="form-control" />
	
      
	  
	  <div class="box-body">
	  <?php 
if($row['lead_block_status']=="complex")
{
	//echo $row['booking_block_id'];

	  $sql= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
	  	WHERE b.bldid='".$row['lead_block_id']."'",$link);
}
else if($row['lead_block_status']=="floor")
{

	 $sql= mysql_query("SELECT a.*,b.*,c.*,d.*,e.floor_no as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id left join tbl_add_floor e on e.fid = c.floor_id  
	  	WHERE c.building_floor_id='".$row['lead_block_id']."'",$link);
}
else if($row['lead_block_status']=="unit")
{

	 $sql= mysql_query("SELECT a.*,b.*,c.*,d.*,e.unit_no as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
	  	WHERE d.uid='".$row['lead_block_id']."'",$link);
}
//$ors = mysql_query("SELECT * FROM tbl_add_owner  where ownid='".$row['owner_id'].
//	"'",$link);
					 $orows = mysql_fetch_array($sql);
					//echo count($orows);?>
					 <div class="row">
        <div class="col-xs-6 form-group">
            <label>Owner Name</label><br>
           <?php echo $orows['o_name'];?>
        </div>
        <div class="col-xs-6 form-group">
            <label>Complex Name</label><br>
           <?php echo $orows['name'];?>
           
        </div>
      </div>
       <div class="row">
        <div class="col-xs-6 form-group">
            <label>Address :</label><br>
            <?php echo $orows['o_per_address'];?>
          
        </div>
        <div class="col-xs-6 form-group">
            <label>Address :</label><br>
            <?php echo $orows['address'];?>
          
        </div>
      </div>
      <div class="row">
        <div class="col-xs-6 form-group">
            <label>Contact :</label><br>
           <?php echo $orows['o_contact'];?>
        </div>
        <div class="col-xs-6 form-group">
            <label>Rented Part :</label><br>
            <?php echo $orows['rentpart'];?>
          
        </div>
      </div>

         
		  
		  
		  </div>
</div>

 <h4 class="box-title"><?php echo 'Lessee Details';?></h4>
	<div class="box box-info">
	 <div class="box-body">
	 
          <div class="form-group">
            <label for="txtowner">Lessee Name :</label>
             <?php echo $row['r_full_name'];?>
          </div>

          <div class="form-group">
            <label for="txtbuilding">Address :</label>
            <?php echo $row['r_address'];?>
          </div>
		   <div class="form-group">
            <label for="txtfloor">Contact Number :</label>
            <?php echo $row['r_contact'];?>
          </div>
		 
		  </div>
      
	  <?php

	  //echo $row['renter_id'];
$sql1= mysql_query("SELECT * FROM tbl_add_rent_dependencies
	  	WHERE rid='".$row['renter_id']."'",$link);
  while($rrow = mysql_fetch_array($sql1)){
?>
	  <div class="box-body">
	 
          <div class="form-group">
            <label for="txtowner">Dependies Name :</label>
            <?php echo $rrow['d_name'];?>
          </div>

          <div class="form-group">
            <label for="txtbuilding">Relation :</label>
           <?php echo $rrow['d_relation'];?>
          </div>
		   <div class="form-group">
            <label for="txtfloor">Contact :</label>
           <?php echo $rrow['d_contact'];?>
          </div>
		  
		  </div>
		<?php  } ?>
</div>
		   <h4 class="box-title"><?php echo 'Contract Details';?></h4>
    <div class="box box-info">
      
	  
     
        <div class="box-body">

          
          <div class="rr">
          <div class="form-group">
            <div class="col-sm-6">
          <label for="txtRlName">Contract Period  :</label>
           <input type="text" name="cfrom" value="<?php echo $r_date_to;?>" id="txtRDate" class="form-control datepicker"/>
            </div>
            
            <div class="col-sm-6">
            <label for="txtRlName">To :</label>
            <input type="text" name="cto" value="<?php echo $r_date_from;?>" id="txtRDate" class="form-control datepicker"/>
            </div>
          </div>
</div>


          <div class="form-group">
			<?php $cbills = array('Daily', 'Weekly', 'Monthly', 'Bi weekly', 'Monthly', '3 Months', '6 Months', '12 Months'); ?>
            <label for="txtPassword">Billing Cycle (Daily /Weekly/ Bi Weekly / Monthly) :</label>
			<select name="cbill" id="txtPassword" class="form-control">
				<?php foreach($cbills as $bill): ?>
					<option value="<?= $bill ?>" <?php if(gw_eq($bill , $r_emp)) echo 'selected'; ?>><?= $bill ?></option>
				<?php endforeach; ?>
			</select>
          </div>
          <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Rent per Period :</label>
            <input type="text" name="crent" value="<?php echo $r_ee;?>" id="txtRContact" class="form-control" />
          </div>
       
          <div class="form-group">
            <label for="txtRContact">Electricity ($ per Kilowatt hours/Fixed) :</label>
            <input type="text" name="celec" value="<?php echo $r_ecn;?>" id="txtRContact" class="form-control" />
          </div>
		   <div class="form-group">
            <label for="txtREle_indexmeter">Electricity Index Meter :</label>
            <input type="text" name="txtREle_indexmeter" value="<?php echo $r_eim;?>" id="txtREle_indexmeter" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="txtRContact">Water ($ per Cubic meter/ Fixed) :</label>
            <input type="text" name="cwater" value="<?php echo $r_nid;?>" id="txtRContact" class="form-control" />
          </div>
      <div class="form-group">
            <label for="txtWater_index">Water Index Meter :</label>
            <input type="text" name="txtWater_index" value="<?php echo $r_wim;?>" id="txtWater_index" class="form-control" />
          </div>
          </div>

       <div class="rr">
	    <div class="form-group">
            <label for="txtRContact">Internet ($ per rental period) :</label>
            <input type="text" name="cint" value="<?php echo $r_visa;?>" id="txtRContact" class="form-control" />
          </div>
<div class="form-group">
            <label for="txtClean_charge">Clean Charge ($ per rental period) :</label>
            <input type="text" name="txtClean_charge" value="<?php echo $r_cleancharge;?>" id="txtClean_charge" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="txtCarparking_charge">Car Parking Charge:</label>
            <input type="text" name="txtCarparking_charge" value="<?php echo $r_carparking_charge;?>" id="txtCarparking_charge" class="form-control" />
          </div>
		      <div class="form-group">
            <label for="txtgym_charge">Gym Charge:</label>
            <input type="text" name="txtgym_charge" value="<?php echo $r_gym_charge;?>" id="txtgym_charge" class="form-control" />
          </div>
      	 <div class="form-group">
            <label for="txtsecurity_charge">Security Charge:</label>
            <input type="text" name="txtsecurity_charge" value="<?php echo $r_security_charge;?>" id="txtsecurity_charge" class="form-control" />
          </div>
          	 <div class="form-group">
            <label for="txtcabletv">Cable Tv:</label>
            <input type="text" name="txtcabletv" value="<?php echo $r_cable_tv;?>" id="txtcabletv" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtRContact">Service Charge ($ per rental period) :</label>
            <input type="text" name="cservice" value="<?php echo $r_notes;?>" id="txtRContact" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="txtRContact">Laundry ($ per rental period) :</label>
            <input type="text" name="claundary" value="<?php echo $r_dependence;?>" id="txtRContact" class="form-control" />
          </div>
         </div>
      
         

          <div class="form-group">
            <label for="txtRAddress">Deposit ($) :</label>
            <textarea name="cdeposit" id="txtRAddress" class="form-control wws"><?php echo $r_file_name;?></textarea>
          </div>

       <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Other 1 ($ per rental period) :</label>
            <input type="text" name="cot1" value="<?php echo $r_rent_pm;?>" id="txtRContact" class="form-control" />
          </div>
 
          <div class="form-group">
            <label for="txtRContact">Description 1 ($ per rental period) :</label>
            <input type="text" name="cd1" value="<?php echo $r_date;?>" id="txtRContact" class="form-control" />
          </div>
       </div>
     

         <div class="form-group">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp;<br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>


       <div class="rr">
          <div class="form-group uop">
            <label for="txtRContact">Other 2 ($ per rental period) :</label>
            <input type="text" name="cot2" value="<?php echo $r_password;?>" id="txtRContact" class="form-control" />
          </div>
       
          <div class="form-group">
            <label for="txtRContact">Description 2 ($ per rental period) :</label>
            <input type="text" name="cd2" value="<?php echo $r_refernce;?>" id="txtRContact" class="form-control" />
          </div>
       </div>
	   
	   <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Contract Date :</label>
            <input type="text" name="contract_date" value="<?php echo $contract_date;?>" id="txtRContact" class="form-control datepicker" />
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Contract No :</label>
            <input type="text" name="contract_no" value="<?php echo $contract_no;?>" id="txtRContact" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="txtRContact">Witness Name :</label>
            <input type="text" name="witness_name" value="<?php echo $witness_name;?>" id="txtRContact" class="form-control" />
          </div>
      </div>
	  
	  <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Witness Tel Number :</label>
            <input type="text" name="witness_tel" value="<?php echo $witness_tel;?>" id="txtRContact" class="form-control" />
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Witness Document Details :</label>
            <textarea name="witness_doc_details" class="form-control"><?php echo $witness_doc_details;?></textarea>
          </div>
      
          <div class="form-group">
            <label for="txtRContact">Memo :</label>
            <input type="text" name="memo" value="<?php echo $memo;?>" id="txtRContact" class="form-control" />
          </div>
      </div>
	  
	  <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Others 1$ :</label>
            <input type="text" name="others_1" value="<?php echo $others_1;?>" id="txtRContact" class="form-control" />
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Others 2$ :</label>
            <input type="text" name="others_2" value="<?php echo $others_2;?>" id="txtRContact" class="form-control" />
          </div>
		  
		<!--  <div class="form-group">
            <label for="txtRContact">Owner :</label>
            <select name="owner_id" class="form-control">
				<?php
				//$ownres = mysql_query("SELECT ownid, o_name FROM tbl_add_owner order by o_name asc");
				//while($ownrow = mysql_fetch_array($ownres)){ ?>
					<option value="<?php //$ownrow['ownid'] ?>" <?php //($owner_id == $ownrow['ownid']) ? 'selected' : '' ?>><?php //$ownrow['o_name'] ?></option>
				<?php
				//}
				?>
			</select>
          </div>-->
      </div>
	  
	  <div class="rr">
	  
          <div class="form-group">
            <label for="txtRContact">Agent :</label>
            <select name="agent_id" class="form-control">
				<?php
				$agres = mysql_query("SELECT fid, floor_no FROM tbl_add_agency order by floor_no asc",$link);
				while($agrow = mysql_fetch_array($agres)){ ?>
					<option value="<?= $agrow['fid'] ?>" <?php //($agent_id == $agrow['ownid']) ? 'selected' : '' ?>><?= $agrow['floor_no'] ?></option>
				<?php
				}
				?>
			</select>
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Agent Rep Name :</label>
            <input type="text" name="agent_rep_name" value="<?php echo $agent_rep_name;?>" id="txtRContact" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRContact">Agent Telephone Number :</label>
            <input type="text" name="agent_tel" value="<?php echo $agent_tel;?>" id="txtRContact" class="form-control" />
          </div>
      </div>
	  
	  <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Agent Email:</label>
            <input type="text" name="agent_email" value="<?php echo $agent_email;?>" id="txtRContact" class="form-control" />
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Contract Place :</label>
            <input type="text" name="contract_place" value="<?php echo $contract_place;?>" id="txtRContact" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRContact">Contract Type :</label>
            <input type="text" name="contract_type" value="<?php echo $contract_type;?>" id="txtRContact" class="form-control" />
          </div>
      </div>
	  
	  <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Rent per period</label>
            <input type="text" name="rent_per_peroid" value="<?php echo $rent_per_peroid;?>" id="txtRContact" class="form-control" />
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Tax :</label>
            <input type="text" name="tax" value="<?php echo $tax;?>" id="txtRContact" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRContact">Status :</label>
            <textarea name="status" class="form-control"><?php echo $status;?></textarea>
          </div>
      </div>
	  
	  <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Attach Witness Document</label>
            <input type="file" name="witness_document" class="form-control" />
			<?php if(!empty($witness_document)){
				echo '<a class="maxi" href="../uploads/contract/'.$witness_document.'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>';
			}
			?>
          </div>
      
		  <div class="form-group">
            <label for="txtRContact">Attach Contract Document :</label>
            <input type="file" name="contract_document" class="form-control" />
			<?php if(!empty($contract_document)){
				echo '<a class="maxi" href="../uploads/contract/'.$contract_document.'" download><img src="../uploads/doc.jpg" style="max-width:100px;"></a>';
			}
			?>
          </div>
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
        <input type="hidden" value="<?php echo $r_floor_no; ?>" name="hdnFloor"/>
        <input type="hidden" value="<?php echo $r_unit_no; ?>" name="hdnUnit"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
</form>
</section>

  	<?php

  }
  ?>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){
    $('#txtbuilding').on('change',function(){
        var buildID = $(this).val();
        if(buildID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'buildingid='+buildID,
                success:function(html){
                    $('#txtfloor').html(html);
                    $('#txtunit').html('<option value="">Select Floor first</option>'); 
                }
            }); 
        }else{
            $('#txtfloor').html('<option value="">Select Building first</option>');
            $('#txtunit').html('<option value="">Select Floor first</option>'); 
        }
    });
    
    $('#txtfloor').on('change',function(){
        var floorID = $(this).val();
        if(floorID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'floor_id='+floorID,
                success:function(html){
                    $('#txtunit').html(html);
                }
            }); 
        }else{
            $('#txtunit').html('<option value="">Select state Floor</option>'); 
        }
    });
});
</script>
<script>
 
function getbuilding(owner)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                      url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetbuilding.php?ownerid='+owner,
                    success: function(data){
                        //alert(data);
                        $('#txtbuilding').html(data);

                },
});
            }	
			function getfloor(building)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
					 url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetfloor.php?buildid='+building,
                   //  url: 'ajaxgetfloor.php?buildid='+building,
                    success: function(data){
                        //alert(data);
                        $('#txtfloor').html(data);

                },
});
            }	
			function getunits(floorno)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                     url: 'ajaxgetunits.php?floorid='+floorno,
                    success: function(data){
                        //alert(data);
                        $('#txtunit').html(data);

                },
});
            }	
			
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
