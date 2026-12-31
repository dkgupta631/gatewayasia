<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);
    $sql = "UPDATE advertisements SET status = '$status' WHERE ad_id = '$id'";
    if(mysql_query($sql, $link)){
        header("Location: index.php?m=up");
        die();
    }
    else{
        die('Something went wrong');
    }
    
}
?>
