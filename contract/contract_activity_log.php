<?php require_once __DIR__ . '/../php_compat.php';
/* Contract activity log (contract_user_stamp.details): what changed in each save of edit_contract.php.
 * A snapshot is taken before and after the save and the differences are stored, one per line.
 * Logging must never stop a contract from being saved, so failed queries here are ignored. */

function gateway_activity_text($value) {
    $value = gw_html_entity_decode(strip_tags((string)$value), ENT_QUOTES, 'UTF-8');
    $clean = preg_replace('/\s+/u', ' ', $value);
    return gw_trim($clean === null ? $value : $clean);
}

function gateway_activity_format($value, $type) {
    $value = gateway_activity_text($value);
    if (is_array($type)) {
        return isset($type[$value]) ? $type[$value] : $value;
    }
    if ($type === 'money') return ($value === '' || (float)$value == 0) ? '' : '$' . gw_number_format((float)$value, 2);
    if ($type === 'number') return ($value === '' || (float)$value == 0) ? '' : rtrim(rtrim(gw_number_format((float)$value, 6, '.', ''), '0'), '.');
    if ($type === 'date') {
        if ($value === '' || gw_strpos($value, '0000-00-00') === 0) return '';
        $time = date_create($value); // strtotime() fails after 2038 on 32-bit PHP
        return $time ? $time->format('d M Y') : $value;
    }
    return $value;
}

function gateway_activity_rows($sql, $link) {
    $rows = array();
    $result = @mysql_query($sql, $link);
    while ($result && ($row = mysql_fetch_assoc($result))) $rows[] = $row;
    return $rows;
}

/* $map: column => array(label, format). A '*' format reports only that the value changed, never the value. */
function gateway_activity_fields($row, $map) {
    $fields = array();
    foreach ($map as $column => $definition) {
        if (!gw_array_key_exists($column, $row)) continue;
        $secret = $definition[1] === '*';
        $fields[$definition[0]] = array(gateway_activity_format($row[$column], $secret ? '' : $definition[1]), $secret);
    }
    return $fields;
}

