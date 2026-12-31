<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');
include('../../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_complain.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];




$success = "none";
$complaint_code = '';
$c_title = '';
$c_description = '';
$c_date = '';
$u_no = '';
$u_at = '';
$u_re = '';
$u_dp = '';
$u_gc = '';
$c_aid = '';
$c_month = '';
$c_year = '';
$c_userid = '';
$owner_id = '';
$image_building = WEB_URL . 'img/no_image.jpg';
$branch_id = '';
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['text_8'];
$form_url = WEB_URL . "bmms/complaints/addcomplain.php";
$id="";
$hdnid="0";
$complain_details = $assigned_to = $solution_remark = $billing_remark = $status = $date_closed=$complexname= $floorids = '';
$existing_asset_data = array();
$is_edit_mode = false;
$is_view_mode = false;


if(isset($_POST['txtCTitle']) && !isset($_GET['mode'])){
  if(isset($_POST['complexidsfor']) && $_POST['complexidsfor']) {  } else {
    $_POST['complexidsfor'] = 0;
  }

  if(isset($_POST['subdivnew']) && $_POST['subdivnew']) {  } else {
    $_POST['subdivnew'] = NULL;
  }

  if(isset($_POST['txtUN']) && $_POST['txtUN']) {  } else {
    $_POST['txtUN'] = NULL;
  }

  if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
    if(gw_num($_SESSION['login_type']) != 5) {
      if($accs_row = mysql_fetch_array($accs_qry)){
        // print_r($accs_row);die();
        if(gw_num($accs_row['add']) == 1) {      
        } else {
          redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
          redirectTo(WEB_URL . "dashboard.php?ad=acd");
      }
    }

    $res_n_code = mysql_query("SELECT * FROM tbl_add_complain ORDER BY complain_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);
    
    $year = gw_date('Y');
    $max_id = "000001";
    $max_st = "COM/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['complaint_code'];
        // echo $max;
        if(($max)) {
            $max_no = gw_substr($max, 9);
            $max_y = gw_substr($max, 4);
            $max_yr = gw_explode('-', $max_y);

            if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
              $increment = (int)$max_no + 1;
              $complaint_code = $max_st.sprintf("%06d", $increment);
            } else {
                $complaint_code = $max_st.$max_id;
            }
        } else {
            $complaint_code = $max_st.$max_id;
        }
    } else {
        $complaint_code = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM tbl_add_complain WHERE complaint_code ='".$complaint_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['complain_id'];
            $max = $n_code['complaint_code'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_substr($max, 9);
                $max_y = gw_substr($max, 4);
                $max_yr = gw_explode('-', $max_y);

                if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                  $increment = (int)$max_rid + 1;
                  $complaint_code = $max_st.sprintf("%06d", $increment);
                } else {
                    $complaint_code = $max_st.$max_id;
                }
            } else {
                $complaint_code = $max_st.$max_id;
            }
        }
    }

    // echo $complaint_code;die();
    

    $image_url = uploadImage();

  $txtCDate = null;
  if(isset($_POST['txtCDate']) && $_POST['txtCDate']) {
    $c_date = str_replace('/', '-', $_POST['txtCDate']);
    $txtCDate = gw_date('Y-m-d', gw_strtotime($c_date));
  }

  $date_closed = '';
  if(isset($_POST['date_closed']) && $_POST['date_closed']) {
    $c_date = str_replace('/', '-', $_POST['date_closed']);
    $date_closed = gw_date('Y-m-d', gw_strtotime($c_date));
  }
  
  // Handle asset data
  $asset_data = array();
  if(!empty($_POST['asset_type_ids']) && is_array($_POST['asset_type_ids'])) {
    for($i = 0; gw_num($i) < gw_count($_POST['asset_type_ids']); $i++) {
      if(!empty($_POST['asset_type_ids'][$i])) {
        $asset_data[] = array(
          'asset_type_id' => $_POST['asset_type_ids'][$i],
          'asset_id' => !empty($_POST['asset_ids'][$i]) ? $_POST['asset_ids'][$i] : '',
          'notes' => !empty($_POST['asset_notes'][$i]) ? $_POST['asset_notes'][$i] : ''
        );
      }
    }
  }
  $asset_json = !empty($asset_data) ? json_encode($asset_data) : NULL;

  $sql = "INSERT INTO tbl_add_complain(user_id,owner_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,status,complex_id,lead_id,deal_id,c_image,asset_data) values('$user_id','$_POST[owner]','$complaint_code','$_POST[txtCTitle]','$_POST[txtCDescription]','$txtCDate','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[subdivnew]','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[status]','$_POST[complexidsfor]','$_POST[ddlLead]','$_POST[ddlDeal]','$image_url','$asset_json')";
  if($date_closed) {
    $sql = "INSERT INTO tbl_add_complain(user_id,owner_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,status,date_closed,complex_id,lead_id,deal_id,c_image,asset_data) values('$user_id','$_POST[owner]','$complaint_code','$_POST[txtCTitle]','$_POST[txtCDescription]','$txtCDate','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[subdivnew]','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[status]','$date_closed','$_POST[complexidsfor]','$_POST[ddlLead]','$_POST[ddlDeal]','$image_url','$asset_json')";
  }
  //echo $sql;
  //die();

  if(mysql_query($sql,$link)){
    //update unit status
     $last_id = mysql_insert_id();
    $files  = $_FILES['file'];
    add_attachments($files, 'complaints', $last_id, '../../uploads/complaints/', $link, 1);
      redirectTo(WEB_URL . 'bmms/complaints/complainlist.php?m=add');

}
    else {
      //print_r($sql);
      die(mysql_error());
    }
  
  
  
}else{
  $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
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

  $txtCDate = null;
  if(isset($_POST['txtCDate']) && $_POST['txtCDate']) {
    $c_date = str_replace('/', '-', $_POST['txtCDate']);
    $txtCDate = gw_date('Y-m-d', gw_strtotime($c_date));
  }

  $date_closed = '';
  if(isset($_POST['date_closed']) && $_POST['date_closed']) {
    $c_date = str_replace('/', '-', $_POST['date_closed']);
    $date_closed = gw_date('Y-m-d', gw_strtotime($c_date));
  }
  // Handle asset data for update
  $asset_data = array();
  if(!empty($_POST['asset_type_ids']) && is_array($_POST['asset_type_ids'])) {
    for($i = 0; gw_num($i) < gw_count($_POST['asset_type_ids']); $i++) {
      if(!empty($_POST['asset_type_ids'][$i])) {
        $asset_data[] = array(
          'asset_type_id' => $_POST['asset_type_ids'][$i],
          'asset_id' => !empty($_POST['asset_ids'][$i]) ? $_POST['asset_ids'][$i] : '',
          'notes' => !empty($_POST['asset_notes'][$i]) ? $_POST['asset_notes'][$i] : ''
        );
      }
    }
  }
  $asset_json = !empty($asset_data) ? json_encode($asset_data) : NULL;

  $image_url = uploadImage();
  if($image_url == ''){
      $image_url = $_POST['img_exist'];
    }

  $sql = "UPDATE `tbl_add_complain` SET `c_title`='".$_POST['txtCTitle']."',`c_description`='".$_POST['txtCDescription']."',`c_date`='".$txtCDate."',`c_un`='".$_POST['txtUN']."',`c_at`='".$_POST['txtat']."',`c_re`='".$_POST['txtre']."',`c_floor_id`='".$_POST['subdivnew']."',`complain_details`='".$_POST['complain_details']."',`assigned_to`='".$_POST['assigned_to']."',`solution_remark`='".$_POST['solution_remark']."',`status`='".$_POST['status']."',`complex_id`='".$_POST['complexidsfor']."',`c_image`='".$image_url."',`owner_id`='".$_POST['owner']."',`lead_id`='$_POST[ddlLead]',`deal_id`='$_POST[ddlDeal]',`asset_data`='".$asset_json."' WHERE complain_id='".$_GET['id']."'";
  if($date_closed) {
    $sql = "UPDATE `tbl_add_complain` SET `c_title`='".$_POST['txtCTitle']."',`c_description`='".$_POST['txtCDescription']."',`c_date`='".$txtCDate."',`c_un`='".$_POST['txtUN']."',`c_at`='".$_POST['txtat']."',`c_re`='".$_POST['txtre']."',`c_floor_id`='".$_POST['subdivnew']."',`complain_details`='".$_POST['complain_details']."',`assigned_to`='".$_POST['assigned_to']."',`solution_remark`='".$_POST['solution_remark']."',`status`='".$_POST['status']."',`date_closed`='".$date_closed."',`complex_id`='".$_POST['complexidsfor']."',`c_image`='".$image_url."',`owner_id`='".$_POST['owner']."',`lead_id`='$_POST[ddlLead]',`deal_id`='$_POST[ddlDeal]',`asset_data`='".$asset_json."' WHERE complain_id='".$_GET['id']."'";

  }

  
  //echo $sql;
  //die();

   if(mysql_query($sql,$link)){
      $files  = $_FILES['file'];
      add_attachments($files, 'complaints', $_GET['id'], '../../uploads/complaints/', $link, 1);
    //update unit status
       redirectTo(WEB_URL . 'bmms/complaints/complainlist.php?m=up');

}
    else {
      //print_r($sql);
      die(mysql_error());
    }


}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
  // Check if it's view mode or edit mode
  if(isset($_GET['mode']) && $_GET['mode'] == 'view') {
    $is_view_mode = true;
    $title = 'View Complaint Details';
    $button_text = 'Back to List';
  } else {
    $is_edit_mode = true;
  }
  $result = mysql_query("SELECT * FROM tbl_add_complain where complain_id = '" . $_GET['id'] . "'",$link);
  while($row = mysql_fetch_array($result)){

    $c_title = $row['c_title'];
    $c_description = $row['c_description'];
    $c_date = $row['c_date'];
     $c_month = $row['c_month'];
        $c_year = $row['c_year'];
    $u_no = $row['c_un'];
    $u_at = $row['c_at'];
    $u_re = $row['c_re'];
    $owner_id = $row['owner_id'];
    $u_dp = $row['c_dp'];
    $floorids = $row['c_floor_id'];
    $complexname = $row['complex_id'];
    $u_gc = $row['c_gc'];
    $hdnid = $_GET['id'];
    $title = $_data['text_1_1'];
    $button_text = $_data['update_button_text'];
    $successful_msg = $_data['text_9'];
    $complain_details = $row['complain_details'];
    $assigned_to = $row['assigned_to'];
    $solution_remark = $row['solution_remark'];
    $billing_remark = $row['billing_remark'];
    $status = $row['status'];
    $lead_id = $row['lead_id'];
    $deal_id = $row['deal_id'];
    if($row['c_image'] != ''){

      $image_complaint = WEB_URL . 'img/upload/' . $row['c_image'];
      $img_track = $row['c_image'];
    }
    $date_closed = gw_date('d/m/Y',gw_strtotime($row['date_closed']));

    // Retrieve asset data for edit mode
    if(!empty($row['asset_data'])) {
      $existing_asset_data = json_decode($row['asset_data'], true);
      if(!is_array($existing_asset_data)) {
        $existing_asset_data = array();
      }
    }

    $form_url = WEB_URL . "bmms/complaints/addcomplain.php?id=".$_GET['id'];
  }

  //mysql_close($link);

}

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
        
    $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','complaints','$file_name','$status')";
    // die();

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
      //mysql_query($query);      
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
    <li class="active"><?php echo $_data['text_3'];?></li>
  </ol>
  
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/complaints/complainlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
  
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form <?php echo !$is_view_mode ? 'onSubmit="return validateMe();"' : 'onSubmit="return false;"'; ?> action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
           
           <div class="row" >
               <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="ddlbuilding">Owner :</label>
            <?php if($is_edit_mode || $is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php
                $result_owner = mysql_query("SELECT checklist_name FROM tbl_call_checklist WHERE call_checklist_id = '$owner_id'",$link);
                $row_owner = mysql_fetch_array($result_owner);
                echo $row_owner['checklist_name'] . '_' . $owner_id;
              ?>" />
              <input type="hidden" name="owner" value="<?php echo $owner_id; ?>" />
            <?php else: ?>
            <select name="owner" id=owner class="form-control" required>
              <option value="">--Select--</option>
              <?php
            $result_Deals = mysql_query("SELECT * FROM tbl_call_checklist  order by call_checklist_id DESC",$link);
          while($row_Deals = mysql_fetch_array($result_Deals)){?>
              <option value="<?php echo $row_Deals['call_checklist_id'];?>"  <?php if(gw_eq($owner_id , $row_Deals['call_checklist_id'])){echo 'selected';}?> ><?php echo $row_Deals['checklist_name'];?>_<?php echo $row_Deals['call_checklist_id'];?></option>
              <?php } ?>
            </select>
            <?php endif; ?>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtCTitle"><?php echo $_data['text_5'];?> <span style="color:red;">*</span> :</label>
            <input type="text" name="txtCTitle" value="<?php echo $c_title;?>" id="txtCTitle" class="form-control" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?> />
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtCDescription"><?php echo $_data['text_6'];?> <span style="color:red;">*</span> :</label>
            <textarea name="txtCDescription" id="txtCDescription" class="form-control wws" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $c_description;?></textarea>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtCDate"><?php echo $_data['text_7'];?> <span style="color:red;">*</span> :</label>
            <input type="date" name="txtCDate" value="<?php echo $c_date;?>" id="txtCDate" class="form-control" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>/>
            <!-- <input type="text" name="txtCDate" value="<?php echo $c_date;?>" id="txtCDate" class="form-control datepicker"/> -->
          </div>
               </div>
               
           </div>
           <div class="row" style="margin-top:15px;">
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtUN"><?php echo 'Complex';?> :</label>
            <?php if($is_edit_mode || $is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php
                if($complexname) {
                  $result_complex = mysql_query("SELECT name FROM tbl_add_building_info WHERE bldid = '$complexname'",$link);
                  $row_complex = mysql_fetch_array($result_complex);
                  echo $row_complex['name'];
                }
              ?>" />
              <input type="hidden" name="complexidsfor" value="<?php echo $complexname; ?>" />
            <?php else: ?>
      <select name="complexidsfor" id="buildingselect"  class="form-control">
              <option value="">select</option>
              <?php
            $result_unit = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
          while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if(gw_eq($complexname , $row_unit['bldid'])){echo 'selected';}?> value="<?php echo $row_unit['bldid'];?>"><?php echo $row_unit['name'];?></option>
              <?php } ?>
            </select>
            <?php endif; ?>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtUN"><?php echo 'Subdivision';?> :</label>
            <?php if($is_edit_mode || $is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php
                if($floorids && $complexname) {
                  $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$complexname."' AND tbl_building_floor.building_floor_id='".$floorids."'",$link);
                  $row_sub = mysql_fetch_array($result_sub);
                  echo $row_sub['floor_no'];
                }
              ?>" />
              <input type="hidden" name="subdivnew" value="<?php echo $floorids; ?>" />
            <?php else: ?>
      <select name="subdivnew" id="floorselect"  class="form-control">
              <option value="">select</option>
              <?php

                  if(gw_num($floorids)!=0 && $complexname!=''){
                    $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$complexname."'",$link);
                    while($row_sub = mysql_fetch_array($result_sub)){?>
                        <option <?php if(gw_eq($floorids , $row_sub['building_floor_id'])){echo 'selected';}?> value="<?php echo $row_sub['building_floor_id'];?>"><?php echo $row_sub['floor_no'];?></option>
                      <?php  }
                  }

                         ?>
            </select>
            <?php endif; ?>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtUN"><?php echo 'Unit No';?> :</label>
            <?php if($is_edit_mode || $is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php
                if($u_no && $floorids) {
                  $result_unit = mysql_query("SELECT unit_no FROM tbl_add_unit WHERE uid = '$u_no'",$link);
                  $row_unit = mysql_fetch_array($result_unit);
                  echo $row_unit['unit_no'];
                }
              ?>" />
              <input type="hidden" name="txtUN" value="<?php echo $u_no; ?>" />
            <?php else: ?>
      <select name="txtUN" id="unitselect" onchange="getOwnerInfo(this.value);" class="form-control">
              <option value="">select</option>
              <?php
         //   $result_unit = mysql_query("SELECT * FROM tbl_add_unit order by uid ASC",$link);
          // while($row_unit = mysql_fetch_array($result_unit)){?>
               <!--<option <?php if(gw_eq($u_no , $row_unit['uid'])){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>-->
             <?php // } ?>

             <?php

             if(gw_num($floorids)!=0 && $u_no!=''){
                    $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE building_floor_id=".$floorids." order by uid ASC",$link);
                    while($row_ut = mysql_fetch_array($result_ut)){
                      ?>
                        <option <?php if(gw_eq($u_no , $row_ut['uid'])){echo 'selected';}?> value="<?php echo $row_ut['uid'];?>"><?php echo $row_ut['unit_no'];?></option>
                      <?php  }
                            }

                         ?>




            </select>
            <?php endif; ?>
          </div>
               </div>
               <div class="col-lg-3">
    <label for="ddlLead">Lead:</label>
    <?php if($is_edit_mode || $is_view_mode): ?>
      <input type="text" class="form-control" readonly value="<?php
        // Get lead info for display
        if(isset($lead_id) && $lead_id) {
          $lead_result = mysql_query("SELECT checklist_name, added_date FROM tbl_call_checklist WHERE call_checklist_id = '".$lead_id."'",$link);
          $lead_row = mysql_fetch_array($lead_result);
          if($lead_row) {
            $year = gw_date('Y', gw_strtotime($lead_row['added_date']));
            $formatted_lead_id = 'LD'.$year.'/'.$lead_id;
            echo $lead_row['checklist_name'].' ('.$formatted_lead_id.')';
          }
        }
      ?>" />
      <input type="hidden" name="ddlLead" value="<?php echo isset($lead_id) ? $lead_id : ''; ?>" />
    <?php else: ?>
    <select name="ddlLead" id="ddlLead" class="form-control select2">
        <option value="">--Select Lead--</option>
        <?php

        $lead_result = mysql_query("
            SELECT call_checklist_id, checklist_name, added_date
            FROM tbl_call_checklist WHERE direct_deal=2 order by call_checklist_id DESC",
              $link);
        while ($lead_row = mysql_fetch_array($lead_result)) {
            $year = gw_date('Y', gw_strtotime($lead_row['added_date']));
            $formatted_lead_id = 'LD'.$year.'/'.$lead_row['call_checklist_id'];
            echo '<option value="'.$lead_row['call_checklist_id'].'">'.$lead_row['checklist_name'].' ('.$formatted_lead_id.')</option>';
        }
        ?>
    </select>
    <?php endif; ?>
</div>

<div class="col-lg-3">
    <label for="ddlDeal">Deal:</label>
    <?php if($is_edit_mode || $is_view_mode): ?>
      <input type="text" class="form-control" readonly value="<?php
        // Get deal info for display - you may need to adjust this based on your deal table structure
        if(isset($deal_id) && $deal_id) {
          echo 'Deal ID: ' . $deal_id; // Adjust this to show proper deal name if you have a deals table
        }
      ?>" />
      <input type="hidden" name="ddlDeal" value="<?php echo isset($deal_id) ? $deal_id : ''; ?>" />
    <?php else: ?>
    <select name="ddlDeal" id="ddlDeal" class="form-control">
        <option value="">--Select Deal--</option>
    </select>
    <?php endif; ?>
</div>
               <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="txtat"><?php echo 'Action Taken';?>  :</label>
            <input type="text" name="txtat" value="<?php echo $u_at;?>" id="txtat" class="form-control" <?php echo $is_view_mode ? 'readonly' : ''; ?>/>
          </div>
               </div>
                   <div class="col-lg-3">
                      <div class="table-form-inp">
      <?php $status_array = array('open','closed'); ?>
            <label for="status"><?php echo 'Status';?>  :</label>
            <?php if($is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php echo ucwords($status); ?>" />
              <input type="hidden" name="status" value="<?php echo $status; ?>" />
            <?php else: ?>
            <select name="status" id="status" class="form-control"/>
        <?php if(gw_count($status_array) > 0): ?>
          <?php foreach($status_array as $stat): ?>
            <option value="<?= $stat ?>" <?php if(gw_eq($stat , $status)) echo 'selected'; ?>><?= ucwords($stat) ?></option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
      <?php endif; ?>
          </div>
               </div>
               <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="date_closed"><?php echo 'Date Closed';?>  :</label>
            <input type="date" name="date_closed" value="<?php echo $date_closed;?>" id="date_closed" class="form-control" <?php echo $is_view_mode ? 'readonly' : ''; ?>/>
            <!-- <input type="text" name="date_closed" value="<?php echo $date_closed;?>" id="date_closed" class="form-control datepicker"/> -->
          </div>
               </div>
               
           </div>
           
           <div class="row" style="margin-top:15px;">
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtre"><?php echo 'Resolved (Yes / No)';?> :</label>
            <?php if($is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php echo ucwords($u_re); ?>" />
              <input type="hidden" name="txtre" value="<?php echo $u_re; ?>" />
            <?php else: ?>
            <select name="txtre" id="txtre" class="form-control">
              <option value="yes" <?php if($u_re=='yes'){echo 'selected';} ?>>
                Yes
              </option>
              <option value="no" <?php if($u_re=='no'){echo 'selected';} ?>>
                No
              </option>
            </select>
            <?php endif; ?>
            
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="complain_details"><?php echo 'Complain Details';?>  :</label>
            <textarea name="complain_details" id="complain_details" class="form-control" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $complain_details;?></textarea>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="assigned_to"><?php echo 'Assigned To';?>  :</label>
            <?php if($is_edit_mode || $is_view_mode): ?>
              <input type="text" class="form-control" readonly value="<?php
                if($assigned_to && $assigned_to != '0') {
                  $result_member = mysql_query("SELECT mc_name FROM tbl_add_management_committee WHERE mc_id = '$assigned_to'",$link);
                  $row_member = mysql_fetch_array($result_member);
                  echo $row_member['mc_name'];
                }
              ?>" />
              <input type="hidden" name="assigned_to" value="<?php echo $assigned_to; ?>" />
            <?php else: ?>
            <select name="assigned_to" id="assigned_to" class="form-control">
              <option value="">
                Select
              </option>
              <?php  if($assigned_to!='' && $assigned_to!='0'){

                $result_all_members_array = mysql_query("SELECT tbl_add_management_committee.* FROM tbl_add_management_committee",$link);
                while($allmember=mysql_fetch_object($result_all_members_array)){ ?>
                      <option value="<?php echo $allmember->mc_id; ?>" <?php if(gw_eq($assigned_to,$allmember->mc_id)){ echo 'selected'; } ?>><?php echo $allmember->mc_name; ?></option>
              <?php   }
              } ?>
            </select>
            <?php endif; ?>

          </div>
               </div>
               <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="solution_remark"><?php echo 'Solution Remark';?>  :</label>
            <textarea name="solution_remark" id="solution_remark" class="form-control" <?php echo $is_view_mode ? 'readonly' : ''; ?>><?php echo $solution_remark;?></textarea>
          </div>
               </div>
           </div>
           
           
           
           <!-- Asset Type and Asset Selection Section -->
           <div class="row" style="margin-top:15px;">
               <div class="col-lg-12">
                   <h4>Asset Information</h4>
                   <div id="assetContainer">
                       <?php if(($is_edit_mode || $is_view_mode) && !empty($existing_asset_data)): ?>
                           <?php foreach($existing_asset_data as $index => $asset): ?>
                           <div class="asset-row" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                               <div class="row">
                                   <div class="col-lg-4">
                                       <div class="table-form-inp">
                                           <label for="asset_type_ids_<?php echo $index; ?>">Asset Type:</label>
                                           <input type="text" class="form-control" readonly value="<?php
                                               if($asset['asset_type_id']) {
                                                   $result_asset_type = mysql_query("SELECT type_name FROM bmms_asset_types WHERE asset_id = '".$asset['asset_type_id']."'", $link);
                                                   $row_asset_type = mysql_fetch_array($result_asset_type);
                                                   echo $row_asset_type['type_name'];
                                               }
                                           ?>" />
                                           <input type="hidden" name="asset_type_ids[]" value="<?php echo $asset['asset_type_id']; ?>" />
                                       </div>
                                   </div>
                                   <div class="col-lg-4">
                                       <div class="table-form-inp">
                                           <label for="asset_ids_<?php echo $index; ?>">Asset:</label>
                                           <input type="text" class="form-control" readonly value="<?php
                                               if($asset['asset_id']) {
                                                   // You may need to adjust this query based on your asset table structure
                                                   echo 'Asset ID: ' . $asset['asset_id'];
                                               }
                                           ?>" />
                                           <input type="hidden" name="asset_ids[]" value="<?php echo $asset['asset_id']; ?>" />
                                       </div>
                                   </div>
                                   <div class="col-lg-4">
                                       <div class="table-form-inp">
                                           <label for="asset_notes_<?php echo $index; ?>">Notes:</label>
                                           <textarea name="asset_notes[]" id="asset_notes_<?php echo $index; ?>" class="form-control" rows="2" readonly><?php echo gw_htmlspecialchars($asset['notes']); ?></textarea>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           <?php endforeach; ?>
                       <?php else: ?>
                       <div class="asset-row" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                           <div class="row">
                               <div class="col-lg-4">
                                   <div class="table-form-inp">
                                       <label for="asset_type_ids_0">Asset Type:</label>
                                       <select name="asset_type_ids[]" id="asset_type_ids_0" class="form-control asset-type-select" onchange="loadAssets(this, 0)">
                                           <option value="">-- Select Asset Type --</option>
                                           <?php
                                           $result_asset_types = mysql_query("SELECT asset_id, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
                                           if ($result_asset_types) {
                                               while ($row_asset_type = mysql_fetch_array($result_asset_types)) {
                                                   echo '<option value="' . $row_asset_type['asset_id'] . '">' . gw_htmlspecialchars($row_asset_type['type_name']) . '</option>';
                                               }
                                               mysql_free_result($result_asset_types);
                                           }
                                           ?>
                                       </select>
                                   </div>
                               </div>
                               <div class="col-lg-4">
                                   <div class="table-form-inp">
                                       <label for="asset_ids_0">Asset:</label>
                                       <select name="asset_ids[]" id="asset_ids_0" class="form-control asset-select">
                                           <option value="">-- Select Asset --</option>
                                       </select>
                                   </div>
                               </div>
                               <div class="col-lg-3">
                                   <div class="table-form-inp">
                                       <label for="asset_notes_0">Notes:</label>
                                       <textarea name="asset_notes[]" id="asset_notes_0" class="form-control" rows="2" placeholder="Enter notes for this asset"></textarea>
                                   </div>
                               </div>
                               <div class="col-lg-1">
                                   <div class="table-form-inp" style="margin-top: 25px;">
                                       <button type="button" class="btn btn-success btn-sm add-asset-row" onclick="addAssetRow()">+</button>
                                       <button type="button" class="btn btn-danger btn-sm remove-asset-row" onclick="removeAssetRow(this)" style="display: none;">-</button>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <?php endif; ?>
                   </div>
               </div>
           </div>

           <div class="row" style="margin-top:15px;">
               <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="txtUnit"><?php echo 'Pictures';?> :</label>
        <input type="file" name="uploaded_file" onchange="loadFile(event)"   style="width:100%; background:#fff;"/>   <?php
  //if($building_id != '0')
  //{
   ?>

             <img class="form-control" src="<?php echo $image_complaint; ?>" style="height:100px;width:100px; margin-top:15px;" id="output"/>
           <?php  //} ?>
          </div>

               </div>
               <div class="col-lg-5">
                   <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
          <div class="table-form-inp" style="margin-top:20px;">
                <label>  </label>
                
            <div id="filediv" class="arra" ><input name="file[]" type="file" id="file"/></div>
              <input type="button" id="add_more" class="upload" value="Add More Images"/>
            </div>
               </div>
               
               
           </div>
          
            
          
    
      
   
      
     


             <table width="791" class="table table-striped tablcss ">
   
      <tr>
           <?php
       $related_id = $_GET['id'];
    

       $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='complaints' AND status = 1");
      while($row2 = mysql_fetch_array($imgresult)){ ?>
        <td>
          
           <?php   
        echo '<a class="maxi" href="../uploads/complaints/'.$row2['imgpath'].'" download><img src="../uploads/complaints/'.$row2['imgpath'].'" style="max-width:100px;"></a>';

          echo '<a id="'.$row2['upload_id'].'" href="#" class="trash">Delete</a>';
            ?>
        </td>
        <?php  }  ?>
      </tr>
    
  </table>
  
  

          
           
          <div class=" buttonrightclass" style="margin-top:15px; display:flex; justify-content:flex-start; align-items:center;">
            <?php if($is_view_mode): ?>
              <a href="<?php echo WEB_URL; ?>bmms/complaints/complainlist.php" class="table-form-save-btn ouis ppp" style="text-decoration: none; padding: 10px 20px; display: inline-block;">Back to List</a>
            <?php else: ?>
              <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
            <?php endif; ?>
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
  if($("#txtCTitle").val() == ''){
    alert("Title is Required !!!");
    $("#txtCTitle").focus();
    return false;
  }
  else if($("#txtCDescription").val() == ''){
    alert("Description is Required !!!");
    $("#txtCDescription").focus();
    return false;
  }
  else if($("#txtCDate").val() == ''){
    alert("Date is  Required !!!");
    $("#txtCDate").focus();
    return false;
  }
  else{
    return true;
  }
}

$(document).ready(function(){
    <?php if(!$is_edit_mode && !$is_view_mode): ?>
    $('body').on('change','#owner',function(){
             var ownerId = $(this).val();
             $.ajax({
                       type:'POST',
                       url:'<?php echo WEB_URL."ajax/getownnercomplex.php"?>',
                        data: {ownerId : ownerId},
                         dataType: 'json',
                          success: function(response){

                                 $('#buildingselect').html(response.complex);
                                 $('#floorselect').html(response.sub_dev);
                                 $('#unitselect').html(response.unit);

                          },
                   });
        });
 $('body').on('change', '#floorselect', function(){
          var subdiv = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',

          data: {floorid : subdiv, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);

          },

        });
        });


        $('body').on('change', '#buildingselect', function(){
          var buildid = $(this).val();
           $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/getallmembersincomplex.php"; ?>',

            data: {buildid : buildid},
            success: function(data){
              $('#assigned_to').html(data);

            },

          });
        });
    <?php endif; ?>

});
  $(function(){
        $('.trash').click(function(){
            var del_id= $(this).attr('id');
           // alert(del_id);
          // var ownid= $("#hdn").val()
          //  var $ele = $(this).parent().parent();
           // var el = this;
            $.ajax({
                type:'POST',
                url:'delete_complaint_img.php?id='+del_id,
                data:del_id,
                success: function(data){
                    location.reload();
                    }

                })
            })
    });
