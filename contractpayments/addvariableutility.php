<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_employee.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];


$success = "none";
$units = '';
$utilitys = '';
$mnos = '';
$unitutilitymstrid = '';
$amntperunit = '';
$startrdng = '';
$endrdng = 0;
$unitconsumeds = '';
$rdngdate = '';
$strtdate = '';
$enddt = '';
$amnts = '';
$title = 'Add New Variable Utility';
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_employee_successfully'];
$form_url = WEB_URL . "contractpayments/addvariableutility.php";
$id="";
$hdnid="0";
$image_emp = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if(isset($_POST['submit'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Variable Utility Service'",$link);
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
	    //print_r($_POST);
	    $count=gw_count($_POST['utility']);
	    for($i=0;gw_rel($i, '<', $count);$i++){
            		$readingdate=formatdatefordb($_POST['readingdate'][$i]);
            		$startdate=formatdatefordb($_POST['fromdate'][$i]);
            		$enddate=formatdatefordb($_POST['todate'][$i]);
            
            	$sql = "INSERT INTO tbl_variable_utility_data(user_id,v_unit_id,v_utility_id, v_meter_no, v_unit_utility_id,v_amount_per_unit,v_start_reading,v_end_reading,v_unit_consumed,v_time_taken,v_from_date,v_to_date,v_amount,v_status,invoice_id) values('".$user_id."','".$_POST['unit']."','".$_POST['utility'][$i]."','".$_POST['meterno'][$i]."','".$_POST['unit_utility_id'][$i]."','".$_POST['amountperutility'][$i]."','".$_POST['startreading'][$i]."','".$_POST['endreading'][$i]."','".$_POST['unitconsumed'][$i]."','".$readingdate."','".$startdate."','".$enddate."','".$_POST['amount'][$i]."','1','".$_POST['invoiceids']."')";
            	mysql_query($sql,$link);
            	 $last_id = mysql_insert_id();
            	 
	    }
		
	$url = WEB_URL . 'contractpayments/variable_utility_payment.php?m=add';
	header("Location: $url");
	
}else{
	$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Variable Utility Service'",$link);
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
	$readingdate=formatdatefordb($_POST['readingdate']);
		$startdate=formatdatefordb($_POST['fromdate']);
		$enddate=formatdatefordb($_POST['todate']);
	$sql = "UPDATE `tbl_variable_utility_data` SET `v_unit_id`='".$_POST['unit']."',`v_utility_id`='".$_POST['utility']."',`v_meter_no`='".$_POST['meterno']."',`v_unit_utility_id`='".$_POST['unit_utility_id']."',`v_amount_per_unit`='".$_POST['amountperutility']."',`v_start_reading`='".$_POST['startreading']."',`v_end_reading`='".$readingdate."',`v_unit_consumed`='".$_POST['unitconsumed']."',`v_time_taken`='".$_POST['txtEmpDate']."',`v_from_date`='".$startdate."',`v_to_date`='".$enddate."',`v_amount`='".$_POST['amount']."' WHERE eid='".$_GET['id']."'";
	mysql_query($sql,$link);
	$url = WEB_URL . 'contractpayments/addvariableutility.php?m=up';
	header("Location: $url");
}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_variable_utility_data where variable_id = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		
		$units = $row['v_unit_id'];
		$utilitys = $row['v_utility_id'];
		$mnos = $row['v_meter_no'];
		$unitutilitymstrid = $row['v_unit_utility_id'];
		$amntperunit = $row['v_amount_per_unit'];
		$startrdng = $row['v_start_reading'];
		$endrdng = $row['v_end_reading'];
		$unitconsumeds = $row['v_unit_consumed'];
		$rdngdate = $row['v_time_taken'];
		$strtdate = $row['v_from_date'];
		$enddt = $row['v_to_date'];
		$amnts = $row['v_amount'];



		
		
		$hdnid = $_GET['id'];
		$title = 'Update Variable Utility';
		$button_text =$_data['update_button_text'];
		$successful_msg="Update Successfully";
		$form_url = WEB_URL . "contractpayments/addvariableutility.php?id=".$_GET['id'];
	}
	
	//mysql_close($link);

}

