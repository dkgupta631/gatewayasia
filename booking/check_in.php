<?php require_once __DIR__ . '/../php_compat.php';
ob_start();
include('../header.php');
while (ob_get_level()) { ob_end_clean(); }
header('Content-Type: application/json');
function check_in_fail($message, $status) {
    http_response_code($status);
    echo json_encode(array('success' => false, 'message' => $message));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { check_in_fail('Use the check-in button.', 405); }
if (empty($_SESSION['objLogin']['user_id'])) { check_in_fail('Please sign in.', 401); }
if (empty($_SESSION['gateway_check_in_token']) || empty($_POST['token']) || !hash_equals($_SESSION['gateway_check_in_token'], (string)$_POST['token'])) {
    check_in_fail('Please reload the page and try again.', 403);
}
if ((int)$_SESSION['login_type'] !== 5) {
    $permission = mysql_query("SELECT p.`edit` FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Contract'", $link);
    $permission = $permission ? mysql_fetch_assoc($permission) : false;
    if (!$permission || (int)$permission['edit'] !== 1) { check_in_fail('You do not have permission to check in a contract.', 403); }
}
$contractId = isset($_POST['contract_id']) ? (int)$_POST['contract_id'] : 0;
try {
    foreach (array('tbl_contract', 'tbl_checklist_history', 'tbl_add_unit') as $table) {
        $definition = mysql_query('SHOW CREATE TABLE ' . $table, $link);
        $definition = $definition ? mysql_fetch_row($definition) : false;
        if (!$definition || !preg_match('/ENGINE=InnoDB\b/i', $definition[1])) { throw new RuntimeException('The reservation database upgrade is required before check-in.'); }
    }
    if (!mysql_query('START TRANSACTION', $link)) { throw new RuntimeException('Unable to start check-in.'); }
    $query = "SELECT t.contract_id,t.inhouse_status,t.c_status,h.contract_generated_status,u.uid FROM tbl_contract t JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(c.cuh_id) FROM contract_unit_history c WHERE c.contract_id=t.contract_id) JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(t.contract_entity_id,0),NULLIF(h.history_unit,0)) JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE t.contract_id=".$contractId.' AND '.get_complex_query('b').' FOR UPDATE';
    $result = mysql_query($query, $link);
    if (!$result) { throw new RuntimeException('Unable to read the contract.'); }
    $contract = mysql_fetch_assoc($result);
    if (!$contract || (int)$contract['contract_generated_status'] !== 1) { throw new RuntimeException('Generate the contract before check-in.'); }
    if ((int)$contract['c_status'] !== 1) { throw new RuntimeException('Only an open contract can be checked in.'); }
    $unitId = (int)$contract['uid'];
    // Lock the unit before checking occupancy to serialize concurrent handovers.
    if (!mysql_query('SELECT uid FROM tbl_add_unit WHERE uid='.$unitId.' FOR UPDATE', $link)) { throw new RuntimeException('Unable to read unit availability.'); }
    $occupied = mysql_query('SELECT t.contract_id FROM tbl_contract t JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(c.cuh_id) FROM contract_unit_history c WHERE c.contract_id=t.contract_id) WHERE COALESCE(NULLIF(cuh.unit,0),NULLIF(t.contract_entity_id,0),NULLIF(h.history_unit,0))='.$unitId.' AND t.inhouse_status=1 AND t.c_status=1 AND t.contract_id<>'.$contractId.' LIMIT 1', $link);
    if (!$occupied || mysql_num_rows($occupied)) { throw new RuntimeException('This unit has already been handed over under another contract.'); }
    if (!mysql_query('UPDATE tbl_add_unit SET availability_status=2 WHERE uid='.$unitId, $link) || !mysql_query('UPDATE tbl_contract SET inhouse_status=1 WHERE contract_id='.$contractId, $link)) { throw new RuntimeException('Unable to complete check-in.'); }
    if (!mysql_query('COMMIT', $link)) { throw new RuntimeException('Unable to save check-in.'); }
    echo json_encode(array('success' => true, 'message' => 'Hand Over Complete'));
} catch (Exception $e) {
    mysql_query('ROLLBACK', $link);
    check_in_fail($e->getMessage(), 422);
}
