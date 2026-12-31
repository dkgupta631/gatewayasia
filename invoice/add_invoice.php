<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
require_once __DIR__.'/invoice_vat_helpers.php';
require_once __DIR__.'/biller_template_resolver.php';
require_once __DIR__.'/invoice_template_picker.php';

require_once __DIR__.'/exchange_rate_helpers.php';
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "invoice/add_invoice.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$created_user_type = 0;
$created_user = 0;
$receipt_amount = 0.00;
$balance_amount = 0.00;
$_GET['lead_id'] = $_GET['deal_id'];

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$lead_id = 0;
$ldy_id = 0;
$invoice_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

if(isset($_GET['ldy_id']) && $_GET['ldy_id'] != '' && gw_num($_GET['ldy_id']) > 0){
    $ldy_id = $_GET['ldy_id'];
}

$invoice_id='';
$invoice_contact_no='';
$invoice_date=gw_date("Y-m-d");
$invoice_due_date=gw_date("Y-m-d");
$invoice_vat='No';
$invoice_developer='';
$invoice_customer_name='';
$invoice_customer_address='';
$invoice_customer_contact='';
$invoice_customer_email='';
$invoice_complex='';
$invoice_sub_division='';
$invoice_unit='';
$invoice_owner='';
$invoice_sale_type='';
$invoice_billing_period_start='';
$invoice_billing_period_end='';
$invoice_sub_total='';
$invoice_tax='';
$invoice_net_total=0.00;
$invoice_tax_percentage='';
$invoice_payment_method='Cash';
$invoice_notes='';
$invoice_complete=2;
$status=1;
$logged_invoice_developer_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
if (!empty($_SESSION['developerProperty_code']) && preg_match('/^PMS_DEV([0-9]+)_[0-9]+$/', $_SESSION['developerProperty_code'], $invoice_developer_matches)) {
  $logged_invoice_developer_id = (int)$invoice_developer_matches[1];
}

