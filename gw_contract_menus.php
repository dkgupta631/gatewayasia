<?php require_once __DIR__ . '/php_compat.php';
/* RCON / SCON sidebar menus (counts + markup). Shared by the developer sidebar
   and the staff sidebar (2026-12-21). Set $gw_contract_menu_types = array('RCON','SCON')
   before including to limit which menus render; unset = both. */
$types = [
    'RCON' => 'rental',
    'SCON' => 'deal'
];

/*
 * RCON/SCON counts must use the same contract type and complex access scope as
 * their list pages.  Keep this here, beside the menu definition, so the count
 * badges cannot accidentally show the other contract category.
 */
if (!function_exists('gateway_contract_menu_count')) {
function gateway_contract_menu_count($sql, $link) {
    $result = mysql_query($sql, $link);
    if (!$result || !($row = mysql_fetch_array($result))) {
        return 0;
    }
    return (int)$row['record_count'];
}
}
$gw_contract_menu_only = isset($gw_contract_menu_types) && is_array($gw_contract_menu_types) ? $gw_contract_menu_types : gw_array_keys($types);
foreach ($types as $gw_t => $gw_p) { if (!gw_in_array($gw_t, $gw_contract_menu_only, true)) unset($types[$gw_t]); }

$contract_menu_scope = get_complex_query('b');
$invoice_menu_filter = gw_num($_SESSION['login_type']) != 5 ? ' AND a.is_delete<>1' : '';
if (isset($role_qu['role_id']) && gw_num($role_qu['role_id']) == 15 || isset($role_qu['asigned_role_id']) && gw_num($role_qu['asigned_role_id']) == 15) {
    $invoice_menu_filter .= ' AND a.user_id=' . (int)(isset($user_id) ? $user_id : $_SESSION['objLogin']['user_id']);
}
if (!empty($_SESSION['login_type']) && ((int)$_SESSION['login_type'] > 5 || (int)$_SESSION['login_type'] == 1) && !empty($_SESSION['building_id'])) {
    $invoice_menu_filter .= ' AND a.invoice_complex=' . (int)$_SESSION['building_id'];
}
$rcon_scon_menu_counts = array();
foreach ($types as $count_type => $count_param) {
    $count_type_sql = mysql_real_escape_string($count_param, $link);
$rcon_scon_menu_counts[$count_type] = array(
        'Contracts' => gateway_contract_menu_count("SELECT COUNT(DISTINCT t.contract_id) AS record_count FROM tbl_contract t INNER JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(t.contract_entity_id, 0), h.history_unit) INNER JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id, h.histor_building) WHERE t.contract_type='" . $count_type_sql . "' AND " . $contract_menu_scope, $link),
        'Invoices' => gateway_contract_menu_count("SELECT COUNT(DISTINCT a.invoice_id) AS record_count FROM invoice a  LEFT JOIN tbl_checklist_history gateway_current_booking ON gateway_current_booking.checlist_his_id=a.lead_id AND (a.deal_id=gateway_current_booking.checklist_forin_id OR a.deal_id=gateway_current_booking.checlist_his_id OR COALESCE(a.deal_id,0)=0) LEFT JOIN tbl_checklist_history gateway_legacy_booking ON gateway_legacy_booking.checlist_his_id=a.deal_id AND (COALESCE(a.lead_id,0)=0 OR a.lead_id=gateway_legacy_booking.checklist_forin_id)  INNER JOIN tbl_checklist_history h ON h.checlist_his_id=COALESCE(gateway_current_booking.checlist_his_id,gateway_legacy_booking.checlist_his_id) LEFT JOIN tbl_add_unit u ON u.uid=a.invoice_unit LEFT JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE h.history_type='" . $count_type_sql . "' AND " . $contract_menu_scope . $invoice_menu_filter, $link),
        'Receipts' => gateway_contract_menu_count("SELECT COUNT(DISTINCT a.receipt_id) AS record_count FROM receipt a INNER JOIN tbl_checklist_history h ON h.checlist_his_id=a.deal_id LEFT JOIN tbl_add_unit u ON u.uid=a.receipt_unit INNER JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE h.history_type='" . $count_type_sql . "' AND " . $contract_menu_scope, $link),
        'Adjustment Receipts' => gateway_contract_menu_count("SELECT COUNT(DISTINCT rd.receipt_detail_id) AS record_count FROM receipt_details rd INNER JOIN receipt r ON r.receipt_id=rd.receipt_id INNER JOIN tbl_checklist_history h ON h.checlist_his_id=r.deal_id INNER JOIN invoice i ON i.invoice_id=rd.invoice_id LEFT JOIN tbl_add_unit u ON u.uid=r.receipt_unit INNER JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE h.history_type='" . $count_type_sql . "' AND i.status IN (1,2,3) AND ROUND(rd.amount_paid-i.invoice_net_total, 2) != 0 AND " . $contract_menu_scope, $link),
        'Deposit History' => gateway_contract_menu_count("SELECT COUNT(DISTINCT d.deposit_id) AS record_count FROM deposit_history d INNER JOIN tbl_contract t ON t.contract_id=d.contract_id LEFT JOIN tbl_add_unit u ON u.uid=t.contract_entity_id INNER JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE d.type='" . $count_type_sql . "' AND " . $contract_menu_scope, $link)
    );
}

