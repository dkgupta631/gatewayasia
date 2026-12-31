<?php require_once __DIR__ . '/../php_compat.php';
require_once __DIR__.'/../invoice/biller_document_fields.php'; 
include('../header.php');
require_once __DIR__.'/../invoice/invoice_layouts.php';
require_once __DIR__.'/../invoice/document_access.php';
require_once __DIR__.'/../invoice/receipt_signature.php';
require_once __DIR__.'/../templates/template_helpers.php';
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$profile_type_options = array(
  'owner' => 'Owner',
  'tenant' => 'Tenant'
);
$profile_type_key = isset($_GET['profile_type']) && is_string($_GET['profile_type']) ? strtolower(gw_trim($_GET['profile_type'])) : 'owner';
if (!isset($profile_type_options[$profile_type_key])) {
  header("Location: " . WEB_URL . "unit/biller_profiles.php?profile_type=owner");
  die();
}
$profile_type = $profile_type_options[$profile_type_key];
$profile_type_url = 'profile_type=' . $profile_type_key;
$profile_category_options = array('Retail', 'Office', 'Residential', 'Shared Office');
$profile_category = 'Retail';
$is_super_admin = (int)$_SESSION['login_type'] === 5;
$logged_developer_id = $is_super_admin ? 0 : gateway_biller_profile_developer_id($link);
$profile_privileges = gateway_document_module_privileges('Biller Profiles', $link);
$can_add_profile = gateway_document_has_permission($profile_privileges, 'add');
$can_edit_profile = gateway_document_has_permission($profile_privileges, 'edit');
$can_delete_profile = gateway_document_has_permission($profile_privileges, 'delete');
if (!gateway_document_has_permission($profile_privileges, 'list') || (!$is_super_admin && gw_num($logged_developer_id) <= 0)) {
  http_response_code(403);
  exit('Biller profile access denied.');
}

$profile_scope = "party_type='$profile_type'";
if (!$is_super_admin) $profile_scope .= " AND developer_id=$logged_developer_id";
$request_method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$is_profile_post = $request_method === 'POST';
if ((!$is_profile_post && $request_method !== 'GET') || (!$is_profile_post && isset($_GET['delid']))) {
  header('Allow: GET, POST');
  http_response_code(405);
  exit('Use the biller profile form to make changes.');
}

$profile_list_url = WEB_URL . 'unit/biller_profiles.php?' . $profile_type_url;
$biller_profile_csrf = isset($_SESSION['biller_profile_csrf']) && is_string($_SESSION['biller_profile_csrf'])
  ? $_SESSION['biller_profile_csrf'] : '';
if ($is_profile_post) {
  $submitted_token = isset($_POST['biller_profile_csrf']) ? $_POST['biller_profile_csrf'] : null;
  if ($biller_profile_csrf === '' || !is_string($submitted_token) || !hash_equals($biller_profile_csrf, $submitted_token)) {
    http_response_code(403);
    exit('Invalid biller profile request token.');
  }

  $profile_action = isset($_POST['profile_action']) ? $_POST['profile_action'] : 'save';
  if (!gw_in_array($profile_action, array('save', 'delete'), true)) {
    http_response_code(400);
    exit('Invalid biller profile action.');
  }
  if ($profile_action === 'delete') {
    if (!$can_delete_profile) {
      http_response_code(403);
      exit('Biller profile access denied.');
    }
    $delete_profile_id = filter_var(isset($_POST['profile_id']) ? $_POST['profile_id'] : null,
      FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1)));
    if (!$delete_profile_id) {
      http_response_code(400);
      exit('Invalid biller profile.');
    }
    if (!mysql_query("DELETE FROM biller_profiles WHERE biller_profile_id=$delete_profile_id AND $profile_scope LIMIT 1", $link)) {
      http_response_code(500);
      exit('The biller profile could not be deleted.');
    }
    if (mysql_affected_rows($link) !== 1) {
      http_response_code(404);
      exit('Biller profile not found.');
    }
    $_SESSION['biller_profile_deleted'] = $profile_type_key;
    redirectTo($profile_list_url);
    exit;
  }
} elseif ($biller_profile_csrf === '') {
  $strong_random = false;
  $random = openssl_random_pseudo_bytes(32, $strong_random);
  if (!$strong_random || !is_string($random) || gw_strlen($random) !== 32) {
    http_response_code(500);
    exit('The biller profile form could not be opened.');
  }
  $biller_profile_csrf = $_SESSION['biller_profile_csrf'] = bin2hex($random);
}

$profile_id_input = $is_profile_post ? (isset($_POST['hdnSpid']) ? $_POST['hdnSpid'] : null)
    : (isset($_GET['spid']) ? $_GET['spid'] : '0');
$profile_id = filter_var($profile_id_input, FILTER_VALIDATE_INT, array('options'=>array('min_range'=>0)));
if ($profile_id === false) {
  http_response_code(400);
  exit('Invalid biller profile.');
}
if ((gw_num($profile_id) > 0 && !$can_edit_profile) || ($is_profile_post && $profile_id === 0 && !$can_add_profile)) {
  http_response_code(403);
  exit('Biller profile access denied.');
}

