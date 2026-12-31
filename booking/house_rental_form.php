<?php require_once __DIR__ . '/../php_compat.php';
/* House Rental Agreement – fill-in page (same flow as the Tenancy Form):
 * fill the template's XX places, Preview the finished agreement, Generate PDF (saves first).
 * Also serves House Rental (Khmer & English): booking/house_rental_ke_form.php sets HR_KE first;
 * that variant has no Chinese fields and its own saved row (doc type house_rental_ke). */
require_once __DIR__ . '/house_rental_document.php';
if (!defined('HR_KE')) define('HR_KE', false);
define('HR_TYPE', HR_KE ? 'house_rental_ke' : 'house_rental');
define('HR_PAGE', HR_KE ? 'house_rental_ke_form.php' : 'house_rental_form.php');
define('HR_TITLE', HR_KE ? 'House Rental (Khmer &amp; English)' : 'House Rental Agreement');
define('HR_PREFIX', HR_KE ? 'HouseRental-KhmerEnglish' : 'HouseRentalAgreement');
$hr_text_fields = HR_KE ? hr_ke_text_fields() : hr_text_fields();
$hr_required = HR_KE ? hr_ke_required_fields() : hr_required_fields();

if (isset($_POST['tf_ajax'])) {
    session_start();
    include(__DIR__ . '/../config.php');
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['objLogin'])) { echo json_encode(array('ok' => false, 'error' => 'Your session has expired. Please log in again.')); exit; }
    $ctx = cd_load_context(isset($_POST['checklist_id']) ? $_POST['checklist_id'] : 0, HR_TYPE, $link);
    if (!$ctx) { echo json_encode(array('ok' => false, 'error' => 'Booking not found.')); exit; }
    $data = gw_array_merge(hr_defaults($ctx), $ctx['saved']);
    $res = cd_save($ctx, $data, $hr_text_fields,hr_upload_fields(), 'unit_no', $link);
    $out = array('ok' => $res['ok']);
    if ($res['ok']) {
        $out['id'] = $res['id'];
        $out['files'] = array();
        foreach (hr_upload_fields() as $k => $x) $out['files'][$k] = cd_upload_url($res['data'][$k]);
    } else {
        $out['error'] = $res['error'];
        if (!empty($res['no_table'])) $out['no_table'] = true;
    }
    echo json_encode($out);
    exit;
}

