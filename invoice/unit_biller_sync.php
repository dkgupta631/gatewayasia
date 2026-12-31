<?php require_once __DIR__ . '/../php_compat.php';
/*
 * Keep invoices on the unit's current biller profile.
 *
 * The unit's Owner / Tenant Biller Profile (tbl_add_unit) decides which biller and
 * invoice template an invoice uses. When that assignment changes, or a contract
 * saves invoices with an outdated biller, call one of these functions:
 *   - unpaid issued invoices (no receipts) move to the unit's current biller;
 *   - pending scheduled invoices (cron_invoice) move as well;
 *   - VAT is recalculated for the new template, and the customer total stays the same:
 *       PFM OT TAX               -> 10% VAT included in the total
 *       PFM SCSF RTA / OT Non Tax -> no VAT
 *       other templates          -> amounts kept (VAT that was included is removed)
 *   - invoices that already have payments are never changed.
 */
require_once __DIR__.'/biller_template_resolver.php';
require_once __DIR__.'/invoice_vat_helpers.php';
require_once __DIR__.'/exchange_rate_helpers.php'; // gateway_auto_invoice_log()

// Sale / Rent for an invoice row: its own sale type, else the contract of its booking.
function gateway_biller_sync_type($row, $link) {
    $type = gateway_invoice_transaction_type(isset($row['invoice_sale_type']) ? $row['invoice_sale_type'] : '');
    if ($type !== '') return $type;
    $booking = (int)$row['lead_id'];
    if (gw_num($booking) <= 0) return '';
    $result = mysql_query('SELECT contract_type FROM tbl_contract WHERE contract_booking_id='.$booking
        .' ORDER BY contract_id DESC LIMIT 1', $link);
    $contract = $result ? mysql_fetch_assoc($result) : false;
    return $contract ? gateway_invoice_transaction_type($contract['contract_type']) : '';
}

// New biller + totals for one row, or null when it is already right.
function gateway_biller_sync_plan($row, $target, $item_sum, $paid, $link) {
    if (!$target || (int)$target['biller_profile_id'] === (int)$row['invoice_developer']) return null;
    // A template chosen for the invoice stays; without one the new biller's default is used.
    $template = isset($row['invoice_template']) ? (string)$row['invoice_template'] : '';
    $kept = gateway_biller_offered_invoice_template($target, $template, $link);
    $target = gateway_biller_with_invoice_template($target, $kept);
    $old = gateway_biller_with_invoice_template(gateway_saved_invoice_biller((int)$row['invoice_developer'], 0, '', $link), $template);
    $old_inclusive = $old && gateway_biller_invoice_layout($old) === 'pfm_ot_tax';
    $layout = gateway_biller_invoice_layout($target);
    $base = gw_num($item_sum) > 0 ? gw_round((float)$item_sum, 2) : gw_round((float)$row['invoice_sub_total'], 2);

    $new = array('invoice_developer' => (int)$target['biller_profile_id']);
    if ($kept !== $template) $new['invoice_template'] = $kept;
    if ($layout === 'pfm_ot_tax') {
        $vat = gateway_invoice_pfm_vat($target, $link);
        if (!$vat) throw new RuntimeException('Configure the 10% VAT master tax for '.gw_trim($target['company_name']).'.');
        $new = gw_num($new) + gw_num( gateway_invoice_tax_totals($base, $vat['tax_rate'], true));
        $new['tax_id'] = (int)$vat['id'];
        $new['invoice_vat'] = $vat['tax_name'];
        $new['invoice_tax_percentage'] = (float)$vat['tax_rate'];
    } elseif ($layout === 'pfm_scsf_rta' || $layout === 'pfm_ot_non_tax' || $old_inclusive) {
        $new = gw_num($new) + gw_num( array('tax_id' => 0, 'invoice_vat' => 'No', 'invoice_tax' => 0, 'invoice_tax_percentage' => 0,
            'invoice_sub_total' => $base, 'invoice_net_total' => $base));
    }
    if (isset($new['invoice_net_total'])) {
        $new['balance_amount'] = gw_max(0, gw_round(gw_num($new['invoice_net_total']) - gw_num($paid), 2));
        foreach (array('invoice_sub_total', 'invoice_tax', 'invoice_net_total', 'balance_amount', 'invoice_tax_percentage') as $f) {
            $new[$f] = gw_number_format((float)$new[$f], 2, '.', '');
        }
    }
    return $new;
}

