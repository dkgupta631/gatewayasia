<?php require_once __DIR__ . '/../php_compat.php';
/* Tenancy Form (租赁意向书): booking data, defaults, save and upload.
 * Used by booking/tenancy_form.php (fill-in page) and booking/tenancy_form_preview.php.
 * Data is stored as JSON in tbl_tenancy_form.form_data (one row per booking). */

define('TF_UPLOAD_DIR', 'img/upload/tenancy_forms');

// Fields the biller fills in (the XXXX places in the template).
function tf_text_fields() {
    return array(
        'form_date', 'form_number',
        'tenant_name', 'tenant_representative', 'tenant_nationality', 'tenant_company_no', 'tenant_vat_no',
        'tenant_address', 'tenant_phone', 'tenant_email',
        'floor_no', 'unit_no', 'gross_floor_area', 'intended_use', 'other_use',
        'lease_term_months', 'lease_start_date', 'lease_end_date',
        'fitting_out_months', 'fitting_out_start_date', 'fitting_out_end_date',
        'rent_amount', 'rent_per_sqm', 'deposit_months', 'deposit_amount',
        'bank_account_name', 'bank_account_no', 'bank_name', 'bank_address', 'swift_code',
        'management_fee_basis',
    );
}

// Uploads: key => images only?
function tf_upload_fields() {
    return array('leased_units_layout' => false, 'tenant_document' => false, 'photo_1' => true, 'photo_2' => true);
}

function tf_row($sql, $link) {
    $r = mysql_query($sql, $link);
    return $r ? mysql_fetch_assoc($r) : false;
}

// Booking (deal) + lead + unit details, scoped to the logged-in user unless super admin.
function tf_load_context($checklist_id, $link) {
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
    $unit = $floor = array();
    if ($history && !empty($history['history_unit'])) {
        $unit = tf_row("SELECT * FROM tbl_add_unit WHERE uid='" . (int)$history['history_unit'] . "'", $link) ?: array();
    }
    if ($history && !empty($history['history_floor'])) {
        $floor = tf_row("SELECT bf.*, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id WHERE bf.building_floor_id='" . (int)$history['history_floor'] . "'", $link) ?: array();
    }

    $saved = array(); $saved_id = 0;
    $row = tf_row("SELECT * FROM tbl_tenancy_form WHERE checklist_id='$checklist_id' LIMIT 1", $link);
    if ($row) {
        $saved_id = (int)$row['tenancy_form_id'];
        $saved = json_decode($row['form_data'], true);
        if (!is_array($saved)) $saved = array();
    }
    return array(
        'checklist_id' => $checklist_id, 'deal' => $deal, 'lead' => $lead, 'history' => $history ?: array(),
        'unit' => $unit, 'floor' => $floor, 'saved_id' => $saved_id, 'saved' => $saved,
        'closed' => !empty($saved['editing_closed']),
    );
}

function tf_defaults($ctx) {
    $lead = $ctx['lead']; $unit = $ctx['unit']; $floor = $ctx['floor'];
    $g = function ($a, $k) { return isset($a[$k]) ? gw_trim($a[$k]) : ''; };
    // Floor records hold the unit code (e.g. OFF-17-13); the template wants just the floor (17F).
    $floor_no = $g($floor, 'floor_no');
    $code = $g($unit, 'unit_no') !== '' ? $g($unit, 'unit_no') : $floor_no;
    if (preg_match('/^[A-Za-z]+-(\d+)-/', $code, $fm)) $floor_no = (string)(int)$fm[1];
    elseif (!preg_match('/^\d+\s*F?$/i', $floor_no)) $floor_no = '';
    return array(
        'form_date' => gw_date('Y-m-d'),
        'form_number' => 'TF-' . gw_date('Y') . '-' . str_pad($ctx['checklist_id'], 5, '0', STR_PAD_LEFT),
        'tenant_name' => $g($lead, 'checklist_name'),
        'tenant_representative' => $g($lead, 'guest_name'),
        'tenant_nationality' => $g($lead, 'lead_nationality'),
        'tenant_company_no' => '', 'tenant_vat_no' => '',
        'tenant_address' => $g($lead, 'lead_address'),
        'tenant_phone' => $g($lead, 'checklist_contact_no'),
        'tenant_email' => $g($lead, 'checklist__email'),
        'floor_no' => preg_replace('/\s*F$/i', '', $floor_no),
        'unit_no' => $g($unit, 'unit_no'),
        'gross_floor_area' => $g($unit, 'ssq'),
        'intended_use' => 'Office', 'other_use' => '',
        'lease_term_months' => '', 'lease_start_date' => '', 'lease_end_date' => '',
        'fitting_out_months' => '', 'fitting_out_start_date' => '', 'fitting_out_end_date' => '',
        'rent_amount' => '', 'rent_per_sqm' => '', 'deposit_months' => '3', 'deposit_amount' => '',
        'bank_account_name' => '', 'bank_account_no' => '', 'bank_name' => '', 'bank_address' => '', 'swift_code' => '',
        'management_fee_basis' => 'Inclusive',
        'leased_units_layout' => '', 'tenant_document' => '', 'photo_1' => '', 'photo_2' => '',
    );
}

