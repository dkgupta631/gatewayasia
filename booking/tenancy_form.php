<?php require_once __DIR__ . '/../php_compat.php';
/* Tenancy Form (租赁意向书) – fill-in page.
 * The biller fills the template's XXXX places; Preview shows the finished document,
 * Generate PDF saves and downloads it. Document layout: booking/tenancy_form_document.php. */
require_once __DIR__ . '/tenancy_form_lib.php';
require_once __DIR__ . '/tenancy_form_document.php';

// AJAX save (before any page output)
if (isset($_POST['tf_ajax'])) {
    session_start();
    include(__DIR__ . '/../config.php');
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['objLogin'])) { echo json_encode(array('ok' => false, 'error' => 'Your session has expired. Please log in again.')); exit; }
    $ctx = tf_load_context(isset($_POST['checklist_id']) ? $_POST['checklist_id'] : 0, $link);
    if (!$ctx) { echo json_encode(array('ok' => false, 'error' => 'Booking not found.')); exit; }
    $res = tf_save($ctx, $link);
    $out = array('ok' => $res['ok']);
    if ($res['ok']) {
        $out['id'] = $res['id'];
        $out['preview_url'] = WEB_URL . 'booking/tenancy_form_preview.php?id=' . $res['id'];
        $out['files'] = array();
        foreach (tf_upload_fields() as $k => $x) $out['files'][$k] = tf_upload_url($res['data'][$k]);
    } else {
        $out['error'] = $res['error'];
    }
    echo json_encode($out);
    exit;
}

