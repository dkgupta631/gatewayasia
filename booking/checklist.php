<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');

}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
/* Lead activity count per lead (2026-12-15), same scope as the Activity List on
 * view_detailed_checklist_lead_activity.php: activity rows (call / meeting / site_visit) that are not contract bookings.
 * All counts are loaded with one grouped query the first time it is called. */
if (!function_exists('gateway_lead_activity_count')) {
function gateway_lead_activity_count($leadId, $link) {
    static $counts = null;
    if ($counts === null) {
        $counts = array();
        $result = mysql_query("SELECT ch.checklist_forin_id AS lead_id, COUNT(*) AS total FROM tbl_checklist_history ch
            WHERE ch.entity_type IS NOT NULL AND ch.entity_type <> ''
              AND NOT EXISTS (SELECT 1 FROM tbl_contract c WHERE c.contract_booking_id = ch.checlist_his_id)
            GROUP BY ch.checklist_forin_id", $link);
        while ($result && ($r = mysql_fetch_assoc($result))) $counts[(int)$r['lead_id']] = (int)$r['total'];
    }
    $leadId = (int)$leadId;
    return isset($counts[$leadId]) ? $counts[$leadId] : 0;
}
}
require_once __DIR__.'/lead_referral.php';
require_once __DIR__.'/record_deletion.php';
if(empty($_SESSION['gateway_record_delete_token']))$_SESSION['gateway_record_delete_token']=bin2hex(openssl_random_pseudo_bytes(32));
if(isset($_SESSION['gateway_record_delete_message'])){echo '<div class="alert alert-'.(!empty($_SESSION['gateway_record_delete_status']) && $_SESSION['gateway_record_delete_status']==='success'?'success':'danger').'">'.gw_htmlspecialchars($_SESSION['gateway_record_delete_message'],ENT_QUOTES,'UTF-8').'</div>';unset($_SESSION['gateway_record_delete_message'],$_SESSION['gateway_record_delete_status']);}

// Keep this listing deployable without an additional utility file.
if (!function_exists('gateway_contract_listing_cells')) {
function gateway_contract_listing_cells($contract, $client, $contact, $complex, $floor, $unit, $fallbackType = '') {
    $contract = is_array($contract) ? $contract : array();
    $escape = function($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
    $hasContract = !empty($contract['contract_id']);
    $type = !empty($contract['contract_type']) ? $contract['contract_type'] : $fallbackType;
    $reference = !empty($contract['contreact_ref_no']) ? gw_trim($contract['contreact_ref_no']) : '';
    if ($hasContract) {
        $prefix = strtolower($type) === 'deal' ? 'SCON' : 'RCON';
        $reference = $reference === '' ? $prefix . '/' . gw_date('Y') . '/' . str_pad((int)$contract['contract_id'], 3, '0', STR_PAD_LEFT) : preg_replace('/^CON\//i', $prefix . '/', $reference);
    }
    $relationship = $hasContract ? '<span class="label '.(!empty($contract['master_contract_id']) ? 'label-info' : 'label-primary').'">'.(!empty($contract['master_contract_id']) ? 'SUB CONTRACT' : 'MASTER CONTRACT').'</span>' : '---';
    $end = !empty($contract['contract_check_out']) ? gw_strtotime($contract['contract_check_out']) : false;
    $days = $end ? (string)gw_max(0, (int)((gw_num($end) - gw_strtotime(gw_date('Y-m-d'))) / 86400)) : '---';
    $status = 'Draft'; $statusClass = 'label-default';
    if ($hasContract) {
        if (isset($contract['contract_extension']) && (int)$contract['contract_extension'] === 2) { $status = 'Terminated'; $statusClass = 'label-danger'; }
        elseif (isset($contract['c_status']) && (int)$contract['c_status'] === 3) { $status = 'Closed'; $statusClass = 'label-danger'; }
        elseif (isset($contract['c_status']) && (int)$contract['c_status'] === 2) { $status = 'Ended'; $statusClass = 'label-default'; }
        elseif (isset($contract['c_status']) && (int)$contract['c_status'] === 1) {
            $status = $end && gw_num($end) < gw_strtotime(gw_date('Y-m-d')) ? 'Expired' : 'Active';
            $statusClass = $status === 'Expired' ? 'label-danger' : 'label-success';
        }
    }
    $statusBadge = '<span class="label '.$statusClass.'">'.$status.'</span>';
    $locations = array();
    foreach (array($complex, $floor, $unit) as $location) { $locations[] = gw_trim((string)$location) !== '' ? $location : '---'; }
    return '<td>'.$escape($reference !== '' ? $reference : '------').'<br>'.$statusBadge.'<br><small><b>Type:</b> '.$escape($type !== '' ? $type : '---').'</small><br><small><b>Days to Expire:</b> '.$days.'</small></td>'.
        '<td>'.$relationship.'</td>'.
        '<td>'.$escape(gw_trim((string)$client) !== '' ? $client : '---').'</td>'.
        '<td>'.$escape(gw_trim((string)$contact) !== '' ? $contact : '---').'</td>'.
        '<td>'.$escape(gw_implode(' / ', $locations)).'</td>';
}
}
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
echo '<!-- gateway-checklist-history-v2-20261006 -->';
//echo "<pre>";print_r($_SESSION); die;
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){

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

// Resolve a selected deal before choosing its contract list or booking workflow.
$selected_deal_mixed_types=false;
if (isset($_GET['dlid']) && ctype_digit((string)$_GET['dlid']) && (int)$_GET['dlid'] > 0 && !$_POST) {
    $selected_deal_result = mysql_query("SELECT selected_deal.deal_type, (SELECT GROUP_CONCAT(DISTINCT typed_contract.contract_type ORDER BY typed_contract.contract_type) FROM tbl_contract typed_contract JOIN tbl_checklist_history typed_history ON typed_history.checlist_his_id=typed_contract.contract_booking_id WHERE typed_history.checklist_forin_id=selected_deal.call_checklist_id) AS contract_types, EXISTS(SELECT 1 FROM tbl_contract selected_contract INNER JOIN tbl_checklist_history selected_history ON selected_history.checlist_his_id=selected_contract.contract_booking_id WHERE selected_history.checklist_forin_id=selected_deal.call_checklist_id) AS has_contract FROM tbl_call_checklist selected_deal WHERE selected_deal.call_checklist_id=".(int)$_GET['dlid']." AND selected_deal.direct_lead=1 AND COALESCE(selected_deal.is_delete,0)<>1 LIMIT 1", $link);
    if ($selected_deal_result && ($selected_deal = mysql_fetch_assoc($selected_deal_result))) {
        if (!isset($_GET['type']) || gw_trim((string)$_GET['type']) === '') {
            $selected_contract_types=gw_array_values(gw_array_intersect(gw_explode(',',(string)$selected_deal['contract_types']),array('rental','deal')));
            $selected_deal_mixed_types=gw_count($selected_contract_types)>1;
            $_GET['type'] = $selected_deal_mixed_types ? '' : (gw_count($selected_contract_types)===1 ? $selected_contract_types[0] : (gw_in_array(strtolower((string)$selected_deal['deal_type']), array('rental','rent'), true) ? 'rental' : 'deal'));
        }
        if (!isset($_GET['con_sts']) && !(int)$selected_deal['has_contract']) {
            $_GET['con_sts'] = 'Generate';
        }
    }
}

$deal_list_type = $selected_deal_mixed_types ? '' : (isset($_GET['type']) && strtolower(gw_trim($_GET['type'])) === 'rental' ? 'rental' : 'deal');
$srh_show_type = '';
if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") {
  $srh_show_type = "Deal";
}

// Generated contracts use one listing across CRM and reservation entry points.
// Preserve the legacy pre-contract and adjustment workflows on this page.
$legacy_contract_status=isset($_GET['con_sts']) ? $_GET['con_sts'] : 'Active';
if ($srh_show_type==='Deal' && !$_POST && !isset($_GET['id']) && !isset($_GET['v_id']) &&
    gw_in_array($legacy_contract_status,array('Active','Expired','Terminated','Closed'),true)) {
    $contract_filters=array('type'=>$deal_list_type,'status'=>strtolower($legacy_contract_status));
    foreach(array('lead_id'=>'lead_id','dlid'=>'deal_id','srh_complex'=>'building_id','srh_floor'=>'sub_division_id','srh_unit'=>'unit_id') as $old=>$new) {
        if(isset($_GET[$old]) && ctype_digit((string)$_GET[$old]) && (int)$_GET[$old]>0) $contract_filters[$new]=(int)$_GET[$old];
    }
    // Real HTTP redirect (2026-12-25). header.php buffers its output, so drop
    // the half-built page instead of painting the sidebar and then jumping
    // with JavaScript (users saw that as an unexpected redirect).
    $contract_list_url = WEB_URL.'contract/contract_list.php?'.http_build_query($contract_filters);
    while (gw_num(ob_get_level()) > 0) { ob_end_clean(); }
    if (!headers_sent()) { header('Location: '.$contract_list_url, true, 302); }
    else { redirectTo($contract_list_url); }
    exit;
}

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$voidinfo = 'none';
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) || isset($_GET['v_id'])){echo '<div class="alert alert-info">Use the Delete Lead button to review this action.</div>';}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