function gateway_contract_activity_snapshot($contract_id, $link) {
    $id = (int)$contract_id;
    $snapshot = array('fields' => array(), 'groups' => array());
    $found = gateway_activity_rows("SELECT * FROM tbl_contract WHERE contract_id=$id LIMIT 1", $link);
    if (!$found) return $snapshot;
    $row = $found[0];
    $yes_no = array('' => 'No', '0' => 'No', '1' => 'Yes', '2' => 'No');

    $snapshot['fields'] = gateway_activity_fields($row, array(
        'contreact_ref_no' => array('Contract No', ''),
        'contract_type' => array('Contract type', array('deal' => 'Sales', 'sale' => 'Sales', 'rental' => 'Rental', 'rent' => 'Rental')),
        'contract_checkin' => array('Start date', 'date'),
        'contract_check_out' => array('End date', 'date'),
        'contract_date' => array('Contract date', 'date'),
        'contract_place' => array('Contract place', ''),
        'c_status' => array('Contract stage', array('0' => 'Draft', '1' => 'Open', '2' => 'Ended', '3' => 'Closed')),
        'contract_status' => array('Contract status', array('0' => 'Inactive', '1' => 'Active')),
        'contract_extension' => array('Extension / termination', array('0' => '', '1' => 'Extended', '2' => 'Terminated', '3' => 'Others')),
        'termination_date' => array('Termination date', 'date'),
        'contract_ext_remarks' => array('Extension remarks', ''),
        'master_label' => array('Master label', ''),
        'guest_name' => array('Guest name', ''),
        'contract_deposit' => array('Deposit', 'money'),
        'contract_room_rent' => array('Room rent', 'money'),
        'daily_room_rate' => array('Daily rate', 'money'),
        'weekly_room_rate' => array('Weekly rate', 'money'),
        'monthly_room_rate' => array('Monthly rate', 'money'),
        'contract_rate_type' => array('Rate type', array('1' => 'Fixed Rate', '2' => 'Variable Rate')),
        'contract_rate_plan_offer_code' => array('Offer code', ''),
        'inhouse_status' => array('In-house', $yes_no),
        'house_keep_status' => array('Housekeeping', $yes_no),
        'house_keep_days' => array('Housekeeping days', ''),
        'laundry_status' => array('Laundry', $yes_no),
        'laundry_days' => array('Laundry days', ''),
        'laundry_time_slots' => array('Laundry time slots', '*'),
        'no_adult' => array('Adults', 'number'),
        'no_child' => array('Children', 'number'),
        'no_pets' => array('Pets', 'number'),
        'no_guest' => array('Guests', 'number'),
        'witnes_name' => array('Witness name', ''),
        'witnes_tel' => array('Witness phone', ''),
        'witnes_doc_detail' => array('Witness document details', ''),
        'witnes_doc' => array('Witness document', ''),
        'contract_doc' => array('Contract document', ''),
        'contract_img' => array('Contract image', ''),
        'contract_memo' => array('Memo', ''),
        'contract_clause' => array('Clause', ''),
        'invoice_desc' => array('Invoice description', ''),
        'remarks' => array('Remarks', ''),
        'contract_message' => array('Message', ''),
        'contract_remarks' => array('Contract remarks', '')
    ));

    // Unit and its biller: same source as the editor (latest unit history row, then the contract itself).
    $history = gateway_activity_rows("SELECT unit FROM contract_unit_history WHERE contract_id=$id AND unit>0 ORDER BY cuh_id DESC LIMIT 1", $link);
    $unit_id = $history ? (int)$history[0]['unit'] : (int)$row['contract_entity_id'];
    $sale = gw_in_array(strtolower(gw_trim($row['contract_type'])), array('sale', 'sales', 'deal', 'scon', 'owner'), true);
    $biller = $sale ? 'owner_biller_profile_id' : 'tenant_biller_profile_id';
    $unit = gateway_activity_rows("SELECT u.unit_no, b.name AS complex, p.company_name FROM tbl_add_unit u
        LEFT JOIN tbl_add_building_info b ON b.bldid=u.building_id
        LEFT JOIN biller_profiles p ON p.biller_profile_id=u.$biller WHERE u.uid=$unit_id", $link);
    $unit = $unit ? $unit[0] : array('unit_no' => '', 'complex' => '', 'company_name' => '');
    $snapshot['fields'] = gw_num($snapshot['fields']) + gw_num( gateway_activity_fields($unit, array(
        'complex' => array('Complex', ''), 'unit_no' => array('Unit', ''), 'company_name' => array('Biller', ''))));

    $ref = mysql_real_escape_string($row['contreact_ref_no'], $link);
    $booking = (int)$row['contract_booking_id'];
    // title => query, stable key column ('' = by position, the editor rewrites these rows), name column, columns
    $groups = array(
        'Auto invoice' => array("SELECT * FROM contract_invoice WHERE contract_id=$id AND type=1 ORDER BY auto_invoice_id", 'schedule_uid', 'description', array(
            'description' => array('Description', ''), 'total' => array('Amount', 'money'), 'units' => array('Units', 'number'),
            'rate' => array('Rate', 'number'), 'invoice_date' => array('Invoice date', 'date'), 'invoice_due_date' => array('Due date', 'date'),
            'due_days' => array('Due days', 'number'), 'invoice_period' => array('Period', ''),
            'plan_active' => array('Active', array('0' => 'No', '1' => 'Yes')),
            'invoice_notes' => array('Notes', ''), 'invoice_template' => array('Template', ''))),
        'Billing cycle' => array("SELECT * FROM contract_billing WHERE contract_id=$id ORDER BY billing_id", '', 'billing_unit_no', array(
            'billing_unit_no' => array('Unit', ''), 'billing_from' => array('From', 'date'), 'billing_to' => array('To', 'date'),
            'billing_monthly_contract_rent' => array('Monthly rent', 'money'), 'billing_remark' => array('Remark', ''), 'bill_sts' => array('Status', ''))),
        'Deposit' => array("SELECT * FROM deposit_history WHERE contract_id=$id ORDER BY deposit_id", '', 'deposit_desc', array(
            'deposit_desc' => array('Description', ''), 'depodit_amount' => array('Amount', 'money'),
            'deposit_date' => array('Date', 'date'), 'deposit_pay_method' => array('Payment method', ''))),
        'Occupant' => array("SELECT * FROM contract_dependencies WHERE contract_id=$id ORDER BY depen_id", 'depen_id', 'depen_name', array(
            'depen_name' => array('Name', ''), 'depen_relation' => array('Relation', ''), 'depen_gender' => array('Gender', ''),
            'occ_type' => array('Type', ''), 'depen_ph_no' => array('Phone', ''), 'depen_dob' => array('Date of birth', 'date'),
            'depen_from_date' => array('From', 'date'), 'depen_to_date' => array('To', 'date'),
            'depen_laundry_service' => array('Laundry', ''), 'depen_parking' => array('Parking', ''),
            'depen_passport_no' => array('Passport No', '*'), 'depen_passport_expiry_date' => array('Passport expiry', 'date'),
            'depen_visa_expiry_date' => array('Visa expiry', 'date'), 'depen_passport_photo' => array('Passport photo', '*'),
            'depen_identity_card_photo' => array('Identity card photo', '*'), 'depen_visa_file' => array('Visa file', '*'),
            'password' => array('Password', '*'))),
        'Issued item' => array("SELECT * FROM contract_items WHERE contract_id=$id ORDER BY con_item_id", 'con_item_id', 'issued_item', array(
            'issued_item' => array('Item', ''), 'issued_item_desc' => array('Description', ''), 'issued_date' => array('Issued', 'date'),
            'return_date' => array('Returned', 'date'), 'item_remarks' => array('Remarks', ''))),
        'Utility' => array("SELECT * FROM tbl_utility_contract WHERE utility_contract_ids=$id ORDER BY utility_cmainprimary_id", 'utility_cmainprimary_id', '', array(
            'utility_contract_index_meter_reading' => array('Meter reading', 'number'), 'utility_contract_amount_per_unit' => array('Amount per unit', 'number'))),
        'Meter' => array("SELECT * FROM tbl_contract_meter WHERE contract_id IN ('$ref','$id') ORDER BY id", 'id', 'no', array(
            'no' => array('No', ''), 'reading_at' => array('Reading', ''), 'meter_rate' => array('Rate', ''), 'due_date' => array('Due date', ''),
            'billing_type' => array('Billing type', ''), 'billing_option' => array('Billing option', ''))),
        'Parking' => array("SELECT * FROM parking_allocations WHERE fcid=$booking AND contractid=$id ORDER BY id", '', '', array(
            'from_slot' => array('From slot', ''), 'to_slot' => array('To slot', ''))),
        'Attachment' => array("SELECT * FROM tbl_attachments WHERE related_type='add_fund' AND related_id=$id ORDER BY id", 'attachment_name', 'attachment_name', array(
            'attachment_name' => array('File', '')))
    );
    foreach ($groups as $title => $group) {
        $snapshot['groups'][$title] = array();
        foreach (gateway_activity_rows($group[0], $link) as $position => $record) {
            $fields = gateway_activity_fields($record, $group[3]);
            $filled = false;
            foreach ($fields as $field) if ($field[0] !== '') $filled = true;
            if (!$filled) continue; // blank row posted by the form
            $key = $group[1] !== '' && !empty($record[$group[1]]) ? 'k' . $record[$group[1]] : 'p' . $position;
            $name = $group[2] !== '' ? gateway_activity_text($record[$group[2]]) : '';
            $snapshot['groups'][$title][$key] = array('name' => $name, 'fields' => $fields);
        }
    }
    return $snapshot;
}

function gateway_activity_short($value) {
    if ($value === '') return '(empty)';
    return gw_num(mb_strlen($value, 'UTF-8')) > 80 ? mb_substr($value, 0, 77, 'UTF-8') . '...' : $value;
}

function gateway_activity_compare($before, $after, $prefix) {
    $lines = array();
    foreach ($after as $label => $new) {
        $old = isset($before[$label]) ? $before[$label] : array('', $new[1]);
        if ($old[0] === $new[0]) continue;
        $from = gateway_activity_short($old[0]);
        $to = gateway_activity_short($new[0]);
        $lines[] = $prefix . $label . ($new[1] || $from === $to ? ' updated' : ': ' . $from . ' → ' . $to);
    }
    return $lines;
}

function gateway_contract_activity_changes($before, $after) {
    $lines = gateway_activity_compare($before['fields'], $after['fields'], '');
    foreach ($after['groups'] as $title => $rows) {
        $previous = isset($before['groups'][$title]) ? $before['groups'][$title] : array();
        foreach (array('added' => array_diff_key($rows, $previous), 'removed' => array_diff_key($previous, $rows)) as $verb => $list) {
            foreach ($list as $record) {
                $parts = array();
                foreach ($record['fields'] as $label => $field) {
                    if ($field[1] || $field[0] === '' || gw_count($parts) >= 3) continue;
                    $parts[] = $field[0] === $record['name'] ? gateway_activity_short($field[0]) : $label . ' ' . gateway_activity_short($field[0]);
                }
                $lines[] = $title . ' ' . $verb . ($parts ? ': ' . gw_implode(', ', $parts) : '');
            }
        }
        foreach (array_intersect_key($rows, $previous) as $key => $record) {
            $name = $previous[$key]['name'] !== '' ? ' "' . gateway_activity_short($previous[$key]['name']) . '"' : '';
            $lines = gw_array_merge($lines, gateway_activity_compare($previous[$key]['fields'], $record['fields'], $title . $name . ' - '));
        }
    }
    return $lines;
}

/* Stores the changes on the stamp row of this save. Does nothing while the details column is not installed. */
function gateway_contract_activity_save($stamp_id, $contract_id, $before, $link) {
    if (!(int)$stamp_id || !$before['fields'] || !gateway_contract_activity_ready($link)) return;
    $lines = gateway_contract_activity_changes($before, gateway_contract_activity_snapshot($contract_id, $link));
    $details = $lines ? gw_implode("\n", $lines) : 'Saved with no changes';
    if (!mysql_query("UPDATE contract_user_stamp SET details='" . mysql_real_escape_string($details, $link) . "' WHERE con_user_stamp_id=" . (int)$stamp_id, $link)) {
        error_log('Contract activity log failed: ' . mysql_error($link));
    }
}

function gateway_contract_activity_ready($link) {
    $column = mysql_query("SHOW COLUMNS FROM contract_user_stamp LIKE 'details'", $link);
    return $column && mysql_num_rows($column) > 0;
}

/* Who made a logged change: array(name, role). Types above 5 are staff permission roles; their user id is staff_id. */
function gateway_contract_activity_user($type, $user_id, $link) {
    static $cache = array();
    $type = (int)$type; $user_id = (int)$user_id;
    $key = $type . ':' . $user_id;
    if (isset($cache[$key])) return $cache[$key];
    $sources = array(
        1 => array('Developer', 'SELECT name FROM tbl_add_admin WHERE aid='),
        2 => array('Owner', 'SELECT o_name AS name FROM tbl_add_owner WHERE ownid='),
        3 => array('Employee', 'SELECT e_name AS name FROM tbl_add_employee WHERE eid='),
        4 => array('Renter', 'SELECT r_full_name AS name FROM tbl_add_rent WHERE rid='),
        5 => array('Super Admin', 'SELECT name FROM tblsuper_admin WHERE user_id=')
    );
    $source = isset($sources[$type]) ? $sources[$type]
        : (gw_num($type) > 5 ? array('Staff', 'SELECT s_name AS name FROM staff WHERE staff_id=') : array('', ''));
    $found = $source[1] !== '' ? gateway_activity_rows($source[1] . $user_id, $link) : array();
    return $cache[$key] = array($found && gw_trim($found[0]['name']) !== '' ? $found[0]['name'] : 'Unknown user', $source[0]);
}
