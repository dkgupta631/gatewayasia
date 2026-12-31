<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");



$data = json_decode(file_get_contents("php://input"));
$id = $data->checlist_his_id;
 


                             //   $id = $_POST['checlist_his_id'];
                                
                                if(empty($id)){
                                    $msg = "checlist_his_id is required ";
                                    echo api_json([],$msg);
                                    die();
                                 }
                                 
                                $lead_plan_details= false;
                                $result = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id left join tbl_add_employee c on c.eid = b.employee left join tbl_add_agency d on d.fid = b.agency where a.checlist_his_id='".$id."'",$link);
                                $row = mysql_fetch_array($result);
                               
                                $lead_plan_details = $row;
                                
                                


                                if($row['contract_entity_type']=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
									  	WHERE b.bldid='".$row['history_unit']."'",$link);
								}
								else if($row['contract_entity_type']=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_building_info.ownername = tbl_add_owner.ownid  WHERE uid='".$row['contract_entity_id']."'");
								}
								else if($row['contract_entity_type']=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['contract_entity_id']."'");
								     
								}
								
								$unit_details = mysql_fetch_array($sqlentity);
								
								
								// $orows = mysql_fetch_array($sqlentity);
								
								        $complex = $unit_details['name'];  
                                        $devison = $unit_details['floor_no'];  
                                        $unit = $unit_details['unit_no'];
								
								
        //                         echo api_json($unit_details);
        //                         die();
								
								
								$sel_cuh=mysql_query("SELECT contract_unit_history.*, tbl_add_building_info.name as name_complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM contract_unit_history LEFT JOIN tbl_add_unit on contract_unit_history.unit = tbl_add_unit.uid LEFT JOIN tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid WHERE contract_id='".$row['contract_id']."'",$link); 
                                while($row_scuh = mysql_fetch_array($sel_cuh)){
                                    $contract_unit_history[] = $row_scuh;
                                    
                                }
                                
                                
                              
                                
                                $general_information= array();
                                
                                $general_information['deposit_avilable']=  $lead_plan_details['deposit_avilable'];
                                $general_information['contract_deposit']=  $lead_plan_details['contract_deposit'];
                                $general_information['contract_date']=  $lead_plan_details['contract_date'];
                                $general_information['contract_date']=  $lead_plan_details['contract_date'];
                                $general_information['contract_place']=  $lead_plan_details['contract_place'];
                                $general_information['contract_template_id']=  $lead_plan_details['contract_template_id'];
                                $general_information['contract_template_lang']=  $lead_plan_details['contract_template_lang'];
                                $general_information['contract_status']=  $lead_plan_details['contract_status'];
                                $general_information['status']=  $lead_plan_details['c_status'];
                                $general_information['deposit_return']=  $lead_plan_details['deposit_return'];
                                $general_information['guest_name']=  $lead_plan_details['guest_name'];
                                $general_information['rrm_sts_id']=  $lead_plan_details['rrm_sts_id'];
                                
                                $message_and_remarks = array();
                                
                                $message_and_remarks['message'] = $lead_plan_details['contract_message'];
                                $message_and_remarks['remarks'] = $lead_plan_details['contract_remarks'];
                                
                                $ocrm = array();
                                $ocrm['no_guest'] =  $lead_plan_details['no_guest'];
                                $ocrm['no_adult'] =  $lead_plan_details['no_adult'];
                                $ocrm['no_child'] =  $lead_plan_details['no_child'];
                                $ocrm['no_pets'] =  $lead_plan_details['no_pets'];
                                
                                
                                $witness = array();
                                $witness['witnes_name'] = $lead_plan_details['witnes_name'];
                                $witness['witnes_tel'] = $lead_plan_details['witnes_tel'];
                                $witness['witness_doc_detail'] = $lead_plan_details['witness_doc_detail'];
                                $witness['contract_memo'] = $lead_plan_details['contract_memo'];
                                $witness['witness_document'] = "";
                                $witness['contract_document'] = "";
                               
                                
								
								$billing_cycle = false;
								$sel_bill_cycle=mysql_query("SELECT * FROM contract_billing WHERE contract_id='".$row['contract_id']."' AND is_active<>1",$link); 
                                while($row_bill_cycle = mysql_fetch_array($sel_bill_cycle)){
                                    $billing_cycle[] = $row_bill_cycle;
                                    
						            //die();
                                     
                                }
                               
								//General same as $lead_plan_details
								//drop downs
								$templateids = mysql_query("SELECT tbl_contract_template.* FROM tbl_contract_template",$link);
						        while($template=mysql_fetch_object($templateids)) { 
						            $templates[] = $template;
						          //  echo api_json($templates);
						          //  die();
						            
					           	}
								
								
								$rrm_ids = mysql_query("SELECT room_remak_status.* FROM room_remak_status",$link);
						        while($rrms=mysql_fetch_object($rrm_ids)) {
						            $room_remark[] = $rrms;
						            
						        }
						        
			  
						        $deposit_history = false;
						        $selectdep=mysql_query("SELECT * FROM deposit_history where contract_id='".$row['contract_id']."'",$link); 

					        		$dh_i = 0;
					        		while($dep_his = mysql_fetch_array($selectdep)){ 
					        		    $deposit_history[] = $dep_his;
					        		    
					        		}
					        		
					        		
					        		
					        		
					        		
					        		$selectpayment=mysql_query("SELECT a.*,b.* FROM tbl_bill_details a LEFT JOIN tbl_bills b ON b.bill_id=a.bill_id where b.conract_id='".$row['contract_id']."' AND a.bill_detail_type='payments'",$link); 
					        		while($paymentlist = mysql_fetch_array($selectpayment)){
					        		  $auto_invoice[] =   $paymentlist;
					        		  
					        		}
					        		
					        		$payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
								    while($paymenttypes=mysql_fetch_object($payment))
									{
									  $auto_invoice_payment_types[] =   $paymenttypes;
									  
									}
					        		    
					        	   
					        	    
					        	    $other_charges = false;
					        	    $selectallutility=mysql_query("SELECT a.* FROM tbl_utility_contract a LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=a.utility_contract_master_id where a.utility_contract_ids='".$row['contract_id']."' AND tbl_unit_utility.utility_unit_primary_id='".$row['contract_entity_id']."' AND tbl_unit_utility.unit_u_fixed_flag='1'",$link); 

					        		while($utillist = mysql_fetch_array($selectallutility)){
					        		    $other_charges[] = $utillist;
					        		   
					        		}
					        		
					        		
					        		
					        		$variable_utility_service = false;
					        		$result1 = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$unit_details['uid']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
							        $i=1;	
	
									while($rownews = mysql_fetch_array($result1)){ 
									    $variable_utility_service[] = $rownews;
									}
									
									$room_occupants = false;
									$select_depen=mysql_query("SELECT * FROM contract_dependencies a where a.contract_id='".$row['contract_id']."'",$link); 
					        		while($depens = mysql_fetch_array($select_depen)){
					        		    $room_occupants[] = $depens;
					        		}
					        		
					        		$contract_items = false;
					        		$select_itemz=mysql_query("SELECT * FROM contract_items a where a.contract_id='".$row['contract_id']."'",$link); 
					        		while($itemzs = mysql_fetch_array($select_itemz)){
					        		    $contract_items[] = $itemzs;
					        		}
					        		
					        		    
                                        
                                       
                                        
					        		$meter_detail = false;
					        		$query = mysql_query("SELECT * FROM meter_setting LEFT JOIN tbl_contract_meter ON meter_setting.meter_no = tbl_contract_meter.no WHERE complex = '$complex' and sub_divsion = '$devison' and unit_number = '$unit'");
                                    while($meter = mysql_fetch_array($query)){
                                        $meter_detail[] = $meter;
                                    }
					        		    
					        		    
					        		    
					        		
						        if($row){
						            
						            
						            $data = [
						                'lead_plan_details' => $lead_plan_details,
						                'unit_details' => $unit_details,
						                'contract_unit_history' => $contract_unit_history,
						                'general_information' => [
						                     'general_details' =>$general_information,
						                    'dropdowns' => [
						                        'templates' => $templates,
						                        'room_remark' => $room_remark
						                        
						                        ]
						                    ],
						                'billing_cycle' => $billing_cycle,
						                'message_and_remarks'=>$message_and_remarks,
						               
						               
						                    'deposit_history' => $deposit_history,
						                    'auto_invoice' => [
						                        
						                        'invoice' => $auto_invoice,
						                        'dropdown' => [
						                            'paymenttypes' => $auto_invoice_payment_types
						                            ]
						                        
						                        ],
						                        'other_charges' => $other_charges,
						                        'variable_utility_service' =>$variable_utility_service,
						                        'ocrm' =>$ocrm,
						                        'room_occupants' => $room_occupants,
						                        'contract_items' => $contract_items,
						                        'contract_clause' => $row['contract_clause'],
						                        'witness' => $witness,
						                        'meter_detail' => $meter_detail
						                        
						                
						                ];
						            
						             echo api_json($data);
                                     die();  
						            
						            
						            
						            
						            
						            
						            
						            
						            
						            
						            
						            
						            
						        }else{
						            echo api_json("",'No data found');
                                     die();  
						        }
						        
						        
						        
						        
						        
						        
						        
						        
								
								
								   
								
								
								
