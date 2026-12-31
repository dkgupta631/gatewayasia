<?php require_once __DIR__ . '/../php_compat.php';
function gateway_delete_query($sql,$link) {
    $q=mysql_query($sql,$link);if($q===false)throw new RuntimeException('The delete operation could not be completed.');return $q;
}
function gateway_delete_rows($sql,$link) {
    $q=gateway_delete_query($sql,$link);$rows=array();while($r=mysql_fetch_assoc($q))$rows[]=$r;return $rows;
}
function gateway_delete_permission($module,$session,$link) {
    if(empty($session['objLogin']['user_id']))return false;
    if((int)$session['login_type']===5)return true;
    $q=gateway_delete_query("SELECT p.`delete` FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$session['login_type']." AND m.module_name='".mysql_real_escape_string($module,$link)."' LIMIT 1",$link);
    $r=mysql_fetch_assoc($q);return $r && (int)$r['delete']===1;
}
function gateway_delete_button($type,$id,$session,$link,$label='') {
    $module=$type==='lead'?'Leads':'Sub Division Settings';
    if(!gateway_delete_permission($module,$session,$link))return '';
    $token=gw_htmlspecialchars($session['gateway_record_delete_token'],ENT_QUOTES,'UTF-8');
    $e=function($v){return gw_htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');};
    $linked=$type==='lead'?'Reservations|Deals|Contracts|Invoices and auto-invoice schedules|Receipts':'Deals|Contracts|Invoices|Receipts|Deposits';
    $plain='Delete this '.$type.($type==='lead'?' and all linked reservations, deals, contracts, invoices and receipts':' and its linked deals, contracts, invoices, receipts and deposits').'?';
    // data-gw-confirm* is rendered as the styled dialog by dist/js/gw-app-shell.js; the inline confirm() is only a fallback.
    return '<form method="post" action="'.WEB_URL.'booking/record_deletion.php" style="display:inline"'
        .' data-gw-confirm="'.$e('This permanently deletes the '.$type.' and everything linked to it:').'"'
        .' data-gw-confirm-title="'.$e('Delete '.$type.'?').'"'
        .' data-gw-confirm-subject="'.$e($label).'"'
        .' data-gw-confirm-list="'.$e($linked).'"'
        .' data-gw-confirm-note="'.$e('This cannot be undone.').'"'
        .' data-gw-confirm-ok="'.$e('Delete '.ucfirst($type)).'"'
        .' onsubmit="return confirm(\''.$plain.'\');"><input type="hidden" name="record_type" value="'.$type.'"><input type="hidden" name="record_id" value="'.(int)$id.'"><input type="hidden" name="token" value="'.$token.'"><button class="btn btn-danger" type="submit">Delete '.ucfirst($type).'</button></form>';
}
function gateway_delete_archive($table,$where,$session,$batch,$link) {
    foreach(gateway_delete_rows('SELECT * FROM `'.$table.'` WHERE '.$where.' FOR UPDATE',$link) as $r){
        $data=json_encode($r);if($data===false)throw new RuntimeException('Unable to preserve this record before deleting.');
        gateway_delete_query("INSERT INTO gateway_record_archive(batch_id,source_table,record_data,deleted_by,deleted_at) VALUES('".mysql_real_escape_string($batch,$link)."','".mysql_real_escape_string($table,$link)."','".mysql_real_escape_string($data,$link)."',".(int)$session['objLogin']['user_id'].",NOW())",$link);
    }
}
function gateway_delete_engine($table,$link) {
    $r=mysql_fetch_row(gateway_delete_query('SHOW CREATE TABLE `'.$table.'`',$link));
    if(!preg_match('/ENGINE=InnoDB\b/i',$r[1]))throw new RuntimeException('The database upgrade is required before deleting records.');
}
function gateway_contract_family($rows,$root) {
    $ids=array((int)$root);$changed=true;
    while($changed){$changed=false;foreach($rows as $row)if(gw_in_array((int)$row['master_contract_id'],$ids,true) && !gw_in_array((int)$row['contract_id'],$ids,true)){$ids[]=(int)$row['contract_id'];$changed=true;}}
    return $ids;
}
function gateway_delete_plan_apply($plan,$session,$batch,$link) {
    $counts=array();
    foreach($plan as $table=>$entry){$where='`'.$entry['key'].'` IN ('.gateway_lead_delete_ids($plan,$table).')';gateway_delete_archive($table,$where,$session,$batch,$link);$counts[$table]=gw_count($entry['rows']);}
    $last=array('receipt_adjustment','receipt_details','invoice_details','invoice_user_stamp','tbl_variable_utility_data','receipt','invoice','cron_invoice_details','cron_invoice','contract_invoice_items','contract_invoice','tbl_bill_details','tbl_bills','concierge_pm_msg_attachments','concierge_private_messages','tbl_contract','tbl_checklist_history','reservation','tbl_call_checklist');
    foreach(gw_array_merge(gw_array_diff(gw_array_keys($plan),$last),$last) as $table){if(!isset($plan[$table]))continue;$where='`'.$plan[$table]['key'].'` IN ('.gateway_lead_delete_ids($plan,$table).')';gateway_delete_query('DELETE FROM `'.$table.'` WHERE '.$where,$link);if(mysql_affected_rows($link)!==$counts[$table] || gateway_delete_rows('SELECT `'.$plan[$table]['key'].'` FROM `'.$table.'` WHERE '.$where,$link))throw new RuntimeException('Deletion verification failed. Nothing was deleted.');}
    return $counts;
}
function gateway_contract_delete_records(&$plan,$in,$bs,$session,$link) {
    gateway_lead_delete_add($plan,'tbl_contract','contract_id IN ('.$in.')',$link);
    $invoices=gateway_delete_rows("SELECT i.invoice_id FROM invoice i LEFT JOIN tbl_checklist_history cur ON cur.checlist_his_id=i.lead_id AND (i.deal_id=cur.checklist_forin_id OR i.deal_id=cur.checlist_his_id OR COALESCE(i.deal_id,0)=0) LEFT JOIN tbl_checklist_history old ON old.checlist_his_id=i.deal_id AND (i.lead_id=old.checklist_forin_id OR COALESCE(i.lead_id,0)=0) WHERE COALESCE(cur.checlist_his_id,old.checlist_his_id) IN ($bs) FOR UPDATE",$link);
    $ii=array();foreach($invoices as $i)$ii[]=(int)$i['invoice_id'];$ii=$ii?gw_implode(',',$ii):'0';
    gateway_lead_delete_add($plan,'invoice','invoice_id IN ('.$ii.')',$link);
    gateway_lead_delete_add($plan,'receipt_details','invoice_id IN ('.$ii.')',$link);
    $ri=array();foreach(isset($plan['receipt_details'])?$plan['receipt_details']['rows']:array() as $r)$ri[]=(int)$r['receipt_id'];
    gateway_lead_delete_add($plan,'receipt','deal_id IN ('.$bs.') OR receipt_id IN ('.($ri?gw_implode(',',$ri):'0').')',$link);
    $rs=gateway_lead_delete_ids($plan,'receipt');
    if(gateway_delete_rows("SELECT receipt_detail_id FROM receipt_details WHERE receipt_id IN ($rs) AND invoice_id NOT IN ($ii) LIMIT 1",$link))throw new RuntimeException('A receipt also pays another contract. Separate its allocations before deleting. Nothing was deleted.');
    gateway_lead_delete_add($plan,'receipt_details','receipt_id IN ('.$rs.')',$link);
    gateway_lead_delete_add($plan,'receipt_adjustment',"receipt_id IN ($rs) OR invoice_id IN ($ii) OR receipt_detail_id IN (".gateway_lead_delete_ids($plan,'receipt_details').')',$link);
    foreach(array('invoice'=>'Invoice','receipt'=>'Receipt') as $table=>$module)if(isset($plan[$table]) && !gateway_delete_permission($module,$session,$link))throw new RuntimeException($module.' delete permission is required.');
    foreach(array('invoice_details','invoice_user_stamp','tbl_variable_utility_data') as $table)gateway_lead_delete_add($plan,$table,'invoice_id IN ('.$ii.')',$link);
    foreach(array('cron_invoice','contract_invoice') as $table)gateway_lead_delete_add($plan,$table,'contract_id IN ('.$in.')',$link);
    gateway_lead_delete_add($plan,'cron_invoice_details','invoice_id IN ('.gateway_lead_delete_ids($plan,'cron_invoice').')',$link);
    gateway_lead_delete_add($plan,'contract_invoice_items','auto_invoice_id IN ('.gateway_lead_delete_ids($plan,'contract_invoice').')',$link);
    foreach(array('contract_billing'=>'contract_id','contract_unit_history'=>'contract_id','tbl_contract_meter'=>'contract_id','tbl_utility_contract'=>'utility_contract_ids','contract_invoice_total'=>'contract_id','contract_user_stamp'=>'contract_id','deposit_history'=>'contract_id','contract_deposit'=>'deposit_bill_contract_id','tbl_bills'=>'conract_id','parking_allocations'=>'contractid','contract_dependencies'=>'contract_id','contract_items'=>'contract_id','agent_commission'=>'commission_contract_id','complaints'=>'contract_id','messages'=>'contract_id','tbl_monthly_bills'=>'contract_id','tbl_payment_installment'=>'contract_id_f','concierge_private_messages'=>'pm_contract','tbl_add_complain'=>'contract_id') as $table=>$column)gateway_lead_delete_add($plan,$table,$column.' IN ('.$in.')',$link);
    gateway_lead_delete_add($plan,'tbl_bill_details','bill_id IN ('.gateway_lead_delete_ids($plan,'tbl_bills').')',$link);
    gateway_lead_delete_add($plan,'payment_transactions',"payment_bill_type='contract_payment' AND payment_bill_id IN (".gateway_lead_delete_ids($plan,'tbl_bills').')',$link);
    gateway_lead_delete_add($plan,'concierge_pm_msg_attachments','pm_id IN ('.gateway_lead_delete_ids($plan,'concierge_private_messages').')',$link);
}
function gateway_delete_contract_tree($id,$session,$scope,$link) {
    if((int)$id<1 || !gateway_delete_permission('Contract',$session,$link))throw new RuntimeException('You do not have permission to delete this contract.');
    gateway_delete_engine('gateway_record_archive',$link);
    $lock=mysql_fetch_row(gateway_delete_query("SELECT GET_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."',10)",$link));
    if((int)$lock[0]!==1)throw new RuntimeException('Invoices are being processed. Please try again shortly.');
    gateway_delete_query('START TRANSACTION',$link);
    try{
        $all=gateway_delete_rows('SELECT contract_id,master_contract_id FROM tbl_contract FOR UPDATE',$link);$ids=gateway_contract_family($all,$id);$in=gw_implode(',',$ids);
        $rows=gateway_delete_rows("SELECT t.*,h.checklist_forin_id FROM tbl_contract t JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=t.contract_id) LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(t.contract_entity_id,0),h.history_unit) LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),h.histor_building) WHERE t.contract_id IN ($in) AND ($scope) FOR UPDATE",$link);
        if(gw_count($rows)!==gw_count($ids))throw new RuntimeException('A contract in this family is unavailable in your assigned property.');
        $bookings=array();$root=null;foreach($rows as $r){$bookings[]=(int)$r['contract_booking_id'];if((int)$r['contract_id']===(int)$id)$root=$r;}
        $bs=gw_implode(',',gw_array_unique($bookings));
        foreach($rows as $r)if((int)$r['checklist_forin_id']!==(int)$root['checklist_forin_id'])throw new RuntimeException('The contract family crosses client accounts. Nothing was deleted.');
        if(gateway_delete_rows("SELECT contract_id FROM tbl_contract WHERE contract_booking_id IN ($bs) AND contract_id NOT IN ($in) LIMIT 1",$link))throw new RuntimeException('A booking is shared outside this contract family.');
        $plan=array();gateway_contract_delete_records($plan,$in,$bs,$session,$link);$batch=bin2hex(openssl_random_pseudo_bytes(16));$counts=gateway_delete_plan_apply($plan,$session,$batch,$link);
        gateway_delete_archive('tbl_checklist_history','checlist_his_id IN ('.$bs.')',$session,$batch,$link);
        gateway_delete_query('UPDATE tbl_checklist_history SET contract_generated_status=0 WHERE checlist_his_id IN ('.$bs.')',$link);
        foreach($rows as $r)if($r['contract_type']==='rental' && (int)$r['inhouse_status']===1 && (int)$r['contract_entity_id']>0){$unit=(int)$r['contract_entity_id'];if(!gateway_delete_rows("SELECT contract_id FROM tbl_contract WHERE contract_entity_id=$unit AND contract_type='rental' AND inhouse_status=1 LIMIT 1",$link)){gateway_delete_engine('tbl_add_unit',$link);gateway_delete_archive('tbl_add_unit','uid='.$unit,$session,$batch,$link);gateway_delete_query('UPDATE tbl_add_unit SET rent_status=0 WHERE uid='.$unit,$link);}}
        gateway_delete_query('COMMIT',$link);$out=array('batch'=>$batch,'counts'=>$counts,'message'=>gw_count($ids).' contract(s) and their linked invoices, receipts and deposits deleted. The lead and bookings are retained.','type'=>$root['contract_type'],'deal_id'=>(int)$root['checklist_forin_id']);
    }catch(Exception $e){mysql_query('ROLLBACK',$link);mysql_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);throw $e;}
    gateway_delete_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);return $out;
}

function gateway_lead_delete_add(&$plan,$table,$where,$link) {
    if(!$where)return;
    $rows=gateway_delete_rows('SELECT * FROM `'.$table.'` WHERE '.$where.' FOR UPDATE',$link);
    if(!$rows)return;
    $keys=gateway_delete_rows('SHOW KEYS FROM `'.$table."` WHERE Key_name='PRIMARY'",$link);
    if(gw_count($keys)!==1 && $table!=='tbl_monthly_bills')throw new RuntimeException('Unsupported related record: '.$table);
    $pk=gw_count($keys)===1?$keys[0]['Column_name']:'contract_id';
    gateway_delete_engine($table,$link);
    if(!isset($plan[$table]))$plan[$table]=array('key'=>$pk,'rows'=>array());
    foreach($rows as $row){if($table==='tbl_monthly_bills')$plan[$table]['rows'][]=$row;else $plan[$table]['rows'][(int)$row[$pk]]=$row;}
}
function gateway_lead_delete_ids($plan,$table) {
    if(!isset($plan[$table]))return '0';$ids=array();foreach($plan[$table]['rows'] as $row)$ids[]=(int)$row[$plan[$table]['key']];return gw_implode(',',gw_array_unique($ids));
}
function gateway_lead_delete_plan($id,$session,$link,$allowDeal=false) {
    if(!$allowDeal && !gateway_delete_permission('Leads',$session,$link))throw new RuntimeException('You do not have permission to delete leads.');
    $root=gateway_delete_rows('SELECT * FROM tbl_call_checklist WHERE call_checklist_id='.(int)$id.' FOR UPDATE',$link);
    if(gw_count($root)!==1 || (!$allowDeal && (int)$root[0]['direct_lead']===1))throw new RuntimeException('This lead is unavailable. Reload the lead list.');
    $owner=(int)$root[0]['user_id'];
    if((int)$session['login_type']!==5 && $owner!==(int)$session['objLogin']['user_id'])throw new RuntimeException('This lead is unavailable in your account.');
    $plan=array();gateway_lead_delete_add($plan,'tbl_call_checklist','call_checklist_id='.(int)$id,$link);
    do{$before=gw_count($plan['tbl_call_checklist']['rows']);gateway_lead_delete_add($plan,'tbl_call_checklist','lead_id IN ('.gateway_lead_delete_ids($plan,'tbl_call_checklist').')',$link);}while($before!==gw_count($plan['tbl_call_checklist']['rows']));
    foreach($plan['tbl_call_checklist']['rows'] as $row)if((int)$row['user_id']!==$owner)throw new RuntimeException('A linked deal belongs to another account. Nothing was deleted.');
    $party=gateway_lead_delete_ids($plan,'tbl_call_checklist');
    gateway_lead_delete_add($plan,'reservation','lead_id IN ('.$party.')',$link);
    foreach(isset($plan['reservation'])?$plan['reservation']['rows']:array() as $row)if((int)$row['user_id']!==$owner)throw new RuntimeException('A reservation belongs to another account. Nothing was deleted.');
    $reserve=gateway_lead_delete_ids($plan,'reservation');
    if(isset($plan['reservation']) && gateway_delete_rows('SELECT call_checklist_id FROM tbl_call_checklist WHERE reservation_id IN ('.$reserve.') AND call_checklist_id NOT IN ('.$party.') LIMIT 1',$link))throw new RuntimeException('A reservation is shared with another lead. Nothing was deleted.');
    gateway_lead_delete_add($plan,'tbl_checklist_history','checklist_forin_id IN ('.$party.')',$link);
    $history=gateway_lead_delete_ids($plan,'tbl_checklist_history');
    gateway_lead_delete_add($plan,'tbl_contract','contract_booking_id IN ('.$history.')',$link);
    $contracts=gateway_lead_delete_ids($plan,'tbl_contract');
    // Only real master contracts of this lead count: with no contracts the id list is "0", and
    // master_contract_id=0 means "no master", which would wrongly match every standalone contract.
    if(isset($plan['tbl_contract']) && gateway_delete_rows('SELECT contract_id FROM tbl_contract WHERE master_contract_id>0 AND master_contract_id IN ('.$contracts.') AND contract_id NOT IN ('.$contracts.') LIMIT 1',$link))throw new RuntimeException('A subcontract belongs to another lead. Nothing was deleted.');
    foreach(array('tbl_contract'=>'Contract','invoice'=>'Invoice','receipt'=>'Receipt') as $table=>$module){
        if($table==='tbl_contract' && isset($plan[$table]) && !gateway_delete_permission($module,$session,$link))throw new RuntimeException('Contract delete permission is required to delete this lead.');
    }
    // Match both current (booking, party) and legacy (party, booking) invoice keys.
    $invoiceWhere="((lead_id IN ($history) AND (deal_id IN ($party) OR deal_id IN ($history) OR COALESCE(deal_id,0)=0)) OR (deal_id IN ($history) AND (lead_id IN ($party) OR COALESCE(lead_id,0)=0)) OR (lead_id IN ($party) AND COALESCE(deal_id,0)=0 AND NOT EXISTS (SELECT 1 FROM tbl_checklist_history independent_booking WHERE independent_booking.checlist_his_id=invoice.lead_id)))";
    gateway_lead_delete_add($plan,'invoice',$invoiceWhere,$link);
    gateway_lead_delete_add($plan,'cron_invoice','contract_id IN ('.$contracts.')',$link);
    gateway_lead_delete_add($plan,'contract_invoice','contract_id IN ('.$contracts.')',$link);
    $invoices=gateway_lead_delete_ids($plan,'invoice');
    gateway_lead_delete_add($plan,'receipt_details','invoice_id IN ('.$invoices.')',$link);
    $receiptIds=array();foreach(isset($plan['receipt_details'])?$plan['receipt_details']['rows']:array() as $row)$receiptIds[]=(int)$row['receipt_id'];
    $receiptWhere='lead_id IN ('.$party.') OR (deal_id IN ('.$history.') AND COALESCE(lead_id,0)=0) OR receipt_id IN ('.($receiptIds?gw_implode(',',$receiptIds):'0').')';
    gateway_lead_delete_add($plan,'receipt',$receiptWhere,$link);
    $receipts=gateway_lead_delete_ids($plan,'receipt');
    if(gateway_delete_rows("SELECT receipt_detail_id FROM receipt_details WHERE receipt_id IN ($receipts) AND invoice_id NOT IN ($invoices) LIMIT 1",$link))throw new RuntimeException('A receipt pays invoices outside this lead. Nothing was deleted.');
    gateway_lead_delete_add($plan,'receipt_details','receipt_id IN ('.$receipts.')',$link);
    foreach(array('invoice'=>'Invoice','receipt'=>'Receipt') as $table=>$module)if(isset($plan[$table]) && !gateway_delete_permission($module,$session,$link))throw new RuntimeException($module.' delete permission is required to delete this lead.');
    $detail=gateway_lead_delete_ids($plan,'receipt_details');
    gateway_lead_delete_add($plan,'receipt_adjustment',"receipt_id IN ($receipts) OR invoice_id IN ($invoices) OR receipt_detail_id IN ($detail) OR lead_id IN ($party)",$link);
    gateway_lead_delete_add($plan,'invoice_details','invoice_id IN ('.$invoices.')',$link);
    gateway_lead_delete_add($plan,'invoice_user_stamp','invoice_id IN ('.$invoices.')',$link);
    gateway_lead_delete_add($plan,'tbl_variable_utility_data','invoice_id IN ('.$invoices.')',$link);
    gateway_lead_delete_add($plan,'cron_invoice_details','invoice_id IN ('.gateway_lead_delete_ids($plan,'cron_invoice').')',$link);
    gateway_lead_delete_add($plan,'contract_invoice_items','auto_invoice_id IN ('.gateway_lead_delete_ids($plan,'contract_invoice').')',$link);
    $contractTables=array('contract_billing'=>'contract_id','contract_unit_history'=>'contract_id','tbl_contract_meter'=>'contract_id','tbl_utility_contract'=>'utility_contract_ids','contract_invoice_total'=>'contract_id','contract_user_stamp'=>'contract_id','deposit_history'=>'contract_id','contract_deposit'=>'deposit_bill_contract_id','tbl_bills'=>'conract_id','parking_allocations'=>'contractid','contract_dependencies'=>'contract_id','contract_items'=>'contract_id','agent_commission'=>'commission_contract_id','complaints'=>'contract_id','messages'=>'contract_id','tbl_monthly_bills'=>'contract_id','tbl_payment_installment'=>'contract_id_f','concierge_private_messages'=>'pm_contract');
    foreach($contractTables as $table=>$column)gateway_lead_delete_add($plan,$table,$column.' IN ('.$contracts.')',$link);
    gateway_lead_delete_add($plan,'payment_transactions',"payment_bill_type='contract_payment' AND payment_bill_id IN (".gateway_lead_delete_ids($plan,'tbl_bills').')',$link);
    gateway_lead_delete_add($plan,'tbl_bill_details','bill_id IN ('.gateway_lead_delete_ids($plan,'tbl_bills').')',$link);
    gateway_lead_delete_add($plan,'concierge_pm_msg_attachments','pm_id IN ('.gateway_lead_delete_ids($plan,'concierge_private_messages').')',$link);
    foreach(array('documents'=>'lead_id','tbl_visitor'=>'lead_id','tbl_add_complain'=>'lead_id','tbl_call_plan'=>'call_plan_checklist_id','tbl_lead_history'=>'history_lead_id','tbl_tenancy_form'=>'checklist_id','tbl_lead_social_media'=>'lead_social_lead_id') as $table=>$column)gateway_lead_delete_add($plan,$table,$column.' IN ('.$party.')',$link);
    gateway_lead_delete_add($plan,'tbl_add_complain','contract_id IN ('.$contracts.')',$link);
    gateway_lead_delete_add($plan,'lead_history_stage_details','lead_history_ids IN ('.gateway_lead_delete_ids($plan,'tbl_lead_history').')',$link);
    foreach(array('checklist_history_stage_details'=>'lead_history_ids','tbl_checklist_assigned_to'=>'checklist_history_id','tbl_checklist_properties'=>'checklist_history_id') as $table=>$column)gateway_lead_delete_add($plan,$table,$column.' IN ('.$history.')',$link);
    return $plan;
}
function gateway_delete_lead_tree($id,$session,$link) {
    $lock=mysql_fetch_row(gateway_delete_query("SELECT GET_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."',10)",$link));
    if((int)$lock[0]!==1)throw new RuntimeException('Invoices are being processed. Please try again shortly.');
    gateway_delete_query('START TRANSACTION',$link);
    try{
        gateway_delete_engine('gateway_record_archive',$link);$plan=gateway_lead_delete_plan($id,$session,$link);
        $batch=bin2hex(openssl_random_pseudo_bytes(16));$counts=array();
        foreach($plan as $table=>$entry){$where='`'.$entry['key'].'` IN ('.gateway_lead_delete_ids($plan,$table).')';gateway_delete_archive($table,$where,$session,$batch,$link);$counts[$table]=gw_count($entry['rows']);}
        // Child tables must be removed before their financial and CRM headers.
        $last=array('receipt_adjustment','receipt_details','invoice_details','invoice_user_stamp','tbl_variable_utility_data','receipt','invoice','cron_invoice_details','cron_invoice','contract_invoice_items','contract_invoice','tbl_bill_details','tbl_bills','concierge_pm_msg_attachments','concierge_private_messages','tbl_contract','tbl_checklist_history','reservation','tbl_call_checklist');
        $order=gw_array_merge(gw_array_diff(gw_array_keys($plan),$last),$last);
        foreach($order as $table){if(!isset($plan[$table]))continue;$where='`'.$plan[$table]['key'].'` IN ('.gateway_lead_delete_ids($plan,$table).')';gateway_delete_query('DELETE FROM `'.$table.'` WHERE '.$where,$link);if(mysql_affected_rows($link)!==$counts[$table] || gateway_delete_rows('SELECT `'.$plan[$table]['key'].'` FROM `'.$table.'` WHERE '.$where,$link))throw new RuntimeException('Deletion verification failed. Nothing was deleted.');}
        gateway_delete_query('COMMIT',$link);
    }catch(Exception $e){mysql_query('ROLLBACK',$link);mysql_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);throw $e;}
    gateway_delete_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);
    return array('batch'=>$batch,'counts'=>$counts,'message'=>'Lead and its linked reservations, deals, contracts, invoices and receipts deleted.');
}

function gateway_delete_lead_or_reservation($type,$id,$session,$link) {
    if($type==='lead')return gateway_delete_lead_tree($id,$session,$link);
    if((int)$id<1 || !gateway_delete_permission('Sub Division Settings',$session,$link))throw new RuntimeException('You do not have permission to delete this reservation.');
    gateway_delete_engine('reservation',$link);gateway_delete_engine('gateway_record_archive',$link);
    $lock=mysql_fetch_row(gateway_delete_query("SELECT GET_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."',10)",$link));if((int)$lock[0]!==1)throw new RuntimeException('Invoices are being processed. Please try again shortly.');
    gateway_delete_query('START TRANSACTION',$link);
    try{
        $scope=(int)$session['login_type']===5?'1=1':'user_id='.(int)$session['objLogin']['user_id'];
        $rows=gateway_delete_rows('SELECT * FROM reservation WHERE reserve_id='.(int)$id.' AND '.$scope.' FOR UPDATE',$link);if(gw_count($rows)!==1)throw new RuntimeException('This reservation is unavailable in your account.');
        $deals=gateway_delete_rows('SELECT * FROM tbl_call_checklist WHERE reservation_id='.(int)$id.' FOR UPDATE',$link);$plan=array();
        foreach($deals as $deal){if((int)$deal['direct_lead']!==1)throw new RuntimeException('A primary lead is linked to this reservation. Nothing was deleted.');$part=gateway_lead_delete_plan((int)$deal['call_checklist_id'],$session,$link,true);foreach($part as $table=>$entry){if(!isset($plan[$table]))$plan[$table]=$entry;else foreach($entry['rows'] as $key=>$value)$plan[$table]['rows'][$key]=$value;}}
        gateway_lead_delete_add($plan,'reservation','reserve_id='.(int)$id,$link);
        $batch=bin2hex(openssl_random_pseudo_bytes(16));$counts=gateway_delete_plan_apply($plan,$session,$batch,$link);gateway_delete_query('COMMIT',$link);
    }catch(Exception $e){mysql_query('ROLLBACK',$link);mysql_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);throw $e;}
    gateway_delete_query("SELECT RELEASE_LOCK('gateway-auto-invoice:".mysql_real_escape_string(DB_DATABASE,$link)."')",$link);return array('batch'=>$batch,'counts'=>$counts,'message'=>'Reservation and its linked deals, contracts, invoices and receipts deleted. The primary lead is retained.');
}
if(PHP_SAPI!=='cli' && isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME'])===realpath(__FILE__)){
    require '../header.php';$type=isset($_POST['record_type'])?$_POST['record_type']:'';$back=$type==='lead'?'booking/checklist.php':'booking/reservation_list.php';
    try{
        if($_SERVER['REQUEST_METHOD']!=='POST' || !gw_in_array($type,array('lead','reservation'),true) || empty($_SESSION['gateway_record_delete_token']) || empty($_POST['token']) || !hash_equals($_SESSION['gateway_record_delete_token'],(string)$_POST['token']))throw new RuntimeException('Reload the listing and use its Delete button.');
        $result=gateway_delete_lead_or_reservation($type,isset($_POST['record_id'])?(int)$_POST['record_id']:0,$_SESSION,$link);$_SESSION['gateway_record_delete_message']=$result['message'];$_SESSION['gateway_record_delete_status']='success';
    }catch(Exception $e){error_log('Gateway record deletion failed: type='.$type.' id='.(isset($_POST['record_id'])?(int)$_POST['record_id']:0).' user='.(int)$_SESSION['objLogin']['user_id'].' reason='.$e->getMessage());$_SESSION['gateway_record_delete_message']=$e->getMessage();$_SESSION['gateway_record_delete_status']='danger';}
    redirectTo(WEB_URL.$back);exit;
}

