<?php require_once __DIR__ . '/../php_compat.php';

require_once __DIR__.'/invoice_layouts.php';

function gateway_invoice_tax_totals($amount, $tax_rate, $inclusive) {
    $amount = gw_round((float)$amount, 2);
    $tax_rate = (float)$tax_rate;
    if ($inclusive && gw_num($tax_rate) > 0) {
        $subtotal = gw_round(gw_div($amount , (1 + gw_num($tax_rate) / 100)), 2);
        return array('invoice_sub_total' => $subtotal, 'invoice_tax' => gw_round(gw_num($amount) - gw_num($subtotal), 2),
            'invoice_net_total' => $amount);
    }

    $tax = gw_round(gw_num($amount) * gw_num($tax_rate) / 100, 2);
    return array('invoice_sub_total' => $amount, 'invoice_tax' => $tax,
        'invoice_net_total' => gw_round(gw_num($amount) + gw_num($tax), 2));
}

function gateway_invoice_totals_include_vat($stored_subtotal, $stored_tax, $stored_total, $item_sum) {
    $subtotal = gw_round((float)$stored_subtotal, 2);
    $tax = gw_round((float)$stored_tax, 2);
    $total = gw_round((float)$stored_total, 2);
    return $item_sum !== null && gw_num($tax) != 0 && !gw_eq($total , $subtotal)
        && gw_round(gw_num($subtotal) + gw_num($tax), 2) === $total && gw_round((float)$item_sum, 2) === $total;
}

function gateway_invoice_pfm_vat($biller, $link) {
    if (gateway_biller_invoice_layout($biller) !== 'pfm_ot_tax') return false;
    $tax_id = isset($biller['tax_id']) ? (int)$biller['tax_id'] : 0;
    // This template specifies 10% VAT. Prefer its configured master tax.
    $query = mysql_query(
        "SELECT id, tax_name, tax_rate FROM taxes WHERE tax_rate=10
         AND UPPER(TRIM(tax_name)) LIKE 'VAT%'
         ORDER BY (id=$tax_id) DESC, id LIMIT 1", $link
    );
    return $query ? mysql_fetch_assoc($query) : false;
}

function gateway_invoice_apply_pfm_vat(&$post, $biller, $link) {
    if (gateway_biller_invoice_layout($biller) !== 'pfm_ot_tax') return;
    $vat = gateway_invoice_pfm_vat($biller, $link);
    if (!$vat) throw new RuntimeException('Configure the 10% VAT master tax before saving this biller’s invoice.');

    $amount = 0;
    $billable_lines = 0;
    $item_types = isset($post['invoice_item_type']) && is_array($post['invoice_item_type'])
        ? $post['invoice_item_type'] : array();
    foreach ($item_types as $index => $item_type) {
        if ($item_type === '') continue;
        if (!isset($post['invoice_item_total'][$index]) || !gw_is_numeric($post['invoice_item_total'][$index])) {
            throw new InvalidArgumentException('Enter a valid amount for every invoice item.');
        }
        $line_amount = gw_round((float)$post['invoice_item_total'][$index], 2);
        $post['invoice_item_total'][$index] = gw_number_format($line_amount, 2, '.', '');
        $amount = gw_num($amount) + gw_num( $line_amount);
        $billable_lines++;
    }
    if (!$billable_lines) throw new InvalidArgumentException('Add at least one item to the invoice.');

    $totals = gateway_invoice_tax_totals($amount, $vat['tax_rate'], true);
    $post['tax_id'] = (int)$vat['id'];
    $post['invoice_vat'] = $vat['tax_name'];
    $post['invoice_tax_percentage'] = (float)$vat['tax_rate'];
    foreach ($totals as $field => $value) $post[$field] = $value;
    $post['receipt_amount'] = 0;
    $post['balance_amount'] = $totals['invoice_net_total'];
}

// PFM SCSF RTA is a non-tax template: its invoices never carry VAT,
// whatever tax the biller profile or the form selected.
function gateway_invoice_layout_is_non_tax($biller) {
    return gateway_biller_invoice_layout($biller) === 'pfm_scsf_rta';
}

