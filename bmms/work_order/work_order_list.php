<?php require_once __DIR__ . '/../../php_compat.php'; 
include('../../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

// Developers use the report/module assignments maintained from
// developer_assign_modules.php. Staff roles retain their action-based
// privileges.
$can_access_work_orders = gw_num($_SESSION['login_type']) == 5;
if(gw_num($_SESSION['login_type']) == 1) {
  $developer_module_qry = mysql_query("SELECT id FROM developer_assign_modules WHERE user_id = '" . (int)$user_id . "' AND module_name IN ('Work Orders', 'Maintenance') LIMIT 1", $link);
  $can_access_work_orders = $developer_module_qry && mysql_num_rows($developer_module_qry) > 0;
} elseif(gw_num($_SESSION['login_type']) != 5) {
  $accs_qry = mysql_query("SELECT p.`list` FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Orders'", $link);
  $accs_row = $accs_qry ? mysql_fetch_array($accs_qry) : false;
  $can_access_work_orders = $accs_row && (int)$accs_row['list'] === 1;
}
if(!$can_access_work_orders) {
  header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  exit;
}

$delinfo = 'none';
$addinfo = 'none';
$msg = "";

// Close/reopen from the list. Closing is intentionally a separate action so
// users do not accidentally complete a work order while editing other fields.
if(isset($_GET['closeid']) && (int)$_GET['closeid'] > 0) {
  $close_sql = "UPDATE bmms_work_orders SET status = 'Completed', updated_by = '" . intval($user_id) . "', updated_at = NOW() WHERE work_order_id = " . (int)$_GET['closeid'];
  if(mysql_query($close_sql, $link)) {
    $addinfo = 'block';
    $msg = "Work Order Closed Successfully";
  } else {
    $delinfo = 'block';
    $msg = "Error: Failed to close work order. " . mysql_error($link);
  }
}
if(isset($_GET['openid']) && (int)$_GET['openid'] > 0) {
  $open_sql = "UPDATE bmms_work_orders SET status = 'Open', updated_by = '" . intval($user_id) . "', updated_at = NOW() WHERE work_order_id = " . (int)$_GET['openid'];
  if(mysql_query($open_sql, $link)) {
    $addinfo = 'block';
    $msg = "Work Order Reopened Successfully";
  } else {
    $delinfo = 'block';
    $msg = "Error: Failed to reopen work order. " . mysql_error($link);
  }
}

// Handle delete
if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5 && gw_num($_SESSION['login_type']) != 1) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Orders'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx = "DELETE FROM bmms_work_orders WHERE work_order_id = " . (int)$_GET['delid'];
  if(mysql_query($sqlx, $link)) {
    $delinfo = 'block';
    $msg = "Work Order Deleted Successfully";
  } else {
    $delinfo = 'block';
    $msg = "Error: Failed to delete work order. " . mysql_error($link);
  }
}

// Handle success messages
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Work Order Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Work Order Updated Successfully";
}

// Search and filter parameters
$search_wo_no = isset($_GET['search_wo_no']) ? mysql_real_escape_string($_GET['search_wo_no']) : '';
$search_status = isset($_GET['search_status']) ? mysql_real_escape_string($_GET['search_status']) : '';
$search_priority = isset($_GET['search_priority']) ? mysql_real_escape_string($_GET['search_priority']) : '';
$search_asset = isset($_GET['search_asset']) ? mysql_real_escape_string($_GET['search_asset']) : '';
$search_technician = isset($_GET['search_technician']) ? mysql_real_escape_string($_GET['search_technician']) : '';
$search_work_order_type = isset($_GET['search_work_order_type']) ? mysql_real_escape_string($_GET['search_work_order_type']) : '';
$search_complex_id = isset($_GET['search_complex_id']) ? (int)$_GET['search_complex_id'] : 0;
$search_subdivision_id = isset($_GET['search_subdivision_id']) ? (int)$_GET['search_subdivision_id'] : 0;
$search_unit_id = isset($_GET['search_unit_id']) ? (int)$_GET['search_unit_id'] : 0;

// Developers may only see work orders for their assigned complexes.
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

// Build WHERE clause
$where_conditions = array();
if($search_wo_no) {
  $where_conditions[] = "wo.work_order_no LIKE '%$search_wo_no%'";
}
if($search_status) {
  $where_conditions[] = "wo.status = '$search_status'";
}
if($search_priority) {
  $where_conditions[] = "wo.priority = '$search_priority'";
}
if($search_asset) {
  $where_conditions[] = "(bat.type_name LIKE '%$search_asset%' OR at.asset_type LIKE '%$search_asset%')";
}
if($search_technician) {
  $where_conditions[] = "tech.s_name LIKE '%$search_technician%'";
}
if($search_work_order_type) {
  $where_conditions[] = "wo.work_order_type = '$search_work_order_type'";
}
if(gw_num($_SESSION['login_type']) != 5) {
  $where_conditions[] = !empty($assigned_complex_ids)
    ? "wo.complex_id IN (" . gw_implode(',', gw_array_unique($assigned_complex_ids)) . ")"
    : "1 = 0";
}
if($search_complex_id) $where_conditions[] = "wo.complex_id = $search_complex_id";
if($search_subdivision_id) $where_conditions[] = "wo.subdivision_id = $search_subdivision_id";
if($search_unit_id) $where_conditions[] = "wo.unit_id = $search_unit_id";

