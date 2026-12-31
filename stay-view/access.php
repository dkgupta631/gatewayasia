<?php require_once __DIR__ . '/../php_compat.php';
if (session_id() === '') {
    session_start();
}

if (!isset($_SESSION['objLogin'])) {
    http_response_code(403);
    exit('Session expired. Please sign in again.');
}

function stay_view_allowed_building_ids($link) {
    $login_type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    $user_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    $building_ids = isset($_SESSION['building_ids']) && is_array($_SESSION['building_ids']) ? $_SESSION['building_ids'] : array();

    if ($login_type === 1 && empty($building_ids)) {
        $property_result = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id = " . $user_id, $link);
        while ($property_row = mysql_fetch_assoc($property_result)) {
            if (preg_match_all('/PMS_DEV[0-9]+_([0-9]+)/', (string)$property_row['property_code'], $matches)) {
                foreach ($matches[1] as $building_id) {
                    $building_ids[] = (int)$building_id;
                }
            }
        }
        $_SESSION['building_ids'] = gw_array_values(gw_array_unique($building_ids));
    }

    return gw_array_values(gw_array_unique(gw_array_filter(gw_array_map('intval', $building_ids))));
}

function stay_view_building_condition($alias, $link) {
    $building_ids = stay_view_allowed_building_ids($link);
    if ((int)$_SESSION['login_type'] === 1) {
        return empty($building_ids) ? ' AND 1=0' : ' AND ' . $alias . ' IN (' . gw_implode(',', $building_ids) . ')';
    }
    return '';
}

function stay_view_requested_complex($complex_id, $link) {
    $complex_id = (int)$complex_id;
    $building_ids = stay_view_allowed_building_ids($link);
    if ((int)$_SESSION['login_type'] === 1 && (gw_num($complex_id) <= 0 || !gw_in_array($complex_id, $building_ids))) {
        return 0;
    }
    return $complex_id;
}
?>
