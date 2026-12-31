<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "invoice/add_other_revenue.php";

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$revenue_id='';
$revenue_no = '';

$res_n_code = mysql_query("SELECT * FROM other_revenues ORDER BY revenue_id DESC LIMIT 1",$link);
$n_code = mysql_fetch_array($res_n_code);

$year = gw_date('Y');
$max_id = "000001";
$max_st = "OREV/";
$max_st = $max_st.$year.'-';
if($n_code) {
    $max = $n_code['revenue_no'];
    // echo $max;
    if(($max)) {
        $max_no = gw_substr($max, 10);
        $max_y = gw_substr($max, 5);
        $max_yr = gw_explode('-', $max_y);

        if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
          $increment = (int)$max_no + 1;
          $revenue_no = $max_st.sprintf("%06d", $increment);
        } else {
            $revenue_no = $max_st.$max_id;
        }
    } else {
        $revenue_no = $max_st.$max_id;
    }
} else {
    $revenue_no = $max_st.$max_id;
}

$revenue_date=gw_date("Y-m-d");
$revenue_due_date=gw_date("Y-m-d");
$revenue_contact_no='';
$revenue_vat='Yes';
$revenue_developer='';
$revenue_customer_name='';
$revenue_customer_address='';
$revenue_customer_contact='';
$revenue_sub_total='';
$revenue_tax='';
$revenue_tax_percentage='';
$revenue_net_total='';
$revenue_payment_method='';
$revenue_notes='';
$status=1;
$revenue_complete=2;

