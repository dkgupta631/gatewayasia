<?php include('../header.php');
require_once __DIR__.'/../booking/record_deletion.php';
require_once __DIR__.'/contract_relationship_rules.php';
// Keep this listing deployable without an additional utility file.
if (!function_exists('gateway_contract_listing_cells')) {
function gateway_contract_listing_cells($contract, $client, $contact, $complex, $floor, $unit, $fallbackType = '') {
    $contract = is_array($contract) ? $contract : array();
    $escape = function($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
    $hasContract = !empty($contract['contract_id']);
    $type = !empty($contract['contract_type']) ? $contract['contract_type'] : $fallbackType;
    $reference = !empty($contract['contreact_ref_no']) ? trim($contract['contreact_ref_no']) : '';
    if ($hasContract) {
        $prefix = strtolower($type) === 'deal' ? 'SCON' : 'RCON';
        $reference = $reference === '' ? $prefix . '/' . date('Y') . '/' . str_pad((int)$contract['contract_id'], 3, '0', STR_PAD_LEFT) : preg_replace('/^CON\//i', $prefix . '/', $reference);
    }
    $referenceHtml = $escape($reference !== '' ? $reference : '------');
    if ($hasContract) {
        $viewUrl = WEB_URL . 'contract/view_contract.php?readonly=1&contractid=' . (int)$contract['contract_id'];
        $referenceHtml = '<a href="'.$escape($viewUrl).'">'.$referenceHtml.'</a>';
    }
    $relationship = $hasContract ? '<span class="label '.(!empty($contract['master_contract_id']) ? 'label-info' : 'label-primary').'">'.(!empty($contract['master_contract_id']) ? 'SUB CONTRACT' : 'MASTER CONTRACT').'</span>' : '---';
    if ($hasContract && empty($contract['master_contract_id']) && isset($contract['master_label']) && trim((string)$contract['master_label']) !== '') {
        $relationship .= '<div style="margin-top:6px"><span title="Master contract label" style="display:inline-block;max-width:100%;padding:2px 8px;border-radius:12px;background:#fff4e5;border:1px solid #f6d7a7;color:#9a5b00;font-size:11px;font-weight:700;line-height:1.35;word-break:break-word"><i class="fa fa-tag"></i> '.$escape(trim((string)$contract['master_label'])).'</span></div>';
    }
    if (!empty($contract['master_contract_id'])) {
        $relationship .= '<br><small>Master Contract: '.(!empty($contract['master_reference']) && !empty($contract['master_booking_id']) ? '<a target="_blank" rel="noopener" href="'.WEB_URL.'contract/edit_contract.php?id='.(int)$contract['master_booking_id'].'&amp;contractid='.(int)$contract['master_contract_id'].'">'.$escape($contract['master_reference']).'</a>' : 'Unavailable').'</small>';
    }
    $endDate = !empty($contract['contract_check_out']) ? substr($contract['contract_check_out'], 0, 10) : '';
    $end = $endDate !== '' && $endDate !== '0000-00-00' ? DateTime::createFromFormat('!Y-m-d', $endDate) : false;
    if ($end && $end->format('Y-m-d') !== $endDate) { $end = false; }
    $today = new DateTime('today');
    $days = $end ? (string)max(0, (int)$today->diff($end)->format('%r%a')) : '---';
    $status = 'Draft'; $statusClass = 'label-default';
    if ($hasContract) {
        if (isset($contract['contract_extension']) && (int)$contract['contract_extension'] === 2) { $status = 'Terminated'; $statusClass = 'label-danger'; }
        elseif (isset($contract['c_status']) && (int)$contract['c_status'] === 3) { $status = 'Closed'; $statusClass = 'label-danger'; }
        elseif (isset($contract['c_status']) && (int)$contract['c_status'] === 2) { $status = 'Ended'; $statusClass = 'label-default'; }
        elseif (isset($contract['c_status']) && (int)$contract['c_status'] === 1) {
            $status = $end && $end < $today ? 'Expired' : 'Active';
            $statusClass = $status === 'Expired' ? 'label-danger' : 'label-success';
        }
    }
    $statusBadge = '<span class="label '.$statusClass.'">'.$status.'</span>';
    $locations = array();
    foreach (array($complex, $floor, $unit) as $location) { $locations[] = trim((string)$location) !== '' ? $location : '---'; }
    return '<td data-order="'.$escape((isset($contract['contract_date']) ? $contract['contract_date'] : '').' '.str_pad(isset($contract['contract_id']) ? $contract['contract_id'] : 0,10,'0',STR_PAD_LEFT)).'">'.$referenceHtml.'<br>'.$statusBadge.'<br><small><b>Type:</b> '.$escape($type !== '' ? $type : '---').'</small><br><small><b>Days to Expire:</b> '.$days.'</small></td>'.
        '<td data-order="'.(!empty($contract['master_contract_id']) ? '1' : '0').'">'.$relationship.'</td>'.
        '<td>'.$escape(trim((string)$client) !== '' ? $client : '---').'</td>'.
        '<td>'.$escape(trim((string)$contact) !== '' ? $contact : '---').'</td>'.
        '<td>'.$escape(implode(' / ', $locations)).'</td>';
}
}

function gateway_contract_action($post, $session, $permission, $scope, $link) {
    if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD']!=='POST') { throw new RuntimeException('Use the contract action form.'); }
    if (empty($session['objLogin']['user_id'])) { throw new RuntimeException('Please sign in.'); }
    if (empty($session['gateway_contract_action_token']) || empty($post['token']) || !hash_equals($session['gateway_contract_action_token'],(string)$post['token'])) { throw new RuntimeException('Please reload the contract list and try again.'); }
    $action=isset($post['contract_action']) ? $post['contract_action'] : '';
    $isAdmin=(int)$session['login_type']===5;
    if ($action==='delete') { throw new RuntimeException('Contracts cannot be deleted. Close or terminate the contract instead.'); }
    if ($action==='switch_type') throw new RuntimeException('Switch Type has been removed. Use Switch to Sub instead.');
    if (!in_array($action,array('switch_type','delete'),true) || (!$isAdmin && empty($permission[$action==='delete' ? 'delete' : 'edit']))) { throw new RuntimeException('You do not have permission for this contract action.'); }
    $id=isset($post['contract_id']) ? (int)$post['contract_id'] : 0;
    if($id<=0) { throw new RuntimeException('Select a contract.'); }
    if($action==='delete')return gateway_delete_contract_tree($id,$session,$scope,$link);
    $query=function($sql) use($link) { $result=mysql_query($sql,$link); if(!$result) { throw new RuntimeException('Unable to save the contract action.'); } return $result; };
    $tables=array('tbl_contract','tbl_checklist_history','contract_user_stamp','tbl_call_checklist');
    $deleteTables=array('contract_billing'=>'contract_id','contract_unit_history'=>'contract_id','tbl_contract_meter'=>'contract_id','tbl_utility_contract'=>'utility_contract_ids','contract_invoice_total'=>'contract_id','contract_user_stamp'=>'contract_id');
    if($action==='switch_type') { $tables[]='tbl_add_unit'; $tables[]='tbl_contract_meter'; }
    if($action==='delete') { $tables=array_unique(array_merge($tables,array_keys($deleteTables))); }
    foreach($tables as $table) { $definition=mysql_fetch_row($query('SHOW CREATE TABLE '.$table)); if(!preg_match('/ENGINE=InnoDB\b/i',$definition[1])) { throw new RuntimeException('The contract database upgrade is required before this action.'); } }
    $query('START TRANSACTION');
    try {
        $result=$query("SELECT t.*,h.checklist_forin_id,u.uid AS gateway_unit_id FROM tbl_contract t JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id
          LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=t.contract_id)
          LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(t.contract_entity_id,0),h.history_unit)
          LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),h.histor_building)
          WHERE t.contract_id=$id AND ($scope) FOR UPDATE");
        $contract=mysql_fetch_assoc($result);
        if(!$contract) { throw new RuntimeException('This contract is unavailable in your assigned property.'); }
        $booking=(int)$contract['contract_booking_id']; $lead=(int)$contract['checklist_forin_id'];
        if(mysql_num_rows($query("SELECT contract_id FROM tbl_contract WHERE contract_booking_id=$booking AND contract_id<>$id LIMIT 1"))) { throw new RuntimeException('This booking is shared by multiple contracts. Review its contracts before making this change.'); }
        if($action==='switch_type') {
            $target=isset($post['target_type']) ? $post['target_type'] : '';
            if(!in_array($target,array('rental','deal'),true)) { throw new RuntimeException('Choose Rental or Sales.'); }
            if((int)$contract['c_status']!==1 || (int)$contract['contract_extension']===2) { throw new RuntimeException('Only an open contract can change type.'); }
            // A master and its sub contracts must stay the same customer type (Renter / Owner / Hotel).
            if((int)$contract['master_contract_id']>0) { throw new RuntimeException('A sub contract must keep the same type as its master contract, so its type cannot be changed.'); }
            if(mysql_num_rows($query("SELECT contract_id FROM tbl_contract WHERE master_contract_id=$id LIMIT 1"))) { throw new RuntimeException('This master contract has sub contracts of the same type, so its type cannot be changed.'); }
            if($contract['contract_type']!==$target) {
                if($target==='rental') {
                    $unit=(int)$contract['gateway_unit_id'];
                    $start=(string)$contract['contract_checkin'];$end=(string)$contract['contract_check_out'];
                    $startDate=DateTime::createFromFormat('!Y-m-d',$start);$endDate=DateTime::createFromFormat('!Y-m-d',$end);
                    if($unit<=0 || !$startDate || !$endDate || $startDate->format('Y-m-d')!==$start || $endDate->format('Y-m-d')!==$end || $end<$start) { throw new RuntimeException('Review the contract unit and dates before changing it to Rental.'); }
                    $start=mysql_real_escape_string($start,$link);$end=mysql_real_escape_string($end,$link);
                    $overlap=$query("SELECT other.contract_id FROM tbl_contract other
                      LEFT JOIN tbl_checklist_history other_history ON other_history.checlist_his_id=other.contract_booking_id
                      LEFT JOIN contract_unit_history other_unit ON other_unit.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=other.contract_id)
                      WHERE other.contract_id<>$id AND other.contract_type IN ('rental','rent') AND other.c_status=1 AND COALESCE(other.contract_extension,0)<>2
                        AND COALESCE(NULLIF(other_unit.unit,0),NULLIF(other.contract_entity_id,0),other_history.history_unit)=$unit
                        AND other.contract_checkin<='$end' AND other.contract_check_out>='$start' LIMIT 1 FOR UPDATE");
                    if(mysql_num_rows($overlap)) { throw new RuntimeException('This unit already has an overlapping active rental contract. Choose different dates or close the existing rental first.'); }
                }

                $reference=(string)$contract['contreact_ref_no'];
                $referenceUpdate='';
                if(preg_match('/^SUB_(?:SCON|RCON)\/([0-9]{4}-[0-9]+)$/D',$reference,$referenceParts)) {
                    $nextReference='SUB_'.($target==='deal' ? 'SCON' : 'RCON').'/'.$referenceParts[1];
                    $escapedReference=mysql_real_escape_string($nextReference,$link);
                    if(mysql_num_rows($query("SELECT contract_id FROM tbl_contract WHERE contreact_ref_no='$escapedReference' AND contract_id<>$id LIMIT 1 FOR UPDATE"))) { throw new RuntimeException('The target contract reference already exists.'); }
                    $referenceUpdate=",contreact_ref_no='$escapedReference'";
                    $query("UPDATE tbl_contract_meter SET contract_no='$escapedReference' WHERE contract_id=$id");
                }
                $query("UPDATE tbl_contract SET contract_type='$target'".$referenceUpdate." WHERE contract_id=$id");
                $query("UPDATE tbl_checklist_history SET history_type='$target' WHERE checlist_his_id=$booking");
                if(!mysql_num_rows($query("SELECT checlist_his_id FROM tbl_checklist_history WHERE checklist_forin_id=$lead AND checlist_his_id<>$booking LIMIT 1"))) {
                    $query("UPDATE tbl_call_checklist SET deal_type='$target' WHERE call_checklist_id=$lead AND direct_lead=1");
                }
                $user=(int)$session['objLogin']['user_id'];$role=(int)$session['login_type'];
                $query("INSERT INTO contract_user_stamp(contract_id,created_user_type,created_user,module) VALUES($id,$role,$user,'Changed type to $target')");
            }
            $query('COMMIT'); return array('message'=>'Contract type updated.','type'=>$target,'deal_id'=>$lead);
        }
    } catch(Exception $e) { mysql_query('ROLLBACK',$link); throw $e; }
}

