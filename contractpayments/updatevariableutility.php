<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_employee.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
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
  
    $readingdate=formatdatefordb($_POST['readingdate']);
    $startdate=formatdatefordb($_POST['fromdate']);
    $enddate=formatdatefordb($_POST['todate']);

  $sql = "INSERT INTO tbl_variable_utility_data(v_unit_id,v_utility_id, v_meter_no, v_unit_utility_id,v_amount_per_unit,v_start_reading,v_end_reading,v_unit_consumed,v_time_taken,v_from_date,v_to_date,v_amount,v_status) values('$_POST[unit]','$_POST[utility]','$_POST[meterno]','$_POST[unit_utility_id]','$_POST[amountperutility]','$_POST[startreading]','$_POST[endreading]','$_POST[unitconsumed]','".$readingdate."','".$startdate."','".$enddate."','$_POST[amount]','1')";
  mysql_query($sql,$link);
   $last_id = mysql_insert_id();
    
  $url = WEB_URL . 'contractpayments/variable_utility_payment.php?m=add';
  header("Location: $url");
  
}
else{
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

  return $datearray[2].'-'.$datearray[1].'-'.$datearray[0];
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
            <label for="unit"><?php echo 'Unit';?> <span style="color:red;">*</span> :</label>
            <select name="unit" id="unit" class="form-control" required="required">
              <option value="">--Select Unit--</option>
              <?php 
            $result_type = mysql_query("SELECT * FROM tbl_add_unit order by uid ASC",$link);
          while($row_type = mysql_fetch_array($result_type)){
          ?>
              <option <?php if(gw_eq($units,$row_type['uid'])){ echo 'selected'; } ?> value="<?php echo $row_type['uid'];?>"><?php echo $row_type['unit_no'];?></option>
              <?php }?>
            </select>
          </div>


          <div class="form-group">
            <label for="utility"><?php echo 'Utilities';?> <span style="color:red;">*</span> :</label>
            <select name="utility" id="utility" class="form-control" required="required">
              <option value="">--Select Utility--</option>
              <?php
                if($units!=''){
                  $result_utility = mysql_query("SELECT tbl_unit_utility.*,tbl_utility_master.utility_master_name from tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_unit_utility.utility_mastr_id = tbl_utility_master.utility_master_id where  utility_unit_primary_id='".(int)$units."' AND unit_u_fixed_flag='0'",$link);
          
          
          while($row_emp = mysql_fetch_array($result_utility)){ ?>
            
            <option <?php if(gw_eq($utilitys,$row_emp['utility_mastr_id'])){ echo 'selected';  } ?> value="<?= $row_emp['utility_mastr_id'] ?>"><?= $row_emp['utility_master_name'] ?></option>

          <?php }

          
                }

               ?>
            </select>
            <input type="hidden" name="unit_utility_id" value="<?= $unitutilitymstrid ?>">
          </div>


          <div class="form-group">
            <label for="meterno">Meter NO <span style="color:red;">*</span> :</label>
            <input value="<?= $mnos ?>" type="text" name="meterno" id="meterno" class="form-control" required="required" readonly="" />
          </div>
          <div class="form-group">
            <label for="amountperutility"> Amount per unit <span style="color:red;">*</span> :</label>
            <input value="<?= $amntperunit ?>" type="text" name="amountperutility"  id="amountperutility" class="form-control" required="required" readonly="" />
          </div>
          <div class="form-group">
            <label for="startreading">Start Reading <span style="color:red;">*</span> :</label>
            <input value="<?= $startrdng ?>" type="text" name="startreading"  id="startreading" class="form-control" required="required" />
          </div>
          <div class="form-group">
            <label for="endreading">End Reading <span style="color:red;">*</span> :</label>
            <input value="<?= $endrdng ?>" type="text" name="endreading"  id="endreading" class="form-control" required="required" />
          </div>
         
         
          <div class="form-group">
            <label for="unitconsumed">Unit Consumed <span style="color:red;">*</span> :</label>
            <input value="<?= $unitconsumeds ?>" type="text" name="unitconsumed" id="unitconsumed" class="form-control" required="required" readonly="" />
          </div>
          
          <div class="form-group">
            <label for="chkRStaus">Reading Date</label>
            
            <input value="<?= $rdngdate ?>" type="text" name="readingdate"  id="readingdate" class="form-control datepicker" />
          </div>
          
           <div class="form-group">
            <label for="chkRStaus">From Date</label>
            
            <input value="<?= $strtdate ?>" type="text" name="fromdate"  id="fromdate" class="form-control datepicker" />
          </div>  

          <div class="form-group">
            <label for="chkRStaus">To Date</label>
            
            <input value="<?= $enddt ?>" type="text" name="todate" value="" id="todate" class="form-control datepicker" />
          </div>  

          <div class="form-group">
            <label for="chkRStaus">Amount</label>
            
            <input value="<?= $amnts ?>" type="text" name="amount" value="" id="amount" class="form-control" readonly="" />
          </div>  
      
      
      
            
           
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
<script >

   
  
   $('body').on('change', '#unit', function(event){

       var unitid=$(this).val();
     $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajaxgetvariableutilitydetail.php"; ?>',
          
          data: {unitid:unitid,type:'getutilmast'},
          success: function(data){
            $('#utility').html(data);
          },
         
        });

   });

   $('body').on('change', '#utility', function(event){

       var utility=$(this).val();
       var unit= $('#unit').val();
     $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajaxgetvariableutilitydetail.php"; ?>',
          dataType: "json",

          data: {utility:utility,unit:unit,type:'getunitutil'},
          success: function(data){
            if(data){
              $('#meterno').val(data.unit_u_meter_no);
              $('#amountperutility').val(data.unit_u_amount_per_unit);
              $('[name=unit_utility_id]').val(data.unit_utility_id);
            }
          },
         
        });

   });

   $('body').on('keyup', '#startreading, #endreading', function(event){
    var startreading = $('#startreading').val();
    var endreading = $('#endreading').val();
    var amountperunit = $('#amountperutility').val();
    var consumedunit = 0;
    
    var amount=0;
    if(parseInt(startreading)<parseInt(endreading)){
      
      if(amountperunit!=''){
        consumedunit= (endreading-startreading);
        amount = consumedunit*amountperunit;
        
      }
    }

    $('#amount').val(amount);
    $('#unitconsumed').val(consumedunit);

   });


</script>
<?php include('../footer.php'); ?>
