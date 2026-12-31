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
    $deal_id = $data->deal_id;

    $result = [];

    if (empty($deal_id)) {
        $msg = "Deal ID is required";
        echo api_json($result, $msg);
        die();
    }


    $sql = "
        SELECT 
            i.*,
            tbl_add_building_info.*,
            tbl_building_floor.*,
            tbl_add_floor.*,
            tbl_add_unit.*
        FROM 
            invoice i
        LEFT JOIN 
            tbl_add_building_info 
        ON 
            i.invoice_complex = tbl_add_building_info.bldid
        LEFT JOIN 
            tbl_building_floor 
        ON 
            i.invoice_sub_division = tbl_building_floor.building_floor_id
        LEFT JOIN 
            tbl_add_floor 
        ON 
            tbl_building_floor.floor_id = tbl_add_floor.fid
        LEFT JOIN 
            tbl_add_unit 
        ON 
            i.invoice_unit = tbl_add_unit.uid
        WHERE 
            i.deal_id = '$deal_id'
    ";

    $query = mysql_query($sql, $link);

    if (!$query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    $invoices = [];
    while ($invoiceData = mysql_fetch_assoc($query)) {

        $floor_id = $invoiceData['floor_id'];
        $floor_query = mysql_query("SELECT floor_no FROM tbl_add_floor WHERE fid = '$floor_id'", $link);
        $floor_data = mysql_fetch_assoc($floor_query);


        $unit_details = [
            'complex_name' => $invoiceData['name'], 
            'sub_division' => $floor_data['floor_no'] ? $floor_data['floor_no']: null,
            'unit_no' => $invoiceData['unit_no']  
        ];


        unset($invoiceData['name'], $invoiceData['unit_no'], $invoiceData['floor_id']);


        $invoices[] = [
            'invoice_data' => $invoiceData,
            'unit_info' => $unit_details
        ];
    }

    if (!empty($invoices)) {
        $msg = "Records fetched successfully";
        echo api_json($invoices, $msg);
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
