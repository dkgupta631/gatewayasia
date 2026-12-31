<?php require_once __DIR__ . '/../../../php_compat.php';
include('../../../config.php');

if(isset($_POST['unit_id'])) {
  $unit_id = intval($_POST['unit_id']);

  echo '<option value="">-- Select Contract --</option>';

  $query = "SELECT DISTINCT c.contract_id, c.contreact_ref_no, c.contract_type
            FROM tbl_contract c
            LEFT JOIN contract_unit_history cuh ON cuh.contract_id = c.contract_id
            WHERE c.contract_entity_id = '" . $unit_id . "'
               OR cuh.unit = '" . $unit_id . "'";

  $result = mysql_query($query, $link);

  if($result && mysql_num_rows($result) > 0) {
    while($row = mysql_fetch_array($result)) {
      $contract_ref = gw_trim((string)$row['contreact_ref_no']);
      $label = $contract_ref !== '' ? $contract_ref : ('CON/' . str_pad((int)$row['contract_id'], 4, '0', STR_PAD_LEFT));

      if(gw_trim((string)$row['contract_type']) !== '') {
        $label .= ' (' . $row['contract_type'] . ')';
      }

      echo '<option value="' . (int)$row['contract_id'] . '">' . gw_htmlspecialchars($label) . '</option>';
    }
  }
}
?>
