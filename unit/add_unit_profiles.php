<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_unit.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
error_reporting(0);
$profile_code = '';
$last_up_id ='';

$last_up_id_res = mysql_query("SELECT * FROM unit_profiles Order By unit_profile_id DESC LIMIT 1",$link);
if($last_up_id_row = mysql_fetch_array($last_up_id_res)) {
  $last_up_id = $last_up_id_row['profile_code'];
}

$year = gw_date('Y');
$max_id = "000001";
$max_st = "UNP/";
$max_st = $max_st.$year.'-';
$profile_code = $max_st.$max_id;
if($last_up_id) {
  $max = $last_up_id;
  // echo $max;
  if(($max)) {
      $max_no = gw_substr($max, 9);
      $max_y = gw_substr($max, 4);
      $max_yr = gw_explode('-', $max_y);

      if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
        $increment = (int)$max_no + 1;
        $profile_code = $max_st.sprintf("%06d", $increment);
      }
  }
}

$success = "none";
$floor_no = '';
$unit_no = '';
$branch_id = '';
$profile_name = '';
$profile_desc = '';
$title = 'Unit Profiles';
$unit_gd = '';
$unit_sd = '';
$unit_at = '';
$unit_lt = '';
$unit_bedn = '';
$unit_batn = '';
$unit_baln = '';
$unit_stn = '';
$unit_ssq = '';
$unit_gyn = '';
$unit_tyn = '';
$unit_cpn = '';
$unit_wmc = '';
$unit_frn = '';
$unit_ovn = '';
$unit_ac = '';
$unit_hp = '';
$unit_cp = '';
$unit_in = '';
$unit_sec = '';
$unit_ct = '';
$unit_wyn = '';
$unit_myn = '';
$unit_pic = '';
$unit_ras = '';
$unit_rra = '';
$unit_sta = '';
$unit_rti = '';
$unit_status = '';
$car_parking_no = $car_parking_desc = '';
$building_id = 0;
$building_floor_id=0;
$unitsaleprice = '';
$pslotno=1;
$pslottype=0;
$unitbooktype = '';
$youtube ='';
$ownerunit='';
$availability_status=1;



$button_text = $_data['save_button_text'];
$successful_msg = $_data['add_unit_successfully'];
$form_url = WEB_URL . "unit/add_unit_profiles.php";
$id="";
$hdnid="0";

if (isset($_GET['copy_id']) && $_GET['copy_id'] != '') {
    $result = mysql_query("SELECT * FROM unit_profiles where unit_profile_id = '" . $_GET['copy_id'] . "'", $link);
    while ($row = mysql_fetch_array($result)) {
        $profile_name = $row['profile_name'];
        $profile_desc = $row['profile_desc'];
        $unit_gd = $row['gd'];
        $unit_sd = $row['sd'];
        $unit_at = $row['at'];
        $unit_lt = $row['lt'];
        $unit_bedn = $row['bedn'];
        $unit_batn = $row['batn'];
        $unit_baln = $row['baln'];
        $unit_stn = $row['stn'];
        $unit_ssq = $row['ssq'];
        $unit_gyn = $row['gyn'];
        $unit_tyn = $row['tyn'];
        $unit_cpn = $row['cpn'];
        $unit_wmc = $row['wmc'];
        $unit_frn = $row['frn'];
        $unit_ovn = $row['ovn'];
        $unit_ac = $row['ac'];
        $unit_hp = $row['hp'];
        $unit_cp = $row['cp'];
        $unit_in = $row['unit_in'];
        $unit_sec = $row['sec'];
        $unit_ct = $row['ct'];
        $unit_wyn = $row['wyn'];
        $unit_myn = $row['myn'];
        $unit_ras = $row['ras'];
        $unit_rra = $row['rra'];
        $unit_rti = $row['rti'];
        $unit_status = $row['status'];
        $car_parking_no = $row['car_parking_no'];
        $car_parking_desc = $row['car_parking_desc'];
        $unitsaleprice = $row['unit_sale_price'];
        $youtube = $row['youtubelink'];
    }
}

