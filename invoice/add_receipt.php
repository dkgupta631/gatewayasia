<?php 

include('../header.php');
require_once __DIR__.'/../contract/grouped_invoice_helpers.php';
require_once __DIR__.'/invoice_vat_helpers.php';
require_once __DIR__.'/receipt_templates.php';
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
function gateway_receipt_invoice_filter($booking,$party,$alias='a') {
    $booking=(int)$booking;$party=(int)$party;
    if(!$booking || !$party)return '1=0';
    return "(($alias.lead_id=$booking AND ($alias.deal_id=$party OR $alias.deal_id=$booking OR COALESCE($alias.deal_id,0)=0)) OR ($alias.deal_id=$booking AND ($alias.lead_id=$party OR COALESCE($alias.lead_id,0)=0)))";
}
function gateway_receipt_booking_context($booking,$party,$invoice,$link) {
    $booking=(int)$booking;$party=(int)$party;$invoice=(int)$invoice;
    if($invoice) {
        $res=mysql_query("SELECT lead_id,deal_id FROM invoice WHERE invoice_id=$invoice AND COALESCE(is_delete,0)<>1",$link);
        $inv=$res ? mysql_fetch_assoc($res) : false;if(!$inv)return false;
        $a=(int)$inv['lead_id'];$b=(int)$inv['deal_id'];
        $res=mysql_query("SELECT h.checlist_his_id,h.checklist_forin_id FROM tbl_checklist_history h WHERE (h.checlist_his_id=$a AND (h.checklist_forin_id=$b OR h.checlist_his_id=$b OR $b=0)) OR (h.checlist_his_id=$b AND (h.checklist_forin_id=$a OR $a=0)) ORDER BY CASE WHEN h.checlist_his_id=$a THEN 0 ELSE 1 END LIMIT 1",$link);
        $keys=$res ? mysql_fetch_assoc($res) : false;if(!$keys)return false;
        if(($booking && $booking!=(int)$keys['checlist_his_id']) || ($party && $party!=(int)$keys['checklist_forin_id'] && $party!=(int)$keys['checlist_his_id']))return false;
        $booking=(int)$keys['checlist_his_id'];$party=(int)$keys['checklist_forin_id'];
    }
    if(!$booking || !$party)return false;
    $scope = gateway_receipt_building_scope('tbl_add_building_info');
    $res=mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name AS dev_name,tbl_add_building_info.name AS complex,tbl_add_floor.floor_no AS sub_division FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id=tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid=tbl_checklist_history.history_unit LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_add_unit.building_id LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id=$booking AND tbl_checklist_history.checklist_forin_id=$party AND ($scope) LIMIT 1",$link);
    return $res ? mysql_fetch_assoc($res) : false;
}


function gateway_receipt_building_scope($alias) {
    $role = (int)$_SESSION['login_type'];
    if ($role === 1 && empty($_SESSION['building_ids'])) return '1=0';
    if ($role > 5) { require_once __DIR__.'/../gw_staff_access.php'; return gw_staff_building_scope($alias.'.bldid'); }
    return get_complex_query($alias);
}

function gateway_receipt_query($sql, $link) {
    $result = mysql_query($sql, $link);
    if (!$result) {
        error_log('Receipt operation failed: '.mysql_error($link));
        throw new RuntimeException('The receipt could not be saved. Please try again.');
    }
    return $result;
}

function gateway_receipt_can($action, $link) {
    $role = (int)$_SESSION['login_type'];
    if ($role === 5) return true;
    $result = mysql_query("SELECT p.* FROM privileges p JOIN modules m ON m.module_id=p.module
        WHERE p.user_type=$role AND m.module_name='Receipt' LIMIT 1", $link);
    $record = $result ? mysql_fetch_assoc($result) : false;
    return $record && (int)$record[$action] === 1;
}

function gateway_receipt_find_for_edit($id, $link) {
    $id = (int)$id;
    $scope = gateway_receipt_building_scope('b');
    $result = gateway_receipt_query("SELECT r.*, b.name AS receipt_building_name, u.unit_no AS receipt_unit_name,
            f.floor_no AS receipt_floor_name
        FROM receipt r
        LEFT JOIN tbl_add_unit u ON u.uid=r.receipt_unit
        LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=u.building_floor_id
        LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id
        LEFT JOIN invoice i ON i.invoice_id=COALESCE(
            (SELECT d.invoice_id FROM receipt_details d WHERE d.receipt_id=r.receipt_id AND COALESCE(d.is_delete,0)<>1
                ORDER BY d.receipt_detail_id LIMIT 1), NULLIF(r.invoice_no,0))
        LEFT JOIN tbl_add_unit iu ON iu.uid=i.invoice_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(r.receipt_complex,0), NULLIF(u.building_id,0),
            NULLIF(i.invoice_complex,0), iu.building_id)
        WHERE r.receipt_id=$id AND COALESCE(r.is_delete,0)<>1 AND ($scope)", $link);
    $receipt = mysql_fetch_assoc($result);
    if (!$receipt) throw new DomainException('The receipt is unavailable or you do not have access.');
    return $receipt;
}

function gateway_receipt_allocations($receipt_id, $link) {
    $receipt_id = (int)$receipt_id;
    $result = gateway_receipt_query("SELECT receipt_detail_id,invoice_id,amount_paid FROM receipt_details
        WHERE receipt_id=$receipt_id AND COALESCE(is_delete,0)<>1 ORDER BY receipt_detail_id", $link);
    $allocations = array();
    while ($row = mysql_fetch_assoc($result)) $allocations[] = $row;
    return $allocations;
}

function gateway_receipt_lock_invoice($id, $fallback_building, $link) {
    $id = (int)$id;
    $fallback_building = (int)$fallback_building;
    // Invoice amount edits acquire this lock before looking at receipts, too.
    $row = mysql_fetch_assoc(gateway_receipt_query("SELECT * FROM invoice WHERE invoice_id=$id FOR UPDATE", $link));
    $scope = gateway_receipt_building_scope('b');
    $allowed = gateway_receipt_query("SELECT i.invoice_id FROM invoice i
        LEFT JOIN tbl_add_unit u ON u.uid=i.invoice_unit
        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(i.invoice_complex,0), NULLIF(u.building_id,0), $fallback_building)
        WHERE i.invoice_id=$id AND ($scope)", $link);
    if (!$row || !mysql_num_rows($allowed)) throw new DomainException('The selected invoice is unavailable or you do not have access.');
    return $row;
}

function gateway_receipt_amount($value) {
    if (!is_numeric($value) || !is_finite((float)$value) || round((float)$value, 2) <= 0) {
        throw new DomainException('Enter the amount paid for the selected invoice.');
    }
    return round((float)$value, 2);
}

function gateway_receipt_posted_invoice($selected) {
    $id = is_array($selected) && count($selected) === 1
        ? filter_var(reset($selected), FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1))) : false;
    if ($id === false) throw new DomainException('Select one invoice for this receipt.');
    return $id;
}

