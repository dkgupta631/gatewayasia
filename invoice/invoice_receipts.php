<?php require_once __DIR__ . '/../php_compat.php';
/* View Receipts (2026-12-30): every receipt of one invoice, with what is paid and still due,
 * a preview of each receipt and one PDF holding them all (one receipt per page). ?inv_id=<invoice id> */
include('../header.php');
require_once __DIR__.'/receipt_document.php';
require_once __DIR__.'/invoice_payment_summary.php';

if (!isset($_SESSION['objLogin'])) {
    header('Location: '.WEB_URL.'logout.php');
    exit;
}

$receipt_privileges = gateway_document_module_privileges('Receipt', $link);
if (!gateway_document_has_permission($receipt_privileges, 'list')) {
    http_response_code(403);
    exit('Receipt access denied.');
}
$staff_role = isset($role_qu) ? $role_qu : array();
$scopes = array(
    'complex' => gateway_document_complex_scope('b.bldid'),
    'invoice_creator' => gateway_document_creator_scope('i', $staff_role),
    'invoice_active' => (int)$_SESSION['login_type'] === 5 ? '1=1' : 'COALESCE(i.is_delete,0)<>1'
);
$receipt_creator_scope = gateway_document_creator_scope('r', $staff_role);

$invoice_id = isset($_GET['inv_id']) && is_scalar($_GET['inv_id']) ? (int)$_GET['inv_id'] : 0;
$invoice_result = gw_num($invoice_id) > 0 ? mysql_query(
    "SELECT i.*, u.unit_no FROM invoice i
     LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
     LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
     WHERE i.invoice_id=$invoice_id AND ({$scopes['complex']}) AND ({$scopes['invoice_creator']})
       AND ({$scopes['invoice_active']}) LIMIT 1", $link
) : false;
$invoice = $invoice_result ? mysql_fetch_assoc($invoice_result) : false;
if (!$invoice) {
    http_response_code(404);
    echo '<section class="content"><p class="alert alert-warning">Invoice not found.</p></section>';
    include('../footer.php');
    return;
}

// The totals count every payment; only the receipts this user may open are listed.
$summary = gateway_invoice_payment_summary($invoice, $link);
$rows = array();
if ($summary['payments']) {
    $receipt_result = mysql_query(
        "SELECT r.*, u.unit_no, b.ownername AS gateway_document_developer
         FROM receipt r
         LEFT JOIN tbl_add_unit u ON u.uid=r.receipt_unit
         LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(r.receipt_complex,0))
         WHERE r.receipt_id IN (".gw_implode(',', gw_array_keys($summary['payments'])).") AND ({$scopes['complex']})
           AND ($receipt_creator_scope)", $link
    );
    $receipts = array();
    while ($receipt_result && ($receipt = mysql_fetch_assoc($receipt_result))) $receipts[(int)$receipt['receipt_id']] = $receipt;
    $balance = $summary['total'];
    foreach ($summary['payments'] as $receipt_id => $amount) {
        $balance = gw_round(gw_num($balance) - gw_num($amount), 2);
        if (!isset($receipts[$receipt_id])) continue;
        $rows[] = array('receipt' => $receipts[$receipt_id], 'amount' => $amount, 'balance' => $balance,
            'document' => gateway_receipt_document($receipts[$receipt_id], $scopes, false, $link));
    }
}
$can_edit = gateway_document_has_permission($receipt_privileges, 'edit');
$pdf_name = preg_replace('/[^A-Za-z0-9_.-]/', '-', (string)$invoice['invoice_no']).'-receipts.pdf';

