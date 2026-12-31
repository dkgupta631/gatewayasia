<?php require_once __DIR__ . '/../../php_compat.php';
include('../../config.php');

header('Content-Type: application/json');

if (!isset($_POST['asset_type_id']) || empty($_POST['asset_type_id'])) {
    echo json_encode(['success' => false, 'message' => 'Asset type ID is required']);
    exit;
}

$asset_type_id = (int)$_POST['asset_type_id'];

try {
  
    $query = "SELECT asset_type_id as id, asset_type as name FROM bmms_asset_type WHERE asset_type_code = '$asset_type_id' ORDER BY asset_type ASC";
    $result = mysql_query($query, $link);

    if (!$result) {

        echo json_encode(['success' => false, 'message' => 'Database error: ' . $error_message, 'query' => $query]);
        exit;
    }

    $assets = array();
    while ($row = mysql_fetch_array($result)) {
        $assets[] = array(
            'id' => $row['id'],
            'name' => $row['name']
        );
    }
    mysql_free_result($result);

    echo json_encode(['success' => true, 'assets' => $assets, 'count' => gw_count($assets)]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error loading assets: ' . $e->getMessage()]);
}
?>
