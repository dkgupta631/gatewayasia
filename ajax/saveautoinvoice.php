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

   $his_ststs = ['confirmed', 'reserved'];
                            $his_ststs = gw_implode("','", $his_ststs);
// echo "<pre>POST==";print_r($_POST);
// die('@@@');

        /// start  code
  
                      
                        $invoice_date =  $_POST['invoice_date'];
                            
                            
                        if(gw_strtotime($invoice_date) > gw_strtotime(gw_date('Y-m-d'))) 
                        {
                            
                    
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
                            $data['invoice_type'] = "auto_invoice";
                            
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
                            
                            
                           // $data['invoice_date'] = date('Y-m-'.$_POST['auto_invoice_day']);
                            $data['invoice_date'] = $invoice_date;
                           // $data['invoice_due_date'] = date('Y-m-'.$_POST['auto_due_day']); 
                            $data['invoice_due_date'] = $invoice_date; 
                            $data['invoice_billing_period_start'] = $invoice_date;
                            $data['invoice_billing_period_end'] = $invoice_date;
                            
                            $total = gw_num($_POST['units']) * gw_num($_POST['rate']);
                            $data['invoice_sub_total'] = $total;
                            $data['invoice_net_total'] = $total;
                            $data['balance_amount'] =  $total;
                            
                            $data['contract_id']=$_POST['contractid'];
                            
                            $sqlquery = "INSERT INTO cron_invoice (invoice_no,contract_id,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_net_total, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}', '{$data['contract_id']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}', '{$data['invoice_net_total']}', '{$created_user_type}', '{$created_user}', '{$data['balance_amount']}', '{$data['invoice_type']}')";

                            
                           
                           
                            $query= mysql_query($sqlquery,$link);
                         
                            if($query) {
                            
                                     $last_id = mysql_insert_id();   
                                    // $ii_date=date('Y-m-'.$_POST['auto_item_day']);
                                     $ii_date=$invoice_date;
                                     $ii_type=$_POST['item_type'];
                                     $ii_item=$_POST['invoice_item'];
                                     $ii_unit=$_POST['units'];
                                     $ii_rate=$_POST['rate'];
                                     $ii_total=$total;
                                     
                                    $item_sql = "INSERT INTO `cron_invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_type','$ii_item','$ii_unit','$ii_rate','$ii_total')";
                                  
                                    $result_itm_qry=mysql_query($item_sql,$link); 
                            
                         }
                          
     
                          
        
  

                            
                          
                        }else{
                            
                             if(gw_strtotime($invoice_date)==gw_strtotime(gw_date('Y-m-d')))
                             {
                                 
                                         $res_n_code = mysql_query("SELECT * FROM  invoice ORDER BY invoice_id DESC LIMIT 1",$link);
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
                                            $data['invoice_type'] = "auto_invoice";
                                            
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
                                            
                                            
                                           // $data['invoice_date'] = date('Y-m-'.$_POST['auto_invoice_day']);
                                            $data['invoice_date'] = $invoice_date;
                                           // $data['invoice_due_date'] = date('Y-m-'.$_POST['auto_due_day']); 
                                            $data['invoice_due_date'] = $invoice_date; 
                                            $data['invoice_billing_period_start'] = $invoice_date;
                                            $data['invoice_billing_period_end'] = $invoice_date;
                                            
                                            $total = gw_num($_POST['units']) * gw_num($_POST['rate']);
                                            $data['invoice_sub_total'] = $total;
                                            $data['invoice_net_total'] = $total;
                                            $data['balance_amount'] =  $total;
                                            
                                            $data['contract_id']=$_POST['contractid'];
                                            
                                            $sqlquery = "INSERT INTO invoice (invoice_no,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_net_total, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}', '{$data['invoice_net_total']}', '{$created_user_type}', '{$created_user}', '{$data['balance_amount']}', '{$data['invoice_type']}')";
                
                                            $query= mysql_query($sqlquery,$link);
                                         
                                            if($query) {
                                            
                                                     $last_id = mysql_insert_id();
            gateway_capture_invoice_rate($last_id,$link);
            gateway_auto_invoice_log($last_id,'Generated','Invoice generated',$link);   
                                                    // $ii_date=date('Y-m-'.$_POST['auto_item_day']);
                                                     $ii_date=$invoice_date;
                                                     $ii_type=$_POST['item_type'];
                                                     $ii_item=$_POST['invoice_item'];
                                                     $ii_unit=$_POST['units'];
                                                     $ii_rate=$_POST['rate'];
                                                     $ii_total=$total;
                                                     
                                                    $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_type','$ii_item','$ii_unit','$ii_rate','$ii_total')";
                                                  
                                                    $result_itm_qry=mysql_query($item_sql,$link); 
                                                    
                                                      $last_det_id = mysql_insert_id();

                                                     $us_item_sql = "INSERT INTO `invoice_user_stamp` (invoice_id, invoice_detail_id, created_user_type, created_user, module) VALUES ('$last_id', '$last_det_id', '{$cron_invoice_row['created_user_type']}', '{$cron_invoice_row['created_user']}', 'Add')";
                                                    // // echo $us_item_sql;die();
                                    
                                                     $result_usitm_qry=mysql_query($us_item_sql,$link);
                                                                    
                                            }
                                 
                             }
                        }
                     
                            
