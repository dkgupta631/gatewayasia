<?php require_once __DIR__ . '/../php_compat.php'; 
//original file: booking/viewdetailedchecklistlead.php
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$ridd = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Follow-ups and bookings share a legacy table. Only communication records
// belong in this timeline; never edit a contract's booking through this form.
/* Activity types (2026-12-14). No database change: the entity_type column only allows call / meeting / site_visit,
 * so every other type is stored as its nearest base type, and the exact type is kept as "type:<key>" in
 * check_his_status_remark (not used by activities). If a type is later added to the enum it is stored directly. */
if (!function_exists('gateway_activity_types')) {
function gateway_activity_catalog() {
    // key => array(label, base type stored in entity_type). Order = order shown in the form.
    return array(
        'general' => array('General', 'call'), 'call' => array('Call', 'call'), 'email' => array('Email', 'call'),
        'meeting' => array('Meeting', 'meeting'), 'appointment' => array('Appointment', 'meeting'), 'event' => array('Event', 'meeting'),
        'sales_plan' => array('Sales Plan', 'meeting'), 'telegram' => array('Telegram', 'call'), 'whatsapp' => array('WhatsApp', 'call'),
        'site_visit' => array('Site Visit', 'site_visit'), 'show_unit' => array('Show Unit', 'site_visit'), 'interest' => array('Interest', 'call'),
        'price_point' => array('Price Points', 'call'), 'reservation' => array('Reservation', 'meeting'), 'closing' => array('Closing', 'meeting'),
    );
}
/* Activity status (2026-12-15): Open / In Progress / Closed / Cancelled, stored in the existing history_status enum. */
function gateway_activity_statuses() {
    // form value => array(label, enum value stored, tone)
    return array('open' => array('Open', 'active', 'open'), 'in_progress' => array('In Progress', 'suspended', 'warn'),
        'closed' => array('Closed', 'close', 'done'), 'cancelled' => array('Cancelled', 'dropped', 'bad'));
}
function gateway_activity_status_key($enum) {
    $map = array('active' => 'open', 'reserved' => 'open', 'suspended' => 'in_progress', 'close' => 'closed', 'confirmed' => 'closed', 'dropped' => 'cancelled');
    return isset($map[$enum]) ? $map[$enum] : 'open';
}
function gateway_activity_db_types($link) {
    static $types = null;
    if ($types !== null) return $types;
    $types = array();
    $result = mysql_query("SHOW COLUMNS FROM tbl_checklist_history LIKE 'entity_type'", $link);
    $column = $result ? mysql_fetch_assoc($result) : false;
    if ($column && preg_match_all("/'([^']*)'/", $column['Type'], $m)) $types = $m[1];
    if (!$types) $types = array('call', 'meeting', 'site_visit');
    return $types;
}
function gateway_activity_types($link) {
    $types = array();
    foreach (gateway_activity_catalog() as $key => $info) $types[$key] = $info[0];
    foreach (gateway_activity_db_types($link) as $value) if (!isset($types[$value])) $types[$value] = ucwords(str_replace('_', ' ', $value));
    return $types;
}
function gateway_activity_type_label($value, $link) {
    $types = gateway_activity_types($link);
    return isset($types[$value]) ? $types[$value] : ucwords(str_replace('_', ' ', (string)$value));
}
/* What to write for a chosen type: array(entity_type value, check_his_status_remark value or null). */
function gateway_activity_type_storage($key, $link) {
    $db = gateway_activity_db_types($link);
    if (gw_in_array($key, $db, true)) return array($key, null);
    $catalog = gateway_activity_catalog();
    $base = isset($catalog[$key]) ? $catalog[$key][1] : 'call';
    return array($base, 'type:' . $key);
}
/* The exact type of a saved activity row. */
function gateway_activity_row_type($row) {
    $tag = isset($row['check_his_status_remark']) ? (string)$row['check_his_status_remark'] : '';
    if (gw_strpos($tag, 'type:') === 0) {
        $key = gw_substr($tag, 5);
        $catalog = gateway_activity_catalog();
        if (isset($catalog[$key])) return $key;
    }
    return (string)$row['entity_type'];
}
function gateway_activity_is_open($row) {
    return empty($row['lead_activity_status']) && !gw_in_array((string)$row['history_status'], array('close', 'dropped', 'confirmed'), true);
}
}
$gwActivityTypeSql = gw_implode(',', gw_array_map(function ($t) use ($link) { return "'" . mysql_real_escape_string($t, $link) . "'"; }, gateway_activity_db_types($link)));
$activity_scope = "ch.entity_type IN (" . $gwActivityTypeSql . ") AND NOT EXISTS
    (SELECT 1 FROM tbl_contract activity_contract WHERE activity_contract.contract_booking_id=ch.checlist_his_id)";
$activity_error = '';
$activity_notice = isset($_SESSION['lead_activity_notice']) ? $_SESSION['lead_activity_notice'] : '';
unset($_SESSION['lead_activity_notice']);
$activity_saved = (isset($_GET['activity']) && $_GET['activity'] === 'saved') || $activity_notice === 'saved';

