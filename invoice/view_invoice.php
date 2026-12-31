<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
require_once __DIR__.'/../contract/grouped_invoice_helpers.php';
include_once('biller_template_resolver.php');
require_once __DIR__.'/invoice_vat_helpers.php';
require_once __DIR__.'/biller_document_fields.php';
require_once __DIR__.'/document_access.php';
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// Preview button of the invoice forms: show the posted form values as an invoice; nothing is saved.
$gw_form_preview = isset($_GET['form_preview']) && $_SERVER['REQUEST_METHOD'] === 'POST';
$gw_form_lines = array();
if ($gw_form_preview) {
    require_once __DIR__.'/form_preview_helpers.php';
    $_GET['id'] = isset($_POST['invoice_id']) && is_scalar($_POST['invoice_id']) ? (int)$_POST['invoice_id'] : 0;
}
$gw_view_permission = !$gw_form_preview ? 'list' : (gw_num($_GET['id']) > 0 ? 'edit' : 'add');
if (!gateway_document_has_permission(gateway_document_module_privileges('Invoice', $link), $gw_view_permission)) {
    http_response_code(403);
    exit('Invoice access denied.');
}
if ($gw_form_preview) { /* shown inside the forms' preview popup: the invoice sheet only */ ?>
<style>
body { background: #f1f5f9 !important; }
.main-header, .main-sidebar, .left-side, .main-footer, .control-sidebar, #gw-bottom-nav,
#gw-progress, #gw-backdrop, #gw-loader, #gw-busy-toast { display: none !important; }
html body .wrapper, html body .content-wrapper { min-height: 0 !important; margin: 0 !important; padding: 0 !important; background: #f1f5f9 !important; }
.gw-invoice-stage { min-height: 0 !important; padding: 22px !important; }
.gw-invoice-stage .gw-invoice-page { border-radius: 4px; box-shadow: 0 1px 3px rgba(15, 23, 42, .12), 0 8px 24px rgba(15, 23, 42, .1); }
</style>
<?php }
$document_complex_scope = gateway_document_complex_scope('b.bldid');
$document_creator_scope = gateway_document_creator_scope('i', isset($role_qu) ? $role_qu : array());
$document_active_scope = (int)$_SESSION['login_type'] === 5 ? '1=1' : 'COALESCE(i.is_delete,0)<>1';
$form_url = WEB_URL . "invoice/add_invoice.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$lead_id = 0;
$invoice_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = (int)$_GET['lead_id'];
}

$invoice_id='';
$invoice_contact_no='';
$invoice_date='';
$invoice_due_date='';
$invoice_payment_period='';
$invoice_vat='';
$invoice_developer='';
$invoice_customer_name='';
$invoice_customer_address='';
$invoice_customer_contact='';
$invoice_customer_company_name='';
$invoice_customer_company_no='';
$invoice_customer_vat_tin='';
$invoice_complex='';
$invoice_sub_division='';
$invoice_unit='';
$invoice_owner='';
$invoice_sale_type='';
$invoice_billing_period_start='';
$invoice_billing_period_end='';
$invoice_sub_total='';
$rows_biller = array();
$invoice_tax='';
$invoice_net_total='';
$invoice_tax_percentage='';
$invoice_payment_method='';
$invoice_notes='';
$status='';


$biller_company_name = '';
$sub_division = '';
$unit_name = '';
$history_type = '';

if (isset($_GET['id'])) {
  $requested_invoice_id = is_scalar($_GET['id']) ? (int)$_GET['id'] : 0;
  $resulting = gw_num($requested_invoice_id) > 0 ? mysql_query("SELECT i.*, b.ownername AS gateway_document_developer FROM invoice i
      LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
      LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
      WHERE i.invoice_id=$requested_invoice_id AND ($document_complex_scope)
        AND ($document_creator_scope) AND ($document_active_scope) LIMIT 1", $link) : false;
  $rowcheck = $resulting ? mysql_fetch_assoc($resulting) : false;
  if ($gw_form_preview && ($rowcheck || $requested_invoice_id === 0)) {
      try {
          if ($rowcheck) $rowcheck['gw_issued_date'] = $rowcheck['invoice_date'];
          list($rowcheck, $gw_form_lines) = $rowcheck ? gateway_invoice_form_edit($rowcheck, $_POST, $link)
              : gateway_invoice_form_new($_POST, $document_complex_scope, $link);
      } catch (Exception $error) {
          http_response_code($error instanceof InvalidArgumentException ? 422 : 500);
          echo '<section class="content gw-invoice-stage"><p class="alert alert-warning">'.gw_htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8')
              .' Close this preview and complete the form.</p></section>';
          include('../footer.php');
          return;
      }
  }
  if (!$rowcheck) {
      http_response_code(404);
      echo '<section class="content"><p class="alert alert-warning">Invoice not found.</p></section>';
      include('../footer.php');
      return;
  }

  $invoice_id=$rowcheck['invoice_id'];
  $invoice_no=$rowcheck['invoice_no'];
  $lead_id=$rowcheck['lead_id'];
  $deal_id=$rowcheck['deal_id'];
  $invoice_ref_no=$rowcheck['invoice_ref_no'];
  $invoice_date=$rowcheck['invoice_date'];
  $invoice_due_date=$rowcheck['invoice_due_date'];
  $invoice_contact_no=$rowcheck['invoice_contact_no'];
  $invoice_vat=$rowcheck['invoice_vat'];
  $invoice_developer=$rowcheck['invoice_developer'];
  $invoice_customer_name=$rowcheck['invoice_customer_name'];
  $invoice_customer_company_name='';
  $invoice_customer_address=$rowcheck['invoice_customer_address'];
  $invoice_customer_contact=$rowcheck['invoice_customer_contact'];
  $invoice_complex=$rowcheck['invoice_complex'];
  $invoice_sub_division=$rowcheck['invoice_sub_division'];
  $invoice_unit=$rowcheck['invoice_unit'];
  $saved_invoice_unit = (int)$invoice_unit;
  $invoice_owner=$rowcheck['invoice_owner'];
  $invoice_sale_type=$rowcheck['invoice_sale_type'];
  $invoice_billing_period_start=$rowcheck['invoice_billing_period_start'];
  $invoice_billing_period_end=$rowcheck['invoice_billing_period_end'];
  $invoice_sub_total=$rowcheck['invoice_sub_total'];
  $invoice_tax=$rowcheck['invoice_tax'];
  $invoice_net_total=$rowcheck['invoice_net_total'];
  $invoice_tax_percentage=$rowcheck['invoice_tax_percentage'];
  $invoice_payment_method=$rowcheck['invoice_payment_method'];
  $invoice_notes=$rowcheck['invoice_notes'];
  $invoice_captured_rate=isset($rowcheck['invoice_exchange_rate']) ? $rowcheck['invoice_exchange_rate'] : null;
  $status=$rowcheck['status'];

    $issue=DateTime::createFromFormat('!Y-m-d',$invoice_date);
    $due=DateTime::createFromFormat('!Y-m-d',$invoice_due_date);
    $invoice_payment_period=$issue && $due ? $issue->diff($due)->format('%r%a') : '';

    $form_url = WEB_URL . "invoice/add_invoice.php?id=".$requested_invoice_id;

    // Resolve the parent booking in the same order as the receipt view.
    $invoice_booking = gateway_document_booking($lead_id, $deal_id, $link);
    $invoice_booking_id = $invoice_booking ? (int)$invoice_booking['checlist_his_id'] : 0;
    $deal_filter = 'tbl_checklist_history.checlist_his_id=' . $invoice_booking_id;
    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,
        tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division,
        tbl_contract.available_credit_limit, parent.lead_company_name AS parent_lead_company_name,
        parent.checklist_contact_no AS parent_checklist_contact_no, parent.checklist__email AS parent_checklist_email,
        parent.lead_address AS parent_lead_address, parent.lead_city AS parent_lead_city,
        parent.lead_state AS parent_lead_state, parent.lead_country AS parent_lead_country
        FROM tbl_checklist_history
        LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid
        LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id
        LEFT JOIN tbl_call_checklist parent ON tbl_call_checklist.direct_lead=1
            AND parent.call_checklist_id=tbl_call_checklist.lead_id AND COALESCE(parent.is_delete,0)<>1
        LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id WHERE $deal_filter ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $invoice_ref_no = '';
    $available_credit_limit = 0.00;

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $invoice_ref_no = $row_deal['checklist_lead_id'];
        if (gw_trim((string)$invoice_customer_name) === '') {
            $invoice_customer_name = gw_trim($row_deal['checklist_salutation'].' '.$row_deal['checklist_name']);
        }
        $invoice_customer_company_name = gw_trim((string)$row_deal['lead_company_name']);
        if ($invoice_customer_company_name === '') {
            $invoice_customer_company_name = gw_trim((string)$row_deal['parent_lead_company_name']);
        }

        $linked_address = invoice_view_customer_address($row_deal);
        if ($linked_address !== '') {
            $invoice_customer_address = $linked_address;
        } elseif (gw_trim((string)$invoice_customer_address) === '') {
            $invoice_customer_address = invoice_view_customer_address($row_deal, 'parent_');
        }

        $linked_phone = gw_trim((string)$row_deal['checklist_contact_no']);
        if ($linked_phone !== '') {
            $invoice_customer_contact = $linked_phone;
        } elseif (gw_trim((string)$invoice_customer_contact) === '') {
            $invoice_customer_contact = gw_trim((string)$row_deal['parent_checklist_contact_no']);
        }
        $invoice_complex = $row_deal['histor_building'];
        $invoice_sub_division = $row_deal['history_floor'];
        $invoice_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];

        $available_credit_limit = $row_deal['available_credit_limit'];
    }

    // A unit's current tenant must not replace the customer on a linked invoice.
    if(!$row_deal && gw_trim((string)$invoice_customer_name)==='' && $invoice_unit) {
      $tenant_profile_result = @mysql_query("SELECT bp.* FROM tbl_add_unit u INNER JOIN biller_profiles bp ON bp.biller_profile_id=COALESCE(NULLIF(u.tenant_biller_profile_id, 0), u.biller_profile_id) WHERE u.uid='".(int)$invoice_unit."' AND bp.party_type='Tenant' LIMIT 1", $link);
      if($tenant_profile = @mysql_fetch_array($tenant_profile_result)) {
        $invoice_customer_name = !empty($tenant_profile['full_name']) ? $tenant_profile['full_name'] : $tenant_profile['company_name'];
        $invoice_customer_company_name = $tenant_profile['company_name'];
        $invoice_customer_address = $tenant_profile['address'];
        $invoice_customer_contact = !empty($tenant_profile['phone_no']) ? $tenant_profile['phone_no'] : $tenant_profile['contact_no'];
        $invoice_customer_company_no = $tenant_profile['company_reg_no'];
        $invoice_customer_vat_tin = $tenant_profile['vat_tin_no'];
      }
    }

    if (gw_num($saved_invoice_unit) > 0) {
        $invoice_unit = $saved_invoice_unit;
        $unit_name = $sub_division = '';
        $unit_result = mysql_query("SELECT u.unit_no,f.floor_no
            FROM tbl_add_unit u
            LEFT JOIN tbl_add_building_info b ON b.bldid=u.building_id
            LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=u.building_floor_id
            LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
            WHERE u.uid=$saved_invoice_unit AND ($document_complex_scope) LIMIT 1", $link);
        if ($unit_result && ($document_unit = mysql_fetch_assoc($unit_result))) {
            $unit_name = gw_trim((string)$document_unit['unit_no']);
            $sub_division = gw_trim((string)$document_unit['floor_no']);
        }
    }

    $biller_transaction = !empty($invoice_sale_type) ? $invoice_sale_type : (isset($rowcheck['type']) ? $rowcheck['type'] : '');
    $rows_biller = gateway_document_biller($invoice_developer, $invoice_unit, $biller_transaction,
        $rowcheck['gateway_document_developer'], $link, $invoice_booking ? $invoice_booking['history_type'] : '');
    // Template chosen for this auto invoice (empty = the biller's default).
    $rows_biller = gateway_biller_with_invoice_template($rows_biller, isset($rowcheck['invoice_template']) ? $rowcheck['invoice_template'] : '');
    // All Templates preview: show this invoice with another biller profile's template (display only).
    require_once __DIR__.'/../templates/template_helpers.php';
    if ($gw_preview_biller = gateway_template_preview_biller($link)) $rows_biller = $gw_preview_biller;
    if($rows_biller) {
        $biller_company_name = gateway_biller_document_name($rows_biller);
    }
} else {
    $res_n_code = mysql_query("SELECT i.invoice_no FROM invoice i
        LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(u.building_id,0),NULLIF(i.invoice_complex,0))
        WHERE ($document_complex_scope) AND ($document_creator_scope) AND ($document_active_scope)
        ORDER BY i.invoice_id DESC LIMIT 1", $link);
    $n_code = $res_n_code ? mysql_fetch_assoc($res_n_code) : false;
    if($n_code) {
        $max = $n_code['invoice_no'];
        $max_id = "00001";
        $max_st = "INV";
        if(($max)) {
            $max_no = gw_substr($max, 3);
            $increment = (int)$max_no + 1;
            $invoice_no = $max_st.sprintf("%05d", $increment);
        } else {
            $invoice_no = $max_st.$max_id;
        }
    } else {
        $invoice_no = "INV00001";
    }

    $preview_scope = gateway_document_complex_scope('tbl_add_building_info.bldid');
    // The preview lead has no actor type to pair with its legacy user_id.
    $preview_creator_scope = gateway_document_requires_creator_scope(isset($role_qu) ? $role_qu : array()) ? '1=0' : '1=1';
    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND ($preview_scope) AND ($preview_creator_scope) AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    // echo "SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1";die();
    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $invoice_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $invoice_ref_no = $row_deal['checklist_lead_id'];
        $invoice_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $linked_address = gw_trim(gw_implode(', ', gw_array_filter(array($row_deal['lead_address'], $row_deal['lead_city'], $row_deal['lead_state'], $row_deal['lead_country']))));
        if ($linked_address !== '') { $invoice_customer_address = $linked_address; }
        if (gw_trim((string)$row_deal['checklist_contact_no']) !== '') { $invoice_customer_contact = $row_deal['checklist_contact_no']; }
        $invoice_complex = $row_deal['histor_building'];
        $invoice_sub_division = $row_deal['history_floor'];
        $invoice_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];
    }
}

    $inv_itm_types = array('Utility','Payment'); 
    $iit_data='<option value="">Select Type</option>';
    foreach($inv_itm_types as $iit) {
        $iit_data.= '<option value="'.$iit.'"> '.$iit.' </option>';
    }

    $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
    // echo "SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1";die();
    $vat_dets = mysql_fetch_array($res_vat_dets);
    $tax_id = 0;
    $tax_rate = 0;

    if($vat_dets) {
        $tax_id = $vat_dets['tax_id'];
        $tax_rate = $vat_dets['vat'];
    }

    $usd_to_khr_rate = isset($invoice_captured_rate) ? (float)$invoice_captured_rate : 0;
    $rate_result = gw_num($usd_to_khr_rate)>0 ? false : @mysql_query("SELECT exchange_rate FROM currency_exchange_rates WHERE from_currency='USD' AND to_currency='KHR' LIMIT 1", $link);
    if($rate_result && ($rate_row = mysql_fetch_array($rate_result))) $usd_to_khr_rate = (float)$rate_row['exchange_rate'];
