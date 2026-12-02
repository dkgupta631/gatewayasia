<?php

function gateway_invoice_layout_options() {
    return array(
        'standard' => 'Standard (current layout)',
        'pfm_ot_tax' => 'PFM OT Tax Invoice',
        'pfm_scsf_rta' => 'PFM SCSF RTA',
        'pfm_ot_non_tax' => 'PFM OT Non Tax Invoice',
        'tacc_debit_note' => 'TACC Debit Note',
    );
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
    $name = strtolower(trim(preg_replace('/\s+/', ' ', isset($biller['company_name']) ? $biller['company_name'] : '')));
    $named_layouts = array(
        'pfm ot tax invoice' => 'pfm_ot_tax',
        'pfm scsf rta' => 'pfm_scsf_rta',
        'pfm ot non tax invoice' => 'pfm_ot_non_tax',
        'tacc dn' => 'tacc_debit_note',
        'tacc debit note' => 'tacc_debit_note',
    );
    return isset($named_layouts[$name]) ? $named_layouts[$name] : 'standard';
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
