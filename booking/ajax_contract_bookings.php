<?php require_once __DIR__ . '/../php_compat.php';
// Booking search for the "Create Contract" picker (Biller Profiles page).
// Returns the user's booked deals (rentals first) with customer and unit details.
session_start();
include('../config.php');
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['objLogin'])) {
    http_response_code(403);
    echo json_encode(array('items' => array(), 'message' => 'Please log in again.'));
    exit;
}

$user_id = (int)$_SESSION['objLogin']['user_id'];
$scope = (isset($_SESSION['login_type']) && (int)$_SESSION['login_type'] === 5) ? '' : ' AND a.user_id=' . $user_id;
$q = isset($_GET['q']) && is_string($_GET['q']) ? gw_trim($_GET['q']) : '';
$search = '';
if ($q !== '') {
    $like = mysql_real_escape_string(gw_substr($q, 0, 60), $link);
    $like = str_replace(array('%', '_'), array('\\%', '\\_'), $like);
    $search = " AND (a.checklist_name LIKE '%$like%' OR a.checklist_contact_no LIKE '%$like%' OR a.checklist__email LIKE '%$like%'
        OR u.unit_no LIKE '%$like%' OR b.name LIKE '%$like%' OR a.call_checklist_id = '" . (int)$q . "')";
}

$sql = "SELECT a.call_checklist_id, a.checklist_name, a.checklist_contact_no, a.deal_type,
               u.unit_no, b.name AS complex_name
        FROM tbl_call_checklist a
        LEFT JOIN tbl_checklist_history h ON h.checlist_his_id = (
            SELECT MAX(h2.checlist_his_id) FROM tbl_checklist_history h2 WHERE h2.checklist_forin_id = a.call_checklist_id)
        LEFT JOIN tbl_add_unit u ON u.uid = h.history_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid = h.histor_building
        WHERE a.direct_lead = 1 AND COALESCE(a.is_delete, 0) <> 1 $scope $search
        ORDER BY (LOWER(a.deal_type) = 'rental') DESC, a.call_checklist_id DESC
        LIMIT 30";
$result = mysql_query($sql, $link);
if (!$result) {
    error_log('Contract booking search failed: ' . mysql_error($link));
    http_response_code(500);
    echo json_encode(array('items' => array(), 'message' => 'Could not load bookings.'));
    exit;
}
$items = array();
while ($row = mysql_fetch_assoc($result)) {
    $items[] = array(
        'id' => (int)$row['call_checklist_id'],
        'name' => (string)$row['checklist_name'],
        'contact' => (string)$row['checklist_contact_no'],
        'type' => strtolower($row['deal_type']) === 'rental' ? 'Rental' : 'Sale',
        'unit' => (string)$row['unit_no'],
        'complex' => (string)$row['complex_name'],
    );
}
echo json_encode(array('items' => $items));
