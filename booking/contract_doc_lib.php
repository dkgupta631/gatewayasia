<?php require_once __DIR__ . '/../php_compat.php';
/* Saved contract documents other than the Tenancy Form (House Rental Agreement, Tenancy Agreement).
 * One row per booking and document type in tbl_contract_document (form values as JSON).
 * The table is created by C:\wamp\gatewayasia-backups\contract-document-table-*.sql; until it
 * exists, Preview and Generate PDF still work and Save explains that storage is not set up. */
require_once __DIR__ . '/tenancy_form_lib.php';   // tf_row()

define('CD_UPLOAD_DIR', 'img/upload/contract_documents');

function cd_table_ready($link) {
    static $ready = null;
    if ($ready === null) {
        $r = mysql_query("SHOW TABLES LIKE 'tbl_contract_document'", $link);
        $ready = $r && mysql_num_rows($r) > 0;
    }
    return $ready;
}

// Booking (deal), lead, unit and the saved document of this type.
function cd_load_context($checklist_id, $doc_type, $link) {
    $checklist_id = (int)$checklist_id;
    if (gw_num($checklist_id) <= 0) return false;
    $deal = tf_row("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$checklist_id' AND direct_lead=1", $link);
    if (!$deal) return false;
    $lead = $deal;
    if (!empty($deal['lead_id'])) {
        $l = tf_row("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='" . (int)$deal['lead_id'] . "' LIMIT 1", $link);
        if ($l) $lead = $l;
    }
    $history = tf_row("SELECT * FROM tbl_checklist_history WHERE checklist_forin_id='$checklist_id' ORDER BY checlist_his_id DESC LIMIT 1", $link);
    $unit = array();
    if ($history && !empty($history['history_unit'])) {
        $unit = tf_row("SELECT * FROM tbl_add_unit WHERE uid='" . (int)$history['history_unit'] . "'", $link) ?: array();
    }
    $saved = array(); $saved_id = 0;
    if (cd_table_ready($link)) {
        $type = mysql_real_escape_string($doc_type, $link);
        $row = tf_row("SELECT * FROM tbl_contract_document WHERE checklist_id='$checklist_id' AND doc_type='$type' LIMIT 1", $link);
        if ($row) {
            $saved_id = (int)$row['contract_document_id'];
            $saved = json_decode($row['form_data'], true);
            if (!is_array($saved)) $saved = array();
        }
    }
    return array('checklist_id' => $checklist_id, 'doc_type' => $doc_type, 'deal' => $deal, 'lead' => $lead,
        'history' => $history ?: array(), 'unit' => $unit, 'saved_id' => $saved_id, 'saved' => $saved);
}

function cd_upload_url($file) {
    return $file !== '' ? WEB_URL . CD_UPLOAD_DIR . '/' . rawurlencode($file) : '';
}

function cd_upload($key, $existing, $images_only) {
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] == UPLOAD_ERR_NO_FILE) return $existing;
    if ($_FILES[$key]['error'] != UPLOAD_ERR_OK || gw_num($_FILES[$key]['size']) > 5242880) return false;
    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    $allowed = $images_only ? array('jpg', 'jpeg', 'png', 'gif') : array('jpg', 'jpeg', 'png', 'gif', 'pdf');
    if (!gw_in_array($ext, $allowed)) return false;
    if ($ext !== 'pdf' && !@getimagesize($_FILES[$key]['tmp_name'])) return false;
    $dir = ROOT_PATH . CD_UPLOAD_DIR;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = 'contract_' . str_replace('.', '', uniqid('', true)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$key]['tmp_name'], $dir . '/' . $name)) return false;
    return $name;
}

/* Save posted values. $text_fields: list of keys; $upload_fields: key => images only.
 * Returns array('ok'=>bool, 'id'=>int, 'error'=>string, 'data'=>array). */
function cd_save($ctx, $data, $text_fields, $upload_fields, $number_key, $link) {
    if (!cd_table_ready($link)) {
        return array('ok' => false, 'error' => 'Saving is not set up yet (table tbl_contract_document is missing). Preview and PDF still work.', 'no_table' => true);
    }
    foreach ($text_fields as $k) {
        if (isset($_POST[$k]) && is_string($_POST[$k])) $data[$k] = gw_trim($_POST[$k]);
    }
    foreach ($upload_fields as $k => $images_only) {
        if (!empty($_POST['remove_' . $k])) $data[$k] = '';
        $up = cd_upload($k, isset($data[$k]) ? $data[$k] : '', $images_only);
        if ($up === false) return array('ok' => false, 'error' => 'Invalid file, or larger than 5 MB: ' . str_replace('_', ' ', $k) . '.');
        $data[$k] = $up;
    }
    $json = mysql_real_escape_string(json_encode($data), $link);
    $num = mysql_real_escape_string(isset($data[$number_key]) ? $data[$number_key] : '', $link);
    $type = mysql_real_escape_string($ctx['doc_type'], $link);
    $unit_id = !empty($ctx['unit']['uid']) ? (int)$ctx['unit']['uid'] : 0;
    $user_id = (int)$_SESSION['objLogin']['user_id'];
    $cid = (int)$ctx['checklist_id'];
    if ($ctx['saved_id']) {
        $sql = "UPDATE tbl_contract_document SET unit_id='$unit_id', doc_number='$num', form_data='$json', updated_by='$user_id', updated_date=NOW()
                WHERE contract_document_id='" . (int)$ctx['saved_id'] . "'";
    } else {
        $sql = "INSERT INTO tbl_contract_document (checklist_id, doc_type, unit_id, doc_number, form_data, created_by, created_date, updated_by, updated_date)
                VALUES ('$cid', '$type', '$unit_id', '$num', '$json', '$user_id', NOW(), '$user_id', NOW())";
    }
    if (!mysql_query($sql, $link)) return array('ok' => false, 'error' => 'Could not save: ' . mysql_error($link));
    $id = $ctx['saved_id'] ? (int)$ctx['saved_id'] : (int)mysql_insert_id($link);
    return array('ok' => true, 'id' => $id, 'data' => $data);
}
