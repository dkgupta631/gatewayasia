<?php
/* Saved Tenancy Form – finished document with Generate PDF. */
require_once __DIR__ . '/tenancy_form_lib.php';
require_once __DIR__ . '/tenancy_form_document.php';
include('../header.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); die(); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$record = tf_row("SELECT * FROM tbl_tenancy_form WHERE tenancy_form_id='$id' LIMIT 1", $link);
if (!$record) { echo '<section class="content"><div class="alert alert-danger">Tenancy form not found.</div></section>'; include('../footer.php'); exit; }
$data = json_decode($record['form_data'], true);
if (!is_array($data)) $data = array();
$closed = !empty($data['editing_closed']);
$file = tf_pdf_name('TenancyForm', isset($data['tenant_name']) ? $data['tenant_name'] : '', $id);
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=1">
<style><?php echo tf_document_css(); ?>
.tfv-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:18px}
.tfv-bar h1{margin:0;font-size:22px;font-weight:700;color:#0f172a}
.tfv-bar h1 small{font-size:13px;color:#64748b;margin-left:6px}
.tfv-tools{display:flex;gap:8px;flex-wrap:wrap}
.tfv-doc{overflow-x:auto;padding:4px 0 20px}
@media print{.main-header,.main-sidebar,.main-footer,.tfv-bar,#gw-bottom-nav{display:none!important}.content-wrapper{margin:0!important;padding:0!important}.tfv-doc{overflow:visible;padding:0}}
</style>
<section class="content tfb">
  <div class="tfv-bar">
    <h1>Tenancy Form <small><?php echo tf_e(isset($data['form_number']) ? $data['form_number'] : ''); ?><?php echo $closed ? ' · <i class="fa fa-lock"></i> Final' : ''; ?></small></h1>
    <div class="tfv-tools">
      <a class="tfb-btn tfb-btn-ghost" href="<?php echo WEB_URL; ?>booking/tenancy_form.php?checklist_id=<?php echo (int)$record['checklist_id']; ?>"><i class="fa fa-pencil"></i> <?php echo $closed ? 'Open Form' : 'Edit Form'; ?></a>
      <button type="button" class="tfb-btn tfb-btn-ghost" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
      <button type="button" class="tfb-btn tfb-btn-primary" id="tfvPdf"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
    </div>
  </div>
  <div class="tfv-doc" id="tfvDoc"><?php echo tf_render_document($data, true); ?></div>
</section>
<script src="<?php echo WEB_URL; ?>dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=2"></script>
<script>
(function () {
    var btn = document.getElementById('tfvPdf');
    var doc = document.querySelector('#tfvDoc .tfdoc');
    function run() {
        var html = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating PDF…';
        window.gwContractPdf(doc, <?php echo json_encode($file . '.pdf'); ?>)
            .catch(function (e) { alert(e && e.message ? e.message : 'Could not generate the PDF.'); })
            .then(function () { btn.disabled = false; btn.innerHTML = html; });
    }
    btn.addEventListener('click', run);
    window.addEventListener('load', function () { window.gwFitPages(doc); });
    window.gwFitPages(doc);
    if (/[?&]pdf=1/.test(location.search)) window.addEventListener('load', run);
})();
</script>
<?php include('../footer.php'); ?>
