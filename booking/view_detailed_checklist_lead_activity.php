<?php 
//original file: booking/viewdetailedchecklistlead.php
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['view'] == 1) {      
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
$activity_scope = "ch.entity_type IN ('call','meeting','site_visit') AND NOT EXISTS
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
    $history_type = isset($_POST['historytypes']) ? trim($_POST['historytypes']) : '';
    $entity_type = isset($_POST['entity_type']) ? trim($_POST['entity_type']) : '';
    $history_status = isset($_POST['historystatus']) ? trim($_POST['historystatus']) : 'active';
    $allowed_history_types = array('rental', 'deal');
    $allowed_entity_types = array('call', 'meeting', 'site_visit');
    $allowed_statuses = array('active', 'close', 'suspended', 'confirmed', 'dropped');

    if ($lead_id !== $ridd || !$lead_id) {
        $activity_error = 'Invalid lead selected.';
    } elseif (!in_array($history_type, $allowed_history_types, true) || !in_array($entity_type, $allowed_entity_types, true) || !in_array($history_status, $allowed_statuses, true)) {
        $activity_error = 'Please select valid activity type and status values.';
    } elseif ($complex_id && !empty($_SESSION['building_ids']) && !in_array($complex_id, array_map('intval', $_SESSION['building_ids']), true)) {
        $activity_error = 'The selected complex is not available for your account.';
    } elseif ($complex_id && $floor_id && !mysql_num_rows(mysql_query("SELECT building_floor_id FROM tbl_building_floor WHERE building_floor_id = '" . $floor_id . "' AND building_id = '" . $complex_id . "'", $link))) {
        $activity_error = 'The selected subdivision does not belong to the selected complex.';
    } else {
        $selected_units = isset($_POST['ddlUnitNo']) && is_array($_POST['ddlUnitNo']) ? array_unique(array_filter(array_map('intval', $_POST['ddlUnitNo']))) : array();
        $selected_staff = isset($_POST['assigned_to']) && is_array($_POST['assigned_to']) ? array_unique(array_filter(array_map('intval', $_POST['assigned_to']))) : array();

        if (!empty($selected_units) && !$floor_id) {
            $activity_error = 'Please select a subdivision before selecting units.';
        }

        if (!$activity_error && !empty($selected_units)) {
            $valid_units = array();
            $unit_result = mysql_query("SELECT uid FROM tbl_add_unit WHERE building_floor_id = '" . $floor_id . "' AND uid IN (" . implode(',', $selected_units) . ")", $link);
            while ($unit_row = mysql_fetch_assoc($unit_result)) {
                $valid_units[] = (int)$unit_row['uid'];
            }
            if (count($valid_units) !== count($selected_units)) {
                $activity_error = 'One or more selected units do not belong to the selected subdivision.';
            }
            $selected_units = $valid_units;
        }

        if (!$activity_error && !empty($selected_staff)) {
            $valid_staff = array();
            $staff_result = mysql_query("SELECT eid FROM tbl_add_employee WHERE eid IN (" . implode(',', $selected_staff) . ")", $link);
            while ($staff_row = mysql_fetch_assoc($staff_result)) {
                $valid_staff[] = (int)$staff_row['eid'];
            }
            if (count($valid_staff) !== count($selected_staff)) {
                $activity_error = 'One or more selected staff members are invalid.';
            }
            $selected_staff = $valid_staff;
        }

        if (!$activity_error) {
            $escape = function ($value) use ($link) {
                return mysql_real_escape_string(trim((string)$value), $link);
            };
            $activity_name = $escape(isset($_POST['txtchecklistname']) ? $_POST['txtchecklistname'] : '');
            $company = $escape(isset($_POST['txtchecklisthistory_company']) ? $_POST['txtchecklisthistory_company'] : '');
            $history_date = $escape(isset($_POST['historydate']) && $_POST['historydate'] !== '' ? date('Y-m-d', strtotime($_POST['historydate'])) : date('Y-m-d'));
            $date_literal = function ($name) use ($link) {
                $value = isset($_POST[$name]) ? trim((string)$_POST[$name]) : '';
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
            $close_status = isset($_POST['close']) ? 1 : 0;

            if (!$activity_error && $activity_id) {
                $activity_exists = mysql_query("SELECT ch.checlist_his_id FROM tbl_checklist_history ch WHERE ch.checlist_his_id = '" . $activity_id . "' AND ch.checklist_forin_id = '" . $lead_id . "' AND " . $activity_scope, $link);
                if (!mysql_num_rows($activity_exists)) {
                    $activity_error = 'The activity record was not found for this lead.';
                } else {
                    $save_sql = "UPDATE tbl_checklist_history SET checklisthistory_name = '" . $activity_name . "', checklisthistory_company = '" . $company . "', histor_building = '" . $complex_id . "', history_floor = '" . $floor_id . "', history_unit = '" . $primary_unit . "', history_type = '" . $history_type . "', entity_type = '" . $entity_type . "', history_date = '" . $history_date . "', activity_record_date = " . $record_date . ", activity_date = " . $activity_date . ", activity_close_date = " . $close_date . ", history_remark = '" . $remark . "', history_status = '" . $history_status . "', lead_activity_status = '" . $close_status . "' WHERE checlist_his_id = '" . $activity_id . "'";
                    if (!mysql_query($save_sql, $link)) {
                        $activity_error = 'Unable to update the activity: ' . mysql_error($link);
                    }
                }
            } elseif (!$activity_error) {
                $save_sql = "INSERT INTO tbl_checklist_history (checklist_forin_id, checklisthistory_name, checklisthistory_company, histor_building, history_floor, history_unit, history_type, entity_type, history_date, activity_record_date, activity_date, activity_close_date, history_remark, history_status, lead_activity_status) VALUES ('" . $lead_id . "', '" . $activity_name . "', '" . $company . "', '" . $complex_id . "', '" . $floor_id . "', '" . $primary_unit . "', '" . $history_type . "', '" . $entity_type . "', '" . $history_date . "', " . $record_date . ", " . $activity_date . ", " . $close_date . ", '" . $remark . "', '" . $history_status . "', '" . $close_status . "')";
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
                                              
                                              
                                                      <a class="btn btn-success" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL; ?>booking/viewsingleleadhtml.php?id=<?php echo $ridd; ?>" data-original-title="Call Plan">View All Details</a>
                                                      <a class="btn btn-primary" href="<?php echo WEB_URL; ?>contract/contract_list.php?type=deal&amp;lead_id=<?php echo $ridd; ?>">Sales Deals</a>
                                                      <a class="btn btn-warning" href="<?php echo WEB_URL; ?>contract/contract_list.php?type=rental&amp;lead_id=<?php echo $ridd; ?>">Rental Deals</a>
                                                      <a class="btn btn-info" href="<?php echo WEB_URL; ?>contract/contract_list.php?lead_id=<?php echo $ridd; ?>">All Contracts</a>
                                                     <button type="button" class="toggleaddcallactivitybutton">
                                                          Add Activity
                                                      </button>
                                              
                                            
                                                    <?php if($rowmainlead['checklist_status']=='suspended'){ ?>
                                                      <button id="leadsuspendbutton" class="btn btn-success" type="button" data-statusval="active">
                                                        Activate
                                                    </button>
                                                   <?php }elseif($rowmainlead['checklist_status']=='active'){ ?>

                                                    <button id="leadsuspendbutton" class="btn btn-danger" type="button" data-statusval="suspended">
                                                        Suspend
                                                    </button>

                                               <?php     }


                                                    ?>
                                                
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

                                    <div class="custom-widget-cs-list">
                                        <ul class="customer-details">
                                            <li>  Name : 
                                            <label >
                                          <?php echo $rowmainlead['checklist_salutation'].' '.$rowmainlead['checklist_name']; ?>
                                        </label>
                                            </li>
                                            <li>
                                                  Status :
                                                  <label>
                                          <?php 
                                            if($rowmainlead['checklist_status']=='active'){
                                              echo '<span class="label label-success">Active</span>';
                                            }elseif($rowmainlead['checklist_status']=='suspended'){
                                              echo '<span class="label label-danger">suspended</span>';
                                            }else{
                                              echo '<span class="label label-danger">'.$rowmainlead['checklist_status'].'</span>';
                                            }

                                           ?>
                                        </label>
                                            </li>
                                            <li>
                                                 Address :
                                                 <label >
                                          <?php echo $rowmainlead['address']; ?>
                                        </label>
                                            </li>
                                            <li>
                                                 Contact Number :
                                                  <label>
                                          <?php echo $rowmainlead['checklist_contact_no']; ?>
                                        </label>
                                            </li>
                                            <li>
                                                 Alternate contact No :
                                                  <label>
                                          <?php echo $rowmainlead['checklist_alter_mobile']; ?>
                                        </label>
                                                 
                                            </li>
                                            <li>
                                                 Email :
                                                 <label>
                                          <?php echo $rowmainlead['checklist__email']; ?>
                                        </label>
                                            </li>
                                            <li>
                                                 Agent :
                                                  <label>
                                          <?php echo $rowmainlead['floor_no']; ?>
                                        </label>
                                            </li>
                                            <li>
                                                 Assigned employee :
                                                 <label>
                                          <?php echo $rowmainlead['e_name']; ?>
                                        </label>
                                                 
                                            </li>
                                            
                                        </ul>
                                        
                                        
                                        

                                  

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
    
    if ($row = mysql_fetch_assoc($result)) {
        $txtchecklistname = $row['checklisthistory_name'];
        $txtchecklisthistory_company = $row['checklisthistory_company'];
        $complex = $row['histor_building'];
        $floor = $row['history_floor'];
        $unit = $row['history_unit'];
        $history_type = $row['history_type'];
        $entity_type = $row['entity_type'];
        $history_date = $row['history_date'];
        $activity_record_date = $row['activity_record_date'];
        $activity_date = $row['activity_date'];
        $activity_close_date = $row['activity_close_date'];
        $remarkhistory = $row['history_remark'];
        $historystatus = $row['history_status'];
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

                        <div class="toggleaddcallactivity" <?php if(!isset($_GET['lid']) && !$activity_error && !$activity_saved) { ?>style="display: none;" <?php } ?>>


                         <div class="box-body acd-box-body">  
                          <div class="divforleaddethead">Add Lead Activity</div>
                          <div id="errohistoryleadmessage" data-success-message="Lead activity saved successfully." data-failure-message="Lead activity could not be saved." aria-live="polite" style="margin:14px 0;max-width:620px;"></div>
                          <form id="gatewayLeadActivityForm" action="" method="post" enctype="multipart/form-data" class="acd-form">
    <input type="hidden" name="txtleadid" value="<?php echo $_GET['id']; ?>">

    <div class="form-group">
        <label for="txtchecklistname"><span style="color:red;">*</span>Name :</label>
        <input class="form-control" type="text" name="txtchecklistname" value="<?php echo $rowmainlead['checklist_name']; ?>" readonly>
    </div>
    
    <div class="form-group">
        <label for="txtchecklisthistory_company">Company :</label>
        <input class="form-control" type="text" name="txtchecklisthistory_company" value="<?php echo htmlspecialchars($txtchecklisthistory_company); ?>">
    </div>

    <div class="form-group">
        <label for="complex">Complex:</label>
        <select name="complex" id="complex" class="form-control">
            <option value="">--Select Complex--</option>
            <?php 
                $complex_condition = !empty($_SESSION['building_ids'])
                    ? " WHERE bldid IN (" . implode(',', array_map('intval', $_SESSION['building_ids'])) . ")"
                    : '';
                $result_complex = mysql_query("SELECT bldid, name FROM tbl_add_building_info" . $complex_condition . " ORDER BY name ASC", $link);
                while ($row_complex = mysql_fetch_array($result_complex)) {
                    $selected = ($complex == $row_complex['bldid']) ? 'selected' : '';
                    echo '<option value="' . $row_complex['bldid'] . '" ' . $selected . '>' . $row_complex['name'] . '</option>';
                }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="ddlFloorNo">Subdivision:</label>
        <select name="ddlFloorNo" id="ddlFloorNo" class="form-control">
            <option value="">--Select Subdivision--</option>
        </select>
    </div>

    <div class="form-group">
        <label for="ddlUnitNo">Units:</label>
        <select name="ddlUnitNo[]" id="ddlUnitNo" class="form-control" multiple>
            <option value="">--Select Units--</option>
            <?php 
                if (!empty($properties)) {
                    $result_unit = mysql_query("SELECT uid, unit_no FROM tbl_add_unit WHERE uid IN (" . implode(',', array_map('intval', $properties)) . ") ORDER BY unit_no ASC", $link);
                    while ($row_unit = mysql_fetch_array($result_unit)) {
                        $selected = (in_array($row_unit['uid'], $properties)) ? 'selected' : '';
                        echo '<option value="' . $row_unit['uid'] . '" ' . $selected . '>' . $row_unit['unit_no'] . '</option>';
                    }
                }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="assigned_to">Assigned To Staff:</label>
        <select name="assigned_to[]" id="assigned_to" class="form-control" multiple>
            <?php 
                $result_employee = mysql_query("SELECT eid, e_name FROM tbl_add_employee ORDER BY e_name ASC", $link);
                while ($row_employee = mysql_fetch_array($result_employee)) {
                    $selected = (in_array($row_employee['eid'], $assigned_to)) ? 'selected' : '';
                    echo '<option value="' . $row_employee['eid'] . '" ' . $selected . '>' . $row_employee['e_name'] . '</option>';
                }
            ?>
        </select>
    </div>

    <div class="form-group"> 
        <label for="txtFBuilding"><span style="color:red;">*</span>Type :</label>
        <select class="form-control" name="historytypes">
            <option value="">-- Choose Type --</option>
            <option value="rental" <?php if($history_type == 'rental'){ echo 'selected'; } ?>>Rental</option>
            <option value="deal" <?php if($history_type == 'deal'){ echo 'selected'; } ?>>Deal</option>
        </select>
    </div>
    <div class="form-group"> 
        <label for="entity_type"><span style="color:red;">*</span>Entity Type:</label>
        <select class="form-control" name="entity_type">
            <option value="">-- Choose Type --</option>
            <option value="call" <?php if($entity_type == 'call'){ echo 'selected'; } ?>>Call</option>
            <option value="meeting" <?php if($entity_type == 'meeting'){ echo 'selected'; } ?>>Meeting</option>
            <option value="site_visit" <?php if($entity_type == 'site_visit'){ echo 'selected'; } ?>>Site Visit</option>
        </select>
    </div>

    <div class="form-group">
        <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
        <input id="historydate5" class="form-control" type="text" name="historydate" value="<?php echo $history_date; ?>">
    </div>

    <div class="form-group">
        <label for="activity_record_date">Activity Record (Date Time):</label>
        <input class="form-control" type="datetime-local" name="activity_record_date" value="<?php echo $activity_record_date; ?>">
    </div>

    <div class="form-group">
        <label for="activity_date">Activity (Date Time):</label>
        <input class="form-control" type="datetime-local" name="activity_date" value="<?php echo $activity_date; ?>">
    </div>

    <div class="form-group">
        <label for="remarkhistory">Remarks:</label>
        <textarea class="form-control" name="remarkhistory" id="remarkhistory" rows="5" style="width:100%; min-height:140px;"><?php echo htmlspecialchars($remarkhistory); ?></textarea>
    </div>

    <div class="form-group">
        <label for="activity_close_date">Activity Close Date and Time:</label>
        <input class="form-control" type="datetime-local" name="activity_close_date" value="<?php echo $activity_close_date; ?>">
    </div>

    <div class="form-group">
        <label for="historystatus"><span style="color:red;">*</span>Status :</label>
        <select name="historystatus" class="form-control">
            <option value="active" <?php if($historystatus == 'active') { echo 'selected'; } ?>>Active</option>
            <option value="close" <?php if($historystatus == 'close') { echo 'selected'; } ?>>Close</option>
            <option value="suspended" <?php if($historystatus == 'suspended') { echo 'selected'; } ?>>Suspended</option>
            <option value="confirmed" <?php if($historystatus == 'confirmed') { echo 'selected'; } ?>>Confirmed</option>
            <option value="dropped" <?php if($historystatus == 'dropped') { echo 'selected'; } ?>>Dropped</option>
        </select>
    </div>

    <div class="form-group">
        <label for="close">Close:</label>
        <input type="checkbox" style="width:20px; height:20px;" name="close" value="1" <?php if($close_status) { echo 'checked'; } ?>>
    </div>

   <div class="col-lg-12 py-4" style="display:flex; align-ites:center; justify-content:center;">
        <input type="submit" name="submitaddhistory" class="table-form-save-btn" value="<?php echo $is_editing ? 'Update' : 'Add'; ?>"/>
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
    <div class="row">
  <div class="col-xs-12">

    <div class="box box-info" style="padding:0;box-shadow:none;">

      <div class="box-header">
        
      </div>
      <!-- /.box-header -->
      <div class="box-body dt-none " style="padding:0;box-shadow:none;">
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
if ($result && !mysql_num_rows($result)) {
    echo '<p class="text-muted">No follow-up activities recorded for this lead.</p>';
}

$slno = 1; 
while ($row = mysql_fetch_array($result)) {
    $checklist_history_id = $row['checlist_his_id'];
?>
    <div class="card mb-3 complex-card">
        <div class="card-header" style="display:none">
            <strong>SLNO: <?php echo $slno++; ?></strong>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 complex-dt">
                    <h5>Activity Type :</h5>
                    <p style="color:#2fd82f;font-weight:600;"><?php echo $row['history_type']; ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Entity Type :</h5>
                    <p><?php echo ucwords(str_replace('_', ' ', $row['entity_type'])); ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Created Date and Time :</h5>
                    <p style="color:#1da09d;font-weight:600;"><?php echo $row['activity_record_date']; ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Activity Date and Time :</h5>
                    <p style="color:#00afff;font-weight:600;"><?php echo $row['activity_date']; ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Activity Close Date and Time :</h5>
                    <p style="color:red;font-weight:600;"><?php echo $row['activity_close_date']; ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Assigned To :</h5>
                    <p><?php echo $row['assigned_to']; ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Complex :</h5>
                    <p><?php echo $row['properties']; ?></p>
                </div>
                <div class="col-md-6 complex-dt">
                    <h5>Status :</h5>
                    <p style="color:#ffbc26;font-weight:600;"><?php echo $row['history_status']; ?></p>
                </div>
                <div class="col-md-12 complex-dt">
                    <h5>Notes :</h5>
                    <p><?php echo nl2br(htmlspecialchars((string)$row['history_remark'], ENT_QUOTES, 'UTF-8')); ?></p>
                </div>
            </div>
            
        </div>
    </div>
    <p><a class="btn btn-primary btn-sm" href="<?php echo WEB_URL; ?>booking/view_detailed_checklist_lead_activity.php?id=<?php echo (int)$ridd; ?>&amp;lid=<?php echo (int)$checklist_history_id; ?>">Edit Activity</a></p>
    <hr/>
<?php } ?>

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

        if (!$('#historydate5').val()) {
          $('#historydate5').val('<?= date('Y-m-d') ?>');
        }

        var selectedActivityUnits = <?php echo json_encode(array_values(array_map('intval', $properties))); ?>;
        var initialActivityFloor = <?php echo (int)$floor; ?>;
        function loadActivityUnits(floorid, selectedUnits) {
          if (!floorid) {
            $('#ddlUnitNo').html('<option value="">--Select Units--</option>');
            $('#ddlUnitNo').multiselect('rebuild');
            return;
          }
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            data: {floorid: floorid, all: 'all'},
            success: function(data) {
              $('#ddlUnitNo').html(data);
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
            $('#ddlUnitNo').html(data);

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
document.addEventListener('DOMContentLoaded', function () {
    var feedbackMessage = <?php echo json_encode($activity_error ? $activity_error : ''); ?>;
    var feedbackClass = 'alert-danger';

    if (!feedbackMessage && new URLSearchParams(window.location.search).get('activity') === 'saved') {
        feedbackMessage = 'Lead activity saved successfully.';
        feedbackClass = 'alert-success';
    }

    if (!feedbackMessage) {
        return;
    }

    var buttons = document.querySelector('.buttoncontainerforviewleeddet');
    if (!buttons) {
        return;
    }

    var feedback = document.createElement('div');
    feedback.className = 'alert ' + feedbackClass;
    feedback.setAttribute('role', 'alert');
    feedback.style.margin = '10px 0 14px';
    feedback.style.maxWidth = '620px';
    feedback.textContent = feedbackMessage;
    buttons.parentNode.insertBefore(feedback, buttons);
});
</script>

<?php include('../footer.php'); ?>
