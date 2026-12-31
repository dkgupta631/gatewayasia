<?php require_once __DIR__ . '/../php_compat.php';
/* All Templates: blank preview of a contract template (XXXX = value filled in on the booking).
 *   ?doc=tenancy_form | tenancy_agreement | house_rental | house_rental_ke   fixed Create Contract documents
 *   ?doc=master&id=N                                       template from Masters -> Contract Templates */
session_start();
include(__DIR__ . '/../config.php');
require_once __DIR__ . '/template_helpers.php';
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); exit; }
/* Also open to roles that may edit contracts: the contract template picker on edit_contract.php previews here. */
function gateway_template_preview_contract_editor($link) {
    if (!isset($_SESSION['login_type'])) return false;
    $result = mysql_query("SELECT 1 FROM privileges p JOIN modules m ON m.module_id=p.module
        WHERE p.user_type=" . (int)$_SESSION['login_type'] . " AND p.edit=1 AND m.module_name='Contract' LIMIT 1", $link);
    return $result && mysql_num_rows($result) > 0;
}
if (!gateway_all_templates_allowed($link) && !gateway_template_preview_contract_editor($link)) { http_response_code(403); exit('Access denied.'); }

require_once __DIR__ . '/../booking/tenancy_form_document.php';
require_once __DIR__ . '/../booking/house_rental_document.php';
require_once __DIR__ . '/../booking/tenancy_agreement_document.php';
require_once __DIR__ . '/../contract_template/contract_template_helpers.php';

$doc = isset($_GET['doc']) && is_string($_GET['doc']) ? $_GET['doc'] : '';
$docs = gateway_template_contract_documents();
$title = '';
$css = '';
$body = '';
if (isset($docs[$doc])) {
    $title = $docs[$doc]['name'];
    $css = tf_document_css();
    if ($doc === 'tenancy_form') $body = tf_render_document(array());
    if ($doc === 'house_rental') { $css .= hr_document_css(); $body = hr_render_document(array()); }
    if ($doc === 'house_rental_ke') { $css .= hr_document_css() . hr_ke_document_css(); $body = hr_ke_render_document(array()); }
    if ($doc === 'tenancy_agreement') { $css .= ta_document_css(); $body = ta_render_document(array()); }
} elseif ($doc === 'master') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $result = mysql_query("SELECT * FROM tbl_contract_template WHERE template_id=$id LIMIT 1", $link);
    $row = $result ? mysql_fetch_assoc($result) : false;
    if ($row) {
        $title = $row['template_name'];
        $logo = gw_trim((string)$row['template_logo']) !== '' ? '<img class="gwt-logo" src="' . tf_e(WEB_URL . 'img/upload/' . $row['template_logo']) . '" alt="">' : '';
        $html = gateway_contract_document_html($row['template_header'] . $row['template_body'] . $row['template_footer']);
        $body = '<div class="gwt-master">' . $logo . '<h2>' . tf_e($row['template_name']) . '</h2>'
            . (gw_trim(strip_tags($html)) !== '' ? $html : '<p class="gwt-empty">This template has no text yet. When a contract uses it, the standard contract particulars are printed.</p>')
            . '</div>';
    }
}
if ($title === '') { http_response_code(404); exit('Template not found.'); }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?php echo tf_e($title); ?> – Preview</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy_form.css?v=2">
<style>
<?php echo $css; ?>
html,body{margin:0;background:#e9edf3}
body{padding:24px 0;font-family:"Source Sans Pro",Arial,sans-serif}
.tfdoc{margin:0 auto}
.gwt-master{width:794px;min-height:1123px;margin:0 auto;padding:60px 70px;background:#fff;box-sizing:border-box;box-shadow:0 2px 10px rgba(15,23,42,.12);color:#111;font-size:14px;line-height:1.5}
.gwt-master h2{text-align:center;font-size:20px;margin:0 0 24px}
.gwt-logo{display:block;max-width:180px;max-height:100px;margin:0 auto 18px}
.gwt-empty{color:#64748b;text-align:center;font-style:italic}
</style>
</head>
<body>
<?php echo $body; ?>
<script src="<?php echo WEB_URL; ?>dist/js/gw-contract-pdf.js?v=3"></script>
<script>
(function () {
    var doc = document.querySelector('.tfdoc');
    if (doc && window.gwFitPages) { window.gwFitPages(doc); window.addEventListener('load', function () { window.gwFitPages(doc); }); }
})();
</script>
</body>
</html>