if (isset($_POST['submitaddhistory'])) {
    $lead_id = isset($_POST['txtleadid']) ? (int)$_POST['txtleadid'] : 0;
    $activity_id = isset($_GET['lid']) ? (int)$_GET['lid'] : 0;
    $complex_id = isset($_POST['complex']) ? (int)$_POST['complex'] : 0;
    $floor_id = isset($_POST['ddlFloorNo']) ? (int)$_POST['ddlFloorNo'] : 0;
    $history_type = isset($_POST['historytypes']) ? gw_trim($_POST['historytypes']) : '';
    $entity_type = isset($_POST['entity_type']) ? gw_trim($_POST['entity_type']) : '';
    $gwStatusKey = isset($_POST['historystatus']) ? gw_trim($_POST['historystatus']) : 'open';
    if (isset($_POST['close'])) $gwStatusKey = 'closed';
    $gwStatuses = gateway_activity_statuses();
    $history_status = isset($gwStatuses[$gwStatusKey]) ? $gwStatuses[$gwStatusKey][1] : '';
    $allowed_history_types = array('rental', 'deal');
    $allowed_entity_types = gw_array_keys(gateway_activity_types($link));
    $allowed_statuses = array('active', 'suspended', 'close', 'dropped');

    if ($lead_id !== $ridd || !$lead_id) {
        $activity_error = 'Invalid lead selected.';
    } elseif (!gw_in_array($history_type, $allowed_history_types, true) || !gw_in_array($entity_type, $allowed_entity_types, true) || !gw_in_array($history_status, $allowed_statuses, true)) {
        $activity_error = 'Please select valid activity type and status values.';
    } elseif ($complex_id && !empty($_SESSION['building_ids']) && !gw_in_array($complex_id, gw_array_map('intval', $_SESSION['building_ids']), true)) {
        $activity_error = 'The selected complex is not available for your account.';
    } elseif ($complex_id && $floor_id && !mysql_num_rows(mysql_query("SELECT building_floor_id FROM tbl_building_floor WHERE building_floor_id = '" . $floor_id . "' AND building_id = '" . $complex_id . "'", $link))) {
        $activity_error = 'The selected subdivision does not belong to the selected complex.';
    } else {
        $selected_units = isset($_POST['ddlUnitNo']) && is_array($_POST['ddlUnitNo']) ? gw_array_unique(gw_array_filter(gw_array_map('intval', $_POST['ddlUnitNo']))) : array();
        $selected_staff = isset($_POST['assigned_to']) && is_array($_POST['assigned_to']) ? gw_array_unique(gw_array_filter(gw_array_map('intval', $_POST['assigned_to']))) : array();

        if (!empty($selected_units) && !$floor_id) {
            $activity_error = 'Please select a subdivision before selecting units.';
        }

        if (!$activity_error && !empty($selected_units)) {
            $valid_units = array();
            $unit_result = mysql_query("SELECT uid FROM tbl_add_unit WHERE building_floor_id = '" . $floor_id . "' AND uid IN (" . gw_implode(',', $selected_units) . ")", $link);
            while ($unit_row = mysql_fetch_assoc($unit_result)) {
                $valid_units[] = (int)$unit_row['uid'];
            }
            if (gw_count($valid_units) !== gw_count($selected_units)) {
                $activity_error = 'One or more selected units do not belong to the selected subdivision.';
            }
            $selected_units = $valid_units;
        }

        if (!$activity_error && !empty($selected_staff)) {
            $valid_staff = array();
            $staff_result = mysql_query("SELECT eid FROM tbl_add_employee WHERE eid IN (" . gw_implode(',', $selected_staff) . ")", $link);
            while ($staff_row = mysql_fetch_assoc($staff_result)) {
                $valid_staff[] = (int)$staff_row['eid'];
            }
            if (gw_count($valid_staff) !== gw_count($selected_staff)) {
                $activity_error = 'One or more selected staff members are invalid.';
            }
            $selected_staff = $valid_staff;
        }

        if (!$activity_error) {
            $escape = function ($value) use ($link) {
                return mysql_real_escape_string(gw_trim((string)$value), $link);
            };
            $activity_name = $escape(isset($_POST['txtchecklistname']) ? $_POST['txtchecklistname'] : '');
            $company = $escape(isset($_POST['txtchecklisthistory_company']) ? $_POST['txtchecklisthistory_company'] : '');
            $history_date = $escape(isset($_POST['historydate']) && $_POST['historydate'] !== '' ? gw_date('Y-m-d', gw_strtotime($_POST['historydate'])) : gw_date('Y-m-d'));
            $date_literal = function ($name) use ($link) {
                $value = isset($_POST[$name]) ? gw_trim((string)$_POST[$name]) : '';
                if ($value === '') { return 'NULL'; }
                foreach (array('!Y-m-d\TH:i', '!Y-m-d\TH:i:s', '!Y-m-d H:i:s') as $format) {
                    $date = DateTime::createFromFormat($format, $value);
                    $errors = DateTime::getLastErrors();
                    if ($date && (!$errors || (!$errors['warning_count'] && !$errors['error_count']))) {
                        return "'" . mysql_real_escape_string($date->format('Y-m-d H:i:s'), $link) . "'";
                    }
                }
                return false;
            };
            $record_date = $date_literal('activity_record_date');
            $activity_date = $date_literal('activity_date');
            $close_date = $date_literal('activity_close_date');
            if ($record_date === false || $activity_date === false || $close_date === false) { $activity_error = 'Please enter valid activity dates and times.'; }
            $remark = $escape(isset($_POST['remarkhistory']) ? $_POST['remarkhistory'] : '');
            $primary_unit = !empty($selected_units) ? (int)$selected_units[0] : 0;
            $close_status = ($history_status === 'close') ? 1 : 0;
            if ($close_status && $close_date === 'NULL') $close_date = "'" . gw_date('Y-m-d H:i:s') . "'";
            list($gwStoreType, $gwTypeTag) = gateway_activity_type_storage($entity_type, $link);
            $gwStoreType = mysql_real_escape_string($gwStoreType, $link);
            $gwTypeTagSql = $gwTypeTag === null ? 'NULL' : "'" . mysql_real_escape_string($gwTypeTag, $link) . "'";

            if (!$activity_error && $activity_id) {
                $activity_exists = mysql_query("SELECT ch.checlist_his_id FROM tbl_checklist_history ch WHERE ch.checlist_his_id = '" . $activity_id . "' AND ch.checklist_forin_id = '" . $lead_id . "' AND " . $activity_scope, $link);
                $gwExisting = $activity_exists ? mysql_fetch_assoc(mysql_query("SELECT history_status, lead_activity_status FROM tbl_checklist_history WHERE checlist_his_id = '" . $activity_id . "'", $link)) : false;
                if (!mysql_num_rows($activity_exists)) {
                    $activity_error = 'The activity record was not found for this lead.';
                } elseif ($gwExisting && !gateway_activity_is_open($gwExisting)) {
                    $activity_error = 'This activity is closed, so it can no longer be edited.';
                } else {
                    $save_sql = "UPDATE tbl_checklist_history SET checklisthistory_name = '" . $activity_name . "', checklisthistory_company = '" . $company . "', histor_building = '" . $complex_id . "', history_floor = '" . $floor_id . "', history_unit = '" . $primary_unit . "', history_type = '" . $history_type . "', entity_type = '" . $gwStoreType . "', check_his_status_remark = " . $gwTypeTagSql . ", history_date = '" . $history_date . "', activity_record_date = " . $record_date . ", activity_date = " . $activity_date . ", activity_close_date = " . $close_date . ", history_remark = '" . $remark . "', history_status = '" . $history_status . "', lead_activity_status = '" . $close_status . "' WHERE checlist_his_id = '" . $activity_id . "'";
                    if (!mysql_query($save_sql, $link)) {
                        $activity_error = 'Unable to update the activity: ' . mysql_error($link);
                    }
                }
            } elseif (!$activity_error) {
                $save_sql = "INSERT INTO tbl_checklist_history (checklist_forin_id, checklisthistory_name, checklisthistory_company, histor_building, history_floor, history_unit, history_type, entity_type, check_his_status_remark, history_date, activity_record_date, activity_date, activity_close_date, history_remark, history_status, lead_activity_status) VALUES ('" . $lead_id . "', '" . $activity_name . "', '" . $company . "', '" . $complex_id . "', '" . $floor_id . "', '" . $primary_unit . "', '" . $history_type . "', '" . $gwStoreType . "', " . $gwTypeTagSql . ", '" . $history_date . "', " . $record_date . ", " . $activity_date . ", " . $close_date . ", '" . $remark . "', '" . $history_status . "', '" . $close_status . "')";
                if (mysql_query($save_sql, $link)) {
                    $activity_id = mysql_insert_id($link);
                } else {
                    $activity_error = 'Unable to add the activity: ' . mysql_error($link);
                }
            }

            if (!$activity_error && !$activity_id) {
                $activity_error = 'Unable to save the activity. Please try again.';
            }
            if (!$activity_error) {
                mysql_query("DELETE FROM tbl_checklist_assigned_to WHERE checklist_history_id = '" . $activity_id . "'", $link);
                mysql_query("DELETE FROM tbl_checklist_properties WHERE checklist_history_id = '" . $activity_id . "'", $link);
                foreach ($selected_staff as $staff_id) {
                    mysql_query("INSERT INTO tbl_checklist_assigned_to (checklist_history_id, employee_id) VALUES ('" . $activity_id . "', '" . $staff_id . "')", $link);
                }
                foreach ($selected_units as $unit_id) {
                    mysql_query("INSERT INTO tbl_checklist_properties (checklist_history_id, property_id) VALUES ('" . $activity_id . "', '" . $unit_id . "')", $link);
                }
                $_SESSION['lead_activity_notice'] = 'saved';
                redirectTo(WEB_URL . 'booking/view_detailed_checklist_lead_activity.php?id=' . $lead_id . '&activity=saved');
                die();
            }
        }
    }
}
error_reporting(0); ?>
<?php
        $booking = mysql_query("SELECT tbl_call_checklist.*,tbl_add_agency.*,tbl_add_employee.* FROM tbl_call_checklist LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee WHERE tbl_call_checklist.call_checklist_id ='".$ridd."' ORDER BY tbl_call_checklist.call_checklist_id DESC");

        $rowmainlead = mysql_fetch_array($booking); 
        $bokookingstatustype= $rowmainlead['lead_status'];  
        $exemployee= $rowmainlead['lead_employee'];   
  ?>
  
  
  <style>
      .top-dt-basic{
          background:#f2f2f2;
          padding:15px 30px;
          border-radius:15px !important;
      }
      .top-dt-basic ul{
          padding:0;
          list-style:none;
          display:flex;
          flex-wrap:wrap;
          align-items:center;
          justify-content:flex-start;
      }
       .top-dt-basic ul li{
           width:32%;
           margin:13px 0;
           font-size:20px ;
           font-weight:600;
           display:flex;
           justify-content:flex-start;
           align-items:center;
           gap:15px
       }
       .top-dt-basic ul li label{
             font-size:18px  !important;
           font-weight:500 !important;
           margin:0 !important;
       }
       .top-btns{
           position:static;
           margin-top:35px;
           display: flex;
    align-items: center;
    justify-content: flex-start;
       }
       .top-btns button,.top-btns a{
          width:180px;
          height:40px;
          border-radius:10px;
          display:flex;
          justify-content:center;
          align-items:center;
          text-decoration:none !important;
          transition:0.5s;
       }
        .top-btns button:hover,.top-btns a:hover{
            background:#3e618c !important;
            color:#fff !important;
            border-radius:30px;
        }
        .acd-box-body{
            border: 1px solid #22222259;
    padding: 0 !important;
    border-radius: 15px !important;
    overflow: hidden;
        }
        .acd-form{
            padding:15px;
        }
        .table-form-save-btn{
            width:200px;
            margin-bottom:15px;
        }
        .tb_d_flex{
            display:flex;
            justify-content:flex-start;
            align-items:center;
            gap:5px;
        }
        .min-width_150{
            min-width:120px !important;
        }
        .complex-dt{
            display:flex;
            justify-content:flex-start;
            align-items:center;
            gap:10px;
            margin:5px 0;
            
        }
         .complex-dt h5{
             font-size:19px;
             color:#364978;
             font-weight:600;
             /*margin:8px 0;*/
             
         }
         .complex-dt p{
            margin:0;
            font-size:18px;
            /*margin:8px 0;*/
             
         }
         .complex-card{
             background:#fff;
             padding:15px;
             border-radius:15px;
             margin-bottom:10px;
             box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
         }
/*         .custom-widget-cs-list{*/
/*    padding:20px;*/
/*    background:#f4f7fb;*/
/*    border-radius:20px;*/
/*}*/

.custom-widget-cs-list ul{
    margin:0;
    padding:0;
    list-style:none;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}

.custom-widget-cs-list ul li{
    position:relative;
    overflow:hidden;
    min-height:110px;
    padding:18px 20px;
    border-radius:18px;
    background:#ffffff;
    border:1px solid #ccc;
    box-shadow:0 12px 35px rgba(0,0,0,.08);
    transition:.35s;
}

/* Decorative Shapes */
.custom-widget-cs-list ul li::before{
    content:'';
    position:absolute;
    width:90px;
    height:90px;
    border-radius:50%;
    background:rgba(80,120,255,.08);
    right:-30px;
    top:-30px;
}

/*.custom-widget-cs-list ul li::after{*/
/*    content:'';*/
/*    position:absolute;*/
/*    width:45px;*/
/*    height:45px;*/
/*    border-radius:50%;*/
/*    background:rgba(80,120,255,.12);*/
/*    right:25px;*/
/*    bottom:-15px;*/
/*}*/

/* Hover */
.custom-widget-cs-list ul li:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,.15);
}

/* Left Accent */
.custom-widget-cs-list ul li{
    border-left:5px solid #4f46e5;
}

