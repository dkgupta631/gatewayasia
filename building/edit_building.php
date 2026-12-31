<?php require_once __DIR__ . '/../php_compat.php'; require_once __DIR__ . '/../utility/gateway_site_keys.php'; ?><?php 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_building_info.php');
error_reporting(0);
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
// echo "<pre>";
// print_r($_SESSION); die;
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complex'",$link);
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

$success = "none";
$name = '';
$address = '';
$security_guard_mobile = '';
$secrataty_mobile = '';
$moderator_mobile = '';
$building_make_year = '';
$building_image = '';
$b_name = '';
$b_address = '';
$b_phone = '';
$branch_id = '';
$title = $_data['text_edit'];
$button_text = $_data['update_button_text'];
$form_url = WEB_URL . "building/add_building_info.php";
$id="";
$hdnid="0";
$image_building = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();
$subcat = '';
$landtype='';
$bktype ='';
$branch ='';
$landdirect ='';
$unitsaleprice  = '';
$unitrentprice  = '';
$latitude='';
$longitude= '';
$building_validation_errors = array();
if(isset($_POST['txtBName'])) {
  if(gw_trim((string)$_POST['txtBName']) === '') $building_validation_errors[] = 'Complex name is required.';
  $pincode_value = gw_trim((string)$_POST['txtBPincode']);
  if($pincode_value !== '' && !preg_match('/^[0-9]{4,10}$/', $pincode_value)) $building_validation_errors[] = 'Pincode must contain 4 to 10 digits only.';
  foreach(array('txtBSecurityGuardMobile' => 'Security contact', 'txtBSecrataryMobile' => 'Secretary contact', 'txtBModeratorMobile' => 'Moderator contact') as $mobile_field => $mobile_label) {
    $mobile_value = preg_replace('/[\s+()\-]/', '', isset($_POST[$mobile_field]) ? $_POST[$mobile_field] : '');
    if($mobile_value !== '' && (!ctype_digit($mobile_value) || gw_strlen($mobile_value) < 8 || gw_strlen($mobile_value) > 15)) $building_validation_errors[] = $mobile_label . ' must contain 8 to 15 digits.';
  }
  foreach(array('txtBTotalfloor' => 'Total floors', 'txtBTotalunits' => 'Total units') as $number_field => $number_label) {
    if(!isset($_POST[$number_field]) || !preg_match('/^[1-9][0-9]*$/', gw_trim((string)$_POST[$number_field]))) $building_validation_errors[] = $number_label . ' must be a positive whole number.';
  }
  foreach(array('txtBTotalsqft' => 'Total square meter', 'txtBprice' => 'Rent price range', 'txtsellprice' => 'Sale price range', 'txtusaleprice' => 'Unit minimum sale price', 'txtmaxsaleprice' => 'Unit maximum sale price', 'txturentprice' => 'Unit minimum rent price', 'txtmaxrentprice' => 'Unit maximum rent price') as $number_field => $number_label) {
    $number_value = gw_trim((string)$_POST[$number_field]);
    if($number_value !== '' && !preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/', $number_value)) $building_validation_errors[] = $number_label . ' must be a non-negative number.';
  }
}

if(isset($_POST['txtBName']) && empty($building_validation_errors)){
  //$sqlx = "DELETE FROM `tbl_add_building_info`";
  //mysql_query($sqlx,$link);
  $image_url = uploadImage();
    if($image_url == ''){
      $image_url = $_POST['img_exist'];
    }
$bookstatus="";
$booktype=$_POST['txtbookingtype'];
if($booktype=="rent")
{
$bookstatus="available_for_rent";
}
else if($booktype=="sale")
{
$bookstatus="available_for_sale";
}
else if($booktype=="both")
{
  $bookstatus="available_for_both";
}

if(isset($_POST['txtlandtype']) && $_POST['txtlandtype']) {
} else {
  $_POST['txtlandtype'] = 0;
}

if(isset($_POST['txtdeveloper']) && $_POST['txtdeveloper']) {
} else {
  $_POST['txtdeveloper'] = 0;
}

if(isset($_POST['txtusaleprice']) && $_POST['txtusaleprice']) {
} else {
  $_POST['txtusaleprice'] = 0;
}

if(isset($_POST['txturentprice']) && $_POST['txturentprice']) {
} else {
  $_POST['txturentprice'] = 0;
}

if(isset($_POST['txtmaxsaleprice']) && $_POST['txtmaxsaleprice']) {
} else {
  $_POST['txtmaxsaleprice'] = 0;
}

if(isset($_POST['txtmaxrentprice']) && $_POST['txtmaxrentprice']) {
} else {
  $_POST['txtmaxrentprice'] = 0;
}

      $sql = "UPDATE `tbl_add_building_info` SET `name`='".$_POST['txtBName']."',`address`='".$_POST['txtBAddress']."',`landmark`='".$_POST['txtBlandmark']."',`security_guard_mobile`='".$_POST['txtBSecurityGuardMobile']."',`secrataty_mobile`='".$_POST['txtBSecrataryMobile']."',`moderator_mobile`='".$_POST['txtBModeratorMobile']."',`building_make_year`='".$_POST['txtBMakeYear']."',`building_image`='".$image_url."',`branch_id`='0',`added_date`='".gw_date("Y-m-d")."',`city`='".$_POST['txtBCity']."',`state`='".$_POST['txtBState']."',`country`='".$_POST['txtBCountry']."',`pincode`='".$_POST['txtBPincode']."',`secretaryname`='".$_POST['txtBSecretaryName']."',`moderatorname`='".$_POST['txtBModeratorName']."',`specification`='".$_POST['txtBSpecification']."',`totalsqft`='".$_POST['txtBTotalsqft']."',`totalfloor`='".$_POST['txtBTotalfloor']."',`totalunits`='".$_POST['txtBTotalunits']."',`ownername`='".$_POST['txtdeveloper']."',building_price='".$_POST['txtBprice']."',building_sale_price='".$_POST['txtsellprice']."' ,building_availability='$bookstatus' ,`buildin_subcat_id`='".$_POST['txtSubcategory']."',`building_booking_type`='".$_POST['txtbookingtype']."',`plot_land_type_id`='".$_POST['txtlandtype']."',`plot_direction`='".$_POST['txtplotdir']."',`youtubelink`='".$_POST['txtyoutube']."',`unitsaleprice`='".$_POST['txtusaleprice']."',`unitrentprice`='".$_POST['txturentprice']."',`unitsale_max`='".$_POST['txtmaxsaleprice']."',`unitrent_max`='".$_POST['txtmaxrentprice']."',`location_latitude`='".$_POST['latitude']."',`location_longitude`='".$_POST['longitude']."' WHERE bldid='".$_GET['id']."'";
      
  if(mysql_query($sql,$link)){
          mysql_query("DELETE FROM `building_subadmins` WHERE building_id = '" . (int)$_GET['id'] . "'", $link);
          $blid= $_GET['id'];
          foreach ($_POST['subadmin_ids'] as $subadmin_id) {
            $sql_subadmin = "INSERT INTO `building_subadmins`(`building_id`, `subadmin_id`) VALUES ('$blid', '$subadmin_id')";
            mysql_query($sql_subadmin, $link);
        }

    //update unit status
    ////////////////////////
    //mysql_close($link);
if(isset($_FILES['file'])){
    $files  = $_FILES['file'];
    add_attachments($files, 'complex',$_GET['id'], '../uploads/complex/', $link, 1);
}
    $url = WEB_URL . 'building/addbuildinglist.php?m=up';
    header("Location: $url");

}
    else {
      //print_r($sql);
      die(mysql_error());
    }
  
}



  $result = mysql_query("SELECT a.* FROM tbl_add_building_info a where a.bldid='".$_GET['id']."' order by a.name",$link);
  while($row = mysql_fetch_array($result)){
    
    $name = $row['name'];
    $address = $row['address'];
    $landmark = $row['landmark'];
    $security_guard_mobile = $row['security_guard_mobile'];
    $secrataty_mobile = $row['secrataty_mobile'];
    $moderator_mobile = $row['moderator_mobile'];
    $building_make_year = $row['building_make_year'];
    
    $city = $row['city'];
    $state = $row['state'];
    $country = $row['country'];
    $pincode = $row['pincode'];
    
    $secretaryname = $row['secretaryname'];
    $moderatorname = $row['moderatorname'];
    $specification = $row['specification'];
    $totalsqft = $row['totalsqft'];
    $totalunits = $row['totalunits'];
    $totalfloor = $row['totalfloor'];
    $developername = $row['ownername'];
    $buildingprice = $row['building_price'];
    $buildingsaleprice = $row['building_sale_price'];
    $subcat  = $row['buildin_subcat_id'];
    $landtype  = $row['plot_land_type_id'];
    $bktype  = $row['building_booking_type'];
    $branch= $row['branch_id'];
    $landdirect  = $row['plot_direction'];
    $youtube  = $row['youtubelink'];

    $unitsaleprice  = $row['unitsaleprice'];
    $unitrentprice  = $row['unitrentprice'];
    $maxrentunitprice  = $row['unitrent_max'];
    $maxsaleunitprice  = $row['unitsale_max'];
    $latitude= $row['location_latitude'];
    $longitude=  $row['location_longitude'];
    //echo $row['building_image'];
    if($row['building_image'] != ''){
      $image_building = WEB_URL . 'img/upload/' . $row['building_image'];
      $img_track = $row['building_image'];
    }
  }
  //mysql_close($link);
  $subcatresult = mysql_query("SELECT * FROM tbl_complex_category where complex_cat_id = ".$subcat,$link);
    $arraysubcat =array();
    while($subcatrow = mysql_fetch_array($subcatresult)){
      $arraysubcat = $subcatrow;
    }
    $subadmin_result = mysql_query("SELECT subadmin_id FROM building_subadmins WHERE building_id = '" . (int)$_GET['id'] . "'", $link);
        $checkArrayValueAssignSubAdmins = [];
        while ($srow = mysql_fetch_array($subadmin_result)) {
            $checkArrayValueAssignSubAdmins[] = $srow['subadmin_id'];
        }
    //echo '<pre>';
    //print_r($arraysubcat);  
    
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
    if($files['name'][$key]!="")
    {

    $file_name  =   $related_id.$key.$files['name'][$key];
    $file_size  = $files['size'][$key];
    $file_tmp   = $files['tmp_name'][$key];
    $file_type  = $files['type'][$key];

    if(gw_num($file_size) > 2097152){
      $errors[]='File size must be less than 2 MB';
    }   
        
    $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','complex','$file_name','$status')";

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
  }
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_25'];?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info input-main">
      <div class="box-header">
        <h3 style="color:red;font-weight:bold;" class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <?php if(!empty($building_validation_errors)) { ?>
        <div class="alert alert-danger"><strong>Please correct the following:</strong><ul><?php foreach($building_validation_errors as $building_validation_error) { ?><li><?php echo gw_htmlspecialchars($building_validation_error, ENT_QUOTES, 'UTF-8'); ?></li><?php } ?></ul></div>
      <?php } ?>
      <form onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
        <div class="box-body">

        <div class="form-group">
            <label for="txtMaincategory"><span style="color:red;">*</span>Main Category :</label>
            <select name="txtmaincategory" id="maincat" class="form-control" required="required">
              <option value="">
                Select
              </option>
              <option value="commercial" <?php if($arraysubcat['complex_main_cat']=='commercial'){echo 'selected';} ?>>
                commercial
              </option>
              <option value="non-commercial" <?php if($arraysubcat['complex_main_cat']=='non-commercial'){echo 'selected';} ?>>
                non-commercial
              </option>

            </select>
          </div>
           <div class="form-group">
          <label for="txtSubcategory"><span style="color:red;">*</span>Sub Category :</label>
          <select id="subcat" name="txtSubcategory" class="form-control" required="required">
            <option value="<?php echo $arraysubcat['complex_cat_id']; ?>">
              <?php echo $arraysubcat['complex_cat_name']; ?>
            </option>
            
          </select>
        </div>
        <div class="form-group hiddenfieldclass">
            <label for="txtlandtype"><span style="color:red;">*</span>Land Type :</label>
             <select name="txtlandtype" id="txtlandtype" class="form-control" >
                  <option value="0">Select</option>
                  <?php 
                  $ors = mysql_query("SELECT * FROM tbl_land_type WHERE land_type_status='active'",$link);
                while($orows = mysql_fetch_array($ors)){?>
                  <option value="<?php echo $orows['land_type_id'];?>" <?php if(gw_eq($orows['land_type_id'],$landtype)){echo 'selected';} ?>><?php echo $orows['land_type_name'];?></option>
                  <?php } ?>
            </select>
            
          </div>

          <div class="form-group">
            <label for="txtBookingtype"><span style="color:red;">*</span>Booking Type :</label>
            <select name="txtbookingtype" id="maincat" class="form-control" required="required">
              <option value="">
                Select
              </option>
              <option value="rent" <?php if($bktype=='rent'){echo 'selected';} ?> >
                Rent
              </option>
              <option value="sale" <?php if($bktype=='sale'){echo 'selected';} ?>>
                Sale
              </option>
              <option value="both" <?php if($bktype=='both'){echo 'selected';} ?>>
                Both sale or rent
              </option>

            </select>
          </div>  
             <!-- <div class="form-group">
            <label for="txtBranchtype"><span style="color:red;">*</span>Branch :</label>
             <select class="form-control" name="ddlBranch" id="ddlBranch">
              <option value="">--Select Branch--</option>
              <?php 
            $result_branch = mysql_query("SELECT * FROM tblbranch order by branch_name ASC",$link);
          while($row_branch = mysql_fetch_array($result_branch)){?>
              <option value="<?php echo $row_branch['branch_id'];?>" <?php if(gw_eq($branch,$row_branch['branch_id'])){echo 'selected';}?> ><?php echo $row_branch['branch_name'];?></option>
              <?php } ?>
            </select>
          </div>-->
        <div class="form-group">
          <label for="txtBName"><span style="color:red;">*</span><?php echo $_data['text_5'];?> :</label>
          <input type="text" name="txtBName" value="<?php echo $name;?>" id="txtBName" class="form-control" />
        </div>
        
    <div class="form-group">
          <label for="txtBCity"><span style="color:red;">*</span><?php echo $_data['text_15'];?> :</label>
          <input type="text" name="txtBCity" value="<?php echo $city ;?>" id="txtBCity" class="form-control" />
        </div>
    <div class="form-group">
          <label for="txtBState"><span style="color:red;">*</span><?php echo $_data['text_16'];?> :</label>
          <select name="txtBState" id="txtBState" class="form-control" required="required">
            <option value="">--<?php echo $_data['text_26'];?>--</option>
       <option value="Phnom Penh" <?php if($state == 'Phnom Penh'){echo 'selected';}?>> Phnom Penh</option>
       <option value="Banteay Meanchey" <?php if($state == 'Banteay Meanchey'){echo 'selected';}?>> Banteay Meanchey Province</option>
       <option value="Battambang Province" <?php if($state == 'Battambang Province'){echo 'selected';}?>>Battambang Province</option>
       <option value="Kampong Cham Province"<?php if($state == 'Kampong Cham Province'){echo 'selected';}?>> Kampong Cham Province</option>
           
          </select>
        </div>
    <div class="form-group">
          <label for="txtBCountry"><span style="color:red;">*</span><?php echo $_data['text_17'];?> :</label>
             <input type="text" name="txtBCountry" value="<?php echo $country  ;?>" id="txtBCountry" class="form-control" required="required" />
        </div>
    <div class="form-group">
          <label for="txtBPincode"><span style="color:red;"></span><?php echo $_data['text_18'];?> :</label>
          <input type="text" name="txtBPincode" value="<?php echo $pincode;?>" id="txtBPincode" class="form-control" inputmode="numeric" pattern="[0-9]{4,10}" maxlength="10" />
        </div>
    <div class="form-group">
          <label for="txtBSecurityGuardMobile"><span style="color:red;"></span><?php echo $_data['text_7'];?>:</label>
          <input type="text" name="txtBSecurityGuardMobile" value="<?php echo $security_guard_mobile;?>" id="txtBSecurityGuardMobile" class="form-control" inputmode="numeric" pattern="[0-9]{8,15}" maxlength="15" />
        </div>
    <div class="form-group">
          <label for="txtBSecretaryName"><span style="color:red;"></span><?php echo $_data['text_23'];?>:</label>
          <input type="text" name="txtBSecretaryName" value="<?php echo $secretaryname;?>" id="txtBSecretaryName" class="form-control" />
        </div>
       <div class="form-group">
          <label for="txtBSecrataryMobile"><span style="color:red;"></span><?php echo $_data['text_8'];?>:</label>
          <input type="text" name="txtBSecrataryMobile" value="<?php echo $secrataty_mobile;?>" id="txtBSecrataryMobile" class="form-control" inputmode="numeric" pattern="[0-9]{8,15}" maxlength="15" />
        </div>
        <div class="form-group clear">
          <label for="txtBModeratorName"><span style="color:red;"></span><?php echo $_data['text_24'];?> :</label>
          <input type="text" name="txtBModeratorName" value="<?php echo $moderatorname;?>" id="txtBModeratorName" class="form-control" />
        </div>
        <div class="form-group">
          <label for="txtBModeratorMobile"><span style="color:red;"></span><?php echo $_data['text_9'];?> :</label>
          <input type="text" name="txtBModeratorMobile" value="<?php echo $moderator_mobile;?>" id="txtBModeratorMobile" class="form-control" inputmode="numeric" pattern="[0-9]{8,15}" maxlength="15" />
        </div>
        <div class="form-group">
          <label for="txtBMakeYear"><span style="color:red;"></span><?php echo $_data['text_10'];?> :</label>
          <select name="txtBMakeYear" id="txtBMakeYear" class="form-control">
            <option value="">--<?php echo $_data['text_14'];?>--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_year_setup order by y_id ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option <?php if(gw_eq($building_make_year , $rows['y_id'])){echo 'selected';}?> value="<?php echo $rows['y_id'];?>"><?php echo $rows['xyear'];?></option>
            <?php }//mysql_close($link); ?>
          </select>
        </div>
       </div>
        <div class="box-body">
     <div class="form-group">
            <label for="txtBSpecification"><span style="color:red;"></span><?php echo $_data['text_22'];?> :</label>
            <textarea name="txtBSpecification" id="txtBSpecification" class="form-control"><?php echo $specification; ?></textarea>
          </div>
          <div class="form-group">
            <label for="txtBTotalfloor"><span style="color:red;">*</span><?php echo $_data['text_19'];?> :</label>
            <input type="text" name="txtBTotalfloor" value="<?php echo $totalfloor;?>" id="txtBTotalfloor" class="form-control" />
          </div>
       <div class="form-group">
            <label for="txtBTotalunits"><span style="color:red;">*</span><?php echo $_data['text_27'];?> :</label>
            <input type="text" name="txtBTotalunits" value="<?php echo $totalunits ;?>" id="txtBTotalunits" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtBTotalsqft"><span style="color:red;"></span><?php //echo $_data['text_20'];?>Total Square Meter :</label>
            <input type="text" name="txtBTotalsqft" value="<?php echo $totalsqft ;?>" id="txtBTotalsqft" class="form-control" />
          </div>
        

          <div class="form-group hideplotdirect">
            <label for="txtplotdir"><span style="color:red;">*</span>Plot Direction :</label>
            <input type="text" name="txtplotdir" value="<?php echo $landdirect; ?>" id="txtplotdir" class="form-control" />
          </div>
          
          <div class="form-group">
            <label for="txtBprice"><span style="color:red;"></span>Rent Price Range :</label>
            <input type="text" name="txtBprice" value="<?php echo $buildingprice ;?>" id="txtBprice" class="form-control"/>
          </div>

          <div class="form-group">
            <label for="txtSprice"><span style="color:red;"></span>Sale Price Range :</label>
            <input type="text" name="txtsellprice" value="<?php echo $buildingsaleprice ;?>" id="txtsellprice" class="form-control"/>
          </div>



           <div class="form-group">
            <label for="txtusaleprice"><span style="color:red;"></span>Unit Minimum Price for Sale :</label>
            <input type="text" name="txtusaleprice" value="<?php echo $unitsaleprice ;?>" id="txtusaleprice"  class="form-control"/>
          </div>

          <div class="form-group">
            <label for="txtmaxsaleprice"><span style="color:red;"></span>Unit Maximum Price for Sale :</label>
            <input type="text" name="txtmaxsaleprice" value="<?php echo $maxsaleunitprice; ?>" id="txtmaxsaleprice" class="form-control"/>
          </div>

          <div class="form-group">
            <label for="txturentprice"><span style="color:red;"></span>Unit Minimum Price for Rent :</label>
            <input type="text" name="txturentprice" value="<?php echo $unitrentprice ;?>" id="txturentprice" class="form-control"/>
          </div>

           <div class="form-group">
            <label for="txtmaxrentprice"><span style="color:red;"></span>Unit maximum Price for Rent :</label>
            <input type="text" name="txtmaxrentprice" value="<?php echo $maxrentunitprice; ?>" id="txtmaxrentprice" class="form-control"/>
          </div>

         <div class="form-group">
            <label for="txtdeveloper"><span style="color:red;"></span><?php echo $_data['text_21'];?> :</label>
             <select name="txtdeveloper" id="txtdeveloper" class="form-control" <?php if(gw_num($_SESSION['login_type']) != 5){ ?> disabled <?php } ?>>
            <option value="">--<?php echo $_data['text_21'];?>--</option>
            <?php 
            $ors = mysql_query("SELECT * FROM tbl_add_admin",$link);
          while($orows = mysql_fetch_array($ors)){?>
            <option value="<?php echo $orows['aid'];?>" <?php if(gw_eq($developername , $orows['aid'])){echo 'selected';}?>><?php echo $orows['name'];?></option>
            <?php } ?>
             </select>
             <?php if(gw_num($_SESSION['login_type']) != 5){ ?><input type="hidden" name="txtdeveloper" value="<?php echo (int)$developername; ?>"><?php } ?>

    
            
          </div>
          <div class="form-group">
              <label for="subadmin_dropdown">Sub-Admins : <span style="color: red;">*</span></label>
    <select id="subadmin_dropdown" name="subadmin_ids[]" class="form-control multi_dropdown" multiple>
        <?php
        $subadmin_result = mysql_query("SELECT said, name FROM tbl_sub_admin where status=1");
        while ($srow = mysql_fetch_array($subadmin_result)) {
            $selected = gw_in_array($srow['said'], $checkArrayValueAssignSubAdmins) ? 'selected' : '';
            echo '<option value="' . gw_htmlspecialchars($srow['said']) . '" ' . $selected . '>' . gw_htmlspecialchars($srow['name']) . '</option>';
        }
        ?>
    </select>
              </div>
          <div class="form-group">
          <label for="txtyoutube">Youtube link :(Add video code only)</label>
          <input type="text" name="txtyoutube" value="<?php echo $youtube;?>" id="txtyoutube" class="form-control" />
        </div>
          <div class="form-group clear">
            <label for="Prsnttxtarea"><?php echo $_data['text_13'];?> :</label>
            <img class="form-control" src="<?php echo $image_building; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
           <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
      
           <table width="791" class="table table-striped tablcss ">
   
      <tr>
           <?php
       $related_id = $_GET['id'];
    

       $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='complex' AND status = 1");
      while($row2 = mysql_fetch_array($imgresult)){ ?>
        <td>
          
           <?php   
        echo '<a class="maxi" href="../uploads/complex/'.$row2['imgpath'].'" download><img src="../uploads/complex/'.$row2['imgpath'].'" style="max-width:100px;"></a>';

          echo '<a id="'.$row2['upload_id'].'" href="#" class="trash">Delete</a>';
            ?>
        </td>
        <?php  }  ?>
      </tr>
    
  </table>
          



      <div class="form-group clear">
            <div id="filediv" class="arra"><input name="file[]" type="file" id="file" /></div>
              <input type="button" id="add_more" class="upload" value="Add More Images"/>
      </div>


        <div class="form-group">
          <label for="txtBAddress"><span style="color:red;"></span><?php echo $_data['text_6'];?> :</label>
          <textarea name="txtBAddress" id="txtBAddress" class="form-control"><?php echo $address;?></textarea>
        </div>

        <div class="form-group">
            <label for="txtBAddress"><span style="color:red;"></span>Landmark :</label>
            <textarea name="txtBlandmark" id="txtBlandmark" class="form-control"><?php echo $landmark;?></textarea>          
        </div>

        <div class="form-group">
          <label for="latitude">Latitude :</label>
          <input type="text" name="latitude" value="<?php echo $latitude; ?>" id="latitude">
          <label for="longitude">Longitude :</label>
          <input type="text" name="longitude" value="<?php echo $longitude; ?>" id="longitude">
        </div>




         <div style="padding:10px">
            <div id="map"></div>
        </div> 

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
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

  $(function(){
        $('.trash').click(function(){
            var del_id= $(this).attr('id');
            
          // var ownid= $("#hdn").val()
          //  var $ele = $(this).parent().parent();
           // var el = this;
            $.ajax({
                type:'POST',
                url:'delete_building_img.php?id='+del_id,
                data:del_id,
                success: function(data){
                    location.reload();
                    }

                })
            })
    });
