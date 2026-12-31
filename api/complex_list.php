<?php require_once __DIR__ . '/../php_compat.php'; 

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");





$lead_id = $_POST['lead_id'];
if(empty($lead_id)){
    $msg = "Please Enter Lead id ";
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
$con_sts = "";
$show_type_qry=" AND a.call_checklist_id=$lead_id";
$con_notification_sts = '';
$res_qry = "SELECT a.*,b.floor_no,b.fid,u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry.$con_notification_sts." order by a.call_checklist_id DESC";
          $result = mysql_query($res_qry);
          while($row = mysql_fetch_array($result)){
              $dd = $row;
              $data = [
                  'complex' => $row['complex'],
                  'unit_no' => $row['unit_no'],
                  'flr_no' => $row['flr_no'],
                  ];
                  $encode =   $row['complex'];    
                  
                  $result_unit = mysql_query("SELECT * FROM tbl_add_building_info where name='".$encode."'",$link);
                      $row_unit = mysql_fetch_array($result_unit);
                      //die(json_encode($row_unit));
                  $data['complex_id'] = $row_unit['bldid'];
                  
                   $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE unit_no='".$row['unit_no']."'",$link);
                   $row_ut = mysql_fetch_array($result_ut);
                   $data['unit_id'] = $row_ut['uid'];
                   
                   $result_sub = mysql_query("SELECT * FROM tbl_add_floor WHERE floor_no='".$row['flr_no']."'",$link);
                   $row_sub = mysql_fetch_array($result_sub);
                   $data['floor_nb'] = $row_sub['fid'];
                  
                  
                  
                  
                  
          }
//


// $result_unit = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
//           while($row_unit = mysql_fetch_array($result_unit)){
//               $data[] = $row_unit;
//               for ($x = 0; $x <= count($data); $x++) {
//                  $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$data[$x]['bldid']."'",$link);
//                     while($row_sub = mysql_fetch_array($result_sub)){
//                         $sub[] = $row_sub;
                        
//                         $data[$x]['subdivision'] =  $sub;
                        
//                         for ($xs = 0; $xs <= count($data[$x]['subdivision']); $xs++) {
//                          $row_ut = [];
//                          $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE building_floor_id=".$data[$x]['subdivision'][$xs]['building_floor_id']." order by uid ASC",$link);
//                             while($row_ut = mysql_fetch_array($result_ut)){
//                                 //$uni = $row_ut;
//                                 $data[$x]['subdivision'][$xs]['unit_list']=  $row_ut;
//                             }
                            
                             
                        
//                         }
                        
//                     }
                    
               
                
               
                
//                 //  $data[$x]['unit'] =  $uni;
                  
//               }
//           }
                  


                                    if($data){
                                    echo api_json($data);
                                     die();
                                     }else{
                                        echo api_json("","No data found");
                                    }