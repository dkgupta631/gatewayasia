<?php require_once __DIR__ . '/../../php_compat.php';
include('../../config.php');

if (isset($_POST['complex_id'])) {
    $complex_id = intval($_POST['complex_id']);  
    $query = "
        SELECT f.building_floor_id, g.floor_no 
        FROM tbl_building_floor f
        INNER JOIN tbl_add_floor g ON g.fid = f.floor_id
        WHERE f.building_id = $complex_id
        ORDER BY g.floor_no ASC";

    $result = mysql_query($query, $link);
    

    $subdivisions = [];
    while ($row = mysql_fetch_assoc($result)) {
        $subdivisions[] = ['id' => $row['building_floor_id'], 'name' => $row['floor_no']];
    }

    echo json_encode($subdivisions);
}
?>
