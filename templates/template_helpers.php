<?php require_once __DIR__ . '/../php_compat.php';
/* All Templates (2026-12-15): shared helpers for the sidebar menu, templates/all_templates.php,
 * templates/template_preview.php and the read-only ?preview_biller= option of the invoice/receipt views. */

require_once __DIR__ . '/../invoice/invoice_layouts.php';
require_once __DIR__ . '/../invoice/receipt_templates.php';

require_once __DIR__ . '/template_access.php';

/* Biller profiles the current login may preview: shared profiles plus the login's own developer profiles. */
function gateway_template_biller_visible($biller, $link) {
    if (!$biller) return false;
    if ((int)$_SESSION['login_type'] === 5) return true;
    $developer = (int)$biller['developer_id'];
    if (gw_num($developer) <= 0) return true;
    return function_exists('gateway_biller_profile_developer_id') && $developer === (int)gateway_biller_profile_developer_id($link);
}

/* ?preview_biller=<biller_profile_id> on view_invoice.php / view_receipt.php: show the document with that
 * biller profile's template (layout, header, logo, bank details). Display only; nothing is saved. */
function gateway_template_preview_biller($link) {
    if (!isset($_GET['preview_biller']) || !is_scalar($_GET['preview_biller'])) return false;
    $id = (int)$_GET['preview_biller'];
    if (gw_num($id) <= 0) return false;
    $result = mysql_query("SELECT * FROM biller_profiles WHERE biller_profile_id=$id LIMIT 1", $link);
    $biller = $result ? mysql_fetch_assoc($result) : false;
    return gateway_template_biller_visible($biller, $link) ? $biller : false;
}

/* The fixed Create Contract documents (booking/*_document.php). */
function gateway_template_contract_documents() {
    return array(
        'tenancy_form' => array('name' => 'Tenancy Form', 'cn' => '租赁意向书', 'pages' => 4,
            'desc' => 'Letter of intent signed before the tenancy agreement.'),
        'tenancy_agreement' => array('name' => 'Tenancy Office', 'cn' => '租赁协议', 'pages' => 3,
            'desc' => 'Standard tenancy agreement in English, Chinese and Khmer.'),
        'house_rental' => array('name' => 'House Rental Agreement', 'cn' => '房屋租赁合同', 'pages' => 6,
            'desc' => 'Full house rental agreement in English, Chinese and Khmer.'),
        'house_rental_ke' => array('name' => 'House Rental (Khmer & English)', 'cn' => 'កិច្ចសន្យាជួលផ្ទះ', 'pages' => 4,
            'desc' => 'House rental agreement in Khmer and English only (no Chinese).'),
    );
}

/* ---------- Biller profile template selection (2026-12-15) ----------
 * Stored in biller_profiles.invoice_payment_details (JSON) under "templates" – no new column:
 *   {"fields":{...},"legacy_payment_text":"","templates":{"contract":[..],"invoice":[..],"receipt":[..],"deposit":[..]}} */

function gateway_template_types() {
    return array('contract' => 'Contract', 'invoice' => 'Invoice', 'receipt' => 'Receipt', 'deposit' => 'Deposit');
}

/* Every template that can be selected, by type: key => label. */
function gateway_template_catalog($link) {
    static $cache = null;
    if ($cache !== null) return $cache;
    $contract = array();
    foreach (gateway_template_contract_documents() as $key => $d) $contract[$key] = $d['name'];
    // Masters contract templates (tbl_contract_template) are not offered: only these three are in use (2026-12-16).
    $invoice = $receipt = array();
    $invoice = gateway_invoice_layout_choices(); // Tax Invoice + 5 non-tax Debit Notes (old Standard not offered)
    $receipt = gateway_receipt_template_options(); // Tax / Non Tax / Voucher Receipt
    $deposit = array('contract_deposit' => 'Contract Deposit Receipt'); // the only (default) deposit template
    return $cache = array('contract' => $contract, 'invoice' => $invoice, 'receipt' => $receipt, 'deposit' => $deposit);
}

/* Templates used when nothing has been chosen yet. */
function gateway_template_defaults($invoice_layout) {
    $layout = gateway_invoice_layout_key($invoice_layout);
    return array(
        'contract' => gw_array_keys(gateway_template_contract_documents()),
        'invoice' => array($layout),
        'receipt' => $layout === 'pfm_ot_tax' ? array('tax', 'voucher') : array(gateway_receipt_default_template($layout)),
        'deposit' => array('contract_deposit'),
    );
}

