<?php require_once __DIR__ . '/../php_compat.php';
/* Contract / client header shown on top of invoice_list.php and receipt_list.php (2026-12-28).
 * Contract number, client, unit and status follow contract/contract_list.php.
 * Opened with deal_id (booking): that contract. Opened with lead_id only: the client, plus the contract when there is just one. */
function gateway_contract_client_banner($params, $link) {
    $booking = isset($params['deal_id']) ? gw_max(0, (int)$params['deal_id']) : 0;
    $lead = isset($params['lead_id']) ? gw_max(0, (int)$params['lead_id']) : 0;
    $where = array();
    if ($booking) $where[] = 'h.checlist_his_id=' . $booking;
    if ($lead) $where[] = 'h.checklist_forin_id=' . $lead;
    if (!$where) return '';
    $result = mysql_query("SELECT c.contract_id, c.contreact_ref_no, c.contract_type, c.contract_date, c.c_status, c.contract_extension, c.contract_check_out,
            COALESCE(NULLIF(l.guest_name,''), NULLIF(l.checklist_name,''), NULLIF(c.guest_name,'')) AS client_name, l.checklist_contact_no AS contact_no,
            b.name AS complex_name, f.floor_no AS sub_division_name, u.unit_no
        FROM tbl_checklist_history h
        INNER JOIN tbl_contract c ON c.contract_booking_id=h.checlist_his_id
        LEFT JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id
        LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=c.contract_id)
        LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0), NULLIF(c.contract_entity_id,0), NULLIF(h.history_unit,0))
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id, NULLIF(cuh.complex,0), h.histor_building)
        LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=COALESCE(u.building_floor_id, NULLIF(cuh.sub_division,0), h.history_floor)
        LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
        WHERE " . gw_implode(' AND ', $where) . " AND (" . get_complex_query('b') . ") ORDER BY c.contract_id DESC", $link);
    $contract = $result ? mysql_fetch_assoc($result) : false;
    if (!$contract) return '';
    $total = $booking ? 1 : mysql_num_rows($result);

    $escape = function ($value) { $value = gw_trim((string)$value); return gw_htmlspecialchars($value !== '' ? $value : '---', ENT_QUOTES, 'UTF-8'); };
    $item = function ($class, $icon, $label, $html) {
        return '<div class="gw-ccb-item ' . $class . '"><span class="gw-ccb-icon"><i class="fa ' . $icon . '"></i></span><div class="gw-ccb-text"><span class="gw-ccb-label">' . $label . '</span><span class="gw-ccb-value">' . $html . '</span></div></div>';
    };

    if ($total === 1) {
        $prefix = strtolower((string)$contract['contract_type']) === 'deal' ? 'SCON' : 'RCON';
        $reference = gw_trim((string)$contract['contreact_ref_no']);
        $reference = $reference === '' ? $prefix . '/' . gw_date('Y') . '/' . str_pad((int)$contract['contract_id'], 3, '0', STR_PAD_LEFT) : preg_replace('/^CON\//i', $prefix . '/', $reference);
        $end = gw_substr((string)$contract['contract_check_out'], 0, 10);
        if ((int)$contract['contract_extension'] === 2) $status = array('Terminated', 'bad');
        elseif ((int)$contract['c_status'] === 3) $status = array('Closed', 'bad');
        elseif ((int)$contract['c_status'] === 2) $status = array('Ended', 'off');
        elseif ((int)$contract['c_status'] === 1) $status = $end !== '' && $end !== '0000-00-00' && gw_rel($end , '<',  gw_date('Y-m-d')) ? array('Expired', 'bad') : array('Active', 'ok');
        else $status = array('Draft', 'off');
        $contractHtml = '<a href="' . WEB_URL . 'contract/view_contract.php?readonly=1&amp;contractid=' . (int)$contract['contract_id'] . '" target="_blank" rel="noopener" title="View contract">' . $escape($reference) . '</a>';
        $contractLabel = 'Contract No <span class="gw-ccb-status gw-ccb-' . $status[1] . '">' . $status[0] . '</span>';
        $unit = gw_implode(' / ', array($escape($contract['complex_name']), $escape($contract['sub_division_name']), $escape($contract['unit_no'])));
    } else {
        $contractHtml = $total . ' contracts';
        $contractLabel = 'Contracts';
        $unit = '';
    }

    return '<style>
      .gw-ccb{display:flex;flex-wrap:wrap;margin:0 0 16px;background:#fff;border:1px solid #e3e8f0;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(30,41,59,.06)}
      .gw-ccb-item{display:flex;align-items:center;gap:12px;flex:1 1 200px;min-width:0;padding:14px 18px;border-left:1px solid #e3e8f0}
      .gw-ccb-icon{flex:0 0 36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:8px;background:#f1f5f9;color:#364978;font-size:16px}
      .gw-ccb-text{min-width:0}
      .gw-ccb-label{display:block;margin-bottom:3px;color:#64748b;font-size:11px;font-weight:600;letter-spacing:.4px;line-height:1.2;text-transform:uppercase}
      .gw-ccb-value{display:block;color:#1e293b;font-size:14px;font-weight:600;line-height:1.35;overflow-wrap:anywhere}
      .gw-ccb-contract{flex-grow:1.3;border-left:0;background:#364978}
      .gw-ccb-contract .gw-ccb-icon{background:rgba(255,255,255,.14);color:#fff}
      .gw-ccb-contract .gw-ccb-label{color:#cbd5e1}
      .gw-ccb-contract .gw-ccb-value,.gw-ccb-contract .gw-ccb-value a{color:#fff!important;font-size:16px;font-weight:700}
      .gw-ccb-contract .gw-ccb-value a:hover{text-decoration:underline}
      .gw-ccb-client .gw-ccb-value{font-size:16px;font-weight:700}
      .gw-ccb-status{display:inline-block;margin-left:6px;padding:1px 8px;border-radius:10px;color:#fff;font-size:10px;font-weight:700;letter-spacing:0;line-height:1.5;text-transform:none;vertical-align:middle}
      .gw-ccb-ok{background:#16a34a}.gw-ccb-bad{background:#dc2626}.gw-ccb-off{background:#64748b}
    </style>
    <div class="gw-ccb">'
        . $item('gw-ccb-contract', 'fa-file-text-o', $contractLabel, $contractHtml)
        . $item('gw-ccb-client', 'fa-user', 'Client Name', $escape($contract['client_name']))
        . $item('', 'fa-phone', 'Contact No', $escape($contract['contact_no']))
        . ($unit !== '' ? $item('', 'fa-building-o', 'Unit Details', $unit) : '')
        . '</div>';
}