$form_url = WEB_URL . "booking/checklist.php";

if(isset($_GET['con_sts']) && $_GET['con_sts']) {} else {
  $_GET['con_sts'] = "Active";
}

?>
<!-- Content Header (Page header) -->

<style>
    .dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}
.dt-none .dataTables_filter label{
   color:#222 !important;
   margin-bottom:10px;
}
.dt-none .dataTables_info{
   color:#222 !important;
}
.dt-none .classforfilterserach{
    position:unset ;
    display:flex;
    justify-content:center;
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
/*background: transparent !important;*/
 color:#222 !important;
 border-color: #222 !important;
}
.dt-none .dataTables_wrapper{
    overflow: unset !important;
    overflow-x: unset !important;
}

.dt-none .dataTables_wrapper{
    overflow: unset !important;
    overflow-x: unset !important;
}
.btn-primary{
    background:#5d7fd2 !important;
}
.gj-rental-actions-dropdown .dropdown-menu {
    min-width: 190px;
    z-index: 1050;
}
.gj-rental-actions-dropdown .dropdown-menu > li > .gj-rental-action-link {
    display: block;
    padding: 8px 14px;
    color: #333;
    white-space: nowrap;
}
.gj-rental-actions-dropdown .dropdown-menu > li > .gj-rental-action-link:hover {
    background: #f2f6ff;
    color: #315da8;
}
.sorting_1 .badge {
   
    width: 100%;
    margin-top: 5px;
}
.content-wrapper, .right-side {
    min-height:100% !important;
}
.gj_filt_contract_div form input, .gj_filt_contract_div form select{
    width:235px !important;
    border-radius: 4px !important;
    border: 1px solid #222 !important;
    height: 40px;
}
.gj_filt_contract_div form input:focus, .gj_filt_contract_div form select:focus{
    outline:none !important;
}
.content-header > .breadcrumb{
    right:50px;
}
.gj_filt_contract_div {
    background-color:#fff;
    box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
    padding:15px;
    width:fit-content !important;
    border-radius:10px;
}
.gj_filt_contract_div form{
    margin:0 !Important;
}

.table-cover {
    overflow-x: auto;
    overflow-y: hidden;
}

/* Custom scrollbar */
.table-cover::-webkit-scrollbar {
    height: 8px;
}

.table-cover::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.table-cover::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.table-cover::-webkit-scrollbar-thumb:hover {
    background: #555;
}


@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
</style>

<section class="content-header gj_lead_sec">
  <?php $void_info_msg = 'Void Lead successfully'; ?>
  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
    <?php $void_info_msg = 'Void Deal successfully'; ?>
    <h1><?php echo $deal_list_type === 'rental' ? 'Rentals' : 'Deals'; ?></h1>
  <?php } else { ?>
    <h1>Leads</h1>
  <?php } ?>

  <div class="gj_filt_contract_div" style="width:100%;; margin:20px 10px 0 10px;">
    <form  action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
<?php if ($srh_show_type === 'Deal') { ?><input type="hidden" name="type" value="<?php echo $deal_list_type; ?>"><?php if (!empty($_GET['lead_id'])) { ?><input type="hidden" name="lead_id" value="<?php echo (int)$_GET['lead_id']; ?>"><?php } } ?>
    <div class="row" style="display: block; margin:0 " id="filter_1">
        <div class="row" style="display: flex; flex-direction: row;">
            <div class="col" style="margin-left:15px;">
                <input placeholder="Search by name" class="form-control" type="text" id="gj_name_search" />
            </div>
            <div class="col">
                <input placeholder="Search by phone no" class="form-control" type="text" id="gj_phone_search" />
            </div>
            <div class="col" style="width:auto;">
                <button id="gj_name_phone_search" type="button" class="btn btn-primary" style="height:40px;">Search</button>
            </div>

            <!-- Keep other filters hidden for now -->
            <div class="col" style="width:150px; display: none;">
                <select id="gj_srh_history_type" name="srh_history_type" class="srh_history_type" style="width:100%;">
                    <option value="">Select Type</option>
                    <option value="rental">Rent</option>
                    <option value="deal">Deal</option>
                </select>
            </div>

            <div class="col" style="width:150px; margin-left:10px; display: none;">
                <select id="gj_srh_status" name="con_sts" class="srh_status">
                    <option value="Active" <?php echo $_GET['con_sts'] == 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Expired" <?php echo $_GET['con_sts'] == 'Expired' ? 'selected' : '' ?>>Expired</option>
                    <option value="Terminated" <?php echo $_GET['con_sts'] == 'Terminated' ? 'selected' : '' ?>>Terminated</option>
                    <option value="Closed" <?php echo $_GET['con_sts'] == 'Closed' ? 'selected' : '' ?>>Closed</option>
                    <option value="Generate" <?php echo $_GET['con_sts'] == 'Generate' ? 'selected' : '' ?>>Contract Not Generate</option>
                    <option value="Adjust" <?php echo $_GET['con_sts'] == 'Adjust' ? 'selected' : '' ?>>Adjustment Receipt</option>
                    <option value="Reserved" <?php echo $_GET['con_sts'] == 'Reserved' ? 'selected' : '' ?>>Reserved</option>
                </select>
            </div>
            
        </div>
    </div>

    <a class="btn btn-primary" onclick="filterMode()" id="btn-filter" style="display: none;">Advanced Filter</a>&nbsp;&nbsp;
    <button type="submit" class="btn btn-primary gj_srh_unit_but" style="display: none; margin-left: 45px !important;" id="filter_btn">Submit</button>
    <a href="<?php echo WEB_URL ?>booking/checklist.php?srh_show_type=Deal" style="display: none; margin-left: 5px; height: 35px" id="reset_btn" class="btn btn-primary">Reset</a>
</form>
 <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
<?php if ($srh_show_type === 'Deal') { ?><input type="hidden" name="type" value="<?php echo $deal_list_type; ?>"><?php if (!empty($_GET['lead_id'])) { ?><input type="hidden" name="lead_id" value="<?php echo (int)$_GET['lead_id']; ?>"><?php } } ?>
      
  <div class="row"  style="display: flex; margin:0 0 0 10px; gap:10px; ">
              <input type="hidden" name="srh_show_type" value="<?php echo $_GET['srh_show_type']?>">
              <input type="hidden" name="lead_id" value="<?php echo $_GET['lead_id']?>">
              <input type="hidden" name="lead_id" value="<?php echo $_GET['lead_id']?>">
              <input type="hidden" name="type" value="<?php echo $_GET['type']?>">
              <?php if (gw_num($_SESSION['login_type']) == 5): ?>
                       <div class="col">
                           <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
                               <option value="">Select Complex</option>
                               <?php
                               $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                               while($buildrow = mysql_fetch_array($buildings)){ ?>
                                   <option <?php if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'] , $buildrow['bldid'])) { echo "selected"; } ?>
                                           value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                                   <?php
                               }
                               ?>
                           </select>
                       </div>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary gj_srh_unit_but" style="display:none; padding:4px 25px; height:40px;">Submit</button>
      <a href="<?php echo WEB_URL?>booking/checklist.php?srh_show_type=Deal" style="display: none;margin-left: 5px;height: 40px"
         id="reset_btn" class="btn btn-primary">Reset</a>
              
           </div>
          
          
           
