<?php 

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
$his_ststs = implode("','", $his_ststs);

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

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && $_GET['lead_id'] > 0){
    $lead_id = $_GET['lead_id'];
}

if(isset($_GET['ldy_id']) && $_GET['ldy_id'] != '' && $_GET['ldy_id'] > 0){
    $ldy_id = $_GET['ldy_id'];
}

$invoice_id='';
$invoice_contact_no='';
$invoice_date=date("Y-m-d");
$invoice_due_date=date("Y-m-d");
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
      $_POST['invoice_date'] = date('Y-m-d', strtotime($_POST['invoice_date']));
    } elseif ($is_new_invoice) {
      $_POST['invoice_date'] = gateway_invoice_business_date($link);
    } else {
      unset($_POST['invoice_date']);
    }

    // Due date is always one week after the invoice (issue) date (2026-12-23); it is not typed in.
    if (isset($_POST['invoice_date'])) {
      $_POST['invoice_due_date'] = date('Y-m-d', strtotime($_POST['invoice_date'] . ' +7 days'));
    } else {
      unset($_POST['invoice_due_date']);
    }

    if(isset($_POST['invoice_billing_period_start']) && $_POST['invoice_billing_period_start']) {
      $_POST['invoice_billing_period_start'] = date('Y-m-d', strtotime($_POST['invoice_billing_period_start']));
    } elseif ($is_new_invoice) {
      $_POST['invoice_billing_period_start'] = gateway_invoice_business_date($link);
    } else {
      unset($_POST['invoice_billing_period_start']);
    }

    if(isset($_POST['invoice_billing_period_end']) && $_POST['invoice_billing_period_end']) {
      $_POST['invoice_billing_period_end'] = date('Y-m-d', strtotime($_POST['invoice_billing_period_end']));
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
    
    $year = date('Y');
    $max_id = $p_data ? $p_data['scode'] : "000001";
    $max_st = $p_data ? $p_data['prefix'] .'/' :  "INV/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['invoice_no'];
        // echo $max;
        if(($max)) {
            $max_no = substr($max, 9);
            $max_y = substr($max, 4);
            $max_yr = explode('-', $max_y);

            if(isset($max_yr[0]) && $year == $max_yr[0]) {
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
                $max_no = substr($max, 9);
                $max_y = substr($max, 4);
                $max_yr = explode('-', $max_y);

                if(isset($max_yr[0]) && $year == $max_yr[0]) {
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
          
            $inv_all_item=count($_POST['invoice_item_type']);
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
                  
            for($i=0;$i<$inv_all_item;$i++) {
                if($_POST['invoice_item_type'][$i]!='') {  
                    if(isset($ii_date[$i]) && $ii_date[$i]) {
                      $ii_date[$i] = date('Y-m-d', strtotime($ii_date[$i]));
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
                      <td style="border: 1px solid;"> '.date('d-m-Y', strtotime($ii_date[$i])).'</td>
                      <td style="border: 1px solid;"> '.$ii_type[$i].'</td>
                      <td style="border: 1px solid;"> '.$itm_nme.'</td>
                      <td style="border: 1px solid;"> '.$ii_desc[$i].'</td>
                      <td style="border: 1px solid;"> '.$ii_unit[$i].'</td>
                      <td style="border: 1px solid;">$ '.round($ii_rate[$i], 2).'</td>
                      <td style="border: 1px solid;">$ '.round($ii_total[$i], 2).'</td>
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
                      <p>Issue Date  : '.date('d-m-Y', strtotime($_POST['invoice_date'])).'</p>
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
                              <td style="border: 1px solid;">$ '.round($_POST[$inclusive_vat ? 'invoice_net_total' : 'invoice_sub_total'], 2).'</td>
                            </tr>

                            <tr>
                              <td colspan="6" align="right">'.($inclusive_vat ? 'VAT included' : 'Tax').' :</td>
                              <td style="border: 1px solid;">$ '.round($_POST['invoice_tax'], 2).'</td>
                            </tr>

                            <tr>
                              <td colspan="6" align="right">Net Total :</td>
                              <td style="border: 1px solid;">$ '.round($_POST['invoice_net_total'], 2).'</td>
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
        echo '<div class="alert alert-danger">'.htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8').'</div>';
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

    $form_url = WEB_URL . "invoice/add_invoice.php?id=".$_GET['id'];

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
    if (empty($complex) && $invoice_complex > 0) {
        $fb_bld = mysql_fetch_array(mysql_query("SELECT b.name as bname, a.name as aname FROM tbl_add_building_info b LEFT JOIN tbl_add_admin a ON a.aid = b.ownername WHERE b.bldid='" . (int)$invoice_complex . "' LIMIT 1", $link));
        if ($fb_bld) {
            $complex = $fb_bld['bname'];
            if (empty($invoice_owner)) $invoice_owner = $fb_bld['aname'];
        }
    }
    if (empty($unit_name) && $invoice_unit > 0) {
        $fb_unit = mysql_fetch_array(mysql_query("SELECT unit_no FROM tbl_add_unit WHERE uid='" . (int)$invoice_unit . "' LIMIT 1", $link));
        if ($fb_unit) $unit_name = $fb_unit['unit_no'];
    }
    if (empty($sub_division) && $invoice_sub_division > 0) {
        $fb_floor = mysql_fetch_array(mysql_query("SELECT f.floor_no FROM tbl_building_floor bf LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id WHERE bf.building_floor_id='" . (int)$invoice_sub_division . "' LIMIT 1", $link));
        if ($fb_floor) $sub_division = $fb_floor['floor_no'];
    }

    $row_ids = gateway_invoice_editor_details((int)$invoice_id, $link);
    $issued_invoice_editor = gateway_invoice_editor_basis($rowcheck, $row_ids);
    $invoice_lines_version = hash('sha256', serialize($row_ids));

    $receipt_amount = 0.00;
    $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$rowcheck[invoice_id]'");
    while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
        $receipt_amount = $receipt_amount + $inv_all_row['amount_paid'];
    }

    $balance_amount  = $invoice_net_total - $receipt_amount;
} else {
    $res_n_code = mysql_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);
    
     $session = $_SESSION['objLogin'];
     $user_id = $session['user_id'];
        
    $query = mysql_query("SELECT * from prefix_settings a where a.menu_name= 'invoice' AND a.uid= '".$user_id."'",$link); 
    $p_data = mysql_fetch_array($query);
    
    $year = date('Y');
    $max_id = $p_data ? $p_data['scode'] : "000001";
    $max_st = $p_data ? $p_data['prefix'] .'/' :  "INV/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['invoice_no'];
        // echo $max;
        if(($max)) {
            $max_no = substr($max, 9);
            $max_y = substr($max, 4);
            $max_yr = explode('-', $max_y);

            if(isset($max_yr[0]) && $year == $max_yr[0]) {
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
                $max_no = substr($max, 9);
                $max_y = substr($max, 4);
                $max_yr = explode('-', $max_y);

                if(isset($max_yr[0]) && $year == $max_yr[0]) {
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

    $deal_where_sql = !empty($deal_query_conditions) ? "(" . implode(" OR ", $deal_query_conditions) . ")" : "tbl_checklist_history.checklist_forin_id='$lead_id'";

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
    if ($invoice_id && !in_array((int)$invoice_developer, $invoice_unit_profile_ids, true)) {
        $recorded_biller = gateway_saved_invoice_biller((int)$invoice_developer, 0, '', $link);
        if ($recorded_biller) $invoice_unit_biller_profiles[] = $recorded_biller;
    }
    if (($invoice_sale_type === '' || $invoice_sale_type === null) && !empty($history_type)) {
        $invoice_sale_type = gateway_invoice_transaction_type($history_type);
    }
    if (!$invoice_id) {
        $preferred_invoice_biller_profile = gateway_unit_biller_profile((int)$invoice_unit, $invoice_sale_type, $link);
        if($preferred_invoice_biller_profile && in_array((int)$preferred_invoice_biller_profile['biller_profile_id'], $invoice_unit_profile_ids, true)) {
            $invoice_developer = (int)$preferred_invoice_biller_profile['biller_profile_id'];
        }
    }
?>


<style>
    .row.gj_inv_dev_dets,.gj_inv_cplx_dets,.gj_inv_cus_dets{
        background-color: #dae0ee !important;
    border-radius: 10px !important;
    box-shadow:none !important;
    }
    .gj_inv_cplx_dets,.gj_inv_cus_dets{
        min-height: 180px;
    }
    .row.gj_inv_dev_dets p,.gj_inv_cplx_dets p,.gj_inv_cus_dets p{
        font-size:16px;
        font-weight:500;
        color:#000;
        line-height:26px;
    }
    .gj_inv_dev_logo_img{
        border-radius:15px !important;
    }
    
    .inv-add thead th {
  background: #102967;
    color: #fff;
    font-size: 16px !important;
    font-weight: 600;
    text-transform: uppercase;
    text-align: center;
    padding: 4px 15px !important;
    border: 1px solid #dddddd54 !important;
    line-height: normal !important;
    vertical-align: middle !important;
}

.inv-add thead th button.btn-primary{
        padding: 7px 15px !important;
    border-radius: 40px !important;
    background-color: #b23939 ! Important;
    color: #fff !important;
    width: 100px;

}

 .inv-add tr td input,.inv-add tr td select,.inv-add tr td textarea{
     height:40px !Important;
     font-size:14px !Important;
     border-radius:5px !Important;
     border:1px solid #ccc !important;
 }
    .inv-add tr td.gj_inv_itm_date_td{
        display:flex;
        align-items:Center;
    }
    
    .inv-add tr td .gj_inv_itm_del{
        color:red;
        font-size:18px;
    }
    .invoice-widgets-cs {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin: 20px 0;
}

.invoice-widgets-cs p {
    flex: 1 1 220px;
    margin: 0;
    padding: 18px;
    border-radius: 10px;
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,.12);
    transition: .3s ease;
}

.invoice-widgets-cs p:hover {
    transform: translateY(-3px);
}

.invoice-widgets-cs p span {
    font-size: 18px;
    font-weight: 700;
}

/* Individual Widget Colors */

.gj_inv_itm_stot {
    background: linear-gradient(135deg, #3498db, #2980b9);
}

.gj_inv_itm_tax_val {
    background: linear-gradient(135deg, #f39c12, #e67e22);
}

.gj_inv_itm_ntot {
    background: linear-gradient(135deg, #27ae60, #1e8449);
}

.gj_inv_itm_ramt {
    background: linear-gradient(135deg, #8e44ad, #6c3483);
}

.gj_inv_itm_bamt {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
}


.box-body .form-group select, .box-body .form-group input,.box-body .form-group textarea {
    height: 42px;
    border: 1px solid #ccc;
    border-radius: 10px !important;
}
.box-body .form-group textarea{
    outline:0 !important;
}
.gj_inv_tnx {
    margin: 20px 0;
    padding: 15px 20px;
    background: linear-gradient(135deg, #28a745, #218838);
    color: #fff;
    font-size: 18px;
    font-weight: 700;
    text-align: center;
    border-radius: 8px;
    border-left: 6px solid #155724;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    letter-spacing: 0.5px;
}

.gj_inv_tnx::before {
    content: "✔ ";
    font-size: 20px;
    font-weight: bold;
}


</style>
<section class="content-header">
  <h1>Invoice</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Invoice</li>
    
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
        
        <form id="inv_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id; ?>">
            <?php if ($invoice_id) { ?>
                <input type="hidden" name="invoice_lines_version" value="<?php echo $invoice_lines_version; ?>">
                <input type="hidden" name="invoice_status_original" value="<?php echo (int)$status; ?>">
            <?php } ?>
            <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
            <input type="hidden" name="deal_id" value="<?php echo $_GET['deal_id']; ?>">
            <input type="hidden" name="tax_id" id="tax_id" value="<?php echo $tax_id; ?>">
            <input type="hidden" name="tax_rate" id="tax_rate" value="<?php echo $tax_rate; ?>" class="gj_tax_rate">
            <input type="hidden" name="ldy_id" value="<?php echo $ldy_id; ?>" class="gj_ldy_id">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="invoice_no">Invoice No :</label>

                                    <input type="text" name="invoice_no" id="invoice_no" value="<?php echo $invoice_no; ?>" readonly>                      
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_date">Invoice Date :</label>

                                    <input type="date" name="invoice_date" id="invoice_date" value="<?php echo $invoice_date; ?>">                      
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_due_date">Due Date :</label>

                                    <?php $gw_due_days = !empty($rowcheck) ? gateway_invoice_due_days($rowcheck, $link) : 7; /* Auto Invoice plan Due Days, else 7 */ ?>
                                    <input type="date" name="invoice_due_date" id="invoice_due_date" value="<?php echo $invoice_due_date; ?>" readonly data-due-days="<?php echo (int)$gw_due_days; ?>" title="<?php echo (int)$gw_due_days; ?> days after the invoice date">
                                    <small class="text-muted"><?php echo (int)$gw_due_days; ?> days after the invoice date<?php echo !empty($rowcheck['invoice_schedule_uid']) ? ' (Auto Invoice Due Days)' : ''; ?></small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_ref_no">Reference Code :</label>

                                    <input type="text" name="invoice_ref_no" id="invoice_ref_no" value="<?php echo $invoice_ref_no; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_contact_no">Contact No :</label>

                                    <input type="text" name="invoice_contact_no" id="invoice_contact_no" value="<?php echo $invoice_contact_no; ?>">
                                </div>
                            </div>
                        </div>

    <div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="invoice_vat">Is Tax Applicable ? :</label>

            <?php
            $result = mysql_query("SELECT id, tax_name, tax_rate FROM taxes WHERE tax_name LIKE 'VAT%'", $link);

            while ($row = mysql_fetch_assoc($result)) {
                $inv_vat[] = $row;
            }
            ?>
            <select name="invoice_vat" id="invoice_vat">
                <option value="No" data-id="0" data-rate="0">No Tax</option>
                <?php foreach($inv_vat as $i_vat) { ?>
                    <option value="<?php echo $i_vat['tax_name']; ?>" data-id="<?php echo $i_vat['id']; ?>" data-rate="<?php echo $i_vat['tax_rate']; ?>" <?php if($invoice_vat == $i_vat['tax_name']) {echo 'selected';} ?>> 
                        <?php echo $i_vat['tax_name']; ?> 
                    </option>
                <?php } ?>
            </select>
            <p class="gateway-vat-included" style="display:none;"><span class="gw_included_vat_rate">10</span>% VAT included</p> 

            <p <?php if($invoice_vat == 'Yes') {echo 'style="display: block;"';} else { echo 'style="display: none;"'; }?> class="gj_inv_itm_tax">
                Tax % : <span class="gj_ii_tax"><?php echo $invoice_tax_percentage; ?></span>
            </p>                   
        </div>
    </div>
</div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="invoice_developer">Choose Developer :</label>
                                    <select name="invoice_developer" id="invoice_developer"<?php if ($invoice_id) echo ' disabled'; ?>>
                                        <option value=""> Select Developer</option>
                                        <?php 
                                         foreach($invoice_unit_biller_profiles as $devs) { ?>
                                            <option value="<?php echo (int)$devs['biller_profile_id']; ?>" <?php if((int)$invoice_developer === (int)$devs['biller_profile_id']){echo 'selected';}?> ><?php echo htmlspecialchars($devs['company_name'], ENT_QUOTES, 'UTF-8'); ?><?php echo !empty($devs['party_type']) ? ' (' . htmlspecialchars($devs['party_type'], ENT_QUOTES, 'UTF-8') . ')' : ''; ?></option>
                                         <?php } ?>
                                    </select>                    
                                </div>
                            </div>
                        </div>

                        <div class="row gj_inv_dev_dets" style="display: none;">
                            <div class="col-md-6">
                                <div class="gj_inv_dev_infs">
                                    <p class="gj_inv_dev_data"></p>
                                    <p class="gj_inv_dev_data"></p>
                                    <p class="gj_inv_dev_data"></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="gj_inv_dev_infs gj_inv_dev_logo">
                                    <img src="" class="gj_inv_dev_logo_img" height="20" width="20">
                                </div>
                            </div>
                        </div>

                        <?php gateway_invoice_template_picker($invoice_unit_biller_profiles, $invoice_developer, $invoice_id ? $rowcheck : null, $link); ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="gj_inv_cus_dets">
                            <input type="hidden" value="<?php echo $invoice_customer_name; ?>" name="invoice_customer_name">
                            <input type="hidden" value="<?php echo $invoice_customer_address; ?>" name="invoice_customer_address">
                            <input type="hidden" value="<?php echo $invoice_customer_contact; ?>" name="invoice_customer_contact">
                            <input type="hidden" value="<?php echo $invoice_customer_email; ?>" name="invoice_customer_email">

                            <p class="gj_inv_cus_data">Customer Name : <span><?php echo $invoice_customer_name; ?></span></p>
                            <p class="gj_inv_cus_data">Address : <span><?php echo $invoice_customer_address; ?></span></p>
                            <p class="gj_inv_cus_data">Contact No : <span><?php echo $invoice_customer_contact; ?></span></p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="gj_inv_cplx_dets">
                            <input type="hidden" name="invoice_complex" value="<?php echo $invoice_complex; ?>">
                            <input type="hidden" name="invoice_sub_division" value="<?php echo $invoice_sub_division; ?>">
                            <input type="hidden" name="invoice_unit" value="<?php echo $invoice_unit; ?>" class="gj_inv_unit">
                            <input type="hidden" name="invoice_owner" value="<?php echo $invoice_owner; ?>">

                            <input type="hidden" name="complex" value="<?php echo $complex; ?>" class="gj_inv_complex_name">
                            <input type="hidden" name="sub_division" value="<?php echo $sub_division; ?>" class="gj_sd_name">
                            <input type="hidden" name="unit_name" value="<?php echo $unit_name; ?>" class="gj_unt_name">

                            <p class="gj_inv_cmlx_data">Complex : <span><?php echo $complex; ?></span></p>
                            <p class="gj_inv_cmlx_data">Sub Division : <span><?php echo $sub_division; ?></span></p>
                            <p class="gj_inv_cmlx_data">Unit : <span></span><?php echo $unit_name; ?></p>
                            <!-- <p class="gj_inv_cmlx_data">Type : <span><?php echo $history_type; ?></span></p> -->
                            <p class="gj_inv_cmlx_data">Owner Name : <span><?php echo $invoice_owner; ?></span></p>

                            <input type="hidden" name="invoice_sale_type" id="invoice_sale_type" value="<?php echo gateway_invoice_transaction_type($invoice_sale_type); ?>">

                            <!-- <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_billing_period_start">Billing Period Start :</label>

                                        <input type="date" name="invoice_billing_period_start" id="invoice_billing_period_start" value="<?php echo $invoice_billing_period_start; ?>">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_billing_period_end">Billing Period End :</label>

                                        <input type="date" name="invoice_billing_period_end" id="invoice_billing_period_end" value="<?php echo $invoice_billing_period_end; ?>">
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12" style="margin-top:20px">
                        <div class="gj_inv_itm_table table-responsive">
                            <table class="table table-striped table-bordered inv-add">
                                <thead>
                                    <tr>
                                        <th><button type="button" class="btn btn-primary gj_inv_itm_add_but">Add</button></th>
                                        <!-- <th>No</th> -->
                                        <th>Item Type</th>
                                        <th>Item</th>
                                        <th>Description</th>
                                        <th>Units</th>
                                        <th>Rate</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody class="gj_inv_tbdy">
                                    <?php if ($row_ids) { foreach ($row_ids as $value) { ?>
                                            <tr>
                                                <td>
                                                  <input type="hidden" name="invoice_detail_id[]" value="<?php echo (int)$value['invoice_detail_id']; ?>">
                                                  <input type="text" readonly class="gj_inv_itm_date" value="<?php if($value['invoice_item_date']) { echo date('d-m-Y', strtotime($value['invoice_item_date'])); } ?>" name="invoice_item_date[]">
                                                </td>

                                                <td>
                                                  <input type="text" readonly class="gj_inv_itm_type" value="<?php echo $value['invoice_item_type']; ?>" name="invoice_item_type[]">
                                                </td>

                                                <td>
                                                    <?php 
                                                        $data_it = '<option value="">Select Item</option>'; 
                                                        $itm_id = '';
                                                        $itm_ne = '';
                                                        if($value['invoice_item_type'] == "Utility") {
                                                            if($invoice_unit) {
                                                                $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$invoice_unit."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                                                                while($ut_rows = mysql_fetch_array($unitutilityv)){
                                                                    if($value['invoice_item'] == $ut_rows['unit_utility_id']) {
                                                                        $data_it.= '<option selected value="'.$ut_rows['unit_utility_id'].'">'.$ut_rows['utility_master_name'].'</option>';

                                                                        $itm_id = $ut_rows['unit_utility_id'];
                                                                        $itm_ne = $ut_rows['utility_master_name'];
                                                                    } else {
                                                                        $data_it.= '<option value="'.$ut_rows['unit_utility_id'].'">'.$ut_rows['utility_master_name'].'</option>';

                                                                    }
                                                                }
                                                            }

                                                        } else if($value['invoice_item_type'] == "Payment") {
                                                            $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
                                                            while($rows_pay = mysql_fetch_array($payment)){
                                                                if($value['invoice_item'] == $rows_pay['payment_type_id']) {
                                                                    $data_it.= '<option selected value="'.$rows_pay['payment_type_id'].'">'.$rows_pay['type_name'].'</option>';

                                                                    $itm_id = $rows_pay['payment_type_id'];
                                                                    $itm_ne = $rows_pay['type_name'];
                                                                } else {
                                                                    $data_it.= '<option value="'.$rows_pay['payment_type_id'].'">'.$rows_pay['type_name'].'</option>';
                                                                }
                                                            }
                                                        } else if($value['invoice_item_type'] == "Laundry") {
                                                            $l_itms = mysql_query("SELECT ldy_items_table.* FROM ldy_items_table",$link);
                                                            while($rows_l_itms = mysql_fetch_array($l_itms)){
                                                                if($value['invoice_item'] == $rows_l_itms['ldy_itm_id']) {
                                                                    $data_it.= '<option selected value="'.$rows_l_itms['ldy_itm_id'].'">'.$rows_l_itms['ldy_itm_name'].'</option>';

                                                                    $itm_id = $rows_l_itms['ldy_itm_id'];
                                                                    $itm_ne = $rows_l_itms['ldy_itm_name'];
                                                                } else {
                                                                    $data_it.= '<option value="'.$rows_l_itms['ldy_itm_id'].'">'.$rows_l_itms['ldy_itm_name'].'</option>';
                                                                }
                                                            }
                                                        }
                                                    ?>

                                                    <input type="hidden" readonly class="gj_inv_itm" value="<?php echo $itm_id; ?>" name="invoice_item[]">

                                                    <input type="text" readonly class="gj_inv_itm_hdn" value="<?php echo $itm_ne; ?>" name="invoice_item_hdn[]">
                                                </td>

                                                <td><textarea readonly class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="2"><?php echo $value['invoice_item_desc']; ?></textarea></td>

                                                <td><input readonly type="number" class="gj_inv_itm_unit" value="<?php echo $value['invoice_item_unit']; ?>" name="invoice_item_unit[]"></td>

                                                <td><input readonly type="text" value="<?php echo $value['invoice_item_rate']; ?>" class="gj_inv_itm_rate" name="invoice_item_rate[]"></td>

                                                <td><input readonly type="text" value="<?php echo $value['invoice_item_total']; ?>" class="gj_inv_itm_total" name="invoice_item_total[]" readonly></td></tr>
                                        <?php }
                                    } ?>
                                </tbody>
                            </table>

                            <div class="invoice-widgets-cs">
                                <p class="gj_inv_itm_stot"><span class="gj_invoice_subtotal_label">Total</span> : <span class="gj_ii_subtot"><?php echo $invoice_sub_total; ?></span></p>
                                            <p class="gj_inv_itm_tax_val">Tax Amount : <span class="gj_ii_tax_val"><?php echo $invoice_tax; ?></span></p>
                                            <p class="gj_inv_itm_ntot">Net Total : <span class="gj_ii_net_tot"><?php echo number_format((float)$invoice_net_total, 2, '.', ''); ?></span></p>

                                            <p class="gj_inv_itm_ramt">Receipt Amount : <span class="gj_ii_rec_amt"><?php echo number_format((float)$receipt_amount, 2, '.', ''); ?></span></p>

                                            <p class="gj_inv_itm_bamt">Balance to Pay : <span class="gj_ii_bal_amt"><?php echo number_format((float)$balance_amount, 2, '.', ''); ?></span></p>

                                            <input type="hidden" name="invoice_sub_total" value="<?php echo $invoice_sub_total; ?>" class="gj_inv_sub_tot">
                                            <input type="hidden" name="invoice_tax" value="<?php echo $invoice_tax; ?>" class="gj_inv_tax">
                                            <input type="hidden" name="invoice_tax_percentage" value="<?php echo $invoice_tax_percentage; ?>" class="gj_inv_tax_perc">
                                            <input type="hidden" name="invoice_net_total" value="<?php echo $invoice_net_total; ?>" class="gj_inv_net_tot">

                                            <input type="hidden" name="receipt_amount" value="<?php echo $receipt_amount; ?>" class="gj_inv_ramt">
                                            <input type="hidden" name="balance_amount" value="<?php echo $balance_amount; ?>" class="gj_inv_bamt">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <p class="gj_inv_tnx">Thanks for the payment...</p>
                    </div>
                </div>

                <div class="row input-fields">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_payment_method">Payment Mode :</label>

                            <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
                            <select class="form-control" name="invoice_payment_method" id="invoice_payment_method">
                                <option value="">Select Payment Mode</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if($invoice_payment_method==$inv_pm_row['mode_name']){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_notes">Notes :</label>

                            <textarea name="invoice_notes" id="invoice_notes" rows="5"><?php echo $invoice_notes; ?></textarea>

                            <input type="hidden" name="hdn_status" value="<?php echo $status; ?>" class="gj_hdn_status">
                        </div>
                    </div>

                    <!-- <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">Status :</label>

                            <select name="status" id="status">
                                <option value=""> Select Status</option>
                                <option <?php if($status==1){echo 'selected';}?> value="1"> Unpaid</option>
                                <option <?php if($status==2){echo 'selected';}?> value="2"> Paid</option>
                                <option <?php if($status==3){echo 'selected';}?> value="3"> Partial</option>
                                
                                <?php if(isset($invoice_id) && $invoice_id) { 
                                  $rec_chk = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id=".$invoice_id);
                                  if($row_recchk = mysql_fetch_array($rec_chk)) { ?>
                                    <option disabled <?php if($status==4){echo 'selected';}?> value="4"> Bad Dept</option>
                                    <option disabled <?php if($status==5){echo 'selected';}?> value="5"> Void</option>
                                  <?php } else { ?>
                                    <option <?php if($status==4){echo 'selected';}?> value="4"> Bad Dept</option>
                                    <option <?php if($status==5){echo 'selected';}?> value="5"> Void</option>
                                  <?php } 
                                } else { ?>
                                  <option <?php if($status==4){echo 'selected';}?> value="4"> Bad Dept</option>
                                  <option <?php if($status==5){echo 'selected';}?> value="5"> Void</option>
                                <?php } ?>
                                    
                            </select> 
                        </div>
                    </div> -->

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_complete">Is Invoice Editing Complete :</label>

                            <div class="gj_inv_compt_div">
                              <span><input type="radio" <?php if($invoice_complete == 1) { echo "checked"; } ?> name="invoice_complete" class="gj_invoice_complete" value="1">Yes</span>

                              <span><input type="radio" <?php if($invoice_complete == 2) { echo "checked"; } ?> name="invoice_complete" class="gj_invoice_complete" value="2">No</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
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
                            <button type="button" class="gj_inv_submit_but btn btn-success">Save</button>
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
            if (line.find('.gj_inv_itm_type').val()) sub_total += parseFloat($(this).val()) || 0;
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

    var s_no = 0;
    <?php if(isset($row_ids) && sizeof($row_ids) != 0) {
        echo 's_no='.count($row_ids).';';
    } ?>
    $('body').on('click', '.gj_inv_itm_add_but', function(event){
        s_no = s_no + 1;
        // $(".gj_inv_tbdy").prepend('<tr><td>'+s_no+'</td><td><select class="gj_inv_itm_type" name="invoice_item_type[]"><?php echo $iit_data; ?></select></td><td><select class="gj_inv_itm" name="invoice_item[]"><option value="">Select Item</option></select></td><td><textarea class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="2"></textarea></td><td><input type="number" class="gj_inv_itm_unit" name="invoice_item_unit[]"></td><td><input type="text" class="gj_inv_itm_rate" name="invoice_item_rate[]"></td><td><input type="text" class="gj_inv_itm_total" name="invoice_item_total[]" readonly></td></tr>');

        $(".gj_inv_tbdy").append('<tr class="gj_inv_itm_tr"><td class="gj_inv_itm_date_td"><i class="fa fa-trash-o gj_inv_itm_del"></i> <input type="date" class="gj_inv_itm_date" value="<?php echo gateway_invoice_business_date($link); ?>" name="invoice_item_date[]"><input type="hidden" name="invoice_detail_id[]" value=""></td><td><select class="gj_inv_itm_type" name="invoice_item_type[]"><?php echo $iit_data; ?></select></td><td><select class="gj_inv_itm" name="invoice_item[]"><option value="">Select Item</option></select></td><td><textarea class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="2"></textarea></td><td><input type="number" class="gj_inv_itm_unit" name="invoice_item_unit[]"></td><td><input type="text" class="gj_inv_itm_rate" name="invoice_item_rate[]"></td><td><input type="text" class="gj_inv_itm_total" name="invoice_item_total[]" readonly></td></tr>');
    });

    $('body').on('click', '.gj_inv_itm_del', function(event){
        s_no = s_no - 1;
        $(this).closest('tr').remove();
        calculate();
    });

    $('body').on('keyup', '.gj_inv_itm_rate', function(event){
        var rate = parseFloat($(this).val());
        var i_unit = 0;

        if($(this).closest('tr').find('.gj_inv_itm_unit').val()) {
            i_unit = parseInt($(this).closest('tr').find('.gj_inv_itm_unit').val());
        }

        sub_tot = rate * i_unit;
        sub_tot = sub_tot.toFixed(2);  

        $(this).closest('tr').find('.gj_inv_itm_total').val(sub_tot);
        calculate();
    });

    $('body').on('keyup', '.gj_inv_itm_unit', function(event){
        var i_unit = parseInt($(this).val());
        var rate = 0;

        if($(this).closest('tr').find('.gj_inv_itm_rate').val()) {
            rate = parseFloat($(this).closest('tr').find('.gj_inv_itm_rate').val());
            
            sub_tot = rate * i_unit;
            sub_tot = sub_tot.toFixed(2);

            $(this).closest('tr').find('.gj_inv_itm_total').val(sub_tot);
            calculate();
        }
    });

    $('body').on('change', '.gj_inv_itm_unit', function(event){
        var i_unit = parseInt($(this).val());
        var rate = 0;

        if($(this).closest('tr').find('.gj_inv_itm_rate').val()) {
            rate = parseFloat($(this).closest('tr').find('.gj_inv_itm_rate').val());
            
            sub_tot = rate * i_unit;
            sub_tot = sub_tot.toFixed(2);

            $(this).closest('tr').find('.gj_inv_itm_total').val(sub_tot);
            calculate();
        }
    });

    $('body').on('change', '.gj_inv_itm_type', function(event){
        calculate();
      
        var type = $(this).val();
         
        var unit = '';
        var ths = $(this);
       
        if($('.gj_inv_unit').val()) {
            unit = $('.gj_inv_unit').val();
            //unit = $('.gj_inv_unit').val();

            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."invoice/ajax_select_item.php"; ?>',
              
                data: {type:type, unit:unit},
                success: function(data){
                    ths.closest('tr').find('.gj_inv_itm').html(data);
                }        
            });
        }
    });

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