$(document).ready(function(){


     var maincat = $('#maincat').val();
           var subcat = $('[name=txtSubcategory]').val();
           if(subcat=='19' || subcat=='13'){
              $('.hideplotdirect').show();
              $('[name=txtplotdir]').attr( "required","" );
           }else{
               $('.hideplotdirect').hide();
                $('[name=txtplotdir]').removeAttr( "required" );
           }
           if(maincat=='non-commercial' && subcat=='19'){
            $('.hiddenfieldclass').show();
            $('[name=txtlandtype]').attr( "required","" );

          }else{
            $('.hiddenfieldclass').hide();
            $('[name=txtlandtype]').removeAttr( "required" );
          }




  $('body').on('change', '#maincat', function(){
          var maincat = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."building/ajaxselectsubcat.php"; ?>',
          
          data: {maincat : maincat},
          success: function(data){
            $('#subcat').html(data);
           
          },
         
        });
        });
  $('body').on('change', '[name=txtSubcategory]', function(){
           var maincat = $('#maincat').val();
           var subcat = $(this).val();
           if(subcat=='19' || subcat=='13'){
              $('.hideplotdirect').show();
              $('[name=txtplotdir]').attr( "required","" );
           }else{
               $('.hideplotdirect').hide();
                $('[name=txtplotdir]').removeAttr( "required" );
           }
           if(maincat=='non-commercial' && subcat=='19'){
            $('.hiddenfieldclass').show();
            $('[name=txtlandtype]').attr( "required","" );

          }else{
            $('.hiddenfieldclass').hide();
            $('[name=txtlandtype]').removeAttr( "required" );
          }
        });

 });

