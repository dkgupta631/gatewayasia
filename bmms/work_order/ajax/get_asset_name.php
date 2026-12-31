<?php require_once __DIR__ . '/../../../php_compat.php';
include('../../../config.php');

header('Content-Type: application/json');

if (isset($_POST['asset_id'])) {
    $asset_id = intval($_POST['asset_id']);
    
    $query = "SELECT asset_type FROM bmms_asset_type WHERE asset_type_id = '$asset_id' AND status = 1";
    $result = mysql_query($query, $link);
    
    if ($row = mysql_fetch_assoc($result)) {
        $response = [
            'success' => true,
            'asset_name' => $row['asset_type']
        ];
    } else {
        $response = [
            'success' => false,
            'asset_name' => '',
            'message' => 'Asset not found'
        ];
    }
    
    echo json_encode($response);
} else {
    echo json_encode([
        'success' => false,
        'asset_name' => '',
        'message' => 'Asset ID not provided'
    ]);
}
?>
