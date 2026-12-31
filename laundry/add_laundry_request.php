<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 
$form_url = WEB_URL . "laundry/add_laundry_request.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$ldy_req_type = array('1' => 'Guest','2' => 'Resident');

$ldy_bills = array('1' => 'Yes','2' => 'No');

$ldy_sts = array('1' => 'Pending','2' => 'In Progress','3' => 'Returned to Customer','4' => 'Complete');

$created_user_type = 0;
$created_user = 0;


if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$ldy_id='';
$ldy_code='';
$ldy_date=gw_date("Y-m-d");
$ldy_request_type='';
$ldy_complex='';
$ldy_subdivision='';
$ldy_unit='';
$ldy_owner_id='';
$ldy_guest_name='';
$ldy_guest_email='';
$ldy_guest_contact='';
$ldy_net_amount='';
$ldy_billable='';
$ldy_status=1;
$ldy_remarks='';
$updated_at=gw_date("Y-m-d");

if(isset($_POST['ldy_request_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();
    if(isset($_POST['ldy_date']) && $_POST['ldy_date']) {
      $_POST['ldy_date'] = gw_date('Y-m-d', gw_strtotime($_POST['ldy_date']));
    } else {
      $_POST['ldy_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['ldy_request_type']) && $_POST['ldy_request_type']) { } else {
      $_POST['ldy_request_type'] = 1;
    }

    if(isset($_POST['ldy_complex']) && $_POST['ldy_complex']) { } else {
      $_POST['ldy_complex'] = 0;
    }

    if(isset($_POST['ldy_subdivision']) && $_POST['ldy_subdivision']) { } else {
      $_POST['ldy_subdivision'] = 0;
    }

    if(isset($_POST['ldy_unit']) && $_POST['ldy_unit']) { } else {
      $_POST['ldy_unit'] = 0;
    }

    if(isset($_POST['ldy_owner_id']) && $_POST['ldy_owner_id']) { } else {
      $_POST['ldy_owner_id'] = 0;
    }

    if(isset($_POST['ldy_billable']) && $_POST['ldy_billable']) { } else {
      $_POST['ldy_billable'] = 2;
    }

    if(isset($_POST['ldy_status']) && $_POST['ldy_status']) {
    } else {
      $_POST['ldy_status'] = 1;
    }

    $res_n_code = mysql_query("SELECT * FROM ldy_manage_table ORDER BY ldy_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);
    
    $year = gw_date('Y');
    $max_id = "000001";
    $m_no = 1;
    $max_st = "LDYREQ/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['ldy_code'];
        // echo $max;
        // $max_no = substr($max, 9);
        $max_no = gw_explode('-', $max);
        if(isset($max_no[1]) && $max_no[1]) {
          $m_no = $max_no[1];
        } else {
          $m_no = 1;
        }

        if(isset($max_no['0']) && $max_no['0']) {
          $max_yr = gw_explode('/', $max_no['0']);

          if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
            $increment = (int)$m_no + 1;
            $ldy_code = $max_st.sprintf("%06d", $increment);
          } else {
            $ldy_code = $max_st.$max_id;
          }
        } else {
          $ldy_code = $max_st.$max_id;
        }

        // $max_y = substr($max, 4);
        // $max_yr = explode('-', $max_y);
    } else {
        $ldy_code = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM ldy_manage_table WHERE ldy_code ='".$ldy_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['ldy_id'];
            $max = $n_code['ldy_code'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_explode('-', $max);
                if(isset($max_no[1]) && $max_no[1]) {
                  $m_no = $max_no[1];
                } else {
                  $m_no = 1;
                }

                if(isset($max_no['0']) && $max_no['0']) {
                  $max_yr = gw_explode('/', $max_no['0']);

                  if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
                    $increment = (int)$max_rid + 1;
                    $ldy_code = $max_st.sprintf("%06d", $increment);
                  } else {
                    $ldy_code = $max_st.$max_id;
                  }
                } else {
                  $ldy_code = $max_st.$max_id;
                }
            } else {
                $ldy_code = $max_st.$max_id;
            }
        }
    }



    if($_POST['ldy_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Laundry'",$link);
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

        $sqlquery= "INSERT INTO ldy_manage_table(user_id,ldy_code,ldy_date,ldy_request_type,ldy_complex,ldy_subdivision,ldy_unit,ldy_owner_id,ldy_guest_name,ldy_guest_email,ldy_guest_contact, ldy_net_amount, ldy_billable, ldy_status, ldy_remarks,created_user_type,created_user,updated_at) values('$user_id','$ldy_code','$_POST[ldy_date]','$_POST[ldy_request_type]','$_POST[ldy_complex]','$_POST[ldy_subdivision]','$_POST[ldy_unit]','$_POST[ldy_owner_id]','$_POST[ldy_guest_name]','$_POST[ldy_guest_email]','$_POST[ldy_guest_contact]','$_POST[ldy_net_amount]','$_POST[ldy_billable]','$_POST[ldy_status]','$_POST[ldy_remarks]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();    
            // $last_id = 1;    
          
            $ldy_item=gw_count($_POST['ldy_itm_id']);
            $ldy_itm_id=$_POST['ldy_itm_id'];
            $ldy_itm_qty=$_POST['ldy_itm_qty'];
            $ldy_st_id=$_POST['ldy_st_id'];
            $ldy_unit_price=$_POST['ldy_unit_price'];
            $ldy_total_amount=$_POST['ldy_total_amount'];
            
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();
                  
            for($i=0;gw_rel($i, '<', $ldy_item);$i++) {
                if($ldy_itm_id[$i]!='') {  
                    $item_sql = "INSERT INTO `ldy_item_dets_table`(ldy_id,ldy_itm_id,ldy_itm_qty,ldy_st_id,ldy_unit_price,ldy_total_amount) VALUES ('".$last_id."','".$ldy_itm_id[$i]."','".$ldy_itm_qty[$i]."','".$ldy_st_id[$i]."','".$ldy_unit_price[$i]."','".$ldy_total_amount[$i]."')";
                    // echo $item_sql;die();
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
            }

            $msg="Added Successfully";
            $a_url = WEB_URL . 'laundry/laundry_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Laundry'",$link);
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

        $sqlupdate="UPDATE ldy_manage_table SET ldy_date = '$_POST[ldy_date]', ldy_request_type = '$_POST[ldy_request_type]',ldy_complex='$_POST[ldy_complex]',ldy_subdivision='$_POST[ldy_subdivision]',ldy_unit='$_POST[ldy_unit]',ldy_owner_id='$_POST[ldy_owner_id]',ldy_guest_name='$_POST[ldy_guest_name]',ldy_guest_email='$_POST[ldy_guest_email]',ldy_guest_contact='$_POST[ldy_guest_contact]',ldy_net_amount='$_POST[ldy_net_amount]',ldy_billable='$_POST[ldy_billable]',ldy_status='$_POST[ldy_status]',ldy_remarks='$_POST[ldy_remarks]',updated_at='$updated_at' WHERE ldy_id='$_POST[ldy_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $last_id = $_POST['ldy_id'];    
            // $last_id = 1;    
          
            $ldy_item=gw_count($_POST['ldy_itm_id']);
            $ldy_itm_id=$_POST['ldy_itm_id'];
            $ldy_itm_qty=$_POST['ldy_itm_qty'];
            $ldy_st_id=$_POST['ldy_st_id'];
            $ldy_unit_price=$_POST['ldy_unit_price'];
            $ldy_total_amount=$_POST['ldy_total_amount'];
            
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $sqlx= "DELETE FROM `ldy_item_dets_table` WHERE ldy_id = ".$_POST['ldy_id'];
            mysql_query($sqlx,$link);
                  
            if($ldy_item) {
              for($i=0;gw_rel($i, '<', $ldy_item);$i++) {
                  if($ldy_itm_id[$i]!='') {  
                      $item_sql = "INSERT INTO `ldy_item_dets_table`(ldy_id,ldy_itm_id,ldy_itm_qty,ldy_st_id,ldy_unit_price,ldy_total_amount) VALUES ('".$last_id."','".$ldy_itm_id[$i]."','".$ldy_itm_qty[$i]."','".$ldy_st_id[$i]."','".$ldy_unit_price[$i]."','".$ldy_total_amount[$i]."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            $msg="Updated Successfully";
            $a_url = WEB_URL . 'laundry/laundry_list.php?m=up';
            header("Location: $a_url");
        } else {
            $msg="Error in Update";
        }
    }
}

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}


if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM ldy_manage_table WHERE ldy_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $ldy_id=$rowcheck['ldy_id'];
  $ldy_code=$rowcheck['ldy_code'];
  $ldy_date=$rowcheck['ldy_date'];
  $ldy_request_type=$rowcheck['ldy_request_type'];
  $ldy_complex=$rowcheck['ldy_complex'];
  $ldy_subdivision=$rowcheck['ldy_subdivision'];
  $ldy_unit=$rowcheck['ldy_unit'];
  $ldy_owner_id=$rowcheck['ldy_owner_id'];
  $ldy_guest_name=$rowcheck['ldy_guest_name'];
  $ldy_guest_email=$rowcheck['ldy_guest_email'];
  $ldy_guest_contact=$rowcheck['ldy_guest_contact'];
  $ldy_net_amount=$rowcheck['ldy_net_amount'];
  $ldy_billable=$rowcheck['ldy_billable'];
  $ldy_status=$rowcheck['ldy_status'];
  $ldy_remarks=$rowcheck['ldy_remarks'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "laundry/add_laundry_request.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Laundry Request</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Laundry Request</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "laundry/laundry_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_ldy_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="ldy_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="ldy_id" value="<?php echo $ldy_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_ldy_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Laundry Request Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_ldy_sec1" id="gj_ldy_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_date">Request Date :</label>

                                <input type="date" name="ldy_date" id="ldy_date" value="<?php echo $ldy_date; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_request_type">Request Type :</label>

                                <select name="ldy_request_type" id="ldy_request_type">
                                    <option value="0"> Select Type</option>

                                    <?php foreach ($ldy_req_type as $lrt_key => $lrt_value) {
                                      if(gw_eq($lrt_key , $ldy_request_type)) {
                                        echo '<option selected value="'.$lrt_key.'">'.$lrt_value.'</option>';
                                      } else {
                                        echo '<option value="'.$lrt_key.'">'.$lrt_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_complex">Complex :</label>

                                <select name="ldy_complex" id="ldy_complex">
                                    <option value="0"> Select Complex</option>
                                    <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                    while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                        <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($ldy_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_subdivision">Sub Division :</label>

                                <select name="ldy_subdivision" id="ldy_subdivision">
                                    <option value="0"> Select Sub Division</option>
                                </select>     

                                <input type="hidden" name="ldy_subdivision_hdn" value="<?php echo $ldy_subdivision; ?>" class="gj_ldy_subdivision_hdn">             
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_unit">Unit :</label>

                                <select name="ldy_unit" id="ldy_unit">
                                    <option value="0"> Select Unit</option>
                                </select>          

                                <input type="hidden" name="ldy_unit_hdn" value="<?php echo $ldy_unit; ?>" class="gj_ldy_unit_hdn">  

                                <input type="hidden" name="ldy_owner_id" value="<?php echo $ldy_owner_id; ?>" class="gj_ldy_owner_id">            
                              </div>
                            </div>

                            <div class="col-md-4 gj_ldy_owner_div" style="display: none;">
                              <div class="form-group">
                                <label for="ldy_owner_name">Owner Name :</label>

                                <input type="text" readonly name="ldy_owner_name" id="ldy_owner_name" value="<?php echo $ldy_owner_name; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4 gj_ldy_owner_div" style="display: none;">
                              <div class="form-group">
                                <label for="ldy_owner_contact">Owner Contact No :</label>

                                <input type="text" readonly name="ldy_owner_contact" id="ldy_owner_contact" value="<?php echo $ldy_owner_contact; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4 gj_ldy_guest_div" style="display: none;">
                              <div class="form-group">
                                <label for="ldy_guest_name">Guest Name :</label>

                                <input type="text" name="ldy_guest_name" id="ldy_guest_name" value="<?php echo $ldy_guest_name; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4 gj_ldy_guest_div" style="display: none;">
                              <div class="form-group">
                                <label for="ldy_guest_email">Guest Email :</label>

                                <input type="email" name="ldy_guest_email" id="ldy_guest_email" value="<?php echo $ldy_guest_email; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4 gj_ldy_guest_div" style="display: none;">
                              <div class="form-group">
                                <label for="ldy_guest_contact">Guest Contact No :</label>

                                <input type="text" name="ldy_guest_contact" id="ldy_guest_contact" value="<?php echo $ldy_guest_contact; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_billable">Is Billable :</label>

                                <select name="ldy_billable" id="ldy_billable">
                                    <option value="0"> Select Bill Type</option>

                                    <?php foreach ($ldy_bills as $tbil_key => $tbil_value) {
                                      if(gw_eq($tbil_key , $ldy_billable)) {
                                        echo '<option selected value="'.$tbil_key.'">'.$tbil_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tbil_key.'">'.$tbil_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_ldy_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Remarks';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_ldy_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Remarks :</label>

                            <textarea name="ldy_remarks" class="gj_ldy_remarks"><?php echo $ldy_remarks; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_ldy_req_itm_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Request Item Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_ldy_ritm_sec">
                          <div class="gj_req_itms_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Item Name</th>
                                        <th>Quantity</th>
                                        <th>Service</th>
                                        <th>Unit Price</th>
                                        <th>Amount</th>
                                        <th><button type="button" class="btn btn-primary gj_req_itms_add_but">Add</button></th>
                                    </tr>
                                </thead>

                                <tbody class="gj_req_itms_tbdy">
                                  <?php 
                                    if(isset($ldy_id) && $ldy_id) { 
                                    $result_itms = mysql_query("SELECT a.* FROM ldy_item_dets_table as a WHERE a.ldy_id=".$ldy_id);
                                    while($res_itms = mysql_fetch_array($result_itms)) { ?>

                                      <tr>
                                        <td class="gj_req_allitms_td">
                                          <select class="form-control gj_ldy_itm_id" name="ldy_itm_id[]">
                                            <option value="0">Select Item</option>

                                            <?php 
                                            $itm_result = mysql_query("SELECT * FROM ldy_items_table",$link);
                                            while($itm_row = mysql_fetch_array($itm_result)){ 
                                              if(gw_eq($itm_row['ldy_itm_id'] , $res_itms['ldy_itm_id'])) { ?>
                                                <option selected value='<?php echo $itm_row['ldy_itm_id']; ?>'><?php echo $itm_row['ldy_itm_name']; ?></option>
                                              <?php } else { ?>
                                                <option value='<?php echo $itm_row['ldy_itm_id']; ?>'><?php echo $itm_row['ldy_itm_name']; ?></option>              
                                              <?php } 
                                            } ?>
                                          </select>
                                        </td>

                                        <td>
                                          <input type="number" class="gj_ldy_itm_qty" value="<?php echo $res_itms['ldy_itm_qty']; ?>" name="ldy_itm_qty[]">
                                        </td>

                                        <td class="gj_req_sevitms_td">
                                          <select class="form-control gj_ldy_st_id" name="ldy_st_id[]">
                                            <option value="0">Select Item</option>

                                            <?php 
                                            $serv_result = mysql_query("SELECT * FROM ldy_service_types_table",$link);
                                            while($serv_row = mysql_fetch_array($serv_result)){ 
                                              if(gw_eq($serv_row['ldy_st_id'] , $res_itms['ldy_st_id'])) { ?>
                                                <option selected value='<?php echo $serv_row['ldy_st_id']; ?>'><?php echo $serv_row['ldy_service_type']; ?></option>
                                              <?php } else { ?>
                                                <option value='<?php echo $serv_row['ldy_st_id']; ?>'><?php echo $serv_row['ldy_service_type']; ?></option>              
                                              <?php } 
                                            } ?>
                                          </select>
                                        </td>

                                        <td>
                                          <input type="text" class="gj_ldy_unit_price" readonly value="<?php echo $res_itms['ldy_unit_price']; ?>" name="ldy_unit_price[]">
                                        </td>

                                        <td>
                                          <input type="text" class="gj_ldy_total_amount" readonly value="<?php echo $res_itms['ldy_total_amount']; ?>" name="ldy_total_amount[]">
                                        </td>

                                        <td class="gj_req_itms_del_td"><i class="fa fa-trash-o gj_req_itms_del"></i> </td>
                                      </tr>
                                    <?php } 
                                  } ?>
                                </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_ldy_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Laundry Status & Pay Amount';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_ldy_sec1" id="gj_ldy_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_status">Status :</label>

                                <select name="ldy_status" id="ldy_status">
                                    <option value="0"> Select Status</option>

                                    <?php foreach ($ldy_sts as $tsts_key => $tsts_value) {
                                      if(gw_eq($tsts_key , $ldy_status)) {
                                        echo '<option selected value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ldy_net_amount">Net Amount to Pay :</label>

                                <input type="text" readonly name="ldy_net_amount" id="ldy_net_amount" value="<?php echo $ldy_net_amount; ?>">                      
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_ldy_submit_but btn btn-success">Save</button>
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
    $('body').on('click', '.gj_req_itms_add_but', function(event){
        $(".gj_req_itms_tbdy").append('<tr><td class="gj_req_allitms_td"><select class="form-control gj_ldy_itm_id" name="ldy_itm_id[]"><option value="0">Select Item</option> <?php $itm_result = mysql_query("SELECT * FROM ldy_items_table",$link); while($itm_row = mysql_fetch_array($itm_result)){ ?> <option value="<?php echo $itm_row['ldy_itm_id']; ?>"><?php echo $itm_row['ldy_itm_name']; ?></option> <?php } ?> </select></td><td><input type="number" class="gj_ldy_itm_qty" value="" name="ldy_itm_qty[]"></td><td class="gj_req_sevitms_td"><select class="form-control gj_ldy_st_id" name="ldy_st_id[]"><option value="0">Select Item</option> <?php $serv_result = mysql_query("SELECT * FROM ldy_service_types_table",$link); while($serv_row = mysql_fetch_array($serv_result)){ ?> <option value="<?php echo $serv_row['ldy_st_id']; ?>"><?php echo $serv_row['ldy_service_type']; ?></option> <?php } ?></select></td><td><input type="text" class="gj_ldy_unit_price" readonly value="" name="ldy_unit_price[]"></td><td><input type="text" class="gj_ldy_total_amount" readonly value="" name="ldy_total_amount[]"></td><td class="gj_req_itms_del_td"><i class="fa fa-trash-o gj_req_itms_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_req_itms_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('change', '#ldy_request_type', function(){
      if($('#ldy_request_type').val() == 1) {
        $('.gj_ldy_owner_div').slideUp(); 
        $('.gj_ldy_guest_div').slideDown(); 
      } else if($('#ldy_request_type').val() == 2) {
        $('.gj_ldy_guest_div').slideUp();
        $('.gj_ldy_owner_div').slideDown(); 
      }
    });

    if($('#ldy_request_type').val() == 1) {
      $('.gj_ldy_owner_div').slideUp(); 
      $('.gj_ldy_guest_div').slideDown(); 
    } else if($('#ldy_request_type').val() == 2) {
      $('.gj_ldy_guest_div').slideUp();
      $('.gj_ldy_owner_div').slideDown(); 
    }

    $('body').on('change', '#ldy_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#ldy_subdivision').html(data);         
          },       
        });
    });

    $('body').on('change', '#ldy_subdivision', function(){
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#ldy_unit').html(data);         
          },       
      });
    });

    $('body').on('change', '#ldy_unit', function(){
        var complex = $('#ldy_complex').val();
        var subdivis = $('#ldy_subdivision').val();
        var unit = $(this).val();
        
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."laundry/ajax_laundry.php"; ?>',
          dataType:"json",
          data: {complex : complex, subdivis : subdivis, unit : unit, type : 'get_owner_details'},
          success: function(data){
            if(data['error'] == 1) {
              $('.gj_ldy_owner_id').val(data['owner_id']);
              $('#ldy_owner_name').val(data['owner_name']);
              $('#ldy_owner_contact').val(data['owner_contact']);
            }         
          },       
        });
    });

    /*$('body').on('change', '#ticket_ref_complaint', function(){
        var com_id = $(this).val();
        GetComplaintDetails(com_id);
    });

    if($('#ticket_ref_complaint').val() && $('#ticket_ref_complaint').val() != 0) {
      GetComplaintDetails($('#ticket_ref_complaint').val());
    }*/

    if($('#ldy_complex').val()) {
      var buildid = $('#ldy_complex').val();
      var floor = '';
      var unit = '';

      if($('.gj_ldy_subdivision_hdn').val()) {
        floor = $('.gj_ldy_subdivision_hdn').val();
      }

      if($('.gj_ldy_unit_hdn').val()) {
        unit = $('.gj_ldy_unit_hdn').val();
      }

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ldy_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#ldy_unit').html(data);  

              $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."laundry/ajax_laundry.php"; ?>',
                dataType:"json",
                data: {complex : buildid, subdivis : floor, unit : unit, type : 'get_owner_details'},
                success: function(data){
                  if(data['error'] == 1) {
                    $('.gj_ldy_owner_id').val(data['owner_id']);
                    $('#ldy_owner_name').val(data['owner_name']);
                    $('#ldy_owner_contact').val(data['owner_contact']);
                  }         
                },       
              });       
            },       
          });   
        },       
      });
    }

    function net_total() {
      var sub = 0;
      $(".gj_ldy_total_amount").each(function () {
          sub = sub + parseFloat($(this).val());
      });

      sub = sub.toFixed(2);
      $('#ldy_net_amount').val(sub);
    }

    $('body').on('change', '.gj_ldy_itm_id', function(){
        var item_id = $(this).val();
        var ths = $(this);
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."laundry/ajax_laundry.php"; ?>',
        
            data: {item_id : item_id, type:'get_unit_price'},
              success: function(data){
                ths.closest('tr').find('.gj_ldy_unit_price').val(data); 

                var qty = 0;
                var up = data;

                if(ths.closest('tr').find('.gj_ldy_itm_qty').val()) {
                  qty = ths.closest('tr').find('.gj_ldy_itm_qty').val();
                }

                sub = parseInt(qty) * parseFloat(up);
                sub = sub.toFixed(2);
                $(this).closest('tr').find('.gj_ldy_total_amount').val(sub);
                net_total();        
            },       
        });
    });

    $('body').on('change', '.gj_ldy_itm_qty', function(){
        var qty = $(this).val();
        var up = 0;

        if($(this).closest('tr').find('.gj_ldy_unit_price').val()) {
          up = $(this).closest('tr').find('.gj_ldy_unit_price').val();
        }

        sub = parseInt(qty) * parseFloat(up);
        sub = sub.toFixed(2);
        $(this).closest('tr').find('.gj_ldy_total_amount').val(sub);
        net_total();
    });

    $('body').on('keyup', '.gj_ldy_itm_qty', function(){
        var qty = $(this).val();
        var up = 0;

        if($(this).closest('tr').find('.gj_ldy_unit_price').val()) {
          up = $(this).closest('tr').find('.gj_ldy_unit_price').val();
        }

        sub = parseInt(qty) * parseFloat(up);
        sub = sub.toFixed(2);
        $(this).closest('tr').find('.gj_ldy_total_amount').val(sub);
        net_total();
    });
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_ldy_remarks').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });

        $('.gj_summer').summernote({
          placeholder: '',
          tabsize: 2,
          height: 200
        });
    });
</script>