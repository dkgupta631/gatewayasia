<?php require_once __DIR__ . '/php_compat.php';
/*
 * Staff access helpers (2026-12-17).
 *
 * staff.user_id holds whoever created the staff record:
 *   - asigned_role_id = 1  -> user_id is the developer (tbl_add_admin.aid)
 *   - asigned_role_id = 5  -> created by Super Admin
 *   - anything else         -> created by another staff member while logged in,
 *                              so user_id is that staff member's staff_id.
 * The helpers below follow that chain so staff created by staff still belong
 * to the right developer (staff list, module list, sidebar).
 */

if (!function_exists('gw_staff_module_catalog')) {

/* Modules in the same order as the staff sidebar.  The key is the value stored
   in staff_assign_modules / developer_assign_modules and checked in header.php. */
function gw_staff_module_catalog()
{
    /* Same sequence as the side menu: Dashboard, PMS, CRM (RCON / SCON),
       Operation, Concierge, Accounts, Biller, Rate Plan, Manage Staff,
       Complaints, Management Committee, Maintenance, House Keeping, Laundry,
       Agency, Reports, All Templates. */
    return array(
        'Dashboard'                => array('label' => 'Dashboard',                'icon' => 'fa-dashboard',      'items' => 'Home dashboard, Stay / Status / Occupancy views'),
        'PM(Property Management)'  => array('label' => 'PMS',                      'icon' => 'fa-building',       'items' => 'Complex list, Sub Division, Sub Division Settings, Unit'),
        'Complex'                  => array('label' => 'PMS › Complex',            'icon' => 'fa-building-o',     'items' => 'Page access for Complex records (used with PMS)'),
        'CRM - Rental'             => array('label' => 'CRM',                      'icon' => 'fa-male',           'items' => 'Leads, Reservations, Rentals, Deals'),
        'Rental Contracts (RCON)'  => array('label' => 'Rental Contracts (RCON)',  'icon' => 'fa-file-text-o',    'items' => 'Rental contracts, Invoices, Receipts, Adjustment receipts, Deposit history'),
        'Sales Contracts (SCON)'   => array('label' => 'Sales Contracts (SCON)',   'icon' => 'fa-file-text',      'items' => 'Sales contracts, Invoices, Receipts, Adjustment receipts, Deposit history'),
        'CRM - Hotel'              => array('label' => 'CRM - Hotel',              'icon' => 'fa-h-square',       'items' => 'Hotel CRM: leads, bookings, contracts, invoices'),
        'Operation'                => array('label' => 'Operation',                'icon' => 'fa-cogs',           'items' => 'House Keeping [HK], Manage Front Office, Lost & Found'),
        'Concierge Management'     => array('label' => 'Concierge',                'icon' => 'fa-shield',         'items' => 'Security staff & module, Visitors, Parking, Guest requests & messages'),
        'Accounts Module'          => array('label' => 'Accounts Module',          'icon' => 'fa-book',           'items' => 'Contract payments, Utility services, Payment types & modes, Tax settings'),
        'Biller Module'            => array('label' => 'Biller',                   'icon' => 'fa-money',          'items' => 'Owner Biller, Tenant Biller, Biller profiles'),
        'Rate Plan Module'         => array('label' => 'Rate Plan',                'icon' => 'fa-tags',           'items' => 'Rate plans, Special rate plans, Public holidays'),
        'User Account Management'  => array('label' => 'Manage Staff',             'icon' => 'fa-users',          'items' => 'Office, Security, House Keeping, Maintenance & Laundry staff'),
        'Complaints'               => array('label' => 'Complaints',               'icon' => 'fa-comments',       'items' => 'Complaint list, Add complaint'),
        'Management Committee'     => array('label' => 'Management Committee',     'icon' => 'fa-sitemap',        'items' => 'Member list, Add member'),
        'Maintenance'              => array('label' => 'Maintenance',              'icon' => 'fa-wrench',         'items' => 'Service types, Tickets, Work orders, Vendors, Assets'),
        'House Keeping Management' => array('label' => 'House Keeping Management', 'icon' => 'fa-home',           'items' => 'Service types, Timeslots, House Keeping staff, Calendar'),
        'Laundry Management'       => array('label' => 'Laundry Management',       'icon' => 'fa-tint',           'items' => 'Service types, Items, Item pricing, Manage laundry'),
        'Agency'                   => array('label' => 'Agency',                   'icon' => 'fa-briefcase',      'items' => 'Agency list, Add agency'),
        'Report'                   => array('label' => 'Reports',                  'icon' => 'fa-bar-chart-o',    'items' => 'Reports button in the top bar (pick the reports with "Assign Reports")'),
        'All Templates'            => array('label' => 'All Templates',            'icon' => 'fa-files-o',        'items' => 'All Templates page (last item of the sidebar)'),
    );
}

/* Developer (tbl_add_admin.aid) that owns a staff record, 0 if none. */
function gw_staff_owner_developer($link, $staff_id)
{
    $staff_id = (int)$staff_id;
    $seen = array();
    for ($i = 0; gw_num($i) < 8 && gw_num($staff_id) > 0 && !isset($seen[$staff_id]); $i++) {
        $seen[$staff_id] = true;
        $res = mysql_query("SELECT user_id, asigned_role_id FROM staff WHERE staff_id = " . $staff_id . " LIMIT 1", $link);
        $row = $res ? mysql_fetch_assoc($res) : null;
        if (!$row) return 0;
        $creator_type = (int)$row['asigned_role_id'];
        if ($creator_type === 1) return (int)$row['user_id'];
        if ($creator_type === 5) return 0;
        $staff_id = (int)$row['user_id'];
    }
    return 0;
}

/* Is the current session a staff login? (developer=1, owner=2, employee=3,
   renter=4, super admin=5; staff log in with their role id.) */
function gw_is_staff_session()
{
    if (empty($_SESSION['objLogin']) || !isset($_SESSION['login_type'])) return false;
    return !gw_in_array((int)$_SESSION['login_type'], array(1, 2, 3, 4, 5), true);
}

/* Developer the current session works for (0 for super admin / unknown). */
function gw_session_developer_id($link)
{
    if (empty($_SESSION['objLogin'])) return 0;
    $type = (int)$_SESSION['login_type'];
    $uid = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    if ($type === 1) return $uid;
    if (gw_is_staff_session()) return gw_staff_owner_developer($link, $uid);
    return 0;
}

/* User id that owns CRM data for the current session (tbl_call_checklist.user_id,
   reservation.user_id). Staff work on their developer's records, so a staff
   login maps to the owning developer; everyone else keeps their own id. */
function gw_crm_user_id($link)
{
    static $cache = null;
    if ($cache !== null) return $cache;
    $uid = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    if (gw_is_staff_session()) {
        $dev = gw_staff_owner_developer($link, $uid);
        if (gw_num($dev) > 0) $uid = $dev;
    }
    $cache = $uid;
    return $cache;
}

/* SQL condition limiting a staff session to its complexes; $column is a building id
   column such as 'b.bldid'. Staff logins never choose a complex (login.php leaves
   $_SESSION['building_id'] at 0), so without one the staff member works on the
   buildings of the developer who owns their staff record. Staff created by Super
   Admin have no developer and keep the unrestricted list scope (1=1), as in
   get_complex_query(). */
function gw_staff_building_scope($column)
{
    global $link;
    static $developer_id = null, $building_ids = array();
    $building_id = isset($_SESSION['building_id']) ? (int)$_SESSION['building_id'] : 0;
    if (gw_num($building_id) > 0) return $column . '=' . $building_id;
    if ($developer_id === null) {
        $uid = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
        $developer_id = gw_num($uid) > 0 ? (int)gw_staff_owner_developer($link, $uid) : 0;
        if (gw_num($developer_id) > 0) {
            // Same complexes as the developer's own login (login.php: dev_properties PMS_DEV<dev>_<bldid>).
            $res = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id = " . $developer_id, $link);
            while ($res && ($r = mysql_fetch_assoc($res))) {
                if (preg_match('/^PMS_DEV' . $developer_id . '_([0-9]+)$/', (string)$r['property_code'], $m)) $building_ids[] = (int)$m[1];
            }
            $building_ids = gw_array_values(gw_array_unique(gw_array_filter($building_ids)));
        }
    }
    if (gw_num($developer_id) <= 0) return '1=1';
    return $building_ids
        ? $column . ' IN (' . gw_implode(',', $building_ids) . ')'
        : $column . ' IN (SELECT bldid FROM tbl_add_building_info WHERE ownername=' . $developer_id . ')';
}

/* All staff_ids that belong to a developer, including staff created by staff. */
function gw_developer_staff_ids($link, $developer_id)
{
    $developer_id = (int)$developer_id;
    $ids = array();
    if (gw_num($developer_id) <= 0) return $ids;
    $res = mysql_query("SELECT staff_id FROM staff WHERE user_id = " . $developer_id . " AND asigned_role_id = 1", $link);
    $frontier = array();
    while ($res && ($r = mysql_fetch_assoc($res))) { $ids[(int)$r['staff_id']] = true; $frontier[] = (int)$r['staff_id']; }
    for ($depth = 0; gw_num($depth) < 6 && $frontier; $depth++) {
        $res = mysql_query("SELECT staff_id FROM staff WHERE asigned_role_id NOT IN (1,5) AND user_id IN (" . gw_implode(',', $frontier) . ")", $link);
        $frontier = array();
        while ($res && ($r = mysql_fetch_assoc($res))) {
            $sid = (int)$r['staff_id'];
            if (!isset($ids[$sid])) { $ids[$sid] = true; $frontier[] = $sid; }
        }
    }
    return gw_array_keys($ids);
}

/* Modules a developer may hand out to their staff, in sidebar order.
   Falls back to the whole catalogue when the developer has no list. */
function gw_staff_available_modules($link, $developer_id)
{
    $catalog = gw_staff_module_catalog();
    $owned = array();
    if ((int)$developer_id > 0) {
        $res = mysql_query("SELECT DISTINCT module_name FROM developer_assign_modules WHERE user_id = " . (int)$developer_id, $link);
        while ($res && ($r = mysql_fetch_assoc($res))) $owned[gw_trim($r['module_name'])] = true;
    }
    $out = array();
    foreach ($catalog as $key => $meta) {
        /* RCON / SCON come with the developer's CRM - Rental module. */
        $via_crm = (($key === 'Rental Contracts (RCON)' || $key === 'Sales Contracts (SCON)') && isset($owned['CRM - Rental']));
        if (!$owned || isset($owned[$key]) || $via_crm || $key === 'All Templates') $out[$key] = $meta;
    }
    return $out;
}

/* Module names currently assigned to a staff member. */
function gw_staff_assigned_modules($link, $staff_id)
{
    $list = array();
    $res = mysql_query("SELECT module_name FROM staff_assign_modules WHERE user_id = " . (int)$staff_id, $link);
    while ($res && ($r = mysql_fetch_assoc($res))) $list[] = $r['module_name'];
    return gw_array_values(gw_array_unique($list));
}

}