function validateMe(){
  var invalidMessage = '';
  var invalidField = null;
  function fail(field, message) { if(!invalidField) { invalidField = field; invalidMessage = message; } }
  if($.trim($("#txtBName").val()) === '') fail("#txtBName", "Name is Required.");
  var pincode = $.trim($("#txtBPincode").val());
  if(pincode !== '' && !/^[0-9]{4,10}$/.test(pincode)) fail("#txtBPincode", "Pincode must contain 4 to 10 digits only.");
  $("#txtBSecurityGuardMobile, #txtBSecrataryMobile, #txtBModeratorMobile").each(function(){
    var mobile = $.trim($(this).val()).replace(/[\s+()\-]/g, '');
    if(mobile !== '' && (!/^[0-9]+$/.test(mobile) || mobile.length < 8 || mobile.length > 15)) fail(this, "Mobile number must contain 8 to 15 digits.");
  });
  $("#txtBTotalfloor, #txtBTotalunits").each(function(){
    if(!/^[1-9][0-9]*$/.test($.trim($(this).val()))) fail(this, "Total floors and total units must be positive whole numbers.");
  });
  $("#txtBTotalsqft, #txtBprice, #txtsellprice, #txtusaleprice, #txtmaxsaleprice, #txturentprice, #txtmaxrentprice").each(function(){
    var value = $.trim($(this).val());
    if(value !== '' && !/^[0-9]+(?:\.[0-9]{1,2})?$/.test(value)) fail(this, "Numeric values cannot contain letters or negative amounts.");
  });
  if(invalidField) {
    alert(invalidMessage);
    $(invalidField).focus();
    return false;
  }
  /*else if($("#txtBAddress").val() == ''){
    alert("Address is Required !!!");
    $("#txtBAddress").focus();
    return false;
  }*/
  /*else if($("#txtBSecurityGuardMobile").val() == ''){
    alert("Security Guard Number is Required !!!");
    $("#txtBSecurityGuardMobile").focus();
    return false;
  }
  else if($("#txtBSecrataryMobile").val() == ''){
    alert("Secratary Number is Required !!!");
    $("#txtBSecrataryMobile").focus();
    return false;
  }
  else if($("#txtBModeratorMobile").val() == ''){
    alert("Moderator Number is Required !!!");
    $("#txtBModeratorMobile").focus();
    return false;
  }
  else if($("#txtBMakeYear").val() == ''){
    alert("Year is Required !!!");
    $("#txtBMakeYear").focus();
    return false;
  }
  else if($("#txtBlName").val() == ''){
    alert("Builder Name is Required !!!");
    $("#txtBlName").focus();
    return false;
  }
  else if($("#txtBlAddress").val() == ''){
    alert("Builder Address is Required !!!");
    $("#txtBlAddress").focus();
    return false;
  }
  else if($("#txtBlPhone").val() == ''){
    alert("Builder Phone is Required !!!");
    $("#txtBlPhone").focus();
    return false;
  }*/
  return true;
}
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo rawurlencode(gatewayAsiaSiteKey('maps')); ?>&callback=initMap"
        async defer></script>
