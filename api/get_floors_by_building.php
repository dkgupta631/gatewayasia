<?php require_once __DIR__ . '/../php_compat.php';
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    if (!isset($_GET['building_id'])) {
        echo json_encode(["message" => "Building ID is required."]);
        exit();
    }

    $building_id = intval($_GET['building_id']);
    
    $query = "
        SELECT 
            tbl_add_floor.fid as floor_id, 
            tbl_add_floor.floor_no 
        FROM 
            tbl_building_floor
        LEFT JOIN 
            tbl_add_floor 
        ON 
            tbl_building_floor.floor_id = tbl_add_floor.fid
        WHERE 
            tbl_building_floor.building_id = '$building_id'";
    
    $result = mysql_query($query, $link);

    if (!$result) {
        echo json_encode(["message" => "Database query failed: " . mysql_error($link)]);
        exit();
    }

    $floors = [];
    while ($row = mysql_fetch_assoc($result)) {
        $floors[] = [
            'floor_id' => $row['floor_id'],
            'floor_no' => $row['floor_no']
        ];
    }

    if (gw_count($floors) > 0) {
        echo json_encode($floors);
    } else {
        echo json_encode(["message" => "No floors found for this building."]);
    }
} else {
    echo json_encode(["message" => "Invalid request method."]);
}
?>
