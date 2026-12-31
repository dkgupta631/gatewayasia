<?php require_once __DIR__ . '/../../php_compat.php'; 
include('../../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

// Developers use the report/module assignments maintained from
// developer_assign_modules.php.
$can_manage_work_orders = gw_num($_SESSION['login_type']) == 5;
if(gw_num($_SESSION['login_type']) == 1) {
  $developer_module_qry = mysql_query("SELECT id FROM developer_assign_modules WHERE user_id = '" . (int)$user_id . "' AND module_name IN ('Work Orders', 'Maintenance') LIMIT 1", $link);
  $can_manage_work_orders = $developer_module_qry && mysql_num_rows($developer_module_qry) > 0;
} elseif(gw_num($_SESSION['login_type']) != 5) {
  $accs_qry = mysql_query("SELECT p.`add` FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Orders'", $link);
  $accs_row = $accs_qry ? mysql_fetch_array($accs_qry) : false;
  $can_manage_work_orders = $accs_row && (int)$accs_row['add'] === 1;
}
if(!$can_manage_work_orders) {
  header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  exit;
}

$success = "none";
$msg = "";

$work_order_no = '';
$date_of_issue = gw_date('Y-m-d');
$scheduled_date = '';
$priority = '';
$status = 'Open';
$asset_type_id = '';
$asset_name_id = '';
$complex_id = '';
$subdivision_id = '';
$unit_id = '';
$manufacturer_model = '';
$maintenance_type = '';
$checklist_sop_reference = '';
$estimated_duration = '';
$task_description = '';
$technician_engineer_id = '';
$team_vendor = '';
$supervisor_approver_id = '';
$spare_parts_materials = '';
$tools_required = '';
$start_datetime = '';
$completion_datetime = '';
$attachments_photos = '';
$readings_temperature = '';
$readings_pressure = '';
$readings_hours_run = '';
$work_performed_notes = '';
$labor_hours = '';
$material_cost = '';
$total_cost = '';
$inspected_by_id = '';
$approval_status = 'Pending';
$signature_digital_approval = '';
$remarks_comments = '';

$title = "Add Work Order";
$button_text = "Save Work Order";
$successful_msg = "Work Order Added Successfully";
$form_url = WEB_URL . "bmms/work_order/add_work_order.php";
$hval = "0";
$is_edit_mode = false;
$is_view_mode = false;
$is_locked_completed = false;

function work_order_datetime_sql($value) {
  $value = gw_trim($value);
  if($value === '') {
    return 'NULL';
  }
  $timestamp = gw_strtotime($value);
  return $timestamp === false ? 'NULL' : "'" . gw_date('Y-m-d H:i:s', $timestamp) . "'";
}

if(isset($_GET['spid']) && (int)$_GET['spid'] > 0){
  $status_check = mysql_query("SELECT status FROM bmms_work_orders WHERE work_order_id = '".intval($_GET['spid'])."'", $link);
  if($status_check && $status_row = mysql_fetch_array($status_check)){
    $is_locked_completed = gw_in_array(strtolower(gw_trim($status_row['status'])), array('completed', 'closed'));
  }
}

if(isset($_GET['err']) && $_GET['err'] == 'completed') {
  $success = "block";
  $msg = "Cannot edit this work order because it is already completed.";
}


if(!isset($_GET['spid']) && !isset($_POST['work_order_no'])) {
  // Get count of existing work orders and add 1
  $result_count = mysql_query("SELECT COUNT(*) as total FROM bmms_work_orders", $link);
  $count_row = mysql_fetch_array($result_count);
  $next_number = gw_num($count_row['total']) + 1;
  $work_order_no = 'WO_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);


  while(true) {
    $check_code = mysql_query("SELECT work_order_id FROM bmms_work_orders WHERE work_order_no = '$work_order_no'", $link);
    if(mysql_num_rows($check_code) == 0) {
      break;
    }
    $next_number++;
    $work_order_no = 'WO_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
  }
}

// Create only when no work-order ID is being edited. Without this guard, an
// edit form submission is inserted as a new work order before the update code.
if(isset($_POST['work_order_no']) && !isset($_GET['spid'])){
  
  if(empty($_POST['work_order_no']) || $_POST['work_order_no'] == 'Auto-generated') {

    $result_count = mysql_query("SELECT COUNT(*) as total FROM bmms_work_orders", $link);
    $count_row = mysql_fetch_array($result_count);
    $next_number = gw_num($count_row['total']) + 1;
    $work_order_no = 'WO_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);


    while(true) {
      $check_code = mysql_query("SELECT work_order_id FROM bmms_work_orders WHERE work_order_no = '$work_order_no'", $link);
      if(mysql_num_rows($check_code) == 0) {
        break;
      }
      $next_number++;
      $work_order_no = 'WO_' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
    }
  } else {
    $work_order_no = $_POST['work_order_no'];
  }
  
  $checklist_file = '';
  $attachments_file = '';
  $signature_file = '';
  
  if(isset($_FILES['checklist_sop_file']) && gw_num($_FILES['checklist_sop_file']['error']) == 0) {
    $checklist_file = uploadFile($_FILES['checklist_sop_file'], 'checklist');
  }
  
  if(isset($_FILES['attachments_file']) && gw_num($_FILES['attachments_file']['error']) == 0) {
    $attachments_file = uploadFile($_FILES['attachments_file'], 'attachments');
  }
  
  if(isset($_FILES['signature_file']) && gw_num($_FILES['signature_file']['error']) == 0) {
    $signature_file = uploadFile($_FILES['signature_file'], 'signature');
  }
  $start_datetime_sql = work_order_datetime_sql(isset($_POST['start_datetime']) ? $_POST['start_datetime'] : '');
  $completion_datetime_sql = work_order_datetime_sql(isset($_POST['completion_datetime']) ? $_POST['completion_datetime'] : '');
  
  $sql = "INSERT INTO bmms_work_orders (
    work_order_no, date_of_issue, scheduled_date, priority, status, asset_type_id, asset_name_id,
    complex_id, subdivision_id, unit_id, manufacturer_model, maintenance_type,
    checklist_sop_reference, estimated_duration, task_description, technician_engineer_id,
    team_vendor, supervisor_approver_id, spare_parts_materials, tools_required,
    start_datetime, completion_datetime, attachments_photos, readings_temperature,
    readings_pressure, readings_hours_run, work_performed_notes, labor_hours,
    material_cost, total_cost, inspected_by_id, approval_status,
    signature_digital_approval, remarks_comments, created_by, created_at
  ) VALUES (
    '".mysql_real_escape_string($work_order_no)."',
    '".mysql_real_escape_string($_POST['date_of_issue'])."',
    '".mysql_real_escape_string($_POST['scheduled_date'])."',
    '".mysql_real_escape_string($_POST['priority'])."',
    '".mysql_real_escape_string($_POST['status'])."',
    '".intval($_POST['asset_type_id'])."',
    '".intval($_POST['asset_name_id'])."',
    '".intval($_POST['complex_id'])."',
    '".intval($_POST['subdivision_id'])."',
    '".intval($_POST['unit_id'])."',
    '".mysql_real_escape_string($_POST['manufacturer_model'])."',
    '".mysql_real_escape_string($_POST['maintenance_type'])."',
    '".mysql_real_escape_string($checklist_file)."',
    '".intval($_POST['estimated_duration'])."',
    '".mysql_real_escape_string($_POST['task_description'])."',
    '".intval($_POST['technician_engineer_id'])."',
    '".mysql_real_escape_string($_POST['team_vendor'])."',
    '".intval($_POST['supervisor_approver_id'])."',
    '".mysql_real_escape_string($_POST['spare_parts_materials'])."',
    '".mysql_real_escape_string($_POST['tools_required'])."',
    ".$start_datetime_sql.",
    ".$completion_datetime_sql.",
    '".mysql_real_escape_string($attachments_file)."',
    '".mysql_real_escape_string($_POST['readings_temperature'])."',
    '".mysql_real_escape_string($_POST['readings_pressure'])."',
    '".mysql_real_escape_string($_POST['readings_hours_run'])."',
    '".mysql_real_escape_string($_POST['work_performed_notes'])."',
    '".floatval($_POST['labor_hours'])."',
    '".floatval($_POST['material_cost'])."',
    '".floatval($_POST['total_cost'])."',
    '".intval($_POST['inspected_by_id'])."',
    '".mysql_real_escape_string($_POST['approval_status'])."',
    '".mysql_real_escape_string($signature_file)."',
    '".mysql_real_escape_string($_POST['remarks_comments'])."',
    '".$user_id."',
    NOW()
  )";
  
  if(mysql_query($sql, $link)){
    redirectTo(WEB_URL . 'bmms/work_order/work_order_list.php?m=add');
  } else {
    $success = "block";
    $msg = "Error: Failed to save work order. " . mysql_error($link);
  }
}