if(isset($_POST['profile_name'])){ 
    if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Profiles'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              redirectTo( WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sql = "INSERT INTO `unit_profiles`(profile_code,profile_name,profile_desc,gd,sd,at,lt,bedn,batn,baln,stn,ssq,gyn,tyn,cpn,wmc,frn,ovn,ac,hp,cp,unit_in,sec,ct,wyn,myn,ras,rra,rti,car_parking_no,car_parking_desc,unit_sale_price,youtubelink,status) values('$_POST[profile_code]','$_POST[profile_name]','$_POST[profile_desc]','$_POST[txtgd]','$_POST[txtsd]','$_POST[txtat]','$_POST[txtlt]','$_POST[txtbedn]','$_POST[txtbatn]','$_POST[txtbaln]','$_POST[txtstn]','$_POST[txtssq]','$_POST[txtbgyn]','$_POST[txtbtyn]','$_POST[txtcpn]','$_POST[txtwmc]','$_POST[txtfrn]','$_POST[txtovn]','$_POST[txtac]','$_POST[txthp]','$_POST[txtcp]','$_POST[txtin]','$_POST[txtsec]','$_POST[txtct]','$_POST[txtwyn]','$_POST[txtmyn]','$_POST[txtras]','$_POST[txtrra]','$_POST[txtrti]','$_POST[car_parking_no]','$_POST[car_parking_desc]','$_POST[txtFsalePrice]','$_POST[txtyoutube]','$_POST[txtstatus]')";

        // echo $sql;die();
        

        if(mysql_query($sql,$link)){
            //update unit status
            ////////////////////////
        
            $last_id = mysql_insert_id();
            redirectTo(WEB_URL . 'unit/unit_profiles.php?m=add');;
        } else {
          //print_r($sql);
          die(mysql_error());
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Profiles'",$link);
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
      
      
        $sql = "UPDATE `unit_profiles` SET `profile_name`='".$_POST['profile_name']."',`profile_desc`='".$_POST['profile_desc']."',`gd`='".$_POST['txtgd']."',`sd`='".$_POST['txtsd']."',`at`='".$_POST['txtat']."',`lt`='".$_POST['txtlt']."',`bedn`='".$_POST['txtbedn']."',`batn`='".$_POST['txtbatn']."',`baln`='".$_POST['txtbaln']."',`stn`='".$_POST['txtstn']."',`ssq`='".$_POST['txtssq']."',`gyn`='".$_POST['txtbgyn']."',`tyn`='".$_POST['txtbtyn']."',`cpn`='".$_POST['txtcpn']."',`wmc`='".$_POST['txtwmc']."',`frn`='".$_POST['txtfrn']."',`ovn`='".$_POST['txtovn']."',`ac`='".$_POST['txtac']."',`hp`='".$_POST['txthp']."',`cp`='".$_POST['txtcp']."',`unit_in`='".$_POST['txtin']."',`sec`='".$_POST['txtsec']."',`ct`='".$_POST['txtct']."',`wyn`='".$_POST['txtwyn']."',`myn`='".$_POST['txtmyn']."',`ras`='".$_POST['txtras']."',`rra`='".$_POST['txtrra']."',`rti`='".$_POST['txtrti']."',`car_parking_no`='".$_POST['car_parking_no']."',`car_parking_desc`='".$_POST['car_parking_desc']."',`unit_sale_price`='".$_POST['txtFsalePrice']."',`youtubelink`='".$_POST['txtyoutube']."',`status`='".$_POST['txtstatus']."' WHERE unit_profile_id='".$_GET['id']."'";


        if(mysql_query($sql,$link)){
            redirectTo(WEB_URL . 'unit/unit_profiles.php?m=up');
        } else {
          //print_r($sql);
          die(mysql_error());
        }
    }
  
    $success = "block";
}

function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGunit_profile_id() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}
function NewGunit_profile_id() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $gunit_profile_idText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $gunit_profile_idText;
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
        
    $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','unit','$file_name','$status')";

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

