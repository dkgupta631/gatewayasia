<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "rate_plan/add_rate_plan.php";

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$rate_plan_id='';
$unit_profile_id='';
$rate_plan_name='';
$offer_code='';
$status=1;
$rate_period=0;
$rate_plan_type='';
$start_date=gw_date("Y-m-d");
$end_date='';
$priority=2;
$base_rate=0.00;
$add_adult=0.00;
$add_child=0.00;
$add_pets=0.00;
$add_extra=0.00;
$remarks='';
$public_holiday='';
$created_user_type=0;
$created_user=0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

if(isset($_POST['unit_profile_id'])){
    if(isset($_POST['status']) && $_POST['status']) {
    } else {
      $_POST['status'] = $status;
    }

    if(isset($_POST['rate_period']) && $_POST['rate_period']) {
      $_POST['rate_period'] = $_POST['rate_period'];
    } else {
      $_POST['rate_period'] = 0;
    }

    if(isset($_POST['priority']) && $_POST['priority']) {
      $_POST['priority'] = $_POST['priority'];
    } else {
      $_POST['priority'] = 2;
    }

    if(isset($_POST['public_holiday']) && $_POST['public_holiday']) {
      $_POST['public_holiday'] = json_encode($_POST['public_holiday']);
    } else {
      $_POST['public_holiday'] = '';
    }

    if($_POST['rate_plan_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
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

        $sqlquery= "INSERT INTO rate_plan(unit_profile_id,rate_plan_name,offer_code,status,rate_period,rate_plan_type,start_date,end_date,priority,base_rate,add_adult,add_child,add_pets,add_extra,remarks,public_holiday,created_user_type,created_user) values('$_POST[unit_profile_id]','$_POST[rate_plan_name]','$_POST[offer_code]','$_POST[status]','$_POST[rate_period]','$_POST[rate_plan_type]','$_POST[start_date]','$_POST[end_date]','$_POST[priority]','$_POST[base_rate]','$_POST[add_adult]','$_POST[add_child]','$_POST[add_pets]','$_POST[add_extra]','$_POST[remarks]','$_POST[public_holiday]','$created_user_type','$created_user')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();  

            $count_wk_rt = gw_count($_POST['week_day']);
            if(gw_count($count_wk_rt) != 0) {
              $sql_bill_d ="DELETE FROM `weekly_rates` WHERE rate_plan_id='".$last_id."'";
              mysql_query($sql_bill_d,$link);


              for($i=0;gw_rel($i, '<', $count_wk_rt);$i++){     
                $week_day = $_POST['week_day'][$i];
                $week_base_rate = $_POST['week_base_rate'][$i];
                $week_adult_rate = $_POST['week_adult_rate'][$i];
                $week_child_rate = $_POST['week_child_rate'][$i];
                $week_pet_rate = $_POST['week_pet_rate'][$i];
                $week_extra_rate = $_POST['week_extra_rate'][$i];
                $weekly_rate_id = $_POST['weekly_rate_id'][$i];
                
                $sqlnew_bcyc = "INSERT INTO weekly_rates(rate_plan_id,week_day,week_adult_rate,week_child_rate,week_base_rate,week_pet_rate,week_extra_rate) values ('$last_id','$week_day','$week_adult_rate','$week_child_rate','$week_base_rate','$week_pet_rate','$week_extra_rate')";
                // echo $sqlnew_bcyc;die();
                mysql_query($sqlnew_bcyc,$link);
              }
            }  

            $count_bl_dt = gw_count($_POST['block_date']);
            if(gw_count($count_bl_dt) != 0) {
              $sql_bldt ="DELETE FROM `block_dates` WHERE rate_plan_id='".$last_id."'";
              mysql_query($sql_bldt,$link);


              for($i=0;gw_rel($i, '<', $count_bl_dt);$i++){     
                $block_date = gw_date('Y-m-d', gw_strtotime($_POST['block_date'][$i]));
                $block_date_id = $_POST['block_date_id'][$i];
                
                $sqlnew_dt_bl = "INSERT INTO block_dates(rate_plan_id,block_date) values ('$last_id','$block_date')";
                // echo $sqlnew_dt_bl;die();
                mysql_query($sqlnew_dt_bl,$link);
              }
            }  
          
            $msg="Added Successfully";
            redirectTo(WEB_URL . 'rate_plan/rate_plan_list.php?m=add');
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    redirectTo( WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE rate_plan SET unit_profile_id='$_POST[unit_profile_id]',rate_plan_name='$_POST[rate_plan_name]',offer_code='$_POST[offer_code]',status='$_POST[status]',rate_period='$_POST[rate_period]',rate_plan_type='$_POST[rate_plan_type]',start_date='$_POST[start_date]',end_date='$_POST[end_date]',priority='$_POST[priority]',base_rate='$_POST[base_rate]',add_adult='$_POST[add_adult]',add_child='$_POST[add_child]',add_pets='$_POST[add_pets]',add_extra='$_POST[add_extra]',remarks='$_POST[remarks]',public_holiday='$_POST[public_holiday]' WHERE rate_plan_id='$_POST[rate_plan_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $count_wk_rt = gw_count($_POST['week_day']);
            if(gw_count($count_wk_rt) != 0) {
              $sql_bill_d ="DELETE FROM `weekly_rates` WHERE rate_plan_id='".$_POST['rate_plan_id']."'";
              mysql_query($sql_bill_d,$link);


              for($i=0;gw_rel($i, '<', $count_wk_rt);$i++){     
                $week_day = $_POST['week_day'][$i];
                $week_base_rate = $_POST['week_base_rate'][$i];
                $week_adult_rate = $_POST['week_adult_rate'][$i];
                $week_child_rate = $_POST['week_child_rate'][$i];
                $week_pet_rate = $_POST['week_pet_rate'][$i];
                $week_extra_rate = $_POST['week_extra_rate'][$i];
                $weekly_rate_id = $_POST['weekly_rate_id'][$i];
                
                $sqlnew_bcyc = "INSERT INTO weekly_rates(rate_plan_id,week_day,week_adult_rate,week_child_rate,week_base_rate,week_pet_rate,week_extra_rate) values ('$_POST[rate_plan_id]','$week_day','$week_adult_rate','$week_child_rate','$week_base_rate','$week_pet_rate','$week_extra_rate')";
                // echo $sqlnew_bcyc;die();
                mysql_query($sqlnew_bcyc,$link);
              }
            }

            $count_bl_dt = gw_count($_POST['block_date']);
            if(gw_count($count_bl_dt) != 0) {
              $sql_bldt ="DELETE FROM `block_dates` WHERE rate_plan_id='".$_POST['rate_plan_id']."'";
              mysql_query($sql_bldt,$link);


              for($i=0;gw_rel($i, '<', $count_bl_dt);$i++){     
                $block_date = gw_date('Y-m-d', gw_strtotime($_POST['block_date'][$i]));
                $block_date_id = $_POST['block_date_id'][$i];
                
                $sqlnew_dt_bl = "INSERT INTO block_dates(rate_plan_id,block_date) values ('$_POST[rate_plan_id]','$block_date')";
                // echo $sqlnew_dt_bl;die();
                mysql_query($sqlnew_dt_bl,$link);
              }
            }  

            $msg="Updated Successfully";
            redirectTo(WEB_URL . 'rate_plan/rate_plan_list.php?m=up');
        } else {
            $msg="Error in Update";
        }
    }
}


$row_ids = array();

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM rate_plan WHERE rate_plan_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $rate_plan_id=$rowcheck['rate_plan_id'];
  $unit_profile_id=$rowcheck['unit_profile_id'];
  $rate_plan_name=$rowcheck['rate_plan_name'];
  $offer_code=$rowcheck['offer_code'];
  $status=$rowcheck['status'];
  $rate_period=$rowcheck['rate_period'];
  $rate_plan_type=$rowcheck['rate_plan_type'];
  $start_date=$rowcheck['start_date'];
  $end_date=$rowcheck['end_date'];
  $priority=$rowcheck['priority'];
  $base_rate=$rowcheck['base_rate'];
  $add_adult=$rowcheck['add_adult'];
  $add_child=$rowcheck['add_child'];
  $add_pets=$rowcheck['add_pets'];
  $add_extra=$rowcheck['add_extra'];
  $remarks=$rowcheck['remarks'];
  $public_holiday=$rowcheck['public_holiday'];

  $form_url = WEB_URL . "rate_plan/add_rate_plan.php?id=".$_GET['id'];
}
?>
<style>
    .gj_phol_div input{
        width:18px;
        height:18px;
    }
    .gj_phol_div  span{
        display:flex;
        justify-content:flex-start;
        align-items:center;
        gap:10px;
        margin:5px 0;
        padding-left:20px;
    }
