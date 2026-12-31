<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$complexId = $_POST['complexId'];
$startDate = $_POST['startDate'];
$endDate = $_POST['endDate'];
$bookingType = $_POST['bookingType'];

$begin = new DateTime($startDate);
$end = new DateTime($endDate);
$end = $end->modify('+1 day');

$interval = new DateInterval('P1D');
$daterange = new DatePeriod($begin, $interval, $end);

$query = "
    SELECT u.unit_no, ut.unit_type2, u.uid, u.availability_status
    FROM tbl_add_unit u
    JOIN unit_types2 ut ON u.unit_type2_id = ut.unit_type2_id
    JOIN tbl_booking_types bt ON u.uid = bt.unit_id
    WHERE u.building_id = '{$complexId}' AND bt.booking_type = '{$bookingType}'
";
$result = mysql_query($query, $link);
if (!$result) {
    die('Invalid query: ' . mysql_error());
}

$units = [];
while ($row = mysql_fetch_assoc($result)) {
    $units[$row['unit_type2']][] = $row;
}

$dateColumns = iterator_count($daterange);

echo '<table class="table">';
echo '<thead><tr><th scope="col">Unit No</th>';
foreach ($daterange as $date) {
    echo '<th scope="col">' . $date->format("jS M") . '</th>';
}
echo '</tr></thead><tbody>';

