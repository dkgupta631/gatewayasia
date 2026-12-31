<?php require_once __DIR__ . '/../../php_compat.php'; 
include('../header.php');
include_once get_lang_path('lang_add_building_floor_info.php');

 $user_id = $_SESSION['user_id'];

$user_id = $_SESSION['user_id'];
$created_user_type = $_SESSION['login_type'];
$created_user = $user_id;

$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$form_url = EPMS_URL . "building/add_building_floor.php";
$id="";
$hdnid="0";
$image_building = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();

if(isset($_POST['txtFBuilding'])){
  $t_sd = 0;
  $ssca = 0;
  
  $tot_clx_qry = mysql_query("SELECT count(*) as total FROM tbl_building_floor WHERE created_user=".$created_user." AND created_user_type=".$created_user_type,$link);
  $row_tot_clx=mysql_fetch_assoc($tot_clx_qry);
  $t_sd = $row_tot_clx['total'];


  //$sqlx = "DELETE FROM `tbl_add_building_info`";
  //mysql_query($sqlx,$link);
  $image_url = uploadImage();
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

  if(isset($_POST['txtFPrice']) && $_POST['txtFPrice']) {
  } else {
    $_POST['txtFPrice'] = 0;
  }

  if(isset($_POST['txtFsalePrice']) && $_POST['txtFsalePrice']) {
  } else {
    $_POST['txtFsalePrice'] = 0;
  }
          
  $sql = "INSERT INTO tbl_building_floor(user_id,building_id,floor_id,price,floor_sale_price,   floor_book_type,youtubelink,sqft,date,floor_image,specification,floor_availability,created_user,created_user_type) values('$user_id','$_POST[txtFBuilding]','$_POST[txtFname]','$_POST[txtFPrice]','$_POST[txtFsalePrice]','$_POST[txtbookingtype]','$_POST[txtyoutube]','$_POST[txtFSqft]','" .gw_date("Y-m-d"). "','$image_url','$_POST[txtFSpecification]','$bookstatus','$created_user','$created_user_type')";
  // echo $sql;die();
  mysql_query($sql,$link);
  //mysql_close($link);
     $last_id = mysql_insert_id();
  //mysql_close($link);
  $files  = $_FILES['file'];
    add_attachments($files, 'floor', $last_id, '../uploads/floor/', $link, 1);

    setFlashMessage("add");
    header("Location: managefloorlist.php");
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
        
    $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','floor','$file_name','$status')";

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

<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
      <div class="box box-info">
          <div class="box-header">
              <h3 style="color:red;font-weight:bold;" class="box-title"><?php echo $_data['text_4'];?></h3>
          </div>
          <form onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">


              <div class="box-body">

                  <div class="form-group">
                      <label for="txtFBuilding"><span style="color:red;">*</span><?php echo $_data['text_6'];?> :</label>
                      <select name="txtFBuilding" id="txtFBuilding" class="form-control" required="required">
                          <option value="">--<?php echo $_data['text_6'];?>--</option>
                          <?php
                          $rs = mysql_query("SELECT * FROM tbl_add_building_info",$link);
                          while($rows = mysql_fetch_array($rs)){?>
                              <option  value="<?php echo $rows['bldid'];?>"><?php echo $rows['name'];?></option>
                          <?php }//mysql_close($link); ?>
                      </select>
                  </div>

                  <div class="form-group">
                      <label for="txtFname"><span style="color:red;">*</span>Sub Division Name <?php //echo $_data['text_5'];?> :</label>
                      <select name="txtFname" id="txtFname" class="form-control" required="required">
                          <option value="">--<?php echo $_data['text_5'];?>--</option>
                          <?php
                          $rs = mysql_query("SELECT * FROM tbl_add_floor",$link);
                          while($rows = mysql_fetch_array($rs)){?>
                              <option  value="<?php echo $rows['fid'];?>"><?php echo $rows['floor_no'];?></option>
                          <?php }//mysql_close($link); ?>
                      </select>
                  </div>
                  <div class="form-group">
                      <label for="txtBookingtype"><span style="color:red;">*</span>Booking Type :</label>
                      <select name="txtbookingtype" id="" class="form-control" required="required">
                          <option value="">
                              Select
                          </option>
                          <option value="rent">
                              Rent
                          </option>
                          <option value="sale">
                              Sale
                          </option>
                          <option value="both">
                              Both sale or rent
                          </option>

                      </select>
                  </div>
                  <div class="form-group">
                      <label for="txtFPrice"><span style="color:red;"></span><?php echo $_data['text_7'];?> :</label>
                      <input type="number" name="txtFPrice" value="" id="txtFPrice" class="form-control"/>
                  </div>
                  <div class="form-group">
                      <label for="txtFsalePrice"><span style="color:red;"></span><?php echo $_data['text_27'];?> :</label>
                      <input type="number" name="txtFsalePrice" value="" id="txtFsalePrice" class="form-control"/>
                  </div>
                  <div class="form-group">
                      <label for="txtyoutube"><?php echo $_data['text_28'];?> :(Add video code only)</label>
                      <input type="text" name="txtyoutube" value="" id="txtyoutube" class="form-control"  />
                  </div>
                  <div class="form-group">
                      <label for="txtFSqft"><span style="color:red;"></span><?php //echo $_data['text_20'];?>Total Square Meter :</label>
                      <input type="text" name="txtFSqft" value="" id="txtFSqft" class="form-control"/>
                  </div>
                  <div class="form-group">
                      <label for="txtFSpecification"><span style="color:red;"></span><?php echo $_data['text_22'];?> :</label>
                      <textarea name="txtFSpecification" id="txtFSpecification" class="form-control"></textarea>
                  </div>



              </div>
              <div class="box-body">

                  <div class="form-group">
                      <label for="Prsnttxtarea"><?php echo $_data['text_13'];?> :</label>

                      <input type="file" name="uploaded_file" onchange="loadFile(event)"  />
                  </div>
                  <div class="form-group">
                      <div id="filediv" class="arra"><input name="file[]" type="file" id="file"/></div>
                      <input type="button" id="add_more" class="upload" value="Add More Images"/>
                  </div>
                  <div class="form-group fars pull-right">
                      <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Add Sub Division <?php //echo $button_text; ?>"/>
                  </div>
              </div>
          </form>
          <!-- /.box-body -->
      </div>
</div>
</section>
<!-- /.row -->
<script type="text/javascript">
function validateMe(){
  if($("#txtBName").val() == ''){
    alert("Name is Required !!!");
    $("#txtBName").focus();
    return false;
  }
  else if($("#txtBAddress").val() == ''){
    alert("Address is Required !!!");
    $("#txtBAddress").focus();
    return false;
  }
  else if($("#txtBSecurityGuardMobile").val() == ''){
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
  }
  else{
    return true;
  }
}
</script>
<?php include('../footer.php'); ?>