<?php require_once __DIR__ . '/../php_compat.php';
/* All Templates (2026-12-15): menu/page access check. Loaded by header.php on every page, so it has no other includes. */

/* Who sees the "All Templates" menu and page:
 *  - super admin (5) and developer/admin logins (1): always;
 *  - staff logins (login_type is their role id, above 5): only when "All Templates" is ticked for them
 *    in Staff Assign Modules (staff_assign_modules table, 2026-12-16);
 *  - other logins: roles that may list contract templates or invoices (as before). */
function gateway_all_templates_allowed($link) {
    static $allowed = null;
    if ($allowed !== null) return $allowed;
    if (empty($_SESSION['objLogin']) || !isset($_SESSION['login_type'])) return $allowed = false;
    $type = (int)$_SESSION['login_type'];
    if ($type === 5 || $type === 1) return $allowed = true;
    if (gw_num($type) > 5) {
        $user_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
        $result = gw_num($user_id) > 0 ? mysql_query("SELECT 1 FROM staff_assign_modules
            WHERE user_id=$user_id AND module_name='All Templates' LIMIT 1", $link) : false;
        return $allowed = ($result && mysql_num_rows($result) > 0);
    }
    $result = mysql_query("SELECT 1 FROM privileges p JOIN modules m ON m.module_id=p.module
        WHERE p.user_type=$type AND p.list=1 AND m.module_name IN ('Contract Templates','Invoice') LIMIT 1", $link);
    return $allowed = ($result && mysql_num_rows($result) > 0);
}
