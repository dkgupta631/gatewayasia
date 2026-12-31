<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');

if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$asset_id = isset($_GET['asset_id']) ? (int)$_GET['asset_id'] : 0;
$asset_info = null;
$current_assignment = null;
$transfer_history = array();
$assignment_history_result = null;

// Get asset information only if asset_id is provided
if(gw_num($asset_id) > 0) {
  $asset_info_sql = "SELECT at.*, bat.type_name as asset_type_name
                     FROM bmms_asset_type at
                     LEFT JOIN bmms_asset_types bat ON at.asset_type_code = bat.asset_id
                     WHERE at.asset_type_id = '$asset_id'";
  $asset_info_result = mysql_query($asset_info_sql, $link);

  if($asset_info_result && mysql_num_rows($asset_info_result) > 0) {
    $asset_info = mysql_fetch_array($asset_info_result);

    // Get current assignment
    $current_assignment_sql = "SELECT uaa.*, u.unit_no, bf.building_floor_id, b.name as building_name, f.floor_no
                              FROM bmms_unit_asset_assignment uaa
                              LEFT JOIN tbl_add_unit u ON uaa.unit_id = u.uid
                              LEFT JOIN tbl_building_floor bf ON u.building_floor_id = bf.building_floor_id
                              LEFT JOIN tbl_add_building_info b ON bf.building_id = b.bldid
                              LEFT JOIN tbl_add_floor f ON bf.floor_id = f.fid
                              WHERE uaa.asset_name_id = '$asset_id'
                              AND uaa.status = 'Assigned'
                              AND (uaa.to_date IS NULL OR uaa.to_date = '0000-00-00')
                              ORDER BY uaa.from_date DESC
                              LIMIT 1";
    $current_assignment_result = mysql_query($current_assignment_sql, $link);
    if($current_assignment_result && mysql_num_rows($current_assignment_result) > 0) {
        $current_assignment = mysql_fetch_array($current_assignment_result);
    }

    // Get transfer history
    $transfer_history_sql = "SELECT at.*,
                            fb.name as from_building, tb.name as to_building,
                            ff.floor_no as from_floor, tf.floor_no as to_floor,
                            fu.unit_no as from_unit, tu.unit_no as to_unit,
                            s.name as created_by_name
                            FROM bmms_asset_transfer at
                            LEFT JOIN tbl_add_building_info fb ON at.from_complex_id = fb.bldid
                            LEFT JOIN tbl_add_building_info tb ON at.to_complex_id = tb.bldid
                            LEFT JOIN tbl_building_floor fbf ON at.from_subdivision_id = fbf.building_floor_id
                            LEFT JOIN tbl_add_floor ff ON fbf.floor_id = ff.fid
                            LEFT JOIN tbl_building_floor tbf ON at.to_subdivision_id = tbf.building_floor_id
                            LEFT JOIN tbl_add_floor tf ON tbf.floor_id = tf.fid
                            LEFT JOIN tbl_add_unit fu ON at.from_unit_id = fu.uid
                            LEFT JOIN tbl_add_unit tu ON at.to_unit_id = tu.uid
                            LEFT JOIN staff s ON at.created_by = s.staff_id
                            WHERE at.asset_id = '$asset_id'
                            ORDER BY at.transfer_date DESC, at.created_at DESC";
    $transfer_history_result = mysql_query($transfer_history_sql, $link);
    $transfer_history = array();
    if($transfer_history_result) {
        while($row = mysql_fetch_array($transfer_history_result)) {
            $transfer_history[] = $row;
        }
    }

    // Get assignment history
    $assignment_history_sql = "SELECT uaa.*, u.unit_no, bf.building_floor_id, b.name as building_name, f.floor_no, s.s_name as created_by_name
                              FROM bmms_unit_asset_assignment uaa
                              LEFT JOIN tbl_add_unit u ON uaa.unit_id = u.uid
                              LEFT JOIN tbl_building_floor bf ON u.building_floor_id = bf.building_floor_id
                              LEFT JOIN tbl_add_building_info b ON bf.building_id = b.bldid
                              LEFT JOIN tbl_add_floor f ON bf.floor_id = f.fid
                              LEFT JOIN staff s ON uaa.created_by = s.staff_id
                              WHERE uaa.asset_name_id = '$asset_id'
                              ORDER BY uaa.from_date DESC, uaa.created_at DESC";
    $assignment_history_result = mysql_query($assignment_history_sql, $link);
  }
}
?>

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>Asset History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="<?php echo WEB_URL?>bmms/master/asset_setting.php">Asset Management</a></li>
    <li class="active">Asset History</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-xs-12">

      <?php if(gw_num($asset_id) == 0): ?>
        <div class="alert alert-warning">
          <h4><i class="icon fa fa-warning"></i> Alert!</h4>
          No asset ID provided. Please select an asset from the <a href="<?php echo WEB_URL; ?>bmms/master/asset_setting.php">Asset Management</a> page.
        </div>
      <?php elseif(!$asset_info): ?>
        <div class="alert alert-danger">
          <h4><i class="icon fa fa-ban"></i> Error!</h4>
          Asset not found with ID: <?php echo $asset_id; ?>. Please check the asset ID and try again.
        </div>
      <?php else: ?>

      <!-- Asset Information -->
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Asset Information</h3>
          <div class="box-tools pull-right">
            <a href="<?php echo WEB_URL; ?>bmms/master/asset_setting.php" class="btn btn-default btn-sm">
              <i class="fa fa-arrow-left"></i> Back to Assets
            </a>
          </div>
        </div>

      </div>

      <!-- History Timeline -->
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Asset History Timeline</h3>
        </div>

        <div class="box-body">
          <style>
    .assigned-row {
        background-color: #d4edda !important;
    }
    .assigned-row:hover {
        background-color: #c3e6cb !important;
    }
    .timeline {
      position: relative;
      padding: 20px 0;
    }
    .timeline:before {
      content: '';
      position: absolute;
      top: 0;
      left: 50%;
      height: 100%;
      width: 2px;
      background: #ddd;
      margin-left: -1px;
      display:none;
    }
    .timeline-item {
      position: relative;
      margin-bottom: 30px;
    }
    .timeline-item:nth-child(odd) .timeline-content {
      margin-left: 55%;
    }
    .timeline-item:nth-child(even) .timeline-content {
      margin-right: 55%;
    }
    .timeline-marker {
      position: absolute;
      top: 0;
      left: 50%;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #fff;
      border: 3px solid #ddd;
      margin-left: -10px;
      z-index: 1;
    }
    .timeline-marker.active {
      border-color: #28a745;
      background: #28a745;
    }
    .timeline-marker.transfer {
      border-color: #007bff;
      background: #007bff;
    }
    .timeline-marker.complete {
      border-color: #6c757d;
      background: #6c757d;
    }
    .timeline-content {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 5px;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .status-badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 3px;
      font-size: 11px;
      font-weight: bold;
      text-transform: uppercase;
    }
    .status-assigned {
      background: #d4edda;
      color: #155724;
    }
    .status-complete {
      background: #d1ecf1;
      color: #0c5460;
    }
    .status-transfer {
      background: #fff3cd;
      color: #856404;
    }
     .box-body section.content{
        padding:0;
    }
    /*.content-header {*/
    /*    padding:0;*/
    /*    padding-bottom:15px;*/
    /*}*/
    /*.content-header > h1{*/
    /*    margin-left:0 !important;*/
    /*}*/
    .box-header > .box-tools{
        position:static;
        padding-top:5px;
        padding-bottom:5px;
    }
    .content-header > .breadcrumb{
        right:15px;
    }
  </style>