if(isset($_POST['work_order_no']) && isset($_GET['spid'])){

  $checklist_file = isset($_POST['existing_checklist']) ? $_POST['existing_checklist'] : '';
  $attachments_file = isset($_POST['existing_attachments']) ? $_POST['existing_attachments'] : '';
  $signature_file = isset($_POST['existing_signature']) ? $_POST['existing_signature'] : '';

  if(isset($_FILES['checklist_sop_file']) && gw_num($_FILES['checklist_sop_file']['error']) == 0) {
    $checklist_file = uploadFile($_FILES['checklist_sop_file'], 'checklist');
  }

  if(isset($_FILES['attachments_file']) && gw_num($_FILES['attachments_file']['error']) == 0) {
    $attachments_file = uploadFile($_FILES['attachments_file'], 'attachments');
  }

  if(isset($_FILES['signature_file']) && gw_num($_FILES['signature_file']['error']) == 0) {
    $signature_file = uploadFile($_FILES['signature_file'], 'signature');
  }
  $start_datetime_sql = work_order_datetime_sql(isset($_POST['start_datetime']) ? $_POST['start_datetime'] : '');
  $completion_datetime_sql = work_order_datetime_sql(isset($_POST['completion_datetime']) ? $_POST['completion_datetime'] : '');

  if($is_locked_completed) {
    $success = "block";
    $msg = "Cannot update this work order because it is already completed.";
  } else {
    $sql = "UPDATE bmms_work_orders SET
    date_of_issue = '".mysql_real_escape_string($_POST['date_of_issue'])."',
    scheduled_date = '".mysql_real_escape_string($_POST['scheduled_date'])."',
    priority = '".mysql_real_escape_string($_POST['priority'])."',
    status = '".mysql_real_escape_string($_POST['status'])."',
    asset_type_id = '".intval($_POST['asset_type_id'])."',
    asset_name_id = '".intval($_POST['asset_name_id'])."',
    complex_id = '".intval($_POST['complex_id'])."',
    subdivision_id = '".intval($_POST['subdivision_id'])."',
    unit_id = '".intval($_POST['unit_id'])."',
    manufacturer_model = '".mysql_real_escape_string($_POST['manufacturer_model'])."',
    maintenance_type = '".mysql_real_escape_string($_POST['maintenance_type'])."',
    checklist_sop_reference = '".mysql_real_escape_string($checklist_file)."',
    estimated_duration = '".intval($_POST['estimated_duration'])."',
    task_description = '".mysql_real_escape_string($_POST['task_description'])."',
    technician_engineer_id = '".intval($_POST['technician_engineer_id'])."',
    team_vendor = '".mysql_real_escape_string($_POST['team_vendor'])."',
    supervisor_approver_id = '".intval($_POST['supervisor_approver_id'])."',
    spare_parts_materials = '".mysql_real_escape_string($_POST['spare_parts_materials'])."',
    tools_required = '".mysql_real_escape_string($_POST['tools_required'])."',
    start_datetime = ".$start_datetime_sql.",
    completion_datetime = ".$completion_datetime_sql.",
    attachments_photos = '".mysql_real_escape_string($attachments_file)."',
    readings_temperature = '".mysql_real_escape_string($_POST['readings_temperature'])."',
    readings_pressure = '".mysql_real_escape_string($_POST['readings_pressure'])."',
    readings_hours_run = '".mysql_real_escape_string($_POST['readings_hours_run'])."',
    work_performed_notes = '".mysql_real_escape_string($_POST['work_performed_notes'])."',
    labor_hours = '".floatval($_POST['labor_hours'])."',
    material_cost = '".floatval($_POST['material_cost'])."',
    total_cost = '".floatval($_POST['total_cost'])."',
    inspected_by_id = '".intval($_POST['inspected_by_id'])."',
    approval_status = '".mysql_real_escape_string($_POST['approval_status'])."',
    signature_digital_approval = '".mysql_real_escape_string($signature_file)."',
    remarks_comments = '".mysql_real_escape_string($_POST['remarks_comments'])."',
    updated_by = '".$user_id."',
    updated_at = NOW()
    WHERE work_order_id = '".intval($_GET['spid'])."'";

    if(mysql_query($sql, $link)){
      redirectTo(WEB_URL . 'bmms/work_order/work_order_list.php?m=up');
    } else {
      $success = "block";
      $msg = "Error: Failed to update work order. " . mysql_error($link);
    }
  }
}

  if(isset($_GET['spid']) && $_GET['spid'] != ''){

  if(isset($_GET['mode']) && $_GET['mode'] == 'view') {
    $is_view_mode = true;
    $title = 'View Work Order Details';
    $button_text = 'Back to List';
  } else {
    $is_edit_mode = true;
    $title = 'Edit Work Order';
    $button_text = 'Update Work Order';
  }
  
  $result = mysql_query("SELECT * FROM bmms_work_orders WHERE work_order_id = '" . intval($_GET['spid']) . "'", $link);
  if($row = mysql_fetch_array($result)){
    $work_order_no = $row['work_order_no'];
    $date_of_issue = $row['date_of_issue'];
    $scheduled_date = $row['scheduled_date'];
    $priority = $row['priority'];
    $status = $row['status'];
    $asset_type_id = $row['asset_type_id'];
    $asset_name_id = $row['asset_name_id'];
    $complex_id = $row['complex_id'];
    $subdivision_id = $row['subdivision_id'];
    $unit_id = $row['unit_id'];
    $manufacturer_model = $row['manufacturer_model'];
    $maintenance_type = $row['maintenance_type'];
    $checklist_sop_reference = $row['checklist_sop_reference'];
    $estimated_duration = $row['estimated_duration'];
    $task_description = $row['task_description'];
    $technician_engineer_id = $row['technician_engineer_id'];
    $team_vendor = $row['team_vendor'];
    $supervisor_approver_id = $row['supervisor_approver_id'];
    $spare_parts_materials = $row['spare_parts_materials'];
    $tools_required = $row['tools_required'];
    $start_datetime = $row['start_datetime'];
    $completion_datetime = $row['completion_datetime'];
    $attachments_photos = $row['attachments_photos'];
    $readings_temperature = $row['readings_temperature'];
    $readings_pressure = $row['readings_pressure'];
    $readings_hours_run = $row['readings_hours_run'];
    $work_performed_notes = $row['work_performed_notes'];
    $labor_hours = $row['labor_hours'];
    $material_cost = $row['material_cost'];
    $total_cost = $row['total_cost'];
    $inspected_by_id = $row['inspected_by_id'];
    $approval_status = $row['approval_status'];
    $signature_digital_approval = $row['signature_digital_approval'];
    $remarks_comments = $row['remarks_comments'];

    if(strtolower(gw_trim($row['status'])) === 'completed') {
      $is_edit_mode = false;
      $is_view_mode = true;
      $title = 'View Work Order Details';
      $button_text = 'Back to List';
      $msg = $msg ?: "This work order is completed and cannot be edited.";
      $success = $success ?: "block";
    }
    
    $hval = $_GET['spid'];
    $form_url = WEB_URL . "bmms/work_order/add_work_order.php?spid=".$_GET['spid'];
    if($is_view_mode) {
      $form_url .= "&mode=view";
    }
  }
}