if(isset($_GET['id']) && $_GET['id'] != ''){
    $image_building = WEB_URL . 'img/no_image.jpg';
    $result = mysql_query("SELECT * FROM unit_profiles where unit_profile_id = '" . $_GET['id'] . "'",$link);
    while($row = mysql_fetch_array($result)){
        $hdnid = $_GET['id'];
        $title = 'Update Unit Profiles';

        $profile_code = $row['profile_code'];
        $profile_name = $row['profile_name'];
        $profile_desc = $row['profile_desc'];
        $unit_gd = $row['gd'];
        $unit_sd = $row['sd'];
        $unit_at = $row['at'];
        $unit_lt = $row['lt'];
        $unit_bedn = $row['bedn'];
        $unit_batn = $row['batn'];
        $unit_baln = $row['baln'];
        $unit_stn = $row['stn'];
        $unit_ssq = $row['ssq'];
        $unit_gyn = $row['gyn'];
        $unit_tyn = $row['tyn'];
        $unit_cpn = $row['cpn'];
        $unit_wmc = $row['wmc'];
        $unit_frn = $row['frn'];
        $unit_ovn = $row['ovn'];
        $unit_ac = $row['ac'];
        $unit_hp = $row['hp'];
        $unit_cp = $row['cp'];
        $unit_in = $row['unit_in'];
        $unit_sec = $row['sec'];
        $unit_ct = $row['ct'];
        $unit_wyn = $row['wyn'];
        $unit_myn = $row['myn'];
        $unit_ras = $row['ras'];
        $unit_rra = $row['rra'];
        $unit_sta = $row['sta'];
        $unit_rti = $row['rti'];
        $unit_status = $row['status'];
        $car_parking_no = $row['car_parking_no'];
        $car_parking_desc = $row['car_parking_desc'];
        $unitsaleprice = $row['unit_sale_price'];
        $youtube = $row['youtubelink'];

        $button_text = $_data['update_button_text'];
        $successful_msg = $_data['update_unit_successfully'];
        $form_url = WEB_URL . "unit/add_unit_profiles.php?id=".$_GET['id'];
    }
}

if(isset($_GET['mode']) && $_GET['mode'] == 'view'){
  $title = 'View Unit Profile';
} 
?>

<!-- Content Header (Page header) -->


<section class="content-header">
  <h1>Add Unit Profile Settings</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active">Add Unit Profile</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>