</style>
<section class="content-header">
  <h1>Rate Plan</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Rate Plan</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
        <div class="box-header">
        </div>
        
        <form id="rt_plan_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="rate_plan_id" value="<?php echo $rate_plan_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="unit_profile_id">Choose Profile :</label>

                            <select name="unit_profile_id" id="unit_profile_id">
                                <option value="0"> Select Profile</option>
                                <?php $res_pfs = mysql_query("SELECT * FROM unit_profiles ORDER BY unit_profile_id DESC",$link);
                                while($pfs = mysql_fetch_array($res_pfs)) { ?>
                                    <option value="<?php echo $pfs['unit_profile_id'] ?>" <?php if(gw_eq($unit_profile_id , $pfs['unit_profile_id'])){echo 'selected';}?> > <?php echo $pfs['profile_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <!-- <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_type_name">Rate Type Name :</label>

                            <input type="text" name="rate_type_name" id="rate_type_name" value="<?php echo $rate_type_name; ?>">
                        </div>
                    </div> -->

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_plan_name">Rate Plan Profile :</label>

                            <input type="text" name="rate_plan_name" id="rate_plan_name" value="<?php echo $rate_plan_name; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="offer_code">Offer Code :</label>

                            <input type="text" name="offer_code" id="offer_code" value="<?php echo $offer_code; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="status"><span style="color: red;">*</span>Status :</label>
                        <select class="form-control" name="status" id="status" required>
                          <option value="">---Select Status---</option>

                          <option <?php if(gw_num($status) == 1) { echo "selected"; } ?> value="1">Active</option>
                          <option <?php if(gw_num($status) == 2) { echo "selected"; } ?> value="2">Inactive</option>
                        </select>         
                      </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_period">Rate Period :</label>

                            <?php $rp_array = array(
                              '1' => 'Default',
                              '2' => 'Daily',
                              '3' => 'Weekly',
                              '4' => 'Monthly'
                            ); ?>

                            <select class="form-control" name="rate_period" id="rate_period" required>
                              <option value="0">---Select Rate Period---</option>

                              <?php foreach ($rp_array as $rpkey => $rpvalue) {
                                if(gw_eq($rate_period , $rpkey)) {
                                  echo '<option selected value="'.$rpkey.'">'.$rpvalue.'</option>';
                                } else {
                                  echo '<option value="'.$rpkey.'">'.$rpvalue.'</option>';
                                }
                              } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="rate_plan_type">Rate Plan Type :</label>

                            <?php $rpt_array = array(
                              'Daily' => 'Daily',
                              'Weekly' => 'Weekly',
                              'Monthly' => 'Monthly',
                              /*'Sunday' => 'Sunday',
                              'Monday' => 'Monday',
                              'Tuesday' => 'Tuesday',
                              'Wednesday' => 'Wednesday',
                              'Thursday' => 'Thursday',
                              'Friday' => 'Friday',
                              'Saturday' => 'Saturday'*/
                            ); ?>

                            <select class="form-control" name="rate_plan_type" id="rate_plan_type" required>
                              <option value="0">---Select Rate Plan Type---</option>

                              <?php foreach ($rpt_array as $rptk => $rptv) {
                                if(gw_eq($rate_plan_type , $rptk)) {
                                  echo '<option selected value="'.$rptk.'">'.$rptv.'</option>';
                                } else {
                                  echo '<option value="'.$rptk.'">'.$rptv.'</option>';
                                }
                              } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="start_date">Start Date :</label>

                            <input type="date" name="start_date" id="start_date" value="<?php echo $start_date; ?>" <?php if($start_date) { echo 'min="'.gw_date('Y-m-d', gw_strtotime($start_date)).'"'; } else { echo 'min="'.gw_date('Y-m-d').'"'; } ?> class="" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="end_date">End Date :</label>

                            <input type="date" name="end_date" id="end_date" value="<?php echo $end_date; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="priority"><span style="color: red;">*</span>Priority :</label>
                        <select class="form-control" name="priority" id="priority" required>
                          <option value="0">---Select Priority---</option>

                          <option <?php if(gw_num($priority) == 1) { echo "selected"; } ?> value="1">Yes</option>
                          <option <?php if(gw_num($priority) == 2) { echo "selected"; } ?> value="2">No</option>
                        </select>         
                      </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="base_rate">Base Rate :</label>

                            <input type="text" name="base_rate" id="base_rate" value="<?php echo $base_rate; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="add_adult">Adult Rate :</label>

                            <input type="text" name="add_adult" id="add_adult" value="<?php echo $add_adult; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="add_child">Child Rate :</label>

                            <input type="text" name="add_child" id="add_child" value="<?php echo $add_child; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="add_pets">Pets Rate :</label>

                            <input type="text" name="add_pets" id="add_pets" value="<?php echo $add_pets; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="add_extra">Extra Rate :</label>

                            <input type="text" name="add_extra" id="add_extra" value="<?php echo $add_extra; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="remarks">Remarks :</label>

                            <textarea name="remarks" id="remarks" rows="5"><?php echo $remarks; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <section class="content contractnewclass gj_pub_hol_div_sec" style="float:none;">
                      <div class="row">
                        <div class="col-md-12 insidecolstyle">                        
                          <h4 class="box-title">
                            <?php echo 'Public Holiday';?>
                          </h4>
                          
                          <div class="box box-info">
                            <div class="gj_phol_div">
                              <?php $res_phol = mysql_query("SELECT * FROM public_holidays WHERE pub_active = 1 ORDER BY pub_holid_id DESC",$link);
                              while($phol = mysql_fetch_array($res_phol)) { ?>
                                <?php if($public_holiday){
                                  $phds = json_decode($public_holiday, true);
                                  if(gw_in_array($phol['pub_holid_id'], $phds)) {
                                    echo '<span><input type="checkbox" name="public_holiday[]" checked value="'.$phol['pub_holid_id'].'" class="gj_public_holiday"> '.$phol['pub_title'].' </span>';
                                  } else {
                                    echo '<span><input type="checkbox" name="public_holiday[]" value="'.$phol['pub_holid_id'].'" class="gj_public_holiday"> '.$phol['pub_title'].' </span>';
                                  }
                                } else {
                                  echo '<span><input type="checkbox" name="public_holiday[]" value="'.$phol['pub_holid_id'].'" class="gj_public_holiday"> '.$phol['pub_title'].' </span>';
                                } ?>
                              <?php } ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </section>
                  </div>

                  <div class="col-md-6">
                    <section class="content contractnewclass gj_bldt_div_sec" style="float:none;">
                      <div class="row">
                        <div class="col-md-12 insidecolstyle">                        
                          <h4 class="box-title">
                            <?php echo 'Block Dates';?>
                            <button type="button" class="pull-right" id="gj_createrow_bl_dte">ADD</button>
                            <button type="button" class="pull-right" id="gj_delete_bl_dte">Delete</button>
                          </h4>
                          
                          <div class="box box-info">
                            <div class="insiderows" id="gj_bl_dte_main_div">
                              <?php $selectbd=mysql_query("SELECT * FROM block_dates where rate_plan_id='".$rate_plan_id."'",$link); 

                              $bldt = 0;
                              while($bl_dt_row = mysql_fetch_array($selectbd)){ 
                                $bldt = gw_num($bldt) + 1; ?>
                                <div class="gj_rowsforbl_dt_row">
                                  <div class="col-xs-8">
                                    <label>Block Date</label>
                                    
                                    <input type="date" placeholder="" name="block_date[]" class="gj_block_date" value="<?php echo $bl_dt_row['block_date']; ?>">
                                  </div>

                                  <div class="col-xs-4">
                                    <label>#</label>
                                    <span class="floatinputcheck">
                                      <input type="checkbox" name="bldtcheck[]">
                                    </span>

                                    <input type="hidden" name="block_date_id[]" value="<?php echo $bl_dt_row['block_date_id']; ?>" class="gj_block_date_id">
                                  </div>
                                </div>
                              <?php  } ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </section>
                  </div>
                </div>

                <section class="content contractnewclass gj_wk_rt_div_sec" style="float:none; display: none;">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">                        
                      <h4 class="box-title">
                        <?php echo 'Weekly Rates';?>
                        <button type="button" class="pull-right" id="gj_createrow_week_rt">ADD</button>
                        <button type="button" class="pull-right" id="gj_delete_week_rt">Delete</button>
                      </h4>
                      
                      <div class="box box-info">
                        <div class="insiderows" id="gj_week_rt_main_div">
                          <?php $selectdep=mysql_query("SELECT * FROM weekly_rates where rate_plan_id='".$rate_plan_id."'",$link); 

                          $dh_i = 0;
                          while($week_rt = mysql_fetch_array($selectdep)){ 
                            $dh_i = gw_num($dh_i) + 1; ?>
                            <div class="gj_rowsforweek_rt">
                              <div class="col-xs-2">
                                <label>Day</label>
                                
                                <input type="text" placeholder="" name="week_day[]" class="gj_week_day" value="<?php echo $week_rt['week_day']; ?>">
                              </div>

                              <div class="col-xs-2">
                                <label>Base Rate</label>
                                  <input type="text" placeholder="" name="week_base_rate[]" class="week_base_rate" value="<?php echo $week_rt['week_base_rate']; ?>">
                              </div>

                              <div class="col-xs-2">
                                <label>Adult Rate</label>
                                  <input type="text" placeholder="" name="week_adult_rate[]" class="week_adult_rate" value="<?php echo $week_rt['week_adult_rate']; ?>">
                              </div>

                              <div class="col-xs-2">
                                <label>Child Rate</label>
                                  <input type="text" placeholder="" name="week_child_rate[]" class="week_child_rate" value="<?php echo $week_rt['week_child_rate']; ?>">
                              </div>

                              <div class="col-xs-2">
                                <label>Pet Rate</label>
                                  <input type="text" placeholder="" name="week_pet_rate[]" class="week_pet_rate" value="<?php echo $week_rt['week_pet_rate']; ?>">
                              </div>

                              <div class="col-xs-1">
                                <label>Extra Rate</label>
                                  <input type="text" placeholder="" name="week_extra_rate[]" class="week_extra_rate" value="<?php echo $week_rt['week_extra_rate']; ?>">
                              </div>

                              <div class="col-xs-1">
                                <label>#</label>
                                <span class="floatinputcheck">
                                  <input type="checkbox" name="wrtcheck[]">
                                </span>

                                <input type="hidden" name="weekly_rate_id[]" value="<?php echo $week_rt['weekly_rate_id']; ?>" class="gj_weekly_rate_id">
                              </div>
                            </div>
                          <?php  } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_rt_pln_submit_but btn btn-success">Save</button>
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
    $('body').on('change', '#end_date', function(event){
      var today = gwNow();
      var to_date = new Date($(this).val());
      // alert($(this).val());
      if($(this).val() && $(this).val() <= $('#start_date').val()) {
          alert('End Date Greater than of From Date');
          $(this).val('');
      }/* else if (to_date.getTime() <= today.getTime()) {
        alert('Billing To Date Greater than of Today');
          $(this).val('');
      }*/
    });
</script>

<script>
  $("#gj_createrow_week_rt").click(function() {  
    var html  = "";
     html+='<div class="gj_rowsforweek_rt"><div class="col-xs-2"><label>Day</label><input type="text" placeholder="" name="week_day[]" class="gj_week_day" value=""></div><div class="col-xs-2"><label>Base Rate</label><input type="text" placeholder="" name="week_base_rate[]" class="week_base_rate" value=""></div><div class="col-xs-2"><label>Adult Rate</label><input type="text" placeholder="" name="week_adult_rate[]" class="week_adult_rate" value=""></div><div class="col-xs-2"><label>Child Rate</label><input type="text" placeholder="" name="week_child_rate[]" class="week_child_rate" value=""></div><div class="col-xs-2"><label>Pet Rate</label><input type="text" placeholder="" name="week_pet_rate[]" class="week_pet_rate" value=""></div><div class="col-xs-1"><label>Extra Rate</label><input type="text" placeholder="" name="week_extra_rate[]" class="week_extra_rate" value=""></div><div class="col-xs-1"><label>#</label><span class="floatinputcheck"><input type="checkbox" name="wrtcheck[]"></span><input type="hidden" name="weekly_rate_id[]" value="" class="gj_weekly_rate_id"></div></div>';
     
      $("#gj_week_rt_main_div").append(html);
  });

  $('body').on('click', '#gj_delete_week_rt', function(){
      $("#gj_week_rt_main_div").find('input[name="wrtcheck[]"]').each(function() {
          if($(this).is(":checked"))
          {
              $(this).parents("#gj_week_rt_main_div .gj_rowsforweek_rt").remove();
          }
      });
  }); 

  $('body').on('change', '#rate_period', function(){
    if($(this).val() == 1) {
      $('#rate_plan_type').val('Daily');
      $('.gj_wk_rt_div_sec').slideUp();
    } else if($(this).val() == 2) {
      $('.gj_wk_rt_div_sec').slideUp();
      $('#rate_plan_type').val('Daily');
    } else if($(this).val() == 3) {
      $('#rate_plan_type').val('Weekly');
      $('.gj_wk_rt_div_sec').slideDown();
    } else if($(this).val() == 4) {
      $('#rate_plan_type').val('Monthly');  
      $('.gj_wk_rt_div_sec').slideUp();
    }
  });

  if($('#rate_period').val() == 3) {
    $('.gj_wk_rt_div_sec').slideDown();
  } else {
    $('.gj_wk_rt_div_sec').slideUp();
  }
</script>

<script>
  $("#gj_createrow_bl_dte").click(function() {  
    var html  = "";
     html+='<div class="gj_rowsforbl_dt_row"><div class="col-xs-8"><label>Block Date</label><input type="date" placeholder="" name="block_date[]" class="gj_block_date" value=""></div><div class="col-xs-4"><label>#</label><span class="floatinputcheck"><input type="checkbox" name="bldtcheck[]"></span><input type="hidden" name="block_date_id[]" value="" class="gj_block_date_id"></div></div>';
     
      $("#gj_bl_dte_main_div").append(html);
  });

  $('body').on('click', '#gj_delete_bl_dte', function(){
      $("#gj_bl_dte_main_div").find('input[name="bldtcheck[]"]').each(function() {
          if($(this).is(":checked"))
          {
              $(this).parents("#gj_bl_dte_main_div .gj_rowsforbl_dt_row").remove();
          }
      });
  }); 
</script>

<?php include('../footer.php'); ?>