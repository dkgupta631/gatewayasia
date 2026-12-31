<?php require_once __DIR__ . '/../php_compat.php';
/* Helpers for the Add / Edit Deal form (booking/add_deal.php). */

function gw_deal_h($value) {
  return gw_htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function gw_deal_sql($value, $link) {
  return "'" . mysql_real_escape_string((string)$value, $link) . "'";
}

function gw_deal_rows($sql, $link) {
  $rows = array();
  $result = mysql_query($sql, $link);
  while ($result && ($row = mysql_fetch_assoc($result))) $rows[] = $row;
  return $rows;
}

function gw_deal_pairs($sql, $link) {
  $pairs = array();
  foreach (gw_deal_rows($sql, $link) as $row) $pairs[$row['id']] = $row['label'];
  return $pairs;
}

/* <option> list. A stored value that is missing from the list is kept, so saving never changes it silently. */
function gw_deal_options($options, $current, $placeholder = null) {
  $current = (string)$current;
  $html = $placeholder === null ? '' : '<option value="">' . gw_deal_h($placeholder) . '</option>';
  if ($current !== '' && $current !== '0' && !isset($options[$current])) {
    $options[$current] = ctype_digit($current) ? 'Not in list (#' . $current . ')' : ucfirst($current);
  }
  foreach ($options as $value => $label) {
    $html .= '<option value="' . gw_deal_h($value) . '"' . ((string)$value === $current ? ' selected' : '') . '>' . gw_deal_h($label) . '</option>';
  }
  return $html;
}

function gw_deal_social_row($name, $link) {
  return '<div class="gwd-social-row">'
    . '<input type="text" name="txtsocialname[]" maxlength="50" placeholder="Name, e.g. Telegram" aria-label="Social name" value="' . gw_deal_h($name) . '">'
    . '<input type="text" name="txtsociallink[]" maxlength="50" placeholder="Number, username or link" aria-label="Social link" value="' . gw_deal_h($link) . '">'
    . '<button type="button" class="gwd-remove" title="Remove" aria-label="Remove link"><i class="fa fa-trash"></i></button></div>';
}

/* Contact numbers are free text: any country, several numbers and names are allowed,
 * e.g. "+65 8000 0001 Anna / +855 12 000 002 Ben". Saved as typed, so escape it for SQL.
 * Returns false when there are fewer than 6 digits or more than 255 characters (the column size).
 * Keep in step with validPhone() in deal-form.js. */
function gw_deal_phone($value) {
  $value = gw_trim((string)$value);
  if ($value === '') return '';
  if (gw_strlen(preg_replace('/[^0-9]/', '', $value)) < 6 || gw_num(mb_strlen($value, 'UTF-8')) > 255) return false;
  return $value;
}

/* Placeholder numbers such as 000000000 are shown as empty so a real one gets entered. */
function gw_deal_phone_display($value) {
  if (preg_match('/^[0\s()+.\-]*$/', (string)$value)) return '';
  return gw_trim((string)$value);
}

function gw_deal_date($value, $label) {
  $date = DateTime::createFromFormat('!Y-m-d', (string)$value);
  if (!$date || $date->format('Y-m-d') !== (string)$value) throw new InvalidArgumentException('Enter a valid ' . $label . '.');
  return (string)$value;
}

function gw_deal_period($from, $to) {
  $from = gw_deal_date($from, 'From Date');
  $to = gw_deal_date($to, 'To Date');
  if (gw_rel($from , '>',  $to)) throw new InvalidArgumentException('From Date must be earlier than or the same as To Date.');
  return array($from, $to);
}

/* Validates the editable fields; returns tbl_call_checklist column => ready-to-use SQL value. */
function gw_deal_posted_fields($post, $link) {
  $text = function ($key) use ($post) { return isset($post[$key]) && is_scalar($post[$key]) ? gw_trim((string)$post[$key]) : ''; };

  $mobile = gw_deal_phone($text('txtmobile'));
  if ($mobile === '') throw new InvalidArgumentException('Contact Number is required.');
  if ($mobile === false) throw new InvalidArgumentException('Contact Number must include a phone number with at least 6 digits (255 characters at most).');
  $alternate = gw_deal_phone($text('txtaltermobile'));
  if ($alternate === false) throw new InvalidArgumentException('Alternate Mobile must include a phone number with at least 6 digits (255 characters at most).');
  if (!gw_in_array($text('dealType'), array('rental', 'deal', 'hotel'), true)) throw new InvalidArgumentException('Select the Deal Type.');
  if (!gw_in_array($text('txtcheckstatus'), array('active', 'inactive', 'on hold', 'suspended', 'completed'), true)) throw new InvalidArgumentException('Select the Status.');
  if ($text('txtemail') !== '' && !filter_var($text('txtemail'), FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Enter a valid Email address.');
  if (!preg_match('/^\d{0,9}$/', $text('txtBPincode'))) throw new InvalidArgumentException('Postal Code must contain numbers only.');
  $dob = $text('txtdob');
  if ($dob !== '' && gw_rel(gw_deal_date($dob, 'Date of Birth') , '>',  gw_date('Y-m-d'))) throw new InvalidArgumentException('Date of Birth cannot be in the future.');

  $fields = array(
    'checklist_contact_no' => gw_deal_sql($mobile, $link),
    'checklist_alter_mobile' => gw_deal_sql($alternate, $link),
    'lead_dob' => $dob === '' ? 'NULL' : "'$dob'",
  );
  foreach (array('checklist_salutation' => 'txtsalutation', 'checklist__email' => 'txtemail', 'checklist_status' => 'txtcheckstatus',
    'lead_company_name' => 'txtcompany', 'lead_nationality' => 'txtnationality', 'lead_id_no' => 'txtidno', 'lead_address' => 'txtaddress',
    'lead_city' => 'txtBCity', 'lead_state' => 'txtBState', 'lead_country' => 'txtBCountry', 'lead_bank' => 'txtbankname',
    'lead_account_no' => 'txtaccountno', 'status_remark' => 'checklistnote', 'checklist_hot_cold_warm' => 'hotflag',
    'deal_type' => 'dealType') as $column => $key) {
    $fields[$column] = gw_deal_sql($text($key), $link);
  }
  foreach (array('agency' => 'txtagent', 'employee' => 'txtsalesperson', 'lead_assigned_by' => 'txtassignedby', 'lead_id_type' => 'txtidtypes',
    'lead_pincode' => 'txtBPincode', 'checklist_source' => 'txtsource', 'checklist_contact_type' => 'txtleadcontacttype') as $column => $key) {
    $fields[$column] = (int)$text($key);
  }
  return $fields;
}

function gw_deal_posted_social($post) {
  $rows = array();
  if (!isset($post['txtsocialname']) || !is_array($post['txtsocialname'])) return $rows;
  foreach ($post['txtsocialname'] as $i => $name) {
    $name = gw_trim((string)$name);
    $link = isset($post['txtsociallink'][$i]) ? gw_trim((string)$post['txtsociallink'][$i]) : '';
    if ($name === '' && $link === '') continue;
    if ($name === '' || $link === '') throw new InvalidArgumentException('Enter both the name and the link for each social link.');
    $rows[] = array('name' => $name, 'link' => $link);
  }
  return $rows;
}

/* Next LEAD/<year>-000001 style number stored on the deal's history row. */
function gw_deal_next_number($user_id, $link) {
  $last_row = mysql_fetch_assoc(gateway_deal_query('SELECT checklist_lead_id FROM tbl_checklist_history ORDER BY checlist_his_id DESC LIMIT 1', $link));
  $prefix_row = mysql_fetch_assoc(gateway_deal_query("SELECT * FROM prefix_settings WHERE menu_name='leads' AND uid=" . (int)$user_id, $link));
  $year = gw_date('Y');
  $prefix = ($prefix_row ? $prefix_row['prefix'] . '/' : 'LEAD/') . $year . '-';
  $number = $prefix . ($prefix_row ? $prefix_row['scode'] : '000001');
  if ($last_row && preg_match('#/(\d{4})-(\d+)$#', (string)$last_row['checklist_lead_id'], $m) && $m[1] === $year) {
    $number = $prefix . sprintf('%06d', (int)$m[2] + 1);
  }
  return $number;
}
