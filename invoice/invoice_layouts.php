<?php require_once __DIR__ . '/../php_compat.php';

/* Invoice templates (2026-12-16): Tax Invoice + 5 non-tax Debit Notes. The keys of the three older
 * non-tax layouts are kept so their billers and invoices move to the matching new template without a
 * data change (pfm_ot_non_tax = SCSOF, pfm_scsf_rta = SCSF RTA, tacc_debit_note = Apartment Rental Fee).
 * 'standard' is the old layout: still valid for billers that use it, but no longer offered. */
function gateway_invoice_layout_options() {
    return array(
        'pfm_ot_tax' => 'Tax Invoice',
        'profit' => 'Profit',
        'parking_fee' => 'Parking Fee',
        'pfm_ot_non_tax' => 'SCSOF',
        'pfm_scsf_rta' => 'SCSF RTA',
        'tacc_debit_note' => 'Apartment Rental Fee',
        'standard' => 'Standard (old layout)',
    );
}

/* Templates offered in pickers and lists: all except the old Standard layout. */
function gateway_invoice_layout_choices() {
    $options = gateway_invoice_layout_options();
    unset($options['standard']);
    return $options;
}

/* The five non-tax (Debit Note) templates, rendered by invoice_layout_compact.php. */
function gateway_invoice_non_tax_layouts() {
    return array('profit', 'parking_fee', 'pfm_ot_non_tax', 'pfm_scsf_rta', 'tacc_debit_note');
}

function gateway_invoice_layout_key($value) {
    $options = gateway_invoice_layout_options();
    return is_string($value) && isset($options[$value]) ? $value : 'standard';
}

function gateway_biller_invoice_layout($biller) {
    if (!$biller) return 'standard';
    $key = gateway_invoice_layout_key(isset($biller['invoice_layout']) ? $biller['invoice_layout'] : null);
    if ($key !== 'standard') return $key;

    // Match the four named Owner profiles from installations where their layout is still Standard.
    if (isset($biller['party_type']) && $biller['party_type'] !== 'Owner') return 'standard';
    $name = strtolower(gw_trim(preg_replace('/\s+/', ' ', isset($biller['company_name']) ? $biller['company_name'] : '')));
    $named_layouts = array(
        'pfm ot tax invoice' => 'pfm_ot_tax',
        'pfm scsf rta' => 'pfm_scsf_rta',
        'pfm ot non tax invoice' => 'pfm_ot_non_tax',
        'tacc dn' => 'tacc_debit_note',
        'tacc debit note' => 'tacc_debit_note',
    );
    return isset($named_layouts[$name]) ? $named_layouts[$name] : 'standard';
}

/* The biller with one invoice's own template (invoice.invoice_template, chosen per auto invoice, 2026-12-28).
 * '' or an unknown key keeps the biller's default template. A Debit Note picked on a Tax Invoice biller
 * carries no VAT: that biller's tax belongs to its Tax Invoice template. */
function gateway_biller_with_invoice_template($biller, $template) {
    $choices = gateway_invoice_layout_choices();
    if (!$biller || !is_string($template) || !isset($choices[$template])) return $biller;
    if ($template !== 'pfm_ot_tax' && gateway_biller_invoice_layout($biller) === 'pfm_ot_tax') $biller['tax_id'] = 0;
    $biller['invoice_layout'] = $template;
    return $biller;
}

function gateway_biller_document_name($biller) {
    if (gateway_biller_invoice_layout($biller) !== 'standard' && isset($biller['party_type'])
        && $biller['party_type'] === 'Owner' && !empty($biller['full_name'])) {
        return $biller['full_name'];
    }
    return isset($biller['company_name']) ? $biller['company_name'] : '';
}

function gateway_invoice_uses_tax_receipt($layout, $has_invoice_tax) {
    $layout = gateway_invoice_layout_key($layout);
    return $layout === 'standard' ? $has_invoice_tax : $layout === 'pfm_ot_tax';
}

/* Bank account printed on invoices, fixed by template (2026-12-21, requested):
 * Tax Invoice -> tax account; the five non-tax Debit Notes (SCSF RTA, SCSF OT / SCSOF,
 * DN / Apartment Rental Fee, Parking, Profit) -> non-tax account. Other layouts
 * keep the account from their biller profile (returns ''). */
function gateway_invoice_layout_account_number($layout) {
    if ($layout === 'pfm_ot_tax') return '00007/02/00068602';
    if (gw_in_array($layout, gateway_invoice_non_tax_layouts(), true)) return '00007/02/00024502';
    return '';
}
