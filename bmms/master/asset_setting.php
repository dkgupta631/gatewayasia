<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

  $asset_type ='';
  $asset_type_code = '';
  $asset_code = '';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "bmms/master/asset_setting.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['txtassettype'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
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

      // Auto-generate asset code with AST_ prefix
      $result_count = mysql_query("SELECT COUNT(*) as total FROM bmms_asset_type", $link);
      $count_row = mysql_fetch_array($result_count);
      $next_number = gw_num($count_row['total']) + 1;
      $auto_asset_code = 'AST_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);

      // Check if code already exists and increment if needed
      while(true) {
        $check_code = mysql_query("SELECT asset_type_id FROM bmms_asset_type WHERE asset_code = '$auto_asset_code'", $link);
        if(mysql_num_rows($check_code) == 0) {
          break;
        }
        $next_number++;
        $auto_asset_code = 'AST_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
      }

  $sql="INSERT INTO `bmms_asset_type`(`asset_type`, `asset_type_code`, `asset_code`) VALUES ('$_POST[txtassettype]', '$_POST[ddlassettypecode]', '$auto_asset_code')";
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);

        redirectTo(WEB_URL . 'bmms/master/asset_setting.php?m=add');
    }
else{
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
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
  $sql_update="UPDATE `bmms_asset_type` set asset_type = '$_POST[txtassettype]', asset_type_code = '$_POST[ddlassettypecode]' where asset_type_id= '" . (int)$_POST['hdnSpid'] . "'";
      mysql_query($sql_update, $link);
      mysql_close($link);
    redirectTo(WEB_URL . 'bmms/master/asset_setting.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM bmms_asset_type where asset_type_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $asset_type = $row['asset_type'];
      $asset_type_code = $row['asset_type_code'];
      $asset_code = isset($row['asset_code']) ? $row['asset_code'] : '';
      $button_text = "Update";
      $form_url = WEB_URL . "bmms/master/asset_setting.php?id=".$_GET['spid'];
      $hval = $row['asset_type_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->


<section class="content-header">
  <h1>Asset</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Asset</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12" style="padding:0;">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="form-top-custom ">
        <div class="box-body input-main" style="border:0 !important; box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px !important;">
          <div class="form-group field-text">
            <label for="txtassettype">Asset :</label>
            <input type="text" name="txtassettype" value="<?php echo $asset_type;?>" id="txtassettype" class="form-control" />
          </div>
          <div class="form-group field-text">
            <label for="ddlassettypecode">Choose Type :</label>
            <select name="ddlassettypecode" id="ddlassettypecode" class="form-control">
              <option value="">-- Choose Type --</option>
              <?php
              $result_asset_types = mysql_query("SELECT asset_id, type_code, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
              if ($result_asset_types) {
                  while ($row_asset_type = mysql_fetch_array($result_asset_types)) {
                      $selected = (gw_eq($row_asset_type['asset_id'] , $asset_type_code)) ? 'selected' : '';
                      echo '<option value="' . $row_asset_type['asset_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_asset_type['type_code']) . ' - ' . gw_htmlspecialchars($row_asset_type['type_name']) . '</option>';
                  }
                  mysql_free_result($result_asset_types);
              }
              ?>
            </select>
          </div>
          <div class="form-group fars pull-right form-top-custom-btns " style="width: 32% !important;display: flex ; justify-content: flex-start; align-items: center;  padding-top: 9px;">
          
     
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>bmms/master/asset_setting.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="btn btn-primary ouis ppp ggis" style="padding-top: 3px !important;"/>
          <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"  style="padding-top: 3px !important;"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
       
      <!-- /.box-body -->
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
      if($accs_row = mysql_fetch_array($accs_qry)){
        // print_r($accs_row);die();
        if(gw_num($accs_row['delete']) == 1) {      
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }

    $sqlx= "DELETE FROM `bmms_asset_type` WHERE asset_type_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Successfully";
}
?>      
      <!-- Main content -->
      <section class="content " style="padding: 0 15px !important;">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully"?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>

          <!-- Filter Box -->
          <div class="box box-info input-main">
            <div class="box-header">
              <h3 class="box-title">Filter Assets</h3>
            </div>
            <div class="box-body">
              <form method="GET" action="" class="form-inline form-top-custom-cs" >
                <div class="form-group" style="margin-right: 15px; margin-bottom:0; width:42%">
                  <label for="filter_asset_type">Filter by Asset Type:</label>
                  <select name="filter_asset_type" id="filter_asset_type" class="form-control" style="margin-left: 10px; width: 65%;">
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
                <div class="form-group" style="display:flex; align-items:center; justify-content:flex-start; gap:5px">
                  <button type="submit" class="btn-primary">Filter</button>
                  <a href="<?php echo WEB_URL; ?>bmms/master/asset_setting.php" class=" btn-default">Clear</a>
                </div>
              </form>
            </div>
          </div>

          <div class="box box-info input-main">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-table dt-none ">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Serial Number</th>
                    <th>Asset Code</th>
                    <th>Asset</th>
                    <th>Type</th>
                    <th>Enable AW <i class="fa fa-info-circle" data-toggle="tooltip" title="Enable Auto Work Order"></i></th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        // Build query with filter
        $where_clause = "";
        if(isset($_GET['filter_asset_type']) && $_GET['filter_asset_type'] != '') {
            $filter_asset_type = mysql_real_escape_string($_GET['filter_asset_type']);
            $where_clause = "WHERE t.asset_type_code = '$filter_asset_type'";
        }

        $query = "SELECT t.*, b.type_code, b.type_name FROM bmms_asset_type t LEFT JOIN bmms_asset_types b ON t.asset_type_code = b.asset_id $where_clause ORDER BY t.asset_type_id ASC";
        $result = mysql_query($query, $link);
        $serial_number = 1;
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $serial_number++; ?></td>
          <td><?php echo isset($row['asset_code']) && $row['asset_code'] ? $row['asset_code'] : 'AST_' . str_pad($row['asset_type_id'], 4, '0', STR_PAD_LEFT); ?></td>
          <td><?php echo $row['asset_type']; ?></td>
          <td><?php echo $row['type_code'] ? $row['type_code'] . ' - ' . $row['type_name'] : '-'; ?></td>
          <td>
            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#autoWorkOrderModal"
                    onclick="openAutoWorkOrderModal(<?php echo $row['asset_type_id']; ?>, '<?php echo addslashes($row['asset_type']); ?>')">
              <i class="fa fa-cog"></i> Enable
            </button>
          </td>
                    <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/asset_setting.php?spid=<?php echo $row['asset_type_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
                    <?php 
        $session = $_SESSION['objLogin'];
        $user_id = $session['user_id'];
        $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
        $role_qu = mysql_fetch_array($role_query);
        
        if(gw_num($role_qu['role_id']) == 15){
        }else{
            ?>
                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deletestatusType(<?php echo $row['asset_type_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                    <a class="btn btn-info" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/master/asset_history.php?asset_id=<?php echo $row['asset_type_id']; ?>" data-original-title="Asset History"><i class="fa fa-history"></i></a>
                    <?php } ?>
                      <div id="employee_view_<?php echo $row['asset_type_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header orange_header">
                              <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                              <h3 class="modal-title"><?php echo $_data['text_8'];?></h3>
                            </div>
                            <div class="modal-body model_view" align="center">&nbsp;
                              <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $station_logo;  ?>" />--></div>
                              <div class="model_title"><?php //echo $row['station_name']; ?></div>
                            </div>
                            <div class="modal-body">
                              <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                              <div class="row">
                                <div class="col-xs-12 jaz">
                                    
                                    <table class="table tablcss">
    <tbody>
       
     <tr><td>
         
                                     <b>Asset Type :</b></td>
                                     <td><?php echo $row['asset_type']; ?> </td> </tr>
                                     
                              
    </tbody>
  </table>       
                                     
                                     
                              </div>
                            </div>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                      </div></td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->

<!-- Auto Work Order Modal -->
<div class="modal fade" id="autoWorkOrderModal" tabindex="-1" role="dialog" aria-labelledby="autoWorkOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="autoWorkOrderModalLabel">Enable Auto Work Order</h4>
      </div>
      <form id="autoWorkOrderForm" method="POST" action="<?php echo WEB_URL; ?>bmms/ajax/save_auto_work_order.php">
        <div class="modal-body">
          <input type="hidden" id="modal_asset_type_id" name="asset_type_id" value="">

          <div class="form-group">
            <label>Asset Type:</label>
            <input type="text" id="modal_asset_type_name" class="form-control" readonly>
          </div>

          <div class="form-group">
            <label for="schedule_date">Schedule Date <span style="color: red;">*</span></label>
            <input type="date" id="schedule_date" name="schedule_date" class="form-control" required min="<?php echo gw_date('Y-m-d', gw_strtotime('+1 day')); ?>">
          </div>

          <div class="form-group">
            <label for="priority">Priority <span style="color: red;">*</span></label>
            <select id="priority" name="priority" class="form-control" required>
              <option value="">-- Select Priority --</option>
              <option value="High">High</option>
              <option value="Medium">Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>

          <div class="form-group">
            <label for="status">Status <span style="color: red;">*</span></label>
            <select id="status" name="status" class="form-control" required>
              <option value="Open">Open</option>
              <option value="In Progress">In Progress</option>
              <option value="Completed">Completed</option>
              <option value="On Hold">On Hold</option>
            </select>
          </div>

          <div class="form-group">
            <label for="maintenance_type">Maintenance Type <span style="color: red;">*</span></label>
            <select id="maintenance_type" name="maintenance_type" class="form-control" required>
              <option value="">-- Select Type --</option>
              <option value="Preventive">Preventive</option>
              <option value="Routine">Routine</option>
              <option value="Scheduled">Scheduled</option>
              <option value="Emergency">Emergency</option>
              <option value="Corrective">Corrective</option>
            </select>
          </div>

          <div class="form-group">
            <label for="duration_intervals">Duration Intervals (Days) <span style="color: red;">*</span></label>
            <input type="number" id="duration_intervals" name="duration_intervals" class="form-control" required min="1" step="1" placeholder="Enter number of days">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Auto Work Order</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script type="text/javascript">
  function deletestatusType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>bmms/master/asset_setting.php?delid=' + Id;
  }
  }

  function openAutoWorkOrderModal(assetTypeId, assetTypeName) {
    document.getElementById('modal_asset_type_id').value = assetTypeId;
    document.getElementById('modal_asset_type_name').value = assetTypeName;

    // Reset form
    document.getElementById('autoWorkOrderForm').reset();
    document.getElementById('modal_asset_type_id').value = assetTypeId;
    document.getElementById('modal_asset_type_name').value = assetTypeName;
  }

  // Handle form submission
  $(document).ready(function() {
    $('#autoWorkOrderForm').on('submit', function(e) {
      e.preventDefault();

      // Validate future date
      var scheduleDate = new Date($('#schedule_date').val());
      var today = gwNow();
      today.setHours(0,0,0,0);

      if(scheduleDate <= today) {
        alert('Schedule date must be a future date');
        return false;
      }

      $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {
          if(response.success) {
            alert('Auto Work Order schedule saved successfully!');
            $('#autoWorkOrderModal').modal('hide');
            location.reload();
          } else {
            alert('Error: ' + response.message);
          }
        },
        error: function() {
          alert('Error saving auto work order schedule');
        }
      });
    });
  });
  </script>

<?php include('../../footer.php'); ?>
