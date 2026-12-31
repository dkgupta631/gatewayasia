<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$current_date = gw_date('Y-m-d');

$query = "SELECT contract_id, contreact_ref_no FROM tbl_contract WHERE contract_check_out >= '$current_date' AND contreact_ref_no IS NOT NULL";
$result = mysql_query($query, $link);

$contracts = "<option value=''>Select Contract</option>";
while ($row = mysql_fetch_assoc($result)) {
    $contracts .= "<option value='" . $row['contract_id'] . "'>" . $row['contreact_ref_no'] . "</option>";
}

echo $contracts;
?>
