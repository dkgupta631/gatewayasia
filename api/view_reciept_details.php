<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");



$data = json_decode(file_get_contents("php://input"));
$id = $data->receipt_id;

if(empty($id)){
    $msg = "id is required ";
    echo api_json([],$msg);
    die();
 }
 
    $his_ststs = ['confirmed', 'reserved'];
    $his_ststs = gw_implode("','", $his_ststs);
 
 if($id){
     
  $resulting = mysql_query("SELECT * FROM receipt WHERE receipt_id='$id'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $lead_id=$rowcheck['lead_id'];
  $receipt_id=$rowcheck['receipt_id'];
  $invoice_developer=$rowcheck['invoice_developer'];
  
  $receipt_data = $rowcheck;
  
  
  
  
  
    $result_invids = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id=".$lead_id);
    $row_invids = mysql_fetch_array($result_invids);
    if($row_invids) {
        $result_biller = mysql_query("SELECT * from biller_profiles where biller_profile_id = '" . (int) $row_invids['invoice_developer']. "'",$link);
        $rows_biller = mysql_fetch_array($result_biller);
        if($rows_biller) {
            $rows_biller = $rows_biller;
        }
    }
  
  
  
  
  
              $invoice_no = false;
              $result_ids_invs = mysql_query("SELECT a.*,r.* FROM receipt_details as r LEFT JOIN invoice as a ON r.invoice_id=a.invoice_id WHERE r.receipt_id=".$receipt_id);
               while ($row_ids_imvs = mysql_fetch_array($result_ids_invs)) {
               $invoice_no = $row_ids_imvs['invoice_no'];
               }
              
  
  
  $result_adj = mysql_query("SELECT * FROM receipt_adjustment WHERE receipt_id=".$receipt_id);
 
   while ($row_adjc = mysql_fetch_array($result_adj)) {
       $row_adj[] = $row_adjc;
   }  
   
   
   
   
  $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
  $row_deal = mysql_fetch_array($result_deal);
  
     $data = [
         'receipt' => $receipt_data,
         'reciept_details' => $row_adj,
         'tbl_checklist_history' => $row_deal,
         'company_detail' => $rows_biller,
         'invoice_no' => $invoice_no
         ]; 
         
          echo api_json($data);
     
  
  
      
  }else{
          echo api_json("",'No data found');
          die();  
      
  

//   

 }