/* Sync one unit. Returns array('changed' => n, 'skipped_paid' => array(invoice_no...)). */
function gateway_sync_unit_invoice_billers($unit_id, $link) {
    $unit_id = (int)$unit_id;
    $report = array('changed' => 0, 'skipped_paid' => array());
    if (gw_num($unit_id) <= 0) return $report;

    $tables = array(
        'invoice' => "SELECT * FROM invoice WHERE invoice_unit=$unit_id AND COALESCE(is_delete,0)<>1",
        'cron_invoice' => "SELECT * FROM cron_invoice WHERE invoice_unit=$unit_id",
    );
    $updates = array();
    foreach ($tables as $table => $sql) {
        $result = mysql_query($sql, $link);
        if (!$result) throw new RuntimeException('Unable to read invoices for the unit biller update.');
        while ($row = mysql_fetch_assoc($result)) {
            $type = gateway_biller_sync_type($row, $link);
            if ($type === '') continue;
            $target = gateway_unit_biller_profile($unit_id, $type, $link);
            if (!$target || (int)$target['biller_profile_id'] === (int)$row['invoice_developer']) continue;

            $paid = 0;
            if ($table === 'invoice') {
                $paid = gateway_invoice_payment_total((int)$row['invoice_id'], $link);
                if (gw_num($paid) > 0 || (float)$row['receipt_amount'] > 0) { $report['skipped_paid'][] = $row['invoice_no']; continue; }
            }
            $details = $table === 'invoice' ? 'invoice_details' : 'cron_invoice_details';
            $sum_result = mysql_query("SELECT COALESCE(SUM(invoice_item_total),0) AS s FROM $details WHERE invoice_id=".(int)$row['invoice_id'], $link);
            $sum_row = $sum_result ? mysql_fetch_assoc($sum_result) : array('s' => 0);
            $new = gateway_biller_sync_plan($row, $target, (float)$sum_row['s'], $paid, $link);
            if ($new) $updates[] = array($table, $row, $new, $target);
        }
    }
    if (!$updates) return $report;

    gateway_invoice_save_query('START TRANSACTION', $link, true);
    try {
        foreach ($updates as $u) {
            list($table, $row, $new, $target) = $u;
            $set = array();
            foreach ($new as $field => $value) $set[] = "`$field`='".mysql_real_escape_string((string)$value, $link)."'";
            gateway_invoice_save_query("UPDATE `$table` SET ".gw_implode(',', $set)
                .' WHERE invoice_id='.(int)$row['invoice_id'].' AND invoice_developer='.(int)$row['invoice_developer'], $link, true);
            if ($table === 'invoice' && function_exists('gateway_auto_invoice_log')) {
                gateway_auto_invoice_log((int)$row['invoice_id'], 'Updated',
                    'Biller changed to '.gw_trim($target['company_name']).' to match the unit biller profile', $link);
            }
            $report['changed']++;
        }
        gateway_invoice_save_query('COMMIT', $link, true);
    } catch (Exception $e) {
        mysql_query('ROLLBACK', $link);
        throw $e;
    }
    return $report;
}

/* Sync every unit that has invoices for a booking (contract pages store the booking id in lead_id). */
function gateway_sync_booking_invoice_billers($booking_id, $link) {
    $booking_id = (int)$booking_id;
    $report = array('changed' => 0, 'skipped_paid' => array());
    if (gw_num($booking_id) <= 0) return $report;
    $result = mysql_query("SELECT invoice_unit FROM invoice WHERE lead_id=$booking_id
        UNION SELECT invoice_unit FROM cron_invoice WHERE lead_id=$booking_id", $link);
    while ($result && ($row = mysql_fetch_assoc($result))) {
        $one = gateway_sync_unit_invoice_billers((int)$row['invoice_unit'], $link);
        $report['changed'] = gw_num($report['changed']) + gw_num( $one['changed']);
        $report['skipped_paid'] = gw_array_merge($report['skipped_paid'], $one['skipped_paid']);
    }
    return $report;
}
