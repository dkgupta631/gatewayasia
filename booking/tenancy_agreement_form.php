<?php require_once __DIR__ . '/../php_compat.php';
/* Tenancy Agreement – fill-in page (same flow as the Tenancy Form and House Rental Agreement). */
require_once __DIR__ . '/tenancy_agreement_document.php';
define('TA_TYPE', 'tenancy_agreement');

if (isset($_POST['tf_ajax'])) {
    session_start();
    include(__DIR__ . '/../config.php');
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['objLogin'])) { echo json_encode(array('ok' => false, 'error' => 'Your session has expired. Please log in again.')); exit; }
    $ctx = cd_load_context(isset($_POST['checklist_id']) ? $_POST['checklist_id'] : 0, TA_TYPE, $link);
    if (!$ctx) { echo json_encode(array('ok' => false, 'error' => 'Booking not found.')); exit; }
    $data = gw_array_merge(ta_defaults($ctx), $ctx['saved']);
    $res = cd_save($ctx, $data, ta_text_fields(), ta_upload_fields(), 'unit_no', $link);
    $out = array('ok' => $res['ok'], 'files' => array());
    if ($res['ok']) $out['id'] = $res['id'];
    else { $out['error'] = $res['error']; if (!empty($res['no_table'])) $out['no_table'] = true; }
    echo json_encode($out);
    exit;
}

