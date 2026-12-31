<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_floor.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$success = "none";
$date_time = '';
$location = '';  
$made_by = '';
$phone_number = '+855-';
$email = '';
$details = '';
$action_taken = '';
$category_id = '';
$status = 'Pending';
$title = 'Add New Enquiry';
$button_text = 'Save';
$successful_msg = "Enquiry Added Successfully";
$form_url = WEB_URL . "enquiry/addEnquiry.php";
$id="";
$hdnid="0";

function generateEnquiryNo($link) {
  $year = gw_date('Y');
  $result = mysql_query("SELECT MAX(eid) as max_id FROM enquiry", $link);
  $next_id = 1;
  if ($row = mysql_fetch_array($result)) {
    $next_id = gw_num($row['max_id']) + 1;
  }
  return "EN_" . $year . str_pad($next_id, 4, '0', STR_PAD_LEFT);
}

$enquiry_no = generateEnquiryNo($link);

if(isset($_POST['txtMadeBy'])){
  if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
    $sql = "INSERT INTO `enquiry`(`enquiry_no`, `date_time`, `location`, `made_by`, `phone_number`, `email`, `details`, `action_taken`, `category_id`, `status`) values('".$enquiry_no."', '".$_POST['txtDateTime']."', '".$_POST['txtLocation']."', '".$_POST['txtMadeBy']."', '".$_POST['txtPhoneNumber']."', '".$_POST['txtEmail']."', '".$_POST['txtDetails']."', '".$_POST['txtActionTaken']."', '".$_POST['ddlCategory']."', '".$_POST['ddlStatus']."')";
    mysql_query($sql,$link);
    mysql_close($link);
    $url = WEB_URL . 'enquiry/enquiryList.php?m=add';
    header("Location: $url");
  } else {
    $sql = "UPDATE `enquiry` SET `date_time`='".$_POST['txtDateTime']."', `location`='".$_POST['txtLocation']."', `made_by`='".$_POST['txtMadeBy']."', `phone_number`='".$_POST['txtPhoneNumber']."', `email`='".$_POST['txtEmail']."', `details`='".$_POST['txtDetails']."', `action_taken`='".$_POST['txtActionTaken']."', `category_id`='".$_POST['ddlCategory']."', `status`='".$_POST['ddlStatus']."' WHERE eid='".$_GET['id']."'";
    mysql_query($sql,$link);
    $url = WEB_URL . 'enquiry/enquiryList.php?m=up';
    header("Location: $url");
  }

  $success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
  $result = mysql_query("SELECT * FROM enquiry WHERE eid = '" . $_GET['id'] . "'",$link);
  while($row = mysql_fetch_array($result)){
    $date_time = $row['date_time'];
    $location = $row['location']; 
    $made_by = $row['made_by'];
    $phone_number = $row['phone_number'];
    $email = $row['email'];
    $details = $row['details'];
    $action_taken = $row['action_taken'];
    $category_id = $row['category_id'];
    $status = $row['status'];
    $hdnid = $_GET['id'];
    $title = 'Update Enquiry';
    $button_text = 'Update';
    $successful_msg = "Enquiry Updated Successfully";
    $form_url = WEB_URL . "enquiry/addEnquiry.php?id=".$_GET['id'];
  }
}

if(isset($_GET['mode']) && $_GET['mode'] == 'view'){
  $title = 'View Enquiry Details';
} 
?>

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1 style="margin-left:40px;"><?php echo $title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Enquiries</li>
    <li class="active"><?php echo $title; ?></li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>enquiry/enquiryList.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>

<!-- Main content -->
<section class="content">
<div class="row" style="height:100%; display:flex; justify-content:center; align-items:center;">
  <div class="col-md-12">
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $title; ?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main outercontainercustomise">
          <div class="form-group dash-inp-bx">
            <label for="txtDateTime"><span class="errorStar">*</span> Date and Time :</label>
            <input type="datetime-local" name="txtDateTime" value="<?php echo $date_time;?>" id="txtDateTime" class="form-control" />
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtLocation"><span class="errorStar">*</span> Location :</label>
            <input type="text" name="txtLocation" value="<?php echo $location;?>" id="txtLocation" class="form-control" />  <!-- Location field -->
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtMadeBy"><span class="errorStar">*</span> Enquiry Made By :</label>
            <input type="text" name="txtMadeBy" value="<?php echo $made_by;?>" id="txtMadeBy" class="form-control" />
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtPhoneNumber"><span class="errorStar">*</span> Telephone Number :</label>
            <input type="text" name="txtPhoneNumber" value="<?php echo $phone_number;?>" id="txtPhoneNumber" class="form-control" />
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtEmail"><span class="errorStar">*</span> Email :</label>
            <input type="email" name="txtEmail" value="<?php echo $email;?>" id="txtEmail" class="form-control" />
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtDetails"><span class="errorStar">*</span> Details :</label>
            <textarea name="txtDetails" id="txtDetails" class="form-control"><?php echo $details;?></textarea>
          </div>
          <div class="form-group dash-inp-bx">
            <label for="txtActionTaken"><span class="errorStar">*</span> Action Taken :</label>
            <textarea name="txtActionTaken" id="txtActionTaken" class="form-control"><?php echo $action_taken;?></textarea>
          </div>
          <div class="form-group dash-inp-bx">
            <label for="ddlCategory"><span class="errorStar">*</span> Item Category :</label>
            <select name="ddlCategory" id="ddlCategory" class="form-control">
              <?php 
                $result_category = mysql_query("SELECT * FROM enquiry_category WHERE status = 1", $link);
                while($row_category = mysql_fetch_array($result_category)) {
                  echo '<option value="'.$row_category['ecid'].'" '.(gw_eq($row_category['ecid'] , $category_id) ? 'selected' : '').'>'.$row_category['title'].'</option>';
                }
              ?>
            </select>
          </div>
          <div class="form-group dash-inp-bx">
            <label for="ddlStatus"><span class="errorStar">*</span> Status :</label>
            <select name="ddlStatus" id="ddlStatus" class="form-control">
              <option value="Closed" <?php echo $status == 'Closed' ? 'selected' : '';?>>Closed</option>
              <option value="Pending" <?php echo $status == 'Pending' ? 'selected' : '';?>>Pending</option>
            </select>
          </div>
          <div class="dash-inp-bx buttonrightclass" style="display:flex; align-items:center; justify-content:flex-end;">
            <input type="submit" name="submit" class="sub-btn ouis ppp" value="<?php echo $button_text; ?>"/>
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
  if($("#txtMadeBy").val() == ''){
    alert("Enquiry Made By Required !!!");
    $("#txtMadeBy").focus();
    return false;
  }
  else if($("#txtPhoneNumber").val() == ''){
    alert("Telephone Number Required !!!");
    $("#txtPhoneNumber").focus();
    return false;
  }
  else if($("#txtEmail").val() == ''){
    alert("Email Required !!!");
    $("#txtEmail").focus();
    return false;
  }
  else if($("#txtDetails").val() == ''){
    alert("Details Required !!!");
    $("#txtDetails").focus();
    return false;
  }
  else if($("#txtActionTaken").val() == ''){
    alert("Action Taken Required !!!");
    $("#txtActionTaken").focus();
    return false;
  }
  else if($("#ddlCategory").val() == ''){
    alert("Item Category Required !!!");
    $("#ddlCategory").focus();
    return false;
  }
  else if($("#ddlStatus").val() == ''){
    alert("Status Required !!!");
    $("#ddlStatus").focus();
    return false;
  }
  else{
    return true;
  }
}
</script>
<?php include('../footer.php'); ?>
