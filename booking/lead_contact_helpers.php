<?php require_once __DIR__ . '/../php_compat.php';
/* Lead contact extras (2026-12-14):
 *  - WhatsApp and Telegram: kept in tbl_lead_social_media as rows named 'WhatsApp' / 'Telegram'
 *    (no schema change), edited through their own fields on the lead form.
 *  - Emergency contacts (any number per lead): tbl_lead_emergency_contact, created by
 *    C:\wamp\gatewayasia-backups\lead-emergency-contact-table-20261214.sql. Until that table exists
 *    the form shows a notice and nothing is saved for this section. */

if (!function_exists('gateway_lead_messaging_names')) {

function gateway_lead_messaging_names() {
    return array('whatsapp' => 'WhatsApp', 'telegram' => 'Telegram');
}

function gateway_lead_messaging_load($leadId, $link) {
    $values = array('whatsapp' => '', 'telegram' => '');
    $leadId = (int)$leadId;
    if (gw_num($leadId) <= 0) return $values;
    $result = mysql_query("SELECT lead_social_social_name, lead_social_link FROM tbl_lead_social_media
        WHERE lead_social_lead_id=$leadId AND lead_social_social_name IN ('WhatsApp','Telegram')
        ORDER BY lead_social_id", $link);
    while ($result && ($row = mysql_fetch_assoc($result))) {
        $key = strtolower($row['lead_social_social_name']) === 'whatsapp' ? 'whatsapp' : 'telegram';
        $values[$key] = (string)$row['lead_social_link'];
    }
    return $values;
}

function gateway_lead_messaging_save($leadId, $post, $link) {
    $leadId = (int)$leadId;
    if (gw_num($leadId) <= 0) return;
    foreach (gateway_lead_messaging_names() as $key => $name) {
        if (!isset($post['lead_' . $key]) || !is_string($post['lead_' . $key])) continue;
        $value = gw_substr(gw_trim($post['lead_' . $key]), 0, 50);   // column is varchar(50)
        mysql_query("DELETE FROM tbl_lead_social_media WHERE lead_social_lead_id=$leadId AND lead_social_social_name='$name'", $link);
        if ($value === '') continue;
        mysql_query("INSERT INTO tbl_lead_social_media (lead_social_lead_id, lead_social_social_name, lead_social_link, lead_social_status)
            VALUES ($leadId, '$name', '" . mysql_real_escape_string($value, $link) . "', 'active')", $link);
    }
}

function gateway_lead_emergency_ready($link) {
    static $ready = null;
    if ($ready === null) {
        $result = mysql_query("SHOW TABLES LIKE 'tbl_lead_emergency_contact'", $link);
        $ready = $result && mysql_num_rows($result) > 0;
    }
    return $ready;
}

function gateway_lead_emergency_load($leadId, $link) {
    $rows = array();
    $leadId = (int)$leadId;
    if (gw_num($leadId) <= 0 || !gateway_lead_emergency_ready($link)) return $rows;
    $result = mysql_query("SELECT contact_name, relationship, telephone, remarks FROM tbl_lead_emergency_contact
        WHERE lead_id=$leadId ORDER BY sort_order, emergency_contact_id", $link);
    while ($result && ($row = mysql_fetch_assoc($result))) $rows[] = $row;
    return $rows;
}

/* Replaces the lead's emergency contacts with the posted rows (rows with no name and no telephone are skipped). */
function gateway_lead_emergency_save($leadId, $post, $link) {
    $leadId = (int)$leadId;
    if (gw_num($leadId) <= 0 || !gateway_lead_emergency_ready($link) || !isset($post['emergency_name']) || !is_array($post['emergency_name'])) return;
    $field = function ($key, $i, $max) use ($post) {
        $value = isset($post[$key][$i]) && is_string($post[$key][$i]) ? gw_trim($post[$key][$i]) : '';
        return function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : gw_substr($value, 0, $max);
    };
    mysql_query("DELETE FROM tbl_lead_emergency_contact WHERE lead_id=$leadId", $link);
    $order = 0;
    foreach (gw_array_keys($post['emergency_name']) as $i) {
        $name = $field('emergency_name', $i, 150);
        $phone = $field('emergency_phone', $i, 50);
        if ($name === '' && $phone === '') continue;
        $values = array($name, $field('emergency_relationship', $i, 100), $phone, $field('emergency_remarks', $i, 255));
        $values = gw_array_map(function ($v) use ($link) { return "'" . mysql_real_escape_string($v, $link) . "'"; }, $values);
        mysql_query("INSERT INTO tbl_lead_emergency_contact (lead_id, contact_name, relationship, telephone, remarks, sort_order)
            VALUES ($leadId, " . gw_implode(', ', $values) . ', ' . (++$order) . ')', $link);
    }
}

}