$previous_profile = array();
if (gw_num($profile_id) > 0) {
  $previous_result = mysql_query("SELECT * FROM biller_profiles
    WHERE biller_profile_id=$profile_id AND $profile_scope LIMIT 1", $link);
  $previous_profile = $previous_result ? mysql_fetch_assoc($previous_result) : false;
  if (!$previous_profile) {
    http_response_code(404);
    exit('Biller profile not found.');
  }
}

$delinfo = 'none';
if (!$is_profile_post && isset($_SESSION['biller_profile_deleted']) && $_SESSION['biller_profile_deleted'] === $profile_type_key) {
  $delinfo = 'block';
  unset($_SESSION['biller_profile_deleted']);
}

  $developer_id = $is_super_admin ? '' : $logged_developer_id;
  $complex ='';
  $sub_division ='';
  $unit ='';
  $company_name = '';
  $address = '';
  $street = '';
  $city = '';
  $mob_code = '';
  $contact_no='';
  $email='';
  $web='';
  $logo='';
  $template_documents = array(
    'invoice' => 'Invoice',
    'receipt' => 'Receipt',
    'deposit_payment' => 'Deposit Payment'
  );
  $invoice_layout_options = gateway_invoice_layout_options();
  $template_values = array('invoice_layout' => 'standard', 'invoice_payment_details' => '');
  $document_fields = gateway_biller_document_fields();
  foreach ($template_documents as $template_key => $template_label) {
    $template_values[$template_key . '_header'] = '';
    $template_values[$template_key . '_header_logo'] = '';
    $template_values[$template_key . '_footer'] = '';
    $template_values[$template_key . '_footer_logo'] = '';
    $template_values[$template_key . '_terms'] = '';
  }
  $tax_id = 0;
  $party_type = $profile_type; $reg_no = ''; $full_name = ''; $nationality = ''; $phone_no = ''; $company_reg_no = ''; $vat_tin_no = '';
  $button_text = "Save Information";
  $form_url = WEB_URL . "unit/biller_profiles.php?" . $profile_type_url;
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  $save_error = '';
  if ($is_profile_post) {

    $profile_category = isset($_POST['profile_category']) && is_string($_POST['profile_category']) ? gw_trim($_POST['profile_category']) : '';
    if (!gw_in_array($profile_category, $profile_category_options, true)) {
      $profile_category = 'Retail';
    }

    $developer_id = $is_super_admin
      ? (isset($_POST['developer_id']) ? filter_var($_POST['developer_id'], FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1))) : false)
      : $logged_developer_id;
    if (!$developer_id) {
      http_response_code(422);
      exit('Choose a developer for this biller profile.');
    }
    $profile_sql = array();
    foreach (array('company_name', 'reg_no', 'full_name', 'nationality', 'address', 'street', 'city',
        'mob_code', 'contact_no', 'phone_no', 'company_reg_no', 'vat_tin_no', 'email', 'web') as $field) {
      if (isset($_POST[$field]) && is_scalar($_POST[$field])) {
        $value = (string)$_POST[$field];
      } elseif (gw_in_array($field, array('address', 'street', 'city'), true) && isset($previous_profile[$field])) {
        // Address inputs live in the Invoice Template panel, which owner profiles no longer show.
        $value = (string)$previous_profile[$field];
      } else {
        $value = '';
      }
      $profile_sql[$field] = mysql_real_escape_string($value, $link);
    }
    $template_sql_values = array();
    foreach ($template_values as $template_field => $template_default) {
      if (gw_substr($template_field, -5) === '_logo') {
        $template_sql_values[$template_field] = isset($previous_profile[$template_field]) ? $previous_profile[$template_field] : '';
      } else {
        if (isset($_POST[$template_field]) && is_string($_POST[$template_field])) {
          $template_sql_values[$template_field] = $_POST[$template_field];
        } else {
          // Field not on the form (template panels hidden for owner profiles): keep the saved value.
          $template_sql_values[$template_field] = isset($previous_profile[$template_field]) ? (string)$previous_profile[$template_field] : '';
        }
      }
    }
    $template_sql_values['invoice_layout'] = gateway_invoice_layout_key($template_sql_values['invoice_layout']);
    if (isset($_POST['invoice_header_khmer'])) {
      if (!is_string($_POST['invoice_header_khmer'])) {
        http_response_code(422);
        exit('Enter a valid Khmer company name.');
      }
      $khmer_name = gw_trim($_POST['invoice_header_khmer']);
      $english_name = gw_trim($template_sql_values['invoice_header']);
      $previous_header = isset($previous_profile['invoice_header']) ? $previous_profile['invoice_header'] : '';
      $previous_names = gateway_biller_invoice_header_names($previous_header);
      if ($khmer_name === gw_implode(' ', $previous_names['khmer']) && $english_name === gw_implode(' ', $previous_names['english'])) {
        $template_sql_values['invoice_header'] = $previous_header;
      } else {
        $header = gw_implode("\n", gw_array_filter(array($khmer_name, $english_name), 'strlen'));
        if (gw_strlen($header) > 65535 || !preg_match('//u', $header)) {
          http_response_code(422);
          exit('Enter valid company names that fit in the invoice header.');
        }
        $template_sql_values['invoice_header'] = $header;
      }
    }
    if (isset($_POST['document_fields']) && is_array($_POST['document_fields'])) {
      $address_inputs = array('address_house'=>'address', 'address_street'=>'street', 'address_city'=>'city');
      $posted_document_fields = $_POST['document_fields'];
      foreach ($address_inputs as $key => $name) {
        if (isset($_POST[$name])) $posted_document_fields[$key] = $_POST[$name];
      }
      $existing_fields = gateway_biller_document_fields($previous_profile);
      foreach (gateway_biller_document_field_groups() as $group) {
        foreach ($group as $key => $label) {
          if (!isset($posted_document_fields[$key]) || !is_string($posted_document_fields[$key])) continue;
          $value = gw_trim($posted_document_fields[$key]);
          if ($value !== $existing_fields[$key] && gw_num(preg_match_all('/./us', $value)) > 255) {
            http_response_code(422);
            exit($label.' must contain 255 characters or fewer.');
          }
        }
      }
      $encoded_fields = gateway_biller_encode_document_fields($posted_document_fields, $previous_profile);
      if ($encoded_fields === false) {
        http_response_code(422);
        exit('The biller document fields contain invalid text.');
      }
      if (gw_strlen($encoded_fields) > 65535) {
        http_response_code(422);
        exit('The biller document details are too long to save.');
      }
      $template_sql_values['invoice_payment_details'] = $encoded_fields;
      $document_fields = gateway_biller_document_fields(array('invoice_payment_details'=>$encoded_fields));
      $profile_sql['address'] = mysql_real_escape_string(gateway_biller_document_address($document_fields), $link);
      $profile_sql['street'] = mysql_real_escape_string($document_fields['address_street'], $link);
      $profile_sql['city'] = mysql_real_escape_string($document_fields['address_city'], $link);
    } elseif (isset($previous_profile['invoice_payment_details'])) {
      $template_sql_values['invoice_payment_details'] = $previous_profile['invoice_payment_details'];
    }
    // Templates this biller can use (Templates panel); kept inside the invoice_payment_details JSON.
    $biller_templates = gateway_template_clean_selection(isset($_POST['biller_templates']) && is_array($_POST['biller_templates']) ? $_POST['biller_templates'] : array(), $template_sql_values['invoice_layout'], $link);
    if (isset($_POST['biller_templates_posted'])) {
      // The selection lives in the invoice_payment_details JSON. A new profile (or a database where the column
      // was just added) has NULL there, and an old profile plain text: convert it to the JSON first, keeping the
      // existing text, otherwise the selection is silently dropped and the defaults keep showing.
      $stored_details = json_decode((string)$template_sql_values['invoice_payment_details'], true);
      if (!is_array($stored_details) || !isset($stored_details['fields'])) {
        $details_source = is_array($previous_profile) ? $previous_profile : array();
        $details_source['invoice_payment_details'] = (string)$template_sql_values['invoice_payment_details'];
        $converted_details = gateway_biller_encode_document_fields(array(), $details_source);
        if ($converted_details !== false && gw_strlen($converted_details) <= 65535) {
          $template_sql_values['invoice_payment_details'] = $converted_details;
        }
      }
      $template_sql_values['invoice_payment_details'] = gateway_template_store_selection($template_sql_values['invoice_payment_details'], $biller_templates);
    }
    // Readable copy of the selection (contract_templates, invoice_templates, ...); skipped where the columns are missing.
    foreach (gateway_biller_template_names(array('invoice_layout' => $template_sql_values['invoice_layout'],
        'invoice_payment_details' => $template_sql_values['invoice_payment_details']), $link) as $name_column => $name_value) {
      $template_sql_values[$name_column] = $name_value;
    }
    try {
      $signature = gateway_receipt_signature_change(
        isset($_FILES['receipt_issuer_signature']) ? $_FILES['receipt_issuer_signature'] : null,
        isset($_POST['remove_receipt_issuer_signature']),
        gw_num($profile_id) > 0
      );
    } catch (DomainException $exception) {
      $save_error = $exception->getMessage();
    }
    if ($save_error === '') {
      foreach ($template_sql_values as $template_field => $template_value) {
        if (gw_substr($template_field, -5) === '_logo' && !empty($_FILES[$template_field])
          && $_FILES[$template_field]['error'] === UPLOAD_ERR_OK) {
          $uploaded_logo = uploadBillerTemplateImage($template_field);
          if ($uploaded_logo !== '') $template_sql_values[$template_field] = $uploaded_logo;
        }
      }
      // Only write columns this installation's biller_profiles table actually has, so a database
      // without the optional columns (profile_category, invoice_layout, invoice_payment_details,
      // template/signature columns) can still save and update profiles.
      $present_columns = billerProfileColumns($link);
      $has_column = function ($column) use ($present_columns) {
        return $present_columns === null || isset($present_columns[$column]);
      };
      $template_insert_cols = array();
      $template_insert_values = array();
      $template_update_values = array();
      foreach ($template_sql_values as $template_field => $template_value) {
        if (!$has_column($template_field)) continue;
        $template_value = mysql_real_escape_string($template_value, $link);
        $template_insert_cols[] = "`" . $template_field . "`";
        $template_insert_values[] = "'" . $template_value . "'";
        $template_update_values[] = "`" . $template_field . "`='" . $template_value . "'";
      }
      if ($signature !== null && $has_column('receipt_issuer_signature')) {
        $signature_sql = $signature === '' ? 'NULL' : "UNHEX('".bin2hex($signature)."')";
        $template_insert_cols[] = 'receipt_issuer_signature';
        $template_insert_values[] = $signature_sql;
        $template_update_values[] = 'receipt_issuer_signature='.$signature_sql;
      }
      if ($has_column('profile_category')) {
        $template_insert_cols[] = '`profile_category`';
        $template_insert_values[] = "'" . mysql_real_escape_string($profile_category, $link) . "'";
        $template_update_values[] = "`profile_category`='" . mysql_real_escape_string($profile_category, $link) . "'";
      }
      $template_insert_columns_sql = $template_insert_cols ? ',' . gw_implode(',', $template_insert_cols) : '';
      $template_insert_values_sql = $template_insert_values ? ',' . gw_implode(',', $template_insert_values) : '';
      $template_update_sql = $template_update_values ? ',' . gw_implode(',', $template_update_values) : '';
      if ($profile_id === 0) {
        $image_url = mysql_real_escape_string(uploadImage(), $link);
        $user_id = (int)$_SESSION['objLogin']['user_id'];
        $sql="INSERT INTO `biller_profiles`(`developer_id`,`party_type`,`complex`,`sub_division`,`unit`,`user_id`,`company_name`,`reg_no`,`full_name`,`nationality`,`address`,`street`,`city`,`mob_code`,`contact_no`,`phone_no`,`company_reg_no`,`vat_tin_no`,`email`,`web`,`logo`,`tax_id`" . $template_insert_columns_sql . ") VALUES ('$developer_id','$profile_type','0','0','0','$user_id','{$profile_sql['company_name']}','{$profile_sql['reg_no']}','{$profile_sql['full_name']}','{$profile_sql['nationality']}','{$profile_sql['address']}','{$profile_sql['street']}','{$profile_sql['city']}','{$profile_sql['mob_code']}','{$profile_sql['contact_no']}','{$profile_sql['phone_no']}','{$profile_sql['company_reg_no']}','{$profile_sql['vat_tin_no']}','{$profile_sql['email']}','{$profile_sql['web']}','$image_url','".(int)$_POST['tax_id']."'" . $template_insert_values_sql . ")";
        if (mysql_query($sql, $link)) {
          redirectTo(WEB_URL . 'unit/biller_profiles.php?' . $profile_type_url . '&m=add');
          exit;
        }
        $save_error = billerProfileSaveError($link);
      } else {
        $image_url = isset($previous_profile['logo']) ? $previous_profile['logo'] : '';
        if (!empty($_FILES['uploaded_file']) && $_FILES['uploaded_file']['error'] === UPLOAD_ERR_OK) {
          $uploaded_logo = uploadImage();
          if ($uploaded_logo !== '') $image_url = $uploaded_logo;
        }
        $image_url = mysql_real_escape_string($image_url, $link);
    //  $branch = implode(',',$_POST['ddlBranch']);
         // '".$image_url."'
        $sql_update="UPDATE `biller_profiles` set developer_id='$developer_id',party_type='$profile_type',company_name='{$profile_sql['company_name']}',reg_no='{$profile_sql['reg_no']}',full_name='{$profile_sql['full_name']}',nationality='{$profile_sql['nationality']}',address='{$profile_sql['address']}',street='{$profile_sql['street']}',city='{$profile_sql['city']}',mob_code='{$profile_sql['mob_code']}',contact_no='{$profile_sql['contact_no']}',phone_no='{$profile_sql['phone_no']}',company_reg_no='{$profile_sql['company_reg_no']}',vat_tin_no='{$profile_sql['vat_tin_no']}',email='{$profile_sql['email']}',web='{$profile_sql['web']}',logo='$image_url',tax_id='".(int)$_POST['tax_id']."'" . $template_update_sql . " WHERE biller_profile_id=$profile_id AND $profile_scope LIMIT 1";
        if (mysql_query($sql_update, $link)) {
          redirectTo(WEB_URL . 'unit/biller_profiles.php?' . $profile_type_url . '&m=up');
          exit;
        }
        $save_error = billerProfileSaveError($link);
      }
    }
  }

  if ($previous_profile) {
      $row = $previous_profile;
      $developer_id = $row['developer_id'];
      $complex = $row['complex'];
      $sub_division = $row['sub_division'];
      $unit = $row['unit'];
      $company_name = $row['company_name'];
      $address = $row['address'];
      $street = $row['street'];
      $city=$row['city'];
      $mob_code=$row['mob_code'];
      $contact_no=$row['contact_no'];
      $email=$row['email'];
      $web=$row['web'];
      $logo=$row['logo'];
      $tax_id=$row['tax_id'];
      $profile_category = isset($row['profile_category']) && gw_in_array($row['profile_category'], $profile_category_options, true) ? $row['profile_category'] : 'Retail';
      $party_type = $profile_type; $reg_no = $row['reg_no']; $full_name = $row['full_name']; $nationality = $row['nationality']; $phone_no = $row['phone_no']; $company_reg_no = $row['company_reg_no']; $vat_tin_no = $row['vat_tin_no'];
      foreach ($template_values as $template_field => $template_default) {
        $template_values[$template_field] = isset($row[$template_field]) ? $row[$template_field] : '';
      }
      
      $template_values['invoice_layout'] = gateway_invoice_layout_key($template_values['invoice_layout']);
      if ($save_error === '') $document_fields = gateway_biller_document_fields($row);
      if ($save_error === '' || !isset($biller_templates)) $biller_templates = gateway_biller_templates($row, $link);

      if($row['logo'] != ''){
        $image_emp = gateway_biller_document_logo($row['logo']) ?: $image_emp;
        $img_track = $row['logo'];
      }
      //$exbranch = explode(',',$row['bid']);
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "unit/biller_profiles.php?" . $profile_type_url . "&spid=" . $profile_id;
      $hval = $row['biller_profile_id'];
  }
  // Columns of biller_profiles as a set, or null if they cannot be read (then every column is written).
  function billerProfileColumns($link) {
    $result = mysql_query("SHOW COLUMNS FROM biller_profiles", $link);
    if (!$result) return null;
    $columns = array();
    while ($column = mysql_fetch_assoc($result)) $columns[$column['Field']] = true;
    return $columns ?: null;
  }

  function billerProfileSaveError($link) {
    $error_code = (int)mysql_errno($link);
    if ($error_code === 1054) {
      $schema_error = mysql_error($link);
      $required_columns = array('profile_category', 'invoice_layout', 'invoice_payment_details');
      if (gw_strpos($schema_error, 'receipt_issuer_signature') !== false) $required_columns[] = 'receipt_issuer_signature';
      $result = mysql_query("SHOW COLUMNS FROM biller_profiles", $link);
      if ($result) {
        $present_columns = array();
        while ($column = mysql_fetch_assoc($result)) $present_columns[] = $column['Field'];
        $missing_columns = gw_array_diff($required_columns, $present_columns);
        if ($missing_columns) {
          $missing = gw_implode(', ', $missing_columns);
          error_log('Biller profile save failed. Missing database columns: '.$missing);
          return 'The biller profile could not be saved. Missing database columns: '.$missing
            .'. Run the biller profile migration on this installation’s database.';
        }
      }
      error_log('Biller profile save failed: '.$schema_error);
      return 'The biller profile could not be saved because the database schema is incomplete.';
    }
    error_log('Biller profile save failed (database error '.$error_code.').');
    return 'The biller profile could not be saved. Please check the details and try again.';
  }

  function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}
