<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "invoice/add_revenue_receipt.php";

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$revenue_id = 0;
$other_revs = array();

if(isset($_GET['inv_id']) && $_GET['inv_id'] != '' && gw_num($_GET['inv_id']) > 0){
    $revenue_id = $_GET['inv_id'];
    $orr_resulting = mysql_query("SELECT * FROM other_revenues WHERE revenue_id='$_GET[inv_id]'",$link);
    $other_revs = mysql_fetch_array($orr_resulting);
}

$revenue_receipt_id='';
$receipt_no='';

$res_n_code = mysql_query("SELECT * FROM other_revenues_receipt ORDER BY revenue_receipt_id DESC LIMIT 1",$link);
$n_code = mysql_fetch_array($res_n_code);

$year = gw_date('Y');
$max_id = "000001";
$max_st = "RPAY/";
$max_st = $max_st.$year.'-';
if($n_code) {
    $max = $n_code['receipt_no'];
    // echo $max;
    if(($max)) {
        $max_no = gw_substr($max, 10);
        $max_y = gw_substr($max, 5);
        $max_yr = gw_explode('-', $max_y);

        if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
          $increment = (int)$max_no + 1;
          $receipt_no = $max_st.sprintf("%06d", $increment);
        } else {
            $receipt_no = $max_st.$max_id;
        }
    } else {
        $receipt_no = $max_st.$max_id;
    }
} else {
    $receipt_no = $max_st.$max_id;
}

$receipt_date=gw_date('Y-m-d');
$receipt_due_date=gw_date('Y-m-d');
$receipt_customer_name='';
$receipt_customer_address='';
$receipt_customer_contact='';

if($other_revs) {
    $receipt_customer_name = $other_revs['revenue_customer_name'];
    $receipt_customer_address = $other_revs['revenue_customer_address'];
    $receipt_customer_contact = $other_revs['revenue_customer_contact'];
}

$receipt_payment_method='';
$receipt_remarks='';
$status=1;
$receipt_net_amount_paid=0;

