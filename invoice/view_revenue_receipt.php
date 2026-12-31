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
$receipt_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

$revenue_receipt_id='';
$receipt_date='';
$receipt_due_date='';
$receipt_customer_name='';
$receipt_customer_address='';
$receipt_customer_contact='';
$receipt_complex='';
$receipt_sub_division='';
$receipt_unit='';
$receipt_net_amount_paid='';
$receipt_payment_method='';
$receipt_remarks='';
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
  $resulting = mysql_query("SELECT * FROM other_revenues_receipt WHERE revenue_receipt_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $revenue_receipt_id=$rowcheck['revenue_receipt_id'];
  $receipt_no=$rowcheck['receipt_no'];
  $receipt_date=$rowcheck['receipt_date'];
  $receipt_due_date=$rowcheck['receipt_due_date'];
  $receipt_customer_name=$rowcheck['receipt_customer_name'];
  $receipt_customer_address=$rowcheck['receipt_customer_address'];
  $receipt_customer_contact=$rowcheck['receipt_customer_contact'];
  $receipt_net_amount_paid=$rowcheck['receipt_net_amount_paid'];
  $receipt_payment_method=$rowcheck['receipt_payment_method'];
  $receipt_remarks=$rowcheck['receipt_remarks'];
  $status=$rowcheck['status'];

    $res_qqrryy = "SELECT a.* FROM other_revenues_receipt_details as a WHERE a.revenue_receipt_id=".$revenue_receipt_id;
    $result_ids = mysql_query($res_qqrryy);
        
    $row_ids = mysql_fetch_assoc($result_ids);
    // print_r($row_ids);

    if($orr_rowcheck = mysql_fetch_array(mysql_query($res_qqrryy))) {
        $result_invids = mysql_query("SELECT a.* FROM other_revenues as a WHERE a.revenue_id=".$orr_rowcheck['revenue_id']);
        $row_invids = mysql_fetch_array($result_invids);
        if($row_invids) {
            $result_biller = mysql_query("SELECT * from biller_profiles where biller_profile_id = '" . (int) $row_invids['revenue_developer']. "'",$link);
            $rows_biller = mysql_fetch_array($result_biller);
            if($rows_biller) {
                $biller_company_name = $rows_biller['company_name'];
                $biller_address = $rows_biller['address'];
                $biller_street = $rows_biller['street'];
                $biller_city = $rows_biller['city'];
                $logo = WEB_URL.'img/upload/'.$rows_biller['logo'];
            }
        }    
    }
}

?>
<section class="content-header">
  <h1>View Other Revenue Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">View Other Revenue Receipt</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> 

    <a class="btn btn-success gj_vwinv_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a> 

</div>
</section>

<section class="content gj_rec_vw_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <div class="box-body gj_vwrec_sec" id="gj_vwrec_sec">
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
                                <h2 class="gj_vwinv_title">Other Revenue Payment Receipt</h2>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="gj_vwinv_cus_dets1">
                                    <p class="gj_vwinv_cus_names">Tenant Name : <?php echo $receipt_customer_name; ?></p>
                                </div>

                                <div class="gj_vwinv_cus_dets1">
                                    <p class="gj_vwinv_cus_names">Tenant Contact : <?php echo $receipt_customer_contact; ?></p>
                                </div>
                            </td>

                            <td>
                                <div class="gj_vwinv_cus_dets3">
                                    <p class="gj_vwinv_no">Payment Receipt No : <?php echo $receipt_no; ?></p>

                                    <p class="gj_vwinv_vat_isdate">Payment Date : <?php echo gw_date('d-m-Y', gw_strtotime($receipt_date)); ?></p>

                                    <p class="gj_vwinv_vat_billdate">Period : <?php echo gw_date('d-m-Y', gw_strtotime($receipt_date)); ?> - <?php echo gw_date('d-m-Y', gw_strtotime($receipt_due_date)); ?></p>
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
                                    <th>Payment Mode</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>

                                    <td><?php echo $receipt_payment_method; ?></td>

                                    <td><?php echo $receipt_remarks; ?></td>

                                    <td>$ <?php echo $receipt_net_amount_paid; ?></td>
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
                            <td colspan="2">
                                <div class="gj_rec_pay_div">
                                    <p class="gj_vwrec_inv_refs">
                                        <span>Being Payment for: Invoice No.</span> 
                                        <span class="gj_vwrec_ivref">
                                            <?php  
                                                $result_ids_invs = mysql_query("SELECT a.*,r.* FROM other_revenues_receipt_details as r LEFT JOIN other_revenues as a ON r.revenue_id=a.revenue_id WHERE r.revenue_receipt_id=".$revenue_receipt_id);
                        
                                                while ($row_ids_imvs = mysql_fetch_array($result_ids_invs)) {
                                                    echo $row_ids_imvs['revenue_no'].',';
                                                }
                                            ?>
                                        </span>
                                    </p>

                                    <p class="gj_vwrec_tots">Total Amount Received : <span class="gj_rec_totamt">$ <?php echo $receipt_net_amount_paid; ?></span></p>

                                    <p class="gj_vwrec_att gj_vwrec_att1">Attention : This receipt must be validated with an authorizied signature. </p>
                                    <p class="gj_vwrec_att gj_vwrec_att2"> For cheque payment, this receipt will only be valid after the cheque clearance from bank. </p>
                                </div>
                            </td>

                        </tr>
                    </table>   
                    
                    
                        <table class="gj_vwinv_sec_tbl33">
                        <tr> 

                            <td colspan="2">
                                <div class="gj_vwinv_pmd_div">
                                    <span class="gj_vwinv_cpy_sign_place"></span>
                                    <p class="gj_vwinv_jpy_sign">Issued By</p>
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
        var printContents = document.getElementById('gj_vwrec_sec').innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;

        /*w=window.open();
        w.document.write($('.gj_vwrec_sec').html());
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

        doc.addHTML( document.querySelector('.gj_vwrec_sec'),function() {
            doc.save('receipt.pdf');
        });  
    }
</script>

<?php include('../footer.php'); ?>
