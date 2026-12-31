<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "invoice/add_invoice.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$lead_id = 0;
$invoice_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

$revenue_id='';
$revenue_contact_no='';
$revenue_date='';
$revenue_due_date='';
$invoice_payment_period='';
$revenue_vat='';
$revenue_developer='';
$revenue_customer_name='';
$revenue_customer_address='';
$revenue_customer_contact='';
$invoice_complex='';
$invoice_sub_division='';
$invoice_unit='';
$invoice_owner='';
$invoice_sale_type='';
$invoice_billing_period_start='';
$invoice_billing_period_end='';
$revenue_sub_total='';
$revenue_tax='';
$revenue_net_total='';
$revenue_tax_percentage='';
$revenue_payment_method='';
$revenue_notes='';
$status='';


$logo = '';
$biller_company_name = '';
$biller_address = '';
$biller_street = '';
$biller_city = '';
$complex = '';
$sub_division = '';
$unit_name = '';
$history_type = '';
$row_ids = array();

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM other_revenues WHERE revenue_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $revenue_id=$rowcheck['revenue_id'];
  $revenue_no=$rowcheck['revenue_no'];
  $revenue_date=$rowcheck['revenue_date'];
  $revenue_due_date=$rowcheck['revenue_due_date'];
  $revenue_contact_no=$rowcheck['revenue_contact_no'];
  $revenue_vat=$rowcheck['revenue_vat'];
  $revenue_developer=$rowcheck['revenue_developer'];
  $revenue_customer_name=$rowcheck['revenue_customer_name'];
  $revenue_customer_address=$rowcheck['revenue_customer_address'];
  $revenue_customer_contact=$rowcheck['revenue_customer_contact'];
  $revenue_sub_total=$rowcheck['revenue_sub_total'];
  $revenue_tax=$rowcheck['revenue_tax'];
  $revenue_tax_percentage=$rowcheck['revenue_tax_percentage'];
  $revenue_net_total=$rowcheck['revenue_net_total'];
  $revenue_payment_method=$rowcheck['revenue_payment_method'];
  $revenue_notes=$rowcheck['revenue_notes'];
  $status=$rowcheck['status'];

    $now = gw_strtotime($revenue_date); 
    $due_date = gw_strtotime($revenue_due_date);
    $datediff = gw_num($due_date) - gw_num($now);
    $invoice_payment_period = gw_round(gw_div($datediff , (60 * 60 * 24)));

    $form_url = WEB_URL . "invoice/add_invoice.php?id=".$_GET['id'];
    $available_credit_limit = 0.00;

    $result_ids = mysql_query("SELECT a.* FROM other_revenues_details as a WHERE a.revenue_id=".$revenue_id);
        
    $row_ids = mysql_fetch_assoc($result_ids);
    // print_r($row_ids);

    $result_biller = mysql_query("SELECT * from biller_profiles where biller_profile_id = '" . (int) $revenue_developer. "'",$link);
    $rows_biller = mysql_fetch_array($result_biller);
    if($rows_biller) {
        $biller_company_name = $rows_biller['company_name'];
        $biller_address = $rows_biller['address'];
        $biller_street = $rows_biller['street'];
        $biller_city = $rows_biller['city'];
        $logo = WEB_URL.'img/upload/'.$rows_biller['logo'];
    }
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
<section class="content-header">
  <h1>View Other Revenue</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">View Other Revenue</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <!--<a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a>
-->
    <a class="btn btn-success gj_vwinv_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a> 

