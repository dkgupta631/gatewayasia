<?php require_once __DIR__ . '/../php_compat.php'; //include('../header.php');
include( "../config.php");
require_once __DIR__.'/../laundry/time_slot_helpers.php';
session_start();
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$contract_document_requested = isset($_GET['document']) || isset($_GET['pdf']) || isset($_GET['doc']);
if (!isset($_GET['readonly']) && !$contract_document_requested && !empty($_GET['eid'])) {
  header('Location: ' . WEB_URL . 'contract/view_contract.php?readonly=1&contractid=' . (int)$_GET['eid']);
  exit;
}

if ((isset($_GET['readonly']) && $_GET['readonly'] == '1') || $contract_document_requested) {
  $readonly_contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
  if (!$readonly_contract_id && $contract_document_requested && isset($_GET['eid'])) {
    $readonly_contract_id = (int)$_GET['eid'];
  }
  if(gw_num($readonly_contract_id) <= 0) {
    header('Location: ' . WEB_URL . 'booking/booking_list_final.php');
    exit;
  }

  /* Keep the read-only endpoint subject to the same Contract list permission
   * as booking_list_final.php.  A direct URL must not bypass the list page. */
  if((int)$_SESSION['login_type'] != 5) {
    $readonly_access_result = mysql_query("SELECT p.`list` FROM privileges p INNER JOIN modules m ON m.module_id=p.module WHERE p.user_type='" . (int)$_SESSION['login_type'] . "' AND m.module_name='Contract' LIMIT 1", $link);
    $readonly_access = $readonly_access_result ? mysql_fetch_assoc($readonly_access_result) : false;
    if(!$readonly_access || (int)$readonly_access['list'] !== 1) {
      error_log('Contract read-only access denied for user ' . (int)$_SESSION['objLogin']['user_id']);
      header('Location: ' . WEB_URL . 'booking/booking_list_final.php');
      exit;
    }
  }

  /* View Contract (document=1): a contract with a template chosen in Edit Contract → Unit Details → Contract
   * Template opens that template (contract_template_view.php). &default=1 keeps this standard view. */
  if (isset($_GET['document']) && !isset($_GET['pdf']) && !isset($_GET['doc']) && empty($_GET['default'])) {
    $template_choice = @mysql_query('SELECT 1 FROM tbl_contract_template_choice WHERE contract_id=' . $readonly_contract_id . ' LIMIT 1', $link);
    if ($template_choice && mysql_num_rows($template_choice) > 0) {
      header('Location: ' . WEB_URL . 'contract/contract_template_view.php?contractid=' . $readonly_contract_id);
      exit;
    }
  }

  $readonly_query_errors = array();
  function readonly_contract_query($sql, $context) {
    global $link, $readonly_query_errors;
    $result = mysql_query($sql, $link);
    if(!$result) {
      $readonly_query_errors[] = $context;
      error_log('Contract read-only query failed (' . $context . '): ' . mysql_error($link));
    }
    return $result;
  }
  function readonly_contract_rows($sql, $context) {
    $rows = array();
    $result = readonly_contract_query($sql, $context);
    while($result && ($row = mysql_fetch_assoc($result))) { $rows[] = $row; }
    return $rows;
  }
  function readonly_contract_value($value) {
    return gw_htmlspecialchars($value === null || $value === '' ? '---' : (string)$value, ENT_QUOTES, 'UTF-8');
  }
  function readonly_contract_choice($value, $choices) {
    return isset($choices[(string)$value]) ? $choices[(string)$value] : $value;
  }
  function readonly_contract_notes($value) {
    $text=preg_replace('~<(br\s*/?|/p|/div|/li|/tr)>~i', "\n", (string)$value);
    $text=gw_html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
    return nl2br(readonly_contract_value(gw_trim($text)));
  }
  function readonly_contract_table($rows) {
    if(!$rows) { echo '<p class="text-muted">No records.</p>'; return; }
    echo '<div class="table-responsive"><table class="table table-bordered table-striped"><thead><tr>';
    foreach(gw_array_keys($rows[0]) as $field) { echo '<th>' . readonly_contract_value($field) . '</th>'; }
    echo '</tr></thead><tbody>';
    foreach($rows as $row) { echo '<tr>'; foreach($row as $value) { echo '<td>' . readonly_contract_value($value) . '</td>'; } echo '</tr>'; }
    echo '</tbody></table></div>';
  }
  function readonly_contract_file_link($file) {
    $file = gw_trim((string)$file);
    if($file === '') { return '---'; }
    return '<a target="_blank" rel="noopener" href="' . readonly_contract_value(WEB_URL . 'uploads/contract/' . rawurlencode(basename($file))) . '">View attachment</a>';
  }

  /* Match header.php complex scoping without including it before redirects.
   * Super admin and office-level staff retain the same unrestricted scope as
   * get_complex_query(); developers and property users are limited here. */
  $readonly_complex_scope = '1=1';
  $readonly_login_type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
  $readonly_user_id = (int)$_SESSION['objLogin']['user_id'];
  if($readonly_login_type === 1) {
    $readonly_building_ids = array();
    $readonly_properties = readonly_contract_query("SELECT property_code FROM dev_properties WHERE developer_id='" . $readonly_user_id . "'", 'developer complex scope');
    while($readonly_properties && ($readonly_property = mysql_fetch_assoc($readonly_properties))) {
      if(preg_match_all('/PMS_DEV[0-9]+_([0-9]+)/', (string)$readonly_property['property_code'], $readonly_matches)) {
        foreach($readonly_matches[1] as $readonly_building_id) { $readonly_building_ids[] = (int)$readonly_building_id; }
      }
    }
    $readonly_building_ids = gw_array_values(gw_array_unique(gw_array_filter($readonly_building_ids)));
    $readonly_complex_scope = $readonly_building_ids ? 'bc.bldid IN (' . gw_implode(',', $readonly_building_ids) . ')' : '1=0';
  } elseif(gw_num($readonly_login_type) > 5) {
    require_once __DIR__ . '/../gw_staff_access.php';
    $readonly_complex_scope = gw_staff_building_scope('bc.bldid');
  }

  /* contract_entity_id is authoritative after a contract unit move.  The
   * reservation/history unit is retained only as a legacy fallback. */
  $readonly_contract_result = readonly_contract_query(
    "SELECT c.*, c.contract_id, c.contreact_ref_no, c.contract_type, c.contract_checkin, c.contract_check_out, c.contract_date, c.contract_place, c.contract_status, c.c_status, c.contract_bill_sts, c.contract_sale_amount_or_rent_per, c.contract_deposit, c.deposit_avilable, c.deposit_return, c.contract_extension, c.contract_ext_remarks, c.termination_date, c.contract_clause, c.contract_memo, c.contract_remarks, c.contract_message, c.witnes_name, c.witnes_tel, c.witnes_doc_detail, c.witnes_doc, c.contract_doc, c.no_guest, c.no_adult, c.no_child, c.no_pets, c.house_keep_status, c.house_keep_days, c.laundry_status, c.laundry_days, c.contract_entity_id, " .
    "h.checklist_lead_id, h.history_type, h.history_date, h.history_to_date, h.history_status, h.history_remark, " .
    "l.checklist_salutation, l.checklist_name, l.guest_name AS lead_guest_name, l.checklist_contact_no, l.checklist_alter_mobile, l.checklist__email, l.lead_company_name, l.lead_address, l.lead_city, l.lead_state, l.lead_country, l.lead_id_no AS document_customer_id, " .
    "COALESCE(bc.name, bh.name) AS complex_name, COALESCE(fc.floor_no, fh.floor_no) AS subdivision_name, COALESCE(uc.unit_no, uh.unit_no) AS unit_no, " .
    "bc.address AS complex_address, bc.secretaryname, bc.secrataty_mobile, bc.moderatorname, bc.moderator_mobile, CASE WHEN uc.unit_owner_type=0 THEN owner_admin.name ELSE o.o_name END AS owner_name, CASE WHEN uc.unit_owner_type=0 THEN owner_admin.contactno ELSE o.o_contact END AS owner_contact, CASE WHEN uc.unit_owner_type=0 THEN owner_admin.email ELSE o.o_email END AS owner_email, CASE WHEN uc.unit_owner_type=0 THEN owner_admin.address ELSE COALESCE(NULLIF(o.o_pre_address,''),o.o_per_address) END AS owner_address, bc.bldid AS complex_id, COALESCE(uc.uid, uh.uid) AS document_unit_id, document_ut2.unit_type2 AS document_unit_type, document_ut.unit_type AS document_location_view " .
    "FROM tbl_contract c " .
    "LEFT JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id " .
    "LEFT JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id " .
    "LEFT JOIN contract_unit_history latest_unit ON latest_unit.cuh_id=(SELECT MAX(move.cuh_id) FROM contract_unit_history move WHERE move.contract_id=c.contract_id) " .
    "LEFT JOIN tbl_add_unit uc ON uc.uid=COALESCE(NULLIF(latest_unit.unit,0),NULLIF(c.contract_entity_id,0),NULLIF(h.history_unit,0)) " .
    "LEFT JOIN tbl_building_floor bfc ON bfc.building_floor_id=uc.building_floor_id " .
    "LEFT JOIN tbl_add_floor fc ON fc.fid=bfc.floor_id " .
    "LEFT JOIN tbl_add_building_info bc ON bc.bldid=uc.building_id " .
    "LEFT JOIN tbl_add_owner o ON o.ownid=uc.unit_owner_id " .
    "LEFT JOIN tbl_add_admin owner_admin ON owner_admin.aid=bc.ownername AND uc.unit_owner_type=0 " .
    "LEFT JOIN tbl_add_unit uh ON uh.uid=h.history_unit " .
    "LEFT JOIN tbl_building_floor bfh ON bfh.building_floor_id=uh.building_floor_id " .
    "LEFT JOIN tbl_add_floor fh ON fh.fid=bfh.floor_id " .
    "LEFT JOIN tbl_add_building_info bh ON bh.bldid=uh.building_id " .
    "LEFT JOIN unit_types2 document_ut2 ON document_ut2.unit_type2_id=COALESCE(uc.unit_type2_id, uh.unit_type2_id) " .
    "LEFT JOIN unit_types document_ut ON document_ut.unit_type_id=COALESCE(uc.unit_type_id, uh.unit_type_id) " .
    "WHERE c.contract_id='" . $readonly_contract_id . "' AND " . $readonly_complex_scope . " LIMIT 1",
    'contract details'
  );
  $readonly_contract = $readonly_contract_result ? mysql_fetch_assoc($readonly_contract_result) : false;
  if(!$readonly_contract) {
    header('Location: ' . WEB_URL . 'booking/booking_list_final.php');
    exit;
  }

  if ($contract_document_requested) {
    require __DIR__.'/contract_document.php';
    exit;
  }

  $readonly_history = readonly_contract_rows("SELECT cuh.date_from AS `From Date`, cuh.date_to AS `To Date`, b.name AS `Complex`, f.floor_no AS `Sub Division`, u.unit_no AS `Unit`, CASE WHEN cuh.active_unit=1 THEN 'Yes' ELSE 'No' END AS `Active` FROM contract_unit_history cuh LEFT JOIN tbl_add_building_info b ON b.bldid=cuh.complex LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=cuh.sub_division LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id LEFT JOIN tbl_add_unit u ON u.uid=cuh.unit WHERE cuh.contract_id='" . $readonly_contract_id . "' ORDER BY cuh.date_from ASC, cuh.cuh_id ASC", 'contract unit history');
  $readonly_meters = readonly_contract_rows("SELECT no AS `Meter No`, reading_at AS `Initial Reading`, meter_rate AS `Rate`, due_date AS `Due Date`, billing_type AS `Billing Type`, billing_option AS `Billing Option` FROM tbl_contract_meter WHERE contract_id='" . $readonly_contract_id . "' OR contract_no='" . mysql_real_escape_string($readonly_contract['contreact_ref_no'], $link) . "'", 'contract meters');
  $readonly_utilities = readonly_contract_rows("SELECT um.utility_master_name AS `Utility`, uc.utility_contract_index_meter_reading AS `Meter Reading`, uc.utility_contract_amount_per_unit AS `Amount Per Unit`, bc.tbl_billing_name AS `Payment Period` FROM tbl_utility_contract uc LEFT JOIN tbl_utility_master um ON um.utility_master_id=uc.utility_contract_master_id LEFT JOIN tbl_billing_cycle bc ON bc.tbl_billing_id=uc.utility_contract_pay_period WHERE uc.utility_contract_ids='" . $readonly_contract_id . "'", 'contract utilities');
  $readonly_items = readonly_contract_rows("SELECT issued_item AS `Item`, issued_item_desc AS `Description`, issued_date AS `Issued Date`, return_date AS `Return Date`, item_remarks AS `Remarks`, close_status AS `Status` FROM contract_items WHERE contract_id='" . $readonly_contract_id . "'", 'contract items');
  $readonly_invoices = readonly_contract_rows("SELECT schedule.schedule_uid AS `Auto Invoice ID`,COALESCE(schedule.invoice_period,'Legacy monthly') AS `Period`,schedule.invoice_no AS `Invoice No`,schedule.invoice_date AS `Invoice Date`,schedule.invoice_due_date AS `Due Date`,CASE WHEN schedule.invoice_period='standalone' THEN 'No' WHEN NULLIF(schedule.invoice_period,'') IS NOT NULL THEN 'Yes' ELSE schedule.yes_no END AS `Recurring`,COALESCE(tax.tax_name,'Non-Tax') AS `Tax`,schedule.recurring_frequency AS `Recurring Frequency`,schedule.clone_day AS `Invoice Day`,COALESCE(items.item_date,schedule.item_date) AS `Item Date`,COALESCE(items.item_due_date,schedule.invoice_due_date) AS `Item Due Date`,COALESCE(items.item_type,schedule.item_type) AS `Item Type`,COALESCE(payment.type_name,CAST(COALESCE(items.item,schedule.item) AS CHAR)) AS `Item`,COALESCE(items.description,schedule.description) AS `Description`,COALESCE(items.units,schedule.units) AS `Units`,COALESCE(items.rate,schedule.rate) AS `Rate`,COALESCE(items.total,schedule.total) AS `Total`,CASE WHEN schedule.plan_active=1 THEN 'Active' ELSE 'Inactive' END AS `Status` FROM contract_invoice schedule LEFT JOIN taxes tax ON tax.id=schedule.invoice_tax_id LEFT JOIN contract_invoice_items items ON items.auto_invoice_id=schedule.auto_invoice_id LEFT JOIN tbl_payment_types payment ON payment.payment_type_id=COALESCE(items.item,schedule.item) WHERE schedule.contract_id='".$readonly_contract_id."' ORDER BY schedule.invoice_date,schedule.auto_invoice_id,items.item_id", 'invoice schedule and line items');
  $readonly_operational_status='Draft';
  if((int)$readonly_contract['contract_extension']===2) $readonly_operational_status='Terminated';
  elseif((int)$readonly_contract['c_status']===3) $readonly_operational_status='Closed';
  elseif((int)$readonly_contract['c_status']===2) $readonly_operational_status='Ended';
  elseif((int)$readonly_contract['c_status']===1) $readonly_operational_status=!empty($readonly_contract['contract_check_out']) && gw_substr($readonly_contract['contract_check_out'],0,10)!=='0000-00-00' && gw_rel(gw_substr($readonly_contract['contract_check_out'],0,10), '<', gw_date('Y-m-d')) ? 'Expired' : 'Active';

  $readonly_deposits = readonly_contract_rows("SELECT deposit_date AS `Date`, deposit_desc AS `Description`, deposit_pay_method AS `Payment Mode`, depodit_amount AS `Amount`, CASE WHEN deposit_action=1 THEN 'Received' ELSE 'Returned/Adjusted' END AS `Action` FROM deposit_history WHERE contract_id='" . $readonly_contract_id . "' ORDER BY deposit_date ASC, deposit_id ASC", 'deposit history');
  $readonly_occupants = readonly_contract_rows("SELECT depen_name AS `Name`, occ_type AS `Type`, depen_relation AS `Relation`, depen_gender AS `Gender`, depen_ph_no AS `Contact`, depen_nationality AS `Nationality`, depen_parking AS `Parking`, depen_from_date AS `From Date`, depen_to_date AS `To Date`, CASE WHEN status=1 THEN 'Active' ELSE 'Inactive' END AS `Status` FROM contract_dependencies WHERE contract_id='" . $readonly_contract_id . "' ORDER BY depen_id ASC", 'contract occupants');
  $readonly_parking = readonly_contract_rows("SELECT pa.from_slot AS `From Slot`, pa.to_slot AS `To Slot`, pt.parking_spot AS `Parking Type` FROM parking_allocations pa LEFT JOIN parking_spots_typevise pt ON pt.pst_id=pa.pst_id WHERE pa.contractid='" . $readonly_contract_id . "' ORDER BY pa.id ASC", 'parking allocations');
  $readonly_billing = readonly_contract_rows("SELECT billing_unit_no AS `Unit`, billing_from AS `From Date`, billing_to AS `To Date`, billing_daily_rate AS `Daily Rate`, billing_monthly_contract_rent AS `Monthly Rent`, billing_remark AS `Remarks`, CASE WHEN is_active=1 THEN 'Active' ELSE 'Inactive' END AS `Status`, bill_sts AS `Bill Status` FROM contract_billing WHERE contract_id='" . $readonly_contract_id . "' ORDER BY billing_from ASC, billing_id ASC", 'contract billing history');

  $readonly_pending_invoices=readonly_contract_rows("SELECT invoice_date AS `Scheduled Date`,invoice_due_date AS `Due Date`,invoice_net_total AS `Amount` FROM cron_invoice WHERE contract_id='".$readonly_contract_id."' AND invoice_type='auto_invoice' ORDER BY invoice_date,invoice_id",'scheduled monthly invoices');
  $readonly_issued_invoices=readonly_contract_rows("SELECT invoice_no AS `Invoice No`,invoice_date AS `Invoice Date`,invoice_due_date AS `Due Date`,invoice_net_total AS `Amount`,balance_amount AS `Balance` FROM invoice WHERE lead_id='".(int)$readonly_contract['contract_booking_id']."' AND invoice_type='auto_invoice' AND COALESCE(is_delete,0)<>1 ORDER BY invoice_date,invoice_id",'issued auto invoices');
  include('../header.php');
  ?>
  <style>
    #gateway-contract-details .box-header .box-title { display:block; font-weight:600; }
    #gateway-contract-details .box-body > div { margin-bottom:10px; overflow-wrap:anywhere; }

#gateway-contract-details {
    padding: 15px;
    background: #f4f6f9;
}