if(isset($_POST['lead_id'])){
    $is_new_invoice = empty($_POST['invoice_id']);
    if ((int)$_SESSION['login_type'] !== 5) {
        $permission = $is_new_invoice ? 'add' : 'edit';
        $privileges = mysql_query("SELECT p.* FROM privileges p JOIN modules m ON m.module_id=p.module
                                   WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Invoice' LIMIT 1", $link);
        $access = $privileges ? mysql_fetch_assoc($privileges) : false;
        if (!$access || (int)$access[$permission] !== 1) {
            header('Location: '.WEB_URL.'dashboard.php?ad=acd');
            exit;
        }
    }

    // print_r($_POST);
    // die();
    if(isset($_POST['invoice_date']) && $_POST['invoice_date']) {
      $_POST['invoice_date'] = gw_date('Y-m-d', gw_strtotime($_POST['invoice_date']));
    } elseif ($is_new_invoice) {
      $_POST['invoice_date'] = gateway_invoice_business_date($link);
    } else {
      unset($_POST['invoice_date']);
    }

    // Due date is always one week after the invoice (issue) date (2026-12-23); it is not typed in.
    if (isset($_POST['invoice_date'])) {
      $_POST['invoice_due_date'] = gw_date('Y-m-d', gw_strtotime($_POST['invoice_date'] . ' +7 days'));
    } else {
      unset($_POST['invoice_due_date']);
    }

    if(isset($_POST['invoice_billing_period_start']) && $_POST['invoice_billing_period_start']) {
      $_POST['invoice_billing_period_start'] = gw_date('Y-m-d', gw_strtotime($_POST['invoice_billing_period_start']));
    } elseif ($is_new_invoice) {
      $_POST['invoice_billing_period_start'] = gateway_invoice_business_date($link);
    } else {
      unset($_POST['invoice_billing_period_start']);
    }

    if(isset($_POST['invoice_billing_period_end']) && $_POST['invoice_billing_period_end']) {
      $_POST['invoice_billing_period_end'] = gw_date('Y-m-d', gw_strtotime($_POST['invoice_billing_period_end']));
    } elseif ($is_new_invoice) {
      $_POST['invoice_billing_period_end'] = gateway_invoice_business_date($link);
    } else {
      unset($_POST['invoice_billing_period_end']);
    }

    if(isset($_POST['status']) && $_POST['status']) {
    } else {
      if(isset($_POST['hdn_status']) && $_POST['hdn_status']) {
        $_POST['status'] = $_POST['hdn_status'];
      } else {
        $_POST['status'] = $status;
      }
    }
    
    $transaction = false;
    try {
      if ($is_new_invoice) {
        $_POST['invoice_sale_type'] = gateway_new_invoice_transaction_type($_POST, $link);
        $unit_id = isset($_POST['invoice_unit']) ? (int)$_POST['invoice_unit'] : 0;
        $unit_biller = gateway_unit_biller_profile($unit_id, $_POST['invoice_sale_type'], $link);
        if ($unit_biller) $_POST['invoice_developer'] = (int)$unit_biller['biller_profile_id'];
        $biller_id = isset($_POST['invoice_developer']) ? (int)$_POST['invoice_developer'] : 0;
        $biller = $unit_biller ?: gateway_saved_invoice_biller($biller_id, 0, '', $link);
        // Template chosen on the form: it decides the VAT rule and is saved with the invoice.
        $invoice_template = gateway_posted_invoice_template($_POST, $biller, $link);
        $biller = gateway_biller_with_invoice_template($biller, $invoice_template);
        $template_column = $invoice_template === '' ? '' : 'invoice_template,';
        $template_value = $invoice_template === '' ? '' : "'".mysql_real_escape_string($invoice_template, $link)."',";
        $inclusive_vat = gateway_biller_invoice_layout($biller) === 'pfm_ot_tax';
        if ($inclusive_vat) {
            gateway_invoice_save_query('START TRANSACTION', $link, true);
            $transaction = true;
            gateway_invoice_apply_pfm_vat($_POST, $biller, $link);
            $_POST['invoice_vat'] = mysql_real_escape_string($_POST['invoice_vat'], $link);
        } elseif (gateway_invoice_layout_is_non_tax($biller)) {
            gateway_invoice_remove_vat($_POST);
        }
       $res_n_code = mysql_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);
    
     $session = $_SESSION['objLogin'];
     $user_id = $session['user_id'];
        
    $query = mysql_query("SELECT * from prefix_settings a where a.menu_name= 'invoice' AND a.uid= '".$user_id."'",$link); 
    $p_data = mysql_fetch_array($query);
    
    $year = gw_date('Y');
    $max_id = $p_data ? $p_data['scode'] : "000001";
    $max_st = $p_data ? $p_data['prefix'] .'/' :  "INV/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['invoice_no'];
        // echo $max;
        if(($max)) {
            $max_no = gw_substr($max, 9);
            $max_y = gw_substr($max, 4);
            $max_yr = gw_explode('-', $max_y);

            if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
              $increment = (int)$max_no + 1;
              $invoice_no = $max_st.sprintf("%06d", $increment);
            } else {
                $invoice_no = $max_st.$max_id;
            }
        } else {
            $invoice_no = $max_st.$max_id;
        }
    } else {
        $invoice_no = $max_st.$max_id;
    }
      // $_POST[invoice_developer]
      $res_ckn_code = mysql_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['invoice_id'];
            $max = $n_code['invoice_no'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_substr($max, 9);
                $max_y = gw_substr($max, 4);
                $max_yr = gw_explode('-', $max_y);

                if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                  $increment = (int)$max_rid + 1;
                  $invoice_no = $max_st.sprintf("%06d", $increment);
                } else {
                    $invoice_no = $max_st.$max_id;
                }
            } else {
                $invoice_no = $max_st.$max_id;
            }
        }
    }
        $sqlquery= "INSERT INTO invoice({$template_column}invoice_no,lead_id,deal_id,tax_id,invoice_date,invoice_due_date,invoice_ref_no,invoice_contact_no,invoice_vat,invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_sale_type, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total,invoice_tax,invoice_tax_percentage,invoice_net_total,invoice_payment_method,invoice_notes,status,invoice_complete,created_user_type,created_user,receipt_amount,balance_amount,ldy_id) values({$template_value}'$_POST[invoice_no]','$_POST[lead_id]','$_POST[deal_id]','$_POST[tax_id]','$_POST[invoice_date]','$_POST[invoice_due_date]','$_POST[invoice_ref_no]','$_POST[invoice_contact_no]','$_POST[invoice_vat]','".(int)$_POST['invoice_developer']."','$_POST[invoice_customer_name]','$_POST[invoice_customer_address]','$_POST[invoice_customer_contact]','$_POST[invoice_complex]','$_POST[invoice_sub_division]','$_POST[invoice_unit]','$_POST[invoice_owner]','$_POST[invoice_sale_type]','$_POST[invoice_billing_period_start]','$_POST[invoice_billing_period_end]','$_POST[invoice_sub_total]','$_POST[invoice_tax]','$_POST[invoice_tax_percentage]','$_POST[invoice_net_total]','$_POST[invoice_payment_method]','$_POST[invoice_notes]','$_POST[status]','$_POST[invoice_complete]','$created_user_type','$created_user','$_POST[receipt_amount]','$_POST[balance_amount]','$_POST[ldy_id]')";
        //   echo $sqlquery;die();
         
        $query= gateway_invoice_save_query($sqlquery, $link, $inclusive_vat);
       
        if($query) {
            $last_id = mysql_insert_id();
            gateway_capture_invoice_rate($last_id,$link);    
          
            $inv_all_item=gw_count($_POST['invoice_item_type']);
            $ii_date=$_POST['invoice_item_date'];
            $ii_type=$_POST['invoice_item_type'];
            $ii_item=$_POST['invoice_item'];
            $ii_desc=$_POST['invoice_item_desc'];
            $ii_unit=$_POST['invoice_item_unit'];
            $ii_rate=$_POST['invoice_item_rate'];
            $ii_total=$_POST['invoice_item_total'];
            // print_r($_POST);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $dets = '';
                  
            for($i=0;gw_rel($i, '<', $inv_all_item);$i++) {
                if($_POST['invoice_item_type'][$i]!='') {  
                    if(isset($ii_date[$i]) && $ii_date[$i]) {
                      $ii_date[$i] = gw_date('Y-m-d', gw_strtotime($ii_date[$i]));
                    } else {
                      $ii_date[$i] = gateway_invoice_business_date($link);
                    }

                    $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date[$i]','$ii_type[$i]','$ii_item[$i]','$ii_desc[$i]','$ii_unit[$i]','$ii_rate[$i]','$ii_total[$i]')";
                    // echo $item_sql;die();
            
                    $result_itm_qry=gateway_invoice_save_query($item_sql, $link, $inclusive_vat); 

                    $last_det_id = mysql_insert_id();

                    $us_item_sql = "INSERT INTO `invoice_user_stamp`(invoice_id,invoice_detail_id,created_user_type,created_user,module) VALUES ('".$last_id."','".$last_det_id."','$created_user_type','$created_user','Add')";
                    // echo $us_item_sql;die();
            
                    $result_usitm_qry=gateway_invoice_save_query($us_item_sql, $link, $inclusive_vat);

                    $itm_nme = '';
                    if($ii_type[$i] == "Utility") {
                      if($_POST['invoice_unit']) {
                        $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$_POST['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$ii_item[$i]."'",$link);
                        if($ut_rows = mysql_fetch_array($unitutilityv)){
                            $itm_nme = $ut_rows['utility_master_name'];
                        }
                      }
                    } else if($ii_type[$i] == "Payment") {
                        $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id=".$ii_item[$i],$link);
                        if($rows_pay = mysql_fetch_array($payment)){
                            $itm_nme = $rows_pay['type_name'];
                        }
                    } else if($ii_type[$i] == "Laundry") {
                        $l_itms = mysql_query("SELECT ldy_items_table.* FROM ldy_items_table Where ldy_items_table.ldy_itm_id=".$ii_item[$i],$link);
                        if($rows_l_itms = mysql_fetch_array($l_itms)){
                            $itm_nme = $rows_l_itms['ldy_itm_name'];
                        }
                    }

                    $dets = '<tr>
                      <td style="border: 1px solid;"> '.gw_date('d-m-Y', gw_strtotime($ii_date[$i])).'</td>
                      <td style="border: 1px solid;"> '.$ii_type[$i].'</td>
                      <td style="border: 1px solid;"> '.$itm_nme.'</td>
                      <td style="border: 1px solid;"> '.$ii_desc[$i].'</td>
                      <td style="border: 1px solid;"> '.$ii_unit[$i].'</td>
                      <td style="border: 1px solid;">$ '.gw_round($ii_rate[$i], 2).'</td>
                      <td style="border: 1px solid;">$ '.gw_round($ii_total[$i], 2).'</td>
                    </tr>';
                }  
            }
            if ($transaction) {
                gateway_invoice_save_query('COMMIT', $link, true);
                $transaction = false;
            }
            $msg="Added Successfully";

            if($_POST['invoice_customer_email']) {
              $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
              $headers.= "MIME-Version: 1.0\r\n";
              $headers.= "From: no-reply@pay143.com \r\n";
              $logo = WEB_URL."img/286-x-98.png";

              $subject="Esmart PMS - Invoice";
              $hd_ln="Greetings from EsmartPMS!!";
              $e_msg="Invoice Created Successfully!";


              $resl_e_tmp = mysql_query("SELECT * FROM email_template WHERE e_tmp_type=3 Order By e_tmp_id Desc Limit 1",$link);
              if($row_e_tmp = mysql_fetch_array($resl_e_tmp)) {
                $subject = $row_e_tmp['e_tmp_sub'];
                $hd_ln = $row_e_tmp['e_tmp_hl'];
                $e_msg = strip_tags($row_e_tmp['e_tmp_msg']);
              }

              $txt = '<div class="gj_mail" style="border: 10px solid #f79219;width: 600px;margin: auto;position: relative;background-color: white;">
                  <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                  <div style="padding: 20px;background-color: #14205aeb;color: white;">
                      <h4 style="color: white;margin-top: 0px;">'.$hd_ln.'</h4>

                      <p>Invoice #  : '.$_POST['invoice_no'].'</p>
                      <p>Issue Date  : '.gw_date('d-m-Y', gw_strtotime($_POST['invoice_date'])).'</p>
                      <p>Tenant Name : '.$_POST['invoice_customer_name'].'</p>
                      <p>Premises  : '.$_POST['complex'].'</p>
                      <p>Unit number  : '.$_POST['unit_name'].'</p>
                      <p>Payment Methods  : '.$_POST['invoice_payment_method'].'</p>
                      <p>Notes  : '.$_POST['invoice_notes'].'</p>

                      <p></p>

                      <table style="border: 1px solid;" class="table sakotable_x_gj table-bordered table-striped dt-responsive">
                        <thead>
                            <tr>
                              <th style="border: 1px solid;">Date</th>
                              <th style="border: 1px solid;">Item Type</th>
                              <th style="border: 1px solid;">Item</th>
                              <th style="border: 1px solid;">Description</th>
                              <th style="border: 1px solid;">Unit</th>
                              <th style="border: 1px solid;">Rate</th>
                              <th style="border: 1px solid;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            '.$dets.'
                            <tr>
                              <td colspan="6" align="right">'.($inclusive_vat ? 'Sub Total (including VAT)' : 'Sub Total').' :</td>
                              <td style="border: 1px solid;">$ '.gw_round($_POST[$inclusive_vat ? 'invoice_net_total' : 'invoice_sub_total'], 2).'</td>
                            </tr>

                            <tr>
                              <td colspan="6" align="right">'.($inclusive_vat ? 'VAT included' : 'Tax').' :</td>
                              <td style="border: 1px solid;">$ '.gw_round($_POST['invoice_tax'], 2).'</td>
                            </tr>

                            <tr>
                              <td colspan="6" align="right">Net Total :</td>
                              <td style="border: 1px solid;">$ '.gw_round($_POST['invoice_net_total'], 2).'</td>
                            </tr>
                        </tbody>
                      </table>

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
            
            $a_url = WEB_URL . 'invoice/invoice_list.php?m=add&lead_id=' . $_POST['lead_id'] . '&deal_id=' . $_POST['deal_id'];
            header("Location: $a_url");
            exit;
        } else {
          $msg="Error in Adding";
        }
      } else {
            gateway_invoice_save_query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED', $link, true);
            gateway_invoice_save_query('START TRANSACTION', $link, true);
            $transaction = true;
            $stored_invoice = gateway_invoice_edit_existing($_POST, $created_user_type, $created_user, $link);
            gateway_auto_invoice_log((int)$stored_invoice['invoice_id'], 'Updated', 'Invoice edited', $link);
            gateway_invoice_save_query('COMMIT', $link, true);
            $transaction = false;
            $a_url = WEB_URL . 'invoice/invoice_list.php?m=up&deal_id='.(int)$stored_invoice['lead_id'];
            header("Location: $a_url");
            exit;
      }
    } catch (Exception $error) {
        if ($transaction) mysql_query('ROLLBACK', $link);
        http_response_code($error instanceof InvalidArgumentException ? 422 : 500);
        echo '<div class="alert alert-danger">'.gw_htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8').'</div>';
        include('../footer.php');
        exit;
    }
}