</div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <div class="box-body gj_vwinv_sec" id="gj_vwinv_sec">
            <div class="row">
                <div class="col-md-12">
                    <table class="gj_vwinv_sec_tbl">
                        <tr>
                            <td>
                                <div class="gj_vwinv_logo_div">
                                    <img src="<?php echo $logo; ?>" class="gj_vwinv_logo_img">
                                </div>   
                            </td>

                            <td>
                                <div class="gj_vwinv_build_div"> 
                                    <h4 class="gj_vwinv_biller_cpy"><?php echo $biller_company_name; ?></h4>
                                    <p class="gj_vwinv_biller_adr"><?php echo $biller_address; ?></p>
                                    <p class="gj_vwinv_biller_strt">
                                        <?php  
                                            if($biller_street) {
                                                echo $biller_street;
                                            }
                                        ?>
                                    </p>

                                    <p class="gj_vwinv_biller_cty">
                                        <?php  
                                            if($biller_city) {
                                                echo $biller_city;
                                            }
                                        ?>
                                    </p>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <h2 class="gj_vwinv_title">Other Revenue</h2>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="gj_vwinv_cus_dets1">
                                    <p class="gj_vwinv_cus_names">Tenant Name : <?php echo $revenue_customer_name; ?></p>
                                </div>

                                <div class="gj_vwinv_cus_dets1">
                                    <p class="gj_vwinv_cus_names">Tenant Contact : <?php echo $revenue_customer_contact; ?></p>
                                </div>
                            </td>

                            <td>
                                <div class="gj_vwinv_cus_dets3">
                                    <p class="gj_vwinv_no">Invoice # : <?php echo $revenue_no; ?></p>

                                    <p class="gj_vwinv_vat_isdate">Issue Date : <?php echo gw_date('d-m-Y', gw_strtotime($revenue_date)); ?></p>

                                    <p class="gj_vwinv_vat_billdate">Period : <?php echo gw_date('d-m-Y', gw_strtotime($revenue_date)); ?> - <?php echo gw_date('d-m-Y', gw_strtotime($revenue_due_date)); ?></p>
                                    
                                    <p class="gj_vwinv_pay_prid">Payment Period : <?php echo $invoice_payment_period; ?> Day(s)</p>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="gj_vwinv_itm_tbl table-responsive">
                        <table class="table aninvtablze table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th>Units</th>
                                    <th>Rate</th>
                                    <th>Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $result_ids = mysql_query("SELECT a.* FROM other_revenues_details as a WHERE a.revenue_id=".$revenue_id);
                                $i = 1;
                                while($value = mysql_fetch_array($result_ids)) { 
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>

                                        <td><?php echo $value['revenue_item']; ?></td>

                                        <td><?php echo $value['revenue_item_desc']; ?></td>

                                        <td><?php echo $value['revenue_item_unit']; ?></td>

                                        <td>$ <?php echo $value['revenue_item_rate']; ?></td>

                                        <td>$ <?php echo $value['revenue_item_total']; ?></td>
                                    </tr>

                                    <?php $i = gw_num($i) + 1; ?>
                                <?php } ?>

                                <?php   if($revenue_vat == "Yes") { ?>
                                    <tr class="gj_vwinv_tot_th">
                                        <th colspan="5" class="text-right"> Sub Total : </th>
                                        <th> $ <?php echo $revenue_sub_total; ?> </th>
                                    </tr>

                                    <tr class="gj_vwinv_tot_th">
                                        <th colspan="5" class="text-right"> Tax : </th>
                                        <th> $ <?php echo $revenue_tax; ?> </th>
                                    </tr>
                                <?php } ?>
                                    
                                <tr class="gj_vwinv_tot_th">
                                    <th colspan="5" class="text-right"> Total : </th>
                                    <th> $ <?php echo $revenue_net_total; ?> </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <table class="gj_vwinv_sec_tbl2">
                        <tr>
                            <td>
                                <p class="gj_vwinv_rem_nots">Remarks/Payment Instruction</p>
                                <p class="gj_vwinv_not"><?php echo $revenue_notes; ?></p>
                            </td> 
                        </tr>
                    </table>
                    
                    
                     <table class="gj_vwinv_sec_tbl33">
                        <tr> 
                            <td>
                                <div class="gj_vwinv_pmd_div">
                                    <span class="gj_vwinv_cpy_sign_place"></span>
                                    <p class="gj_vwinv_cpy_sign">Company Signature</p>
                                </div>
                            </td>
                        </tr>
                    </table>
                    
                    
                </div>
            </div>
        </div>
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
    $('body').on('click', '.gj_vwinv_print', function(event){
        var printContents = document.getElementById('gj_vwinv_sec').innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;

        /*w=window.open();
        w.document.write($('.gj_vwinv_sec').html());
        w.print();
        w.close();*/
    });
</script>

<?php if(isset($_GET['pdf'])){ ?>
    <script>
        $( document ).ready(function() {
            pdfgenerates();
        });
    </script>
<?php } ?>

<script>
    function pdfgenerates() {          
        const doc = new jsPDF('p', 'mm', [297, 210]);

        doc.addHTML( document.querySelector('.gj_vwinv_sec'),function() {
            doc.save('invoice.pdf');
        });  
    }
</script>

<?php include('../footer.php'); ?>
