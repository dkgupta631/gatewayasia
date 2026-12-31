<?php require_once __DIR__ . '/../php_compat.php';
/* "Contract / Client" column shared by all_invoice.php and all_receipt.php (2026-12-28).
 * Contract number and client name follow contract/contract_list.php. */
function gateway_contract_client_cell($booking_id, $customer_name, $link) {
    static $cache = array();
    $booking_id = (int)$booking_id;
    if (!gw_array_key_exists($booking_id, $cache)) {
        $result = gw_num($booking_id) > 0 ? mysql_query("SELECT c.contract_id, c.contreact_ref_no, c.contract_type, c.contract_date,
                COALESCE(NULLIF(l.guest_name,''), NULLIF(l.checklist_name,''), NULLIF(c.guest_name,'')) AS client_name
            FROM tbl_checklist_history h
            LEFT JOIN tbl_contract c ON c.contract_booking_id=h.checlist_his_id
            LEFT JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id
            WHERE h.checlist_his_id=" . $booking_id . " ORDER BY c.contract_id DESC LIMIT 1", $link) : false;
        $cache[$booking_id] = $result ? mysql_fetch_assoc($result) : false;
    }
    $contract = $cache[$booking_id];
    $reference = '';
    if ($contract && $contract['contract_id']) {
        $prefix = strtolower($contract['contract_type']) === 'deal' ? 'SCON' : 'RCON';
        $reference = gw_trim((string)$contract['contreact_ref_no']);
        $reference = $reference === '' ? $prefix . '/' . (int)$contract['contract_id'] : preg_replace('/^CON\//i', $prefix . '/', $reference);
    }
    $client = $contract ? gw_trim((string)$contract['client_name']) : '';
    if ($client === '') $client = gw_trim((string)$customer_name);
    $html = $reference === '' ? '<span class="gw-cc-none">No contract</span>'
        : '<a class="gw-cc-no" target="_blank" rel="noopener" title="View contract" href="' . WEB_URL . 'contract/view_contract.php?readonly=1&amp;contractid=' . (int)$contract['contract_id'] . '">' . gw_htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') . '</a>';
    // The space before the name keeps the two values apart in search and in the CSV / Excel / PDF exports.
    return '<td class="gw-cc">' . $html . ' <span class="gw-cc-name">' . gw_htmlspecialchars($client !== '' ? $client : '---', ENT_QUOTES, 'UTF-8') . '</span></td>';
}
