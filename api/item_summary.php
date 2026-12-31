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
                                             
                                             
          $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division,unit_profiles.profile_name FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id=tbl_add_unit.unit_profile_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
          $row_deal = mysql_fetch_array($result_deal);

          if($row_deal) {
            $cus_name = $row_deal['checklist_name'];
            $con_no = $row_deal['contreact_ref_no'];
            $unit_no = $row_deal['unit_no'];
            $unit_profs = $row_deal['profile_name'];
          }
          
          $client = [
            'cus_name'  => $cus_name,
            'con_no' => $con_no,
            'unit_no' => $unit_no,
            'unit_profs' => $unit_profs
        ];
              
        $inv_stas = [1,2,3];
        $inv_id_qry = '';
        $hs_del_qry = '';
        
        
        $result = mysql_query("SELECT invd.*, a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no,tbl_contract.available_credit_limit FROM invoice_details as invd LEFT JOIN invoice as a ON invd.invoice_id = a.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = a.deal_id WHERE a.lead_id=".$lead_id." AND a.status IN (" . gw_implode(',', $inv_stas) . ")".$hs_del_qry.$inv_id_qry.$sts_qry);
        
        while($row = mysql_fetch_array($result)){
          $data[] =$row;
          
          
          
          
          for ($x = 0; gw_num($x) <= gw_count($data); $x++) {
              
              if($data[$x]['invoice_item_type'] == "Utility") {
                    if($data[$x]['invoice_unit']) {
                      $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$data[$x]['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                      while($ut_rows = mysql_fetch_array($unitutilityv)){
                        if(gw_eq($ut_rows['unit_utility_id'] , $data[$x]['invoice_item'])) {
                          $data[$x]['item'] = $ut_rows['utility_master_name'];
                        }
                      }
                    }
                  } else if($data[$x]['invoice_item_type'] == "Payment") {
                      $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
                      while($rows_pay = mysql_fetch_array($payment)){
                        if(gw_eq($rows_pay['payment_type_id'] , $data[$x]['invoice_item'])) {
                          $data[$x]['item'] = $rows_pay['type_name'];
                        }
                      }
                  }
              
        //   $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$data[$x]['deal_id']);
        //   $res_row = mysql_fetch_array($res_qry);
        //   // print_r($res_row);die();
        //   $rec_avl = 0;
        //   $recp_amt = 0;
        //   $recinv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$data[$x][invoice_id]'");
        //   while ($recinv_all_row = mysql_fetch_array($recinv_all_qry)) {
        //       $rec_avl = 1;
        //       $recp_amt = $recp_amt + $recinv_all_row['amount_paid'];
        //   }
        //   $tot_invs = $tot_invs + $row['invoice_item_total'];
        //   $tot_recs = $tot_recs + $recp_amt;
        //   $tot_bals = $tot_bals + ($row['invoice_item_total'] - $recp_amt);
              
          }
        }
              $ds = [
                  'client' => $client,
                  'items' => $data
                  
                  ];
              
              
              
              
              if($data){
              echo api_json($ds);
              die();
              }else{
              echo api_json("",'No data found');
              die();  
              }
              
              