// Zero the VAT fields of an invoice row/POST array so total = subtotal.
function gateway_invoice_remove_vat(&$values) {
    $subtotal = gw_round((float)$values['invoice_sub_total'], 2);
    $paid = isset($values['receipt_amount']) ? gw_round((float)$values['receipt_amount'], 2) : 0;
    $values['tax_id'] = 0;
    $values['invoice_vat'] = 'No';
    $values['invoice_tax'] = 0;
    $values['invoice_tax_percentage'] = 0;
    $values['invoice_sub_total'] = gw_number_format($subtotal, 2, '.', '');
    $values['invoice_net_total'] = gw_number_format($subtotal, 2, '.', '');
    $values['balance_amount'] = gw_number_format(gw_max(0, gw_num($subtotal) - gw_num($paid)), 2, '.', '');
}

function gateway_invoice_save_query($sql, $link, $check) {
    $result = mysql_query($sql, $link);
    if ($check && !$result) {
        error_log('Invoice operation failed: '.mysql_error($link));
        throw new RuntimeException('The invoice could not be saved.');
    }
    return $result;
}

function gateway_invoice_payment_total($invoice_id, $link, $exclude_receipt_id = 0) {
    $invoice_id = (int)$invoice_id;
    $exclude_receipt_id = (int)$exclude_receipt_id;
    $result = gateway_invoice_save_query("SELECT COALESCE(SUM(d.amount_paid),0) AS paid
        FROM receipt_details d JOIN receipt r ON r.receipt_id=d.receipt_id
        WHERE d.invoice_id=$invoice_id AND d.receipt_id<>$exclude_receipt_id
            AND COALESCE(d.is_delete,0)<>1 AND COALESCE(r.is_delete,0)<>1", $link, true);
    $row = mysql_fetch_assoc($result);
    return gw_round((float)$row['paid'], 2);
}

function gateway_invoice_refresh_receipt_statuses($invoice_id, $link) {
    $invoice_id = (int)$invoice_id;
    $result = gateway_invoice_save_query("SELECT DISTINCT receipt_id FROM receipt_details
        WHERE invoice_id=$invoice_id AND COALESCE(is_delete,0)<>1 ORDER BY receipt_id", $link, true);
    while ($row = mysql_fetch_assoc($result)) {
        $receipt_id = (int)$row['receipt_id'];
        $locked = gateway_invoice_save_query("SELECT receipt_id FROM receipt
            WHERE receipt_id=$receipt_id AND COALESCE(is_delete,0)<>1 FOR UPDATE", $link, true);
        if (!mysql_num_rows($locked)) continue;
        $unsettled = gateway_invoice_save_query("SELECT 1 FROM receipt_details d JOIN invoice i ON i.invoice_id=d.invoice_id
            WHERE d.receipt_id=$receipt_id AND COALESCE(d.is_delete,0)<>1 AND i.invoice_net_total >
            COALESCE((SELECT SUM(p.amount_paid) FROM receipt_details p JOIN receipt r ON r.receipt_id=p.receipt_id
                WHERE p.invoice_id=i.invoice_id AND COALESCE(p.is_delete,0)<>1 AND COALESCE(r.is_delete,0)<>1),0)
            LIMIT 1", $link, true);
        $status = mysql_num_rows($unsettled) ? 1 : 2;
        gateway_invoice_save_query("UPDATE receipt SET status=$status WHERE receipt_id=$receipt_id", $link, true);
    }
}

function gateway_invoice_editor_details($invoice_id, $link) {
    $invoice_id = (int)$invoice_id;
    $result = gateway_invoice_save_query("SELECT * FROM invoice_details WHERE invoice_id=$invoice_id
        AND COALESCE(is_delete,0)<>1 ORDER BY invoice_detail_id", $link, true);
    $rows = array();
    while ($row = mysql_fetch_assoc($result)) $rows[(int)$row['invoice_detail_id']] = $row;
    return $rows;
}

function gateway_invoice_editor_basis($invoice, $items) {
    $line_total = gw_round(gw_array_sum(gw_array_column($items, 'invoice_item_total')), 2);
    $subtotal = gw_round((float)$invoice['invoice_sub_total'], 2);
    $net = gw_round((float)$invoice['invoice_net_total'], 2);
    $tax = gw_is_numeric($invoice['invoice_tax']) ? gw_round((float)$invoice['invoice_tax'], 2) : gw_round(gw_num($net) - gw_num($subtotal), 2);
    $included = gateway_invoice_totals_include_vat($subtotal, $tax, $net, $line_total);
    if ($tax !== 0.0 && $subtotal === $net && $line_total === $net) $included = true;
    $rate = gw_is_numeric($invoice['invoice_tax_percentage']) ? (float)$invoice['invoice_tax_percentage'] : 0;
    $untaxed = $included ? gw_num($net) - gw_num($tax) : $subtotal;
    if (gw_num($tax) != 0 && gw_num($rate) <= 0 && gw_num($untaxed) != 0) $rate = gw_div($tax , $untaxed) * 100;
    return array('itemsTotal'=>$line_total, 'subtotal'=>$subtotal, 'net'=>$net, 'tax'=>$tax, 'rate'=>$rate,
        'includesVat'=>$included, 'balance'=>(float)$invoice['balance_amount']);
}

function gateway_invoice_editor_line($item) {
    return array(
        'invoice_item_date'=>empty($item['invoice_item_date']) ? null : (string)$item['invoice_item_date'],
        'invoice_item_type'=>(string)$item['invoice_item_type'], 'invoice_item'=>(int)$item['invoice_item'],
        'invoice_item_desc'=>str_replace(array("\r\n","\r"), "\n", (string)$item['invoice_item_desc']),
        'invoice_item_unit'=>(float)$item['invoice_item_unit'], 'invoice_item_rate'=>gw_round((float)$item['invoice_item_rate'], 6),
        'invoice_item_total'=>gw_round((float)$item['invoice_item_total'], 2)
    );
}

function gateway_invoice_edit_assignments($fields, $link) {
    $assignments = array();
    foreach ($fields as $field=>$value) {
        $assignments[] = $field.'='.($value === null ? 'NULL' : "'".mysql_real_escape_string((string)$value, $link)."'");
    }
    return gw_implode(',', $assignments);
}

function gateway_invoice_submitted_lines($post, $stored, $invoice_date) {
    $has_line_ids = isset($post['invoice_detail_id']) && is_array($post['invoice_detail_id']);
    $fallback_ids = gw_array_keys($stored);
    $types = isset($post['invoice_item_type']) && is_array($post['invoice_item_type']) ? $post['invoice_item_type'] : array();
    $lines = array();
    $submitted_ids = array();
    $fields = array('invoice_item_date','invoice_item_type','invoice_item','invoice_item_desc','invoice_item_unit',
        'invoice_item_rate','invoice_item_total');
    foreach ($types as $key=>$type) {
        $id = $has_line_ids ? (isset($post['invoice_detail_id'][$key]) ? (int)$post['invoice_detail_id'][$key] : 0)
            : (isset($fallback_ids[$key]) ? $fallback_ids[$key] : 0);
        $original = $id && isset($stored[$id]) ? $stored[$id] : null;
        if ($id && (!$original || isset($submitted_ids[$id]))) throw new InvalidArgumentException('The invoice items changed. Reload the invoice and try again.');
        if ($type === '' && !$original) continue;
        if ($id) $submitted_ids[$id] = true;
        $values = array();
        foreach ($fields as $field) {
            $values[$field] = isset($post[$field][$key]) ? $post[$field][$key] : ($original ? $original[$field] : null);
        }
        if ($original && $values['invoice_item'] === '' && $type === $original['invoice_item_type']) {
            $values['invoice_item'] = $original['invoice_item'];
        }
        $date = $values['invoice_item_date'];
        if ($date && $date !== '0000-00-00') {
            $timestamp = gw_strtotime($date);
            if ($timestamp === false) throw new InvalidArgumentException('Enter a valid date for each invoice item.');
            $values['invoice_item_date'] = gw_date('Y-m-d', $timestamp);
        } elseif (!$original) {
            $values['invoice_item_date'] = $invoice_date;
        } elseif ($date === '') {
            $values['invoice_item_date'] = $original['invoice_item_date'];
        }
        foreach (array('invoice_item_unit','invoice_item_rate','invoice_item_total') as $field) {
            if (!gw_is_numeric($values[$field]) || !is_finite((float)$values[$field])) {
                if ($original && ($values[$field] === '' || $values[$field] === null) && $original[$field] === null) continue;
                throw new InvalidArgumentException('Enter a valid amount, rate and quantity for each invoice item.');
            }
        }
        $lines[] = array('id'=>$id, 'values'=>gateway_invoice_editor_line($values));
    }
    if (!$lines && $stored) throw new InvalidArgumentException('Keep at least one invoice item.');
    return array($lines, array_diff_key($stored, $submitted_ids));
}

/* Due days of an invoice (2026-12-23): an invoice from a contract's Auto Invoice plan uses that plan's
 * Due Days (7-15); every other invoice (manual, utility bill, etc.) is due 7 days after its invoice date.
 * The DB triggers trg_invoice_due_7d_* enforce the same rule. */
function gateway_invoice_due_days($invoice, $link) {
    $uid = isset($invoice['invoice_schedule_uid']) ? gw_trim((string)$invoice['invoice_schedule_uid']) : '';
    if ($uid === '') return 7;
    $result = mysql_query("SELECT due_days FROM contract_invoice WHERE schedule_uid='" . mysql_real_escape_string($uid, $link) . "' LIMIT 1", $link);
    $plan = $result ? mysql_fetch_assoc($result) : false;
    if ($plan && $plan['due_days'] !== null && $plan['due_days'] !== '') return gw_min(15, gw_max(7, (int)$plan['due_days']));
    // Plan not found: keep the gap the invoice was issued with.
    $from = gw_strtotime((string)$invoice['invoice_date']);
    $to = gw_strtotime((string)$invoice['invoice_due_date']);
    $gap = ($from && $to) ? (int)gw_round((gw_num($to) - gw_num($from)) / 86400) : 7;
    return gw_num($gap) >= 0 ? $gap : 7;
}

/* Invoice Split keeps its own copy of the lines. When that copy only repeats them, drop it so the split follows the
 * edited lines; a split that staff changed by hand is kept. */
function gateway_invoice_drop_mirrored_split($invoice, $stored, $link) {
    $items = empty($invoice['invoice_split_items']) ? null : json_decode($invoice['invoice_split_items'], true);
    if (!is_array($items) || gw_count($items) !== gw_count($stored)) return;
    $lines = gw_array_values($stored);
    $unit = mysql_fetch_assoc(gateway_invoice_save_query('SELECT unit_no FROM tbl_add_unit WHERE uid='.(int)$invoice['invoice_unit'], $link, true));
    foreach (gw_array_values($items) as $index => $item) {
        if (!isset($item['item'], $item['quantity'], $item['total_cents'])
            || !isset($item['unit']) || !$unit || gw_trim($item['unit']) !== gw_trim($unit['unit_no'])
            || gw_trim($item['item']) !== gw_trim($lines[$index]['invoice_item_desc'])
            || (float)$item['quantity'] !== (float)$lines[$index]['invoice_item_unit']
            || (int)$item['total_cents'] !== (int)gw_round(gw_num($lines[$index]['invoice_item_total']) * 100)) return;
    }
    $id = (int)$invoice['invoice_id'];
    gateway_invoice_save_query("UPDATE invoice SET invoice_split_items=NULL WHERE invoice_id=$id", $link, true);
    $table = mysql_query("SHOW TABLES LIKE 'invoice\\_split\\_items'", $link);
    if ($table && mysql_num_rows($table)) gateway_invoice_save_query("DELETE FROM invoice_split_items WHERE invoice_id=$id", $link, true);
}

function gateway_invoice_edit_existing($post, $user_type, $user_id, $link) {
    $id = filter_var($post['invoice_id'], FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1)));
    if ($id === false) throw new InvalidArgumentException('The invoice could not be found.');
    $invoice = mysql_fetch_assoc(gateway_invoice_save_query("SELECT * FROM invoice WHERE invoice_id=$id FOR UPDATE", $link, true));
    if (!$invoice) throw new InvalidArgumentException('The invoice could not be found.');
    $role = (int)$_SESSION['login_type'];
    $scope = get_complex_query('b');
    if ($role === 1 && empty($_SESSION['building_ids'])) $scope = '1=0';
    if (gw_num($role) > 5) { require_once __DIR__.'/../gw_staff_access.php'; $scope = gw_staff_building_scope('b.bldid'); }
    $allowed = gateway_invoice_save_query("SELECT i.invoice_id FROM invoice i
        LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(i.invoice_complex,0),u.building_id)
        WHERE i.invoice_id=$id AND ($scope)", $link, true);
    if (!mysql_num_rows($allowed)) throw new InvalidArgumentException('The invoice could not be found.');

    // Keep the original issuer and tax snapshot. Only an intentional line-amount edit recalculates totals.
    $stored = gateway_invoice_editor_details($id, $link);
    if (isset($post['invoice_lines_version']) && $post['invoice_lines_version'] !== hash('sha256', serialize($stored))) {
        throw new InvalidArgumentException('The invoice items changed. Reload the invoice and try again.');
    }
    $header = array();
    foreach (array('invoice_date','invoice_due_date','invoice_contact_no','invoice_billing_period_start',
        'invoice_billing_period_end','invoice_payment_method','invoice_notes') as $field) {
        if (isset($post[$field])) $header[$field] = $post[$field];
    }
    // Template: Non Tax templates can be swapped; Tax <-> Non Tax would change the issued amounts.
    require_once __DIR__.'/biller_template_resolver.php';
    if (isset($post['invoice_template']) && gateway_invoice_template_supported($link)
        && ($biller = gateway_saved_invoice_biller((int)$invoice['invoice_developer'], 0, '', $link))) {
        $template = gateway_posted_invoice_template($post, $biller, $link);
        $current = gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller, (string)$invoice['invoice_template']));
        $chosen = gateway_biller_invoice_layout(gateway_biller_with_invoice_template($biller, $template));
        if (!gateway_invoice_template_change_allowed($invoice, $current, $chosen)) {
            throw new InvalidArgumentException('Tax and Non Tax templates cannot be switched on an issued invoice. Void it and generate a new one.');
        }
        if ($chosen !== $current) $header['invoice_template'] = $template === '' ? null : $template;
    }
    // The due date is never typed in: invoice date + this invoice's due days (Auto Invoice plan, else 7).
    unset($header['invoice_due_date']);
    if (isset($header['invoice_date']) || !empty($invoice['invoice_schedule_uid'])) {
        $base = isset($header['invoice_date']) ? $header['invoice_date'] : $invoice['invoice_date'];
        if (gw_strtotime($base)) $header['invoice_due_date'] = gw_date('Y-m-d', gw_strtotime($base . ' +' . gateway_invoice_due_days($invoice, $link) . ' days'));
    }
    $amount_changed = false;
    if (isset($post['invoice_item_type']) || !empty($post['invoice_lines_version'])) {
        list($lines, $removed) = gateway_invoice_submitted_lines($post, $stored, $invoice['invoice_date']);
        $new_total = 0;
        foreach ($lines as $line) $new_total = gw_num($new_total) + gw_num( $line['values']['invoice_item_total']);
        $new_total = gw_round($new_total, 2);
        $basis = gateway_invoice_editor_basis($invoice, $stored);
        $amount_changed = $new_total !== $basis['itemsTotal'];
        if ($amount_changed) {
            if ((int)$invoice['is_delete'] === 1 || (int)$invoice['status'] === 5) {
                throw new InvalidArgumentException('Line amounts cannot be changed on a void invoice.');
            }
            if ($stored && !$basis['includesVat'] && ($basis['itemsTotal'] !== $basis['subtotal']
                || gw_round(gw_num($basis['subtotal']) + gw_num($basis['tax']), 2) !== $basis['net'])) {
                throw new InvalidArgumentException('The recorded invoice totals need an explicit correction before the line amounts can change.');
            }
            $totals = gateway_invoice_tax_totals($new_total, $basis['rate'], $basis['includesVat']);
            $paid = gateway_invoice_payment_total($id, $link);
            if (gw_num($paid) > 0 && gw_rel($totals['invoice_net_total'] , '<',  $paid)) {
                throw new InvalidArgumentException('The invoice total is below payments already recorded for this invoice.');
            }
            $header = gw_num($header) + gw_num( $totals);
            $header['receipt_amount'] = $paid;
            $header['balance_amount'] = gw_round(gw_max(0, gw_num($totals['invoice_net_total']) - gw_num($paid)), 2);
            if (gw_in_array((int)$invoice['status'], array(1,2,3), true)) {
                $header['status'] = gw_num($header['balance_amount']) <= 0 ? 2 : (gw_num($paid) > 0 ? 3 : 1);
                if (gw_num($paid) > 0) $header['invoice_complete'] = $header['status'] === 2 ? 1 : 2;
            }
        }
        $lines_changed = (bool)$removed;
        foreach ($lines as $line) {
            if (!$line['id'] || gateway_invoice_editor_line($stored[$line['id']]) !== $line['values']) $lines_changed = true;
        }
        if ($lines_changed) gateway_invoice_drop_mirrored_split($invoice, $stored, $link);
        $user_type = (int)$user_type;
        $user_id = (int)$user_id;
        foreach ($lines as $line) {
            $detail_id = $line['id'];
            $values = $line['values'];
            if ($detail_id && gateway_invoice_editor_line($stored[$detail_id]) === $values) continue;
            $assignments = gateway_invoice_edit_assignments($values, $link);
            if ($detail_id) {
                gateway_invoice_save_query("UPDATE invoice_details SET $assignments WHERE invoice_detail_id=$detail_id AND invoice_id=$id", $link, true);
                continue;
            }
            gateway_invoice_save_query("INSERT INTO invoice_details SET invoice_id=$id,$assignments", $link, true);
            $detail_id = mysql_insert_id($link);
            gateway_invoice_save_query("INSERT INTO invoice_user_stamp (invoice_id,invoice_detail_id,created_user_type,created_user,module)
                VALUES ($id,$detail_id,$user_type,$user_id,'Add')", $link, true);
        }
        if ($removed) {
            $ids = gw_implode(',', gw_array_keys($removed));
            gateway_invoice_save_query("DELETE FROM invoice_details WHERE invoice_id=$id AND invoice_detail_id IN ($ids)", $link, true);
        }
    }
    if (isset($post['status'], $post['invoice_status_original']) && (int)$post['status'] !== (int)$post['invoice_status_original']
        && gw_in_array((int)$post['status'], array(1,2,3,4,5), true)) {
        $header['status'] = (int)$post['status'];
    }
    if (!isset($header['invoice_complete']) && (float)$invoice['receipt_amount'] <= 0
        && isset($post['invoice_complete']) && gw_in_array((int)$post['invoice_complete'], array(1,2), true)) {
        $header['invoice_complete'] = (int)$post['invoice_complete'];
    }
    if ($header) {
        $assignments = gateway_invoice_edit_assignments($header, $link);
        gateway_invoice_save_query("UPDATE invoice SET $assignments WHERE invoice_id=$id", $link, true);
    }
    if ($amount_changed) gateway_invoice_refresh_receipt_statuses($id, $link);
    return $invoice;
}