$complex = '';
$sub_division = '';
$unit_name = '';
$history_type = '';
$row_ids = array();
$issued_invoice_editor = null;
$invoice_lines_version = '';

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query('SELECT * FROM invoice WHERE invoice_id='.(int)$_GET['id'], $link);
  $rowcheck = mysql_fetch_array($resulting);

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
  $invoice_customer_address=$rowcheck['invoice_customer_address'];
  $invoice_customer_contact=$rowcheck['invoice_customer_contact'];
  $invoice_complex=$rowcheck['invoice_complex'];
  $invoice_sub_division=$rowcheck['invoice_sub_division'];
  $invoice_unit=$rowcheck['invoice_unit'];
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
  $invoice_complete=$rowcheck['invoice_complete'];
  $status=$rowcheck['status'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];
  $receipt_amount=$rowcheck['receipt_amount'];
  $balance_amount=$rowcheck['balance_amount'];
  $ldy_id=$rowcheck['ldy_id'];

    $form_url = WEB_URL . "invoice/add_invoice.php?id=".(int)$_GET['id'];

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division, COALESCE(tbl_add_unit.building_id, NULLIF(contract_unit_history.complex, 0), tbl_checklist_history.histor_building) as invoice_complex, COALESCE(tbl_add_unit.building_floor_id, NULLIF(contract_unit_history.sub_division, 0), tbl_checklist_history.history_floor) as invoice_sub_division, COALESCE(tbl_add_unit.uid, NULLIF(tbl_contract.contract_entity_id, 0), tbl_checklist_history.history_unit) as invoice_unit, COALESCE(tbl_contract.contract_type, tbl_checklist_history.history_type) as history_type FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id=tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN contract_unit_history ON contract_unit_history.cuh_id=(SELECT MAX(cuh_lookup.cuh_id) FROM contract_unit_history cuh_lookup WHERE cuh_lookup.contract_id=tbl_contract.contract_id) LEFT JOIN tbl_add_unit ON tbl_add_unit.uid=COALESCE(NULLIF(contract_unit_history.unit, 0), NULLIF(tbl_contract.contract_entity_id, 0), NULLIF(tbl_checklist_history.history_unit, 0)) LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=COALESCE(tbl_add_unit.building_id, NULLIF(contract_unit_history.complex, 0), tbl_checklist_history.histor_building) LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=COALESCE(tbl_add_unit.building_floor_id, NULLIF(contract_unit_history.sub_division, 0), tbl_checklist_history.history_floor) LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE (tbl_checklist_history.checklist_forin_id='$lead_id' OR tbl_checklist_history.checlist_his_id='$lead_id') AND $_g_cmplx_qry ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $invoice_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $invoice_ref_no = $row_deal['checklist_lead_id'];
        $invoice_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $invoice_customer_address = $row_deal['lead_address'];
        $invoice_customer_contact = $row_deal['checklist_contact_no'];
        $invoice_customer_email = $row_deal['checklist__email'];
        $invoice_complex = $row_deal['invoice_complex'];
        $invoice_sub_division = $row_deal['invoice_sub_division'];
        $invoice_unit = $row_deal['invoice_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];
    }

    // Fallback: if display vars are still empty, resolve them directly from invoice IDs
    if (empty($complex) && gw_num($invoice_complex) > 0) {
        $fb_bld = mysql_fetch_array(mysql_query("SELECT b.name as bname, a.name as aname FROM tbl_add_building_info b LEFT JOIN tbl_add_admin a ON a.aid = b.ownername WHERE b.bldid='" . (int)$invoice_complex . "' LIMIT 1", $link));
        if ($fb_bld) {
            $complex = $fb_bld['bname'];
            if (empty($invoice_owner)) $invoice_owner = $fb_bld['aname'];
        }
    }
    if (empty($unit_name) && gw_num($invoice_unit) > 0) {
        $fb_unit = mysql_fetch_array(mysql_query("SELECT unit_no FROM tbl_add_unit WHERE uid='" . (int)$invoice_unit . "' LIMIT 1", $link));
        if ($fb_unit) $unit_name = $fb_unit['unit_no'];
    }
    if (empty($sub_division) && gw_num($invoice_sub_division) > 0) {
        $fb_floor = mysql_fetch_array(mysql_query("SELECT f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id WHERE bf.building_floor_id='" . (int)$invoice_sub_division . "' LIMIT 1", $link));
        if ($fb_floor) $sub_division = $fb_floor['floor_no'];
    }

    $row_ids = gateway_invoice_editor_details((int)$invoice_id, $link);
    $issued_invoice_editor = gateway_invoice_editor_basis($rowcheck, $row_ids);
    $invoice_lines_version = hash('sha256', serialize($row_ids));

    $receipt_amount = 0.00;
    $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$rowcheck[invoice_id]'");
    while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
        $receipt_amount = gw_num($receipt_amount) + gw_num($inv_all_row['amount_paid']);
    }

    $balance_amount  = gw_num($invoice_net_total) - gw_num($receipt_amount);
} else {
    $res_n_code = mysql_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);
    
     $session = $_SESSION['objLogin'];
     $user_id = $session['user_id'];
        
    $query = mysql_query("SELECT * from prefix_settings a where a.menu_name= 'invoice' AND a.uid= '".$user_id."'",$link); 
    $p_data = mysql_fetch_array($query);
    
    $year = gw_date('Y');
    $max_id = $p_data ? $p_data['scode'] : "000001";
    $max_st = $p_data ? $p_data['prefix'] .'/' :  "INV/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['invoice_no'];
        // echo $max;
        if(($max)) {
            $max_no = gw_substr($max, 9);
            $max_y = gw_substr($max, 4);
            $max_yr = gw_explode('-', $max_y);

            if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
              $increment = (int)$max_no + 1;
              $invoice_no = $max_st.sprintf("%06d", $increment);
            } else {
                $invoice_no = $max_st.$max_id;
            }
        } else {
            $invoice_no = $max_st.$max_id;
        }
    } else {
        $invoice_no = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['invoice_id'];
            $max = $n_code['invoice_no'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_substr($max, 9);
                $max_y = gw_substr($max, 4);
                $max_yr = gw_explode('-', $max_y);

                if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                  $increment = (int)$max_rid + 1;
                  $invoice_no = $max_st.sprintf("%06d", $increment);
                } else {
                    $invoice_no = $max_st.$max_id;
                }
            } else {
                $invoice_no = $max_st.$max_id;
            }
        }
    }

    // echo $invoice_no;die();

    $deal_contract_id = isset($_GET['contract_id']) ? (int)$_GET['contract_id'] : 0;
    if ($deal_contract_id === 0 && isset($_GET['id']) && !isset($_GET['deal_id'])) {
        // In invoice edit, $_GET['id'] is invoice_id, but when adding from contract, it could be contract or checklist_his_id
    }
    $deal_query_conditions = array();
    if(isset($_GET['contract_id']) && (int)$_GET['contract_id'] > 0) {
        $deal_query_conditions[] = "tbl_contract.contract_id = " . (int)$_GET['contract_id'];
    }
    if(isset($_GET['deal_id']) && (int)$_GET['deal_id'] > 0) {
        $deal_query_conditions[] = "tbl_checklist_history.checlist_his_id = " . (int)$_GET['deal_id'];
        $deal_query_conditions[] = "tbl_contract.contract_booking_id = " . (int)$_GET['deal_id'];
        $deal_query_conditions[] = "tbl_contract.contract_id = " . (int)$_GET['deal_id'];
    }
    if(isset($_GET['lead_id']) && (int)$_GET['lead_id'] > 0) {
        $deal_query_conditions[] = "tbl_checklist_history.checklist_forin_id = " . (int)$_GET['lead_id'];
        $deal_query_conditions[] = "tbl_checklist_history.checlist_his_id = " . (int)$_GET['lead_id'];
    }
    if(empty($deal_query_conditions) && isset($_GET['id']) && (int)$_GET['id'] > 0) {
        $deal_query_conditions[] = "tbl_contract.contract_id = " . (int)$_GET['id'];
        $deal_query_conditions[] = "tbl_checklist_history.checlist_his_id = " . (int)$_GET['id'];
    }

    $deal_where_sql = !empty($deal_query_conditions) ? "(" . gw_implode(" OR ", $deal_query_conditions) . ")" : "tbl_checklist_history.checklist_forin_id='$lead_id'";

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division, COALESCE(tbl_add_unit.building_id, NULLIF(contract_unit_history.complex, 0), tbl_checklist_history.histor_building) as invoice_complex, COALESCE(tbl_add_unit.building_floor_id, NULLIF(contract_unit_history.sub_division, 0), tbl_checklist_history.history_floor) as invoice_sub_division, COALESCE(tbl_add_unit.uid, NULLIF(tbl_contract.contract_entity_id, 0), tbl_checklist_history.history_unit) as invoice_unit, COALESCE(tbl_contract.contract_type, tbl_checklist_history.history_type) as history_type FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id=tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN contract_unit_history ON contract_unit_history.cuh_id=(SELECT MAX(cuh_lookup.cuh_id) FROM contract_unit_history cuh_lookup WHERE cuh_lookup.contract_id=tbl_contract.contract_id) LEFT JOIN tbl_add_unit ON tbl_add_unit.uid=COALESCE(NULLIF(contract_unit_history.unit, 0), NULLIF(tbl_contract.contract_entity_id, 0), NULLIF(tbl_checklist_history.history_unit, 0)) LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=COALESCE(tbl_add_unit.building_id, NULLIF(contract_unit_history.complex, 0), tbl_checklist_history.histor_building) LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=COALESCE(tbl_add_unit.building_floor_id, NULLIF(contract_unit_history.sub_division, 0), tbl_checklist_history.history_floor) LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE " . $deal_where_sql . " ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    $row_deal = mysql_fetch_array($result_deal);

    // If not found in checklist_history, attempt direct contract join
    if (!$row_deal && (isset($_GET['deal_id']) || isset($_GET['id']))) {
        $target_cid = isset($_GET['deal_id']) ? (int)$_GET['deal_id'] : (int)$_GET['id'];
        $result_direct_con = mysql_query("SELECT tbl_contract.*, tbl_add_unit.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as sub_division, COALESCE(tbl_add_unit.building_id, tbl_contract.contract_complex) as invoice_complex, COALESCE(tbl_add_unit.building_floor_id, tbl_contract.contract_sub_division) as invoice_sub_division, COALESCE(tbl_add_unit.uid, tbl_contract.contract_entity_id) as invoice_unit, tbl_contract.contract_type as history_type, tbl_add_admin.name as dev_name, biller_profiles.biller_profile_id as dev_id FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_add_unit.uid=tbl_contract.contract_entity_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=COALESCE(tbl_add_unit.building_id, tbl_contract.contract_complex) LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=COALESCE(tbl_add_unit.building_floor_id, tbl_contract.contract_sub_division) LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_contract.contract_id='$target_cid' OR tbl_contract.contract_booking_id='$target_cid' LIMIT 1", $link);
        if ($result_direct_con) {
            $row_deal = mysql_fetch_array($result_direct_con);
        }
    }

    $deal_id = 0;
    $invoice_ref_no = '';

    if($row_deal) {
        $deal_id = !empty($row_deal['checlist_his_id']) ? $row_deal['checlist_his_id'] : (isset($row_deal['contract_booking_id']) ? $row_deal['contract_booking_id'] : 0);
        $invoice_ref_no = !empty($row_deal['checklist_lead_id']) ? $row_deal['checklist_lead_id'] : (isset($row_deal['contreact_ref_no']) ? $row_deal['contreact_ref_no'] : '');
        if (!empty($row_deal['checklist_name'])) {
            $invoice_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        } else if (!empty($row_deal['lead_name'])) {
            $invoice_customer_name = $row_deal['lead_name'];
        }
        if (!empty($row_deal['lead_address'])) {
            $invoice_customer_address = $row_deal['lead_address'];
        }
        if (!empty($row_deal['checklist_contact_no'])) {
            $invoice_customer_contact = $row_deal['checklist_contact_no'];
        } else if (!empty($row_deal['lead_contact'])) {
            $invoice_customer_contact = $row_deal['lead_contact'];
        }
        if (!empty($row_deal['checklist__email'])) {
            $invoice_customer_email = $row_deal['checklist__email'];
        } else if (!empty($row_deal['lead_email'])) {
            $invoice_customer_email = $row_deal['lead_email'];
        }

        $invoice_complex = $row_deal['invoice_complex'];
        $invoice_sub_division = $row_deal['invoice_sub_division'];
        $invoice_unit = $row_deal['invoice_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];

        $invoice_developer = $row_deal['dev_id'];
    }
}

    $inv_itm_types = array('Utility','Payment','Laundry'); 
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

    $invoice_unit_biller_profiles = gateway_unit_biller_profiles_for_developer(
        (int)$invoice_unit,
        $logged_invoice_developer_id,
        $link
    );
    $invoice_unit_profile_ids = array();
    foreach($invoice_unit_biller_profiles as $invoice_unit_biller_profile_row) {
        $invoice_unit_profile_ids[] = (int)$invoice_unit_biller_profile_row['biller_profile_id'];
    }
    if ($invoice_id && !gw_in_array((int)$invoice_developer, $invoice_unit_profile_ids, true)) {
        $recorded_biller = gateway_saved_invoice_biller((int)$invoice_developer, 0, '', $link);
        if ($recorded_biller) $invoice_unit_biller_profiles[] = $recorded_biller;
    }
    if (($invoice_sale_type === '' || $invoice_sale_type === null) && !empty($history_type)) {
        $invoice_sale_type = gateway_invoice_transaction_type($history_type);
    }
    if (!$invoice_id) {
        $preferred_invoice_biller_profile = gateway_unit_biller_profile((int)$invoice_unit, $invoice_sale_type, $link);
        if($preferred_invoice_biller_profile && gw_in_array((int)$preferred_invoice_biller_profile['biller_profile_id'], $invoice_unit_profile_ids, true)) {
            $invoice_developer = (int)$preferred_invoice_biller_profile['biller_profile_id'];
        }
    }
