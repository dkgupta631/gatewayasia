<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
require_once dirname(__DIR__) . '/gw_staff_access.php';
require_once __DIR__ . '/deal_form_helpers.php';

/*
 * Add / Edit Deal.
 *   ?reserve_no=&lead_id=  convert an active reservation into a deal
 *   ?cc_id=                edit a deal (&edit=1: reservation dates are read-only)
 * The customer, unit and reservation details always come from the database, never from the form:
 * they are shown read-only, and read-only/disabled fields used to be saved back as empty values.
 */
$user_id = gw_crm_user_id($link); // staff work on their developer's deals
$deal_id = isset($_GET['cc_id']) ? (int)$_GET['cc_id'] : 0;
$is_edit = gw_num($deal_id) > 0;
$form_url = WEB_URL . 'booking/add_deal.php' . ($is_edit ? '?cc_id=' . $deal_id : '');
$msg = '';

function gateway_deal_query($sql,$link) {
  $result=mysql_query($sql,$link);
  if($result===false)throw new RuntimeException(mysql_error($link));
  return $result;
}

if(isset($_POST['submitchecklist'])){
  $gatewayDealTransaction = false;
  $reserve_id = isset($_POST['reserve_no']) ? (int)$_POST['reserve_no'] : 0;
  try {
    foreach($_POST as $post_value) {
      foreach((array)$post_value as $post_item) {
        if(!is_scalar($post_item))throw new InvalidArgumentException('Invalid submitted field.');
      }
    }

    // Permission: same Leads add/edit privilege as before (super admin always allowed).
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_row = mysql_fetch_array(gateway_deal_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link));
      if(!$accs_row || gw_num($accs_row[$is_edit ? 'edit' : 'add']) != 1)throw new InvalidArgumentException('You do not have permission to change deals.');
    }

    $fields = gw_deal_posted_fields($_POST, $link);   // throws InvalidArgumentException with a clear message
    $social_rows = gw_deal_posted_social($_POST);

    // These writes must share rollback semantics. Deploy the accompanying
    // engine migration before enabling this version on a legacy database.
    foreach(array('tbl_call_checklist','tbl_checklist_history','tbl_lead_social_media','tbl_add_unit','reservation') as $transaction_table) {
      $definition=mysql_fetch_row(gateway_deal_query('SHOW CREATE TABLE `'.$transaction_table.'`',$link));
      if(!preg_match('/ENGINE=InnoDB\b/i',$definition[1]))throw new RuntimeException('Transactional table upgrade required: '.$transaction_table);
    }
    gateway_deal_query('START TRANSACTION',$link);
    $gatewayDealTransaction = true;

    if($is_edit) {
      $deal=mysql_fetch_assoc(gateway_deal_query('SELECT * FROM tbl_call_checklist WHERE call_checklist_id='.$deal_id.' AND COALESCE(is_delete,0)<>1 FOR UPDATE',$link));
      if(!$deal)throw new InvalidArgumentException('This deal no longer exists.');
      $reserve_id=(int)$deal['reservation_id'];

      // Earlier saves could blank the name; take it from the linked customer again.
      if(gw_trim((string)$deal['checklist_name'])==='' && (int)$deal['lead_id']>0) {
        $parent=mysql_fetch_assoc(gateway_deal_query('SELECT checklist_name FROM tbl_call_checklist WHERE call_checklist_id='.(int)$deal['lead_id'],$link));
        if($parent)$fields['checklist_name']=gw_deal_sql($parent['checklist_name'],$link);
      }
      $set=array();
      foreach($fields as $column=>$sql_value)$set[]=$column.'='.$sql_value;
      gateway_deal_query('UPDATE tbl_call_checklist SET '.gw_implode(', ',$set).' WHERE call_checklist_id='.$deal_id,$link);

      // Only the period can change here. A deal with several units keeps each unit's own period.
      $history=gateway_deal_query('SELECT checlist_his_id FROM tbl_checklist_history WHERE checklist_forin_id='.$deal_id.' AND entity_type IS NULL FOR UPDATE',$link);
      if(mysql_num_rows($history)===1 && isset($_POST['historydate'],$_POST['history_to_date'])) {
        $history_row=mysql_fetch_assoc($history);
        list($from_date,$to_date)=gw_deal_period($_POST['historydate'],$_POST['history_to_date']);
        gateway_deal_query("UPDATE tbl_checklist_history SET history_date='$from_date', history_to_date='$to_date' WHERE checlist_his_id=".(int)$history_row['checlist_his_id'],$link);
        if($reserve_id)gateway_deal_query("UPDATE reservation SET historydate='$from_date', history_to_date='$to_date' WHERE reserve_id=".$reserve_id,$link);
      }
    } else {
      // Lock the reservation before checking conversion so concurrent submits
      // cannot both turn the same hold into a deal.
      if(!$reserve_id)throw new InvalidArgumentException('A deal is created from a reservation. Open the Reservation List and choose "Convert to Deal".');
      $lead_id=isset($_POST['txtpersonname']) ? (int)$_POST['txtpersonname'] : 0;
      $reservation_guard=gateway_deal_query("SELECT r.* FROM reservation r JOIN tbl_add_unit u ON u.uid=r.ddlUnitNo JOIN tbl_add_building_info b ON b.bldid=u.building_id WHERE r.reserve_id=".$reserve_id." AND r.lead_id=".$lead_id." AND r.status='active' AND r.history_to_date>=CURDATE() AND ".get_complex_query('b').' FOR UPDATE',$link);
      $reservation_row=mysql_fetch_assoc($reservation_guard);
      $converted=gateway_deal_query('SELECT call_checklist_id FROM tbl_call_checklist WHERE reservation_id='.$reserve_id.' AND direct_lead=1 LIMIT 1 FOR UPDATE',$link);
      if(!$reservation_row || mysql_num_rows($converted)) {
        gateway_deal_query('ROLLBACK',$link);$gatewayDealTransaction=false;
        redirectTo(WEB_URL.'booking/reservation_list.php?m=locked');die();
      }
      $parent=mysql_fetch_assoc(gateway_deal_query('SELECT checklist_name,referred_by_type,referred_by_id FROM tbl_call_checklist WHERE call_checklist_id='.$lead_id.' AND COALESCE(is_delete,0)<>1',$link));
      if(!$parent)throw new InvalidArgumentException('The customer of this reservation no longer exists.');

      $saved_type=strtolower((string)($reservation_row['reservation_type'] ? $reservation_row['reservation_type'] : $reservation_row['historytypes']));
      $deal_type=gw_in_array($saved_type,array('sale','sales','deal'),true) ? 'deal' : (gw_in_array($saved_type,array('rent','rental'),true) ? 'rental' : $saved_type);
      if(!gw_in_array($deal_type,array('rental','deal','hotel'),true))throw new InvalidArgumentException('The reservation has no valid type.');
      list($from_date,$to_date)=gw_deal_period(
        empty($_POST['historydate']) ? $reservation_row['historydate'] : $_POST['historydate'],
        empty($_POST['history_to_date']) ? $reservation_row['history_to_date'] : $_POST['history_to_date']);

      $fields['deal_type']="'$deal_type'";
      $fields = gw_num($fields) + gw_num( array(
        'user_id'=>(int)$user_id,
        'checklist_name'=>gw_deal_sql($parent['checklist_name'],$link),
        'checklist_password'=>"''",
        'added_date'=>"'".gw_date('Y-m-d')."'",
        'agency_representative_id'=>0,
        'direct_deal'=>1,
        'direct_lead'=>1,
        'lead_id'=>$lead_id,
        'reservation_id'=>$reserve_id,
        'referred_by_type'=>gw_deal_sql($parent['referred_by_type'],$link),
        'referred_by_id'=>(int)$parent['referred_by_id'],
      ));
      gateway_deal_query('INSERT INTO tbl_call_checklist('.gw_implode(',',gw_array_keys($fields)).') VALUES('.gw_implode(',',$fields).')',$link);
      $saved_id=(int)mysql_insert_id($link);
      gateway_deal_query("UPDATE reservation SET historydate='$from_date', history_to_date='$to_date' WHERE reserve_id=".$reserve_id,$link);

      $history_values=array(
        'checklist_forin_id'=>$saved_id,
        'history_type'=>"'$deal_type'",
        'checklist_lead_id'=>gw_deal_sql(gw_deal_next_number($user_id,$link),$link),
        'history_date'=>"'$from_date'",
        'history_to_date'=>"'$to_date'",
        'reservation_no'=>gw_deal_sql($reservation_row['reservation_no'],$link),
        'histor_building'=>(int)$reservation_row['complex'],
        'history_floor'=>(int)$reservation_row['ddlFloorNo'],
        'history_unit'=>(int)$reservation_row['ddlUnitNo'],
        'history_stage'=>0,
        'history_remark'=>gw_deal_sql($reservation_row['remarkhistory'],$link),
        'history_status'=>gw_deal_sql($reservation_row['historystatus'],$link),
        'checklisthistory_name'=>gw_deal_sql($reservation_row['txtchecklistname'],$link),
        'checklisthistory_company'=>gw_deal_sql($reservation_row['txtchecklisthistory_company'],$link),
      );
      gateway_deal_query('INSERT INTO tbl_checklist_history('.gw_implode(',',gw_array_keys($history_values)).') VALUES('.gw_implode(',',$history_values).')',$link);

      $unit_status=array('confirmed'=>2,'reserved'=>4);
      if(isset($unit_status[$reservation_row['historystatus']]))gateway_deal_query('UPDATE tbl_add_unit SET availability_status='.$unit_status[$reservation_row['historystatus']].' WHERE uid='.(int)$reservation_row['ddlUnitNo'],$link);
    }

    // The form lists every social link of the deal, so the posted rows replace the saved ones.
    $social_owner=$is_edit ? $deal_id : $saved_id;
    if($is_edit)gateway_deal_query('DELETE FROM tbl_lead_social_media WHERE lead_social_lead_id='.$social_owner,$link);
    foreach($social_rows as $social) {
      gateway_deal_query("INSERT INTO tbl_lead_social_media(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES($social_owner,".gw_deal_sql($social['name'],$link).','.gw_deal_sql($social['link'],$link).",'active')",$link);
    }

    gateway_deal_query('COMMIT',$link);$gatewayDealTransaction=false;
    redirectTo(WEB_URL . 'booking/reservation_list.php?m=' . ($is_edit ? 'up' : 'add'));
    die();
  } catch(Exception $e) {
    if($gatewayDealTransaction)mysql_query('ROLLBACK',$link);
    if($e instanceof InvalidArgumentException) {
      $msg=$e->getMessage();
    } else {
      error_log('Gateway deal save failed: user='.(int)$user_id.' deal='.$deal_id.' reservation='.$reserve_id.' error='.$e->getMessage());
      $msg='Unable to save the deal. Please try again or contact support.';
    }
  }
}

