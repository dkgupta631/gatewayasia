<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$id=$_POST["val"];
$result = mysql_query("SELECT * FROM tbl_contract RIGHT JOIN tbl_call_checklist ON  tbl_contract.contract_id = tbl_call_checklist.renter_tbl_id WHERE contreact_ref_no='$id'",$link);
$allfloors=array();
gw_num($i)==1;
while($row = mysql_fetch_array($result)){
    //print_r($row['checklist_name']);
    if($row==""){
        $html.='<tr>';
        $html.='<td>No Data Found.</td>';
        $html.='</tr>';
    }else{
        if(gw_num($row["direct_deal"])==2){
            $type= "Lead";
            $style="style=background-color:orange; color:white ";
            $report="----";
        }else{
            $type="Deal";
            $style="style=background-color:green; color:white ";
            $report="View Report";
        };
        $agency= mysql_query("SELECT floor_no FROM tbl_add_agency WHERE fid =".$row['agency']);
        while($row1 = mysql_fetch_array($agency)){
            $agent=($row1["floor_no"]);
        }
        if($agent==null){
            $agent="Not Selected";
        }
        $html.='<tr>';
        $html.='<td>'.$i=gw_num($i)+1 .'</td>';
        if($row['checklist_hot_cold_warm']=='hot')
        {
            $html.='<td><span class="badge badge-pill badge-danger">Hot</span></td>';
        }elseif($row['checklist_hot_cold_warm']=='warm'){
            $html.='<td><span class="badge badge-pill badge-primary">Warm</span></td>';
        }elseif($row['checklist_hot_cold_warm']=='cold'){
            $html.='<td><span class="badge badge-pill badge-success">Cold</span></td>';
        }else{
            $html.='<td>----</td>'; 
        }
        $html.='<td>'.$row['checklist_salutation'].$row["checklist_name"].'</td>';
        $html.='<td>'.$row["checklist__email"].'</td>';
        $html.='<td>'.$row["checklist_contact_no"].'</td>';

        if($row['checklist_status']=='active'){
            $html.='<td>Active</td>';
        }else{
            $html.='<td>Inactive</td>';
        }
        
        if(gw_num($row["direct_deal"])==2){
            $html.='<td><a class="btn btn-warning">Lead</a></td>';
        }else{
            $html.='<td><a class="btn btn-success">Deal</a></td>';
        };
        if($row['contract_type']=='rental'){
            $html.='<td><a class="btn btn-success">Rental</a></td>';
        }else if($row['contract_type']=='deal'){
            $html.='<td><a class="btn btn-primary">Sale</a></td>';
        }else if($row['contract_type']=='hotel'){
            $html.='<td><a class="btn btn-warning">Hotel</a></td>';
        } else{
            $html.='<td><a class="btn btn-danger">----</a></td>';
        }
        $html.='<td><a class="btn btn-warning" data-toggle="tooltip" href="'.WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Documents" target="_blank">Documents</a>
        <a class="btn btn-primary" data-toggle="tooltip" href="'.WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id'].'" data-original-title="View Contract" target="_blank">View Contracts</a>
        <a class="btn btn-primary" data-toggle="tooltip" href="'. WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Invoices" target="_blank">Invoices</a>
        <a class="btn btn-success" data-toggle="tooltip" href="'.WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Receipts" target="_blank">Receipts</a>
        <a class="btn btn-danger" data-toggle="tooltip" href="'.WEB_URL.'invoice/folio_summary.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Folio Summary" target="_blank">Folio Summary</a>
        <a class="btn btn-danger" data-toggle="tooltip" href="'.WEB_URL.'invoice/item_summary.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Item Summary" target="_blank">Item Summary</a>
        <a class="btn btn-success" data-toggle="tooltip" href="'.WEB_URL.'setting/manage_message.php?con_id='.$row['contract_id'].'" data-original-title="Messages" target="_blank">Messages</a>
        </td>';
        $html.='</tr>';
    }
}

echo $html;

?>
