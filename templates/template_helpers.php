<?php
/* All Templates (2026-12-15): shared helpers for the sidebar menu, templates/all_templates.php,
 * templates/template_preview.php and the read-only ?preview_biller= option of the invoice/receipt views. */

require_once __DIR__ . '/../invoice/invoice_layouts.php';

/* Who sees the "All Templates" menu and page: super admin, owner logins, and staff roles that may
 * list contract templates or invoices. */
function gateway_all_templates_allowed($link) {
    if (empty($_SESSION['objLogin']) || !isset($_SESSION['login_type'])) return false;
    $type = (int)$_SESSION['login_type'];
    if ($type === 5 || $type === 1) return true;
    $result = mysql_query("SELECT 1 FROM privileges p JOIN modules m ON m.module_id=p.module
        WHERE p.user_type=$type AND p.list=1 AND m.module_name IN ('Contract Templates','Invoice') LIMIT 1", $link);
    return $result && mysql_num_rows($result) > 0;
}

/* Biller profiles the current login may preview: shared profiles plus the login's own developer profiles. */
function gateway_template_biller_visible($biller, $link) {
    if (!$biller) return false;
    if ((int)$_SESSION['login_type'] === 5) return true;
    $developer = (int)$biller['developer_id'];
    if ($developer <= 0) return true;
    return function_exists('gateway_biller_profile_developer_id') && $developer === (int)gateway_biller_profile_developer_id($link);
}

/* ?preview_biller=<biller_profile_id> on view_invoice.php / view_receipt.php: show the document with that
 * biller profile's template (layout, header, logo, bank details). Display only; nothing is saved. */
function gateway_template_preview_biller($link) {
    if (!isset($_GET['preview_biller']) || !is_scalar($_GET['preview_biller'])) return false;
    $id = (int)$_GET['preview_biller'];
    if ($id <= 0) return false;
    $result = mysql_query("SELECT * FROM biller_profiles WHERE biller_profile_id=$id LIMIT 1", $link);
    $biller = $result ? mysql_fetch_assoc($result) : false;
    return gateway_template_biller_visible($biller, $link) ? $biller : false;
}

/* The fixed Create Contract documents (booking/*_document.php). */
function gateway_template_contract_documents() {
    return array(
        'tenancy_form' => array('name' => 'Tenancy Form', 'cn' => '租赁意向书', 'pages' => 4,
            'desc' => 'Letter of intent signed before the tenancy agreement.'),
        'tenancy_agreement' => array('name' => 'Tenancy Agreement', 'cn' => '租赁协议', 'pages' => 3,
            'desc' => 'Standard tenancy agreement in English, Chinese and Khmer.'),
        'house_rental' => array('name' => 'House Rental Agreement', 'cn' => '房屋租赁合同', 'pages' => 6,
            'desc' => 'Full house rental agreement in English, Chinese and Khmer.'),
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
    $result = mysql_query("SELECT template_id, template_name FROM tbl_contract_template WHERE template_status=1 ORDER BY template_name", $link);
    while ($result && ($t = mysql_fetch_assoc($result))) $contract['master_' . (int)$t['template_id']] = $t['template_name'];
    $invoice = $receipt = array();
    foreach (gateway_invoice_layout_options() as $key => $label) {
        $label = preg_replace('/\s*\(current layout\)/i', '', $label);
        $invoice[$key] = $label;
        $receipt[$key] = $label . ($key === 'pfm_ot_tax' ? ' – Tax Receipt' : ($key === 'standard' ? ' – Receipt / Tax Receipt' : ' – Receipt'));
    }
    $deposit = array('booking_deposit' => 'Booking Deposit Receipt', 'contract_deposit' => 'Contract Deposit Receipt');
    return $cache = array('contract' => $contract, 'invoice' => $invoice, 'receipt' => $receipt, 'deposit' => $deposit);
}

/* Templates used when nothing has been chosen yet. */
function gateway_template_defaults($invoice_layout) {
    $layout = gateway_invoice_layout_key($invoice_layout);
    return array(
        'contract' => array_keys(gateway_template_contract_documents()),
        'invoice' => array($layout),
        'receipt' => array($layout),
        'deposit' => array('booking_deposit', 'contract_deposit'),
    );
}

/* Clean a selection: known keys only, catalog order; the default invoice layout is always included. */
function gateway_template_clean_selection($selection, $invoice_layout, $link) {
    $catalog = gateway_template_catalog($link);
    $layout = gateway_invoice_layout_key($invoice_layout);
    $clean = array();
    foreach ($catalog as $type => $options) {
        $picked = isset($selection[$type]) && is_array($selection[$type]) ? array_map('strval', array_filter($selection[$type], 'is_scalar')) : array();
        if ($type === 'invoice' || $type === 'receipt') $picked[] = $layout;
        $clean[$type] = array_values(array_intersect(array_keys($options), $picked));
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
    return $encoded !== false && strlen($encoded) <= 65535 ? $encoded : $payment_details;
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
        if (strpos($key, 'master_') === 0) return $base . 'templates/template_preview.php?doc=master&id=' . (int)substr($key, 7);
        return $base . 'templates/template_preview.php?doc=' . rawurlencode($key);
    }
    if ($type === 'invoice') return $samples['invoice'] ? $base . 'invoice/view_invoice.php?id=' . $samples['invoice'] . $pb . '&preview_layout=' . rawurlencode($key) : '';
    if ($type === 'receipt') return $samples['receipt'] ? $base . 'invoice/view_receipt.php?id=' . $samples['receipt'] . $pb . '&preview_layout=' . rawurlencode($key) : '';
    if ($type === 'deposit' && $samples['contract_id']) {
        return $key === 'booking_deposit'
            ? $base . 'contract/deposit_receipt.php?his_id=' . $samples['booking_id'] . '&eid=' . $samples['contract_id']
            : $base . 'contract/con_deposit_receipt.php?c_id=' . $samples['contract_id'];
    }
    return '';
}
