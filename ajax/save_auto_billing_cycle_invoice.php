<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
// Start the session
session_start();

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

//echo "current=".date("Y-m-d");
//echo "<pre>POST==";print_r($_POST);die('@@@');




if( $_POST['contractid'] !="")
{
    
    // new start code 
    
    
           $last_date_cycle = gw_date("Y-m-d",gw_strtotime($_POST['contract_history_to_date']));
           $endCycle = gw_strtotime($last_date_cycle);
           $auto_repeat_cycle = $_POST['auto_repeat_cycle'];
           $storeRepiteCycle = 0;
           $storeCycleLeft = 0;
           if(gw_num($auto_repeat_cycle)>0)
           {
               $i=0;
                $currentDateCycle = gw_strtotime(gw_date('Y-m-d'));
                $startCycle = gw_strtotime(gw_date('Y-m-'.$_POST['auto_invoice_day']));
                if(gw_rel($startCycle, '<=', $currentDateCycle)){
                      
                   $startCycle  = gw_strtotime('+' . 1 . ' month', $startCycle);
                }
               while(gw_rel($i, '<', $auto_repeat_cycle))
               {
                  
                   
                     $startMonthAddCycle  = gw_strtotime('+' . $i . ' month', $startCycle);
                     $resultStartMonthAddCycle = gw_strtotime(gw_date('Y-m-d', $startMonthAddCycle));
                    
                     
                     if(gw_rel($resultStartMonthAddCycle , '<',  $endCycle))
                     {
                          
                            $storeRepiteCycle = gw_num($storeRepiteCycle)+1;
                            $storeCycleLeft = gw_num($storeCycleLeft)+1;
                             
                    }  
                  
                  $i++;
              
               }
               
           }
           
        
            $_POST['auto_repeat_cycle']= $storeRepiteCycle;
            $_POST['auto_cycle_left'] = $storeCycleLeft;
            $totalCycle = gw_num($_POST['auto_units'])*gw_num($_POST['auto_rate'])* gw_num($_POST['auto_repeat_cycle']);
            $_POST['total_contract_value'] = $totalCycle;
            $_POST['total_oustanding'] = $totalCycle;
          
                    
    // new start code
    

    //Check contract id Record is exist in tbl_contract table or not
    $recordExist11 = "SELECT count(contract_id) as TotalContract,monthly_contract_rent,contreact_ref_no,rent_value_28,rent_value_29,rent_value_30,rent_value_31
    FROM  tbl_contract 
    where contract_id='".$_POST['contractid']."'";
    $result11 = mysql_query($recordExist11,$link);
    $row11 = mysql_fetch_array($result11);
    //echo "<pre>TotalContract=";print_r($row11['TotalContract']);
    //echo "<pre>contreact_ref_no=";print_r($row11['contreact_ref_no']);
    //die; 
  
    if(gw_num($row11['TotalContract']) >0 )
    {
        $sql_upd12 = "UPDATE `tbl_contract` 
        set 
            contract_checkin = '".$_POST['from_date']."', 
            contract_check_out = '".$_POST['to_date']."'
        where 
            contract_id = '".$_POST['contractid']."'  ";
		$result_usitm_qry13= mysql_query($sql_upd12,$link);
    }
    
     //Check contract id Record is exist in contract_billingcyclesetup table or not
    $recordExist = "SELECT count(contract_id) as TotalContractCount 
    FROM contract_billingcyclesetup 
    where contract_id='".$_POST['contractid']."'";
    $result = mysql_query($recordExist,$link);
    $row = mysql_fetch_array($result);
   // echo "<pre>result=";print_r($row['TotalContractCount']);die;
    if(gw_num($row['TotalContractCount']) >0 )
    {
      
    //   echo "<pre>";
    //   print_r($_POST);
    //   die();
        $sql_upd = "UPDATE `contract_billingcyclesetup` 
        set 
            invoice_day = '".$_POST['auto_invoice_day']."', 
            due_day = '".$_POST['auto_due_day']."', 
            item_day = '".$_POST['auto_item_day']."',
            
            repeat_cycle = '".$_POST['auto_repeat_cycle']."', 
            cycle_completed = '".$_POST['auto_cycle_completed']."', 
            cycle_left = '".$_POST['auto_cycle_left']."',
            billing_remarks = '".$_POST['auto_billing_remarks']."',
            
            total_contract_value = '".$_POST['total_contract_value']."',
            total_invoice = '".$_POST['total_invoice']."',
            total_oustanding = '".$_POST['total_oustanding']."'
            
        where 
            contract_id = '".$_POST['contractid']."'  ";
		$result_usitm_qry= mysql_query($sql_upd,$link);
	} 
    else 
    {   
        //insert into contract_billingcyclesetup table
        $us_item_sql = "INSERT INTO `contract_billingcyclesetup`
        (
            contract_id,
            auto_billing_type,
            
            invoice_day,
            due_day,
            item_day,
            repeat_cycle,
            cycle_completed,
            cycle_left,
            billing_remarks,
            total_contract_value,
            total_invoice,
            total_oustanding
            
        ) 
        VALUES (
            '".$_POST['contractid']."',
            '".$_POST['auto_billing_type']."',
            
            '".$_POST['auto_invoice_day']."',
            '".$_POST['auto_due_day']."',
            '".$_POST['auto_item_day']."',
            
            '".$_POST['auto_repeat_cycle']."',
            '".$_POST['auto_cycle_completed']."',
            '".$_POST['auto_cycle_left']."',
            '".$_POST['auto_billing_remarks']."',
            
            
            '".$_POST['total_contract_value']."',
            '".$_POST['total_invoice']."',
            '".$_POST['total_oustanding']."'
        )";
        $result_usitm_qry=mysql_query($us_item_sql,$link);
    }
    //echo "<pre>$result_usitm_qry=";print_r($result_usitm_qry);die;
    //if($result_usitm_qry)
    //{
        //Check contract id Record is exist in contract_billingcyclesetup table or not
        $recordExist15 = "SELECT count(auto_invoice_id) as TotalContractCount15 
        FROM contract_invoice 
        where type=2 and contract_id='".$_POST['contractid']."'";
        $result15 = mysql_query($recordExist15,$link);
        $row15 = mysql_fetch_array($result15);
        //echo "<pre>result15=";print_r($row15['TotalContractCount15']);die;
        if(gw_num($row15['TotalContractCount15']) >0 )
        {
            $sql_upd15 = "delete from `contract_invoice` where type=2 and contract_id = '".$_POST['contractid']."'  ";
    		$result_usitm_qry15 = mysql_query($sql_upd15,$link); //die;
    		
    		//$result_usitm_qry15 =1;
    		if($result_usitm_qry15){ //die('ifff');
    		    //insert into contract_invoice table - with type=2 //auto_billing
                $start = $month = gw_strtotime(gw_date("Y-m-d"));
                $last_date = gw_date("Y-m-d",gw_strtotime($_POST['contract_history_to_date']));
                //echo $start ."####".$last_date;die;
                
                $end = gw_strtotime($last_date);
                //echo $start ."####".$end;die;
                
                $biling_cycle_start_date = gw_strtotime(gw_date('Y-m-'.$_POST['auto_invoice_day'], $month));
                if(gw_rel($biling_cycle_start_date , '<',  $month)  ){
                    $start = $month = gw_strtotime( gw_date('Y-m-d', gw_strtotime('+1 month')) );
                } else {
                     $start = $month = gw_strtotime(gw_date("Y-m-d"));
                }
                $z=1;
                $rand = rand(100000,999999);
                while(gw_rel($month , '<',  $end))
                {
                    //echo date('Y-m-'.$_POST['invoice_day'], $month), PHP_EOL;
                    
                    $biling_cycle_invoice_date = gw_date('Y-m-'.$_POST['auto_invoice_day'], $month);
                    $biling_cycle_invoice_due_date = gw_date('Y-m-'.$_POST['auto_due_day'], $month); 
                    $biling_cycle_item_date = gw_date('Y-m-'.$_POST['auto_item_day'], $month); 
                    
                    $total = gw_num($_POST['auto_units']) * gw_num($_POST['auto_rate']);
                    
                    //$rand_invoice_no = "INV/".date("Y")."-".rand(100000,999999);
                    $rand_invoice_no = "INV/".gw_date("Y")."-".$rand."-".$z;
                    
                    //echo $biling_cycle_invoice_date."===".$biling_cycle_invoice_due_date."===".$biling_cycle_item_date."===".$total;  die;
                    $us_item_sql555 = "INSERT INTO `contract_invoice`
                    (
                        contract_id,
                        type,
                        
                        contract_id_line,
                        invoice_no,
                        
                        invoice_date,
                        invoice_due_date,
                        item_date,
                        
                        item_type,
                        item,
                        description,
                        
                        units,
                        rate,
                        total,
                        
                        total_of_all_items,
                        
                        yes_no
                    ) 
                    VALUES (
                        '".$_POST['contractid']."',
                        '2',
                        
                        '".$row11['contreact_ref_no']."',
                        '".$rand_invoice_no."',
                        
                        '".$biling_cycle_invoice_date."',
                        '".$biling_cycle_invoice_due_date."',
                        '".$biling_cycle_item_date."',
                        
                        '".$_POST['auto_item_type']."',
                        '".$_POST['auto_item']."',
                        '".$_POST['auto_description']."',
                       
                        '".$_POST['auto_units']."',
                        '".$_POST['auto_rate']."',
                        '".$total."', 
                        
                        '".$total."', 
                        'Yes'
                    )";
                    
                    $result_usitm_qry555=mysql_query($us_item_sql555,$link);
                    /*if ($result_usitm_qry555) {
                      echo "New record created successfully";
                    } else {
                      echo "Error: " . $us_item_sql555 . "<br>" . $link->error;
                    }
                    die;*/
                 
                    $month = gw_strtotime("+1 month", $month);
                    $z++;
                } //end while
    		}  
    	} 
    	else 
    	{
    	    //insert into contract_invoice table - with type=2 //auto_billing
            $start = $month = gw_strtotime(gw_date("Y-m-d"));
            $last_date = gw_date("Y-m-d",gw_strtotime($_POST['contract_history_to_date']));
            //echo $start ."####".$last_date;die;
            
            $end = gw_strtotime($last_date);
            //echo $start ."####".$end;die;
            
            $biling_cycle_start_date = gw_strtotime(gw_date('Y-m-'.$_POST['auto_invoice_day'], $month));
            if(gw_rel($biling_cycle_start_date , '<',  $month)  ){
                $start = $month = gw_strtotime( gw_date('Y-m-d', gw_strtotime('+1 month')) );
            } else {
                 $start = $month = gw_strtotime(gw_date("Y-m-d"));
            }
            $zz=1;
            $rand11 = rand(100000,999999);
            while(gw_rel($month , '<',  $end))
            {
                //echo date('Y-m-'.$_POST['invoice_day'], $month), PHP_EOL;
                
                $biling_cycle_invoice_date = gw_date('Y-m-'.$_POST['auto_invoice_day'], $month);
                $biling_cycle_invoice_due_date = gw_date('Y-m-'.$_POST['auto_due_day'], $month); 
                $biling_cycle_item_date = gw_date('Y-m-'.$_POST['auto_item_day'], $month); 
                
                $total = gw_num($_POST['auto_units']) * gw_num($_POST['auto_rate']);
                 $rand_invoice_no11 = "INV/".gw_date("Y")."-".$rand11."-".$zz;
                 
                $us_item_sql55 = "INSERT INTO `contract_invoice`
                (
                    contract_id,
                    type,
                    contract_id_line,
                    invoice_no,
                    
                    invoice_date,
                    invoice_due_date,
                    item_date,
                    
                    item_type,
                    item,
                    description,
                    
                    units,
                    rate,
                    total,
                    
                    total_of_all_items,
                    yes_no
                ) 
                VALUES (
                    '".$_POST['contractid']."',
                    '2',
                    
                    '".$row11['contreact_ref_no']."',
                    '".$rand_invoice_no11."',
                    
                    '".$biling_cycle_invoice_date."',
                    '".$biling_cycle_invoice_due_date."',
                    '".$biling_cycle_item_date."',
                    
                    '".$_POST['auto_item_type']."',
                    '".$_POST['auto_item']."',
                    '".$_POST['auto_description']."',
                   
                    '".$_POST['auto_units']."',
                    '".$_POST['auto_rate']."',
                    '".$total."', 
                    
                    '".$total."',
                    'Yes'
                )";
                
                $result_usitm_qry55=mysql_query($us_item_sql55,$link);
                /*if ($result_usitm_qry55) {
                  echo "New record created successfully";
                } else {
                  echo "Error: " . $us_item_sql55 . "<br>" . $link->error;
                }*/
                //die;
             
                $month = gw_strtotime("+1 month", $month);
                $zz++;
            } //end while
    	}
    	
    //} //end if
    
    
    /// start  code
  
           $start = gw_strtotime(gw_date('Y-m-'.$_POST['auto_invoice_day']));
           $last_date = gw_date("Y-m-d",gw_strtotime($_POST['contract_history_to_date']));
           $end = gw_strtotime($last_date);
           $auto_repeat_cycle = $_POST['auto_repeat_cycle'];
           
           if(gw_num($auto_repeat_cycle)>0)
           {
               $i=0;
               $currentDate = gw_strtotime(gw_date('Y-m-d'));
               $start = gw_strtotime(gw_date('Y-m-'.$_POST['auto_invoice_day']));
               if(gw_rel($start, '<=', $currentDate)){
                  $start  = gw_strtotime('+' . 1 . ' month', $start);
               }
               while(gw_rel($i, '<', $auto_repeat_cycle))
               {
                   
                     $startMonthAdd  = gw_strtotime('+' . $i . ' month', $start);
                     $resultStartMonthAdd = gw_strtotime(gw_date('Y-m-d', $startMonthAdd));
                    
                   
                     if(gw_rel($resultStartMonthAdd , '<',  $end))
                     {
                     
                          $next_invoice_date = gw_date('Y-m-d', $startMonthAdd);
                          
                           $his_ststs = ['confirmed', 'reserved'];
                            $his_ststs = gw_implode("','", $his_ststs);
                            $res_n_code = mysql_query("SELECT * FROM cron_invoice ORDER BY invoice_id DESC LIMIT 1",$link);
                            $n_code = mysql_fetch_array($res_n_code);
                            
                            $year = gw_date('Y');
                            $max_id = "000001";
                            $max_st = "INV/";
                            $max_st = $max_st.$year.'-';
                            if($n_code) {
                            $max = $n_code['invoice_no'];
                            // echo $max;
                            if(($max)) {
                                $max_no = gw_substr($max, 9);
                                $max_y = gw_substr($max, 4);
                                $max_yr = gw_explode('-', $max_y);
                            
                                if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                                  $increment = (int)$max_no + 1;
                                  $invoice_no = $max_st.sprintf("%06d", $increment);
                                } else {
                                    $invoice_no = $max_st.$max_id;
                                }
                            } else {
                                $invoice_no = $max_st.$max_id;
                            }
                            } else {
                            $invoice_no = $max_st.$max_id;
                            }
                            
                            $res_ckn_code = mysql_query("SELECT * FROM cron_invoice WHERE invoice_no ='".$invoice_no."'",$link);
                            $ckn_code = mysql_fetch_array($res_ckn_code);
                            
                            if($ckn_code) {
                            if($n_code) {
                                $max_rid = $n_code['invoice_id'];
                                $max = $n_code['invoice_no'];
                            
                                if(($max_rid) && $max) {
                                    $max_no = gw_substr($max, 9);
                                    $max_y = gw_substr($max, 4);
                                    $max_yr = gw_explode('-', $max_y);
                            
                                    if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                                      $increment = (int)$max_rid + 1;
                                      $invoice_no = $max_st.sprintf("%06d", $increment);
                                    } else {
                                        $invoice_no = $max_st.$max_id;
                                    }
                                } else {
                                    $invoice_no = $max_st.$max_id;
                                }
                            }
                            }
                            
                            $data['invoice_no']=$invoice_no;
                            $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='".$_POST['checlist_his_id']."' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                            $row_deal = mysql_fetch_array($result_deal);
                            
                            
                            $deal_id = 0;
                            $invoice_ref_no = '';
                            
                            if($row_deal) {
                            $data['deal_id'] = $row_deal['checlist_his_id'];
                            $data['lead_id']= $row_deal['checklist_forin_id'];
                            $data['invoice_ref_no']  = $row_deal['checklist_lead_id'];
                            $data['invoice_customer_name'] = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
                            $data['invoice_customer_address'] = $row_deal['lead_address'];
                            $data['invoice_customer_contact'] = $row_deal['checklist_contact_no'];
                            $data['invoice_complex'] = $row_deal['histor_building'];
                            $data['invoice_sub_division'] = $row_deal['history_floor'];
                            $data['invoice_unit'] = $row_deal['history_unit'];
                            $data['invoice_owner'] = $row_deal['dev_name'];
                            
                            $data['complex'] = $row_deal['complex'];
                            $data['sub_division'] = $row_deal['sub_division'];
                            $data['unit_name'] = $row_deal['unit_no'];
                            $data['history_type'] = $row_deal['history_type'];
                            $data['invoice_type'] = "auto_bill_invoice";
                            
                           $data['invoice_developer'] = $row_deal['dev_id'] ? $row_deal['dev_id'] : 0;
                            }
                            
                            $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
                            
                            $vat_dets = mysql_fetch_array($res_vat_dets);
                            $tax_id = 0;
                            $tax_rate = 0;
                            if($vat_dets) {
                            $data['tax_id'] = $vat_dets['tax_id'];
                            $$data['tax_rate'] = $vat_dets['vat'];
                            }
                            
                            
                           // $data['invoice_date'] = date('Y-m-'.$_POST['auto_invoice_day']);
                            $data['invoice_date'] = $next_invoice_date;
                           // $data['invoice_due_date'] = date('Y-m-'.$_POST['auto_due_day']); 
                            $data['invoice_due_date'] = $next_invoice_date; 
                            $data['invoice_billing_period_start'] = gw_date('Y-m-d');
                            $data['invoice_billing_period_end'] = gw_date('Y-m-d');
                            
                            $total = gw_num($_POST['auto_units']) * gw_num($_POST['auto_rate']);
                            $data['invoice_sub_total'] = $total;
                            $data['invoice_net_total'] = $total;
                            $data['balance_amount'] =  $total;
                            $data['auto_billing_remarks'] =  $_POST['auto_billing_remarks'];
                            $data['contract_id']=$_POST['contractid'];
                            
                            $sqlquery = "INSERT INTO cron_invoice (invoice_no,contract_id,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_net_total, invoice_notes, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}', '{$data['contract_id']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}', '{$data['invoice_net_total']}', '{$data['auto_billing_remarks']}', '{$created_user_type}', '{$created_user}', '{$data['balance_amount']}', '{$data['invoice_type']}')";

                            
                        
                           
                            $query= mysql_query($sqlquery,$link);
                         
                            if($query) {
                            
                             $last_id = mysql_insert_id();   
                            // $ii_date=date('Y-m-'.$_POST['auto_item_day']);
                             $ii_date=$next_invoice_date;
                             $ii_type=$_POST['auto_item_type'];
                             $ii_item=$_POST['auto_item'];
                             $ii_desc=$_POST['auto_description'];
                             $ii_unit=$_POST['auto_units'];
                             $ii_rate=$_POST['auto_rate'];
                             $ii_total=$total;
                             
                            $item_sql = "INSERT INTO `cron_invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_type','$ii_item','$ii_desc','$ii_unit','$ii_rate','$ii_total')";
                               
                            $result_itm_qry=mysql_query($item_sql,$link); 
                            
                            
                            }
                          
                          
                        
                     }
                  
                  $i++;
              
               }
               
           }
           
  
  /// end code 
    
    
    
    
        
        
    $result = array();
    //if($result_usitm_qry55){
        $result['result'] = "success"; //success
        
    //} else {
        //$result['result'] = "fail"; //fail
    //}
    echo json_encode($result);
    die();
}


?>
