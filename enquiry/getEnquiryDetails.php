<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

if(isset($_POST['enquiry_id']) && $_POST['enquiry_id'] != '') {
    $enquiry_id = $_POST['enquiry_id'];
    $result = mysql_query("SELECT `date_time`, `location`, `category_id` FROM `enquiry` WHERE `eid` = '" . $enquiry_id . "'", $link);
    
    if (!$result) {
        die('Invalid query: ' . mysql_error());
    }

    $response = array();
    if($row = mysql_fetch_assoc($result)) {
        $response['date_time'] = $row['date_time'];
        $response['location'] = $row['location'];
        $response['category_id'] = $row['category_id'];
    }
    echo json_encode($response);
}
?>