</script>
<script>
$(document).ready(function() {
    <?php if(!$is_edit_mode && !$is_view_mode): ?>
    $('#ddlLead').change(function() {
        var lead_id = $(this).val();
        if (lead_id != '') {
            $.ajax({
                url: "fetch_deals.php",
                method: "POST",
                data: {lead_id: lead_id},
                success: function(data) {
                    $('#ddlDeal').html(data);

                }
            });
        } else {
            $('#ddlDeal').html('<option value="">--Select Deal--</option>');

        }
    });
    <?php endif; ?>
});

// Asset management functions
var assetRowCount = 1;

function addAssetRow() {
    <?php if($is_edit_mode || $is_view_mode): ?>
    return; // Disable in edit/view mode
    <?php endif; ?>

    var container = document.getElementById('assetContainer');
    var newRow = document.createElement('div');
    newRow.className = 'asset-row';
    newRow.style.cssText = 'border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px;';

    // Get asset type options from the first row
    var firstAssetTypeSelect = document.getElementById('asset_type_ids_0');
    var assetTypeOptions = firstAssetTypeSelect.innerHTML;

    newRow.innerHTML = `
        <div class="row">
            <div class="col-lg-4">
                <div class="table-form-inp">
                    <label for="asset_type_ids_${assetRowCount}">Asset Type:</label>
                    <select name="asset_type_ids[]" id="asset_type_ids_${assetRowCount}" class="form-control asset-type-select" onchange="loadAssets(this, ${assetRowCount})">
                        ${assetTypeOptions}
                    </select>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="table-form-inp">
                    <label for="asset_ids_${assetRowCount}">Asset:</label>
                    <select name="asset_ids[]" id="asset_ids_${assetRowCount}" class="form-control asset-select">
                        <option value="">-- Select Asset --</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="table-form-inp">
                    <label for="asset_notes_${assetRowCount}">Notes:</label>
                    <textarea name="asset_notes[]" id="asset_notes_${assetRowCount}" class="form-control" rows="2" placeholder="Enter notes for this asset"></textarea>
                </div>
            </div>
            <div class="col-lg-1">
                <div class="table-form-inp" style="margin-top: 25px;">
                    <button type="button" class="btn btn-success btn-sm add-asset-row" onclick="addAssetRow()">+</button>
                    <button type="button" class="btn btn-danger btn-sm remove-asset-row" onclick="removeAssetRow(this)">-</button>
                </div>
            </div>
        </div>
    `;

    container.appendChild(newRow);
    assetRowCount++;

    // Hide all + buttons except the last one
    updateAssetButtons();
}

