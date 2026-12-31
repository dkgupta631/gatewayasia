<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
require_once __DIR__.'/receipt_document.php';
require_once __DIR__.'/invoice_payment_summary.php';

if (!isset($_SESSION['objLogin'])) {
    header('Location: '.WEB_URL.'logout.php');
    exit;
}

if (!gateway_document_has_permission(gateway_document_module_privileges('Receipt', $link), 'list')) {
    http_response_code(403);
    exit('Receipt access denied.');
}
$document_complex_scope = gateway_document_complex_scope('b.bldid');
$receipt_creator_scope = gateway_document_creator_scope('r', isset($role_qu) ? $role_qu : array());
$invoice_creator_scope = gateway_document_creator_scope('i', isset($role_qu) ? $role_qu : array());
$document_is_admin = (int)$_SESSION['login_type'] === 5;
$receipt_active_scope = $document_is_admin ? '1=1' : 'COALESCE(r.is_delete,0)<>1';
$invoice_active_scope = $document_is_admin ? '1=1' : 'COALESCE(i.is_delete,0)<>1';
$receipt_id = isset($_GET['id']) && is_scalar($_GET['id']) ? (int)$_GET['id'] : 0;
$receipt_result = gw_num($receipt_id) > 0 ? mysql_query(
    "SELECT r.*, u.unit_no, b.ownername AS gateway_document_developer
     FROM receipt r
     LEFT JOIN tbl_add_unit u ON u.uid=r.receipt_unit
     LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(r.receipt_complex,0))
     WHERE r.receipt_id=$receipt_id AND ($document_complex_scope)
       AND ($receipt_creator_scope) AND ($receipt_active_scope) LIMIT 1", $link
) : false;
$receipt = $receipt_result ? mysql_fetch_assoc($receipt_result) : false;
// Generate Receipt preview (add_receipt.php): the receipt as it would be issued for this invoice. Nothing is saved.
$is_draft_receipt = false;
if ($receipt_id === 0 && isset($_GET['preview_invoice']) && is_scalar($_GET['preview_invoice'])
    && gateway_document_has_permission(gateway_document_module_privileges('Receipt', $link), 'add')) {
    $draft_result = mysql_query("SELECT i.invoice_id AS invoice_no, i.lead_id, i.deal_id, i.invoice_unit AS receipt_unit,
            i.invoice_complex AS receipt_complex, i.balance_amount AS receipt_net_amount_paid,
            u.unit_no, b.ownername AS gateway_document_developer
         FROM invoice i
         LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
         LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
         WHERE i.invoice_id=".(int)$_GET['preview_invoice']." AND ($document_complex_scope)
           AND ($invoice_creator_scope) AND ($invoice_active_scope) LIMIT 1", $link);
    $receipt = $draft_result ? mysql_fetch_assoc($draft_result) : false;
    if ($receipt) {
        $is_draft_receipt = true;
        $receipt = gw_num($receipt) + gw_num( array('receipt_no' => 'PREVIEW', 'receipt_date' => gw_date('Y-m-d'), 'receipt_customer_name' => '',
            'receipt_payment_method' => '', 'receipt_remarks' => ''));
        // A saved receipt carries the contract's customer name.
        $draft_booking = gateway_document_booking($receipt['lead_id'], $receipt['deal_id'], $link);
        $draft_name = $draft_booking ? mysql_query("SELECT CONCAT_WS(' ', l.checklist_salutation, l.checklist_name) AS name
            FROM tbl_checklist_history h JOIN tbl_call_checklist l ON l.call_checklist_id=h.checklist_forin_id
            WHERE h.checlist_his_id=".(int)$draft_booking['checlist_his_id'], $link) : false;
        if ($draft_name && ($draft_name = mysql_fetch_assoc($draft_name))) $receipt['receipt_customer_name'] = $draft_name['name'];
    }
}
if (!$receipt) {
    http_response_code(404);
    echo '<section class="content"><p class="alert alert-warning">Receipt not found.</p></section>';
    include('../footer.php');
    return;
}

// Preview from the form: show the values typed there (display only).
$is_form_preview = $is_draft_receipt || (isset($_GET['preview_receipt']) && isset($_GET['amount']));
if ($is_form_preview) {
    if (isset($_GET['amount']) && gw_is_numeric($_GET['amount'])) $receipt['receipt_net_amount_paid'] = gw_round((float)$_GET['amount'], 2);
    if (isset($_GET['date']) && is_string($_GET['date']) && gw_strtotime($_GET['date']) !== false) $receipt['receipt_date'] = gw_date('Y-m-d', gw_strtotime($_GET['date']));
    if (isset($_GET['mode']) && is_string($_GET['mode'])) $receipt['receipt_payment_method'] = $_GET['mode'];
    if (isset($_GET['remarks']) && is_string($_GET['remarks'])) $receipt['receipt_remarks'] = $_GET['remarks'];
}

$document = gateway_receipt_document($receipt, array('complex' => $document_complex_scope,
    'invoice_creator' => $invoice_creator_scope, 'invoice_active' => $invoice_active_scope), $is_draft_receipt, $link);
$invoice = $document['invoice'];
$payment_summary = $invoice && !$is_form_preview ? gateway_invoice_payment_summary($invoice, $link) : false;
gateway_receipt_document_styles();
?>

<?php if ($is_form_preview && isset($_GET['popup'])) { /* inside the Generate Receipt popup: the receipt only */ ?>
<style>
body { background: #f1f5f9 !important; }
.main-header, .main-sidebar, .left-side, .main-footer, .control-sidebar, .content-header, .gw-rec-stage > .alert { display: none !important; }
.wrapper, .content-wrapper { min-height: 0 !important; margin: 0 !important; padding: 0 !important; background: #f1f5f9 !important; }
.gw-rec-stage { padding: 18px !important; }
</style>
<?php } ?>
<section class="content-header no-print">
    <h1>View Receipt</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="active">View Receipt</li>
    </ol>
    <div class="topbackplusadd">
        <button class="btn btn-primary" type="button" onclick="window.history.back()" aria-label="Back"><i class="fa fa-reply"></i></button>
        <?php if (!$is_form_preview) { ?>
        <button class="btn btn-success" type="button" onclick="window.print()">Print</button>
        <button class="btn btn-primary" type="button" id="gateway-receipt-pdf">Download PDF</button>
        <span role="status" id="gateway-receipt-pdf-status"></span>
        <?php } ?>
    </div>
</section>
<section class="content gw-rec-stage">
    <?php if ($is_form_preview) { ?><p class="alert alert-info no-print">Preview only. This receipt has not been saved.</p><?php }
    elseif (isset($_GET['m']) && $_GET['m'] === 'add') { ?><p class="alert alert-success no-print">Receipt generated successfully.</p><?php } ?>
    <?php if ($payment_summary) {
        $payment_actions = '';
        if (gw_num($payment_summary['count']) > 0) {
            $payment_actions .= '<a class="gw-pay-btn" href="'.receipt_view_escape(gateway_invoice_receipts_url($invoice['invoice_id'])).'"><i class="fa fa-files-o"></i> All Receipts ('.$payment_summary['count'].')</a>';
        }
        if ($payment_summary['can_receive'] && gateway_document_has_permission(gateway_document_module_privileges('Receipt', $link), 'add')) {
            $payment_actions .= '<a class="gw-pay-btn is-primary" href="'.receipt_view_escape(gateway_invoice_new_receipt_url($invoice['invoice_id'], $invoice['lead_id'])).'"><i class="fa fa-plus"></i> G-Receipt</a>';
        }
        gateway_invoice_payment_card($invoice, $payment_summary, $payment_actions);
    }
    gateway_receipt_document_render($document, 'gj_vwrec_sec'); ?>
</section>

<?php if (!$is_form_preview) { ?>
<script src="../dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="../dist/js/gateway-document-pdf.js?v=20261201"></script>
<script>
gatewayBindDocumentPdf({
    documentId: 'gj_vwrec_sec',
    buttonId: 'gateway-receipt-pdf',
    layoutClass: 'gw-rec-pdf',
    keepTogether: '.gw-rec-brand, .gw-rec-meta, .gw-rec-desc, .gw-rec-total, .gw-rec-payment, .gw-rec-words, .gw-rec-signatures, .gw-rec-notes',
    filename: <?php echo json_encode(preg_replace('/[^A-Za-z0-9_.-]/', '-', (string)$receipt['receipt_no']).'.pdf', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
    autoDownload: <?php echo isset($_GET['pdf']) ? 'true' : 'false'; ?>
});
</script>
<?php } ?>
<?php include('../footer.php'); ?>
