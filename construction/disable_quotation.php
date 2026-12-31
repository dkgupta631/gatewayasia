<?php require_once __DIR__ . '/../php_compat.php';
    include('../config.php');

    $id=$_POST["id"];
    $sqlupdate="UPDATE project_quotations_table SET quotation_status = 2 WHERE pro_quot_id='$id'";
       
    $query= mysql_query($sqlupdate,$link);
    if($query) {
        echo 200;
            exit;
    } else {
        echo 400;
    }
   


?>