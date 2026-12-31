<?php require_once __DIR__ . '/../php_compat.php';
/* The printed receipt (2026-12-30): loaded and drawn here for view_receipt.php (one receipt) and
 * invoice_receipts.php (every receipt of an invoice), so both always use the same design. */
require_once __DIR__.'/../contract/grouped_invoice_helpers.php';
require_once __DIR__.'/invoice_layouts.php';
require_once __DIR__.'/biller_template_resolver.php';
require_once __DIR__.'/biller_document_fields.php';
require_once __DIR__.'/document_access.php';
require_once __DIR__.'/receipt_signature.php';
require_once __DIR__.'/receipt_templates.php';
require_once __DIR__.'/../templates/template_helpers.php';

function receipt_view_escape($value) {
    return gw_htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function receipt_view_money($value) {
    return '$ '.gw_number_format((float)$value, 2);
}

function receipt_view_amount_words($amount) {
    if (!class_exists('NumberFormatter')) return receipt_view_money($amount).' USD';

    $formatter = new NumberFormatter('en_US', NumberFormatter::SPELLOUT);
    list($dollars, $cents) = gw_explode('.', gw_number_format(gw_abs((float)$amount), 2, '.', ''));
    $words = ((float)$amount < 0 ? 'minus ' : '').$formatter->format((int)$dollars);
    $words .= (int)$dollars === 1 ? ' dollar' : ' dollars';
    if ((int)$cents > 0) {
        $words .= ' and '.$formatter->format((int)$cents).((int)$cents === 1 ? ' cent' : ' cents');
    }
    return ucfirst($words).' only';
}

/* Everything the receipt prints. $receipt: receipt row + unit_no + gateway_document_developer.
 * $scopes: SQL access conditions (complex on b.bldid, invoice_creator and invoice_active on i). */
function gateway_receipt_document($receipt, $scopes, $is_draft_receipt, $link) {
    $receipt_id = $is_draft_receipt ? 0 : (int)$receipt['receipt_id'];
    $document_complex_scope = $scopes['complex'];
    $invoice_creator_scope = $scopes['invoice_creator'];
    $invoice_active_scope = $scopes['invoice_active'];

    $invoice_columns = 'i.invoice_id, i.invoice_no, i.lead_id, i.deal_id, i.invoice_developer, i.invoice_tax,
        i.invoice_sub_total, i.invoice_net_total, i.invoice_customer_name, i.invoice_unit, i.invoice_sale_type, i.type, i.status, i.is_delete,
        u.unit_no, b.ownername AS gateway_document_developer'
        .(gateway_invoice_template_supported($link) ? ', i.invoice_template' : '');
    $header_invoice_id = (int)$receipt['invoice_no'];
    // Resolve the parent identity before applying access checks so an inaccessible
    // parent cannot be replaced by a different link on older, multi-link receipts.
    $receipt_invoice_link_result = mysql_query(
        "SELECT rd.invoice_id FROM receipt_details rd
         INNER JOIN invoice i ON i.invoice_id=rd.invoice_id
         WHERE rd.receipt_id=$receipt_id
         ORDER BY (rd.invoice_id=$header_invoice_id) DESC, rd.receipt_detail_id
         LIMIT 1", $link
    );
    $receipt_invoice_link = $receipt_invoice_link_result ? mysql_fetch_assoc($receipt_invoice_link_result) : false;
    $receipt_invoice_id = $receipt_invoice_link ? (int)$receipt_invoice_link['invoice_id'] : $header_invoice_id;
    $parent_result = $receipt_invoice_link_result && gw_num($receipt_invoice_id) > 0 ? mysql_query(
        "SELECT $invoice_columns FROM invoice i
         LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
         LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
         WHERE i.invoice_id=$receipt_invoice_id AND ($document_complex_scope)
           AND ($invoice_creator_scope) AND ($invoice_active_scope) LIMIT 1", $link
    ) : false;
    $invoice = $parent_result ? mysql_fetch_assoc($parent_result) : false;

    $has_invoice_tax = false;
    $invoice_items = array();
    $biller = array();
    $customer_name = gw_trim((string)$receipt['receipt_customer_name']);
    $unit_no = gw_trim((string)$receipt['unit_no']);
    if ($invoice) {
        $has_invoice_tax = gateway_receipt_invoice_has_tax($invoice);
        if ($customer_name === '') $customer_name = gw_trim((string)$invoice['invoice_customer_name']);
        if ($unit_no === '') $unit_no = gw_trim((string)$invoice['unit_no']);

        $invoice_id = (int)$invoice['invoice_id'];
        $booking = gateway_document_booking($invoice['lead_id'], $invoice['deal_id'], $link);
        $item_result = mysql_query(
            "SELECT invoice_item_desc, invoice_item_type FROM invoice_details
             WHERE invoice_id=$invoice_id
             ORDER BY invoice_detail_id", $link
        );
        while ($item_result && ($item = mysql_fetch_assoc($item_result))) {
            $description = gw_trim((string)$item['invoice_item_desc']);
            if ($description === '') $description = gw_trim((string)$item['invoice_item_type']);
            if ($description !== '') $invoice_items[$description] = $description;
        }

        $biller_transaction = !empty($invoice['invoice_sale_type']) ? $invoice['invoice_sale_type'] : (isset($invoice['type']) ? $invoice['type'] : '');
        $biller_unit_id = (int)$invoice['invoice_unit'];
        if (gw_num($biller_unit_id) <= 0 && $invoice['gateway_document_developer'] === $receipt['gateway_document_developer']) {
            $biller_unit_id = (int)$receipt['receipt_unit'];
        }
        $biller = gateway_document_biller($invoice['invoice_developer'], $biller_unit_id, $biller_transaction,
            $invoice['gateway_document_developer'], $link, $booking ? $booking['history_type'] : '');
        $biller = gateway_biller_with_invoice_template($biller, isset($invoice['invoice_template']) ? $invoice['invoice_template'] : '');
    }
    // All Templates preview: show this receipt with another biller profile's template (display only).
    if ($gw_preview_biller = gateway_template_preview_biller($link)) $biller = $gw_preview_biller;
    $issuer_signature_src = gateway_receipt_signature_src(
        isset($biller['receipt_issuer_signature']) ? $biller['receipt_issuer_signature'] : null
    );
    $invoice_layout = gateway_biller_invoice_layout($biller);
    if ($gw_preview_layout = gateway_template_preview_layout()) $invoice_layout = $gw_preview_layout; // template preview (display only)
    // Template saved on the receipt, else the one that follows the invoice. Template previews (?preview_biller, ?preview_layout)
    // follow the previewed invoice layout; ?preview_receipt=<template> shows that template.
    $stored_template = !$gw_preview_biller && !$gw_preview_layout && isset($receipt['receipt_template']) ? $receipt['receipt_template'] : '';
    if (isset($_GET['preview_receipt']) && is_string($_GET['preview_receipt'])
        && gw_array_key_exists($_GET['preview_receipt'], gateway_receipt_template_options())) $stored_template = $_GET['preview_receipt'];
    $receipt_template = gateway_receipt_template_key($invoice_layout, $has_invoice_tax, $stored_template);
    $is_tax_receipt = $receipt_template !== 'non_tax';
    $is_voucher_receipt = $receipt_template === 'voucher';
    $invoice_company_names = gateway_biller_invoice_header_names(isset($biller['invoice_header']) ? $biller['invoice_header'] : '');
    $receipt_company_names = gateway_biller_invoice_header_names(isset($biller['receipt_header']) ? $biller['receipt_header'] : '');
    $khmer_company_lines = gw_array_unique($invoice_company_names['khmer'] ?: $receipt_company_names['khmer']);
    $english_company_lines = gw_array_unique($invoice_company_names['english'] ?: $receipt_company_names['english']);
    $biller_vatin = isset($biller['vat_tin_no']) ? gw_trim($biller['vat_tin_no']) : '';
    $biller_terms = isset($biller['receipt_terms']) ? gw_trim($biller['receipt_terms']) : '';
    $biller_footer = isset($biller['receipt_footer']) ? gw_trim($biller['receipt_footer']) : '';
    $header_logo = gateway_biller_document_logo(isset($biller['receipt_header_logo']) ? $biller['receipt_header_logo'] : '');
    if ($header_logo === '') $header_logo = gateway_biller_document_logo(isset($biller['invoice_header_logo']) ? $biller['invoice_header_logo'] : '');
    if ($header_logo === '') $header_logo = gateway_biller_document_logo(isset($biller['logo']) ? $biller['logo'] : '');
    $footer_logo = gateway_biller_document_logo(isset($biller['receipt_footer_logo']) ? $biller['receipt_footer_logo'] : '');
    $document_fields = gateway_biller_document_fields($biller);
    $biller_address = gateway_biller_document_address($document_fields);
    $receipt_date = gateway_invoice_format_date($receipt['receipt_date'], 'j-M-y');
    $adjustments = $is_draft_receipt ? false : mysql_query(
        "SELECT adj_receipt_no, adj_amount, adj_remark FROM receipt_adjustment
         WHERE receipt_id=$receipt_id ORDER BY adj_rec_id", $link
    );
    $adjustment_rows = array();
    while ($adjustments && ($adjustment = mysql_fetch_assoc($adjustments))) $adjustment_rows[] = $adjustment;

    return compact('receipt', 'invoice', 'invoice_items', 'customer_name', 'unit_no', 'issuer_signature_src',
        'is_tax_receipt', 'is_voucher_receipt', 'khmer_company_lines', 'english_company_lines', 'biller_vatin',
        'biller_terms', 'biller_footer', 'header_logo', 'footer_logo', 'biller_address', 'receipt_date', 'adjustment_rows');
}

function gateway_receipt_document_styles() { ?>
<link rel="stylesheet" href="../dist/css/gateway-document-fonts.css?v=20261201" data-gateway-document-fonts>
<style>
.content-header > .breadcrumb{
display:none !Important;}
.gw-rec-page {
    width: 210mm;
    max-width: 100%;
    margin: 0 auto;
    padding: 18px 22px 28px;
    border: 2px solid #222;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
    color: #111;
    font: 14px/1.35 'Times New Roman', Battambang, serif;
    overflow-wrap: break-word;
}
.gw-rec-page, .gw-rec-page * { box-sizing: border-box; }
.gw-rec-page { padding: 55px 62px 35px; border-width: 0 4px 0 1px; }
.gw-rec-tax { padding: 36px 62px 42px; border-width: 0 1px; }
.gw-rec-brand {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    text-align: center;
    margin-bottom: 14px;
}
.gw-rec-brand img { width: 96px; max-height: 90px; object-fit: contain; margin-left: 7%; }
.gw-rec-brand-text { flex: 1; min-width: 0; margin-right: 13%; }
.gw-rec-kh { font: 16px/1.6 Moul, Battambang, serif; margin-bottom: 2px; }
.gw-rec-company { font-size: 14px; font-weight: 700; }
.gw-rec-address { margin-top: 3px; font-size: 12px; }
.gw-rec-meta { display: flex; justify-content: space-between; align-items: flex-start; gap: 18px; margin-bottom: 14px; }
.gw-rec-tax .gw-rec-meta { align-items: flex-end; }
.gw-rec-page:not(.gw-rec-tax) .gw-rec-dept { padding-left: 18%; }
.gw-rec-dept { font-size: 16px; font-weight: 700; padding: 6px 0 0 12%; flex: 1; }
.gw-rec-tax .gw-rec-dept { padding-left: 0; font-size: 14px; }
.gw-rec-fields { width: 238px; flex-shrink: 0; }
.gw-rec-title { margin: 0 0 1px; text-align: center; font: inherit; font-size: 15px; font-weight: 700; text-decoration: underline; }
.gw-rec-fields dl { margin: 0; }
.gw-rec-fields dl > div { display: flex; gap: 6px; margin-top: 4px; }
.gw-rec-fields dt { width: 78px; text-align: right; font-weight: 400; flex-shrink: 0; }
.gw-rec-fields dd { flex: 1; min-height: 1.4em; margin: 0; border-bottom: 1px solid #6b7280; text-align: center; }
.gw-rec-payer { margin: 0 0 14px 5%; font-size: 13px; font-weight: 400; }
.gw-rec-tax .gw-rec-payer { margin: 22px 0 0; }
.gw-rec-payer > div { display: flex; gap: 10px; }
.gw-rec-payer strong { flex: 0 0 100px; font-style: italic; }
.gw-rec-table-wrap { overflow-x: auto; }
.gw-rec-table { width: 100%; min-width: 490px; border-collapse: collapse; table-layout: fixed; }
.gw-rec-table th, .gw-rec-table td { border: 1px solid #111; padding: 4px 6px; vertical-align: top; }
.gw-rec-table th {
    background: #c55a11;
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    text-align: center;
}
.gw-rec-entry td { height: 155px; padding-top: 8px; }
.gw-rec-page:not(.gw-rec-tax) .gw-rec-entry td { height: 185px; }
.gw-rec-desc { white-space: pre-line; }
.gw-rec-desc + .gw-rec-desc { margin-top: 4px; }
.gw-rec-money { text-align: right; font-variant-numeric: tabular-nums; }
.gw-rec-total td { font-weight: 700; }
.gw-rec-total-label { text-align: right; }
.gw-rec-payment td { font-weight: 700; }
.gw-rec-page:not(.gw-rec-tax) .gw-rec-payment td:nth-child(2) { color: #a31616; }
.gw-rec-payment td:last-child { text-align: center; }
.gw-rec-words { display: flex; align-items: baseline; gap: 10px; margin: 12px 0 25px; }
.gw-rec-words strong { flex-shrink: 0; font-style: italic; }
.gw-rec-words span { flex: 1; padding-bottom: 3px; border-bottom: 1px solid #6b7280; }
.gw-rec-signatures { display: flex; justify-content: space-between; gap: 16px; padding: 0 5%; }
.gw-rec-signatures div { width: 150px; min-height: 85px; text-align: center; border-bottom: 1px solid #111; }
.gw-rec-page:not(.gw-rec-tax) .gw-rec-signatures div { border-bottom-style: dotted; }
.gw-rec-signatures strong { text-decoration: underline; }
.gw-rec-signature-image { display: block; width: 100%; height: 55px; object-fit: contain; margin: 5px auto 0; }
.gw-rec-notes { margin-top: 12px; font-size: 11px; }
.gw-rec-notes p { margin: 0 0 3px; }
.gw-rec-notes img { display: block; max-width: 100%; max-height: 70px; margin-top: 5px; }
/* Download PDF: no side lines around the receipt (on-screen preview keeps them). */
.gw-rec-pdf { max-width: none; margin-left: 0; box-shadow: none; border: 0; }
.gw-rec-pdf .gw-rec-table-wrap { overflow: visible; }

@media screen and (max-width: 767px) {
    .gw-rec-page:not(.gw-rec-pdf) { padding: 12px; }
    .gw-rec-page:not(.gw-rec-pdf) .gw-rec-meta { display: block; }
    .gw-rec-page:not(.gw-rec-pdf) .gw-rec-dept { padding: 0; margin-bottom: 8px; }
    .gw-rec-page:not(.gw-rec-pdf) .gw-rec-fields { max-width: 100%; margin-top: 10px; }
    .gw-rec-page:not(.gw-rec-pdf) .gw-rec-payer { margin-left: 0; }
    .gw-rec-page:not(.gw-rec-pdf) .gw-rec-brand img { width: 60px; margin: 0; }
    .gw-rec-page:not(.gw-rec-pdf) .gw-rec-brand-text { margin-right: 0; }
}
@page { size: A4 portrait; margin: 10mm; }
@media print {
    html, body, .wrapper, .content-wrapper, .gw-rec-stage {
        width: auto !important; min-height: 0 !important; height: auto !important;
        margin: 0 !important; padding: 0 !important; background: #fff !important; overflow: visible !important;
    }
    .main-header, .main-sidebar, .main-footer, .control-sidebar, .content-header, .no-print { display: none !important; }
    .gw-rec-page.gj_vwrec_sec { width: 100%; margin: 0; padding: 14px; border: 0; box-shadow: none; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    .wrapper, .content-wrapper { border: 0 !important; box-shadow: none !important; }
    .gw-rec-page.gj_vwrec_sec .gw-rec-table th { background-color: #c55a11 !important; color: #fff !important; }
    .gw-rec-table-wrap { overflow: visible; }
    .gw-rec-table { min-width: 0; }
    .gw-rec-table thead { display: table-header-group; }
    .gw-rec-brand, .gw-rec-meta, .gw-rec-words, .gw-rec-signatures, .gw-rec-total, .gw-rec-payment { break-inside: avoid; }
}
</style>
<?php }

/* Draws the receipt page. $element_id must be unique on the page. */
function gateway_receipt_document_render($document, $element_id) {
    extract($document); ?>
    <article class="gw-rec-page gj_vwrec_sec<?php echo $is_tax_receipt ? ' gw-rec-tax' : ''; ?><?php echo $is_voucher_receipt ? ' gw-rec-voucher' : ''; ?>" id="<?php echo $element_id; ?>" aria-labelledby="<?php echo $element_id; ?>-title">
        <?php if ($is_tax_receipt) { ?>
            <header class="gw-rec-brand">
                <?php if ($header_logo !== '') { ?><img src="<?php echo receipt_view_escape($header_logo); ?>" alt="Company logo"><?php } ?>
                <div class="gw-rec-brand-text">
                    <?php foreach ($khmer_company_lines as $company_line) { ?>
                        <div class="gw-rec-kh" lang="km"><?php echo receipt_view_escape($company_line); ?></div>
                    <?php } ?>
                    <?php foreach ($english_company_lines as $company_line) { ?>
                        <div class="gw-rec-company"><?php echo receipt_view_escape($company_line); ?></div>
                    <?php } ?>
                    <div class="gw-rec-address">
                        <?php if ($biller_address !== '') { ?>
                            <div><?php echo receipt_view_escape($biller_address); ?></div>
                        <?php } ?>
                        <div>VAT No. <?php echo receipt_view_escape($biller_vatin); ?></div>
                    </div>
                </div>
            </header>
        <?php } ?>

        <div class="gw-rec-meta">
            <div class="gw-rec-dept">
                Accounting Department
                <?php if ($is_tax_receipt) { ?>
                    <div class="gw-rec-payer"><div><strong>Received From:</strong><span><?php echo receipt_view_escape($customer_name); ?></span></div></div>
                <?php } ?>
            </div>
            <div class="gw-rec-fields">
                <h1 class="gw-rec-title" id="<?php echo $element_id; ?>-title"><?php echo $is_voucher_receipt ? 'Voucher Receipt' : 'Official Receipt'; ?></h1>
                <dl>
                    <div><dt><?php echo $is_tax_receipt ? 'Receipt No.:' : 'No.:'; ?></dt><dd><?php echo receipt_view_escape($receipt['receipt_no']); ?></dd></div>
                    <div><dt><?php echo $is_voucher_receipt ? 'Date Paid:' : ($is_tax_receipt ? 'DATE:' : 'Date:'); ?></dt><dd><?php echo receipt_view_escape($receipt_date); ?></dd></div>
                    <div><dt>Unit No.:</dt><dd><?php echo receipt_view_escape($unit_no); ?></dd></div>
                </dl>
            </div>
        </div>

        <?php if (!$is_tax_receipt) { ?>
            <div class="gw-rec-payer">
                <div><strong>Received From:</strong><span><?php echo receipt_view_escape($customer_name); ?></span></div>
            </div>
        <?php } ?>

        <div class="gw-rec-table-wrap">
            <table class="gw-rec-table">
                <colgroup><col style="width:17%"><col style="width:48%"><col style="width:17%"><col style="width:18%"></colgroup>
                <thead>
                    <tr>
                        <th scope="col">REFERENCE</th>
                        <th scope="col">DESCRIPTION</th>
                        <th scope="col">AMOUNT USD</th>
                        <th scope="col">REMARK</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="gw-rec-entry">
                        <td>IV No.: <?php echo receipt_view_escape(isset($invoice['invoice_no']) ? $invoice['invoice_no'] : ''); ?></td>
                        <td>
                            <?php foreach ($invoice_items as $description) { ?>
                                <div class="gw-rec-desc"><?php echo receipt_view_escape($description); ?></div>
                            <?php } ?>
                        </td>
                        <td class="gw-rec-money"><?php echo receipt_view_money($receipt['receipt_net_amount_paid']); ?></td>
                        <td><?php echo nl2br(receipt_view_escape($receipt['receipt_remarks'])); ?></td>
                    </tr>
                    <tr class="gw-rec-total">
                        <td colspan="2" class="gw-rec-total-label">TOTAL IN USD:</td>
                        <td class="gw-rec-money"><?php echo receipt_view_money($receipt['receipt_net_amount_paid']); ?></td>
                        <td></td>
                    </tr>
                    <tr class="gw-rec-payment">
                        <td><?php echo $is_tax_receipt ? 'Bank Name &amp; A/N:' : 'Bank Name:'; ?></td>
                        <td></td>
                        <td>Check No.:</td>
                        <td></td>
                    </tr>
                    <tr class="gw-rec-payment">
                        <td>Payment Mode:</td>
                        <td colspan="3"><?php echo receipt_view_escape($receipt['receipt_payment_method']); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="gw-rec-words">
            <strong><?php echo $is_tax_receipt ? 'TOTAL IN WORD:' : 'Total in Words:'; ?></strong>
            <span><?php echo receipt_view_escape(receipt_view_amount_words($receipt['receipt_net_amount_paid'])); ?></span>
        </div>
        <div class="gw-rec-signatures">
            <div>
                <strong>ISSUED BY:</strong>
                <?php if ($issuer_signature_src !== '') { ?>
                    <img class="gw-rec-signature-image" src="<?php echo $issuer_signature_src; ?>" alt="Issuer signature">
                <?php } ?>
            </div>
            <div><strong><?php echo $is_voucher_receipt ? 'VERIFIED BY:' : 'PAID BY:'; ?></strong></div>
        </div>
        <footer class="gw-rec-notes">
            <?php foreach ($adjustment_rows as $adjustment) { ?>
                <p>
                    Adjustment Receipt No. <?php echo receipt_view_escape($adjustment['adj_receipt_no']); ?>
                    · <?php echo receipt_view_money($adjustment['adj_amount']); ?>
                    <?php if (!empty($adjustment['adj_remark'])) { ?>· <?php echo nl2br(receipt_view_escape($adjustment['adj_remark'])); ?><?php } ?>
                </p>
            <?php } ?>
            <?php if ($biller_terms !== '') { ?><p><?php echo nl2br(receipt_view_escape($biller_terms)); ?></p><?php } ?>
            <?php if ($biller_footer !== '') { ?><p><?php echo nl2br(receipt_view_escape($biller_footer)); ?></p><?php } ?>
            <?php if ($footer_logo !== '') { ?><img src="<?php echo receipt_view_escape($footer_logo); ?>" alt="Company footer logo"><?php } ?>
        </footer>
    </article>
<?php }