function formatdatefordb($datevalue){
	$datearray=gw_explode("/",$datevalue);

	return $datearray[2].'-'.$datearray[0].'-'.$datearray[1];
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
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>contractpayments/variable_utility_payment.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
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
      <form id="utilityvariablesubmit"  action="<?php echo $form_url; ?>" onsubmit="return submitResult();" method="post" enctype="multipart/form-data">
        <div class="box-body">

            <div class="fullwidthvutil">
        	 <div class="form-group">
            <label for="unit"><?php echo 'Unit';?> <span style="color:red;">*</span> :</label>
            <select name="unit" id="unit" class="form-control unitsearchselect" required="required">
              <option value="">--Select Unit--</option>
              <?php 
				  	$result_type = mysql_query("SELECT * FROM tbl_add_unit order by uid ASC",$link);
					while($row_type = mysql_fetch_array($result_type)){
				  ?>
              <option <?php if(gw_eq($units,$row_type['uid'])){ echo 'selected'; } ?> value="<?php echo $row_type['uid'];?>"><?php echo $row_type['unit_no'];?></option>
              <?php }?>
            </select>
          </div>
        </div>

        <div id="contentvutilform">
            
        </div>


        </div>
          
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->

<style>
    .fullwidthvutil {
        width: 100%;
        float: left;
    }
    .utilityvseprow {
    width: 100%;
    float: left;
    background-color: #dedfd8;
    margin-top: 18px;
    padding: 10px 0px;
}
    .classfordeletebtnnew {

    margin-right: 15px;
    margin-top: 24px;

}
</style>
<script >

	 
	
	 $('body').on('change', '#unit', function(event){

       var unitid=$(this).val();
	   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajaxgetvariableutilityformfield.php"; ?>',
          
          data: {unitid:unitid,type:'getutilmast'},
          success: function(data){
          	$('#contentvutilform').html(data);
          },
         
        });

	 });

// 	 $('body').on('change', '#utility', function(event){

//       var utility=$(this).val();
//       var unit= $('#unit').val();
// 	   $.ajax({
//           type: 'POST',
//           url: '<?php //echo WEB_URL."ajax/ajaxgetvariableutilitydetail.php"; ?>',
//           dataType: "json",

//           data: {utility:utility,unit:unit,type:'getunitutil'},
//           success: function(data){
//           	if(data){
//           		$('#meterno').val(data.unit_u_meter_no);
//           		$('#amountperutility').val(data.unit_u_amount_per_unit);
//           		$('[name=unit_utility_id]').val(data.unit_utility_id);
//           	}
//           },
         
//         });

// 	 });

	 $('body').on('change', '.invoicesearchselect', function(event){

      var invoceid=$(this).val();
      
	   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajaxgetvariableutilitydetail.php"; ?>',
          

          data: {invoceid:invoceid,type:'getdateinvoice'},
          success: function(data){
            if(invoceid!=""){
          	    $('#invoicedatespan').html(data);
            }else{
                $('#invoicedatespan').html('');
            }
          },
         
        });

	 });
	 
	 $('body').on('click', '.deletebtnevents', function(event){
	     $(this).parent().parent().remove();
	 });

	 $('body').on('keyup', '.startreading, .endreading', function(event){
	 	var startreading = $(this).parent().parent().find('.startreading').val();
	 	var endreading = $(this).parent().parent().find('.endreading').val();
	 	var amountperunit = $(this).parent().parent().find('.amountperutility').val();
	 	var consumedunit = 0;
	 	
	 	var amount=0;
	 	if(parseInt(startreading)<parseInt(endreading)){
	 		
	 		if(amountperunit!=''){
	 			consumedunit= (endreading-startreading);
	 			amount = consumedunit*amountperunit;
	 			
	 		}
	 	}

	 	$(this).parent().parent().find('.amount').val(amount);
	 	$(this).parent().parent().find('.unitconsumed').val(consumedunit);

	 });
	  function submitResult(){
	      
                if ( confirm("Are you sure you want to add data?") == false ) {
                  return false ;
               } else {
                  return true ;
               }
	  }
	 


</script>
<?php include('../footer.php'); ?>