include('../header.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); die(); }

$checklist_id = isset($_GET['checklist_id']) ? (int)$_GET['checklist_id'] : (isset($_POST['checklist_id']) ? (int)$_POST['checklist_id'] : 0);
if (gw_num($checklist_id) <= 0) { echo '<script>location.replace(' . json_encode(WEB_URL . 'booking/checklist.php?srh_show_type=Deal&type=rental') . ');</script>'; exit; }
$ctx = tf_load_context($checklist_id, $link);
if (!$ctx) { echo '<section class="content"><div class="alert alert-danger">Booking not found.</div></section>'; include('../footer.php'); exit; }

if (isset($_POST['close_tenancy_editing'])) {
    $err = tf_close_editing($ctx, $link);
    if ($err === '') $ctx = tf_load_context($checklist_id, $link);
    else $error = $err;
}
$form = tf_form_data($ctx);
$closed = $ctx['closed'];
$unit_label = gw_trim(($form['floor_no'] !== '' ? $form['floor_no'] . 'F ' : '') . ($form['unit_no'] !== '' ? '#' . $form['unit_no'] : ''));

function tfi($form, $key, $label, $opts = array()) {
    $type = isset($opts['type']) ? $opts['type'] : 'text';
    $col = isset($opts['col']) ? $opts['col'] : 'col-sm-6';
    $hint = isset($opts['hint']) ? '<small class="tfb-hint">' . $opts['hint'] . '</small>' : '';
    $extra = isset($opts['attrs']) ? ' ' . $opts['attrs'] : '';
    $val = tf_e(isset($form[$key]) ? $form[$key] : '');
    $id = 'tf_' . $key;
    if ($type === 'textarea') {
        $input = '<textarea class="form-control" id="' . $id . '" name="' . $key . '" rows="2"' . $extra . '>' . $val . '</textarea>';
    } else {
        $input = '<input type="' . $type . '" class="form-control" id="' . $id . '" name="' . $key . '" value="' . $val . '" autocomplete="off"' . $extra . '>';
    }
    if (isset($opts['addon'])) $input = '<div class="input-group">' . $input . '<span class="input-group-addon">' . $opts['addon'] . '</span></div>';
    if (isset($opts['prefix'])) $input = '<div class="input-group"><span class="input-group-addon">' . $opts['prefix'] . '</span>' . $input . '</div>';
    echo '<div class="' . $col . '"><div class="tfb-field"><label for="' . $id . '">' . $label . '</label>' . $input . $hint . '</div></div>';
}

function tf_file_field($form, $key, $label, $accept, $note) {
    $file = $form[$key];
    $url = tf_upload_url($file);
    echo '<div class="col-sm-6"><div class="tfb-field tfb-file" data-key="' . $key . '"><label for="tf_' . $key . '">' . $label . '</label>'
        . '<input type="file" class="form-control" id="tf_' . $key . '" name="' . $key . '" accept="' . $accept . '">'
        . '<small class="tfb-hint">' . $note . '</small>'
        . '<div class="tfb-current"' . ($url ? '' : ' style="display:none"') . '><i class="fa fa-paperclip"></i> <a target="_blank" href="' . tf_e($url) . '">' . tf_e($file) . '</a>'
        . ' <label class="tfb-remove"><input type="checkbox" name="remove_' . $key . '" value="1"> Remove</label></div></div></div>';
}
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=1">
<style><?php echo tf_document_css(); ?></style>

<section class="content-header">
    <h1>Tenancy Form <small>租赁意向书</small></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?php echo WEB_URL; ?>booking/checklist.php?srh_show_type=Deal&type=rental">Rental Deals</a></li>
        <li class="active">Tenancy Form</li>
    </ol>
</section>

<section class="content tfb">
    <?php if (isset($error)) echo '<div class="alert alert-danger">' . tf_e($error) . '</div>'; ?>
    <?php if ($closed) { ?><div class="alert alert-warning"><i class="fa fa-lock"></i> Editing is closed for this tenancy form. You can still preview it and generate the PDF.</div><?php } ?>

    <div class="tfb-grid">
      <form id="tfForm" class="tfb-main" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="checklist_id" value="<?php echo $checklist_id; ?>">
        <?php if ($closed) echo '<fieldset disabled>'; ?>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num"><i class="fa fa-file-text-o"></i></span><div><h3>Document</h3><p>Date and serial number printed at the top of the form</p></div></div>
          <div class="row">
            <?php tfi($form, 'form_date', '日期 Date', array('type' => 'date', 'hint' => 'Shown as 2026年6月17日')); ?>
            <?php tfi($form, 'form_number', 'S/N'); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">1</span><div><h3>意向方信息 Parties' Information</h3><p>Tenant details. The landlord block is fixed in the template.</p></div></div>
          <div class="tfb-landlord">
            <div class="tfb-landlord-t"><i class="fa fa-building-o"></i> Landlord (fixed)</div>
            <div>PREMIER FACILITY MANAGEMENT CO., LTD · CAMBODIA · Reg. 00049157 · VAT K005-902100405</div>
            <div>No. 743, Street No. 128, Phum 9, Tuek L'ak Muoy, Tuol Kouk, Phnom Penh, 12156, Cambodia · (+855) 96-4383838 · josephchoo@thegateway-cambodia.com</div>
          </div>
          <div class="row">
            <?php tfi($form, 'tenant_name', '姓名 / 名称 Tenant Name'); ?>
            <?php tfi($form, 'tenant_representative', 'Rep (Representative)'); ?>
            <?php tfi($form, 'tenant_nationality', '国籍 Nationality'); ?>
            <?php tfi($form, 'tenant_company_no', '公司注册编号 Company Reg. No.'); ?>
            <?php tfi($form, 'tenant_vat_no', '税务注册编号 VAT TIN No.'); ?>
            <?php tfi($form, 'tenant_phone', '联系电话 Contact Phone'); ?>
            <?php tfi($form, 'tenant_email', '电子邮箱 Email Address', array('type' => 'email')); ?>
            <?php tfi($form, 'tenant_address', '联系地址 Contact Address', array('type' => 'textarea')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">2</span><div><h3>意向租赁物业信息 Leased Premises</h3><p>The Gateway Office Tower – address is fixed in the template</p></div></div>
          <div class="row">
            <?php tfi($form, 'floor_no', '楼层 Floor', array('col' => 'col-sm-4', 'addon' => 'F', 'hint' => 'e.g. 21')); ?>
            <?php tfi($form, 'unit_no', '单元 Unit No.', array('col' => 'col-sm-4', 'prefix' => '#')); ?>
            <?php tfi($form, 'gross_floor_area', '建筑面积 Gross Floor Area', array('col' => 'col-sm-4', 'type' => 'number', 'addon' => 'sqm', 'attrs' => 'min="0" step="0.01"')); ?>
            <div class="col-sm-12"><div class="tfb-field"><label>用途 Intended Use</label>
              <div class="tfb-seg">
                <label><input type="radio" name="intended_use" value="Office" <?php echo $form['intended_use'] !== 'Other' ? 'checked' : ''; ?>> 办公 Office</label>
                <label><input type="radio" name="intended_use" value="Other" <?php echo $form['intended_use'] === 'Other' ? 'checked' : ''; ?>> 其他 Other</label>
              </div>
              <input type="text" class="form-control tfb-other" id="tf_other_use" name="other_use" placeholder="Describe the other use" value="<?php echo tf_e($form['other_use']); ?>">
            </div></div>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">3</span><div><h3>租赁核心条款 Core Lease Terms</h3><p>Months, rate per sqm and deposit are calculated for you – you can still change them</p></div></div>
          <div class="tfb-sub">租赁期限 Lease Term</div>
          <div class="row">
            <?php tfi($form, 'lease_start_date', 'From', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php tfi($form, 'lease_end_date', 'To', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php tfi($form, 'lease_term_months', 'Months', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0"', 'addon' => '个月')); ?>
          </div>
          <div class="tfb-sub">免租装修期 Free Fitting-out Period</div>
          <div class="row">
            <?php tfi($form, 'fitting_out_start_date', 'From', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php tfi($form, 'fitting_out_end_date', 'To', array('col' => 'col-sm-4', 'type' => 'date')); ?>
            <?php tfi($form, 'fitting_out_months', 'Months', array('col' => 'col-sm-4', 'type' => 'number', 'attrs' => 'min="0"', 'addon' => '个月')); ?>
          </div>
          <div class="tfb-sub">租金及保证金 Rent &amp; Deposit</div>
          <div class="row">
            <?php tfi($form, 'rent_amount', '租金 Monthly Rent', array('col' => 'col-sm-6', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => 'USD', 'addon' => '/month')); ?>
            <?php tfi($form, 'rent_per_sqm', 'Rate per sqm', array('col' => 'col-sm-6', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => '$', 'addon' => '/sqm')); ?>
            <?php tfi($form, 'deposit_months', '保证金 Deposit (months of rent)', array('col' => 'col-sm-6', 'type' => 'number', 'attrs' => 'min="0" step="0.5"', 'addon' => 'months')); ?>
            <?php tfi($form, 'deposit_amount', 'Deposit Amount', array('col' => 'col-sm-6', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'prefix' => 'USD')); ?>
          </div>
          <div class="tfb-sub">银行账户信息 Bank Account Details</div>
          <div class="row">
            <?php tfi($form, 'bank_account_name', '账户名称 Account Name'); ?>
            <?php tfi($form, 'bank_account_no', '账号 Account No.'); ?>
            <?php tfi($form, 'bank_name', '银行名称 Bank Name'); ?>
            <?php tfi($form, 'swift_code', 'Swift 代码 Swift Code'); ?>
            <?php tfi($form, 'bank_address', '银行地址 Bank Address', array('col' => 'col-sm-12')); ?>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num">4</span><div><h3>物业其他信息 Other Information</h3><p>Fees, parking and services are fixed in the template</p></div></div>
          <div class="row">
            <div class="col-sm-12"><div class="tfb-field"><label>物业费 Management Fee ($3/sqm)</label>
              <div class="tfb-seg">
                <label><input type="radio" name="management_fee_basis" value="Inclusive" <?php echo $form['management_fee_basis'] !== 'Exclusive' ? 'checked' : ''; ?>> Inclusive</label>
                <label><input type="radio" name="management_fee_basis" value="Exclusive" <?php echo $form['management_fee_basis'] === 'Exclusive' ? 'checked' : ''; ?>> Exclusive</label>
              </div>
            </div></div>
          </div>
        </div>

        <div class="tfb-card">
          <div class="tfb-card-h"><span class="tfb-num"><i class="fa fa-paperclip"></i></span><div><h3>租赁单位 Leased Units &amp; Tenant Document</h3><p>Images are placed on the last page of the PDF (JPG, PNG or GIF, max 5 MB)</p></div></div>
          <div class="row">
            <?php tf_file_field($form, 'leased_units_layout', 'Leased Units – layout plan', '.jpg,.jpeg,.png,.gif,.pdf', 'Image, or PDF (attached by name)'); ?>
            <?php tf_file_field($form, 'tenant_document', 'Tenant Document – registration details', '.jpg,.jpeg,.png,.gif,.pdf', 'Image, or PDF (attached by name)'); ?>
            <?php tf_file_field($form, 'photo_1', 'Pic 1', 'image/jpeg,image/png,image/gif', 'Image'); ?>
            <?php tf_file_field($form, 'photo_2', 'Pic 2', 'image/jpeg,image/png,image/gif', 'Image'); ?>
          </div>
        </div>
        <?php if ($closed) echo '</fieldset>'; ?>
      </form>

      <aside class="tfb-side">
        <div class="tfb-card tfb-sticky">
          <div class="tfb-sum-t">Booking #<?php echo $checklist_id; ?></div>
          <div class="tfb-sum-name"><?php echo tf_e($form['tenant_name'] !== '' ? $form['tenant_name'] : 'Tenant'); ?></div>
          <div class="tfb-sum-unit"><i class="fa fa-map-marker"></i> The Gateway Office Tower<?php echo $unit_label !== '' ? ' · ' . tf_e($unit_label) : ''; ?></div>
          <div class="tfb-progress"><div class="tfb-progress-l"><span>Completed</span><b id="tfProgressTxt">0 / 0</b></div><div class="tfb-bar"><i id="tfProgressBar"></i></div></div>
          <div class="tfb-status" id="tfStatus"><?php echo $ctx['saved_id'] ? '<i class="fa fa-check-circle"></i> Saved' : '<i class="fa fa-circle-o"></i> Not saved yet'; ?></div>
          <div class="tfb-actions">
            <button type="button" class="tfb-btn tfb-btn-ghost" id="tfPreviewBtn"><i class="fa fa-eye"></i> Preview</button>
            <?php if (!$closed) { ?><button type="button" class="tfb-btn tfb-btn-light" id="tfSaveBtn"><i class="fa fa-floppy-o"></i> Save Draft</button><?php } ?>
            <button type="button" class="tfb-btn tfb-btn-primary" id="tfPdfBtn"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
          </div>
          <?php if ($ctx['saved_id'] && !$closed) { ?>
          <form method="post" class="tfb-close" onsubmit="return confirm('Close editing permanently? This tenancy form cannot be edited again.');">
            <input type="hidden" name="checklist_id" value="<?php echo $checklist_id; ?>">
            <button type="submit" name="close_tenancy_editing" value="1"><i class="fa fa-lock"></i> Close editing</button>
          </form>
          <?php } ?>
          <a class="tfb-back" href="<?php echo WEB_URL; ?>booking/checklist.php?srh_show_type=Deal&type=rental"><i class="fa fa-angle-left"></i> Back to Rental Deals</a>
        </div>
      </aside>
    </div>
</section>

<!-- Preview -->
<div class="tfp" id="tfPreview" role="dialog" aria-modal="true" aria-labelledby="tfPreviewTitle" hidden>
  <div class="tfp-bar">
    <div class="tfp-title" id="tfPreviewTitle"><i class="fa fa-file-text-o"></i> Tenancy Form – Preview <span id="tfEmptyNote"></span></div>
    <div class="tfp-tools">
      <button type="button" class="tfb-btn tfb-btn-primary" id="tfPdfBtn2"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
      <button type="button" class="tfp-close" id="tfPreviewClose" aria-label="Close preview">&times;</button>
    </div>
  </div>
  <div class="tfp-body"><div class="tfp-scale" id="tfDocWrap"><?php echo tf_render_document($form); ?></div></div>
</div>

<script>
window.TF_CONFIG = {
    saveUrl: <?php echo json_encode(WEB_URL . 'booking/tenancy_form.php'); ?>,
    closed: <?php echo $closed ? 'true' : 'false'; ?>,
    fileKey: 'tenant_name',
    filePrefix: 'TenancyForm',
    fileName: <?php echo json_encode(tf_pdf_name('TenancyForm', $form['tenant_name'], $checklist_id)); ?>
};
</script>
<script src="<?php echo WEB_URL; ?>dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=2"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-tenancy-form.js?v=6"></script>
<?php include('../footer.php'); ?>
