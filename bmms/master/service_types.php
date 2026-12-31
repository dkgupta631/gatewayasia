<?php require_once __DIR__ . '/../../php_compat.php';
// File: bmms/master/service_types.php
include('../../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Type of Service'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    if(gw_num($accs_row['list']) == 1) {
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$type_code = '';
$type_name = '';
$status = 1;
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "bmms/master/service_types.php";
$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

$addinfo = 'none';
$delinfo = 'none';
$msg = '';

if(isset($_POST['submitmainstage'])){
  if($_POST['hdnSpid'] == '0'){
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Type of Service'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['add']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }

    // Auto-generate type code with BST prefix
    $result_count = mysql_query("SELECT COUNT(*) as total FROM bmms_service_types", $link);
    $count_row = mysql_fetch_array($result_count);
    $next_number = gw_num($count_row['total']) + 1;
    $auto_type_code = 'BST' . $next_number;

    // Check if code already exists and increment if needed
    while(true) {
      $check_code = mysql_query("SELECT service_id FROM bmms_service_types WHERE type_code = '$auto_type_code'", $link);
      if(mysql_num_rows($check_code) == 0) {
        break;
      }
      $next_number++;
      $auto_type_code = 'BST' . $next_number;
    }

    $sql = "INSERT INTO `bmms_service_types`(`type_code`,`type_name`,`status`) VALUES ('$auto_type_code','$_POST[txtnames]','$_POST[ddlStatus]')";
    if(mysql_query($sql, $link)) {
      $addinfo = 'block';
      $msg = $_data['text_5'];
      $type_code = '';
      $type_name = '';
      $status = 1;
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to add service type.';
    }
  } else {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Type of Service'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['edit']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    // For updates, keep the existing type_code, only update name and status
    $sql_update = "UPDATE `bmms_service_types` SET type_name = '$_POST[txtnames]', status = '$_POST[ddlStatus]' WHERE service_id = '" . (int)$_POST['hdnSpid'] . "'";
    if(mysql_query($sql_update, $link)) {
      $addinfo = 'block';
      $msg = $_data['text_6'];
      $type_code = '';
      $type_name = '';
      $status = 1;
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to update service type.';
    }
  }
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
  $result_service = mysql_query("SELECT * FROM bmms_service_types WHERE service_id = '" . (int)$_GET['spid'] . "'",$link);
  if($row = mysql_fetch_array($result_service)){
    $type_code = $row['type_code'];
    $type_name = $row['type_name'];
    $status = $row['status'];
    $button_text = $_data['update_button_text'];
    $form_url = WEB_URL . "bmms/master/service_types.php?id=" . $_GET['spid'];
    $hval = $row['service_id'];
  }
}

if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Type of Service'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) == 1) {
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
  $sqlx = "DELETE FROM `bmms_service_types` WHERE service_id = ".$_GET['delid'];
  if(mysql_query($sqlx,$link)) {
    $delinfo = 'block';
    $msg = $_data['text_7'];
  } else {
    $delinfo = 'block';
    $msg = 'Error: Failed to delete service type.';
  }
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Type of Service</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Type of Service</li>
  </ol>
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;">
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/master/service_types.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>
  </div>
</section>
<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
        </div>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
          <div class="box-body bdr-0 input-main dt-none outercontainercustomise" style="border-radius:10px !important;">
            <div class="table-form-inp">
              <label for="txtcode">Type Code:</label>
              <input type="text" name="txtcode" value="<?php echo $type_code;?>" id="txtcode" class="form-control" readonly placeholder="Auto-generated" />
              <small class="text-muted">Type code will be auto-generated</small>
            </div>
            <div class="table-form-inp">
              <label for="txtnames">Type Name:</label>
              <input type="text" name="txtnames" value="<?php echo $type_name;?>" id="txtnames" class="form-control" />
            </div>
            <div class="table-form-inp">
              <label for="ddlStatus">Status:</label>
              <select name="ddlStatus" id="ddlStatus" class="form-control">
                <option value="1" <?php if(gw_num($status) == 1) echo 'selected'; ?>>Enable</option>
                <option value="0" <?php if(gw_num($status) == 0) echo 'selected'; ?>>Disable</option>
              </select>
            </div>
            <div class="flex-end fars buttonrightclass">
              <?php if(gw_num($role_qu['role_id']) == 15){ ?>
                <input disabled type="submit" name="submitmainstage" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php } else { ?>
                <input type="submit" name="submitmainstage" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php } ?>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>bmms/master/service_types.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
            </div>
          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
          <?php echo $msg; ?> </div>
        <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
          <?php echo $msg; ?> </div>
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
          </div>
          <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">
            <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
              <thead>
                <tr>
                  <th>Type Code</th>
                  <th>Type Name</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysql_query("SELECT * FROM bmms_service_types ORDER BY service_id ASC ",$link);
                if(!$result) {
                  echo "<tr><td colspan='4'>Error: Failed to fetch service types. " . mysql_error($link) . "</td></tr>";
                } else {
                  while($row = mysql_fetch_array($result)){?>
                    <tr>
                      <td><?php echo $row['type_code']; ?></td>
                      <td><?php echo $row['type_name']; ?></td>
                      <td><?php echo (gw_num($row['status']) == 1) ? 'Enable' : 'Disable'; ?></td>
                      <?php if(gw_num($role_qu['role_id']) == 15){ ?>
                        <td>
                          <a disabled class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/service_types.php?spid=<?php echo $row['service_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                          <a disabled class="btn btn-danger" data-toggle="tooltip" onclick="deleteServiceType(<?php echo $row['service_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        </td>
                      <?php } else { ?>
                        <td>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/service_types.php?spid=<?php echo $row['service_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteServiceType(<?php echo $row['service_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        </td>
                      <?php } ?>
                    </tr>
                  <?php } 
                  mysql_free_result($result);
                }
                mysql_close($link); ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script type="text/javascript">
  function deleteServiceType(Id){
    var iAnswer = confirm("Are you sure you want to delete this Type of Service?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>bmms/master/service_types.php?delid=' + Id;
    }
  }
</script>
<?php include('../../footer.php'); ?>