<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info input-main">
                <div class="box-header">
                    <h3 class="box-title">Add Unit Profile</h3>
                </div>

                <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="txtlistid" value="<?php echo $_GET['listid'];?>" id="txtUnit" class="form-control" />
                    <?php $yesno_options = array('','yes','no'); ?>
                    <?php $status_options = array('','1','0'); ?>
                    
                    <div class="box-body">
                        <div class="form-group">
                            <label for="profile_code"><span class="errorStar">*</span><?php echo 'Profile Code';?> :</label>
                            <input type="text" readonly name="profile_code" value="<?php echo $profile_code;?>" id="profile_code" class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="profile_name"><span class="errorStar">*</span><?php echo 'Profile Name';?> :</label>
                            <input type="text" name="profile_name" value="<?php echo $profile_name;?>" id="profile_name" class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="txtUnit"><?php echo 'General Description';?> :</label>
                            <input type="text" name="txtgd" value="<?php echo $unit_gd;?>" id="txtUnit" class="form-control" />
                        </div>

                        <div class="form-group">
                            <label for="txtUnit"><?php echo 'Specific Details';?> :</label>
                            <input type="text" name="txtsd" value="<?php echo $unit_sd;?>" id="txtUnit" class="form-control" />
                        </div>

                        <div class="form-group">
                            <label for="txtUnit"><?php echo 'Apartment Type (Serviced/Normal)';?> :</label>
                            <input type="text" name="txtat" value="<?php echo $unit_at;?>" id="txtUnit" class="form-control" />
                        </div>

                        <div class="form-group">
                            <label for="txtUnit"><?php echo 'Listing Type';?> :</label>
                            <input type="text" name="txtlt" value="<?php echo $unit_lt;?>" id="txtUnit" class="form-control" />
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Bedrooms No';?> :</label>
                                <input type="text" name="txtbedn" value="<?php echo $unit_bedn;?>" id="txtUnit" class="form-control" />
                            </div>
                     
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Bathrooms No';?> :</label>
                                <input type="text" name="txtbatn" value="<?php echo $unit_batn;?>" id="txtUnit" class="form-control" />
                            </div>
                      
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Balcony No';?> :</label>
                                <input type="text" name="txtbaln" value="<?php echo $unit_baln;?>" id="txtUnit" class="form-control" />
                            </div>
                     
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Store No';?> :</label>
                                <input type="text" name="txtstn" value="<?php echo $unit_stn;?>" id="txtUnit" class="form-control" />
                            </div>        
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Size in Square Meter';?> :</label>
                                <input type="text" name="txtssq" value="<?php echo $unit_ssq;?>" id="txtUnit" class="form-control" />
                            </div>
                    
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Garden (Yes/No)';?> :</label>
                                
                                <select name="txtbgyn" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_gyn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                  
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Terrace (Yes/No)';?> :</label>
                                
                                <select name="txtbtyn" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_tyn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                      
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Car Park (Yes/No)';?> :</label>
                                
                                <select name="txtcpn" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_cpn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Washing Machine (Yes/No)';?> :</label>
                                
                                <select name="txtwmc" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_wmc , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Furnished (furnished/semi-furnished/non-furnished)';?> :</label>
                                
                                <select name="txtfrn" id="txtfrn" class="form-control" >
                                    <option value="furnished" <?= ($unit_frn == "furnished") ? 'selected' : '' ?>>furnished</option>
                                    <option value="semi-furnished" <?= ($unit_frn == "semi-furnished") ? 'selected' : '' ?>>semi-furnished</option>
                                    <option value="non-furnished" <?= ($unit_frn == "non-furnished") ? 'selected' : '' ?>>non-furnished</option>
                                </select>
                                
                                <!--<input type="text" name="txtfrn" value="<?php //echo $unit_frn;?>" id="txtUnit" class="form-control" />-->
                            </div>
                     
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Oven (Yes/No)';?> :</label>
                                
                                <select name="txtovn" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_ovn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                     
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Air Conditioning (Yes/No)';?> :</label>
                                
                                <select name="txtac" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_ac , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Have Pets (Yes/No)';?> :</label>
                                
                                <select name="txthp" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_hp , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                    
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Cleaning Provided (Yes/No)';?> :</label>
                                
                                <select name="txtcp" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_cp , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                   
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Wifi/Intenet (Yes/No)';?> :</label>
                                
                                <select name="txtin" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_in , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                     
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Security (Yes/No)';?> :</label>
                                
                                <select name="txtsec" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_sec , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Cable (Yes/No)';?> :</label>
                                
                                <select name="txtct" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_ct , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Washing Service (Yes/No)';?> :</label>
                                
                                <select name="txtwyn" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_wyn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                     
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Maintenance (Yes/No)';?> :</label>
                              
                                <select name="txtmyn" id="txtUnit" class="form-control" >
                                    <?php foreach($yesno_options as $opt): ?>
                                      <option value="<?= $opt ?>" <?= (gw_eq($unit_myn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    
                        <div class="rr">
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Rental Assets';?> :</label>
                                <input type="text" name="txtras" value="<?php echo $unit_ras;?>" id="txtUnit" class="form-control" />
                            </div>
                   
                            <div class="form-group">
                                <label for="txtUnit"><span style="color:red;">*</span><?php echo 'Rental Price';?> :</label>
                                <input type="text" name="txtrra" value="<?php echo $unit_rra;?>" id="txtUnit" class="form-control" required="required" />
                            </div>
                            
                            <div class="form-group">
                                <label for="txtFsalePrice"><span style="color:red;">*</span>Sale Price :</label>
                                <input type="number" name="txtFsalePrice" value="<?php echo $unitsaleprice;?>" id="txtFsalePrice" class="form-control" required="required" />
                            </div>

                            <div class="form-group">
                                <label for="txtyoutube">Youtube link :(Add video code only)</label>
                                <input type="text" name="txtyoutube" value="<?php echo $youtube;?>" id="txtyoutube" class="form-control"  />
                            </div>         
                    
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Rented Till';?> :</label>
                                <input type="text" name="txtrti" value="<?php echo $unit_rti;?>" id="txtrti" class="form-control"/>
                            </div>
                        </div>
              
                        <div class="rr">
                            <div class="form-group">
                                <label for="car_parking_no"><?php echo 'Car Parking No';?> :</label>
                                <input type="text" name="car_parking_no" value="<?php echo $car_parking_no;?>" id="car_parking_no" class="form-control" />
                            </div>
                   
                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Car Parking Description';?> :</label>
                                <textarea name="car_parking_desc" class="form-control"><?php echo $car_parking_desc;?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="txtstatus">Select Status :</label>
                                <select name="txtstatus" id="txtstatus" class="form-control" >
                                    <option value="1" <?= (gw_num($unit_status) == 1) ? 'selected' : '' ?>>Active</option>
                                   
                                    <option value="0" <?= (gw_num($unit_status) == 0) ? 'selected' : '' ?>>DeActive</option>                       
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <label>Profile Description :</label>

                                <textarea name="profile_desc" class="gj_summer"><?php echo $profile_desc; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right fars">
                        <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/>
                    </div>
                    
                    <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
                </form>
            </div>
            <!-- /.box -->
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
                        url:'../building/delete_building_img.php?id='+del_id,
                        data:del_id,
                        success: function(data){
                            location.reload();
                            }

                        })
                    })
        });

        $(document).ready(function(){
                $('body').on('change', '#buildingselect', function(){
                  var buildid = $(this).val();
                   $.ajax({
                  type: 'POST',
                  url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
                  
                  data: {buildid : buildid},
                  success: function(data){
                    $('#floorselect').html(data);
                   
                  },
                 
                });
                });
              });


        function validateMe(){
          if($("#ddlFloor").val() == ''){
            alert("Select Floor !!!");
            $("#ddlFloor").focus();
            return false;
          }
        //  else if($("#txtUnit").val() == ''){
        //    alert("Unit Required !!!");
        //    $("#txtUnit").focus();
        //    return false;
        //  }
          else{
            return true;
          }
        }
    </script>
    
    <script type="text/javascript">
        // For Adding and Deleting New Row start -----------------------------------------------------------
        $(document).ready(function() {  
            $(".add-row").click(function()
            {  
                var html  = "";
                html     += "<tr><td><input type='checkbox' name='record[]'></td><td>";   
            html     += "<input type='text' name='txtslotno[]' class='form-control'></td><td>"; 
                html     += "<select name='slottype[]' class='form-control' >";
                html     += "<option value='0'>Select</option>";
                <?php   $slot = mysql_query("SELECT tbl_parking_slot_type.* FROM tbl_parking_slot_type ORDER BY tbl_parking_slot_type.parking_slot_type_id ASC"); 

              while($slottype = mysql_fetch_array($slot)){
                ?>
             html     += "<option value='<?php echo $slottype["parking_slot_type_id"];  ?>'><?php echo $slottype["parking_slot_type"];  ?></option>";
                         <?php   }
                ?>
                                
                
                html     += "</select></td>";
           
                html     += "</tr>";      
         
                $("table tbody#slot_details").append(html);
            });
         
            // Find and remove selected table rows
            $(".delete-row").click(function()
            {
                var row_count         = $("#slot_details").find('input[name="record[]"]').length;
                var checked_row_count = $('[name="record[]"]:checked').length;
         
                if(row_count != checked_row_count)
                {
                    $("#slot_details").find('input[name="record[]"]').each(function()
                    {
                        if($(this).is(":checked"))
                        {
                            $(this).parents("#slot_details tr").remove();
                        }
                    });
                }
                else
                {
                    alert("All rows can't be deleted");
                    return false;
                }
            }); 




            $("#createrowutilvariable").click(function()
            {  
                var html  = "";
               html+='<div class="rowsforutilitymanagementv"><div class="col-xs-3 form-group"><input type="hidden" name="utility_unit_id[]" value=""><span class="floatinputcheck"><input type="checkbox" name="recordv[]"></span><select class="floatinputselect" name="utility_contract_master_id[]" required=""><option value="">           Select</option>';                         

            <?php 
            $utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master",$link);
                                                                        
            while($utilitycrow=mysql_fetch_object($utility))
                                      { ?>
            html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
            <?php }  ?>


            html+='</select>  </div><div class="col-xs-3 form-group" ><input type="text" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" ></div><div class="col-xs-2 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit"></div><input type="hidden" name="utilityfixed[]" value="0"><div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

            <?php 
              $billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
                                                                        
            while($billingcrow=mysql_fetch_object($billingcycle))
            { ?>
            html+=' <option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
          <?php }  ?>
            html+='</select></div></div>';
               
                $("#insiderowsinsertdivforvariable").append(html);
            });
         
            // Find and remove selected table rows
            $("#delete-rowutilvariable").click(function()
            {

                var row_count         = $("#insiderowsinsertdivforvariable").find('input[name="recordv[]"]').length;
                var checked_row_count = $('[name="recordv[]"]:checked').length;
         
                if(row_count != checked_row_count)
                {
                 // alert(checked_row_count);
                    $("#insiderowsinsertdivforvariable").find('input[name="recordv[]"]').each(function()
                    {
                        if($(this).is(":checked"))
                        {
                            $(this).parents("#insiderowsinsertdivforvariable .rowsforutilitymanagementv").remove();
                        }
                    });
                }
                else
                {
                    alert("All rows can't be deleted");
                    return false;
                }
            });




        }); 
        // For Adding and Deleting New Row close ----------------------------------------------------------->
    </script>
    
    <script type="text/javascript">
        // For Adding and Deleting New Row start -----------------------------------------------------------
        $(document).ready(function()
        {  
            $(".addasset-row").click(function()
            {  
                var html  = "";
                html     += "<tr><td><input type='checkbox' name='record[]'><input type='hidden' name='assethidden[]'' class='form-control' value='' /></td><td>";   
          
                html     += "<select name='assettype[]' class='form-control' >";
                html     += "<option value='0'>Select</option>";
               <?php    $asset = mysql_query("SELECT tbl_asset_type.* FROM tbl_asset_type ORDER BY tbl_asset_type.asset_type_id ASC"); 

              while($assettype = mysql_fetch_array($asset)){ ?>
             html     += "<option value='<?php echo $assettype["asset_type_id"];  ?>'><?php echo $assettype["asset_type"];  ?></option>";
                         <?php   }
                ?>

                html     += "</select></td><td>";
                 html     += "<input type='text' name='txtassetname[]' class='form-control'></td><td>"; 
                html     += "<input type='date' name='txtpurdate[]' class='form-control'></td><td>"; 
                  html     += "<input type='text' name='txtpurplace[]' class='form-control'></td><td>"; 
                  html     += "<input type='text' name='txtassetcontact[]' class='form-control'></td><td>"; 
                  html     += "<input type='text' name='txtbillno[]' class='form-control'></td><td>"; 
                  html     += "<input type='text' name='txtamount[]' class='form-control'></td><td>"; 

                   html     += "<textarea name='remarks[]' class='form-control'></textarea></td><td>";
                html     += "</tr>";      
         
                $("table tbody#asset_details").append(html);
            });
         
            // Find and remove selected table rows
            $(".deleteasset-row").click(function()
            {
                var row_count         = $("#asset_details").find('input[name="record[]"]').length;
                var checked_row_count = $('[name="record[]"]:checked').length;
         
                if(row_count != checked_row_count)
                {
                    $("#asset_details").find('input[name="record[]"]').each(function()
                    {
                        if($(this).is(":checked"))
                        {
                            $(this).parents("#asset_details tr").remove();
                        }
                    });
                }
                else
                {
                    alert("All rows can't be deleted");
                    return false;
                }
            }); 
        }); 
        // For Adding and Deleting New Row close ----------------------------------------------------------->


        $("#createrowutil").click(function()
            {  
                var html  = "";
               html+='<div class="rowsforutilitymanagement"><div class="col-xs-3 form-group"><input type="hidden" name="utility_unit_id[]" value=""><span class="floatinputcheck"><input type="checkbox" name="record[]"></span><select class="floatinputselect" name="utility_contract_master_id[]" required=""><option value="">           Select</option>';                         

            <?php 
            $utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master",$link);
                                                                        
            while($utilitycrow=mysql_fetch_object($utility))
                                      { ?>
            html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
            <?php }  ?>


            html+='</select>  </div><input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" ><div class="col-xs-2 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit"></div><input type="hidden" name="utilityfixed[]" value="1"><div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

            <?php 
              $billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
                                                                        
            while($billingcrow=mysql_fetch_object($billingcycle))
            { ?>
            html+=' <option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
          <?php }  ?>
            html+='</select></div></div>';
               
                $("#insiderowsinsertdiv").append(html);
            });
         
            // Find and remove selected table rows
            $("#delete-row").click(function()
            {
                var row_count         = $("#insiderowsinsertdiv").find('input[name="record[]"]').length;
                var checked_row_count = $('[name="record[]"]:checked').length;
         
                if(row_count != checked_row_count)
                {
                    $("#insiderowsinsertdiv").find('input[name="record[]"]').each(function()
                    {
                        if($(this).is(":checked"))
                        {
                            $(this).parents("#insiderowsinsertdiv .rowsforutilitymanagement").remove();
                        }
                    });
                }
                else
                {
                    alert("All rows can't be deleted");
                    return false;
                }
            });



    </script>
    
    <style>
        .rowsforutilitymanagementv {
            float: left;
            width: 100%;
        }
    </style>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
        $('.gj_summer').summernote({
            placeholder: 'Enter Description',
            tabsize: 2,
            height: 200
        });
    });
</script>