function removeAssetRow(button) {
    <?php if($is_edit_mode || $is_view_mode): ?>
    return; // Disable in edit/view mode
    <?php endif; ?>

    var row = button.closest('.asset-row');
    row.remove();
    updateAssetButtons();
}

function updateAssetButtons() {
    var rows = document.querySelectorAll('.asset-row');
    rows.forEach(function(row, index) {
        var addBtn = row.querySelector('.add-asset-row');
        var removeBtn = row.querySelector('.remove-asset-row');

        if (index === rows.length - 1) {
            addBtn.style.display = 'inline-block';
        } else {
            addBtn.style.display = 'none';
        }

        if (rows.length > 1) {
            removeBtn.style.display = 'inline-block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

function loadAssets(assetTypeSelect, rowIndex) {
    <?php if($is_edit_mode || $is_view_mode): ?>
    return; // Disable in edit/view mode
    <?php endif; ?>

    var assetTypeId = assetTypeSelect.value;
    var assetSelect = document.getElementById('asset_ids_' + rowIndex);

    // Clear current options
    assetSelect.innerHTML = '<option value="">-- Select Asset --</option>';

    if (assetTypeId) {
        // Make AJAX call to load assets based on asset type
        $.ajax({
            type: 'POST',
            url: '../ajax/get_assets_by_type.php',
            data: { asset_type_id: assetTypeId },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.assets) {
                    response.assets.forEach(function(asset) {
                        var option = document.createElement('option');
                        option.value = asset.id;
                        option.textContent = asset.name;
                        assetSelect.appendChild(option);
                    });
                }
            },
            error: function() {
                console.log('Error loading assets');
            }
        });
    }
}

// Initialize asset buttons on page load
$(document).ready(function() {
    <?php if(!$is_edit_mode && !$is_view_mode): ?>
    updateAssetButtons();
    <?php endif; ?>
});
</script>

<?php include('../../footer.php'); ?>