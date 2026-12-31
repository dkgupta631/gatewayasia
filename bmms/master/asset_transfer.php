<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_unit.php');
include('../includes/asset_status_integration.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$transfer_code = '';
$asset_type_id = '';
$asset_name_id = '';
$from_complex_id = '';
$from_subdivision_id = '';
$from_unit_id = '';
$to_complex_id = '';
$to_subdivision_id = '';
$to_unit_id = '';
$transfer_date = '';
$from_date = '';
$to_date = '';
$condition_status = 'Used';
$purpose = '';
$history_type = '';
$remarks = '';
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "bmms/master/asset_transfer.php";
$hval = 0;

if(isset($_POST['submit'])){
    if($_POST['hdnSpid'] == '0'){
      // Check permissions
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }
    
      $result_count = mysql_query("SELECT COUNT(*) as total FROM bmms_asset_transfer", $link);
      $count_row = mysql_fetch_array($result_count);
      $next_number = gw_num($count_row['total']) + 1;
      $auto_transfer_code = 'ATC' . str_pad($next_number, 4, '0', STR_PAD_LEFT);

      while(true) {
        $check_code = mysql_query("SELECT transfer_id FROM bmms_asset_transfer WHERE transfer_code = '$auto_transfer_code'", $link);
        if(mysql_num_rows($check_code) == 0) {
          break;
        }
        $next_number++;
        $auto_transfer_code = 'ATC' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
      }
    
      // Validate dates
      if(isset($_POST['from_date']) && isset($_POST['to_date']) && $_POST['from_date'] != '' && $_POST['to_date'] != '') {
        if(gw_strtotime($_POST['to_date']) <= gw_strtotime($_POST['from_date'])) {
          $_SESSION['error_message'] = 'To Date must be greater than From Date.';
          redirectTo(WEB_URL . 'bmms/master/asset_transfer.php?m=error');
        }
      }

      $validation = validateTransferLocation($_POST['from_unit_id'], $_POST['to_unit_id'], $link);
      if(!$validation['valid']) {
        $_SESSION['error_message'] = $validation['message'];
        redirectTo(WEB_URL . 'bmms/master/asset_transfer.php?m=error');
      }

      $from_date = isset($_POST['from_date']) && $_POST['from_date'] != '' ? $_POST['from_date'] : $_POST['transfer_date'];
      $to_date = isset($_POST['to_date']) && $_POST['to_date'] != '' ? $_POST['to_date'] : NULL;

      $sql="INSERT INTO `bmms_asset_transfer`(`transfer_code`, `asset_type_id`, `asset_id`, `from_complex_id`, `from_subdivision_id`, `from_unit_id`, `to_complex_id`, `to_subdivision_id`, `to_unit_id`, `transfer_date`, `from_date`, `to_date`, `condition_status`, `purpose`, `history_type`, `remarks`, `created_by`)
            VALUES ('$auto_transfer_code', '$_POST[asset_type_id]', '$_POST[asset_name_id]', '$_POST[from_complex_id]', '$_POST[from_subdivision_id]', '$_POST[from_unit_id]', '$_POST[to_complex_id]', '$_POST[to_subdivision_id]', '$_POST[to_unit_id]', '$_POST[transfer_date]', '$from_date', " . ($to_date ? "'$to_date'" : "NULL") . ", '$_POST[condition_status]', '$_POST[purpose]', '$_POST[history_type]', '$_POST[remarks]', '".$_SESSION['objLogin']['user_id']."')";

      $transfer_result = mysql_query($sql, $link);

      if($transfer_result) {

        $status_update = updateAssetAssignmentStatus(
          $_POST['asset_name_id'],
          $_POST['from_unit_id'],
          $_POST['to_unit_id'],
          $_POST['transfer_date'],
          $link
        );

        if($status_update) {

          $log_details = "Asset transferred from unit " . $_POST['from_unit_id'] . " to unit " . $_POST['to_unit_id'];
          logAssetStatusChange($_POST['asset_name_id'], 'transfer', $log_details, $_SESSION['objLogin']['user_id'], $link);
        }
      }
      
      mysql_close($link);
      redirectTo(WEB_URL . 'bmms/master/asset_transfer.php?m=add');
    } else {
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }
    
      $from_date = isset($_POST['from_date']) && $_POST['from_date'] != '' ? $_POST['from_date'] : $_POST['transfer_date'];
      $to_date = isset($_POST['to_date']) && $_POST['to_date'] != '' ? $_POST['to_date'] : NULL;

      $sql_update="UPDATE `bmms_asset_transfer` SET
                   asset_type_id = '$_POST[asset_type_id]',
                   asset_id = '$_POST[asset_name_id]',
                   from_complex_id = '$_POST[from_complex_id]',
                   from_subdivision_id = '$_POST[from_subdivision_id]',
                   from_unit_id = '$_POST[from_unit_id]',
                   to_complex_id = '$_POST[to_complex_id]',
                   to_subdivision_id = '$_POST[to_subdivision_id]',
                   to_unit_id = '$_POST[to_unit_id]',
                   transfer_date = '$_POST[transfer_date]',
                   from_date = '$from_date',
                   to_date = " . ($to_date ? "'$to_date'" : "NULL") . ",
                   condition_status = '$_POST[condition_status]',
                   purpose = '$_POST[purpose]',
                   history_type = '$_POST[history_type]',
                   remarks = '$_POST[remarks]'
                   WHERE transfer_id= '" . (int)$_POST['hdnSpid'] . "'";
      mysql_query($sql_update, $link);
      mysql_close($link);
      redirectTo(WEB_URL . 'bmms/master/asset_transfer.php?m=up');
    }
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_transfer = mysql_query("SELECT * FROM bmms_asset_transfer WHERE transfer_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_transfer)){
      $transfer_code = $row['transfer_code'];
      $asset_type_id = $row['asset_type_id'];
      $asset_name_id = $row['asset_id'];
      $from_complex_id = $row['from_complex_id'];
      $from_subdivision_id = $row['from_subdivision_id'];
      $from_unit_id = $row['from_unit_id'];
      $to_complex_id = $row['to_complex_id'];
      $to_subdivision_id = $row['to_subdivision_id'];
      $to_unit_id = $row['to_unit_id'];
      $transfer_date = $row['transfer_date'];
      $from_date = isset($row['from_date']) ? $row['from_date'] : '';
      $to_date = isset($row['to_date']) ? $row['to_date'] : '';
      $condition_status = $row['condition_status'];
      $purpose = $row['purpose'];
      $history_type = $row['history_type'];
      $remarks = $row['remarks'];
      $button_text = "Update";
      $form_url = WEB_URL . "bmms/master/asset_transfer.php?id=".$_GET['spid'];
      $hval = $row['transfer_id'];
    }
}