</form>

  </div>
   
 

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>

    <li><a href="<?php echo WEB_URL?>booking/checklist.php">All Leads</a></li>
    
    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
      <li class="active">Deals</li>
    <?php } else { ?>
      <li class="active">Leads</li>
    <?php } ?>
  </ol>

  <div class="topbackplusaddzzq gj_add_lead_but">
    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
      <a style="display:none" class="btn btn-primary gj_add_deal_buttz" align="right" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php'; ?>" data-original-title="Add Deal">Add Deal</a>
    <?php } else { ?>
      <a class="btn btn-primary gj_add_deal_buttz" align="right" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php'; ?>" data-original-title="Add New Lead">Add New Lead</a>
    <?php } ?>      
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
      <?php echo $_data['delete_building_information'];?> </div>

      <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo 'Void';?> !</h4>
      <?php echo $void_info_msg; ?> </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Leads</h3>
      </div>
      <!-- /.box-header -->
      

      <div  class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
          <div class="row classforfilterserach">
          <!--  <div class="col-xs-2" style="margin-bottom:1%;">-->
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
          <!--    <input placeholder="Name" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
          <!--  </div>-->
          <!--   <div class="col-xs-2" style="margin-bottom:1%;">-->
          <!--     <select name="txtagent" id="txtagent" class="form-control">-->
          <!--  <option value="">--Choose Agent--</option>-->
          <!--  <?php // -->
            //$rs = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
          //while($rows = mysql_fetch_array($rs)){?>
            <option value="<?php //echo $rows['floor_no'];?>"><?php // echo $rows['floor_no'];?></option>
            <?php //} ?>
          <!--   </select>-->
          <!--  </div>-->
          <!--   <div class="col-xs-2" style="margin-bottom:1%;">-->
          <!--    <input placeholder="Contact No" class="form-control" type="text" name="txtcontactno" id="txtcontactno">-->
          <!--  </div>-->
        </div>
       
       <style>
         .checklists a.gw-count{display:inline-block;min-width:30px;padding:3px 10px;border-radius:999px;background:#e8effa;color:#1e3a6e;font-weight:700;text-align:center;text-decoration:none}
         .checklists a.gw-count:hover{background:#1e3a6e;color:#fff}
         .checklists .gw-count-zero{display:inline-block;min-width:30px;padding:3px 10px;color:#94a3b8;text-align:center}
         .checklists a.gw-ref-link{color:#1e3a6e;font-weight:600;text-decoration:underline;text-decoration-color:#9fb3d6}
         .gw-ref-banner{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:0 0 12px;padding:10px 14px;border-radius:8px;background:#eef4ff;border:1px solid #c9d8f5;color:#1e3a6e}
       </style>
       <?php if(!empty($_GET['ref_type']) && isset($_GET['ref_id']) && ctype_digit((string)$_GET['ref_id']) && gw_array_key_exists($_GET['ref_type'],gateway_referral_sources())) { ?>
       <div class="gw-ref-banner"><span><i class="fa fa-filter"></i> Showing leads referred by <strong><?php echo gateway_referral_escape(gateway_referral_label(array('referred_by_type'=>$_GET['ref_type'],'referred_by_id'=>(int)$_GET['ref_id']),$link)); ?></strong></span><a class="btn btn-default btn-sm" href="<?php echo WEB_URL; ?>booking/checklist.php">Show all leads</a></div>
       <?php } ?>
       <div class="table-cover">
            <table class="table checklists table-bordered table-striped" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead><tr>
            <?php if($srh_show_type==='Deal') { ?>
            <th>Contract No / Type / Days to Expire</th><th>Master or Sub</th><th>Client Name</th><th>Contact No</th><th>Unit Details</th><th class="all">Action</th>
            <?php } else { ?>
            <th>Lead ID</th><th>Lead No</th><th>Name</th><th>Phone No</th><th>Referred By</th><th>Total Active Deals</th><th>Total Active Rentals</th><th>Total Active Hotels</th><th class="all">Action</th>
            <?php } ?>
          </tr></thead>
          <tbody id="searchchecklist">
            <?php
            $idTypeQuery = '';
            $deal_menu_delete_scope = '';
            $crm_scope_filter = '';
            $hs_del_qry = '';
            $hs_type_qry = '';
            $hs_sts_qry = '';
            $hs_uno_qry = '';
            $hs_cno_qry = '';
            $hs_clx_qry='';
            $hs_flr_qry='';
            $hs_unt_qry='';
            $hs_gun_qry='';
            $hs_con_sts_qry='';
            $con_sts = '';

            if(isset($_GET['con_sts']) && $_GET['con_sts']){
            } else {
              $_GET['con_sts'] = "Active";
            }

            $show_type_qry = '';
            if(isset($_GET['srh_history_type']) && $_GET['srh_history_type']){
              $hs_type_qry=" AND c.history_type='".$_GET['srh_history_type']."'";
            }

            if(isset($_GET['srh_status']) && $_GET['srh_status']){
              $hs_sts_qry=" AND a.checklist_status='".$_GET['srh_status']."'";
            }

            /*if(isset($_GET['srh_unit_no']) && $_GET['srh_unit_no']){
              $hs_uno_qry=" AND u.unit_no LIKE '%".$_GET['srh_unit_no']."%'";
            }*/

            if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
              $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
            }

            if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
              $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
            }

            if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
              $hs_unt_qry=" AND u.uid='".$_GET['srh_unit']."'";
            }

            if(isset($_GET['srh_cont_no']) && $_GET['srh_cont_no']){
              $hs_cno_qry=" AND a.checklist_contact_no LIKE '%".$_GET['srh_cont_no']."%'";
            }

            if(isset($_GET['srh_guest']) && $_GET['srh_guest']){
              $hs_gun_qry=" AND (a.guest_name LIKE '%".$_GET['srh_guest']."%' or a.checklist_name like '%".$_GET['srh_guest']."%')";
            }
            // Leads referred by one agent / developer / sales person (the "Referred By" link).
            $gw_ref_filter=null;
            if(!empty($_GET['ref_type']) && isset($_GET['ref_id']) && ctype_digit((string)$_GET['ref_id']) && gw_array_key_exists($_GET['ref_type'],gateway_referral_sources())){
              $gw_ref_filter=array('referred_by_type'=>$_GET['ref_type'],'referred_by_id'=>(int)$_GET['ref_id']);
              $hs_gun_qry.=" AND a.referred_by_type='".mysql_real_escape_string($_GET['ref_type'],$link)."' AND a.referred_by_id=".(int)$_GET['ref_id'];
            }

            if(isset($_GET['srh_show_type']) && $_GET['srh_show_type']){
              if($_GET['srh_show_type'] == "Deal") {
                $show_type_qry=" AND a.direct_lead=1";
                if(isset($_GET['lead_id']) && $_GET['lead_id']){
                     $show_type_qry=" AND a.direct_lead=1 AND a.lead_id=".(int)$_GET['lead_id'];
                }
                // $show_type_qry=" AND c.history_status='confirmed'";
              } else {
                $show_type_qry=" AND a.direct_deal=2";
              }
            }
             
            else {
              $show_type_qry=" AND a.direct_deal=2";
            }

            $hs_del_qry=" AND COALESCE(a.is_delete,0)<>1";

            $current_date=gw_date('Y-m-d');

        $dealTypeQuery = $srh_show_type === 'Deal' ? " AND a.deal_type='" . $deal_list_type . "'" : '';
$_GET['type'] = $srh_show_type === 'Deal' ? $deal_list_type : (isset($_GET['type']) ? $_GET['type'] : '');
if (isset($_GET['type']) && !empty($_GET['type'])) {
    $type = mysql_real_escape_string($_GET['type']);
    $dealTypeQuery = " AND deal_type='{$type}'";
}
if (isset($_GET['dlid']) && !empty($_GET['dlid'])) {
    $id = mysql_real_escape_string($_GET['dlid']);
    $idTypeQuery = " AND call_checklist_id='{$id}'";
}
require_once dirname(__DIR__) . '/gw_staff_access.php'; 
$user_id = gw_crm_user_id($link); // staff see their developer's CRM records
$checklist_columns = 'DISTINCT a.*, b.floor_no, b.fid';
if (isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == 'Deal') {
    $checklist_columns = 'a.*, b.floor_no, b.fid, u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no';
}
// Prefer the deal's own history. Older records may keep it on the parent lead;
// use that only when this is the parent's single deal of the requested type.
$listing_history_id_sql = "COALESCE(
    (SELECT MAX(own_history.checlist_his_id) FROM tbl_checklist_history own_history WHERE own_history.checklist_forin_id=a.call_checklist_id),
    (SELECT MAX(parent_history.checlist_his_id) FROM tbl_checklist_history parent_history
     WHERE a.direct_lead=1 AND a.lead_id>0
       AND parent_history.checklist_forin_id=a.lead_id
       AND parent_history.history_type=a.deal_type
       AND (SELECT COUNT(*) FROM tbl_call_checklist sibling
            WHERE sibling.lead_id=a.lead_id AND sibling.direct_lead=1
              AND sibling.deal_type=a.deal_type AND sibling.user_id=a.user_id)=1)
)";
$checklist_columns .= ', c.checlist_his_id AS listing_history_id';
$result = mysql_query("
    SELECT " . $checklist_columns . "
    FROM tbl_call_checklist as a 
    LEFT JOIN tbl_add_agency as b ON b.fid = a.agency 
    LEFT JOIN tbl_checklist_history as c ON c.checlist_his_id = " . $listing_history_id_sql . " 
    LEFT JOIN tbl_add_unit as u ON u.uid = c.history_unit 
    LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor 
    LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
    LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building 
    WHERE a.call_checklist_id IS NOT NULL 
    AND a.user_id = " . $user_id . 
    $dealTypeQuery . $hs_sts_qry . $hs_type_qry . $show_type_qry . 
    $hs_uno_qry . $hs_cno_qry . $hs_del_qry . $hs_clx_qry . $hs_flr_qry . 
    $hs_unt_qry . $hs_gun_qry . $idTypeQuery . 
    " ORDER BY a.added_date DESC
");

        
// echo "
//     SELECT a.*, b.floor_no, b.fid, u.unit_no, 
//           tbl_add_building_info.name as complex, 
//           tbl_add_floor.floor_no as flr_no 
//     FROM tbl_call_checklist as a 
//     LEFT JOIN tbl_add_agency as b ON b.fid = a.agency 
//     LEFT JOIN tbl_checklist_history as c ON c.checlist_his_id = " . $listing_history_id_sql . " 
//     LEFT JOIN tbl_add_unit as u ON u.uid = c.history_unit 
//     LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor 
//     LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
//     LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building 
//     WHERE a.call_checklist_id IS NOT NULL 
//     AND a.user_id = " . $user_id . 
//     $dealTypeQuery . $hs_sts_qry . $hs_type_qry . $show_type_qry . 
//     $hs_uno_qry . $hs_cno_qry . $hs_del_qry . $hs_clx_qry . $hs_flr_qry . 
//     $hs_unt_qry . $hs_gun_qry . $idTypeQuery . 
//     " ORDER BY a.added_date DESC
// ";die;        
        while($row = mysql_fetch_array($result)){
          $is_adj = 0;
          $result_adj = mysql_query("SELECT * FROM receipt_adjustment WHERE lead_id = ".$row['call_checklist_id']);
          if($row_adj = mysql_fetch_array($result_adj)) {
            $is_adj = 1;
          }

          

$result_history = mysql_query("
    SELECT a.*, u.unit_no AS listing_unit, b.name AS listing_complex, listing_floor.floor_no AS listing_floor
    FROM tbl_checklist_history as a 
    LEFT JOIN tbl_add_unit as u ON u.uid = a.history_unit
    LEFT JOIN tbl_add_building_info as b ON a.histor_building = b.bldid
    LEFT JOIN tbl_building_floor listing_building_floor ON listing_building_floor.building_floor_id=a.history_floor
    LEFT JOIN tbl_add_floor listing_floor ON listing_floor.fid=listing_building_floor.floor_id
    WHERE a.checlist_his_id = " . (int)$row['listing_history_id'] . "
    ORDER BY a.checlist_his_id DESC
    LIMIT 1
");
// echo "
//     SELECT a.*
//     FROM tbl_checklist_history as a 
//     LEFT JOIN tbl_add_unit as u ON u.uid = a.history_unit
//     LEFT JOIN tbl_add_building_info as b ON a.histor_building = b.bldid
//     LEFT JOIN tbl_add_admin as ad ON b.ownername = ad.aid
//     WHERE a.checlist_his_id = " . (int)$row['listing_history_id'] . "
//     AND ad.aid = " . $user_id; die;
          $row_history = mysql_fetch_array($result_history);

          $row_contract= array();
          if($row_history) {
              if($_GET['con_sts']=="Active"){
                  $result_contract = mysql_query("
    SELECT c.*, cl.checklist_name
    FROM tbl_contract AS c
    JOIN tbl_checklist_history AS ch ON c.contract_booking_id = ch.checlist_his_id
    JOIN tbl_call_checklist AS cl ON ch.checklist_forin_id = cl.call_checklist_id
    WHERE 
    
    c.contract_booking_id = ".$row_history['checlist_his_id']."
    ORDER BY c.contract_id DESC
");
                  $row_contract = mysql_fetch_array($result_contract);
              }else{
                 $result_contract = mysql_query("
    SELECT c.*, cl.checklist_name
    FROM tbl_contract AS c
    JOIN tbl_checklist_history AS ch ON c.contract_booking_id = ch.checlist_his_id
    JOIN tbl_call_checklist AS cl ON ch.checklist_forin_id = cl.call_checklist_id
    WHERE c.contract_booking_id = ".$row_history['checlist_his_id']."
    ORDER BY c.contract_id DESC
");
                  $row_contract = mysql_fetch_array($result_contract);
              }
          }
          $listingContract=$row_contract;
          if(empty($listingContract['contract_id']) && !empty($row_history['checlist_his_id'])){
            $listingResult=mysql_query('SELECT * FROM tbl_contract WHERE contract_booking_id='.(int)$row_history['checlist_his_id'].' ORDER BY contract_id DESC LIMIT 1',$link);
            $listingContract=$listingResult ? mysql_fetch_assoc($listingResult) : array();
          }
          $listingCells=gateway_contract_listing_cells($listingContract,gw_trim($row['checklist_salutation'].' '.$row['checklist_name']),$row['checklist_contact_no'],isset($row_history['listing_complex']) ? $row_history['listing_complex'] : '',isset($row_history['listing_floor']) ? $row_history['listing_floor'] : '',isset($row_history['listing_unit']) ? $row_history['listing_unit'] : '',!empty($row_history['history_type']) ? $row_history['history_type'] : (!empty($row['deal_type']) ? $row['deal_type'] : ''));
          if($srh_show_type!=='Deal') {
            $leadContractCounts=gateway_lead_contract_counts($row['call_checklist_id'],$user_id,$link);
            $activeCount=array('total'=>$leadContractCounts['active']);
            $leadNo=(gw_num($row['direct_lead'])==1 ? 'DL' : 'LD').gw_date('Y',gw_strtotime($row['added_date'])).'/'.(int)$row['call_checklist_id'];
            $listingCells='<td>'.(int)$row['call_checklist_id'].'</td><td>'.gateway_referral_escape($leadNo).'</td><td>'.gateway_referral_escape(gw_trim($row['checklist_salutation'].' '.$row['checklist_name'])).'</td><td>'.gateway_referral_escape($row['checklist_contact_no']).'</td><td>'.gateway_referral_link($row,$link).'</td><td>'.gateway_lead_count_link($leadContractCounts['active_deal'],$row['call_checklist_id'],'deal').'</td><td>'.gateway_lead_count_link($leadContractCounts['active_rental'],$row['call_checklist_id'],'rental').'</td><td>'.gateway_lead_count_link($leadContractCounts['active_hotel'],$row['call_checklist_id'],'hotel').'</td>';
          }
          //print_r($row_history);die;
          $now = gw_date('Y-m-d');
          //$now_7 = date('Y-m-d',strtotime('-7 days',strtotime($row_contract['contract_check_out'])));
          if(isset($_GET['con_sts']) && $_GET['con_sts']=="Reserved"){
            if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") { ?>
                <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                  <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                  <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                  <td class="gj_deal_active">
                    <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                    <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                    <?php if(gw_num($row_history['reserve_status']) == 2){echo '<span class="badge badge-pill badge-danger gj_reservecan_badge">Reserved Cancel</span>';} ?>
                  </td>
              
                  <?php
                    $complaint_contract_id = !empty($row_contract['contract_id']) ? (int)$row_contract['contract_id'] : 0;
                    if($complaint_contract_id === 0 && !empty($row_history['checlist_his_id'])) {
                      $complaint_contract_query = mysql_query("SELECT contract_id FROM tbl_contract WHERE contract_booking_id='".(int)$row_history['checlist_his_id']."' ORDER BY contract_id DESC LIMIT 1", $link);
                      if($complaint_contract_row = mysql_fetch_array($complaint_contract_query)) $complaint_contract_id = (int)$complaint_contract_row['contract_id'];
                    }
                  ?>
                  <td>  
                    <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                    <p>
                      <?php  
                        if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                          echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                        }

                        if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                          $now_time = time(); // or your date as well
                          $con_exp = gw_strtotime($row_contract['contract_check_out']);
                          $exp_con = gw_num($con_exp) - gw_num($now_time);
                          $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        }
                      ?>
                    </p>
                  </td>

                  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                    <td>
                      <?php echo $row['complex']; ?>
                    </td>

                    <td>
                      <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                      <?php echo $row['unit_no']; ?>
                    </td>
                  <?php } ?>

                   <td>
                    <?php echo $row_history['reservation_no']; ?>
                   </td>

                   <td>
                    <?php echo gw_date('d-m-Y', gw_strtotime($row_history['history_date'])); ?>

                    <p>
                      <?php  
                        if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                          $now_time = time(); // or your date as well
                          $rev_exp = gw_strtotime($row_history['history_to_date']);
                          $exp_rev = gw_num($rev_exp) - gw_num($now_time);
                          $exp_rev = gw_round(gw_div($exp_rev , (60 * 60 * 24)));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_rev.' Days(s)</span>';
                        }
                      ?>
                    </p>
                   </td>

                   <td>
                    <?php echo gw_date('d-m-Y', gw_strtotime($row_history['history_to_date'])); ?>
                    <p>
                      <?php  
                        if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                          $rev_now = gw_date('Y-m-d');
                          $resv_exp = gw_date('Y-m-d',gw_strtotime($row_history['history_to_date']));
                          if(gw_rel($resv_exp , '<',  $rev_now)) {
                            echo '<span class="badge badge-pill badge-danger label-danger">Expired</span>';
                          }
                        }
                      ?>
                    </p>
                   </td>

                   <td>
                    <?php echo $row['floor_no']; ?>
                   </td>
                 <!--  <td>
                    <?php echo $row['checklist_position']; ?>
                   </td> -->
            
                  <td><?php echo $row['checklist_contact_no']; ?></td>
                   
                  <!-- <td><?php echo $row['checklist__email']; ?></td>    -->
                  
                  <td>
                    <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                  </td> 

                   <!-- <td>
                    <?php 
                    if($row['checklist_status'] == "active") {
                      // echo "Active";
                      echo '<span class="label label-success">Active</span>';
                    } else if($row['checklist_status'] == "inactive") {
                      // echo "Inactive";
                      echo '<span class="label label-danger">Expired</span>';
                    } else if($row['checklist_status'] == "on hold") {
                      // echo "Inactive";
                      echo '<span class="label label-warning">On Hold</span>';
                    } else if($row['checklist_status'] == "suspended") {
                      // echo "Inactive";
                      echo '<span class="label label-primary">Suspended</span>';
                    } else if($row['checklist_status'] == "completed") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Completed</span>';
                    } else if($row['checklist_status'] == "reserved") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Reserved</span>';
                    }
                    ?>
                      
                    </td>   -->   

                  

                   <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                  
                 
                  <td>  
                  <div  style="display:flex;flex-wrap:wrap;gap:4px;">
                         <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                         

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                          
                   
                          

                          
                          
                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          
                          <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php } ?>

                          <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                          <?php  
                            if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal")) { ?>
                              <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>

                              <?php if(gw_num($complaint_contract_id) > 0) { ?>
                                <a class="btn btn-info" data-toggle="tooltip" href="<?php echo WEB_URL.'complain/complainlist.php?contract_id='.$complaint_contract_id; ?>" data-original-title="Complaints">Complaints</a>
                              <?php } ?>

                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>

                              <?php if($row_history['history_status'] != "reserved") { ?>
                              
                              <?php } else { ?>
                                <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a> -->

                                <?php if(gw_num($row_history['reserve_status']) == 1) { ?>
                                  <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>
                                  <?php
                                  
                                  $query = mysql_query("SELECT * FROM tbl_contract  WHERE contract_booking_id = ".$row_history['checlist_his_id'],$link);
                                  if($row = mysql_fetch_array($query)){
                                  }
                                  
                                  ?>
                                  <a <?php echo $row == false ? 'disabled' : '' ?> class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Ready to Handover">Ready to Handover </a>
                                <?php } else { ?>
                                  <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                                <?php } ?>

                                <?php  
                                  if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                                    $rev_now = gw_date('Y-m-d');
                                    $resv_exp = gw_date('Y-m-d',gw_strtotime($row_history['history_to_date']));
                                    if(gw_rel($resv_exp , '<',  $rev_now)) { ?>
                                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?renew=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Renew">Renew</a>
                                    <?php }
                                  }
                                ?>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead Activity">Lead Activity (<?php echo gateway_lead_activity_count($row['call_checklist_id'], $link); ?>)</a>

                              <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                            <?php }  ?>
                              
                          <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                        <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                          
                           
                          <?php } ?>
                  </div>
                     
                          
                  </td>  
                 
                </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Active"){

            // if(($row_history['history_status'] == "confirmed") && ($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
              //if(isset($row_contract['contract_check_out']) && $now <= date('Y-m-d', strtotime($row_contract['contract_check_out']))) { 
              if(true)
              {
                  if(true)
                  {
              
              ?>
                <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                  <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                  <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                  <td class="gj_deal_active">
                    <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                    <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                    <?php  
                      if((isset($row_contract['contract_checkin']) && $row_contract['contract_checkin']) && (isset($row_contract['contract_check_out']) && $row_contract['contract_check_out'])) {
                        $srt_con = gw_strtotime($row_contract['contract_checkin']);
                        $end_con = gw_strtotime($row_contract['contract_check_out']);
                        $bet_con = gw_num($end_con) - gw_num($srt_con);
                        $bet_con = gw_round(gw_div($bet_con , (60 * 60 * 24)));
                        if(gw_num($bet_con) > 0) {
                          echo '<span class="badge badge-pill badge-danger label-danger gj_labl_danger">'.$bet_con.' Days(s)</span>';
                        } else {
                          echo '<span class="badge badge-pill badge-warning label-danger gj_labl_danger">0 Days(s)</span>';
                        }

                        echo '<p>'.gw_date('d-m-Y', gw_strtotime($row_contract['contract_checkin'])).' - '.gw_date('d-m-Y', gw_strtotime($row_contract['contract_check_out'])).'</p>';
                      }
                    ?>
                  </td>
                    
                 
                   <td> <?php


$year = gw_date('Y', gw_strtotime($row['added_date']));
$prefix = (gw_num($row['direct_lead']) == 1) ? 'DL' : 'LD';

$modified_leadID = $prefix . $year . '/' . $row['call_checklist_id'];

echo $modified_leadID; 
?>
 </td>
                  <td>
                    <?php
                    //print_r($row);
                    //print_r($row_contract);
                    echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                    <p>
                      <?php 
                      
//                       echo "
//     SELECT c.*, cl.checklist_name
//     FROM tbl_contract AS c
// //     JOIN tbl_checklist_history AS ch ON c.contract_booking_id = ch.checlist_his_id
//     JOIN tbl_call_checklist AS cl ON ch.checklist_forin_id = cl.call_checklist_id
//     WHERE cb.billing_to >= '$current_date' 
//     AND c.contract_booking_id = ".$row_history['checlist_his_id']."
//     ORDER BY c.contract_id DESC
// ";
                        if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                          echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                        }

                        if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                          $now_time = time(); // or your date as well
                          $con_exp = gw_strtotime($row_contract['contract_check_out']);
                          $exp_con = gw_num($con_exp) - gw_num($now_time);
                          $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        }
                      ?>
                    </p>
                  </td>

                  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                    <td>
                      <?php echo $row['complex']; ?>
                    </td>

                    <td>
                      <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                      <?php echo $row['unit_no']; ?>
                    </td>
                  <?php } ?>

                   <td>
                    <?php echo $row['floor_no']; ?>
                   </td>
                 <!--  <td>
                    <?php echo $row['checklist_position']; ?>
                   </td> -->
            
                  <td><?php echo $row['checklist_contact_no']; ?></td>
                        
                  <td>
                    <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                  </td>  

                   <!-- <td>
                    <?php 
                    if($row['checklist_status'] == "active") {
                      // echo "Active";
                      echo '<span class="label label-success">Active</span>';
                    } else if($row['checklist_status'] == "inactive") {
                      // echo "Inactive";
                      echo '<span class="label label-danger">Expired</span>';
                    } else if($row['checklist_status'] == "on hold") {
                      // echo "Inactive";
                      echo '<span class="label label-warning">On Hold</span>';
                    } else if($row['checklist_status'] == "suspended") {
                      // echo "Inactive";
                      echo '<span class="label label-primary">Suspended</span>';
                    } else if($row['checklist_status'] == "completed") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Completed</span>';
                    } else if($row['checklist_status'] == "reserved") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Reserved</span>';
                    }
                    ?>
                      
                    </td>   -->   

                  

                   <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                  
                 
                  <td>  
                  <div  style="display:flex;flex-wrap:wrap;gap:4px;">
                        <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                         

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                          
                   
                          

                          
                          
                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          
                          <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php } ?>

                          <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents" style="display:none">Documents</a>

                          <?php  
                            if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal")) { ?>
                              <?php if($row_history['history_status'] != "reserved") { ?>
                                <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?check_his_id=' ?><?php echo $row_history['checlist_his_id']; ?>" data-original-title="View Contract">View Contracts</a>
                                <?php } ?>

                               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL . 'invoice/invoice_list.php?deal_id=' . $row['call_checklist_id'] . '&lead_id=' . $row['lead_id']; ?>" data-original-title="Invoices">Invoices</a>


                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?deal_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                                <?php if(gw_num($is_adj) == 1) { ?>
                                  <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                                <?php } ?>
                              <?php } else { ?>
                                <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                                <?php } ?>

                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                                <?php if(gw_num($is_adj) == 1) { ?>
                                  <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                                <?php } ?>

                                <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a> -->

                                <?php if(gw_num($row_history['reserve_status']) == 1) { ?>
                                  <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>

                                  <a class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Ready to Handover">Ready to Handover</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                                <?php } ?>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead Activity">Lead Activity (<?php echo gateway_lead_activity_count($row['call_checklist_id'], $link); ?>)</a>

                              <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                            <?php }  ?>

                          <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                        <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                          
                           
                          <?php } ?>
                          <?php 
