<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}
$result = mysql_query("SELECT DISTINCT a.*,b.floor_no,b.fid FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.checklist_status='suspended' AND a.direct_deal=2".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry.$con_notification_sts." and $_g_cmplx_qry order by a.call_checklist_id DESC",$link);
$allfloors=array();
gw_num($i)==1;
while($row = mysql_fetch_array($result)){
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

    $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit as u on u.uid=a.history_unit WHERE a.checklist_forin_id = ".$row['call_checklist_id']);
    $row_history = mysql_fetch_array($result_history);

    $row_contract= array();
    if($row_history) {
        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                            
        while( $row_contract = mysql_fetch_array($result_contract)){
            $con_type = $row_contract["contract_type"];
        }
                                
    }

    $html.='<tr>';
    $html.='<td>'.$i=gw_num($i)+1 .'</td>';
    if($row['checklist_hot_cold_warm']=='hot'){
        $html.='<td><span class="badge badge-pill badge-danger">Hot</span></td>';
    }elseif($row['checklist_hot_cold_warm']=='warm'){
        $html.='<td><span class="badge badge-pill badge-primary">Warm</span></td>';
    }elseif($row['checklist_hot_cold_warm']=='cold'){
        $html.='<td><span class="badge badge-pill badge-success">Cold</span></td>';
    }else{
        $html.='<td>----</td>'; 
    }
    $html.='<td>'.$row['checklist_salutation']." ".$row["checklist_name"].'</td>';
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

    if($con_type=="rental"){
        $html.='<td><a class="btn btn-success">Rental</a></td>';
    }else if($con_type=="deal"){
        $html.='<td><a class="btn btn-primary">Sale</a></td>';
    }else if($con_type=="hotel"){
        $html.='<td><a class="btn btn-warning">Hotel</a></td>';
    }else{
        $html.='<td><a class="btn btn-danger">----</a></td>';
    }
    
    $html.='<td><a class="btn btn-warning" data-toggle="tooltip" href="'.WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Documents" target="_blank">Documents</a>
    <a class="btn btn-primary" data-toggle="tooltip" href="'.WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id'].'" data-original-title="View Contract" target="_blank">View Contracts</a>
    <a class="btn btn-primary" data-toggle="tooltip" href="'. WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Invoices" target="_blank">Invoices</a>
    <a class="btn btn-success" data-toggle="tooltip" href="'.WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Receipts" target="_blank">Receipts</a>
    <a class="btn btn-danger" data-toggle="tooltip" href="'.WEB_URL.'invoice/folio_summary.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Folio Summary" target="_blank">Folio Summary</a>
    <a class="btn btn-danger" data-toggle="tooltip" href="'.WEB_URL.'invoice/item_summary.php?lead_id='.$row['call_checklist_id'].'" data-original-title="Item Summary" target="_blank">Item Summary</a>
    <a class="btn btn-success" data-toggle="tooltip" href="'.WEB_URL.'setting/manage_message.php?con_id='.$row_contract['contract_id'].'" data-original-title="Messages" target="_blank">Messages</a>
    </td>';
    $html.='</tr>';
}
echo $html;


?>
