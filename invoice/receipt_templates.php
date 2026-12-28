<?php
/* Receipt templates (2026-12-16):
 *   tax      – Tax Receipt (official receipt with company header and VAT No.)
 *   non_tax  – Non Tax Receipt (plain official receipt)
 *   voucher  – Voucher Receipt (tax-receipt layout titled "Voucher Receipt", "Date Paid", "Verified by")
 * Tax / non-tax still follow the invoice layout as before. Only for invoices on the Tax Invoice layout
 * (pfm_ot_tax) can staff choose Tax Receipt or Voucher Receipt; the choice is saved in
 * receipt.receipt_template ('voucher' or NULL). Without that column everything works as before. */
require_once __DIR__ . '/invoice_layouts.php';
require_once __DIR__ . '/biller_template_resolver.php';
require_once __DIR__ . '/document_access.php';

function gateway_receipt_template_options() {
    return array('tax' => 'Tax Receipt', 'non_tax' => 'Non Tax Receipt', 'voucher' => 'Voucher Receipt');
}

function gateway_receipt_template_supported($link) {
    static $supported = null;
    if ($supported === null) {
        $result = mysql_query("SHOW COLUMNS FROM receipt LIKE 'receipt_template'", $link);
        $supported = $result && mysql_num_rows($result) > 0;
    }
    return $supported;
}

/* Voucher Receipt can be chosen only for invoices on the Tax Invoice layout. */
function gateway_receipt_allows_voucher($layout) {
    return $layout === 'pfm_ot_tax';
}

/* The receipt template a biller's invoice layout prints by default. */
function gateway_receipt_default_template($layout) {
    return gateway_invoice_layout_key($layout) === 'pfm_ot_tax' ? 'tax' : 'non_tax';
}

/* Which template a receipt prints with: tax / non_tax / voucher. */
function gateway_receipt_template_key($layout, $has_invoice_tax, $stored) {
    if (!gateway_invoice_uses_tax_receipt($layout, $has_invoice_tax)) return 'non_tax';
    return $stored === 'voucher' && gateway_receipt_allows_voucher($layout) ? 'voucher' : 'tax';
}

/* Invoice layout of an invoice's biller (resolved the same way as view_receipt.php). */
function gateway_receipt_invoice_layout($invoice_id, $link) {
    $invoice_id = (int)$invoice_id;
    if ($invoice_id <= 0) return 'standard';
    $result = mysql_query("SELECT i.invoice_developer, i.invoice_unit, i.invoice_sale_type, i.type, i.lead_id, i.deal_id,
            b.ownername AS gateway_document_developer" . (gateway_invoice_template_supported($link) ? ', i.invoice_template' : '') . "
        FROM invoice i
        LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
        WHERE i.invoice_id=$invoice_id LIMIT 1", $link);
    $invoice = $result ? mysql_fetch_assoc($result) : false;
    if (!$invoice) return 'standard';
    $booking = gateway_document_booking($invoice['lead_id'], $invoice['deal_id'], $link);
    $transaction = !empty($invoice['invoice_sale_type']) ? $invoice['invoice_sale_type'] : $invoice['type'];
    $biller = gateway_document_biller($invoice['invoice_developer'], (int)$invoice['invoice_unit'], $transaction,
        $invoice['gateway_document_developer'], $link, $booking ? $booking['history_type'] : '');
    return gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller,
        isset($invoice['invoice_template']) ? $invoice['invoice_template'] : ''));
}