include('../header.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); die(); }
$checklist_id = isset($_GET['checklist_id']) ? (int)$_GET['checklist_id'] : 0;
$ctx = cd_load_context($checklist_id, TA_TYPE, $link);
if (!$ctx) { echo '<section class="content"><div class="alert alert-danger">Booking not found.</div></section>'; include('../footer.php'); exit; }
$form = gw_array_merge(ta_defaults($ctx), $ctx['saved']);
$storage = cd_table_ready($link);

function tai($form, $key, $label, $opts = array()) {
    $type = isset($opts['type']) ? $opts['type'] : 'text';
    $col = isset($opts['col']) ? $opts['col'] : 'col-sm-6';
    $hint = isset($opts['hint']) ? '<small class="tfb-hint">' . $opts['hint'] . '</small>' : '';
    $extra = isset($opts['attrs']) ? ' ' . $opts['attrs'] : '';
    $val = tf_e(isset($form[$key]) ? $form[$key] : '');
    $id = 'tf_' . $key;
    if ($type === 'textarea') {
        $input = '<textarea class="form-control" id="' . $id . '" name="' . $key . '" rows="2">' . $val . '</textarea>';
    } else {
        $input = '<input type="' . $type . '" class="form-control" id="' . $id . '" name="' . $key . '" value="' . $val . '" autocomplete="off"' . $extra . '>';
    }
    if (isset($opts['addon'])) $input = '<div class="input-group">' . $input . '<span class="input-group-addon">' . $opts['addon'] . '</span></div>';
    if (isset($opts['prefix'])) $input = '<div class="input-group"><span class="input-group-addon">' . $opts['prefix'] . '</span>' . $input . '</div>';
    echo '<div class="' . $col . '"><div class="tfb-field"><label for="' . $id . '">' . $label . '</label>' . $input . $hint . '</div></div>';
}
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=2">
<style><?php echo tf_document_css() . ta_document_css(); ?></style>

<section class="content-header">
    <h1>Tenancy Office <small>កិច្ចព្រមព្រៀងជួល</small></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?php echo WEB_URL; ?>unit/biller_profiles.php?profile_type=owner">Biller Profiles</a></li>
        <li class="active">Tenancy Office</li>
    </ol>
</section>

<section class="content tfb">
    <?php if (!$storage) { ?><div class="alert alert-warning"><i class="fa fa-info-circle"></i> Saving is not set up yet for this agreement. You can fill it in, preview it and generate the PDF, but the values are not stored.</div><?php } ?>
    <div class="tfb-grid">
      <form id="tfForm" class="tfb-main" method="post" novalidate>
        <input type="hidden" name="checklist_id" value="<?php echo $checklist_id; ?>">

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num"><i class="fa fa-file-text-o"></i></span><div><h3>Agreement</h3><p>Party A (PREMIER FACILITY MANAGEMENT CO., LTD.) is fixed in the template</p></div></div>
          <div class="row">
            <?php tai($form, 'agreement_date', 'Agreement made on', array('type' => 'date', 'hint' => 'Printed as "1st day of July 2026"')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">B</span><div><h3>Party B – Tenant</h3><p>Shown under "AND" and in the signature block</p></div></div>
          <div class="row">
            <?php tai($form, 'tenant_company', 'Tenant company / name'); ?>
            <?php tai($form, 'tenant_reg_no', 'Co. Reg No.', array('hint' => 'e.g. 1000XXXXXX')); ?>
            <?php tai($form, 'tenant_address', 'Address', array('type' => 'textarea', 'col' => 'col-sm-12')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">1</span><div><h3>Articles 1–3 · Premises &amp; Term</h3><p>Months and the months in words are worked out from the dates – you can still change them</p></div></div>
          <div class="row">
            <?php tai($form, 'unit_no', 'Unit', array('prefix' => '#', 'hint' => 'The Gateway Office Tower unit')); ?>
            <?php tai($form, 'area_sqm', 'Area (approx.)', array('type' => 'number', 'attrs' => 'min="0" step="0.01"', 'addon' => 'sqm')); ?>
            <?php tai($form, 'start_date', 'Commence from', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php tai($form, 'end_date', 'To', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php tai($form, 'term_months', 'Term', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0"', 'addon' => 'months')); ?>
            <?php tai($form, 'term_words', 'Term in words', array('col' => 'col-sm-8', 'hint' => 'e.g. Thirty-Six')); ?>
            <?php tai($form, 'free_months', 'Free renovation period', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0"', 'addon' => 'month')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">4</span><div><h3>Articles 4–5 · Rent &amp; Deposit</h3><p>Amounts in words are written for you</p></div></div>
          <div class="row">
            <?php tai($form, 'rent_amount', 'Monthly gross rent', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => 'USD')); ?>
            <?php tai($form, 'rent_words', 'Rent in words', array('col' => 'col-sm-8', 'prefix' => 'US Dollar')); ?>
            <div class="col-sm-12"><div class="tfb-field"><label>VAT – Service Charge</label>
              <div class="tfb-seg">
                <label><input type="radio" name="vat_basis" value="Exclusive" <?php echo $form['vat_basis'] !== 'Inclusive' ? 'checked' : ''; ?>> Exclusive</label>
                <label><input type="radio" name="vat_basis" value="Inclusive" <?php echo $form['vat_basis'] === 'Inclusive' ? 'checked' : ''; ?>> Inclusive</label>
              </div>
            </div></div>
            <?php tai($form, 'deposit_amount', 'Security deposit', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => 'USD')); ?>
            <?php tai($form, 'deposit_words', 'Deposit in words', array('col' => 'col-sm-8', 'prefix' => 'US Dollars')); ?>
          </div>
        </div>
      </form>

      <aside class="tfb-side">
        <div class="tfb-card tfb-sticky">
          <div class="tfb-sum-t">Booking #<?php echo $checklist_id; ?></div>
          <div class="tfb-sum-name"><?php echo tf_e($form['tenant_company'] !== '' ? $form['tenant_company'] : 'Tenant'); ?></div>
          <div class="tfb-sum-unit"><i class="fa fa-map-marker"></i> The Gateway Office Tower<?php echo $form['unit_no'] !== '' ? ' · Unit #' . tf_e($form['unit_no']) : ''; ?></div>
          <div class="tfb-progress"><div class="tfb-progress-l"><span>Completed</span><b id="tfProgressTxt">0 / 0</b></div><div class="tfb-bar"><i id="tfProgressBar"></i></div></div>
          <div class="tfb-status" id="tfStatus"><?php echo $ctx['saved_id'] ? '<i class="fa fa-check-circle"></i> Saved' : '<i class="fa fa-circle-o"></i> Not saved yet'; ?></div>
          <div class="tfb-actions">
            <button type="button" class="tfb-btn tfb-btn-ghost" id="tfPreviewBtn"><i class="fa fa-eye"></i> Preview</button>
            <?php if ($storage) { ?><button type="button" class="tfb-btn tfb-btn-light" id="tfSaveBtn"><i class="fa fa-floppy-o"></i> Save Draft</button><?php } ?>
            <button type="button" class="tfb-btn tfb-btn-primary" id="tfPdfBtn"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
          </div>
          <a class="tfb-back" href="<?php echo WEB_URL; ?>unit/biller_profiles.php?profile_type=owner"><i class="fa fa-angle-left"></i> Back to Biller Profiles</a>
        </div>
      </aside>
    </div>
</section>

<div class="tfp" id="tfPreview" role="dialog" aria-modal="true" aria-labelledby="tfPreviewTitle" hidden>
  <div class="tfp-bar">
    <div class="tfp-title" id="tfPreviewTitle"><i class="fa fa-file-text-o"></i> Tenancy Office – Preview <span id="tfEmptyNote"></span></div>
    <div class="tfp-tools">
      <button type="button" class="tfb-btn tfb-btn-primary" id="tfPdfBtn2"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
      <button type="button" class="tfp-close" id="tfPreviewClose" aria-label="Close preview">&times;</button>
    </div>
  </div>
  <div class="tfp-body"><div class="tfp-scale" id="tfDocWrap"><?php echo ta_render_document($form); ?></div></div>
</div>

<script>
window.TF_CONFIG = {
    saveUrl: <?php echo json_encode(WEB_URL . 'booking/tenancy_agreement_form.php'); ?>,
    closed: false,
    required: <?php echo json_encode(ta_required_fields()); ?>,
    fileKey: 'tenant_company',
    filePrefix: 'TenancyOffice',
    fileName: <?php echo json_encode(tf_pdf_name('TenancyOffice', $form['tenant_company'], $checklist_id)); ?>,
    calc: function (name, api) {
        if (name === 'start_date' || name === 'end_date') {
            var m = api.monthsBetween(api.val('start_date'), api.val('end_date'));
            if (m !== '') { api.setVal('term_months', m); name = 'term_months'; }
        }
        if (name === 'term_months') {
            var t = parseInt(api.val('term_months'), 10);
            api.setVal('term_words', t > 0 ? api.enWords(t) : '');
        }
        if (name === 'rent_amount') {
            var r = parseFloat(api.val('rent_amount'));
            api.setVal('rent_words', r > 0 ? api.enWords(r) : '');
        }
        if (name === 'deposit_amount') {
            var d = parseFloat(api.val('deposit_amount'));
            api.setVal('deposit_words', d > 0 ? api.enWords(d) : '');
        }
    }
};
</script>
<script src="<?php echo WEB_URL; ?>dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=2"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-tenancy-form.js?v=6"></script>
<?php include('../footer.php'); ?>