<div class="wrapper" style="border:0;">

  
  <!--<section class="content-header">-->
  <!--    <h1>Asset History</h1>-->
  <!--    <ol class="breadcrumb">-->
  <!--      <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>-->
  <!--      <li><a href="<?php echo WEB_URL?>bmms/master/asset_setting.php">Asset Management</a></li>-->
  <!--      <li class="active">Asset History</li>-->
  <!--    </ol>-->
  <!--  </section>-->
   

    <section class="content">
      <!-- Asset Information -->
      
      
      <!-- History Timeline -->
      <div class="row">
        <div class="col-xs-12">
          <div class="box" style="border-top:0;">
            <div class="box-header">
              <h3 class="box-title">Asset History Timeline</h3>
            </div>
            
            <div class="box-body" style="padding:0">
              <div class="timeline">
                <?php 
                // Combine transfer and assignment history
                $all_history = array();
                
                // Add transfers
                foreach($transfer_history as $transfer) {
                  $all_history[] = array(
                    'type' => 'transfer',
                    'date' => $transfer['transfer_date'],
                    'data' => $transfer
                  );
                }
                
                // Add assignments
                if($assignment_history_result) {
                  while($assignment = mysql_fetch_array($assignment_history_result)) {
                    $all_history[] = array(
                      'type' => 'assignment',
                      'date' => $assignment['from_date'],
                      'data' => $assignment
                    );
                  }
                }
                
                // Sort by date (newest first)
                usort($all_history, function($a, $b) {
                  return gw_strtotime($b['date']) - gw_strtotime($a['date']);
                });
                
                if(empty($all_history)): ?>
                  <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No history records found for this asset.
                  </div>
                <?php else: ?>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                      <thead>
                        <tr>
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
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        // Get transfer history for this specific asset
                        $transfer_history_sql = "SELECT at.*, bat.type_name as asset_type_name, tat.asset_type as asset_name, tat.asset_code,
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
                                                WHERE at.asset_id = '$asset_id'
                                                ORDER BY at.transfer_date DESC, at.created_at DESC";
                        $transfer_result = mysql_query($transfer_history_sql, $link);

                        if($transfer_result && mysql_num_rows($transfer_result) > 0):
                          while($row = mysql_fetch_array($transfer_result)):
                            // Check if this asset is currently assigned to the "To" unit (active row)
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
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                          <td colspan="17" class="text-center">No transfer history found for this asset.</td>
                        </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                <?php endif; ?>
        </div>
      </div>

      <?php endif; ?>

    </div>
  </div>
  </div>
  </div>

</section>


<?php include('../../footer.php'); ?>
