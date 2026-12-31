<?php require_once __DIR__ . '/../php_compat.php';
session_start();
include("../config.php");

$lead_id = 0;
$invoice_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

$invoice_id='';
$invoice_contact_no='';
$invoice_date='';
$invoice_due_date='';
$invoice_vat='';
$invoice_developer='';
$invoice_customer_name='';
$invoice_customer_address='';
$invoice_customer_contact='';
$invoice_complex='';
$invoice_sub_division='';
$invoice_unit='';
$invoice_owner='';
$invoice_sale_type='';
$invoice_billing_period_start='';
$invoice_billing_period_end='';
$invoice_sub_total='';
$invoice_tax='';
$invoice_net_total='';
$invoice_tax_percentage='';
$invoice_payment_method='';
$invoice_notes='';
$status='';


$logo = '';
$complex = '';
$sub_division = '';
$unit_name = '';
$history_type = '';
$row_ids = array();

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

$resulting = mysql_query("SELECT * FROM invoice WHERE status <> 2",$link);
while ($rowcheck = mysql_fetch_array($resulting)) {
    if($rowcheck) {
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
          $status=$rowcheck['status'];

        $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status='confirmed' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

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
            $invoice_complex = $row_deal['histor_building'];
            $invoice_sub_division = $row_deal['history_floor'];
            $invoice_unit = $row_deal['history_unit'];
            $invoice_owner = $row_deal['dev_name'];

            $complex = $row_deal['complex'];
            $sub_division = $row_deal['sub_division'];
            $unit_name = $row_deal['unit_no'];
            $history_type = $row_deal['history_type'];
        }

        $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.invoice_id=".$invoice_id);
            
        $row_ids = mysql_fetch_assoc($result_ids);
        // print_r($row_ids);

        $result_biller = mysql_query("SELECT * from biller where biller_id = '" . (int) $invoice_developer. "'",$link);
        $rows_biller = mysql_fetch_array($result_biller);
        if($rows_biller) {
            $logo = WEB_URL.'img/upload/'.$rows_biller['logo'];
        }

        $vat_infs = '';
        $build_infs = '';
        $tot_infs = '';
        if($invoice_vat == "Yes") {
            $vat_infs = '<p class="gj_vwinv_vat_tpe">VAT Invoice</p>';                
            $build_infs = '<p class="gj_vwinv_uno">Unit No : '.$unit_name.'</p>
                <p class="gj_vwinv_sd">Sub Division : '.$sub_division.'</p>
                <p class="gj_vwinv_clx">Complex : '.$complex.'</p>';

            $tot_infs = '<tr class="gj_vwinv_tot_th">
                <th style="border: 1px solid;" colspan="5" class="text-right"> Total : </th>
                <th style="border: 1px solid;"> $ '.$invoice_sub_total.' </th>
            </tr>

            <tr class="gj_vwinv_tot_th">
                <th style="border: 1px solid;" colspan="5" class="text-right"> Tax : </th>
                <th style="border: 1px solid;"> $ '.$invoice_tax.' </th>
            </tr>';
        } else {
            $vat_infs = '<p class="gj_vwinv_vat_tpe">Non VAT Invoice</p>';           
        }   

        $ind_infs='';
        $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.invoice_id=".$invoice_id);
        $i = 1;
        while($value = mysql_fetch_array($result_ids)) { 
            $Item='';
            if($value['invoice_item_type'] == "Utility") {
                if($invoice_unit) {
                    $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$invoice_unit."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$value['invoice_item']."'",$link);
                    if($ut_rows = mysql_fetch_array($unitutilityv)){
                        $Item = $ut_rows['utility_master_name'];
                    }
                }
            } else if($value['invoice_item_type'] == "Payment") {
                $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id=".$value['invoice_item'],$link);
                if($rows_pay = mysql_fetch_array($payment)){
                    $Item = $rows_pay['type_name'];
                }
            }
            
            $ind_infs.='<tr>
                <td style="border: 1px solid;">'.$i.'</td>

                <td style="border: 1px solid;">'.$Item.'</td>

                <td style="border: 1px solid;">'.$value['invoice_item_desc'].'</td>

                <td style="border: 1px solid;">'.$value['invoice_item_unit'].'</td>

                <td style="border: 1px solid;">$ '.$value['invoice_item_rate'].'</td>

                <td style="border: 1px solid;">$ '.$value['invoice_item_total'].'</td>
            </tr>';

            $i = gw_num($i) + 1;
        }

        echo $mail_invoice='<table style="width: 500px;border: 1px solid;margin: 0px auto 30px;">
            <tr>
                <td style="border: 1px solid;"><img src="'.$logo.'" style="width: 100%;"></td>
                <td style="border: 1px solid;">
                    '.$vat_infs.'
                    <p class="gj_vwinv_vat_isdate">Issue Date : '.gw_date('d F Y', gw_strtotime($invoice_date)).'</p>

                    <p class="gj_vwinv_vat_duedate">Due Date : '.gw_date('d F Y', gw_strtotime($invoice_due_date)).'</p>
                </td>
                <td style="border: 1px solid;">
                    <p class="gj_vwinv_no">No : '.$invoice_no.'</p>

                    '.$build_infs.'
                </td>
            </tr>

            <tr>
                <td colspan="3" style="border: 1px solid; text-align: center;">
                    <p class="gj_vwinv_cus_names">Company Name/Customer Name : '.$invoice_customer_name.'</p>
                    <p class="gj_vwinv_cus_names">Address : '.$invoice_customer_address.'</p>
                    <p class="gj_vwinv_ref_no">Contract No : '.$invoice_ref_no.'</p>
                    <p class="gj_vwinv_prd">Period : '.gw_date('d F Y', gw_strtotime($invoice_billing_period_start)).' - '.gw_date('d F Y', gw_strtotime($invoice_billing_period_end)).'</p>
                </td>
            </tr>
        </table>

        <table style="width: 500px;border: 1px solid;margin: 0px auto 30px;">
            <thead>
                <tr>
                    <th style="border: 1px solid;">No</th>
                    <th style="border: 1px solid;">Item</th>
                    <th style="border: 1px solid;">Description</th>
                    <th style="border: 1px solid;">Units</th>
                    <th style="border: 1px solid;">Rate</th>
                    <th style="border: 1px solid;">Total</th>
                </tr>
            </thead>

            <tbody>
                '.$ind_infs.'

                '.$tot_infs.'
                    
                <tr class="gj_vwinv_tot_th">
                    <th colspan="5" class="text-right" style="border: 1px solid;"> Net Total : </th>
                    <th style="border: 1px solid;"> $ '.$invoice_net_total.' </th>
                </tr>
            </tbody>
        </table>

        <p style="text-align: center;">Thank you for your payment.</p>

        <div style="text-align: center;">
            <p class="gj_vwinv_pmd">Payment Methods : '.$invoice_payment_method.'</p>
            <p class="gj_vwinv_not">Notes : '.$invoice_notes.'</p>
        </div>';

        $mail_subject="Payment Due - ".$invoice_no;
        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        $headers.= "MIME-Version: 1.0\r\n";
        // $headers.= "From: ".$admin_email."\r\n";

        $to = $email;
    }
}
?>
