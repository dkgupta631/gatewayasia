<?php require_once __DIR__ . '/../php_compat.php';

function gateway_invoice_split_escape($value) {
    return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function gateway_invoice_split_ensure_table($link) {
    $sql = "CREATE TABLE IF NOT EXISTS invoice_split_items (
        invoice_split_item_id INT(11) NOT NULL AUTO_INCREMENT,
        invoice_id INT(11) NOT NULL,
        unit_no VARCHAR(150) NOT NULL DEFAULT '',
        item_name VARCHAR(255) NOT NULL DEFAULT '',
        quantity DECIMAL(20,2) NOT NULL DEFAULT 0.00,
        unit_rate DECIMAL(20,2) NOT NULL DEFAULT 0.00,
        total_amount DECIMAL(20,2) NOT NULL DEFAULT 0.00,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (invoice_split_item_id),
        KEY idx_invoice_split_invoice_id (invoice_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    return (bool) mysql_query($sql, $link);
}

function gateway_invoice_split_item_name($detail, $unitId, $link) {
    $description = isset($detail['invoice_item_desc']) ? gw_trim((string)$detail['invoice_item_desc']) : '';
    if ($description !== '') {
        return $description;
    }

    $itemId = isset($detail['invoice_item']) ? (int)$detail['invoice_item'] : 0;
    $itemType = isset($detail['invoice_item_type']) ? (string)$detail['invoice_item_type'] : '';
    if ($itemType === 'Utility' && gw_num($unitId) > 0) {
        $result = mysql_query("SELECT m.utility_master_name FROM tbl_unit_utility u LEFT JOIN tbl_utility_master m ON m.utility_master_id=u.utility_mastr_id WHERE u.utility_unit_primary_id='".(int)$unitId."' AND u.unit_utility_id='".$itemId."' LIMIT 1", $link);
        if ($result && ($row = mysql_fetch_assoc($result)) && gw_trim((string)$row['utility_master_name']) !== '') {
            return $row['utility_master_name'];
        }
    }
    if ($itemType === 'Payment') {
        $result = mysql_query("SELECT type_name FROM tbl_payment_types WHERE payment_type_id='".$itemId."' LIMIT 1", $link);
        if ($result && ($row = mysql_fetch_assoc($result)) && gw_trim((string)$row['type_name']) !== '') {
            return $row['type_name'];
        }
    }
    if ($itemType === 'Laundry') {
        $result = mysql_query("SELECT ldy_itm_name FROM ldy_items_table WHERE ldy_itm_id='".$itemId."' LIMIT 1", $link);
        if ($result && ($row = mysql_fetch_assoc($result)) && gw_trim((string)$row['ldy_itm_name']) !== '') {
            return $row['ldy_itm_name'];
        }
    }

    return $itemType !== '' ? $itemType : 'Invoice item';
}

function gateway_invoice_split_migrate_legacy_json($invoiceId, $link) {
    $columnResult = mysql_query("SHOW COLUMNS FROM invoice LIKE 'invoice_split_items'", $link);
    if (!$columnResult || mysql_num_rows($columnResult) === 0) {
        return;
    }

    $invoiceResult = mysql_query("SELECT invoice_split_items FROM invoice WHERE invoice_id='".(int)$invoiceId."' LIMIT 1", $link);
    $invoice = $invoiceResult ? mysql_fetch_assoc($invoiceResult) : false;
    if (!$invoice || gw_trim((string)$invoice['invoice_split_items']) === '') {
        return;
    }

    $items = json_decode($invoice['invoice_split_items'], true);
    if (!is_array($items)) {
        return;
    }

    foreach ($items as $item) {
        $unit = mysql_real_escape_string(isset($item['unit']) ? (string)$item['unit'] : '', $link);
        $name = mysql_real_escape_string(isset($item['item']) ? (string)$item['item'] : '', $link);
        $quantity = isset($item['quantity']) ? (float)$item['quantity'] : 0;
        $rate = isset($item['rate_cents']) ? ((float)$item['rate_cents'] / 100) : 0;
        $total = isset($item['total_cents']) ? ((float)$item['total_cents'] / 100) : 0;
        mysql_query("INSERT INTO invoice_split_items (invoice_id,unit_no,item_name,quantity,unit_rate,total_amount) VALUES ('".(int)$invoiceId."','$unit','$name','$quantity','$rate','$total')", $link);
    }
}

function gateway_invoice_split_legacy_items($invoiceId, $link) {
    $columnResult = mysql_query("SHOW COLUMNS FROM invoice LIKE 'invoice_split_items'", $link);
    if (!$columnResult || mysql_num_rows($columnResult) === 0) {
        return array();
    }

    $invoiceResult = mysql_query("SELECT invoice_split_items FROM invoice WHERE invoice_id='".(int)$invoiceId."' LIMIT 1", $link);
    $invoice = $invoiceResult ? mysql_fetch_assoc($invoiceResult) : false;
    if (!$invoice || gw_trim((string)$invoice['invoice_split_items']) === '') {
        return array();
    }

    $legacyItems = json_decode($invoice['invoice_split_items'], true);
    if (!is_array($legacyItems)) {
        return array();
    }

    $items = array();
    foreach ($legacyItems as $item) {
        $quantity = isset($item['quantity']) ? (float)$item['quantity'] : 0;
        $rate = isset($item['rate_cents']) ? ((float)$item['rate_cents'] / 100) : (isset($item['unit_rate']) ? (float)$item['unit_rate'] : 0);
        $total = isset($item['total_cents']) ? ((float)$item['total_cents'] / 100) : (isset($item['total_amount']) ? (float)$item['total_amount'] : gw_round(gw_num($quantity) * gw_num($rate), 2));
        $items[] = array(
            'unit_no' => isset($item['unit']) ? (string)$item['unit'] : (isset($item['unit_no']) ? (string)$item['unit_no'] : ''),
            'item_name' => isset($item['item']) ? (string)$item['item'] : (isset($item['item_name']) ? (string)$item['item_name'] : ''),
            'quantity' => $quantity,
            'unit_rate' => $rate,
            'total_amount' => $total
        );
    }
    return $items;
}

function gateway_invoice_split_data($invoiceId, $link) {
    $invoiceId = (int)$invoiceId;
    $result = mysql_query("SELECT i.invoice_id,i.invoice_no,i.invoice_net_total,i.invoice_unit,i.lead_id,i.deal_id,u.unit_no FROM invoice i LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit WHERE i.invoice_id='$invoiceId' LIMIT 1", $link);
    $invoice = $result ? mysql_fetch_assoc($result) : false;
    if (!$invoice) {
        return false;
    }

    $items = gateway_invoice_split_legacy_items($invoiceId, $link);
    if (!$items) {
        gateway_invoice_split_ensure_table($link);
        $splitResult = mysql_query("SELECT unit_no,item_name,quantity,unit_rate,total_amount FROM invoice_split_items WHERE invoice_id='$invoiceId' ORDER BY invoice_split_item_id", $link);
        if ($splitResult) {
            while ($row = mysql_fetch_assoc($splitResult)) {
                $items[] = array(
                    'unit_no' => (string)$row['unit_no'],
                    'item_name' => (string)$row['item_name'],
                    'quantity' => (float)$row['quantity'],
                    'unit_rate' => (float)$row['unit_rate'],
                    'total_amount' => (float)$row['total_amount']
                );
            }
        }
    }

    if (!$items) {
        $detailResult = mysql_query("SELECT * FROM invoice_details WHERE invoice_id='$invoiceId' AND COALESCE(is_delete,0)<>1 ORDER BY invoice_detail_id", $link);
        if ($detailResult) {
            while ($detail = mysql_fetch_assoc($detailResult)) {
                $items[] = array(
                    'unit_no' => (string)$invoice['unit_no'],
                    'item_name' => gateway_invoice_split_item_name($detail, (int)$invoice['invoice_unit'], $link),
                    'quantity' => (float)$detail['invoice_item_unit'],
                    'unit_rate' => (float)$detail['invoice_item_rate'],
                    'total_amount' => (float)$detail['invoice_item_total']
                );
            }
        }
    }

    $total = 0;
    foreach ($items as $item) {
        $total = gw_num($total) + gw_num( (float)$item['total_amount']);
    }

    return array(
        'invoice_id' => $invoiceId,
        'invoice_no' => (string)$invoice['invoice_no'],
        'issued_total' => (float)$invoice['invoice_net_total'],
        'breakdown_total' => $total,
        'items' => $items
    );
}

function gateway_invoice_split_choices($invoiceId, $link) {
    $invoiceId = (int)$invoiceId;
    $invoiceResult = mysql_query("SELECT invoice_unit,lead_id,deal_id FROM invoice WHERE invoice_id='$invoiceId' LIMIT 1", $link);
    $invoice = $invoiceResult ? mysql_fetch_assoc($invoiceResult) : false;
    if (!$invoice) {
        return array('units' => array(), 'items' => array());
    }

    $units = array();
    $unitSeen = array();
    $leadId = (int)$invoice['lead_id'];
    $dealId = (int)$invoice['deal_id'];
    $unitSql = "SELECT DISTINCT u.uid,u.unit_no
        FROM tbl_contract t
        INNER JOIN tbl_checklist_history h ON h.checlist_his_id=t.contract_booking_id
        LEFT JOIN contract_unit_history cuh ON cuh.cuh_id=(SELECT MAX(ch.cuh_id) FROM contract_unit_history ch WHERE ch.contract_id=t.contract_id)
        LEFT JOIN tbl_add_unit u ON u.uid=COALESCE(NULLIF(cuh.unit,0),NULLIF(t.contract_entity_id,0),NULLIF(h.history_unit,0))
        WHERE (h.checklist_forin_id IN ('$leadId','$dealId') OR h.checlist_his_id IN ('$leadId','$dealId'))
          AND u.uid IS NOT NULL
        ORDER BY u.unit_no";
    $unitResult = mysql_query($unitSql, $link);
    if ($unitResult) {
        while ($row = mysql_fetch_assoc($unitResult)) {
            $unitNo = gw_trim((string)$row['unit_no']);
            if ($unitNo !== '' && !isset($unitSeen[$unitNo])) {
                $units[] = array('id' => (int)$row['uid'], 'name' => $unitNo);
                $unitSeen[$unitNo] = true;
            }
        }
    }

    $invoiceUnit = (int)$invoice['invoice_unit'];
    if (gw_num($invoiceUnit) > 0) {
        $fallbackResult = mysql_query("SELECT uid,unit_no FROM tbl_add_unit WHERE uid='$invoiceUnit' LIMIT 1", $link);
        $fallback = $fallbackResult ? mysql_fetch_assoc($fallbackResult) : false;
        if ($fallback && gw_trim((string)$fallback['unit_no']) !== '' && !isset($unitSeen[$fallback['unit_no']])) {
            array_unshift($units, array('id' => (int)$fallback['uid'], 'name' => (string)$fallback['unit_no']));
            $unitSeen[$fallback['unit_no']] = true;
        }
    }

    $items = array();
    $itemSeen = array();
    $itemQueries = array(
        "SELECT utility_master_name AS item_name FROM tbl_utility_master WHERE COALESCE(utility_master_name,'')<>'' ORDER BY utility_master_name",
        "SELECT type_name AS item_name FROM tbl_payment_types WHERE COALESCE(type_name,'')<>'' ORDER BY type_name",
        "SELECT ldy_itm_name AS item_name FROM ldy_items_table WHERE COALESCE(ldy_itm_name,'')<>'' ORDER BY ldy_itm_name"
    );
    foreach ($itemQueries as $itemSql) {
        $itemResult = mysql_query($itemSql, $link);
        if (!$itemResult) {
            continue;
        }
        while ($row = mysql_fetch_assoc($itemResult)) {
            $name = gw_trim((string)$row['item_name']);
            $key = strtolower($name);
            if ($name !== '' && !isset($itemSeen[$key])) {
                $items[] = $name;
                $itemSeen[$key] = true;
            }
        }
    }

    return array('units' => $units, 'items' => $items);
}

