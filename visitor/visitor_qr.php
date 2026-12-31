<?php require_once __DIR__ . '/../php_compat.php';
session_start();
include('../config.php');

if (!isset($_SESSION['objLogin'])) {
    http_response_code(403);
    exit;
}

$visitor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = (int)$_SESSION['objLogin']['user_id'];
if (gw_num($visitor_id) <= 0) {
    http_response_code(404);
    exit;
}

$visitor_query = mysql_query("SELECT vid, pass_no, name, indate, intime, outdate, outtime FROM tbl_visitor WHERE vid = $visitor_id AND user_id = $user_id", $link);
$visitor = mysql_fetch_array($visitor_query);
if (!$visitor) {
    http_response_code(404);
    exit;
}

$qr_payload = json_encode(array(
    'pass_no' => $visitor['pass_no'],
    'visitor_name' => $visitor['name'],
    'check_in' => gw_trim($visitor['indate'] . ' ' . $visitor['intime']),
    'check_out' => gw_trim($visitor['outdate'] . ' ' . $visitor['outtime'])
));

require_once('../qr_code/qrlib.php');
header('Content-Type: image/png');
header('Cache-Control: private, max-age=300');
QRcode::png($qr_payload, false, QR_ECLEVEL_M, 5, 2);
exit;
