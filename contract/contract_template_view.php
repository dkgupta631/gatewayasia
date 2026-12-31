<?php require_once __DIR__ . '/../php_compat.php';
/* View Contract with the contract's chosen template (2026-12-24).
 *   contract/contract_template_view.php?contractid=N
 * Opened from contract/view_contract.php?document=1 when the contract has a template saved in
 * Edit Contract → Unit Details → Contract Template. Shows that template filled from the contract's booking,
 * with Edit Template (the template's fill-in page), Preview (full screen) and Generate PDF.
 * A contract without a saved template goes to the standard contract view instead. */
session_start();
include(__DIR__ . '/../config.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); exit; }

$contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
$default_url = WEB_URL . 'contract/view_contract.php?readonly=1&document=1&default=1&contractid=' . $contract_id;
if (gw_num($contract_id) <= 0) { header('Location: ' . WEB_URL . 'contract/contract_list.php?type=deal'); exit; }

// Same permission as view_contract.php: Contract list.
$login_type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
if ($login_type !== 5) {
    $r = mysql_query("SELECT p.`list` FROM privileges p INNER JOIN modules m ON m.module_id=p.module
        WHERE p.user_type='" . $login_type . "' AND m.module_name='Contract' LIMIT 1", $link);
    $a = $r ? mysql_fetch_assoc($r) : false;
    if (!$a || (int)$a['list'] !== 1) { header('Location: ' . WEB_URL . 'booking/booking_list_final.php'); exit; }
}

require_once __DIR__ . '/contract_template_choice.php';
$choice = gateway_ct_choice_get($contract_id, $link);
if (!$choice) { header('Location: ' . $default_url); exit; }

// Same complex scope as view_contract.php.
$scope = '1=1';
$user_id = (int)$_SESSION['objLogin']['user_id'];
if ($login_type === 1) {
    $ids = array();
    $r = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id='" . $user_id . "'", $link);
    while ($r && ($p = mysql_fetch_assoc($r))) {
        if (preg_match_all('/PMS_DEV[0-9]+_([0-9]+)/', (string)$p['property_code'], $m)) foreach ($m[1] as $b) $ids[] = (int)$b;
    }
    $ids = gw_array_values(gw_array_unique(gw_array_filter($ids)));
    $scope = $ids ? 'bc.bldid IN (' . gw_implode(',', $ids) . ')' : '1=0';
} elseif (gw_num($login_type) > 5) {
    require_once __DIR__ . '/../gw_staff_access.php';
    $scope = gw_staff_building_scope('bc.bldid');
}
$r = mysql_query("SELECT c.contract_id, c.contreact_ref_no, c.contract_type, h.checklist_forin_id AS checklist_id,
        COALESCE(bc.name,'') AS complex_name, COALESCE(uc.unit_no,'') AS unit_no
    FROM tbl_contract c
    LEFT JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id
    LEFT JOIN contract_unit_history lu ON lu.cuh_id=(SELECT MAX(mv.cuh_id) FROM contract_unit_history mv WHERE mv.contract_id=c.contract_id)
    LEFT JOIN tbl_add_unit uc ON uc.uid=COALESCE(NULLIF(lu.unit,0),NULLIF(c.contract_entity_id,0),NULLIF(h.history_unit,0))
    LEFT JOIN tbl_add_building_info bc ON bc.bldid=uc.building_id
    WHERE c.contract_id=$contract_id AND ($scope) LIMIT 1", $link);
$contract = $r ? mysql_fetch_assoc($r) : false;
if (!$contract) { header('Location: ' . WEB_URL . 'booking/booking_list_final.php'); exit; }
$checklist_id = (int)$contract['checklist_id'];

/* The chosen template, filled from the booking exactly as its fill-in page does. */
$key = (string)$choice['template_key'];
$docs = gateway_template_contract_documents();
$doc = array('error' => '');
require_once __DIR__ . '/../booking/tenancy_form_lib.php';
require_once __DIR__ . '/../booking/tenancy_form_document.php';
if (gw_num($checklist_id) <= 0 || !isset($docs[$key])) {
    $doc['error'] = gw_num($checklist_id) <= 0 ? 'This contract has no booking to fill the template from.' : 'The saved template is no longer available.';
} elseif ($key === 'tenancy_form') {
    $ctx = tf_load_context($checklist_id, $link);
    if ($ctx) {
        $form = tf_form_data($ctx);
        $doc = gw_num($doc) + gw_num( array('css' => tf_document_css(), 'html' => tf_render_document($form), 'saved' => (int)$ctx['saved_id'] > 0,
            'edit' => 'booking/tenancy_form.php?checklist_id=', 'file' => tf_pdf_name('TenancyForm', $form['tenant_name'], $checklist_id)));
    }
} elseif ($key === 'tenancy_agreement') {
    require_once __DIR__ . '/../booking/tenancy_agreement_document.php';
    $ctx = cd_load_context($checklist_id, 'tenancy_agreement', $link);
    if ($ctx) {
        $form = gw_array_merge(ta_defaults($ctx), $ctx['saved']);
        $doc = gw_num($doc) + gw_num( array('css' => tf_document_css() . ta_document_css(), 'html' => ta_render_document($form), 'saved' => (int)$ctx['saved_id'] > 0,
            'edit' => 'booking/tenancy_agreement_form.php?checklist_id=', 'file' => tf_pdf_name('TenancyOffice', $form['tenant_company'], $checklist_id)));
    }
} else { // house_rental, house_rental_ke
    require_once __DIR__ . '/../booking/house_rental_document.php';
    $ke = $key === 'house_rental_ke';
    $ctx = cd_load_context($checklist_id, $key, $link);
    if ($ctx) {
        $form = gw_array_merge(hr_defaults($ctx), $ctx['saved']);
        $doc = gw_num($doc) + gw_num( array('css' => tf_document_css() . hr_document_css() . ($ke ? hr_ke_document_css() : ''),
            'html' => $ke ? hr_ke_render_document($form) : hr_render_document($form), 'saved' => (int)$ctx['saved_id'] > 0,
            'edit' => 'booking/' . ($ke ? 'house_rental_ke_form.php' : 'house_rental_form.php') . '?checklist_id=',
            'file' => tf_pdf_name($ke ? 'HouseRental-KhmerEnglish' : 'HouseRentalAgreement', $form['tenant_name'], $checklist_id)));
    }
}
if ($doc['error'] === '' && !isset($doc['html'])) $doc['error'] = 'The booking this contract was made from could not be found.';

$biller_name = '';
$r = mysql_query('SELECT company_name FROM biller_profiles WHERE biller_profile_id=' . (int)$choice['biller_profile_id'] . ' LIMIT 1', $link);
if ($r && ($b = mysql_fetch_assoc($r))) $biller_name = (string)$b['company_name'];
$title = isset($docs[$key]) ? $docs[$key]['name'] : $key;
$cn = isset($docs[$key]) ? $docs[$key]['cn'] : '';
$e = function ($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$ref = gw_trim((string)$contract['contreact_ref_no']) !== '' ? $contract['contreact_ref_no'] : '#' . $contract_id;
require_once __DIR__ . '/generated_contract_helpers.php';
if ($doc['error'] === '') gateway_generated_contract_handle_post($contract_id, 'template', $title, $doc['file'] . '.pdf', $doc['css'], $doc['html'], $link);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $e($title . ' – ' . $ref); ?></title>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>dist/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=2">
<style>
<?php echo isset($doc['css']) ? $doc['css'] : ''; ?>
html,body{margin:0;background:#e9edf3;font-family:"Source Sans Pro","Segoe UI",Arial,sans-serif;color:#1f2d4d}
.cv-bar{position:sticky;top:0;z-index:50;background:#fff;border-bottom:1px solid #dfe5ef;box-shadow:0 2px 8px rgba(15,23,42,.06)}
.cv-bar-in{max-width:1100px;margin:0 auto;padding:12px 18px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.cv-ico{width:40px;height:40px;border-radius:9px;background:#364978;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;flex:none}
.cv-head{flex:1;min-width:240px}
.cv-title{font-size:17px;font-weight:700;line-height:1.25}
.cv-title small{font-size:13px;font-weight:400;color:#7a879c;margin-left:6px}
.cv-meta{font-size:12px;color:#64748b;margin-top:3px;display:flex;gap:6px 14px;flex-wrap:wrap}
.cv-meta b{color:#334155;font-weight:600}
.cv-actions{display:flex;gap:8px;flex-wrap:wrap}
.cv-btn{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 14px;border-radius:7px;border:1px solid #c9d3e6;background:#fff;color:#364978;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;font-family:inherit;transition:background-color .15s,border-color .15s,color .15s}
.cv-btn:hover,.cv-btn:focus{background:#eef2f9;border-color:#364978;color:#2a3a61;outline:none;text-decoration:none}
.cv-btn-primary{background:#364978;border-color:#364978;color:#fff}
.cv-btn-primary:hover,.cv-btn-primary:focus{background:#2a3a61;border-color:#2a3a61;color:#fff}
.cv-btn:disabled{opacity:.6;cursor:wait}
.cv-wrap{max-width:1100px;margin:0 auto;padding:16px 18px 40px}
.cv-note{display:flex;gap:10px;align-items:flex-start;padding:10px 14px;margin:0 auto 14px;max-width:794px;border-radius:8px;font-size:13px;line-height:1.45;background:#eef3fb;border:1px solid #d7e1f2;color:#334a74}
.cv-note.is-warn{background:#fff8eb;border-color:#f3dcae;color:#8a5300}
.cv-note.is-error{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.cv-note.is-ok{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.cv-note[hidden]{display:none}
.cv-note a{color:inherit;font-weight:700}
.cv-doc{display:flex;justify-content:center}
.cv-doc .tfdoc{margin:0 auto}
.cv-pv[hidden]{display:none!important}
.cv-pv{position:fixed;inset:0;z-index:100;background:rgba(15,23,42,.85);display:flex;flex-direction:column}
.cv-pv-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 18px;background:#364978;color:#fff;font-weight:600}
.cv-pv-bar .cv-btn{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.35);color:#fff}
.cv-pv-bar .cv-btn:hover{background:rgba(255,255,255,.22)}
.cv-pv-body{flex:1;overflow:auto;padding:18px 0}
.cv-pv-scale{margin:0 auto;width:794px}
@media print{.cv-bar,.cv-note,.cv-pv{display:none!important}body{background:#fff}}
</style>
</head>
<body>
<div class="cv-bar">
  <div class="cv-bar-in">
    <div class="cv-ico"><i class="fa fa-file-text-o"></i></div>
    <div class="cv-head">
      <div class="cv-title"><?php echo $e($title); ?><?php if ($cn !== '') { ?><small><?php echo $e($cn); ?></small><?php } ?></div>
      <div class="cv-meta">
        <span>Contract <b><?php echo $e($ref); ?></b></span>
        <?php if ($biller_name !== '') { ?><span>Biller <b><?php echo $e($biller_name); ?></b></span><?php } ?>
        <?php if (gw_trim($contract['complex_name'] . $contract['unit_no']) !== '') { ?><span>Unit <b><?php echo $e(gw_trim($contract['complex_name'] . ' / ' . $contract['unit_no'], ' /')); ?></b></span><?php } ?>
        <span>Template chosen by <b><?php echo $e($choice['chosen_by_name'] !== '' ? $choice['chosen_by_name'] : 'Unknown user'); ?></b> · <?php echo $e(gateway_ct_choice_date($choice['chosen_at'])); ?></span>
      </div>
    </div>
    <div class="cv-actions">
      <a class="cv-btn" href="<?php echo $e($default_url); ?>" title="The standard contract view with all contract details"><i class="fa fa-list-alt"></i> Contract Details</a>
      <?php if ($doc['error'] === '') { ?>
      <a class="cv-btn" href="<?php echo $e(WEB_URL . $doc['edit'] . $checklist_id); ?>" title="Fill in or change this template's values"><i class="fa fa-pencil"></i> Edit Template</a>
      <button type="button" class="cv-btn" id="cvPreview"><i class="fa fa-eye"></i> Preview</button>
      <button type="button" class="cv-btn cv-btn-primary" id="cvPdf"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
      <?php } ?>
    </div>
  </div>
</div>

<div class="cv-wrap">
  <div class="cv-note is-ok" id="cvGenerated" role="status" hidden><i class="fa fa-check-circle"></i><div>The contract PDF was generated. <a href="#">View Generated Contract</a></div></div>
  <?php if ($doc['error'] !== '') { ?>
    <div class="cv-note is-error"><i class="fa fa-exclamation-circle"></i><div><?php echo $e($doc['error']); ?> <a href="<?php echo $e($default_url); ?>">Open the standard contract view</a>.</div></div>
  <?php } else { ?>
    <?php if (!$doc['saved']) { ?>
    <div class="cv-note is-warn"><i class="fa fa-info-circle"></i><div>This <?php echo $e($title); ?> has not been filled in yet: the values come from the booking and empty places show as XXXX.
      <a href="<?php echo $e(WEB_URL . $doc['edit'] . $checklist_id); ?>">Edit Template</a> to fill it in.</div></div>
    <?php } ?>
    <div class="cv-doc" id="cvDocHost"><?php echo $doc['html']; ?></div>
  <?php } ?>
</div>

<div class="cv-pv" id="cvPv" hidden role="dialog" aria-modal="true" aria-label="Preview">
  <div class="cv-pv-bar">
    <span><i class="fa fa-eye"></i> <?php echo $e($title); ?> – Preview</span>
    <span class="cv-actions">
      <button type="button" class="cv-btn" id="cvPdf2"><i class="fa fa-file-pdf-o"></i> Generate PDF</button>
      <button type="button" class="cv-btn" id="cvPvClose"><i class="fa fa-times"></i> Close</button>
    </span>
  </div>
  <div class="cv-pv-body"><div class="cv-pv-scale" id="cvPvScale"></div></div>
</div>

<?php if ($doc['error'] === '') { ?>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=3"></script>
<?php echo gateway_generated_contract_script($contract_id, 'template', $doc['css'], $doc['html']); ?>
<script>
(function () {
  var doc = document.querySelector('#cvDocHost .tfdoc');
  if (!doc) return;
  doc.classList.add('tf-final'); // print look: no field highlighting
  function fit() { if (window.gwFitPages) window.gwFitPages(doc); }
  fit(); window.addEventListener('load', fit);

  var pv = document.getElementById('cvPv'), scale = document.getElementById('cvPvScale'), body = pv.querySelector('.cv-pv-body');
  function zoom() { var z = Math.min(1.25, (body.clientWidth - 32) / 794); scale.style.zoom = z > 0 ? z : 1; }
  document.getElementById('cvPreview').addEventListener('click', function () {
    scale.innerHTML = ''; scale.appendChild(doc.cloneNode(true));
    pv.hidden = false; document.body.style.overflow = 'hidden'; zoom(); body.scrollTop = 0;
  });
  function closePv() { pv.hidden = true; document.body.style.overflow = ''; scale.innerHTML = ''; }
  document.getElementById('cvPvClose').addEventListener('click', closePv);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !pv.hidden) closePv(); });
  window.addEventListener('resize', function () { if (!pv.hidden) zoom(); });

  var fileName = <?php echo json_encode($doc['file'] . '.pdf'); ?>;
  function pdf(btn) {
    var html = btn.innerHTML;
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating PDF…';
    // keep a copy of what was generated: contract_list.php then shows View Generated Contract
    window.gwContractPdf(doc, fileName).then(window.gwContractGenerated).then(function (url) {
      var note = document.getElementById('cvGenerated');
      note.querySelector('a').href = url; note.hidden = false;
    }).catch(function (err) {
      alert(err && err.message ? err.message : 'Could not generate the PDF.');
    }).then(function () { btn.disabled = false; btn.innerHTML = html; });
  }
  ['cvPdf', 'cvPdf2'].forEach(function (id) { var b = document.getElementById(id); b.addEventListener('click', function () { pdf(b); }); });
})();
</script>
<?php } ?>
</body>
</html>