//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}

function uploadBillerTemplateImage($field_name){
  if((!empty($_FILES[$field_name])) && (gw_num($_FILES[$field_name]['error']) == 0)) {
    $filename = basename($_FILES[$field_name]['name']);
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed_types = array('jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif');
    if(isset($allowed_types[$ext]) && $_FILES[$field_name]['type'] === $allowed_types[$ext]) {
      $newfilename = NewGuid() . '.' . $ext;
      if(move_uploaded_file($_FILES[$field_name]['tmp_name'], ROOT_PATH . '/img/upload/' . $newfilename)) {
        return $newfilename;
      }
    }
  }
  return '';
}
function gateway_biller_profile_escape($value) {
  return gw_htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function gateway_biller_profile_logo_preview($url, $message) {
  if ($url !== '') { ?>
    <div class="biller-logo-preview">
      <a href="<?php echo gateway_biller_profile_escape($url); ?>" target="_blank" rel="noopener">
        <img src="<?php echo gateway_biller_profile_escape($url); ?>" alt="<?php echo gateway_biller_profile_escape($message); ?>">
      </a>
      <span><?php echo gateway_biller_profile_escape($message); ?></span>
    </div>
  <?php } else { ?>
    <p class="help-block"><?php echo gateway_biller_profile_escape($message); ?></p>
  <?php }
}
$profile_form_open = gw_num($profile_id) > 0 || $is_profile_post;
?>
<style>
  #biller-profile-form .biller-template-panel .panel-body {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 24px;
  }
  #biller-profile-form .biller-template-panel .panel-body::before,
  #biller-profile-form .biller-template-panel .panel-body::after {
    display: none;
  }
  #biller-profile-form .biller-template-wide { grid-column: 1 / -1; }
  #biller-profile-form .biller-profile-fields .form-group,
  #biller-profile-form .biller-template-panel .form-group {
    float: none;
    min-width: 0;
    width: 100%;
    margin: 0;
  }
  #biller-profile-form .biller-profile-fields .form-group { margin-bottom: 15px; }
  #biller-profile-form .biller-template-company-fields {
    display: grid;
    gap: 12px;
  }
  #biller-profile-form .biller-template-fields {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px 16px;
  }
  #biller-profile-form .biller-template-group h5 {
    margin: 0 0 12px;
    padding-bottom: 6px;
    border-bottom: 1px solid #e5e7eb;
    font-weight: 600;
  }
  #biller-profile-form .biller-logo-preview {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
  }
  #biller-profile-form .biller-logo-preview img,
  #biller-profile-form #output {
    width: 100px;
    height: 64px;
    object-fit: contain;
  }
  /* Profile details: grouped cards + logo panel */
  #biller-profile-form .bp-layout { display: grid; grid-template-columns: minmax(0, 1fr) 260px; gap: 20px; align-items: start; margin-bottom: 22px; }
  #biller-profile-form .bp-main { display: grid; gap: 20px; min-width: 0; }
  #biller-profile-form .bp-card { background: #fff; border: 1px solid #dbe3ee; border-radius: 10px; padding: 0 18px 20px; overflow: hidden; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
  /* Card headers mirror the Document Templates header (.gw-bt-head) */
  #biller-profile-form .bp-card-head { margin: 0 -18px 18px; padding: 16px 18px; border-bottom: 1px solid #e5ebf3; text-align: left; }
  #biller-profile-form .bp-card-head h4 { margin: 0 0 4px; font-size: 16px; font-weight: 700; color: #1e2a4a; }
  #biller-profile-form .bp-card-head h4 .fa { color: #364978; margin-right: 4px; width: 16px; text-align: center; }
  #biller-profile-form .bp-card-head p { margin: 0; font-size: 12.5px; color: #64748b; }
  #biller-profile-form .bp-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px 18px; }
  #biller-profile-form .bp-grid .form-group { float: none; width: auto; min-width: 0; margin: 0; }
  #biller-profile-form .bp-span-2 { grid-column: span 2; }
  #biller-profile-form .bp-grid label { display: block; margin-bottom: 6px; font-size: 12.5px; font-weight: 600; color: #3b4a63; }
  #biller-profile-form .bp-req { color: #d92d20; margin-right: 3px; }
  #biller-profile-form .bp-grid .form-control { height: 38px; border: 1px solid #d5dce7; border-radius: 7px; box-shadow: none; font-size: 13.5px; color: #1e2a4a; transition: border-color .15s, box-shadow .15s; }
  #biller-profile-form .bp-grid .form-control:focus { border-color: #364978; box-shadow: 0 0 0 3px rgba(54, 73, 120, .12); }
  #biller-profile-form .bp-grid .form-control[readonly] { background: #f5f7fa; color: #5b6880; cursor: not-allowed; }
  #biller-profile-form .bp-logo-card { position: sticky; top: 16px; text-align: center; }
  #biller-profile-form .bp-logo-frame { display: flex; align-items: center; justify-content: center; height: 140px; border: 1px dashed #c9d3e2; border-radius: 8px; background: #f8fafc; padding: 10px; margin-bottom: 14px; }
  #biller-profile-form .bp-logo-frame #output { width: 100%; height: 100%; max-width: 200px; object-fit: contain; border: 0; padding: 0; background: transparent; }
  #biller-profile-form .bp-logo-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; width: 100%; margin: 0; padding: 9px 12px; border-radius: 7px; background: #364978; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; transition: background .15s; }
  #biller-profile-form .bp-logo-btn:hover { background: #2b3b63; }
  #biller-profile-form .bp-logo-input { position: absolute; width: 1px; height: 1px; opacity: 0; overflow: hidden; }
  #biller-profile-form .bp-logo-note { margin: 10px 0 0; font-size: 12px; color: #6b7a90; }
  @media (max-width: 1199px) {
    #biller-profile-form .bp-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 991px) {
    #biller-profile-form .biller-template-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    #biller-profile-form .bp-layout { grid-template-columns: minmax(0, 1fr); }
    #biller-profile-form .bp-logo-card { position: static; }
  }
  @media (max-width: 575px) {
    #biller-profile-form .bp-grid { grid-template-columns: minmax(0, 1fr); }
    #biller-profile-form .bp-span-2 { grid-column: auto; }
  }
  @media (max-width: 767px) {
    #biller-profile-form .biller-template-panel .panel-body,
    #biller-profile-form .biller-template-fields { grid-template-columns: minmax(0, 1fr); }
  }
</style>
<!-- Content Header (Page header) -->

<section class="content-header">
  <?php if (gw_num($profile_id) > 0 && gw_trim((string)$company_name) !== '') { ?>
  <h1> Edit <?php echo gateway_biller_profile_escape($profile_type); ?> Profile: <?php echo gateway_biller_profile_escape(gw_trim($company_name)); ?> </h1>
  <?php } else { ?>
  <h1> Biller Profiles Settings </h1>
  <?php } ?>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Biller Profiles</li>
  </ol>
  <?php if ($profile_type_key === 'owner' && !$profile_id) { // Create Contract: Owner Biller list only (hidden while editing a profile) ?>
  <div class="topbackplusadd gw-cc">
    <div class="dropdown">
      <button type="button" class="btn gw-cc-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-file-text-o"></i> Create Contract <i class="fa fa-angle-down gw-cc-caret"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-right gw-cc-menu">
        <li class="gw-cc-head">Choose a contract template</li>
        <li><a href="#" data-cc-url="booking/tenancy_form.php?checklist_id=" data-cc-title="Tenancy Form">
          <span class="gw-cc-ico gw-cc-ico-1"><i class="fa fa-file-text"></i></span>
          <span class="gw-cc-txt"><b>Tenancy Form</b><small>Letter of intent with the main lease terms</small></span></a></li>
        <li><a href="#" data-cc-url="booking/house_rental_form.php?checklist_id=" data-cc-title="House Rental Agreement">
          <span class="gw-cc-ico gw-cc-ico-2"><i class="fa fa-home"></i></span>
          <span class="gw-cc-txt"><b>House Rental Agreement</b><small>Residential rental of a house or apartment</small></span></a></li>
        <li><a href="#" data-cc-url="booking/house_rental_ke_form.php?checklist_id=" data-cc-title="House Rental (Khmer &amp; English)">
          <span class="gw-cc-ico gw-cc-ico-2"><i class="fa fa-home"></i></span>
          <span class="gw-cc-txt"><b>House Rental (Khmer &amp; English)</b><small>House rental agreement without Chinese, 4 pages</small></span></a></li>
        <li><a href="#" data-cc-url="booking/tenancy_agreement_form.php?checklist_id=" data-cc-title="Tenancy Office">
          <span class="gw-cc-ico gw-cc-ico-3"><i class="fa fa-building"></i></span>
          <span class="gw-cc-txt"><b>Tenancy Office</b><small>Formal lease for office or commercial space</small></span></a></li>
      </ul>
    </div>
  </div>
  <?php } ?>
</section>

