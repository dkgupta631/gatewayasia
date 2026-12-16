<?php
/* All Templates (2026-12-15): menu/page access check. Loaded by header.php on every page, so it has no other includes. */

/* Who sees the "All Templates" menu and page: super admin, owner logins, and staff roles that may
 * list contract templates or invoices. */
function gateway_all_templates_allowed($link) {
    if (empty($_SESSION['objLogin']) || !isset($_SESSION['login_type'])) return false;
    $type = (int)$_SESSION['login_type'];
    if ($type === 5 || $type === 1) return true;
    $result = mysql_query("SELECT 1 FROM privileges p JOIN modules m ON m.module_id=p.module
        WHERE p.user_type=$type AND p.list=1 AND m.module_name IN ('Contract Templates','Invoice') LIMIT 1", $link);
    return $result && mysql_num_rows($result) > 0;
}
