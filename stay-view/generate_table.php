<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
include('access.php');

$complexId = stay_view_requested_complex(isset($_POST['complexId']) ? $_POST['complexId'] : 0, $link);
$startDate = mysql_real_escape_string(isset($_POST['startDate']) ? $_POST['startDate'] : '');
$endDate = mysql_real_escape_string(isset($_POST['endDate']) ? $_POST['endDate'] : '');
$bookingType = isset($_POST['bookingType']) && $_POST['bookingType'] === 'sale' ? 'sale' : 'rent';

if (!$complexId || !$startDate || !$endDate) {
    exit('<div class="alert alert-info">No authorised complex or date range was selected.</div>');
}

$begin = new DateTime($startDate);
$end = new DateTime($endDate);
$end = $end->modify('+1 day');

$interval = new DateInterval('P1D');
$daterange = new DatePeriod($begin, $interval, $end);

$query = "
    SELECT u.unit_no, ut.unit_type2, u.uid, u.availability_status
    FROM tbl_add_unit u
    LEFT JOIN unit_types2 ut ON u.unit_type2_id = ut.unit_type2_id
    INNER JOIN tbl_booking_types bt ON bt.unit_id = u.uid AND LOWER(bt.booking_type) = '{$bookingType}'
    WHERE u.building_id = '{$complexId}'
      " . stay_view_building_condition('u.building_id', $link) . "
";
$result = mysql_query($query, $link);
if (!$result) {
    die('Invalid query: ' . mysql_error());
}

$units = [];
while ($row = mysql_fetch_assoc($result)) {
    $units[$row['unit_type2'] ? $row['unit_type2'] : 'Units'][] = $row;
}

$dateColumns = iterator_count($daterange);

echo '<style>
.hover-effect:hover {
    opacity: 0.9;
    cursor: pointer;
}
.data-cell {
    border: 1px solid #000;
}
</style>';

echo '<table class="table table-bordered calendar-table m-0">';
echo '<thead><tr><th class="w_260" style="color:#de5454;">Unit No</th>';
foreach ($daterange as $date) {
    echo '<th class="bg_gr"><div class="date-th">' . $date->format("jS M") . '</div></th>';
}
echo '</tr></thead><tbody>';