<?php if ($profile_type_key === 'owner') { ?>
<!-- Create Contract: choose the booking the template is filled from -->
<div class="modal fade" id="gwCcModal" tabindex="-1" role="dialog" aria-labelledby="gwCcTitle">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="gwCcTitle">Create Contract</h4>
      </div>
      <div class="modal-body">
        <p class="gw-cc-step">Choose the booking to fill the <b class="gw-cc-name"></b> with.</p>
        <div class="gw-cc-search">
          <i class="fa fa-search"></i>
          <input type="search" class="form-control" id="gwCcSearch" placeholder="Search customer, unit, complex or phone" autocomplete="off">
        </div>
        <div class="gw-cc-list" id="gwCcList" role="listbox" aria-label="Bookings"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="gwCcGo" disabled>Continue <i class="fa fa-arrow-right"></i></button>
      </div>
    </div>
  </div>
</div>

<style>
  /* right side, under the breadcrumb, level with "Add Owner Profile" on the left */
  .content-header > .topbackplusadd.gw-cc { top: 56px; right: 15px; }
  .gw-cc .gw-cc-btn {
    display: inline-flex; align-items: center; gap: 8px; height: 34px; padding: 0 16px; border: 0; border-radius: 10px;
    background: linear-gradient(135deg, #0a2540, #1e3a8a); color: #fff; font-weight: 600; font-size: 13px;
    box-shadow: 0 8px 18px -8px rgba(10, 37, 64, .6);
  }
  .gw-cc .gw-cc-btn:hover, .gw-cc .gw-cc-btn:focus { color: #fff; filter: brightness(1.12); background: linear-gradient(135deg, #0a2540, #1e3a8a) !important; border: 0 !important; }
  .gw-cc .gw-cc-caret { transition: transform .2s; }
  .gw-cc .open .gw-cc-caret { transform: rotate(180deg); }
  .gw-cc-menu { min-width: 320px; margin-top: 8px !important; padding: 8px !important; border: 0 !important; border-radius: 14px !important;
    box-shadow: 0 22px 48px -14px rgba(15, 23, 42, .35), 0 0 0 1px rgba(15, 23, 42, .06) !important; animation: gw-pop .18s ease; }
  .gw-cc-menu .gw-cc-head { padding: 4px 10px 8px; font-size: 11px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: #64748b; }
  .gw-cc-menu > li > a { display: flex !important; align-items: center; gap: 12px; padding: 10px !important; border-radius: 10px; white-space: normal !important; color: #0f172a !important; }
  .gw-cc-menu > li > a:hover, .gw-cc-menu > li > a:focus { background: #eff6ff !important; }
  .gw-cc-ico { flex: 0 0 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; }
  .gw-cc-ico-1 { background: #e0f2fe; color: #0369a1; }
  .gw-cc-ico-2 { background: #dcfce7; color: #15803d; }
  .gw-cc-ico-3 { background: #ede9fe; color: #6d28d9; }
  .gw-cc-txt b { display: block; font-size: 14px; color: #0a2540; }
  .gw-cc-txt small { display: block; font-size: 12px; color: #64748b; margin-top: 1px; }
  .gw-cc-step { color: #475569; margin-bottom: 10px; }
  .gw-cc-search { position: relative; margin-bottom: 10px; }
  .gw-cc-search .fa { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
  .gw-cc-search .form-control { padding-left: 34px; height: 40px; border-radius: 10px; }
  .gw-cc-list { max-height: 330px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 12px; }
  .gw-cc-item { display: flex !important; align-items: center; gap: 12px; width: 100%; min-height: 60px; padding: 10px 14px !important; margin: 0 !important; border: 0; line-height: 1.35 !important; height: auto !important; border-radius: 0 !important; box-shadow: none; border-bottom: 1px solid #f1f5f9; background: #fff; text-align: left; cursor: pointer; }
  .gw-cc-item:last-child { border-bottom: 0; }
  .gw-cc-list .gw-cc-item:hover { background: #f8fafc !important; border: 0 !important; border-bottom: 1px solid #f1f5f9 !important; }
  .gw-cc-list .gw-cc-item.is-selected, .gw-cc-list .gw-cc-item.is-selected:hover { background: #eff6ff !important; box-shadow: inset 3px 0 0 #1e3a8a; }
  .gw-cc-avatar { flex: 0 0 34px; height: 34px; border-radius: 50%; background: #e0e7ff; color: #1e3a8a; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; }
  .gw-cc-who { flex: 1 1 auto; min-width: 0; }
  .gw-cc-who b { display: block; color: #0f172a; font-size: 14px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .gw-cc-who small { display: block; margin-top: 2px; color: #64748b; font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .gw-cc-tag { flex: 0 0 auto; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 999px; }
  .gw-cc-tag.Rental { background: #dcfce7; color: #15803d; }
  .gw-cc-tag.Sale { background: #e0f2fe; color: #0369a1; }
  .gw-cc-check { flex: 0 0 auto; color: #1e3a8a; visibility: hidden; }
  .gw-cc-item.is-selected .gw-cc-check { visibility: visible; }
  .gw-cc-empty { padding: 28px 14px; text-align: center; color: #64748b; }
  @media (max-width: 991px) { .gw-cc { position: static !important; margin-top: 10px; } }
</style>
<script>
(function () {
  var base = <?php echo json_encode(WEB_URL); ?>;
  var target = null, selected = null, timer = null, seq = 0;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
  function initials(n) { var p = String(n || '?').trim().split(/\s+/); return ((p[0] || '?').charAt(0) + (p[1] ? p[1].charAt(0) : '')).toUpperCase(); }
  function render(items) {
    var list = document.getElementById('gwCcList');
    if (!items.length) { list.innerHTML = '<div class="gw-cc-empty"><i class="fa fa-inbox"></i><br>No bookings found.</div>'; return; }
    list.innerHTML = items.map(function (b) {
      var where = [b.unit, b.complex].filter(Boolean).join(' · ') || 'No unit';
      return '<button type="button" class="gw-cc-item" role="option" data-id="' + b.id + '">' +
        '<span class="gw-cc-avatar">' + esc(initials(b.name)) + '</span>' +
        '<span class="gw-cc-who"><b>' + esc(b.name || ('Booking #' + b.id)) + '</b><small>#' + b.id + ' · ' + esc(where) + (b.contact ? ' · ' + esc(b.contact) : '') + '</small></span>' +
        '<span class="gw-cc-tag ' + esc(b.type) + '">' + esc(b.type) + '</span><i class="fa fa-check-circle gw-cc-check"></i></button>';
    }).join('');
  }
  function load(q) {
    var mine = ++seq, list = document.getElementById('gwCcList');
    list.innerHTML = '<div class="gw-cc-empty"><i class="fa fa-spinner fa-spin"></i> Loading bookings…</div>';
    jQuery.getJSON(base + 'booking/ajax_contract_bookings.php', { q: q }).done(function (r) {
      if (mine === seq) render(r && r.items ? r.items : []);
    }).fail(function () {
      if (mine === seq) list.innerHTML = '<div class="gw-cc-empty">Could not load bookings. Please try again.</div>';
    });
  }
  function choose(id) {
    selected = id;
    jQuery('#gwCcList .gw-cc-item').removeClass('is-selected').attr('aria-selected', 'false')
      .filter('[data-id="' + id + '"]').addClass('is-selected').attr('aria-selected', 'true');
    jQuery('#gwCcGo').prop('disabled', !id);
  }
  function go() { if (target && selected) window.location.href = base + target.url + encodeURIComponent(selected); }

  jQuery(document).on('click', '.gw-cc-menu a[data-cc-url]', function (e) {
    e.preventDefault();
    target = { url: this.getAttribute('data-cc-url'), title: this.getAttribute('data-cc-title') };
    jQuery('#gwCcTitle').text('Create ' + target.title);
    jQuery('.gw-cc-name').text(target.title);
    jQuery('#gwCcSearch').val('');
    choose(null);
    jQuery('#gwCcModal').modal('show');
    load('');
  });
  jQuery('#gwCcModal').on('shown.bs.modal', function () { jQuery('#gwCcSearch').trigger('focus'); });
  jQuery(document).on('input', '#gwCcSearch', function () {
    var q = this.value; clearTimeout(timer); choose(null);
    timer = setTimeout(function () { load(q); }, 250);
  });
  jQuery(document).on('click', '#gwCcList .gw-cc-item', function () { choose(this.getAttribute('data-id')); });
  jQuery(document).on('dblclick', '#gwCcList .gw-cc-item', function () { choose(this.getAttribute('data-id')); go(); });
  jQuery(document).on('keydown', '#gwCcSearch', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); var first = jQuery('#gwCcList .gw-cc-item').first(); if (first.length && !selected) choose(first.attr('data-id')); else go(); }
  });
  jQuery('#gwCcGo').on('click', go);
})();
</script>
<?php } ?>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <?php if ($can_add_profile || gw_num($profile_id) > 0) { ?>
      <div class="box-header">
        <button type="button" class="btn btn-primary" data-toggle="collapse" data-target="#biller-profile-form" aria-expanded="<?php echo $profile_form_open ? 'true' : 'false'; ?>" aria-controls="biller-profile-form">
          <i class="fa fa-plus"></i> <?php echo $hval ? 'Edit ' : 'Add '; ?><?php echo $profile_type; ?> Profile
        </button>
      </div>
      <div id="biller-profile-form" class="collapse<?php echo $profile_form_open ? ' in' : ''; ?>">
      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="profile_action" value="save">
        <input type="hidden" name="biller_profile_csrf" value="<?php echo gateway_biller_profile_escape($biller_profile_csrf); ?>">
        <div class="box-body input-main margin-top-50">
            <?php if ($save_error !== '') { ?>
                <div class="alert alert-danger" role="alert"><?php echo gw_htmlspecialchars($save_error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
            <?php $gw_req = '<span class="bp-req" aria-hidden="true">*</span>'; ?>
            <div class="bp-layout">
              <div class="bp-main">
                <section class="bp-card" aria-labelledby="bpCompanyTitle">
                  <header class="bp-card-head">
                    <div><h4 id="bpCompanyTitle"><i class="fa fa-building-o"></i> Company Details</h4><p>Legal name, registration and tax settings used on this biller's documents.</p></div>
                  </header>
                  <div class="bp-grid">
                    <div class="form-group bp-span-2"><label for="company_name"><?php echo $gw_req; ?>Title</label><input type="text" name="company_name" id="company_name" value="<?php echo gateway_biller_profile_escape($company_name); ?>" class="form-control" required/></div>
                    <div class="form-group"><label for="profile_category"><?php echo $gw_req; ?>Profile Type</label><select class="form-control" id="profile_category" name="profile_category" required><?php foreach ($profile_category_options as $profile_category_option) { ?><option value="<?php echo $profile_category_option; ?>" <?php echo $profile_category === $profile_category_option ? 'selected' : ''; ?>><?php echo $profile_category_option; ?></option><?php } ?></select></div>
                    <div class="form-group"><label for="party_type">Party Type</label><input class="form-control" id="party_type" value="<?php echo $profile_type; ?>" readonly><input type="hidden" name="party_type" value="<?php echo $profile_type; ?>"></div>
                    <div class="form-group bp-span-2">
                      <label for="developer_id"><?php echo $gw_req; ?>Developer</label>
                      <?php if (!$is_super_admin) {
                        $logged_developer = mysql_fetch_array(mysql_query("SELECT aid, name FROM tbl_add_admin WHERE aid=" . (int)$logged_developer_id . " LIMIT 1", $link));
                        $logged_developer_name = $logged_developer ? $logged_developer['name'] : ('Developer #' . (int)$logged_developer_id);
                      ?>
                        <input class="form-control" value="<?php echo gw_htmlspecialchars($logged_developer_name, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                        <input type="hidden" name="developer_id" id="developer_id" value="<?php echo (int)$logged_developer_id; ?>">
                      <?php } else { ?>
                        <select class="form-control" name="developer_id" id="developer_id" required>
                          <option value=''>---Select Developer---</option>
                          <?php
                            // Super Admin can create a biller profile for any developer.
                            $dev_result_page = mysql_query("SELECT * FROM tbl_add_admin WHERE (dev_code IS NOT NULL AND dev_code <> '') OR (assign_complex IS NOT NULL AND assign_complex <> '') ORDER BY aid ASC", $link);
                            while ($row_dev = mysql_fetch_array($dev_result_page)) {
                              echo '<option '.(gw_eq($row_dev['aid'] , $developer_id) ? 'selected ' : '').'value="'.$row_dev['aid'].'">'.$row_dev['name'].'</option>';
                            }
                          ?>
                        </select>
                      <?php } ?>
                    </div>
                    <div class="form-group"><label for="nationality">Nationality</label><select class="form-control" id="nationality" name="nationality"><?php foreach (array('China', 'Thailand', 'Vietnam', 'Malaysia', 'Cambodia') as $nat) { ?><option value="<?php echo $nat; ?>" <?php echo $nationality === $nat ? 'selected' : ''; ?>><?php echo $nat; ?></option><?php } ?></select></div>
                    <div class="form-group"><label for="tax_id">Tax</label><?php $tax_option_id=(int)$tax_id; if(!$tax_option_id){ $first_tax=mysql_fetch_array(mysql_query("SELECT id FROM taxes ORDER BY id ASC LIMIT 1", $link)); $tax_option_id=$first_tax ? (int)$first_tax['id'] : 0; } ?><select class="form-control" name="tax_id" id="tax_id"><option value="0" <?php echo (int)$tax_id === 0 ? 'selected' : ''; ?>>No Tax</option><option value="<?php echo $tax_option_id; ?>" <?php echo (int)$tax_id > 0 ? 'selected' : ''; ?>>Tax</option></select></div>
                    <div class="form-group"><label for="company_reg_no">Company Registration No.</label><input class="form-control" id="company_reg_no" name="company_reg_no" value="<?php echo gateway_biller_profile_escape($company_reg_no); ?>"></div>
                    <div class="form-group"><label for="reg_no">Registration No.</label><input class="form-control" id="reg_no" name="reg_no" value="<?php echo gateway_biller_profile_escape($reg_no); ?>"></div>
                    <div class="form-group"><label for="vat_tin_no">VAT TIN No.</label><input class="form-control" id="vat_tin_no" name="vat_tin_no" value="<?php echo gateway_biller_profile_escape($vat_tin_no); ?>"></div>
                  </div>
                </section>

                <section class="bp-card" aria-labelledby="bpContactTitle">
                  <header class="bp-card-head">
                    <div><h4 id="bpContactTitle"><i class="fa fa-phone"></i> Contact Information</h4><p>Who to reach about this biller's invoices and receipts.</p></div>
                  </header>
                  <div class="bp-grid">
                    <div class="form-group"><label for="full_name">Full Name</label><input class="form-control" id="full_name" name="full_name" value="<?php echo gateway_biller_profile_escape($full_name); ?>"></div>
                    <div class="form-group"><label for="contact_no"><?php echo $gw_req; ?>Contact Phone</label><input type="number" name="contact_no" value="<?php echo gateway_biller_profile_escape($contact_no); ?>" id="contact_no" class="form-control" /></div>
                    <div class="form-group"><label for="phone_no">Phone No.</label><input class="form-control" id="phone_no" name="phone_no" value="<?php echo gateway_biller_profile_escape($phone_no); ?>"></div>
                    <div class="form-group"><label for="email"><?php echo $gw_req; ?>Email Address</label><input type="email" name="email" value="<?php echo gateway_biller_profile_escape($email); ?>" id="email" class="form-control" required/></div>
                    <div class="form-group bp-span-2"><label for="web">Web URL</label><input type="text" name="web" value="<?php echo gateway_biller_profile_escape($web); ?>" id="web" class="form-control" placeholder="https://"></div>
                  </div>
                  <input type="hidden" name="mob_code" value="<?php echo gateway_biller_profile_escape(!empty($mob_code) ? $mob_code : '+855'); ?>">
                </section>
              </div>

              <aside class="bp-card bp-logo-card" aria-labelledby="bpLogoTitle">
                <header class="bp-card-head">
                  <div><h4 id="bpLogoTitle"><i class="fa fa-picture-o"></i> Biller Logo</h4><p>Shown on this biller's profile.</p></div>
                </header>
                <div class="bp-logo-frame"><img src="<?php echo gateway_biller_profile_escape($image_emp); ?>" alt="Profile logo preview" id="output"/></div>
                <input type="hidden" name="img_exist" value="<?php echo gateway_biller_profile_escape(isset($img_track) ? $img_track : ''); ?>" />
                <label class="bp-logo-btn" for="biller_profile_logo"><i class="fa fa-upload"></i> <?php echo $_data['upload_image'];?></label>
                <input type="file" name="uploaded_file" id="biller_profile_logo" class="bp-logo-input" accept="image/*" onchange="loadFile(event)" />
                <p class="bp-logo-note">Recommended size 200 × 120 px</p>
              </aside>
            </div>

          <?php /* Document Templates (2026-12-16): each biller selects any number of templates per type; the
           * selection is saved in the invoice_payment_details JSON ("templates"). The invoice card marked
           * "Default" is the biller's invoice_layout (used when printing); its receipt is always selected. */
          if (!isset($biller_templates)) $biller_templates = gateway_biller_templates(array('invoice_layout' => $template_values['invoice_layout']), $link);
          $gw_catalog = gateway_template_catalog($link);
          $gw_samples = gateway_template_samples($hval, $link);
          $gw_types = gateway_template_types();
          $gw_icons = array('contract' => 'fa-file-text-o', 'invoice' => 'fa-file-o', 'receipt' => 'fa-check-square-o', 'deposit' => 'fa-money');
          $gw_type_help = array(
            'contract' => 'Contract documents this biller can create from a booking.',
            'invoice' => 'Invoice templates this biller can use. Mark one as <b>Default</b>: it is the layout used when the biller\'s invoices are printed.',
            'receipt' => 'Receipt templates this biller can use. The receipt that matches the default invoice is always selected. For Tax Invoices, staff choose Tax Receipt or Voucher Receipt when they generate the receipt.',
            'deposit' => 'Deposit receipt templates this biller can use.',
          );
          $gw_default_layout = gateway_invoice_layout_key($template_values['invoice_layout']);
          // A new biller starts on the first template (the old Standard layout is no longer offered).
          if ($gw_default_layout === 'standard' && !$hval) $gw_default_layout = gw_key($gw_catalog['invoice']);
          $gw_non_tax = gateway_invoice_non_tax_layouts();
          $gw_contract_docs = gateway_template_contract_documents();
          $gw_sub = function ($type, $key) use ($gw_non_tax, $gw_contract_docs) {
            if ($type === 'contract') return isset($gw_contract_docs[$key]) ? $gw_contract_docs[$key]['pages'] . ' pages' : '';
            if ($type === 'invoice') return $key === 'pfm_ot_tax' ? 'Tax' : (gw_in_array($key, $gw_non_tax, true) ? 'Non-tax · Debit Note' : '');
            if ($type === 'receipt') return $key === 'voucher' ? 'Tax Invoices only' : ($key === 'tax' ? 'Tax' : 'Non-tax');
            return 'Default';
          };
          ?>
          <input type="hidden" name="biller_templates_posted" value="1">
          <section class="gw-bt" id="gwBillerTemplates" aria-labelledby="gwBtTitle">
            <header class="gw-bt-head">
              <div>
                <h4 id="gwBtTitle"><i class="fa fa-files-o"></i> Document Templates</h4>
                <p>Select every template this biller can use. Click a card to add or remove it; you can select as many as you need.</p>
              </div>
              <a class="gw-bt-all" href="<?php echo WEB_URL; ?>templates/all_templates.php" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> All Templates</a>
            </header>

            <div class="gw-bt-summary" role="tablist" aria-label="Template types">
              <?php $gw_first = true; foreach ($gw_types as $type => $type_label) { ?>
                <button type="button" class="gw-bt-sum<?php echo $gw_first ? ' is-on' : ''; ?>" data-type="<?php echo $type; ?>" role="tab" aria-selected="<?php echo $gw_first ? 'true' : 'false'; ?>">
                  <span class="gw-bt-sum-top"><i class="fa <?php echo $gw_icons[$type]; ?>"></i> <?php echo $type_label; ?>
                    <b><span class="gw-bt-count"><?php echo gw_count($biller_templates[$type]); ?></span> / <?php echo gw_count($gw_catalog[$type]); ?></b></span>
                  <span class="gw-bt-chips">
                    <?php foreach ($gw_catalog[$type] as $key => $label) { ?>
                      <em data-key="<?php echo gateway_biller_profile_escape($key); ?>"<?php echo gw_in_array($key, $biller_templates[$type], true) ? '' : ' hidden'; ?>><?php echo gateway_biller_profile_escape($label); ?></em>
                    <?php } ?>
                    <i class="gw-bt-chip-none"<?php echo $biller_templates[$type] ? ' hidden' : ''; ?>>None selected</i>
                  </span>
                </button>
              <?php $gw_first = false; } ?>
            </div>

            <?php $gw_first = true; foreach ($gw_types as $type => $type_label) { ?>
              <div class="gw-bt-pane<?php echo $gw_first ? ' is-on' : ''; ?>" data-type="<?php echo $type; ?>" role="tabpanel">
                <div class="gw-bt-bar">
                  <p><?php echo $gw_type_help[$type]; ?></p>
                  <?php if (gw_count($gw_catalog[$type]) > 1) { ?>
                    <span class="gw-bt-bulk"><button type="button" data-bulk="1">Select all</button><button type="button" data-bulk="0">Clear</button></span>
                  <?php } ?>
                </div>
                <?php if ($type === 'invoice' && $gw_default_layout === 'standard' && $hval) { ?>
                  <label class="gw-bt-legacy">
                    <input type="radio" name="invoice_layout" value="standard" checked>
                    <span><b>Standard (old layout)</b> is this biller's current default. Mark one of the templates below as Default to switch.</span>
                  </label>
                <?php } ?>
                <div class="gw-bt-grid">
                  <?php foreach ($gw_catalog[$type] as $key => $label) {
                    $url = gateway_template_preview_url($type, $key, $hval, $gw_samples);
                    $on = gw_in_array($key, $biller_templates[$type], true);
                    $kind = $type === 'contract' ? 'doc' : 'page'; ?>
                    <div class="gw-bt-card<?php echo $on ? ' is-on' : ''; ?>" data-key="<?php echo gateway_biller_profile_escape($key); ?>">
                      <label class="gw-bt-pick">
                        <input type="checkbox" name="biller_templates[<?php echo $type; ?>][]" value="<?php echo gateway_biller_profile_escape($key); ?>"<?php echo $on ? ' checked' : ''; ?>>
                        <span class="gw-bt-tick" aria-hidden="true"><i class="fa fa-check"></i></span>
                        <span class="gw-bt-name"><?php echo gateway_biller_profile_escape($label); ?><small><?php echo gateway_biller_profile_escape($gw_sub($type, $key)); ?></small></span>
                        <span class="gw-bt-def">Default</span>
                      </label>
                      <div class="gw-bt-thumb"<?php if ($url) { ?> data-src="<?php echo gateway_biller_profile_escape($url); ?>" data-kind="<?php echo $kind; ?>"<?php } ?>>
                        <div class="gw-bt-load"><?php echo $url ? '<i class="fa fa-spinner fa-spin"></i>&nbsp;Loading preview…' : 'No sample document to preview yet'; ?></div>
                      </div>
                      <div class="gw-bt-foot">
                        <?php if ($type === 'invoice') { ?>
                          <label class="gw-bt-setdef" title="Use this template when printing this biller's invoices">
                            <input type="radio" name="invoice_layout" value="<?php echo gateway_biller_profile_escape($key); ?>"<?php echo $key === $gw_default_layout ? ' checked' : ''; ?>> Set as default
                          </label>
                        <?php } else { ?><span></span><?php } ?>
                        <?php if ($url) { ?><button type="button" class="gw-bt-open" data-src="<?php echo gateway_biller_profile_escape($url); ?>" data-kind="<?php echo $kind; ?>" data-title="<?php echo gateway_biller_profile_escape($label); ?>"><i class="fa fa-eye"></i> Preview</button><?php } ?>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
            <?php $gw_first = false; } ?>
          </section>
          <div class="gw-bt-modal" id="gwBtModal" aria-hidden="true">
            <div class="gw-bt-modal-box" role="dialog" aria-modal="true" aria-labelledby="gwBtModalTitle">
              <div class="gw-bt-modal-bar"><h4 id="gwBtModalTitle"></h4>
                <a id="gwBtModalNew" href="#" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> Open in new tab</a>
                <button type="button" id="gwBtModalClose" aria-label="Close"><i class="fa fa-times"></i></button></div>
              <iframe id="gwBtModalFrame" title="Template preview"></iframe>
            </div>
          </div>
          <style>
            .gw-bt{margin:6px 0 24px;border:1px solid #dbe3ee;border-radius:10px;background:#fff;overflow:hidden;box-shadow:0 1px 2px rgba(15,23,42,.04)}
            .gw-bt-head{display:flex;align-items:flex-start;gap:16px;padding:16px 18px;border-bottom:1px solid #e5ebf3}
            .gw-bt-head>div{flex:1}
            .gw-bt-head h4{margin:0 0 4px;font-size:16px;font-weight:700;color:#1e2a4a}
            .gw-bt-head h4 .fa{color:#364978;margin-right:4px}
            .gw-bt-head p{margin:0;font-size:12.5px;color:#64748b}
            .gw-bt-all{flex:none;font-size:12.5px;font-weight:600;color:#364978;border:1px solid #cfd8e6;border-radius:6px;padding:6px 11px;text-decoration:none!important}
            .gw-bt-all:hover{background:#f3f6fb}
            .gw-bt-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));background:#f7f9fc;border-bottom:1px solid #e5ebf3}
            .gw-bt-sum{display:flex;flex-direction:column;justify-content:flex-start;gap:8px;height:auto!important;line-height:1.3!important;white-space:normal!important;text-align:left;padding:13px 16px;border-radius:0!important;box-shadow:none!important;border:0;border-right:1px solid #e5ebf3;border-bottom:3px solid transparent;background:transparent;color:#334155;min-width:0}
            .gw-bt-sum:last-child{border-right:0}
            .gw-bt-sum:hover{background:#eef2f8}
            .gw-bt-sum.is-on{background:#fff;border-bottom-color:#364978}
            .gw-bt-sum-top{display:flex;align-items:center;gap:7px;font-size:13.5px;font-weight:700;color:#1e2a4a}
            .gw-bt-sum-top .fa{color:#364978;width:14px}
            .gw-bt-sum-top b{margin-left:auto;font-size:11.5px;font-weight:700;color:#364978;background:#e6ecf6;border-radius:10px;padding:1px 8px}
            .gw-bt-chips{display:flex;flex-wrap:wrap;gap:4px}
            .gw-bt-chips em{font-style:normal;font-size:11px;font-weight:600;color:#284172;background:#e9eff9;border:1px solid #d3deef;border-radius:4px;padding:1px 6px;white-space:nowrap;max-width:100%;overflow:hidden;text-overflow:ellipsis}
            .gw-bt-chips em.is-default{background:#e7f5ec;border-color:#bfe3cb;color:#1f6b3a}
            .gw-bt-chips em.is-default:after{content:" · Default";font-weight:500}
            .gw-bt-chips [hidden]{display:none!important}
            .gw-bt-chip-none{font-size:11.5px;color:#94a3b8}
            .gw-bt-pane{display:none;padding:16px 18px 18px}
            .gw-bt-pane.is-on{display:block}
            .gw-bt-bar{display:flex;align-items:center;gap:14px;margin-bottom:14px}
            .gw-bt-bar p{flex:1;margin:0;font-size:12.5px;color:#64748b}
            .gw-bt-bulk{display:inline-flex;border:1px solid #cfd8e6;border-radius:6px;overflow:hidden;flex:none}
            .gw-bt-bulk button{height:auto!important;line-height:1.4!important;border-radius:0!important;border:0;background:#fff;color:#364978;font-size:12px;font-weight:600;padding:5px 11px}
            .gw-bt-bulk button+button{border-left:1px solid #cfd8e6}
            .gw-bt-bulk button:hover{background:#f3f6fb}
            .gw-bt-legacy{display:flex!important;align-items:center;gap:9px;margin:0 0 14px!important;padding:9px 12px;border:1px solid #f3d9a4;background:#fffaf0;border-radius:6px;font-weight:400!important;font-size:12.5px;color:#7a5410}
            .gw-bt-legacy input{margin:0!important}
            .gw-bt-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(205px,1fr));gap:16px}
            .gw-bt-card{position:relative;display:flex;flex-direction:column;border:1px solid #dbe3ee;border-radius:9px;background:#fff;overflow:hidden;transition:border-color .15s,box-shadow .15s}
            .gw-bt-card:hover{border-color:#9fb1cf}
            .gw-bt-card.is-on{border-color:#364978;box-shadow:0 0 0 1px #364978}
            .gw-bt-pick{display:flex!important;align-items:flex-start;gap:9px;margin:0!important;padding:10px 11px;cursor:pointer;font-weight:400!important;border-bottom:1px solid #edf1f6}
            .gw-bt-pick input{position:absolute;opacity:0;pointer-events:none}
            .gw-bt-tick{flex:none;display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;margin-top:1px;border:1.5px solid #b6c2d4;border-radius:4px;background:#fff;color:transparent;font-size:11px}
            .gw-bt-card.is-on .gw-bt-tick{background:#364978;border-color:#364978;color:#fff}
            .gw-bt-pick input:focus-visible+.gw-bt-tick{outline:2px solid #7c93c4;outline-offset:2px}
            .gw-bt-name{flex:1;min-width:0;font-size:13px;font-weight:700;color:#1e293b;line-height:1.3}
            .gw-bt-name small{display:block;margin-top:2px;font-size:11px;font-weight:500;color:#7b8798}
            .gw-bt-def{display:none;flex:none;font-size:10px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;color:#1f6b3a;background:#e7f5ec;border-radius:9px;padding:2px 7px}
            .gw-bt-card.is-default .gw-bt-def{display:inline-block}
            .gw-bt-card.is-default .gw-bt-pick{cursor:default}
            .gw-bt-thumb{position:relative;height:230px;overflow:hidden;background:#eef1f6;cursor:pointer}
            .gw-bt-card:not(.is-on) .gw-bt-thumb{filter:grayscale(1);opacity:.55}
            .gw-bt-thumb iframe{position:absolute;top:10px;left:50%;width:1000px;height:1100px;border:0;transform:translateX(-50%) scale(.2);transform-origin:top center;pointer-events:none;background:#fff;box-shadow:0 0 0 5px #fff,0 2px 12px rgba(15,23,42,.25)}
            .gw-bt-load{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:12px;text-align:center;padding:10px}
            .gw-bt-foot{display:flex;align-items:center;gap:8px;justify-content:space-between;padding:8px 11px;border-top:1px solid #edf1f6;min-height:43px}
            .gw-bt-setdef{display:inline-flex!important;align-items:center;gap:6px;margin:0!important;font-size:12px!important;line-height:1.2!important;font-weight:600!important;color:#475569;cursor:pointer}
            .gw-bt-setdef input{margin:0!important}
            .gw-bt-card:not(.is-on) .gw-bt-setdef{opacity:.45;cursor:not-allowed}
            .gw-bt-open{height:auto!important;line-height:1.4!important;border:1px solid #cfd8e6;background:#fff;color:#364978;border-radius:5px;padding:4px 10px;font-size:12px;font-weight:600}
            .gw-bt-open:hover{background:#364978;border-color:#364978;color:#fff}
            .gw-bt-modal{position:fixed;inset:0;z-index:10050;background:rgba(15,23,42,.6);display:none;justify-content:center;padding:24px}
            .gw-bt-modal.is-open{display:flex}
            .gw-bt-modal-box{background:#fff;border-radius:8px;width:min(1100px,100%);height:100%;display:flex;flex-direction:column;overflow:hidden}
            .gw-bt-modal-bar{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#364978;color:#fff}
            .gw-bt-modal-bar h4{margin:0;font-size:16px;flex:1}
            .gw-bt-modal-bar a,.gw-bt-modal-bar button{color:#fff;background:rgba(255,255,255,.15);border:0;border-radius:5px;padding:5px 10px;font-size:13px;text-decoration:none}
            .gw-bt-modal iframe{flex:1;border:0;width:100%;background:#e9edf3}
            @media (max-width:991px){.gw-bt-summary{grid-template-columns:repeat(2,minmax(0,1fr))}.gw-bt-sum:nth-child(2){border-right:0}.gw-bt-sum:nth-child(-n+2){border-bottom-color:#e5ebf3}.gw-bt-sum.is-on{border-bottom-color:#364978}}
            @media (max-width:600px){.gw-bt-modal{padding:0}.gw-bt-head,.gw-bt-bar{flex-direction:column;align-items:stretch}}
          </style>
          <script>
          (function () {
            var box = document.getElementById('gwBillerTemplates');
            if (!box) return;
            var each = function (list, fn) { Array.prototype.forEach.call(list, fn); };
            var CHROME = '.main-header,.main-sidebar,.main-footer,.content-header,#gw-bottom-nav,.gw-bottom-nav,.topbackplusadd,.breadcrumb{display:none!important}'
              + '.content-wrapper,.right-side{margin-left:0!important;padding-top:0!important;min-height:0!important}body,.wrapper{background:#fff!important;padding:0!important;overflow-x:hidden}';
            function strip(f, kind, thumb) {
              try { var d = f.contentDocument, st = d.createElement('style');
                st.textContent = (kind === 'page' ? CHROME : '') + (thumb ? 'html,body{overflow:hidden!important}' : '');
                d.head.appendChild(st); } catch (e) {}
            }
            function load(t) {
              if (t.dataset.loaded) return; t.dataset.loaded = 1;
              var f = document.createElement('iframe');
              f.setAttribute('tabindex', '-1'); f.setAttribute('aria-hidden', 'true');
              f.addEventListener('load', function () { strip(f, t.dataset.kind, true); var l = t.querySelector('.gw-bt-load'); if (l) l.parentNode.removeChild(l); });
              f.src = t.dataset.src; t.appendChild(f);
            }
            var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
              es.forEach(function (x) { if (x.isIntersecting) { io.unobserve(x.target); load(x.target); } });
            }, { rootMargin: '200px' }) : null;
            each(box.querySelectorAll('.gw-bt-thumb[data-src]'), function (t) { io ? io.observe(t) : load(t); });

            function receiptFor(layout) { return layout === 'pfm_ot_tax' ? 'tax' : 'non_tax'; }
            function defaultLayout() { var r = box.querySelector('input[name="invoice_layout"]:checked'); return r ? r.value : ''; }

            // Keep cards, Default marks, counts and the summary chips in step with the checkboxes.
            function sync() {
              var layout = defaultLayout();
              each(box.querySelectorAll('.gw-bt-pane'), function (pane) {
                var type = pane.dataset.type, n = 0, sum = box.querySelector('.gw-bt-sum[data-type="' + type + '"]');
                each(pane.querySelectorAll('.gw-bt-card'), function (card) {
                  var c = card.querySelector('.gw-bt-pick input'), key = c.value;
                  var isDef = (type === 'invoice' && key === layout) || (type === 'receipt' && layout !== '' && key === receiptFor(layout));
                  if (isDef) c.checked = true;
                  card.classList.toggle('is-default', isDef);
                  card.classList.toggle('is-on', c.checked);
                  var r = card.querySelector('.gw-bt-setdef input'); if (r) r.disabled = !c.checked;
                  var chip = sum.querySelector('em[data-key="' + key + '"]');
                  chip.hidden = !c.checked; chip.classList.toggle('is-default', isDef);
                  if (c.checked) n++;
                });
                sum.querySelector('.gw-bt-count').textContent = n;
                sum.querySelector('.gw-bt-chip-none').hidden = n > 0;
              });
            }
            box.addEventListener('change', function (e) {
              var c = e.target;
              // The default invoice (and its receipt) cannot be removed: choose another default first.
              if (c.matches('.gw-bt-pick input') && !c.checked && c.closest('.gw-bt-card').classList.contains('is-default')) c.checked = true;
              sync();
            });
            box.addEventListener('click', function (e) {
              var tab = e.target.closest('.gw-bt-sum');
              if (tab) {
                each(box.querySelectorAll('.gw-bt-sum,.gw-bt-pane'), function (el) {
                  var on = el.dataset.type === tab.dataset.type; el.classList.toggle('is-on', on);
                  if (el.classList.contains('gw-bt-sum')) el.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                return;
              }
              var bulk = e.target.closest('[data-bulk]');
              if (bulk) {
                each(bulk.closest('.gw-bt-pane').querySelectorAll('.gw-bt-pick input'), function (c) { c.checked = bulk.dataset.bulk === '1'; });
                sync(); return;
              }
              var thumb = e.target.closest('.gw-bt-thumb');
              if (thumb) { var c = thumb.closest('.gw-bt-card').querySelector('.gw-bt-pick input'); c.click(); }
            });
            sync();

            var modal = document.getElementById('gwBtModal'), frame = document.getElementById('gwBtModalFrame');
            // The page section has a transform entrance animation (gw-app-shell.css), which makes it the
            // containing block of position:fixed children: the modal would sit under the top bar. Move it to body.
            document.body.appendChild(modal);
            function close() { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); frame.src = 'about:blank'; document.body.style.overflow = ''; }
            box.addEventListener('click', function (e) {
              var el = e.target.closest('.gw-bt-open');
              if (!el) return;
              e.preventDefault();
              document.getElementById('gwBtModalTitle').textContent = el.dataset.title;
              document.getElementById('gwBtModalNew').href = el.dataset.src;
              frame.onload = function () { strip(frame, el.dataset.kind, false); };
              frame.src = el.dataset.src;
              modal.classList.add('is-open'); modal.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden';
            });
            document.getElementById('gwBtModalClose').addEventListener('click', close);
            modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('is-open')) close(); });
          })();
          </script>
          <?php // Invoice / Receipt / Deposit Payment template forms are not shown on any biller profile
          // (owner first, tenant too since 2026-12-22). Their saved values are kept: the save code keeps any
          // template field, logo, document field and signature that is not posted.
          foreach (array() as $template_key => $template_label) { ?>
            <div class="panel panel-default biller-template-panel">
              <div class="panel-heading"><strong><?php echo $template_label; ?> Template</strong></div>
              <div class="panel-body">
                  <?php if ($template_key === 'invoice') { ?>
                      <?php foreach (gateway_biller_document_field_groups() as $group => $labels) {
                        $group_id = 'biller-'.strtolower(str_replace(' ', '-', $group));
                      ?>
                        <section class="biller-template-group biller-template-wide" aria-labelledby="<?php echo $group_id; ?>">
                          <h5 id="<?php echo $group_id; ?>"><?php echo gateway_biller_profile_escape($group); ?></h5>
                          <div class="biller-template-fields">
                            <?php
                            $address_inputs = array('address_house'=>'address', 'address_street'=>'street', 'address_city'=>'city');
                            foreach ($labels as $field => $label) {
                              $input_id = isset($address_inputs[$field]) ? $address_inputs[$field] : 'document_'.$field;
                              $input_name = isset($address_inputs[$field]) ? $input_id : 'document_fields['.$field.']';
                            ?>
                              <div class="form-group">
                                <label for="<?php echo $input_id; ?>"><?php echo gw_htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></label>
                                <input type="text" id="<?php echo $input_id; ?>" class="form-control" name="<?php echo $input_name; ?>" value="<?php echo gw_htmlspecialchars($document_fields[$field], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                              </div>
                            <?php } ?>
                          </div>
                        </section>
                      <?php } ?>
                      <?php if ($document_fields['legacy_payment_text'] !== '') { ?>
                        <details class="biller-template-wide">
                          <summary>Existing payment instructions</summary>
                          <div><?php echo nl2br(gateway_biller_profile_escape($document_fields['legacy_payment_text'])); ?></div>
                        </details>
                      <?php } ?>
                  <?php } ?>
                  <?php if ($template_key === 'invoice') {
                      $header_names = gateway_biller_invoice_header_names($template_values['invoice_header']);
                  ?>
                    <div class="form-group biller-template-company-fields">
                      <div>
                        <label for="invoice_header_khmer">Company Name (Khmer)</label>
                        <input type="text" class="form-control" id="invoice_header_khmer" name="invoice_header_khmer" lang="km" value="<?php echo gateway_biller_profile_escape(gw_implode(' ', $header_names['khmer'])); ?>">
                      </div>
                      <div>
                        <label for="invoice_header">Company Name (English)</label>
                        <input type="text" class="form-control" id="invoice_header" name="invoice_header" value="<?php echo gateway_biller_profile_escape(gw_implode(' ', $header_names['english'])); ?>">
                      </div>
                    </div>
                  <?php } else { ?>
                    <div class="form-group">
                      <label for="<?php echo $template_key; ?>_header">Header :</label>
                      <input type="text" class="form-control" id="<?php echo $template_key; ?>_header" name="<?php echo $template_key; ?>_header" value="<?php echo gw_htmlspecialchars($template_values[$template_key . '_header'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                  <?php } ?>
                  <div class="form-group">
                      <label for="<?php echo $template_key; ?>_header_logo">Header Logo :</label>
                      <input type="hidden" name="<?php echo $template_key; ?>_header_logo_existing" value="<?php echo gw_htmlspecialchars($template_values[$template_key . '_header_logo'], ENT_QUOTES, 'UTF-8'); ?>">
                      <input type="file" class="form-control" id="<?php echo $template_key; ?>_header_logo" name="<?php echo $template_key; ?>_header_logo" accept="image/png,image/jpeg,image/gif">
                      <?php
                      $saved_header_logo = $template_values[$template_key . '_header_logo'];
                      $header_logo = gateway_biller_document_logo($saved_header_logo);
                      if ($header_logo !== '') {
                        gateway_biller_profile_logo_preview($header_logo, 'Saved header logo');
                      } elseif ($template_key === 'invoice' || $template_key === 'receipt') {
                        $invoice_header_logo = $template_key === 'receipt' ? gateway_biller_document_logo($template_values['invoice_header_logo']) : '';
                        $profile_logo = gateway_biller_document_logo(isset($img_track) ? $img_track : '');
                        if ($invoice_header_logo !== '') {
                          gateway_biller_profile_logo_preview($invoice_header_logo, 'Using the invoice header logo');
                        } elseif ($profile_logo !== '') {
                          gateway_biller_profile_logo_preview($profile_logo, 'Using the biller profile logo');
                        } else {
                          gateway_biller_profile_logo_preview('', 'No logo is available for this header.');
                        }
                      } elseif ($saved_header_logo !== '') {
                        gateway_biller_profile_logo_preview('', 'The saved header logo is unavailable.');
                      }
                      ?>
                  </div>
                  <div class="form-group">
                      <label for="<?php echo $template_key; ?>_footer">Footer :</label>
                      <input type="text" class="form-control" id="<?php echo $template_key; ?>_footer" name="<?php echo $template_key; ?>_footer" value="<?php echo gw_htmlspecialchars($template_values[$template_key . '_footer'], ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="form-group">
                      <label for="<?php echo $template_key; ?>_footer_logo">Footer Logo :</label>
                      <input type="hidden" name="<?php echo $template_key; ?>_footer_logo_existing" value="<?php echo gw_htmlspecialchars($template_values[$template_key . '_footer_logo'], ENT_QUOTES, 'UTF-8'); ?>">
                      <input type="file" class="form-control" id="<?php echo $template_key; ?>_footer_logo" name="<?php echo $template_key; ?>_footer_logo" accept="image/png,image/jpeg,image/gif">
                      <?php if ($template_values[$template_key . '_footer_logo'] !== '') {
                        $footer_logo = gateway_biller_document_logo($template_values[$template_key . '_footer_logo']);
                        gateway_biller_profile_logo_preview($footer_logo, $footer_logo !== '' ? 'Saved footer logo' : 'The saved footer logo is unavailable.');
                      } ?>
                  </div>
                  <?php if ($template_key === 'receipt') {
                    $signature_src = gateway_receipt_signature_src(
                      isset($previous_profile['receipt_issuer_signature']) ? $previous_profile['receipt_issuer_signature'] : null
                    );
                  ?>
                    <div class="form-group biller-template-wide">
                      <label for="receipt_issuer_signature">Issued By Signature</label>
                      <input type="file" class="form-control" id="receipt_issuer_signature" name="receipt_issuer_signature"
                        accept="image/png,image/jpeg" aria-describedby="receipt_issuer_signature_help">
                      <p class="help-block" id="receipt_issuer_signature_help">Optional. PNG or JPEG, up to 1 MB and 2048 × 1024 pixels.</p>
                      <?php if ($signature_src !== '') { ?>
                        <img src="<?php echo $signature_src; ?>" alt="Saved issuer signature" style="display:block; max-width:150px; max-height:70px;">
                        <div class="checkbox">
                          <label><input type="checkbox" name="remove_receipt_issuer_signature" value="1"> Remove saved signature</label>
                        </div>
                      <?php } ?>
                    </div>
                  <?php } ?>
                  <div class="form-group biller-template-wide">
                      <label for="<?php echo $template_key; ?>_terms">Terms and Conditions :</label>
                      <textarea class="form-control" rows="5" id="<?php echo $template_key; ?>_terms" name="<?php echo $template_key; ?>_terms"><?php echo gw_htmlspecialchars($template_values[$template_key . '_terms'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                  </div>
              </div>
            </div>
          <?php } ?>

          <div class="form-group buttonrightclass" style="display:flex; justify-content:flex-start;">
            <input type="submit" name="submit" class="table-form-save-btn   ouis ppp" value="<?php echo $button_text; ?>"/>
            &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>unit/biller_profiles.php?<?php echo $profile_type_url; ?>';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ggis ouis ppp"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
      </div>
      
      <?php } ?>
      <!-- /.box-body -->
      <?php
$addinfo = 'none';
$msg = "";
if($save_error === '' && isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Biller Information Successfully";
}
if($save_error === '' && isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Biller Information Successfully";
}
?>

<style type="text/css">
    .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}

.dash-inp-bx input{
    border-radius: unset !important;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #222;
}
.dash-inp-bx span{
    background:#ff !important;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
}

  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
  .gj_str_ins_para{
      color:#ccc !important;
      
  }
  .dwnld-btn{
      padding:7px 20px;
      border-radius:10px;
      color:blue;
      background:#fff;
      text-decoration:none;
  }
  div.dt-buttons {
    position: relative;
    float: left;
    /*margin: 20px 0;*/
    margin-bottom:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    /*margin: 10px 0;*/
    margin-bottom:10px;
}
.dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}

.dt-none .dataTables_info{
   color:#222 !important;
}
.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}
.dt-none .dataTables_paginate .paginate_button{
 border:1px solid #ccc !important;
 padding:0 !important;
 margin-right:13px;
}
.dt-none .pagination li a{
background: transparent !important;
 color:#222 !important;
 border-color: #2222226b !important;
}
  button.dt-button{
      background:#cb4d4d;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button.current{
      background:transparent;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 0.7em;
}
.box-body .form-group {
    width:100% !important;
}
    </style>
      <!-- Main content -->
      <section class="content dt-none" style="padding:15px 0;<?php echo $profile_id ? ' min-height:0; padding:0;' : ''; /* edit view: biller list hidden, so no empty 250px block */ ?>">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Biller Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <?php if (!$profile_id) { // Biller list only on the list page, not while editing a profile ?>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Biller List</h3>
              <style>
                .gw-bl-tpl{min-width:260px}
                .gw-bl-row{display:flex;flex-wrap:wrap;align-items:center;gap:3px 4px;margin:0 0 5px;font-size:12px;line-height:1.35}
                .gw-bl-row:last-child{margin-bottom:0}
                .gw-bl-row b{min-width:62px;color:#1e2a4a;font-weight:700}
                .gw-bl-chip{display:inline-block;padding:1px 7px;border:1px solid #d3deef;border-radius:4px;background:#e9eff9;color:#284172;font-size:11px;font-weight:600;white-space:nowrap}
                .gw-bl-chip.is-def{background:#e7f5ec;border-color:#bfe3cb;color:#1f6b3a}
                .gw-bl-chip.is-old{background:#fff7e8;border-color:#f3d9a4;color:#7a5410}
                .gw-bl-none{color:#94a3b8;font-size:11px}
              </style>
            </div>
            <!-- /.box-header -->
            <div class="box-body input-main">
              <table class="table sakotable table-bordered table-striped tble-cstm bdr-table dt-responsive">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Profile Type</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Templates</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                   $uid=$_SESSION['objLogin']['user_id'];
                    gateway_biller_fill_missing_template_names($link); // first visit after the name columns were added
                    $list_scope = $is_super_admin ? $profile_scope . ' AND a.user_id=' . (int)$uid : $profile_scope;
                    $result = mysql_query("SELECT a.*,a.created_at as p_addted_date FROM biller_profiles a WHERE $list_scope ORDER BY a.biller_profile_id DESC", $link);
                    while($row = mysql_fetch_array($result)){
                        $developer = mysql_query("SELECT * from tbl_add_admin a WHERE a.aid=".$row['developer_id'],$link);
                        $developer =  mysql_fetch_array($developer);

                          $phpdate = gw_strtotime( $row['p_addted_date'] );
                          $date = gw_date( 'd/m/Y H:i:s', $phpdate ); 
                        ?>
                  <tr>
                    <td><?php echo gateway_biller_profile_escape($row['company_name']); ?></td>
                    <td><?php echo isset($row['profile_category']) && $row['profile_category'] !== '' ? $row['profile_category'] : 'Retail'; ?></td>
                    <td><?php echo gateway_biller_profile_escape($row['mob_code'].' '.$row['contact_no']); ?></td>
                    <td><?php echo gateway_biller_profile_escape($row['email']); ?></td>
                    <td class="gw-bl-tpl"><?php // Templates selected for this biller (Document Templates panel)
                      if (!isset($gw_list_catalog)) { $gw_list_catalog = gateway_template_catalog($link); $gw_list_types = gateway_template_types(); }
                      $gw_row_tpl = gateway_biller_templates($row, $link);
                      gateway_biller_sync_template_names($row, $link); // keep contract_templates / invoice_templates / ... columns current
                      $gw_row_layout = gateway_invoice_layout_key(isset($row['invoice_layout']) ? $row['invoice_layout'] : 'standard');
                      foreach ($gw_list_types as $gw_t => $gw_t_label) {
                        $gw_names = array();
                        foreach ($gw_row_tpl[$gw_t] as $gw_k) {
                          $gw_is_def = $gw_t === 'invoice' && $gw_k === $gw_row_layout;
                          $gw_names[] = '<span class="gw-bl-chip' . ($gw_is_def ? ' is-def' : '') . '"' . ($gw_is_def ? ' title="Default invoice (used when printing)"' : '') . '>' . gateway_biller_profile_escape($gw_list_catalog[$gw_t][$gw_k]) . ($gw_is_def ? ' (Default)' : '') . '</span>';
                        }
                        if ($gw_t === 'invoice' && $gw_row_layout === 'standard') $gw_names[] = '<span class="gw-bl-chip is-old">Standard (old layout) (Default)</span>';
                        echo '<div class="gw-bl-row"><b>' . $gw_t_label . ':</b> ' . ($gw_names ? gw_implode(' ', $gw_names) : '<span class="gw-bl-none">None</span>') . '</div>';
                      } ?></td>
                    <td>
                      <?php if ($can_edit_profile) { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/biller_profiles.php?<?php echo $profile_type_url; ?>&spid=<?php echo $row['biller_profile_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>
                      <a class="btn btn-info" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/biller_profile_units.php?<?php echo $profile_type_url; ?>&amp;spid=<?php echo $row['biller_profile_id']; ?>" data-original-title="List Units"><i class="fa fa-list"></i></a>
                      
                       <?php 
        $session = $_SESSION['objLogin'];
        $user_id = $session['user_id'];
        $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
        $role_qu = mysql_fetch_array($role_query);
        
        if(!$can_delete_profile || gw_num($role_qu['role_id']) == 15){
        }else{
            ?>
                      <form action="<?php echo gateway_biller_profile_escape($profile_list_url); ?>" method="post" style="display:inline"
                            onsubmit="return confirm('Delete this biller profile? This can affect related records.');">
                        <input type="hidden" name="profile_action" value="delete">
                        <input type="hidden" name="profile_id" value="<?php echo (int)$row['biller_profile_id']; ?>">
                        <input type="hidden" name="biller_profile_csrf" value="<?php echo gateway_biller_profile_escape($biller_profile_csrf); ?>">
                        <button type="submit" class="btn btn-danger" data-toggle="tooltip" data-original-title="Delete" aria-label="Delete"><i class="fa fa-trash-o"></i></button>
                      </form>
                       <?php } ?>
                      
                      <div id="employee_view_<?php echo $row['biller_profile_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header orange_header">
                            <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                            <h3 class="modal-title">Biller Details</h3>
                          </div>
                          <div class="modal-body model_view" align="center">&nbsp;
                            <div>
                              <!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $image;  ?>" />-->
                            </div>
                            <div class="model_title"><?php echo gateway_biller_profile_escape($row['company_name']); ?></div>
                          </div>
                          <div class="modal-body">
                            <h3 style="text-decoration:underline;">Details Information</h3>
                            <div class="row">
                              <div class="col-xs-12 jaz"> 
                           
                            <table class="table tablcss">
    <tbody>
          
                              
                           <tr><td>    <b>Company Name:</b> </td>
                          <td>  <?php echo gateway_biller_profile_escape($row['company_name']); ?> </td></tr>
      </tr>
                            <tr><td>     <b>Email:</b>  </td>
                         <td>    <?php echo gateway_biller_profile_escape($row['email']); ?> </td></tr>
      </tr>
                              
      </tr>
                                
                                
                                </tbody>
  </table> 
                                
                              </div>
                            </div>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                      </div></td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <!--<tfoot>-->
                <!--  <tr>-->
                <!--    <th>Developer</th>-->
                <!--    <th>Company Name</th>-->
                <!--    <th>Contact</th>-->
                <!--    <th>Email</th>-->
                <!--    <th>Action</th>-->
                <!--  </tr>-->
                <!--</tfoot>-->
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
          <?php } ?>
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
  <script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#developer_id', function(){
      var developer_id = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."setting/ajax_select_dev_details.php"; ?>',
        
        data: {developer_id : developer_id},
        dataType:"json",  
        success: function(data){
          $('#company_name').val(data['name']);       
          $('#address').val(data['address']);       
          $('#email').val(data['email']);       
          $('#contact_no').val(data['contactno']);
        },       
      });
    });
  });
</script>
<?php include('../footer.php'); ?>