/* Page Header */
.content-header {
    padding: 15px 20px;
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    margin-bottom: 15px;
}

.content-header h1 {
    font-size: 23px;
    font-weight: 600;
    color: #263445;
    margin: 0;
}

.content-header h1 small {
    font-size: 12px;
    color: #64748b;
    background: #e8eef5;
    padding: 4px 10px;
    border-radius: 20px;
    margin-left: 8px;
}

/* Contract Document Button */
.content-header .btn-primary {
    background: #2563eb;
    border-color: #2563eb;
    border-radius: 6px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 500;
    box-shadow: 0 2px 5px rgba(37, 99, 235, 0.15);
}

.content-header .btn-primary:hover {
    background: #1d4ed8;
}

/* Main Information Boxes */
#gateway-contract-details .box {
    border: 1px solid #e5eaf0;
    border-top: 3px solid #2563eb;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    background: #ffffff;
    margin-bottom: 18px;
    overflow: hidden;
}

/* Box Header */
#gateway-contract-details .box-header {
    background: #f8fafc;
    border-bottom: 1px solid #e9edf2;
    padding: 13px 18px;
}

#gateway-contract-details .box-title {
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
}

/* Box Body */
#gateway-contract-details .box-body {
    padding: 18px;
    color: #475569;
    font-size: 13px;
}