function invoice_view_customer_address($lead, $prefix = '') {
    $parts = array();
    foreach (array('lead_address', 'lead_city', 'lead_state', 'lead_country') as $field) {
        $part = gw_trim((string)$lead[$prefix.$field]);
        if ($part !== '') $parts[] = $part;
    }
    return gw_implode(', ', gw_array_unique($parts));
}

function invoice_view_escape($value) {
    return gw_htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function invoice_view_money($amount) {
    return gw_number_format((float)$amount, 2);
}
function invoice_view_khr($usd, $rate, $decimals = 0) {
    return gw_num($rate) > 0 ? gw_number_format((float)$usd * gw_num($rate), $decimals).' ៛' : '';
}
function invoice_view_vatin($value) {
    $value = gw_trim((string)$value);
    if ($value === '') return '';

    // Preserve separators in stored VATINs and keep unfamiliar formats legible.
    if (!preg_match('/^[A-Za-z0-9-]+$/D', $value)) return invoice_view_escape($value);
    if (preg_match('/^([A-Za-z][0-9]{3})([0-9]{9})$/D', $value, $parts)) {
        $value = $parts[1].'-'.$parts[2];
    }
    $output = '<span class="gw-invoice-vatin-boxes">';
    foreach (str_split($value) as $character) {
        $class = $character === '-' ? 'gw-invoice-vatin-dash' : 'gw-invoice-vatin-digit';
        $output .= '<span class="'.$class.'">'.invoice_view_escape($character).'</span>';
    }
    return $output.'</span>';
}
function invoice_view_khmer_digits($value) {
    return strtr((string)$value, array('0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤',
        '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'));
}
function invoice_view_item_name($detail, $unit_id, $link) {
  $name = gw_trim($detail['invoice_item_desc']);
  if($name !== '') return $name;
  $item_id = (int)$detail['invoice_item'];
  if($detail['invoice_item_type'] === 'Utility' && $unit_id) {
    $result = mysql_query("SELECT m.utility_master_name FROM tbl_unit_utility u LEFT JOIN tbl_utility_master m ON m.utility_master_id=u.utility_mastr_id WHERE u.utility_unit_primary_id='".(int)$unit_id."' AND u.unit_utility_id='$item_id' LIMIT 1", $link);
    if($row = mysql_fetch_array($result)) return $row['utility_master_name'];
  }
  if($detail['invoice_item_type'] === 'Payment' || $detail['invoice_item_type'] === 'Utility') { // Auto Invoice utilities use payment type ids
    $result = mysql_query("SELECT type_name FROM tbl_payment_types WHERE payment_type_id='$item_id' LIMIT 1", $link);
    if($row = mysql_fetch_array($result)) return $row['type_name'];
  }
  if($detail['invoice_item_type'] === 'Laundry') {
    $result = mysql_query("SELECT ldy_itm_name FROM ldy_items_table WHERE ldy_itm_id='$item_id' LIMIT 1", $link);
    if($row = mysql_fetch_array($result)) return $row['ldy_itm_name'];
  }
  return $detail['invoice_item_type'];
}
$invoice_sub_total = gw_is_numeric($invoice_sub_total) ? (float)$invoice_sub_total : 0;
$invoice_net_total = gw_is_numeric($invoice_net_total) ? (float)$invoice_net_total : 0;
$invoice_tax_amount = gw_is_numeric($invoice_tax) ? (float)$invoice_tax : gw_max(0, gw_num($invoice_net_total) - gw_num($invoice_sub_total));
$has_invoice_tax = gw_num($invoice_tax_amount) != 0;
$invoice_layout = gateway_biller_invoice_layout($rows_biller);
require_once __DIR__.'/../templates/template_helpers.php';
if ($gw_preview_layout = gateway_template_preview_layout()) $invoice_layout = $gw_preview_layout; // template preview (display only)
$is_compact_layout = gw_in_array($invoice_layout, gateway_invoice_non_tax_layouts(), true); // the five non-tax Debit Notes
$is_pfm_tax_layout = $invoice_layout === 'pfm_ot_tax';
$bank_fields = gateway_biller_document_fields($rows_biller);
if (($gw_fixed_account = gateway_invoice_layout_account_number($invoice_layout)) !== '') {
    $bank_fields['bank_account_number'] = $gw_fixed_account; // account fixed by template
    $bank_fields['legacy_payment_text'] = ''; // biller's old free-text bank block repeats an outdated account number
}
// Bank details live only in the "Bank Details" block (account fixed above). Older invoices
// carry a typed copy (Account Holder Name / Bank Name / Account Number) in their notes, which
// printed a second, outdated account number; drop those lines on every template, keep other remarks.
$gw_note_lines = preg_split('/\r\n|\r|\n/',(string)$invoice_notes);
$gw_note_keep = array();
foreach ($gw_note_lines as $gw_note_line) {
    if (preg_match('/^\s*(account\s*holder\s*name|bank\s*account\s*name|account\s*name|bank\s*name|beneficiary\s*bank|account\s*(number|no\.?)|swift(\s*code)?)\s*:/i', $gw_note_line)) continue;
    $gw_note_keep[] = $gw_note_line;
}
$invoice_notes = gw_trim(gw_implode("\n", $gw_note_keep));
$document_address = gateway_biller_document_address($bank_fields);
$bank_address = gateway_biller_document_address($bank_fields, 'bank_address_');
$biller_vatin = gw_trim((string)(isset($rows_biller['vat_tin_no']) ? $rows_biller['vat_tin_no'] : ''));
$biller_phone = !empty($rows_biller['phone_no']) ? $rows_biller['phone_no']
    : (isset($rows_biller['contact_no']) ? $rows_biller['contact_no'] : '');
$invoice_header = isset($rows_biller['invoice_header']) ? $rows_biller['invoice_header'] : '';
if ($is_pfm_tax_layout || $is_compact_layout) {
    $header_names = gateway_biller_invoice_header_names($invoice_header);
    $invoice_company_lines = $is_compact_layout ? $header_names['english'] : gw_array_merge($header_names['khmer'], $header_names['english']);
} else {
    $invoice_company_lines = gw_array_merge(
        gateway_biller_company_name_lines($invoice_header),
        gateway_biller_company_name_lines($biller_company_name)
    );
}
$invoice_company_lines = gw_array_unique($invoice_company_lines);
$invoice_template_footer = isset($rows_biller['invoice_footer']) ? gw_trim($rows_biller['invoice_footer']) : '';
$invoice_template_terms = isset($rows_biller['invoice_terms']) ? gw_trim($rows_biller['invoice_terms']) : '';
$invoice_footer_logo = gateway_biller_document_logo(isset($rows_biller['invoice_footer_logo']) ? $rows_biller['invoice_footer_logo'] : '');
$invoice_logo = gateway_biller_document_logo(isset($rows_biller['invoice_header_logo']) ? $rows_biller['invoice_header_logo'] : '');
if ($invoice_logo === '') $invoice_logo = gateway_biller_document_logo(isset($rows_biller['logo']) ? $rows_biller['logo'] : '');
$invoice_has_profile_logo = $invoice_logo !== '';

$biller_details = array(
    array('អាសយដ្ឋាន', 'Address', $bank_fields['address_house']),
    array('ផ្លូវលេខ', 'St.', $bank_fields['address_street']),
    array('ឃុំ/សង្កាត់', 'Commune / Sangkat', $bank_fields['address_commune']),
    array('ក្រុង/ស្រុក/ខណ្ឌ', 'Town / District / Khan', $bank_fields['address_district']),
    array('រាជធានី/ខេត្ត', 'City / Province', $bank_fields['address_city']),
    array('ទូរស័ព្ទលេខ', 'Tel.', $biller_phone),
);
if ($bank_fields['address_country'] !== '') {
    $biller_details[4][2] = gw_implode(', ', gw_array_filter(array($biller_details[4][2], $bank_fields['address_country'])));
}
$customer_details = array(
    array('អតិថិជន', 'Customer', gw_trim($invoice_customer_name)),
    array('ឈ្មោះក្រុមហ៊ុន/អតិថិជន', 'Company Name / Customer', gw_trim($invoice_customer_company_name)),
    array('ទូរស័ព្ទលេខ', 'Telephone No.', $invoice_customer_contact),
    array('អាសយដ្ឋានអតិថិជន', 'Customer Address', $invoice_customer_address),
);
$invoice_date_en = $invoice_date ? gateway_invoice_format_date($invoice_date, 'j-M-Y') : '';
$invoice_date_parts = gw_explode('-', $invoice_date_en);
$khmer_months = array('Jan' => 'មករា', 'Feb' => 'កុម្ភៈ', 'Mar' => 'មីនា', 'Apr' => 'មេសា',
    'May' => 'ឧសភា', 'Jun' => 'មិថុនា', 'Jul' => 'កក្កដា', 'Aug' => 'សីហា',
    'Sep' => 'កញ្ញា', 'Oct' => 'តុលា', 'Nov' => 'វិច្ឆិកា', 'Dec' => 'ធ្នូ');
$invoice_date_kh = isset($invoice_date_parts[1], $khmer_months[$invoice_date_parts[1]])
    ? invoice_view_khmer_digits(str_pad($invoice_date_parts[0], 2, '0', STR_PAD_LEFT).'-'
        .$khmer_months[$invoice_date_parts[1]].'-'.$invoice_date_parts[2]) : '';
$invoice_number_kh = invoice_view_khmer_digits($invoice_no);
$tax_percentage = (string)(float)$invoice_tax_percentage;
$invoice_includes_vat = false;
if ($has_invoice_tax && $gw_form_preview) {
    $gw_form_sum = 0;
    foreach ($gw_form_lines as $gw_form_line) $gw_form_sum = gw_num($gw_form_sum) + gw_num( $gw_form_line['values']['invoice_item_total']);
    $invoice_includes_vat = gateway_invoice_totals_include_vat($invoice_sub_total, $invoice_tax_amount, $invoice_net_total, $gw_form_sum);
} elseif ($has_invoice_tax && $invoice_id) {
    $invoice_line_sum = mysql_query("SELECT SUM(invoice_item_total) AS item_sum FROM invoice_details WHERE invoice_id=".(int)$invoice_id, $link);
    if ($invoice_line_sum && ($invoice_amounts = mysql_fetch_assoc($invoice_line_sum))) {
        $invoice_includes_vat = gateway_invoice_totals_include_vat($invoice_sub_total, $invoice_tax_amount,
            $invoice_net_total, $invoice_amounts['item_sum']);
    }
}
$invoice_totals = array(
    $invoice_includes_vat
        ? array('សរុបរួមទាំងអាករ៖', 'Sub Total (including VAT)', $invoice_net_total)
        : array('សរុបមិនទាន់គិតអាករ៖', 'Sub Total', $invoice_sub_total),
    array('អាករលើតម្លៃបន្ថែម '.invoice_view_khmer_digits($tax_percentage).'%៖',
        ($invoice_includes_vat ? 'VAT included' : 'VAT').' ('.$tax_percentage.'%)', $invoice_tax_amount),
    array('តម្លៃសរុបរួមទាំងអាករ៖', 'Grand Total', $invoice_net_total),
);
$invoice_due_date_en = gateway_invoice_format_date($invoice_due_date, 'j-M-Y');
if ($invoice_due_date_en === '-----') $invoice_due_date_en = '';
if ($invoice_date_en === '-----') $invoice_date_en = '';
$document_unit_label = gw_implode(' / ', gw_array_unique(gw_array_filter(array($sub_division, $unit_name))));
$invoice_customer_email = isset($row_deal['checklist__email']) ? gw_trim((string)$row_deal['checklist__email']) : '';
if (strcasecmp($invoice_customer_email, 'NULL') === 0) $invoice_customer_email = '';
if ($invoice_customer_email === '' && !empty($row_deal['parent_checklist_email'])) {
    $invoice_customer_email = gw_trim((string)$row_deal['parent_checklist_email']);
    if (strcasecmp($invoice_customer_email, 'NULL') === 0) $invoice_customer_email = '';
}
$invoice_amount_words = '';
if (class_exists('NumberFormatter')) {
    $formatter = new NumberFormatter('en_US', NumberFormatter::SPELLOUT);
    list($dollars, $cents) = gw_explode('.', gw_number_format(gw_abs($invoice_net_total), 2, '.', ''));
    $invoice_amount_words = (gw_num($invoice_net_total) < 0 ? 'minus ' : '').$formatter->format((int)$dollars);
    $invoice_amount_words .= (int)$dollars === 1 ? ' dollar' : ' dollars';
    if ((int)$cents > 0) $invoice_amount_words .= ' and '.$formatter->format((int)$cents).((int)$cents === 1 ? ' cent' : ' cents');
    $invoice_amount_words = ucfirst($invoice_amount_words).' only';
}
$detail_result = (int)$invoice_id > 0
    ? mysql_query("SELECT * FROM invoice_details WHERE invoice_id=".(int)$invoice_id." ORDER BY invoice_detail_id", $link)
    : false;
if ($gw_form_preview) $detail_result = gateway_invoice_form_lines_result($gw_form_lines, $link);
?>
<link rel="stylesheet" href="../dist/css/gateway-document-fonts.css?v=20261201" data-gateway-document-fonts>
<style>
.content-header > .breadcrumb{
display:none !Important;}

.gw-invoice-page {
    --invoice-rule: #4b5563;
    --invoice-blue: #93c5e8;
    width: 250mm;
    max-width: 100%;
    min-height: 297mm;
    margin: 0 auto;
    padding: 22px 26px 28px;
    border: 2px solid #1f2937;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
    font: 13px/1.45 Roboto, Battambang, Arial, sans-serif;
    color: #1f2937;
    overflow-wrap: break-word;
}
.gw-invoice-page, .gw-invoice-page * { box-sizing: border-box; }
.gw-invoice-kh { display: block; font-family: Battambang, sans-serif; }
.gw-invoice-heading-kh { color: #111827; font: 17px/1.6 Moul, Battambang, serif; }
.gw-invoice-header {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 0 10% 14px;
    min-height: 95px;
    border-bottom: 1px solid var(--invoice-rule);
}
.gw-invoice-logo { width: 95px; max-height: 85px; object-fit: contain; }
.gw-invoice-company-title { flex: 1; min-width: 0; text-align: center; font-weight: 700; }
.gw-invoice-company-title .gw-invoice-heading-kh { display: block; margin-bottom: 4px; }
.gw-invoice-company-meta { padding: 8px 0; border-bottom: 1px solid var(--invoice-rule); }
.gw-invoice-vatin-line { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 14px; margin-bottom: 6px; }
.gw-invoice-vatin-line .gw-invoice-kh { display: inline; }
.gw-invoice-vatin-boxes { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 2px; }
.gw-invoice-vatin-digit {
    display: inline-block;
    width: 15px;
    border: 1px solid var(--invoice-rule);
    text-align: center;
    font-size: 11px;
    line-height: 16px;
}
.gw-invoice-vatin-dash { padding: 0 2px; }
.gw-invoice-address-grid { display: flex; flex-wrap: wrap; }
.gw-invoice-address-grid > div { width: 30%; padding: 0 8px 2px 0; }
.gw-invoice-address-grid > div:nth-child(3n+1) { width: 40%; }
.gw-invoice-address-grid .gw-invoice-kh { display: inline; }
.gw-invoice-label-en { display: block; color: #374151; }
.gw-invoice-title { margin: 10px 0 18px; text-align: center; font: inherit; font-weight: 700; }
.gw-invoice-title .gw-invoice-heading-kh { display: block; }
.gw-invoice-parties { display: flex; gap: 12px; margin-bottom: 8px; }
.gw-invoice-customer { flex: 1; min-width: 0; }
.gw-invoice-meta { width: 31%; min-width: 0; }
.gw-invoice-detail { display: flex; gap: 8px; margin-bottom: 6px; }
.gw-invoice-detail > div:first-child { flex: 0 0 145px; }
.gw-invoice-detail > div:last-child { flex: 1; min-width: 0; font-weight: 500; }
.gw-invoice-meta .gw-invoice-detail > div:first-child { flex-basis: 48%; }
.gw-invoice-detail .gw-invoice-secondary { font-weight: 400; }
.gw-invoice-table-scroll { overflow-x: auto; }
.gw-invoice-page table { width: 100%; border-collapse: collapse; border-spacing: 0; }
.gw-invoice-items { table-layout: fixed; min-width: 575px; }
.gw-invoice-page th, .gw-invoice-page td { border: 1px solid var(--invoice-rule); padding: 3px 6px; vertical-align: middle; }
.gw-invoice-page th { background: var(--invoice-blue); text-align: center; font-weight: 500; line-height: 1.3; }
.gw-invoice-page th .gw-invoice-kh, .gw-invoice-totals .gw-invoice-kh { font-weight: 700; }
.gw-invoice-items td { height: 22px; }
.gw-invoice-items td:first-child, .gw-invoice-items td:nth-child(3) { text-align: center; }
.gw-invoice-money { text-align: right; overflow-wrap: anywhere; }
.gw-invoice-description { white-space: pre-line; }
.gw-invoice-bottom { display: flex; align-items: flex-start; }
.gw-invoice-terms { flex: 1; min-width: 0; padding: 9px 10px 0 0; font-size: 12px; }
.gw-invoice-terms h2 { margin: 0 0 3px; font: inherit; font-weight: 700; }
.gw-invoice-terms h2:first-child { text-decoration: underline; }
.gw-invoice-terms ol { margin: 0 0 7px; padding-left: 18px; }
.gw-invoice-terms p { margin: 0 0 7px; }
.gw-invoice-bank { margin: 0; }
.gw-invoice-bank > div { display: flex; gap: 6px; }
.gw-invoice-bank dt { flex: 0 0 115px; font-weight: 400; }
.gw-invoice-bank dd { margin: 0; }
.gw-invoice-totals { width: 42%; margin-top: -1px; }
.gw-invoice-totals th { background: #fff; text-align: right; width: 43%; }
.gw-invoice-totals td:last-child { width: 32%; }
.gw-invoice-totals .gw-invoice-grand > * { background: var(--invoice-blue); font-weight: 700; }
.gw-invoice-signatures { display: flex; justify-content: space-between; gap: 12px; margin: 48px 4% 0; }
.gw-invoice-signatures > div { width: 38%; border-top: 1px solid var(--invoice-rule); padding-top: 4px; text-align: center; }
.gw-invoice-footer { margin-top: 18px; font-size: 12px; }
.gw-invoice-footer img { display: block; max-width: 100%; max-height: 75px; margin-top: 6px; }
.gw-invoice-pdf-layout { width: 250mm; max-width: none; margin-left: 0; box-shadow: none; }
.gw-invoice-pdf-layout .gw-invoice-table-scroll { overflow: visible; }
.gw-invoice-company-title {text-align:center !important; padding-right:50px !important;}
#gateway-invoice-print.gw-invoice-pfm_ot_tax .gw-invoice-detail{margin-bottom:6px !important;}
#gateway-invoice-print.gw-invoice-pfm_ot_tax .gw-invoice-meta .gw-invoice-detail > div:first-child{flex-basis:50% !important;}
.gw-invoice-bank > div {margin-bottom:5px !important;}
.gw-invoice-vatin-line{gap:4px 3px !important;}
.gw-invoice-terms h2{
font-weight:500 !important; text-decoration:none !important;}
@media screen and (max-width: 767px) {
    .gw-invoice-page:not(.gw-invoice-pdf-layout) { min-height: 0; padding: 12px; font-size: 12px; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-header { gap: 8px; padding: 0 0 8px; min-height: 0; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-logo { width: 60px; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-address-grid > div { width: 50%; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-parties,
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-bottom { display: block; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-meta { width: 100%; margin-top: 10px; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-detail > div:first-child { flex-basis: 42%; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-totals { width: 100%; margin: 10px 0 0; }
    .gw-invoice-page:not(.gw-invoice-pdf-layout) .gw-invoice-signatures > div { width: 46%; }
}
@page { size: A4 portrait; margin: 10mm; }
@media print {
    html, body, .wrapper, .content-wrapper, .gw-invoice-stage {
        width: auto !important; height: auto !important; min-height: 0 !important;
        margin: 0 !important; padding: 0 !important; background: #fff !important; overflow: visible !important;
    }
    .main-header, .main-sidebar, .main-footer, .control-sidebar, .no-print,
    body:not(.gateway-print-invoice-split) #gatewayInvoiceSplitModal,
    body.gateway-print-invoice-split .gw-invoice-stage { display: none !important; }
    #gateway-invoice-print {
        width: 100%; min-height: 0; padding: 10px; box-shadow: none; font-size: 10px; line-height: 1.32;
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .gw-invoice-heading-kh { font-size: 14px; }
    .gw-invoice-header { min-height: 64px; padding-bottom: 8px; }
    .gw-invoice-logo { width: 70px; max-height: 60px; }
    .gw-invoice-title { margin-bottom: 10px; }
    .gw-invoice-detail > div:first-child { flex-basis: 116px; }
    .gw-invoice-table-scroll { overflow: visible; }
    .gw-invoice-items { min-width: 0; }
    .gw-invoice-items td { height: 17px; }
    .gw-invoice-terms, .gw-invoice-footer { font-size: 10px; }
    .gw-invoice-signatures { margin-top: 30px; }
    .gw-invoice-footer { margin-top: 12px; }
    .gw-invoice-items thead th, .gw-invoice-totals .gw-invoice-grand > * {
        background-color: var(--invoice-blue) !important;
    }
    .gw-invoice-page thead { display: table-header-group; }
    .gw-invoice-page tr, .gw-invoice-header, .gw-invoice-company-meta, .gw-invoice-parties,
    .gw-invoice-bottom, .gw-invoice-signatures, .gw-invoice-footer { break-inside: avoid; }
}
</style>
<link rel="stylesheet" href="../dist/css/gateway-invoice-canva.css?v=20261226e">
<?php if (!$gw_form_preview) { ?>
<section class="content-header no-print"><h1>View Invoice</h1><ol class="breadcrumb"><li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li><li class="active">View Invoice</li></ol><div class="topbackplusadd"><a class="btn btn-primary" href="javascript:window.history.go(-1);"><i class="fa fa-reply"></i></a> <button class="btn btn-success" onclick="window.print()">Print</button> <?php if((int)$invoice_id > 0) { ?><button type="button" class="btn btn-info gateway-invoice-split-button" data-invoice-id="<?php echo (int)$invoice_id; ?>"><i class="fa fa-list"></i> Invoice Split</button> <button type="button" class="btn btn-primary" id="gateway-invoice-pdf">Download PDF</button> <span role="status" id="gateway-invoice-pdf-status"></span><?php } ?></div></section>
<?php } ?>
<section class="content gw-invoice-stage">
<article class="gw-invoice-page gw-invoice-<?php echo $invoice_layout; ?><?php echo $is_compact_layout ? ' gw-invoice-alternate' : ''; ?><?php echo $is_compact_layout ? ' gw-invoice-clean' : ''; ?>" id="gateway-invoice-print" aria-labelledby="gw-invoice-title" data-invoice-layout="<?php echo $invoice_layout; ?>">
    <?php if ($is_compact_layout) { require __DIR__.'/invoice_layout_compact.php'; } else { ?>
    <header class="gw-invoice-header">
        <div class="gw-invoice-logo-slot"><?php if ($invoice_has_profile_logo) { ?><img class="gw-invoice-logo" src="<?php echo invoice_view_escape($invoice_logo); ?>" alt="Biller logo"><?php } ?></div>
        <div class="gw-invoice-company-title">
            <?php foreach ($invoice_company_lines as $company_line) { ?>
                <div<?php if (preg_match('/\p{Khmer}/u', $company_line)) { ?> class="gw-invoice-heading-kh" lang="km"<?php } ?>><?php echo invoice_view_escape($company_line); ?></div>
            <?php } ?>
        </div>
    </header>

    <div class="gw-invoice-company-meta">
        <div class="gw-invoice-vatin-line">
            <span><span class="gw-invoice-kh" lang="km">លេខអត្តសញ្ញាណកម្ម អតប</span> <span style="margin-left:75px;"> (VATIN)</span></span>
            <?php echo invoice_view_vatin($biller_vatin); ?>
        </div>
        <div class="gw-invoice-address-grid">
            <?php foreach ($biller_details as list($khmer_label, $english_label, $value)) { ?>
                <div>
                    <span class="gw-invoice-kh" lang="km"><?php echo $khmer_label; ?></span>
                    <?php echo nl2br(invoice_view_escape($value)); ?>
                    <span class="gw-invoice-label-en"><?php echo $english_label; ?></span>
                </div>
            <?php } ?>
        </div>
    </div>

    <h1 class="gw-invoice-title" id="gw-invoice-title">
        <span class="gw-invoice-heading-kh" lang="km"><?php echo $has_invoice_tax ? 'វិក្កយបត្រអាករ' : 'វិក្កយបត្រគ្មានអាករ'; ?></span>
        <?php echo $has_invoice_tax ? 'Tax Invoice' : 'Non Tax Invoice'; ?>
    </h1>

    <div class="gw-invoice-parties">
        <div class="gw-invoice-customer">
            <?php foreach ($customer_details as list($khmer_label, $english_label, $value)) { ?>
                <div class="gw-invoice-detail">
                    <div>
                        <span class="gw-invoice-kh" lang="km"><?php echo $khmer_label; ?></span>
                        <span class="gw-invoice-label-en"><?php echo $english_label; ?></span>
                    </div>
                    <div><?php echo nl2br(invoice_view_escape($value)); ?></div>
                </div>
            <?php } ?>
            <div class="gw-invoice-vatin-line">
                <span><span class="gw-invoice-kh" lang="km">លេខអត្តសញ្ញាណកម្ម</span> (VATIN)</span>
                <?php echo invoice_view_vatin($invoice_customer_vat_tin); ?>
            </div>
        </div>
        <div class="gw-invoice-meta">
            <div class="gw-invoice-detail">
                <div><span class="gw-invoice-kh" lang="km">លេខវិក្កយបត្រ</span><span class="gw-invoice-label-en">Invoice No.</span></div>
                <div>
                    <?php if ($invoice_number_kh !== $invoice_no) { ?>
                        <span class="gw-invoice-kh" lang="km"><?php echo invoice_view_escape($invoice_number_kh); ?></span>
                    <?php } ?>
                    <?php echo invoice_view_escape($invoice_no); ?>
                </div>
            </div>
            <div class="gw-invoice-detail">
                <div><span class="gw-invoice-kh" lang="km">កាលបរិច្ឆេទ</span><span class="gw-invoice-label-en">Date</span></div>
                <div>
                    <?php if ($invoice_date_kh !== '') { ?><span class="gw-invoice-kh" lang="km"><?php echo $invoice_date_kh; ?></span><?php } ?>
                    <?php echo invoice_view_escape($invoice_date_en); ?>
                </div>
            </div>
            <?php if (!$is_pfm_tax_layout) { ?>
            <div class="gw-invoice-detail">
                <div><span class="gw-invoice-kh" lang="km">លេខបន្ទប់</span><span class="gw-invoice-label-en">Unit No.</span></div>
                <div><?php echo invoice_view_escape($unit_name); ?></div>
            </div>
            <?php } ?>
            <div class="gw-invoice-detail">
                <div><span class="gw-invoice-kh" lang="km">អត្រាប្តូរប្រាក់</span><span class="gw-invoice-label-en">Exchange Rate</span></div>
                <div><?php echo gw_num($usd_to_khr_rate) > 0 ? rtrim(rtrim(gw_number_format($usd_to_khr_rate, 6), '0'), '.') : ''; ?></div>
            </div>
            <?php if ($is_pfm_tax_layout && $unit_name !== '') { ?>
            <div class="gw-invoice-detail">
                <div><span class="gw-invoice-kh" lang="km">លេខបន្ទប់</span><span class="gw-invoice-label-en">Unit No.</span></div>
                <div><?php echo invoice_view_escape($unit_name); ?></div>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="gw-invoice-table-scroll">
        <table class="gw-invoice-items">
            <colgroup>
                <col style="width:4%"><col style="width:54%"><col style="width:7%">
                <col style="width:10%"><col style="width:11%"><col style="width:14%">
            </colgroup>
            <thead>
                <tr>
                    <th scope="col"><span class="gw-invoice-kh" lang="km">ល.រ.</span>No.</th>
                    <th scope="col"><span class="gw-invoice-kh" lang="km">បរិយាយមុខទំនិញ</span>Description</th>
                    <th scope="col"><span class="gw-invoice-kh" lang="km">បរិមាណ</span>Quantity</th>
                    <th scope="col"><span class="gw-invoice-kh" lang="km">តម្លៃឯកតា</span>Unit Price</th>
                    <th scope="col"><span class="gw-invoice-kh" lang="km">ថ្លៃទំនិញ</span>Amount (USD)</th>
                    <th scope="col"><span class="gw-invoice-kh" lang="km">ថ្លៃទំនិញ</span>Amount (RIEL)</th>
                </tr>
            </thead>
            <tbody>
                <?php $row_number = 0; ?>
                <?php while ($detail_result && ($detail = mysql_fetch_assoc($detail_result))) {
                    $item = invoice_view_item_name($detail, $invoice_unit, $link);
                ?>
                    <tr>
                        <td><?php echo ++$row_number; ?></td>
                        <td><span class="gw-invoice-description"><?php echo invoice_view_escape($item); ?></span></td>
                        <td><?php echo invoice_view_escape($detail['invoice_item_unit']); ?></td>
                        <td class="gw-invoice-money">$ <?php echo invoice_view_money($detail['invoice_item_rate']); ?></td>
                        <td class="gw-invoice-money">$ <?php echo invoice_view_money($detail['invoice_item_total']); ?></td>
                        <td class="gw-invoice-money"><?php echo invoice_view_khr($detail['invoice_item_total'], $usd_to_khr_rate, $is_pfm_tax_layout ? 2 : 0); ?></td>
                    </tr>
                <?php } ?>
                <?php for ($row = $row_number; gw_num($row) < 10; $row++) { ?>
                    <tr aria-hidden="true"><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="gw-invoice-bottom">
        <div class="gw-invoice-terms">
            <h2><?php echo $is_pfm_tax_layout ? 'Term and Condition' : 'Terms and Conditions'; ?></h2>
            <?php if ($invoice_template_terms !== '') { ?>
                <p><?php echo nl2br(invoice_view_escape($invoice_template_terms)); ?></p>
                <?php if (gw_stripos($invoice_template_terms, 'please issue the check to') === false) { ?>
                    <p>Please issue the check to: <?php echo invoice_view_escape($bank_fields['bank_account_name']); ?></p>
                <?php } ?>
            <?php } else { ?>
                <ol>
                    <li><?php
                        echo !$has_invoice_tax ? 'No VAT was charged.' : 'VAT ('.invoice_view_escape($tax_percentage).'%) '
                            .($invoice_includes_vat ? 'is included in the line amounts.' : 'is added to the subtotal.');
                    ?></li>
                    <li>Please issue the check to: <?php echo invoice_view_escape($bank_fields['bank_account_name']); ?></li>
                </ol>
            <?php } ?>
            <?php if (!$is_pfm_tax_layout || gw_trim((string)$invoice_notes) !== '') { ?>
                <h2>Remarks / Payment Instructions</h2>
                <?php if (gw_trim((string)$invoice_notes) !== '') { ?>
                    <p><?php echo nl2br(invoice_view_escape($invoice_notes)); ?></p>
                <?php } ?>
            <?php } ?>
            <h2>Bank Details:</h2>
            <?php
            $bank_labels = array('bank_account_name'=>'Bank Account Name', 'bank_account_number'=>'Account Number',
                'bank_swift'=>'Swift code', 'bank_name'=>'Beneficiary Bank', 'bank_account_type'=>'Account Type');
            $show_bank_address_label = !$is_pfm_tax_layout;
            require __DIR__.'/invoice_bank_details.php';
            ?>
        </div>

        <div class="gw-invoice-totals">
            <table aria-label="Invoice totals">
                <tbody>
                    <?php foreach ($invoice_totals as $index => list($khmer_label, $english_label, $amount)) { ?>
                        <tr<?php echo $index === 2 ? ' class="gw-invoice-grand"' : ''; ?>>
                            <th scope="row"><span class="gw-invoice-kh" lang="km"><?php echo $khmer_label; ?></span><?php echo $english_label; ?></th>
                            <td class="gw-invoice-money">$ <?php echo invoice_view_money($amount); ?></td>
                            <td class="gw-invoice-money"><?php echo invoice_view_khr($amount, $usd_to_khr_rate, $is_pfm_tax_layout ? 2 : 0); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="gw-invoice-signatures">
        <div><strong class="gw-invoice-kh" lang="km">ហត្ថលេខា និងឈ្មោះអ្នកទិញ</strong>Customer's Signature &amp; Name</div>
        <div><strong class="gw-invoice-kh" lang="km">ហត្ថលេខា និងឈ្មោះអ្នកលក់</strong>Seller's Signature &amp; Name</div>
    </div>

    <footer class="gw-invoice-footer">
        <strong class="gw-invoice-kh" lang="km">សំគាល់: ច្បាប់ដើមសម្រាប់អ្នកទិញ ច្បាប់ចម្លងសម្រាប់អ្នកលក់</strong>
        <div>Note: Original invoice for the customer, copy for the seller.</div>
        <?php if (!$is_pfm_tax_layout && $invoice_template_footer !== '') { ?><div><?php echo nl2br(invoice_view_escape($invoice_template_footer)); ?></div><?php } ?>
        <?php if ($invoice_footer_logo !== '') { ?><img src="<?php echo invoice_view_escape($invoice_footer_logo); ?>" alt="Company footer logo"><?php } ?>
    </footer>
    <?php } ?>
</article>
</section>
<?php require __DIR__.'/invoice_split_modal.php'; ?>

<script src="../dist/js/vendor/html-to-image-1.11.13.js"></script>
<script src="../dist/js/gateway-document-pdf.js?v=20261207"></script>
<script>
gatewayBindDocumentPdf({
    documentId: 'gateway-invoice-print',
    buttonId: 'gateway-invoice-pdf',
    layoutClass: 'gw-invoice-pdf-layout',
    singlePage: true,
    keepTogether: 'tr, .gw-sheet-info, .gw-sheet-signatures, .gw-sheet-bank, .gw-sheet-debit-notes, .gw-invoice-header, .gw-invoice-company-meta, .gw-invoice-title, .gw-invoice-parties, .gw-invoice-bottom, .gw-invoice-signatures, .gw-invoice-footer',
    filename: <?php echo json_encode(preg_replace('/[^A-Za-z0-9_.-]/', '-', (string)$invoice_no).'.pdf', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
    autoDownload: <?php echo isset($_GET['pdf']) ? 'true' : 'false'; ?>
});
</script>
<?php include('../footer.php'); ?>
