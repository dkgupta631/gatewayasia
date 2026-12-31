<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');

if (!isset($_SESSION['objLogin'])) {
    redirectTo(WEB_URL . 'logout.php');
    die();
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo(WEB_URL . 'booking/reservation_list.php');
    die();
}

$reserve_id = isset($_POST['reserve_id']) ? (int)$_POST['reserve_id'] : 0;
$reason = gw_trim(isset($_POST['reason']) ? $_POST['reason'] : '');
require_once dirname(__DIR__) . '/gw_staff_access.php'; 
$user_id = (int)gw_crm_user_id($link);
$cancelled = false;
$cancel_transaction = false;

function gateway_cancel_query($sql, $link) {
    $result = mysql_query($sql, $link);
    if ($result === false) {
        throw new Exception('Database error ' . mysql_errno($link) . ': ' . mysql_error($link));
    }
    return $result;
}

try {
    if (gw_num($reserve_id) <= 0 || $reason === '') {
        throw new Exception('A reservation and cancellation reason are required.');
    }
    foreach (array('reservation', 'tbl_call_checklist') as $table) {
        $definition = mysql_fetch_row(gateway_cancel_query('SHOW CREATE TABLE ' . $table, $link));
        if (!preg_match('/ENGINE=InnoDB\b/i', $definition[1])) {
            throw new Exception('Reservation database migration is required.');
        }
    }
    gateway_cancel_query('START TRANSACTION', $link);
    $cancel_transaction = true;
    // Conversion and cancellation lock the same reservation before checking its deal.
    $reservation = mysql_fetch_assoc(gateway_cancel_query(
        'SELECT reserve_id, status, remarkhistory FROM reservation WHERE reserve_id = ' . $reserve_id . ' AND user_id = ' . $user_id . ' LIMIT 1 FOR UPDATE',
        $link
    ));
    if (!$reservation || strtolower((string)$reservation['status']) !== 'active') {
        throw new Exception('This reservation cannot be cancelled.');
    }
    $deal = mysql_fetch_assoc(gateway_cancel_query(
        'SELECT call_checklist_id FROM tbl_call_checklist WHERE reservation_id = ' . $reserve_id . ' LIMIT 1 FOR UPDATE',
        $link
    ));
    if ($deal) {
        throw new Exception('This reservation has already been converted to a deal.');
    }
    $existing_remark = gw_trim((string)$reservation['remarkhistory']);
    $cancellation_remark = 'Cancelled (' . gw_date('Y-m-d H:i:s') . '): ' . $reason;
    $new_remark = $existing_remark === '' ? $cancellation_remark : $existing_remark . "\n" . $cancellation_remark;
    gateway_cancel_query("UPDATE reservation SET status = 'cancelled', remarkhistory = '" . mysql_real_escape_string($new_remark, $link) . "' WHERE reserve_id = " . $reserve_id . " AND user_id = " . $user_id . " AND status = 'active'", $link);
    if (mysql_affected_rows($link) !== 1) {
        throw new Exception('The reservation could not be cancelled.');
    }
    gateway_cancel_query('COMMIT', $link);
    $cancel_transaction = false;
    $cancelled = true;
} catch (Exception $e) {
    if ($cancel_transaction) {
        mysql_query('ROLLBACK', $link);
    }
    error_log('[gateway_reservation_cancel] user=' . $user_id . ' reservation=' . $reserve_id . ' error=' . $e->getMessage());
}
redirectTo(WEB_URL . 'booking/reservation_list.php?m=' . ($cancelled ? 'cancel' : 'cancel_error'));
die();
