<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

                            $inv_stas = [1,2,3];
                            
                            $inv_id_qry = '';
                            $hs_del_qry = '';
                            $sts_qry="";

                         $lead_id = $_POST['lead_id'];
                                                
                                                
                        if(empty($lead_id)){
                            $msg = "lead_id is required ";
                            echo api_json([],$msg);
                            die();
                         }
                         
                         
                         
                          $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division,unit_profiles.profile_name FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id=tbl_add_unit.unit_profile_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                          $row_deal = mysql_fetch_array($result_deal);
                          
                          $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no,tbl_contract.available_credit_limit FROM invoice as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = a.deal_id WHERE a.lead_id=".$lead_id." AND a.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_del_qry.$inv_id_qry.$sts_qry);
                          while($row = mysql_fetch_array($result)){
                              $data[] = $row;
                              $recp_amt = 0;
                              for ($x = 0; gw_num($x) <= gw_count($data); $x++) {
                                 
                                  //$data['']
                                  ///echo $data;
                                  $da = $data[$x]['invoice_id'] ;
                                //  echo $da;
                                  $recinv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$da'");
                                  while ($recinv_all_row = mysql_fetch_array($recinv_all_qry)) {
                                      //die();
                                      $rec_avl = 1;
                                     // die();
                                      $data[$x]['invoice_amount'] = $data[$x]['invoice_net_total'];
                                      $data[$x]['paid_amount'] = gw_num($recp_amt) + gw_num($recinv_all_row['amount_paid']);
                                  }
                                  
                                  
                              }
                          }
                          
                          $d = [
                              'tbl_checklist_history' => $row_deal,
                              'tbl_add_building_info' => $data
                              ];
                          
                          if($lead_id){
                            echo api_json($d);
                            die();  
                          }else{
                           echo api_json("","No data found");
                          }