if(isset($_GET['delid']) && $_GET['delid'] != ''){
  $sql_del = "DELETE FROM bmms_asset_transfer WHERE transfer_id = '" . (int)$_GET['delid'] . "'";
  mysql_query($sql_del, $link);
  mysql_close($link);
  redirectTo(WEB_URL . 'bmms/master/asset_transfer.php?m=del');
}

// Message handling
$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Asset Transfer added successfully!';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Asset Transfer updated successfully!';
}
if(isset($_GET['m']) && $_GET['m'] == 'del'){
  $delinfo = 'block';
  $msg = 'Asset Transfer deleted successfully!';
}
if(isset($_GET['m']) && $_GET['m'] == 'error'){
  $delinfo = 'block';
  $msg = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : 'An error occurred!';
  unset($_SESSION['error_message']);
}
?>
<style>
.box-body .form-group{
    width:100%;
}
h4.box-title{
    font-size:18px;
    font-weight:600;
        color: #364978;
}
.row{
    margin:0;
}
hr{
    border-top:1px solid #ccc;
}
.form-group label span{
    color:red;
}

.bdr-table tr th {

   background-color: rgb(62 97 140)  !important;
    color: #fff !important;
    border: 1px solid #a5a5a5 !important;
    text-align:center;
}
.bdr-table tr td {

   vertical-align:middle !important;
    text-align:center;
}
   .action-btns{
       display:flex;
       justify-content:center;
       align-items:center;
       gap:5px
   }
    .action-btns a{
        margin:0 !important;
    }
    .assigned-row {
        background-color: #d4edda !important;
    }
    .assigned-row:hover {
        background-color: #c3e6cb !important;
    }
    input, select{
        height:40px !important;
       
    }
    textarea{
        min-height:100px;
    }
    .box-body .form-group input,.box-body .form-group select,.box-body .form-group textarea{
         border-radius:4px !important;
    }
    .filter-btn{
        padding:7px 25px;
        border-radius:5px;
        background-color:#364978;
        color:#fff;
        display:flex;
        justify-content:Center;
        align-items:center;
        font-size:14px;
    }
    .clear-btn{
        padding:7px 25px;
        border-radius:5px;
        background-color:#b23939;
        color:#fff;
        display:flex;
        justify-content:Center;
        align-items:center;
        font-size:14px;
    }
    .custom-form-section .vendor-form, .input-main{
        border-radius:10px !important;
    }
