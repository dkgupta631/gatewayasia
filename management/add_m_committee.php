<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_m_committee.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$success = "none";
$mc_name = '';
$mc_email = '';
$mc_contact = '';
$mc_pre_address = '';
$mc_per_address = '';
$mc_nid = '';
$member_type = '';
$mc_joining_date = '';
$mc_ending_date = '';
$mc_status = '0';
$mc_password = '';
$branch_id = '';
$title = $_data['add_new_m_committee'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_m_committee_successfully'];
$form_url = WEB_URL . "management/add_m_committee.php";
$id="";
$hdnid="0";
$image_mc = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();
$complexid='';
$txtnidno = '';

if(isset($_POST['txtMCName'])){
  if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Member Management'",$link);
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

  $image_url = uploadImage();
  if(isset($_POST['chkRStaus'])){
    $mc_status = 1;
  }
  $sql = "INSERT INTO tbl_add_management_committee(user_id,mc_name,mc_email, mc_contact, mc_pre_address,mc_per_address,mc_nid,member_type,mc_joining_date,mc_ending_date,mc_status,image,branch_id,nid_number,complex_id) values('$user_id','$_POST[txtMCName]','$_POST[txtMCEmail]','$_POST[txtMCContact]','$_POST[txtMCPreAddress]','$_POST[txtMCPerAddress]','$_POST[txtMCNID]','$_POST[ddlMemberType]','$_POST[txtMCJoiningDate]','$_POST[txtMCEndingDate]','$mc_status','$image_url','".$_SESSION['objLogin']['branch_id']."','$_POST[txtnidno]','$_POST[txtcomplexid]')";
  // echo $sql;die();
  mysql_query($sql,$link);
  mysql_close($link);
      redirectTo(WEB_URL . 'management/m_committee_list.php?m=add');
  // echo "INSERT INTO tbl_add_management_committee(mc_name,mc_email, mc_contact, mc_pre_address,mc_per_address,mc_nid,member_type,mc_joining_date,mc_ending_date,mc_status,image,branch_id,nid_number,complex_id) values('$_POST[txtMCName]','$_POST[txtMCEmail]','$_POST[txtMCContact]','$_POST[txtMCPreAddress]','$_POST[txtMCPerAddress]','$_POST[txtMCNID]','$_POST[ddlMemberType]','$_POST[txtMCJoiningDate]','$_POST[txtMCEndingDate]','$mc_status','$image_url','".$_SESSION['objLogin']['branch_id']."','$_POST[txtnidno]','$_POST[txtcomplexid]')";
}else{
  $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Member Management'",$link);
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

  $image_url = uploadImage();
  if($image_url == ''){
    $image_url = $_POST['img_exist'];
  }
  if(isset($_POST['chkRStaus'])){
    $mc_status = 1;
  }
  $sql = "UPDATE `tbl_add_management_committee` SET `mc_name`='".$_POST['txtMCName']."',`mc_email`='".$_POST['txtMCEmail']."',`mc_contact`='".$_POST['txtMCContact']."',`mc_pre_address`='".$_POST['txtMCPreAddress']."',`mc_per_address`='".$_POST['txtMCPerAddress']."',`mc_nid`='".$_POST['txtMCNID']."',`member_type`='".$_POST['ddlMemberType']."',`mc_joining_date`='".$_POST['txtMCJoiningDate']."',`mc_ending_date`='".$_POST['txtMCEndingDate']."',`mc_status`='".$mc_status."',`image`='".$image_url."',`nid_number`='".$_POST['txtnidno']."',`complex_id`='".$_POST['txtcomplexid']."' WHERE mc_id='".$_GET['id']."'";
  mysql_query($sql,$link);
  mysql_close($link);
      redirectTo( WEB_URL . 'management/m_committee_list.php?m=up');
}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
  $result = mysql_query("SELECT * FROM tbl_add_management_committee where mc_id = '" . $_GET['id'] . "'",$link);
  while($row = mysql_fetch_array($result)){
    $complexid = $row['complex_id'];
    $txtnidno = $row['nid_number'];
    $mc_name = $row['mc_name'];
    $mc_email = $row['mc_email'];
    $mc_contact = $row['mc_contact'];
    $mc_pre_address = $row['mc_pre_address'];
    $mc_per_address = $row['mc_per_address'];
      $mc_password = $row['mc_password'];
    $mc_nid = $row['mc_nid'];
    $member_type = $row['member_type'];
    $mc_joining_date = $row['mc_joining_date'];
    $mc_ending_date = $row['mc_ending_date'];
    $mc_status = $row['mc_status'];
    if($row['image'] != ''){
      $image_mc = WEB_URL . 'img/upload/' . $row['image'];
      $img_track = $row['image'];
    }
    $complex = $row['complex_id'];
    $hdnid = $_GET['id'];
    $title = $_data['update_m_committee'];
    $button_text=$_data['update_button_text'];
    $successful_msg="Update Management Committee Member Successfully";
    $form_url = WEB_URL . "management/add_m_committee.php?id=".$_GET['id'];
  }
  //mysql_close($link);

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
?>
<!-- Content Header (Page header) -->
<style>
    .content-wrapper{
    min-height:100vh !important;
}
</style>
<section class="content-header">
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['m_committee'];?></li>
    <li class="active"><?php echo $_data['add_new_m_committee_breadcam'];?></li>
  </ol>
  
      <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>management/m_committee_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
      
      
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_m_committee_entry_form'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  margin-top:50px;">
            
            <div class="row">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCName"><?php echo $_data['add_new_form_field_text_1'];?> :</label>
            <input type="text" name="txtMCName" value="<?php echo $mc_name;?>" id="txtMCName" class="form-control" />
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCEmail"><?php echo $_data['add_new_form_field_text_2'];?> :</label>
            <input type="text" name="txtMCEmail" value="<?php echo $mc_email;?>" id="txtMCEmail" class="form-control" />
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCContact"><?php echo 'Contact No :';?> </label>
            <input type="text" name="txtMCContact" value="<?php echo $mc_contact;?>" id="txtMCContact" class="form-control" />
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCPreAddress"><?php echo $_data['add_new_form_field_text_5'];?> :</label>
            <textarea name="txtMCPreAddress" id="txtMCPreAddress" class="form-control"><?php echo $mc_pre_address;?></textarea>
          </div>
                </div>
            </div>
            
            
            
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCPerAddress" style="width:100%">
              
              <?php echo $_data['add_new_form_field_text_6'];?> : 
              <span style="float:right">

                <input type="checkbox" name="copytoperaddress" style="height:10px">
              </span>
            </label>
            <textarea name="txtMCPerAddress" id="txtMCPerAddress" class="form-control"><?php echo $mc_per_address;?></textarea>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCNID"><?php echo 'Verification Document';?> :</label>
            <select class="form-control" name="txtMCNID" required="">
              <option value="">
                Select Type
              </option>
              <?php 
              $sqlnew1 = mysql_query("SELECT * FROM tbl_identity_proof_type");
              while($national= mysql_fetch_array($sqlnew1)){ ?>
              <option value="<?php echo $national['nid_id']; ?>" <?php if(gw_eq($mc_nid,$national['nid_id'])){ echo 'selected'; } ?>>
                <?php echo $national['nid_name']; ?>
              </option>
            <?php } ?>
            </select>
            
          </div>
                </div>
                <div class="col-lg-3">
                      <div class="table-form-inp">
            <label for="txtnidno">Document No: :</label>
            <input type="text" name="txtnidno" value="<?php echo $txtnidno; ?>" id="txtnidno" class="form-control" required="" />
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="ddlMemberType"><?php echo $_data['add_new_form_field_text_8'];?> :</label>
            <select name="ddlMemberType" id="ddlMemberType" class="form-control">
              <option value="">--<?php echo $_data['add_new_form_field_text_15'];?>--</option>
              <?php 
            $result_type = mysql_query("SELECT * FROM tbl_add_member_type order by member_id ASC",$link);
          while($row_type = mysql_fetch_array($result_type)){
          ?>
              <option <?php if(gw_eq($member_type , $row_type['member_id'])){echo 'selected';}?> value="<?php echo $row_type['member_id'];?>"><?php echo $row_type['member_type'];?></option>
              <?php } //mysql_close($link);?>
            </select>
          </div>
                </div>
            </div>
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="txtMCJoiningDate"><?php echo $_data['add_new_form_field_text_9'];?> :</label>
            <input type="text" name="txtMCJoiningDate" value="<?php echo $mc_joining_date; ?>" id="txtMCJoiningDate" class="form-control datepicker" />
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="txtMCEndingDate"><?php echo 'End Date';?> :</label>
            <input type="text" name="txtMCEndingDate" value="<?php echo $mc_ending_date; ?>" id="txtMCEndingDate" class="form-control datepicker" />
          </div>
                </div>
                <div class="col-lg-3">
                <div class="table-form-inp">
                    <label for="complex">Select Building/Complex:</label>
                    <select name="txtcomplexid" id="txtcomplexid" class="form-control">
                        <option value="">--Select--</option>
                        <?php
                        if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {

                            $building_ids = $_SESSION['building_ids'];


                            $result_complex = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                                           WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                                           ORDER BY b.bldid ASC", $link);


                            while ($row_complex = mysql_fetch_array($result_complex)) { ?>
                                <option value="<?php echo $row_complex['bldid']; ?>" <?php if (gw_eq($complex , $row_complex['bldid'])) { echo 'selected'; } ?>>
                                    <?php echo $row_complex['name']; ?>
                                </option>
                            <?php } 
                        } else {
                            echo "<option value=''>No buildings available</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="chkRStaus"><?php echo $_data['add_new_form_field_text_11'];?> :</label>
            &nbsp;&nbsp; <br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($mc_status == '1'){echo 'checked';}?> value="<?php echo $mc_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($mc_status == '1'){echo $_data['add_new_form_field_text_12'];} else{echo 'Click to Inactive';}?>
          </div>
                </div>
                
            </div>
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-6">
                    <div class="table-form-inp clear">
            <label for="Prsnttxtarea"><?php echo $_data['add_new_form_field_text_14'];?> :</label>
            <img class="form-control" src="<?php echo $image_mc; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
       <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
                </div>
                
            </div>
 
          <div class="form-group fars buttonrightclass">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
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
  $( document ).ready(function() {
     $('body').on('click', '[name=copytoperaddress]', function(event){
        if($('[name=copytoperaddress]:checked').length > 0){
          var preaddr = $('#txtMCPreAddress').val();
         
          $('#txtMCPerAddress').val(preaddr);
        }else{
          $('#txtMCPerAddress').val('');
        }
     });
});
</script>

<?php include('../footer.php'); ?>
