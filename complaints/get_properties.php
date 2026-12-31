<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

if (isset($_POST['developer_id']) && gw_is_numeric($_POST['developer_id'])) {
    $loogedid = intval($_POST['developer_id']); 
    $building_ids = [];
    

    $getcomplex = mysql_query("
        SELECT tbl_add_building_info.bldid 
        FROM tbl_add_building_info 
        LEFT JOIN tbl_add_admin 
        ON tbl_add_admin.aid = tbl_add_building_info.ownername 
        WHERE tbl_add_building_info.bldid IS NOT NULL 
        AND FIND_IN_SET('".$loogedid."', tbl_add_admin.assign_complex) > 0
    ", $link);

    while ($row = mysql_fetch_assoc($getcomplex)) {
        $building_ids[] = $row['bldid'];
    }

    if (!empty($building_ids)) {
        $properties = "<option value=''>Select Property</option>";
        
        $building_list_query = "SELECT bldid, name FROM tbl_add_building_info WHERE bldid IN (" . gw_implode(',', $building_ids) . ")";
        $result = mysql_query($building_list_query, $link);

        while ($row = mysql_fetch_assoc($result)) {
            $properties .= "<option value='" . $row['bldid'] . "'>" . $row['name'] . "</option>";
        }

        echo $properties;
    } else {

        echo "<option value=''>No buildings available</option>";
    }
}
?>
