<?php require_once __DIR__ . '/../php_compat.php';
function gateway_invoice_transaction_type($type) {
    $type = strtolower(gw_trim((string)$type));
    if (gw_in_array($type, array('sale', 'sales', 'deal', 'scon', 'owner'), true)) return 'Sale';
    if (gw_in_array($type, array('rent', 'rental', 'lease', 'rcon'), true)) return 'Rent';
    return '';
}

function gateway_new_invoice_transaction_type($post, $link) {
    $deal_id = isset($post['deal_id']) ? (int)$post['deal_id'] : 0;
    $lead_id = isset($post['lead_id']) ? (int)$post['lead_id'] : 0;
    $unit_id = isset($post['invoice_unit']) ? (int)$post['invoice_unit'] : 0;
    if (gw_num($unit_id) > 0 && (gw_num($lead_id) > 0 || gw_num($deal_id) > 0)) {
        // Contract pages store the booking ID in lead_id and may repeat it in deal_id.
        // The general invoice form stores the customer lead first and the booking second.
        if (gw_num($deal_id) > 0) {
            $history_match = "(checlist_his_id=$lead_id AND (checklist_forin_id=$deal_id OR checlist_his_id=$deal_id))
                OR (checlist_his_id=$deal_id AND (checklist_forin_id=$lead_id OR $lead_id=0))";
        } else {
            $history_match = "checlist_his_id=$lead_id OR checklist_forin_id=$lead_id";
        }
        $result = mysql_query("SELECT history_type FROM tbl_checklist_history
            WHERE history_unit=$unit_id AND ($history_match)
            ORDER BY CASE WHEN checlist_his_id=$lead_id THEN 0 ELSE 1 END, checlist_his_id DESC LIMIT 1", $link);
        if ($result && ($history = mysql_fetch_assoc($result))) {
            $type = gateway_invoice_transaction_type($history['history_type']);
            if ($type !== '') return $type;
        }
    }

    return gateway_invoice_transaction_type(isset($post['invoice_sale_type']) ? $post['invoice_sale_type'] : '') ?: 'Rent';
}

function gateway_unit_biller_profile($unit_id, $transaction_type, $link) {
    $unit_id = (int)$unit_id;
    if (gw_num($unit_id) <= 0) return false;

    $unit_result = mysql_query("SELECT biller_profile_id, owner_biller_profile_id, tenant_biller_profile_id
                               FROM tbl_add_unit WHERE uid=$unit_id LIMIT 1", $link);
    $unit = $unit_result ? mysql_fetch_assoc($unit_result) : false;
    if (!$unit) return false;

    $type = gateway_invoice_transaction_type($transaction_type);
    if ($type === '') return false;
    $is_sale = $type === 'Sale';

    $profile_id = $is_sale ? (int)$unit['owner_biller_profile_id'] : (int)$unit['tenant_biller_profile_id'];
    $party_type = $is_sale ? 'Owner' : 'Tenant';
    if (gw_num($profile_id) <= 0) $profile_id = (int)$unit['biller_profile_id'];
    if (gw_num($profile_id) <= 0) return false;

    $profile_result = mysql_query("SELECT * FROM biller_profiles WHERE biller_profile_id=$profile_id
                                  AND party_type='$party_type' LIMIT 1", $link);
    return $profile_result ? mysql_fetch_assoc($profile_result) : false;
}

/* Invoice template per auto invoice (2026-12-28): contract_invoice, cron_invoice and invoice have an
 * invoice_template column (install/20261228_auto_invoice_template.sql). Without it the biller default is used. */
function gateway_invoice_template_supported($link, $table = 'invoice') {
    static $supported = array();
    if (!gw_in_array($table, array('contract_invoice', 'cron_invoice', 'invoice'), true)) return false;
    if (!isset($supported[$table])) {
        $result = mysql_query("SHOW COLUMNS FROM `$table` LIKE 'invoice_template'", $link);
        $supported[$table] = $result && mysql_num_rows($result) > 0;
    }
    return $supported[$table];
}

/* Invoice templates to choose from: key => name. Every template in the usual order, so an auto invoice can
 * always be changed; the old Standard layout is listed only for a biller that still has it as default. */
function gateway_biller_invoice_template_options($biller, $link) {
    if (!$biller) return array();
    require_once __DIR__.'/invoice_layouts.php';
    $names = gateway_invoice_layout_options();
    $default = gateway_biller_invoice_layout($biller);
    return gw_num(gateway_invoice_layout_choices()) + array($default => $names[$default]);
}

/* Dropdown group: Tax Invoice = Tax, the five Debit Notes = Non Tax; the old Standard layout follows its biller's tax. */
function gateway_invoice_template_group($key, $biller) {
    return $key === 'pfm_ot_tax' || ($key === 'standard' && !empty($biller['tax_id'])) ? 'Tax' : 'Non Tax';
}

/* Template posted for a manual invoice; '' = the biller's default (also when the column is missing). */
function gateway_posted_invoice_template($post, $biller, $link) {
    $template = isset($post['invoice_template']) && is_string($post['invoice_template']) ? $post['invoice_template'] : '';
    if ($template === '' || !$biller || !gateway_invoice_template_supported($link)) return '';
    if (gateway_biller_offered_invoice_template($biller, $template, $link) === '') {
        throw new InvalidArgumentException('Choose a valid invoice template.');
    }
    return $template === gateway_biller_invoice_layout($biller) ? '' : $template;
}

/* An issued invoice keeps its amounts, so only an invoice without VAT may move between Non Tax templates. */
function gateway_invoice_template_change_allowed($invoice, $current, $new) {
    if ($current === $new) return true;
    $tax = gw_is_numeric($invoice['invoice_tax']) ? (float)$invoice['invoice_tax']
        : (float)$invoice['invoice_net_total'] - (float)$invoice['invoice_sub_total'];
    return gw_round($tax, 2) == 0 && $current !== 'pfm_ot_tax' && gw_in_array($new, gateway_invoice_non_tax_layouts(), true);
}

/* The template when it can be used with this biller, else '' (the biller's default). */
function gateway_biller_offered_invoice_template($biller, $template, $link) {
    if (!is_string($template) || $template === '') return '';
    $options = gateway_biller_invoice_template_options($biller, $link);
    return isset($options[$template]) ? $template : '';
}

function gateway_saved_invoice_biller($biller_id, $unit_id, $transaction_type, $link) {
    $biller_id = (int)$biller_id;
    if (gw_num($biller_id) > 0) {
        $result = mysql_query("SELECT * from biller_profiles where biller_profile_id = '$biller_id' LIMIT 1", $link);
        if ($result && ($biller = mysql_fetch_assoc($result))) return $biller;
    }
    return gateway_unit_biller_profile($unit_id, $transaction_type, $link);
}

function gateway_unit_biller_profiles_for_developer($unit_id, $developer_id, $link) {
    $unit_id = (int)$unit_id;
    $developer_id = (int)$developer_id;
    if (gw_num($unit_id) <= 0) return array();

    $unit_result = mysql_query(
        "SELECT biller_profile_id, owner_biller_profile_id, tenant_biller_profile_id
         FROM tbl_add_unit WHERE uid='" . $unit_id . "' LIMIT 1",
        $link
    );
    $unit = mysql_fetch_array($unit_result);
    if (!$unit) return array();

    $profile_ids = gw_array_unique(gw_array_filter(array(
        (int)$unit['owner_biller_profile_id'],
        (int)$unit['tenant_biller_profile_id'],
        (int)$unit['biller_profile_id']
    )));

    $profiles = array();
    if (gw_count($profile_ids) > 0) {
        $profile_id_sql = gw_implode(',', gw_array_map('intval', $profile_ids));
        // First check if profile matches unit profiles and developer if developer_id > 0
        $dev_cond = (gw_num($developer_id) > 0) ? " AND (developer_id='" . $developer_id . "' OR developer_id=0 OR developer_id IS NULL)" : "";
        $profile_result = mysql_query(
            "SELECT *
             FROM biller_profiles
             WHERE biller_profile_id IN (" . $profile_id_sql . ")" . $dev_cond . "
             ORDER BY FIELD(biller_profile_id, " . $profile_id_sql . ")",
            $link
        );
        while ($profile_result && ($profile = mysql_fetch_array($profile_result))) {
            $profiles[] = $profile;
        }

        // If no match with dev condition, fetch all profiles assigned to the unit
        if (empty($profiles)) {
            $profile_result = mysql_query(
                "SELECT *
                 FROM biller_profiles
                 WHERE biller_profile_id IN (" . $profile_id_sql . ")
                 ORDER BY FIELD(biller_profile_id, " . $profile_id_sql . ")",
                $link
            );
            while ($profile_result && ($profile = mysql_fetch_array($profile_result))) {
                $profiles[] = $profile;
            }
        }
    }

    // If still empty and developer_id is valid, fetch profiles of developer
    if (empty($profiles) && gw_num($developer_id) > 0) {
        $profile_result = mysql_query(
            "SELECT *
             FROM biller_profiles
             WHERE developer_id='" . $developer_id . "'
             ORDER BY company_name ASC",
            $link
        );
        while ($profile_result && ($profile = mysql_fetch_array($profile_result))) {
            $profiles[] = $profile;
        }
    }

    return $profiles;
}
?>
