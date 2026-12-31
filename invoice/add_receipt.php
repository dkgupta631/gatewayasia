<?php require_once __DIR__ . '/../php_compat.php'; 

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
        if(($booking && gw_num($booking)!=(int)$keys['checlist_his_id']) || ($party && gw_num($party)!=(int)$keys['checklist_forin_id'] && gw_num($party)!=(int)$keys['checlist_his_id']))return false;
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
    if (gw_num($role) > 5) { require_once __DIR__.'/../gw_staff_access.php'; return gw_staff_building_scope($alias.'.bldid'); }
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
    if (!gw_is_numeric($value) || !is_finite((float)$value) || gw_round((float)$value, 2) <= 0) {
        throw new DomainException('Enter the amount paid for the selected invoice.');
    }
    return gw_round((float)$value, 2);
}

function gateway_receipt_posted_invoice($selected) {
    $id = is_array($selected) && gw_count($selected) === 1
        ? filter_var(gw_reset($selected), FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1))) : false;
    if ($id === false) throw new DomainException('Select one invoice for this receipt.');
    return $id;
}

function gateway_receipt_next_number($user_id, $link) {
    $user_id = (int)$user_id;
    $settings = mysql_fetch_assoc(gateway_receipt_query("SELECT prefix,scode FROM prefix_settings
        WHERE menu_name='invoice' AND uid=$user_id LIMIT 1", $link));
    $base = ($settings && $settings['prefix'] !== '' ? $settings['prefix'] : 'PAY').'/'.gw_date('Y').'-';
    $prefix = mysql_real_escape_string($base, $link);
    $suffix = "SUBSTRING(receipt_no, CHAR_LENGTH('$prefix')+1)";
    $sequence = mysql_fetch_assoc(gateway_receipt_query("SELECT MAX(CAST($suffix AS UNSIGNED)) AS last_number FROM receipt
        WHERE LEFT(receipt_no, CHAR_LENGTH('$prefix'))='$prefix' AND $suffix REGEXP '^[0-9]+$'", $link));
    $start = $settings ? gw_max(1, (int)$settings['scode']) : 1;
    return $base.sprintf('%06d', gw_max($start, (int)$sequence['last_number'] + 1));
}

function gateway_receipt_fields($fields, $link) {
    $assignments = array();
    foreach ($fields as $field => $value) $assignments[] = $field."='".mysql_real_escape_string((string)$value, $link)."'";
    return gw_implode(',', $assignments);
}

function gateway_receipt_check_payment($invoice, $payment, $previous_receipt_id, $link) {
    if ((int)$invoice['is_delete'] === 1) throw new DomainException('Payments cannot be changed on a void invoice.');
    $other_payments = gateway_invoice_payment_total((int)$invoice['invoice_id'], $link, $previous_receipt_id);
    $available = gw_round(gw_max(0, (float)$invoice['invoice_net_total'] - gw_num($other_payments)), 2);
    if (gw_rel($payment , '>',  $available)) throw new DomainException('The payment exceeds the outstanding invoice balance.');
}

function gateway_receipt_refresh_balances($invoice, $link) {
    $invoice_id = (int)$invoice['invoice_id'];
    $paid = gateway_invoice_payment_total($invoice_id, $link);
    $balance = gw_round(gw_max(0, (float)$invoice['invoice_net_total'] - gw_num($paid)), 2);
    $status = gw_num($balance) <= 0 ? 2 : (gw_num($paid) > 0 ? 3 : 1);
    $complete = $status === 2 ? 1 : 2;
    $paid_sql = gw_number_format($paid, 2, '.', '');
    $balance_sql = gw_number_format($balance, 2, '.', '');
    gateway_receipt_query("UPDATE invoice SET receipt_amount=$paid_sql, balance_amount=$balance_sql, status=$status,
        invoice_complete=$complete WHERE invoice_id=$invoice_id", $link);

    gateway_invoice_refresh_receipt_statuses($invoice_id, $link);
}

function gateway_receipt_save($posted, $receipt_id, $user_type, $user_id, $link) {
    $existing = gw_num($receipt_id) > 0;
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
            $timestamp = empty($posted['receipt_date']) ? time() : gw_strtotime($posted['receipt_date']);
            if ($timestamp === false) throw new DomainException('Enter a valid receipt date.');
            $fields['receipt_date'] = $fields['receipt_due_date'] = gw_date('Y-m-d', $timestamp);
        }

        if ($existing) {
            $receipt = gateway_receipt_find_for_edit($receipt_id, $link);
            $initial = gateway_receipt_allocations($receipt_id, $link);
            $has_single = gw_count($initial) === 1 && (int)$initial[0]['invoice_id'] > 0;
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
            if ($has_single && (gw_count($allocations) !== 1 || $allocations[0]['receipt_detail_id'] !== $initial[0]['receipt_detail_id']
                || (int)$allocations[0]['invoice_id'] !== $invoice_id)) {
                throw new DomainException('The receipt allocations changed. Reload the receipt and try again.');
            }

            $payment_changed = false;
            if ($has_single && !empty($selected) && isset($amounts[gw_key($selected)])) {
                $submitted = $amounts[gw_key($selected)];
                $old_amount = gw_round((float)$allocations[0]['amount_paid'], 2);
                $original = isset($posted['original_amount_paid']) && gw_is_numeric($posted['original_amount_paid'])
                    ? gw_round((float)$posted['original_amount_paid'], 2) : gw_round((float)$initial[0]['amount_paid'], 2);
                // Keep the original allocation row so adjustment references remain valid.
                if (!gw_is_numeric($submitted) || gw_round((float)$submitted, 2) !== $original) {
                    if ($old_amount !== $original) {
                        throw new DomainException('The payment changed. Reload the receipt and try again.');
                    }
                    $payment = gateway_receipt_amount($submitted);
                    gateway_receipt_check_payment($invoice, $payment, $receipt_id, $link);
                    $payment_value = gw_number_format($payment, 2, '.', '');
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
            $key = gw_key($selected);
            $payment = gateway_receipt_amount(isset($amounts[$key]) ? $amounts[$key] : '');
            $booking = gateway_receipt_booking_context(isset($posted['deal_id']) ? $posted['deal_id'] : 0,
                $posted['lead_id'], $invoice_id, $link);
            if (!$booking || empty($booking['history_unit'])) throw new DomainException('Select a valid contract and invoice before adding a receipt.');
            $invoice = gateway_receipt_lock_invoice($invoice_id, $booking['histor_building'], $link);
            $scope = gateway_receipt_invoice_filter($booking['checlist_his_id'], $booking['checklist_forin_id']);
            $assigned = gateway_receipt_query("SELECT a.invoice_id FROM invoice a WHERE a.invoice_id=$invoice_id AND $scope", $link);
            if (!mysql_num_rows($assigned)) throw new DomainException('The selected invoice does not belong to this contract.');
            gateway_receipt_check_payment($invoice, $payment, 0, $link);
            $payment_value = gw_number_format($payment, 2, '.', '');
            $fields = gw_num($fields) + gw_num( array(
                'receipt_no'=>gateway_receipt_next_number($user_id, $link), 'invoice_no'=>$invoice_id,
                'lead_id'=>(int)$booking['checklist_forin_id'], 'deal_id'=>(int)$booking['checlist_his_id'],
                'receipt_ref_no'=>$posted['receipt_ref_no'], 'receipt_customer_name'=>gw_trim($booking['checklist_salutation'].' '.$booking['checklist_name']),
                'receipt_customer_address'=>$booking['lead_address'], 'receipt_customer_contact'=>$booking['checklist_contact_no'],
                'receipt_complex'=>(int)$booking['histor_building'], 'receipt_sub_division'=>(int)$booking['history_floor'],
                'receipt_unit'=>(int)$booking['history_unit'], 'receipt_net_amount_paid'=>$payment_value,
                'created_user_type'=>$user_type, 'created_user'=>$user_id
            ));
            gateway_receipt_query('INSERT INTO receipt SET '.gateway_receipt_fields($fields, $link), $link);
            $receipt_id = mysql_insert_id($link);
            gateway_receipt_query("INSERT INTO receipt_details (receipt_id,invoice_id,amount_paid)
                VALUES ($receipt_id,$invoice_id,$payment_value)", $link);
            gateway_receipt_refresh_balances($invoice, $link);
            $receipt = gw_num($fields) + array('receipt_id'=>$receipt_id, 'invoice_code'=>$invoice['invoice_no']);
        }
        // Receipt template: one of those offered for this invoice (biller profile); a multi-invoice receipt keeps its own.
        if (isset($posted['receipt_template']) && gateway_receipt_template_supported($link)
            && isset($invoice['invoice_id']) && (int)$invoice['invoice_id'] > 0) {
            $template = is_string($posted['receipt_template']) ? $posted['receipt_template'] : '';
            $saved_template = mysql_fetch_assoc(gateway_receipt_query('SELECT receipt_template FROM receipt WHERE receipt_id='.(int)$receipt_id, $link));
            $templates = gateway_receipt_invoice_templates((int)$invoice['invoice_id'], $saved_template['receipt_template'], $link);
            if (!isset($templates['options'][$template])) throw new DomainException('Choose a valid receipt template.');
            gateway_receipt_query("UPDATE receipt SET receipt_template='$template' WHERE receipt_id=".(int)$receipt_id, $link);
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
$his_ststs = gw_implode("','", $his_ststs);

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

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

if(isset($_GET['inv_id']) && $_GET['inv_id'] != '' && gw_num($_GET['inv_id']) > 0){
    $invoice_id = $_GET['inv_id'];
}

$receipt_id='';
$receipt_date=gw_date('Y-m-d');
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
                  <p>Payment Date  : '.gw_date('d-m-Y', gw_strtotime($saved['receipt_date'])).'</p>
                  <p>Tenant Name : '.$saved['receipt_customer_name'].'</p>
                  <p>Premises  : '.$_POST['complex'].'</p>
                  <p>Unit number  : '.$_POST['unit_name'].'</p>
                  <p>Payment Mode  : '.$_POST['receipt_payment_method'].'</p>
                  <p>Description  : '.$_POST['receipt_remarks'].'</p>
                  <p>Being Payment for: Invoice No.  : '.$saved['invoice_code'].'</p>
                  <p>Total Amount Received  : $ '.gw_round($saved['receipt_net_amount_paid'], 2).'</p>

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


        // A new receipt opens in its chosen template; an edited one returns to the list.
        if (!$requested_receipt_id) {
            header('Location: '.WEB_URL.'invoice/view_receipt.php?m=add&id='.(int)$saved['receipt_id']);
            exit;
        }
        $notice = 'up';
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
        echo '<p class="alert alert-warning">'.gw_htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8').'</p>';
        include '../footer.php';
        exit;
    }
    $legacy_receipt_allocations = gw_count($allocations) !== 1 || (int)$allocations[0]['invoice_id'] <= 0;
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
    $form_booking = isset($_GET['deal_id']) ? $_GET['deal_id'] : 0;
    if (isset($_POST['lead_id'])) {
        // Not saved (see $msg): show the same form again with what was entered.
        $form_booking = isset($_POST['deal_id']) ? (int)$_POST['deal_id'] : 0;
        $lead_id = (int)$_POST['lead_id'];
        $invoice_id = isset($_POST['invoice_id']) ? (int)$_POST['invoice_id'] : 0;
        $posted_date = isset($_POST['receipt_date']) ? gw_strtotime($_POST['receipt_date']) : false;
        if ($posted_date !== false) $receipt_date = gw_date('Y-m-d', $posted_date);
        if (isset($_POST['receipt_payment_method'])) $receipt_payment_method = $_POST['receipt_payment_method'];
        if (isset($_POST['receipt_remarks'])) $receipt_remarks = gw_htmlspecialchars($_POST['receipt_remarks'], ENT_QUOTES, 'UTF-8');
    }
    $row_deal=gateway_receipt_booking_context($form_booking,$lead_id,$invoice_id,$link);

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
/* Generate Receipt: same navy / light-card look as the contract's Auto Invoice section. */
.gw-rc{max-width:1280px;margin:0 auto;color:#1e293b}
.gw-rc *{box-sizing:border-box}
.gw-rc-head{display:flex;align-items:center;gap:14px;padding:14px 20px;border-radius:10px;background:#364978;color:#fff}
.gw-rc-icon{display:flex;align-items:center;justify-content:center;flex:0 0 40px;height:40px;border-radius:9px;background:rgba(255,255,255,.14);font-size:18px}
.gw-rc-head h2{margin:0;color:#fff;font-size:19px;font-weight:700;line-height:1.3}
.gw-rc-head p{margin:0;color:#d5ddee;font-size:13px}
.gw-rc-no{margin-left:auto;padding:7px 14px;border-radius:8px;background:rgba(255,255,255,.14);font-size:15px;font-weight:700;white-space:nowrap}
.gw-rc-error{margin-top:14px;padding:11px 16px;border:1px solid #fecaca;border-left:4px solid #dc2626;border-radius:8px;background:#fef2f2;color:#991b1b;font-size:14px;font-weight:600}
.gw-rc-top{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(0,1fr);gap:16px}
.gw-rc-card{margin-top:16px;border:1px solid #e3e8f0;border-radius:10px;background:#fff;box-shadow:0 2px 8px rgba(23,61,114,.05);overflow:hidden}
.gw-rc-card>h3{margin:0;padding:12px 18px;border-bottom:1px solid #e3e8f0;background:#f8fafc;color:#364978;font-size:15px;font-weight:700;line-height:1.4}
.gw-rc-card>h3 i{width:20px;margin-right:6px}
.gw-rc-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 18px;padding:18px}
.gw-rc-wide{grid-column:1/-1}
.gw-rc-grid label{display:block;margin:0 0 6px!important;color:#475569;font-size:12px!important;font-weight:600!important;letter-spacing:.4px;text-transform:uppercase}
.gw-rc .gw-rc-grid input,.gw-rc .gw-rc-grid select,.gw-rc .gw-rc-grid textarea,.gw-rc .gj_recp_itm_rate{width:100%!important;height:42px!important;margin:0!important;padding:8px 12px!important;border:1px solid #cbd5e1!important;border-radius:8px!important;background-color:#fff;color:#1e293b!important;font-size:14px!important;line-height:1.5;box-shadow:none!important}
.gw-rc .gw-rc-grid textarea{height:88px!important;resize:vertical}
.gw-rc .gw-rc-grid input[readonly]{background-color:#f1f5f9;color:#475569!important}
.gw-rc .gw-rc-grid select{padding-right:36px!important;-webkit-appearance:none;-moz-appearance:none;appearance:none;cursor:pointer;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%23364978' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M1 1.5l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 13px center!important}
.gw-rc .gw-rc-grid select:disabled{background-color:#f1f5f9!important;cursor:not-allowed}
.gw-rc .gw-rc-grid input:focus,.gw-rc .gw-rc-grid select:focus,.gw-rc .gw-rc-grid textarea:focus,.gw-rc .gj_recp_itm_rate:focus{border-color:#364978!important;outline:0;box-shadow:0 0 0 3px rgba(54,73,120,.15)!important}
.gw-rc-customer{margin:0;padding:8px 18px}
.gw-rc-customer>div{display:flex;gap:12px;padding:9px 0;border-bottom:1px solid #f1f5f9;font-size:14px}
.gw-rc-customer>div:last-child{border-bottom:0}
.gw-rc-customer dt{flex:0 0 104px;color:#64748b;font-weight:500}
.gw-rc-customer dd{flex:1;min-width:0;margin:0;font-weight:600;overflow-wrap:anywhere}
.gw-rc-table{width:100%;margin:0;border-collapse:collapse}
.gw-rc-table thead th{padding:11px 16px!important;border:0!important;background:#364978!important;color:#fff!important;font-size:12px!important;font-weight:600;letter-spacing:.4px;text-align:left;text-transform:uppercase;white-space:nowrap}
.gw-rc-table tbody td{padding:12px 16px!important;border:0!important;border-bottom:1px solid #e3e8f0!important;background:#fff;color:#1e293b;font-size:14px!important;text-align:left;vertical-align:middle!important}
.gw-rc-table th:first-child,.gw-rc-table td:first-child{width:52px;text-align:center!important}
.gw-rc-table td:last-child,.gw-rc-table thead th:last-child{width:230px}
.gw-rc-table tbody td.gw-rc-paid{color:#15803d;font-weight:600}.gw-rc-table tbody td.gw-rc-due{color:#b91c1c;font-weight:600}
.gw-rc-table .gj_recp_itm_id{position:static!important;width:17px!important;height:17px!important;margin:0!important;accent-color:#364978;cursor:pointer}
.gw-rc-table .gj_recp_itm_rate{text-align:right;font-weight:600}
.gw-rc-table .gj_net_paid_row th{padding:14px 16px!important;border:0!important;background:#eef2f9!important;color:#364978!important;font-size:14px!important;font-weight:700;text-align:right!important}
.gw-rc-table .gj_net_paid_row p{margin:0;color:#364978;font-size:20px;font-weight:700}
.gw-rc-actions{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin:16px 0 24px;padding:14px 18px;border:1px solid #e3e8f0;border-radius:10px;background:#fff}
.gw-rc-actions p{flex:1 1 260px;margin:0;color:#64748b;font-size:13px}
.gw-rc .gw-rc-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:auto;height:42px;margin:0;padding:0 22px;border:1px solid #364978;border-radius:8px;background:#fff;color:#364978;font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;cursor:pointer;box-shadow:none}
/* !important: AdminLTE.css forces a dark background and no border on every button:hover. */
.gw-rc .gw-rc-btn{transition:background-color .15s,color .15s,box-shadow .15s}
.gw-rc .gw-rc-btn:hover{border:1px solid #364978!important;background:#364978!important;color:#fff!important;box-shadow:0 3px 10px rgba(54,73,120,.25)}
.gw-rc .gw-rc-btn:focus{outline:0}
.gw-rc .gw-rc-btn:focus-visible,.gw-rc-popup-x:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(54,73,120,.3)}
.gw-rc .gw-rc-btn.is-primary{border-color:#16a34a;background:#16a34a;color:#fff}
.gw-rc .gw-rc-btn.is-primary:hover{border-color:#15803d!important;background:#15803d!important;box-shadow:0 3px 10px rgba(21,128,61,.28)}
.gw-rc-popup{width:min(940px,calc(100vw - 24px));max-width:none;height:calc(100vh - 40px);max-height:none;margin:auto;padding:0;border:0;border-radius:12px;background:#fff;box-shadow:0 20px 60px rgba(15,23,42,.35);overflow:hidden}
.gw-rc-popup[open]{display:flex;flex-direction:column}
.gw-rc-popup::backdrop{background:rgba(15,23,42,.55)}
.gw-rc-popup-head{display:flex;align-items:center;gap:12px;padding:10px 18px;background:#364978}
.gw-rc-popup-head .gw-rc-icon{flex-basis:34px;height:34px;color:#fff;font-size:15px}
.gw-rc-popup-head h3{margin:0;color:#fff;font-size:17px;font-weight:700}
.gw-rc-popup-x{width:34px;height:34px;margin-left:auto;padding:0;border:0;border-radius:8px;background:rgba(255,255,255,.14);color:#fff;font-size:24px;line-height:1;cursor:pointer}
.gw-rc .gw-rc-popup-x:hover{background:rgba(255,255,255,.3)!important;color:#fff}
.gw-rc-popup-body{position:relative;flex:1;min-height:0;background:#f1f5f9}
.gw-rc-popup-body iframe{position:relative;display:block;width:100%;height:100%;border:0;opacity:0}
.gw-rc-popup-body.is-ready iframe{opacity:1}
.gw-rc-popup-loading{position:absolute;top:40%;width:100%;margin:0;color:#64748b;text-align:center}
.gw-rc-popup-body.is-ready .gw-rc-popup-loading{display:none}
.gw-rc-popup-foot{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:10px;padding:12px 18px;border-top:1px solid #e3e8f0;background:#fff}
.gw-rc-popup-foot span{flex:1 1 180px;color:#64748b;font-size:13px}
@media(max-width:991px){.gw-rc-top{grid-template-columns:minmax(0,1fr);gap:0}}
@media(max-width:600px){.gw-rc-grid{grid-template-columns:minmax(0,1fr)}.gw-rc-head{flex-wrap:wrap}.gw-rc-no{margin-left:0}.gw-rc-actions .gw-rc-btn{flex:1 1 auto}}
</style>
<?php $gw_h = function ($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8', false); }; ?>
<section class="content-header">
  <h1>Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active"><?php echo $requested_receipt_id ? 'Edit Receipt' : 'Generate Receipt'; ?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content">
<form id="recp_form" class="gw-rc" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="receipt_id" value="<?php echo $receipt_id; ?>">
    <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
    <input type="hidden" name="deal_id" value="<?php echo (int)$deal_id; ?>">
    <input type="hidden" name="invoice_id" value="<?php echo (int)$invoice_id; ?>">
    <input type="hidden" name="receipt_no" value="<?php echo $gw_h($receipt_no); ?>">
    <input type="hidden" name="receipt_customer_name" value="<?php echo $gw_h($receipt_customer_name); ?>">
    <input type="hidden" name="receipt_customer_address" value="<?php echo $gw_h($receipt_customer_address); ?>">
    <input type="hidden" name="receipt_customer_contact" value="<?php echo $gw_h($receipt_customer_contact); ?>">
    <input type="hidden" name="receipt_customer_email" value="<?php echo $gw_h($receipt_customer_email); ?>">
    <input type="hidden" name="receipt_complex" value="<?php echo $gw_h($receipt_complex); ?>">
    <input type="hidden" name="receipt_sub_division" value="<?php echo $gw_h($receipt_sub_division); ?>">
    <input type="hidden" name="receipt_unit" value="<?php echo $gw_h($receipt_unit); ?>">
    <input type="hidden" name="complex" value="<?php echo $gw_h($complex); ?>">
    <input type="hidden" name="sub_division" value="<?php echo $gw_h($sub_division); ?>">
    <input type="hidden" name="unit_name" value="<?php echo $gw_h($unit_name); ?>">

    <header class="gw-rc-head">
        <span class="gw-rc-icon"><i class="fa fa-file-text-o"></i></span>
        <div>
            <h2><?php echo $requested_receipt_id ? 'Edit Receipt' : 'Generate Receipt'; ?></h2>
            <p>Choose the template, check the amount, then preview the receipt.</p>
        </div>
        <span class="gw-rc-no"><?php echo $gw_h($receipt_no); ?></span>
    </header>
    <?php if ($msg !== '') { ?><div class="gw-rc-error" role="alert"><?php echo $gw_h($msg); ?></div><?php } ?>

    <div class="gw-rc-top">
        <div class="gw-rc-card">
            <h3><i class="fa fa-pencil-square-o"></i>Receipt Details</h3>
            <div class="gw-rc-grid">
                <?php /* Receipt templates of the contract's biller profile; the list follows the selected invoice row. */
                $gw_receipt_template_ready = gateway_receipt_template_supported($link);
                $gw_receipt_template_stored = isset($rowcheck['receipt_template']) ? (string)$rowcheck['receipt_template'] : '';
                $gw_receipt_template = isset($_POST['receipt_template']) && is_string($_POST['receipt_template'])
                    ? $_POST['receipt_template'] : $gw_receipt_template_stored;
                if (!$legacy_receipt_allocations) { ?>
                <div class="gw-rc-wide">
                    <label for="receipt_template">Receipt Template</label>
                    <select name="receipt_template" id="receipt_template" data-selected="<?php echo $gw_h($gw_receipt_template); ?>"<?php echo $gw_receipt_template_ready ? '' : ' disabled'; ?>>
                        <option value="">Select an invoice first</option>
                    </select>
                    <?php if (!$gw_receipt_template_ready) { ?><small class="text-danger">Run install/20261228_receipt_template.sql on this database to choose templates.</small><?php } ?>
                </div>
                <?php } ?>
                <div>
                    <label for="receipt_date">Receipt Date</label>
                    <input type="date" name="receipt_date" id="receipt_date" value="<?php echo $gw_h($receipt_date); ?>">
                </div>
                <div>
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">Select Status</option>
                        <option <?php if(gw_num($status)==1){echo 'selected';}?> value="1">Open</option>
                        <option <?php if(gw_num($status)==2){echo 'selected';}?> value="2">Close</option>
                    </select>
                </div>
                <div class="gw-rc-wide">
                    <label for="receipt_ref_no">Reference Code</label>
                    <input type="text" name="receipt_ref_no" id="receipt_ref_no" value="<?php echo $gw_h($receipt_ref_no); ?>" readonly>
                </div>
            </div>
        </div>

        <div class="gw-rc-card">
            <h3><i class="fa fa-user"></i>Customer</h3>
            <dl class="gw-rc-customer">
                <?php foreach (array('Name'=>$receipt_customer_name, 'Address'=>$receipt_customer_address, 'Contact No'=>$receipt_customer_contact,
                    'Complex'=>$complex, 'Sub Division'=>$sub_division, 'Unit'=>$unit_name) as $gw_label => $gw_value) { ?>
                    <div><dt><?php echo $gw_label; ?></dt><dd><?php echo gw_trim((string)$gw_value) !== '' ? $gw_h($gw_value) : '-'; ?></dd></div>
                <?php } ?>
            </dl>
        </div>
    </div>

    <div class="gw-rc-card">
        <h3><i class="fa fa-list-alt"></i>Invoice</h3>
        <div class="table-responsive" style="margin:0;border:0">
            <table class="gw-rc-table">
                <thead>
                    <tr><th>#</th><th>Invoice No</th><th>Due Date</th><th>Status</th><th>Invoice Amount</th><th>Already Paid</th><th>Balance</th><th>Amount to Pay</th></tr>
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
                                        <tr><td colspan="8">This historical receipt retains its original payment allocations.</td></tr>
                                    <?php }
                                    while ($result_ids && ($value = mysql_fetch_assoc($result_ids))) {
                                        $invoice_key = (int)$value['invoice_id'];
                                        $recorded_paid = $requested_receipt_id ? (float)$value['amount_paid'] : 0;
                                        $available = gw_round(gw_max(0, (float)$value['invoice_net_total'] - (float)$value['allocated'] + gw_num($recorded_paid)), 2); ?>
                                        <tr data-invoice="<?php echo $invoice_key; ?>" data-templates="<?php echo gw_htmlspecialchars(json_encode(gateway_receipt_invoice_templates($invoice_key, $gw_receipt_template_stored, $link)), ENT_QUOTES, 'UTF-8'); ?>">
                                            <td>
                                                <?php if (!$legacy_receipt_allocations) { ?>
                                                    <input type="checkbox" <?php if ($requested_receipt_id || mysql_num_rows($result_ids) === 1) echo 'checked'; ?>
                                                        name="invoice_dets_id[<?php echo $invoice_key; ?>]"
                                                        value="<?php echo $invoice_key; ?>" class="gj_recp_itm_id"
                                                        <?php if ($requested_receipt_id) echo 'disabled'; ?>>
                                                    <?php if ($requested_receipt_id) { ?>
                                                        <input type="hidden" name="invoice_dets_id[<?php echo $invoice_key; ?>]" value="<?php echo $invoice_key; ?>">
                                                        <input type="hidden" name="original_amount_paid" value="<?php echo gw_number_format($recorded_paid, 2, '.', ''); ?>">
                                                    <?php } ?>
                                                <?php } ?>
                                            </td>
                                            <td><?php echo gw_htmlspecialchars($value['invoice_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo gateway_invoice_format_date($value['invoice_due_date'], 'd F Y'); ?></td>
                                            <td><?php $statuses = array(1=>'Unpaid',2=>'Paid',3=>'Partial'); echo isset($statuses[$value['status']]) ? $statuses[$value['status']] : ''; ?></td>
                                            <td>$ <?php echo gw_number_format((float)$value['invoice_net_total'], 2); ?></td>
                                            <td class="gw-rc-paid">$ <?php echo gw_number_format(gw_max(0, (float)$value['allocated'] - gw_num($recorded_paid)), 2); ?></td>
                                            <td class="gw-rc-due">$ <span class="gj_recp_amt"><?php echo gw_number_format($available, 2, '.', ''); ?></span></td>
                                            <td>
                                                <?php if ($legacy_receipt_allocations) { ?>
                                                    $ <?php echo gw_number_format($recorded_paid, 2); ?>
                                                <?php } else { ?>
                                                    <input type="text" name="amount_paid[<?php echo $invoice_key; ?>]" class="gj_recp_itm_rate"
                                                        value="<?php echo gw_number_format($requested_receipt_id ? $recorded_paid : $available, 2, '.', ''); ?>">
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                    <tr class="gj_net_paid_row">
                        <th colspan="7">Net Amount Paid</th>
                        <th>
                            <p>$ <span class="gj_net_amt_paid"><?php echo $receipt_net_amount_paid; ?></span></p>
                            <input value="<?php echo $receipt_net_amount_paid; ?>" type="hidden" name="receipt_net_amount_paid" class="gj_net_amt_paid_val">
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="gw-rc-card">
        <h3><i class="fa fa-credit-card"></i>Payment</h3>
        <div class="gw-rc-grid">
            <div>
                <label for="receipt_payment_method">Payment Mode</label>
<select class="form-control" name="receipt_payment_method" id="receipt_payment_method">
                                <option value="">Select Payment Mode</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if(gw_eq($receipt_payment_method,$inv_pm_row['mode_name'])){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>
            </div>
            <div>
                <label>User Stamp</label>
<?php  
                              if($created_user && $created_user_type) {
                                if(gw_num($created_user_type) == 1) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_admin WHERE aid =".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['name'].' (Developer)" name="crte_user">';
                                  } 
                                } else if(gw_num($created_user_type) == 2) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_owner WHERE ownid =".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['o_name'].' (Owner)" name="crte_user">';
                                  } 
                                } else if(gw_num($created_user_type) == 3) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_employee WHERE eid = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['e_name'].' (Employee)" name="crte_user">';
                                  } 
                                } else if(gw_num($created_user_type) == 4) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_rent WHERE rid = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['r_full_name'].' (Renter)" name="crte_user">';
                                  } 
                                } else if(gw_num($created_user_type) == 5) {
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
            <div class="gw-rc-wide">
                <label for="receipt_remarks">Remarks</label>
                <textarea name="receipt_remarks" id="receipt_remarks" rows="3"><?php echo $receipt_remarks; ?></textarea>
            </div>
        </div>
    </div>

    <div class="gw-rc-actions">
        <p><i class="fa fa-info-circle"></i> One receipt is generated for the selected invoice. For a part payment, lower Amount to Pay; the rest can be receipted later.</p>
        <?php if (!$legacy_receipt_allocations) { ?><button type="button" id="receipt_template_preview" class="gw-rc-btn" style="display:none"><i class="fa fa-eye"></i> Preview</button><?php } ?>
        <button type="button" class="gj_recp_submit_but gw-rc-btn is-primary"><i class="fa fa-check"></i> <?php echo $requested_receipt_id ? 'Save Receipt' : 'Generate Receipt'; ?></button>
    </div>

    <dialog class="gw-rc-popup" id="receipt_preview_popup" aria-labelledby="receipt_preview_title">
        <div class="gw-rc-popup-head">
            <span class="gw-rc-icon"><i class="fa fa-eye"></i></span>
            <h3 id="receipt_preview_title">Receipt Preview</h3>
            <button type="button" class="gw-rc-popup-x" data-close-preview aria-label="Close">&times;</button>
        </div>
        <div class="gw-rc-popup-body">
            <p class="gw-rc-popup-loading"><i class="fa fa-spinner fa-spin"></i> Loading preview...</p>
            <iframe id="receipt_preview_frame" title="Receipt preview"></iframe>
        </div>
        <div class="gw-rc-popup-foot">
            <span>Preview only. Nothing is saved yet.</span>
            <button type="button" class="gw-rc-btn" data-close-preview>Close</button>
            <button type="button" class="gw-rc-btn is-primary" id="receipt_preview_generate"><i class="fa fa-check"></i> <?php echo $requested_receipt_id ? 'Save Receipt' : 'Generate Receipt'; ?></button>
        </div>
    </dialog>
</form>
</section>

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

    // Receipt Template: the templates of the selected invoice's biller profile, and a preview of this receipt.
    (function () {
        var select = document.getElementById('receipt_template'), preview = document.getElementById('receipt_template_preview');
        if (!select) return;
        var view = <?php echo json_encode(WEB_URL.'invoice/view_receipt.php?'); ?>;
        var receiptId = <?php echo (int)$receipt_id; ?>, wanted = select.getAttribute('data-selected'), shown = null;
        function row() { return $('.gj_recp_itm_id:checked').first().closest('tr'); }
        function sync() {
            var tr = row(), id = tr.length ? String(tr.data('invoice')) : '';
            if (shown === id) return;
            shown = id;
            var data = tr.length ? tr.data('templates') : null;
            select.innerHTML = '';
            if (!data || !Object.keys(data.options).length) {
                select.add(new Option('Select an invoice first', ''));
                preview.style.display = 'none';
                return;
            }
            var chosen = data.options[wanted] ? wanted : data.default;
            Object.keys(data.options).forEach(function (key) {
                select.add(new Option(data.options[key] + (key === data.default ? ' (Default)' : ''), key, false, key === chosen));
            });
            preview.style.display = '';
        }
        select.addEventListener('change', function () { wanted = select.value; });
        var popup = document.getElementById('receipt_preview_popup'), frame = document.getElementById('receipt_preview_frame');
        preview.addEventListener('click', function () {
            var query = receiptId ? {id: receiptId} : {preview_invoice: shown};
            query.preview_receipt = select.value;
            query.amount = row().find('.gj_recp_itm_rate').val();
            query.date = $('#receipt_date').val();
            query.mode = $('#receipt_payment_method').val();
            query.remarks = $('#receipt_remarks').val();
            query.popup = 1;
            frame.parentNode.classList.remove('is-ready');
            frame.src = view + $.param(query);
            popup.showModal();
        });
        frame.addEventListener('load', function () { if (frame.getAttribute('src')) frame.parentNode.classList.add('is-ready'); });
        popup.addEventListener('click', function (e) {
            if (e.target === popup || e.target.closest('[data-close-preview]')) popup.close();
        });
        // Close first: the confirmation box opens on the page behind the popup.
        document.getElementById('receipt_preview_generate').addEventListener('click', function () {
            popup.close();
            $('.gj_recp_submit_but').trigger('click');
        });
        $('body').on('change', '.gj_recp_itm_id', sync);
        sync();
    })();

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
