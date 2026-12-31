<?php require_once __DIR__ . '/../php_compat.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../config.php');
require_once __DIR__.'/invoice_split_helpers.php';

header('Content-Type: application/json; charset=UTF-8');
if (empty($_SESSION['objLogin'])) {
    http_response_code(401);
    echo json_encode(array('success' => false, 'message' => 'Your session has expired. Please sign in again.'));
    exit;
}

$invoiceId = isset($_POST['invoice_id']) ? (int)$_POST['invoice_id'] : 0;
$items = isset($_POST['items']) ? json_decode($_POST['items'], true) : null;
if (gw_num($invoiceId) <= 0 || !is_array($items)) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Invalid invoice split data.'));
    exit;
}
if (gw_count($items) < 1 || gw_count($items) > 500) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Add at least one split line item.'));
    exit;
}

$invoiceResult = mysql_query("SELECT invoice_id FROM invoice WHERE invoice_id='$invoiceId' LIMIT 1", $link);
if (!$invoiceResult || mysql_num_rows($invoiceResult) === 0) {
    http_response_code(404);
    echo json_encode(array('success' => false, 'message' => 'Invoice not found.'));
    exit;
}
$cleanItems = array();
$legacyItems = array();
foreach ($items as $index => $item) {
    $unit = isset($item['unit_no']) ? gw_trim((string)$item['unit_no']) : '';
    $name = isset($item['item_name']) ? gw_trim((string)$item['item_name']) : '';
    $quantity = isset($item['quantity']) ? gw_round((float)$item['quantity'], 2) : 0;
    $rate = isset($item['unit_rate']) ? gw_round((float)$item['unit_rate'], 2) : -1;
    if ($unit === '' || $name === '' || gw_num($quantity) <= 0 || gw_num($rate) < 0) {
        http_response_code(400);
        echo json_encode(array('success' => false, 'message' => 'Complete the unit, item, quantity and unit rate on line '.(gw_num($index) + 1).'.'));
        exit;
    }
    $cleanItem = array(
        'unit' => mysql_real_escape_string($unit, $link),
        'name' => mysql_real_escape_string($name, $link),
        'quantity' => gw_number_format($quantity, 2, '.', ''),
        'rate' => gw_number_format($rate, 2, '.', ''),
        'total' => gw_number_format(gw_round(gw_num($quantity) * gw_num($rate), 2), 2, '.', '')
    );
    $cleanItems[] = $cleanItem;
    $legacyItems[] = array(
        'unit' => $unit,
        'item' => $name,
        'quantity' => $quantity,
        'rate_cents' => (int)gw_round(gw_num($rate) * 100),
        'total_cents' => (int)gw_round(gw_num($quantity) * gw_num($rate) * 100)
    );
}

mysql_query('START TRANSACTION', $link);
$columnResult = mysql_query("SHOW COLUMNS FROM invoice LIKE 'invoice_split_items'", $link);
if (!$columnResult || mysql_num_rows($columnResult) === 0) {
    mysql_query("ALTER TABLE invoice ADD invoice_split_items TEXT NULL", $link);
}
$json = mysql_real_escape_string(json_encode($legacyItems), $link);
$ok = mysql_query("UPDATE invoice SET invoice_split_items='$json' WHERE invoice_id='$invoiceId' LIMIT 1", $link);

if (!$ok) {
    mysql_query('ROLLBACK', $link);
    error_log('Invoice split save failed for invoice '.$invoiceId.': '.mysql_error($link));
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => 'Unable to save the invoice split. Existing split lines were kept.'));
    exit;
}
mysql_query('COMMIT', $link);

if (gateway_invoice_split_ensure_table($link)) {
    $mirrorOk = mysql_query("DELETE FROM invoice_split_items WHERE invoice_id='$invoiceId'", $link);
    if ($mirrorOk) {
        foreach ($cleanItems as $item) {
            $sql = "INSERT INTO invoice_split_items (invoice_id,unit_no,item_name,quantity,unit_rate,total_amount)
                VALUES ('$invoiceId','".$item['unit']."','".$item['name']."','".$item['quantity']."','".$item['rate']."','".$item['total']."')";
            if (!mysql_query($sql, $link)) {
                error_log('Invoice split table mirror failed for invoice '.$invoiceId.': '.mysql_error($link));
                break;
            }
        }
    }
}

$data = gateway_invoice_split_data($invoiceId, $link);
$choices = gateway_invoice_split_choices($invoiceId, $link);
$data['unit_options'] = $choices['units'];
$data['item_options'] = $choices['items'];
echo json_encode(array('success' => true, 'message' => 'Invoice split saved.', 'data' => $data));