$rcon_scon_count_badge = function ($count) {
    return ' <small class="label pull-right bg-blue">' . (int)$count . '</small>';
};

$current_contract_type = isset($_GET['type']) ? strtolower(gw_trim($_GET['type'])) : '';

/*
 * Listing pages carry type in the URL. Contract detail/edit pages do not, so
 * resolve their type from the selected contract to keep the parent menu and
 * the Contracts child highlighted.
 */
if ($current_contract_type === '' && isset($_GET['contractid'])) {
    $current_contract_id = (int) $_GET['contractid'];
    if (gw_num($current_contract_id) > 0) {
        $current_contract_query = mysql_query(
            "SELECT contract_type FROM tbl_contract WHERE contract_id = " . $current_contract_id,
            $link
        );
        if ($current_contract_row = mysql_fetch_array($current_contract_query)) {
            $current_contract_type = strtolower(gw_trim($current_contract_row['contract_type']));
        }
    }
}

// Invoice and receipt list links carry the contract type as ?dealtype=.
if ($current_contract_type === '' && isset($_GET['dealtype']) && is_string($_GET['dealtype'])) {
    $current_contract_type = strtolower(gw_trim($_GET['dealtype']));
}

/*
 * Invoice / receipt detail pages carry only ?id=. Read the contract type the
 * same way the RCON/SCON Invoices and Receipts lists filter (booking
 * history_type), so a directly opened page highlights the right menu.
 */
$current_document_param = $page_name === 'invoice_receipts' ? 'inv_id' : 'id';
if ($current_contract_type === '' && isset($_GET[$current_document_param]) && (int)$_GET[$current_document_param] > 0
    && gw_in_array($page_name, array('view_invoice', 'view_receipt', 'add_receipt', 'invoice_receipts'), true)) {
    $current_document_id = (int)$_GET[$current_document_param];
    $current_document_sql = gw_in_array($page_name, array('view_invoice', 'invoice_receipts'), true)
        ? "SELECT che.history_type FROM invoice a
            LEFT JOIN tbl_checklist_history cur ON cur.checlist_his_id=a.lead_id
                AND (a.deal_id=cur.checklist_forin_id OR a.deal_id=cur.checlist_his_id OR COALESCE(a.deal_id,0)=0)
            LEFT JOIN tbl_checklist_history leg ON leg.checlist_his_id=a.deal_id
                AND (COALESCE(a.lead_id,0)=0 OR a.lead_id=leg.checklist_forin_id)
            LEFT JOIN tbl_checklist_history che ON che.checlist_his_id=COALESCE(cur.checlist_his_id,leg.checlist_his_id)
            WHERE a.invoice_id=$current_document_id LIMIT 1"
        : "SELECT che.history_type FROM receipt a
            LEFT JOIN tbl_checklist_history che ON che.checlist_his_id=a.deal_id
            WHERE a.receipt_id=$current_document_id LIMIT 1";
    $current_document_query = mysql_query($current_document_sql, $link);
    if ($current_document_query && ($current_document_row = mysql_fetch_array($current_document_query))) {
        $current_contract_type = strtolower(gw_trim((string)$current_document_row['history_type']));
    }
}
if ($current_contract_type === 'rent') $current_contract_type = 'rental';