?>


<style>
/* Navy of the Generate Invoice button (#0a2540 to #1e3a8a) is the only accent on this page. */
.gw-inv{--navy:#1e3a8a;--navy-dark:#0a2540;--bar:linear-gradient(135deg,#0a2540,#1e3a8a);--line:#dfe5ef;--soft:#f5f7fb;--text:#1e293b;--muted:#64748b;color:var(--text)}
.gw-inv *,.gw-inv *::before{box-sizing:border-box}
.gw-inv .box-body{padding:6px 4px}
.gw-inv-card{margin:0 0 18px;border:1px solid var(--line);border-radius:12px;background:#fff;overflow:hidden}
.gw-inv-head{display:flex;align-items:center;gap:10px;min-height:46px;padding:7px 16px;background:var(--bar);color:#fff}
.gw-inv-head>i{width:18px;text-align:center;opacity:.85}
.gw-inv-head h3{flex:1;margin:0;color:#fff;font-size:15px;font-weight:600;line-height:1.3}
.gw-inv-state{padding:3px 12px;border-radius:20px;background:rgba(255,255,255,.18);color:#fff;font-size:12px;font-weight:600}
.gw-inv-state.is-paid{background:#fff;color:#15803d}
.gw-inv-state.is-void{background:#fff;color:#b91c1c}
.gw-inv-body{margin:0;padding:16px}
.gw-inv-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.gw-inv-grid>.row,.gw-inv-grid>.row>div{width:auto;margin:0;padding:0;float:none}
.gw-inv-grid>.row::before,.gw-inv-grid>.row::after{display:none}
.gw-inv .box-body .form-group{float:none;width:auto;margin:0}
.gw-inv .form-group>label{display:block;margin:0 0 6px;color:var(--muted);font-size:12px;font-weight:600}
.gw-inv .form-group small{display:block;margin-top:5px;color:var(--muted);font-size:12px;line-height:1.35}
.gw-inv .form-group p{margin:6px 0 0;font-size:13px}
.gw-inv .box-body input:not([type=radio]):not([type=hidden]),.gw-inv .box-body select,.gw-inv .box-body textarea{
    width:100%;height:40px;margin:0;padding:8px 11px;border:1px solid #cbd5e1!important;border-radius:8px!important;background-color:#fff;color:var(--text);font-size:14px;line-height:1.5;box-shadow:none}
.gw-inv .box-body select{padding-right:30px;-webkit-appearance:none;-moz-appearance:none;appearance:none;text-overflow:ellipsis;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%231e3a8a' stroke-width='2'%3E%3Cpath d='M1 1.5l5 5 5-5'/%3E%3C/svg%3E")!important;background-repeat:no-repeat!important;background-position:right 11px center!important}
.gw-inv .box-body textarea{height:auto;min-height:40px;resize:vertical}
.gw-inv .box-body input:not([type=radio]):focus,.gw-inv .box-body select:focus,.gw-inv .box-body textarea:focus{border-color:var(--navy)!important;outline:0!important;box-shadow:0 0 0 3px rgba(30,58,138,.14)}
.gw-inv .box-body input[readonly]:not([type=hidden]),.gw-inv .box-body select:disabled{background-color:#eef2f8!important;color:#475569;cursor:not-allowed;opacity:1}
.gw-inv-parties{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.gw-inv-parties .gw-inv-body>div{display:flex;gap:10px;padding:5px 0}
.gw-inv-parties dt{flex:0 0 96px;color:var(--muted);font-size:13px;font-weight:500}
.gw-inv-parties dd{flex:1;min-width:0;margin:0;font-size:14px;font-weight:600;overflow-wrap:anywhere}
.gw-inv-parties .gj_inv_dev_dets{display:flex!important;gap:12px;justify-content:space-between}
.gw-inv-parties .gj_inv_dev_dets>div{display:block;float:none;width:auto;padding:0}
.gw-inv-parties .gj_inv_dev_dets p{margin:0 0 7px;font-size:14px;overflow-wrap:anywhere}
.gw-inv-parties .gj_inv_dev_logo_img{float:none;width:64px;height:64px;border-radius:8px;object-fit:contain}
.gw-inv .gj_inv_itm_add_but{height:32px;padding:0 14px;border:1px solid #fff;border-radius:8px;background:#fff;color:var(--navy);font-size:13px;font-weight:600;cursor:pointer}
.gw-inv .gj_inv_itm_add_but:hover{background:#e4eaf7!important;color:var(--navy)}
.gw-inv-scroll{overflow-x:auto}
.gw-inv table.gw-inv-items{width:100%;min-width:980px;margin:0;border:0;table-layout:fixed}
.gw-inv-items th{padding:10px 8px;border:0;border-bottom:1px solid var(--line);background:#e9eef8;color:var(--navy);font-size:12px;font-weight:700;text-align:left;white-space:nowrap}
.gw-inv-items th:nth-child(1){width:150px}.gw-inv-items th:nth-child(2){width:120px}.gw-inv-items th:nth-child(3){width:20%}
.gw-inv-items th:nth-child(5){width:85px}.gw-inv-items th:nth-child(6){width:110px}.gw-inv-items th:nth-child(7){width:115px}.gw-inv-items th:nth-child(8){width:50px}
.gw-inv-items th.is-num{text-align:right}
.gw-inv-items td{padding:10px 6px;border:0;border-bottom:1px solid var(--line);background:#fff;vertical-align:top}
.gw-inv-items td:first-child,.gw-inv-items th:first-child{padding-left:16px}
.gw-inv .box-body .gw-inv-items textarea{display:block;overflow:hidden;resize:none}
.gw-inv .gj_inv_itm_unit,.gw-inv .gj_inv_itm_rate,.gw-inv .gj_inv_itm_total{text-align:right;font-variant-numeric:tabular-nums}
.gw-inv .gj_inv_itm_total{font-weight:600}
.gw-inv .gw-inv-items .gj_inv_itm_del{width:36px;height:40px;margin:0;padding:0;border:0;border-radius:8px;background:transparent;color:#b91c1c;font-size:17px;cursor:pointer}
.gw-inv .gw-inv-items .gj_inv_itm_del:hover{background:#fdecec!important}
.gw-inv-empty{display:none;margin:0;padding:22px;color:var(--muted);text-align:center}
.gj_inv_tbdy:empty{display:none}
.gw-inv-totals{width:360px;max-width:100%;margin-left:auto;padding:12px 16px 16px}
.gw-inv-totals p{display:flex;justify-content:space-between;gap:16px;margin:0;padding:7px 12px;font-size:14px}
.gw-inv-totals span{color:var(--muted)}
.gw-inv-totals b{font-weight:600;font-variant-numeric:tabular-nums}
.gw-inv-totals .is-net{border-top:1px solid var(--line)}
.gw-inv-totals .is-net span,.gw-inv-totals .is-net b{color:var(--navy);font-weight:700}
.gw-inv-totals .is-balance{margin-top:6px;padding:11px 12px;border-radius:8px;background:var(--bar)}
.gw-inv-totals .is-balance span,.gw-inv-totals .is-balance b{color:#fff;font-size:16px;font-weight:700}
.gw-inv-thanks{margin:0 0 18px;padding:11px 16px;border:1px solid #bbe5c8;border-radius:10px;background:#effaf2;color:#15803d;font-weight:600}
.gw-inv-pay{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr);gap:20px}
.gw-inv .gw-inv-pay .form-group+.form-group{margin-top:16px}
.gw-inv .gj_inv_compt_div{display:flex;gap:22px;min-height:40px;align-items:center}
.gw-inv .gj_inv_compt_div label{display:flex;align-items:center;gap:7px;margin:0;font-weight:500;cursor:pointer}
.gw-inv .box-body .gj_invoice_complete{width:18px;height:18px;margin:0!important;accent-color:var(--navy)}
.gw-inv-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;padding:2px 2px 8px}
.gw-inv-foot>span{color:var(--muted);font-size:13px}
@media(max-width:1199px){.gw-inv-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.gw-inv-parties{grid-template-columns:1fr 1fr}}
@media(max-width:767px){
    .gw-inv-grid,.gw-inv-parties,.gw-inv-pay{grid-template-columns:minmax(0,1fr)}
    .gw-inv-parties{gap:0}
    .gw-inv table.gw-inv-items{display:block;min-width:0}
    .gw-inv-items thead{display:none}
    .gw-inv-items tbody,.gw-inv-items tr{display:block}
    .gw-inv-items tr{padding:10px 16px;border-bottom:1px solid var(--line)}
    .gw-inv-items td,.gw-inv-items td:first-child{display:flex;align-items:center;gap:10px;padding:4px 0;border:0}
    .gw-inv-items td[data-label]::before{content:attr(data-label);flex:0 0 88px;color:var(--muted);font-size:13px}
    .gw-inv-items td.gw-inv-del{justify-content:flex-end}
    .gw-inv-foot .gj_submit_but_div,.gw-inv-foot .gj_submit_but_div>button{width:100%!important}
}
</style>
<section class="content-header">
  <h1><?php echo $invoice_id ? 'Edit Invoice' : 'Invoice'; ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active"><?php echo $invoice_id ? 'Edit Invoice' : 'Generate Invoice'; ?></li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
        <div class="box-header">
        </div>
        
<?php
/* Edit/new invoice form (2026-12-28): one navy palette taken from the Generate Invoice button, and every item line editable. */
function gw_inv_e($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

// Item names per type. Auto Invoice saves "Utility" lines with an id from the payment types, so both lists are offered there.
$gw_item_options = array('Utility' => array(), 'Payment' => array(), 'Laundry' => array());
$gw_items = mysql_query("SELECT u.unit_utility_id AS id, m.utility_master_name AS name FROM tbl_unit_utility u
    JOIN tbl_utility_master m ON m.utility_master_id=u.utility_mastr_id
    WHERE u.utility_unit_primary_id=".(int)$invoice_unit." AND u.unit_u_fixed_flag='0'", $link);
while ($gw_items && ($gw_item = mysql_fetch_assoc($gw_items))) $gw_item_options['Utility'][(int)$gw_item['id']] = gw_trim($gw_item['name']);
$gw_items = mysql_query("SELECT payment_type_id AS id, type_name AS name FROM tbl_payment_types ORDER BY type_name", $link);
while ($gw_items && ($gw_item = mysql_fetch_assoc($gw_items))) $gw_item_options['Payment'][(int)$gw_item['id']] = gw_trim($gw_item['name']);
$gw_item_options['Utility'] = gw_num($gw_item_options['Utility']) + gw_num( $gw_item_options['Payment']);
$gw_items = mysql_query("SELECT ldy_itm_id AS id, ldy_itm_name AS name FROM ldy_items_table ORDER BY ldy_itm_name", $link);
while ($gw_items && ($gw_item = mysql_fetch_assoc($gw_items))) $gw_item_options['Laundry'][(int)$gw_item['id']] = gw_trim($gw_item['name']);

/* One item line; $line = null gives the empty line used by "Add Item". */
function gw_inv_item_row($line, $options, $today) {
    $id = $line ? (int)$line['invoice_detail_id'] : '';
    $date = !$line ? $today : (!empty($line['invoice_item_date']) && $line['invoice_item_date'] !== '0000-00-00' ? gw_date('Y-m-d', gw_strtotime($line['invoice_item_date'])) : '');
    $type = $line ? (string)$line['invoice_item_type'] : '';
    $item = $line ? (int)$line['invoice_item'] : 0;
    $list = isset($options[$type]) ? $options[$type] : array();
    if ($item && !isset($list[$item])) $list[$item] = 'Item #'.$item.' (not in list)';
    $types = gw_array_keys($options);
    if ($type !== '' && !gw_in_array($type, $types, true)) $types[] = $type;
    $rate = '';
    if ($line && $line['invoice_item_rate'] !== null) {
        $rate = rtrim(gw_number_format((float)$line['invoice_item_rate'], 6, '.', ''), '0');
        $rate = gw_strlen(gw_substr($rate, gw_num(gw_strpos($rate, '.')) + 1)) < 2 ? gw_number_format((float)$rate, 2, '.', '') : $rate;
    }
    ?>
    <tr class="gw-inv-line">
        <td data-label="Date"><input type="hidden" name="invoice_detail_id[]" value="<?php echo $id; ?>"><input type="date" class="gj_inv_itm_date" name="invoice_item_date[]" value="<?php echo $date; ?>" aria-label="Item date"></td>
        <td data-label="Item Type"><select class="gj_inv_itm_type" name="invoice_item_type[]" aria-label="Item type"><option value="">Select Type</option><?php foreach ($types as $name) { ?><option value="<?php echo gw_inv_e($name); ?>"<?php echo $name === $type ? ' selected' : ''; ?>><?php echo gw_inv_e($name); ?></option><?php } ?></select></td>
        <td data-label="Item"><select class="gj_inv_itm" name="invoice_item[]" aria-label="Item"><option value="">Select Item</option><?php foreach ($list as $key => $name) { ?><option value="<?php echo (int)$key; ?>"<?php echo (int)$key === $item ? ' selected' : ''; ?>><?php echo gw_inv_e($name); ?></option><?php } ?></select></td>
        <td data-label="Description"><textarea class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="1" placeholder="Shown on the invoice" aria-label="Description"><?php echo "\n".gw_inv_e($line ? $line['invoice_item_desc'] : ''); ?></textarea></td>
        <td data-label="Units"><input type="number" step="any" class="gj_inv_itm_unit" name="invoice_item_unit[]" value="<?php echo $line ? gw_inv_e($line['invoice_item_unit']) : '1'; ?>" aria-label="Units"></td>
        <td data-label="Rate"><input type="number" step="any" class="gj_inv_itm_rate" name="invoice_item_rate[]" value="<?php echo $rate; ?>" placeholder="0.00" aria-label="Rate"></td>
        <td data-label="Total"><input type="text" readonly tabindex="-1" class="gj_inv_itm_total" name="invoice_item_total[]" value="<?php echo $line ? gw_number_format((float)$line['invoice_item_total'], 2, '.', '') : '0.00'; ?>" aria-label="Line total"></td>
        <td class="gw-inv-del"><button type="button" class="gj_inv_itm_del" title="Remove item" aria-label="Remove item"><i class="fa fa-trash-o"></i></button></td>
    </tr>
    <?php
}

$gw_paid_in_full = $invoice_id && (float)$receipt_amount > 0 && (float)$balance_amount <= 0;
$gw_void = $invoice_id && (int)$status === 5;
if ($gw_void) $gw_state = array('Void', 'is-void');
elseif (!$invoice_id) $gw_state = array('New', '');
elseif ($gw_paid_in_full) $gw_state = array('Paid', 'is-paid');
elseif ((float)$receipt_amount > 0) $gw_state = array('Partially paid', '');
else $gw_state = array((int)$status === 2 ? 'Paid' : 'Unpaid', (int)$status === 2 ? 'is-paid' : '');

$gw_user_name = '';
$gw_user_tables = array(1 => array('tbl_add_admin','aid','name','Developer'), 2 => array('tbl_add_owner','ownid','o_name','Owner'),
    3 => array('tbl_add_employee','eid','e_name','Employee'), 4 => array('tbl_add_rent','rid','r_full_name','Renter'),
    5 => array('tblsuper_admin','user_id','name','Super Admin'));
if ($created_user && isset($gw_user_tables[(int)$created_user_type])) {
    list($gw_table, $gw_key, $gw_name, $gw_role) = $gw_user_tables[(int)$created_user_type];
    $gw_user = mysql_query("SELECT $gw_name AS name FROM $gw_table WHERE $gw_key=".(int)$created_user, $link);
    if ($gw_user && ($gw_user = mysql_fetch_assoc($gw_user))) $gw_user_name = $gw_user['name'].' ('.$gw_role.')';
}
$gw_vats = array();
$gw_vat_result = mysql_query("SELECT id, tax_name, tax_rate FROM taxes WHERE tax_name LIKE 'VAT%'", $link);
while ($gw_vat_result && ($gw_vat = mysql_fetch_assoc($gw_vat_result))) $gw_vats[] = $gw_vat;
$gw_due_days = !empty($rowcheck) ? gateway_invoice_due_days($rowcheck, $link) : 7; /* Auto Invoice plan Due Days, else 7 */
?>
        <form id="inv_form" class="gw-inv" action="<?php echo gw_inv_e($form_url); ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id; ?>">
            <?php if ($invoice_id) { ?>
                <input type="hidden" name="invoice_lines_version" value="<?php echo $invoice_lines_version; ?>">
                <input type="hidden" name="invoice_status_original" value="<?php echo (int)$status; ?>">
            <?php } ?>
            <input type="hidden" name="lead_id" value="<?php echo gw_inv_e($lead_id); ?>">
            <input type="hidden" name="deal_id" value="<?php echo gw_inv_e(isset($_GET['deal_id']) ? $_GET['deal_id'] : ''); ?>">
            <input type="hidden" name="tax_id" id="tax_id" value="<?php echo $tax_id; ?>">
            <input type="hidden" name="tax_rate" id="tax_rate" value="<?php echo $tax_rate; ?>" class="gj_tax_rate">
            <input type="hidden" name="ldy_id" value="<?php echo gw_inv_e($ldy_id); ?>" class="gj_ldy_id">
            <?php foreach (array('invoice_customer_name','invoice_customer_address','invoice_customer_contact','invoice_customer_email',
                'invoice_complex','invoice_sub_division','invoice_owner','complex','sub_division','unit_name') as $gw_field) { ?>
            <input type="hidden" name="<?php echo $gw_field; ?>" value="<?php echo gw_inv_e($$gw_field); ?>">
            <?php } ?>
            <input type="hidden" name="invoice_unit" value="<?php echo gw_inv_e($invoice_unit); ?>" class="gj_inv_unit">
            <input type="hidden" name="invoice_sale_type" id="invoice_sale_type" value="<?php echo gateway_invoice_transaction_type($invoice_sale_type); ?>">
            <input type="hidden" name="hdn_status" value="<?php echo gw_inv_e($status); ?>" class="gj_hdn_status">
            <input type="hidden" name="crte_user" value="<?php echo gw_inv_e($gw_user_name); ?>">

            <div class="box-body">
                <?php if (!empty($msg)) { ?><p class="alert alert-danger"><?php echo $msg; ?></p><?php } ?>
                <div id="errobookingmessage"></div>

                <section class="gw-inv-card">
                    <header class="gw-inv-head"><i class="fa fa-file-text-o"></i><h3>Invoice Details</h3><span class="gw-inv-state <?php echo $gw_state[1]; ?>"><?php echo $gw_state[0]; ?></span></header>
                    <div class="gw-inv-body gw-inv-grid">
                        <div class="form-group">
                            <label for="invoice_no">Invoice No</label>
                            <input type="text" name="invoice_no" id="invoice_no" value="<?php echo gw_inv_e($invoice_no); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="invoice_date">Invoice Date</label>
                            <input type="date" name="invoice_date" id="invoice_date" value="<?php echo gw_inv_e($invoice_date); ?>">
                        </div>
                        <div class="form-group">
                            <label for="invoice_due_date">Due Date</label>
                            <input type="date" name="invoice_due_date" id="invoice_due_date" value="<?php echo gw_inv_e($invoice_due_date); ?>" readonly data-due-days="<?php echo (int)$gw_due_days; ?>">
                            <small class="text-muted"><?php echo (int)$gw_due_days; ?> days after the invoice date<?php echo !empty($rowcheck['invoice_schedule_uid']) ? ' (Auto Invoice Due Days)' : ''; ?></small>
                        </div>
                        <div class="form-group">
                            <label for="invoice_ref_no">Reference Code</label>
                            <input type="text" name="invoice_ref_no" id="invoice_ref_no" value="<?php echo gw_inv_e($invoice_ref_no); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="invoice_contact_no">Contact No</label>
                            <input type="text" name="invoice_contact_no" id="invoice_contact_no" value="<?php echo gw_inv_e($invoice_contact_no); ?>">
                        </div>
                        <div class="form-group">
                            <label for="invoice_vat">Is Tax Applicable?</label>
                            <select name="invoice_vat" id="invoice_vat">
                                <option value="No" data-id="0" data-rate="0">No Tax</option>
                                <?php foreach ($gw_vats as $gw_vat) { ?>
                                    <option value="<?php echo gw_inv_e($gw_vat['tax_name']); ?>" data-id="<?php echo (int)$gw_vat['id']; ?>" data-rate="<?php echo gw_inv_e($gw_vat['tax_rate']); ?>"<?php echo gw_eq($invoice_vat , $gw_vat['tax_name']) ? ' selected' : ''; ?>><?php echo gw_inv_e($gw_vat['tax_name']); ?></option>
                                <?php } ?>
                            </select>
                            <p class="gateway-vat-included" style="display:none;"><span class="gw_included_vat_rate">10</span>% VAT included</p>
                            <p class="gj_inv_itm_tax" style="display:none;">Tax % : <span class="gj_ii_tax"><?php echo gw_inv_e($invoice_tax_percentage); ?></span></p>
                            <?php if ($invoice_id) { ?><small class="text-muted">Tax is fixed on an issued invoice.</small><?php } ?>
                        </div>
                        <div class="form-group">
                            <label for="invoice_developer">Developer</label>
                            <select name="invoice_developer" id="invoice_developer"<?php if ($invoice_id) echo ' disabled'; ?>>
                                <option value="">Select Developer</option>
                                <?php foreach ($invoice_unit_biller_profiles as $devs) { ?>
                                    <option value="<?php echo (int)$devs['biller_profile_id']; ?>"<?php echo (int)$invoice_developer === (int)$devs['biller_profile_id'] ? ' selected' : ''; ?>><?php echo gw_inv_e($devs['company_name']); ?><?php echo !empty($devs['party_type']) ? ' ('.gw_inv_e($devs['party_type']).')' : ''; ?></option>
                                <?php } ?>
                            </select>
                            <?php if ($invoice_id) { ?><small class="text-muted">The developer is fixed on an issued invoice.</small><?php } ?>
                        </div>
                        <?php gateway_invoice_template_picker($invoice_unit_biller_profiles, $invoice_developer, $invoice_id ? $rowcheck : null, $link, 'Invoice Template'); ?>
                    </div>
                </section>

                <div class="gw-inv-parties">
                    <section class="gw-inv-card">
                        <header class="gw-inv-head"><i class="fa fa-user"></i><h3>Customer</h3></header>
                        <dl class="gw-inv-body">
                            <div><dt>Name</dt><dd><?php echo gw_inv_e(gw_trim($invoice_customer_name)) ?: '-'; ?></dd></div>
                            <div><dt>Address</dt><dd><?php echo gw_inv_e(gw_trim($invoice_customer_address)) ?: '-'; ?></dd></div>
                            <div><dt>Contact No</dt><dd><?php echo gw_inv_e(gw_trim($invoice_customer_contact)) ?: '-'; ?></dd></div>
                        </dl>
                    </section>
                    <section class="gw-inv-card">
                        <header class="gw-inv-head"><i class="fa fa-building-o"></i><h3>Property</h3></header>
                        <dl class="gw-inv-body">
                            <div><dt>Complex</dt><dd><?php echo gw_inv_e(gw_trim($complex)) ?: '-'; ?></dd></div>
                            <div><dt>Sub Division</dt><dd><?php echo gw_inv_e(gw_trim($sub_division)) ?: '-'; ?></dd></div>
                            <div><dt>Unit</dt><dd><?php echo gw_inv_e(gw_trim($unit_name)) ?: '-'; ?></dd></div>
                            <div><dt>Owner Name</dt><dd><?php echo gw_inv_e(gw_trim($invoice_owner)) ?: '-'; ?></dd></div>
                        </dl>
                    </section>
                    <section class="gw-inv-card">
                        <header class="gw-inv-head"><i class="fa fa-briefcase"></i><h3>Developer</h3></header>
                        <div class="gw-inv-body gj_inv_dev_dets"><p class="gj_inv_dev_data">-</p></div>
                    </section>
                </div>

                <section class="gw-inv-card">
                    <header class="gw-inv-head"><i class="fa fa-list"></i><h3>Invoice Items</h3><button type="button" class="gj_inv_itm_add_but"><i class="fa fa-plus"></i> Add Item</button></header>
                    <div class="gw-inv-scroll">
                        <table class="gw-inv-items">
                            <thead><tr><th>Date</th><th>Item Type</th><th>Item</th><th>Description</th><th class="is-num">Units</th><th class="is-num">Rate</th><th class="is-num">Total</th><th><span class="sr-only">Remove</span></th></tr></thead>
                            <tbody class="gj_inv_tbdy">
                                <?php foreach ($row_ids as $value) gw_inv_item_row($value, $gw_item_options, ''); ?>
                            </tbody>
                        </table>
                        <template id="gw_inv_new_line"><?php gw_inv_item_row(null, $gw_item_options, gateway_invoice_business_date($link)); ?></template>
                        <p class="gw-inv-empty">No items yet. Click Add Item.</p>
                    </div>
                    <div class="gw-inv-totals">
                        <p><span class="gj_invoice_subtotal_label">Total</span><b class="gj_ii_subtot"><?php echo gw_inv_e($invoice_sub_total); ?></b></p>
                        <p><span>Tax Amount</span><b class="gj_ii_tax_val"><?php echo gw_inv_e($invoice_tax); ?></b></p>
                        <p class="is-net"><span>Net Total</span><b class="gj_ii_net_tot"><?php echo gw_number_format((float)$invoice_net_total, 2, '.', ''); ?></b></p>
                        <p><span>Receipt Amount</span><b class="gj_ii_rec_amt"><?php echo gw_number_format((float)$receipt_amount, 2, '.', ''); ?></b></p>
                        <p class="is-balance"><span>Balance to Pay</span><b class="gj_ii_bal_amt"><?php echo gw_number_format((float)$balance_amount, 2, '.', ''); ?></b></p>
                    </div>
                    <input type="hidden" name="invoice_sub_total" value="<?php echo gw_inv_e($invoice_sub_total); ?>" class="gj_inv_sub_tot">
                    <input type="hidden" name="invoice_tax" value="<?php echo gw_inv_e($invoice_tax); ?>" class="gj_inv_tax">
                    <input type="hidden" name="invoice_tax_percentage" value="<?php echo gw_inv_e($invoice_tax_percentage); ?>" class="gj_inv_tax_perc">
                    <input type="hidden" name="invoice_net_total" value="<?php echo gw_inv_e($invoice_net_total); ?>" class="gj_inv_net_tot">
                    <input type="hidden" name="receipt_amount" value="<?php echo gw_inv_e($receipt_amount); ?>" class="gj_inv_ramt">
                    <input type="hidden" name="balance_amount" value="<?php echo gw_inv_e($balance_amount); ?>" class="gj_inv_bamt">
                </section>

                <?php if ($gw_paid_in_full) { ?><p class="gw-inv-thanks"><i class="fa fa-check-circle"></i> Thanks for the payment. This invoice is fully paid.</p><?php } ?>

                <section class="gw-inv-card">
                    <header class="gw-inv-head"><i class="fa fa-credit-card"></i><h3>Payment &amp; Notes</h3></header>
                    <div class="gw-inv-body gw-inv-pay">
                        <div>
                            <div class="form-group">
                                <label for="invoice_payment_method">Payment Mode</label>
                                <select name="invoice_payment_method" id="invoice_payment_method">
                                    <option value="">Select Payment Mode</option>
                                    <?php $gw_mode_found = gw_trim($invoice_payment_method) === '';
                                    $inv_pm_result = mysql_query("SELECT mode_name FROM payment_modes WHERE is_active=1 ORDER BY pay_mode_id", $link);
                                    while ($inv_pm_result && ($inv_pm_row = mysql_fetch_assoc($inv_pm_result))) {
                                        $gw_mode_on = !$gw_mode_found && strcasecmp(gw_trim($invoice_payment_method), gw_trim($inv_pm_row['mode_name'])) === 0;
                                        if ($gw_mode_on) $gw_mode_found = true; ?>
                                        <option value="<?php echo gw_inv_e($inv_pm_row['mode_name']); ?>"<?php echo $gw_mode_on ? ' selected' : ''; ?>><?php echo gw_inv_e($inv_pm_row['mode_name']); ?></option>
                                    <?php }
                                    if (!$gw_mode_found) { /* saved mode no longer in the active list */ ?><option value="<?php echo gw_inv_e($invoice_payment_method); ?>" selected><?php echo gw_inv_e($invoice_payment_method); ?></option><?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Is Invoice Editing Complete?</label>
                                <div class="gj_inv_compt_div">
                                    <label><input type="radio"<?php echo gw_num($invoice_complete) == 1 ? ' checked' : ''; ?> name="invoice_complete" class="gj_invoice_complete" value="1"> Yes</label>
                                    <label><input type="radio"<?php echo gw_num($invoice_complete) == 2 ? ' checked' : ''; ?> name="invoice_complete" class="gj_invoice_complete" value="2"> No</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="invoice_notes">Notes</label>
                            <textarea name="invoice_notes" id="invoice_notes" rows="5"><?php echo "\n".gw_inv_e($invoice_notes); ?></textarea>
                        </div>
                    </div>
                </section>

                <div class="gw-inv-foot">
                    <span><?php if ($gw_user_name !== '') { ?><i class="fa fa-user-circle-o"></i> User stamp: <b><?php echo gw_inv_e($gw_user_name); ?></b><?php } ?></span>
                    <div class="gj_submit_but_div"><?php gateway_invoice_form_buttons($invoice_id ? 'Update Invoice' : 'Generate Invoice'); ?></div>
                </div>
            </div>
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>

<script type="text/javascript">
    var issuedInvoice = <?php echo json_encode($issued_invoice_editor); ?>;
    function calculate() {
        var sub_total = 0.00;
        var tax = 0.00;
        var tax_perc = 0.00;
        var total = 0.00;
        var ramt = 0.00;
        var bamt = 0.00;

        $(".gj_inv_itm_total").each(function () {
            var line = $(this).closest('tr');
            if (line.find('.gj_inv_itm_type').val() || line.find('[name="invoice_detail_id[]"]').val()) sub_total += parseFloat($(this).val()) || 0;
        });

        var vat = $('#invoice_vat');
        var selectedTax = vat.find(':selected');
        tax_perc = parseFloat(selectedTax.attr('data-rate')) || 0;
        $('#tax_id').val(selectedTax.attr('data-id') || 0);
        $('#tax_rate').val(tax_perc);

        if($('.gj_inv_ramt').val()) {
            ramt = parseFloat($('.gj_inv_ramt').val());
        }

        gwInvoiceTemplate.sync();
        var includesVat = issuedInvoice ? issuedInvoice.includesVat
            : gwInvoiceTemplate.includesVat();
        tax_perc = issuedInvoice ? issuedInvoice.rate : (includesVat ? 10 : tax_perc);
        var recordedAmounts = issuedInvoice && Math.round(sub_total * 100) === Math.round(issuedInvoice.itemsTotal * 100);
        if (recordedAmounts) {
            sub_total = issuedInvoice.subtotal;
            tax = issuedInvoice.tax;
            total = issuedInvoice.net;
        } else if (includesVat) {
            total = sub_total;
            sub_total = Math.round(total / (1 + tax_perc / 100) * 100) / 100;
            tax = Math.round((total - sub_total) * 100) / 100;
        } else {
            tax = Math.round(sub_total * tax_perc) / 100;
            total = sub_total + tax;
        }
        vat.toggle(!includesVat).prop('disabled', !!issuedInvoice || includesVat);
        $('.gw_included_vat_rate').text(tax_perc);
        $('.gateway-vat-included').toggle(includesVat);
        $('.gj_inv_itm_tax').toggle(!includesVat && tax_perc > 0);
        $('.gj_inv_tax_perc').val(tax_perc);
        $('.gj_invoice_subtotal_label').text(includesVat ? 'Sub Total (including VAT)' : 'Total');

        bamt = recordedAmounts ? issuedInvoice.balance : Math.max(0, total - ramt); 

        sub_total = sub_total.toFixed(2);        
        $('.gj_ii_subtot').text(includesVat ? total.toFixed(2) : sub_total);
        $('.gj_inv_sub_tot').val(sub_total);

        $('.gj_ii_tax').text(tax_perc);

        tax = tax.toFixed(2);        
        $('.gj_ii_tax_val').text(tax);
        $('.gj_inv_tax').val(tax);

        total = total.toFixed(2);        
        $('.gj_ii_net_tot').text(total);
        $('.gj_inv_net_tot').val(total);

        bamt = bamt.toFixed(2);        
        $('.gj_ii_bal_amt').text(bamt);
        $('.gj_inv_bamt').val(bamt);
    }

    var gwItemOptions = <?php echo json_encode(gw_array_map(function ($list) {
        $rows = array();
        foreach ($list as $id => $name) $rows[] = array('id' => (string)$id, 'name' => $name);
        return $rows;
    }, $gw_item_options), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

    // Textareas grow with their text, so a long description is never cut off.
    function gwGrow(area) {
        area.style.height = 'auto';
        area.style.height = (area.scrollHeight + 2) + 'px';
    }
    function gwGrowAll() { $('.gj_inv_itm_desc, #invoice_notes').each(function () { gwGrow(this); }); }
    function gwItemName(row) {
        var option = row.find('.gj_inv_itm option:selected');
        return option.val() ? $.trim(option.text()) : '';
    }
    function gwEmptyNote() { $('.gw-inv-empty').toggle(!$('.gj_inv_tbdy tr').length); }

    $('.gj_inv_tbdy tr').each(function () { $(this).data('item-name', gwItemName($(this))); });

    $('body').on('click', '.gj_inv_itm_add_but', function () {
        var row = $(document.importNode(document.getElementById('gw_inv_new_line').content, true)).children('tr');
        $('.gj_inv_tbdy').append(row);
        gwEmptyNote();
        row.find('.gj_inv_itm_type').focus();
    });

    $('body').on('click', '.gj_inv_itm_del', function () {
        $(this).closest('tr').remove();
        gwEmptyNote();
        calculate();
    });

    // Units or rate changed (typed, pasted or stepped): line total, then the invoice totals.
    $('body').on('input change', '.gj_inv_itm_rate, .gj_inv_itm_unit', function () {
        var row = $(this).closest('tr');
        var total = (parseFloat(row.find('.gj_inv_itm_unit').val()) || 0) * (parseFloat(row.find('.gj_inv_itm_rate').val()) || 0);
        row.find('.gj_inv_itm_total').val((Math.round((total + (total < 0 ? -1e-9 : 1e-9)) * 100) / 100).toFixed(2));
        calculate();
    });

    $('body').on('change', '.gj_inv_itm_type', function () {
        var select = $(this).closest('tr').find('.gj_inv_itm').empty().append($('<option>', {value: '', text: 'Select Item'}));
        $.each(gwItemOptions[$(this).val()] || [], function (i, item) { select.append($('<option>', {value: item.id, text: item.name})); });
        calculate();
    });

    // Choosing an item never fills an empty description. Text that already holds the previous item's name is renamed
    // to the new item (the period in brackets stays); any other text is left alone.
    $('body').on('change', '.gj_inv_itm', function () {
        var row = $(this).closest('tr'), area = row.find('.gj_inv_itm_desc'), text = area.val();
        var name = gwItemName(row), previous = row.data('item-name') || '';
        if (!name) return;
        if (previous && text.indexOf(previous) !== -1) area.val(text.split(previous).join(name));
        row.data('item-name', name);
        gwGrow(area[0]);
    });

    $('body').on('input', '.gj_inv_itm_desc, #invoice_notes', function () { gwGrow(this); });
    $(window).on('load resize', gwGrowAll);
    gwGrowAll();
    gwEmptyNote();

    // Checked before sending, because the server rejects these and the changes on the page would be lost.
    function gwInvoiceProblem() {
        var rows = $('.gj_inv_tbdy tr'), problem = '';
        if (!$('#invoice_date').val()) return 'Enter the invoice date.';
        if (!rows.length) return 'Add at least one item to the invoice.';
        rows.each(function (i) {
            var row = $(this), saved = row.find('[name="invoice_detail_id[]"]').val();
            if (!saved && !row.find('.gj_inv_itm_type').val()) problem = 'Select the item type on line ' + (i + 1) + '.';
            else if (row.find('.gj_inv_itm_unit').val() === '' || row.find('.gj_inv_itm_rate').val() === '') problem = 'Enter the units and rate on line ' + (i + 1) + '.';
            return !problem;
        });
        if (problem) return problem;
        var paid = parseFloat($('.gj_inv_ramt').val()) || 0;
        if (issuedInvoice && paid > 0 && parseFloat($('.gj_inv_net_tot').val()) < paid && parseFloat($('.gj_inv_net_tot').val()) !== issuedInvoice.net) {
            return 'The net total cannot be lower than the ' + paid.toFixed(2) + ' already received.';
        }
        return '';
    }

    $('body').on('change', '#invoice_vat', calculate);
    calculate();

    $('body').on('change', '#invoice_developer', function(event){
        calculate();
        var biller = $(this).val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."invoice/ajax_biller_details.php"; ?>',
          
            data: {biller:biller},
            success: function(data){
                $('.gj_inv_dev_dets').html(data);
                $('.gj_inv_dev_dets').slideDown();
            }        
        });
    });

    if($('#invoice_developer').val()) {
       var biller = $('#invoice_developer').val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."invoice/ajax_biller_details.php"; ?>',
          
            data: {biller:biller},
            success: function(data){
                $('.gj_inv_dev_dets').html(data);
                $('.gj_inv_dev_dets').slideDown();
            }        
        }); 
    }

    $('body').on('click', '.gj_inv_submit_but', function(event){
        var problem = gwInvoiceProblem();
        if (problem) { alert(problem); return; }
        var iAnswer = confirm("Please confirm and verify all the data before submission");
        if(iAnswer){
            $('#inv_form').submit();
        }
    });

    // Due date = invoice date + due days (7, or the Auto Invoice plan's Due Days); read-only, the server works it out the same way.
    function gwSetDueDate() {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec($('#invoice_date').val() || '');
        if (!m) return;
        var days = parseInt($('#invoice_due_date').attr('data-due-days'), 10);
        if (isNaN(days) || days < 0) days = 7;
        var d = new Date(+m[1], +m[2] - 1, +m[3] + days);
        $('#invoice_due_date').val(d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2));
    }
    $('body').on('change input', '#invoice_date', gwSetDueDate);
    $(gwSetDueDate);
</script>


<?php include('../footer.php'); ?>