if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$contract_permissions = array();
if ((int)$_SESSION['login_type'] !== 5) {
    $permissions_result = mysql_query("SELECT m.module_name,p.`list`,p.`edit`,p.`delete` FROM privileges p JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name IN ('Contract','Receipt','Complaints')",$link);
    while ($permissions_result && ($permission = mysql_fetch_assoc($permissions_result))) { $contract_permissions[$permission['module_name']] = $permission; }
    if (empty($contract_permissions['Contract']['list'])) { header('Location: '.WEB_URL.'dashboard.php?ad=acd'); exit; }
}
$can_edit_contracts = (int)$_SESSION['login_type'] === 5 || !empty($contract_permissions['Contract']['edit']);
if (empty($_SESSION['gateway_check_in_token'])) { $_SESSION['gateway_check_in_token'] = bin2hex(openssl_random_pseudo_bytes(32)); }
$can_delete_contracts = false; // Delete Contract removed on request (2026-12-14): contracts are closed or terminated, never deleted.
if (empty($_SESSION['gateway_contract_action_token'])) { $_SESSION['gateway_contract_action_token']=bin2hex(openssl_random_pseudo_bytes(32)); }
$gateway_contract_action_error=!empty($_GET['legacy_action']) ? 'Use Switch Type below to review this action.' : ''; 
if(isset($_POST['contract_action'])) {
    try {
        $gateway_action_result=gateway_contract_action($_POST,$_SESSION,isset($contract_permissions['Contract']) ? $contract_permissions['Contract'] : array(),get_complex_query('b'),$link);
        header('Location: '.WEB_URL.'contract/contract_list.php?'.http_build_query(array('type'=>$gateway_action_result['type'],'deal_id'=>$gateway_action_result['deal_id'],'status'=>'','action_done'=>$_POST['contract_action']))); exit;
    } catch(Exception $e) { $gateway_contract_action_error=$e->getMessage(); }
}
$can_list_receipts = (int)$_SESSION['login_type'] === 5 || !empty($contract_permissions['Receipt']['list']);
$can_list_complaints = (int)$_SESSION['login_type'] === 5 || !empty($contract_permissions['Complaints']['list']);
?>
<?php
error_reporting(0);
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(!empty($_GET['id'])) { $gateway_contract_action_error='Contracts cannot be deleted. Close or terminate the contract instead.'; }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
	$addinfo = 'block';
	$msg = $_data['added_renter_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
	$addinfo = 'block';
	$msg = $_data['update_renter_successfully'];
}
if($_GET['send']=="mail")
{
echo "send";
$result = mysql_query("SELECT * FROM tbl_add_contract where rid='".$_GET['sid']."'");;
      $row = mysql_fetch_array($result);
      $to = $row["r_ee"];//$this->session->printorder['customer']['email'];
$subject = "Contract Details";

$message = "
<html>
<head>
<title>HTML email</title>
</head>
<body>
    Contract Confirmation<br>
Thank you for contract withus. 
  
   

</body>
</html>
";
/* Your order number is :'". $this->session->printorder['orderid']."'
Name : '". $this->session->printorder['customer']['firstname'].' '.$this->session->printorder['customer']['lastname']"' <br>
    Phone No  : '". $this->session->printorder['customer']['phone']"' <br>
   Appoinment Date  : '". $this->session->printorder['scheduled']['date']"' <br>
     Appoinment Time  : '". $this->session->printorder['scheduled']['time']"' <br>
     Technician for you:  : '". $this->session->locationorder['userlocationdistrict']['technicianname']"' <br>
     
Total Order Amount:  : '".number_format($this->session->printorder['total'], 2)"' <br>
<table>
<tr>
<th>Firstname</th>
<th>Lastname</th>
</tr>
<tr>
<td>John</td>
<td>Doe</td>
</tr>
</table>*/
// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <call4aijimohan@gmail.com>' . "\r\n";
//$headers .= 'Cc: myboss@example.com' . "\r\n";

mail($to,$subject,$message,$headers);
				
}
?>
<!-- Content Header (Page header) -->



<?php if(!empty($_SESSION['gateway_contract_flash']['message'])) { $gw_flash=$_SESSION['gateway_contract_flash']; unset($_SESSION['gateway_contract_flash']); ?><div class="alert alert-<?php echo $gw_flash['type']==='success' ? 'success' : 'danger'; ?>" role="<?php echo $gw_flash['type']==='success' ? 'status' : 'alert'; ?>"><?php echo htmlspecialchars($gw_flash['message'],ENT_QUOTES,'UTF-8'); ?></div><?php } ?>
<?php if($gateway_contract_action_error!=='') { ?><div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($gateway_contract_action_error,ENT_QUOTES,'UTF-8'); ?></div><?php } ?>
<?php if(isset($_GET['action_done']) && in_array($_GET['action_done'],array('switch_type','delete'),true)) { ?><div class="alert alert-success" role="status"><?php echo $_GET['action_done']==='delete' ? 'Contract deleted. Its lead and booking are retained.' : 'Contract type updated.'; ?></div><?php } ?>

<style>

/* =====================================
   CONTRACT LIST PAGE
===================================== */

.contract-list-page {
    margin-top:-20px;
    background: #f4f6f9;
    font-family: "Segoe UI", Arial, sans-serif;
    color: #344054;
}

/* Filter panel */
.contract-list-page .filter-form-gt {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 0;
    margin: 0 0 20px !important;
    padding: 22px 18px 12px;
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(16, 24, 40, 0.05);
}

/* Filter columns */
.contract-list-page .filter-form-gt > div {
    margin-bottom: 14px;
}

/* Labels */
.contract-list-page .filter-form-gt label {
    display: block;
    margin-bottom: 7px;
    color: #344054;
    font-size: 13px;
    font-weight: 600;
}

/* Dropdowns */
.contract-list-page .filter-form-gt .form-control {
    width: 100%;
    height: 39px;
    padding: 7px 11px;
    background-color: #fff;
    border: 1px solid #d0d5dd;
    border-radius: 6px;
    color: #344054;
    font-size: 13px;
    box-shadow: none;
    transition: all 0.2s ease;
}

.contract-list-page .filter-form-gt .form-control:hover {
    border-color: #98a2b3;
}

.contract-list-page .filter-form-gt .form-control:focus {
    border-color: #2878c7;
    box-shadow: 0 0 0 3px rgba(40, 120, 199, 0.12);
    outline: none;
}

/* Placeholder option */
.contract-list-page .filter-form-gt select option {
    padding: 8px;
}