/* ---------- Load the page data ---------- */
$record = null;        // the deal (edit) or the customer it will be created from (add)
$units = array();      // reservation / unit rows
$reserve_no = 0;
$lead_id = 0;
if($is_edit) {
  $result = mysql_query('SELECT * FROM tbl_call_checklist WHERE call_checklist_id='.$deal_id.' AND COALESCE(is_delete,0)<>1',$link);
  $record = $result ? mysql_fetch_assoc($result) : null;
  if($record) {
    $lead_id = (int)$record['lead_id'];
    $reserve_no = (int)$record['reservation_id'];
    if(gw_trim((string)$record['checklist_name'])==='' && $lead_id) {
      $parent = mysql_fetch_assoc(mysql_query('SELECT checklist_name FROM tbl_call_checklist WHERE call_checklist_id='.$lead_id,$link));
      if($parent)$record['checklist_name'] = $parent['checklist_name'];
    }
    $units = gw_deal_rows("SELECT h.reservation_no, h.checklisthistory_name AS name, h.checklisthistory_company AS company, h.history_type AS type,
        h.history_date AS from_date, h.history_to_date AS to_date, h.history_status AS status, h.history_remark AS remark,
        b.name AS complex, f.floor_no AS floor, u.unit_no AS unit
      FROM tbl_checklist_history h
      LEFT JOIN tbl_add_building_info b ON b.bldid=h.histor_building
      LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=h.history_floor
      LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
      LEFT JOIN tbl_add_unit u ON u.uid=h.history_unit
      WHERE h.checklist_forin_id=".$deal_id." AND h.entity_type IS NULL ORDER BY h.checlist_his_id",$link);
  }
} else {
  $reserve_no = isset($_GET['reserve_no']) ? (int)$_GET['reserve_no'] : (isset($_POST['reserve_no']) ? (int)$_POST['reserve_no'] : 0);
  $lead_id = isset($_GET['lead_id']) ? (int)$_GET['lead_id'] : (isset($_POST['txtpersonname']) ? (int)$_POST['txtpersonname'] : 0);
  if($reserve_no && $lead_id) {
    $units = gw_deal_rows("SELECT r.reservation_no, r.txtchecklistname AS name, r.txtchecklisthistory_company AS company, r.historytypes AS type, r.reservation_type,
        r.historydate AS from_date, r.history_to_date AS to_date, r.historystatus AS status, r.remarkhistory AS remark, r.status AS hold_status,
        b.name AS complex, f.floor_no AS floor, u.unit_no AS unit
      FROM reservation r
      LEFT JOIN tbl_add_building_info b ON b.bldid=r.complex
      LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=r.ddlFloorNo
      LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
      LEFT JOIN tbl_add_unit u ON u.uid=r.ddlUnitNo
      WHERE r.lead_id=".$lead_id." AND r.reserve_id=".$reserve_no,$link);
    if($units) {
      if(strtolower((string)$units[0]['hold_status'])!=='active' || gw_rel($units[0]['to_date'], '<', gw_date('Y-m-d'))) {
        redirectTo(WEB_URL . 'booking/reservation_list.php?m=locked');
        die();
      }
      $result = mysql_query('SELECT * FROM tbl_call_checklist WHERE call_checklist_id='.$lead_id.' AND COALESCE(is_delete,0)<>1',$link);
      $record = $result ? mysql_fetch_assoc($result) : null;
      if($record) {
        $type = strtolower((string)($units[0]['reservation_type'] ? $units[0]['reservation_type'] : $units[0]['type']));
        $record['deal_type'] = gw_in_array($type,array('sale','sales','deal'),true) ? 'deal' : ($type==='rent' ? 'rental' : $type);
      }
    }
  }
}

$page_title = $is_edit ? 'Edit Deal' : 'Add Deal';
$single_unit = gw_count($units)===1;
$dates_locked = isset($_GET['edit']);
if($is_edit && isset($_GET['renew']) && $single_unit) {   // Renew: the new period starts where the old one ended
  $units[0]['from_date'] = $units[0]['to_date'];
  $units[0]['to_date'] = '';
}
$social = array();
$v = array();
if($record) {
  $social = gw_deal_rows('SELECT lead_social_social_name AS name, lead_social_link AS link FROM tbl_lead_social_media WHERE lead_social_lead_id='.(int)$record['call_checklist_id']." AND lead_social_link<>'' ORDER BY lead_social_id",$link);
  $v = array(
    'txtsalutation'=>$record['checklist_salutation'], 'dealType'=>$record['deal_type'],
    'txtmobile'=>gw_deal_phone_display($record['checklist_contact_no']), 'txtaltermobile'=>gw_deal_phone_display($record['checklist_alter_mobile']),
    'txtemail'=>$record['checklist__email'],
    'txtdob'=>gw_in_array($record['lead_dob'],array(null,'','0000-00-00','1970-01-01'),true) ? '' : $record['lead_dob'],
    'txtcompany'=>$record['lead_company_name'], 'txtnationality'=>$record['lead_nationality'] ? $record['lead_nationality'] : 'Cambodia',
    'txtidtypes'=>$record['lead_id_type'], 'txtidno'=>$record['lead_id_no'], 'txtaddress'=>gw_trim((string)$record['lead_address']),
    'txtBCity'=>$record['lead_city'], 'txtBState'=>$record['lead_state'], 'txtBCountry'=>$record['lead_country'],
    'txtBPincode'=>(int)$record['lead_pincode'] ? $record['lead_pincode'] : '',
    'txtbankname'=>$record['lead_bank'], 'txtaccountno'=>$record['lead_account_no'],
    'txtagent'=>$record['agency'], 'txtsalesperson'=>$record['employee'], 'txtassignedby'=>$record['lead_assigned_by'],
    'hotflag'=>$record['checklist_hot_cold_warm'], 'checklistnote'=>$record['status_remark'], 'txtcheckstatus'=>$record['checklist_status'],
    'txtsource'=>$record['checklist_source'], 'txtleadcontacttype'=>$record['checklist_contact_type'],
    'historydate'=>$single_unit ? $units[0]['from_date'] : '', 'history_to_date'=>$single_unit ? $units[0]['to_date'] : '',
  );
  // After a rejected save, show what the user typed instead of the stored values.
  if($msg!=='') {
    foreach($v as $key=>$value) if(isset($_POST[$key]) && is_scalar($_POST[$key]))$v[$key]=(string)$_POST[$key];
    if(isset($_POST['txtsocialname']) && is_array($_POST['txtsocialname'])) {
      $social = array();
      foreach($_POST['txtsocialname'] as $i=>$name)$social[] = array('name'=>is_scalar($name) ? $name : '', 'link'=>isset($_POST['txtsociallink'][$i]) && is_scalar($_POST['txtsociallink'][$i]) ? $_POST['txtsociallink'][$i] : '');
    }
  }
}
$countries = array();
foreach(gw_deal_rows('SELECT nicename FROM country ORDER BY id',$link) as $row)$countries[$row['nicename']] = $row['nicename'];
$agents = gw_deal_pairs('SELECT fid AS id, floor_no AS label FROM tbl_add_agency ORDER BY fid',$link);
$employees = gw_deal_pairs('SELECT eid AS id, e_name AS label FROM tbl_add_employee ORDER BY e_name',$link);
$sources = gw_deal_pairs('SELECT lead_source_id AS id, lead_source_name AS label FROM tbl_lead_source ORDER BY lead_source_id',$link);
$contact_types = gw_deal_pairs('SELECT contact_type_id AS id, contact_type_name AS label FROM tbl_lead_contact_type ORDER BY contact_type_id',$link);
$deal_types = array('rental'=>'Rental','deal'=>'Deal');
if($record && $v['dealType']==='hotel')$deal_types['hotel'] = 'Hotel';
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/deal-form.css?v=20261230">

<section class="content-header">
  <h1><?php echo $page_title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active"><?php echo $page_title; ?></li>
  </ol>
  <div class="topbackplusadd"><a class="btn btn-primary" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a></div>
</section>

<section class="content">
<?php if(!$record) { ?>
  <div class="gwd-alert gwd-alert-info" role="alert"><i class="fa fa-info-circle"></i>
    <div><?php echo $is_edit ? 'This deal could not be found. It may have been deleted.' : 'A deal is created from a reservation. Open the Reservation List and choose &quot;Convert to Deal&quot;.'; ?>
    <a href="<?php echo WEB_URL; ?>booking/reservation_list.php">Go to Reservation List</a></div></div>
<?php } else { ?>
<form id="dealform" class="gwd" action="<?php echo gw_deal_h($form_url); ?>" method="post" novalidate>
  <input type="hidden" name="reserve_no" value="<?php echo $reserve_no ? $reserve_no : ''; ?>">
  <input type="hidden" name="txtpersonname" value="<?php echo $lead_id; ?>">

  <?php if($msg!=='') { ?>
    <div class="gwd-alert" role="alert"><i class="fa fa-exclamation-circle"></i><div><?php echo gw_deal_h($msg); ?></div></div>
  <?php } ?>

  <div class="gwd-card">
    <div class="gwd-head"><span class="gwd-ico"><i class="fa fa-user"></i></span><div><h2>Customer Details</h2><p>Who the deal is for and how to reach them</p></div>
      <?php if($is_edit) { ?><span class="gwd-tag">Deal #<?php echo $deal_id; ?></span><?php } ?></div>
    <div class="gwd-grid">
      <div class="gwd-field"><label for="txtsalutation">Salutation</label>
        <select name="txtsalutation" id="txtsalutation"><?php echo gw_deal_options(array('Mr'=>'Mr','Ms'=>'Ms','Dr'=>'Dr'),$v['txtsalutation']); ?></select></div>
      <div class="gwd-field"><label for="deal_customer">Customer Name</label>
        <input type="text" id="deal_customer" value="<?php echo gw_deal_h($record['checklist_name']); ?>" readonly></div>
      <div class="gwd-field"><label for="dealType">Deal Type <b>*</b></label>
        <?php if($is_edit) { ?>
          <select name="dealType" id="dealType" required><?php echo gw_deal_options($deal_types,$v['dealType'],'Select deal type'); ?></select>
        <?php } else { ?>
          <input type="hidden" name="dealType" value="<?php echo gw_deal_h($v['dealType']); ?>">
          <input type="text" id="dealType" value="<?php echo gw_deal_h(ucfirst((string)$v['dealType'])); ?>" readonly>
        <?php } ?></div>
      <div class="gwd-field"><label for="txtmobile">Contact Number <b>*</b></label>
        <input type="text" maxlength="255" name="txtmobile" id="txtmobile" class="gwd-phone" required autocomplete="off" placeholder="e.g. +65 8000 0001" value="<?php echo gw_deal_h($v['txtmobile']); ?>">
        <small>Any country. Several numbers and names are allowed.</small></div>
      <div class="gwd-field"><label for="txtaltermobile">Alternate Mobile</label>
        <input type="text" maxlength="255" name="txtaltermobile" id="txtaltermobile" class="gwd-phone" autocomplete="off" placeholder="Optional" value="<?php echo gw_deal_h($v['txtaltermobile']); ?>">
        <small>Any country. Several numbers and names are allowed.</small></div>
      <div class="gwd-field"><label for="txtemail">Email</label>
        <input type="email" name="txtemail" id="txtemail" placeholder="name@example.com" value="<?php echo gw_deal_h($v['txtemail']); ?>"></div>
      <div class="gwd-field"><label for="txtdob">Date of Birth</label>
        <input type="date" name="txtdob" id="txtdob" max="<?php echo gw_date('Y-m-d'); ?>" value="<?php echo gw_deal_h($v['txtdob']); ?>"></div>
      <div class="gwd-field"><label for="txtnationality">Nationality</label>
        <select name="txtnationality" id="txtnationality"><?php echo gw_deal_options($countries,$v['txtnationality']); ?></select></div>
      <div class="gwd-field"><label for="txtcompany">Company Name</label>
        <input type="text" name="txtcompany" id="txtcompany" maxlength="50" value="<?php echo gw_deal_h($v['txtcompany']); ?>"></div>
      <div class="gwd-field"><label for="txtidtypes">ID Type</label>
        <select name="txtidtypes" id="txtidtypes"><?php echo gw_deal_options(array('1'=>'National ID','2'=>'Passport'),$v['txtidtypes'],'Select'); ?></select></div>
      <div class="gwd-field"><label for="txtidno">ID Number</label>
        <input type="text" name="txtidno" id="txtidno" maxlength="50" value="<?php echo gw_deal_h($v['txtidno']); ?>"></div>
    </div>
  </div>

  <div class="gwd-card">
    <div class="gwd-head"><span class="gwd-ico"><i class="fa fa-map-marker"></i></span><div><h2>Address &amp; Bank</h2><p>Optional billing information</p></div></div>
    <div class="gwd-grid">
      <div class="gwd-field gwd-wide"><label for="txtaddress">Address</label>
        <textarea name="txtaddress" id="txtaddress" rows="2"><?php echo gw_deal_h($v['txtaddress']); ?></textarea></div>
      <div class="gwd-field"><label for="txtBCity">City</label>
        <input type="text" name="txtBCity" id="txtBCity" maxlength="255" value="<?php echo gw_deal_h($v['txtBCity']); ?>"></div>
      <div class="gwd-field"><label for="txtBState">State / Province</label>
        <input type="text" name="txtBState" id="txtBState" maxlength="255" value="<?php echo gw_deal_h($v['txtBState']); ?>"></div>
      <div class="gwd-field"><label for="txtBCountry">Country</label>
        <input type="text" name="txtBCountry" id="txtBCountry" maxlength="255" value="<?php echo gw_deal_h($v['txtBCountry']); ?>"></div>
      <div class="gwd-field"><label for="txtBPincode">Postal Code</label>
        <input type="text" name="txtBPincode" id="txtBPincode" maxlength="9" inputmode="numeric" value="<?php echo gw_deal_h($v['txtBPincode']); ?>"></div>
      <div class="gwd-field"><label for="txtbankname">Bank Name</label>
        <input type="text" name="txtbankname" id="txtbankname" maxlength="50" value="<?php echo gw_deal_h($v['txtbankname']); ?>"></div>
      <div class="gwd-field"><label for="txtaccountno">Bank Account No</label>
        <input type="text" name="txtaccountno" id="txtaccountno" maxlength="50" value="<?php echo gw_deal_h($v['txtaccountno']); ?>"></div>
    </div>
  </div>

  <div class="gwd-card">
    <div class="gwd-head"><span class="gwd-ico"><i class="fa fa-briefcase"></i></span><div><h2>Deal Management</h2><p>Assignment, source and follow-up status</p></div></div>
    <div class="gwd-grid">
      <div class="gwd-field"><label for="txtagent">Agent</label>
        <select name="txtagent" id="txtagent"><?php echo gw_deal_options($agents,$v['txtagent'],'Choose agent'); ?></select></div>
      <div class="gwd-field"><label for="txtsalesperson">Assigned Sales Person</label>
        <select name="txtsalesperson" id="txtsalesperson"><?php echo gw_deal_options($employees,$v['txtsalesperson'],'Choose sales person'); ?></select></div>
      <div class="gwd-field"><label for="txtassignedby">Assigned By</label>
        <select name="txtassignedby" id="txtassignedby"><?php echo gw_deal_options($employees,$v['txtassignedby'],'Choose employee'); ?></select></div>
      <div class="gwd-field"><label for="txtsource">Source</label>
        <select name="txtsource" id="txtsource"><?php echo gw_deal_options($sources,$v['txtsource'],'Select source'); ?></select></div>
      <div class="gwd-field"><label for="txtleadcontacttype">Contact Type</label>
        <select name="txtleadcontacttype" id="txtleadcontacttype"><?php echo gw_deal_options($contact_types,$v['txtleadcontacttype'],'Select contact type'); ?></select></div>
      <div class="gwd-field"><label for="txtcheckstatus">Status <b>*</b></label>
        <select name="txtcheckstatus" id="txtcheckstatus" required><?php echo gw_deal_options(array('active'=>'Active','suspended'=>'Suspended'),$v['txtcheckstatus'] ? $v['txtcheckstatus'] : 'active'); ?></select></div>
      <div class="gwd-field"><span class="gwd-label">Plan</span>
        <div class="gwd-seg">
          <?php foreach(array('hot'=>'Hot','warm'=>'Warm','cold'=>'Cold') as $flag=>$label) { ?>
            <label class="gwd-<?php echo $flag; ?>"><input type="radio" name="hotflag" value="<?php echo $flag; ?>" <?php if($v['hotflag']===$flag)echo 'checked'; ?>><span><?php echo $label; ?></span></label>
          <?php } ?>
        </div></div>
      <div class="gwd-field gwd-two"><label for="checklistnote">Remark</label>
        <input type="text" name="checklistnote" id="checklistnote" value="<?php echo gw_deal_h($v['checklistnote']); ?>"></div>
    </div>
  </div>

  <div class="gwd-card">
    <div class="gwd-head"><span class="gwd-ico"><i class="fa fa-share-alt"></i></span><div><h2>Social Links</h2><p>WhatsApp, Telegram, WeChat and others</p></div>
      <button type="button" class="gwd-btn gwd-btn-light" id="gwdAddSocial"><i class="fa fa-plus"></i> Add Link</button></div>
    <div class="gwd-social" id="gwdSocial">
      <p class="gwd-empty">No social links added yet.</p>
      <?php foreach($social as $row)echo gw_deal_social_row($row['name'],$row['link']); ?>
    </div>
    <script type="text/template" id="gwdSocialTpl"><?php echo gw_deal_social_row('',''); ?></script>
  </div>

  <?php if($units) { ?>
  <div class="gwd-card">
    <div class="gwd-head"><span class="gwd-ico"><i class="fa fa-building"></i></span><div><h2><?php echo $single_unit ? 'Reservation Details' : 'Units in this Deal'; ?></h2>
      <p><?php echo $single_unit ? ($dates_locked ? 'Shown for reference' : 'Only the period can be changed here') : 'Shown for reference'; ?></p></div>
      <?php $unit_tag = $single_unit ? gw_trim((string)$units[0]['reservation_no']) : gw_count($units).' units'; if($unit_tag !== '') { ?><span class="gwd-tag"><?php echo gw_deal_h($unit_tag); ?></span><?php } ?></div>
    <?php if($single_unit) { $unit = $units[0]; ?>
      <dl class="gwd-info">
        <?php foreach(array('Reserved For'=>$unit['name'],'Company'=>$unit['company'],'Type'=>ucfirst((string)$unit['type']),'Status'=>ucfirst((string)$unit['status']),'Complex'=>$unit['complex'],'Sub Division'=>$unit['floor'],'Unit'=>$unit['unit'],'Remarks'=>$unit['remark']) as $label=>$value) { ?>
          <div><dt><?php echo $label; ?></dt><dd><?php echo gw_trim((string)$value)==='' ? '&ndash;' : gw_deal_h($value); ?></dd></div>
        <?php } ?>
      </dl>
      <div class="gwd-grid">
        <div class="gwd-field"><label for="historydate">From Date <b>*</b></label>
          <input type="date" id="historydate" name="historydate" required <?php if($dates_locked)echo 'disabled'; ?> value="<?php echo gw_deal_h($v['historydate']); ?>"></div>
        <div class="gwd-field"><label for="history_to_date">To Date <b>*</b></label>
          <input type="date" id="history_to_date" name="history_to_date" required <?php if($dates_locked)echo 'disabled'; ?> value="<?php echo gw_deal_h($v['history_to_date']); ?>"></div>
      </div>
    <?php } else { ?>
      <div class="gwd-table"><table>
        <thead><tr><th>Complex</th><th>Sub Division</th><th>Unit</th><th>From</th><th>To</th><th>Status</th></tr></thead>
        <tbody><?php foreach($units as $unit) { ?>
          <tr><td><?php echo gw_deal_h($unit['complex']); ?></td><td><?php echo gw_deal_h($unit['floor']); ?></td><td><?php echo gw_deal_h($unit['unit']); ?></td>
            <td><?php echo $unit['from_date'] ? gw_date('d M Y',gw_strtotime($unit['from_date'])) : ''; ?></td><td><?php echo $unit['to_date'] ? gw_date('d M Y',gw_strtotime($unit['to_date'])) : ''; ?></td>
            <td><?php echo gw_deal_h(ucfirst((string)$unit['status'])); ?></td></tr>
        <?php } ?></tbody>
      </table></div>
    <?php } ?>
  </div>
  <?php } ?>

  <div class="gwd-actions">
    <a class="gwd-btn gwd-btn-light" href="javascript:window.history.go(-1);">Cancel</a>
    <button type="submit" name="submitchecklist" value="1" class="gwd-btn gwd-btn-save"><i class="fa fa-check"></i> <?php echo $is_edit ? 'Update Deal' : 'Create Deal'; ?></button>
  </div>
</form>
<?php } ?>
</section>

<?php include('../footer.php'); ?>
<script src="<?php echo WEB_URL; ?>booking/deal-form.js?v=20261230b"></script>
