<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
include('access.php');

$complexId = isset($_POST['complexId']) ? mysql_real_escape_string($_POST['complexId']) : '';
$startDate = isset($_POST['startDate']) ? mysql_real_escape_string($_POST['startDate']) : '';
$endDate = isset($_POST['endDate']) ? mysql_real_escape_string($_POST['endDate']) : '';
$bookingType = isset($_POST['bookingType']) ? mysql_real_escape_string($_POST['bookingType']) : '';
$bookingType = $bookingType === 'sale' ? 'sale' : 'rent';
$complexId = stay_view_requested_complex($complexId, $link);

if (!$complexId) {
    exit('<div class="alert alert-info">No authorised complex selected.</div>');
}

if (empty($startDate) || empty($endDate)) {
    die('Invalid date range.');
}

$events = [];

// Reservation Query
$reservation_query = "
    SELECT 
        'reservation' AS event_type,
        r.reserve_id,
        r.lead_id,
        r.reservation_no AS reference_no, 
        r.historydate AS from_date, 
        r.history_to_date AS to_date, 
        b.name AS complex, 
        u.unit_no AS unit_number
    FROM 
        reservation r
    LEFT JOIN 
        tbl_add_unit u ON r.ddlUnitNo = u.uid
    LEFT JOIN 
        tbl_add_building_info b ON r.complex = b.bldid
    WHERE 
        r.historydate <= '$endDate' AND r.history_to_date >= '$startDate'
        AND EXISTS (SELECT 1 FROM tbl_booking_types bt WHERE bt.unit_id = u.uid AND LOWER(bt.booking_type) = '$bookingType')
";

if (!empty($complexId)) {
    $reservation_query .= " AND r.complex = '$complexId'";
}

$reservation_result = mysql_query($reservation_query, $link);

if (!$reservation_result) {
    die('Reservation query failed: ' . mysql_error($link));
}

while ($row = mysql_fetch_assoc($reservation_result)) {
    $events[] = $row;
}

// Contract Query
$contract_query = "
    SELECT 
        'contract' AS event_type,
        c.contreact_ref_no AS reference_no, 
        c.contract_checkin AS from_date, 
        c.contract_check_out AS to_date, 
        b.name AS complex, 
        u.unit_no AS unit_number,
        c.contract_booking_id AS booking_id,
        c.contract_id
    FROM 
        tbl_contract c
    LEFT JOIN 
        tbl_add_unit u ON c.contract_entity_id = u.uid
    LEFT JOIN 
        tbl_add_building_info b ON u.building_id = b.bldid
    WHERE 
        c.contract_checkin <= '$endDate' AND c.contract_check_out >= '$startDate'
        AND EXISTS (SELECT 1 FROM tbl_booking_types bt WHERE bt.unit_id = u.uid AND LOWER(bt.booking_type) = '$bookingType')
";

if (!empty($complexId)) {
    $contract_query .= " AND u.building_id = '$complexId'";
}

$contract_result = mysql_query($contract_query, $link);

if (!$contract_result) {
    die('Contract query failed: ' . mysql_error($link));
}

while ($row = mysql_fetch_assoc($contract_result)) {
    $events[] = $row;
}

// Sorting events by from_date
usort($events, function($a, $b) {
    return gw_strtotime($a['from_date']) - gw_strtotime($b['from_date']);
});

// Rendering the events
foreach ($events as $event) {
    $event_type = $event['event_type'];
    $reference_label = $event_type === 'reservation' ? 'Reservation No' : 'Contract Ref No';
    $reference_class = $event_type === 'reservation' ? 'bgblue' : 'bgorange';

    // URL redirection logic based on event type
    if ($event_type === 'contract') {
        // Redirect to contract page with `check_his_id`
        $url = WEB_URL . 'contract/view_contract.php?eid=' . urlencode($event['contract_id']);
    } elseif ($event_type === 'reservation') {
        // Redirect to reservation page with `ref_no`
        $url = WEB_URL . 'booking/add_reservation.php?reserve_no=' . urlencode($event['reserve_id']) . '&lead_id=' . urlencode($event['lead_id']);
    }

    echo '
    <div class="stayview-left-main-middle-dt-container ' . $reference_class . '">
        <div class="dt-left-1">
            <h6>Unit No : ' . gw_htmlspecialchars($event['unit_number']) . '</h6>
            <p class="fs-sm_1">' . $reference_label . ': ' . gw_htmlspecialchars($event['reference_no']) . '</p>
            <p class="fs-sm_1">Period: ' . gw_htmlspecialchars($event['from_date']) . ' - ' . gw_htmlspecialchars($event['to_date']) . '</p>
        </div>
        <div class="dt-left-2">
            <a href="' . gw_htmlspecialchars($url) . '"><i class="fa-solid fa-up-right-from-square link-cs"></i></a>
        </div>
    </div>';
}

// Close the database connection
mysql_close($link);
?>
