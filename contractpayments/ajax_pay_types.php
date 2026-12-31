<?php require_once __DIR__ . '/../php_compat.php';


include('../config.php');

session_start();

$error = 0;

if(isset($_POST['type']) && $_POST['type'] == "set_show_report") {
    if((isset($_POST['payment_type_id']) && $_POST['payment_type_id']) && (isset($_POST['show']) && $_POST['show'])) {
        $sql_update="UPDATE `tbl_payment_types` set show_report = '$_POST[show]' where payment_type_id= '" . (int)$_POST['payment_type_id'] . "'"; 
        if(mysql_query($sql_update, $link)) {
            echo $error = 1; die();
        }
    }
}

echo $error;die();

?>