if(!isset($_GET['srh_show_type'])) { 
    $reservation_url = '';
    $lead_id = $row['call_checklist_id'];
    $current_date = gw_date('Y-m-d');

    $sql_reservation = "SELECT * FROM reservation WHERE lead_id = '" . mysql_real_escape_string($lead_id) . "' AND status = 'active'";
    $result_reservation = mysql_query($sql_reservation, $link);
    $reservation_available = false;
    $last_reserve_id = '';

    while ($reservation = mysql_fetch_assoc($result_reservation)) {
        if (gw_rel($reservation['history_to_date'] , '>=',  $current_date)) {
            $reservation_available = true;
            $last_reserve_id = $reservation['reserve_id'];
            break;
        }
    }

    if ($reservation_available) {
        $reservation_url = WEB_URL . "booking/add_reservation.php?reserve_no=" . $last_reserve_id . "&lead_id=" . $lead_id;
        echo '<a class="btn  btn-warning" data-toggle="tooltip" href="' . WEB_URL . "booking/reservation_list.php?lid=" . $lead_id . '" data-original-title="Reservation">View Reservation</a>';
    }

    $reservation_url = WEB_URL . "booking/add_reservation.php?lead_id=" . $lead_id;
    echo '<a class="btn btn-success" data-toggle="tooltip" href="' . $reservation_url . '" data-original-title="Reservation">Add Reservation</a>';


?>


<?php
$leadDealCounts=isset($leadContractCounts) ? $leadContractCounts : gateway_lead_contract_counts($row['call_checklist_id'],$user_id,$link);
?>
<a class="btn btn-info" href="<?php echo WEB_URL.'contract/contract_list.php?type=rental&lead_id='.(int)$row['call_checklist_id']; ?>">Rentals (<?php echo $leadDealCounts['rental']; ?>)</a>
<a class="btn btn-primary" href="<?php echo WEB_URL.'contract/contract_list.php?type=deal&lead_id='.(int)$row['call_checklist_id']; ?>">Deals (<?php echo $leadDealCounts['deal']; ?>)</a>
<?php /* Receipts button removed from the leads list on request (2026-12-14). Receipts stay under Sales/Rental Contracts. */ ?>
<?php /* Delete Lead removed from the leads list on request (2026-12-14). Backend: booking/record_deletion.php */ ?>
<?php } ?>
                  </div>
                      
                   
                  </td>  
                 
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Generate"){
            if(!isset($row_contract['contract_check_out'])) { ?>
              <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td class="gj_deal_active">
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                
               
                <td >
                    <div style="display:flex;flex-wrap:wrap;gap:4px;">
                        
                          
                      <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                          <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == 'Deal' && strtolower($row['deal_type']) == 'rental') { ?>
                          <a class="btn btn-info" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/tenancy_form.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="Generate Tenancy Form">Generate Tenancy Form</a>
                        <?php } ?>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal")) { ?>
                            <?php if($row_history['history_status'] != "reserved") { ?>
                              <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>

                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>

                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>

                              <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a> -->

                              <?php if(gw_num($row_history['reserve_status']) == 1) { ?>
                                <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>

                                <a class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Ready to Handover">Ready to Handover</a>
                              <?php } else { ?>
                                <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                              <?php } ?>
                            <?php } ?>
                          <?php } else { ?>
                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead  Activity">Lead  Activity</a>

                            <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          <?php }  ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                    </div>
                 
                </td>  
               
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Expired"){
            if((gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
              if(isset($row_contract['contract_check_out']) && gw_rel($now , '>',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) { ?>
                <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                  <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                  <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                  <td class="label-warning gj_deal_expired">
                    <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                    <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                    <?php  
                      if((isset($row_contract['contract_checkin']) && $row_contract['contract_checkin']) && (isset($row_contract['contract_check_out']) && $row_contract['contract_check_out'])) {
                        /*$srt_con = strtotime($row_contract['contract_checkin']);
                        $end_con = strtotime($row_contract['contract_check_out']);
                        $bet_con = $end_con - $srt_con;
                        $bet_con = round($bet_con / (60 * 60 * 24));
                        if($bet_con > 0) {
                          echo '<span class="badge badge-pill badge-danger label-danger gj_labl_danger">'.$bet_con.' Days(s)</span>';
                        } else {
                          echo '<span class="badge badge-pill badge-warning label-danger gj_labl_danger">0 Days(s)</span>';
                        }*/

                        echo '<p>'.gw_date('d-m-Y', gw_strtotime($row_contract['contract_checkin'])).' - '.gw_date('d-m-Y', gw_strtotime($row_contract['contract_check_out'])).'</p>';
                      }
                    ?>
                  </td>
                    
                  </td>
                  <td>
                    <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                    <p>
                      <?php  
                        if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                          echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                        }

                        if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                          $now_time = time(); // or your date as well
                          $con_exp = gw_strtotime($row_contract['contract_check_out']);
                          $exp_con = gw_num($con_exp) - gw_num($now_time);
                          $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        }
                      ?>
                    </p>
                  </td>

                  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                    <td>
                      <?php echo $row['complex']; ?>
                    </td>

                    <td>
                      <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                      <?php echo $row['unit_no']; ?>
                    </td>
                  <?php } ?>

                   <td>
                    <?php echo $row['floor_no']; ?>
                   </td>
                 <!--  <td>
                    <?php echo $row['checklist_position']; ?>
                   </td> -->
            
                  <td><?php echo $row['checklist_contact_no']; ?></td>
                        
                  <td>
                   <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                  </td> 

                   <!-- <td>
                    <?php 
                    if($row['checklist_status'] == "active") {
                      // echo "Active";
                      echo '<span class="label label-success">Active</span>';
                    } else if($row['checklist_status'] == "inactive") {
                      // echo "Inactive";
                      echo '<span class="label label-danger">Expired</span>';
                    } else if($row['checklist_status'] == "on hold") {
                      // echo "Inactive";
                      echo '<span class="label label-warning">On Hold</span>';
                    } else if($row['checklist_status'] == "suspended") {
                      // echo "Inactive";
                      echo '<span class="label label-primary">Suspended</span>';
                    } else if($row['checklist_status'] == "completed") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Completed</span>';
                    } else if($row['checklist_status'] == "reserved") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Reserved</span>';
                    }
                    ?>
                      
                    </td>   -->   

                  

                   <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                  
                 
                  <td style="display:flex;flex-wrap:wrap;gap:4px;">  
                        <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                         

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                          
                   
                          

                          
                          
                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          
                          <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php } ?>

                          <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                          <?php  
                            if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                                <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/edit_contract.php?id='.$row_history['checlist_his_id'].'&contractid='.$row_contract['contract_id']; ?>" data-original-title="View Contract">Renew Contracts</a>
                                <?php } ?>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                              <?php } ?>

                              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                                <?php if(gw_num($is_adj) == 1) { ?>
                                  <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                                <?php } ?>
                              <?php } else { ?>
                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead  Activity">Lead  Activity</a>

                                <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->

                              <?php } ?>
                            <?php }
                          ?>

                          <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                        <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                          
                           
                          <?php } ?>
                   
                  </td>  
                 
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Terminated"){
            if(gw_num($row_contract['contract_extension']) == 2){ ?>
              <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td class="label-danger gj_deal_terminated">
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                  <?php if(gw_num($row_contract['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                
               
                <td>  
                    <div  style="display:flex;flex-wrap:wrap;gap:4px;">
                          <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> -->
                      <?php } else { ?>
                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> -->
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                            <?php } ?>

                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead  Activity">Lead  Activity</a>

                              <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->

                            <?php } ?>
                          <?php }
                        ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                    </div>
                 
                </td>  
               
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Closed"){
            if(gw_num($row_contract['c_status']) == 3){ ?>
              <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td class="label-primary gj_deal_closed">
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                
               
                <td> 
                <div  style="display:flex;flex-wrap:wrap;gap:4px;">
                    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                          <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                            <?php } ?>

                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead  Activity">Lead  Activity</a>

                              <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->

                            <?php } ?>
                          <?php }
                        ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                </div>
                      
                 
                </td>  
               
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Adjust"){
            if(gw_num($is_adj) == 1) { ?>
              <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td>
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                  <?php if(gw_num($row_contract['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
                
               
                <td >  
                <div style="display:flex;flex-wrap:wrap;gap:4px;">
                       <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                          <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                            <?php } ?>

                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if(gw_num($is_adj) == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead  Activity">Lead  Activity</a>

                              <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->

                            <?php } ?>
                          <?php }
                        ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                </div>
                   
                 
                </td>  
               
              </tr>
            <?php }
          } else { ?>
            <tr data-contract-cells="<?php echo gw_htmlspecialchars($listingCells, ENT_QUOTES, 'UTF-8'); ?>">
              <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
              <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
              <td>
                <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                <?php if(gw_num($row_contract['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>
                
              </td>
              <td>
                <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                <p>
                  <?php  
                    if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                      echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                    }

                    if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                      $now_time = time(); // or your date as well
                      $con_exp = gw_strtotime($row_contract['contract_check_out']);
                      $exp_con = gw_num($con_exp) - gw_num($now_time);
                      $exp_con = gw_round(gw_div($exp_con , (60 * 60 * 24)));
                      echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                    }
                  ?>
                </p>
              </td>

              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                <td>
                  <?php echo $row['complex']; ?>
                </td>

                <td>
                  <?php echo $row['flr_no']; ?>
                </td>

                <td>
                  <?php echo $row['unit_no']; ?>
                </td>
              <?php } ?>

               <td>
                <?php echo $row['floor_no']; ?>
               </td>
             <!--  <td>
                <?php echo $row['checklist_position']; ?>
               </td> -->
        
              <td><?php echo $row['checklist_contact_no']; ?></td>
                
               <!-- <td><?php echo $row['checklist__email']; ?></td>     -->
              <td>
                <?php  
                      if ($row['employee']) {
    $emid = (int)$row['employee'];
    $rs = mysql_query("SELECT e_name FROM tbl_add_employee WHERE eid = $emid", $link);
    
    if ($rs) {
        $edata = mysql_fetch_assoc($rs);
        
        if ($edata) {
            echo gw_htmlspecialchars($edata['e_name'], ENT_QUOTES, 'UTF-8');
        } else {
            echo "Employee data not found.";
        }
    } else {
        echo "Query failed: " . mysql_error();
    }
}

                    ?>
              </td>  

               <!-- <td>
                <?php 
                if($row['checklist_status'] == "active") {
                  // echo "Active";
                  echo '<span class="label label-success">Active</span>';
                } else if($row['checklist_status'] == "inactive") {
                  // echo "Inactive";
                  echo '<span class="label label-danger">Expired</span>';
                } else if($row['checklist_status'] == "on hold") {
                  // echo "Inactive";
                  echo '<span class="label label-warning">On Hold</span>';
                } else if($row['checklist_status'] == "suspended") {
                  // echo "Inactive";
                  echo '<span class="label label-primary">Suspended</span>';
                } else if($row['checklist_status'] == "completed") {
                  // echo "Inactive";
                  echo '<span class="label label-success">Completed</span>';
                } else if($row['checklist_status'] == "reserved") {
                  // echo "Inactive";
                  echo '<span class="label label-success">Reserved</span>';
                }
                ?>
                  
                </td>   -->   

              

               <!--<td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>-->
              
             
              <td >   
              <div style="display:flex;flex-wrap:wrap;gap:4px;">
                    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } ?>

                     

                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                      
               
                      

                      
                      
                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                      
                      <?php if(gw_num($_SESSION['login_type']) == 5) { ?>
                        <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                      <?php } else { ?>
                        <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                      <?php } ?>

                      <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                      <?php  
                        if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                          <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                            <?php if(gw_num($row['direct_deal']) == 1 && gw_num($row_history['contract_generated_status']) == 0){ ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                            <?php } ?>
                          <?php } else { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                          <?php } ?>

                          <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                            <?php if(gw_num($is_adj) == 1) { ?>
                              <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                            <?php } ?>
                          <?php } else { ?>
                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/view_detailed_checklist_lead_activity.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead  Activity">Lead  Activity</a>

                            <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->

                          <?php } ?>
                        <?php }
                      ?>

                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                    <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                      
                       
                      <?php } ?>
               
              </div>
                  
              </td>  
             
            </tr>
          <?php } 
        } mysql_close($link); ?>
          </tbody>
        </table>
       </div>
     
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteMemberType(Id){
  var iAnswer = confirm("Are you sure you want to delete this checklist ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>booking/checklist.php?id=' + Id + '&srh_show_type=<?php echo $srh_show_type; ?>';
  }
}

