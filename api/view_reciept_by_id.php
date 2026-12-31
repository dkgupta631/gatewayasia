<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    $id = $data->receipt_id;

    if (empty($id)) {
        $msg = "Receipt ID is required";
        echo api_json([], $msg);
        die();
    }

    $result = mysql_query("
        SELECT 
            a.*, 
            tbl_add_building_info.name as complex, 
            tbl_add_floor.floor_no as flr_no, 
            tbl_add_unit.unit_no 
        FROM 
            receipt a 
        LEFT JOIN 
            tbl_add_unit ON tbl_add_unit.uid = a.receipt_unit 
        LEFT JOIN 
            tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id 
        LEFT JOIN 
            tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
        LEFT JOIN 
            tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id 
        WHERE 
            a.receipt_id = '$id'
    ", $link);

    $receipt_data = mysql_fetch_assoc($result);

    if (!$receipt_data) {
        echo api_json([], 'No data found');
        die();
    }

    $receipt_items = [];
    $receipt_items_query = mysql_query("
        SELECT * FROM receipt_details WHERE receipt_id = '$id'
    ", $link);

    while ($item = mysql_fetch_assoc($receipt_items_query)) {
        $receipt_items[] = $item;
    }

    $invoice_data = [];
    if (!empty($receipt_items)) {
        $invoice_id = $receipt_items[0]['invoice_id'];
        $invoice_query = mysql_query("
            SELECT * FROM invoice WHERE invoice_id = '$invoice_id'
        ", $link);
        
        $invoice_data = mysql_fetch_assoc($invoice_query);
    }


    $invoice_items = [];
    if (!empty($invoice_data)) {
        $invoice_id = $invoice_data['invoice_id'];
        $invoice_items_query = mysql_query("
            SELECT * FROM invoice_details WHERE invoice_id = '$invoice_id'
        ", $link);

        while ($invoice_item = mysql_fetch_assoc($invoice_items_query)) {

            switch ($invoice_item['invoice_item_type']) {
                case 'Utility':
                    $utility_item_id = $invoice_item['invoice_item'];
                    $utility_sql = "SELECT utility_master_name FROM tbl_utility_master WHERE utility_master_id = '$utility_item_id'";
                    $utility_query = mysql_query($utility_sql, $link);
                    if ($utility_row = mysql_fetch_assoc($utility_query)) {
                        $invoice_item['item_name'] = $utility_row['utility_master_name'];
                    }
                    break;

                case 'Payment':
                    $payment_type_id = $invoice_item['invoice_item'];
                    $payment_sql = "SELECT type_name FROM tbl_payment_types WHERE payment_type_id = '$payment_type_id'";
                    $payment_query = mysql_query($payment_sql, $link);
                    if ($payment_row = mysql_fetch_assoc($payment_query)) {
                        $invoice_item['item_name'] = $payment_row['type_name'];
                    }
                    break;

                case 'Laundry':
                    $laundry_item_id = $invoice_item['invoice_item'];
                    $laundry_sql = "SELECT ldy_itm_name FROM ldy_items_table WHERE ldy_itm_id = '$laundry_item_id'";
                    $laundry_query = mysql_query($laundry_sql, $link);
                    if ($laundry_row = mysql_fetch_assoc($laundry_query)) {
                        $invoice_item['item_name'] = $laundry_row['ldy_itm_name'];
                    }
                    break;

                default:
                    $invoice_item['item_name'] = 'Unknown';
                    break;
            }
            $invoice_items[] = $invoice_item;
        }
    }

    $response = [
        'receipt' => $receipt_data,
        'receipt_items' => $receipt_items,
        'invoice' => $invoice_data,
        'invoice_items' => $invoice_items
    ];

    echo api_json($response, 'Records fetched successfully');
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
