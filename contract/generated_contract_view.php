<?php require_once __DIR__ . '/../php_compat.php';
/* View Generated Contract (2026-12-28): the saved copy of the contract as it was when its PDF was last generated.
 *   contract/generated_contract_view.php?contractid=N */
session_start();
include(__DIR__ . '/../config.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); exit; }
require_once __DIR__ . '/generated_contract_helpers.php';

$contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
$list_url = WEB_URL . 'contract/contract_list.php';

// Same permission and complex scope as contract_template_view.php.
$login_type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
if ($login_type !== 5) {
    $r = mysql_query("SELECT p.`list` FROM privileges p INNER JOIN modules m ON m.module_id=p.module
        WHERE p.user_type='" . $login_type . "' AND m.module_name='Contract' LIMIT 1", $link);
    $a = $r ? mysql_fetch_assoc($r) : false;
    if (!$a || (int)$a['list'] !== 1) { header('Location: ' . WEB_URL . 'dashboard.php?ad=acd'); exit; }
}
$scope = '1=1';
if ($login_type === 1) {
    $ids = array();
    $r = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id='" . (int)$_SESSION['objLogin']['user_id'] . "'", $link);
    while ($r && ($p = mysql_fetch_assoc($r))) {
        if (preg_match_all('/PMS_DEV[0-9]+_([0-9]+)/', (string)$p['property_code'], $m)) foreach ($m[1] as $b) $ids[] = (int)$b;
    }
    $ids = gw_array_values(gw_array_unique(gw_array_filter($ids)));
    $scope = $ids ? 'bc.bldid IN (' . gw_implode(',', $ids) . ')' : '1=0';
} elseif (gw_num($login_type) > 5) {
    require_once __DIR__ . '/../gw_staff_access.php';
    $scope = gw_staff_building_scope('bc.bldid');
}
$r = mysql_query("SELECT c.contreact_ref_no, c.contract_type, COALESCE(NULLIF(l.guest_name,''), NULLIF(l.checklist_name,''), NULLIF(c.guest_name,''), '') AS client_name
    FROM tbl_contract c
    LEFT JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id
    LEFT JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id
    LEFT JOIN contract_unit_history lu ON lu.cuh_id=(SELECT MAX(mv.cuh_id) FROM contract_unit_history mv WHERE mv.contract_id=c.contract_id)
    LEFT JOIN tbl_add_unit uc ON uc.uid=COALESCE(NULLIF(lu.unit,0),NULLIF(c.contract_entity_id,0),NULLIF(h.history_unit,0))
    LEFT JOIN tbl_add_building_info bc ON bc.bldid=uc.building_id
    WHERE c.contract_id=$contract_id AND ($scope) LIMIT 1", $link);
$contract = $r ? mysql_fetch_assoc($r) : false;
if (!$contract) { header('Location: ' . $list_url); exit; }

$r = @mysql_query("SELECT * FROM tbl_contract_generated WHERE contract_id=$contract_id ORDER BY generated_id DESC LIMIT 1", $link);
$copy = $r ? mysql_fetch_assoc($r) : false;
$generate_url = WEB_URL . 'contract/view_contract.php?readonly=1&document=1&contractid=' . $contract_id;
if (!$copy) { header('Location: ' . $generate_url); exit; } // not generated yet

$template = $copy['doc_kind'] === 'template';
$e = function ($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$ref = preg_replace('/^CON\//i', strtolower((string)$contract['contract_type']) === 'deal' ? 'SCON/' : 'RCON/', gw_trim((string)$contract['contreact_ref_no']));
if ($ref === '') $ref = '#' . $contract_id;
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $e($copy['doc_title'] . ' – ' . $ref); ?></title>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>dist/font-awesome/css/font-awesome.min.css">
<?php if ($template) { ?><link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=2">
<?php } else { ?><link rel="stylesheet" href="<?php echo WEB_URL; ?>dist/css/gateway-document-fonts.css?v=20261201" data-gateway-document-fonts><?php } ?>
<style>
<?php echo $copy['doc_css']; ?>
html,body{margin:0;padding:0;background:#e9edf3}
.gc-bar,.gc-bar *{box-sizing:border-box}
.gc-bar{position:sticky;top:0;z-index:50;background:#fff;border-bottom:1px solid #dfe5ef;box-shadow:0 2px 8px rgba(15,23,42,.06);font-family:"Source Sans Pro","Segoe UI",Arial,sans-serif;color:#1f2d4d}
.gc-in{max-width:1100px;margin:0 auto;padding:12px 18px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.gc-ico{width:40px;height:40px;border-radius:9px;background:#364978;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;flex:none}
.gc-head{flex:1;min-width:240px}
.gc-title{font-size:17px;font-weight:700;line-height:1.25}
.gc-badge{display:inline-block;margin-left:8px;padding:1px 9px;border-radius:10px;background:#16a34a;color:#fff;font-size:11px;line-height:1.6;vertical-align:middle}
.gc-meta{font-size:12px;color:#64748b;margin-top:3px;display:flex;gap:4px 14px;flex-wrap:wrap}
.gc-meta b{color:#334155;font-weight:600}
.gc-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center;font-size:12px}
.gc-btn{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 14px;border-radius:7px;border:1px solid #c9d3e6;background:#fff;color:#364978;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;font-family:inherit}
.gc-btn:hover,.gc-btn:focus{background:#eef2f9;border-color:#364978}
.gc-btn-primary{background:#364978;border-color:#364978;color:#fff}
.gc-btn-primary:hover,.gc-btn-primary:focus{background:#2a3a61;color:#fff}
.gc-btn:disabled{opacity:.6;cursor:wait}
.gc-doc{padding:18px 0 40px;overflow-x:auto}
.gc-doc .tfdoc{margin:0 auto;width:794px}
@media print{.gc-bar{display:none!important}html,body{background:#fff}.gc-doc{padding:0;overflow:visible}}
</style>
</head>
<body>
<div class="gc-bar"><div class="gc-in">
  <div class="gc-ico"><i class="fa fa-file-text-o"></i></div>
  <div class="gc-head">
    <div class="gc-title"><?php echo $e($copy['doc_title']); ?><span class="gc-badge">Generated</span></div>
    <div class="gc-meta">
      <span>Contract <b><?php echo $e($ref); ?></b></span>
      <?php if (gw_trim($contract['client_name']) !== '') { ?><span>Client <b><?php echo $e($contract['client_name']); ?></b></span><?php } ?>
      <span>Generated by <b><?php echo $e($copy['generated_by_name']); ?></b> · <?php echo $e(gw_date('d M Y, h:i A', gw_strtotime($copy['generated_at']))); ?></span>
    </div>
  </div>
  <div class="gc-actions">
    <span role="status" id="gcPdf-status"></span>
    <a class="gc-btn" href="<?php echo $e($generate_url); ?>" title="Open the current contract to generate a new PDF"><i class="fa fa-refresh"></i> Generate Again</a>
    <button type="button" class="gc-btn" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
    <button type="button" class="gc-btn gc-btn-primary" id="gcPdf"><i class="fa fa-download"></i> Download PDF</button>
  </div>
</div></div>

<div class="gc-doc" id="gcDoc"><?php
  echo $template ? $copy['doc_html'] : '<article class="gw-contract-document" id="gateway-contract-document">' . $copy['doc_html'] . '</article>'; ?></div>

<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/vendor/html-to-image-1.11.13.js"></script>
<?php if ($template) { ?>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=3"></script>
<script>
(function () {
  var doc = document.querySelector('#gcDoc .tfdoc'), btn = document.getElementById('gcPdf');
  doc.classList.add('tf-final');
  function fit() { window.gwFitPages(doc); }
  fit(); window.addEventListener('load', fit);
  btn.addEventListener('click', function () {
    var html = btn.innerHTML;
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Preparing PDF…';
    window.gwContractPdf(doc, <?php echo json_encode($copy['file_name'], JSON_HEX_TAG); ?>).catch(function (err) {
      alert(err && err.message ? err.message : 'Could not create the PDF.');
    }).then(function () { btn.disabled = false; btn.innerHTML = html; });
  });
})();
</script>
<?php } else { ?>
<script src="<?php echo WEB_URL; ?>dist/js/gateway-document-pdf.js?v=20261228"></script>
<script>
gatewayBindDocumentPdf({ documentId: 'gateway-contract-document', buttonId: 'gcPdf', layoutClass: 'gw-contract-pdf',
  keepTogether: 'img, tr, h1, h2, h3, h4, p, li', filename: <?php echo json_encode($copy['file_name'], JSON_HEX_TAG); ?>, printOnRemoteImage: true });
</script>
<?php } ?>
</body>
</html>
