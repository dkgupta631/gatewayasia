<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "invoice/set_adjustment.php";

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$adj_rec_id = '';
$receipt_detail_id = 0;
$adj_receipt_no='';
$adj_date=gw_date('Y-m-d');
$receipt_id='';
$invoice_id = 0;
$lead_id = 0;
$adj_amount = 0;
$adj_action='';
$adj_remark='';
$invoice_no = 0;
$invoice_date=gw_date('Y-m-d');
$invoice_net_total=0;
$receipt_no = 0;
$receipt_date=gw_date('Y-m-d');
$receipt_net_amount_paid=0;

if(isset($_GET['rec_det_id']) && $_GET['rec_det_id'] != '' && gw_num($_GET['rec_det_id']) > 0){
    $form_url = WEB_URL . "invoice/set_adjustment.php?rec_det_id=".$_GET['rec_det_id'];
    $receipt_detail_id = $_GET['rec_det_id'];
    
    $resulting = mysql_query("SELECT a.*, receipt.*, invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM receipt_details as a LEFT JOIN receipt ON receipt.receipt_id = a.receipt_id LEFT JOIN invoice ON invoice.invoice_id = a.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = receipt.receipt_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where receipt.receipt_id IS NOT NULL and $_g_cmplx_qry AND a.receipt_detail_id=".$receipt_detail_id);
    if($rowing = mysql_fetch_array($resulting)){
        $receipt_id = $rowing['receipt_id'];
        $invoice_id = $rowing['invoice_id'];
        $lead_id = $rowing['lead_id'];
        $invoice_no = $rowing['invoice_no'];
        $invoice_date = $rowing['invoice_date'];
        $invoice_net_total = $rowing['invoice_net_total'];
        $receipt_no = $rowing['receipt_no'];
        $receipt_date = $rowing['receipt_date'];
        $receipt_net_amount_paid = $rowing['receipt_net_amount_paid'];
        $amount_paid = $rowing['amount_paid'];

        $adj_amount = gw_num($amount_paid) - gw_num($invoice_net_total);

        if(gw_num($adj_amount) < 0) {
            $adj_action = 1;
        } else {
            $adj_action = 2;
        }
    }
}

if(isset($_POST['adj_amount'])){
    // print_r($_POST);
    // die();

    if(isset($_POST['adj_date']) && $_POST['adj_date']) {
      $_POST['adj_date'] = gw_date('Y-m-d', gw_strtotime($_POST['adj_date']));
    } else {
      $_POST['adj_date'] = gw_date('Y-m-d');
    }

    if($_POST['adj_rec_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Adjustment Receipt'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO receipt_adjustment(adj_receipt_no,adj_date,receipt_detail_id,receipt_id,invoice_id,lead_id, adj_amount, adj_action, adj_remark) values('$_POST[adj_receipt_no]','$_POST[adj_date]','$_POST[receipt_detail_id]','$_POST[receipt_id]','$_POST[invoice_id]','$_POST[lead_id]','$_POST[adj_amount]','$_POST[adj_action]','$_POST[adj_remark]')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();    
                
            $rd_amount = $amount_paid;
            $r_amount = $receipt_net_amount_paid;
            if(gw_num($_POST['adj_amount']) < 0) {
                $rd_amount = gw_num($rd_amount) - (gw_num($_POST['adj_amount']));
                $r_amount = gw_num($r_amount) - (gw_num($_POST['adj_amount']));
            } else {
                $rd_amount = gw_num($rd_amount) - (gw_num($_POST['adj_amount']));
                $r_amount = gw_num($r_amount) - (gw_num($_POST['adj_amount']));
            }

            $rd_update="UPDATE receipt_details SET amount_paid = '$rd_amount' WHERE receipt_detail_id='$_POST[receipt_detail_id]'";
            // echo $rd_update;die();
            $rd_query= mysql_query($rd_update,$link);


            $r_update="UPDATE receipt SET receipt_net_amount_paid='$r_amount' WHERE receipt_id='$_POST[receipt_id]'";
            // echo $rd_update;die();
            $r_query= mysql_query($r_update,$link);            

            $msg="Added Successfully";
            redirectTo(WEB_URL . 'invoice/receipt_adjustment.php?m=add');
        } else {
          $msg="Error in Adding";
        }
    } else {
       /* $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
        if($_SESSION['login_type'] != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if($accs_row['edit'] == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE receipt SET lead_id = '$_POST[lead_id]', deal_id = '$_POST[deal_id]',receipt_ref_no='$_POST[receipt_ref_no]',receipt_date='$_POST[receipt_date]',receipt_due_date='$_POST[receipt_due_date]',receipt_customer_name='$_POST[receipt_customer_name]',receipt_customer_address='$_POST[receipt_customer_address]',receipt_customer_contact='$_POST[receipt_customer_contact]',receipt_complex='$_POST[receipt_complex]',receipt_sub_division='$_POST[receipt_sub_division]',receipt_unit='$_POST[receipt_unit]',receipt_payment_method='$_POST[receipt_payment_method]',receipt_remarks='$_POST[receipt_remarks]',status='$_POST[status]',receipt_net_amount_paid='$_POST[receipt_net_amount_paid]' WHERE receipt_id='$_POST[receipt_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $inv_ids = array_keys($_POST['invoice_dets_id'] ); 
            // print_r($inv_ids);
            
            if($inv_ids) {
                $sqlx= "DELETE FROM `receipt_details` WHERE receipt_id = ".$_POST['receipt_id'];
                mysql_query($sqlx,$link); 
                
                for($i=0; $i<count($_POST['invoice_dets_id']); $i++){
                    $iii = $_POST['invoice_dets_id'][$inv_ids[$i]];
                    $iia = $_POST['amount_paid'][$inv_ids[$i]];
                    $iiaiv = $_POST['inv_amount'][$inv_ids[$i]];

                    if($iii && $iia) {                
                        $item_sql = "INSERT INTO `receipt_details`(receipt_id,invoice_id,amount_paid) VALUES ('".$_POST['receipt_id']."','$iii','$iia')";
                        // echo $item_sql; 
                        // die();

                        $result_itm_qry=mysql_query($item_sql,$link);

                        $status_inv = 1;
                        if($iiaiv == $iia) {
                            $status_inv = 2;
                        } else if($iia == 0) {
                            $status_inv = 1;
                        } else if(0 < $iia) {
                            $status_inv = 3;
                        }

                        $sqlupdate_inv="UPDATE invoice SET status='$status_inv' WHERE invoice_id='$iii'";
                        // echo $sqlupdate_inv;die();
                        $query_inv= mysql_query($sqlupdate_inv,$link);
                    } 
                }    
            }

        
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'invoice/receipt_list.php?m=up&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
        } else {
            $msg="Error in Adding";
        }*/
    }
}