$actions = '';
if ($rows) {
    $actions .= '<button type="button" class="gw-pay-btn" onclick="window.print()"><i class="fa fa-print"></i> Print All</button>'
        .'<button type="button" class="gw-pay-btn" id="gateway-receipts-pdf"><i class="fa fa-download"></i> Download All in One PDF</button>';
}
if ($summary['can_receive'] && gateway_document_has_permission($receipt_privileges, 'add')) {
    $actions .= '<a class="gw-pay-btn is-primary" href="'.receipt_view_escape(gateway_invoice_new_receipt_url($invoice_id, $invoice['lead_id'])).'"><i class="fa fa-plus"></i> G-Receipt</a>';
}
gateway_receipt_document_styles();
?>
<style>
.gw-recs-card{max-width:1100px;margin:0 auto 22px;border:1px solid #e3e8f0;border-radius:12px;background:#fff;box-shadow:0 2px 8px rgba(30,41,59,.06);overflow-x:auto}
.gw-recs-table{width:100%;margin:0;border-collapse:collapse;color:#1e293b;font-size:14px}
.gw-recs-table th{padding:11px 16px;background:#f8fafc;border-bottom:1px solid #e3e8f0;color:#475569;font-size:11px;font-weight:600;letter-spacing:.4px;text-align:left;text-transform:uppercase;white-space:nowrap}
.gw-recs-table td{padding:11px 16px;border-bottom:1px solid #eef2f7;vertical-align:middle;white-space:nowrap}
.gw-recs-table tbody tr:last-child td{border-bottom:0}
.gw-recs-table tbody tr:hover td{background:#f8fafc}
.gw-recs-table .is-money{text-align:right;font-variant-numeric:tabular-nums}
.gw-recs-table td.is-paid{color:#15803d;font-weight:700}
.gw-recs-table .gw-recs-no{font-weight:700}
.gw-recs-btn{display:inline-flex;align-items:center;gap:6px;height:32px;margin:0 4px 0 0!important;padding:0 11px;border:1px solid #d6dde8;border-radius:7px;background:#fff;color:#364978;font-size:12px;font-weight:600;text-decoration:none}
.gw-recs-btn:hover,.gw-recs-btn:focus{border-color:#364978;background:#364978;color:#fff;text-decoration:none}
.gw-recs-empty{max-width:1100px;margin:0 auto;padding:40px 18px;border:1px dashed #cbd5e1;border-radius:12px;background:#fff;color:#64748b;text-align:center}
.gw-recs-status{max-width:1100px;margin:0 auto 10px;color:#475569;font-size:13px;text-align:right}
.gw-recs-status:empty{display:none}
.gw-recs-item{max-width:210mm;margin:0 auto 26px;scroll-margin-top:80px}
/* The app animates every CSS change; the PDF must be measured at its final size. */
.gw-recs-pages,.gw-recs-pages *{transition:none!important}
.gw-recs-caption{margin:0 0 8px;color:#475569;font-size:13px;font-weight:600}
.gw-rec-pdf.gw-recs-pages{width:210mm}
.gw-rec-pdf .gw-recs-item{max-width:none;margin:0}
.gw-rec-pdf .gw-recs-caption{display:none}
@media print{
    .gw-recs-item{max-width:none;margin:0}
    .gw-recs-item + .gw-recs-item{break-before:page;page-break-before:always}
}
</style>
<section class="content-header no-print">
    <h1>View Receipts</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="active">View Receipts</li>
    </ol>
    <div class="topbackplusadd">
        <button class="btn btn-primary" type="button" onclick="window.history.back()" aria-label="Back"><i class="fa fa-reply"></i></button>
    </div>
</section>
<section class="content gw-rec-stage">
    <?php gateway_invoice_payment_card($invoice, $summary, $actions); ?>
    <?php if (!$rows) { ?>
        <p class="gw-recs-empty no-print">No receipt to show for this invoice yet.</p>
    <?php } else { ?>
    <p class="gw-recs-status no-print" role="status" id="gateway-receipts-pdf-status"></p>
    <div class="gw-recs-card no-print">
        <table class="gw-recs-table">
            <thead><tr><th>#</th><th>Receipt No</th><th>Date</th><th>Payment Mode</th><th class="is-money">Paid</th><th class="is-money">Balance After</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $index => $row) { $id = (int)$row['receipt']['receipt_id']; ?>
                <tr>
                    <td><?php echo gw_num($index) + 1; ?></td>
                    <td class="gw-recs-no"><?php echo receipt_view_escape($row['receipt']['receipt_no']); ?></td>
                    <td><?php echo receipt_view_escape(gateway_invoice_format_date($row['receipt']['receipt_date'], 'd-m-Y')); ?></td>
                    <td><?php echo receipt_view_escape(gw_trim($row['receipt']['receipt_payment_method']) !== '' ? $row['receipt']['receipt_payment_method'] : '-'); ?></td>
                    <td class="is-money is-paid"><?php echo receipt_view_money($row['amount']); ?></td>
                    <td class="is-money"><?php echo receipt_view_money($row['balance']); ?></td>
                    <td>
                        <a class="gw-recs-btn" href="#receipt-<?php echo $id; ?>"><i class="fa fa-eye"></i> Preview</a>
                        <a class="gw-recs-btn" target="_blank" href="<?php echo WEB_URL.'invoice/view_receipt.php?pdf=1&amp;id='.$id; ?>"><i class="fa fa-download"></i> PDF</a>
                        <?php if ($can_edit) { ?><a class="gw-recs-btn" href="<?php echo WEB_URL.'invoice/add_receipt.php?id='.$id; ?>"><i class="fa fa-pencil"></i> Edit</a><?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="gw-recs-pages" id="gateway-receipts-pages">
        <?php foreach ($rows as $index => $row) { $id = (int)$row['receipt']['receipt_id']; ?>
        <div class="gw-recs-item" id="receipt-<?php echo $id; ?>">
            <p class="gw-recs-caption no-print">Receipt <?php echo (gw_num($index) + 1).' of '.gw_count($rows).' · '.receipt_view_escape($row['receipt']['receipt_no']); ?></p>
            <?php gateway_receipt_document_render($row['document'], 'gw-rec-page-'.$id); ?>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</section>
<?php if ($rows) { ?>
<script src="../dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="../dist/js/gateway-document-pdf.js?v=20261230"></script>
<script>
gatewayBindDocumentPdf({
    documentId: 'gateway-receipts-pages',
    buttonId: 'gateway-receipts-pdf',
    layoutClass: 'gw-rec-pdf',
    pageSelector: '.gw-rec-page',
    keepTogether: '.gw-rec-brand, .gw-rec-meta, .gw-rec-desc, .gw-rec-total, .gw-rec-payment, .gw-rec-words, .gw-rec-signatures, .gw-rec-notes',
    filename: <?php echo json_encode($pdf_name, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
    autoDownload: <?php echo isset($_GET['pdf']) ? 'true' : 'false'; ?>
});
</script>
<?php } ?>
<?php include('../footer.php'); ?>
