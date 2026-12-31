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

$invoiceId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (gw_num($invoiceId) <= 0) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Invalid invoice.'));
    exit;
}

$data = gateway_invoice_split_data($invoiceId, $link);
if (!$data) {
    http_response_code(404);
    echo json_encode(array('success' => false, 'message' => 'Invoice not found.'));
    exit;
}

$choices = gateway_invoice_split_choices($invoiceId, $link);
$data['unit_options'] = $choices['units'];
$data['item_options'] = $choices['items'];

echo json_encode(array('success' => true, 'data' => $data));