/* Clean a selection: known keys only, catalog order; the default invoice layout is always included. */
function gateway_template_clean_selection($selection, $invoice_layout, $link) {
    $catalog = gateway_template_catalog($link);
    $layout = gateway_invoice_layout_key($invoice_layout);
    $clean = array();
    foreach ($catalog as $type => $options) {
        $picked = isset($selection[$type]) && is_array($selection[$type]) ? gw_array_map('strval', gw_array_filter($selection[$type], 'is_scalar')) : array();
        if ($type === 'invoice') $picked[] = $layout;
        if ($type === 'receipt') $picked[] = gateway_receipt_default_template($layout);
        $clean[$type] = gw_array_values(gw_array_intersect(gw_array_keys($options), $picked));
    }
    return $clean;
}

/* The biller's selected templates (defaults when the biller has not chosen any). */
function gateway_biller_templates($profile, $link) {
    $layout = isset($profile['invoice_layout']) ? $profile['invoice_layout'] : 'standard';
    $raw = isset($profile['invoice_payment_details']) ? json_decode((string)$profile['invoice_payment_details'], true) : null;
    if (is_array($raw) && isset($raw['templates']) && is_array($raw['templates'])) {
        return gateway_template_clean_selection($raw['templates'], $layout, $link);
    }
    return gateway_template_clean_selection(gateway_template_defaults($layout), $layout, $link);
}

/* Add the selection to the JSON value saved in invoice_payment_details. Returns the new value
 * (unchanged when the stored value is old plain text, which has no room for it). */
function gateway_template_store_selection($payment_details, $selection) {
    $json = json_decode((string)$payment_details, true);
    if (!is_array($json) || !isset($json['fields'])) return $payment_details;
    $json['templates'] = $selection;
    $encoded = json_encode($json, defined('JSON_UNESCAPED_UNICODE') ? JSON_UNESCAPED_UNICODE : 0);
    return $encoded !== false && gw_strlen($encoded) <= 65535 ? $encoded : $payment_details;
}

/* ---------- Readable copy of the selection (2026-12-24) ----------
 * The selection itself stays in the invoice_payment_details JSON. These biller_profiles columns hold the
 * template names, comma separated, so the database shows which templates each biller uses:
 *   contract_templates, invoice_templates, receipt_templates, deposit_templates
 * Written on every save and refreshed by the Biller Profiles list (install/20261224_biller_templates_server_sync.sql). */
function gateway_template_name_columns() {
    return array('contract' => 'contract_templates', 'invoice' => 'invoice_templates',
        'receipt' => 'receipt_templates', 'deposit' => 'deposit_templates');
}

/* column => "Name, Name (Default)" for one biller profile row (same names as the Biller Profiles list). */
function gateway_biller_template_names($profile, $link) {
    $catalog = gateway_template_catalog($link);
    $selection = gateway_biller_templates($profile, $link);
    $layout = gateway_invoice_layout_key(isset($profile['invoice_layout']) ? $profile['invoice_layout'] : 'standard');
    $out = array();
    foreach (gateway_template_name_columns() as $type => $column) {
        $names = array();
        foreach ($selection[$type] as $key) {
            $names[] = $catalog[$type][$key] . ($type === 'invoice' && $key === $layout ? ' (Default)' : '');
        }
        if ($type === 'invoice' && $layout === 'standard') $names[] = 'Standard (old layout) (Default)';
        $out[$column] = gw_substr(gw_implode(', ', $names), 0, 1000);
    }
    return $out;
}

/* Bring a row's name columns up to date (only the columns this database has; only when they differ). */
function gateway_biller_sync_template_names($profile, $link) {
    static $columns = null;
    if ($columns === null) {
        $columns = array();
        $result = mysql_query("SHOW COLUMNS FROM biller_profiles", $link);
        while ($result && ($c = mysql_fetch_assoc($result))) $columns[$c['Field']] = true;
    }
    $id = isset($profile['biller_profile_id']) ? (int)$profile['biller_profile_id'] : 0;
    if (gw_num($id) <= 0) return;
    $set = array();
    foreach (gateway_biller_template_names($profile, $link) as $column => $value) {
        if (!isset($columns[$column])) continue;
        if (isset($profile[$column]) && (string)$profile[$column] === $value) continue;
        $set[] = "`$column`='" . mysql_real_escape_string($value, $link) . "'";
    }
    if ($set) mysql_query('UPDATE biller_profiles SET ' . gw_implode(',', $set) . " WHERE biller_profile_id=$id LIMIT 1", $link);
}

