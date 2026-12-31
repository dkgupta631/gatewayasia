<?php require_once __DIR__ . '/../php_compat.php';
// Shared presentation for the five information columns; actions belong to each page.
function gateway_contract_listing_cells($contract, $client, $contact, $complex, $floor, $unit, $fallbackType = '') {
    $contract = is_array($contract) ? $contract : array();
    $escape = function($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
    $hasContract = !empty($contract['contract_id']);
    $type = !empty($contract['contract_type']) ? $contract['contract_type'] : $fallbackType;
    $reference = !empty($contract['contreact_ref_no']) ? gw_trim($contract['contreact_ref_no']) : '';
    if ($hasContract) {
        $prefix = strtolower($type) === 'deal' ? 'SCON' : 'RCON';
        $reference = $reference === '' ? $prefix . '/' . gw_date('Y') . '/' . str_pad((int)$contract['contract_id'], 3, '0', STR_PAD_LEFT) : preg_replace('/^CON\//i', $prefix . '/', $reference);
    }
    $relationship = $hasContract ? '<span class="label '.(!empty($contract['master_contract_id']) ? 'label-info' : 'label-primary').'">'.(!empty($contract['master_contract_id']) ? 'SUB CONTRACT' : 'MASTER CONTRACT').'</span>' : '---';
    $end = !empty($contract['contract_check_out']) ? gw_strtotime($contract['contract_check_out']) : false;
    $days = $end ? (string)gw_max(0, (int)((gw_num($end) - gw_strtotime(gw_date('Y-m-d'))) / 86400)) : '---';
    $locations = array();
    foreach (array($complex, $floor, $unit) as $location) { $locations[] = gw_trim((string)$location) !== '' ? $location : '---'; }
    return '<td>'.$escape($reference !== '' ? $reference : '------').($hasContract ? '<br>'.$relationship : '').'<br><small><b>Type:</b> '.$escape($type !== '' ? $type : '---').'</small><br><small><b>Days to Expire:</b> '.$days.'</small></td>'.
        '<td>'.$relationship.'</td>'.
        '<td>'.$escape(gw_trim((string)$client) !== '' ? $client : '---').'</td>'.
        '<td>'.$escape(gw_trim((string)$contact) !== '' ? $contact : '---').'</td>'.
        '<td>'.$escape(gw_implode(' / ', $locations)).'</td>';
}