if(isset($_POST['revenue_net_total'])){
    // print_r($_POST);
    // die();
    if(isset($_POST['revenue_date']) && $_POST['revenue_date']) {
      $_POST['revenue_date'] = gw_date('Y-m-d', gw_strtotime($_POST['revenue_date']));
    } else {
      $_POST['revenue_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['revenue_due_date']) && $_POST['revenue_due_date']) {
      $_POST['revenue_due_date'] = gw_date('Y-m-d', gw_strtotime($_POST['revenue_due_date']));
    } else {
      $_POST['revenue_due_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['status']) && $_POST['status']) {
    } else {
      if(isset($_POST['hdn_status']) && $_POST['hdn_status']) {
        $_POST['status'] = $_POST['hdn_status'];
      } else {
        $_POST['status'] = $status;
      }
    }

    if($_POST['revenue_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenues'",$link);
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

        $sqlquery= "INSERT INTO other_revenues(revenue_no,tax_id,revenue_date,revenue_due_date,revenue_contact_no,revenue_vat,revenue_developer, revenue_customer_name, revenue_customer_address, revenue_customer_contact, revenue_sub_total,revenue_tax,revenue_tax_percentage,revenue_net_total,revenue_payment_method,revenue_notes,status,revenue_complete,created_user_type,created_user) values('$_POST[revenue_no]','$_POST[tax_id]','$_POST[revenue_date]','$_POST[revenue_due_date]','$_POST[revenue_contact_no]','$_POST[revenue_vat]','$_POST[revenue_developer]','$_POST[revenue_customer_name]','$_POST[revenue_customer_address]','$_POST[revenue_customer_contact]','$_POST[revenue_sub_total]','$_POST[revenue_tax]','$_POST[revenue_tax_percentage]','$_POST[revenue_net_total]','$_POST[revenue_payment_method]','$_POST[revenue_notes]','$_POST[status]','$_POST[revenue_complete]','$created_user_type','$created_user')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();    
          
            $inv_all_item=gw_count($_POST['revenue_item']);
            $ii_item=$_POST['revenue_item'];
            $ii_desc=$_POST['revenue_item_desc'];
            $ii_unit=$_POST['revenue_item_unit'];
            $ii_rate=$_POST['revenue_item_rate'];
            $ii_total=$_POST['revenue_item_total'];
            // print_r($_POST);
            // print_r($_POST['revenue_item_type'][0]);
            // die();
                  
            for($i=0;gw_rel($i, '<', $inv_all_item);$i++) {
                if($_POST['revenue_item'][$i]!='') {                
                    $item_sql = "INSERT INTO `other_revenues_details`(revenue_id,revenue_item,revenue_item_desc,revenue_item_unit,revenue_item_rate,revenue_item_total) VALUES ('".$last_id."','$ii_item[$i]','$ii_desc[$i]','$ii_unit[$i]','$ii_rate[$i]','$ii_total[$i]')";
                    // echo $item_sql;die();
            
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
            }
            $msg="Added Successfully";
            $a_url = WEB_URL . 'invoice/other_revenue_list.php?m=add&lead_id='.$_POST['lead_id'];
            redirectTo($a_url);
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Other Revenues'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE other_revenues SET tax_id='$_POST[tax_id]',revenue_date='$_POST[revenue_date]',revenue_due_date='$_POST[revenue_due_date]',revenue_contact_no='$_POST[revenue_contact_no]',revenue_vat='$_POST[revenue_vat]',revenue_developer='$_POST[revenue_developer]',revenue_customer_name='$_POST[revenue_customer_name]',revenue_customer_address='$_POST[revenue_customer_address]',revenue_customer_contact='$_POST[revenue_customer_contact]',revenue_sub_total='$_POST[revenue_sub_total]',revenue_tax='$_POST[revenue_tax]',revenue_tax_percentage='$_POST[revenue_tax_percentage]',revenue_net_total='$_POST[revenue_net_total]',revenue_payment_method='$_POST[revenue_payment_method]',revenue_notes='$_POST[revenue_notes]',status='$_POST[status]',revenue_complete='$_POST[revenue_complete]' WHERE revenue_id='$_POST[revenue_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $inv_all_item=gw_count($_POST['revenue_item']);
            // print_r($_POST);
            // print_r($_POST['revenue_item']);
            // die();

            if($inv_all_item) {
              $sqlx= "DELETE FROM `other_revenues_details` WHERE revenue_id = ".$_POST['revenue_id'];
              mysql_query($sqlx,$link); 
              
              $ii_item=$_POST['revenue_item'];
              $ii_desc=$_POST['revenue_item_desc'];
              $ii_unit=$_POST['revenue_item_unit'];
              $ii_rate=$_POST['revenue_item_rate'];
              $ii_total=$_POST['revenue_item_total'];
                    
              for($i=0;gw_rel($i, '<', $inv_all_item);$i++) {
                  if($_POST['revenue_item'][$i]!='') {                
                      $item_sql = "INSERT INTO `other_revenues_details`(revenue_id,revenue_item,revenue_item_desc,revenue_item_unit,revenue_item_rate,revenue_item_total) VALUES ('".$_POST['revenue_id']."','$ii_item[$i]','$ii_desc[$i]','$ii_unit[$i]','$ii_rate[$i]','$ii_total[$i]')";
                      // echo $item_sql;
                      // die();
              
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }       
            }
            // echo 'fdgf';
            // die();
        
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'invoice/other_revenue_list.php?m=up&lead_id='.$_POST['lead_id'];
            redirectTo($a_url);
        } else {
            $msg="Error in Update";
        }
    }
}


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
  $revenue_complete=$rowcheck['revenue_complete'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "invoice/add_other_revenue.php?id=".$_GET['id'];

    $result_ids = mysql_query("SELECT a.* FROM other_revenues_details as a WHERE a.revenue_id=".$revenue_id);
        
    $row_ids = mysql_fetch_assoc($result_ids);
    // print_r($row_ids);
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
  <h1>Other Revenue</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Other Revenue</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="inv_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="revenue_id" value="<?php echo $revenue_id; ?>">
            <input type="hidden" name="tax_id" value="<?php echo $tax_id; ?>">
            <input type="hidden" name="tax_rate" value="<?php echo $tax_rate; ?>" class="gj_tax_rate">
        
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
                                    <label for="revenue_no">Revenue No :</label>

                                    <input type="text" name="revenue_no" id="revenue_no" value="<?php echo $revenue_no; ?>" readonly>                      
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="revenue_date">Revenue Date :</label>

                                    <input type="date" name="revenue_date" id="revenue_date" value="<?php echo $revenue_date; ?>">                      
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="revenue_due_date">Due Date :</label>

                                    <input type="date" name="revenue_due_date" id="revenue_due_date" value="<?php echo $revenue_due_date; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="revenue_contact_no">Contact No :</label>

                                    <input type="text" name="revenue_contact_no" id="revenue_contact_no" value="<?php echo $revenue_contact_no; ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="revenue_vat">VAT :</label>

                                    <?php $inv_vat = array('Yes','No'); ?>
                                    <select name="revenue_vat" id="revenue_vat">
                                        <option value=""> Select VAT</option>
                                        <?php foreach($inv_vat as $i_vat) { ?>
                                            <option value="<?php echo $i_vat ?>" <?php if(gw_eq($revenue_vat,$i_vat)){echo 'selected';}?> > <?php echo $i_vat; ?> </option>
                                        <?php } ?>
                                    </select> 

                                    <p <?php if($revenue_vat=='Yes'){echo 'style="display: block;"';} else { echo 'style="display: none;"'; }?> class="gj_inv_itm_tax">Tax % : <span class="gj_ii_tax"><?php echo $revenue_tax_percentage; ?></span></p>                   
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="revenue_developer">Choose Developer :</label>

                                    <select name="revenue_developer" id="revenue_developer">
                                        <option value=""> Select Developer</option>
                                        <?php $res_devs = mysql_query("SELECT * FROM biller_profiles ORDER BY biller_profile_id DESC",$link);
                                        while($devs = mysql_fetch_array($res_devs)) { ?>
                                            <option value="<?php echo $devs['biller_profile_id'] ?>" <?php if(gw_eq($revenue_developer , $devs['biller_profile_id'])){echo 'selected';}?> > <?php echo $devs['company_name']; ?> </option>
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
                                    <img src="" class="gj_inv_dev_logo_img">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                          <div class="col-md-6">
                              <div class="form-group">
                                  <label for="revenue_customer_name">Customer Name :</label>

                                  <input type="text" name="revenue_customer_name" id="revenue_customer_name" value="<?php echo $revenue_customer_name; ?>">
                              </div>
                          </div>

                          <div class="col-md-6">
                              <div class="form-group">
                                  <label for="revenue_customer_contact">Customer Contact No :</label>

                                  <input type="text" name="revenue_customer_contact" id="revenue_customer_contact" value="<?php echo $revenue_customer_contact; ?>">
                              </div>
                          </div>

                          <div class="col-md-12">
                              <div class="form-group">
                                  <label for="revenue_customer_address">Customer Address :</label>

                                  <input type="text" name="revenue_customer_address" id="revenue_customer_address" value="<?php echo $revenue_customer_address; ?>">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_inv_itm_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><button type="button" class="btn btn-primary gj_inv_itm_add_but">Add</button></th>
                                        <!-- <th>No</th> -->
                                        <th>Item</th>
                                        <th>Description</th>
                                        <th>Units</th>
                                        <th>Rate</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody class="gj_inv_tbdy">
                                    <?php if(isset($row_ids) && gw_count($row_ids) != 0) { 
                                        $result_ids = mysql_query("SELECT a.* FROM other_revenues_details as a WHERE a.revenue_id=".$revenue_id);
                                        while($value = mysql_fetch_array($result_ids)) { ?>
                                            <tr>
                                                <td><i class="fa fa-trash-o gj_inv_itm_del"></i></td>

                                                <td>
                                                    <input type="text" value="<?php echo $value['revenue_item']; ?>" class="gj_inv_itm" name="revenue_item[]">
                                                </td>

                                                <td><textarea class="gj_inv_itm_desc" name="revenue_item_desc[]" rows="2"><?php echo $value['revenue_item_desc']; ?></textarea></td>

                                                <td><input type="number" class="gj_inv_itm_unit" value="<?php echo $value['revenue_item_unit']; ?>" name="revenue_item_unit[]"></td>

                                                <td><input type="text" value="<?php echo $value['revenue_item_rate']; ?>" class="gj_inv_itm_rate" name="revenue_item_rate[]"></td>

                                                <td><input type="text" value="<?php echo $value['revenue_item_total']; ?>" class="gj_inv_itm_total" name="revenue_item_total[]" readonly></td></tr>
                                        <?php }
                                    } ?>
                                </tbody>
                            </table>

                            <table class="table table-striped table-bordered">
                                <tbody class="gj_inv_ntbdy">
                                    <tr>
                                        <td colspan="7" class="gj_inv_itm_td_tots">
                                            <p class="gj_inv_itm_stot">Total : <span class="gj_ii_subtot"><?php echo $revenue_sub_total; ?></span></p>
                                            <p class="gj_inv_itm_tax_val">Tax % : <span class="gj_ii_tax_val"><?php echo $revenue_tax; ?></span></p>
                                            <p class="gj_inv_itm_ntot">Net Total : <span class="gj_ii_net_tot"><?php echo $revenue_net_total; ?></span></p>

                                            <input type="hidden" name="revenue_sub_total" value="<?php echo $revenue_sub_total; ?>" class="gj_inv_sub_tot">
                                            <input type="hidden" name="revenue_tax" value="<?php echo $revenue_tax; ?>" class="gj_inv_tax">
                                            <input type="hidden" name="revenue_tax_percentage" value="<?php echo $revenue_tax_percentage; ?>" class="gj_inv_tax_perc">
                                            <input type="hidden" name="revenue_net_total" value="<?php echo $revenue_net_total; ?>" class="gj_inv_net_tot">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <p class="gj_inv_tnx">Thanks for the payment...</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="revenue_payment_method">Payment Method :</label>

                            <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
                            <select  name="revenue_payment_method" id="revenue_payment_method">
                                <option value=""> Select Payment Method</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if(gw_eq($revenue_payment_method,$inv_pm_row['mode_name'])){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="revenue_notes">Notes :</label>

                            <textarea name="revenue_notes" id="revenue_notes" rows="5"><?php echo $revenue_notes; ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">Status :</label>

                            <select name="status" id="status">
                                <option value=""> Select Status</option>
                                <!-- <option <?php if(gw_num($status)==1){echo 'selected';}?> value="1"> Unpaid</option> -->
                                <option <?php if(gw_num($status)==2){echo 'selected';}?> value="2"> Paid</option>
                                <!-- <option <?php if(gw_num($status)==3){echo 'selected';}?> value="3"> Partial</option> -->
                                <?php if(isset($revenue_id) && $revenue_id) { 
                                  $rec_chk = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.revenue_id=".$revenue_id);
                                  if($row_recchk = mysql_fetch_array($rec_chk)) { ?>
                                    <!-- <option disabled <?php if(gw_num($status)==4){echo 'selected';}?> value="4"> Bad Dept</option> -->
                                    <option disabled <?php if(gw_num($status)==5){echo 'selected';}?> value="5"> Void</option>
                                  <?php } else { ?>
                                    <!-- <option <?php if(gw_num($status)==4){echo 'selected';}?> value="4"> Bad Dept</option> -->
                                    <option <?php if(gw_num($status)==5){echo 'selected';}?> value="5"> Void</option>
                                  <?php } 
                                } else { ?>
                                  <!-- <option <?php if(gw_num($status)==4){echo 'selected';}?> value="4"> Bad Dept</option> -->
                                  <option <?php if(gw_num($status)==5){echo 'selected';}?> value="5"> Void</option>
                                <?php } ?>
                                    
                            </select> 

                            <input type="hidden" name="hdn_status" value="<?php echo $status; ?>" class="gj_hdn_status">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="revenue_complete">Is Revenue Editing Complete :</label>

                            <div class="gj_inv_compt_div">
                              <span><input type="radio" <?php if(gw_num($revenue_complete) == 1) { echo "checked"; } ?> name="revenue_complete" class="gj_revenue_complete" value="1">Yes</span>

                              <span><input type="radio" <?php if(gw_num($revenue_complete) == 2) { echo "checked"; } ?> name="revenue_complete" class="gj_revenue_complete" value="2">No</span>
                            </div>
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
    function calculate() {
        var sub_total = 0;
        var tax = 0;
        var tax_perc = 0;
        var total = 0;

        $(".gj_inv_itm_total").each(function () {
            sub_total = sub_total + parseFloat($(this).val());
        });

        if($('.gj_inv_tax_perc').val()) {
            tax_perc = parseFloat($('.gj_inv_tax_perc').val());
        }

        tax = sub_total * (tax_perc / 100);

        total = sub_total + tax;

        sub_total = sub_total.toFixed(2);        
        $('.gj_ii_subtot').text(sub_total);
        $('.gj_inv_sub_tot').val(sub_total);

        $('.gj_ii_tax').text(tax_perc);

        tax = tax.toFixed(2);        
        $('.gj_ii_tax_val').text(tax);
        $('.gj_inv_tax').val(tax);

        total = total.toFixed(2);        
        $('.gj_ii_net_tot').text(total);
        $('.gj_inv_net_tot').val(total);
    }

    var s_no = 0;
    <?php if(isset($row_ids) && gw_count($row_ids) != 0) {
        echo 's_no='.gw_count($row_ids).';';
    } ?>
    $('body').on('click', '.gj_inv_itm_add_but', function(event){
        s_no = s_no + 1;
        // $(".gj_inv_tbdy").prepend('<tr><td>'+s_no+'</td><td><select class="gj_inv_itm_type" name="revenue_item_type[]"><?php echo $iit_data; ?></select></td><td><select class="gj_inv_itm" name="revenue_item[]"><option value="">Select Item</option></select></td><td><textarea class="gj_inv_itm_desc" name="revenue_item_desc[]" rows="2"></textarea></td><td><input type="number" class="gj_inv_itm_unit" name="revenue_item_unit[]"></td><td><input type="text" class="gj_inv_itm_rate" name="revenue_item_rate[]"></td><td><input type="text" class="gj_inv_itm_total" name="revenue_item_total[]" readonly></td></tr>');
        $(".gj_inv_tbdy").append('<tr><td><i class="fa fa-trash-o gj_inv_itm_del"></i></td><td><input type="text" class="gj_inv_itm" name="revenue_item[]"></td><td><textarea class="gj_inv_itm_desc" name="revenue_item_desc[]" rows="2"></textarea></td><td><input type="number" class="gj_inv_itm_unit" name="revenue_item_unit[]"></td><td><input type="text" class="gj_inv_itm_rate" name="revenue_item_rate[]"></td><td><input type="text" class="gj_inv_itm_total" name="revenue_item_total[]" readonly></td></tr>');
    });

    $('body').on('click', '.gj_inv_itm_del', function(event){
        s_no = s_no - 1;
        $(this).closest('tr').remove();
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
        var type = $(this).val();
        var unit = '';
        var ths = $(this);
       
        if($('.gj_inv_unit').val()) {
            unit = $('.gj_inv_unit').val();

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

    $('body').on('change', '#revenue_vat', function(event){
        if($(this).val() == "No") {
            $('.gj_inv_tax_perc').val('0'); 
            $('.gj_inv_itm_tax').slideUp();
            $('.gj_ii_tax').text('0');
        } else {
            var gj_tax_rate = $('.gj_tax_rate').val();
            $('.gj_inv_tax_perc').val(gj_tax_rate); 
            $('.gj_ii_tax').text(gj_tax_rate);
            $('.gj_inv_itm_tax').slideDown();
        }
    });

    if($('#revenue_vat').val() == "No") {
        $('.gj_inv_tax_perc').val('0'); 
        $('.gj_inv_itm_tax').slideUp();
        $('.gj_ii_tax').text('0');
    } else {
        var gj_tax_rate = $('.gj_tax_rate').val();
        $('.gj_inv_tax_perc').val(gj_tax_rate); 
        $('.gj_ii_tax').text(gj_tax_rate);
        $('.gj_inv_itm_tax').slideDown();
    }

    $('body').on('change', '#revenue_developer', function(event){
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

    if($('#revenue_developer').val()) {
       var biller = $('#revenue_developer').val();
           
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

    $('body').on('change', '#revenue_due_date', function(event){
        if($(this).val() && $(this).val() < $('#revenue_date').val()) {
            alert('Due Date Greater than of Issue Date');
            $(this).val($('#revenue_date').val());
        }
    });
</script>


<?php include('../footer.php'); ?>