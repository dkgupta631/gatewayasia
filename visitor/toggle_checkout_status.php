<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

if (isset($_POST['vid']) && isset($_POST['status'])) {
    $vid = (int)$_POST['vid'];
    $new_status = mysql_real_escape_string($_POST['status']);

    $query = "UPDATE tbl_visitor SET check_out_status = '$new_status' WHERE vid = $vid";
    if (mysql_query($query, $link)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    mysql_close($link);
} else {
    echo json_encode(['success' => false]);
}
?>
