<?php require_once __DIR__ . '/../../../php_compat.php';
include('../../../config.php');

if (isset($_POST['floor_id']) && isset($_POST['complex_id'])) {
    $floor_id = intval($_POST['floor_id']);
    $complex_id = intval($_POST['complex_id']);
    
    echo '<option value="">-- Select Unit --</option>';
    
    // Get units based on floor and building relationship
    $query = "SELECT DISTINCT u.uid, u.unit_no 
              FROM tbl_add_unit u 
              LEFT JOIN tbl_building_floor bf ON u.building_floor_id = bf.building_floor_id 
              WHERE bf.floor_id = '$floor_id' AND bf.building_id = '$complex_id'
              ORDER BY u.unit_no ASC";
    
    $result = mysql_query($query, $link);
    
    if($result && mysql_num_rows($result) > 0) {
        while($row = mysql_fetch_array($result)) {
            echo '<option value="' . $row['uid'] . '">' . gw_htmlspecialchars($row['unit_no']) . '</option>';
        }
    } else {
        // Fallback: get units by building_id if the above relationship doesn't work
        $query_fallback = "SELECT uid, unit_no 
                          FROM tbl_add_unit 
                          WHERE building_id = '$complex_id'
                          ORDER BY unit_no ASC";
        
        $result_fallback = mysql_query($query_fallback, $link);
        
        if($result_fallback) {
            while($row = mysql_fetch_array($result_fallback)) {
                echo '<option value="' . $row['uid'] . '">' . gw_htmlspecialchars($row['unit_no']) . '</option>';
            }
        }
    }
} else {
    echo '<option value="">-- Select Unit --</option>';
}
?>
