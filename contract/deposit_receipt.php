<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "contract/deposit_receipt.php";

$contract_id = 0;
$receipt_ref_no = 0;
$deal_id = 0;

if(isset($_GET['eid']) && $_GET['eid'] != '' && gw_num($_GET['eid']) > 0){
    $contract_id = $_GET['eid'];
}

$receipt_id='';
$receipt_no='';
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

if((isset($_GET['his_id']) && $_GET['his_id']) && (isset($_GET['eid']) && $_GET['eid'])){
    $resulting = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id left join tbl_add_employee c on c.eid = b.employee left join tbl_add_agency d on d.fid = b.agency where a.checlist_his_id='".$_GET["his_id"]."' AND e.contract_id='".$_GET["eid"]."'",$link);
    // echo "SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id left join tbl_add_employee c on c.eid = b.employee left join tbl_add_agency d on d.fid = b.agency where a.checlist_his_id='".$_GET["his_id"]."' AND e.contract_id='".$_GET["eid"]."'";die();
  $rowcheck = mysql_fetch_array($resulting);

  $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$rowcheck['contract_entity_id']."'");
  $orows = mysql_fetch_array($sqlentity);

  $receipt_customer_name=$rowcheck['checklist_salutation'].' '.$rowcheck['checklist_name'];
  $receipt_payment_method="Cash";
  $complex=$orows['name'];
  $unit_name=$orows['unit_no'];
  $receipt_no=$rowcheck['contract_id'];

    $year = gw_date('Y');
    $max_id = "000001";
    $max_st = "DEP/";
    $max_st = $max_st.$year.'-';
    
    if($receipt_no) {
        $receipt_no = $max_st.sprintf("%06d", $receipt_no);
    } else {
        $receipt_no = $max_st.$max_id;
    }

  $receipt_date=$rowcheck['contract_date'];
  $receipt_remarks="";
  $receipt_net_amount_paid=$rowcheck['contract_deposit'];
  $developer=$orows['ownername'];
  if($developer) {
    //   echo $developer;die;
    $result_biller = mysql_query("SELECT * from biller where developer_id = '" . (int) $developer. "'",$link);
    $rows_biller = mysql_fetch_array($result_biller);
    if($rows_biller) {
        $biller_company_name = $rows_biller['company_name'];
        $biller_address = $rows_biller['address'];
        $biller_street = $rows_biller['street'];
        $biller_city = $rows_biller['city'];
        $logo = WEB_URL.'img/upload/'.$rows_biller['logo'];
    }
  }

  if($logo == '') {
    $result_biller = mysql_query("SELECT * from biller Order By biller_id ASC LIMIT 1",$link);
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

?>
<section class="content-header">
  <h1>Deposit Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Deposit Receipt</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> 

    <a class="btn btn-success gj_vwinv_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a> 

    <a class="btn btn-warning gj_vwdep_pdf" title="Generate PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Generate PDF">PDF</a> 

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
                                <h2 class="gj_vwinv_title">Deposit Receipt</h2>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="gj_vwinv_cus_dets1">
                                    <p class="gj_vwinv_cus_names">Tenant Name : <?php echo $receipt_customer_name; ?></p>
                                </div>

                                <div class="gj_vwinv_cus_dets2">
                                    <p class="gj_vwinv_clx">Premises : <?php echo $complex; ?></p>
                                    <p class="gj_vwinv_uno">Unit number : <?php echo $unit_name; ?></p>
                                </div>
                            </td>

                            <td>
                                <div class="gj_vwinv_cus_dets3">
                                    <p class="gj_vwinv_no">Deposit Receipt No : <?php echo $receipt_no; ?></p>

                                    <p class="gj_vwinv_vat_isdate">Deposit Date : <?php echo gw_date('d-m-Y', gw_strtotime($receipt_date)); ?></p>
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
    $('body').on('click', '.gj_vwdep_pdf', function(event){
        pdfgenerates();
    });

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
            doc.save('deposit_receipt.pdf');
        });  
    }
</script>

<?php include('../footer.php'); ?>
