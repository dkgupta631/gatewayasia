<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_building_cat.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

if(gw_num($_SESSION['login_type']) != 5) {
  $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Category'",$link);
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['add']) == 1) {} else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}


$success = "none";
$name = '';

$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "building/add_buildingcatlist.php";
$id="";
$hdnid="0";
$image_building = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();
$message ='';
if(isset($_POST['txtcatad'])){
  if($_POST['maincategory']!=null && $_POST['txtName']!=null){
  
    $sql = "INSERT INTO tbl_complex_category(complex_main_cat,complex_cat_name, complex_cat_description, category_status) values('".$_POST['maincategory']."','".$_POST['txtName']."','".$_POST['txtdescription']."','active')";
    mysql_query($sql,$link);
    mysql_close($link);
    $message ='<div id="me" class="alert alert-success alert-dismissable">Successfully added Category...</div>';
  }else{
    $message = '<div id="me" class="alert alert-danger alert-dismissable">Please fill all fields</div>';
  }
  
}
  
  //mysql_close($link);




?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_3'];?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>building/addbuildingcatlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->

<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <?php echo $message; ?>
      <div class="box-header">
        <h3 style="color:red;font-weight:bold;" class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
        <div class="box-body">
        <div class="form-group">
          <label for="txtBName"><span style="color:red;">*</span><?php echo $_data['text_5'];?> :</label>
          <select name="maincategory" value="" id="txtBName" class="form-control">
            <option value="commercial">
              Commercial
            </option>
            <option value="non-commercial">
              Non-commercial
            </option>
          </select>
          
        </div>
        <div class="form-group">
          <label for="name"><span style="color:red;">*</span><?php echo $_data['text_6'];?> :</label>
          <input type="text" name="txtName" value="" id="txtname" class="form-control" />
          
        </div>
    <div class="form-group">
          <label for="txtBSecurityGuardMobile"><span style="color:red;">*</span><?php echo $_data['text_7'];?>:</label>
          <textarea name="txtdescription" id="" class="form-control"></textarea>
        </div>
    
       
        
        
       
        
        <div class="box-body">
          
          
         
          <div class="form-group fars pull-right">
            <input type="submit" name="txtcatad" class="btn btn-primary ouis" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
</div>
<!-- /.row -->
<script type="text/javascript">
function validateMe(){

  if($("#maincategory").val() == ''){
    
    $("#maincategory").focus();
    $("#maincategory").css('border','1px solid red');
    return false;
  }
  else if($("#txtName").val() == ''){
    $("#txtName").focus();
    $("#txtName").css('border','1px solid red');
    return false;
    
  }
  else{
    return true;
  }
}
</script>
<?php include('../footer.php'); ?>
