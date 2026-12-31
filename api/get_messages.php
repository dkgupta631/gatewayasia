<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");



                        $contract_id = $_POST['contract_id'];
                        
                        
                        if(empty($contract_id)){
                            $msg = "Contract_id is required ";
                            echo api_json([],$msg);
                            die();
                         }
                         
                          $result = mysql_query("SELECT * FROM messages WHERE contract_id=".$contract_id,$link);
                          while($row = mysql_fetch_array($result)){
                              $data[] = $row;
                              $contract_refno = '';
                              
                              
                              
                              
                              
                              for ($x = 0; gw_num($x) <= gw_count($data); $x++) {
                              $result_cons_rs = mysql_query("SELECT * FROM tbl_contract where contract_id= '" . (int)$data[$x]['contract_id'] . "'",$link);
                              if($row_cons_rs = mysql_fetch_array($result_cons_rs)){
                                $data[$x]['contract_refno'] = $row_cons_rs['contreact_ref_no'];
                                
                                
                                
                                
                                
                              }
                                
                                $role_id=$data[$x]['created_user_type'];
                                $role_user=$data[$x]['created_user'];
                                $role_user_name='-----';
                                $role_user_type='-----';
                                
                                
                              if(gw_num($role_id) == 1) {
                                $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                                $data[$x]['roles'] =  'Developer';
                                } else if(gw_num($role_id) == 2) {
                                 $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                                 $data[$x]['roles'] =  'Owner';
                                }else if(gw_num($role_id) == 3) {
                                $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                                 $data[$x]['roles'] =  'Employee';
                                }else if(gw_num($role_id) == 4) {
                                  $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                                 $data[$x]['roles'] =  'Renter';
                                }else if(gw_num($role_id) == 5) {
                                 $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);   
                                 $data[$x]['roles'] =  'Super Admin';
                                }
                                
                                 if($role_res = mysql_fetch_array($qry)) {
                                    $data[$x]['role_user_name'] = $role_res['u_name'];
                                  }
                                            
                                
                                
                                
                              }
                              
                              
                            //   $role_id=$data[$x]['created_user_type'];
                            //   $role_user=$data[$x]['created_user'];
                              
                            //   //echo $messages;
        
                            //   $role_user_name='-----';
                            //   $role_user_type='-----';
                              
                              
                              
                                  //$data[$x]['role_user_types'] = 'Developer';
                              
                              
                              
                            //   if($role_id == 1) {
                            //     $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                            //     $data[$x]['role_user_type'] = 'Developer';
                            //   } else if($role_id == 2) {
                            //     $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                            //     $data[$x]['role_user_type'] = 'Owner';
                            //   } else if($role_id == 3) {
                            //     $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                            //     $data[$x]['role_user_type'] = 'Employee';
                            //   } else if($role_id == 4) {
                            //     $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                            //     $data[$x]['role_user_type'] = 'Renter';
                            //   } else if($role_id == 5) {
                            //     $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                            //     $data[$x]['role_user_type'] = 'Super Admin';
                            //   } else {
                            //     $qry = mysql_query("SELECT *,staff.staff_id as u_id,staff.s_name as u_name,staff.s_email as u_email FROM staff WHERE staff_id=".$role_user,$link);
                            //     $data[$x]['role_user_type'] = 'Staff';
        
                            //     $rol_result = mysql_query("SELECT * FROM roles WHERE role_id=".$role_id,$link);
                            //     if($rol_row = mysql_fetch_array($rol_result)){ 
                            //       $data[$x]['role_user_type'] = $rol_row['role_name'];
                            //     }
                            //   }
                              
                              
                            //   if($role_res = mysql_fetch_array($qry)) {
                            //     $data[$x]['role_user_name'] = $role_res['u_name'];
                            //   // echo $role_user_name;
                            //   }
                              
                              
                              
                              }
                          
                          
                          
                        
                          
                          
                          
                           echo api_json($data);