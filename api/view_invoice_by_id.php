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
    $invoice_id = $data->invoice_id;

    if (empty($invoice_id)) {
        $msg = "Invoice ID is required";
        echo api_json([], $msg);
        die();
    }

    $invoice_sql = "SELECT i.*, 
                    tbl_add_building_info.name AS complex_name,
                    tbl_add_floor.floor_no AS sub_division_name,
                    tbl_add_unit.unit_no AS unit_name
                    FROM invoice i
                    LEFT JOIN tbl_add_building_info ON i.invoice_complex = tbl_add_building_info.bldid
                    LEFT JOIN tbl_building_floor ON i.invoice_sub_division = tbl_building_floor.building_floor_id
                    LEFT JOIN tbl_add_floor ON tbl_building_floor.floor_id = tbl_add_floor.fid
                    LEFT JOIN tbl_add_unit ON i.invoice_unit = tbl_add_unit.uid
                    WHERE i.invoice_id = '$invoice_id'";

    $invoice_query = mysql_query($invoice_sql, $link);

    if (!$invoice_query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json([], $msg);
        die();
    }

    $invoice_details_sql = "SELECT * FROM invoice_details WHERE invoice_id = '$invoice_id'";
    $invoice_details_query = mysql_query($invoice_details_sql, $link);

    if (!$invoice_details_query) {
        $msg = "Failed to fetch invoice details: " . mysql_error($link);
        echo api_json([], $msg);
        die();
    }

    $invoice_data = mysql_fetch_assoc($invoice_query);
    $invoice_details = [];

    while ($detail_row = mysql_fetch_assoc($invoice_details_query)) {

        switch ($detail_row['invoice_item_type']) {
            case 'Utility':
                $utility_item_id = $detail_row['invoice_item'];
                $utility_sql = "SELECT utility_master_name FROM tbl_utility_master WHERE utility_master_id = '$utility_item_id'";
                $utility_query = mysql_query($utility_sql, $link);
                if ($utility_row = mysql_fetch_assoc($utility_query)) {
                    $detail_row['invoice_item'] = $utility_row['utility_master_name'];
                }
                break;

            case 'Payment':
                $payment_type_id = $detail_row['invoice_item'];
                $payment_sql = "SELECT type_name FROM tbl_payment_types WHERE payment_type_id = '$payment_type_id'";
                $payment_query = mysql_query($payment_sql, $link);
                if ($payment_row = mysql_fetch_assoc($payment_query)) {
                    $detail_row['invoice_item'] = $payment_row['type_name'];
                }
                break;

            case 'Laundry':
                $laundry_item_id = $detail_row['invoice_item'];
                $laundry_sql = "SELECT ldy_itm_name FROM ldy_items_table WHERE ldy_itm_id = '$laundry_item_id'";
                $laundry_query = mysql_query($laundry_sql, $link);
                if ($laundry_row = mysql_fetch_assoc($laundry_query)) {
                    $detail_row['invoice_item'] = $laundry_row['ldy_itm_name'];
                }
                break;

            default:
                break;
        }

        $invoice_details[] = $detail_row;
    }

    $invoice_data['invoice_details'] = $invoice_details;

    if (!empty($invoice_data)) {
        $msg = "Records fetched successfully";
        echo api_json($invoice_data, $msg);
        die();
    } else {
        $msg = "No records found";
        echo api_json([], $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json([], $msg);
    die();
}
?>