</style>

<!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Asset Transfer</h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
        <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
        <li class="active">Asset Transfer</li>
      </ol>
    </section>

    <section class="content custom-form-section">
      <div class="row">
        <div class="col-xs-12" style="padding:0;">
          <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Alert!</h4>
            <?php echo $msg; ?>
          </div>
          <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?>
          </div>
          <div class="box vendor-form">
            <div class="box-header">
              <h3 class="box-title">Asset Transfer Management</h3>
            </div>
            
            <div class="box-body" style="background-color:transparent;">
              <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" style="    margin-left: -10px;">
                <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
                
                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="transfer_code">Transfer Code</label>
                      <input type="text" name="transfer_code" id="transfer_code" class="form-control" value="<?php echo $transfer_code; ?>" readonly placeholder="Auto-generated"/>
                    </div>
                  </div>
                  
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="asset_type_id">Asset Type <span class="required">*</span></label>
                      <select name="asset_type_id" id="asset_type_id" class="form-control" required>
                        <option value="">-- Select Asset Type --</option>
                        <?php
                        $result_asset_types = mysql_query("SELECT asset_id, type_code, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
                        if ($result_asset_types) {
                            while ($row_asset_type = mysql_fetch_array($result_asset_types)) {
                                $selected = (gw_eq($row_asset_type['asset_id'] , $asset_type_id)) ? 'selected' : '';
                                echo '<option value="' . $row_asset_type['asset_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_asset_type['type_code']) . ' - ' . gw_htmlspecialchars($row_asset_type['type_name']) . '</option>';
                            }
                            mysql_free_result($result_asset_types);
                        }
                        ?>
                      </select>
                    </div>
                  </div>
              
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="asset_name_id">Asset Name <span class="required">*</span></label>
                      <select name="asset_name_id" id="asset_name_id" class="form-control" required>
                        <option value="">-- Select Asset Name --</option>
                        <?php if($asset_type_id) {
                          $asset_names = mysql_query("SELECT asset_type_id, asset_type, asset_code FROM bmms_asset_type WHERE asset_type_code = '$asset_type_id' ORDER BY asset_type ASC", $link);
                          while($asset_name = mysql_fetch_array($asset_names)){ ?>
                            <option value='<?php echo $asset_name["asset_type_id"]; ?>' <?php if(gw_eq($asset_name_id,$asset_name['asset_type_id'])){echo "selected=selected";} ?>>
                              <?php echo $asset_name["asset_type"] . ' (' . $asset_name["asset_code"] . ')'; ?>
                            </option>
                          <?php }
                        } ?>
                      </select>
                    </div>
                  </div>
                  
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="transfer_date">Transfer Date <span class="required">*</span></label>
                      <input type="date" name="transfer_date" id="transfer_date" class="form-control" value="<?php echo $transfer_date; ?>" required/>
                    </div>
                  </div>
             
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="from_date">From Date <span class="required">*</span></label>
                      <input type="date" name="from_date" id="from_date" class="form-control" value="<?php echo $from_date; ?>" required/>
                      <small class="text-muted">Start date of the transfer period</small>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="to_date">To Date <span class="required">*</span></label>
                      <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo $to_date; ?>" required/>
                      <small class="text-muted">End date of the transfer period (must be greater than From Date)</small>
                      <div id="date_error" class="text-danger" style="display: none;"></div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <h4 class="box-title">From Location <span class="required">*</span></h4>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="from_complex_id">From Complex <span class="required">*</span></label>
                      <select name="from_complex_id" id="from_complex_id" class="form-control" required>
                        <option value="">-- Select Complex --</option>
                        <?php
                        $result_complexes = mysql_query("SELECT bldid, name FROM tbl_add_building_info ORDER BY name ASC", $link);
                        if ($result_complexes) {
                            while ($row_complex = mysql_fetch_array($result_complexes)) {
                                $selected = (gw_eq($row_complex['bldid'] , $from_complex_id)) ? 'selected' : '';
                                echo '<option value="' . $row_complex['bldid'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_complex['name']) . '</option>';
                            }
                            mysql_free_result($result_complexes);
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="from_subdivision_id">From Sub Division <span class="required">*</span></label>
                      <select name="from_subdivision_id" id="from_subdivision_id" class="form-control" required>
                        <option value="">-- Select Sub Division --</option>
                        <?php if($from_complex_id) {
                          $from_subdivisions = mysql_query("SELECT DISTINCT bf.building_floor_id, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON bf.floor_id = f.fid WHERE bf.building_id = '$from_complex_id' ORDER BY f.floor_no ASC", $link);
                          while($from_subdivision = mysql_fetch_array($from_subdivisions)){ ?>
                            <option value='<?php echo $from_subdivision["building_floor_id"]; ?>' <?php if(gw_eq($from_subdivision_id,$from_subdivision['building_floor_id'])){echo "selected=selected";} ?>>
                              <?php echo $from_subdivision["floor_no"]; ?>
                            </option>
                          <?php }
                        } ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="from_unit_id">From Unit No <span class="required">*</span></label>
                      <select name="from_unit_id" id="from_unit_id" class="form-control" required>
                        <option value="">-- Select Unit No --</option>
                        <?php if($from_subdivision_id) {
                          $from_units = mysql_query("SELECT DISTINCT u.uid, u.unit_no FROM tbl_add_unit u LEFT JOIN tbl_building_floor bf ON u.building_floor_id = bf.building_floor_id WHERE bf.building_floor_id = '$from_subdivision_id' ORDER BY u.unit_no ASC", $link);
                          while($from_unit = mysql_fetch_array($from_units)){ ?>
                            <option value='<?php echo $from_unit["uid"]; ?>' <?php if(gw_eq($from_unit_id,$from_unit['uid'])){echo "selected=selected";} ?>>
                              <?php echo $from_unit["unit_no"]; ?>
                            </option>
                          <?php }
                        } ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <h4 class="box-title">To Location <span class="required">*</span></h4>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="to_complex_id">To Complex <span class="required">*</span></label>
                      <select name="to_complex_id" id="to_complex_id" class="form-control" required>
                        <option value="">-- Select Complex --</option>
                        <?php
                        $result_complexes = mysql_query("SELECT bldid, name FROM tbl_add_building_info ORDER BY name ASC", $link);
                        if ($result_complexes) {
                            while ($row_complex = mysql_fetch_array($result_complexes)) {
                                $selected = (gw_eq($row_complex['bldid'] , $to_complex_id)) ? 'selected' : '';
                                echo '<option value="' . $row_complex['bldid'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_complex['name']) . '</option>';
                            }
                            mysql_free_result($result_complexes);
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="to_subdivision_id">To Sub Division <span class="required">*</span></label>
                      <select name="to_subdivision_id" id="to_subdivision_id" class="form-control" required>
                        <option value="">-- Select Sub Division --</option>
                        <?php if($to_complex_id) {
                          $to_subdivisions = mysql_query("SELECT DISTINCT bf.building_floor_id, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON bf.floor_id = f.fid WHERE bf.building_id = '$to_complex_id' ORDER BY f.floor_no ASC", $link);
                          while($to_subdivision = mysql_fetch_array($to_subdivisions)){ ?>
                            <option value='<?php echo $to_subdivision["building_floor_id"]; ?>' <?php if(gw_eq($to_subdivision_id,$to_subdivision['building_floor_id'])){echo "selected=selected";} ?>>
                              <?php echo $to_subdivision["floor_no"]; ?>
                            </option>
                          <?php }
                        } ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="to_unit_id">To Unit No <span class="required">*</span></label>
                      <select name="to_unit_id" id="to_unit_id" class="form-control" required>
                        <option value="">-- Select Unit No --</option>
                        <?php if($to_subdivision_id) {
                          $to_units = mysql_query("SELECT DISTINCT u.uid, u.unit_no FROM tbl_add_unit u LEFT JOIN tbl_building_floor bf ON u.building_floor_id = bf.building_floor_id WHERE bf.building_floor_id = '$to_subdivision_id' ORDER BY u.unit_no ASC", $link);
                          while($to_unit = mysql_fetch_array($to_units)){ ?>
                            <option value='<?php echo $to_unit["uid"]; ?>' <?php if(gw_eq($to_unit_id,$to_unit['uid'])){echo "selected=selected";} ?>>
                              <?php echo $to_unit["unit_no"]; ?>
                            </option>
                          <?php }
                        } ?>
                      </select>
                    </div>
                  </div>
                </div>
                 <div class="row">
                     <div class="col-lg-12">
                         <hr/>
                     </div>
                 </div>

                <!-- Additional Fields -->
                <div class="row" style="    flex-wrap: wrap; display: flex ;">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="condition_status">Condition Status</label>
                      <select name="condition_status" id="condition_status" class="form-control">
                        <option value="Used" <?php if($condition_status == 'Used') echo 'selected'; ?>>Used</option>
                        <option value="New" <?php if($condition_status == 'New') echo 'selected'; ?>>New</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="history_type">History Type</label>
                      <input type="text" name="history_type" id="history_type" class="form-control" value="<?php echo $history_type; ?>" placeholder="e.g., Transfer, Maintenance, Upgrade"/>
                    </div>
                  </div>
               
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="purpose">Purpose</label>
                      <textarea name="purpose" id="purpose" class="form-control" rows="3" placeholder="Purpose of transfer"><?php echo $purpose; ?></textarea>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="remarks">Remarks</label>
                      <textarea name="remarks" id="remarks" class="form-control" rows="3" placeholder="Additional remarks"><?php echo $remarks; ?></textarea>
                    </div>
                  </div>
                </div>

                <div class="form-group" style="display:flex; justify-content:center; align-items:center;">
                  <input type="submit" name="submit" style="    padding: 0 20px; border-radius: 5px !important;" class="table-form-save-btn" value="<?php echo $button_text; ?>"/>
                  <a href="<?php echo WEB_URL; ?>bmms/master/asset_transfer.php" class="table-form-reset-btn">Cancel</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xs-12" style="padding:0;">
       

          <div class="box" style="border-top:0;">
            <div class="box-header">
              <h3 class="box-title">Asset Transfer List</h3>
            </div>

            <div class="box-body bdr-0 input-main bdr-table dt-none">
                <div>
                     <form method="GET" action="" class="form-inline">
                <div class="row" style="margin:0;">
                  <div class="col-lg-4" style="padding-left:0;">
                    <div class="form-group" style="width:100%;">
                      <label for="filter_asset_type">Filter by Asset Type:</label>
                      <select name="filter_asset_type" id="filter_asset_type" class="form-control" style="width:100%;">
                        <option value="">-- All Asset Types --</option>
                        <?php
                        $filter_asset_type = isset($_GET['filter_asset_type']) ? $_GET['filter_asset_type'] : '';
                        $result_filter_types = mysql_query("SELECT asset_id, type_code, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
                        if ($result_filter_types) {
                            while ($row_filter_type = mysql_fetch_array($result_filter_types)) {
                                $selected = (gw_eq($row_filter_type['asset_id'] , $filter_asset_type)) ? 'selected' : '';
                                echo '<option value="' . $row_filter_type['asset_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_filter_type['type_code']) . ' - ' . gw_htmlspecialchars($row_filter_type['type_name']) . '</option>';
                            }
                            mysql_free_result($result_filter_types);
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group" style="width:100%;">
                      <label for="filter_asset">Filter by Asset:</label>
                      <select name="filter_asset" id="filter_asset" class="form-control" style="width:100%;">
                        <option value="">-- All Assets --</option>
                        <?php
                        $filter_asset = isset($_GET['filter_asset']) ? $_GET['filter_asset'] : '';
                        $result_filter_assets = mysql_query("SELECT asset_type_id, asset_type, asset_code FROM bmms_asset_type ORDER BY asset_type ASC", $link);
                        if ($result_filter_assets) {
                            while ($row_filter_asset = mysql_fetch_array($result_filter_assets)) {
                                $selected = (gw_eq($row_filter_asset['asset_type_id'] , $filter_asset)) ? 'selected' : '';
                                echo '<option value="' . $row_filter_asset['asset_type_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_filter_asset['asset_type']) . ' (' . gw_htmlspecialchars($row_filter_asset['asset_code']) . ')</option>';
                            }
                            mysql_free_result($result_filter_assets);
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group" style="padding-top:25px; display:flex; justify-content:start;gap:10px; align-items:center;">
                      <button type="submit" class="filter-btn">Filter</button>
                      <a href="<?php echo WEB_URL; ?>bmms/master/asset_transfer.php" class="clear-btn">Clear</a>
                    </div>
                  </div>
                </div>
              </form>
                </div>
              <div class="table-over">
                  <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Serial Number</th>
                    <th>Transfer Code</th>
                    <th>Asset Type</th>
                    <th>Asset Name</th>
                    <th>From Complex</th>
                    <th>From Subdivision</th>
                    <th>From Unit</th>
                    <th>To Complex</th>
                    <th>To Subdivision</th>
                    <th>To Unit</th>
                    <th>Transfer Date</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Condition Status</th>
                    <th>Purpose</th>
                    <th>History Type</th>
                    <th>Remarks</th>
                    <th>Created By</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        // Build WHERE clause for filters
        $where_conditions = array();
        if(isset($_GET['filter_asset_type']) && $_GET['filter_asset_type'] != '') {
            $filter_asset_type = mysql_real_escape_string($_GET['filter_asset_type']);
            $where_conditions[] = "at.asset_type_id = '$filter_asset_type'";
        }
        if(isset($_GET['filter_asset']) && $_GET['filter_asset'] != '') {
            $filter_asset = mysql_real_escape_string($_GET['filter_asset']);
            $where_conditions[] = "at.asset_id = '$filter_asset'";
        }

        $where_clause = '';
        if(!empty($where_conditions)) {
            $where_clause = 'WHERE ' . gw_implode(' AND ', $where_conditions);
        }

        $query = "SELECT at.*, bat.type_name as asset_type_name, tat.asset_type as asset_name, tat.asset_code,
                               fb.name as from_building, tb.name as to_building,
                               ff.floor_no as from_floor, tf.floor_no as to_floor,
                               fu.unit_no as from_unit, tu.unit_no as to_unit,
                               s.s_name as created_by_name
                               FROM bmms_asset_transfer at
                               LEFT JOIN bmms_asset_types bat ON at.asset_type_id = bat.asset_id
                               LEFT JOIN bmms_asset_type tat ON at.asset_id = tat.asset_type_id
                               LEFT JOIN tbl_add_building_info fb ON at.from_complex_id = fb.bldid
                               LEFT JOIN tbl_add_building_info tb ON at.to_complex_id = tb.bldid
                               LEFT JOIN tbl_building_floor fbf ON at.from_subdivision_id = fbf.building_floor_id
                               LEFT JOIN tbl_add_floor ff ON fbf.floor_id = ff.fid
                               LEFT JOIN tbl_building_floor tbf ON at.to_subdivision_id = tbf.building_floor_id
                               LEFT JOIN tbl_add_floor tf ON tbf.floor_id = tf.fid
                               LEFT JOIN tbl_add_unit fu ON at.from_unit_id = fu.uid
                               LEFT JOIN tbl_add_unit tu ON at.to_unit_id = tu.uid
                               LEFT JOIN staff s ON at.created_by = s.staff_id
                               $where_clause
                               ORDER BY at.transfer_id DESC";
                               //echo $query; die;
        $result = mysql_query($query, $link);
        $serial_number = 1;
        while($row = mysql_fetch_array($result)){
            // Check if this asset is currently assigned to the "To" unit
            $is_assigned = false;
            if($row['to_unit_id']) {
                $assignment_check = mysql_query("SELECT COUNT(*) as count FROM bmms_unit_asset_assignment WHERE asset_name_id = '".$row['asset_id']."' AND unit_id = '".$row['to_unit_id']."' AND status = 'Assigned' AND (to_date IS NULL OR to_date = '0000-00-00')", $link);
                if($assignment_check) {
                    $assignment_row = mysql_fetch_array($assignment_check);
                    $is_assigned = (gw_num($assignment_row['count']) > 0);
                }
            }
            $row_class = $is_assigned ? 'assigned-row' : '';
        ?>
                  <tr class="<?php echo $row_class; ?>">
          <td><?php echo $serial_number++; ?></td>
          <td><?php echo $row['transfer_code']; ?></td>
          <td><?php echo $row['asset_type_name']; ?></td>
          <td><?php echo $row['asset_name'] . ' (' . $row['asset_code'] . ')'; ?></td>
          <td><?php echo $row['from_building'] ? $row['from_building'] : 'N/A'; ?></td>
          <td><?php echo $row['from_floor'] ? $row['from_floor'] : 'N/A'; ?></td>
          <td><?php echo $row['from_unit'] ? $row['from_unit'] : 'N/A'; ?></td>
          <td><?php echo $row['to_building'] ? $row['to_building'] : 'N/A'; ?></td>
          <td><?php echo $row['to_floor'] ? $row['to_floor'] : 'N/A'; ?></td>
          <td><?php echo $row['to_unit'] ? $row['to_unit'] : 'N/A'; ?></td>
          <td><?php echo gw_date('d-m-Y', gw_strtotime($row['transfer_date'])); ?></td>
          <td><?php echo isset($row['from_date']) && $row['from_date'] ? gw_date('d-m-Y', gw_strtotime($row['from_date'])) : 'N/A'; ?></td>
          <td><?php echo isset($row['to_date']) && $row['to_date'] ? gw_date('d-m-Y', gw_strtotime($row['to_date'])) : 'N/A'; ?></td>
          <td><span class="label label-success"><?php echo $row['condition_status']; ?></span></td>
          <td><?php echo $row['purpose'] ? gw_htmlspecialchars($row['purpose']) : 'N/A'; ?></td>
          <td><?php echo $row['history_type'] ? gw_htmlspecialchars($row['history_type']) : 'N/A'; ?></td>
          <td><?php echo $row['remarks'] ? gw_htmlspecialchars($row['remarks']) : 'N/A'; ?></td>
          <td><?php echo $row['created_by_name'] ? gw_htmlspecialchars($row['created_by_name']) : 'N/A'; ?></td>
                    <td>
                      <div class="action-btns">
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/asset_transfer.php?spid=<?php echo $row['transfer_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                      <?php
        $session = $_SESSION['objLogin'];
        $user_id = $session['user_id'];
        $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
        $role_qu = mysql_fetch_array($role_query);

        if(gw_num($role_qu['role_id']) == 15){
        }else{
            ?>
                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteTransfer(<?php echo $row['transfer_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                  <?php } ?>
                      </div>
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
              </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>



<script type="text/javascript">
$(document).ready(function() {

    <?php if(gw_num($hval) > 0): ?>

    var assetTypeId = $('#asset_type_id').val();
    if(assetTypeId) {
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/ajax/get_assets_by_type.php',
            data: {asset_type_id: assetTypeId},
            dataType: 'json',
            success: function(response) {
                if(response.success && response.assets.length > 0) {
                    var options = '<option value="">-- Select Asset Name --</option>';
                    $.each(response.assets, function(index, asset) {
                        var selected = (asset.id == '<?php echo $asset_name_id; ?>') ? 'selected' : '';
                        options += '<option value="' + asset.id + '" ' + selected + '>' + asset.name + '</option>';
                    });
                    $('#asset_name_id').html(options);
                }
            }
        });
    }

    var fromComplexId = $('#from_complex_id').val();
    if(fromComplexId) {
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php',
            data: {complex_id: fromComplexId},
            success: function(data){
                $('#from_subdivision_id').html(data);
                $('#from_subdivision_id').val('<?php echo $from_subdivision_id; ?>');

                var fromSubdivisionId = '<?php echo $from_subdivision_id; ?>';
                if(fromSubdivisionId) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php',
                        data: {floor_id: fromSubdivisionId, complex_id: fromComplexId},
                        success: function(data){
                            $('#from_unit_id').html(data);
                            $('#from_unit_id').val('<?php echo $from_unit_id; ?>');
                        }
                    });
                }
            }
        });
    }

    var toComplexId = $('#to_complex_id').val();
    if(toComplexId) {
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php',
            data: {complex_id: toComplexId},
            success: function(data){
                $('#to_subdivision_id').html(data);
                $('#to_subdivision_id').val('<?php echo $to_subdivision_id; ?>');

                var toSubdivisionId = '<?php echo $to_subdivision_id; ?>';
                if(toSubdivisionId) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php',
                        data: {floor_id: toSubdivisionId, complex_id: toComplexId},
                        success: function(data){
                            $('#to_unit_id').html(data);
                            $('#to_unit_id').val('<?php echo $to_unit_id; ?>');
                        }
                    });
                }
            }
        });
    }
    <?php endif; ?>

    $('#asset_type_id').change(function(){
        var assetTypeId = $(this).val();
        $('#asset_name_id').html('<option value="">-- Select Asset Name --</option>');

        if(assetTypeId) {
            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL; ?>bmms/ajax/get_assets_by_type.php',
                data: {asset_type_id: assetTypeId},
                dataType: 'json',
                success: function(response) {
                    if(response.success && response.assets.length > 0) {
                        var options = '<option value="">-- Select Asset Name --</option>';
                        $.each(response.assets, function(index, asset) {
                            options += '<option value="' + asset.id + '">' + asset.name + '</option>';
                        });
                        $('#asset_name_id').html(options);
                    } else {
                        $('#asset_name_id').html('<option value="">-- No Assets Found --</option>');
                    }
                },
                error: function() {
                    $('#asset_name_id').html('<option value="">-- Error Loading Assets --</option>');
                }
            });
        }
    });

    $('#from_complex_id').change(function(){
        var complexId = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php',
            data: {complex_id: complexId},
            success: function(data){
                $('#from_subdivision_id').html(data);
                $('#from_unit_id').html('<option value="">-- Select Unit No --</option>');

                // Sync to "To" section only in create mode (when hdnSpid is 0)
                <?php if(gw_num($hval) == 0): ?>
                $('#to_complex_id').val(complexId).trigger('change');
                <?php endif; ?>
            }
        });
    });

    $('#from_subdivision_id').change(function(){
        var floorId = $(this).val();
        var complexId = $('#from_complex_id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php',
            data: {floor_id: floorId, complex_id: complexId},
            success: function(data){
                $('#from_unit_id').html(data);

                // Sync to "To" section only in create mode
                <?php if(gw_num($hval) == 0): ?>
                // First load the floors for the To section, then set the value
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php',
                    data: {complex_id: $('#to_complex_id').val()},
                    success: function(toData){
                        $('#to_subdivision_id').html(toData);
                        $('#to_subdivision_id').val(floorId);
                    }
                });
                <?php endif; ?>
            }
        });
    });

    // Sync unit selection from From to To (only in create mode)
    $(document).on('change', '#from_unit_id', function(){
        <?php if(gw_num($hval) == 0): ?>
        var unitId = $(this).val();
        var floorId = $('#from_subdivision_id').val();
        var complexId = $('#from_complex_id').val();

        if(unitId && floorId && complexId) {
            // Load units for To section and set the same unit
            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php',
                data: {floor_id: floorId, complex_id: complexId},
                success: function(data){
                    $('#to_unit_id').html(data);
                    $('#to_unit_id').val(unitId);
                }
            });
        }
        <?php endif; ?>
    });

    $('#to_complex_id').change(function(){
        var complexId = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php',
            data: {complex_id: complexId},
            success: function(data){
                $('#to_subdivision_id').html(data);
                $('#to_unit_id').html('<option value="">-- Select Unit No --</option>');
            }
        });
    });

    $('#to_subdivision_id').change(function(){
        var floorId = $(this).val();
        var complexId = $('#to_complex_id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php',
            data: {floor_id: floorId, complex_id: complexId},
            success: function(data){
                $('#to_unit_id').html(data);
            }
        });
    });

    // Date validation
    function validateDates() {
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();
        var errorDiv = $('#date_error');

        if(fromDate && toDate) {
            var fromDateObj = new Date(fromDate);
            var toDateObj = new Date(toDate);

            if(toDateObj <= fromDateObj) {
                errorDiv.text('To Date must be greater than From Date').show();
                return false;
            } else {
                errorDiv.hide();
                return true;
            }
        }
        return true;
    }

    $('#from_date, #to_date').on('change', function() {
        validateDates();
    });

    // Form submission validation
    $('form').on('submit', function(e) {
        if(!validateDates()) {
            e.preventDefault();
            return false;
        }
    });
});

function deleteTransfer(Id){
    var iAnswer = confirm("Are you sure you want to delete this transfer?");
    if(iAnswer){
        window.location = '<?php echo WEB_URL;?>bmms/master/asset_transfer.php?delid=' + Id;
    }
}
</script>

<?php include('../../footer.php'); ?>
