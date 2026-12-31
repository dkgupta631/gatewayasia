<?php require_once __DIR__ . '/../../php_compat.php';
// File: bmms/master/vendor_types.php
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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendor Types'",$link);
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

$type_name = '';
$status = 1;
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "bmms/master/vendor_types.php";
$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

$addinfo = 'none';
$delinfo = 'none';
$msg = '';

if(isset($_POST['submit'])) {
  $type_name_input = mysql_real_escape_string($_POST['txttypename'], $link);
  $status_input = (int)$_POST['ddlStatus'];
  
  if($_POST['hdnSpid'] == '0') {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendor Types'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['add']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    $sql = "INSERT INTO `bmms_vendor_types` (`type_name`, `status`) VALUES ('$type_name_input', '$status_input')";
    if(mysql_query($sql, $link)) {
      $addinfo = 'block';
      $msg = "Added Successfully";
      $type_name = '';
      $status = 1;
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to add vendor type. ' . mysql_error($link);
    }
  } else {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendor Types'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['edit']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    $sql_update = "UPDATE `bmms_vendor_types` SET `type_name` = '$type_name_input', `status` = '$status_input' WHERE `vendor_type_id` = '" . (int)$_POST['hdnSpid'] . "'";
    if(mysql_query($sql_update, $link)) {
      $addinfo = 'block';
      $msg = "Updated Successfully";
      $type_name = '';
      $status = 1;
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to update vendor type. ' . mysql_error($link);
    }
  }
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
  $result_type = mysql_query("SELECT * FROM bmms_vendor_types WHERE vendor_type_id = '" . (int)$_GET['spid'] . "'",$link);
  if($row = mysql_fetch_array($result_type)){
    $type_name = $row['type_name'];
    $status = $row['status'];
    $button_text = $_data['update_button_text'];
    $form_url = WEB_URL . "bmms/master/vendor_types.php?id=" . $_GET['spid'];
    $hval = $row['vendor_type_id'];
  }
}

if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Vendor Types'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) == 1) {
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
  $sqlx = "DELETE FROM `bmms_vendor_types` WHERE vendor_type_id = " . (int)$_GET['delid'];
  if(mysql_query($sqlx, $link)) {
    $delinfo = 'block';
    $msg = "Deleted Successfully";
  } else {
    $delinfo = 'block';
    $msg = 'Error: Failed to delete vendor type. ' . mysql_error($link);
  }
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Vendor Types</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Vendor Types</li>
  </ol>
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;">
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/master/vendor_types.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>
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
              <label for="txttypename">Type Name:</label>
              <input type="text" name="txttypename" value="<?php echo gw_htmlspecialchars($type_name);?>" id="txttypename" class="form-control" required />
            </div>
            <div class="table-form-inp">
              <label for="ddlStatus">Status:</label>
              <select name="ddlStatus" id="ddlStatus" class="form-control" required>
                <option value="1" <?php if(gw_num($status) == 1) echo 'selected'; ?>>Enable</option>
                <option value="0" <?php if(gw_num($status) == 0) echo 'selected'; ?>>Disable</option>
              </select>
            </div>
            <div class="flex-end fars buttonrightclass">
              <?php if(gw_num($role_qu['role_id']) == 15){ ?>
                <input disabled type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php } else { ?>
                <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php } ?>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>bmms/master/vendor_types.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
            </div>
          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
          <?php echo gw_htmlspecialchars($msg); ?> </div>
        <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
          <?php echo gw_htmlspecialchars($msg); ?> </div>
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
          </div>
          <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">
            <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
              <thead>
                <tr>
                  <th>Type Name</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysql_query("SELECT * FROM bmms_vendor_types ORDER BY vendor_type_id ASC ",$link);
                if(!$result) {
                  echo "<tr><td colspan='3'>Error: Failed to fetch vendor types. " . mysql_error($link) . "</td></tr>";
                } else {
                  while($row = mysql_fetch_array($result)){?>
                    <tr>
                      <td><?php echo gw_htmlspecialchars($row['type_name']); ?></td>
                      <td><?php echo (gw_num($row['status']) == 1) ? 'Enable' : 'Disable'; ?></td>
                      <?php if(gw_num($role_qu['role_id']) == 15){ ?>
                        <td>
                          <a disabled class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/vendor_types.php?spid=<?php echo $row['vendor_type_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                          <a disabled class="btn btn-danger" data-toggle="tooltip" onclick="deleteVendorType(<?php echo $row['vendor_type_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        </td>
                      <?php } else { ?>
                        <td>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/vendor_types.php?spid=<?php echo $row['vendor_type_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteVendorType(<?php echo $row['vendor_type_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
  function deleteVendorType(Id){
    var iAnswer = confirm("Are you sure you want to delete this Vendor Type?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>bmms/master/vendor_types.php?delid=' + Id;
    }
  }
</script>
<?php include('../../footer.php'); ?>