$res_n_code = mysql_query("SELECT * FROM receipt_adjustment ORDER BY adj_rec_id DESC LIMIT 1",$link);
$n_code = mysql_fetch_array($res_n_code);

$year = gw_date('Y');
$max_id = "000001";
$max_st = "ADJ/";
$max_st = $max_st.$year.'-';
if($n_code) {
    $max = $n_code['adj_receipt_no'];
    // echo $max;
    if(($max)) {
        $max_no = gw_substr($max, 9);
        $max_y = gw_substr($max, 4);
        $max_yr = gw_explode('-', $max_y);

        if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
          $increment = (int)$max_no + 1;
          $adj_receipt_no = $max_st.sprintf("%06d", $increment);
        } else {
            $adj_receipt_no = $max_st.$max_id;
        }
    } else {
        $adj_receipt_no = $max_st.$max_id;
    }
} else {
    $adj_receipt_no = $max_st.$max_id;
}

/*if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM receipt WHERE receipt_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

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

    $form_url = WEB_URL . "invoice/set_adjustment.php?id=".$_GET['id'];

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status='confirmed' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $receipt_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $receipt_ref_no = $row_deal['checklist_lead_id'];
        $receipt_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $receipt_customer_address = $row_deal['lead_address'];
        $receipt_customer_contact = $row_deal['checklist_contact_no'];
        $receipt_complex = $row_deal['histor_building'];
        $receipt_sub_division = $row_deal['history_floor'];
        $receipt_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];
    }

    $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.receipt_id=".$receipt_id);
        
    $row_ids = mysql_fetch_assoc($result_ids);
    // print_r($row_ids);
}*/
?>
<section class="content-header">
  <h1>Adjustment Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Adjustment  Receipt</li>
    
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
            <input type="hidden" name="adj_rec_id" value="<?php echo $adj_rec_id; ?>">
            <input type="hidden" name="receipt_detail_id" value="<?php echo $receipt_detail_id; ?>">
            <input type="hidden" name="receipt_id" value="<?php echo $receipt_id; ?>">
            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id; ?>">
            <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
            <input type="hidden" name="adj_action" value="<?php echo $adj_action; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="adj_receipt_no">Adjustment Receipt No :</label>

                            <input type="text" name="adj_receipt_no" id="adj_receipt_no" value="<?php echo $adj_receipt_no; ?>" readonly>                     
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="adj_date">Adjustment Receipt Date :</label>

                            <input type="date" name="adj_date" id="adj_date" value="<?php echo $adj_date; ?>">                      
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_no">Invoice No :</label>

                            <input type="text" name="invoice_no" id="invoice_no" value="<?php echo $invoice_no; ?>" readonly>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_date">Invoice Date :</label>

                            <input type="text" name="invoice_date" id="invoice_date" value="<?php echo gw_date('d-m-Y',gw_strtotime($invoice_date)); ?>" readonly>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_net_total">Invoice Amount :</label>

                            <input type="text" name="invoice_net_total" id="invoice_net_total" value="<?php echo $invoice_net_total; ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="receipt_no">Receipt No :</label>

                            <input type="text" name="receipt_no" id="receipt_no" value="<?php echo $receipt_no; ?>" readonly>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="receipt_date">Receipt Date :</label>

                            <input type="text" name="receipt_date" id="receipt_date" value="<?php echo gw_date('d-m-Y',gw_strtotime($receipt_date)); ?>" readonly>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="amount_paid">Receipt Amount :</label>

                            <input type="text" name="amount_paid" id="amount_paid" value="<?php echo $amount_paid; ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="adj_amount">Amount to Adjust :</label>

                            <input type="text" name="adj_amount" id="adj_amount" value="<?php echo $adj_amount; ?>" readonly>                   
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="adj_remark">Remarks :</label>

                            <textarea name="adj_remark" id="adj_remark" rows="5"><?php echo $adj_remark; ?></textarea>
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
    $('body').on('change', '.gj_recp_itm_id', function(event){
    });

    $('body').on('click', '.gj_recp_submit_but', function(event){
        var iAnswer = confirm("Please confirm and verify all the data before submission");
        if(iAnswer){
            $('#recp_form').submit();
        }
    });
</script>


<?php include('../footer.php'); ?>