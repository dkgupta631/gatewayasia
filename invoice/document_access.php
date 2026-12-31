<?php require_once __DIR__ . '/../php_compat.php';

function gateway_document_module_privileges($module, $link) {
    if ((int)$_SESSION['login_type'] === 5) {
        return array('list'=>1, 'add'=>1, 'edit'=>1, 'delete'=>1);
    }
    $login_type = (int)$_SESSION['login_type'];
    $name = mysql_real_escape_string($module, $link);
    $result = mysql_query("SELECT p.`list`, p.`add`, p.`edit`, p.`delete`
        FROM privileges p JOIN modules m ON m.module_id=p.module
        WHERE p.user_type=$login_type AND m.module_name='$name' LIMIT 1", $link);
    return $result ? mysql_fetch_assoc($result) : false;
}

function gateway_document_has_permission($privileges, $permission) {
    return isset($privileges[$permission]) && (int)$privileges[$permission] === 1;
}

function gateway_document_complex_scope($column) {
    $type = (int)$_SESSION['login_type'];
    if ($type === 1) {
        $ids = !empty($_SESSION['building_ids']) ? gw_array_map('intval', (array)$_SESSION['building_ids']) : array();
        $ids = gw_array_values(gw_array_unique(gw_array_filter($ids, function($id) { return gw_num($id) > 0; })));
        return $ids ? $column.' IN ('.gw_implode(',', $ids).')' : '1=0';
    }
    if (gw_num($type) > 5) {
        require_once dirname(__DIR__).'/gw_staff_access.php';
        return gw_staff_building_scope($column);
    }
    return gw_in_array($type, array(2, 3, 4, 5), true) ? '1=1' : '1=0';
}

function gateway_document_requires_creator_scope($staff_role) {
    $type = (int)$_SESSION['login_type'];
    if ($type === 5) return false;
    return gw_in_array($type, array(2, 3, 4), true)
        || (gw_num($type) > 5 && (
            $type === 15
            || (isset($staff_role['role_id']) && (int)$staff_role['role_id'] === 15)
            || (isset($staff_role['asigned_role_id']) && (int)$staff_role['asigned_role_id'] === 15)
        ));
}

function gateway_document_creator_scope($alias, $staff_role) {
    if (!gateway_document_requires_creator_scope($staff_role)) return '1=1';

    $user_id = (int)$_SESSION['objLogin']['user_id'];
    if (gw_num($user_id) <= 0) return '1=0';
    $type = (int)$_SESSION['login_type'];

    // Staff role IDs may change, but every staff role uses the same staff_id namespace.
    $type_match = gw_num($type) > 5 ? "$alias.created_user_type>5" : "$alias.created_user_type=$type";
    // A legacy user_id identifies the actor only when its stored creator type confirms the namespace.
    return "($type_match AND ($alias.created_user=$user_id OR
        (COALESCE($alias.created_user,0)=0 AND $alias.user_id=$user_id)))";
}

function gateway_document_booking($lead_id, $deal_id, $link) {
    $lead = (int)$lead_id;
    $deal = (int)$deal_id;
    if (gw_num($lead) <= 0 && gw_num($deal) <= 0) return false;

    // Some older invoices store the booking in deal_id, while newer ones use lead_id.
    $scope = gateway_document_complex_scope('h.histor_building');
    $result = mysql_query("SELECT h.checlist_his_id, h.history_type, l.lead_company_name
        FROM tbl_checklist_history h
        LEFT JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id
        WHERE ($scope) AND (
            (h.checlist_his_id=$lead AND (h.checklist_forin_id=$deal OR h.checlist_his_id=$deal OR $deal=0))
            OR (h.checlist_his_id=$deal AND (h.checklist_forin_id=$lead OR $lead=0))
        )
        ORDER BY CASE WHEN h.checlist_his_id=$lead THEN 0 ELSE 1 END, h.checlist_his_id
        LIMIT 1", $link);
    return $result ? mysql_fetch_assoc($result) : false;
}

function gateway_document_biller($biller_id, $unit_id, $transaction_type, $building_developer_id, $link, $booking_type = '') {
    $sale_booking = gateway_invoice_transaction_type($booking_type) === 'Sale';
    if ($sale_booking) $transaction_type = 'Sale';

    $biller = gateway_saved_invoice_biller($biller_id, $unit_id, $transaction_type, $link);
    if ($sale_booking && $biller && $biller['party_type'] === 'Tenant') {
        // Older sales invoices could be saved with the tenant profile. Use the
        // invoiced unit's owner profile for the whole document when available.
        $owner_biller = gateway_unit_biller_profile($unit_id, 'Sale', $link);
        if ($owner_biller) return $owner_biller;
    }
    if (!$biller || (int)$_SESSION['login_type'] === 5) return $biller;

    $biller_developer_id = (int)$biller['developer_id'];
    // Preserve shared profiles and profiles owned by the authorized building's developer.
    if (gw_num($biller_developer_id) <= 0 || $biller_developer_id === (int)$building_developer_id) return $biller;

    // An authorized unit may still have an intentional, existing biller assignment
    // across developers. Ignore a standalone saved biller ID that has neither relation.
    $unit_biller = gateway_unit_biller_profile($unit_id, $transaction_type, $link);
    return $unit_biller && (int)$unit_biller['biller_profile_id'] === (int)$biller['biller_profile_id']
        ? $biller : false;
}

function gateway_biller_profile_developer_id($link) {
    $type = (int)$_SESSION['login_type'];
    if ($type === 1) return (int)$_SESSION['objLogin']['user_id'];
    if (gw_num($type) <= 5) return 0;

    $building_id = isset($_SESSION['building_id']) ? (int)$_SESSION['building_id'] : 0;
    if (gw_num($building_id) <= 0) {
        // Staff log in without a complex: use the developer who owns the staff record.
        require_once dirname(__DIR__).'/gw_staff_access.php';
        $user_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
        return gw_num($user_id) > 0 ? (int)gw_staff_owner_developer($link, $user_id) : 0;
    }
    $result = mysql_query("SELECT ownername FROM tbl_add_building_info WHERE bldid=$building_id LIMIT 1", $link);
    $building = $result ? mysql_fetch_assoc($result) : false;
    return $building ? (int)$building['ownername'] : 0;
}