/* Filter buttons container */
.contract-list-page .filter-form-gt .col-sm-1 {
    width: auto;
    min-width: 180px;
    padding-top: 0 !important;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

/* Buttons */
.contract-list-page .filter-form-gt .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

/* Reset button */
.contract-list-page .filter-form-gt .btn-default {
    color: #475467;
    background: #fff;
    border: 1px solid #d0d5dd;
}

.contract-list-page .filter-form-gt .btn-default:hover {
    background: #f2f4f7;
    border-color: #98a2b3;
}

/* Primary button */
.contract-list-page .filter-form-gt .btn-primary {
    color: #fff;
    background: #2878c7;
    border: 1px solid #2878c7;
}

.contract-list-page .filter-form-gt .btn-primary:hover {
    background: #1d65aa;
    border-color: #1d65aa;
}

/* General page links */
.contract-list-page a {
    transition: color 0.2s ease;
}

/* Responsive */
@media (max-width: 991px) {
    .contract-list-page .filter-form-gt > div {
        width: 50%;
    }

    .contract-list-page .filter-form-gt .col-sm-1 {
        width: 100%;
    }
}

@media (max-width: 767px) {
    .contract-list-page {
        padding: 10px;
    }

    .contract-list-page .filter-form-gt {
        padding: 15px 10px 5px;
    }

    .contract-list-page .filter-form-gt > div {
        width: 100%;
    }

    .contract-list-page .filter-form-gt .col-sm-1 {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
    }

    .contract-list-page .filter-form-gt .btn {
        width: 100%;
    }
}

</style>
<section class="content-header" style="display:flex; justify-content:space-between">
  <h1><?php echo 'Contract List';?></h1>
  <div style="display:flex; width:40%; justify-content: flex-end;">
      <ol class="breadcrumb" style="background:transparent;">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <?php /* breadcrumb follows the RCON / SCON menu (2026-12-25); it used to say Renter Information / Renter List */ ?>
    <li class="active"><?php echo (isset($_GET['type']) && strtolower(trim($_GET['type'])) === 'deal') ? 'Sales Contracts (SCON)' : 'Rental Contracts (RCON)'; ?></li>
	<li class="active">Contracts</li>
  </ol>
   <div  >
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_renter_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_add.php" data-original-title="<?php echo $_data['add_new_rent_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
      </div>
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">


 
    <?php
      // The header centralises access to complexes.  Do not use building_ids directly
      // here: it is intentionally empty for some roles that are allowed to see all complexes.
      $complex_scope = get_complex_query('b');
      $filter_lead_id=isset($_GET['lead_id']) && ctype_digit((string)$_GET['lead_id']) ? (int)$_GET['lead_id'] : 0;
      $filter_booking_id=isset($_GET['booking_id']) && ctype_digit((string)$_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
      $filter_contract_id=isset($_GET['contract_id']) && ctype_digit((string)$_GET['contract_id']) ? (int)$_GET['contract_id'] : 0;
      $filter_deal_id=isset($_GET['deal_id']) && ctype_digit((string)$_GET['deal_id']) ? (int)$_GET['deal_id'] : 0;
      $filter_status=isset($_GET['status']) && in_array($_GET['status'],array('active','expired','terminated','closed','ended','draft'),true) ? $_GET['status'] : '';
      $filter_relationship=isset($_GET['relationship']) && in_array($_GET['relationship'],array('master','sub'),true) ? $_GET['relationship'] : '';
      $filter_building_id = isset($_GET['building_id']) && ctype_digit((string)$_GET['building_id']) ? (int)$_GET['building_id'] : 0;
      $filter_sub_division_id = isset($_GET['sub_division_id']) && ctype_digit((string)$_GET['sub_division_id']) ? (int)$_GET['sub_division_id'] : 0;
      $filter_unit_id = isset($_GET['unit_id']) && ctype_digit((string)$_GET['unit_id']) ? (int)$_GET['unit_id'] : 0;
      $filter_biller_profile_id = isset($_GET['biller_profile_id']) && ctype_digit((string)$_GET['biller_profile_id']) ? (int)$_GET['biller_profile_id'] : 0;
      $filter_renter_profile_id = isset($_GET['renter_profile_id']) && ctype_digit((string)$_GET['renter_profile_id']) ? (int)$_GET['renter_profile_id'] : 0;
      $filter_owner_profile_id = isset($_GET['owner_profile_id']) && ctype_digit((string)$_GET['owner_profile_id']) ? (int)$_GET['owner_profile_id'] : 0;
      $requested_type = isset($_GET['type']) ? trim($_GET['type']) : '';
      // Keep Complex > Sub Division > Unit consistent (2026-12-25). A Sub Division or
      // Unit left over from another Complex used to stay in the URL and empty the list.
      if ($filter_sub_division_id) {
          $sub_division_check = mysql_query("SELECT building_id FROM tbl_building_floor WHERE building_floor_id=" . $filter_sub_division_id, $link);
          $sub_division_row = $sub_division_check ? mysql_fetch_assoc($sub_division_check) : false;
          if (!$sub_division_row || ($filter_building_id && (int)$sub_division_row['building_id'] !== $filter_building_id)) {
              $filter_sub_division_id = 0;
              $filter_unit_id = 0;
          } elseif (!$filter_building_id) {
              $filter_building_id = (int)$sub_division_row['building_id'];
          }
      }
      if ($filter_unit_id) {
          $unit_check = mysql_query("SELECT u.building_floor_id, COALESCE(NULLIF(u.building_id,0), bf.building_id) AS building_id FROM tbl_add_unit u LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=u.building_floor_id WHERE u.uid=" . $filter_unit_id, $link);
          $unit_row = $unit_check ? mysql_fetch_assoc($unit_check) : false;
          if (!$unit_row || ($filter_building_id && (int)$unit_row['building_id'] !== $filter_building_id) || ($filter_sub_division_id && (int)$unit_row['building_floor_id'] !== $filter_sub_division_id)) {
              $filter_unit_id = 0;
          } else {
              if (!$filter_building_id) { $filter_building_id = (int)$unit_row['building_id']; }
              if (!$filter_sub_division_id) { $filter_sub_division_id = (int)$unit_row['building_floor_id']; }
          }
      }
      $is_deal_contract_list = strtolower($requested_type) === 'deal';
      $listing_biller_joins = $is_deal_contract_list
          ? "LEFT JOIN biller_profiles bp_unit ON bp_unit.biller_profile_id=u.owner_biller_profile_id AND bp_unit.party_type='Owner' LEFT JOIN biller_profiles bp_developer ON 1=0"
          : "LEFT JOIN biller_profiles bp_unit ON bp_unit.biller_profile_id=u.biller_profile_id LEFT JOIN biller_profiles bp_developer ON bp_developer.biller_profile_id=(SELECT MAX(bp_lookup.biller_profile_id) FROM biller_profiles bp_lookup WHERE bp_lookup.developer_id=b.ownername)";
    ?>
 <div class="contract-list-page">
<form method="get" action="<?php echo WEB_URL; ?>contract/contract_list.php" class="row filter-form-gt" style="margin:0 0 12px;">
      <?php if($filter_booking_id) { ?><input type="hidden" name="booking_id" value="<?php echo $filter_booking_id; ?>"><?php } ?>
      <?php if($filter_contract_id) { ?><input type="hidden" name="contract_id" value="<?php echo $filter_contract_id; ?>"><?php } ?>
      <?php if($filter_deal_id) { ?><input type="hidden" name="deal_id" value="<?php echo $filter_deal_id; ?>"><?php } ?>
      <div class="col-sm-3">
        <label for="contractLeadFilter">Lead Name</label>
        <select class="form-control" name="lead_id" id="contractLeadFilter" onchange="this.form.submit()">
          <option value="">-- All Leads --</option>
          <?php
          $lead_options=mysql_query("SELECT DISTINCT parent.call_checklist_id,COALESCE(NULLIF(parent.guest_name,''),NULLIF(parent.checklist_name,''),'-') AS client_name
            FROM tbl_contract lc INNER JOIN tbl_checklist_history lh ON lh.checlist_his_id=lc.contract_booking_id
            INNER JOIN tbl_call_checklist child ON child.call_checklist_id=lh.checklist_forin_id
            INNER JOIN tbl_call_checklist parent ON parent.call_checklist_id=CASE WHEN child.direct_lead=1 AND child.lead_id>0 THEN child.lead_id ELSE child.call_checklist_id END
            LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=lc.contract_id)
            LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(lc.contract_entity_id,0),NULLIF(lh.history_unit,0))
            LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),lh.histor_building)
            WHERE (".$complex_scope.") AND COALESCE(child.is_delete,0)<>1 ORDER BY client_name",$link);
          while($lead_option=mysql_fetch_assoc($lead_options)) { ?>
          <option value="<?php echo (int)$lead_option['call_checklist_id']; ?>"<?php echo $filter_lead_id===(int)$lead_option['call_checklist_id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($lead_option['client_name'],ENT_QUOTES,'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="contractStatusFilter">Status</label>
        <select class="form-control" name="status" id="contractStatusFilter" onchange="this.form.submit()">
          <option value="">-- All Statuses --</option>
          <?php foreach(array('active','expired','terminated','closed','ended','draft') as $status_option) { ?>
          <option value="<?php echo $status_option; ?>"<?php echo $filter_status===$status_option ? ' selected' : ''; ?>><?php echo ucfirst($status_option); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="contractRelationshipFilter">Master or Sub</label>
        <select class="form-control" name="relationship" id="contractRelationshipFilter" onchange="this.form.submit()">
          <option value="">-- All Contracts --</option>
          <option value="master"<?php if($filter_relationship==='master')echo ' selected'; ?>>Master Contracts</option>
          <option value="sub"<?php if($filter_relationship==='sub')echo ' selected'; ?>>Sub Contracts</option>
        </select>
      </div>

      <input type="hidden" name="type" value="<?php echo htmlspecialchars($requested_type, ENT_QUOTES, 'UTF-8'); ?>">
      
      <div class="col-sm-3">
        <label for="renterProfileDropdown">Rental Profile</label>
        <select name="renter_profile_id" id="renterProfileDropdown" class="form-control" onchange="this.form.submit()">
          <option value="">-- All Rental Profiles --</option>
          <?php
            $renters = mysql_query("SELECT DISTINCT renter.rid, renter.r_full_name FROM tbl_add_rent renter INNER JOIN tbl_contract renter_contract ON renter_contract.contract_current_o_or_r_type=4 AND renter_contract.contract_current_renter_or_owner=renter.rid INNER JOIN tbl_checklist_history renter_history ON renter_history.checlist_his_id=renter_contract.contract_booking_id INNER JOIN tbl_add_building_info b ON b.bldid=renter_history.histor_building WHERE " . $complex_scope . " AND renter_contract.contract_type='".mysql_real_escape_string($requested_type,$link)."' ORDER BY renter.r_full_name ASC", $link);
            while ($renter = mysql_fetch_array($renters)) { ?>
              <option value="<?php echo (int)$renter['rid']; ?>"<?php echo $filter_renter_profile_id === (int)$renter['rid'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($renter['r_full_name'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="ownerProfileDropdown">Owner / Seller Profile</label>
        <select name="owner_profile_id" id="ownerProfileDropdown" class="form-control" onchange="this.form.submit()">
          <option value="">-- All Owner / Seller Profiles --</option>
          <?php
            $owners = mysql_query("SELECT DISTINCT owner.ownid, owner.o_name FROM tbl_add_owner owner INNER JOIN tbl_add_unit owner_unit ON owner_unit.unit_owner_id=owner.ownid INNER JOIN tbl_checklist_history owner_history ON owner_history.history_unit=owner_unit.uid INNER JOIN tbl_contract owner_contract ON owner_contract.contract_booking_id=owner_history.checlist_his_id INNER JOIN tbl_add_building_info b ON b.bldid=owner_unit.building_id WHERE " . $complex_scope . " AND owner_contract.contract_type='".mysql_real_escape_string($requested_type,$link)."' ORDER BY owner.o_name ASC", $link);
            while ($owner = mysql_fetch_array($owners)) { ?>
              <option value="<?php echo (int)$owner['ownid']; ?>"<?php echo $filter_owner_profile_id === (int)$owner['ownid'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($owner['o_name'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="buildingDropdown">Complex</label>
        <select name="building_id" id="buildingDropdown" class="form-control" onchange="this.form.sub_division_id.value='';this.form.unit_id.value='';this.form.submit()">
          <option value="">-- All Complexes --</option>
          <?php
            $buildings = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info b WHERE " . $complex_scope . " ORDER BY b.name ASC", $link);
            while ($building = mysql_fetch_array($buildings)) { ?>
              <option value="<?php echo (int)$building['bldid']; ?>"<?php echo $filter_building_id === (int)$building['bldid'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($building['name'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="subDivisionDropdown">Sub Division</label>
        <select name="sub_division_id" id="subDivisionDropdown" class="form-control" onchange="this.form.unit_id.value='';this.form.submit()">
          <option value="">-- All Sub Divisions --</option>
          <?php
            $floor_where = $complex_scope;
            if ($filter_building_id) { $floor_where .= " AND bf.building_id=" . $filter_building_id; }
            $floors = mysql_query("SELECT bf.building_floor_id, f.floor_no, b.name AS complex_name FROM tbl_building_floor bf INNER JOIN tbl_add_floor f ON f.fid=bf.floor_id INNER JOIN tbl_add_building_info b ON b.bldid=bf.building_id WHERE " . $floor_where . " ORDER BY " . ($filter_building_id ? '' : 'b.name ASC, ') . "f.floor_no ASC", $link);
            while ($floor = mysql_fetch_array($floors)) { ?>
              <option value="<?php echo (int)$floor['building_floor_id']; ?>"<?php echo $filter_sub_division_id === (int)$floor['building_floor_id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars(($filter_building_id ? '' : $floor['complex_name'] . ' / ') . $floor['floor_no'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="unitDropdown">Unit</label>
        <select name="unit_id" id="unitDropdown" class="form-control" onchange="this.form.submit()">
          <option value="">-- All Units --</option>
          <?php
            $unit_where = $complex_scope;
            if ($filter_building_id) { $unit_where .= " AND u.building_id=" . $filter_building_id; }
            if ($filter_sub_division_id) { $unit_where .= " AND u.building_floor_id=" . $filter_sub_division_id; }
            $units = mysql_query("SELECT u.uid, u.unit_no, b.name AS complex_name FROM tbl_add_unit u INNER JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE " . $unit_where . " ORDER BY " . ($filter_building_id ? '' : 'b.name ASC, ') . "u.unit_no ASC", $link);
            while ($unit = mysql_fetch_array($units)) { ?>
              <option value="<?php echo (int)$unit['uid']; ?>"<?php echo $filter_unit_id === (int)$unit['uid'] ? ' selected' : ''; ?>><?php echo htmlspecialchars(($filter_building_id ? '' : $unit['complex_name'] . ' / ') . $unit['unit_no'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label for="billerProfileDropdown"><?php echo $is_deal_contract_list ? 'Seller Biller Profile' : 'Biller Profile (Rental items)'; ?></label>
        <select name="biller_profile_id" id="billerProfileDropdown" class="form-control" onchange="this.form.submit()">
          <option value="">-- All Biller Profiles --</option>
          <?php
            $biller_contract_type = $is_deal_contract_list ? 'deal' : 'rental';
            $biller_where = $complex_scope . " AND rental_contract.contract_type='$biller_contract_type' AND COALESCE(bp_unit.biller_profile_id, bp_developer.biller_profile_id) IS NOT NULL";
            if ($filter_building_id) { $biller_where .= " AND b.bldid=" . $filter_building_id; }
            if ($filter_sub_division_id) { $biller_where .= " AND bf.building_floor_id=" . $filter_sub_division_id; }
            if ($filter_unit_id) { $biller_where .= " AND u.uid=" . $filter_unit_id; }
            $billers = mysql_query("SELECT DISTINCT COALESCE(bp_unit.biller_profile_id, bp_developer.biller_profile_id) AS biller_profile_id, COALESCE(bp_unit.company_name, bp_developer.company_name) AS company_name FROM tbl_contract rental_contract INNER JOIN tbl_checklist_history rental_history ON rental_history.checlist_his_id=rental_contract.contract_booking_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(cuh_lookup.cuh_id) FROM contract_unit_history cuh_lookup WHERE cuh_lookup.contract_id=rental_contract.contract_id) LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit, 0), NULLIF(rental_contract.contract_entity_id, 0), NULLIF(rental_history.history_unit, 0)) LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id, NULLIF(cuh.complex, 0), rental_history.histor_building) LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=COALESCE(u.building_floor_id, NULLIF(cuh.sub_division, 0), rental_history.history_floor) " . $listing_biller_joins . " WHERE " . $biller_where . " ORDER BY company_name ASC", $link);
            while ($billers && ($biller = mysql_fetch_array($billers))) { ?>
              <option value="<?php echo (int)$biller['biller_profile_id']; ?>"<?php echo $filter_biller_profile_id === (int)$biller['biller_profile_id'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($biller['company_name'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-sm-1" style="padding-top:25px;">
        <a class="btn btn-default" href="<?php echo WEB_URL; ?>contract/contract_list.php<?php echo $requested_type !== '' ? '?type=' . urlencode($requested_type) : ''; ?>">Reset</a>
        <?php // Developer (login_type 1) and staff roles (login_type > 5) do not get the Bookings shortcut (2026-12-26).
          $gw_login_type=(int)$_SESSION['login_type'];
          if($gw_login_type!==1 && $gw_login_type<=5){
          $booking_filters=array('srh_show_type'=>'Deal','con_sts'=>'Generate','type'=>$requested_type==='rental' ? 'rental' : 'deal');
          if($filter_lead_id) $booking_filters['lead_id']=$filter_lead_id;
          if($filter_deal_id) $booking_filters['dlid']=$filter_deal_id; ?>
        <a class="btn btn-primary" href="<?php echo WEB_URL.'booking/checklist.php?'.htmlspecialchars(http_build_query($booking_filters),ENT_QUOTES,'UTF-8'); ?>">Bookings / Generate Contract</a>
        <?php } ?>
      </div>
    </form>
</div>
    
    <div class="box box-info" style="margin-top:12px;">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Contract List';?></h3>
      </div>
      <!-- /.box-header -->
      <div c class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; margin-top:20px; ">
        <table class="table gateway-contract-table table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Contract No / Type / Days to Expire</th>
              <th>Master</th>
              <th>Client Name</th>
              <th>Contact No</th>
              <th>Unit Details</th>
              <th>Invoices</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
  $where = array($complex_scope);
  if($filter_booking_id) $where[]='t.contract_booking_id='.$filter_booking_id;
  if($filter_contract_id) $where[]='t.contract_id='.$filter_contract_id;
  if($filter_lead_id) $where[]='(lead.call_checklist_id='.$filter_lead_id.' OR lead.lead_id='.$filter_lead_id.') AND COALESCE(lead.is_delete,0)<>1';
  if($filter_deal_id) {
    $deal_leads=array($filter_deal_id);
    // Older reservations kept contracts on the parent lead. Use that fallback
    // only when this is its sole deal of this type; never guess among siblings.
    $deal_parent_result=mysql_query("SELECT child.lead_id,child.deal_type,(SELECT COUNT(*) FROM tbl_call_checklist sibling
      WHERE sibling.lead_id=child.lead_id AND sibling.direct_lead=1 AND sibling.deal_type=child.deal_type AND COALESCE(sibling.is_delete,0)<>1) AS siblings
      FROM tbl_call_checklist child WHERE child.call_checklist_id=".$filter_deal_id." AND child.direct_lead=1 AND COALESCE(child.is_delete,0)<>1",$link);
    $deal_parent=$deal_parent_result ? mysql_fetch_assoc($deal_parent_result) : false;
    if($deal_parent && (int)$deal_parent['siblings']===1 && (int)$deal_parent['lead_id']>0 &&
      ($requested_type==='' || $requested_type===$deal_parent['deal_type'])) $deal_leads[]=(int)$deal_parent['lead_id'];
    $where[]='lead.call_checklist_id IN ('.implode(',',$deal_leads).') AND COALESCE(lead.is_delete,0)<>1';
  }
  $listing_today=mysql_real_escape_string(date('Y-m-d'),$link);
  if($filter_status==='active') $where[]="t.c_status=1 AND COALESCE(t.contract_extension,0)<>2 AND (t.contract_check_out IS NULL OR t.contract_check_out='0000-00-00' OR t.contract_check_out>='$listing_today')";
  if($filter_status==='expired') $where[]="t.c_status=1 AND COALESCE(t.contract_extension,0)<>2 AND t.contract_check_out>'0000-00-00' AND t.contract_check_out<'$listing_today'";
  if($filter_status==='terminated') $where[]="t.contract_extension=2";
  if($filter_status==='closed') $where[]="t.c_status=3 AND COALESCE(t.contract_extension,0)<>2";
  if($filter_status==='ended') $where[]="t.c_status=2 AND COALESCE(t.contract_extension,0)<>2";
  if($filter_status==='draft') $where[]="t.c_status=0 AND COALESCE(t.contract_extension,0)<>2";
  if($filter_relationship==='master') $where[]='COALESCE(t.master_contract_id,0)=0';
  if($filter_relationship==='sub') $where[]='COALESCE(t.master_contract_id,0)>0';
  if ($filter_building_id) { $where[] = 'b.bldid=' . $filter_building_id; }
  if ($filter_sub_division_id) { $where[] = 'bf.building_floor_id=' . $filter_sub_division_id; }
  if ($filter_unit_id) { $where[] = 'u.uid=' . $filter_unit_id; }
  if ($filter_biller_profile_id) { $where[] = 'COALESCE(bp_unit.biller_profile_id, bp_developer.biller_profile_id)=' . $filter_biller_profile_id; }
  if ($filter_renter_profile_id) { $where[] = 't.contract_current_o_or_r_type=4 AND t.contract_current_renter_or_owner=' . $filter_renter_profile_id; }
  if ($filter_owner_profile_id) { $where[] = 'u.unit_owner_id=' . $filter_owner_profile_id; }
  if ($requested_type !== '') { $where[] = "t.contract_type='" . mysql_real_escape_string($requested_type) . "'"; }
  $query = "SELECT t.*, h.contract_generated_status,lead.call_checklist_id AS deal_lead_id,u.uid AS listing_unit_id, COALESCE(NULLIF(lead.guest_name,''), NULLIF(lead.checklist_name,''), NULLIF(t.guest_name,''), '-') AS lead_name, lead.checklist__email AS lead_email, lead.checklist_contact_no AS contact_no, renter_profile.r_email AS renter_email, COALESCE(bp_unit.company_name, bp_developer.company_name) AS biller_profile_name, b.name AS complex_name, f.floor_no AS sub_division_name, u.unit_no AS unit_name FROM tbl_contract t INNER JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id LEFT JOIN tbl_call_checklist lead ON lead.call_checklist_id=h.checklist_forin_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(cuh_lookup.cuh_id) FROM contract_unit_history cuh_lookup WHERE cuh_lookup.contract_id=t.contract_id) LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit, 0), NULLIF(t.contract_entity_id, 0), NULLIF(h.history_unit, 0)) LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id, NULLIF(cuh.complex, 0), h.histor_building) LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=COALESCE(u.building_floor_id, NULLIF(cuh.sub_division, 0), h.history_floor) LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id " . $listing_biller_joins . " LEFT JOIN tbl_add_rent renter_profile ON renter_profile.rid=t.contract_current_renter_or_owner AND t.contract_current_o_or_r_type=4 WHERE " . implode(' AND ', $where) . " ORDER BY t.contract_date DESC, t.contract_id DESC";
  $result = mysql_query($query, $link);
  $contracts=array(); $booking_ids=array(); $contract_invoices=array();
  while($contract=mysql_fetch_assoc($result)) {
    $contracts[]=$contract; $booking_ids[(int)$contract['contract_booking_id']]=(int)$contract['contract_booking_id'];
  }
  require_once __DIR__.'/generated_contract_helpers.php';
  $generated_contracts=array();
  foreach($contracts as $contract) $generated_contracts[]=(int)$contract['contract_id'];
  $generated_contracts=gateway_generated_contract_map($generated_contracts,$link);
  $master_ids=array();
  foreach($contracts as $contract) { if(!empty($contract['master_contract_id'])) $master_ids[(int)$contract['master_contract_id']]=(int)$contract['master_contract_id']; }
  $master_references=array();$master_bookings=array();
  if($master_ids) {
    $master_scope=get_complex_query('mb');
    $master_result=mysql_query("SELECT m.contract_id,m.contract_booking_id,m.contreact_ref_no,m.contract_type FROM tbl_contract m
      LEFT JOIN tbl_checklist_history mh ON mh.checlist_his_id=m.contract_booking_id
      LEFT JOIN contract_unit_history mu ON mu.cuh_id=(SELECT MAX(mx.cuh_id) FROM contract_unit_history mx WHERE mx.contract_id=m.contract_id)
      LEFT JOIN tbl_add_unit unit ON unit.uid=COALESCE(NULLIF(mu.unit,0),NULLIF(m.contract_entity_id,0),NULLIF(mh.history_unit,0))
      LEFT JOIN tbl_add_building_info mb ON mb.bldid=COALESCE(unit.building_id,NULLIF(mu.complex,0),mh.histor_building)
      WHERE m.contract_id IN (".implode(',',$master_ids).") AND (".$master_scope.")",$link);
    while($master_result && ($master_row=mysql_fetch_assoc($master_result))) { $master_bookings[(int)$master_row['contract_id']]=(int)$master_row['contract_booking_id'];$master_references[(int)$master_row['contract_id']]=preg_replace('/^CON\//i',strtolower($master_row['contract_type'])==='deal' ? 'SCON/' : 'RCON/',$master_row['contreact_ref_no']); }
  }
  foreach($contracts as &$contract) { $contract['master_booking_id']=isset($master_bookings[(int)$contract['master_contract_id']]) ? $master_bookings[(int)$contract['master_contract_id']] : 0; $contract['master_reference']=isset($master_references[(int)$contract['master_contract_id']]) ? $master_references[(int)$contract['master_contract_id']] : ''; }
  unset($contract);
  // Sub contract totals per listed master: drives the Convert / Switch Type / Close rules below.
  $gatewaySubSummary=array();foreach($contracts as $candidate){$gatewaySubSummary[(int)$candidate['contract_id']]=(int)$candidate['contract_id'];}
  $gatewaySubSummary=gateway_sub_contract_summary($gatewaySubSummary,$link);
  // Sub contracts attached to each listed master, for the "Sub Contracts" panel.
  $gatewaySubLists=array();
  foreach($gatewaySubSummary as $gwMasterId=>$gwCounts){ if($gwCounts['total']) $gatewaySubLists[(int)$gwMasterId]=array(); }
  if($gatewaySubLists) {
    $gwSubResult=mysql_query("SELECT s.contract_id,s.contract_booking_id,s.contreact_ref_no,s.contract_type,s.master_contract_id,s.contract_checkin,s.contract_check_out,s.c_status,COALESCE(s.contract_extension,0) AS contract_extension,
        TRIM(CONCAT(COALESCE(l.checklist_salutation,''),' ',COALESCE(NULLIF(l.checklist_name,''),l.guest_name,''))) AS client,b.name AS complex,f.floor_no AS subdivision,u.unit_no
      FROM tbl_contract s
      LEFT JOIN tbl_checklist_history h ON h.checlist_his_id=s.contract_booking_id
      LEFT JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id
      LEFT JOIN contract_unit_history su ON su.cuh_id=(SELECT MAX(sx.cuh_id) FROM contract_unit_history sx WHERE sx.contract_id=s.contract_id)
      LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(su.unit,0),NULLIF(s.contract_entity_id,0),NULLIF(h.history_unit,0))
      LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=u.building_floor_id
      LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
      LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(su.complex,0),h.histor_building)
      WHERE s.master_contract_id IN (".implode(',',array_keys($gatewaySubLists)).") AND (".get_complex_query('b').")
      ORDER BY s.master_contract_id,s.contract_id",$link);
    $gwToday=date('Y-m-d');
    while($gwSubResult && ($gwSub=mysql_fetch_assoc($gwSubResult))) {
      $gwEnd=substr((string)$gwSub['contract_check_out'],0,10); if($gwEnd==='0000-00-00') $gwEnd='';
      $gwStart=substr((string)$gwSub['contract_checkin'],0,10); if($gwStart==='0000-00-00') $gwStart='';
      if((int)$gwSub['contract_extension']===2) $gwState=array('Terminated','danger');
      elseif((int)$gwSub['c_status']===3) $gwState=array('Closed','danger');
      elseif((int)$gwSub['c_status']===2) $gwState=array('Ended','default');
      elseif((int)$gwSub['c_status']===1) $gwState=$gwEnd!=='' && $gwEnd<$gwToday ? array('Expired','warning') : array('Active','success');
      else $gwState=array('Draft','default');
      $gatewaySubLists[(int)$gwSub['master_contract_id']][]=array(
        'id'=>(int)$gwSub['contract_id'],
        'ref'=>preg_replace('/^CON\//i',strtolower($gwSub['contract_type'])==='deal' ? 'SCON/' : 'RCON/',(string)$gwSub['contreact_ref_no']),
        'client'=>trim((string)$gwSub['client']),
        'unit'=>implode(' / ',array_filter(array($gwSub['complex'],$gwSub['subdivision'],$gwSub['unit_no']),'strlen')),
        'start'=>$gwStart!=='' ? implode('-',array_reverse(explode('-',$gwStart))) : '',
        'end'=>$gwEnd!=='' ? implode('-',array_reverse(explode('-',$gwEnd))) : '',
        'status'=>$gwState[0],'tone'=>$gwState[1],
        'open'=>!in_array($gwState[0],array('Terminated','Closed'),true),
        'edit'=>$can_edit_contracts ? WEB_URL.'contract/edit_contract.php?id='.(int)$gwSub['contract_booking_id'].'&contractid='.(int)$gwSub['contract_id'] : '',
      );
    }
  }
  /* Switch to Sub (2026-12-15): any open master contract can be chosen - any customer, any type - within the user's properties. */
  $gatewayMasterList=array();
  $masterChoices=mysql_query("SELECT m.contract_id,m.contreact_ref_no,m.contract_type,COALESCE(NULLIF(lead.guest_name,''),NULLIF(lead.checklist_name,''),NULLIF(m.guest_name,''),'') AS client_name,b.name AS complex_name,u.unit_no FROM tbl_contract m JOIN tbl_checklist_history h ON h.checlist_his_id=m.contract_booking_id LEFT JOIN tbl_call_checklist lead ON lead.call_checklist_id=h.checklist_forin_id LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=m.contract_id) LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(m.contract_entity_id,0),h.history_unit) LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(u.building_id,NULLIF(cuh.complex,0),h.histor_building) WHERE COALESCE(m.master_contract_id,0)=0 AND NOT ".gateway_contract_finished_sql('m')." AND (".get_complex_query('b').") ORDER BY m.contract_id DESC",$link);
  while($masterChoices && ($choice=mysql_fetch_assoc($masterChoices))){
    $type=strtolower((string)$choice['contract_type']);
    $gatewayMasterList[]=array('id'=>(int)$choice['contract_id'],'ref'=>preg_replace('/^CON\//i',$type==='deal' ? 'SCON/' : 'RCON/',(string)$choice['contreact_ref_no']),'type'=>$type==='deal' ? 'Sale' : ($type==='rental' ? 'Rental' : ucfirst($type)),'client'=>trim((string)$choice['client_name']),'unit'=>implode(' / ',array_filter(array(trim((string)$choice['complex_name']),trim((string)$choice['unit_no'])))));
  }
  $can_list_invoices=(int)$_SESSION['login_type']===5;
  if(!$can_list_invoices) {
    $invoice_access=mysql_query("SELECT p.list FROM privileges p INNER JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Invoice'",$link);
    $invoice_permission=$invoice_access ? mysql_fetch_assoc($invoice_access) : false;
    $can_list_invoices=$invoice_permission && (int)$invoice_permission['list']===1;
  }
  if($can_list_invoices && $booking_ids) {
    // Resolve current and legacy invoice keys to a booking, then apply the visible contract scope.
    $invoice_result=mysql_query("SELECT i.*,COALESCE(current_booking.checlist_his_id,legacy_booking.checlist_his_id) AS invoice_booking_id,invoice_unit.unit_no AS invoice_unit_name,COALESCE(p.paid,0) AS paid FROM invoice i
      LEFT JOIN tbl_checklist_history current_booking ON current_booking.checlist_his_id=i.lead_id
        AND (i.deal_id=current_booking.checklist_forin_id OR i.deal_id=current_booking.checlist_his_id OR COALESCE(i.deal_id,0)=0)
      LEFT JOIN tbl_checklist_history legacy_booking ON legacy_booking.checlist_his_id=i.deal_id
        AND (COALESCE(i.lead_id,0)=0 OR i.lead_id=legacy_booking.checklist_forin_id)
      LEFT JOIN tbl_add_unit invoice_unit ON invoice_unit.uid=i.invoice_unit
      LEFT JOIN (SELECT invoice_id,SUM(amount_paid) AS paid FROM receipt_details GROUP BY invoice_id) p ON p.invoice_id=i.invoice_id
      WHERE COALESCE(current_booking.checlist_his_id,legacy_booking.checlist_his_id) IN (".implode(',',$booking_ids).") AND i.status IN (1,2,3) AND COALESCE(i.is_delete,0)<>1
      ORDER BY i.invoice_date DESC,i.invoice_id DESC",$link);
    if(!$invoice_result) throw new RuntimeException('Unable to load contract invoices.');
    while($invoice=mysql_fetch_assoc($invoice_result)) {
      $invoice['automatic']=in_array($invoice['invoice_type'],array('auto_invoice','auto_bill_invoice'),true);
      $contract_invoices[(int)$invoice['invoice_booking_id']][]=$invoice;
    }
  }
  $serial_no = 1;
foreach ($contracts as $row) { ?>
            <?php
            $contract_ref_no = trim((string)$row['contreact_ref_no']);
            $contractPrefix = strtolower((string)$row['contract_type']) === 'deal' ? 'SCON' : 'RCON';
            if ($contract_ref_no === '') {
                $contract_ref_no = $contractPrefix . '/' . date('Y') . '/' . str_pad((int)$row['contract_id'], 3, '0', STR_PAD_LEFT);
            } else {
                $contract_ref_no = preg_replace('/^CON\//i', $contractPrefix . '/', $contract_ref_no);
            }
            ?>
            <tr>
              <?php echo gateway_contract_listing_cells($row,$row['lead_name'],$row['contact_no'],$row['complex_name'],$row['sub_division_name'],$row['unit_name']); ?>
              <td>
              <?php if($can_list_invoices) {
                $invoices=isset($contract_invoices[(int)$row['contract_booking_id']]) ? $contract_invoices[(int)$row['contract_booking_id']] : array();
                $automatic=0;foreach($invoices as $invoice) { if($invoice['automatic']) ++$automatic; }
              ?>
                <span>Auto: <?php echo $automatic; ?></span><br><span>Manual: <?php echo count($invoices)-$automatic; ?></span><br>
              <?php } else { ?>Restricted<?php } ?>
              </td>
              <td class="gateway-contract-actions" style="min-width:340px;white-space:normal;">
                <a target="_blank" class="btn btn-success btn-xs" data-toggle="tooltip" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&amp;document=1&amp;contractid=<?php echo (int)$row['contract_id']; ?>" data-original-title="Open the contract in its template format and generate its PDF" data-generate-contract="<?php echo (int)$row['contract_id']; ?>"><i class="fa fa-file-text-o"></i> Generate Contract</a>
                <?php if(isset($generated_contracts[(int)$row['contract_id']])) { $generated=$generated_contracts[(int)$row['contract_id']]; ?><a target="_blank" class="btn btn-primary btn-xs gw-generated-btn" data-toggle="tooltip" href="<?php echo htmlspecialchars(gateway_generated_contract_url($row['contract_id']),ENT_QUOTES,'UTF-8'); ?>" data-original-title="<?php echo htmlspecialchars('Generated by '.$generated['generated_by_name'].' on '.date('d M Y, h:i A',strtotime($generated['generated_at'])),ENT_QUOTES,'UTF-8'); ?>"><i class="fa fa-eye"></i> View Generated Contract</a><?php } ?>
                <?php if($can_edit_contracts) { ?><a class="btn btn-primary btn-xs" data-toggle="tooltip" href="<?php echo WEB_URL; ?>contract/edit_contract.php?id=<?php echo (int)$row['contract_booking_id']; ?>&contractid=<?php echo (int)$row['contract_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i> Edit</a><?php } ?>
                <?php if($can_edit_contracts && !empty($row['deal_lead_id'])) { ?><a class="btn btn-primary btn-xs" href="<?php echo WEB_URL; ?>booking/add_deal.php?edit=1&amp;cc_id=<?php echo (int)$row['deal_lead_id']; ?>">Edit Deal</a><?php } ?>
                <?php
                  $gwSubs=isset($gatewaySubSummary[(int)$row['contract_id']]) ? $gatewaySubSummary[(int)$row['contract_id']] : array('total'=>0,'open'=>0);
                  $gwIsSub=!empty($row['master_contract_id']);
                  $gwFamilyReason=$gwIsSub ? 'A sub contract keeps the same type as its master contract.' : ($gwSubs['total'] ? 'This master contract has '.$gwSubs['total'].' sub contract(s) of the same type.' : '');
                ?>
                <?php if(!$gwIsSub) {
                  $gwMEnd=substr((string)$row['contract_check_out'],0,10); if($gwMEnd==='0000-00-00') $gwMEnd='';
                  $gwMStart=substr((string)$row['contract_checkin'],0,10); if($gwMStart==='0000-00-00') $gwMStart='';
                  if((int)$row['contract_extension']===2) $gwMStatus='Terminated';
                  elseif((int)$row['c_status']===3) $gwMStatus='Closed';
                  elseif((int)$row['c_status']===2) $gwMStatus='Ended';
                  elseif((int)$row['c_status']===1) $gwMStatus=$gwMEnd!=='' && $gwMEnd<date('Y-m-d') ? 'Expired' : 'Active';
                  else $gwMStatus='Draft';
                  $gwMDays='---';
                  if($gwMEnd!=='') { $gwMEndDate=DateTime::createFromFormat('!Y-m-d',$gwMEnd); if($gwMEndDate) $gwMDays=(string)max(0,(int)(new DateTime('today'))->diff($gwMEndDate)->format('%r%a')); }
                  $gwMInvoices=isset($contract_invoices[(int)$row['contract_booking_id']]) ? $contract_invoices[(int)$row['contract_booking_id']] : array();
                  $gwMAuto=0; foreach($gwMInvoices as $gwMInv) { if($gwMInv['automatic']) ++$gwMAuto; }
                  $gwMasterInfo=array(
                    'ref'=>$contract_ref_no,'type'=>ucfirst((string)$row['contract_type']),'status'=>$gwMStatus,
                    'client'=>trim((string)$row['lead_name']),'contact'=>trim((string)$row['contact_no']),
                    'unit'=>implode(' / ',array_filter(array($row['complex_name'],$row['sub_division_name'],$row['unit_name']),'strlen')),
                    'start'=>$gwMStart!=='' ? implode('-',array_reverse(explode('-',$gwMStart))) : '',
                    'end'=>$gwMEnd!=='' ? implode('-',array_reverse(explode('-',$gwMEnd))) : '',
                    'days'=>$gwMDays,
                    'invoices'=>$can_list_invoices ? 'Auto: '.$gwMAuto.' · Manual: '.(count($gwMInvoices)-$gwMAuto) : 'Restricted',
                  );
                ?><?php /* Sub Contracts button only when the list is opened for a lead (?lead_id=...) */ if(isset($_GET['lead_id']) && (int)$_GET['lead_id']>0) { ?><button type="button" class="btn btn-xs gw-subs-btn" data-info="<?php echo htmlspecialchars(json_encode($gwMasterInfo),ENT_QUOTES,'UTF-8'); ?>" data-master="<?php echo (int)$row['contract_id']; ?>" data-reference="<?php echo htmlspecialchars($contract_ref_no,ENT_QUOTES,'UTF-8'); ?>" title="Show the contracts attached to this master contract"><i class="fa fa-sitemap"></i> Sub Contracts <span class="gw-subs-count"><?php echo (int)$gwSubs['total']; ?></span></button><?php } ?><?php /* shown on every master contract, also with 0 sub contracts */ ?><?php } ?>
                <?php if($can_edit_contracts && !$gwIsSub && !$gwSubs['total'] && (int)$row['c_status']===1 && (int)$row['contract_extension']!==2) { ?><button type="button" class="btn btn-xs gw-switch-sub-btn gateway-generate-sub" data-contract="<?php echo (int)$row['contract_id']; ?>" data-lead="<?php echo (int)$row['deal_lead_id']; ?>" data-type="<?php echo htmlspecialchars(strtolower($row['contract_type']),ENT_QUOTES,'UTF-8'); ?>" data-reference="<?php echo htmlspecialchars($contract_ref_no,ENT_QUOTES,'UTF-8'); ?>" data-client="<?php echo htmlspecialchars(trim((string)$row['lead_name']),ENT_QUOTES,'UTF-8'); ?>" data-unit="<?php echo htmlspecialchars(implode(' / ',array_filter(array(trim((string)$row['complex_name']),trim((string)$row['sub_division_name']),trim((string)$row['unit_name'])))),ENT_QUOTES,'UTF-8'); ?>" title="Make this master contract a sub contract of another master"><i class="fa fa-level-down"></i> Switch to Sub</button><?php } ?>
                <?php if ((int)$row['inhouse_status'] === 1) { ?><span class="label label-success">Hand Over Complete</span><?php } elseif ($can_edit_contracts && (int)$row['c_status'] === 1) { ?>
                  <button type="button" class="btn btn-success btn-xs gateway-check-in" data-contract="<?php echo (int)$row['contract_id']; ?>"<?php echo empty($row['contract_generated_status']) ? ' disabled title="Generate the contract first"' : ''; ?>>Add to Check In</button>
                <?php } ?>
                <a class="btn btn-warning btn-xs" href="<?php echo WEB_URL; ?>contract/contract_user_log.php?con_id=<?php echo (int)$row['contract_id']; ?>">User Log</a>
                <?php if($can_list_invoices) { ?><a class="btn btn-info btn-xs" href="<?php echo WEB_URL; ?>invoice/invoice_list.php?deal_id=<?php echo (int)$row['contract_booking_id']; ?>&amp;lead_id=<?php echo (int)$row['deal_lead_id']; ?>">Invoices</a><?php } ?>
                <?php if($can_list_receipts) { ?><a class="btn btn-success btn-xs" href="<?php echo WEB_URL; ?>invoice/receipt_list.php?deal_id=<?php echo (int)$row['contract_booking_id']; ?>&lead_id=<?php echo (int)$row['deal_lead_id']; ?>">Receipts</a><?php } ?>
                <?php if($can_list_complaints && !empty($row['listing_unit_id'])) { ?><a class="btn btn-warning btn-xs" href="<?php echo WEB_URL; ?>complain/complainlist.php?srh_unit=<?php echo (int)$row['listing_unit_id']; ?>">Complaints</a><?php } ?>
                <?php if ($is_deal_contract_list) {
                  $share_email = $row['renter_email'] ? $row['renter_email'] : $row['lead_email'];
                  $share_url = WEB_URL . 'contract/view_contract.php?readonly=1&contractid=' . (int)$row['contract_id'];
                  $share_mailto = 'mailto:' . rawurlencode($share_email) . '?subject=' . rawurlencode('Contract ' . $contract_ref_no) . '&body=' . rawurlencode('Please view the contract here: ' . $share_url);
                ?>
                  <?php if($can_edit_contracts && $gwSubs['open']) { ?><span class="btn btn-danger btn-xs disabled" title="<?php echo htmlspecialchars('Close or terminate the '.$gwSubs['open'].' open sub contract(s) before closing this master contract.',ENT_QUOTES,'UTF-8'); ?>"><i class="fa fa-times"></i> Close</span><?php } ?>
                  <?php if($can_edit_contracts && !$gwSubs['open']) { ?><a class="btn btn-danger btn-xs" data-toggle="tooltip" href="<?php echo WEB_URL; ?>contract/edit_contract.php?id=<?php echo (int)$row['contract_booking_id']; ?>&contractid=<?php echo (int)$row['contract_id']; ?>#gj_insiderows_close_cont_insertdiv" data-original-title="Close Contract"><i class="fa fa-times"></i> Close</a><?php } ?>
                  <?php if ($share_email) { ?><a class="btn btn-warning btn-xs" data-toggle="tooltip" href="<?php echo htmlspecialchars($share_mailto, ENT_QUOTES, 'UTF-8'); ?>" data-original-title="Share via email"><i class="fa fa-envelope"></i> Share via email</a><?php } else { ?><span class="btn btn-default btn-xs disabled" title="No renter or lead email is available"><i class="fa fa-envelope"></i> Share via email</span><?php } ?>
                <?php } else { ?>
                  <a target="_blank" rel="noopener" class="btn btn-info btn-xs" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&amp;contractid=<?php echo (int)$row['contract_id']; ?>&amp;document=1"><i class="fa fa-file-text-o"></i> Leasing Contract</a>
                  <a target="_blank" rel="noopener" class="btn btn-warning btn-xs" href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&amp;contractid=<?php echo (int)$row['contract_id']; ?>&amp;pdf=1"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
                <?php } ?>
              </td>
            </tr>
            <?php } mysql_close($link); ?>
            
            
            
          </tbody>
        </table>
        <?php if($can_list_invoices) { foreach($contracts as $contract) {
          $modal_id='contract-invoices-'.(int)$contract['contract_id'];
          $invoices=isset($contract_invoices[(int)$contract['contract_booking_id']]) ? $contract_invoices[(int)$contract['contract_booking_id']] : array();
          $net=0;$paid=0;foreach($invoices as $invoice){$net+=(float)$invoice['invoice_net_total'];$paid+=(float)$invoice['paid'];}
        ?>
        <div class="modal fade" id="<?php echo $modal_id; ?>" tabindex="-1" role="dialog" aria-label="Contract invoices">
          <div class="modal-dialog modal-lg"><div class="modal-content">
            <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
              <h4 class="modal-title">Invoices: <?php echo htmlspecialchars(preg_replace('/^CON\//i',strtolower($contract['contract_type'])==='deal' ? 'SCON/' : 'RCON/',$contract['contreact_ref_no']),ENT_QUOTES,'UTF-8'); ?></h4></div>
            <div class="modal-body">
              <p>Total: $ <?php echo number_format($net,2); ?> &nbsp; Paid: $ <?php echo number_format($paid,2); ?> &nbsp; Balance: $ <?php echo number_format($net-$paid,2); ?></p>
              <ul class="nav nav-tabs" role="tablist">
              <?php foreach(array('all'=>'All Invoices','auto'=>'Auto Generated','manual'=>'Manual Invoices') as $tab=>$label) { ?>
                <li<?php echo $tab==='all' ? ' class="active"' : ''; ?> role="presentation"><a href="#<?php echo $modal_id.'-'.$tab; ?>" data-toggle="tab" role="tab"><?php echo $label; ?></a></li>
              <?php } ?></ul>
              <div class="tab-content">
              <?php foreach(array('all','auto','manual') as $tab) { ?>
                <div class="tab-pane<?php echo $tab==='all' ? ' active' : ''; ?>" id="<?php echo $modal_id.'-'.$tab; ?>" role="tabpanel">
                  <div class="table-responsive"><table class="table table-bordered">
                    <thead><tr><th>Invoice No.</th><th>Date</th><th>Due Date</th><th>Unit</th><th>Type</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                    <?php $shown=0;foreach($invoices as $invoice) {
                      if(($tab==='auto' && !$invoice['automatic']) || ($tab==='manual' && $invoice['automatic']))continue;
                      ++$shown;$statuses=array(1=>'Unpaid',2=>'Paid',3=>'Partial'); ?>
                      <tr><td><?php echo htmlspecialchars($invoice['invoice_no'],ENT_QUOTES,'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($invoice['invoice_date'],ENT_QUOTES,'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($invoice['invoice_due_date'],ENT_QUOTES,'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars(!empty($invoice['invoice_unit_name']) ? $invoice['invoice_unit_name'] : $contract['unit_name'],ENT_QUOTES,'UTF-8'); ?></td>
                        <td><?php echo $invoice['automatic'] ? 'Auto' : 'Manual'; ?></td>
                        <td><?php echo number_format((float)$invoice['invoice_net_total'],2); ?></td>
                        <td><?php echo number_format((float)$invoice['paid'],2); ?></td>
                        <td><?php echo number_format((float)$invoice['invoice_net_total']-(float)$invoice['paid'],2); ?></td>
                        <td><?php echo $statuses[(int)$invoice['status']]; ?></td>
                        <td><a class="btn btn-success btn-xs" target="_blank" href="<?php echo WEB_URL; ?>invoice/view_invoice.php?id=<?php echo (int)$invoice['invoice_id']; ?>">View</a>
                          <a class="btn btn-default btn-xs" target="_blank" href="<?php echo WEB_URL; ?>invoice/view_invoice.php?pdf=1&amp;id=<?php echo (int)$invoice['invoice_id']; ?>">PDF</a></td></tr>
                    <?php } if(!$shown) { ?><tr><td colspan="10">No invoices in this category.</td></tr><?php } ?>
                    </tbody></table></div>
                </div>
              <?php } ?></div>
            </div><div class="modal-footer"><a class="btn btn-info" href="<?php echo WEB_URL; ?>invoice/invoice_list.php?deal_id=<?php echo (int)$contract['contract_booking_id']; ?>&amp;lead_id=<?php echo (int)$contract['deal_lead_id']; ?>">Manage Invoices</a> <button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
          </div></div>
        </div>
        <?php } } ?>
        
    
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  
   </div>
   
  <!-- /.col -->
</div>
<!-- /.row -->


<script>
/* A contract generated in another tab gets its View Generated Contract button without reloading the list. */
window.addEventListener('storage', function (e) {
  if (e.key !== 'gwContractGenerated' || !e.newValue) return;
  var done = JSON.parse(e.newValue), link = document.querySelector('a[data-generate-contract="' + parseInt(done.id, 10) + '"]');
  if (!link || link.parentNode.querySelector('.gw-generated-btn')) return;
  var view = document.createElement('a');
  view.className = 'btn btn-primary btn-xs gw-generated-btn';
  view.target = '_blank'; view.href = done.url;
  view.innerHTML = '<i class="fa fa-eye"></i> View Generated Contract';
  link.parentNode.insertBefore(view, link.nextSibling);
  link.parentNode.insertBefore(document.createTextNode(' '), view);
});
</script>
<script type="text/javascript">
function deleteRent(Id){
  	var iAnswer = confirm("Are you sure you want to delete this Contract ?");
	if(iAnswer){
		window.location = '<?php echo WEB_URL; ?>contract/contract_list.php?id=' + Id;
	}
  }
  
  $( document ).ready(function() {
	setTimeout(function() {
		  $("#me").hide(300);
		  $("#you").hide(300);
	}, 3000);
});
</script>


<script>
function myFunction() {
    window.print();
}
</script>
<script>
$(document).on('click','.gateway-check-in',function(){
  var button=$(this);button.prop('disabled',true);
  $.ajax({url:<?php echo json_encode(WEB_URL.'booking/check_in.php'); ?>,method:'POST',dataType:'json',data:{contract_id:button.data('contract'),token:<?php echo json_encode($_SESSION['gateway_check_in_token']); ?>}})
    .done(function(response){if(response.success){window.location.reload();}else{alert(response.message);button.prop('disabled',false);}})
    .fail(function(xhr){alert(xhr.responseJSON ? xhr.responseJSON.message : 'Unable to check in. Please try again.');button.prop('disabled',false);});
});
</script>
<?php foreach(array('delete'=>'Delete Contract') as $action_modal=>$action_title) { if(($action_modal==='switch' && !$can_edit_contracts) || ($action_modal==='delete' && !$can_delete_contracts))continue; ?>
<div class="modal fade" id="gateway-contract-<?php echo $action_modal; ?>" tabindex="-1" role="dialog" aria-label="<?php echo $action_title; ?>">
 <div class="modal-dialog"><div class="modal-content"><form method="post" class="gateway-contract-action-form" action="<?php echo WEB_URL; ?>contract/contract_list.php">
  <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button><h4 class="modal-title"><?php echo $action_title; ?></h4></div>
  <div class="modal-body"><p>Contract: <strong class="gateway-action-reference"></strong></p>
   <?php if($action_modal==='switch') { ?><p>Change this contract to <strong class="gateway-action-target"></strong>?</p><?php } else { ?><p>Delete this contract and all of its subcontracts? Their lead and bookings will remain available.</p><p>Linked invoices, receipts, deposits and operational entries will also be deleted and archived. This cannot be undone from this page.</p><?php } ?>
   <input type="hidden" name="contract_action" value="<?php echo $action_modal==='switch' ? 'switch_type' : 'delete'; ?>"><input type="hidden" name="contract_id"><input type="hidden" name="target_type">
   <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['gateway_contract_action_token'],ENT_QUOTES,'UTF-8'); ?>">
  </div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn <?php echo $action_modal==='delete' ? 'btn-danger' : 'btn-primary'; ?>"><?php echo $action_title; ?></button></div>
 </form></div></div>
</div>
<?php } ?>
<script>
$(document).on('click','.gateway-contract-switch,.gateway-contract-delete',function(){
 var button=$(this),modal=$('#gateway-contract-'+(button.hasClass('gateway-contract-switch')?'switch':'delete'));
 modal.find('[name="contract_id"]').val(button.data('contract'));
 modal.find('[name="target_type"]').val(button.data('target')||'');
 modal.find('.gateway-action-reference').text(button.data('reference'));
 modal.find('.gateway-action-target').text(button.data('target')==='deal'?'Sales':'Rental');
 modal.modal('show');
});
$(document).on('submit','.gateway-contract-action-form',function(){$(this).find('button[type="submit"]').prop('disabled',true);});
</script>
<?php if($can_edit_contracts) { ?>
<style>
.gw-switch-sub-btn{background:#7a2e0e;border:1px solid #7a2e0e;color:#fff!important}
.gw-switch-sub-btn:hover,.gw-switch-sub-btn:focus{background:#5c210a!important;border:1px solid #5c210a!important;color:#fff!important}
#gateway-generate-sub.gw-ss .modal-dialog{width:640px;max-width:calc(100% - 24px)}
#gateway-generate-sub.gw-ss .modal-content{border:0!important;border-radius:14px!important;overflow:hidden;box-shadow:0 24px 60px rgba(16,24,40,.3)!important}
.gw-ss-head{display:flex;align-items:center;gap:14px;padding:18px 22px;border-bottom:1px solid #eef1f5;background:linear-gradient(180deg,#fff8f3,#fff)}
.gw-ss-icon{flex:0 0 44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#fdead7;color:#b93815;font-size:19px}
.gw-ss-titles{flex:1;min-width:0}.gw-ss-titles h4{margin:0 0 3px;font-size:18px;font-weight:700;color:#1d2939}
.gw-ss-sub{font-size:12.5px;color:#667085}.gw-ss-sub b{color:#1d2939}
button.gw-ss-x{flex:0 0 36px;width:36px;height:36px;border:1px solid #e4e7ec!important;background:#fff!important;color:#667085!important;border-radius:10px!important;font-size:22px;line-height:1;padding:0!important}
button.gw-ss-x:hover{background:#fef3f2!important;border:1px solid #fecdca!important;color:#d92d20!important}
.gw-ss-steps{display:flex;gap:6px;list-style:none;margin:0;padding:12px 22px;background:#fafbfc;border-bottom:1px solid #eef1f5}
.gw-ss-steps li{flex:1;display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;color:#98a2b3}
.gw-ss-steps li span{width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#e4e7ec;color:#667085;font-size:11.5px}
.gw-ss-steps li.on{color:#1d2939}.gw-ss-steps li.on span{background:#1f6feb;color:#fff}
.gw-ss-steps li.done{color:#067647}.gw-ss-steps li.done span{background:#dcfae6;color:#067647}
.gw-ss-body{padding:18px 22px 6px}
.gw-ss-body label{font-size:12.5px;font-weight:600;color:#344054;margin-bottom:6px;display:block}
.gw-ss-body .form-control{height:40px;border:1px solid #d0d5dd!important;border-radius:8px!important;box-shadow:none!important;font-size:13.5px}
.gw-ss-body .form-control:focus{border-color:#1f6feb!important;box-shadow:0 0 0 3px rgba(31,111,235,.12)!important}
.gw-ss-help{color:#b42318;font-size:12.5px;margin:8px 0 0}.gw-ss-help:empty{display:none}
.gw-ss-note{font-size:12.5px;color:#667085;margin:10px 0 0}.gw-ss-note i{color:#1f6feb;margin-right:4px}
.gw-ss-card.gw-ss-src{margin-bottom:14px;background:#fffaf5;border-color:#f9dbaf}
.gw-ss-src-row{display:flex;align-items:center;flex-wrap:wrap;gap:6px 12px}.gw-ss-src-row>b{font-size:15px}
.gw-ss-src-arrow{font-size:12px;color:#667085}.gw-ss-src-arrow b{color:#1d2939;font-size:12.5px}.gw-ss-src-arrow i{color:#b93815;margin-right:3px}
.gw-ss-card.gw-ss-src small i{color:#98a2b3}
.gw-ss-pane[data-pane="1"] .gw-ss-list{max-height:230px;margin-bottom:14px}
.gw-ss-steps li{flex:0 0 auto;margin-right:28px}
.gw-ss-pick-head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:8px}
.gw-ss-pick-head span{font-size:13px;font-weight:700;color:#1d2939}.gw-ss-count{font-size:12px;color:#667085}
.gw-ss-search{position:relative;margin-bottom:10px}
.gw-ss-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#98a2b3}
.gw-ss-search input{width:100%;height:40px;border:1px solid #d0d5dd;border-radius:8px;padding:0 12px 0 34px;font-size:13.5px;outline:none}
.gw-ss-search input:focus{border-color:#1f6feb;box-shadow:0 0 0 3px rgba(31,111,235,.12)}
.gw-ss-list{max-height:320px;overflow-y:auto;border:1px solid #eef1f5;border-radius:10px;padding:6px;background:#fcfcfd;display:flex;flex-direction:column;gap:6px}
button.gw-ss-item{height:auto!important;min-height:60px!important;line-height:1.35!important;white-space:normal!important;flex:0 0 auto;display:flex!important;align-items:center;gap:12px;width:100%;text-align:left;background:#fff!important;border:1px solid #e4e7ec!important;border-radius:9px!important;padding:10px 12px!important;color:#1d2939!important;cursor:pointer;transition:border-color .15s,background .15s}
button.gw-ss-item:hover{border:1px solid #84adff!important;background:#f8faff!important;color:#1d2939!important}
button.gw-ss-item.on{border:1px solid #1f6feb!important;background:#eff5ff!important;box-shadow:0 0 0 3px rgba(31,111,235,.1)}
.gw-ss-radio{flex:0 0 18px;width:18px;height:18px;border-radius:50%;border:2px solid #d0d5dd;position:relative;background:#fff}
.gw-ss-item.on .gw-ss-radio{border-color:#1f6feb}.gw-ss-item.on .gw-ss-radio:after{content:"";position:absolute;inset:3px;border-radius:50%;background:#1f6feb}
.gw-ss-item-main{flex:1;min-width:0;display:flex;flex-direction:column;gap:3px}
.gw-ss-item-top{display:flex;align-items:center;gap:8px}.gw-ss-item-top b{font-size:13.5px;color:#1d2939}
.gw-ss-type{font-style:normal;font-size:10.5px;font-weight:700;padding:1px 8px;border-radius:999px;text-transform:uppercase;letter-spacing:.04em}
.gw-ss-type.sale{background:#e7f0ff;color:#1858c4}.gw-ss-type.rent{background:#ecfdf3;color:#067647}
.gw-ss-item-meta{display:flex;flex-wrap:wrap;gap:4px 16px;font-size:12px;color:#667085}.gw-ss-item-meta i{color:#98a2b3;margin-right:2px}
.gw-ss-empty{display:flex;flex-direction:column;align-items:center;gap:3px;padding:26px 10px;color:#667085;font-size:12.5px}.gw-ss-empty i{font-size:24px;color:#c0c8d4}.gw-ss-empty b{color:#344054;font-size:13px}
.gw-ss-lead{font-size:14px;color:#1d2939;margin:0 0 14px;line-height:1.5}
.gw-ss-flow{display:flex;align-items:stretch;gap:10px;margin-bottom:14px}
.gw-ss-card{flex:1;min-width:0;border:1px solid #e4e7ec;border-radius:10px;padding:12px 14px;background:#fff;display:flex;flex-direction:column;gap:3px}
.gw-ss-card.master{background:#f5f8ff;border-color:#c7d7fe}
.gw-ss-card b{font-size:14px;color:#1d2939}.gw-ss-card small{font-size:12px;color:#667085}.gw-ss-card em{font-style:normal;font-size:12px;color:#475467;margin-top:4px}
.gw-ss-tag{align-self:flex-start;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#b93815;background:#fef6ee;border-radius:999px;padding:2px 8px;margin-bottom:4px}
.gw-ss-card.master .gw-ss-tag{color:#1858c4;background:#e7f0ff}
.gw-ss-arrow{display:flex;flex-direction:column;align-items:center;justify-content:center;color:#98a2b3;font-size:20px;text-align:center}.gw-ss-arrow small{font-size:10.5px;line-height:1.2;width:70px}
.gw-ss-warn{display:flex;gap:10px;background:#fef3f2;border:1px solid #fecdca;color:#912018;border-radius:10px;padding:11px 14px;font-size:13px;line-height:1.5;margin-bottom:12px}
.gw-ss-warn i{color:#d92d20;font-size:17px;margin-top:2px}
label.gw-ss-ack{display:flex!important;align-items:center;gap:9px;font-weight:600!important;color:#1d2939!important;cursor:pointer;font-size:13px!important}
.gw-ss-ack input{width:17px;height:17px;margin:0;accent-color:#d92d20}
.gw-ss-summary{display:grid;grid-template-columns:1fr 1fr;gap:10px 18px;background:#f9fafb;border:1px solid #eef1f5;border-radius:10px;padding:12px 14px;margin:0 0 14px}
.gw-ss-summary dt{font-size:11px;font-weight:600;color:#667085;text-transform:uppercase;letter-spacing:.04em}.gw-ss-summary dd{margin:2px 0 0;font-size:13.5px;color:#1d2939;font-weight:600}
.gw-ss-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 16px}
.gw-ss-error{margin:12px 0 0;background:#fef3f2;border:1px solid #fecdca;color:#b42318;border-radius:8px;padding:9px 12px;font-size:13px}
.gw-ss-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 22px;margin-top:14px;border-top:1px solid #eef1f5;background:#fafbfc}
.gw-ss-foot .gw-ss-btn:first-child{margin-right:auto}
button.gw-ss-btn{height:40px;padding:0 18px!important;border-radius:8px!important;font-size:13.5px;font-weight:600;border:1px solid transparent!important;display:inline-flex;align-items:center;gap:7px}
button.gw-ss-btn[hidden]{display:none!important}
button.gw-ss-btn.ghost{background:#fff!important;border:1px solid #d0d5dd!important;color:#344054!important}
button.gw-ss-btn.ghost:hover{background:#f9fafb!important;border:1px solid #98a2b3!important;color:#1d2939!important}
button.gw-ss-btn.primary{background:#1f6feb!important;color:#fff!important}button.gw-ss-btn.primary:hover{background:#1858c4!important;border:1px solid #1858c4!important}
button.gw-ss-btn.primary:disabled{opacity:.5;cursor:not-allowed}
button.gw-ss-btn.danger{background:#d92d20!important;color:#fff!important}button.gw-ss-btn.danger:hover{background:#b42318!important;border:1px solid #b42318!important}
@media(max-width:600px){.gw-ss-flow{flex-direction:column}.gw-ss-arrow{transform:rotate(90deg)}.gw-ss-grid,.gw-ss-summary{grid-template-columns:1fr}}
</style>
<div class="modal fade gw-ss" id="gateway-generate-sub" tabindex="-1" role="dialog" aria-labelledby="gwSsTitle"><div class="modal-dialog"><div class="modal-content">
<form method="post" id="gwSwitchSubForm" action="<?php echo WEB_URL; ?>contract/generate_sub_contract.php" autocomplete="off">
 <div class="gw-ss-head">
  <div class="gw-ss-icon"><i class="fa fa-level-down"></i></div>
  <div class="gw-ss-titles"><h4 id="gwSsTitle">Switch to Sub Contract</h4><div class="gw-ss-sub">Contract <b class="gateway-action-reference"></b></div></div>
  <button type="button" class="gw-ss-x" data-dismiss="modal" aria-label="Close">&times;</button>
 </div>
 <ol class="gw-ss-steps"><li data-step="1" class="on"><span>1</span> Review</li><li data-step="2"><span>2</span> Confirm</li></ol>
 <div class="gw-ss-body">
  <div class="gw-ss-pane" data-pane="1">
   <div class="gw-ss-card gw-ss-src">
    <span class="gw-ss-tag">Switching to Sub</span>
    <div class="gw-ss-src-row"><b class="gw-ss-src-ref"></b><span class="gw-ss-src-arrow"><i class="fa fa-long-arrow-right"></i> new number <b class="gw-ss-new-ref"></b></span></div>
    <small><i class="fa fa-user-o"></i> <span class="gw-ss-src-client"></span> &nbsp; <i class="fa fa-building-o"></i> <span class="gw-ss-src-unit"></span></small>
   </div>
   <div class="gw-ss-pick-head"><span>Becomes sub of master contract</span><small class="gw-ss-count"></small></div>
   <div class="gw-ss-search"><i class="fa fa-search"></i><input type="text" id="gwSsSearch" placeholder="Search by contract no., client or unit..." autocomplete="off"></div>
   <div class="gw-ss-list" id="gwSsList" role="radiogroup" aria-label="Master contracts"></div>
   <input type="hidden" name="master_contract_id" id="gateway-convert-master">
   <div class="gw-ss-warn"><i class="fa fa-exclamation-triangle"></i><div><b>This cannot be undone.</b> Once this contract is switched to Sub, it <b>cannot be made a Master contract again</b>, and it will always follow master <b class="gw-ss-master-ref">the selected master</b>.</div></div>
   <label class="gw-ss-ack"><input type="checkbox" name="confirm_ack" value="1"> I understand this contract can never become a master contract again.</label>
  </div>
  <div class="gw-ss-pane" data-pane="2" hidden>
   <p class="gw-ss-lead">Confirm with <b>your own login</b>. Your name, the date and the time are recorded with this change.</p>
   <dl class="gw-ss-summary"><div><dt>Contract</dt><dd class="gw-ss-src-ref"></dd></div><div><dt>Becomes sub of</dt><dd class="gw-ss-master-ref"></dd></div><div><dt>Signed in as</dt><dd><?php echo htmlspecialchars(isset($_SESSION['objLogin']['name']) ? $_SESSION['objLogin']['name'] : '', ENT_QUOTES, 'UTF-8'); ?></dd></div><div><dt>Date &amp; time stamp</dt><dd id="gwSsClock"></dd></div></dl>
   <div class="gw-ss-grid">
    <div><label for="gwSsUser">Username (login email)</label><input type="text" class="form-control" id="gwSsUser" name="confirm_username" autocomplete="off" placeholder="name@example.com"></div>
    <div><label for="gwSsPass">Password</label><input type="password" class="form-control" id="gwSsPass" name="confirm_password" autocomplete="new-password" placeholder="Your password"></div>
   </div>
  </div>
  <p class="gw-ss-error" role="alert" hidden></p>
  <input type="hidden" name="contract_id"><input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['gateway_contract_action_token'],ENT_QUOTES,'UTF-8'); ?>">
 </div>
 <div class="gw-ss-foot">
  <button type="button" class="gw-ss-btn ghost" data-dismiss="modal">Cancel</button>
  <button type="button" class="gw-ss-btn ghost gw-ss-back" hidden><i class="fa fa-arrow-left"></i> Back</button>
  <button type="button" class="gw-ss-btn primary gw-ss-next">Next <i class="fa fa-arrow-right"></i></button>
  <button type="submit" class="gw-ss-btn danger gw-ss-submit" hidden><i class="fa fa-lock"></i> Confirm Switch to Sub</button>
 </div>
</form></div></div></div>
<?php } ?>
<script>
$(function(){
    $('.gateway-contract-table').DataTable({dom:'Blfrtip',pageLength:10,lengthMenu:[[10,25,50,100,-1],[10,25,50,100,'All']],buttons:['csv','excel','pdf','print'],orderFixed:[[1,'asc']],order:[[0,'desc']],select:true});
});
var gatewayMasterList=<?php echo json_encode(isset($gatewayMasterList) ? $gatewayMasterList : array(),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;
$(document).on('click','.gateway-generate-sub',function(){
    var button=$(this),modal=$('#gateway-generate-sub'),current=Number(button.data('contract'));
    modal.data('src',{ref:String(button.data('reference')||''),client:String(button.data('client')||''),unit:String(button.data('unit')||''),type:String(button.data('type')||''),id:current});
    modal.data('masters',{});
    var masters=gatewayMasterList.filter(function(m){return Number(m.id)!==current;});
    masters.forEach(function(m){modal.data('masters')[m.id]=m;});
    modal.find('[name="contract_id"]').val(current);modal.find('[name="master_contract_id"]').val('');
    modal.find('.gateway-action-reference').text(button.data('reference'));
    var yr=(String(button.data('reference')||'').match(/\/(\d{4})[-\/]/)||[])[1]||String(gwNow().getFullYear());
    modal.find('.gw-ss-src-ref').text(button.data('reference'));modal.find('.gw-ss-src-client').text(button.data('client')||'—');modal.find('.gw-ss-src-unit').text(button.data('unit')||'—');
    modal.find('.gw-ss-new-ref').text('SUB_'+(String(button.data('type'))==='deal'?'SCON':'RCON')+'/'+yr+'-'+String(current).padStart(3,'0'));
    modal.find('.gw-ss-master-ref').text('the selected master');
    modal.find('#gwSsSearch').val('');gwSsRenderList(modal,masters);
    modal.find('[name="confirm_ack"]').prop('checked',false);modal.find('#gwSsUser,#gwSsPass').val('');
    gwSsStep(modal,1);modal.find('.gw-ss-next').prop('disabled',true);
    modal.modal('show');
    setTimeout(function(){modal.find('#gwSsSearch').trigger('focus');},300);
});
function gwSsEsc(v){return $('<div>').text(v==null?'':String(v)).html();}
function gwSsRenderList(modal,masters){
    var list=modal.find('#gwSsList'),sel=String(modal.find('[name="master_contract_id"]').val()||'');
    if(!masters.length){list.html('<div class="gw-ss-empty"><i class="fa fa-folder-open-o"></i><b>No master contracts found</b><span>Try a different search.</span></div>');}
    else list.html(masters.map(function(m){
        return '<button type="button" role="radio" aria-checked="'+(String(m.id)===sel)+'" class="gw-ss-item'+(String(m.id)===sel?' on':'')+'" data-id="'+m.id+'">'
          +'<span class="gw-ss-radio"></span><span class="gw-ss-item-main"><span class="gw-ss-item-top"><b>'+gwSsEsc(m.ref)+'</b><em class="gw-ss-type '+(m.type==='Sale'?'sale':'rent')+'">'+gwSsEsc(m.type)+'</em></span>'
          +'<span class="gw-ss-item-meta"><span><i class="fa fa-user-o"></i> '+gwSsEsc(m.client||'—')+'</span><span><i class="fa fa-building-o"></i> '+gwSsEsc(m.unit||'—')+'</span></span></span></button>';
    }).join(''));
    var total=Object.keys(modal.data('masters')||{}).length;
    modal.find('.gw-ss-count').text(masters.length===total ? total+' master contract'+(total===1?'':'s') : masters.length+' of '+total);
}
$(document).on('input','#gwSsSearch',function(){
    var modal=$('#gateway-generate-sub'),q=$.trim($(this).val()).toLowerCase(),all=modal.data('masters')||{};
    var list=Object.keys(all).map(function(k){return all[k];}).sort(function(a,b){return b.id-a.id;}).filter(function(m){return !q || (m.ref+' '+m.client+' '+m.unit+' '+m.type).toLowerCase().indexOf(q)>=0;});
    gwSsRenderList(modal,list);
});
$(document).on('click','#gwSsList .gw-ss-item',function(){
    var modal=$('#gateway-generate-sub');modal.find('[name="master_contract_id"]').val($(this).data('id'));
    modal.find('#gwSsList .gw-ss-item').removeClass('on').attr('aria-checked','false');$(this).addClass('on').attr('aria-checked','true');
    var m=(modal.data('masters')||{})[$(this).data('id')];if(m)modal.find('.gw-ss-master-ref').text(m.ref);
    modal.find('.gw-ss-next').prop('disabled',false);modal.find('.gw-ss-error').prop('hidden',true);
});
function gwSsStep(modal,n){
    modal.data('step',n);
    modal.find('.gw-ss-pane').each(function(){this.hidden=Number($(this).data('pane'))!==n;});
    modal.find('.gw-ss-steps li').each(function(){var k=Number($(this).data('step'));$(this).toggleClass('on',k===n).toggleClass('done',k<n);});
    modal.find('.gw-ss-back').prop('hidden',n===1);modal.find('.gw-ss-next').prop('hidden',n===2);modal.find('.gw-ss-submit').prop('hidden',n!==2);
    modal.find('.gw-ss-error').prop('hidden',true).text('');
    if(n===2)setTimeout(function(){modal.find('#gwSsUser').trigger('focus');},150);
}
function gwSsError(modal,msg){modal.find('.gw-ss-error').text(msg).prop('hidden',false);}
$(document).on('click','#gateway-generate-sub .gw-ss-next',function(){
    var modal=$('#gateway-generate-sub');
    var id=modal.find('[name="master_contract_id"]').val(),m=(modal.data('masters')||{})[id];
    if(!m){gwSsError(modal,'Choose the master contract this contract will belong to.');return;}
    if(!modal.find('[name="confirm_ack"]').is(':checked')){gwSsError(modal,'Please tick the box to confirm you understand this cannot be undone.');return;}
    gwSsStep(modal,2);
});
$(document).on('click','#gateway-generate-sub .gw-ss-back',function(){var modal=$('#gateway-generate-sub');gwSsStep(modal,Math.max(1,modal.data('step')-1));});
$(document).on('submit','#gwSwitchSubForm',function(e){
    var modal=$('#gateway-generate-sub');
    if(modal.data('step')!==2 || !$.trim($('#gwSsUser').val()) || !$('#gwSsPass').val()){e.preventDefault();e.stopImmediatePropagation();if(modal.data('step')===2)gwSsError(modal,'Enter your username and password to confirm.');return false;}
    if(!window.confirm('Final confirmation: switch '+modal.data('src').ref+' to a Sub contract of '+modal.find('.gw-ss-master-ref').first().text()+'? This cannot be undone.')){e.preventDefault();e.stopImmediatePropagation();return false;}
    modal.find('.gw-ss-submit').prop('disabled',true).html('<i class="fa fa-spinner fa-spin"></i> Switching...');
});
setInterval(function(){var c=document.getElementById('gwSsClock');if(c){var d=gwNow(),p=function(x){return String(x).padStart(2,'0');};c.textContent=p(d.getDate())+'-'+p(d.getMonth()+1)+'-'+d.getFullYear()+' '+p(d.getHours())+':'+p(d.getMinutes())+':'+p(d.getSeconds());}},1000);
</script>
<style>
.gw-subs-btn{background:#1e3c63;border-color:#1e3c63;color:#fff}
.gw-subs-btn:hover,.gw-subs-btn:focus{background:#16304f;color:#fff}
.gw-subs-count{display:inline-block;min-width:18px;padding:0 5px;margin-left:3px;border-radius:9px;background:#fff;color:#1e3c63;font-weight:700;font-size:10px;line-height:16px}
#gw-subs-modal .modal-dialog{width:min(1100px,96vw)}
#gw-subs-modal .modal-content{border:0;border-radius:10px;overflow:hidden;box-shadow:0 20px 50px rgba(15,23,42,.3)}
#gw-subs-modal .modal-header{background:#1e3c63;color:#fff;border:0;padding:16px 20px}
#gw-subs-modal .modal-header .gw-subs-head-actions .close{position:static!important;float:none!important;margin:0 0 0 6px!important}
#gw-subs-modal .gw-subs-table thead th{font-size:11.5px!important;line-height:1.3!important}
.gw-subs-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
.gw-subs-kicker{font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:#9fb6d4;font-weight:600;margin-bottom:2px}
.gw-subs-pill{display:inline-block;vertical-align:middle;margin-left:6px;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:600;background:#16a34a;color:#fff}
.gw-subs-pill.warn{background:#d97706}.gw-subs-pill.bad{background:#dc2626}.gw-subs-pill.mute{background:#64748b}
.gw-subs-head-actions{display:flex;align-items:center;gap:6px}
.gw-subs-act{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.35);color:#fff;border-radius:6px;padding:5px 11px;font-size:12.5px;line-height:1.4}
.gw-subs-act:hover,.gw-subs-act:focus{background:#fff;color:#1e3c63}
.gw-subs-act[disabled]{opacity:.6;cursor:wait}
.gw-subs-master{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px 18px;margin:14px 0 0;padding:12px 14px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px}
.gw-subs-master div.wide{grid-column:span 1}
.gw-subs-master dt{font-size:10.5px;text-transform:uppercase;letter-spacing:.5px;color:#9fb6d4;font-weight:600}
.gw-subs-master dd{margin:2px 0 0;font-size:13px;color:#fff;font-weight:500;overflow-wrap:anywhere}
@media (max-width:767px){.gw-subs-master{grid-template-columns:repeat(2,minmax(0,1fr))}}
#gw-subs-modal .modal-title{font-weight:600;font-size:17px}
#gw-subs-modal .gw-subs-sub{color:#c9d6e8;font-size:12.5px;margin-top:3px}
#gw-subs-modal .modal-body{padding:16px 20px;background:#f6f8fb}
.gw-subs-stats{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.gw-subs-stat{flex:1 1 140px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:10px 14px}
.gw-subs-stat b{display:block;font-size:20px;color:#1e293b;line-height:1.2}
.gw-subs-stat span{font-size:11.5px;color:#64748b;text-transform:uppercase;letter-spacing:.4px}
.gw-subs-stat.open b{color:#15803d}.gw-subs-stat.done b{color:#b91c1c}
.gw-subs-rule{background:#fff8e6;border:1px solid #f5d48a;color:#7a5a00;border-radius:6px;padding:8px 12px;font-size:12.5px;margin-bottom:12px}
.gw-subs-tools{display:flex;gap:8px;margin-bottom:10px}
.gw-subs-tools input,.gw-subs-tools select{height:32px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px}
.gw-subs-tools input{flex:1}
.gw-subs-table-wrap{background:#fff;border:1px solid #e2e8f0;border-radius:8px;max-height:55vh;overflow:auto}
.gw-subs-table{width:100%;margin:0;font-size:12.5px}
.gw-subs-table thead th{position:sticky;top:0;background:#eef2f7;color:#334155;font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.3px;padding:9px 10px;border-bottom:1px solid #dbe2ea;white-space:nowrap}
.gw-subs-table td{padding:8px 10px;border-top:1px solid #eef1f5;vertical-align:middle}
.gw-subs-table tbody tr:hover{background:#f8fafc}
.gw-subs-table .gw-subs-ref{font-weight:600;color:#1e3c63}
.gw-subs-table .btn{margin:1px}
.gw-subs-empty{padding:24px;text-align:center;color:#64748b}
#gw-subs-modal .modal-footer{background:#fff;border-top:1px solid #e2e8f0;padding:10px 20px}
</style>
<div class="modal fade" id="gw-subs-modal" tabindex="-1" role="dialog" aria-labelledby="gw-subs-title">
 <div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
   <div class="gw-subs-head">
    <div class="gw-subs-head-main">
     <div class="gw-subs-kicker"><i class="fa fa-sitemap"></i> Master Contract</div>
     <h4 class="modal-title" id="gw-subs-title"><span data-m="ref"></span> <span class="gw-subs-pill" data-m="status"></span></h4>
     <div class="gw-subs-sub">Sub contracts attached to this master contract</div>
    </div>
    <div class="gw-subs-head-actions">
     <button type="button" class="gw-subs-act" data-export="print" title="Print"><i class="fa fa-print"></i> Print</button>
     <button type="button" class="gw-subs-act" data-export="pdf" title="Download PDF"><i class="fa fa-file-pdf-o"></i> PDF</button>
     <button type="button" class="gw-subs-act" data-export="excel" title="Download Excel"><i class="fa fa-file-excel-o"></i> Excel</button>
     <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
    </div>
   </div>
   <dl class="gw-subs-master">
    <div><dt>Client Name</dt><dd data-m="client"></dd></div>
    <div><dt>Contact No</dt><dd data-m="contact"></dd></div>
    <div><dt>Type</dt><dd data-m="type"></dd></div>
    <div class="wide"><dt>Unit Details</dt><dd data-m="unit"></dd></div>
    <div><dt>Start</dt><dd data-m="start"></dd></div>
    <div><dt>End</dt><dd data-m="end"></dd></div>
    <div><dt>Days to Expire</dt><dd data-m="days"></dd></div>
    <div><dt>Invoices</dt><dd data-m="invoices"></dd></div>
   </dl>
  </div>
  <div class="modal-body">
   <div class="gw-subs-stats">
    <div class="gw-subs-stat"><b data-stat="total">0</b><span>Total sub contracts</span></div>
    <div class="gw-subs-stat open"><b data-stat="open">0</b><span>Open</span></div>
    <div class="gw-subs-stat done"><b data-stat="done">0</b><span>Closed / Terminated</span></div>
   </div>
   <div class="gw-subs-rule"><i class="fa fa-info-circle"></i> This master contract has sub contracts, so it cannot become a sub contract. To close it, every sub contract must be closed or terminated first.</div>
   <div class="gw-subs-tools"><input type="search" id="gw-subs-search" placeholder="Search contract no, unit or client..." aria-label="Search sub contracts">
    <select id="gw-subs-status" aria-label="Filter by status"><option value="">All statuses</option><option value="open">Open only</option><option value="done">Closed / Terminated</option></select></div>
   <div class="gw-subs-table-wrap"><table class="table gw-subs-table"><thead><tr><th>#</th><th>Contract No</th><th>Unit Details</th><th>Client</th><th>Start</th><th>End</th><th>Status</th><th>Action</th></tr></thead><tbody id="gw-subs-rows"></tbody></table></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>
 </div></div>
</div>
<script>
(function($){
  var data=<?php echo json_encode(isset($gatewaySubLists) ? $gatewaySubLists : array()); ?>||{};
  var base=<?php echo json_encode(WEB_URL.'contract/view_contract.php?readonly=1&document=1&contractid='); ?>;
  var rows=[],master={};
  function visible(){
    var q=$.trim($('#gw-subs-search').val()).toLowerCase(),st=$('#gw-subs-status').val();
    return $.grep(rows,function(r){
      if(st==='open'&&!r.open)return false; if(st==='done'&&r.open)return false;
      return !q||(r.ref+' '+r.unit+' '+r.client).toLowerCase().indexOf(q)>=0;
    });
  }
  var heads=['#','Contract No','Unit Details','Client','Start','End','Status'];
  var masterFields=[['Client Name','client'],['Contact No','contact'],['Type','type'],['Unit Details','unit'],['Start','start'],['End','end'],['Days to Expire','days'],['Invoices','invoices']];
  function fileBase(){return 'Sub-Contracts-'+String(master.ref||'master').replace(/[^A-Za-z0-9_-]+/g,'-');}
  function reportHtml(list){
    var h='<h1>Master Contract '+esc(master.ref)+' <span class="pill">'+esc(master.status||'')+'</span></h1><table class="meta">';
    for(var i=0;i<masterFields.length;i+=4){h+='<tr>';for(var j=i;j<i+4&&j<masterFields.length;j++){h+='<th>'+masterFields[j][0]+'</th><td>'+esc(master[masterFields[j][1]]||'---')+'</td>';}h+='</tr>';}
    h+='</table><h2>Sub contracts attached to this master contract ('+list.length+')</h2><table class="grid"><thead><tr>';
    $.each(heads,function(i,t){h+='<th>'+t+'</th>';});h+='</tr></thead><tbody>';
    $.each(list,function(i,r){h+='<tr><td>'+(i+1)+'</td><td>'+esc(r.ref)+'</td><td>'+esc(r.unit||'---')+'</td><td>'+esc(r.client||'---')+'</td><td>'+esc(r.start||'---')+'</td><td>'+esc(r.end||'---')+'</td><td>'+esc(r.status)+'</td></tr>';});
    return h+'</tbody></table>';
  }
  function doPrint(list){
    var w=window.open('','_blank');
    if(!w){alert('Please allow pop-ups to print.');return;}
    w.document.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>'+esc(fileBase())+'</title><style>'
      +'body{font:12px/1.45 Arial,sans-serif;color:#1e293b;margin:24px}h1{font-size:18px;color:#1e3c63;margin:0 0 10px}h2{font-size:14px;color:#1e3c63;margin:18px 0 8px}'
      +'.pill{font-size:11px;background:#e2e8f0;border-radius:10px;padding:2px 8px;vertical-align:middle}table{border-collapse:collapse;width:100%}'
      +'.meta th{background:#f1f5f9;text-align:left;width:11%;font-weight:600}.meta th,.meta td{border:1px solid #cbd5e1;padding:5px 7px}'
      +'.grid th{background:#1e3c63;color:#fff;text-align:left}.grid th,.grid td{border:1px solid #cbd5e1;padding:5px 7px}.grid tr:nth-child(even) td{background:#f8fafc}'
      +'.foot{margin-top:12px;color:#64748b;font-size:11px}@page{size:A4 landscape;margin:12mm}thead{display:table-header-group}tr{page-break-inside:avoid}'
      +'</style></head><body>'+reportHtml(list)+'<p class="foot">Printed '+gwNow().toLocaleString()+'</p></body></html>');
    w.document.close();w.focus();setTimeout(function(){w.print();},300);
  }
  function doPdf(list,btn){
    if(!window.pdfMake){doPrint(list);return;}
    var meta=[];
    for(var i=0;i<masterFields.length;i+=4){var line=[];for(var j=i;j<i+4;j++){var f=masterFields[j];line.push(f?{text:f[0],bold:true,fillColor:'#f1f5f9'}:'',f?String(master[f[1]]||'---'):'');}meta.push(line);}
    var body=[$.map(heads,function(t){return {text:t,bold:true,color:'#fff',fillColor:'#1e3c63'};})];
    $.each(list,function(i,r){body.push([String(i+1),r.ref,r.unit||'---',r.client||'---',r.start||'---',r.end||'---',r.status]);});
    pdfMake.createPdf({pageSize:'A4',pageOrientation:'landscape',pageMargins:[28,28,28,28],defaultStyle:{fontSize:9},
      content:[{text:'Master Contract '+master.ref+(master.status?'  ('+master.status+')':''),fontSize:15,bold:true,color:'#1e3c63',margin:[0,0,0,8]},
        {table:{widths:['auto','*','auto','*','auto','*','auto','*'],body:meta},layout:{hLineColor:'#cbd5e1',vLineColor:'#cbd5e1'}},
        {text:'Sub contracts attached to this master contract ('+list.length+')',fontSize:12,bold:true,color:'#1e3c63',margin:[0,14,0,6]},
        {table:{headerRows:1,widths:[22,'auto','*','auto','auto','auto','auto'],body:body},layout:{hLineColor:'#cbd5e1',vLineColor:'#cbd5e1',fillColor:function(r){return r>0&&r%2===0?'#f8fafc':null;}}}],
      footer:function(p,n){return {text:'Page '+p+' of '+n,alignment:'right',fontSize:8,color:'#64748b',margin:[0,8,28,0]};}
    }).download(fileBase()+'.pdf');
  }
  function doExcel(list){
    var html='<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="utf-8"></head><body>'+reportHtml(list)+'</body></html>';
    var blob=new Blob(['﻿'+html],{type:'application/vnd.ms-excel'}),a=document.createElement('a');
    a.href=URL.createObjectURL(blob);a.download=fileBase()+'.xls';document.body.appendChild(a);a.click();
    setTimeout(function(){URL.revokeObjectURL(a.href);a.remove();},0);
  }
  $(document).on('click','#gw-subs-modal [data-export]',function(){
    var list=visible(),kind=$(this).data('export');
    if(kind==='print')doPrint(list);else if(kind==='pdf')doPdf(list,this);else doExcel(list);
  });  function esc(v){return $('<div>').text(v==null?'':String(v)).html();}
  function render(){
    var q=$.trim($('#gw-subs-search').val()).toLowerCase(),st=$('#gw-subs-status').val(),html='',n=0;
    $.each(rows,function(i,r){
      if(st==='open'&&!r.open)return; if(st==='done'&&r.open)return;
      if(q&&(r.ref+' '+r.unit+' '+r.client).toLowerCase().indexOf(q)<0)return;
      n++;
      html+='<tr><td>'+n+'</td><td class="gw-subs-ref">'+esc(r.ref)+'</td><td>'+esc(r.unit||'---')+'</td><td>'+esc(r.client||'---')+'</td><td>'+esc(r.start||'---')+'</td><td>'+esc(r.end||'---')+'</td>'
        +'<td><span class="label label-'+esc(r.tone)+'">'+esc(r.status)+'</span></td>'
        +'<td style="white-space:nowrap"><a class="btn btn-success btn-xs" target="_blank" rel="noopener" href="'+esc(base+r.id)+'"><i class="fa fa-eye"></i> View</a>'
        +(r.edit?'<a class="btn btn-primary btn-xs" href="'+esc(r.edit)+'"><i class="fa fa-pencil"></i> Edit</a>':'')+'</td></tr>';
    });
    $('#gw-subs-rows').html(html||'<tr><td colspan="8" class="gw-subs-empty">'+(rows.length?'No sub contracts match your search.':'<i class="fa fa-sitemap" style="font-size:22px;display:block;margin-bottom:6px;color:#94a3b8"></i>No sub contracts are attached to this master contract yet.')+'</td></tr>');
    $('#gw-subs-modal .gw-subs-rule,#gw-subs-modal .gw-subs-tools').toggle(rows.length>0);
    $('#gw-subs-modal [data-export]').prop('disabled',!rows.length);
  }
  $(document).on('click','.gw-subs-btn',function(){
    var id=$(this).data('master'),open=0;
    rows=data[id]||[];
    $.each(rows,function(i,r){if(r.open)open++;});
    master=$(this).data('info')||{ref:$(this).data('reference')};
    $.each(['ref','client','contact','type','unit','start','end','days','invoices'],function(i,k){$('#gw-subs-modal [data-m='+k+']').text(master[k]||'---');});
    var tone={Active:'',Expired:'warn',Closed:'bad',Terminated:'bad'}[master.status];
    $('#gw-subs-modal [data-m=status]').text(master.status||'').attr('class','gw-subs-pill '+(tone===undefined?'mute':tone)).toggle(!!master.status);
    $('[data-stat=total]').text(rows.length);$('[data-stat=open]').text(open);$('[data-stat=done]').text(rows.length-open);
    $('#gw-subs-search').val('');$('#gw-subs-status').val('');
    render();
    $('#gw-subs-modal').modal('show');
  });
  $(document).on('input change','#gw-subs-search,#gw-subs-status',render);
})(jQuery);
</script>
<?php include('../footer.php'); ?>
