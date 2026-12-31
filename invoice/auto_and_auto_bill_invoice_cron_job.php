<?php require_once __DIR__ . '/../php_compat.php';
  // Financial generation is a CLI-only scheduler operation.
  if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Run this invoice scheduler from PHP CLI.'); }
  require __DIR__.'/../config.php';
  require_once __DIR__.'/exchange_rate_helpers.php';
  require_once __DIR__.'/invoice_vat_helpers.php';
  require_once __DIR__.'/biller_template_resolver.php';
  function gateway_cron_query($sql, $link) {
      $result=mysql_query($sql,$link);
      if($result===false) throw new RuntimeException(mysql_error($link));
      return $result;
  }
  $lockName='gateway-auto-invoice:'.DB_DATABASE;
  $lock=gateway_cron_query("SELECT GET_LOCK('".mysql_real_escape_string($lockName,$link)."',0) AS acquired",$link);
  $lockRow=mysql_fetch_assoc($lock);
  if((int)$lockRow['acquired']!==1) { echo "Another invoice run is active.\n"; exit(0); }
  $generated=0;
  $invoiceColumns=array();
  $columnsResult=gateway_cron_query('SHOW COLUMNS FROM invoice',$link);
  while($column=mysql_fetch_assoc($columnsResult)) $invoiceColumns[$column['Field']]=true;
  try {

   
     $current_date = gateway_invoice_business_date($link);
   


    $getRowCronInvoices = gateway_cron_query("SELECT * FROM cron_invoice WHERE invoice_date <= '$current_date' AND invoice_date > '0000-00-00' ORDER BY invoice_date,invoice_id LIMIT 100", $link);
 
    while ($cron_invoice_row = mysql_fetch_array($getRowCronInvoices)) {
        $data=array();
        
            gateway_cron_query('START TRANSACTION',$link);
            // Lock and re-read: an editor may have replaced the schedule since selection.
            $pending=gateway_cron_query('SELECT * FROM cron_invoice WHERE invoice_id='.(int)$cron_invoice_row['invoice_id']." AND invoice_date <= '$current_date' FOR UPDATE",$link);
            $cron_invoice_row=mysql_fetch_assoc($pending);
            if(!$cron_invoice_row) { gateway_cron_query('ROLLBACK',$link); continue; }
            if(!empty($cron_invoice_row['invoice_schedule_uid'])) {
                $duplicate=gateway_cron_query("SELECT invoice_id FROM invoice WHERE invoice_schedule_uid='".mysql_real_escape_string($cron_invoice_row['invoice_schedule_uid'],$link)."' AND invoice_date='".mysql_real_escape_string($cron_invoice_row['invoice_date'],$link)."' LIMIT 1",$link);
                if(mysql_num_rows($duplicate)){
                    gateway_cron_query('DELETE FROM cron_invoice_details WHERE invoice_id='.(int)$cron_invoice_row['invoice_id'],$link);
                    gateway_cron_query('DELETE FROM cron_invoice WHERE invoice_id='.(int)$cron_invoice_row['invoice_id'],$link);
                    gateway_cron_query('COMMIT',$link);continue;
                }
            }
            $detailsCheck=gateway_cron_query('SELECT COUNT(*) AS total, SUM(invoice_item_total) AS item_sum FROM cron_invoice_details WHERE invoice_id='.(int)$cron_invoice_row['invoice_id'],$link);
            $detailsCount=mysql_fetch_assoc($detailsCheck);
            if(!(int)$detailsCount['total']) throw new RuntimeException('Scheduled invoice has no items; retained for correction.');
                            $his_ststs = ['confirmed', 'reserved'];
                            $his_ststs = gw_implode("','", $his_ststs);
                            $res_n_code = gateway_cron_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
                            
                            $n_code = mysql_fetch_array($res_n_code);
                            
                            $year = gw_substr($current_date,0,4);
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
                            $res_ckn_code = gateway_cron_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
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
                            $data['deal_id'] = $cron_invoice_row['deal_id'];
                            $data['lead_id']= $cron_invoice_row['lead_id'];
                            $data['invoice_ref_no']  = $cron_invoice_row['invoice_ref_no'];
                            $data['invoice_customer_name'] = $cron_invoice_row['invoice_customer_name'];
                            $data['invoice_customer_address'] = $cron_invoice_row['invoice_customer_address'];
                            $data['invoice_customer_contact'] = $cron_invoice_row['invoice_customer_contact'];
                            $data['invoice_complex'] = $cron_invoice_row['invoice_complex'];
                            $data['invoice_sub_division'] = $cron_invoice_row['invoice_sub_division'];
                            $data['invoice_unit'] = $cron_invoice_row['invoice_unit'];
                            $data['invoice_owner'] = $cron_invoice_row['invoice_owner'];
                            
                            $data['invoice_type'] = $cron_invoice_row['invoice_type'];
                            
                            $data['invoice_developer'] = $cron_invoice_row['invoice_developer'];
                            // Follow the unit's current Owner/Tenant biller: if the unit's biller profile was
                            // changed after the plan was saved, the invoice must use the new one (and its VAT rule below).
                            // Sale vs rent comes from the contract (scheduled rows keep the booking id in lead_id);
                            // if it can't be determined, the biller saved with the plan is kept.
                            $schedule_type = !empty($cron_invoice_row['invoice_sale_type']) ? $cron_invoice_row['invoice_sale_type'] : '';
                            if (gateway_invoice_transaction_type($schedule_type) === '') {
                                $contract_type_result = gateway_cron_query('SELECT contract_type FROM tbl_contract WHERE contract_booking_id='
                                    .(int)$cron_invoice_row['lead_id'].' ORDER BY contract_id DESC LIMIT 1', $link);
                                $contract_type_row = $contract_type_result ? mysql_fetch_assoc($contract_type_result) : false;
                                $schedule_type = $contract_type_row ? $contract_type_row['contract_type'] : '';
                            }
                            $current_unit_biller = gateway_invoice_transaction_type($schedule_type) !== ''
                                ? gateway_unit_biller_profile((int)$cron_invoice_row['invoice_unit'], $schedule_type, $link)
                                : false;
                            // The plan's own invoice template also stays after a biller change (empty = biller default).
                            $plan_template = isset($cron_invoice_row['invoice_template']) ? (string)$cron_invoice_row['invoice_template'] : '';
                            if ($current_unit_biller && (int)$current_unit_biller['biller_profile_id'] !== (int)$cron_invoice_row['invoice_developer']) {
                                $plan_template = gateway_biller_offered_invoice_template($current_unit_biller, $plan_template, $link);
                            }
                            $data['invoice_template'] = $plan_template === '' ? null : $plan_template;
                            if ($current_unit_biller) $data['invoice_developer'] = (int)$current_unit_biller['biller_profile_id'];
                            
                            $data['tax_id'] = $cron_invoice_row['tax_id'];
            
                            $data['invoice_date'] = $cron_invoice_row['invoice_date'];
                            $data['invoice_due_date'] =  $cron_invoice_row['invoice_due_date']; 
                            $data['invoice_billing_period_start'] = !empty($cron_invoice_row['invoice_billing_period_start']) ? $cron_invoice_row['invoice_billing_period_start'] : $cron_invoice_row['invoice_date'];
                            $data['invoice_billing_period_end'] = !empty($cron_invoice_row['invoice_billing_period_end']) ? $cron_invoice_row['invoice_billing_period_end'] : $cron_invoice_row['invoice_date'];
                            $data['invoice_sub_total'] = $cron_invoice_row['invoice_sub_total'];
                            $data['invoice_net_total'] = $cron_invoice_row['invoice_net_total'];
                            $data['created_user_type'] = $cron_invoice_row['created_user_type'];
                            $data['created_user'] = $cron_invoice_row['created_user'];
                            $data['balance_amount'] =  $cron_invoice_row['balance_amount'];
                            $data['auto_billing_remarks'] =  (isset($cron_invoice_row['auto_billing_remarks']) ? $cron_invoice_row['auto_billing_remarks'] : '');
                            
                            // Preserve optional invoice snapshots when present in both schemas.
                            foreach($cron_invoice_row as $key=>$value) {
                                if(gw_strpos($key,'invoice_')===0 && !gw_in_array($key,array('invoice_id','invoice_no'),true) && isset($invoiceColumns[$key]) && !gw_array_key_exists($key,$data)) $data[$key]=$value;
                            }
                            $stored_biller = gateway_biller_with_invoice_template(
                                gateway_saved_invoice_biller($data['invoice_developer'], 0, '', $link), $plan_template);
                            if (gateway_biller_invoice_layout($stored_biller) === 'pfm_ot_tax') {
                                $vat = gateway_invoice_pfm_vat($stored_biller, $link);
                                if (!$vat) throw new RuntimeException('Configure the 10% VAT master tax for the scheduled invoice biller.');
                                if (!isset($invoiceColumns['invoice_tax'], $invoiceColumns['invoice_tax_percentage'])) {
                                    throw new RuntimeException('The invoice table is missing VAT fields.');
                                }
                                $data = array_replace($data, gateway_invoice_tax_totals($detailsCount['item_sum'], $vat['tax_rate'], true));
                                $data['tax_id'] = (int)$vat['id'];
                                $data['invoice_vat'] = $vat['tax_name'];
                                $data['invoice_tax_percentage'] = (float)$vat['tax_rate'];
                                $data['balance_amount'] = $data['invoice_net_total'];
                            } elseif (gateway_invoice_layout_is_non_tax($stored_biller)) {
                                gateway_invoice_remove_vat($data);
                            }
                            $numericFields=array('lead_id','deal_id','tax_id','invoice_developer','invoice_complex','invoice_sub_division','invoice_unit','invoice_sub_total','invoice_net_total','created_user_type','created_user','balance_amount');
                            $insertColumns=array(); $insertValues=array();
                            foreach($data as $key=>$value) {
                                if(!isset($invoiceColumns[$key])) continue;
                                if(gw_in_array($key,$numericFields,true) && ($value===null || $value==='')) $value=0;
                                $insertColumns[]='`'.$key.'`';
                                $insertValues[]=$value===null ? 'NULL' : "'".mysql_real_escape_string((string)$value,$link)."'";
                            }
                            $sqlquery='INSERT INTO invoice ('.gw_implode(',',$insertColumns).') VALUES ('.gw_implode(',',$insertValues).')';
                            $query= gateway_cron_query($sqlquery,$link);
                            if($query) {
                            
                             $last_id = mysql_insert_id();
                            gateway_capture_invoice_rate($last_id,$link);
                            gateway_auto_invoice_log($last_id,'Generated','Scheduled auto invoice generated',$link);   
                            // $ii_date=date('Y-m-'.$_POST['auto_item_day']);
                            
                            
                        $getRowCronInvoicesDetails = gateway_cron_query("SELECT * FROM cron_invoice_details WHERE invoice_id = '".$cron_invoice_row['invoice_id']."'", $link);
 
                        while ($cron_invoice_details_row = mysql_fetch_array($getRowCronInvoicesDetails)) {
                             $ii_date=mysql_real_escape_string($cron_invoice_details_row['invoice_item_date'],$link);
                              $ii_due=!empty($cron_invoice_details_row['invoice_item_due_date']) ? "'".mysql_real_escape_string($cron_invoice_details_row['invoice_item_due_date'],$link)."'" : 'NULL';
                             $ii_type=mysql_real_escape_string($cron_invoice_details_row['invoice_item_type'],$link);
                             $ii_item=(int)$cron_invoice_details_row['invoice_item'];
                             $ii_desc=mysql_real_escape_string($cron_invoice_details_row['invoice_item_desc'],$link);
                             $ii_unit=mysql_real_escape_string($cron_invoice_details_row['invoice_item_unit'],$link);
                             $ii_rate=mysql_real_escape_string($cron_invoice_details_row['invoice_item_rate'],$link);
                             $ii_total=mysql_real_escape_string($cron_invoice_details_row['invoice_item_total'],$link);
                             $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_due_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date',$ii_due,'$ii_type','$ii_item','$ii_desc','$ii_unit','$ii_rate','$ii_total')";
                             $result_itm_qry=gateway_cron_query($item_sql,$link); 
                             
                             $last_det_id = mysql_insert_id();

                             $us_item_sql = "INSERT INTO `invoice_user_stamp` (invoice_id, invoice_detail_id, created_user_type, created_user, module) VALUES ('$last_id', '$last_det_id', '{$cron_invoice_row['created_user_type']}', '{$cron_invoice_row['created_user']}', 'Add')";
                            // // echo $us_item_sql;die();
            
                             $result_usitm_qry=gateway_cron_query($us_item_sql,$link);
                      }
                      
                      
                      
                            
                            
            }
            
            
            
            // start update  and delete code reapite cycle 
                     
                       $cycleTable=gateway_cron_query("SHOW TABLES LIKE 'contract_billingcyclesetup'",$link);
                       if(mysql_num_rows($cycleTable)) {
                           gateway_cron_query("UPDATE contract_billingcyclesetup SET repeat_cycle=GREATEST(COALESCE(repeat_cycle,0)-1,0),cycle_completed=COALESCE(cycle_completed,0)+1,cycle_left=GREATEST(COALESCE(cycle_left,0)-1,0) WHERE contract_id='".(int)$cron_invoice_row['contract_id']."'",$link);
                       }
                $sql_upd15 = "delete from `cron_invoice` where invoice_id  = '".$cron_invoice_row['invoice_id']."'  ";
    	          gateway_cron_query($sql_upd15,$link); 
    	      	$sql_upd16 = "delete from `cron_invoice_details` where invoice_id  = '".$cron_invoice_row['invoice_id']."'  ";
    	          gateway_cron_query($sql_upd16,$link); 


            
            gateway_cron_query('COMMIT',$link);
            $generated++;
            // end update and delete code 
          
    }
  
    
 
  } catch (Exception $e) {
      mysql_query('ROLLBACK',$link);
      error_log('Auto invoice scheduler failed: '.$e->getMessage());
      fwrite(STDERR,'Auto invoice failed; schedule retained: '.$e->getMessage().PHP_EOL);
      mysql_query("SELECT RELEASE_LOCK('".mysql_real_escape_string($lockName,$link)."')",$link);
      exit(1);
  }
  gateway_cron_query("SELECT RELEASE_LOCK('".mysql_real_escape_string($lockName,$link)."')",$link);
  echo 'Generated '.$generated.' invoice(s).'.PHP_EOL;
?>