<script type="text/javascript">
        var map;
        
        function initMap() {      

            var latitude = 11.608244590284505; // YOUR LATITUDE VALUE
            var longitude = 104.95132112436158; // YOUR LONGITUDE VALUE
            
            var myLatLng = {lat: latitude, lng: longitude};
            
            map = new google.maps.Map(document.getElementById('map'), {
              center: myLatLng,
              zoom: 8,
              disableDoubleClickZoom: true, // disable the default map zoom on double click
            });
            
            // Update lat/long value of div when anywhere in the map is clicked    
            google.maps.event.addListener(map,'click',function(event) {                
                //document.getElementById('latclicked').innerHTML = event.latLng.lat();
        
                //document.getElementById('longclicked').innerHTML =  event.latLng.lng();
        var aaa=event.latLng.lat()+','+event.latLng.lng();
        //alert(aaa);
        //alert('https://maps.googleapis.com/maps/api/geocode/json?latlng='+aaa+'&key=<?php echo rawurlencode(gatewayAsiaSiteKey('maps')); ?>');
            $.ajax({
          url: 'https://maps.googleapis.com/maps/api/geocode/json?latlng='+aaa+'&key=<?php echo rawurlencode(gatewayAsiaSiteKey('maps')); ?>',
          type: 'post',
          success: function(response) {
           //$('#target').html(response);
            //var json = $.parseJSON(data); // create an object with the key of the array
            //var obj = jQuery.parseJSON(response);
            //alert(response.results[0].formatted_address);
            console.log(response);
            
            $('#latitude').val(event.latLng.lat());
            $('#longitude').val(event.latLng.lng());
            
            var fulltext ='';
            var innertext='';
           fulltext+=$('#map .title.full-width').text()+' ';
              $( ".address-line" ).each(function() {
                fulltext+=$( this ).text()+' ,';
                
              });
              
              if(fulltext!=' '){
                $('#txtBAddress').val(fulltext);
                
            }else{
              $('#txtBAddress').val(response.results[1].formatted_address);
             
            }
            //alert($('#map .title.full-width').text());
                // alert(response); 
          }
          //data: JSON.stringify(person)
        });
        
            });
            
            // Update lat/long value of div when you move the mouse over the map
            google.maps.event.addListener(map,'mousemove',function(event) {
                //document.getElementById('latmoved').innerHTML = event.latLng.lat();
                //document.getElementById('longmoved').innerHTML = event.latLng.lng();
            });
                    
            var marker = new google.maps.Marker({
              position: myLatLng,
              map: map,
              //title: 'Hello World'
              
              // setting latitude & longitude as title of the marker
              // title is shown when you hover over the marker
              title: latitude + ', ' + longitude 
            });    
            
            // Update lat/long value of div when the marker is clicked
            marker.addListener('click', function(event) {              
              //document.getElementById('latclicked').innerHTML = event.latLng.lat();
              //document.getElementById('longclicked').innerHTML =  event.latLng.lng();
            });
            
            // Create new marker on double click event on the map
            google.maps.event.addListener(map,'dblclick',function(event) {
                var marker = new google.maps.Marker({
                  position: event.latLng, 
                  map: map, 
                  title: event.latLng.lat()+', '+event.latLng.lng()
                });
                
                // Update lat/long value of div when the marker is clicked
                marker.addListener('click', function() {
                  //document.getElementById('latclicked').innerHTML = event.latLng.lat();
                  //document.getElementById('longclicked').innerHTML =  event.latLng.lng();
                });            
            });
            
            // Create new marker on single click event on the map
            /*google.maps.event.addListener(map,'click',function(event) {
                var marker = new google.maps.Marker({
                  position: event.latLng, 
                  map: map, 
                  title: event.latLng.lat()+', '+event.latLng.lng()
                });                
            });*/
        }
        </script>

    <script type="text/javascript">
        $('body').on('change', '#txtdeveloper', function(){
            var dev = '';
            var unit = 0;

            if($('#txtdeveloper').val()) {
                dev = $('#txtdeveloper').val();
            }

            if($('#txtBTotalunits').val()) {
                unit = $('#txtBTotalunits').val();
            }

            if(dev && unit) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."building/ajax_check_unit.php"; ?>',
              
                    data: {dev : dev, unit : unit, type : 'check_unit'},
                    dataType:"json",  
                    success: function(data){
                        if(data['error'] == 1) {

                        } else if(data['error'] == 2) {
                            $('#txtBTotalunits').val(data['applicable_unit']);

                            alert('Active Unit Applicable Per Complex : '+data['applicable_unit']);
                        } else {
                            $('#txtBTotalunits').val(1);

                            alert("please Select Developer and enter total units");
                        }
                    },             
                });
            } else {
                alert("please Select Developer and enter total units");
            }
        });

        $('body').on('change', '#txtBTotalunits', function(){
            var dev = '';
            var unit = 0;

            if($('#txtdeveloper').val()) {
                dev = $('#txtdeveloper').val();
            }

            if($('#txtBTotalunits').val()) {
                unit = $('#txtBTotalunits').val();
            }

            if(dev && unit) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."building/ajax_check_unit.php"; ?>',
              
                    data: {dev : dev, unit : unit, type : 'check_unit'},
                    dataType:"json",  
                    success: function(data){
                        if(data['error'] == 1) {

                        } else if(data['error'] == 2) {
                            $('#txtBTotalunits').val(data['applicable_unit']);

                            alert('Active Unit Applicable Per Complex : '+data['applicable_unit']);
                        } else {
                            $('#txtBTotalunits').val(1);

                            alert("please Select Developer and enter total units");
                        }
                    },             
                });
            }/* else {
                alert("please Select Developer and enter total units");
            }*/
        });
        $(document).ready(function() {
        $('.multi_dropdown').multiselect({
        includeSelectAllOption: true,
        nonSelectedText: '---Select---',
        enableFiltering: true,
        buttonWidth: '100%',
        maxHeight: 200 
    });
    let login_type = '<?php $_SESSION['login_type'] ?>';
    if(login_type !=5){
        $('.multi_dropdown').multiselect('disable');
    }
        
    

       
    });
    
    </script>
    
<?php include('../footer.php'); ?>
