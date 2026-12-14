<?php
require_once __DIR__.'/contract_relationship_rules.php';
function gateway_convert_sub_contract($sourceId,$masterId,$scope,$link,$actorType,$actorId) {
    $sourceId=(int)$sourceId;$masterId=(int)$masterId;
    if($sourceId<1 || $masterId<1 || $sourceId===$masterId)throw new InvalidArgumentException('Choose a different master contract.');
    $query=function($sql)use($link){$q=mysql_query($sql,$link);if(!$q)throw new RuntimeException('Unable to convert the contract. No changes were saved.');return $q;};
    foreach(array('tbl_contract','tbl_contract_meter','contract_user_stamp') as $table){$def=mysql_fetch_row($query('SHOW CREATE TABLE '.$table));if(!preg_match('/ENGINE=InnoDB\b/i',$def[1]))throw new RuntimeException('The contract database upgrade is required.');}
    $lock='gateway-contract-relations:'.substr(md5(mysql_result($query('SELECT DATABASE()'),0)),0,16);
    if((int)mysql_result($query("SELECT GET_LOCK('".$lock."',10)"),0)!==1)throw new RuntimeException('Another contract update is running. Please try again.');
    try {
        $query('START TRANSACTION');
        $rows=$query("SELECT c.*,h.checklist_forin_id AS gateway_lead_id FROM tbl_contract c JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=c.contract_id) LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(c.contract_entity_id,0),h.history_unit) LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),h.histor_building) WHERE c.contract_id IN (".$sourceId.','.$masterId.") AND (".$scope.") ORDER BY c.contract_id FOR UPDATE");
        $found=array();while($row=mysql_fetch_assoc($rows))$found[(int)$row['contract_id']]=$row;
        if(!isset($found[$sourceId],$found[$masterId]))throw new InvalidArgumentException('Choose contracts in your assigned property.');
        $source=$found[$sourceId];$master=$found[$masterId];
        if((int)$source['gateway_lead_id']<1 || (int)$source['gateway_lead_id']!==(int)$master['gateway_lead_id'])throw new InvalidArgumentException('A sub contract must be attached to a master contract of the same customer. It cannot be attached to another customer.');
        // Rule 1: same customer type (Renter / Owner / Hotel).
        if(strtolower($source['contract_type'])!==strtolower($master['contract_type'])){$an=function($w){return (preg_match('/^[aeiou]/i',$w) ? 'an ' : 'a ').$w;};throw new InvalidArgumentException(ucfirst($an(gateway_contract_customer_type($source['contract_type']))).' contract cannot be attached to '.$an(gateway_contract_customer_type($master['contract_type'])).' master contract. Choose a master contract of the same type.');}
        // Rule 2: a sub contract can never be used as a master.
        if(!empty($master['master_contract_id']))throw new InvalidArgumentException('The selected contract is a sub contract. A sub contract cannot become a master contract.');
        if((int)$master['c_status']===3 || (int)$master['contract_extension']===2)throw new InvalidArgumentException('The selected master contract is closed or terminated. Choose an open master contract.');
        if(!empty($source['master_contract_id'])){
            if((int)$source['master_contract_id']!==$masterId)throw new InvalidArgumentException('This contract is already linked to another master.');
            $query('COMMIT');$query("SELECT RELEASE_LOCK('".$lock."')");return $source;
        }
        if(mysql_num_rows($query('SELECT contract_id FROM tbl_contract WHERE master_contract_id='.$sourceId.' LIMIT 1')))throw new InvalidArgumentException('This master contract has sub contracts, so it cannot become a sub contract.'); // Rule 3
        $year=date('Y');if(preg_match('/\/(\d{4})[-\/]/',$source['contreact_ref_no'],$m))$year=$m[1];
        $prefix=strtolower($source['contract_type'])==='deal' ? 'SCON' : 'RCON';
        $reference='SUB_'.$prefix.'/'.$year.'-'.str_pad($sourceId,3,'0',STR_PAD_LEFT);$escaped=mysql_real_escape_string($reference,$link);
        if(mysql_num_rows($query("SELECT contract_id FROM tbl_contract WHERE contreact_ref_no='".$escaped."' AND contract_id<>".$sourceId.' LIMIT 1')))throw new RuntimeException('The sub contract number is already in use.');
        $query("UPDATE tbl_contract SET master_contract_id=".$masterId.",is_master_contract=0,contreact_ref_no='".$escaped."' WHERE contract_id=".$sourceId);
        $query('UPDATE tbl_contract SET is_master_contract=1 WHERE contract_id='.$masterId);
        $query("UPDATE tbl_contract_meter SET contract_no='".$escaped."' WHERE contract_id=".$sourceId);
        $query("INSERT INTO contract_user_stamp(contract_id,created_user_type,created_user,module) VALUES(".$sourceId.','.(int)$actorType.','.(int)$actorId.",'Converted to Sub Contract')");
        $query('COMMIT');$query("SELECT RELEASE_LOCK('".$lock."')");$source['contreact_ref_no']=$reference;$source['master_contract_id']=$masterId;return $source;
    }catch(Exception $e){mysql_query('ROLLBACK',$link);mysql_query("SELECT RELEASE_LOCK('".$lock."')",$link);throw $e;}
}
if(defined('GATEWAY_CONTRACT_CONVERSION_TEST'))return;
include('../header.php');include('../utility/common.php');
if(empty($_SESSION['objLogin']['user_id'])){http_response_code(403);exit('Please sign in.');}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Use Convert Sub Contract from the contract list.');}
if(empty($_SESSION['gateway_contract_action_token']) || empty($_POST['token']) || !hash_equals($_SESSION['gateway_contract_action_token'],(string)$_POST['token'])){http_response_code(403);exit('Please reload the contract list and try again.');}
$allowed=(int)$_SESSION['login_type']===5;
if(!$allowed){$q=mysql_query("SELECT p.edit FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Contract' LIMIT 1",$link);$permission=$q ? mysql_fetch_assoc($q) : false;$allowed=$permission && (int)$permission['edit']===1;}
if(!$allowed){http_response_code(403);exit('You do not have permission to convert contracts.');}
try{$result=gateway_convert_sub_contract(isset($_POST['contract_id']) ? $_POST['contract_id'] : 0,isset($_POST['master_contract_id']) ? $_POST['master_contract_id'] : 0,get_complex_query('b'),$link,$_SESSION['login_type'],$_SESSION['objLogin']['user_id']);$_SESSION['gateway_contract_flash']=array('type'=>'success','message'=>'Contract '.$result['contreact_ref_no'].' is now a sub contract.');header('Location: '.WEB_URL.'contract/contract_list.php?type='.urlencode($result['contract_type']).'&converted=1');exit;}
catch(Exception $e){
    // Back to the contract list with the reason, instead of a bare error page.
    $_SESSION['gateway_contract_flash']=array('type'=>'danger','message'=>$e->getMessage());
    $back=isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'],WEB_URL.'contract/contract_list.php')===0 ? $_SERVER['HTTP_REFERER'] : WEB_URL.'contract/contract_list.php';
    while(ob_get_level()>0)ob_end_clean();
    header('Location: '.$back);exit;
}
