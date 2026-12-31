<?php require_once __DIR__ . '/../php_compat.php';
/* Master / sub contract rules, kept in one place:
 * 1. (2026-12-15) A contract can become a sub of any open master contract - any customer, any contract type.
 * 2. A sub contract can never become a master contract.
 * 3. A master contract that has sub contracts can never become a sub contract.
 * 4. A master contract can be closed or terminated only when all its sub contracts are closed or terminated.
 * Used by contract_list.php, generate_sub_contract.php, mark_master_contract.php and edit_contract.php. */

if (!function_exists('gateway_contract_customer_type')) {
function gateway_contract_customer_type($type) {
    $type = strtolower(gw_trim((string)$type));
    if (gw_in_array($type, array('rental', 'rent'), true)) return 'Renter';
    if (gw_in_array($type, array('deal', 'sale', 'sales'), true)) return 'Owner';
    if (gw_in_array($type, array('hotel', 'hcon'), true)) return 'Hotel';
    return ucfirst($type);
}

// SQL condition for "this contract is finished" (closed or terminated), with an optional table alias.
function gateway_contract_finished_sql($alias = '') {
    $p = $alias !== '' ? $alias . '.' : '';
    return '(' . $p . 'c_status=3 OR COALESCE(' . $p . 'contract_extension,0)=2)';
}

// Sub contracts of a master that are still open, as references (e.g. SUB_SCON/2026-797).
function gateway_open_sub_contracts($masterId, $link, $lock = false) {
    $result = mysql_query('SELECT contract_id, contreact_ref_no FROM tbl_contract WHERE master_contract_id=' . (int)$masterId
        . ' AND NOT ' . gateway_contract_finished_sql() . ' ORDER BY contract_id' . ($lock ? ' FOR UPDATE' : ''), $link);
    if (!$result) throw new RuntimeException('Unable to check the sub contracts.');
    $open = array();
    while ($row = mysql_fetch_assoc($result)) {
        $open[] = $row['contreact_ref_no'] !== '' ? $row['contreact_ref_no'] : 'Contract #' . (int)$row['contract_id'];
    }
    return $open;
}

// Rule 4.
function gateway_assert_master_can_close($contractId, $link, $verb = 'close') {
    $open = gateway_open_sub_contracts($contractId, $link, true);
    if (!$open) return;
    $shown = gw_array_slice($open, 0, 10);
    throw new InvalidArgumentException('This master contract cannot be ' . ($verb === 'terminate' ? 'terminated' : 'closed')
        . ' yet: ' . gw_count($open) . ' sub contract(s) are still open (' . gw_implode(', ', $shown)
        . (gw_count($open) > gw_count($shown) ? ', …' : '') . '). Close or terminate all sub contracts first.');
}

// Sub contract totals for the listed contracts: [master_id => ['total'=>n, 'open'=>n]].
function gateway_sub_contract_summary($contractIds, $link) {
    $ids = array();
    foreach ($contractIds as $id) if ((int)$id > 0) $ids[(int)$id] = (int)$id;
    if (!$ids) return array();
    $result = mysql_query('SELECT master_contract_id, COUNT(*) AS total, SUM(CASE WHEN ' . gateway_contract_finished_sql()
        . ' THEN 0 ELSE 1 END) AS open_total FROM tbl_contract WHERE master_contract_id IN (' . gw_implode(',', $ids) . ') GROUP BY master_contract_id', $link);
    if (!$result) throw new RuntimeException('Unable to load the sub contracts.');
    $summary = array();
    while ($row = mysql_fetch_assoc($result)) {
        $summary[(int)$row['master_contract_id']] = array('total' => (int)$row['total'], 'open' => (int)$row['open_total']);
    }
    return $summary;
}
}
