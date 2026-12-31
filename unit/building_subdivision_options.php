<?php require_once __DIR__ . '/../php_compat.php';

function gateway_building_subdivision_options($building_id, $selected_id, $link, $unit_form = false) {
    $building_id = (int)$building_id;
    $placeholder = $unit_form ? 'Select subdivision' : 'All';
    $options = '';
    if (gw_num($building_id) > 0) {
        $result = mysql_query("SELECT bf.building_floor_id, f.floor_no
            FROM tbl_building_floor bf
            LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
            WHERE bf.building_id = $building_id
            ORDER BY bf.building_floor_id", $link);
        if (!$result) {
            error_log(mysql_error($link));
            return '<option value="">Could not load subdivisions</option>';
        }
        while ($row = mysql_fetch_assoc($result)) {
            $id = (int)$row['building_floor_id'];
            $name = gw_trim((string)$row['floor_no']);
            if ($name === '') $name = 'Subdivision #' . $id . ' (name missing)';
            $options .= '<option value="' . $id . '"' . ($id === (int)$selected_id ? ' selected' : '') . '>'
                . gw_htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</option>';
        }
        if ($unit_form && $options === '') $placeholder = 'No subdivisions available';
    }
    return '<option value="">' . $placeholder . '</option>' . $options;
}