if(isset($_POST['receipt_net_amount_paid'])){
    // print_r($_POST);
    // die();

    if(isset($_POST['receipt_date']) && $_POST['receipt_date']) {
      $_POST['receipt_date'] = gw_date('Y-m-d', gw_strtotime($_POST['receipt_date']));
    } else {
      $_POST['receipt_date'] = gw_date('Y-m-d');
    }
    
    $_POST['receipt_due_date'] = gw_date('Y-m-d', gw_strtotime($_POST['receipt_date']));

    /*if(isset($_POST['receipt_due_date']) && $_POST['receipt_due_date']) {
      $_POST['receipt_due_date'] = date('Y-m-d', strtotime($_POST['receipt_due_date']));
    } else {
      $_POST['receipt_due_date'] = date('Y-m-d');
    }*/

    if(isset($_POST['status']) && $_POST['status']) { } else {
        $_POST['status'] = 1;
    }

    if($_POST['revenue_receipt_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenue Receipt'",$link);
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

        $sqlquery= "INSERT INTO other_revenues_receipt(receipt_no,receipt_date,receipt_due_date, receipt_customer_name, receipt_customer_address, receipt_customer_contact,receipt_payment_method,receipt_remarks,status,receipt_net_amount_paid,created_user_type,created_user) values('$_POST[receipt_no]','$_POST[receipt_date]','$_POST[receipt_due_date]','$_POST[receipt_customer_name]','$_POST[receipt_customer_address]','$_POST[receipt_customer_contact]','$_POST[receipt_payment_method]','$_POST[receipt_remarks]','$_POST[status]','$_POST[receipt_net_amount_paid]','$created_user_type','$created_user')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();    
            
            $inv_ids = gw_array_keys($_POST['invoice_dets_id'] ); 
            // print_r($inv_ids);
            $tot_rec_amt = 0;
            $rev_id = 0;
            for($i=0; gw_num($i)<gw_count($_POST['invoice_dets_id']); $i++){
                $iii = $_POST['invoice_dets_id'][$inv_ids[$i]];
                $iia = $_POST['amount_paid'][$inv_ids[$i]];
                $iiaiv = $_POST['inv_amount'][$inv_ids[$i]];

                if($iii && $iia) {                
                    $item_sql = "INSERT INTO `other_revenues_receipt_details`(revenue_receipt_id,revenue_id,amount_paid) VALUES ('".$last_id."','$iii','$iia')";
                    // echo $item_sql; 
                    // die();

                    $result_itm_qry=mysql_query($item_sql,$link);

                    $status_inv = 1;
                    $status_com = 2;
                    if(gw_eq($iiaiv , $iia)) {
                        $status_inv = 2;
                        $status_com = 1;
                    } else if(gw_num($iia) == 0) {
                        $status_inv = 1;
                    } else if(0 < gw_num($iia)) {
                        $status_inv = 3;
                    }

                    if(gw_num($status_com) == 1) {
                        $sqlupdate_inv="UPDATE other_revenues SET status='$status_inv',invoice_complete=1 WHERE revenue_id='$iii'";
                        // echo $sqlupdate_inv;die();
                        $query_inv= mysql_query($sqlupdate_inv,$link);
                    } else {
                        $sqlupdate_inv="UPDATE other_revenues SET status='$status_inv' WHERE revenue_id='$iii'";
                        // echo $sqlupdate_inv;die();
                        $query_inv= mysql_query($sqlupdate_inv,$link);
                    }
                }
            }

            $msg="Added Successfully";
            $a_url = WEB_URL . 'invoice/all_revenue_receipt.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenue Receipt'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        if(isset($_POST['receipt_net_amount_paid']) && gw_num($_POST['receipt_net_amount_paid']) == 0) { 
            $sqlupdate="UPDATE other_revenues_receipt SET receipt_date='$_POST[receipt_date]',receipt_due_date='$_POST[receipt_due_date]',receipt_customer_name='$_POST[receipt_customer_name]',receipt_customer_address='$_POST[receipt_customer_address]',receipt_customer_contact='$_POST[receipt_customer_contact]',receipt_payment_method='$_POST[receipt_payment_method]',receipt_remarks='$_POST[receipt_remarks]',status='$_POST[status]' WHERE revenue_receipt_id='$_POST[revenue_receipt_id]'";            
        } else {
            $sqlupdate="UPDATE other_revenues_receipt SET receipt_date='$_POST[receipt_date]',receipt_due_date='$_POST[receipt_due_date]',receipt_customer_name='$_POST[receipt_customer_name]',receipt_customer_address='$_POST[receipt_customer_address]',receipt_customer_contact='$_POST[receipt_customer_contact]',receipt_payment_method='$_POST[receipt_payment_method]',receipt_remarks='$_POST[receipt_remarks]',status='$_POST[status]',receipt_net_amount_paid='$_POST[receipt_net_amount_paid]' WHERE revenue_receipt_id='$_POST[revenue_receipt_id]'";
        }
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $inv_ids = gw_array_keys($_POST['invoice_dets_id'] ); 
            // print_r($inv_ids);
            
            if($inv_ids) {
                $sqlx= "DELETE FROM `other_revenues_receipt_details` WHERE revenue_receipt_id = ".$_POST['revenue_receipt_id'];
                mysql_query($sqlx,$link); 
                
                for($i=0; gw_num($i)<gw_count($_POST['invoice_dets_id']); $i++){
                    $iii = $_POST['invoice_dets_id'][$inv_ids[$i]];
                    $iia = $_POST['amount_paid'][$inv_ids[$i]];
                    $iiaiv = $_POST['inv_amount'][$inv_ids[$i]];

                    if($iii && $iia) {                
                        $item_sql = "INSERT INTO `other_revenues_receipt_details`(revenue_receipt_id,revenue_id,amount_paid) VALUES ('".$_POST['revenue_receipt_id']."','$iii','$iia')";
                        // echo $item_sql; 
                        // die();

                        $result_itm_qry=mysql_query($item_sql,$link);

                        $status_inv = 1;
                        $status_com = 2;
                        if(gw_eq($iiaiv , $iia)) {
                            $status_inv = 2;
                            $status_com = 1;
                        } else if(gw_num($iia) == 0) {
                            $status_inv = 1;
                        } else if(0 < gw_num($iia)) {
                            $status_inv = 3;
                        }

                        if(gw_num($status_com) == 1) {
                            $sqlupdate_inv="UPDATE other_revenues SET status='$status_inv',invoice_complete=1 WHERE revenue_id='$iii'";
                            // echo $sqlupdate_inv;die();
                            $query_inv= mysql_query($sqlupdate_inv,$link);
                        } else {
                            $sqlupdate_inv="UPDATE other_revenues SET status='$status_inv' WHERE revenue_id='$iii'";
                            // echo $sqlupdate_inv;die();
                            $query_inv= mysql_query($sqlupdate_inv,$link);
                        }
                    } 
                }    
            }

        
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'invoice/all_revenue_receipt.php?m=up';
            header("Location: $a_url");
        } else {
            $msg="Error in Adding";
        }
    }
}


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
  $receipt_payment_method=$rowcheck['receipt_payment_method'];
  $receipt_remarks=$rowcheck['receipt_remarks'];
  $status=$rowcheck['status'];
  $receipt_net_amount_paid=$rowcheck['receipt_net_amount_paid'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

  $form_url = WEB_URL . "invoice/add_revenue_receipt.php?id=".$_GET['id'];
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
  <h1>Other Revenue Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Other Revenue Receipt</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_recp_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="recp_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="revenue_receipt_id" value="<?php echo $revenue_receipt_id; ?>">
        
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
                                    <label for="receipt_no">Receipt No :</label>

                                    <input type="text" name="receipt_no" id="receipt_no" value="<?php echo $receipt_no; ?>" readonly>                      
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_date">Receipt Date :</label>

                                    <input type="date" name="receipt_date" id="receipt_date" value="<?php echo $receipt_date; ?>">                      
                                </div>
                            </div>

                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_due_date">Due Date :</label>

                                    <input type="date" name="receipt_due_date" id="receipt_due_date" value="<?php echo $receipt_due_date; ?>">
                                </div>
                            </div> -->

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status :</label>

                                    <select name="status" id="status">
                                        <option value=""> Select Status</option>
                                        <option <?php if(gw_num($status)==1){echo 'selected';}?> value="1"> Open</option>
                                        <option <?php if(gw_num($status)==2){echo 'selected';}?> value="2"> Close</option>
                                    </select> 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                          <div class="col-md-6">
                              <div class="form-group">
                                  <label for="receipt_customer_name">Customer Name :</label>

                                  <input type="text" name="receipt_customer_name" id="receipt_customer_name" value="<?php echo $receipt_customer_name; ?>">
                              </div>
                          </div>

                          <div class="col-md-6">
                              <div class="form-group">
                                  <label for="receipt_customer_contact">Customer Contact No :</label>

                                  <input type="text" name="receipt_customer_contact" id="receipt_customer_contact" value="<?php echo $receipt_customer_contact; ?>">
                              </div>
                          </div>

                          <div class="col-md-12">
                              <div class="form-group">
                                  <label for="receipt_customer_address">Customer Address :</label>

                                  <input type="text" name="receipt_customer_address" id="receipt_customer_address" value="<?php echo $receipt_customer_address; ?>">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_recp_itm_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice No</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Amount to Pay</th>
                                    </tr>
                                </thead>

                                <tbody class="gj_recp_tbdy">
                                    <?php 
                                    $sts_arr = [1,3];
                                    // print_r($sts_arr);
                                    if(isset($_GET['id']) && $_GET['id']){
                                        $result_ids = mysql_query("SELECT a.*,r.revenue_rec_det_id,r.amount_paid,r.revenue_receipt_id FROM other_revenues as a LEFT JOIN other_revenues_receipt_details as r ON r.revenue_id=a.revenue_id WHERE a.status IN (" . gw_implode(',', $sts_arr) . ") AND r.revenue_receipt_id=".$revenue_receipt_id);
                                    } else {
                                        $result_ids = mysql_query("SELECT a.* FROM other_revenues as a WHERE a.revenue_id='$revenue_id' AND a.status IN (" . gw_implode(',', $sts_arr) . ")");
                                    }
                                    
                                    // echo "SELECT a.*,r.receipt_detail_id,r.amount_paid,r.revenue_receipt_id FROM invoice as a LEFT JOIN other_revenues_receipt_details as r ON r.revenue_id=a.revenue_id WHERE a.lead_id='$lead_id' AND a.status IN (" . implode(',', $sts_arr) . ") AND r.revenue_receipt_id=".$revenue_receipt_id;
                                    
                                    // echo "SELECT a.* FROM invoice as a WHERE a.lead_id='$lead_id' AND a.status IN (" . implode(',', $sts_arr) . ")";
                                    // die();

                                    while($value = mysql_fetch_array($result_ids)) {
                                        $inv_net_total  = 0;
                                        $inv_all_qry = mysql_query("SELECT a.* FROM other_revenues_receipt_details as a WHERE a.revenue_id='$value[revenue_id]'");
                                        while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                                            $inv_net_total = gw_num($inv_net_total) + gw_num($inv_all_row['amount_paid']);
                                        }

                                        if($value['amount_paid']) { ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" checked name="invoice_dets_id[<?php echo $value['revenue_id'] ?>]" value="<?php echo $value['revenue_id'] ?>" class="gj_recp_itm_id">
                                                </td>

                                                <td>
                                                    <?php echo $value['revenue_no']; ?>
                                                </td>

                                                <td>
                                                    <?php echo gw_date('d F Y', gw_strtotime($value['revenue_due_date'])); ?>
                                                </td>

                                                <td>
                                                    <?php if(gw_num($value['status'])==1){
                                                        echo 'Unpaid';
                                                    } else if(gw_num($value['status'])==2){ 
                                                        echo "Paid";
                                                    } else if(gw_num($value['status'])==3){ 
                                                        echo "Partial";
                                                    } ?>
                                                </td>

                                                <?php if(isset($_GET['id']) && $_GET['id']){ ?>
                                                    <td>
                                                        $ <span class="gj_recp_amt"><?php echo gw_round($value['revenue_net_total'], 2); ?></span>

                                                        <input type="hidden" value="<?php echo gw_round($value['revenue_net_total'], 2); ?>" class="gj_recp_itm_amtrate" name="inv_amount[<?php echo $value['revenue_id'] ?>]">
                                                    </td>
                                                <?php } else { ?>
                                                    <td>
                                                        $ <span class="gj_recp_amt"><?php echo gw_round(gw_num($value['revenue_net_total']) - gw_num($inv_net_total), 2); ?></span>

                                                        <input type="hidden" value="<?php echo gw_round(gw_num($value['revenue_net_total']) - gw_num($inv_net_total), 2); ?>" class="gj_recp_itm_amtrate" name="inv_amount[<?php echo $value['revenue_id'] ?>]">
                                                    </td>
                                                <?php } ?>

                                                <td>
                                                    <input type="text" value="<?php echo $value['amount_paid']; ?>" class="gj_recp_itm_rate" name="amount_paid[<?php echo $value['revenue_id'] ?>]">
                                                </td>
                                            </tr>
                                        <?php } else { ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" checked name="invoice_dets_id[<?php echo $value['revenue_id'] ?>]" value="<?php echo $value['revenue_id'] ?>" class="gj_recp_itm_id">
                                                </td>

                                                <td>
                                                    <?php echo $value['revenue_no']; ?>
                                                </td>

                                                <td>
                                                    <?php echo gw_date('d F Y', gw_strtotime($value['revenue_due_date'])); ?>
                                                </td>

                                                <td>
                                                    <?php if(gw_num($value['status'])==1){
                                                        echo 'Unpaid';
                                                    } else if(gw_num($value['status'])==2){ 
                                                        echo "Paid";
                                                    } else if(gw_num($value['status'])==3){ 
                                                        echo "Partial";
                                                    } ?>
                                                </td>

                                                <td>$ <span class="gj_recp_amt"><?php echo gw_round(gw_num($value['revenue_net_total']) - gw_num($inv_net_total), 2); ?></span></td>

                                                <td>
                                                    <input type="text" value="<?php echo gw_round(gw_num($value['revenue_net_total']) - gw_num($inv_net_total), 2); ?>" class="gj_recp_itm_rate" name="amount_paid[<?php echo $value['revenue_id'] ?>]">

                                                    <input type="hidden" value="<?php echo gw_round(gw_num($value['revenue_net_total']) - gw_num($inv_net_total), 2); ?>" class="gj_recp_itm_amtrate" name="inv_amount[<?php echo $value['revenue_id'] ?>]">
                                                </td>
                                            </tr>
                                        <?php }
                                    } ?>

                                    <tr>
                                        <th colspan="5">Net Amount Paid : </th>
                                        <th>
                                            <p>$ <span class="gj_net_amt_paid"><?php echo $receipt_net_amount_paid; ?></span></p>
                                            <input value="<?php echo $receipt_net_amount_paid; ?>" type="hidden" name="receipt_net_amount_paid" class="gj_net_amt_paid_val">
                                        </th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="gj_note_inf">Note : Select the Invoices to get added on the Receipt</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="receipt_payment_method">Payment Mode :</label>

                            <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
                            <select class="form-control" name="receipt_payment_method" id="receipt_payment_method">
                                <option value="">Select Payment Mode</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if(gw_eq($receipt_payment_method,$inv_pm_row['mode_name'])){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="receipt_remarks">Remarks :</label>

                            <textarea name="receipt_remarks" id="receipt_remarks" rows="5"><?php echo $receipt_remarks; ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="created_user_type">User stamp :</label>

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
    function calculate() {
        tot_amt = 0;
        $(".gj_recp_itm_rate").each(function () {
            if($(this).val() && $(this).closest('tr').find('.gj_recp_itm_id').is(":checked")) {
                tot_amt = tot_amt + parseFloat($(this).val());
            }
        });

        tot_amt = tot_amt.toFixed(2);        
        $('.gj_net_amt_paid').text(tot_amt);
        $('.gj_net_amt_paid_val').val(tot_amt);
    }

    calculate();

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

    $('body').on('change', '.gj_recp_itm_id', function(event){
        calculate();
    });

    $('body').on('click', '.gj_recp_submit_but', function(event){
        var iAnswer = confirm("Please confirm and verify all the data before submission");
        if(iAnswer){
            $('#recp_form').submit();
        }
    });

    $('body').on('change', '#receipt_due_date', function(event){
        if($(this).val() && $(this).val() < $('#receipt_date').val()) {
            alert('Due Date Greater than of Issue Date');
            $(this).val($('#receipt_date').val());
        }
    });
</script>


<?php include('../footer.php'); ?>