function filterMode(){
    $('#filter_1').show();
    $('#filter_btn').show();
    $('#reset_btn').show();
    $('#btn-filter').hide();
}

function voidMemberType(Id){
  var iAnswer = confirm("Are you sure, you want to void this checklist ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>booking/checklist.php?v_id=' + Id + '&srh_show_type=<?php echo $srh_show_type; ?>';
  }
}
  
  $( document ).ready(function() {
      
      
      
        $("#selectionc").change(function() {
           var c = $("#selectionc option:selected").val();
            window.location.href='?srh_history_type=&srh_status=&srh_show_type=Deal&srh_guest=&srh_cont_no=&srh_complex=&srh_floor=&srh_unit=&con_sts='+c
            
        });
      
      
  setTimeout(function() {
      $("#me").hide(700);
      $("#me_void").hide(700);
      $("#you").hide(700);
  }, 7000);

    // Match the contract listing before DataTables initializes; retain the action nodes.
    $('.checklists tbody tr[data-contract-cells]').each(function(){
        var row=$(this), actions=row.children('td').last().detach();
        row.empty().append(row.attr('data-contract-cells')).append(actions);
        row.removeAttr('data-contract-cells');
    });

    var tablecheck=$('.checklists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

    var nameColumnIndex = -1;
    var phoneColumnIndex = -1;
    $('.checklists thead th').each(function(index) {
      var heading = $.trim($(this).text()).toLowerCase();
      if ((heading === 'name' || heading === 'client name') && nameColumnIndex === -1) {
        nameColumnIndex = index;
      }
      if ((heading === 'contact no' || heading === 'phone no') && phoneColumnIndex === -1) {
        phoneColumnIndex = index;
      }
    });

    $.fn.dataTable.ext.search.push(function(settings, data) {
      if (settings.nTable !== document.querySelector('.checklists')) {
        return true;
      }

      var nameKeyword = $.trim($('#gj_name_search').val() || '').toLowerCase();
      var phoneKeyword = $.trim($('#gj_phone_search').val() || '').toLowerCase();

      if (!nameKeyword && !phoneKeyword) {
        return true;
      }

      var rowName = nameColumnIndex >= 0 ? (data[nameColumnIndex] || '').toLowerCase() : '';
      var rowPhone = phoneColumnIndex >= 0 ? (data[phoneColumnIndex] || '').toLowerCase() : '';

      if (nameKeyword && rowName.indexOf(nameKeyword) === -1) {
        return false;
      }

      if (phoneKeyword && rowPhone.indexOf(phoneKeyword) === -1) {
        return false;
      }

      return true;
    });

    $('#gj_name_phone_search').on('click', function() {
      tablecheck.draw();
    });

    $('#gj_name_search, #gj_phone_search').on('keypress', function(event) {
      if (event.which === 13) {
        event.preventDefault();
        tablecheck.draw();
      }
    });

   $('#datefilterforchecklist').on( 'keyup', function () {
    tablecheck
        .columns( 1 )
        .search( this.value )
        .draw();
} );

 $('#txtcontactno').on( 'keyup', function () {
    tablecheck
        .columns( 3 )
        .search( this.value )
        .draw();
} );

 $('#txtagent').on( 'change', function () {
    tablecheck
        .columns( 2 )
        .search( this.value )
        .draw();
} );

  /*$('.srh_history_type').on( 'change', function () {
      $(this).closest('form').submit();
  } );*/

});
 
 /*$('#searchleed').on('click', function () {

          var agentid = $('#txtagent').val();
          var checklistdate =$('#datefilterforchecklist').val();
        var contact = $('#txtcontactno').val();
         // alert(agentid);
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."booking/ajax_agent_search.php"; ?>',
          
          data: {agentid : agentid,checklistdate : checklistdate,contact : contact},
          success: function(data){
            $('#searchchecklist').html(data);
           
          },
         
        });
        });*/



  $(document).ready(function(){
    function arrangeRentalDealActions() {
      var isRentalDealList = /(?:[?&])srh_show_type=Deal(?:&|$)/i.test(window.location.search) &&
        /(?:[?&])type=rental(?:&|$)/i.test(window.location.search);

      if (!isRentalDealList) {
        return;
      }

      $('.checklists tbody tr').each(function() {
        var row = $(this);
        var actionCell = row.find('td').last();
        if (actionCell.find('.gj-rental-actions-dropdown').length) {
          return;
        }

        var editButton = row.find('a[href*="booking/add_deal.php"]').first();
        var editHref = editButton.attr('href') || '';
        var checklistMatch = editHref.match(/[?&]cc_id=([0-9]+)/);

        if (!checklistMatch || !checklistMatch[1] || !actionCell.length) {
          return;
        }
        if (actionCell.data('tenancy-status-loading')) {
          return;
        }
        actionCell.data('tenancy-status-loading', true);

        $.post('<?php echo WEB_URL; ?>booking/ajax_tenancy_form_status.php', {
          checklist_ids: [checklistMatch[1]]
        }).done(function(response) {
          var closedFormId = response && response.closed ? response.closed[checklistMatch[1]] : false;
          var menu = $('<ul>', { 'class': 'dropdown-menu' });

          var actionContainer = actionCell.children('div').first();
          var actions = actionContainer.length ? actionContainer.children('a, button') : actionCell.children('a, button');
          actions.each(function() {
            var action = $(this).detach();
            action.removeClass('btn btn-primary btn-success btn-warning btn-danger')
              .addClass('gj-rental-action-link');
            menu.append($('<li>').append(action));
          });

          if (closedFormId) {
            menu.append($('<li>').append($('<a>', {
              'class': 'gj-rental-action-link gj-tenancy-preview-button',
              'href': '<?php echo WEB_URL; ?>booking/tenancy_form_preview.php?id=' + closedFormId,
              'text': 'Preview Tenancy Form',
              'target': '_blank'
            })));
          } else {
            menu.append($('<li>').append($('<a>', {
                'class': 'gj-rental-action-link gj-tenancy-form-button',
                'href': '<?php echo WEB_URL; ?>booking/tenancy_form.php?checklist_id=' + checklistMatch[1],
                'text': 'Generate Tenancy Form',
                'title': 'Generate Tenancy Form'
            })));
          }

          actionCell.empty().append(
            $('<div>', { 'class': 'dropdown gj-rental-actions-dropdown' }).append(
              $('<button>', {
                'class': 'btn btn-primary dropdown-toggle',
                'type': 'button',
                'data-toggle': 'dropdown',
                'text': 'Actions '
              }).append($('<span>', { 'class': 'caret' })),
              menu
            )
          );
        }).fail(function() {
          actionCell.removeData('tenancy-status-loading');
        });
      });
    }

    arrangeRentalDealActions();
    $('.checklists').DataTable().on('draw', arrangeRentalDealActions);

    $('body').on('change', '#buildingselect', function(){
        $('#floorselect').children().not(':first').remove();
        $('#unitselect').children().not(':first').remove();
        loadFloors($(this).val());
    });

    $('body').on('change', '#floorselect', function(){
        $('#unitselect').children().not(':first').remove();
        loadUnits($(this).val());
    });

      function loadFloors(building_id){
          $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
              data: {buildid : building_id,floor:'<?php echo (!empty($_GET['srh_floor'])?$_GET['srh_floor']:0);?>'},
              success: function(data){
                  $('#floorselect').html(data);
              },
          });
      }

    function loadUnits(floor){
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            data: {floorid : floor, all : 'all',unit:'<?php echo (!empty($_GET['srh_unit'])?$_GET['srh_unit']:0);?>'},
            success: function(data){
                $('#unitselect').html(data);
            },
        });
    }

    <?php
      if(!empty($_GET['srh_complex'])){
          ?>
      loadFloors('<?php echo $_GET['srh_complex'];?>');
      <?php
      }
      if(!empty($_GET['srh_floor'])){
      ?>
      loadUnits('<?php echo $_GET['srh_floor'];?>');
      <?php
      }
      ?>

    $('body').on('click', '.gj_reserv_cancel', function(){
      var can_iAnswer = confirm("Are you sure you want to cancel this reserved deal ?");
      if(can_iAnswer){
        if($(this).attr('data-chk_id')) {
          var chk_id = $(this).attr('data-chk_id');
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_deals_actions.php"; ?>',
            
            data: {chk_id : chk_id, type : 'cancel'},
            success: function(data){
              if(data == 1) {
                alert('Cancelled Successfully!');
                window.location.reload();
              } else {
                alert('Please Try again later!');
              }           
            },           
          });
        } else {
          alert('Whoops Something Went Wrong!');
        }
      }
    });

    $('body').on('click', '.gj_reserv_react', function(){
      var can_iAnswer = confirm("Are you sure you want to Reactivate this reserved deal ?");
      if(can_iAnswer){
        if($(this).attr('data-chk_id')) {
          var chk_id = $(this).attr('data-chk_id');
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_deals_actions.php"; ?>',
            
            data: {chk_id : chk_id, type : 'reactivate'},
            success: function(data){
              if(data == 1) {
                alert('Reactivated Successfully!');
                window.location.reload();
              } else {
                alert('Please Try again later!');
              }           
            },           
          });
        } else {
          alert('Whoops Something Went Wrong!');
        }
      }
    });

    $('body').on('click', '.gj_deal_confirm', function(){
      var conf_iAnswer = confirm("Are you sure you want to Confirm this Deal ?");
      if(conf_iAnswer){
        if($(this).attr('data-chk_id')) {
          var chk_id = $(this).attr('data-chk_id');
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_deals_actions.php"; ?>',
            
            data: {chk_id : chk_id, type : 'confirm'},
            success: function(data){
              if(data == 1) {
                alert('Confirmed Successfully!');
                window.location.reload();
              } else if(data == 2) {
                alert('Unit Not Available!');
              } else {
                alert('Please Try again later!');
              }           
            },           
          });
        } else {
          alert('Whoops Something Went Wrong!');
        }
      }
    });

    $('body').on('click', '.gj_res_con_sts, .gj_act_con_sts, .gj_exp_con_sts, .gj_ter_con_sts, .gj_clo_con_sts, .gj_cng_con_sts, .gj_adj_con_sts', function(){
      if($(this).attr('data-val')) {
        $('.gj_srh_con_sts').val($(this).attr('data-val'));
        $(this).closest('form').submit();
      }
    });
  });
</script>
<?php include('../footer.php'); ?>
