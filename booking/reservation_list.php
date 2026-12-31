<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
require_once __DIR__.'/record_deletion.php';
if(empty($_SESSION['gateway_record_delete_token']))$_SESSION['gateway_record_delete_token']=bin2hex(openssl_random_pseudo_bytes(32));
if(isset($_SESSION['gateway_record_delete_message'])){echo '<div class="alert alert-info">'.gw_htmlspecialchars($_SESSION['gateway_record_delete_message'],ENT_QUOTES,'UTF-8').'</div>';unset($_SESSION['gateway_record_delete_message']);}

if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division Settings'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_floor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division Settings'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['add_msg'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_msg'];
}
if(isset($_GET['m']) && $_GET['m'] == 'cancel'){
  $addinfo = 'block';
  $msg = 'Reservation cancelled successfully.';
}
if(isset($_GET['m']) && $_GET['m'] == 'locked'){
  $delinfo = 'block';
  $msg = 'This reservation is expired, completed, or cancelled and can no longer be edited or converted.';
}
if(isset($_GET['m']) && $_GET['m'] == 'cancel_error'){
  $delinfo = 'block';
  $msg = 'Reservation cancellation could not be completed. It may already be closed or converted.';
}

$reservation_filter_value = '';
$reservation_status_options = array('active' => 'Active', 'expired' => 'Expired', 'completed' => 'Completed', 'cancel' => 'Cancel');
$reservation_status_filter = isset($_GET['reservation_status']) && is_string($_GET['reservation_status'])
    ? strtolower(gw_trim($_GET['reservation_status'])) : '';
if (!isset($reservation_status_options[$reservation_status_filter])) {
    $reservation_status_filter = '';
}
if (isset($_GET['reservation_type'])) {
    $reservation_type_value = strtolower(gw_trim($_GET['reservation_type']));
    if (gw_in_array($reservation_type_value, ['rent', 'rental'])) {
        $reservation_filter_value = 'Rental';
    } elseif (gw_in_array($reservation_type_value, ['sale', 'sales', 'deal'])) {
        $reservation_filter_value = 'Sales';
    }
}
?>
<!-- Content Header (Page header) -->
<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}

.dash-inp-bx input{
    border-radius: unset !important;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #222;
}
.dash-inp-bx span{
    background:#ff !important;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
}

  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
  .gj_str_ins_para{
      color:#ccc !important;
      
  }
  .dwnld-btn{
      padding:7px 20px;
      border-radius:10px;
      color:blue;
      background:#fff;
      text-decoration:none;
  }
  div.dt-buttons {
    position: relative;
    float: left;
    /*margin: 20px 0;*/
    margin-top:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 10px 0;
    /*margin-top:50px;*/
}
.dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}

.dt-none .dataTables_info{
   color:#222 !important;
}
.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}
.dt-none .dataTables_paginate .paginate_button{
 border:1px solid #ccc !important;
 padding:0 !important;
 margin-right:13px;
}
.dt-none .pagination li a{
background: transparent !important;
 color:#222 !important;
 border-color: #2222226b !important;
}
  button.dt-button{
      background:#cb4d4d;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button.current{
      background:transparent;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 0.7em;
}
@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
    </style>


