<?php require_once __DIR__ . '/../php_compat.php';
require_once __DIR__.'/../invoice/exchange_rate_helpers.php';
    include('../config.php');

    session_start();

    $his_ststs = ['confirmed', 'reserved'];
    $his_ststs = gw_implode("','", $his_ststs);
  
    $resulting = mysql_query("SELECT tbl_bill_details.*,tbl_bills.*,tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_bill_details LEFT JOIN tbl_bills ON tbl_bills.bill_id=tbl_bill_details.bill_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id=tbl_bills.conract_id LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_bill_details.cron_inv_generate=2 AND tbl_bill_details.issue_date IS NOT NULL AND tbl_checklist_history.history_status IN ('".$his_ststs."')",$link);
    
    while($rowcheck = mysql_fetch_array($resulting)) {
        $now = gw_date("Y-m-d");
        $invoice_date = gw_date("Y-m-d");
        $res_n_code = mysql_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
        $n_code = mysql_fetch_array($res_n_code);
        $year = gw_date('Y');
        $max_id = "000001";
        $max_st = "INV/";
        $max_st = $max_st.$year.'-';
        
        if($n_code) {
            $max = $n_code['invoice_no'];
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

        $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
        $vat_dets = mysql_fetch_array($res_vat_dets);
        $tax_id = 0;
        $tax_rate = 0;

        if($vat_dets) {
            $tax_id = $vat_dets['tax_id'];
            $tax_rate = $vat_dets['vat'];
        }

        $lead_id = $rowcheck['checklist_forin_id'];
        $deal_id = $rowcheck['checlist_his_id'];
        $invoice_ref_no = $rowcheck['checklist_lead_id'];
        $invoice_customer_name = $rowcheck['checklist_salutation'].' '.$rowcheck['checklist_name'];
        $invoice_customer_address = $rowcheck['lead_address'];
        $invoice_customer_contact = $rowcheck['checklist_contact_no'];
        $invoice_complex = $rowcheck['histor_building'];
        $invoice_sub_division = $rowcheck['history_floor'];
        $invoice_unit = $rowcheck['history_unit'];
        $invoice_owner = $rowcheck['dev_name'];

        $complex = $rowcheck['complex'];
        $sub_division = $rowcheck['sub_division'];
        $unit_name = $rowcheck['unit_no'];
        $history_type = $rowcheck['history_type'];

        $invoice_due_date = gw_date('Y-m-d');
        /*if(isset($rowcheck['bill_due_date']) && $rowcheck['bill_due_date']) {
            $invoice_due_date = date('Y-m-d', strtotime($rowcheck['bill_due_date']));
        }*/

        $invoice_developer = 0;
        $res_devs = mysql_query("SELECT * FROM biller ORDER BY biller_id DESC LIMIT 1",$link);
        if($devs = mysql_fetch_array($res_devs)) {
            $invoice_developer = $devs['biller_id'];
        }

        $invoice_sale_type = "Sale";
        if($rowcheck['history_type'] == "rental") {
            $invoice_sale_type = "Rent";
        }

        $invoice_sub_total = $rowcheck['fare_amount'];
        $invoice_tax = 0;
        $invoice_tax_percentage = 0;
        $invoice_net_total = $rowcheck['fare_amount'];
        $invoice_payment_method = 'Direct Deposit';
        $invoice_notes = 'Contract Invoice';

        $invoice_item_type = "Utility";
        if($rowcheck['bill_detail_type'] == "payments") {
            $invoice_item_type = "Payment";
        }

        $invoice_item = $rowcheck['bill_type_id'];
        $invoice_item_desc = '';

        // print_r($rowcheck);

        $sqlquery= "INSERT INTO invoice(invoice_no,lead_id,deal_id,tax_id,invoice_date,invoice_due_date,invoice_ref_no,invoice_vat,invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_sale_type, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total,invoice_tax,invoice_tax_percentage,invoice_net_total,invoice_payment_method,invoice_notes,status,cron_invoice) values('$invoice_no','$lead_id','$deal_id','$tax_id','$invoice_date','$invoice_due_date','$invoice_ref_no','No','$invoice_developer','$invoice_customer_name','$invoice_customer_address','$invoice_customer_contact','$invoice_complex','$invoice_sub_division','$invoice_unit','$invoice_owner','$invoice_sale_type','$invoice_date','$invoice_due_date','$invoice_sub_total','$invoice_tax','$invoice_tax_percentage','$invoice_net_total','$invoice_payment_method','$invoice_notes',1,1)";
        // echo $sqlquery;
        // die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();
            gateway_capture_invoice_rate($last_id,$link);
            gateway_auto_invoice_log($last_id,'Generated','Invoice generated',$link);    
          
            $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$invoice_item_type','$invoice_item','$invoice_item_desc',1,'$invoice_sub_total','$invoice_sub_total')";
            // echo $item_sql;die();
    
            $result_itm_qry=mysql_query($item_sql,$link); 

            if($rowcheck['bill_detail_id']) {
                $updatebilling = "UPDATE `tbl_bill_details` SET `cron_inv_generate`=1 WHERE bill_detail_id='".$rowcheck['bill_detail_id']."'";
                $result_ubill_qry=mysql_query($updatebilling,$link); 

                $subject="Contract Invoice";
                $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
                $headers.= "MIME-Version: 1.0\r\n";
                $logo = WEB_URL."img/286-x-98.png";

                $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                    <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                    <div style="padding: 20px;background-color: #000;color: white;">
                        <h2 style="color: white;margin-top: 0px;">Contract Invoice Generated</h2>

                        <p>Your Contract Invoice Generated. Please Check your Invoice or Contact Owner. </p>
                        <p></p>
                        <p>Thanks & Regards,</p>
                        <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
                    </div>
                </div>';

                if(isset($rowcheck['checklist__email']) && $rowcheck['checklist__email']) {
                    if(mail($rowcheck['checklist__email'],$subject,$txt,$headers)) { 
                        $sr = 1;
                    }
                }

                echo $msg="Added Successfully -- ".$last_id;
            }
        }

        /*if(isset($rowcheck['issue_date']) && $rowcheck['issue_date']) {
            $invoice_date = date("Y-m-d", strtotime($rowcheck['issue_date']));
            if($invoice_date <= $now) {
                // echo $invoice_date;die();
            
            }
        }*/
    }

    // die();
?>