foreach ($units as $unit_type2 => $unit_rows) {
    echo '<tr><td colspan="' . (gw_num($dateColumns) + 1) . '" class="text-start bg-gray text-white ps-4">' . gw_htmlspecialchars($unit_type2) . '</td></tr>';

    foreach ($unit_rows as $unit_row) {
        echo '<tr><th style="padding:4px !important;"><div class="cal-tbody-tr-td-room">' . gw_htmlspecialchars($unit_row['unit_no']) . '</div></th>';

        $timeline = [];
        $current_date = clone $begin;
        while (gw_rel($current_date , '<',  $end)) {
            $date_str = $current_date->format('Y-m-d');
            $timeline[$date_str] = [
                'event' => null,
                'details' => null
            ];
            $current_date->modify('+1 day');
        }

        $contract_query = "
            SELECT c.contract_id, c.contract_checkin, c.contract_check_out, c.contreact_ref_no, c.contract_booking_id, h.checklist_forin_id, chk.added_date, chk.checklist_name
            FROM tbl_contract c
            LEFT JOIN tbl_checklist_history h ON c.contract_booking_id = h.checlist_his_id
            LEFT JOIN tbl_call_checklist chk ON chk.call_checklist_id = h.checklist_forin_id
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

        foreach ($contracts as $contract) {
            $contract_start = new DateTime($contract['contract_checkin']);
            $contract_end = new DateTime($contract['contract_check_out']);

            if (gw_rel($contract_start , '<',  $begin)) {
                $contract_start = clone $begin;
            }
            if (gw_rel($contract_end , '>',  $end)) {
                $contract_end = clone $end;
                $contract_end->modify('-1 day');
            }

            $current = clone $contract_start;
            while (gw_rel($current , '<=',  $contract_end)) {
                $date_str = $current->format('Y-m-d');
                $timeline[$date_str]['event'] = 'contract';
                $timeline[$date_str]['details'] = $contract;
                $current->modify('+1 day');
            }
        }

        $reservation_query = "
            SELECT reserve_id, lead_id, reservation_no, txtchecklistname, historydate, history_to_date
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

        foreach ($reservations as $reservation) {
            $reservation_start = new DateTime($reservation['historydate']);
            $reservation_end = new DateTime($reservation['history_to_date']);

            if (gw_rel($reservation_start , '<',  $begin)) {
                $reservation_start = clone $begin;
            }
            if (gw_rel($reservation_end , '>',  $end)) {
                $reservation_end = clone $end;
                $reservation_end->modify('-1 day');
            }

            $current = clone $reservation_start;
            while (gw_rel($current , '<=',  $reservation_end)) {
                $date_str = $current->format('Y-m-d');
                if ($timeline[$date_str]['event'] === null) {
                    $timeline[$date_str]['event'] = 'reservation';
                    $timeline[$date_str]['details'] = $reservation;
                }
                $current->modify('+1 day');
            }
        }

        $spans = [];
        $current_span = null;
        $dates = gw_array_keys($timeline);
        sort($dates);
        $previous_date_str = null;
        foreach ($dates as $date_str) {
            $entry = $timeline[$date_str];

            if ($current_span === null) {
                if ($entry['event'] === null) {
                    $status = $unit_row['availability_status'];
                    $current_span = [
                        'start_date' => $date_str,
                        'event' => 'status_' . $status,
                        'details' => null
                    ];
                } else {
                    $current_span = [
                        'start_date' => $date_str,
                        'event' => $entry['event'],
                        'details' => $entry['details']
                    ];
                }
            } else {
                if ($entry['event'] === null) {
                    $status = $unit_row['availability_status'];
                    $current_event = 'status_' . $status;
                } else {
                    $current_event = $entry['event'];
                }

                if ($current_event === $current_span['event'] && $entry['details'] === $current_span['details']) {
                    // Continue the span
                } else {
                    $current_span['end_date'] = $previous_date_str;
                    $spans[] = $current_span;
                    if ($entry['event'] === null) {
                        $status = $unit_row['availability_status'];
                        $current_span = [
                            'start_date' => $date_str,
                            'event' => 'status_' . $status,
                            'details' => null
                        ];
                    } else {
                        $current_span = [
                            'start_date' => $date_str,
                            'event' => $entry['event'],
                            'details' => $entry['details']
                        ];
                    }
                }
            }
            $previous_date_str = $date_str;
        }

        if ($current_span !== null) {
            $current_span['end_date'] = $previous_date_str;
            $spans[] = $current_span;
        }


        $unit_has_data = false;
        foreach ($spans as $span) {
            if ($span['event'] === 'contract' || $span['event'] === 'reservation') {
                $unit_has_data = true;
                break;
            }
        }

        if (!$unit_has_data) {

            foreach ($daterange as $date) {
                $class = '';
                $status = $unit_row['availability_status'];
                if ($status == '1') {
                    $class = 'bg-green';
                } elseif ($status == '3') {
                    $class = 'bg-red';
                } elseif ($status == '5') {
                    $class = 'bg-brown';
                }
                echo '<td class="p-0 data-cell">';
                if ($status == '1') {
                    echo '<a href="' . gw_htmlspecialchars(WEB_URL . 'booking/add_deal.php?unit=' . (int)$unit_row['uid']) . '" class="d-flex justify-content-center align-items-center ' . $class . ' td-div hover-effect">';
                    echo '</a>';
                } else {
                    echo '<div class="d-flex justify-content-center align-items-center ' . $class . ' td-div"></div>';
                }
                echo '</td>';
            }
        } else {

            foreach ($spans as $span) {
                $start_date = new DateTime($span['start_date']);
                $end_date = new DateTime($span['end_date']);
                $colspan = gw_num($end_date->diff($start_date)->days) + 1;

                $class = '';
                $content = '';
                $url = '';
                $hover_class = '';
                $cell_class = '';
                $is_available_span = false;

                if ($span['event'] === 'contract') {
                    $cell_class = 'data-cell';
                    $class = 'bg-orange';
                    $details = $span['details'];

                    $url = WEB_URL . 'contract/view_contract.php?eid=' . urlencode($details['contract_id']);

                    $content = '<div class="event-content text-center">Ref : ' . gw_htmlspecialchars($details['contreact_ref_no']) . '<br>Period: ' . (new DateTime($details['contract_checkin']))->format('jS F Y') . ' - ' . (new DateTime($details['contract_check_out']))->format('jS F Y') . '</div>';

                    $hover_class = 'hover-effect';
                } elseif ($span['event'] === 'reservation') {
                    $cell_class = 'data-cell';
                    $class = 'bg-sk-blue';
                    $details = $span['details'];

                    $url = WEB_URL . 'booking/add_reservation.php?reserve_no=' . urlencode($details['reserve_id']) . '&lead_id=' . urlencode($details['lead_id']);

                    $content = '<div class="event-content text-center">Reservation ID : ' . gw_htmlspecialchars($details['reservation_no']) . '<br>Period: ' . (new DateTime($details['historydate']))->format('jS F Y') . ' - ' . (new DateTime($details['history_to_date']))->format('jS F Y') . '</div>';


                    $hover_class = 'hover-effect';
                } elseif (gw_strpos($span['event'], 'status_') === 0) {
                    $status = gw_substr($span['event'], 7);
                    if ($status == '1') {
                        $class = 'bg-green';
                        $is_available_span = true;
                    } elseif ($status == '3') {
                        $class = 'bg-red';
                    } elseif ($status == '5') {
                        $class = 'bg-brown';
                    }
                }

                echo '<td class="p-0 ' . $cell_class . '" colspan="' . $colspan . '">';

                if (!empty($url)) {
                    echo '<a href="' . gw_htmlspecialchars($url) . '" class="d-flex justify-content-center align-items-center ' . $class . ' td-div ' . $hover_class . '">';
                } else {
                    if ($is_available_span) {
                        echo '<a href="' . gw_htmlspecialchars(WEB_URL . 'booking/add_deal.php?unit=' . (int)$unit_row['uid']) . '" class="d-flex justify-content-center align-items-center ' . $class . ' td-div hover-effect">';
                    } else {
                        echo '<div class="d-flex justify-content-center align-items-center ' . $class . ' td-div">';
                    }
                }

                echo '<div class="table-center-bx">';
                echo $content;
                echo '</div>';

                if (!empty($url)) {
                    echo '</a>';
                } else {
                    echo $is_available_span ? '</a>' : '</div>';
                }

                echo '</td>';
            }
        }

        echo '</tr>';
    }
}

echo '</tbody></table>';
mysql_close($link);
?>
