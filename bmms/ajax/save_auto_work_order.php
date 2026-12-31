<?php require_once __DIR__ . '/../../php_compat.php';
include('../../config.php');
session_start();
header('Content-Type: application/json');
// Check if user is logged in
if(!isset($_SESSION['objLogin'])){
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

/**
 * Get current asset assignment details
 */
function getCurrentAssetAssignment($asset_id, $link) {
    $sql = "SELECT uaa.*, u.unit_no, u.uid as unit_id, bf.building_floor_id, bf.building_id, b.name as building_name, f.floor_no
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

    $result = mysql_query($sql, $link);
    if($result && mysql_num_rows($result) > 0) {
        return mysql_fetch_array($result);
    }
    return false;
}

// Check if this is a POST request
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Validate required fields
$required_fields = ['asset_type_id', 'schedule_date', 'priority', 'status', 'maintenance_type', 'duration_intervals'];
foreach($required_fields as $field) {
    if(!isset($_POST[$field]) || empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => 'Missing required field: ' . $field]);
        exit;
    }
}

// Sanitize input data
$asset_type_id = intval($_POST['asset_type_id']);
$schedule_date = mysql_real_escape_string($_POST['schedule_date']);
$priority = mysql_real_escape_string($_POST['priority']);
$status = mysql_real_escape_string($_POST['status']);
$maintenance_type = mysql_real_escape_string($_POST['maintenance_type']);
$duration_intervals = intval($_POST['duration_intervals']);

// Validate asset type exists
$asset_check = mysql_query("SELECT asset_type_id FROM bmms_asset_type WHERE asset_type_id = '$asset_type_id'", $link);
if(!$asset_check || mysql_num_rows($asset_check) == 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid asset type']);
    exit;
}

// Check if asset is currently assigned to get location data
$current_assignment = getCurrentAssetAssignment($asset_type_id, $link);
if(!$current_assignment) {
    echo json_encode(['success' => false, 'message' => 'Asset is not currently assigned to any unit. Please assign the asset first before creating auto work orders.']);
    exit;
}

// Validate schedule date is in the future
$schedule_timestamp = gw_strtotime($schedule_date);
$today_timestamp = gw_strtotime(gw_date('Y-m-d'));
if(gw_rel($schedule_timestamp , '<=',  $today_timestamp)) {
    echo json_encode(['success' => false, 'message' => 'Schedule date must be a future date']);
    exit;
}

// Validate priority values
$valid_priorities = ['High', 'Medium', 'Low'];
if(!gw_in_array($priority, $valid_priorities)) {
    echo json_encode(['success' => false, 'message' => 'Invalid priority value']);
    exit;
}

// Validate status values
$valid_statuses = ['Open', 'In Progress', 'Completed', 'On Hold'];
if(!gw_in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status value']);
    exit;
}

// Validate maintenance type values
$valid_maintenance_types = ['Preventive', 'Routine', 'Scheduled', 'Emergency', 'Corrective'];
if(!gw_in_array($maintenance_type, $valid_maintenance_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid maintenance type value']);
    exit;
}

// Validate duration intervals
if(gw_num($duration_intervals) < 1) {
    echo json_encode(['success' => false, 'message' => 'Duration intervals must be at least 1 day']);
    exit;
}

// Check if there's already an active schedule for this asset type
$existing_check = mysql_query("SELECT schedule_id FROM bmms_auto_work_order_schedules 
                               WHERE asset_type_id = '$asset_type_id' AND is_active = 1", $link);
if($existing_check && mysql_num_rows($existing_check) > 0) {
    echo json_encode(['success' => false, 'message' => 'An active auto work order schedule already exists for this asset type']);
    exit;
}

// Insert the auto work order schedule
$sql = "INSERT INTO bmms_auto_work_order_schedules (
    asset_type_id, schedule_date, priority, status, maintenance_type, 
    duration_intervals, is_active, created_by, created_at
) VALUES (
    '$asset_type_id',
    '$schedule_date',
    '$priority',
    '$status',
    '$maintenance_type',
    '$duration_intervals',
    1,
    '$user_id',
    NOW()
)";

if(mysql_query($sql, $link)) {
    echo json_encode(['success' => true, 'message' => 'Auto work order schedule saved successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysql_error($link)]);
}

mysql_close($link);
?>
