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
                            $msg = "lead_id is required ";
                            echo api_json([],$msg);
                            die();
                         }

                      $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status='confirmed' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                      $row_deal = mysql_fetch_array($result_deal);
        
                    $result = mysql_query("SELECT a.* FROM documents as a WHERE a.lead_id=".$lead_id);
                        while($row = mysql_fetch_array($result)){
                            $data[] = $row;
                        }
                        
                        $d = [
                           // 'tbl_checklist_history' => $row_deal,
                           'documents' => $data
                            // 'doc_id' => $data['doc_id'],
                            // 'lead_id' => $data['lead_id'],
                            // 'doc_type' => $data['doc_type'],
                            // 'expiry_date' => $data['expiry_date'],
                            ];
                        
                        
                        if($lead_id){
                            
                        echo api_json($d);
                        die();
                        }else{
                        echo api_json("","No data found");
                    }