$rcon_menu_page_map = array(
    'Contracts' => array('contract_list', 'edit_contract', 'view_contract', 'generate_contract'),
    'Invoices' => array('all_invoice', 'add_invoice', 'view_invoice', 'generate_invoice'),
    'Receipts' => array('all_receipt', 'add_receipt', 'view_receipt', 'invoice_receipts'),
    'Adjustment Receipts' => array('receipt_adjustment', 'set_adjustment', 'adj_receipt_list'),
    'Deposit History' => array('deposit_history', 'con_deposit_receipt', 'deposit_receipt')
);

foreach ($types as $type => $param) {
    $active_menu_item = '';
    foreach ($rcon_menu_page_map as $menu_label => $menu_pages) {
        if (gw_in_array($page_name, $menu_pages)) {
            $active_menu_item = $menu_label;
            break;
        }
    }
    $is_rcon_active = $active_menu_item !== '' && $current_contract_type === $param;
    $contract_menu_label = $type === 'RCON' ? 'Rental Contracts (RCON)' : 'Sales Contracts (SCON)';
    echo '<li id="sidebar-' . strtolower($type) . '-menu" class="treeview ' . ($is_rcon_active ? 'active' : '') . '">';
    echo '<a href="#"><i class="fa fa-building-o"></i> <span>' . $contract_menu_label . '</span> <i class="fa fa-angle-left pull-right"></i></a>';
    echo '<ul class="treeview-menu">';
    echo '<li class="' . ($active_menu_item === 'Contracts' && $current_contract_type === $param ? 'active' : '') . '"><a href="' . WEB_URL . 'contract/contract_list.php?type=' . $param . '"><i class="fa fa-arrow-circle-right"></i> Contracts' . $rcon_scon_count_badge($rcon_scon_menu_counts[$type]['Contracts']) . '</a></li>';
    echo '<li class="' . ($active_menu_item === 'Invoices' && $current_contract_type === $param ? 'active' : '') . '"><a href="' . WEB_URL . 'invoice/all_invoice.php?dealtype=' . $param . '"><i class="fa fa-arrow-circle-right"></i> Invoices' . $rcon_scon_count_badge($rcon_scon_menu_counts[$type]['Invoices']) . '</a></li>';
    echo '<li class="' . ($active_menu_item === 'Receipts' && $current_contract_type === $param ? 'active' : '') . '"><a href="' . WEB_URL . 'invoice/all_receipt.php?dealtype=' . $param . '"><i class="fa fa-arrow-circle-right"></i> Receipts' . $rcon_scon_count_badge($rcon_scon_menu_counts[$type]['Receipts']) . '</a></li>';
    echo '<li class="' . ($active_menu_item === 'Adjustment Receipts' && $current_contract_type === $param ? 'active' : '') . '"><a href="' . WEB_URL . 'invoice/receipt_adjustment.php?dealtype=' . $param . '"><i class="fa fa-arrow-circle-right"></i> Adjustment Receipts' . $rcon_scon_count_badge($rcon_scon_menu_counts[$type]['Adjustment Receipts']) . '</a></li>';
    echo '<li class="' . ($active_menu_item === 'Deposit History' && $current_contract_type === $param ? 'active' : '') . '"><a href="' . WEB_URL . 'invoice/deposit_history.php?type=' . $param . '"><i class="fa fa-arrow-circle-right"></i> Deposit History' . $rcon_scon_count_badge($rcon_scon_menu_counts[$type]['Deposit History']) . '</a></li>';
    echo '</ul>';
    echo '</li>';
}
unset($gw_contract_menu_types);
