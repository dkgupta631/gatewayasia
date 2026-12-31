<?php require_once __DIR__ . '/../php_compat.php';
require_once __DIR__.'/../invoice/exchange_rate_helpers.php';
include('../config.php');

session_start();

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

if( $_POST['contractid'] !="")
{
   

    
    $recordExist = "SELECT count(contract_id) as TotalContractCount 
                    FROM contract_billingcyclesetup 
                    where contract_id='".$_POST['contractid']."'";
                    $result = mysql_query($recordExist,$link);
                    $row = mysql_fetch_array($result);

    if(gw_num($row['TotalContractCount']) >0 )
    {
       
	} 
    else 
    {   
        //insert into contract_billingcyclesetup table
        $start =  gw_date("Y-m-d");
        $last_date = gw_date("Y-m-d",gw_strtotime($_POST['contract_history_to_date']));
        $total = gw_num($_POST['auto_units']) * gw_num($_POST['auto_rate']);
        $us_item_sql = "INSERT INTO `contract_billingcyclesetup`
        (
            contract_id,
            auto_billing_type,
            checlist_his_id,
            item_type,
            item,
            description,
            units,
            rate,
            total,
            invoice_date_start,
            invoice_end_date,
            billing_remarks,
            total_contract_value,
            total_invoice,
            total_oustanding,
            created_user_type,
            created_user
            
        ) 
        VALUES (
            '".$_POST['contractid']."',
            '".$_POST['auto_billing_type']."',
            '".$_POST['checlist_his_id']."',
            '".$_POST['auto_item_type']."',
            '".$_POST['auto_item']."',
            '".$_POST['auto_description']."',
            '".$_POST['auto_units']."',
            '".$_POST['auto_rate']."',
            '".$total."', 
            '".$start."', 
            '".$last_date."', 
            '".$_POST['auto_billing_remarks']."',
            '".$_POST['total_contract_value']."',
            '".$_POST['total_invoice']."',
            '".$_POST['total_oustanding']."',
            '".$created_user_type."',
            '". $created_user."'
        )";
      
        $result_usitm_qry=mysql_query($us_item_sql,$link);
    }
    
    
     $recordExist15 = "SELECT count(auto_invoice_id) as TotalContractCount15 
        FROM contract_invoice 
        where type=2 and contract_id='".$_POST['contractid']."'";
        $result15 = mysql_query($recordExist15,$link);
        $row15 = mysql_fetch_array($result15);
        
        if(gw_num($row15['TotalContractCount15']) >0 )
        {
            
    	} 
    	else 
    	{
    	   
            $start = $month = gw_strtotime(gw_date("Y-m-d"));
            $last_date = gw_date("Y-m-d",gw_strtotime($_POST['contract_history_to_date']));
           
            
            $end = gw_strtotime($last_date);
         
            
            
            $biling_cycle_invoice_date = gw_date("Y-m-d");
            
            $rand11 = rand(100000,999999);
            $zz=1;
            if(gw_rel($month , '<=',  $end))
            {

                $total = gw_num($_POST['auto_units']) * gw_num($_POST['auto_rate']);
                 $rand_invoice_no11 = "INV/".gw_date("Y")."-".$rand11."-".$zz;
                 
                $us_item_sql55 = "INSERT INTO `contract_invoice`
                (
                    contract_id,
                    type,
                    contract_id_line,
                    invoice_no,
                    invoice_date,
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
            
             
    
                $zz++;
            } 
    	}
    
    
    
    
    // start new code
                                       $his_ststs = ['confirmed', 'reserved'];
                                       $his_ststs = gw_implode("','", $his_ststs);
                                       $res_n_code = mysql_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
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
                                        
                                        $res_ckn_code = mysql_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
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
                                                        $data['tax_rate'] = $vat_dets['vat'];
                                        }
                                        
                                        $data['invoice_date'] = gw_date('Y-m-d');
                                        $data['invoice_due_date'] = gw_date('Y-m-d'); 
                                        $data['invoice_billing_period_start'] = gw_date('Y-m-d');
                                        $data['invoice_billing_period_end'] = gw_date('Y-m-d');
                                        
                                        $total = gw_num($_POST['auto_units']) * gw_num($_POST['auto_rate']);
                                        $data['invoice_sub_total'] = $total;
                                        $data['invoice_net_total'] = $total;
                                        $data['balance_amount'] =  $total;
                                        $data['auto_billing_remarks'] =  $_POST['auto_billing_remarks'];
                                       
                                        $sqlquery = "INSERT INTO  invoice (invoice_no,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_net_total, invoice_notes, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}', '{$data['invoice_net_total']}', '{$data['auto_billing_remarks']}', '{$created_user_type}', '{$created_user}', '{$data['balance_amount']}', '{$data['invoice_type']}')";
                                        // echo $sqlquery;
                                        // die();
                                        $query= mysql_query($sqlquery,$link);
                                        
                                   
                         
                                        if($query) {
                                        
                                         $last_id = mysql_insert_id();
            gateway_capture_invoice_rate($last_id,$link);
            gateway_auto_invoice_log($last_id,'Generated','Invoice generated',$link);   
                                         $ii_date=gw_date('Y-m-d');
                                         $ii_type=$_POST['auto_item_type'];
                                         $ii_item=$_POST['auto_item'];
                                         $ii_desc=$_POST['auto_description'];
                                         $ii_unit=$_POST['auto_units'];
                                         $ii_rate=$_POST['auto_rate'];
                                         $ii_total=$total;
                                         
                                        $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_type','$ii_item','$ii_desc','$ii_unit','$ii_rate','$ii_total')";
                                           
                                        $result_itm_qry=mysql_query($item_sql,$link); 
                                        
                                        
                                    }
                                        
    // end code 
    


    $result = array();
    $result['result'] = "success";
        
    echo json_encode($result);
    die();
}


?>
