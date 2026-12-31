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

    // Decode the JSON data from the raw POST request body
    $data = json_decode(file_get_contents("php://input"));
    $deal_id = $data->deal_id;

    $result = [];

    if (empty($deal_id)) {
        $msg = "Deal ID is required";
        echo api_json($result, $msg);
        die();
    }

   $query = mysql_query("
    SELECT 
        receipt.*,
        tbl_add_building_info.name as complex,
        tbl_add_floor.floor_no as sub_division,
        tbl_add_unit.unit_no as unit_number,
        invoice.invoice_no as invoice_number
    FROM 
        receipt
    LEFT JOIN 
        tbl_add_building_info 
    ON 
        receipt.receipt_complex = tbl_add_building_info.bldid
    LEFT JOIN 
        tbl_building_floor 
    ON 
        receipt.receipt_sub_division = tbl_building_floor.building_floor_id
    LEFT JOIN 
        tbl_add_floor 
    ON 
        tbl_building_floor.floor_id = tbl_add_floor.fid
    LEFT JOIN 
        tbl_add_unit 
    ON 
        receipt.receipt_unit = tbl_add_unit.uid
    LEFT JOIN 
        invoice
    ON 
        receipt.invoice_no = invoice.invoice_id
    WHERE 
        receipt.deal_id = '$deal_id'
", $link);



    if (!$query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    while ($row = mysql_fetch_assoc($query)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        $msg = "Records fetched successfully";
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "No records found";
        echo api_json($result, $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json($result, $msg);
    die();
}
?>