function gateway_receipt_next_number($user_id, $link) {
    $user_id = (int)$user_id;
    $settings = mysql_fetch_assoc(gateway_receipt_query("SELECT prefix,scode FROM prefix_settings
        WHERE menu_name='invoice' AND uid=$user_id LIMIT 1", $link));
    $base = ($settings && $settings['prefix'] !== '' ? $settings['prefix'] : 'PAY').'/'.date('Y').'-';
    $prefix = mysql_real_escape_string($base, $link);
    $suffix = "SUBSTRING(receipt_no, CHAR_LENGTH('$prefix')+1)";
    $sequence = mysql_fetch_assoc(gateway_receipt_query("SELECT MAX(CAST($suffix AS UNSIGNED)) AS last_number FROM receipt
        WHERE LEFT(receipt_no, CHAR_LENGTH('$prefix'))='$prefix' AND $suffix REGEXP '^[0-9]+$'", $link));
    $start = $settings ? max(1, (int)$settings['scode']) : 1;
    return $base.sprintf('%06d', max($start, (int)$sequence['last_number'] + 1));
}

function gateway_receipt_fields($fields, $link) {
    $assignments = array();
    foreach ($fields as $field => $value) $assignments[] = $field."='".mysql_real_escape_string((string)$value, $link)."'";
    return implode(',', $assignments);
}

function gateway_receipt_check_payment($invoice, $payment, $previous_receipt_id, $link) {
    if ((int)$invoice['is_delete'] === 1) throw new DomainException('Payments cannot be changed on a void invoice.');
    $other_payments = gateway_invoice_payment_total((int)$invoice['invoice_id'], $link, $previous_receipt_id);
    $available = round(max(0, (float)$invoice['invoice_net_total'] - $other_payments), 2);
    if ($payment > $available) throw new DomainException('The payment exceeds the outstanding invoice balance.');
}

function gateway_receipt_refresh_balances($invoice, $link) {
    $invoice_id = (int)$invoice['invoice_id'];
    $paid = gateway_invoice_payment_total($invoice_id, $link);
    $balance = round(max(0, (float)$invoice['invoice_net_total'] - $paid), 2);
    $status = $balance <= 0 ? 2 : ($paid > 0 ? 3 : 1);
    $complete = $status === 2 ? 1 : 2;
    $paid_sql = number_format($paid, 2, '.', '');
    $balance_sql = number_format($balance, 2, '.', '');
    gateway_receipt_query("UPDATE invoice SET receipt_amount=$paid_sql, balance_amount=$balance_sql, status=$status,
        invoice_complete=$complete WHERE invoice_id=$invoice_id", $link);

    gateway_invoice_refresh_receipt_statuses($invoice_id, $link);
}

function gateway_receipt_save($posted, $receipt_id, $user_type, $user_id, $link) {
    $existing = $receipt_id > 0;
    $lock = '';
    $lock_held = false;
    $transaction = false;
    try {
        if (!$existing) {
            $database = mysql_fetch_assoc(gateway_receipt_query('SELECT DATABASE() AS name', $link));
            $lock = 'gateway-receipt-number:'.sha1($database['name']);
            $locked = mysql_fetch_assoc(gateway_receipt_query("SELECT GET_LOCK('$lock',5) AS acquired", $link));
            $lock_held = (int)$locked['acquired'] === 1;
            if (!$lock_held) throw new DomainException('Receipt numbering is busy. Please try again.');
        }
        gateway_receipt_query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED', $link);
        gateway_receipt_query('START TRANSACTION', $link);
        $transaction = true;
        $selected = isset($posted['invoice_dets_id']) ? $posted['invoice_dets_id'] : array();
        $amounts = isset($posted['amount_paid']) && is_array($posted['amount_paid']) ? $posted['amount_paid'] : array();
        $fields = array_intersect_key($posted, array('receipt_payment_method'=>true, 'receipt_remarks'=>true));
        if (!$existing || !empty($posted['receipt_date'])) {
            $timestamp = empty($posted['receipt_date']) ? time() : strtotime($posted['receipt_date']);
            if ($timestamp === false) throw new DomainException('Enter a valid receipt date.');
            $fields['receipt_date'] = $fields['receipt_due_date'] = date('Y-m-d', $timestamp);
        }

        if ($existing) {
            $receipt = gateway_receipt_find_for_edit($receipt_id, $link);
            $initial = gateway_receipt_allocations($receipt_id, $link);
            $has_single = count($initial) === 1 && (int)$initial[0]['invoice_id'] > 0;
            if ($has_single) {
                $invoice_id = (int)$initial[0]['invoice_id'];
                if (!empty($selected) && gateway_receipt_posted_invoice($selected) !== $invoice_id) {
                    throw new DomainException('Select the invoice already recorded on this receipt.');
                }
                $invoice = gateway_receipt_lock_invoice($invoice_id, $receipt['receipt_complex'], $link);
            }
            gateway_receipt_query("SELECT receipt_id FROM receipt WHERE receipt_id=$receipt_id FOR UPDATE", $link);
            $receipt = gateway_receipt_find_for_edit($receipt_id, $link);
            $allocations = gateway_receipt_allocations($receipt_id, $link);
            if ($has_single && (count($allocations) !== 1 || $allocations[0]['receipt_detail_id'] !== $initial[0]['receipt_detail_id']
                || (int)$allocations[0]['invoice_id'] !== $invoice_id)) {
                throw new DomainException('The receipt allocations changed. Reload the receipt and try again.');
            }

            $payment_changed = false;
            if ($has_single && !empty($selected) && isset($amounts[key($selected)])) {
                $submitted = $amounts[key($selected)];
                $old_amount = round((float)$allocations[0]['amount_paid'], 2);
                $original = isset($posted['original_amount_paid']) && is_numeric($posted['original_amount_paid'])
                    ? round((float)$posted['original_amount_paid'], 2) : round((float)$initial[0]['amount_paid'], 2);
                // Keep the original allocation row so adjustment references remain valid.
                if (!is_numeric($submitted) || round((float)$submitted, 2) !== $original) {
                    if ($old_amount !== $original) {
                        throw new DomainException('The payment changed. Reload the receipt and try again.');
                    }
                    $payment = gateway_receipt_amount($submitted);
                    gateway_receipt_check_payment($invoice, $payment, $receipt_id, $link);
                    $payment_value = number_format($payment, 2, '.', '');
                    $detail_id = (int)$allocations[0]['receipt_detail_id'];
                    gateway_receipt_query("UPDATE receipt_details SET amount_paid=$payment_value WHERE receipt_detail_id=$detail_id", $link);
                    $fields['receipt_net_amount_paid'] = $payment_value;
                    $payment_changed = true;
                }
            }
            if ($fields) {
                gateway_receipt_query('UPDATE receipt SET '.gateway_receipt_fields($fields, $link)." WHERE receipt_id=$receipt_id", $link);
            }
            if ($payment_changed) gateway_receipt_refresh_balances($invoice, $link);
        } else {
            $invoice_id = gateway_receipt_posted_invoice($selected);
            $key = key($selected);
            $payment = gateway_receipt_amount(isset($amounts[$key]) ? $amounts[$key] : '');
            $booking = gateway_receipt_booking_context(isset($posted['deal_id']) ? $posted['deal_id'] : 0,
                $posted['lead_id'], $invoice_id, $link);
            if (!$booking || empty($booking['history_unit'])) throw new DomainException('Select a valid contract and invoice before adding a receipt.');
            $invoice = gateway_receipt_lock_invoice($invoice_id, $booking['histor_building'], $link);
            $scope = gateway_receipt_invoice_filter($booking['checlist_his_id'], $booking['checklist_forin_id']);
            $assigned = gateway_receipt_query("SELECT a.invoice_id FROM invoice a WHERE a.invoice_id=$invoice_id AND $scope", $link);
            if (!mysql_num_rows($assigned)) throw new DomainException('The selected invoice does not belong to this contract.');
            gateway_receipt_check_payment($invoice, $payment, 0, $link);
            $payment_value = number_format($payment, 2, '.', '');
            $fields += array(
                'receipt_no'=>gateway_receipt_next_number($user_id, $link), 'invoice_no'=>$invoice_id,
                'lead_id'=>(int)$booking['checklist_forin_id'], 'deal_id'=>(int)$booking['checlist_his_id'],
                'receipt_ref_no'=>$posted['receipt_ref_no'], 'receipt_customer_name'=>trim($booking['checklist_salutation'].' '.$booking['checklist_name']),
                'receipt_customer_address'=>$booking['lead_address'], 'receipt_customer_contact'=>$booking['checklist_contact_no'],
                'receipt_complex'=>(int)$booking['histor_building'], 'receipt_sub_division'=>(int)$booking['history_floor'],
                'receipt_unit'=>(int)$booking['history_unit'], 'receipt_net_amount_paid'=>$payment_value,
                'created_user_type'=>$user_type, 'created_user'=>$user_id
            );
            gateway_receipt_query('INSERT INTO receipt SET '.gateway_receipt_fields($fields, $link), $link);
            $receipt_id = mysql_insert_id($link);
            gateway_receipt_query("INSERT INTO receipt_details (receipt_id,invoice_id,amount_paid)
                VALUES ($receipt_id,$invoice_id,$payment_value)", $link);
            gateway_receipt_refresh_balances($invoice, $link);
            $receipt = $fields + array('receipt_id'=>$receipt_id, 'invoice_code'=>$invoice['invoice_no']);
        }
        // Receipt template: Voucher Receipt only for an invoice on the Tax Invoice layout, otherwise the normal receipt.
        if (isset($posted['receipt_template_posted']) && gateway_receipt_template_supported($link)
            && isset($invoice['invoice_id']) && (int)$invoice['invoice_id'] > 0) {
            $voucher = isset($posted['receipt_template']) && $posted['receipt_template'] === 'voucher'
                && gateway_receipt_allows_voucher(gateway_receipt_invoice_layout((int)$invoice['invoice_id'], $link));
            gateway_receipt_query('UPDATE receipt SET receipt_template='.($voucher ? "'voucher'" : 'NULL').' WHERE receipt_id='.(int)$receipt_id, $link);
        }
        gateway_receipt_query('COMMIT', $link);
        $transaction = false;
        return $receipt;
    } finally {
        if ($transaction) mysql_query('ROLLBACK', $link);
        if ($lock_held) mysql_query("SELECT RELEASE_LOCK('$lock')", $link);
    }
}

$form_url = WEB_URL . "invoice/add_receipt.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = implode("','", $his_ststs);

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$lead_id = 0;
$invoice_id = 0;
$receipt_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && $_GET['lead_id'] > 0){
    $lead_id = $_GET['lead_id'];
}

if(isset($_GET['inv_id']) && $_GET['inv_id'] != '' && $_GET['inv_id'] > 0){
    $invoice_id = $_GET['inv_id'];
}

$receipt_id='';
$receipt_date=date('Y-m-d');
$receipt_due_date='';
$receipt_customer_name='';
$receipt_customer_address='';
$receipt_customer_contact='';
$receipt_customer_email='';
$receipt_complex='';
$receipt_sub_division='';
$receipt_unit='';
$receipt_net_amount_paid=0;
$receipt_payment_method='Cash';
$receipt_remarks='';
$status=2;
$msg='';
$legacy_receipt_allocations = false;

$receipt_request = isset($_POST['receipt_id']) ? $_POST['receipt_id'] : (isset($_GET['id']) ? $_GET['id'] : 0);
$requested_receipt_id = empty($receipt_request) ? 0 : filter_var($receipt_request, FILTER_VALIDATE_INT,
    array('options'=>array('min_range'=>1)));
if ($requested_receipt_id === false || !gateway_receipt_can($requested_receipt_id ? 'edit' : 'add', $link)) {
    header('Location: '.WEB_URL.'dashboard.php?ad=acd');
    exit;
}

if (isset($_POST['lead_id'])) {
    try {
        $saved = gateway_receipt_save($_POST, $requested_receipt_id, $created_user_type, $created_user, $link);
    } catch (Exception $exception) {
        $msg = $exception->getMessage();
    }
    if (isset($saved)) {
        if (!$requested_receipt_id && !empty($_POST['invoice_customer_email'])) {
          $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
          $headers.= "MIME-Version: 1.0\r\n";
          $headers.= "From: no-reply@pay143.com \r\n";
          $logo = WEB_URL."img/286-x-98.png";

          $subject="Esmart PMS - Payment Receipt";
          $hd_ln="Greetings from EsmartPMS!!";
          $e_msg="Receipt Created Successfully!";


          $resl_e_tmp = mysql_query("SELECT * FROM email_template WHERE e_tmp_type=4 Order By e_tmp_id Desc Limit 1",$link);
          if($row_e_tmp = mysql_fetch_array($resl_e_tmp)) {
            $subject = $row_e_tmp['e_tmp_sub'];
            $hd_ln = $row_e_tmp['e_tmp_hl'];
            $e_msg = strip_tags($row_e_tmp['e_tmp_msg']);
          }

          $txt = '<div class="gj_mail" style="border: 10px solid #f79219;width: 600px;margin: auto;position: relative;background-color: white;">
              <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
              <div style="padding: 20px;background-color: #14205aeb;color: white;">
                  <h4 style="color: white;margin-top: 0px;">'.$hd_ln.'</h4>

                  <p>Payment Receipt #  : '.$saved['receipt_no'].'</p>
                  <p>Payment Date  : '.date('d-m-Y', strtotime($saved['receipt_date'])).'</p>
                  <p>Tenant Name : '.$saved['receipt_customer_name'].'</p>
                  <p>Premises  : '.$_POST['complex'].'</p>
                  <p>Unit number  : '.$_POST['unit_name'].'</p>
                  <p>Payment Mode  : '.$_POST['receipt_payment_method'].'</p>
                  <p>Description  : '.$_POST['receipt_remarks'].'</p>
                  <p>Being Payment for: Invoice No.  : '.$saved['invoice_code'].'</p>
                  <p>Total Amount Received  : $ '.round($saved['receipt_net_amount_paid'], 2).'</p>

                  <p></p>

                  <div>'.$e_msg.'</div>

                  <p></p>

                  <p>Thanks !!</p>
                  <p>Any queries please contact the support team</p>
                  <p></p>
                  <p>Thanks & Regards,</p>
                  <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
              </div>
          </div>';

          // echo $txt;die;

          // mail('teamadsdev5@gmail.com',$subject,$txt,$headers);
          if(mail($_POST['invoice_customer_email'],$subject,$txt,$headers)) { 
            $msg="Generate & Details mail send Successfully";
          }
        }


        $notice = $requested_receipt_id ? 'up' : 'add';
        header('Location: '.WEB_URL.'invoice/receipt_list.php?m='.$notice
            .'&lead_id='.(int)$saved['lead_id'].'&deal_id='.(int)$saved['deal_id']);
        exit;
    }
}

$complex = '';
$sub_division = '';
$unit_name = '';
$history_type = '';
$row_ids = array();

if ($requested_receipt_id) {
    try {
        $rowcheck = gateway_receipt_find_for_edit($requested_receipt_id, $link);
        $allocations = gateway_receipt_allocations($requested_receipt_id, $link);
    } catch (Exception $exception) {
        http_response_code(404);
        echo '<p class="alert alert-warning">'.htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8').'</p>';
        include '../footer.php';
        exit;
    }
    $legacy_receipt_allocations = count($allocations) !== 1 || (int)$allocations[0]['invoice_id'] <= 0;
  $receipt_id=$rowcheck['receipt_id'];
  $receipt_no=$rowcheck['receipt_no'];
  $lead_id=$rowcheck['lead_id'];
  $deal_id=$rowcheck['deal_id'];
  $receipt_ref_no=$rowcheck['receipt_ref_no'];
  $receipt_date=$rowcheck['receipt_date'];
  $receipt_due_date=$rowcheck['receipt_due_date'];
  $receipt_customer_name=$rowcheck['receipt_customer_name'];
  $receipt_customer_address=$rowcheck['receipt_customer_address'];
  $receipt_customer_contact=$rowcheck['receipt_customer_contact'];
  $receipt_complex=$rowcheck['receipt_complex'];
  $receipt_sub_division=$rowcheck['receipt_sub_division'];
  $receipt_unit=$rowcheck['receipt_unit'];
  $receipt_payment_method=$rowcheck['receipt_payment_method'];
  $receipt_remarks=$rowcheck['receipt_remarks'];
  $status=$rowcheck['status'];
  $receipt_net_amount_paid=$rowcheck['receipt_net_amount_paid'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL.'invoice/add_receipt.php?id='.(int)$receipt_id;
    $complex = $rowcheck['receipt_building_name'];
    $sub_division = $rowcheck['receipt_floor_name'];
    $unit_name = $rowcheck['receipt_unit_name'];
} else {
    $receipt_no = gateway_receipt_next_number($created_user, $link);
    $row_deal=gateway_receipt_booking_context(isset($_GET['deal_id']) ? $_GET['deal_id'] : 0,$lead_id,$invoice_id,$link);

    // print_r($row_deal);die();

    $deal_id = 0;
    $receipt_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $lead_id = $row_deal['checklist_forin_id'];
        $receipt_ref_no = $row_deal['checklist_lead_id'];
        $receipt_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $receipt_customer_address = $row_deal['lead_address'];
        $receipt_customer_contact = $row_deal['checklist_contact_no'];
        $receipt_customer_email = $row_deal['checklist__email'];
        $receipt_complex = $row_deal['histor_building'];
        $receipt_sub_division = $row_deal['history_floor'];
        $receipt_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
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
?>

<style>
    .gj_recp_cus_dets{
         background-color: #dae0ee !important;
    border-radius: 10px !important;
    box-shadow:none !important;
    margin-bottom:10px !important;
    }
     .gj_recp_cus_dets p{
        font-size:16px;
        font-weight:500;
        color:#000;
        line-height:26px;
    }
      
    .inv-add thead th {
  background: #102967;
    color: #fff;
    font-size: 16px !important;
    font-weight: 600;
    text-transform: uppercase;
    text-align: center;
    padding: 8px 15px !important;
    border: 1px solid #dddddd54 !important;
    line-height: normal !important;
    vertical-align: middle !important;
}
 .inv-add tbody td {
   padding: 12px 15px !important;
      padding: 12px 15px !important;
    font-size: 16px !important;
    color: #333;
    border: 1px solid #ddd !important;
    vertical-align: middle;
    text-align: center;
    vertical-align: middle !important;
}

.gj_net_paid_row {
       background: linear-gradient(135deg, #91a5d4, #9ab1ea);
}

.gj_net_paid_row th {
    background: transparent;
    color: #fff;
    font-size: 16px !important;
    font-weight: 600 !important;
    padding: 8px 15px !important;
     vertical-align: middle !important;
    border: 1px solid #1e7e34;
}

.gj_net_paid_row th p {
    margin: 0;
    color: #fff;
    font-size: 18px;
    font-weight: 700;
}

.gj_net_amt_paid {
    font-size: 20px;
    font-weight: 800;
}
.box-body .form-group select, .box-body .form-group input,.box-body .form-group textarea {
    height: 42px;
    border: 1px solid #ccc;
    border-radius: 10px !important;
}
.box-body .form-group textarea{
    outline:0 !important;
}
.gj_note_inf{
   text-align: center;
    color: #d63232;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px !important;
}
</style>
<section class="content-header">
  <h1>Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Receipt</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_recp_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
        <div class="box-header">
        </div>
        
        <form id="recp_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="receipt_id" value="<?php echo $receipt_id; ?>">
            <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
            <input type="hidden" name="deal_id" value="<?php echo (int)$deal_id; ?>">
            <input type="hidden" name="invoice_id" value="<?php echo (int)$invoice_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="receipt_no">Receipt No :</label>

                                    <input type="text" name="receipt_no" id="receipt_no" value="<?php echo $receipt_no; ?>" readonly>                      
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_date">Receipt Date :</label>

                                    <input type="date" name="receipt_date" id="receipt_date" value="<?php echo $receipt_date; ?>">                      
                                </div>
                            </div>

                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_due_date">Due Date :</label>

                                    <input type="date" name="receipt_due_date" id="receipt_due_date" value="<?php echo $receipt_due_date; ?>">
                                </div>
                            </div> -->

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_ref_no">Reference Code :</label>

                                    <input type="text" name="receipt_ref_no" id="receipt_ref_no" value="<?php echo $receipt_ref_no; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status :</label>

                                    <select name="status" id="status">
                                        <option value=""> Select Status</option>
                                        <option <?php if($status==1){echo 'selected';}?> value="1"> Open</option>
                                        <option <?php if($status==2){echo 'selected';}?> value="2"> Close</option>
                                    </select> 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="gj_recp_cus_dets">
                            <input type="hidden" value="<?php echo $receipt_customer_name; ?>" name="receipt_customer_name">
                            <input type="hidden" value="<?php echo $receipt_customer_address; ?>" name="receipt_customer_address">
                            <input type="hidden" value="<?php echo $receipt_customer_contact; ?>" name="receipt_customer_contact">
                            <input type="hidden" value="<?php echo $receipt_customer_email; ?>" name="receipt_customer_email">

                            <p class="gj_recp_cus_data">Customer Name : <span><?php echo $receipt_customer_name; ?></span></p>
                            <p class="gj_recp_cus_data">Address : <span><?php echo $receipt_customer_address; ?></span></p>
                            <p class="gj_recp_cus_data">Contact No : <span><?php echo $receipt_customer_contact; ?></span></p>

                            <input type="hidden" name="receipt_complex" value="<?php echo $receipt_complex; ?>">
                            <input type="hidden" name="receipt_sub_division" value="<?php echo $receipt_sub_division; ?>">
                            <input type="hidden" name="receipt_unit" value="<?php echo $receipt_unit; ?>" class="gj_recp_unit">

                            <input type="hidden" name="complex" value="<?php echo $complex; ?>" class="gj_complex">
                            <input type="hidden" name="sub_division" value="<?php echo $sub_division; ?>" class="gj_sub_division">
                            <input type="hidden" name="unit_name" value="<?php echo $unit_name; ?>" class="gj_unit_name">

                            <p class="gj_recp_cmlx_data">Complex : <span><?php echo $complex; ?></span></p>
                            <p class="gj_recp_cmlx_data">Sub Division : <span><?php echo $sub_division; ?></span></p>
                            <p class="gj_recp_cmlx_data">Unit : <span></span><?php echo $unit_name; ?></p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_recp_itm_table table-responsive">
                            <table class="table table-striped table-bordered inv-add">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice No</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Amount to Pay</th>
                                    </tr>
                                </thead>

                                <tbody class="gj_recp_tbdy">
                                    <?php
                                    $invoice_scope = gateway_receipt_building_scope('b');
                                    $booking_scope = gateway_receipt_invoice_filter($deal_id, $lead_id);
                                    $invoice_join = "LEFT JOIN tbl_add_unit u ON u.uid=a.invoice_unit
                                        LEFT JOIN tbl_add_building_info b ON b.bldid=COALESCE(NULLIF(a.invoice_complex,0), NULLIF(u.building_id,0), ".(int)$receipt_complex.")";
                                    $paid_sql = "SELECT SUM(p.amount_paid) FROM receipt_details p JOIN receipt pr ON pr.receipt_id=p.receipt_id
                                        WHERE p.invoice_id=a.invoice_id AND COALESCE(p.is_delete,0)<>1 AND COALESCE(pr.is_delete,0)<>1";
                                    if ($requested_receipt_id) {
                                        $result_ids = mysql_query("SELECT a.*, r.amount_paid, ($paid_sql) AS allocated
                                            FROM receipt_details r JOIN invoice a ON a.invoice_id=r.invoice_id $invoice_join
                                            WHERE r.receipt_id=".(int)$receipt_id." AND COALESCE(r.is_delete,0)<>1 AND ($invoice_scope)
                                            ORDER BY r.receipt_detail_id", $link);
                                    } else {
                                        $selected_filter = $invoice_id ? 'AND a.invoice_id='.(int)$invoice_id : '';
                                        $result_ids = mysql_query("SELECT a.*, ($paid_sql) AS allocated FROM invoice a $invoice_join
                                            WHERE $booking_scope AND ($invoice_scope) $selected_filter AND a.status IN (1,3)
                                              AND COALESCE(a.is_delete,0)<>1", $link);
                                    }
                                    if ($requested_receipt_id && $legacy_receipt_allocations) { ?>
                                        <tr><td colspan="6">This historical receipt retains its original payment allocations.</td></tr>
                                    <?php }
                                    while ($result_ids && ($value = mysql_fetch_assoc($result_ids))) {
                                        $invoice_key = (int)$value['invoice_id'];
                                        $recorded_paid = $requested_receipt_id ? (float)$value['amount_paid'] : 0;
                                        $available = round(max(0, (float)$value['invoice_net_total'] - (float)$value['allocated'] + $recorded_paid), 2); ?>
                                        <tr<?php echo gateway_receipt_allows_voucher(gateway_receipt_invoice_layout($invoice_key, $link)) ? ' data-voucher="1"' : ''; ?>>
                                            <td>
                                                <?php if (!$legacy_receipt_allocations) { ?>
                                                    <input type="checkbox" <?php if ($requested_receipt_id || mysql_num_rows($result_ids) === 1) echo 'checked'; ?>
                                                        name="invoice_dets_id[<?php echo $invoice_key; ?>]"
                                                        value="<?php echo $invoice_key; ?>" class="gj_recp_itm_id"
                                                        <?php if ($requested_receipt_id) echo 'disabled'; ?>>
                                                    <?php if ($requested_receipt_id) { ?>
                                                        <input type="hidden" name="invoice_dets_id[<?php echo $invoice_key; ?>]" value="<?php echo $invoice_key; ?>">
                                                        <input type="hidden" name="original_amount_paid" value="<?php echo number_format($recorded_paid, 2, '.', ''); ?>">
                                                    <?php } ?>
                                                <?php } ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($value['invoice_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo gateway_invoice_format_date($value['invoice_due_date'], 'd F Y'); ?></td>
                                            <td><?php $statuses = array(1=>'Unpaid',2=>'Paid',3=>'Partial'); echo isset($statuses[$value['status']]) ? $statuses[$value['status']] : ''; ?></td>
                                            <td>$ <span class="gj_recp_amt"><?php echo number_format($available, 2, '.', ''); ?></span></td>
                                            <td>
                                                <?php if ($legacy_receipt_allocations) { ?>
                                                    $ <?php echo number_format($recorded_paid, 2); ?>
                                                <?php } else { ?>
                                                    <input type="text" name="amount_paid[<?php echo $invoice_key; ?>]" class="gj_recp_itm_rate"
                                                        value="<?php echo number_format($requested_receipt_id ? $recorded_paid : $available, 2, '.', ''); ?>">
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                   <tr class="gj_net_paid_row">
    <th colspan="5">Net Amount Paid :</th>
    <th>
        <p>$ <span class="gj_net_amt_paid"><?php echo $receipt_net_amount_paid; ?></span></p>
        <input value="<?php echo $receipt_net_amount_paid; ?>" type="hidden" name="receipt_net_amount_paid" class="gj_net_amt_paid_val">
    </th>
</tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="gj_note_inf">Note : Select the Invoices to get added on the Receipt</p>
                    </div>
                </div>

                <?php /* Receipt template (2026-12-16): Tax Receipt or Voucher Receipt for Tax Invoice invoices. */
                if (gateway_receipt_template_supported($link)) {
                    $gw_receipt_template = isset($_POST['receipt_template']) ? (string)$_POST['receipt_template']
                        : (isset($rowcheck['receipt_template']) ? (string)$rowcheck['receipt_template'] : '');
                    $gw_receipt_template = $gw_receipt_template === 'voucher' ? 'voucher' : 'tax'; ?>
                <div class="row gw-rt" id="gwReceiptTemplate" hidden>
                    <div class="col-md-12">
                        <input type="hidden" name="receipt_template_posted" value="1">
                        <label class="gw-rt-label">Receipt Template :</label>
                        <div class="gw-rt-opts">
                            <label class="gw-rt-opt"><input type="radio" name="receipt_template" value="tax"<?php echo $gw_receipt_template === 'tax' ? ' checked' : ''; ?>>
                                <span><b>Tax Receipt</b><small>Official receipt with company header and VAT No.</small></span></label>
                            <label class="gw-rt-opt"><input type="radio" name="receipt_template" value="voucher"<?php echo $gw_receipt_template === 'voucher' ? ' checked' : ''; ?>>
                                <span><b>Voucher Receipt</b><small>Same layout titled Voucher Receipt, with Date Paid and Verified by</small></span></label>
                        </div>
                        <p class="gw-rt-note">Shown because the selected invoice uses the Tax Invoice template.</p>
                    </div>
                </div>
                <style>
                    .gw-rt[hidden]{display:none!important}
                    .gw-rt{margin:6px 0 14px}
                    .gw-rt-label{display:block;font-weight:600;margin-bottom:6px}
                    .gw-rt-opts{display:flex;flex-wrap:wrap;gap:10px}
                    .gw-rt-opt{display:flex!important;align-items:flex-start;gap:9px;margin:0!important;padding:10px 14px;border:1px solid #d5deea;border-radius:7px;background:#fff;cursor:pointer;font-weight:400!important;min-width:260px}
                    .gw-rt-opt input{margin:3px 0 0!important}
                    .gw-rt-opt b{display:block;color:#1e293b}
                    .gw-rt-opt small{color:#64748b}
                    .gw-rt-opt:has(input:checked){border-color:#364978;background:#eef2f9}
                    .gw-rt-note{margin:6px 0 0;font-size:12px;color:#64748b}
                </style>
                <script>
                (function () {
                    var box = document.getElementById('gwReceiptTemplate');
                    function sync() {
                        var show = false;
                        Array.prototype.forEach.call(document.querySelectorAll('.gj_recp_tbdy tr[data-voucher="1"]'), function (tr) {
                            var c = tr.querySelector('.gj_recp_itm_id');
                            if (!c || c.checked) show = true;
                        });
                        box.hidden = !show;
                    }
                    document.addEventListener('change', function (e) { if (e.target.classList && e.target.classList.contains('gj_recp_itm_id')) sync(); });
                    sync();
                })();
                </script>
                <?php } ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="receipt_payment_method">Payment Mode :</label>

                            <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
                            <select class="form-control" name="receipt_payment_method" id="receipt_payment_method">
                                <option value="">Select Payment Mode</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if($receipt_payment_method==$inv_pm_row['mode_name']){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="receipt_remarks">Remarks :</label>

                            <textarea name="receipt_remarks" id="receipt_remarks" rows="5"><?php echo $receipt_remarks; ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="created_user_type">User stamp :</label>

                            <?php  
                              if($created_user && $created_user_type) {
                                if($created_user_type == 1) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_admin WHERE aid =".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['name'].' (Developer)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 2) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_owner WHERE ownid =".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['o_name'].' (Owner)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 3) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_employee WHERE eid = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['e_name'].' (Employee)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 4) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_rent WHERE rid = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['r_full_name'].' (Renter)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 5) {
                                  $sql_usr=mysql_query("SELECT * FROM tblsuper_admin WHERE user_id = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['name'].' (Super Admin)" name="crte_user">';
                                  } 
                                } else {
                                  echo '<input type="text" readonly value="" name="crte_user">';
                                }
                              }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="button" class="gj_recp_submit_but btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    var legacyAllocations = <?php echo $legacy_receipt_allocations ? 'true' : 'false'; ?>;
    function calculate() {
        if (legacyAllocations) return;
        var tot_amt = 0;
        $(".gj_recp_itm_rate").each(function () {
            if ($(this).closest('tr').find('.gj_recp_itm_id').is(':checked')) {
                tot_amt += parseFloat($(this).val()) || 0;
            }
        });

        tot_amt = tot_amt.toFixed(2);        
        $('.gj_net_amt_paid').text(tot_amt);
        $('.gj_net_amt_paid_val').val(tot_amt);
    }

    calculate();

    $('body').on('keyup', '.gj_recp_itm_rate', function(event){
        if($(this).closest('tr').find('.gj_recp_amt').text()) {
            if($(this).val() <= parseFloat($(this).closest('tr').find('.gj_recp_amt').text())) {
                calculate();
            } else {
                $(this).val(parseFloat($(this).closest('tr').find('.gj_recp_amt').text()));
                calculate();
                alert('Amount to Pay must be less than or equal to the Invoice Amount');
            }
        }
    });

    $('body').on('change', '.gj_recp_itm_id', function(){
        if (this.checked) $('.gj_recp_itm_id').not(this).prop('checked', false);
        calculate();
    });

    $('body').on('click', '.gj_recp_submit_but', function(event){
        if (!legacyAllocations && $('.gj_recp_itm_id:checked').length !== 1) {
            alert('Select one invoice for this receipt.');
            return;
        }
        $.confirm({
            title: '',
            content: 'Please confirm and verify all the data before submission!',
            icon: 'fa fa-exclamation',
            theme: 'modern',
            closeIcon: true,
            animation: 'scale',
            type: 'purple',
            buttons: {
                Ok: function(){
                    $('#recp_form').submit();
                    // window.location.reload();
                },Cancel: function(){
                    
                }
            }
        });

        /*var iAnswer = confirm("Please confirm and verify all the data before submission");
        if(iAnswer){
            $('#recp_form').submit();
        }*/
    });

    $('body').on('change', '#receipt_due_date', function(event){
        if($(this).val() && $(this).val() < $('#receipt_date').val()) {
            alert('Due Date Greater than of Issue Date');
            $(this).val($('#receipt_date').val());
        }
    });
</script>


<?php include('../footer.php'); ?>
