<?php require_once __DIR__ . '/../php_compat.php';
/* Preview of the manual invoice forms (add_invoice.php, generate_invoice.php), 2026-12-28.
 * The form is posted to view_invoice.php?form_preview=1, which shows the invoice as it would be issued with
 * the values now on the form. Same rules as saving (biller, template, VAT, due date), but nothing is written. */
require_once __DIR__.'/exchange_rate_helpers.php';
require_once __DIR__.'/invoice_vat_helpers.php';
require_once __DIR__.'/biller_template_resolver.php';

function gateway_invoice_form_text($post, $field) {
    return isset($post[$field]) && is_scalar($post[$field]) ? (string)$post[$field] : '';
}

/* A new invoice as the save would store it: array(invoice row, item lines). $scope: allowed complexes (b.bldid). */
function gateway_invoice_form_new($post, $scope, $link) {
    $unit_id = (int)gateway_invoice_form_text($post, 'invoice_unit');
    $complex_id = (int)gateway_invoice_form_text($post, 'invoice_complex');
    $result = mysql_query("SELECT b.ownername FROM (SELECT 1 AS one) x
        LEFT JOIN tbl_add_unit u ON u.uid=$unit_id
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF($complex_id,0))
        WHERE ($scope) LIMIT 1", $link);
    $place = $result ? mysql_fetch_assoc($result) : false;
    if (!$place) throw new InvalidArgumentException('Choose a unit you have access to.');

    $time = gw_strtotime(gateway_invoice_form_text($post, 'invoice_date'));
    $date = $time ? gw_date('Y-m-d', $time) : gateway_invoice_business_date($link);
    list($lines) = gateway_invoice_submitted_lines($post, array(), $date);
    if (!$lines) throw new InvalidArgumentException('Add at least one item to the invoice.');

    $post['invoice_sale_type'] = gateway_new_invoice_transaction_type($post, $link);
    $biller = gateway_unit_biller_profile($unit_id, $post['invoice_sale_type'], $link)
        ?: gateway_saved_invoice_biller((int)gateway_invoice_form_text($post, 'invoice_developer'), 0, '', $link);
    if (!$biller) throw new InvalidArgumentException('Choose a developer first.');
    $template = gateway_posted_invoice_template($post, $biller, $link);
    $chosen = gateway_biller_with_invoice_template($biller, $template);
    gateway_invoice_apply_pfm_vat($post, $chosen, $link); // only the Tax Invoice template
    if (gateway_invoice_layout_is_non_tax($chosen)) gateway_invoice_remove_vat($post);

    $row = array('invoice_id' => 0, 'invoice_date' => $date, 'invoice_due_date' => gw_date('Y-m-d', gw_strtotime($date.' +7 days')),
        'invoice_developer' => (int)$biller['biller_profile_id'], 'invoice_template' => $template, 'status' => 1,
        'invoice_exchange_rate' => null, 'gateway_document_developer' => (int)$place['ownername']);
    foreach (array('invoice_no','lead_id','deal_id','invoice_ref_no','invoice_contact_no','invoice_vat','invoice_customer_name',
        'invoice_customer_address','invoice_customer_contact','invoice_complex','invoice_sub_division','invoice_unit','invoice_owner',
        'invoice_sale_type','invoice_sub_total','invoice_tax','invoice_net_total','invoice_tax_percentage',
        'invoice_payment_method','invoice_notes') as $field) {
        $row[$field] = gateway_invoice_form_text($post, $field);
    }
    foreach (array('invoice_billing_period_start','invoice_billing_period_end') as $field) {
        $time = gw_strtotime(gateway_invoice_form_text($post, $field));
        $row[$field] = $time ? gw_date('Y-m-d', $time) : gateway_invoice_business_date($link);
    }
    try {
        $rate = gateway_exchange_rate_for_date($date, $link);
        $row['invoice_exchange_rate'] = $rate['exchange_rate'];
    } catch (RuntimeException $e) {
        // No rate for this date yet: the view falls back to the current rate.
    }
    return array($row, $lines);
}

/* A stored invoice ($row, already access-checked) with the form's changes, as gateway_invoice_edit_existing() saves them. */
function gateway_invoice_form_edit($row, $post, $link) {
    $stored = gateway_invoice_editor_details((int)$row['invoice_id'], $link);
    $time = gw_strtotime(gateway_invoice_form_text($post, 'invoice_date'));
    if ($time) $row['invoice_date'] = gw_date('Y-m-d', $time);
    if ($time || !empty($row['invoice_schedule_uid'])) {
        // Due days come from the issued dates when the plan is gone, so read them before they change.
        $days = gateway_invoice_due_days(array('invoice_date' => $row['gw_issued_date']) + gw_num($row), $link);
        $row['invoice_due_date'] = gw_date('Y-m-d', gw_strtotime($row['invoice_date'].' +'.$days.' days'));
    }
    foreach (array('invoice_contact_no','invoice_payment_method','invoice_notes') as $field) {
        if (isset($post[$field])) $row[$field] = gateway_invoice_form_text($post, $field);
    }
    foreach (array('invoice_billing_period_start','invoice_billing_period_end') as $field) {
        $time = gw_strtotime(gateway_invoice_form_text($post, $field));
        if ($time) $row[$field] = gw_date('Y-m-d', $time);
    }
    $biller = gateway_saved_invoice_biller((int)$row['invoice_developer'], 0, '', $link);
    if (isset($post['invoice_template']) && $biller && gateway_invoice_template_supported($link)) {
        $template = gateway_posted_invoice_template($post, $biller, $link);
        $current = gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller, (string)$row['invoice_template']));
        $chosen = gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller, $template));
        if (!gateway_invoice_template_change_allowed($row, $current, $chosen)) {
            throw new InvalidArgumentException('Tax and Non Tax templates cannot be switched on an issued invoice.');
        }
        $row['invoice_template'] = $template;
    }
    list($lines) = gateway_invoice_submitted_lines($post, $stored, $row['gw_issued_date']);
    $total = 0;
    foreach ($lines as $line) $total = gw_num($total) + gw_num( $line['values']['invoice_item_total']);
    $basis = gateway_invoice_editor_basis($row, $stored);
    if (gw_round($total, 2) !== $basis['itemsTotal']) {
        $row = gw_num(gateway_invoice_tax_totals($total, $basis['rate'], $basis['includesVat'])) + gw_num($row);
    }
    return array($row, $lines);
}

/* The lines as a MySQL result, so the invoice layouts read them exactly like stored invoice_details rows. */
function gateway_invoice_form_lines_result($lines, $link) {
    $selects = array();
    foreach ($lines as $line) {
        $columns = array();
        foreach ($line['values'] as $field => $value) {
            $columns[] = "'".mysql_real_escape_string((string)$value, $link)."' AS $field";
        }
        $selects[] = 'SELECT '.gw_implode(',', $columns);
    }
    return $selects ? mysql_query(gw_implode(' UNION ALL ', $selects), $link) : false;
}