/* Information Fields */
#gateway-contract-details .box-body.row > [class*="col-"] {
    margin-bottom: 15px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

#gateway-contract-details .box-body b {
    color: #334155;
    font-weight: 600;
}

/* Tables */
#gateway-contract-details .table-responsive {
    border-radius: 6px;
}

#gateway-contract-details table {
    width: 100%;
    margin-bottom: 0;
    font-size: 12px;
    color: #475569;
    background: #ffffff;
}

#gateway-contract-details table thead th {
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
    padding: 12px 10px;
    border-bottom: 1px solid #dce3ec;
    white-space: nowrap;
}

#gateway-contract-details table tbody td {
    padding: 11px 10px;
    vertical-align: middle;
    border-color: #edf0f4;
}

#gateway-contract-details table tbody tr:hover {
    background: #f8fafc;
}

/* Empty Records */
#gateway-contract-details .text-muted {
    color: #94a3b8;
    font-size: 13px;
    padding: 5px 0;
}

/* Responsive Design */
@media (max-width: 767px) {
    .content-header {
        padding: 12px 15px;
    }

    .content-header h1 {
        font-size: 19px;
    }

    #gateway-contract-details {
        padding: 10px;
    }

    #gateway-contract-details .box-body {
        padding: 13px;
    }

    #gateway-contract-details .box-body.row > [class*="col-"] {
        margin-bottom: 12px;
    }

    #gateway-contract-details table {
        font-size: 11px;
    }
}
  </style>
  <section class="content-header">
    <h1>Contract Details <small>Read only</small></h1>
    <?php /* Contract document for every contract type (2026-12-14) */ { ?>
      <a class="btn btn-primary" target="_blank" rel="noopener" href="view_contract.php?readonly=1&amp;contractid=<?php echo $readonly_contract_id; ?>&amp;document=1">
        <i class="fa fa-file-text-o"></i> View Contract Document
      </a>
    <?php } ?>
  </section>

  <section class="content" id="gateway-contract-details">
    <?php if($readonly_query_errors) { ?><div class="alert alert-warning">Some related contract details could not be loaded. Please contact the administrator.</div><?php } ?>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Lead Plan Details</h3></div><div class="box-body row">
      <div class="col-md-4"><b>Contract No:</b> <?php echo readonly_contract_value(preg_replace('/^CON\//i', strtolower($readonly_contract['contract_type'])==='deal' ? 'SCON/' : 'RCON/', $readonly_contract['contreact_ref_no'])); ?></div>
      <div class="col-md-4"><b>Lead ID:</b> <?php echo readonly_contract_value($readonly_contract['checklist_lead_id']); ?></div>
      <div class="col-md-4"><b>Contract Type:</b> <?php echo readonly_contract_value($readonly_contract['contract_type']); ?></div>
      <div class="col-md-4"><b>Client Name:</b> <?php echo readonly_contract_value($readonly_contract['checklist_salutation'].' '.(!empty($readonly_contract['checklist_name']) ? $readonly_contract['checklist_name'] : $readonly_contract['lead_guest_name'])); ?></div>
      <div class="col-md-4"><b>Contact No:</b> <?php echo readonly_contract_value($readonly_contract['checklist_contact_no']); ?></div>
      <div class="col-md-4"><b>Email:</b> <?php echo readonly_contract_value($readonly_contract['checklist__email']); ?></div>
      <div class="col-md-4"><b>Company:</b> <?php echo readonly_contract_value($readonly_contract['lead_company_name']); ?></div>
      <div class="col-md-4"><b>Alternate Contact:</b> <?php echo readonly_contract_value($readonly_contract['checklist_alter_mobile']); ?></div>
      <div class="col-md-4"><b>Address:</b> <?php echo readonly_contract_value(gw_trim($readonly_contract['lead_address'] . ', ' . $readonly_contract['lead_city'] . ', ' . $readonly_contract['lead_state'] . ', ' . $readonly_contract['lead_country'], ', ')); ?></div>
    </div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Unit Details</h3></div><div class="box-body row">
      <div class="col-md-4"><b>Complex:</b> <?php echo readonly_contract_value($readonly_contract['complex_name']); ?></div>
      <div class="col-md-4"><b>Sub Division:</b> <?php echo readonly_contract_value($readonly_contract['subdivision_name']); ?></div>
      <div class="col-md-4"><b>Unit:</b> <?php echo readonly_contract_value($readonly_contract['unit_no']); ?></div>
      <div class="col-md-4"><b>Complex Address:</b> <?php echo readonly_contract_value($readonly_contract['complex_address']); ?></div>
      <div class="col-md-4"><b>Owner:</b> <?php echo readonly_contract_value($readonly_contract['owner_name']); ?></div>
      <div class="col-md-4"><b>Owner Contact:</b> <?php echo readonly_contract_value($readonly_contract['owner_contact']); ?></div>
      <div class="col-md-4"><b>Secretary:</b> <?php echo readonly_contract_value($readonly_contract['secretaryname']); ?> / <?php echo readonly_contract_value($readonly_contract['secrataty_mobile']); ?></div>
      <div class="col-md-4"><b>Moderator:</b> <?php echo readonly_contract_value($readonly_contract['moderatorname']); ?> / <?php echo readonly_contract_value($readonly_contract['moderator_mobile']); ?></div>
    </div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Contract Unit History</h3></div><div class="box-body"><?php readonly_contract_table($readonly_history); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Contract Details</h3></div><div class="box-body row">
      <div class="col-md-4"><b>Contract Period:</b> <?php echo readonly_contract_value($readonly_contract['contract_checkin']); ?> to <?php echo readonly_contract_value($readonly_contract['contract_check_out']); ?></div>
      <div class="col-md-4"><b>Contract Date / Place:</b> <?php echo readonly_contract_value($readonly_contract['contract_date']); ?> / <?php echo readonly_contract_value($readonly_contract['contract_place']); ?></div>
      <div class="col-md-4"><b>Status / Billing Status:</b> <?php echo readonly_contract_value($readonly_operational_status); ?> / <?php echo readonly_contract_value($readonly_contract['contract_bill_sts']); ?></div>
      <div class="col-md-4"><b>Rent / Sale Amount:</b> <?php echo readonly_contract_value($readonly_contract['contract_sale_amount_or_rent_per']); ?></div>
      <div class="col-md-4"><b>Deposit:</b> <?php echo readonly_contract_value($readonly_contract['contract_deposit']); ?> (Return: <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['deposit_return'],array('1'=>'Yes','2'=>'No'))); ?>)</div>
      <div class="col-md-4"><b>Extension / Termination:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['contract_extension'],array('0'=>'None','1'=>'Extension','2'=>'Termination','3'=>'Other'))); ?> / <?php echo readonly_contract_value($readonly_contract['termination_date']); ?></div>
      <div class="col-md-4"><b>Guests:</b> <?php echo readonly_contract_value($readonly_contract['no_guest']); ?> (Adults: <?php echo readonly_contract_value($readonly_contract['no_adult']); ?>, Children: <?php echo readonly_contract_value($readonly_contract['no_child']); ?>, Pets: <?php echo readonly_contract_value($readonly_contract['no_pets']); ?>)</div>
      <div class="col-md-4"><b>Housekeeping:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['house_keep_status'],array('1'=>'Yes','2'=>'No'))); ?> / <?php echo readonly_contract_value($readonly_contract['house_keep_days']); ?></div>
      <div class="col-md-4"><b>Laundry:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['laundry_status'],array('1'=>'Yes','2'=>'No'))); ?> / <?php echo readonly_contract_value($readonly_contract['laundry_days']); ?></div>
      <div class="col-md-12"><b>Laundry Time Slots:</b> <?php echo gw_htmlspecialchars(gateway_laundry_summary(isset($readonly_contract['laundry_time_slots']) ? $readonly_contract['laundry_time_slots'] : '',$link),ENT_QUOTES,'UTF-8'); ?></div>
    </div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Additional Contract Details</h3></div><div class="box-body row">
      <?php
      $readonly_extra_fields=array('guest_name'=>'Guest Name','contract_unit_no'=>'Contract Unit Number',
        'monthly_contract_rent'=>'Monthly Contract Rent','daily_room_rate'=>'Daily Room Rate',
        'weekly_room_rate'=>'Weekly Room Rate','monthly_room_rate'=>'Monthly Room Rate','contract_room_rent'=>'Room Rent',
        'invoice_desc'=>'Invoice Description','contract_message'=>'Contract Message','contract_memo'=>'Contract Memo',
        'remarks'=>'General Remarks','contract_ext_remarks'=>'Extension Remarks','contract_rate_plan_offer_code'=>'Rate Plan Offer Code',
        'available_credit_limit'=>'Available Credit Limit');
      foreach($readonly_extra_fields as $field=>$label) { if(gw_array_key_exists($field,$readonly_contract)) { ?>
      <div class="col-md-4"><b><?php echo readonly_contract_value($label); ?>:</b><br><?php echo readonly_contract_notes($readonly_contract[$field]); ?></div>
      <?php } } ?>
      <?php foreach(array('daily_rate'=>'Use Daily Rate','contract_status'=>'Contract Enabled','inhouse_status'=>'In House','reserved'=>'Reserved','tax_applicable'=>'Tax Applicable') as $field=>$label) { ?>
      <div class="col-md-4"><b><?php echo readonly_contract_value($label); ?>:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract[$field],array('0'=>'No','1'=>'Yes','2'=>'No'))); ?></div>
      <?php } ?>
      <div class="col-md-4"><b>Template Language:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['contract_template_lang'],array('1'=>'English','2'=>'Chinese'))); ?></div>
      <div class="col-md-4"><b>Notification:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['contract_notification'],array('0'=>'None','1'=>'Daily','2'=>'Weekly','3'=>'Monthly'))); ?></div>
      <div class="col-md-4"><b>Rate Type:</b> <?php echo readonly_contract_value(readonly_contract_choice($readonly_contract['contract_rate_type'],array('0'=>'---','1'=>'Fixed Rate','2'=>'Variable Rate'))); ?></div>
    </div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Deposit History</h3></div><div class="box-body"><?php readonly_contract_table($readonly_deposits); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Billing History</h3></div><div class="box-body"><?php readonly_contract_table($readonly_billing); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Meters</h3></div><div class="box-body"><?php readonly_contract_table($readonly_meters); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Utilities</h3></div><div class="box-body"><?php readonly_contract_table($readonly_utilities); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Contract Items</h3></div><div class="box-body"><?php readonly_contract_table($readonly_items); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Room Occupants</h3></div><div class="box-body"><?php readonly_contract_table($readonly_occupants); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Parking</h3></div><div class="box-body"><?php readonly_contract_table($readonly_parking); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Contract Clause and Notes</h3></div><div class="box-body row">
      <div class="col-md-6"><b>Clause:</b><br><?php echo readonly_contract_notes($readonly_contract['contract_clause']); ?></div>
      <div class="col-md-6"><b>Remarks:</b><br><?php echo readonly_contract_notes($readonly_contract['contract_remarks']); ?></div>
      <div class="col-md-6"><b>Extension Remarks:</b><br><?php echo readonly_contract_notes($readonly_contract['contract_ext_remarks']); ?></div>
      <div class="col-md-6"><b>Witness:</b> <?php echo readonly_contract_value($readonly_contract['witnes_name']); ?> / <?php echo readonly_contract_value($readonly_contract['witnes_tel']); ?><br><b>Witness Details:</b><br><?php echo readonly_contract_notes($readonly_contract['witnes_doc_detail']); ?></div>
      <div class="col-md-6"><b>Witness Document:</b> <?php echo readonly_contract_file_link($readonly_contract['witnes_doc']); ?></div>
      <div class="col-md-6"><b>Contract Document:</b> <?php echo readonly_contract_file_link($readonly_contract['contract_doc']); ?></div>
    </div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Invoice Schedule</h3></div><div class="box-body"><?php readonly_contract_table($readonly_invoices); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Scheduled Invoices (<?php echo gw_count($readonly_pending_invoices); ?>)</h3></div><div class="box-body"><?php readonly_contract_table($readonly_pending_invoices); ?></div></div>
    <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Issued Auto Invoices</h3></div><div class="box-body"><?php readonly_contract_table($readonly_issued_invoices); ?></div></div>
  </section>
  <?php include('../footer.php');
  exit;
}

header('Location: ' . WEB_URL . 'booking/booking_list_final.php');
exit;
