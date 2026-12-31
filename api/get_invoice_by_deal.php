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
        invoice.*,
        tbl_add_building_info.name as complex,
        tbl_add_floor.floor_no as sub_division,
        tbl_add_unit.unit_no as unit_number
    FROM 
        invoice
    LEFT JOIN 
        tbl_add_building_info 
    ON 
        invoice.invoice_complex = tbl_add_building_info.bldid
    LEFT JOIN 
        tbl_building_floor 
    ON 
        invoice.invoice_sub_division = tbl_building_floor.building_floor_id
    LEFT JOIN 
        tbl_add_floor 
    ON 
        tbl_building_floor.floor_id = tbl_add_floor.fid
    LEFT JOIN 
        tbl_add_unit 
    ON 
        invoice.invoice_unit = tbl_add_unit.uid
    WHERE 
        invoice.deal_id = '$deal_id'
", $link);

$invoices = [];
while ($invoice = mysql_fetch_assoc($query)) {
    $invoices[$invoice['invoice_id']] = $invoice;
    $invoices[$invoice['invoice_id']]['items'] = [];
}

if (!empty($invoices)) {
    $invoiceIds = gw_implode(',', gw_array_keys($invoices));
    
    $detailsQuery = mysql_query("
        SELECT 
            invoice_details.*
        FROM 
            invoice_details
        WHERE 
            invoice_details.invoice_id IN ($invoiceIds)
    ", $link);

    while ($detail = mysql_fetch_assoc($detailsQuery)) {
        $invoices[$detail['invoice_id']]['items'][] = $detail;
    }
}

$result = gw_array_values($invoices);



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
