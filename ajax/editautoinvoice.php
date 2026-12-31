<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
//echo "<pre>POST==";print_r($_POST);
//die('@@@');

/*POST==Array
(
    [contract_id] => CON/2023-145
    [invoice_date] => 2023-12-16
    [invoice_due_date] => 2023-12-16
    [item_date] => 2023-12-16
    [item_type] => Utility
    [invoice_item] => 1
    [notesforpayment] => 
    [units] => 
    [rate] => 
    [total] => 
    [yes_no] => Yes
    [invoice_no] => 
    [contractid] => 498
    [total_contract_value] => 010000.00
    [total_invoice] => 0
    [total_oustanding] => 010000.00
)*/

if( $_POST['contractid'] !="")
{
    $us_item_sql = "INSERT INTO `contract_invoice`
    (
        contract_id,
        
        contract_id_line,
        
        invoice_date,
        invoice_due_date,
        item_date,
        
        item_type,
        item,
        description,
        
        units,
        rate,
        total,
        
        yes_no,	
        invoice_no,
        clone_day
    ) 
    VALUES (
        '".$_POST['contractid']."',
        
        '".$_POST['contract_id']."',
        
        '".$_POST['invoice_date']."',
        '".$_POST['invoice_due_date']."',
        '".$_POST['item_date']."',
        
        '".$_POST['item_type']."',
        '".$_POST['invoice_item']."',
        '".$_POST['notesforpayment']."',
        
        '".$_POST['units']."',
        '".$_POST['rate']."',
        '".$_POST['total']."',
        
        '".$_POST['yes_no']."',
        '".$_POST['invoice_no']."',
        '".$_POST['invoice_day']."'
    )";
    $result_usitm_qry=mysql_query($us_item_sql,$link);
    
    
    //Check contract id Record is exist in total table or not
    $recordExist = "SELECT count(contract_invoice_total_id) as TotalContractCount FROM contract_invoice_total where contract_id='".$_POST['contractid']."'";
    $result = mysql_query($recordExist,$link);
    $row = mysql_fetch_array($result);
    //echo "<pre>result=";print_r($row['TotalContractCount']);die;
    if(gw_num($row['TotalContractCount']) >0 )
    {
        $sql_upd = "UPDATE 
            `contract_invoice_total` 
            set 
            total_contract_value = '".$_POST['total_contract_value']."', 
            total_invoice = '".$_POST['total_invoice']."', 
            total_oustanding = '".$_POST['total_oustanding']."' 
        where 
            contract_id = '".$_POST['contractid']."'  ";
		mysql_query($sql_upd,$link);
    } 
    else 
    {
        $ins_query = "INSERT INTO `contract_invoice_total`
        (
            contract_id,
            total_contract_value,
            total_invoice,
            total_oustanding
        ) 
        VALUES (
            '".$_POST['contractid']."',
             '".$_POST['total_contract_value']."',
            '".$_POST['total_invoice']."',
            '".$_POST['total_oustanding']."'
        )";
    
        mysql_query($ins_query,$link);
    }
    $result = array();
    if($result_usitm_qry){
        $result['result'] = "success"; //success
        
    } else {
        $result['result'] = "fail"; //fail
    }
    echo json_encode($result);
    die();
}
?>
