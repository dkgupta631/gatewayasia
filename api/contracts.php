<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


// $data = json_decode(file_get_contents("php://input"));
//$id = $data->call_checklist_id;
$id = $_GET['call_checklist_id'];



if(empty($id)){
    $msg = "Check list is requred ";
    echo api_json([],$msg);
    die();
}




$hs_del_qry = '';
$hs_type_qry = '';
$hs_sts_qry = '';
$hs_uno_qry = '';
$hs_cno_qry = '';
$hs_clx_qry='';
$hs_flr_qry='';
$hs_unt_qry='';
$hs_gun_qry='';
$hs_con_sts_qry='';
$con_sts = '';
$show_type_qry=" AND a.call_checklist_id=$id";
$con_notification_sts = '';
$res_qry = "SELECT a.*,b.floor_no,b.fid,u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry.$con_notification_sts." order by a.call_checklist_id DESC";
          $result = mysql_query($res_qry);
          while($row = mysql_fetch_array($result)){
           $datas[] = $row;
           $is_adj = 0;
           $total_arr = gw_count($datas);
           
           
        // //   for ($x = 0; $x <= count($datas); $x++) {
        //   $result_adj = mysql_query("SELECT * FROM receipt_adjustment WHERE lead_id = ".$row['call_checklist_id']);
        //       if($row_adj = mysql_fetch_array($result_adj)) {
        //       $is_adj = 1;
        //      // array_merge($datas,$row_adj);
        //       $datas[$st]['receipt_adjustment'] = $row_adj;
        //      // $st++;
        //       }
        
        //  for ($x = 0; $x <= count($datas); $x++) {
        foreach($datas as $key => $data){
            //  print_r($data);
            //  die();
          $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit as u on u.uid=a.history_unit WHERE a.checklist_forin_id = ".$data['call_checklist_id']);
          $row_history = mysql_fetch_array($result_history);
         ///$datas['history']  = $row_history;
          //$row_contract= array();
           if($row_history) {
            $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
            $row_contract = mysql_fetch_array($result_contract);
            
            $datas[$key]['row_contract'] = $row_contract;
              // print_r($row_history['history_status']);
          }
         }
    
          }


        
         if(!$datas){
          echo api_json("",'No data found');
          die();
        }else{
          $total_array = gw_count($datas);
          $data['total_array'] = $total_array;
          echo api_json($datas);  
        }












?>