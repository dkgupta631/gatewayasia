<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
//echo "<pre>POST==";print_r($_POST);
//die('@@@');


if( $_POST['auto_invoice_id'] !="")
{
    
	$sqlx= "DELETE FROM `contract_invoice` WHERE auto_invoice_id = '".$_POST['auto_invoice_id']."'  ";
    $res = mysql_query($sqlx,$link); 
    $result = array();
    if($res){
        $result['result'] = "success"; //success
        
    } else {
        $result['result'] = "fail"; //fail
    }
    echo json_encode($result);
    die();
}
?>
