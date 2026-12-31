<?php require_once __DIR__ . '/../php_compat.php';
require_once __DIR__.'/contract_relationship_rules.php';
function gateway_convert_sub_contract($sourceId,$masterId,$scope,$link,$actorType,$actorId,$stampNote='') {
    $sourceId=(int)$sourceId;$masterId=(int)$masterId;
    if(gw_num($sourceId)<1 || gw_num($masterId)<1 || $sourceId===$masterId)throw new InvalidArgumentException('Choose a different master contract.');
    $query=function($sql)use($link){$q=mysql_query($sql,$link);if(!$q)throw new RuntimeException('Unable to convert the contract. No changes were saved.');return $q;};
    foreach(array('tbl_contract','tbl_contract_meter','contract_user_stamp') as $table){$def=mysql_fetch_row($query('SHOW CREATE TABLE '.$table));if(!preg_match('/ENGINE=InnoDB\b/i',$def[1]))throw new RuntimeException('The contract database upgrade is required.');}
    $lock='gateway-contract-relations:'.gw_substr(md5(mysql_result($query('SELECT DATABASE()'),0)),0,16);
    if((int)mysql_result($query("SELECT GET_LOCK('".$lock."',10)"),0)!==1)throw new RuntimeException('Another contract update is running. Please try again.');
    try {
        $query('START TRANSACTION');
        $rows=$query("SELECT c.*,h.checklist_forin_id AS gateway_lead_id FROM tbl_contract c JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=c.contract_id) LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(c.contract_entity_id,0),h.history_unit) LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),h.histor_building) WHERE c.contract_id IN (".$sourceId.','.$masterId.") AND (".$scope.") ORDER BY c.contract_id FOR UPDATE");
        $found=array();while($row=mysql_fetch_assoc($rows))$found[(int)$row['contract_id']]=$row;
        if(!isset($found[$sourceId],$found[$masterId]))throw new InvalidArgumentException('Choose contracts in your assigned property.');
        $source=$found[$sourceId];$master=$found[$masterId];
        // 2026-12-15: a contract may be switched to a sub of any open master contract (any customer, any type).
        // Rule 2: a sub contract can never be used as a master.
        if(!empty($master['master_contract_id']))throw new InvalidArgumentException('The selected contract is a sub contract. A sub contract cannot become a master contract.');
        if((int)$master['c_status']===3 || (int)$master['contract_extension']===2)throw new InvalidArgumentException('The selected master contract is closed or terminated. Choose an open master contract.');
        if(!empty($source['master_contract_id'])){
            if((int)$source['master_contract_id']!==$masterId)throw new InvalidArgumentException('This contract is already linked to another master.');
            $query('COMMIT');$query("SELECT RELEASE_LOCK('".$lock."')");return $source;
        }
        if(mysql_num_rows($query('SELECT contract_id FROM tbl_contract WHERE master_contract_id='.$sourceId.' LIMIT 1')))throw new InvalidArgumentException('This master contract has sub contracts, so it cannot become a sub contract.'); // Rule 3
        $year=gw_date('Y');if(preg_match('/\/(\d{4})[-\/]/',$source['contreact_ref_no'],$m))$year=$m[1];
        $prefix=strtolower($source['contract_type'])==='deal' ? 'SCON' : 'RCON';
        $reference='SUB_'.$prefix.'/'.$year.'-'.str_pad($sourceId,3,'0',STR_PAD_LEFT);$escaped=mysql_real_escape_string($reference,$link);
        if(mysql_num_rows($query("SELECT contract_id FROM tbl_contract WHERE contreact_ref_no='".$escaped."' AND contract_id<>".$sourceId.' LIMIT 1')))throw new RuntimeException('The sub contract number is already in use.');
        $query("UPDATE tbl_contract SET master_contract_id=".$masterId.",is_master_contract=0,contreact_ref_no='".$escaped."' WHERE contract_id=".$sourceId);
        $query('UPDATE tbl_contract SET is_master_contract=1 WHERE contract_id='.$masterId);
        $query("UPDATE tbl_contract_meter SET contract_no='".$escaped."' WHERE contract_id=".$sourceId);
        $query("INSERT INTO contract_user_stamp(contract_id,created_user_type,created_user,module) VALUES(".$sourceId.','.(int)$actorType.','.(int)$actorId.",'".mysql_real_escape_string($stampNote!=='' ? gw_substr($stampNote,0,255) : 'Converted to Sub Contract',$link)."')");
        $query('COMMIT');$query("SELECT RELEASE_LOCK('".$lock."')");$source['contreact_ref_no']=$reference;$source['master_contract_id']=$masterId;return $source;
    }catch(Exception $e){mysql_query('ROLLBACK',$link);mysql_query("SELECT RELEASE_LOCK('".$lock."')",$link);throw $e;}
}
if(defined('GATEWAY_CONTRACT_CONVERSION_TEST'))return;
include('../header.php');include('../utility/common.php');
if(empty($_SESSION['objLogin']['user_id'])){http_response_code(403);exit('Please sign in.');}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Use Switch to Sub from the contract list.');}
if(empty($_SESSION['gateway_contract_action_token']) || empty($_POST['token']) || !hash_equals($_SESSION['gateway_contract_action_token'],(string)$_POST['token'])){http_response_code(403);exit('Please reload the contract list and try again.');}
$allowed=(int)$_SESSION['login_type']===5;
if(!$allowed){$q=mysql_query("SELECT p.edit FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Contract' LIMIT 1",$link);$permission=$q ? mysql_fetch_assoc($q) : false;$allowed=$permission && (int)$permission['edit']===1;}
if(!$allowed){http_response_code(403);exit('You do not have permission to convert contracts.');}
try{
    /* "Switch to Sub" (2026-12-15): the user confirms with their own login email + password; the switch is stamped
     * in contract_user_stamp (user, master, time). 5 wrong passwords lock the action for 10 minutes. */
    if(empty($_POST['confirm_ack']))throw new InvalidArgumentException('Please confirm that you understand this contract cannot become a master contract again.');
    $lockUntil=isset($_SESSION['gw_switch_sub_lock']) ? (int)$_SESSION['gw_switch_sub_lock'] : 0;
    if(gw_num($lockUntil)>time())throw new InvalidArgumentException('Too many wrong passwords. Please try again after '.gw_date('H:i',$lockUntil).'.');
    $confirmUser=isset($_POST['confirm_username']) ? gw_trim((string)$_POST['confirm_username']) : '';
    $confirmPass=isset($_POST['confirm_password']) ? (string)$_POST['confirm_password'] : '';
    $login=isset($_SESSION['objLogin']) && is_array($_SESSION['objLogin']) ? $_SESSION['objLogin'] : array();
    $loginEmail=isset($login['email']) ? (string)$login['email'] : (isset($login['s_email']) ? (string)$login['s_email'] : '');
    $loginPass=isset($login['password']) ? (string)$login['password'] : (isset($login['s_password']) ? (string)$login['s_password'] : '');
    if($confirmUser==='' || $confirmPass==='')throw new InvalidArgumentException('Enter your username and password to confirm the switch.');
    if($loginEmail==='' || $loginPass==='' || strtolower($confirmUser)!==strtolower($loginEmail) || !hash_equals($loginPass,$confirmPass)){
        $_SESSION['gw_switch_sub_fails']=(gw_num(isset($_SESSION['gw_switch_sub_fails']) ? (int)$_SESSION['gw_switch_sub_fails'] : 0))+1;
        if(gw_num($_SESSION['gw_switch_sub_fails'])>=5){$_SESSION['gw_switch_sub_lock']=time()+600;$_SESSION['gw_switch_sub_fails']=0;}
        throw new InvalidArgumentException('The username or password is not correct. Use the login of the user who is signed in. The contract was not changed.');
    }
    $_SESSION['gw_switch_sub_fails']=0;
    $masterRef='';$mq=mysql_query('SELECT contreact_ref_no,contract_type FROM tbl_contract WHERE contract_id='.(int)(isset($_POST['master_contract_id']) ? $_POST['master_contract_id'] : 0),$link);
    if($mq && ($mr=mysql_fetch_assoc($mq)))$masterRef=preg_replace('/^CON\//i',strtolower($mr['contract_type'])==='deal' ? 'SCON/' : 'RCON/',$mr['contreact_ref_no']);
    $stampedAt=gw_date('d-m-Y H:i:s');
    $loginName=isset($login['name']) ? (string)$login['name'] : (isset($login['s_name']) ? (string)$login['s_name'] : $loginEmail);
    $note='Switched to Sub of master '.$masterRef.' - confirmed with password by '.$loginName.' ('.$loginEmail.') at '.$stampedAt;
    $result=gateway_convert_sub_contract(isset($_POST['contract_id']) ? $_POST['contract_id'] : 0,isset($_POST['master_contract_id']) ? $_POST['master_contract_id'] : 0,get_complex_query('b'),$link,$_SESSION['login_type'],$_SESSION['objLogin']['user_id'],$note);
    $_SESSION['gateway_contract_flash']=array('type'=>'success','message'=>'Contract switched to Sub: '.$result['contreact_ref_no'].' is now a sub contract of master '.$masterRef.'. Confirmed by '.$loginName.' on '.$stampedAt.'.');header('Location: '.WEB_URL.'contract/contract_list.php?type='.urlencode($result['contract_type']).'&converted=1');exit;}
catch(Exception $e){
    // Back to the contract list with the reason, instead of a bare error page.
    $_SESSION['gateway_contract_flash']=array('type'=>'danger','message'=>$e->getMessage());
    $back=isset($_SERVER['HTTP_REFERER']) && gw_strpos($_SERVER['HTTP_REFERER'],WEB_URL.'contract/contract_list.php')===0 ? $_SERVER['HTTP_REFERER'] : WEB_URL.'contract/contract_list.php';
    while(gw_num(ob_get_level())>0)ob_end_clean();
    header('Location: '.$back);exit;
}
