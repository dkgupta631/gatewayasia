<?php require_once __DIR__ . '/../../php_compat.php';
include('../../header.php');

if(isset($_POST['asset_name_id']) && $_POST['asset_name_id'] != '') {
    $asset_name_id = (int)$_POST['asset_name_id'];
    
    $result = mysql_query("SELECT asset_code FROM tbl_asset_type WHERE asset_type_id = '$asset_name_id'", $link);
    
    if($result && mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
        echo $row['asset_code'] ? $row['asset_code'] : '';
    } else {
        echo '';
    }
    
    mysql_close($link);
} else {
    echo '';
}
?>
