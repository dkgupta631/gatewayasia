<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
$error = 0;
$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}
if(isset($_POST['type']) && $_POST['type'] == "send_mail") {
    if(isset($_POST['inv_id']) && $_POST['inv_id']) {
        $resulting = mysql_query("SELECT invoice.*,tbl_call_checklist.* FROM invoice LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id = ".$_POST['inv_id'],$link);
        if($row=mysql_fetch_array($resulting)) {
          if(isset($row['checklist__email']) && $row['checklist__email']) {
            $subject="Payment Reminder - ".$row['invoice_no'];
            $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
            $headers.= "MIME-Version: 1.0\r\n";
            $logo = WEB_URL."img/286-x-98.png";

            $vat_c = '<p class="gj_vwinv_vat_tpe">Non VAT Invoice</p>';
            $tr_subs='';
            if($row['invoice_vat'] == "Yes") {
                $vat_c = '<p class="gj_vwinv_vat_tpe">VAT Invoice</p>';
                $tr_subs='<tr class="gj_vwinv_tot_th">
                    <th style="font-size: 14px;font-weight: bold;color: white;" colspan="5" class="text-right"> Total : </th>
                    <th style="font-size: 14px;font-weight: bold;color: white;"> $ '.$row["invoice_sub_total"].' </th>
                </tr>

                <tr class="gj_vwinv_tot_th">
                    <th style="font-size: 14px;font-weight: bold;color: white;" colspan="5" class="text-right"> Tax : </th>
                    <th style="font-size: 14px;font-weight: bold;color: white;"> $ '.$row["invoice_tax"].' </th>
                </tr>';
            }

            $trs='';

            $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.invoice_id=".$row['invoice_id']);
            $i = 1;
            while($value = mysql_fetch_array($result_ids)) { 
                $Item='';
                if($value['invoice_item_type'] == "Utility") {
                    if($row['invoice_unit']) {
                        $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$value['invoice_item']."'",$link);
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

                $trs.= '<tr>
                    <td style="font-size: 14px;font-weight: bold;color: white;">'.$i.'</td>

                    <td style="font-size: 14px;font-weight: bold;color: white;">'.$Item.'</td>

                    <td style="font-size: 14px;font-weight: bold;color: white;">'.$value['invoice_item_desc'].'</td>

                    <td style="font-size: 14px;font-weight: bold;color: white;">'.$value['invoice_item_unit'].'</td>

                    <td style="font-size: 14px;font-weight: bold;color: white;">$ '.$value['invoice_item_rate'].'</td>

                    <td style="font-size: 14px;font-weight: bold;color: white;">$ '.$value['invoice_item_total'].'</td>
                </tr>';
                
                $i = gw_num($i) + 1;
            }

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                <div style="padding: 20px;background-color: #000;color: white;">
                    <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>
                    '.$vat_c.'

                    <p>Invoice No : '.$row["invoice_no"].'</p>
                    <p>Invoice Issue Date : '.gw_date('d F Y', gw_strtotime($row["invoice_date"])).'</p>
                    <p>Invoice Due Date : '.gw_date('d F Y', gw_strtotime($row["invoice_due_date"])).'</p>

                    <p class="gj_vwinv_cus_names">Company Name/Customer Name : '.$row["invoice_customer_name"].'</p>
                    <p class="gj_vwinv_cus_addrs">Company/Customer Address : '.$row["invoice_customer_address"].'</p>
                    <p class="gj_vwinv_ref_no">Contract No : '.$row["invoice_ref_no"].'</p>

                    <table>
                        <thead>
                            <tr>
                                <th style="font-size: 14px;font-weight: bold;color: white;">No</th>
                                <th style="font-size: 14px;font-weight: bold;color: white;">Item</th>
                                <th style="font-size: 14px;font-weight: bold;color: white;">Description</th>
                                <th style="font-size: 14px;font-weight: bold;color: white;">Units</th>
                                <th style="font-size: 14px;font-weight: bold;color: white;">Rate</th>
                                <th style="font-size: 14px;font-weight: bold;color: white;">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            '.$trs.'
                            '.$tr_subs.'

                            <tr class="gj_vwinv_tot_th">
                                <th style="font-size: 14px;font-weight: bold;color: white;" colspan="5" class="text-right"> Net Total : </th>
                                <th style="font-size: 14px;font-weight: bold;color: white;"> $ '.$row["invoice_net_total"].' </th>
                            </tr>
                        </tbody>
                    </table>

                    <p class="gj_vwinv_pmd">Payment Methods : '.$row["invoice_payment_method"].'</p>
                    <p class="gj_vwinv_not">Notes : '.$row["invoice_notes"].'</p>

                    <p>Thank you for your payment.</p>
                    <p></p>
                    <p>Thanks & Regards,</p>
                    <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
                </div>
            </div>';

            // mail('teamadsdev5@gmail.com',$subject,$txt,$headers);
            if(mail($row['checklist__email'],$subject,$txt,$headers)) { 
                echo 1;die();
            } else {
                echo 2;die();
            }
          }
        }
    }
} else if(isset($_POST['type']) && $_POST['type'] == "get_leads_details") {
    if(isset($_POST['de_ld']) && $_POST['de_ld']) {
        $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='$_POST[de_ld]' AND tbl_checklist_history.history_status IN ('".$his_ststs."') and $_g_cmplx_qry ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
        $ld_row=array();
        if ($result_deal && ($row = mysql_fetch_object($result_deal))) {
          require_once __DIR__.'/biller_template_resolver.php';
          $biller = gateway_unit_biller_profile($row->history_unit, $row->history_type, $link);
          if ($biller) $row->dev_id = (int)$biller['biller_profile_id'];
          $ld_row = $row;
        }


        echo json_encode($ld_row);die();
    } else {
        echo '';die();
    }
}

echo $error;die();
?>