/* Fill the name columns of every profile not filled yet (NULL right after the columns are added), whoever owns it. */
function gateway_biller_fill_missing_template_names($link) {
    $result = @mysql_query("SELECT * FROM biller_profiles WHERE contract_templates IS NULL LIMIT 500", $link);
    while ($result && ($row = mysql_fetch_assoc($result))) gateway_biller_sync_template_names($row, $link);
}

/* ?preview_layout=<invoice layout key> on view_invoice.php / view_receipt.php (display only). */
function gateway_template_preview_layout() {
    if (!isset($_GET['preview_layout']) || !is_string($_GET['preview_layout'])) return '';
    $options = gateway_invoice_layout_options();
    return isset($options[$_GET['preview_layout']]) ? $_GET['preview_layout'] : '';
}

/* Sample documents used for previews; a biller's own newest invoice/receipt when it has one. */
function gateway_template_samples($biller_id, $link) {
    $one = function ($sql) use ($link) {
        $r = mysql_query($sql, $link);
        $row = $r ? mysql_fetch_row($r) : false;
        return $row && $row[0] ? (int)$row[0] : 0;
    };
    $biller_id = (int)$biller_id;
    $s = array(
        'invoice' => $biller_id ? $one("SELECT MAX(invoice_id) FROM invoice WHERE invoice_developer=$biller_id AND COALESCE(is_delete,0)<>1") : 0,
        'receipt' => $biller_id ? $one("SELECT MAX(r.receipt_id) FROM receipt r JOIN invoice i ON i.invoice_id=r.invoice_no WHERE i.invoice_developer=$biller_id AND COALESCE(r.is_delete,0)<>1") : 0,
    );
    if (!$s['invoice']) $s['invoice'] = $one("SELECT MAX(invoice_id) FROM invoice WHERE COALESCE(is_delete,0)<>1");
    if (!$s['receipt']) $s['receipt'] = $one("SELECT MAX(r.receipt_id) FROM receipt r JOIN invoice i ON i.invoice_id=r.invoice_no WHERE COALESCE(r.is_delete,0)<>1");
    $r = mysql_query("SELECT contract_id, contract_booking_id FROM tbl_contract WHERE contract_booking_id>0 ORDER BY contract_id DESC LIMIT 1", $link);
    $c = $r ? mysql_fetch_assoc($r) : false;
    $s['contract_id'] = $c ? (int)$c['contract_id'] : 0;
    $s['booking_id'] = $c ? (int)$c['contract_booking_id'] : 0;
    return $s;
}

/* Preview URL of one template ('' when there is no sample document to show it with). */
function gateway_template_preview_url($type, $key, $biller_id, $samples) {
    $base = WEB_URL;
    $pb = (int)$biller_id > 0 ? '&preview_biller=' . (int)$biller_id : '';
    if ($type === 'contract') {
        if (gw_strpos($key, 'master_') === 0) return $base . 'templates/template_preview.php?doc=master&id=' . (int)gw_substr($key, 7);
        return $base . 'templates/template_preview.php?doc=' . rawurlencode($key);
    }
    if ($type === 'invoice') return $samples['invoice'] ? $base . 'invoice/view_invoice.php?id=' . $samples['invoice'] . $pb . '&preview_layout=' . rawurlencode($key) : '';
    if ($type === 'receipt') {
        // tax / voucher: Tax Invoice layout; non_tax: a non-tax layout
        $view = array('tax' => 'pfm_ot_tax&preview_receipt=tax', 'voucher' => 'pfm_ot_tax&preview_receipt=voucher', 'non_tax' => 'pfm_ot_non_tax');
        return $samples['receipt'] && isset($view[$key]) ? $base . 'invoice/view_receipt.php?id=' . $samples['receipt'] . $pb . '&preview_layout=' . $view[$key] : '';
    }
    if ($type === 'deposit' && $samples['contract_id']) return $base . 'contract/con_deposit_receipt.php?c_id=' . $samples['contract_id'];
    return '';
}