$where_clause = '';
if(!empty($where_conditions)) {
  $where_clause = 'WHERE ' . gw_implode(' AND ', $where_conditions);
}
?>
<style>
    .box-body .form-group {
    width: 100% !important;
    
}
.topbackplusadd{
    display:flex;
    justify-content:flex-end;
    align-items:Center;
}
.topbackplusadd a{
    padding:7px 15px;
    border-radius:40px;
        margin-right: 17px;
    margin-top: 10px;
}
</style>
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Work Orders</h1>
  <ol class="breadcrumb" style="    right: 30px;">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Work Orders</li>
  </ol>
  <div class="topbackplusadd" style="position:static;"> 
    <a class="btn btn-success" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bmms/work_order/add_work_order.php" data-original-title="Add New" style="width:fit-content; padding:4px 10px !important;"><i class="fa fa-plus"></i> Add Work Order</a> 
  </div>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      
      <!-- Success/Error Messages -->
      <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
        <?php echo $msg; ?>
      </div>
      
      <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> Success!</h4>
        <?php echo $msg; ?>
      </div>
      
      <!-- Search/Filter Box -->
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Search & Filter Work Orders</h3>
        </div>
        <div class="box-body">
          <form method="GET" action="" class="box-body-form-cs">
            <div class="row" style="margin:0; margin-left: -10px;">
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Work Order No:</label>
                  <select name="search_wo_no" class="form-control select2">
                    <option value="">All Work Orders</option>
                    <?php
                    $work_order_option_where = '';
                    if(gw_num($_SESSION['login_type']) != 5) {
                      $work_order_option_where = !empty($assigned_complex_ids)
                        ? ' WHERE complex_id IN (' . gw_implode(',', gw_array_unique($assigned_complex_ids)) . ')'
                        : ' WHERE 1 = 0';
                    }
                    $work_order_options = mysql_query("SELECT work_order_no FROM bmms_work_orders" . $work_order_option_where . " ORDER BY work_order_no DESC", $link);
                    while($work_order_option = mysql_fetch_array($work_order_options)) {
                      $selected = ($search_wo_no === $work_order_option['work_order_no']) ? 'selected' : '';
                      echo '<option value="' . gw_htmlspecialchars($work_order_option['work_order_no']) . '" ' . $selected . '>' . gw_htmlspecialchars($work_order_option['work_order_no']) . '</option>';
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Complex:</label>
                  <select name="search_complex_id" id="search_complex_id" class="form-control">
                    <option value="">All Complexes</option>
                    <?php
                    $complex_option_where = '';
                    if(gw_num($_SESSION['login_type']) != 5) {
                      $complex_option_where = !empty($assigned_complex_ids)
                        ? ' WHERE bldid IN (' . gw_implode(',', gw_array_unique($assigned_complex_ids)) . ')'
                        : ' WHERE 1 = 0';
                    }
                    $complex_options = mysql_query("SELECT bldid, name FROM tbl_add_building_info" . $complex_option_where . " ORDER BY name ASC", $link);
                    while($complex_option = mysql_fetch_array($complex_options)) {
                      echo '<option value="' . (int)$complex_option['bldid'] . '" ' . (gw_eq($search_complex_id , $complex_option['bldid']) ? 'selected' : '') . '>' . gw_htmlspecialchars($complex_option['name']) . '</option>';
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Subdivision:</label>
                  <select name="search_subdivision_id" id="search_subdivision_id" class="form-control">
                    <option value="">All Subdivisions</option>
                    <?php if($search_complex_id) {
                      $subdivision_options = mysql_query("SELECT bf.building_floor_id, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id WHERE bf.building_id = $search_complex_id ORDER BY f.floor_no ASC", $link);
                      while($subdivision_option = mysql_fetch_array($subdivision_options)) {
                        echo '<option value="' . (int)$subdivision_option['building_floor_id'] . '" ' . (gw_eq($search_subdivision_id , $subdivision_option['building_floor_id']) ? 'selected' : '') . '>' . gw_htmlspecialchars($subdivision_option['floor_no']) . '</option>';
                      }
                    } ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Unit:</label>
                  <select name="search_unit_id" id="search_unit_id" class="form-control">
                    <option value="">All Units</option>
                    <?php if($search_subdivision_id) {
                      $unit_options = mysql_query("SELECT uid, unit_no FROM tbl_add_unit WHERE building_floor_id = $search_subdivision_id ORDER BY unit_no ASC", $link);
                      while($unit_option = mysql_fetch_array($unit_options)) {
                        echo '<option value="' . (int)$unit_option['uid'] . '" ' . (gw_eq($search_unit_id , $unit_option['uid']) ? 'selected' : '') . '>' . gw_htmlspecialchars($unit_option['unit_no']) . '</option>';
                      }
                    } ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Status:</label>
                  <select name="search_status" class="form-control">
                    <option value="">All Status</option>
                    <option value="Open" <?php echo ($search_status == 'Open') ? 'selected' : ''; ?>>Open</option>
                    <option value="In Progress" <?php echo ($search_status == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                    <option value="Completed" <?php echo ($search_status == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="On Hold" <?php echo ($search_status == 'On Hold') ? 'selected' : ''; ?>>On Hold</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Priority:</label>
                  <select name="search_priority" class="form-control">
                    <option value="">All Priority</option>
                    <option value="High" <?php echo ($search_priority == 'High') ? 'selected' : ''; ?>>High</option>
                    <option value="Medium" <?php echo ($search_priority == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                    <option value="Low" <?php echo ($search_priority == 'Low') ? 'selected' : ''; ?>>Low</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Asset:</label>
                  <input type="text" name="search_asset" value="<?php echo $search_asset; ?>" class="form-control" placeholder="Asset name">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Technician:</label>
                  <input type="text" name="search_technician" value="<?php echo $search_technician; ?>" class="form-control" placeholder="Technician name">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>Work Order Type:</label>
                  <select name="search_work_order_type" class="form-control">
                    <option value="">All Types</option>
                    <option value="Auto" <?php echo ($search_work_order_type == 'Auto') ? 'selected' : ''; ?>>Auto</option>
                    <option value="Manual" <?php echo ($search_work_order_type == 'Manual') ? 'selected' : ''; ?>>Manual</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group button-hover-cs"  style="display:flex; justify-content:flex-start; align-items:center; gap:5px;padding-top:25px;">

                  <button type="submit" class="table-form-save-btn">Search</button>
                  <a href="<?php echo WEB_URL; ?>bmms/work_order/work_order_list.php" class="table-form-reset-btn">Clear</a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
      
      <!-- Work Orders List -->
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Work Orders List</h3>
        </div>
        <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">
          <table class="table sakotable table-bordered table-striped" style="border:0 !important;border:1px solid #cccccc2e !important;">
            <thead>
              <tr>
                <th>Work Order No</th>
                <th>Type</th>
                <th>Date of Issue</th>
                <th>Scheduled Date</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Asset</th>
                <th>Technician</th>
                <th>Supervisor</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "SELECT wo.*,
                        bat.type_name as asset_type_name,
                        at.asset_type as asset_name,
                        tech.s_name as technician_name,
                        super.s_name as supervisor_name,
                        insp.s_name as inspector_name,
                        complex.name as complex_name
                        FROM bmms_work_orders wo
                        LEFT JOIN bmms_asset_types bat ON wo.asset_type_id = bat.asset_id
                        LEFT JOIN bmms_asset_type at ON wo.asset_name_id = at.asset_type_id
                        LEFT JOIN staff tech ON wo.technician_engineer_id = tech.staff_id
                        LEFT JOIN staff super ON wo.supervisor_approver_id = super.staff_id
                        LEFT JOIN staff insp ON wo.inspected_by_id = insp.staff_id
                        LEFT JOIN tbl_add_building_info complex ON wo.complex_id = complex.bldid
                        $where_clause
                        ORDER BY wo.work_order_id DESC";
              
              $result = mysql_query($query, $link);
              
              if(!$result) {
                echo "<tr><td colspan='9'>Error: Failed to fetch work orders. " . mysql_error($link) . "</td></tr>";
              } else {
                if(mysql_num_rows($result) == 0) {
                  echo "<tr><td colspan='9' class='text-center'>No work orders found.</td></tr>";
                } else {
                  while($row = mysql_fetch_array($result)){
                    $priority_class = '';
                    switch($row['priority']) {
                      case 'High': $priority_class = 'label-danger'; break;
                      case 'Medium': $priority_class = 'label-warning'; break;
                      case 'Low': $priority_class = 'label-success'; break;
                    }
                    
                    $status_class = '';
                    switch($row['status']) {
                      case 'Open': $status_class = 'label-primary'; break;
                      case 'In Progress': $status_class = 'label-warning'; break;
                      case 'Completed': $status_class = 'label-success'; break;
                      case 'On Hold': $status_class = 'label-default'; break;
                    }
                    ?>
                    <tr>
                      <td><?php echo gw_htmlspecialchars($row['work_order_no']); ?></td>
                      <td>
                        <?php
                        $type_class = ($row['work_order_type'] == 'Auto') ? 'label-info' : 'label-default';
                        echo '<span class="label ' . $type_class . '">' . gw_htmlspecialchars($row['work_order_type']) . '</span>';
                        ?>
                      </td>
                      <td><?php echo gw_date('d/m/Y', gw_strtotime($row['date_of_issue'])); ?></td>
                      <td><?php echo gw_date('d/m/Y', gw_strtotime($row['scheduled_date'])); ?></td>
                      <td><span class="label <?php echo $priority_class; ?>"><?php echo gw_htmlspecialchars($row['priority']); ?></span></td>
                      <td><span class="label <?php echo $status_class; ?>"><?php echo gw_htmlspecialchars($row['status']); ?></span></td>
                      <td><?php echo gw_htmlspecialchars($row['asset_type_name'] . ($row['asset_name'] ? ' - ' . $row['asset_name'] : '')); ?></td>
                      <td><?php echo gw_htmlspecialchars($row['technician_name']); ?></td>
                      <td><?php echo gw_htmlspecialchars($row['supervisor_name']); ?></td>
                      <td>
                        <div style="display:flex; gap:5px;">
                          <a class="btn btn-warning btn-sm" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/work_order/work_order_bom.php?work_order_id=<?php echo $row['work_order_id']; ?>" data-original-title="BOM"><i class="fa fa-list-alt"></i></a>
                          <a class="btn btn-info btn-sm" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/work_order/add_work_order.php?spid=<?php echo $row['work_order_id']; ?>&mode=view" data-original-title="View"><i class="fa fa-eye"></i></a>
                          <a class="btn btn-primary btn-sm" data-toggle="tooltip" href="<?php echo WEB_URL;?>bmms/work_order/add_work_order.php?spid=<?php echo $row['work_order_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                          <?php if(strtolower($row['status']) === 'completed'): ?>
                            <a class="btn btn-success btn-sm" data-toggle="tooltip" onclick="openWorkOrder(<?php echo $row['work_order_id']; ?>);" href="javascript:;" data-original-title="Open Work Order"><i class="fa fa-unlock"></i></a>
                          <?php else: ?>
                            <a class="btn btn-warning btn-sm" data-toggle="tooltip" onclick="closeWorkOrder(<?php echo $row['work_order_id']; ?>);" href="javascript:;" data-original-title="Close Work Order"><i class="fa fa-lock"></i></a>
                          <?php endif; ?>
                          <a class="btn btn-danger btn-sm" data-toggle="tooltip" onclick="deleteWorkOrder(<?php echo $row['work_order_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        </div>
                      </td>
                    </tr>
                    <?php 
                  }
                }
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<script type="text/javascript">
  function deleteWorkOrder(Id){
    var iAnswer = confirm("Are you sure you want to delete this Work Order? This action cannot be undone.");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>bmms/work_order/work_order_list.php?delid=' + Id;
    }
  }

  function closeWorkOrder(Id){
    if(confirm('Do you want to close this WORK ORDER?')){
      window.location = '<?php echo WEB_URL;?>bmms/work_order/work_order_list.php?closeid=' + Id;
    }
  }

  function openWorkOrder(Id){
    window.location = '<?php echo WEB_URL;?>bmms/work_order/work_order_list.php?openid=' + Id;
  }

  $(document).ready(function(){
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    if($.fn.select2) {
      $('.select2').select2({ width: '100%' });
    }

    $('#search_complex_id').change(function() {
      var complexId = $(this).val();
      $('#search_subdivision_id').html('<option value="">All Subdivisions</option>');
      $('#search_unit_id').html('<option value="">All Units</option>');
      if(!complexId) return;
      $.post('<?php echo WEB_URL; ?>bmms/work_order/ajax/get_floors.php', {complex_id: complexId}, function(data) {
        $('#search_subdivision_id').html(data.replace('-- Select Floor --', 'All Subdivisions'));
      });
    });

    $('#search_subdivision_id').change(function() {
      var floorId = $(this).val();
      var complexId = $('#search_complex_id').val();
      $('#search_unit_id').html('<option value="">All Units</option>');
      if(!floorId) return;
      $.post('<?php echo WEB_URL; ?>bmms/work_order/ajax/get_units.php', {floor_id: floorId, complex_id: complexId}, function(data) {
        $('#search_unit_id').html(data.replace('-- Select Unit --', 'All Units'));
      });
    });
  });
</script>

<?php include('../../footer.php'); ?>