foreach ($units as $unit_type2 => $unit_rows) {
    echo '<tr>';
    echo '<td colspan="' . (gw_num($dateColumns) + 1) . '" class="text-start bg-gray text-white ps-4">' . gw_htmlspecialchars($unit_type2) . '</td>';
    echo '</tr>';

    foreach ($unit_rows as $unit_row) {
        echo '<tr><td>' . gw_htmlspecialchars($unit_row['unit_no']) . ' (' . gw_htmlspecialchars($unit_row['uid']) . ')</td>';

        $current_date = clone $begin;

        $contract_query = "
            SELECT c.contract_id, c.contract_checkin, c.contract_check_out, c.contreact_ref_no, c.contract_booking_id, h.checklist_forin_id, chk.added_date, chk.direct_lead
            FROM tbl_contract c
            LEFT JOIN tbl_checklist_history h ON c.contract_entity_id = h.history_unit
            LEFT JOIN tbl_call_checklist chk ON chk.call_checklist_id = h.checklist_forin_id AND chk.added_date = h.history_date
            WHERE c.contract_entity_id = '{$unit_row['uid']}'
            AND (
                (c.contract_checkin <= '{$end->format('Y-m-d')}' AND c.contract_check_out >= '{$begin->format('Y-m-d')}')
            )
            ORDER BY c.contract_checkin ASC
        ";
        $contract_result = mysql_query($contract_query, $link);

        $contracts = [];
        while ($contract = mysql_fetch_assoc($contract_result)) {
            $contracts[] = $contract;
        }

        $reservation_query = "
            SELECT reservation_no, historydate, history_to_date
            FROM reservation
            WHERE complex = '{$complexId}' AND ddlUnitNo = '{$unit_row['uid']}'
            AND (
                (historydate <= '{$end->format('Y-m-d')}' AND history_to_date >= '{$begin->format('Y-m-d')}')
            )
        ";
        $reservation_result = mysql_query($reservation_query, $link);

        $reservations = [];
        while ($reservation = mysql_fetch_assoc($reservation_result)) {
            $reservations[] = $reservation;
        }

        $last_date = clone $begin;
        $contract_index = 0;
        $reservation_index = 0;

        while (gw_rel($current_date , '<',  $end)) {
            $contract_found = false;
            $reservation_found = false;

            if (isset($contracts[$contract_index])) {
                $contract = $contracts[$contract_index];
                $checkin_date = new DateTime($contract['contract_checkin']);
                $checkout_date = new DateTime($contract['contract_check_out']);

                if (gw_rel($checkin_date , '<',  $begin)) {
                    $checkin_date = clone $begin;
                }
                if (gw_rel($checkout_date , '>',  $end)) {
                    $checkout_date = clone $end;
                    $checkout_date->modify('-1 day');
                }

                if (gw_rel($current_date , '>=',  $checkin_date) && gw_rel($current_date , '<=',  $checkout_date)) {
                    $colspan = (gw_num($checkout_date->diff($current_date)->days) + 1);
                    $year = gw_date('Y', gw_strtotime($contract['added_date']));
                    $prefix = (gw_num($contract['direct_lead']) == 1) ? 'DL' : 'LD';
                    $modified_leadID = $prefix . $year . '/' . $contract['checklist_forin_id'];

                    echo '<td class="p-0" colspan="' . $colspan . '">';
                    echo '<div class="d-flex justify-content-center align-items-center bg-orange td-div">';
                    echo '<div class="table-center-bx">';
                    echo '<h3>Deal ID : <span><a href="' . WEB_URL . 'booking/add_deal.php?edit=1&cc_id=' . gw_htmlspecialchars($contract['checklist_forin_id']) . '">' . gw_htmlspecialchars($modified_leadID) . '</a></span></h3>';
                    echo '<h3>Contract ID : <span><a href="' . WEB_URL . 'contract/edit_contract.php?id=' . gw_htmlspecialchars($contract['contract_booking_id']) . '&contractid=' . gw_htmlspecialchars($contract['contract_id']) . '">' . gw_htmlspecialchars($contract['contreact_ref_no']) . '</a></span></h3>';
                    echo '<h3>Expires on : <span class="text-danger">' . (new DateTime($contract['contract_check_out']))->format('jS F Y') . '</span></h3>';
                    echo '</div></div></td>';

                    $current_date = clone $checkout_date;
                    $current_date->modify('+1 day');
                    $contract_index++;
                    $contract_found = true;
                }
            }

            if (isset($reservations[$reservation_index]) && !$contract_found) {
                $reservation = $reservations[$reservation_index];
                $reservation_start = new DateTime($reservation['historydate']);
                $reservation_end = new DateTime($reservation['history_to_date']);

                if (gw_rel($reservation_start , '<',  $begin)) {
                    $reservation_start = clone $begin;
                }
                if (gw_rel($reservation_end , '>',  $end)) {
                    $reservation_end = clone $end;
                    $reservation_end->modify('-1 day');
                }

                if (gw_rel($current_date , '>=',  $reservation_start) && gw_rel($current_date , '<=',  $reservation_end)) {
                    $colspan = (gw_num($reservation_end->diff($current_date)->days) + 1);
                    echo '<td class="p-0" colspan="' . $colspan . '">';
                    echo '<div class="d-flex justify-content-center align-items-center bg-sk-blue td-div">';
                    echo '<div class="table-center-bx">';
                    echo '<h3>Reservation No : <span>' . gw_htmlspecialchars($reservation['reservation_no']) . '</span></h3>';
                    echo '</div></div></td>';

                    $current_date = clone $reservation_end;
                    $current_date->modify('+1 day');
                    $reservation_index++;
                    $reservation_found = true;
                }
            }

            if (!$contract_found && !$reservation_found) {
                echo getAvailabilityTd($unit_row['availability_status']);
                $current_date->modify('+1 day');
            }
        }

        echo '</tr>';
    }
}

echo '</tbody></table>';
mysql_close($link);

function getAvailabilityTd($availability_status) {
    $status_classes = [
        1 => 'bg-green',
        2 => 'bg-green',
        3 => 'bg-red',
        4 => 'bg-sk-blue',
        5 => 'bg-brown'
    ];
    $class = isset($status_classes[$availability_status]) ? $status_classes[$availability_status] : 'bg-green';
    return '<td class="p-0"><div class="' . $class . ' td-div"></div></td>';
}

function getAvailabilityClass($availability_status) {
    $status_classes = [
        1 => 'bg-green',
        2 => 'bg-green',
        3 => 'bg-red',
        4 => 'bg-sk-blue',
        5 => 'bg-brown'
    ];
    return isset($status_classes[$availability_status]) ? $status_classes[$availability_status] : 'bg-green';
}
?>
