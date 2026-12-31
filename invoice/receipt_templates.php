<?php require_once __DIR__ . '/../php_compat.php';
/* Receipt templates (2026-12-16):
 *   tax      – Tax Receipt (official receipt with company header and VAT No.)
 *   non_tax  – Non Tax Receipt (plain official receipt)
 *   voucher  – Voucher Receipt (tax-receipt layout titled "Voucher Receipt", "Date Paid", "Verified by")
 * Generate Receipt lists the templates ticked on the biller profile of the contract's invoice (2026-12-28); the
 * choice is saved in receipt.receipt_template (install/20261228_receipt_template.sql). NULL, or a database without
 * the column: the template follows the invoice (Tax Receipt for a tax invoice, else Non Tax Receipt). */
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

/* The receipt template a biller's invoice layout prints by default. */
function gateway_receipt_default_template($layout) {
    return gateway_invoice_layout_key($layout) === 'pfm_ot_tax' ? 'tax' : 'non_tax';
}

/* Which template a receipt prints with: the saved choice, else the one that follows the invoice. */
function gateway_receipt_template_key($layout, $has_invoice_tax, $stored) {
    $options = gateway_receipt_template_options();
    if (is_string($stored) && isset($options[$stored])) return $stored;
    return gateway_invoice_uses_tax_receipt($layout, $has_invoice_tax) ? 'tax' : 'non_tax';
}

/* Same tax amount as shown on the invoice, including older amounts derived from its totals. */
function gateway_receipt_invoice_has_tax($invoice) {
    $tax = gw_is_numeric($invoice['invoice_tax']) ? (float)$invoice['invoice_tax']
        : gw_max(0, (float)$invoice['invoice_net_total'] - (float)$invoice['invoice_sub_total']);
    return gw_num($tax) != 0;
}

/* Receipt templates for one invoice: array('default' => key, 'options' => key => name).
 * Options are the ones ticked on the invoice's biller profile (resolved the same way as view_receipt.php),
 * the template that matches the invoice, and the one already saved on the receipt being edited. */
function gateway_receipt_invoice_templates($invoice_id, $stored, $link) {
    require_once __DIR__ . '/../templates/template_helpers.php';
    $invoice_id = (int)$invoice_id;
    $result = gw_num($invoice_id) > 0 ? mysql_query("SELECT i.*, b.ownername AS gateway_document_developer
        FROM invoice i
        LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
        WHERE i.invoice_id=$invoice_id LIMIT 1", $link) : false;
    $invoice = $result ? mysql_fetch_assoc($result) : false;
    if (!$invoice) return array('default' => 'non_tax', 'options' => array());
    $booking = gateway_document_booking($invoice['lead_id'], $invoice['deal_id'], $link);
    $transaction = !empty($invoice['invoice_sale_type']) ? $invoice['invoice_sale_type'] : $invoice['type'];
    $biller = gateway_document_biller($invoice['invoice_developer'], (int)$invoice['invoice_unit'], $transaction,
        $invoice['gateway_document_developer'], $link, $booking ? $booking['history_type'] : '');
    $layout = gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller,
        isset($invoice['invoice_template']) ? $invoice['invoice_template'] : ''));
    $default = gateway_receipt_template_key($layout, gateway_receipt_invoice_has_tax($invoice), '');
    $ticked = gateway_biller_templates($biller, $link);
    $offered = gw_array_merge($ticked['receipt'], array($default, (string)$stored));
    return array('default' => $default,
        'options' => array_intersect_key(gateway_receipt_template_options(), array_flip($offered)));
}
