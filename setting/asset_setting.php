<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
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

$asset_type = '';
$asset_type_code = '';
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "setting/asset_setting.php";
$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

$addinfo = 'none';
$delinfo = 'none';
$msg = '';

if(isset($_POST['submit'])) {
  // Sanitize inputs to prevent SQL injection
  $asset_type_input = mysql_real_escape_string($_POST['txtassettype'], $link);
  $asset_type_code_input = !empty($_POST['ddlAssetType']) ? mysql_real_escape_string($_POST['ddlAssetType'], $link) : NULL;

  if($_POST['hdnSpid'] == '0') {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['add']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    $sql = "INSERT INTO `tbl_asset_type` (`asset_type`, `asset_type_code`) VALUES ('$asset_type_input', " . ($asset_type_code_input ? "'$asset_type_code_input'" : "NULL") . ")";
    if(mysql_query($sql, $link)) {
      $addinfo = 'block';
      $msg = "Added Successfully";
      $asset_type = '';
      $asset_type_code = '';
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to add asset. ' . mysql_error($link);
    }
  } else {
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        if(gw_num($accs_row['edit']) == 1) {
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }
    $sql_update = "UPDATE `tbl_asset_type` SET `asset_type` = '$asset_type_input', `asset_type_code` = " . ($asset_type_code_input ? "'$asset_type_code_input'" : "NULL") . " WHERE `asset_type_id` = '" . (int)$_POST['hdnSpid'] . "'";
    if(mysql_query($sql_update, $link)) {
      $addinfo = 'block';
      $msg = "Updated Successfully";
      $asset_type = '';
      $asset_type_code = '';
    } else {
      $addinfo = 'block';
      $msg = 'Error: Failed to update asset. ' . mysql_error($link);
    }
  }
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
  $result_location = mysql_query("SELECT * FROM tbl_asset_type WHERE asset_type_id = '" . (int)$_GET['spid'] . "'",$link);
  if($row = mysql_fetch_array($result_location)){
    $asset_type = $row['asset_type'];
    $asset_type_code = $row['asset_type_code'];
    $button_text = "Update";
    $form_url = WEB_URL . "setting/asset_setting.php?id=" . $_GET['spid'];
    $hval = $row['asset_type_id'];
  }
}

if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) == 1) {
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
  $sqlx = "DELETE FROM `tbl_asset_type` WHERE asset_type_id = ".$_GET['delid'];
  if(mysql_query($sqlx,$link)) {
    $delinfo = 'block';
    $msg = "Deleted information Successfully";
  } else {
    $delinfo = 'block';
    $msg = 'Error: Failed to delete asset. ' . mysql_error($link);
  }
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Assets</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Assets</li>
  </ol>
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
          <div class="box-body">
            <div class="form-group">
              <label for="txtassettype">Asset:</label>
              <input type="text" name="txtassettype" value="<?php echo gw_htmlspecialchars($asset_type);?>" id="txtassettype" class="form-control" />
            </div>
            <div class="form-group">
              <label for="ddlAssetType">Asset Type:</label>
              <select name="ddlAssetType" id="ddlAssetType" class="form-control">
                <option value="">-- Select Asset Type --</option>
                <?php
                $result_types = mysql_query("SELECT type_code, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
                if($result_types) {
                  while($row_type = mysql_fetch_array($result_types)) {
                    $selected = (gw_eq($row_type['type_code'] , $asset_type_code)) ? 'selected' : '';
                    echo '<option value="' . gw_htmlspecialchars($row_type['type_code']) . '" ' . $selected . '>' . gw_htmlspecialchars($row_type['type_code']) . ' (' . gw_htmlspecialchars($row_type['type_name']) . ')</option>';
                  }
                  mysql_free_result($result_types);
                } else {
                  echo '<option value="">Error: Failed to load asset types. ' . mysql_error($link) . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group fars pull-right">
              <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/asset_setting.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="btn btn-primary ouis ppp ggis"/>
            </div>
          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-ban"></i> Deleted Successfully !</h4>
          <?php echo gw_htmlspecialchars($msg); ?> </div>
        <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
          <?php echo gw_htmlspecialchars($msg); ?> </div>
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
          </div>
          <div class="box-body">
            <table class="table sakotable table-bordered table-striped dt-responsive">
              <thead>
                <tr>
                  <th>Asset</th>
                  <th>Asset Type Code</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysql_query("SELECT * FROM tbl_asset_type ORDER BY asset_type_id ASC ",$link);
                if(!$result) {
                  echo "<tr><td colspan='3'>Error: Failed to fetch assets. " . mysql_error($link) . "</td></tr>";
                } else {
                  while($row = mysql_fetch_array($result)){?>
                    <tr>
                      <td><?php echo gw_htmlspecialchars($row['asset_type']); ?></td>
                      <td><?php echo $row['asset_type_code'] ? gw_htmlspecialchars($row['asset_type_code']) : '-'; ?></td>
                      <td>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/asset_setting.php?spid=<?php echo $row['asset_type_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                        <?php
                        $session = $_SESSION['objLogin'];
                        $user_id = $session['user_id'];
                        $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
                        $role_qu = mysql_fetch_array($role_query);
                        if(gw_num($role_qu['role_id']) != 15){ ?>
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="deletestatusType(<?php echo $row['asset_type_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        <?php } ?>
                        <div id="employee_view_<?php echo $row['asset_type_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header orange_header">
                                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                                <h3 class="modal-title"><?php echo $_data['text_8'];?></h3>
                              </div>
                              <div class="modal-body model_view" align="center">&nbsp;
                                <div></div>
                                <div class="model_title"></div>
                              </div>
                              <div class="modal-body">
                                <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                                <div class="row">
                                  <div class="col-xs-12 jaz">
                                    <table class="table tablcss">
                                      <tbody>
                                        <tr>
                                          <td><b>Asset:</b></td>
                                          <td><?php echo gw_htmlspecialchars($row['asset_type']); ?></td>
                                        </tr>
                                        <tr>
                                          <td><b>Asset Type Code:</b></td>
                                          <td><?php echo $row['asset_type_code'] ? gw_htmlspecialchars($row['asset_type_code']) : '-'; ?></td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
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
  function deletestatusType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>setting/asset_setting.php?delid=' + Id;
    }
  }
</script>
<?php include('../footer.php'); ?>