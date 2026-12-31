<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$bldid = $_POST['bldid'];
$bookingType = $_POST['bookingType'];

$subdivisions_query = "SELECT COUNT(*) as subdivisions FROM tbl_building_floor WHERE building_id = '{$bldid}'";
$subdivisions_result = mysql_query($subdivisions_query, $link);
$subdivisions_row = mysql_fetch_assoc($subdivisions_result);

$status_counts = [
    '1' => 0, // Available
    '2' => 0, // Tenanted
    '3' => 0, // Under Maintenance - OOO
    '4' => 0, // Reserved
    '5' => 0  // In House
];

$units_status_query = "
    SELECT u.availability_status, COUNT(*) as count 
    FROM tbl_add_unit u
    JOIN tbl_booking_types bt ON u.uid = bt.unit_id
    WHERE u.building_floor_id IN (SELECT floor_id FROM tbl_building_floor WHERE building_id = '{$bldid}')
    AND bt.booking_type = '{$bookingType}'
    GROUP BY u.availability_status
";
$units_status_result = mysql_query($units_status_query, $link);

while($row = mysql_fetch_assoc($units_status_result)) {
    $status_counts[$row['availability_status']] = $row['count'];
}

echo json_encode([
    'subdivisions' => $subdivisions_row['subdivisions'],
    'units' => gw_array_sum($status_counts), // Total units
    'available' => $status_counts['1'],
    'tenanted' => $status_counts['2'],
    'reserved' => $status_counts['4'],
    'ooo' => $status_counts['3'],
    'inHouse' => $status_counts['5']
]);
?>
