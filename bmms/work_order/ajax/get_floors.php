<?php require_once __DIR__ . '/../../../php_compat.php';
include('../../../config.php');

if (isset($_POST['complex_id'])) {
    $complex_id = intval($_POST['complex_id']);
    
    echo '<option value="">-- Select Floor --</option>';
    
    // Get floors - using the relationship from get_contract_details.php as reference
    $query = "SELECT DISTINCT f.fid, f.floor_no 
              FROM tbl_add_floor f 
              LEFT JOIN tbl_building_floor bf ON f.fid = bf.floor_id 
              LEFT JOIN tbl_add_building_info bi ON bf.building_id = bi.bldid 
              WHERE bi.bldid = '$complex_id' OR f.branch_id IS NULL
              ORDER BY f.floor_no ASC";
    
    $result = mysql_query($query, $link);
    
    if($result) {
        while($row = mysql_fetch_array($result)) {
            echo '<option value="' . $row['fid'] . '">' . gw_htmlspecialchars($row['floor_no']) . '</option>';
        }
    }
    
    // If no specific floors found, show all floors
    if(mysql_num_rows($result) == 0) {
        $query_all = "SELECT fid, floor_no FROM tbl_add_floor ORDER BY floor_no ASC";
        $result_all = mysql_query($query_all, $link);
        
        if($result_all) {
            while($row = mysql_fetch_array($result_all)) {
                echo '<option value="' . $row['fid'] . '">' . gw_htmlspecialchars($row['floor_no']) . '</option>';
            }
        }
    }
} else {
    echo '<option value="">-- Select Floor --</option>';
}
?>
