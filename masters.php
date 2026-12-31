<?php require_once __DIR__ . '/php_compat.php';
include('header.php');
if(!isset($_SESSION['objLogin'])){
  header('Location: ' . WEB_URL . 'logout.php');
  die();
}
?>
<style>
  .masters-page { padding: 25px 30px 45px; }
  .masters-page h1 { color:#243d70; margin:0 0 22px; font-size:26px; }
  .masters-grid { display:grid; grid-template-columns:repeat(3,minmax(220px,1fr)); gap:20px; }
  .masters-card { background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,.12); padding:18px 20px; }
  .masters-card h3 { margin:0 0 10px; padding-bottom:10px; border-bottom:1px solid #e2e6ef; color:#19366c; font-size:18px; }
  .masters-card a { display:block; padding:8px 0; color:#29477e; text-decoration:none; }
  .masters-card a:hover { color:#f36f21; }
  @media(max-width:900px){ .masters-grid { grid-template-columns:1fr; } }
</style>
<section class="content-header"><h1>Masters</h1></section>
<section class="content masters-page">
  <div class="masters-grid">
    <div class="masters-card"><h3>PMS</h3>
      <a href="<?php echo WEB_URL; ?>floor/floorlist.php">Sub Division Settings</a>
      <a href="<?php echo WEB_URL; ?>unit_types/unittypelist.php">Unit Types List</a>
      <a href="<?php echo WEB_URL; ?>unit/unit_profiles.php">Unit Profile Settings</a>
      <a href="<?php echo WEB_URL; ?>tax/index.php">Tax Settings</a>
      <?php if (gw_in_array((int)$_SESSION['login_type'], array(1,5), true) && empty($_SESSION['objLogin']['subadmin'])) { ?>
      <a href="<?php echo WEB_URL; ?>setting/exchange_rate.php">Exchange Rate (USD / KHR)</a>
      <?php } ?>
      <a href="<?php echo WEB_URL; ?>contractpayments/payment_modes.php">Payment Mode Settings</a>
    </div>
    <div class="masters-card"><h3>CRM</h3>
      <a href="<?php echo WEB_URL; ?>contract_template/contract_temp_list.php">Contract Templates</a>
      <a href="<?php echo WEB_URL; ?>setting/leadsource.php">Lead Source</a>
      <a href="<?php echo WEB_URL; ?>setting/leadstatus.php">Lead Status</a>
      <a href="<?php echo WEB_URL; ?>setting/lead_type_setup.php">Lead Type</a>
      <a href="<?php echo WEB_URL; ?>setting/utility.php">Utility</a>
      <a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_main_stage.php">Lead Stage Types</a>
      <a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_sub_stage.php">Lead Sub Types</a>
      <a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_objection_types.php">Lead Objection Types</a>
      <a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_rquirement_types.php">Requirement Types</a>
      <a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_customerpurpose_types.php">Customer Purpose Types</a>
      <a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_location_types.php">Location Types</a>
    </div>
    <div class="masters-card"><h3>BMMS</h3>
      <a href="<?php echo WEB_URL; ?>bmms/master/asset_types.php">Asset Type</a>
      <a href="<?php echo WEB_URL; ?>bmms/master/vendors.php">Vendor</a>
      <a href="<?php echo WEB_URL; ?>bmms/master/service_types.php">Type of Service</a>
      <a href="<?php echo WEB_URL; ?>bmms/master/wo_items.php">WO Items</a>
      <a href="<?php echo WEB_URL; ?>bmms/master/financial_year.php">Financial Year Settings</a>
    </div>
    <div class="masters-card"><h3>House Keeping</h3>
      <a href="<?php echo WEB_URL; ?>house_keeping/hkrs_service_type_list.php">Service Type Settings</a>
      <a href="<?php echo WEB_URL; ?>house_keeping/hkrs_timeslot_list.php">Time Slot Settings</a>
    </div>
    <div class="masters-card"><h3>Concierge</h3>
      <a href="<?php echo WEB_URL; ?>concierge/all_security_types.php">Security Types</a>
      <a href="<?php echo WEB_URL; ?>concierge/all_action_types.php">Action Types</a>
      <a href="<?php echo WEB_URL; ?>concierge/all_request_types.php">Request Types</a>
    </div>
  </div>
</section>
<?php include('footer.php'); ?>
