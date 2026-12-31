<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include('../utility/common.php');

if(!isset($_SESSION['objLogin'])) {
    header('Location: ' . WEB_URL . 'logout.php');
    die();
}

/* Match the Contract edit permission used by edit_contract.php. */
if(gw_num($_SESSION['login_type']) != 5) {
    $access_result = mysql_query("SELECT p.edit FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type='" . (int)$_SESSION['login_type'] . "' AND m.module_name='Contract'", $link);
    $access = $access_result ? mysql_fetch_array($access_result) : false;
    if(!$access || (int)$access['edit'] !== 1) {
        header('Location: ' . WEB_URL . 'dashboard.php?ad=acd');
        die();
    }
}

$contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
if(gw_num($contract_id) <= 0) {
    header('Location: ' . WEB_URL . 'booking/booking_list_final.php?master_error=invalid');
    die();
}

$contract_result = mysql_query("SELECT contract_id, master_contract_id FROM tbl_contract WHERE contract_id='" . $contract_id . "' LIMIT 1", $link);
$contract_row = $contract_result ? mysql_fetch_array($contract_result) : false;
if(!$contract_row) {
    header('Location: ' . WEB_URL . 'booking/booking_list_final.php?master_error=missing');
    die();
}
// A sub contract can never become a master contract (contract_relationship_rules.php, rule 2).
if((int)$contract_row['master_contract_id'] > 0) {
    header('Location: ' . WEB_URL . 'booking/booking_list_final.php?master_error=sub');
    die();
}

if(!mysql_query("UPDATE tbl_contract SET is_master_contract=1 WHERE contract_id='" . $contract_id . "'", $link)) {
    header('Location: ' . WEB_URL . 'booking/booking_list_final.php?master_error=save');
    die();
}

header('Location: ' . WEB_URL . 'booking/booking_list_final.php?master_contract=' . $contract_id);
die();
