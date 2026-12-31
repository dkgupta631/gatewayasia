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

    if (!isset($_GET['floor_id'])) {
        echo json_encode(["message" => "Floor ID is required."]);
        exit();
    }

    $floor_id = intval($_GET['floor_id']);
    
    $query = "
        SELECT 
            tbl_add_unit.uid as unit_id, 
            tbl_add_unit.unit_no 
        FROM 
            tbl_add_unit 
        WHERE 
            tbl_add_unit.floor_id = '$floor_id'";
    
    $result = mysql_query($query, $link);

    if (!$result) {
        echo json_encode(["message" => "Database query failed: " . mysql_error($link)]);
        exit();
    }

    $units = [];
    while ($row = mysql_fetch_assoc($result)) {
        $units[] = [
            'unit_id' => $row['unit_id'],
            'unit_no' => $row['unit_no']
        ];
    }

    if (gw_count($units) > 0) {
        echo json_encode($units);
    } else {
        echo json_encode(["message" => "No units found for this floor."]);
    }
} else {
    echo json_encode(["message" => "Invalid request method."]);
}
?>