/// end code                    


if( $_POST['contractid'] !="")
{
    //Check contract id Record is exist in total table or not
    $recordExist11 = "SELECT count(auto_invoice_id) as TotalInvoiceCount,invoice_no  FROM contract_invoice where contract_id='".$_POST['contractid']."' and type=1 ";
    $result11 = mysql_query($recordExist11,$link);
    $row11 = mysql_fetch_array($result11);
    //echo "<pre>result11=";print_r($row11['TotalInvoiceCount']);die;
    if(gw_num($row11['TotalInvoiceCount']) >0 )
    { // //for after 1st record
        $zz= (gw_num($row11['TotalInvoiceCount']) + 1);
        $invoice_no_st11 = gw_explode("-",$row11['invoice_no']);
        if($invoice_no_st11){
            $rand11 = $invoice_no_st11[1];
            $rand_invoice_no = "INV/".gw_date("Y")."-".$rand11."-".$zz;
        }
    } else { //for 1st record
        $z=1;
        $rand = rand(100000,999999);
        $rand_invoice_no = "INV/".gw_date("Y")."-".$rand."-".$z;
    }
    //echo $rand_invoice_no;die;
    
    
    $us_item_sql = "INSERT INTO `contract_invoice`
    (
        contract_id,
        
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
        
        yes_no,	
        clone_day
    ) 
    VALUES (
        '".$_POST['contractid']."',
        
        '".$_POST['contract_id']."',
        '".$rand_invoice_no."',
        
        '".$_POST['invoice_date']."',
        '".$_POST['invoice_due_date']."',
        '".$_POST['item_date']."',
        
        '".$_POST['item_type']."',
        '".$_POST['invoice_item']."',
        '".$_POST['notesforpayment']."',
        
        '".$_POST['units']."',
        '".$_POST['rate']."',
        '".$_POST['total']."',
        '".$_POST['total']."',
        
        '".$_POST['yes_no']."',
        '".$_POST['invoice_day']."'
    )";
    //$result_usitm_qry=mysql_query($us_item_sql,$link);
    
    $result_usitm_qry = mysql_query($us_item_sql, $link) or die(mysql_error());
    
    
    //Check contract id Record is exist in total table or not
    $recordExist = "SELECT count(contract_invoice_total_id) as TotalContractCount FROM contract_invoice_total where contract_id='".$_POST['contractid']."' and type=1 ";
    $result = mysql_query($recordExist,$link);
    $row = mysql_fetch_array($result);
    //echo "<pre>result=";print_r($row['TotalContractCount']);die;
    if(gw_num($row['TotalContractCount']) >0 )
    {
        $sql_upd = "UPDATE 
            `contract_invoice_total` 
            set 
            total_contract_value = '".$_POST['total_contract_value']."', 
            total_invoice = '".$_POST['total_invoice']."', 
            total_oustanding = '".$_POST['total_oustanding']."' 
        where 
            contract_id = '".$_POST['contractid']."' and type=1  ";
		mysql_query($sql_upd,$link);
    } 
    else 
    {
        $ins_query = "INSERT INTO `contract_invoice_total`
        (
            contract_id,
            type,
            total_contract_value,
            total_invoice,
            total_oustanding
        ) 
        VALUES (
            '".$_POST['contractid']."',
            '1',
            '".$_POST['total_contract_value']."',
            '".$_POST['total_invoice']."',
            '".$_POST['total_oustanding']."'
        )";
    
        mysql_query($ins_query,$link);
    }
    

    
    
    
    $result = array();
    if($result_usitm_qry){
        $result['result'] = "success"; //success
        
    } else {
        $result['result'] = "fail"; //fail
    }
    echo json_encode($result);
    die();
}
?>
