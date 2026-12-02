<?php
include('../header.php');
if(!isset($_SESSION['objLogin'])) { header('Location: '.WEB_URL.'logout.php'); die(); }

function tenancy_escape($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function tenancy_post($key) { return isset($_POST[$key]) ? trim($_POST[$key]) : ''; }
function tenancy_upload($key, $existing, $images_only) {
  if(!isset($_FILES[$key]) || $_FILES[$key]['error'] == UPLOAD_ERR_NO_FILE) return $existing;
  if($_FILES[$key]['error'] != UPLOAD_ERR_OK || $_FILES[$key]['size'] > 5242880) return false;
  $extension = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
  $allowed = $images_only ? array('jpg','jpeg','png','gif') : array('jpg','jpeg','png','gif','pdf','doc','docx');
  if(!in_array($extension, $allowed)) return false;
  $directory = ROOT_PATH.'/img/upload/tenancy_forms';
  if(!is_dir($directory)) mkdir($directory, 0755, true);
  $filename = 'tenancy_'.uniqid('', true).'.'.$extension;
  $filename = str_replace('.', '_', $filename);
  $filename = str_replace('_'.$extension, '.'.$extension, $filename);
  if(!move_uploaded_file($_FILES[$key]['tmp_name'], $directory.'/'.$filename)) return false;
  return $filename;
}

$checklist_id = isset($_GET['checklist_id']) ? (int)$_GET['checklist_id'] : (isset($_POST['checklist_id']) ? (int)$_POST['checklist_id'] : 0);
if($checklist_id <= 0) { header('Location: '.WEB_URL.'booking/checklist.php?srh_show_type=Deal&type=rental'); die(); }

$deal_query = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='".$checklist_id."' AND direct_lead=1 AND deal_type='rental'", $link);
$deal = mysql_fetch_array($deal_query);
if(!$deal) { die('Rental deal not found.'); }

// Rental deals are snapshots. Use the lead selected for the deal (the same
// record opened by booking/add_checklist.php?id={lead_id}) for party details,
// so later edits to the lead are reflected before the tenancy form is saved.
$lead = $deal;
if(!empty($deal['lead_id'])) {
  $lead_query = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='".(int)$deal['lead_id']."' LIMIT 1", $link);
  if($linked_lead = mysql_fetch_array($lead_query)) $lead = $linked_lead;
}

$history_query = mysql_query("SELECT * FROM tbl_checklist_history WHERE checklist_forin_id='".$checklist_id."' ORDER BY checlist_his_id DESC LIMIT 1", $link);
$history = mysql_fetch_array($history_query);
$unit = array(); $building = array(); $floor = array();
if($history && !empty($history['history_unit'])) {
  $unit_result = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".(int)$history['history_unit']."'", $link);
  $unit = mysql_fetch_array($unit_result);
}
if($history && !empty($history['histor_building'])) {
  $building_result = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid='".(int)$history['histor_building']."'", $link);
  $building = mysql_fetch_array($building_result);
}
if($history && !empty($history['history_floor'])) {
  $floor_result = mysql_query("SELECT bf.*, f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id WHERE bf.building_floor_id='".(int)$history['history_floor']."'", $link);
  $floor = mysql_fetch_array($floor_result);
}

$saved = array(); $saved_id = 0;
$saved_result = mysql_query("SELECT * FROM tbl_tenancy_form WHERE checklist_id='".$checklist_id."' LIMIT 1", $link);
if($saved_row = mysql_fetch_array($saved_result)) { $saved_id = (int)$saved_row['tenancy_form_id']; $saved = json_decode($saved_row['form_data'], true); if(!is_array($saved)) $saved = array(); }
$editing_closed = !empty($saved['editing_closed']);

$defaults = array(
  'form_number' => $saved_id ? (isset($saved['form_number']) ? $saved['form_number'] : '') : 'TF-'.date('Y').'-'.str_pad($checklist_id, 5, '0', STR_PAD_LEFT),
  'form_date' => date('Y-m-d'),
  'tenant_name' => $lead['checklist_name'], 'tenant_representative' => $lead['guest_name'],
  'tenant_nationality' => $lead['lead_nationality'], 'tenant_company_no' => '', 'tenant_vat_no' => '',
  'tenant_address' => $lead['lead_address'], 'tenant_phone' => $lead['checklist_contact_no'], 'tenant_email' => $lead['checklist__email'],
  'landlord_name' => 'PREMIER FACILITY MANAGEMENT CO., LTD', 'landlord_nationality' => 'CAMBODIA',
  'landlord_company_no' => '00049157', 'landlord_vat_no' => 'K005-902100405',
  'landlord_address' => '', 'landlord_phone' => '', 'landlord_email' => '',
  'property_name' => isset($building['name']) ? $building['name'] : '',
  'property_address' => isset($building['address']) ? $building['address'] : '',
  'floor_no' => isset($floor['floor_no']) ? $floor['floor_no'] : '',
  'unit_no' => isset($unit['unit_no']) ? $unit['unit_no'] : '',
  'gross_floor_area' => isset($unit['ssq']) ? $unit['ssq'] : '',
  'intended_use' => 'Office', 'other_use' => '',
  'lease_term_months' => '', 'lease_start_date' => '', 'lease_end_date' => '',
  'fitting_out_months' => '', 'fitting_out_start_date' => '', 'fitting_out_end_date' => '',
  'rent_amount' => '', 'rent_currency' => 'USD', 'rent_per_sqm' => '',
  'rental_payment_method' => '', 'deposit_months' => '', 'deposit_amount' => '',
  'bank_account_name' => '', 'bank_account_no' => '', 'bank_name' => '', 'bank_address' => '', 'swift_code' => '',
  'management_fee_basis' => '', 'management_fee_amount' => '', 'electricity_fee' => '', 'water_fee' => '',
  'car_parking_fee' => '', 'moto_parking_fee' => '', 'business_hours' => '', 'ac_system' => '', 'ac_operating_hours' => '', 'internet_service' => '',
  'additional_agreements' => '', 'landlord_signatory' => '', 'tenant_signatory' => '', 'landlord_signature_date' => date('Y-m-d'), 'tenant_signature_date' => date('Y-m-d'), 'landlord_witness' => '', 'tenant_witness' => '', 'remarks' => '',
  'leased_units_layout' => '', 'tenant_document' => '', 'photo_1' => '', 'photo_2' => ''
);
$form = array_merge($defaults, $saved);

if(isset($_POST['close_tenancy_editing'])) {
  if(!$saved_id) {
    $error = 'Generate the tenancy form before closing it for editing.';
  } elseif(!$editing_closed) {
    $saved['editing_closed'] = 1;
    $closed_data = mysql_real_escape_string(json_encode($saved), $link);
    $user_id = (int)$_SESSION['objLogin']['user_id'];
    if(mysql_query("UPDATE tbl_tenancy_form SET form_data='$closed_data', updated_by='$user_id', updated_date=NOW() WHERE tenancy_form_id='$saved_id'", $link)) {
      $editing_closed = true;
      $form = array_merge($defaults, $saved);
      $success = 'Editing has been closed permanently for this tenancy form.';
    } else {
      $error = mysql_error($link);
    }
  }
}

if(isset($_POST['save_tenancy_form'])) {
  if($editing_closed) {
    $error = 'This tenancy form is closed and can no longer be edited.';
  } else {
  foreach($defaults as $key => $default_value) { $form[$key] = tenancy_post($key); }
  $upload_fields = array('leased_units_layout'=>false, 'tenant_document'=>false, 'photo_1'=>true, 'photo_2'=>true);
  foreach($upload_fields as $key=>$images_only) {
    $uploaded = tenancy_upload($key, isset($saved[$key]) ? $saved[$key] : '', $images_only);
    if($uploaded === false) { $error = 'Invalid file or file size exceeds 5 MB for '.str_replace('_', ' ', $key).'.'; break; }
    $form[$key] = $uploaded;
  }
  if(!isset($error)) {
  $form_data = mysql_real_escape_string(json_encode($form), $link);
  $history_id = $history ? (int)$history['checlist_his_id'] : 0;
  $unit_id = $unit ? (int)$unit['uid'] : 0;
  $user_id = (int)$_SESSION['objLogin']['user_id'];
  if($saved_id) {
    $sql = "UPDATE tbl_tenancy_form SET history_id='$history_id', unit_id='$unit_id', form_number='".mysql_real_escape_string($form['form_number'], $link)."', form_data='$form_data', updated_by='$user_id', updated_date=NOW() WHERE tenancy_form_id='$saved_id'";
  } else {
    $sql = "INSERT INTO tbl_tenancy_form (checklist_id,history_id,unit_id,form_number,form_data,created_by,created_date,updated_by,updated_date) VALUES ('$checklist_id','$history_id','$unit_id','".mysql_real_escape_string($form['form_number'], $link)."','$form_data','$user_id',NOW(),'$user_id',NOW())";
  }
  if(mysql_query($sql, $link)) {
    if(!$saved_id) $saved_id = mysql_insert_id($link);

    // header.php has already started the common layout. If its output has
    // been flushed by the server, a Location header alone is discarded and
    // die() leaves the user on an otherwise blank layout shell.
    $preview_url = WEB_URL.'booking/tenancy_form_preview.php?id='.$saved_id;
    if(!headers_sent()) {
      header('Location: '.$preview_url, true, 303);
    }
    echo '<script>window.location.replace('.json_encode($preview_url).');</script>';
    echo '<noscript><meta http-equiv="refresh" content="0;url='.tenancy_escape($preview_url).'">';
    exit;
  }
  $error = mysql_error($link);
  }
  }
}
?>
<section class="content-header">
    <h1>Generate Tenancy Form</h1>
    <ol class="breadcrumb" style="right:50px;">
        <li><a href="<?php echo WEB_URL; ?>booking/checklist.php?srh_show_type=Deal&type=rental">Rental Deals</a></li>
        <li class="active">Tenancy Form</li>
    </ol>
</section>
<?php
function tenancy_field($key, $label, $form, $type) {
  $input_type = $type == 'date' ? 'date' : 'text';
  echo '<div class="col-lg-3 col-md-4"><div class="table-form-inp"><label for="'.$key.'">'.$label.' :</label><input type="'.$input_type.'" class="form-control" id="'.$key.'" name="'.$key.'" value="'.tenancy_escape($form[$key]).'"></div></div>';
}
function tenancy_textarea($key, $label, $form) {
  echo '<div class="col-lg-12"><div class="table-form-inp"><label for="'.$key.'">'.$label.' :</label><textarea class="form-control" id="'.$key.'" name="'.$key.'" rows="3">'.tenancy_escape($form[$key]).'</textarea></div></div>';
}
function tenancy_form_input($key, $form, $type = 'text') {
  return '<input type="'.$type.'" class="form-control" id="'.$key.'" name="'.$key.'" value="'.tenancy_escape($form[$key]).'">';
}
function tenancy_form_textarea($key, $form) {
  return '<textarea class="form-control" id="'.$key.'" name="'.$key.'" rows="3">'.tenancy_escape($form[$key]).'</textarea>';
}
function tenancy_form_label($chinese, $english) {
  return '<div class="gateway-tenancy-details-label">'.$chinese.'</div><div class="gateway-tenancy-english">('.$english.')</div>';
}
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>html/assets/css/tenancy-form.css?v=<?php echo filemtime(__DIR__.'/../html/assets/css/tenancy-form.css'); ?>">
<section class="content tenancy-field">
    <div class="box box-info">
        <form method="post" action="" enctype="multipart/form-data"><input type="hidden" name="checklist_id"
                value="<?php echo $checklist_id; ?>">
            <?php if($editing_closed) { ?><div class="alert alert-warning">Editing is permanently closed for this tenancy form. Use Preview to view the final document.</div><fieldset disabled><?php } ?>
            <div class="box-header">
                <h3 class="box-title">租赁意向书 TENANCY FORM</h3>
                <?php if(isset($error)) echo '<div class="alert alert-danger">'.tenancy_escape($error).'</div>'; ?>
            </div>
            <div class="box-body bdr-0 input-main bdr-table dt-none" style="border-radius:10px !important;">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">租赁意向书 TENANCY FORM</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <?php tenancy_field('form_date', '日期（Date）', $form, 'date'); tenancy_field('form_number', 'S/N', $form, 'text'); ?>
                        </div>
                    </div>
                </div>
                <div class="box box-primary tenancy-form-section">
                    <div class="box-header with-border">
                        <h3 class="box-title">一、意向方信息（Parties' Information）</h3>
                    </div>
                    <div class="box-body">
                        <div class="tenancy-section-title">一、意向方信息（Parties' Information）</div>
                        <table class="table gateway-tenancy-table tenancy-parties-table">
                            <thead><tr><th class="gateway-tenancy-item-column">项目（Item）</th><th class="gateway-tenancy-landlord-column">业主（Landlord）</th><th class="gateway-tenancy-tenant-column">租户（Tenant）</th></tr></thead>
                            <tbody>
                                <tr><td><?php echo tenancy_form_label('姓名 / 名称', 'Name'); ?></td><td><?php echo tenancy_form_input('landlord_name', $form); ?></td><td><?php echo tenancy_form_input('tenant_name', $form); ?><div class="tenancy-inline-field"><span>Rep:</span><?php echo tenancy_form_input('tenant_representative', $form); ?></div></td></tr>
                                <tr><td><?php echo tenancy_form_label('国籍', 'Nationality'); ?></td><td><?php echo tenancy_form_input('landlord_nationality', $form); ?></td><td><?php echo tenancy_form_input('tenant_nationality', $form); ?></td></tr>
                                <tr><td><?php echo tenancy_form_label('公司注册编号', 'Company Reg. No.'); ?></td><td><?php echo tenancy_form_input('landlord_company_no', $form); ?></td><td><?php echo tenancy_form_input('tenant_company_no', $form); ?></td></tr>
                                <tr><td><?php echo tenancy_form_label('税务注册编号', 'VAT TIN No.'); ?></td><td><?php echo tenancy_form_input('landlord_vat_no', $form); ?></td><td><?php echo tenancy_form_input('tenant_vat_no', $form); ?></td></tr>
                                <tr><td><?php echo tenancy_form_label('联系地址', 'Contact Address'); ?></td><td><?php echo tenancy_form_textarea('landlord_address', $form); ?></td><td><?php echo tenancy_form_textarea('tenant_address', $form); ?></td></tr>
                                <tr><td><?php echo tenancy_form_label('联系方式', 'Phone / Email'); ?></td><td><?php echo tenancy_form_input('landlord_phone', $form); ?><?php echo tenancy_form_input('landlord_email', $form); ?></td><td><?php echo tenancy_form_input('tenant_phone', $form); ?><?php echo tenancy_form_input('tenant_email', $form); ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">二、意向租赁物业信息（Intended Leased Premises Information）</h3>
                    </div>
                    <div class="box-body">
                        <div class="tenancy-section-title">二、意向租赁物业信息（Intended Leased Premises Information）</div>
                        <table class="table gateway-tenancy-table tenancy-details-table"><thead><tr><th class="gateway-tenancy-item-column">项目（Item）</th><th>详情（Details）</th></tr></thead><tbody>
                            <tr><td><?php echo tenancy_form_label('物业名称', 'Property Name'); ?></td><td><?php echo tenancy_form_input('property_name', $form); ?></td></tr>
                            <tr><td><?php echo tenancy_form_label('具体楼层及单元', 'Floor & Unit No.'); ?></td><td><div class="tenancy-inline-field"><input class="form-control" name="floor_no" value="<?php echo tenancy_escape($form['floor_no']); ?>"><span>F #</span><input class="form-control" name="unit_no" value="<?php echo tenancy_escape($form['unit_no']); ?>"></div></td></tr>
                            <tr><td><?php echo tenancy_form_label('地址', 'Address'); ?></td><td>The Gateway Office Tower, Russian Federation Boulevard (St.110), Phum 10, Sangkat Phsar Depo 3, Khan Toul Kork, Phnom Penh, Cambodia.<input type="hidden" name="property_address" value="The Gateway Office Tower, Russian Federation Boulevard (St.110), Phum 10, Sangkat Phsar Depo 3, Khan Toul Kork, Phnom Penh, Cambodia."></td></tr>
                            <tr><td><?php echo tenancy_form_label('建筑面积', 'Gross Floor Area'); ?></td><td><div>约 <span class="gross-cn-area">—</span> 平方米</div><div>Approx. <input class="form-control" id="gross_floor_area" name="gross_floor_area" value="<?php echo tenancy_escape($form['gross_floor_area']); ?>"> sqm</div></td></tr>
                            <tr><td><?php echo tenancy_form_label('用途', 'Intended Use'); ?></td><td><label><input type="radio" name="intended_use" value="Office" <?php echo $form['intended_use'] !== 'Other' ? 'checked' : ''; ?>> 办公（Office）</label><br><label><input type="radio" name="intended_use" value="Other" <?php echo $form['intended_use'] === 'Other' ? 'checked' : ''; ?>> 其他（Other： <input class="form-control" id="other_use" name="other_use" value="<?php echo tenancy_escape($form['other_use']); ?>"> ）</label><br>（需符合建筑监管要求）</td></tr>
                        </tbody></table>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">三、租赁核心条款意向（Intended Core Lease Terms）</h3>
                    </div>
                    <div class="box-body">
                        <div class="tenancy-section-title">三、租赁核心条款意向（Intended Core Lease Terms）</div>
                        <table class="table gateway-tenancy-table tenancy-details-table"><thead><tr><th class="gateway-tenancy-item-column">项目（Item）</th><th>详情（Details）</th></tr></thead><tbody>
                            <tr><td><?php echo tenancy_form_label('租赁期限', 'Lease Term'); ?></td><td><div class="tenancy-lease-term"><div class="tenancy-lease-chinese"><input class="form-control lease-months" name="lease_term_months" id="lease_term_months" readonly value="<?php echo tenancy_escape($form['lease_term_months']); ?>"> 个月，自 <span class="lease-cn-start">—</span> 起 至 <span class="lease-cn-end">—</span> 止</div><div class="tenancy-lease-english"><span class="lease-months-text">—</span> months, From <input type="date" class="form-control lease-date" name="lease_start_date" id="lease_start_date" value="<?php echo tenancy_escape($form['lease_start_date']); ?>"> to <input type="date" class="form-control lease-date" name="lease_end_date" id="lease_end_date" value="<?php echo tenancy_escape($form['lease_end_date']); ?>"></div></div></td></tr>
                            <tr><td><?php echo tenancy_form_label('免租装修期', 'Free Fitting-out Period'); ?></td><td><div class="tenancy-lease-term"><div class="tenancy-lease-chinese"><input class="form-control fitting-months" name="fitting_out_months" id="fitting_out_months" readonly value="<?php echo tenancy_escape($form['fitting_out_months']); ?>"> 个月，自 <span class="fitting-cn-start">—</span> 起 至 <span class="fitting-cn-end">—</span> 止</div><div class="tenancy-lease-english"><span class="fitting-months-text">—</span> month(s), From <input type="date" class="form-control fitting-date" name="fitting_out_start_date" id="fitting_out_start_date" value="<?php echo tenancy_escape($form['fitting_out_start_date']); ?>"> to <input type="date" class="form-control fitting-date" name="fitting_out_end_date" id="fitting_out_end_date" value="<?php echo tenancy_escape($form['fitting_out_end_date']); ?>"></div></div></td></tr>
                            <tr><td><?php echo tenancy_form_label('租金标准', 'Rental Standard'); ?></td><td><div class="tenancy-lease-term"><div>每月 <input type="number" min="0" step="0.01" class="form-control rent-amount" name="rent_amount" id="rent_amount" value="<?php echo tenancy_escape($form['rent_amount']); ?>"> 美元</div><div>(USD <span class="rent-monthly-text">—</span>/month) ($<span class="rent-sqm-text">—</span>/sqm)</div><input type="hidden" name="rent_per_sqm" id="rent_per_sqm" value="<?php echo tenancy_escape($form['rent_per_sqm']); ?>"></div></td></tr>
                            <tr><td><?php echo tenancy_form_label('租金支付方式', 'Rental Payment Method'); ?></td><td>每季度首月前 5 个工作日内支付（To be paid within the first 5 working days of the first month of each quarter.）<input type="hidden" name="rental_payment_method" value="<?php echo tenancy_escape($form['rental_payment_method']); ?>"></td></tr>
                            <tr><td><?php echo tenancy_form_label('保证金', 'Security Deposit'); ?></td><td><div>相当于 <input type="number" min="0" class="form-control" id="deposit_months" name="deposit_months" value="<?php echo tenancy_escape($form['deposit_months']); ?>"> 个月租金，即 <span class="deposit-cn-amount">—</span> 美元</div><div>Equivalent to <span class="deposit-months-text">—</span> months' rent, USD <span class="deposit-en-amount">—</span></div><input type="hidden" id="deposit_amount" name="deposit_amount" value="<?php echo tenancy_escape($form['deposit_amount']); ?>"></td></tr>
                            <tr><td><?php echo tenancy_form_label('银行账户信息', 'Bank Account Details'); ?></td><td><div class="tenancy-bank-lines">账户名称（Account Name）：<input class="form-control" name="bank_account_name" value="<?php echo tenancy_escape($form['bank_account_name']); ?>"><br>账号（Account No.）：<input class="form-control" name="bank_account_no" value="<?php echo tenancy_escape($form['bank_account_no']); ?>"><br>银行名称（Bank Name）：<input class="form-control" name="bank_name" value="<?php echo tenancy_escape($form['bank_name']); ?>"><br>银行地址（Bank Address）：<input class="form-control" name="bank_address" value="<?php echo tenancy_escape($form['bank_address']); ?>"><br>Swift 代码（Swift Code）：<input class="form-control" name="swift_code" value="<?php echo tenancy_escape($form['swift_code']); ?>"></div></td></tr>
                        </tbody></table>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">四、物业其他信息（Other Information）</h3>
                    </div>
                    <div class="box-body">
                        <div class="tenancy-section-title">四、物业其他信息（Other Information）</div>
                        <table class="table gateway-tenancy-table tenancy-details-table"><thead><tr><th class="gateway-tenancy-item-column">项目（Item）</th><th>详情（Details）</th></tr></thead><tbody>
                            <tr><td><?php echo tenancy_form_label('物业费', 'Management Fee'); ?></td><td><select class="form-control" name="management_fee_basis" style="display:inline-block;width:140px"><option>Inclusive</option><option>Exclusive</option></select> 物业费 <input class="form-control" name="management_fee_amount" value="<?php echo tenancy_escape($form['management_fee_amount']); ?>" style="display:inline-block;width:90px"> 美元/平米<br>Management Fee $<span class="management-fee-text">—</span>/sqm</td></tr>
                            <tr><td><?php echo tenancy_form_label('电费', 'Electricity Fee'); ?></td><td><input class="form-control" name="electricity_fee" value="<?php echo tenancy_escape($form['electricity_fee']); ?>"> USD/kwh</td></tr>
                            <tr><td><?php echo tenancy_form_label('水费', 'Water Fee'); ?></td><td>免费 Free of Charge<input type="hidden" name="water_fee" value="Free of Charge"></td></tr>
                            <tr><td><?php echo tenancy_form_label('汽车停车位收费标准', 'Car Parking Fee'); ?></td><td>来访者 每小时收费:1000 瑞尔<br>Visitor : 1000 Riel/hour<br>月租（12 小时制）：40 美元/月<br>Pay Monthly (12hrs/day): 40 USD/month<br>月租（24 小时制）：70 美元/月<br>Pay Monthly (24hrs/day): 70 USD/month<input type="hidden" name="car_parking_fee" value="Visitor 1000 Riel/hour; 12hrs 40 USD/month; 24hrs 70 USD/month"></td></tr>
                            <tr><td><?php echo tenancy_form_label('摩托车停车位收费标准', 'Moto Parking Fee'); ?></td><td>来访者 每次收费:1000 瑞尔<br>Visitor : 1000 Riel/entry<br>月租（24 小时制）：8 美元/月<br>Pay Monthly (24hrs/day): 8 USD/month<input type="hidden" name="moto_parking_fee" value="Visitor 1000 Riel/entry; 24hrs 8 USD/month"></td></tr>
                            <tr><td><?php echo tenancy_form_label('办公室营业时间', 'Business Hours'); ?></td><td>无限制 No restriction<input type="hidden" name="business_hours" value="No restriction"></td></tr>
                            <tr><td><?php echo tenancy_form_label('办公室空调', 'A/C System'); ?></td><td>大金多联机系统，室内风机已备齐<br>Daikin Multi-split System, Fan coil unit provided in the office unit<input type="hidden" name="ac_system" value="Daikin Multi-split System, Fan coil unit provided in the office unit"></td></tr>
                            <tr><td><?php echo tenancy_form_label('办公室空调使用时间', 'A/C Operating Hours'); ?></td><td>无限制，承租方自行控制<br>No restriction, controlled by tenant<input type="hidden" name="ac_operating_hours" value="No restriction, controlled by tenant"></td></tr>
                            <tr><td><?php echo tenancy_form_label('网络供应', 'Internet Service'); ?></td><td>由网络供应商提供<br>By Internet Service Provider<input type="hidden" name="internet_service" value="By Internet Service Provider"></td></tr>
                        </tbody></table>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">五、其他约定意向（Other Intended Agreements）</h3>
                    </div>
                    <div class="box-body">
                        <div class="gateway-tenancy-numbered-item item-span">1. 租户承诺按约定用途使用物业，遵守相关法律法规及物业管理规定（The Tenant
                            undertakes to use the premises for the intended purpose and comply with relevant laws,
                            regulations and property management rules）。</div>
                        <div class="gateway-tenancy-numbered-item item-span">2. 业主承诺租赁期内保障租户对物业的平静享用权（The Landlord
                            undertakes to ensure the Tenant's quiet enjoyment of the premises during the lease term）。
                        </div>
                        <div class="gateway-tenancy-numbered-item item-span">3. 租户如违约将导致押金被没收，业主如违约将必须将押金退还（If the
                            tenant defaults, the security deposit will be forfeited; if the landlord defaults, the
                            security deposit must be returned）。</div>
                        <div class="gateway-tenancy-numbered-item item-span">4. 双方同意后续正式租赁协议将基于本意向书核心条款及相关法律规定制定（Both
                            parties agree that the subsequent formal tenancy agreement shall be formulated based on the
                            core terms of this intent letter and relevant legal provisions）。</div>
                        <div class="gateway-tenancy-numbered-item item-span">5. 本意向书自双方签字盖章之日起生效，有效期为 14
                            天，逾期未支付押金则本意向书自动失效（This intent letter shall take effect upon signature and seal by both
                            parties, with a validity period of 14 days. If no security deposit being placed within the
                            period, this intent letter shall automatically become invalid）。</div>
                        <div class="gateway-tenancy-numbered-item item-span">6. 本意向书为双方初步合意，具体权利义务以正式租赁协议为准（This intent
                            letter is a preliminary agreement between both parties, and the specific rights and
                            obligations shall be subject to the formal tenancy agreement）。</div>
                        <div class="row">
                            <?php tenancy_textarea('additional_agreements', '补充约定（Additional Intended Agreements）', $form); ?>
                        </div>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">六、签署确认（Signature Confirmation）</h3>
                    </div>
                    <div class="box-body">
                        <table class="table table-bordered gateway-tenancy-table-cs">
                            <thead>
                                <tr>
                                    <th style="width:50%;">业主（Landlord）</th>
                                    <th style="width:50%;">租户（Tenant）</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><label>签字（Signature）：</label><input class="form-control"
                                            name="landlord_signatory"
                                            value="<?php echo tenancy_escape($form['landlord_signatory']); ?>"></td>
                                    <td><label>签字（Signature）：</label><input class="form-control" name="tenant_signatory"
                                            value="<?php echo tenancy_escape($form['tenant_signatory']); ?>"></td>
                                </tr>
                                <tr>
                                    <td><label>日期（Date）：</label><input type="date" class="form-control"
                                            name="landlord_signature_date"
                                            value="<?php echo tenancy_escape(isset($form['landlord_signature_date']) ? $form['landlord_signature_date'] : $form['form_date']); ?>">
                                    </td>
                                    <td><label>日期（Date）：</label><input type="date" class="form-control"
                                            name="tenant_signature_date"
                                            value="<?php echo tenancy_escape(isset($form['tenant_signature_date']) ? $form['tenant_signature_date'] : $form['form_date']); ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td><label>见证人（Witness）：</label><input class="form-control" name="landlord_witness"
                                            value="<?php echo tenancy_escape($form['landlord_witness']); ?>"></td>
                                    <td><label>见证人（Witness）：</label><input class="form-control" name="tenant_witness"
                                            value="<?php echo tenancy_escape($form['tenant_witness']); ?>"></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="gateway-tenancy-remarks">
                            <div class="gateway-tenancy-remarks-title">备注（Remarks）</div>
                            <div class="gateway-tenancy-remark-item item-span"><span class="count">1.</span>
                                本意向书一式两份，甲乙双方各执一份，具有同等法律效力<br><span class="gateway-tenancy-english">（This intent letter
                                    is made in duplicate, with each party holding one copy, having the same legal
                                    effect）。</span></div>
                            <div class="gateway-tenancy-remark-item item-span"><span class="count">2.</span>
                                未尽事宜，双方可另行协商并签署补充条款<br><span class="gateway-tenancy-english">（Matters not covered herein
                                    may be negotiated separately by both parties and supplemented by signed
                                    addendums）。</span></div>
                        </div>
                        <div class="row">
                            <?php tenancy_textarea('remarks', '其他备注（Other Remarks）', $form); ?>
                        </div>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">租赁单位 Leased Units / Tenant Document</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="table-form-inp"><label>租赁单位 Leased Units：</label><input type="file"
                                        class="form-control" name="leased_units_layout"
                                        accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx"><small>Insert layout plan. JPG,
                                        PNG, GIF, PDF, DOC or DOCX; maximum 5 MB.</small></div>
                            </div>
                            <div class="col-lg-6">
                                <div class="table-form-inp"><label>Tenant Document：</label><input type="file"
                                        class="form-control" name="tenant_document"
                                        accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx"><small>Insert tenant registration
                                        details. JPG, PNG, GIF, PDF, DOC or DOCX; maximum 5 MB.</small></div>
                            </div>
                            <div class="col-lg-6">
                                <div class="table-form-inp"><label>Pic 1：</label><input type="file" class="form-control"
                                        name="photo_1" accept="image/jpeg,image/png,image/gif"><small>JPG, PNG or GIF;
                                        maximum 5 MB.</small></div>
                            </div>
                            <div class="col-lg-6">
                                <div class="table-form-inp"><label>Pic 2：</label><input type="file" class="form-control"
                                        name="photo_2" accept="image/jpeg,image/png,image/gif"><small>JPG, PNG or GIF;
                                        maximum 5 MB.</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if($editing_closed) { ?></fieldset><?php } ?>
            <div class="box-footer-btns">
                <?php if(!$editing_closed) { ?><button type="submit" name="save_tenancy_form" class="">Generate
                    &amp; Preview</button><?php } ?>
                <?php if($saved_id) { ?><a class="btn btn-default" target="_blank"
                    href="<?php echo WEB_URL; ?>booking/tenancy_form_preview.php?id=<?php echo $saved_id; ?>">Preview
                    Current Form</a>
                <?php } ?>
                <?php if($saved_id && !$editing_closed) { ?><button type="submit" name="close_tenancy_editing" class="btn btn-danger" onclick="return confirm('Close editing permanently? This form cannot be edited again after confirmation.');">Close Editing</button><?php } ?>
            </div>
        </form>
    </div>
</section>
<script>
(function(){var start=document.getElementById('lease_start_date'),end=document.getElementById('lease_end_date'),months=document.getElementById('lease_term_months');function update(){if(!start||!end||!start.value||!end.value)return;var a=new Date(start.value+'T00:00:00'),b=new Date(end.value+'T00:00:00');if(b<a){end.setCustomValidity('End date must be after start date');return;}end.setCustomValidity('');var m=(b.getFullYear()-a.getFullYear())*12+b.getMonth()-a.getMonth()-(b.getDate()<a.getDate()?1:0);m=Math.max(0,m);months.value=m;document.querySelectorAll('.lease-months-text').forEach(function(x){x.textContent=m;});document.querySelectorAll('.lease-cn-start').forEach(function(x){x.innerHTML=a.getFullYear()+' &#x5E74; '+(a.getMonth()+1)+' &#x6708; '+a.getDate()+' &#x65E5;';});document.querySelectorAll('.lease-cn-end').forEach(function(x){x.innerHTML=b.getFullYear()+' &#x5E74; '+(b.getMonth()+1)+' &#x6708; '+b.getDate()+' &#x65E5;';});}if(start&&end){start.addEventListener('change',update);end.addEventListener('change',update);update();}})();
</script>
<script>
(function(){var s=document.getElementById('fitting_out_start_date'),e=document.getElementById('fitting_out_end_date'),m=document.getElementById('fitting_out_months');function u(){if(!s.value||!e.value)return;var a=new Date(s.value+'T00:00:00'),b=new Date(e.value+'T00:00:00');if(b<a){e.setCustomValidity('End date must be after start date');return;}e.setCustomValidity('');var n=Math.max(0,(b.getFullYear()-a.getFullYear())*12+b.getMonth()-a.getMonth()-(b.getDate()<a.getDate()?1:0));m.value=n;document.querySelector('.fitting-months-text').textContent=n;document.querySelector('.fitting-cn-start').innerHTML=a.getFullYear()+' &#x5E74; '+(a.getMonth()+1)+' &#x6708; '+a.getDate()+' &#x65E5;';document.querySelector('.fitting-cn-end').innerHTML=b.getFullYear()+' &#x5E74; '+(b.getMonth()+1)+' &#x6708; '+b.getDate()+' &#x65E5;';}s.addEventListener('change',u);e.addEventListener('change',u);u();})();
</script>
<script>
(function(){var months=document.getElementById('deposit_months'),rent=document.getElementById('rent_amount'),amount=document.getElementById('deposit_amount');function u(){var m=parseFloat(months.value)||0,r=parseFloat(rent.value)||0,total=m*r;document.querySelector('.deposit-months-text').textContent=m;document.querySelector('.deposit-cn-amount').textContent=total.toFixed(2);document.querySelector('.deposit-en-amount').textContent=total.toFixed(2);amount.value=total.toFixed(2);}months.addEventListener('input',u);rent.addEventListener('input',u);u();})();
</script>
<style>.tenancy-bank-lines .form-control{display:inline-block;width:62%;margin:4px 0}.tenancy-bank-lines{line-height:2.1}</style>
<script>
(function(){var area=document.getElementById('gross_floor_area'),other=document.getElementById('other_use');function u(){document.querySelectorAll('.gross-cn-area').forEach(function(x){x.textContent=area.value||'—';});other.disabled=document.querySelector('input[name="intended_use"]:checked').value!=='Other';}if(area){area.addEventListener('input',u);document.querySelectorAll('input[name="intended_use"]').forEach(function(x){x.addEventListener('change',u);});u();}})();
</script>
<script>
(function(){var rent=document.getElementById('rent_amount'),area=document.getElementById('gross_floor_area'),per=document.getElementById('rent_per_sqm');function u(){var amount=parseFloat(rent.value)||0,sqm=parseFloat(area.value)||0,rate=sqm>0?amount/sqm:0;document.querySelector('.rent-monthly-text').textContent=amount.toFixed(2);document.querySelector('.rent-sqm-text').textContent=sqm>0?rate.toFixed(2):'—';per.value=sqm>0?rate.toFixed(4):'';}rent.addEventListener('input',u);if(area)area.addEventListener('input',u);u();})();
</script>
<?php include('../footer.php'); ?>
<script>
$(function(){ function fmt(d){return d.getDate()+'.'+(d.getMonth()+1)+'.'+d.getFullYear();} function updateLease(){var s=$('#lease_start_date').val(),e=$('#lease_end_date').val();if(!s||!e)return;var a=new Date(s+'T00:00:00'),b=new Date(e+'T00:00:00');if(b<a){alert('Lease end date must be after the start date.');$('#lease_end_date').val('');return;}var m=(b.getFullYear()-a.getFullYear())*12+b.getMonth()-a.getMonth();if(b.getDate()<a.getDate())m--;m=Math.max(0,m);$('#lease_term_months').val(m);$('.lease-months-text').text(m);$('.lease-cn-start').text(a.getFullYear()+' 年 '+(a.getMonth()+1)+' 月 '+a.getDate()+' 日');$('.lease-cn-end').text(b.getFullYear()+' 年 '+(b.getMonth()+1)+' 月 '+b.getDate()+' 日');} $('#lease_start_date,#lease_end_date').on('change',updateLease);updateLease(); });
</script>
