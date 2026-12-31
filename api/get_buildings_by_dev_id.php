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

    if (!isset($_GET['developer_id'])) {
        echo json_encode(["message" => "Developer ID is required."]);
        exit();
    }

    $developer_id = intval($_GET['developer_id']);
    
    $query = "SELECT bldid, name, ownername FROM tbl_add_building_info WHERE developer_id = '$developer_id'";
    $result = mysql_query($query, $link);

    if (!$result) {
        echo json_encode(["message" => "Database query failed: " . mysql_error($link)]);
        exit();
    }

    $buildings = [];
    while ($row = mysql_fetch_assoc($result)) {
        $buildings[] = [
            'bldid' => $row['bldid'],
            'name' => $row['name'],
            'ownername' => $row['ownername'],
        ];
    }

    if (gw_count($buildings) > 0) {
        echo json_encode($buildings);
    } else {
        echo json_encode(["message" => "No buildings found for this developer."]);
    }
} else {
    echo json_encode(["message" => "Invalid request method."]);
}
?>