include('../header.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); die(); }
$checklist_id = isset($_GET['checklist_id']) ? (int)$_GET['checklist_id'] : 0;
$ctx = cd_load_context($checklist_id, HR_TYPE, $link);
if (!$ctx) { echo '<section class="content"><div class="alert alert-danger">Booking not found.</div></section>'; include('../footer.php'); exit; }
$form = gw_array_merge(hr_defaults($ctx), $ctx['saved']);
$storage = cd_table_ready($link);

function hri($form, $key, $label, $opts = array()) {
    $type = isset($opts['type']) ? $opts['type'] : 'text';
    $col = isset($opts['col']) ? $opts['col'] : 'col-sm-6';
    $hint = isset($opts['hint']) ? '<small class="tfb-hint">' . $opts['hint'] . '</small>' : '';
    $extra = isset($opts['attrs']) ? ' ' . $opts['attrs'] : '';
    $val = tf_e(isset($form[$key]) ? $form[$key] : '');
    $id = 'tf_' . $key;
    if ($type === 'select') {
        $input = '<select class="form-control" id="' . $id . '" name="' . $key . '">';
        foreach ($opts['options'] as $o) $input .= '<option' . ((string)$form[$key] === $o ? ' selected' : '') . '>' . tf_e($o) . '</option>';
        $input .= '</select>';
    } else {
        $input = '<input type="' . $type . '" class="form-control" id="' . $id . '" name="' . $key . '" value="' . $val . '" autocomplete="off"' . $extra . '>';
    }
    if (isset($opts['addon'])) $input = '<div class="input-group">' . $input . '<span class="input-group-addon">' . $opts['addon'] . '</span></div>';
    if (isset($opts['prefix'])) $input = '<div class="input-group"><span class="input-group-addon">' . $opts['prefix'] . '</span>' . $input . '</div>';
    echo '<div class="' . $col . '"><div class="tfb-field"><label for="' . $id . '">' . $label . '</label>' . $input . $hint . '</div></div>';
}
function hr_file_field($form, $key, $label, $accept, $note) {
    $file = $form[$key];
    $url = cd_upload_url($file);
    echo '<div class="col-sm-6"><div class="tfb-field tfb-file" data-key="' . $key . '"><label for="tf_' . $key . '">' . $label . '</label>'
        . '<input type="file" class="form-control" id="tf_' . $key . '" name="' . $key . '" accept="' . $accept . '">'
        . '<small class="tfb-hint">' . $note . '</small>'
        . '<div class="tfb-current"' . ($url ? '' : ' style="display:none"') . '><i class="fa fa-paperclip"></i> <a target="_blank" href="' . tf_e($url) . '">' . tf_e($file) . '</a>'
        . ' <label class="tfb-remove"><input type="checkbox" name="remove_' . $key . '" value="1"> Remove</label></div></div></div>';
}
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=2">
<style><?php echo tf_document_css() . hr_document_css() . (HR_KE ? hr_ke_document_css() : ''); ?></style>

<section class="content-header">
    <h1><?php echo HR_TITLE; ?> <small><?php echo HR_KE ? 'កិច្ចសន្យាជួលផ្ទះ' : '租赁合同'; ?></small></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?php echo WEB_URL; ?>unit/biller_profiles.php?profile_type=owner">Biller Profiles</a></li>
        <li class="active"><?php echo HR_TITLE; ?></li>
    </ol>
</section>

<section class="content tfb">
    <?php if (!$storage) { ?><div class="alert alert-warning"><i class="fa fa-info-circle"></i> Saving is not set up yet for this agreement. You can fill it in, preview it and generate the PDF, but the values are not stored.</div><?php } ?>
    <div class="tfb-grid">
      <form id="tfForm" class="tfb-main" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="checklist_id" value="<?php echo $checklist_id; ?>">

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">A</span><div><h3>Party A – Lessor</h3><p>Mr. YIV YICHHAI and his ID are fixed in the template. Only his unit number is filled in.</p></div></div>
          <div class="row">
            <?php hri($form, 'lessor_unit', 'Lessor address – Unit #', array('prefix' => '#', 'hint' => 'The Gateway Residential Tower unit, e.g. 18-04')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">B</span><div><h3>Party B – Lessee / Tenant</h3><p>Printed in the <?php echo HR_KE ? 'Khmer and English' : 'English and Chinese'; ?> paragraphs</p></div></div>
          <div class="row">
            <?php hri($form, 'tenant_title', 'Title', array('type' => 'select', 'options' => array('Mr.', 'Ms.', 'Mrs.', 'Miss'), 'col' => 'col-sm-3')); ?>
            <?php hri($form, 'tenant_name', HR_KE ? 'Name' : 'Name (English)', array('col' => 'col-sm-5')); ?>
            <?php hri($form, 'tenant_gender', 'Gender', array('type' => 'select', 'options' => array('Male', 'Female'), 'col' => 'col-sm-4')); ?>
            <?php if (HR_KE) { ?>
            <?php hri($form, 'passport_no', 'Passport No.'); ?>
            <?php hri($form, 'tenant_nationality', 'Nationality', array('hint' => 'e.g. Chinese')); ?>
            <?php } else { ?>
            <?php hri($form, 'tenant_name_cn', '承租人 Name in Chinese', array('hint' => 'Leave empty to use the English name')); ?>
            <?php hri($form, 'passport_no', 'Passport No. 护照号码'); ?>
            <?php hri($form, 'tenant_nationality', 'Nationality (English)', array('hint' => 'e.g. Chinese')); ?>
            <?php hri($form, 'tenant_nationality_cn', '国籍 Nationality (Chinese)', array('hint' => 'e.g. 中国')); ?>
            <?php } ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">1</span><div><h3>Section 1–3 · Unit, Rent &amp; Term</h3><p>Months are worked out from the dates – you can still change them</p></div></div>
          <div class="row">
            <?php hri($form, 'unit_no', 'Condo Unit leased', array('col' => 'col-sm-6', 'hint' => 'e.g. 18-04')); ?>
            <?php hri($form, 'rent_amount', (HR_KE ? 'Monthly Rent' : 'Monthly Rent 月租金'), array('col' => 'col-sm-6', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => 'USD', 'addon' => '/month', 'hint' => 'Inclusive of management fee, weekly cleaning and wifi')); ?>
            <?php hri($form, 'start_date', 'Rental term – From', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php hri($form, 'end_date', 'To', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php hri($form, 'term_months', 'Months', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0"', 'addon' => 'months')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">4</span><div><h3>Section 4 · Rental Deposit</h3><p>One month's rent by default; the amount in words is written for you</p></div></div>
          <div class="row">
            <?php hri($form, 'deposit_amount', 'Deposit Amount', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => 'USD')); ?>
            <?php hri($form, 'deposit_words_en', 'In words (English)', array('col' => 'col-sm-8', 'addon' => 'dollars')); ?>
            <?php if (!HR_KE) hri($form, 'deposit_words_cn', '大写金额 In words (Chinese)', array('col' => 'col-sm-8', 'addon' => '美元整')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num"><i class="fa fa-paperclip"></i></span><div><h3>Tenant Identity &amp; Room Photos</h3><p>Placed on the last page (JPG, PNG or GIF, max 5 MB)</p></div></div>
          <div class="row">
            <?php hr_file_field($form, 'tenant_identity', 'Tenant identity details (passport / ID)', '.jpg,.jpeg,.png,.gif,.pdf', 'Image, or PDF (attached by name)'); ?>
            <?php hr_file_field($form, 'room_photo_1', 'Room photo 1', 'image/jpeg,image/png,image/gif', 'Image'); ?>
            <?php hr_file_field($form, 'room_photo_2', 'Room photo 2', 'image/jpeg,image/png,image/gif', 'Image'); ?>
          </div>
        </div>
      </form>

      <aside class="tfb-side">
        <div class="tfb-card tfb-sticky">
          <div class="tfb-sum-t">Booking #<?php echo $checklist_id; ?></div>
          <div class="tfb-sum-name"><?php echo tf_e($form['tenant_name'] !== '' ? $form['tenant_name'] : 'Tenant'); ?></div>
          <div class="tfb-sum-unit"><i class="fa fa-map-marker"></i> The Gateway Residential Tower<?php echo $form['unit_no'] !== '' ? ' · Unit ' . tf_e($form['unit_no']) : ''; ?></div>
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
    <div class="tfp-title" id="tfPreviewTitle"><i class="fa fa-file-text-o"></i> <?php echo HR_TITLE; ?> – Preview <span id="tfEmptyNote"></span></div>
    <div class="tfp-tools">
      <button type="button" class="tfb-btn tfb-btn-primary" id="tfPdfBtn2"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
      <button type="button" class="tfp-close" id="tfPreviewClose" aria-label="Close preview">&times;</button>
    </div>
  </div>
  <div class="tfp-body"><div class="tfp-scale" id="tfDocWrap"><?php echo HR_KE ? hr_ke_render_document($form) : hr_render_document($form); ?></div></div>
</div>

<script>
(function () {
    window.TF_CONFIG = {
        saveUrl: <?php echo json_encode(WEB_URL . 'booking/' . HR_PAGE); ?>,
        closed: false,
        required: <?php echo json_encode($hr_required); ?>,
        fileKey: 'tenant_name',
        filePrefix: <?php echo json_encode(HR_PREFIX); ?>,
        fileName: <?php echo json_encode(tf_pdf_name(HR_PREFIX, $form['tenant_name'], $checklist_id)); ?>,
        calc: function (name, api) {
            if (name === 'start_date' || name === 'end_date') {
                var m = api.monthsBetween(api.val('start_date'), api.val('end_date'));
                if (m !== '') api.setVal('term_months', m);
            }
            if (name === 'rent_amount') {
                var r = parseFloat(api.val('rent_amount'));
                if (r > 0) { api.setVal('deposit_amount', api.round2(r)); name = 'deposit_amount'; }
            }
            if (name === 'deposit_amount') {
                var d = parseFloat(api.val('deposit_amount'));
                api.setVal('deposit_words_en', d > 0 ? api.enWords(d) : '');
                api.setVal('deposit_words_cn', d > 0 ? api.cnWords(d) : '');
            }
        }
    };
})();
</script>
<script src="<?php echo WEB_URL; ?>dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=3"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-tenancy-form.js?v=6"></script>
<?php include('../footer.php'); ?>