/* Different Accent Colors */
.custom-widget-cs-list ul li:nth-child(2){border-left-color:#10b981;}
.custom-widget-cs-list ul li:nth-child(3){border-left-color:#f59e0b;}
.custom-widget-cs-list ul li:nth-child(4){border-left-color:#ef4444;}
.custom-widget-cs-list ul li:nth-child(5){border-left-color:#06b6d4;}
.custom-widget-cs-list ul li:nth-child(6){border-left-color:#8b5cf6;}
.custom-widget-cs-list ul li:nth-child(7){border-left-color:#ec4899;}
.custom-widget-cs-list ul li:nth-child(8){border-left-color:#14b8a6;}

/* Label (Name, Status...) */
.custom-widget-cs-list ul li{
    font-size:14px;
    text-transform:uppercase;
    font-weight:600;
    color:#7b8794;
}

/* Value */
.custom-widget-cs-list ul li label{
    display:block;
    margin-top:12px;
    font-size:20px;
    font-weight:700;
    color:#222;
    line-height:1.5;
    word-break:break-word;
}

/* Status */
.custom-widget-cs-list .label{
    padding:6px 14px;
    border-radius:50px;
    color:#fff;
    font-size:12px;
    font-weight:700;
}

.custom-widget-cs-list .label-success{
    background:#22c55e;
}

.custom-widget-cs-list .label-danger{
    background:#ef4444;
}

/* Responsive */
@media(max-width:991px){
    .custom-widget-cs-list ul{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .custom-widget-cs-list ul{
        grid-template-columns:1fr;
    }
}
.top-btns button, .top-btns a{
    width:130px;
}
  </style>

 <section class="content-header">
  <h1> Lead Details
                                <span class="onclickgotourl" data-url="<?php echo WEB_URL.'booking/add_checklist.php?id='.$rowmainlead['call_checklist_id']; ?>">
                             
                            </span></h1>
                            
    <div class="buttoncontainerforviewleeddet top-btns">
      <button type="button" class="toggleaddcallactivitybutton gw-add-activity"><i class="fa fa-plus"></i> Add Activity</button>
    </div>
                            
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Lead Details</li>
  </ol>
  
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i>
    </a> 
</div>
</section>
<section class="content">
    
        <div style="row">
            <div class="">

              <div class="box box-info input-main" >
                    
      <div class="">

                                    <?php $gwLeadValue = function ($v) { $v = gw_trim((string)$v); return $v === '' ? '<span class="gw-lead-empty">—</span>' : gw_htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }; ?>
                                    <div class="gw-lead-info">
                                      <div class="gw-lead-info-main">
                                        <div class="gw-lead-avatar"><?php echo gw_htmlspecialchars(strtoupper(gw_substr(gw_trim((string)$rowmainlead['checklist_name']), 0, 1)) ?: '?', ENT_QUOTES, 'UTF-8'); ?></div>
                                        <div>
                                          <div class="gw-lead-name"><?php echo gw_htmlspecialchars(gw_trim($rowmainlead['checklist_salutation'] . ' ' . $rowmainlead['checklist_name']), ENT_QUOTES, 'UTF-8'); ?></div>
                                          <div class="gw-lead-sub">Lead ID <?php echo (int)$rowmainlead['call_checklist_id']; ?>
                                            <span class="gw-lead-state <?php echo $rowmainlead['checklist_status'] === 'active' ? 'on' : 'off'; ?>"><?php echo gw_htmlspecialchars(ucfirst((string)$rowmainlead['checklist_status']), ENT_QUOTES, 'UTF-8'); ?></span></div>
                                        </div>
                                      </div>
                                      <dl class="gw-lead-facts">
                                        <div><dt><i class="fa fa-phone"></i> Contact Number</dt><dd><?php echo $gwLeadValue($rowmainlead['checklist_contact_no']); ?></dd></div>
                                        <div><dt><i class="fa fa-envelope-o"></i> Email</dt><dd><?php echo $gwLeadValue(strtolower((string)$rowmainlead['checklist__email'])); ?></dd></div>
                                        <div><dt><i class="fa fa-user"></i> Agent</dt><dd><?php echo $gwLeadValue($rowmainlead['floor_no']); ?></dd></div>
                                        <div><dt><i class="fa fa-user-md"></i> Assigned Employee</dt><dd><?php echo $gwLeadValue($rowmainlead['e_name']); ?></dd></div>
                                      </dl>
                                    </div>
<?php

$txtchecklistname = $txtchecklisthistory_company = $complex = $floor = '';
$properties = $assigned_to = [];
$history_type = $entity_type = $history_date = $activity_record_date = $activity_date = $activity_close_date = '';
$remarkhistory = $historystatus = '';
$close_status = 0;

$is_editing = false;

if (isset($_GET['lid']) && !empty($_GET['lid'])) {
    $is_editing = true;
    $checklist_id = (int)$_GET['lid'];
    
    $result = mysql_query("SELECT ch.* FROM tbl_checklist_history ch WHERE ch.checlist_his_id = '$checklist_id' AND ch.checklist_forin_id=".$ridd." AND ".$activity_scope, $link);
    
    $row = mysql_fetch_assoc($result);
    if ($row && !gateway_activity_is_open($row)) { $gwLidClosed = true; $is_editing = false; $row = false; }
    if ($row) {
        $txtchecklistname = $row['checklisthistory_name'];
        $txtchecklisthistory_company = $row['checklisthistory_company'];
        $complex = $row['histor_building'];
        $floor = $row['history_floor'];
        $unit = $row['history_unit'];
        $history_type = $row['history_type'];
        $entity_type = gateway_activity_row_type($row);
        $history_date = $row['history_date'];
        $activity_record_date = $row['activity_record_date'];
        $activity_date = $row['activity_date'];
        $activity_close_date = $row['activity_close_date'];
        $remarkhistory = $row['history_remark'];
        $historystatus = gateway_activity_status_key($row['history_status']);
        $close_status = $row['lead_activity_status'];
        
        $assigned_to_res = mysql_query("SELECT employee_id FROM tbl_checklist_assigned_to WHERE checklist_history_id = '$checklist_id'", $link);
        while ($assigned_row = mysql_fetch_assoc($assigned_to_res)) {
            $assigned_to[] = $assigned_row['employee_id'];
        }
        
        $properties_res = mysql_query("SELECT property_id FROM tbl_checklist_properties WHERE checklist_history_id = '$checklist_id'", $link);
        while ($property_row = mysql_fetch_assoc($properties_res)) {
            $properties[] = $property_row['property_id'];
        }
    }
}
?>

                        <?php if (!empty($gwLidClosed)) { ?><div class="alert alert-warning gw-act-alert"><i class="fa fa-lock"></i> This activity is closed, so it can no longer be edited. Use <b>View</b> in the Activity List to see it.</div><?php } ?>
                        <div class="toggleaddcallactivity" <?php if((!isset($_GET['lid']) || !empty($gwLidClosed)) && !$activity_error) { ?>style="display: none;" <?php } ?>>


                         <div class="box-body acd-box-body gw-af">
                          <div class="gw-af-head"><div><div class="divforleaddethead"><?php echo $is_editing ? 'Edit Lead Activity' : 'Add Lead Activity'; ?></div><p>Fields marked <span class="gw-req">*</span> are required.</p></div>
                            <?php if ($is_editing) { ?><a class="gw-af-x" title="Close" href="<?php echo gw_htmlspecialchars(WEB_URL . 'booking/view_detailed_checklist_lead_activity.php?id=' . (int)$ridd, ENT_QUOTES, 'UTF-8'); ?>">&times;</a><?php } else { ?><button type="button" class="gw-af-x toggleaddcallactivitybutton" title="Close">&times;</button><?php } ?></div>
                          <div id="errohistoryleadmessage" data-success-message="Lead activity saved successfully." data-failure-message="Lead activity could not be saved." aria-live="polite" class="gw-af-msg"></div>
                          <?php $gwFormAction = WEB_URL . 'booking/view_detailed_checklist_lead_activity.php?id=' . (int)$ridd . (($is_editing && empty($gwLidClosed) && !empty($_GET['lid'])) ? '&lid=' . (int)$_GET['lid'] : ''); ?>
                          <form id="gatewayLeadActivityForm" action="<?php echo gw_htmlspecialchars($gwFormAction, ENT_QUOTES, 'UTF-8'); ?>" data-action="<?php echo gw_htmlspecialchars($gwFormAction, ENT_QUOTES, 'UTF-8'); ?>" method="post" enctype="multipart/form-data" class="acd-form" novalidate>
    <input type="hidden" name="txtleadid" value="<?php echo (int)$_GET['id']; ?>">
    <div class="gw-af-sec">
      <div class="gw-af-sec-title"><i class="fa fa-flag"></i> Activity <span>What kind of activity is this?</span></div>
      <div class="gw-af-grid">
        <div class="form-group">
          <label for="entity_type"><span style="color:red;">*</span>Activity Type</label>
        <select class="form-control" name="entity_type">
            <?php if ($entity_type === '' || $entity_type === null) $entity_type = 'general';
            foreach (gateway_activity_types($link) as $gwTypeKey => $gwTypeLabel) { ?>
            <option value="<?php echo gw_htmlspecialchars($gwTypeKey, ENT_QUOTES, 'UTF-8'); ?>" <?php if(gw_eq($entity_type , $gwTypeKey)){ echo 'selected'; } ?>><?php echo gw_htmlspecialchars($gwTypeLabel, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
        </select>
        </div>
        <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Deal Type</label>
        <select class="form-control" name="historytypes">
            <option value="">-- Choose Type --</option>
            <option value="rental" <?php if($history_type == 'rental'){ echo 'selected'; } ?>>Rental</option>
            <option value="deal" <?php if($history_type == 'deal'){ echo 'selected'; } ?>>Deal</option>
        </select>
        </div>
        <div class="form-group">
          <label for="historystatus"><span style="color:red;">*</span>Status</label>
        <select name="historystatus" id="gwActStatus" class="form-control">
            <?php $gwCurStatus = $historystatus !== '' ? (isset(gateway_activity_statuses()[$historystatus]) ? $historystatus : gateway_activity_status_key($historystatus)) : 'open';
            foreach (gateway_activity_statuses() as $gwSk => $gwSi) { ?><option value="<?php echo $gwSk; ?>" <?php if ($gwCurStatus === $gwSk) echo 'selected'; ?>><?php echo $gwSi[0]; ?></option><?php } ?>
        </select>
        </div>
        <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Date</label>
        <input id="gwActDate" class="form-control" type="date" name="historydate" value="<?php echo gw_htmlspecialchars(preg_match('/^\d{4}-\d{2}-\d{2}/', (string)$history_date) ? gw_substr($history_date, 0, 10) : gw_date('Y-m-d'), ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" id="historydate5">
        </div>
        </div>
    </div>
    <div class="gw-af-sec">
      <div class="gw-af-sec-title"><i class="fa fa-clock-o"></i> Schedule</div>
      <div class="gw-af-grid">
        <div class="form-group">
          <label for="activity_record_date">Activity Record (Date Time)</label>
        <input class="form-control" type="datetime-local" name="activity_record_date" value="<?php echo $activity_record_date; ?>">
        </div>
        <div class="form-group">
          <label for="activity_date">Activity (Date Time)</label>
        <input class="form-control" type="datetime-local" name="activity_date" value="<?php echo $activity_date; ?>">
        </div>
        <div class="form-group">
          <label for="activity_close_date">Activity Close Date and Time</label>
        <input class="form-control" type="datetime-local" name="activity_close_date" value="<?php echo $activity_close_date; ?>">
        </div>
        <div class="form-group gw-af-switch-wrap">
          <label class="gw-af-switch"><input type="checkbox" name="close" value="1" <?php if($close_status) { echo 'checked'; } ?>><span class="gw-af-slider"></span><span class="gw-af-switch-text">Mark activity as closed <small>Closed activities can no longer be edited</small></span></label>
        </div>
        </div>
    </div>
    <div class="gw-af-sec">
      <div class="gw-af-sec-title"><i class="fa fa-building-o"></i> Property <span>Optional</span></div>
      <div class="gw-af-grid g3">
        <div class="form-group">
          <label for="complex">Complex</label>
        <select name="complex" id="complex" class="form-control">
            <option value="">--Select Complex--</option>
            <?php 
                $complex_condition = !empty($_SESSION['building_ids'])
                    ? " WHERE bldid IN (" . gw_implode(',', gw_array_map('intval', $_SESSION['building_ids'])) . ")"
                    : '';
                $result_complex = mysql_query("SELECT bldid, name FROM tbl_add_building_info" . $complex_condition . " ORDER BY name ASC", $link);
                while ($row_complex = mysql_fetch_array($result_complex)) {
                    $selected = (gw_eq($complex , $row_complex['bldid'])) ? 'selected' : '';
                    echo '<option value="' . $row_complex['bldid'] . '" ' . $selected . '>' . $row_complex['name'] . '</option>';
                }
            ?>
        </select>
        </div>
        <div class="form-group">
          <label for="ddlFloorNo">Subdivision</label>
        <select name="ddlFloorNo" id="ddlFloorNo" class="form-control">
            <option value="">--Select Subdivision--</option>
        </select>
        </div>
        <div class="form-group">
          <label for="ddlUnitNo">Units</label>
        <select name="ddlUnitNo[]" id="ddlUnitNo" class="form-control" multiple>
                        <?php 
                if (!empty($properties)) {
                    $result_unit = mysql_query("SELECT uid, unit_no FROM tbl_add_unit WHERE uid IN (" . gw_implode(',', gw_array_map('intval', $properties)) . ") ORDER BY unit_no ASC", $link);
                    while ($row_unit = mysql_fetch_array($result_unit)) {
                        $selected = (gw_in_array($row_unit['uid'], $properties)) ? 'selected' : '';
                        echo '<option value="' . $row_unit['uid'] . '" ' . $selected . '>' . $row_unit['unit_no'] . '</option>';
                    }
                }
            ?>
        </select>
        </div>
        </div>
    </div>
    <div class="gw-af-sec">
      <div class="gw-af-sec-title"><i class="fa fa-users"></i> Contact &amp; Staff</div>
      <div class="gw-af-grid g3">
        <div class="form-group">
          <label for="txtchecklistname"><span style="color:red;">*</span>Name</label>
        <input class="form-control" type="text" name="txtchecklistname" value="<?php echo $rowmainlead['checklist_name']; ?>" readonly>
        </div>
        <div class="form-group">
          <label for="txtchecklisthistory_company">Company</label>
        <input class="form-control" type="text" name="txtchecklisthistory_company" value="<?php echo gw_htmlspecialchars($txtchecklisthistory_company); ?>">
        </div>
        <div class="form-group">
          <label for="assigned_to">Assigned To Staff</label>
        <select name="assigned_to[]" id="assigned_to" class="form-control" multiple>
            <?php 
                $result_employee = mysql_query("SELECT eid, e_name FROM tbl_add_employee ORDER BY e_name ASC", $link);
                while ($row_employee = mysql_fetch_array($result_employee)) {
                    $selected = (gw_in_array($row_employee['eid'], $assigned_to)) ? 'selected' : '';
                    echo '<option value="' . $row_employee['eid'] . '" ' . $selected . '>' . $row_employee['e_name'] . '</option>';
                }
            ?>
        </select>
        </div>
        </div>
    </div>
    <div class="gw-af-sec">
      <div class="gw-af-sec-title"><i class="fa fa-comment-o"></i> Remarks</div>
      <div class="gw-af-grid">
        <div class="form-group gw-af-wide">
          <label for="remarkhistory">Remarks</label>
        <textarea class="form-control" name="remarkhistory" id="remarkhistory" rows="4" placeholder="What happened, what was discussed, next steps..."><?php echo gw_htmlspecialchars($remarkhistory); ?></textarea>
        </div>
        </div>
    </div>
    <div class="gw-af-foot">
      <?php if ($is_editing) { ?><a class="gw-af-btn ghost" href="<?php echo gw_htmlspecialchars(WEB_URL . 'booking/view_detailed_checklist_lead_activity.php?id=' . (int)$ridd, ENT_QUOTES, 'UTF-8'); ?>">Cancel</a><?php } else { ?><button type="button" class="gw-af-btn ghost toggleaddcallactivitybutton">Cancel</button><?php } ?>
      <input type="hidden" name="submitaddhistory" value="1">
      <button type="submit" id="gwActSubmit" class="gw-af-btn primary"><i class="fa fa-check"></i> <span><?php echo $is_editing ? 'Update Activity' : 'Save Activity'; ?></span></button>
    </div>
</form>






                    </div>
                        </div>
                        

                        </div>
                    </div>

            </div>
        </div>
</section>
<section class="content">
    <div class="row gw-act-row" style="clear:both">
  <div class="col-xs-12">

    <div class="box box-info" style="padding:0;box-shadow:none;">

      <div class="box-header">
        
      </div>
      <!-- /.box-header -->
      <div class="box-body dt-none " style="padding:0;box-shadow:none;">
<?php
/* Activity list (2026-12-14): newest first, searchable; "View" opens the full activity,
 * "Edit" only while the activity is open (not closed / dropped / confirmed, Close box not ticked). */
$gwActivityRows = array();
$gwActivityResult = mysql_query("
    SELECT ch.*,
           GROUP_CONCAT(DISTINCT emp.e_name ORDER BY emp.e_name SEPARATOR ', ') AS assigned_to,
           GROUP_CONCAT(DISTINCT u.unit_no ORDER BY u.unit_no SEPARATOR ', ') AS properties,
           b.name AS complex_name, f.floor_no AS subdivision_name,
           COALESCE(ch.activity_date, ch.activity_record_date, ch.history_date) AS sort_date
    FROM tbl_checklist_history ch
    LEFT JOIN tbl_checklist_assigned_to ca ON ch.checlist_his_id = ca.checklist_history_id
    LEFT JOIN tbl_add_employee emp ON ca.employee_id = emp.eid
    LEFT JOIN tbl_checklist_properties cp ON ch.checlist_his_id = cp.checklist_history_id
    LEFT JOIN tbl_add_unit u ON cp.property_id = u.uid
    LEFT JOIN tbl_add_building_info b ON b.bldid = ch.histor_building
    LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = ch.history_floor
    LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
    WHERE ch.checklist_forin_id = '" . $ridd . "' AND " . $activity_scope . "
    GROUP BY ch.checlist_his_id
    ORDER BY sort_date DESC, ch.checlist_his_id DESC", $link);
while ($gwActivityResult && ($gwRow = mysql_fetch_assoc($gwActivityResult))) $gwActivityRows[] = $gwRow;
$gwFmt = function ($value, $withTime = true) {
    $value = gw_trim((string)$value);
    if ($value === '' || gw_strpos($value, '0000-00-00') === 0) return '';
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?/', $value, $m)) return $value;
    return $m[3] . '-' . $m[2] . '-' . $m[1] . ($withTime && isset($m[4]) && $m[4] !== '' ? ' ' . $m[4] . ':' . $m[5] : '');
};
$gwStatusTone = array('active' => 'open', 'suspended' => 'warn', 'reserved' => 'open', 'confirmed' => 'done', 'close' => 'done', 'dropped' => 'bad');
$gwStatusDefs = gateway_activity_statuses();
?>
          <div class="gw-act-card">
            <div class="gw-act-head">
              <div><i class="fa fa-history"></i> Activity List <span class="gw-act-count"><?php echo gw_count($gwActivityRows); ?></span></div>
              <div class="gw-act-tools">
                <input type="search" id="gwActSearch" placeholder="Search activity, status, staff, remarks..." aria-label="Search activities">
                <select id="gwActType" aria-label="Filter by activity type"><option value="">All types</option>
                  <?php foreach (gateway_activity_types($link) as $gwKey => $gwLabel) { ?><option value="<?php echo $gwKey; ?>"><?php echo $gwLabel; ?></option><?php } ?>
                </select>
                <select id="gwActState" aria-label="Filter by open or closed"><option value="">Open &amp; closed</option><option value="open">Open only</option><option value="closed">Closed only</option></select>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table gw-act-table">
                <thead><tr><th>Date / Time</th><th>Activity Type</th><th>Deal Type</th><th>Status</th><th>Staff</th><th style="width:150px">Action</th></tr></thead>
                <tbody id="gwActRows">
                <?php if (!$gwActivityRows) { ?>
                  <tr class="gw-act-empty-row"><td colspan="6" class="gw-act-empty"><i class="fa fa-calendar-o"></i>No activities recorded for this lead yet. Use <b>Add Activity</b> to log a call, meeting or visit.</td></tr>
                <?php }
                foreach ($gwActivityRows as $gwRow) {
                    $gwId = (int)$gwRow['checlist_his_id'];
                    $gwOpen = gateway_activity_is_open($gwRow);
                    $gwTypeKey = gateway_activity_row_type($gwRow);
                    $gwType = gateway_activity_type_label($gwTypeKey, $link);
                    $gwStatus = (string)$gwRow['history_status'];
                    $gwDetail = array(
                        'date' => $gwFmt($gwRow['activity_date']) ?: $gwFmt($gwRow['history_date'], false),
                        'type' => $gwType, 'deal' => ucfirst((string)$gwRow['history_type']),
                        'status' => $gwStatusDefs[gateway_activity_status_key($gwStatus)][0], 'open' => $gwOpen,
                        'staff' => (string)$gwRow['assigned_to'], 'company' => (string)$gwRow['checklisthistory_company'],
                        'complex' => (string)$gwRow['complex_name'], 'subdivision' => (string)$gwRow['subdivision_name'], 'units' => (string)$gwRow['properties'],
                        'recorded' => $gwFmt($gwRow['activity_record_date']), 'closeDate' => $gwFmt($gwRow['activity_close_date']),
                        'remarks' => (string)$gwRow['history_remark'],
                        'tone' => isset($gwStatusTone[$gwStatus]) ? $gwStatusTone[$gwStatus] : 'done', 'typeKey' => $gwTypeKey,
                        'edit' => $gwOpen ? WEB_URL . 'booking/view_detailed_checklist_lead_activity.php?id=' . (int)$ridd . '&lid=' . $gwId : '',
                    );
                ?>
                  <tr data-type="<?php echo gw_htmlspecialchars($gwTypeKey, ENT_QUOTES, 'UTF-8'); ?>" data-state="<?php echo $gwOpen ? 'open' : 'closed'; ?>">
                    <td class="gw-act-date"><?php echo gw_htmlspecialchars($gwDetail['date'] ?: '—', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="gw-act-type"><?php echo gw_htmlspecialchars($gwType, ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td><?php echo gw_htmlspecialchars($gwDetail['deal'] ?: '—', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="gw-act-status <?php echo isset($gwStatusTone[$gwStatus]) ? $gwStatusTone[$gwStatus] : 'done'; ?>"><?php echo gw_htmlspecialchars($gwDetail['status'], ENT_QUOTES, 'UTF-8'); ?></span><?php if (!$gwOpen) { ?> <i class="fa fa-lock gw-act-lock" title="Closed activities cannot be edited"></i><?php } ?></td>
                    <td><?php echo gw_htmlspecialchars($gwDetail['staff'] !== '' ? $gwDetail['staff'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="gw-act-actions">
                      <button type="button" class="gw-act-btn view gw-act-see" data-detail="<?php echo gw_htmlspecialchars(json_encode($gwDetail), ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-eye"></i> View</button>
                      <?php if ($gwOpen) { ?><a class="gw-act-btn edit" href="<?php echo gw_htmlspecialchars($gwDetail['edit'], ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-pencil"></i> Edit</a><?php } ?>
                    </td>
                  </tr>
                <?php } ?>
                  <tr class="gw-act-nomatch" style="display:none"><td colspan="6" class="gw-act-empty">No activities match your search.</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="modal fade gw-av" id="gwActModal" tabindex="-1" role="dialog" aria-labelledby="gwActModalTitle">
            <div class="modal-dialog" role="document"><div class="modal-content">
              <div class="gw-av-head">
                <div class="gw-av-icon" id="gwAvIcon"><i class="fa fa-calendar-check-o"></i></div>
                <div class="gw-av-titles">
                  <h4 class="gw-av-title" id="gwActModalTitle">Activity</h4>
                  <div class="gw-av-sub" id="gwAvSub"></div>
                </div>
                <button type="button" class="gw-av-x" data-dismiss="modal" aria-label="Close">&times;</button>
              </div>
              <div class="gw-av-body" id="gwActDetail"></div>
              <div class="gw-av-foot"><span class="gw-av-note" id="gwActNote"></span><button type="button" class="gw-af-btn ghost" data-dismiss="modal">Close</button><a class="gw-af-btn primary" id="gwActEdit" href="#"><i class="fa fa-pencil"></i> Edit Activity</a></div>
            </div></div>
          </div>
          <script>
          (function ($) {
            function esc(v) { return $('<div>').text(v == null ? '' : String(v)).html(); }
            function filter() {
              var q = $.trim($('#gwActSearch').val()).toLowerCase(), t = $('#gwActType').val(), s = $('#gwActState').val(), shown = 0;
              $('#gwActRows tr').not('.gw-act-nomatch,.gw-act-empty-row').each(function () {
                var row = $(this), ok = (!t || row.data('type') === t) && (!s || row.data('state') === s) && (!q || (row.text() + ' ' + (row.find('.gw-act-see').attr('data-detail') || '')).toLowerCase().indexOf(q) >= 0);
                row.toggle(ok); if (ok) shown++;
              });
              $('.gw-act-nomatch').toggle(!shown && !$('.gw-act-empty-row').length);
            }
            $(document).on('input change', '#gwActSearch,#gwActType,#gwActState', filter);
            $(document).on('click', '.gw-act-see', function () {
              var d = $(this).data('detail') || {};
              var icons = { general: 'circle-o', call: 'phone', email: 'envelope', meeting: 'users', appointment: 'calendar', event: 'flag', sales_plan: 'line-chart', telegram: 'paper-plane', whatsapp: 'comment', site_visit: 'map-marker', show_unit: 'home', interest: 'star', price_point: 'tag', reservation: 'bookmark', closing: 'check-square-o' };
              function val(v) { return v ? esc(v) : '<span class="gw-av-empty">Not set</span>'; }
              function item(label, v, wide) { return '<div class="gw-av-item' + (wide ? ' wide' : '') + '"><span>' + label + '</span><b>' + val(v) + '</b></div>'; }
              function section(icon, title, body) { return '<div class="gw-av-sec"><div class="gw-av-sec-title"><i class="fa fa-' + icon + '"></i> ' + title + '</div><div class="gw-av-grid">' + body + '</div></div>'; }
              var html = section('clock-o', 'Schedule', item('Activity Date / Time', d.date) + item('Recorded', d.recorded) + item('Closed On', d.closeDate))
                + section('building-o', 'Property', item('Complex', d.complex) + item('Sub Division', d.subdivision) + item('Units', d.units))
                + section('users', 'People', item('Assigned Staff', d.staff) + item('Company', d.company))
                + '<div class="gw-av-sec"><div class="gw-av-sec-title"><i class="fa fa-comment-o"></i> Remarks</div><div class="gw-av-remarks">' + (d.remarks ? esc(d.remarks).replace(/\n/g, '<br>') : '<span class="gw-av-empty">No remarks added.</span>') + '</div></div>';
              $('#gwAvIcon').attr('class', 'gw-av-icon tone-' + (d.tone || 'open')).html('<i class="fa fa-' + (icons[d.typeKey] || 'calendar-check-o') + '"></i>');
              $('#gwActModalTitle').text(d.type || 'Activity');
              $('#gwAvSub').html((d.date ? '<span class="gw-av-date"><i class="fa fa-calendar-o"></i> ' + esc(d.date) + '</span>' : '')
                + '<span class="gw-act-status ' + esc(d.tone || 'done') + '">' + esc(d.status || '') + '</span>'
                + (d.deal ? '<span class="gw-av-chip">' + esc(d.deal) + '</span>' : '')
                + (d.open ? '<span class="gw-av-chip open"><i class="fa fa-unlock"></i> Open</span>' : '<span class="gw-av-chip locked"><i class="fa fa-lock"></i> Closed</span>'));
              $('#gwActDetail').html(html);
              $('#gwActEdit').toggle(!!d.edit).attr('href', d.edit || '#');
              $('#gwActNote').html(d.edit ? '' : '<i class="fa fa-lock"></i> Closed activities can no longer be edited.');
              // render at the end of <body> so no page container can clip or cover it
              if (!$('#gwActModal').parent().is('body')) $('#gwActModal').appendTo('body');
              $('#gwActModal').modal('show');
            });
          }(jQuery));
          </script>

      </div>
     </div>
   </div>
</div>
<?php if(!$_GET['lid']) {?>
<h3 class="box-title " style="display:none">Lead Plan History</h3>
<div class="row">
  <div class="col-xs-12">
    
    
    
    <div class="box box-info " style="display:none">

      <div class="box-header">
        
      </div>
      <!-- /.box-header -->
      <div class="box-body dt-none input-main">
       <table class="table leadhistorystable table-borderless dt-responsive bdr-table tble-cstm">
    <thead>
        <tr>
            <th>SLNO</th>
            <th>Activity Type</th>
            <th>Entity Type</th>
            <th class="min-width_150">Created Date and Time</th>
            <th class="min-width_150">Activity Date and Time</th>
            <th class="min-width_150">Activity Close Date and Time</th>
            <th>Assigned To</th>
            <th>Complex</th> 
            <th>Status</th>
            <th>Actions</th> 
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "
            SELECT ch.*, 
                   GROUP_CONCAT(emp.e_name SEPARATOR ', ') AS assigned_to,
                   GROUP_CONCAT(u.unit_no SEPARATOR ', ') AS properties
            FROM tbl_checklist_history ch
            LEFT JOIN tbl_checklist_assigned_to ca ON ch.checlist_his_id = ca.checklist_history_id
            LEFT JOIN tbl_add_employee emp ON ca.employee_id = emp.eid
            LEFT JOIN tbl_checklist_properties cp ON ch.checlist_his_id = cp.checklist_history_id
            LEFT JOIN tbl_add_unit u ON cp.property_id = u.uid
            WHERE ch.checklist_forin_id = '" . $ridd . "' AND " . $activity_scope . "
            GROUP BY ch.checlist_his_id
            ORDER BY ch.checlist_his_id ASC
        ";

        $result = mysql_query($query, $link);

        $slno = 1; 
        while ($row = mysql_fetch_array($result)) {
            $checklist_history_id = $row['checlist_his_id'];
        ?>
            <tr>
                <td><?php echo $slno++; ?></td>
                <td><?php echo $row['history_type']; ?></td>
                <td><?php echo ucwords(str_replace('_', ' ', $row['entity_type'])) ?></td>
                <td><?php echo $row['activity_record_date']; ?></td>
                <td><?php echo $row['activity_date']; ?></td>
                <td><?php echo $row['activity_close_date']; ?></td>
                <td><?php echo $row['assigned_to']; ?></td>
                <td><?php echo $row['properties']; ?></td>
                <td><?php echo $row['history_status']; ?></td>
                <td>
                   <div class="tb_d_flex">
                        <a href="view_detailed_checklist_lead_activity.php?id=<?php echo $ridd; ?>&amp;lid=<?php echo (int)$checklist_history_id; ?>" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></a>
                    <a href="javascript:void(0);" onclick="deleteChecklist(<?php echo $checklist_history_id; ?>);" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></a>
                   </div>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
function deleteChecklist(id) {
    if (confirm("Are you sure you want to delete this checklist?")) {
        window.location.href = 'delete_checklist.php?id=' + id;
    }
}
</script>


      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->

  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<?php } ?>
</section>

<style>
/* ---- Lead activity page (professional layout) ---- */
.top-btns{display:flex;justify-content:flex-end;gap:8px;margin-bottom:12px}
.top-btns button.gw-add-activity{width:auto!important;background:#1f6feb;border:1px solid #1f6feb;color:#fff;border-radius:8px!important;padding:9px 18px;font-weight:600;font-size:13px;box-shadow:0 2px 6px rgba(31,111,235,.25);display:inline-flex;align-items:center;gap:7px}
.top-btns button.gw-add-activity:hover{background:#1858c4}
.gw-lead-info{display:flex;align-items:center;gap:18px;background:#fff;border:1px solid #e3e8ef;border-radius:12px!important;padding:16px 20px;margin-bottom:18px;box-shadow:0 1px 3px rgba(16,24,40,.05)}
.gw-lead-avatar{flex:0 0 52px;width:52px;height:52px;border-radius:50%!important;background:linear-gradient(135deg,#1f6feb,#5b9bff);color:#fff;font-size:22px;font-weight:700;display:flex;align-items:center;justify-content:center}
.gw-lead-main{flex:1;min-width:0}
.gw-lead-name{font-size:18px;font-weight:700;color:#1d2939;margin:0 0 3px}
.gw-lead-sub{font-size:12px;color:#667085;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
dl.gw-lead-facts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px 18px;margin:12px 0 0}
dl.gw-lead-facts dt{font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:#667085;font-weight:600;margin-bottom:2px}
dl.gw-lead-facts dt i{color:#1f6feb;margin-right:4px}
dl.gw-lead-facts dd{font-size:13.5px;color:#1d2939;font-weight:500;margin:0;word-break:break-word}
.gw-chip{display:inline-block;padding:2px 10px;border-radius:999px!important;font-size:11.5px;font-weight:600;line-height:18px;white-space:nowrap}
.gw-tone-open{background:#e7f0ff;color:#1858c4}.gw-tone-warn{background:#fff4e0;color:#a15c00}.gw-tone-info{background:#eef4f9;color:#38556b}
.gw-tone-done{background:#e6f6ec;color:#1b7a3d}.gw-tone-bad{background:#fdecec;color:#b42318}
.gw-act-card{background:#fff;border:1px solid #e3e8ef;border-radius:12px!important;margin:18px 0;box-shadow:0 1px 3px rgba(16,24,40,.05);overflow:hidden}
.gw-act-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid #eef1f5;background:#fafbfc}
.gw-act-title{font-size:15px;font-weight:700;color:#1d2939;margin:0}
.gw-act-title .gw-act-count{background:#e7f0ff;color:#1858c4;border-radius:999px!important;padding:1px 9px;font-size:12px;margin-left:6px}
.gw-act-tools{display:flex;gap:8px;flex-wrap:wrap}
.gw-act-tools input,.gw-act-tools select{height:34px;border:1px solid #d0d5dd;border-radius:8px!important;padding:0 10px;font-size:13px;background:#fff}
.gw-act-tools input{min-width:220px}
.gw-act-card table.gw-act-table{width:100%;margin:0;border-collapse:collapse}
.gw-act-card table.gw-act-table th{background:#f5f7fa!important;color:#475467!important;font-size:11.5px!important;text-transform:uppercase;letter-spacing:.04em;font-weight:700!important;padding:10px 14px!important;border-bottom:1px solid #e3e8ef!important;text-align:left}
.gw-act-card table.gw-act-table td{padding:11px 14px!important;font-size:13px;color:#344054;border-bottom:1px solid #f0f2f5!important;vertical-align:middle}
.gw-act-card table.gw-act-table tr:hover td{background:#f9fbff}
.gw-act-date b{display:block;color:#1d2939}.gw-act-date small{color:#667085}
.gw-act-actions{white-space:nowrap;text-align:right}
.gw-act-actions .btn{border-radius:7px!important;padding:4px 11px;font-size:12px;font-weight:600}
.gw-act-empty{padding:34px;text-align:center;color:#667085}
.gw-act-empty i{font-size:26px;color:#c0c8d4;display:block;margin-bottom:6px}
.gw-act-alert{border-radius:10px!important}
#gwActModal .modal-content{border-radius:12px!important;overflow:hidden}
#gwActModal .modal-header{background:#f5f8ff;border-bottom:1px solid #e3e8ef}
#gwActModal .modal-header .close{position:static!important;margin-top:2px}
#gwActModal dt{color:#667085;font-weight:600;font-size:12.5px}
#gwActModal dd{margin:0;color:#1d2939;font-size:13.5px;white-space:pre-wrap;word-break:break-word}
/* the activity form floats; make each content section contain it so the next section cannot cover the fields */
section.content{display:flow-root}
section.content:has(.toggleaddcallactivity){position:relative;z-index:2}
.gw-act-row{clear:both}
.toggleaddcallactivity{position:relative;z-index:3;background:#fff;border:1px solid #e3e8ef;border-radius:12px!important;padding:16px 20px;margin-bottom:18px;box-shadow:0 1px 3px rgba(16,24,40,.05)}
.toggleaddcallactivity .divforleaddethead{font-size:15px;font-weight:700;color:#1d2939;border-bottom:1px solid #eef1f5;padding-bottom:10px;margin-bottom:14px}
.toggleaddcallactivity label{font-size:12.5px;font-weight:600;color:#475467}
.toggleaddcallactivity .form-control{border-radius:8px!important;border-color:#d0d5dd}
.gw-lead-info{flex-wrap:wrap}
.gw-lead-info-main{display:flex;align-items:center;gap:14px;flex:0 0 auto;min-width:220px}
.gw-lead-info dl.gw-lead-facts{flex:1 1 520px;margin:0;padding-left:18px;border-left:1px solid #eef1f5}
.gw-lead-state{display:inline-block;padding:1px 9px;border-radius:999px!important;font-size:11px;font-weight:600}
.gw-lead-state.on{background:#e6f6ec;color:#1b7a3d}.gw-lead-state.off{background:#f2f4f7;color:#667085}
.gw-lead-empty{color:#98a2b3;font-weight:400}
.gw-act-head>div:first-child{font-size:15px;font-weight:700;color:#1d2939}
.gw-act-head>div:first-child>i{color:#1f6feb;margin-right:4px}
.gw-act-type{display:inline-block;padding:2px 10px;border-radius:6px!important;background:#f2f4f7;color:#344054;font-weight:600;font-size:12px}
.gw-act-status{display:inline-block;padding:2px 10px;border-radius:999px!important;font-size:11.5px;font-weight:600}
.gw-act-status.open{background:#e7f0ff;color:#1858c4}.gw-act-status.warn{background:#fff4e0;color:#a15c00}.gw-act-status.info{background:#eef4f9;color:#38556b}
.gw-act-status.done{background:#e6f6ec;color:#1b7a3d}.gw-act-status.bad{background:#fdecec;color:#b42318}
.gw-act-lock{color:#98a2b3;margin-left:4px}
.gw-act-btn{display:inline-flex;align-items:center;gap:5px;border-radius:7px!important;padding:5px 12px;font-size:12px;font-weight:600;border:1px solid #d0d5dd;background:#fff;color:#344054;cursor:pointer;text-decoration:none!important;margin-left:4px}
.gw-act-btn.view:hover{border-color:#1f6feb;color:#1f6feb}
.gw-act-btn.edit{background:#1f6feb;border-color:#1f6feb;color:#fff!important}.gw-act-btn.edit:hover{background:#1858c4}
#gwActModal dl.gw-act-dl{display:grid;grid-template-columns:1fr 1fr;gap:12px 20px}
#gwActModal dl.gw-act-dl>div{min-width:0}#gwActModal dl.gw-act-dl>div.wide{grid-column:1/-1}
#gwActModal dl.gw-act-dl dt{font-size:11px;text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.gw-act-remarks{background:#f9fafb;border:1px solid #eef1f5;border-radius:8px!important;padding:10px 12px}
.gw-act-modal-note{float:left;color:#a15c00;font-size:12.5px;margin-top:8px}
.gw-act-head .gw-act-count{background:#e7f0ff;color:#1858c4;border-radius:999px!important;padding:1px 9px;font-size:12px;margin-left:6px;font-weight:700}
dl.gw-lead-facts dd{word-break:normal;overflow-wrap:anywhere}
#gwActModal .modal-header{display:flex;align-items:center;justify-content:space-between;flex-direction:row-reverse}
#gwActModal .modal-header:before,#gwActModal .modal-header:after{display:none}
#gwActModal .modal-header .close{float:none;opacity:.85;margin:0 0 0 12px}
#gwActModal dl.gw-act-dl{grid-template-columns:repeat(3,minmax(0,1fr))}
/* ---- Activity form (sectioned layout) ---- */
.toggleaddcallactivity{padding:0!important;border:1px solid #e3e8ef!important;overflow:visible}
.acd-box-body.gw-af{border:0!important;border-radius:12px!important;overflow:visible!important;padding:0!important;background:#fff}
.gw-af-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 22px 14px;border-bottom:1px solid #eef1f5}
.gw-af-head .divforleaddethead{background:none!important;color:#1d2939!important;font-size:17px!important;font-weight:700;padding:0!important;margin:0!important;border:0!important}
.gw-af-head p{margin:3px 0 0;font-size:12.5px;color:#667085}
.gw-req{color:#d92d20}
.gw-af-x{border:0;background:#f2f4f7;color:#475467;width:32px;height:32px;border-radius:8px!important;font-size:20px;line-height:30px;text-align:center;cursor:pointer;text-decoration:none!important;flex:0 0 32px}
.gw-af-x:hover{background:#e4e7ec;color:#1d2939}
.gw-af-msg{margin:14px 22px 0}.gw-af-msg:empty{display:none}.gw-af-msg .alert{border-radius:10px!important;margin:0;font-size:13px}
.gw-af-msg .alert-danger{background:#fef3f2!important;border:1px solid #fecdca!important;color:#b42318!important}
.gw-af-msg .alert-success{background:#ecfdf3!important;border:1px solid #abefc6!important;color:#067647!important}
#gatewayLeadActivityForm.acd-form{padding:6px 22px 0!important}
.gw-af-sec{padding:16px 22px;border-bottom:1px dashed #e4e7ec}
.gw-af-sec-title{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#1f6feb;margin-bottom:12px}
.gw-af-sec-title i{margin-right:5px}
.gw-af-sec-title span{text-transform:none;letter-spacing:0;font-weight:500;color:#98a2b3;margin-left:6px;font-size:12px}
.gw-af-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px 18px}
.gw-af .gw-af-grid .form-group{float:none!important;width:auto!important;margin:0!important;padding:0!important;min-width:0}
.gw-af .gw-af-grid .form-group.gw-af-wide{grid-column:1/-1}
.gw-af .gw-af-grid label{display:block;font-size:12.5px!important;font-weight:600!important;color:#344054!important;margin:0 0 6px!important}
.gw-af .gw-af-grid label span[style*="color:red"]{color:#d92d20!important;margin-right:2px}
.gw-af .gw-af-grid .form-control{height:40px;border:1px solid #d0d5dd!important;border-radius:8px!important;box-shadow:none!important;font-size:13.5px;color:#1d2939;padding:8px 12px;background-color:#fff}
.gw-af .gw-af-grid .form-control:focus{border-color:#1f6feb!important;box-shadow:0 0 0 3px rgba(31,111,235,.12)!important}
.gw-af .gw-af-grid .form-control[readonly]{background:#f9fafb!important;color:#475467}
.gw-af .gw-af-grid textarea.form-control{height:auto;min-height:96px;resize:vertical}
.gw-af .gw-af-grid .has-error .form-control{border-color:#d92d20!important;box-shadow:0 0 0 3px rgba(217,45,32,.1)!important}
.gw-af .gw-af-grid .btn-group,.gw-af .gw-af-grid .multiselect-native-select .btn-group{width:100%}
.gw-af .gw-af-grid .multiselect.dropdown-toggle{height:40px;border:1px solid #d0d5dd!important;border-radius:8px!important;background:#fff!important;text-align:left!important;padding:8px 12px;font-size:13.5px;color:#1d2939;box-shadow:none!important;overflow:hidden;text-overflow:ellipsis}
.gw-af .gw-af-grid .multiselect.dropdown-toggle .caret{float:right;margin-top:8px}
.gw-af .gw-af-grid .multiselect-container{width:100%;max-height:260px;overflow-y:auto;border-radius:8px!important}
/* multiselect dropdown menus (Units / Assigned To Staff) */
.gw-af .multiselect-container.dropdown-menu{min-width:100%;width:100%;padding:6px;margin-top:4px;border:1px solid #e3e8ef!important;border-radius:10px!important;box-shadow:0 12px 28px rgba(16,24,40,.14)!important;max-height:280px;overflow-y:auto;z-index:1060}
.gw-af .multiselect-container>li{list-style:none;padding:0;margin:0}
.gw-af .multiselect-container>li>a{display:block;padding:0!important;border-radius:6px!important;color:#344054!important;background:none!important;text-decoration:none!important}
.gw-af .gw-af-grid .multiselect-container>li>a>label,.gw-af .multiselect-container>li>a>label.checkbox{display:flex!important;align-items:center;gap:9px;margin:0!important;padding:8px 10px!important;font-size:13px!important;font-weight:500!important;color:#344054!important;cursor:pointer;white-space:normal;line-height:1.3;text-transform:none}
.gw-af .multiselect-container>li>a>label>input[type=checkbox]{position:static!important;float:none!important;display:inline-block!important;opacity:1!important;margin:0!important;width:16px!important;height:16px!important;flex:0 0 16px;accent-color:#1f6feb}
.gw-af .multiselect-container>li>a:hover{background:#f5f8ff!important}
.gw-af .multiselect-container>li.active>a,.gw-af .multiselect-container>li.active>a:hover,.gw-af .multiselect-container>li.active>a:focus{background:#eaf2ff!important}
.gw-af .multiselect-container>li.active>a>label{color:#1858c4!important;font-weight:600!important}
.gw-af .multiselect-container>li.multiselect-all{border-bottom:1px solid #eef1f5;margin-bottom:4px;padding-bottom:4px}
.gw-af .multiselect-container>li.multiselect-all label{font-weight:600!important}
.gw-af .multiselect-container>li.multiselect-filter{padding:2px 2px 6px}
.gw-af .multiselect-container .multiselect-filter .input-group{display:flex;align-items:center;width:100%;border:1px solid #d0d5dd;border-radius:8px!important;background:#fff;overflow:hidden}
.gw-af .multiselect-container .multiselect-filter .input-group-addon{border:0;background:none;padding:0 4px 0 10px;width:auto;color:#98a2b3}
.gw-af .multiselect-container .multiselect-filter .input-group-btn{width:auto}
.gw-af .multiselect-container .multiselect-filter input.multiselect-search{flex:1;height:34px!important;border:0!important;box-shadow:none!important;padding:0 6px!important;font-size:13px;border-radius:0!important;min-width:0}
.gw-af .multiselect-container .multiselect-filter .multiselect-clear-filter{height:34px;border:0!important;background:none!important;color:#98a2b3;padding:0 10px;box-shadow:none!important}
.gw-af .multiselect-container .multiselect-filter .multiselect-clear-filter:hover{color:#475467}
.gw-af .gw-af-grid .multiselect.dropdown-toggle{display:flex!important;align-items:center;justify-content:space-between;gap:8px}
.gw-af .gw-af-grid .multiselect.dropdown-toggle .multiselect-selected-text{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gw-af .gw-af-grid .multiselect.dropdown-toggle .caret{float:none;margin:0;flex:0 0 auto}
.gw-af-sec{position:relative}
.gw-af-sec:has(.btn-group.open){z-index:5}
.gw-af .gw-af-grid .multiselect.dropdown-toggle .caret{display:none!important}
.gw-af .gw-af-grid .multiselect.dropdown-toggle,.gw-af .gw-af-grid select.form-control:not([multiple]){-webkit-appearance:none;-moz-appearance:none;appearance:none;padding-right:34px;background-image:url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2712%27 height=%278%27 viewBox=%270 0 12 8%27%3E%3Cpath d=%27M1 1.5l5 5 5-5%27 fill=%27none%27 stroke=%27%23667085%27 stroke-width=%271.6%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27/%3E%3C/svg%3E")!important;background-repeat:no-repeat!important;background-position:right 12px center!important;background-size:12px 8px!important;cursor:pointer}
/* ---- Button hover states: AdminLTE.css turns every button:hover navy with !important; override for this page ---- */
.gw-act-actions .gw-act-btn{height:32px;padding:0 13px!important;border-radius:8px!important;font-size:12.5px!important;transition:background .15s,border-color .15s,color .15s,box-shadow .15s!important}
button.gw-act-btn.view{background:#fff!important;border:1px solid #d0d5dd!important;color:#344054!important}
button.gw-act-btn.view i{color:#667085;transition:color .15s}
button.gw-act-btn.view:hover,button.gw-act-btn.view:focus{background:#eff5ff!important;border:1px solid #84adff!important;color:#1858c4!important;box-shadow:0 1px 2px rgba(16,24,40,.06)!important;outline:none}
button.gw-act-btn.view:hover i,button.gw-act-btn.view:focus i{color:#1f6feb}
a.gw-act-btn.edit{border:1px solid #1f6feb!important}
a.gw-act-btn.edit:hover,a.gw-act-btn.edit:focus{background:#1858c4!important;border-color:#1858c4!important;color:#fff!important;box-shadow:0 2px 6px rgba(31,111,235,.3)!important}
button.gw-av-x,button.gw-af-x{display:inline-flex!important;align-items:center;justify-content:center;width:36px!important;height:36px!important;padding:0!important;border:1px solid #e4e7ec!important;background:#fff!important;color:#667085!important;font-size:22px!important;line-height:1!important;border-radius:10px!important;transition:background .15s,color .15s,border-color .15s!important}
button.gw-av-x:hover,button.gw-af-x:hover,button.gw-av-x:focus,button.gw-af-x:focus{background:#fef3f2!important;border:1px solid #fecdca!important;color:#d92d20!important;outline:none}
button.gw-af-btn.ghost:hover,a.gw-af-btn.ghost:hover{background:#f9fafb!important;border:1px solid #98a2b3!important;color:#1d2939!important}
button.gw-af-btn.primary:hover,a.gw-af-btn.primary:hover{background:#1858c4!important;border:1px solid #1858c4!important;color:#fff!important}
.top-btns button.gw-add-activity:hover{background:#1858c4!important;border:1px solid #1858c4!important;color:#fff!important}
/* ---- Activity view popup ---- */
#gwActModal.gw-av .modal-dialog{width:720px;max-width:calc(100% - 24px)}
#gwActModal.gw-av .modal-content{border:0!important;border-radius:14px!important;overflow:hidden;box-shadow:0 24px 60px rgba(16,24,40,.28)!important;background:#fff}
.gw-av-head{display:flex;align-items:center;gap:14px;padding:20px 22px;border-bottom:1px solid #eef1f5;background:linear-gradient(180deg,#f8faff,#fff)}
.gw-av-icon{flex:0 0 46px;width:46px;height:46px;border-radius:12px!important;display:flex;align-items:center;justify-content:center;font-size:20px;background:#e7f0ff;color:#1f6feb}
.gw-av-icon.tone-warn{background:#fff4e0;color:#a15c00}.gw-av-icon.tone-info{background:#eef4f9;color:#38556b}.gw-av-icon.tone-done{background:#e6f6ec;color:#1b7a3d}.gw-av-icon.tone-bad{background:#fdecec;color:#b42318}
.gw-av-titles{flex:1;min-width:0}
.gw-av-title{margin:0 0 6px!important;font-size:18px!important;font-weight:700!important;color:#1d2939!important}
.gw-av-sub{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
.gw-av-date{font-size:12.5px;color:#475467;margin-right:2px}.gw-av-date i{color:#98a2b3;margin-right:3px}
.gw-av-chip{display:inline-block;padding:2px 10px;border-radius:999px!important;font-size:11.5px;font-weight:600;background:#f2f4f7;color:#344054}
.gw-av-chip.open{background:#ecfdf3;color:#067647}.gw-av-chip.locked{background:#f2f4f7;color:#667085}
.gw-av-x{flex:0 0 34px;align-self:flex-start;width:34px;height:34px;border:0;border-radius:9px!important;background:#f2f4f7;color:#475467;font-size:21px;line-height:32px;cursor:pointer}
.gw-av-x:hover{background:#e4e7ec;color:#1d2939}
.gw-av-body{padding:6px 22px 4px;max-height:calc(100vh - 260px);overflow-y:auto}
.gw-av-sec{padding:14px 0;border-bottom:1px dashed #e4e7ec}.gw-av-sec:last-child{border-bottom:0}
.gw-av-sec-title{font-size:11.5px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#1f6feb;margin-bottom:10px}
.gw-av-sec-title i{margin-right:5px}
.gw-av-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px 18px}
.gw-av-item{min-width:0}.gw-av-item.wide{grid-column:1/-1}
.gw-av-item span{display:block;font-size:11.5px;color:#667085;font-weight:600;margin-bottom:3px}
.gw-av-item b{display:block;font-size:13.5px;color:#1d2939;font-weight:500;word-break:break-word}
.gw-av-empty{color:#98a2b3!important;font-weight:400!important;font-style:italic}
.gw-av-remarks{background:#f9fafb;border:1px solid #eef1f5;border-radius:10px!important;padding:12px 14px;font-size:13.5px;color:#1d2939;line-height:1.55;white-space:normal;word-break:break-word}
.gw-av-foot{display:flex;align-items:center;justify-content:flex-end;gap:10px;padding:14px 22px;border-top:1px solid #eef1f5;background:#fafbfc}
.gw-av-note{margin-right:auto;font-size:12.5px;color:#a15c00}.gw-av-note:empty{display:none}
@media(max-width:640px){.gw-av-grid{grid-template-columns:1fr 1fr}.gw-av-head{flex-wrap:wrap}}
/* soft success banner after saving */
.alert.alert-success.gw-act-alert{background:#ecfdf3!important;border:1px solid #abefc6!important;color:#067647!important;border-radius:10px!important;font-size:13.5px;font-weight:600;padding:12px 16px}
.gw-af-lockhint{margin-right:auto;font-size:12.5px;color:#a15c00;background:#fffaeb;border:1px solid #fedf89;border-radius:8px!important;padding:7px 12px}
.gw-af-lockhint i{margin-right:4px}
.gw-af-switch-wrap{display:flex;align-items:flex-end}
.gw-af-switch{display:flex!important;align-items:center;gap:10px;cursor:pointer;margin:0 0 4px!important;font-weight:600!important}
.gw-af-switch input{position:absolute;opacity:0;width:0;height:0}
.gw-af-slider{position:relative;flex:0 0 40px;width:40px;height:22px;border-radius:999px!important;background:#d0d5dd;transition:background .2s}
.gw-af-slider:after{content:"";position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%!important;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.2);transition:left .2s}
.gw-af-switch input:checked+.gw-af-slider{background:#1f6feb}
.gw-af-switch input:checked+.gw-af-slider:after{left:21px}
.gw-af-switch input:focus+.gw-af-slider{box-shadow:0 0 0 3px rgba(31,111,235,.15)}
.gw-af-switch-text{font-size:13px;color:#1d2939;line-height:1.3}
.gw-af-switch-text small{display:block;font-weight:400;color:#667085;font-size:11.5px}
.gw-af-foot{display:flex;justify-content:flex-end;align-items:center;gap:10px;padding:16px 22px 20px}
#gatewayLeadActivityForm.acd-form{padding:0!important;margin:0!important}
.gw-af-grid.g3{grid-template-columns:repeat(3,minmax(0,1fr))}
.gw-af-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:40px;padding:0 20px;border-radius:8px!important;font-size:13.5px;font-weight:600;cursor:pointer;text-decoration:none!important;border:1px solid transparent;width:auto!important;margin:0!important}
.gw-af-btn.ghost{background:#fff;border-color:#d0d5dd;color:#344054!important}
.gw-af-btn.ghost:hover{background:#f9fafb}
.gw-af-btn.primary{background:#1f6feb;border-color:#1f6feb;color:#fff!important;min-width:150px;box-shadow:0 2px 6px rgba(31,111,235,.25)}
.gw-af-btn.primary:hover{background:#1858c4}
.gw-af-btn.primary[disabled]{opacity:.7;cursor:wait}
@media(max-width:1200px){.gw-af-grid,.gw-af-grid.g3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.gw-af-grid,.gw-af-grid.g3{grid-template-columns:1fr}.gw-af-foot{flex-direction:column-reverse;align-items:stretch}}
@media(max-width:900px){.gw-lead-info dl.gw-lead-facts{padding-left:0;border-left:0}}
@media(max-width:900px){dl.gw-lead-facts{grid-template-columns:repeat(2,minmax(0,1fr))}.gw-act-tools input{min-width:0;width:100%}}
@media(max-width:600px){.gw-lead-info{flex-direction:column;align-items:flex-start}dl.gw-lead-facts{grid-template-columns:1fr}#gwActModal dl.gw-act-dl{grid-template-columns:1fr}}
#modalforstatuschange .modal-dialog {
    width: 50%;
}
  #accordion .panel{
    border: none;
    border-radius: 5px;
    box-shadow: none;
    margin-bottom: 5px;
}
#accordion .panel-heading{
    padding: 0;
    border: none;
    border-radius: 5px 5px 0 0;
}
#accordion .panel-title a{
    display: block;
    padding: 20px 30px;
    background: #fff;
    font-size: 17px;
    font-weight: bold;
    color: #000;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: 1px solid #817777;
    border-radius: 5px 5px 0 0;
    position: relative;
}
#accordion .panel-title a.collapsed{
    border-color: #e0e0e0;
    border-radius: 5px;
}
#accordion .panel-title a:before,
#accordion .panel-title a.collapsed:before,
#accordion .panel-title a:after,
#accordion .panel-title a.collapsed:after{
    content: "\f103";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    width: 30px;
    height: 30px;
    line-height: 30px;
    border-radius: 5px;
    background: #ea526f;
    font-size: 20px;
    color: #fff;
    text-align: center;
    position: absolute;
    top: 15px;
    right: 30px;
    opacity: 1;
    transform: scale(1);
    transition: all 0.3s ease 0s;
}
#accordion .panel-title a:after,
#accordion .panel-title a.collapsed:after{
    content: "\f101";
    background: transparent;
    color: #000;
    opacity: 0;
    transform: scale(0);
}
#accordion .panel-title a.collapsed:before{
    opacity: 0;
    transform: scale(0);
}
#accordion .panel-title a.collapsed:after{
    opacity: 1;
    transform: scale(1);
}
#accordion .panel-body {
    padding: 8px 30px;
    background: #fff;
    border-top: none;
    font-size: 15px;
    color: #4d4d4d;
    line-height: 25px;
    letter-spacing: 0px;
    border-radius: 0 0 5px 5px;
    border-left: 1px solid #817777;

border-bottom: 1px solid #817777;

border-right: 1px solid #817777;
}

.columnsforcalllpalan {
    display: inline-block;
    width: 19%;
    
}

.callplanhed {
    background-color: #d77d26;
    color: #fff;
    font-weight: bold;
    padding: 1px 15px;
    height: 34px;
}
.eachdivcontcoll {
 background-color: #f6f7f9;
margin: 4px 0px;
padding: 5px 15px;
}
.content {
    min-height: 100px;
    /*padding: 0px 16px;*/
    }
.divforleaddethead {

    background-color: #3e618c;
    color: #fff;
    padding: 6px 15px;
    margin-bottom: 18px;
    font-weight: bold;

}

</style>

<script>
      $(function() {
        $('.historytime').timepicker();
      });
      </script>
      <script>

  $(document).ready(function(){

        if (!$('#gwActDate').val()) {
          $('#gwActDate').val('<?= gw_date('Y-m-d') ?>');
        }

        var selectedActivityUnits = <?php echo json_encode(gw_array_values(gw_array_map('intval', $properties))); ?>;
        var initialActivityFloor = <?php echo (int)$floor; ?>;
        function loadActivityUnits(floorid, selectedUnits) {
          if (!floorid) {
            $('#ddlUnitNo').html('');
            $('#ddlUnitNo').multiselect('rebuild');
            return;
          }
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            data: {floorid: floorid, all: 'all'},
            success: function(data) {
              $('#ddlUnitNo').html(data).find('option[value=""]').remove();
              $.each(selectedUnits || [], function(_, unitId) {
                $('#ddlUnitNo option[value="' + unitId + '"]').prop('selected', true);
              });
              $('#ddlUnitNo').multiselect('rebuild');
            }
          });
        }
        $('body').on('change', '.changeselectforstage', function(){

             var stagevalue=$(this).val();
             var objectforform=$(this).parent().parent();
             $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
                    
                    data: {stagevalue : stagevalue},
                    success: function(data){
                      
                      
                      objectforform.find('.stagefieldappear').html(data);
                     
                    },
                   
                      });

        });

        $('body').on('change', '#complex', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#ddlFloorNo').html(data);
            if (buildid && initialActivityFloor) {
              $('#ddlFloorNo').val(initialActivityFloor);
              loadActivityUnits(initialActivityFloor, selectedActivityUnits);
              initialActivityFloor = 0;
            } else {
              loadActivityUnits('', []);
            }
           
          },
         
        });
        });


        $('body').on('click', '#leadsuspendbutton', function(){
          $(this).attr('disabled','');
          var statustochange=$(this).attr('data-statusval');
          
          //exit();
          var leadid = '<?php echo $_GET['id']; ?>';
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/suspendlead.php"; ?>',
          
          data: {leadid : leadid, statustochange:statustochange},
          success: function(data){
            location.reload();
           
          },
         
        });
        });


         $('body').on('change', '#ddlFloorNo', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid},
          success: function(data) {
            $('#ddlUnitNo').html(data).find('option[value=""]').remove();

            $('#ddlUnitNo').multiselect('rebuild');
        }
         
        });
        });

         var tablelead=$('.leadhistorystable').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            
        } );
      $('body').on('click', '.toggleaddcallactivitybutton', function(){
      
          
          $('.toggleaddcallactivity').toggle();
      });

      if ($('#complex').val()) {
        $('#complex').trigger('change');
      }

    


      });

    $(document).ready(function() {

        $('#assigned_to').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            buttonWidth: '100%',
            nonSelectedText: 'Select Assigned To',
            allSelectedText: 'All Selected',
            selectAllText: 'Select All'
        });
        $('#ddlUnitNo').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            buttonWidth: '100%',
            nonSelectedText: 'Select Units',
            allSelectedText: 'All Selected',
            selectAllText: 'Select All'
        });



    });
</script>



<script>
/* Activity form (2026-12-14): the browser's own validation blocked the submit silently (e.g. a date-time box
 * with only the date filled). Validate here with a visible message instead, then submit once. */
(function ($) {
  var form = $('#gatewayLeadActivityForm'), box = $('#errohistoryleadmessage');
  function show(msg, cls, field) {
    box.html('<div class="alert ' + cls + '" role="alert" style="margin:0">' + msg + '</div>');
    $('.toggleaddcallactivity').show();
    $('html, body').stop(true).animate({ scrollTop: Math.max(0, box.offset().top - 120) }, 250);
    if (field) setTimeout(function () { $(field).focus(); }, 300);
  }
  form.on('submit', function (e) {
    var f = this, problems = [], first = null;
    // safety: whatever the markup says, this form must POST back to its own page
    f.setAttribute('method', 'post');
    if ($(f).attr('data-action')) f.setAttribute('action', $(f).attr('data-action'));
    function need(name, label) { var el = f.elements[name]; if (el && !$.trim(el.value)) { problems.push(label + ' is required.'); first = first || el; } }
    need('historytypes', 'Deal Type'); need('entity_type', 'Activity Type'); need('historydate', 'Date');
    $(f).find('input[type="datetime-local"]').each(function () {
      if (this.validity && this.validity.badInput) {
        var label = $.trim($(this).closest('.form-group').find('label').text()).replace(/:$/, '');
        problems.push(label + ': please complete both the date and the time, or clear it.'); first = first || this;
      }
    });
    $(f).find('.has-error').removeClass('has-error');
    if (problems.length) {
      e.preventDefault();
      $(f).find('[name="historytypes"],[name="entity_type"],[name="historydate"]').each(function () { if (!$.trim(this.value)) $(this).closest('.form-group').addClass('has-error'); });
      show('<b>Please fix the following:</b><br>' + problems.join('<br>'), 'alert-danger', first);
      return false;
    }
    $('#gwActSubmit').prop('disabled', true).find('span').text('Saving...');
  });
  $(function () {
    var err = <?php echo json_encode($activity_error ? $activity_error : ''); ?>;
    if (err) show(err, 'alert-danger');
    else if (new URLSearchParams(window.location.search).get('activity') === 'saved') {
      var top = $('.gw-act-card');
      $('<div class="alert alert-success gw-act-alert" role="alert"><i class="fa fa-check"></i> Lead activity saved successfully.</div>').insertBefore(top);
    }
  });
}(jQuery));
</script>
<script>
/* Status <-> "Mark activity as closed" switch are one setting: Closed status = switch on. Saving as Closed locks the activity. */
(function ($) {
  var st = $('#gwActStatus'), sw = $('#gatewayLeadActivityForm input[name="close"]');
  function hint() {
    var closed = st.val() === 'closed' || st.val() === 'cancelled';
    var box = $('#gwActLockHint');
    if (!box.length) box = $('<div id="gwActLockHint" class="gw-af-lockhint"></div>').prependTo($('.gw-af-foot').first());
    box.html(closed ? '<i class="fa fa-lock"></i> Saving as <b>' + st.find('option:selected').text() + '</b> locks this activity — it can no longer be edited.' : '').toggle(closed);
  }
  sw.on('change', function () { if (this.checked) st.val('closed'); else if (st.val() === 'closed') st.val('open'); hint(); });
  st.on('change', function () { sw.prop('checked', st.val() === 'closed'); hint(); });
  $(function () { sw.prop('checked', st.val() === 'closed'); hint(); });
}(jQuery));
</script>
<?php include('../footer.php'); ?>