function tf_form_data($ctx) {
    return gw_array_merge(tf_defaults($ctx), $ctx['saved']);
}

function tf_upload($key, $existing, $images_only) {
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] == UPLOAD_ERR_NO_FILE) return $existing;
    if ($_FILES[$key]['error'] != UPLOAD_ERR_OK || gw_num($_FILES[$key]['size']) > 5242880) return false;
    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    $allowed = $images_only ? array('jpg', 'jpeg', 'png', 'gif') : array('jpg', 'jpeg', 'png', 'gif', 'pdf');
    if (!gw_in_array($ext, $allowed)) return false;
    if (gw_in_array($ext, array('jpg', 'jpeg', 'png', 'gif')) && !@getimagesize($_FILES[$key]['tmp_name'])) return false;
    $dir = ROOT_PATH . TF_UPLOAD_DIR;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = 'tenancy_' . str_replace('.', '', uniqid('', true)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$key]['tmp_name'], $dir . '/' . $name)) return false;
    return $name;
}

/* Save the posted form. Returns array('ok'=>bool, 'id'=>int, 'error'=>string, 'data'=>array). */
function tf_save($ctx, $link) {
    if ($ctx['closed']) return array('ok' => false, 'error' => 'This tenancy form is closed and can no longer be edited.');
    $data = tf_form_data($ctx);
    foreach (tf_text_fields() as $k) {
        if (isset($_POST[$k]) && is_string($_POST[$k])) $data[$k] = gw_trim($_POST[$k]);
    }
    foreach (tf_upload_fields() as $k => $images_only) {
        if (!empty($_POST['remove_' . $k])) $data[$k] = '';
        $up = tf_upload($k, $data[$k], $images_only);
        if ($up === false) {
            return array('ok' => false, 'error' => 'Invalid file, or larger than 5 MB: ' . str_replace('_', ' ', $k) . '.');
        }
        $data[$k] = $up;
    }

    $json = mysql_real_escape_string(json_encode($data), $link);
    $num = mysql_real_escape_string($data['form_number'], $link);
    $history_id = !empty($ctx['history']['checlist_his_id']) ? (int)$ctx['history']['checlist_his_id'] : 0;
    $unit_id = !empty($ctx['unit']['uid']) ? (int)$ctx['unit']['uid'] : 0;
    $user_id = (int)$_SESSION['objLogin']['user_id'];
    $cid = (int)$ctx['checklist_id'];
    if ($ctx['saved_id']) {
        $sql = "UPDATE tbl_tenancy_form SET history_id='$history_id', unit_id='$unit_id', form_number='$num', form_data='$json',
                updated_by='$user_id', updated_date=NOW() WHERE tenancy_form_id='" . (int)$ctx['saved_id'] . "'";
    } else {
        $sql = "INSERT INTO tbl_tenancy_form (checklist_id,history_id,unit_id,form_number,form_data,created_by,created_date,updated_by,updated_date)
                VALUES ('$cid','$history_id','$unit_id','$num','$json','$user_id',NOW(),'$user_id',NOW())";
    }
    if (!mysql_query($sql, $link)) return array('ok' => false, 'error' => 'Could not save: ' . mysql_error($link));
    $id = $ctx['saved_id'] ? (int)$ctx['saved_id'] : (int)mysql_insert_id($link);
    return array('ok' => true, 'id' => $id, 'data' => $data);
}

function tf_close_editing($ctx, $link) {
    if (!$ctx['saved_id']) return 'Save the tenancy form before closing it for editing.';
    $saved = $ctx['saved'];
    $saved['editing_closed'] = 1;
    $json = mysql_real_escape_string(json_encode($saved), $link);
    $user_id = (int)$_SESSION['objLogin']['user_id'];
    if (!mysql_query("UPDATE tbl_tenancy_form SET form_data='$json', updated_by='$user_id', updated_date=NOW() WHERE tenancy_form_id='" . (int)$ctx['saved_id'] . "'", $link)) {
        return mysql_error($link);
    }
    return '';
}
