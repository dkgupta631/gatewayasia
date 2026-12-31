<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $developer_id = $data->developer_id;
    
    $result = [];

    if (empty($developer_id)) {
        $msg = "Developer ID is required";
        echo api_json($result, $msg);
        die();
    }

    $sql = mysql_query("
    SELECT 
        ad.ad_id, 
        ad.advertisement_title, 
        ad.start_date, 
        ad.end_date, 
        ad.website_url, 
        ad.status, 
        ad.image_path, 
        dev.name as developer_name
    FROM 
        advertisements ad
    LEFT JOIN 
        tbl_add_admin dev 
    ON 
        ad.developer_id = dev.aid
    WHERE 
        ad.developer_id = '$developer_id'
    ", $link);

    if (!$sql) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    while ($row = mysql_fetch_assoc($sql)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        $msg = "Advertisements fetched successfully";
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "No advertisements found";
        echo api_json($result, $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json($result, $msg);
    die();
}
?>
