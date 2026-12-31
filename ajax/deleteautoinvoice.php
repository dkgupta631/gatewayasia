<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
//echo "<pre>POST==";print_r($_POST);
//die('@@@');


if( $_POST['contractid'] !="")
{
    
    	$sqlx= "DELETE FROM `contract_invoice` WHERE contract_id = '".$_POST['contractid']."' and auto_invoice_id = '".$_POST['paymentcheck']."'  ";
	    $res = mysql_query($sqlx,$link); 
	    
	    
	    if($res){
	        //Check contract id Record is exist in contract_invoice table or not
            $recordExist = "SELECT count(auto_invoice_id) as TotalInvoice,sum(total)  as total_contract_value_final
            FROM contract_invoice 
            where contract_id='".$_POST['contractid']."'";
            $result = mysql_query($recordExist,$link);
            $row = mysql_fetch_array($result);
            
            /*echo "<pre>result=";print_r($row['TotalInvoice']);
            echo "<pre>result=";print_r($row['total']);die;*/
            if(gw_num($row['TotalInvoice']) >0 )
            {
                $sql_upd = "UPDATE 
                    `contract_invoice_total` 
                    set 
                    total_contract_value = '".$row['total_contract_value_final']."', 
                    total_invoice = '0', 
                    total_oustanding = '".$row['total_contract_value_final']."' 
                where 
                    contract_id = '".$_POST['contractid']."'  ";
        		mysql_query($sql_upd,$link);
            } 
            else 
            {
                $sqlx11= "DELETE FROM `contract_invoice_total` WHERE contract_id = '".$_POST['contractid']."'   ";
	            $res11 = mysql_query($sqlx11,$link); 
            }
	    }
   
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