<section class="content-header">
  <h1 style="margin-left:30px;">Reservation List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam']; ?></a></li>
  <li class="active">Reservation</li>
    <li class="active">Reservation List</li>
  </ol>
   <div class="topbackplusadd"> 
        <!--<a class="btn btn-primary" data-toggle="tooltip" href="/booking/checklist.php" data-original-title="Add Reservation"><i class="fa fa-plus"></i></a> -->
        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i>
        </a> 
    </div>
  
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_floor_information']; ?> </div>
      <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>

    <div class="box box-info margin-top-50">
        <div class="row" style="margin:0 0 15px;">
            <div class="form-group" style="width:24%; min-width: 220px; margin-right:10px; margin-bottom:0;">
                <label for="buildingDropdown">Select Building</label>
                <select name="buildingDropdown" id="buildingDropdown" class="form-control" onchange="applyReservationFilters()">
                    <option value="">-- All Buildings --</option>
                    <?php
                    if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {
                        $building_ids = $_SESSION['building_ids'];
                        $buildings = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                                  WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                                  ORDER BY b.bldid ASC", $link);
                        while ($building = mysql_fetch_array($buildings)) { ?>
                            <option value="<?php echo $building['bldid']; ?>" 
                                    <?php echo (isset($_GET['building_id']) && gw_eq($_GET['building_id'] , $building['bldid'])) ? 'selected' : ''; ?>>
                                <?php echo $building['name']; ?>
                            </option>
                        <?php } 
                    } else {
                        echo '<option value="">No buildings available</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group" style="width:24%; min-width: 220px; margin-bottom:0;">
                <label for="reservationTypeFilter">Filter by Type</label>
                <select name="reservationTypeFilter" id="reservationTypeFilter" class="form-control" onchange="applyReservationFilters()">
                    <option value="">-- All Types --</option>
                    <option value="Rental" <?php echo ($reservation_filter_value === 'Rental') ? 'selected' : ''; ?>>Rental</option>
                    <option value="Sales" <?php echo ($reservation_filter_value === 'Sales') ? 'selected' : ''; ?>>Sales</option>
                </select>
            </div>
            <div class="form-group" style="width:24%; min-width:220px; margin-bottom:0;">
                <label for="reservationStatusFilter">Filter by Status</label>
                <select id="reservationStatusFilter" name="reservationStatusFilter" class="form-control" onchange="applyReservationFilters()">
                    <option value="">All</option>
                    <?php foreach ($reservation_status_options as $status_value => $status_label) { ?>
                        <option value="<?php echo $status_value; ?>" <?php echo $reservation_status_filter === $status_value ? 'selected' : ''; ?>><?php echo $status_label; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

      <div class="box-header">
        <h3 class="box-title">Reservation List</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none  ">
<table class="table sakotable table-bordered table-striped" style="border:0 !important;border:1px solid #cccccc2e !important;">
    <thead>
        <tr>
            <th>Reservation No</th>
            <th>Lead ID</th>
            <th>Name</th>
            <th>Company</th>
            <th>Added On</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Unit No</th>
            <th>Rental Amount</th>
            <th>Status</th>
            <th>Remarks</th>
            <th class="all">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
require_once dirname(__DIR__) . '/gw_staff_access.php'; 
$user_id = gw_crm_user_id($link); // staff see their developer's reservations
$reservation_type_filter = '';
$has_reservation_type_filter = false;
if (isset($_GET['reservation_type'])) {
    $reservation_type = strtolower(gw_trim($_GET['reservation_type']));
    if (gw_in_array($reservation_type, array('rent', 'rental'), true)) {
        $reservation_type_filter = "rental";
        $has_reservation_type_filter = true;
    } elseif (gw_in_array($reservation_type, array('sale', 'sales', 'deal'), true)) {
        $reservation_type_filter = "deal";
        $has_reservation_type_filter = true;
    }
}

$reservation_query = "
    SELECT * 
    FROM reservation 
    WHERE user_id = " . $user_id;

if (isset($_GET['lid']) && gw_is_numeric($_GET['lid'])) {
    $lid = intval($_GET['lid']); 
    $reservation_query .= " AND lead_id = " . $lid;
}
if (isset($_GET['building_id']) && gw_is_numeric($_GET['building_id'])) {
    $building_id = intval($_GET['building_id']);
    $reservation_query .= " AND complex = " . $building_id;
}
if ($has_reservation_type_filter) {
    $reservation_query .= " AND reservation_type IN ('" . $reservation_type_filter . "','" . ($reservation_type_filter === 'rental' ? 'rent' : 'sale') . "')";
}
$reservation_query .= " ORDER BY reserve_id DESC";

$result = mysql_query($reservation_query, $link);        
while ($row = mysql_fetch_array($result)) {
            $reserve_id = $row['reserve_id'];
            $lead_id = $row['lead_id'];

            $deal_link = '';
            $link_text = '';
            $deal_exists = false;

            $query_checklist = "SELECT call_checklist_id, added_date, direct_lead FROM tbl_call_checklist WHERE reservation_id = $reserve_id";
            $result_checklist = mysql_query($query_checklist);
            if ($row_checklist = mysql_fetch_array($result_checklist)) {
                $deal_exists = true;
                $deal_id = $row_checklist['call_checklist_id'];
                $year = gw_date('Y', gw_strtotime($row_checklist['added_date']));
                $prefix = (gw_num($row_checklist['direct_lead']) == 1) ? 'DL' : 'LD';
                $modified_id = $prefix . $year . '/' . $deal_id;
                $deal_link = WEB_URL . 'booking/checklist.php?srh_show_type=Deal&dlid=' . $deal_id;
                $link_text = 'View Deal (' . $modified_id . ')';
            } else {
                $deal_link = WEB_URL . 'booking/add_deal.php?reserve_no=' . $reserve_id . '&lead_id=' . $lead_id;
                $link_text = 'Convert to Deal';
            }

            // The legacy table stores only active/cancelled.  Expired and
            // completed are lifecycle states derived from the end date and
            // converted deal, so historical records do not need rewriting.
            $today = gw_date('Y-m-d');
            $is_cancelled = strtolower((string)$row['status']) === 'cancelled';
            $is_expired = !$is_cancelled && !$deal_exists && !empty($row['history_to_date']) && gw_rel($row['history_to_date'] , '<',  $today);
            $is_completed = !$is_cancelled && $deal_exists;
            $can_edit_or_convert = !$is_cancelled && !$is_completed && !$is_expired;
            if ($is_cancelled) {
                $display_status = 'Cancel';
            } elseif ($is_completed) {
                $display_status = 'Completed';
            } elseif ($is_expired) {
                $display_status = 'Expired';
            } else {
                $display_status = 'Active';
            }
            if ($reservation_status_filter !== '' && strtolower($display_status) !== $reservation_status_filter) {
                continue;
            }
            $status_class = $is_expired || $is_cancelled ? 'label-danger' : ($is_completed ? 'label-primary' : 'label-success');
            $days_to_expire = null;
            if ($can_edit_or_convert && !empty($row['history_to_date']) && $row['history_to_date'] !== '0000-00-00' && gw_strtotime($row['history_to_date']) !== false) {
                $expiry_date = new DateTime($row['history_to_date']);
                $days_to_expire = gw_max(0, (int)(new DateTime($today))->diff($expiry_date)->format('%r%a'));
            }
            ?>
            <tr>
                <td><?php echo $row['reservation_no']; ?></td>
                <td><?php


$year = gw_date('Y', gw_strtotime($row['historydate']));
$prefix = (gw_num($row['direct_lead']) == 1) ? 'DL' : 'LD';

$modified_leadID = $prefix . $year . '/' . $row['lead_id'];

echo $modified_leadID; 
?></td>
                <td><?php echo $row['txtchecklistname']; ?></td>
                <td><?php echo $row['txtchecklisthistory_company']; ?></td>
                <td><?php echo $row['added_on']; ?></td>
                <td><?php echo $row['historydate']; ?></td>
                <td><?php echo $row['history_to_date']; ?></td>
                <td style="white-space:nowrap;"><?php
                    $gw_unit_no = '';
                    if ((int)$row['ddlUnitNo'] > 0) {
                        $gw_unit_res = mysql_query("SELECT unit_no FROM tbl_add_unit WHERE uid = " . (int)$row['ddlUnitNo'] . " LIMIT 1", $link);
                        if ($gw_unit_res && ($gw_unit_row = mysql_fetch_assoc($gw_unit_res))) {
                            $gw_unit_no = (string)$gw_unit_row['unit_no'];
                        }
                    }
                    echo $gw_unit_no !== '' ? gw_htmlspecialchars($gw_unit_no, ENT_QUOTES, 'UTF-8') : '-';
                ?></td>
                <td style="text-align:right;white-space:nowrap;"><?php echo (isset($row['rental_amount']) && $row['rental_amount'] !== null && $row['rental_amount'] !== '') ? gw_number_format((float)$row['rental_amount'], 2) : '-'; ?></td>
                <td>
                    <span class="label <?php echo $status_class; ?>"><?php echo $display_status; ?></span>
                    <?php if ($days_to_expire !== null) { ?>
                        <br><small><b>Days to Expire:</b> <?php echo $days_to_expire; ?></small>
                    <?php } ?>
                </td>
                <td><?php echo gw_htmlspecialchars((string)$row['remarkhistory'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td >
                    <div style="display:flex;flex-wrap:wrap;gap:4px;">
<?php /* Delete Reservation removed from the reservations list on request (2026-12-14). Backend: booking/record_deletion.php */ ?>
                        <?php if ($can_edit_or_convert) { ?>
                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL . 'booking/add_reservation.php?reserve_no=' . $row['reserve_id'] . '&lead_id=' . $row['lead_id']; ?>" data-original-title="Edit Reservation">Edit</a>
                        <?php } else { ?>
                            <button type="button" class="btn btn-success disabled" disabled="disabled" title="Expired, completed, or cancelled reservations cannot be edited">Edit</button>
                        <?php } ?>

                        <?php if (!$is_cancelled && !$is_completed) { ?>
                            <button type="button" class="btn btn-danger" onclick="cancelReservation(<?php echo (int)$row['reserve_id']; ?>, this);" data-toggle="tooltip" data-original-title="Cancel Reservation">Cancel</button>
                        <?php } ?>

                        <?php if ($deal_exists) { ?>
                            <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo $deal_link; ?>" data-original-title="<?php echo $link_text; ?>"><?php echo $link_text; ?></a>
                        <?php } elseif ($can_edit_or_convert) { ?>
                            <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo $deal_link; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                        <?php } else { ?>
                            <button type="button" class="btn btn-warning disabled" disabled="disabled" title="Expired, completed, or cancelled reservations cannot be converted">Convert to Deal</button>
                        <?php } ?>
                    </div>
                   
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
                      </div>
                    </div>
                  </div>
          
                </div>
                <!-- /.modal-content -->
              </div>
            </div>
            </td>
            </tr>
            <?php  mysql_close($link); ?>
          </tbody>
         
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<div id="gwCancelModal" class="gw-cm-overlay" role="dialog" aria-modal="true" aria-labelledby="gwCancelTitle">
  <form id="gwCancelForm" class="gw-cm-box" method="post" action="<?php echo WEB_URL; ?>booking/cancel_reservation.php">
    <div class="gw-cm-head">
      <span class="gw-cm-icon"><i class="fa fa-ban"></i></span>
      <div>
        <div id="gwCancelTitle" class="gw-cm-title">Cancel Reservation</div>
        <div class="gw-cm-sub"><span id="gwCancelRef"></span><span id="gwCancelName"></span></div>
      </div>
      <button type="button" class="gw-cm-x" onclick="gwCloseCancelModal()" aria-label="Close">&times;</button>
    </div>
    <div class="gw-cm-body">
      <p class="gw-cm-note">This reservation will be marked as cancelled and its unit released. This cannot be undone.</p>
      <label for="gwCancelReason" class="gw-cm-label">Cancellation reason <span style="color:#d9363e">*</span></label>
      <textarea id="gwCancelReason" name="reason" rows="4" maxlength="500" placeholder="e.g. Customer changed plans"></textarea>
      <div id="gwCancelErr" class="gw-cm-err">Please enter a cancellation reason.</div>
      <input type="hidden" name="reserve_id" id="gwCancelId" value="">
    </div>
    <div class="gw-cm-foot">
      <button type="button" class="gw-cm-btn gw-cm-btn-light" onclick="gwCloseCancelModal()">Keep Reservation</button>
      <button type="submit" id="gwCancelSubmit" class="gw-cm-btn gw-cm-btn-danger">Cancel Reservation</button>
    </div>
  </form>
</div>
<style>
.gw-cm-overlay{display:none;position:fixed;inset:0;z-index:10050;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:16px}
.gw-cm-box{background:#fff;border-radius:12px;width:100%;max-width:460px;box-shadow:0 20px 50px rgba(0,0,0,.3);overflow:hidden;font-family:inherit;animation:gwCmIn .15s ease-out}
@keyframes gwCmIn{from{transform:translateY(-10px);opacity:0}to{transform:none;opacity:1}}
.gw-cm-head{display:flex;align-items:center;gap:12px;padding:18px 20px;border-bottom:1px solid #eef0f4}
.gw-cm-icon{width:40px;height:40px;border-radius:50%;background:#fdecec;color:#d9363e;display:flex;align-items:center;justify-content:center;font-size:18px;flex:0 0 40px}
.gw-cm-title{font-size:17px;font-weight:700;color:#1e2a4a;line-height:1.2}
.gw-cm-sub{font-size:12.5px;color:#6b7280;margin-top:3px}
.gw-cm-sub span+span:not(:empty):before{content:" \2022  "}
.gw-cm-x{margin-left:auto;background:none!important;border:0!important;font-size:26px!important;line-height:1!important;color:#9ca3af!important;cursor:pointer;padding:0 4px!important;height:auto!important;box-shadow:none!important}
.gw-cm-x:hover{color:#1e2a4a!important}
.gw-cm-body{padding:18px 20px 6px}
.gw-cm-note{margin:0 0 14px;font-size:13px;color:#4b5563;background:#fff8e6;border:1px solid #fde7b0;border-radius:8px;padding:9px 12px}
.gw-cm-label{display:block;font-size:13px;font-weight:600;color:#1e2a4a;margin-bottom:6px}
#gwCancelReason{width:100%;border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;font-size:14px;resize:vertical;min-height:96px;outline:none;transition:border-color .15s,box-shadow .15s}
#gwCancelReason:focus{border-color:#1e2a4a;box-shadow:0 0 0 3px rgba(30,42,74,.12)}
#gwCancelReason.gw-cm-invalid{border-color:#d9363e;box-shadow:0 0 0 3px rgba(217,54,62,.12)}
.gw-cm-err{display:none;color:#d9363e;font-size:12.5px;margin-top:6px}
.gw-cm-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px 18px}
.gw-cm-btn{height:38px!important;line-height:normal!important;padding:0 18px!important;border-radius:8px!important;font-size:13.5px!important;font-weight:600!important;cursor:pointer;border:1px solid transparent!important;width:auto!important}
.gw-cm-btn-light{background:#fff!important;color:#374151!important;border-color:#d1d5db!important}
.gw-cm-btn-light:hover{background:#f3f4f6!important}
.gw-cm-btn-danger{background:#d9363e!important;color:#fff!important}
.gw-cm-btn-danger:hover{background:#b92d34!important}
.gw-cm-btn-danger:disabled{opacity:.7;cursor:wait}
@media (max-width:480px){.gw-cm-foot{flex-direction:column-reverse}.gw-cm-btn{width:100%!important}}
</style>
<script type="text/javascript">
function cancelReservation(reservationId, btn) {
    var m = document.getElementById('gwCancelModal');
    var row = btn ? $(btn).closest('tr') : $();
    $('#gwCancelRef').text(row.length ? $.trim(row.children('td').eq(0).text()) : '');
    $('#gwCancelName').text(row.length ? $.trim(row.children('td').eq(2).text()) : '');
    $('#gwCancelId').val(reservationId);
    $('#gwCancelReason').val('').removeClass('gw-cm-invalid');
    $('#gwCancelErr').hide();
    $('#gwCancelSubmit').prop('disabled', false).text('Cancel Reservation');
    m.style.display = 'flex';
    setTimeout(function(){ $('#gwCancelReason').focus(); }, 50);
}
function gwCloseCancelModal() { document.getElementById('gwCancelModal').style.display = 'none'; }
$(function(){
    $('#gwCancelModal').on('mousedown', function(e){ if (e.target === this) gwCloseCancelModal(); });
    $(document).on('keydown', function(e){ if (e.key === 'Escape' && $('#gwCancelModal').is(':visible')) gwCloseCancelModal(); });
    $('#gwCancelReason').on('input', function(){ if ($.trim(this.value)) { $(this).removeClass('gw-cm-invalid'); $('#gwCancelErr').hide(); } });
    $('#gwCancelForm').on('submit', function(e){
        var reason = $.trim($('#gwCancelReason').val());
        if (!reason) { e.preventDefault(); $('#gwCancelReason').addClass('gw-cm-invalid').focus(); $('#gwCancelErr').show(); return; }
        $('#gwCancelReason').val(reason);
        $('#gwCancelSubmit').prop('disabled', true).text('Cancelling...');
    });
});
function deleteUnitType(Id){
    var iAnswer = confirm("Are you sure you want to delete this Unit Type ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>unit_types/unittypelist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});
</script>
<script type="text/javascript">
    function applyReservationFilters() {
        var buildingId = document.getElementById('buildingDropdown').value;
        var reservationType = document.getElementById('reservationTypeFilter').value;
        var reservationStatus = document.getElementById('reservationStatusFilter').value;
        var targetUrl = new URL(window.location.origin + window.location.pathname);
        var query = new URLSearchParams(window.location.search);

        if (buildingId) {
            query.set('building_id', buildingId);
        } else {
            query.delete('building_id');
        }

        if (reservationType) {
            query.set('reservation_type', reservationType);
        } else {
            query.delete('reservation_type');
        }

        if (reservationStatus) {
            query.set('reservation_status', reservationStatus);
        } else {
            query.delete('reservation_status');
            query.delete('status');
            query.delete('reservationStatusFilter');
            query.delete('reservation_id');
            query.delete('id');
            query.delete('page');
        }

        targetUrl.search = query.toString();
        window.location.href = targetUrl.toString();
    }
</script>

<?php include('../footer.php'); ?>