function uploadFile($file, $type) {
  $upload_dir = '../../uploads/work_orders/';
  if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
  }
  
  $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $new_filename = $type . '_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
  $target_file = $upload_dir . $new_filename;
  
  $allowed_types = array();
  if($type == 'checklist') {
    $allowed_types = array('pdf');
  } else {
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx');
  }
  
  if(!gw_in_array($file_extension, $allowed_types)) {
    return '';
  }
  
  if(move_uploaded_file($file['tmp_name'], $target_file)) {
    return $new_filename;
  }
  
  return '';
}
?>

<section class="content-header" >
  <h1><?php echo $title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="<?php echo WEB_URL?>bmms/work_order/work_order_list.php">Work Orders</a></li>
    <li class="active"><?php echo $title; ?></li>
  </ol>
  <div class="topbackplusadd">
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/work_order/work_order_list.php" data-original-title="Back"><i class="fa fa-reply"></i></a>
  </div>
</section>

<section class="content bg-blue-form">
  <div class="row">
    <div class="col-md-12">

      <div class="alert alert-success alert-dismissable" style="display:<?php echo $success; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> Success!</h4>
        <?php echo $msg; ?>
      </div>

      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"><?php echo $title; ?></h3>
        </div>

        <form <?php echo !$is_view_mode ? 'onSubmit="return validateWorkOrder();"' : 'onSubmit="return false;"'; ?> action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="bg-blue-form-content">
          <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">

            <div class="row">
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="work_order_no">Work Order No <span style="color: red;">*</span></label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php echo $work_order_no; ?>" />
                    <input type="hidden" name="work_order_no" value="<?php echo $work_order_no; ?>" />
                  <?php else: ?>
                    <input type="text" name="work_order_no" id="work_order_no" value="<?php echo $work_order_no; ?>" class="form-control" readonly />
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="complex_id">Complex <span style="color: red;">*</span></label>
                  <?php if($is_edit_mode || $is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($complex_id) {
                        $result_complex = mysql_query("SELECT name FROM tbl_add_building_info WHERE bldid = '$complex_id'",$link);
                        $row_complex = mysql_fetch_array($result_complex);
                        echo $row_complex['name'];
                      }
                    ?>" />
                    <input type="hidden" name="complex_id" value="<?php echo $complex_id; ?>" />
                  <?php else: ?>
                    <select name="complex_id" id="complex_id" class="form-control" required>
                      <option value="">-- Select Complex --</option>
                      <?php
                      $complex_query = "SELECT bldid, name FROM tbl_add_building_info";
                      $assigned_complex_ids = array();
                      if(!empty($_SESSION['building_ids']) && is_array($_SESSION['building_ids'])) {
                        foreach($_SESSION['building_ids'] as $assigned_complex_id) {
                          if((int)$assigned_complex_id > 0) $assigned_complex_ids[] = (int)$assigned_complex_id;
                        }
                      }
                      if(empty($assigned_complex_ids) && gw_num($_SESSION['login_type']) != 5) {
                        $assigned_complex_result = mysql_query("SELECT assign_complex FROM tbl_add_admin WHERE aid = '" . intval($user_id) . "'", $link);
                        if($assigned_complex_result && $assigned_complex_row = mysql_fetch_array($assigned_complex_result)) {
                          foreach(gw_explode(',', $assigned_complex_row['assign_complex']) as $assigned_complex_id) {
                            if((int)$assigned_complex_id > 0) $assigned_complex_ids[] = (int)$assigned_complex_id;
                          }
                        }
                      }
                      if(gw_num($_SESSION['login_type']) != 5) {
                        $complex_query .= " WHERE " . (!empty($assigned_complex_ids) ? "bldid IN (" . gw_implode(',', gw_array_unique($assigned_complex_ids)) . ")" : "1 = 0");
                      }
                      $complex_query .= " ORDER BY name ASC";
                      $result_complex = mysql_query($complex_query, $link);
                      if($result_complex) {
                        while($row_complex = mysql_fetch_array($result_complex)) {
                          $selected = (gw_eq($row_complex['bldid'] , $complex_id)) ? 'selected' : '';
                          echo '<option value="' . $row_complex['bldid'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_complex['name']) . '</option>';
                        }
                      }
                      ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="subdivision_id">Sub Division <span style="color: red;">*</span></label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($subdivision_id && $complex_id) {
                        $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$complex_id."' AND tbl_building_floor.building_floor_id='".$subdivision_id."'",$link);
                        $row_sub = mysql_fetch_array($result_sub);
                        echo $row_sub['floor_no'];
                      }
                    ?>" />
                    <input type="hidden" name="subdivision_id" value="<?php echo $subdivision_id; ?>" />
                  <?php else: ?>
                    <select name="subdivision_id" id="subdivision_id" class="form-control" required>
                      <option value="">-- Select Floor --</option>
                      <?php if($subdivision_id && $complex_id) {
                        $result_sub = mysql_query("SELECT bf.building_floor_id, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id WHERE bf.building_id = '" . intval($complex_id) . "' ORDER BY f.floor_no ASC", $link);
                        while($row_sub = mysql_fetch_array($result_sub)) {
                          echo '<option value="' . $row_sub['building_floor_id'] . '" ' . (gw_eq($row_sub['building_floor_id'] , $subdivision_id) ? 'selected' : '') . '>' . gw_htmlspecialchars($row_sub['floor_no']) . '</option>';
                        }
                      } ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="unit_id">Unit <span style="color: red;">*</span></label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($unit_id) {
                        $result_unit = mysql_query("SELECT unit_no FROM tbl_add_unit WHERE uid = '$unit_id'",$link);
                        $row_unit = mysql_fetch_array($result_unit);
                        echo $row_unit['unit_no'];
                      }
                    ?>" />
                    <input type="hidden" name="unit_id" value="<?php echo $unit_id; ?>" />
                  <?php else: ?>
                    <select name="unit_id" id="unit_id" class="form-control" required>
                      <option value="">-- Select Unit --</option>
                      <?php if($unit_id && $subdivision_id) {
                        $result_unit = mysql_query("SELECT uid, unit_no FROM tbl_add_unit WHERE building_floor_id = '" . intval($subdivision_id) . "' ORDER BY unit_no ASC", $link);
                        while($row_unit = mysql_fetch_array($result_unit)) {
                          echo '<option value="' . $row_unit['uid'] . '" ' . (gw_eq($row_unit['uid'] , $unit_id) ? 'selected' : '') . '>' . gw_htmlspecialchars($row_unit['unit_no']) . '</option>';
                        }
                      } ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="date_of_issue">Date of Issue <span style="color: red;">*</span></label>
                  <input type="date" name="date_of_issue" id="date_of_issue" value="<?php echo $date_of_issue; ?>" class="form-control" required min="<?php echo gw_date('Y-m-d'); ?>" <?php echo $is_view_mode ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="scheduled_date">Scheduled Date <span style="color: red;">*</span></label>
                  <input type="date" name="scheduled_date" id="scheduled_date" value="<?php echo $scheduled_date; ?>" class="form-control" required min="<?php echo gw_date('Y-m-d'); ?>" <?php echo $is_view_mode ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="priority">Priority <span style="color: red;">*</span></label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php echo $priority; ?>" />
                    <input type="hidden" name="priority" value="<?php echo $priority; ?>" />
                  <?php else: ?>
                    <select name="priority" id="priority" class="form-control" required>
                      <option value="">-- Select Priority --</option>
                      <option value="High" <?php echo ($priority == 'High') ? 'selected' : ''; ?>>High</option>
                      <option value="Medium" <?php echo ($priority == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                      <option value="Low" <?php echo ($priority == 'Low') ? 'selected' : ''; ?>>Low</option>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
          
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="status">Status <span style="color: red;">*</span></label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php echo $status; ?>" />
                    <input type="hidden" name="status" value="<?php echo $status; ?>" />
                  <?php else: ?>
                    <select name="status" id="status" class="form-control" required>
                      <option value="Open" <?php echo ($status == 'Open') ? 'selected' : ''; ?>>Open</option>
                      <option value="In Progress" <?php echo ($status == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                      <option value="Completed" <?php echo ($status == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                      <option value="On Hold" <?php echo ($status == 'On Hold') ? 'selected' : ''; ?>>On Hold</option>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="maintenance_type">Maintenance Type <span style="color: red;">*</span></label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php echo $maintenance_type; ?>" />
                    <input type="hidden" name="maintenance_type" value="<?php echo $maintenance_type; ?>" />
                  <?php else: ?>
                    <select name="maintenance_type" id="maintenance_type" class="form-control" required>
                      <option value="">-- Select Type --</option>
                      <option value="Preventive" <?php echo ($maintenance_type == 'Preventive') ? 'selected' : ''; ?>>Preventive</option>
                      <option value="Routine" <?php echo ($maintenance_type == 'Routine') ? 'selected' : ''; ?>>Routine</option>
                      <option value="Scheduled" <?php echo ($maintenance_type == 'Scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                      <option value="Emergency" <?php echo ($maintenance_type == 'Emergency') ? 'selected' : ''; ?>>Emergency</option>
                      <option value="Corrective" <?php echo ($maintenance_type == 'Corrective') ? 'selected' : ''; ?>>Corrective</option>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="estimated_duration">Estimated Duration (Hours) <span style="color: red;">*</span></label>
                  <input type="number" name="estimated_duration" id="estimated_duration" value="<?php echo $estimated_duration; ?>" class="form-control" required min="1" step="1" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="checklist_sop_file">Checklist / SOP Reference (PDF only)</label>
                  <?php if($is_view_mode): ?>
                    <?php if($checklist_sop_reference): ?>
                      <a href="<?php echo WEB_URL; ?>uploads/work_orders/<?php echo $checklist_sop_reference; ?>" target="_blank" class="form-control" style="display: block; padding: 6px 12px; text-decoration: none;"><?php echo $checklist_sop_reference; ?></a>
                    <?php else: ?>
                      <input type="text" class="form-control" readonly value="No file uploaded" />
                    <?php endif; ?>
                  <?php else: ?>
                    <input type="file" name="checklist_sop_file" id="checklist_sop_file" class="form-control" accept=".pdf" />
                    <?php if($checklist_sop_reference): ?>
                      <small>Current: <a href="<?php echo WEB_URL; ?>uploads/work_orders/<?php echo $checklist_sop_reference; ?>" target="_blank"><?php echo $checklist_sop_reference; ?></a></small>
                      <input type="hidden" name="existing_checklist" value="<?php echo $checklist_sop_reference; ?>" />
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <div class="row" style="margin-top:5px;">
              <div class="col-lg-12">
                <h4 class="bet-title"><span>01</span>Asset Information</h4>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="asset_type_id">Asset ID / Code <span style="color: red;">*</span></label>
                  <?php if($is_edit_mode || $is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($asset_type_id) {
                        $result_asset = mysql_query("SELECT type_name FROM bmms_asset_types WHERE asset_id = '$asset_type_id'", $link);
                        $row_asset = mysql_fetch_array($result_asset);
                        echo $row_asset['type_name'];
                      }
                    ?>" />
                    <input type="hidden" name="asset_type_id" value="<?php echo $asset_type_id; ?>" />
                  <?php else: ?>
                    <select name="asset_type_id" id="asset_type_id" class="form-control" required onchange="loadAssets(this)">
                      <option value="">-- Select Asset Type --</option>
                      <?php
                      $result_assets = mysql_query("SELECT asset_id, type_name FROM bmms_asset_types WHERE status = 1 AND type_name IS NOT NULL AND TRIM(type_name) <> '' ORDER BY type_name ASC", $link);
                      if($result_assets) {
                        while($row_asset = mysql_fetch_array($result_assets)) {
                          // Some legacy master rows contain only non-breaking or
                          // zero-width spaces. They render as blank dropdown rows.
                          $asset_type_name = gw_html_entity_decode($row_asset['type_name'], ENT_QUOTES, 'UTF-8');
                          $asset_type_visible_text = preg_replace('/[\s\x{00A0}\x{200B}]+/u', '', $asset_type_name);
                          if($asset_type_visible_text === '') {
                            continue;
                          }
                          $selected = (gw_eq($row_asset['asset_id'] , $asset_type_id)) ? 'selected' : '';
                          echo '<option value="' . $row_asset['asset_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($asset_type_name, ENT_QUOTES, 'UTF-8') . '</option>';
                        }
                      }
                      ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="asset_name_id">Asset Name / Description <span style="color: red;">*</span></label>
                  <?php if($is_edit_mode || $is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($asset_name_id) {
                        $result_asset_name = mysql_query("SELECT asset_type FROM bmms_asset_type WHERE asset_type_id = '$asset_name_id'", $link);
                        $row_asset_name = mysql_fetch_array($result_asset_name);
                        echo $row_asset_name['asset_type'];
                      }
                    ?>" />
                    <input type="hidden" name="asset_name_id" value="<?php echo $asset_name_id; ?>" />
                  <?php else: ?>
                    <select name="asset_name_id" id="asset_name_id" class="form-control" required>
                      <option value="">-- Select Asset --</option>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="manufacturer_model">Manufacturer / Model No</label>
                  <input type="text" name="manufacturer_model" id="manufacturer_model" value="<?php echo $manufacturer_model; ?>" class="form-control" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?> />
                </div>
              </div>
            </div>

            <div class="row" style="margin-top:5px;">
              <div class="col-lg-12">
                   <h4 class="bet-title"><span>02</span>Assigned To</h4>
                
              </div>
            </div>

            <div class="row">
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="technician_engineer_id">Technician / Engineer Name <span style="color: red;">*</span></label>
                  <?php if($is_edit_mode || $is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($technician_engineer_id) {
                        $result_tech = mysql_query("SELECT s_name FROM staff WHERE staff_id = '$technician_engineer_id'",$link);
                        $row_tech = mysql_fetch_array($result_tech);
                        echo $row_tech['s_name'];
                      }
                    ?>" />
                    <input type="hidden" name="technician_engineer_id" value="<?php echo $technician_engineer_id; ?>" />
                  <?php else: ?>
                    <select name="technician_engineer_id" id="technician_engineer_id" class="form-control" required>
                      <option value="">-- Select Technician --</option>
                      <?php
                      $result_tech = mysql_query("SELECT staff_id, s_name FROM staff WHERE role_id = 12 AND s_status = 1 ORDER BY s_name ASC", $link);
                      if($result_tech) {
                        while($row_tech = mysql_fetch_array($result_tech)) {
                          $selected = (gw_eq($row_tech['staff_id'] , $technician_engineer_id)) ? 'selected' : '';
                          echo '<option value="' . $row_tech['staff_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_tech['s_name']) . '</option>';
                        }
                      }
                      ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="supervisor_approver_id">Supervisor / Approver <span style="color: red;">*</span></label>
                  <?php if($is_edit_mode || $is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($supervisor_approver_id) {
                        $result_super = mysql_query("SELECT s_name FROM staff WHERE staff_id = '$supervisor_approver_id'",$link);
                        $row_super = mysql_fetch_array($result_super);
                        echo $row_super['s_name'];
                      }
                    ?>" />
                    <input type="hidden" name="supervisor_approver_id" value="<?php echo $supervisor_approver_id; ?>" />
                  <?php else: ?>
                    <select name="supervisor_approver_id" id="supervisor_approver_id" class="form-control" required>
                      <option value="">-- Select Supervisor --</option>
                      <?php
                      $result_super = mysql_query("SELECT staff_id, s_name FROM staff WHERE role_id IN (6,7,8,9) AND s_status = 1 ORDER BY s_name ASC", $link);
                      if($result_super) {
                        while($row_super = mysql_fetch_array($result_super)) {
                          $selected = (gw_eq($row_super['staff_id'] , $supervisor_approver_id)) ? 'selected' : '';
                          echo '<option value="' . $row_super['staff_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_super['s_name']) . '</option>';
                        }
                      }
                      ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 mb-3">
                <div class="table-form-inp">
                  <label for="inspected_by_id">Inspected By <span style="color: red;">*</span></label>
                  <?php if($is_edit_mode || $is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php
                      if($inspected_by_id) {
                        $result_inspector = mysql_query("SELECT s_name FROM staff WHERE staff_id = '$inspected_by_id'",$link);
                        $row_inspector = mysql_fetch_array($result_inspector);
                        echo $row_inspector['s_name'];
                      }
                    ?>" />
                    <input type="hidden" name="inspected_by_id" value="<?php echo $inspected_by_id; ?>" />
                  <?php else: ?>
                    <select name="inspected_by_id" id="inspected_by_id" class="form-control" required>
                      <option value="">-- Select Inspector --</option>
                      <?php
                      $result_inspector = mysql_query("SELECT staff_id, s_name FROM staff WHERE role_id IN (6,7,8,9) AND s_status = 1 ORDER BY s_name ASC", $link);
                      if($result_inspector) {
                        while($row_inspector = mysql_fetch_array($result_inspector)) {
                          $selected = (gw_eq($row_inspector['staff_id'] , $inspected_by_id)) ? 'selected' : '';
                          echo '<option value="' . $row_inspector['staff_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_inspector['s_name']) . '</option>';
                        }
                      }
                      ?>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-3 mb-3">
                <div class="table-form-inp">
                  <label for="team_vendor">Team / Vendor</label>
                  <input type="text" name="team_vendor" id="team_vendor" value="<?php echo $team_vendor; ?>" class="form-control" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-3 mb-3">
                <div class="table-form-inp">
                  <label for="approval_status">Approval Status</label>
                  <?php if($is_view_mode): ?>
                    <input type="text" class="form-control" readonly value="<?php echo $approval_status; ?>" />
                    <input type="hidden" name="approval_status" value="<?php echo $approval_status; ?>" />
                  <?php else: ?>
                    <select name="approval_status" id="approval_status" class="form-control">
                      <option value="Pending" <?php echo ($approval_status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                      <option value="Approved" <?php echo ($approval_status == 'Approved') ? 'selected' : ''; ?>>Approved</option>
                      <option value="Rejected" <?php echo ($approval_status == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                      <option value="Rework Required" <?php echo ($approval_status == 'Rework Required') ? 'selected' : ''; ?>>Rework Required</option>
                    </select>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-3 mb-3">
                <div class="table-form-inp">
                  <label for="start_datetime">Start Date & Time</label>
                  <input type="datetime-local" name="start_datetime" id="start_datetime" value="<?php echo $start_datetime ? gw_date('Y-m-d\\TH:i', gw_strtotime($start_datetime)) : ''; ?>" class="form-control" <?php echo $is_view_mode ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-3 mb-3">
                <div class="table-form-inp">
                  <label for="completion_datetime">Completion Date & Time</label>
                  <input type="datetime-local" name="completion_datetime" id="completion_datetime" value="<?php echo $completion_datetime ? gw_date('Y-m-d\\TH:i', gw_strtotime($completion_datetime)) : ''; ?>" class="form-control" <?php echo $is_view_mode ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-6  mb-3">
                <div class="table-form-inp">
                  <label for="task_description">Task Description</label>
                  <textarea name="task_description" id="task_description" class="form-control" rows="3" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $task_description; ?></textarea>
                </div>
              </div>
              <div class="col-lg-6 mb-3">
                <div class="table-form-inp">
                  <label for="spare_parts_materials">Spare Parts / Materials</label>
                  <textarea name="spare_parts_materials" id="spare_parts_materials" class="form-control" rows="3" placeholder="Item Name, Code, Quantity" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $spare_parts_materials; ?></textarea>
                </div>
              </div>
              <div class="col-lg-6  mb-3">
                <div class="table-form-inp">
                  <label for="tools_required">Tools Required</label>
                  <textarea name="tools_required" id="tools_required" class="form-control" rows="3" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $tools_required; ?></textarea>
                </div>
              </div>
              <div class="col-lg-6  mb-3">
                <div class="table-form-inp">
                  <label for="work_performed_notes">Work Performed Notes</label>
                  <textarea name="work_performed_notes" id="work_performed_notes" class="form-control" rows="3" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $work_performed_notes; ?></textarea>
                </div>
              </div>
              <div class="col-lg-3  mb-3">
                <div class="table-form-inp">
                  <label for="labor_hours">Labor Hours</label>
                  <input type="number" name="labor_hours" id="labor_hours" value="<?php echo $labor_hours; ?>" class="form-control" step="0.01" min="0" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-3  mb-3">
                <div class="table-form-inp">
                  <label for="material_cost">Material Cost in $</label>
                  <input type="number" name="material_cost" id="material_cost" value="<?php echo $material_cost; ?>" class="form-control" step="0.01" min="0" <?php echo $is_view_mode ? 'readonly' : ''; ?> />
                </div>
              </div>
              <div class="col-lg-3  mb-3">
                <div class="table-form-inp">
                  <label for="total_cost">Total Cost</label>
                  <input type="number" name="total_cost" id="total_cost" value="<?php echo $total_cost; ?>" class="form-control" step="0.01" min="0" readonly />
                </div>
              </div>
              <div class="col-lg-3  mb-3">
                <div class="table-form-inp">
                  <label for="attachments_file">Attachments / Photos</label>
                  <?php if($is_view_mode): ?>
                    <?php if($attachments_photos): ?>
                      <a href="<?php echo WEB_URL; ?>uploads/work_orders/<?php echo $attachments_photos; ?>" target="_blank" class="form-control" style="display: block; padding: 6px 12px; text-decoration: none;"><?php echo $attachments_photos; ?></a>
                    <?php else: ?>
                      <input type="text" class="form-control" readonly value="No file uploaded" />
                    <?php endif; ?>
                  <?php else: ?>
                    <input type="file" name="attachments_file" id="attachments_file" class="form-control" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx" />
                    <?php if($attachments_photos): ?>
                      <small>Current: <a href="<?php echo WEB_URL; ?>uploads/work_orders/<?php echo $attachments_photos; ?>" target="_blank"><?php echo $attachments_photos; ?></a></small>
                      <input type="hidden" name="existing_attachments" value="<?php echo $attachments_photos; ?>" />
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12  mb-3">
                <div class="table-form-inp">
                  <label for="remarks_comments">Remarks / Comments</label>
                  <textarea name="remarks_comments" id="remarks_comments" class="form-control" rows="3" <?php echo ($is_edit_mode || $is_view_mode) ? 'readonly' : ''; ?>><?php echo $remarks_comments; ?></textarea>
                </div>
              </div>
            </div>

            <div class="buttonrightclass" style="display:flex; justify-content:flex-start; margin-top:15px;">
              <?php if($is_view_mode): ?>
                <a href="<?php echo WEB_URL; ?>bmms/work_order/work_order_list.php" class="table-form-save-btn ouis ppp" style="text-decoration: none; padding: 10px 20px; display: inline-block;">Back to List</a>
              <?php else: ?>
                <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
                &nbsp;
                <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>bmms/work_order/work_order_list.php';" name="btnReset" id="btnReset" value="Cancel" class="table-form-reset-btn ggis ouis ppp"/>
              <?php endif; ?>
            </div>

          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
      </div>
    </div>
  </div>
</section>

<script type="text/javascript">
function validateWorkOrder() {
  if(document.getElementById('date_of_issue').value == '') {
    alert('Please select Date of Issue');
    return false;
  }

  if(document.getElementById('scheduled_date').value == '') {
    alert('Please select Scheduled Date');
    return false;
  }

  if(document.getElementById('priority').value == '') {
    alert('Please select Priority');
    return false;
  }

  if(document.getElementById('asset_type_id').value == '') {
    alert('Please select Asset ID / Code');
    return false;
  }

  if(document.getElementById('asset_name_id').value == '') {
    alert('Please select Asset Name / Description');
    return false;
  }

  if(document.getElementById('complex_id').value == '') {
    alert('Please select Complex');
    return false;
  }

  if(document.getElementById('subdivision_id').value == '') {
    alert('Please select Sub Division');
    return false;
  }

  if(document.getElementById('unit_id').value == '') {
    alert('Please select Unit');
    return false;
  }

  if(document.getElementById('maintenance_type').value == '') {
    alert('Please select Maintenance Type');
    return false;
  }

  if(document.getElementById('estimated_duration').value == '' || document.getElementById('estimated_duration').value <= 0) {
    alert('Please enter valid Estimated Duration');
    return false;
  }

  if(document.getElementById('technician_engineer_id').value == '') {
    alert('Please select Technician / Engineer');
    return false;
  }

  if(document.getElementById('supervisor_approver_id').value == '') {
    alert('Please select Supervisor / Approver');
    return false;
  }

  if(document.getElementById('inspected_by_id').value == '') {
    alert('Please select Inspector');
    return false;
  }

  var dateOfIssue = new Date(document.getElementById('date_of_issue').value);
  var scheduledDate = new Date(document.getElementById('scheduled_date').value);
  var today = gwNow();
  today.setHours(0,0,0,0);

  if(dateOfIssue < today) {
    alert('Date of Issue cannot be in the past');
    return false;
  }

  if(scheduledDate < today) {
    alert('Scheduled Date cannot be in the past');
    return false;
  }

  return true;
}


function loadAssets(assetTypeSelect) {
  <?php if($is_edit_mode || $is_view_mode): ?>
  return; 
  <?php endif; ?>

  var assetTypeId = assetTypeSelect.value;
  var assetSelect = document.getElementById('asset_name_id');

  assetSelect.innerHTML = '<option value="">-- Select Asset --</option>';

  if (assetTypeId) {

    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL; ?>bmms/ajax/get_assets_by_type.php',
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
        } else {
          console.log('No assets found or error:', response.message);
        }
      },
      error: function(xhr, status, error) {
        console.log('AJAX Error:', error);
        console.log('Response:', xhr.responseText);
      }
    });
  }
}

$(document).ready(function(){
  <?php if(!$is_view_mode): ?>
  // Complex change - load floors
  $('#complex_id').change(function(){
    var complexId = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php',
      data: {complex_id: complexId},
      success: function(data){
        $('#subdivision_id').html(data);
        $('#unit_id').html('<option value="">-- Select Unit --</option>');
      }
    });
  });

  // Floor change - load units
  $('#subdivision_id').change(function(){
    var floorId = $(this).val();
    var complexId = $('#complex_id').val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php',
      data: {floor_id: floorId, complex_id: complexId},
      success: function(data){
        $('#unit_id').html(data);
      }
    });
  });

  <?php endif; ?>
});
</script>

<?php include('../../footer.php'); ?>
