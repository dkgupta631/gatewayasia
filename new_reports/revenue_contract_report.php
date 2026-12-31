<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$v_date =  "";
$month_id = "";
$xyear = "";
$button_text=$_data['submit'];

if(isset($_GET['issue_date'])){
  $v_date = $_GET['issue_date'];
}
if(isset($_GET['mid'])){
  $month_id = $_GET['mid'];
}
if(isset($_GET['xyear'])){
  $xyear = $_GET['xyear'];
}

$form_url = WEB_URL . "new_reports/revenue_contract_report.php";
?>
<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;">Live Contract Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/revenue_contract_report.php">Report</a></li>
    <li class="active">Live Contract Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>reports.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Live Contract Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/revenue_contract_report.php">Live Contract Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])).' - '.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_sdate_qry'])).'</li>';                
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                $_GET['hs_sdate_qry'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <div clss="row">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ 
                      if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow['bldid'])){ ?>
                        <option selected value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                      <?php } else { ?>
                        <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                      <?php } ?>
                  <?php
                    }
                    ?>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="hs_sdate_qry">Period From Date :</label>
            <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" value="<?php if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){ echo $_GET['hs_sdate_qry']; } ?>" class="gj_srh_sdate form-control">
          </div>
                </div>
                
            </div>
          
          
         

          

          <!-- <div class="form-group">
            <label for="unitselect">Unit Profile :</label>
            <select id="srh_unit_profile" name="srh_unit_profile" class="gj_srh_unit_profile form-control">
                <option value="">All</option>
                <option value="">Select Unit Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ 
                    if(isset($_GET['srh_unit_profile']) && gw_eq($_GET['srh_unit_profile'],$u_p_row['unit_profile_id'])){ ?>
                      <option selected value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                    <?php } else { ?>
                      <option value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                    <?php } ?>
                  <?php } ?>
            </select>
          </div> -->

          

          <!-- <div class="form-group">
            <label for="hs_edate_qry">Period To Date :</label>
            <input type="date" name="hs_edate_qry" id="hs_edate_qry" value="<?php if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){ echo $_GET['hs_edate_qry']; } ?>" class="gj_srh_edate form-control">
          </div> -->


          <div class=" fars buttonrightclass" >
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp" style="margin-top:10px;margin-right:10px;"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        /*if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
          $s_date = date("Y-m-d", strtotime($_GET['hs_sdate_qry']));
          $e_date = date("Y-m-d", strtotime($_GET['hs_edate_qry']));

          $hs_edate_qry=" AND tbl_contract.contract_checkin BETWEEN '" . $s_date . "' AND  '" . $e_date . "'";
        } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = date("Y-m-d", strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_check_out >='".$s_date."'";
        } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
          $e_date = date("Y-m-d", strtotime($_GET['hs_edate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_check_out <='".$e_date."'";
        }*/

        if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = gw_date("Y-m-d", gw_strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND contract_billing.billing_from <='".$s_date."' AND contract_billing.billing_to >='".$s_date."'";

            // $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_check_out >='".$s_date."'";
          // $hs_sdate_qry=" AND tbl_contract.contract_checkin <='".$s_date."' AND tbl_contract.contract_checkin >='".$s_date."'";
        }


        /*if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = date("Y-m-d", strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_checkin='".$s_date."'";
        } 

        if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
          $e_date = date("Y-m-d", strtotime($_GET['hs_edate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_check_out='".$e_date."'";
        } */

        /*if((isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']) && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){          
        } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){

        } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){

        }*/

        $tot_rev = 0;
    mysql_query("SET SQL_MODE=''");
    $list_qry="SELECT tbl_contract.*, contract_billing.*, tbl_add_building_info.name as complex,
       tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no as un_name, tbl_checklist_history.history_unit, 
       tbl_checklist_history.checklist_lead_id as lead_id, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, 
       tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email
FROM contract_billing 
    LEFT JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id 
    LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id 
    LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id 
    LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit 
    LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id 
    LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id 
    LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id 
    LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id 
WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.reserved <>1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry.$hs_unt_pfl_qry." group by tbl_contract.contract_id";

    $result_qry = mysql_query($list_qry);
    $results_data=[];
    while($row_qry = mysql_fetch_array($result_qry)){
        $results_data[]=$row_qry;
    }

        foreach($results_data as $row_qry){
          $util_amount_fix = 0;
          $util_amount = 0;
          $rent_amount = 0;

            $rent_res = mysql_query("SELECT billing_monthly_contract_rent 
FROM contract_billing
    JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id
WHERE tbl_contract.contract_id='".$row_qry['contract_id']."' and is_active=1 limit 1");
            $row_rent_sum = mysql_fetch_array($rent_res);

          $leep = 0;
          $my_year = gw_date('Y');
          if (gw_num($my_year) % 400 == 0) {
            $leep = 1;
          } else {
            if (gw_num($my_year) % 4 == 0) {
              $leep = 1;
            } else if (gw_num($my_year) % 100 == 0) {
              $leep = 0;
            } else {
              $leep = 0;
            }
          }

          $month_d = 30;
          $month = 6;

          if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']) {
            $month = gw_date('m', gw_strtotime($_GET['hs_sdate_qry']));
          } else if(isset($row_qry['billing_from']) && $row_qry['billing_from']) {
            $month = gw_date('m', gw_strtotime($row_qry['billing_from']));
          }

          if(gw_num($row_qry['billing_daily_rate']) == 2) {
            if(gw_num($month) == 2) {
              if(gw_num($leep) == 1) {
                $month_d = 29;
                $tot_rev = gw_num($tot_rev) + (gw_num($row_rent_sum['billing_monthly_contract_rent'])/29);
              } else {
                $month_d = 28;
                $tot_rev = gw_num($tot_rev) + (gw_num($row_rent_sum['billing_monthly_contract_rent'])/28);
              }
            } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
              $month_d = 31;
              $tot_rev = gw_num($tot_rev) + (gw_num($row_rent_sum['billing_monthly_contract_rent'])/31);
            } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
              $month_d = 30;
              $tot_rev = gw_num($tot_rev) + (gw_num($row_rent_sum['billing_monthly_contract_rent'])/30);
            }
          } else {
            $tot_rev = gw_num($tot_rev) + gw_num($row_rent_sum['billing_monthly_contract_rent']);
          }
        }
      ?>

      <h4 class="gj_tot_detal text-right" style="margin-right:25px;">Total Revenue : <b>$ <?php echo gw_number_format((float)$tot_rev, 2, '.', ','); ?></b></h4>

      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  "> 
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive tble-cstm" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Period From Date</th>
                <th>Period To Date</th>
                <th>Customer Name</th>
                <th>Customer Contact No</th>
                <th>Contract ID</th>
                <th>Status</th>
                <th align="right">Deposit</th>
                <th align="right">Rent</th>
                <th align="right">Revenue</th>
                <!-- <th>Utility</th> -->
              </tr>
          </thead>
          <tbody>
              <?php
              $i = 1;
              foreach($results_data as $row){
                $reven_amount = 0;
                $util_amount_fix = 0;
                $util_amount = 0;
                $rent_amount = 0;


                  $leep = 0;
                  $my_year = gw_date('Y');
                  if (gw_num($my_year) % 400 == 0) {
                      $leep = 1;
                  } else {
                      if (gw_num($my_year) % 4 == 0) {
                          $leep = 1;
                      } else if (gw_num($my_year) % 100 == 0) {
                          $leep = 0;
                      } else {
                          $leep = 0;
                      }
                  }

                  $month_d = 30;
                  $month = 6;

                  if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']) {
                      $month = gw_date('m', gw_strtotime($_GET['hs_sdate_qry']));
                  } else if(isset($row_qry['billing_from']) && $row_qry['billing_from']) {
                      $month = gw_date('m', gw_strtotime($row_qry['billing_from']));
                  }

                $result_bill = mysql_query("SELECT tbl_bills.* FROM tbl_bills WHERE tbl_bills.conract_id=".$row['contract_id']);
                while($row_bill = mysql_fetch_array($result_bill)){ 
                  $rent_amount = gw_num($rent_amount) + gw_num($row_bill['total_amount']);
                }

                $result_util = mysql_query("SELECT tbl_utility_contract.* FROM tbl_utility_contract WHERE tbl_utility_contract.utility_contract_ids=".$row['contract_id']);
                while($row_util = mysql_fetch_array($result_util)){ 
                  $util_amount = gw_num($util_amount) + gw_num($row_util['utility_contract_amount_per_unit']);
                }

                $util_amount = gw_num($util_amount) + gw_num($rent_amount);


                $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                while($utilitycrowv=mysql_fetch_array($unitutilityv)) {
                  $util_amount_fix = gw_num($util_amount_fix) + gw_num($utilitycrowv['unit_u_amount_per_unit']);
                }


                $reven_amount = gw_num($util_amount_fix) + gw_num($util_amount) + gw_num($rent_amount);
                $util_tot = gw_num($util_amount_fix) + gw_num($util_amount);                   

                $now = gw_date('Y-m-d');
                $now_7 = gw_date('Y-m-d',gw_strtotime('-7 days',gw_strtotime($row['contract_check_out'])));

                  $result_deposit_sum = mysql_query("SELECT sum(depodit_amount) as contract_deposit_sum FROM deposit_history WHERE contract_id=".$row['contract_id']);
                  $row_deposit_sum = mysql_fetch_array($result_deposit_sum);

                  $rent_res = mysql_query("SELECT billing_monthly_contract_rent 
FROM contract_billing
    JOIN tbl_contract ON tbl_contract.contract_id = contract_billing.contract_id
WHERE tbl_contract.contract_id='".$row['contract_id']."' and is_active=1 limit 1");
                  $row_rent_sum = mysql_fetch_array($rent_res);
                ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['un_name']; ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['billing_from'])); ?></td>
                      <td><?php echo gw_date('d-m-Y', gw_strtotime($row['billing_to'])); ?></td>
                      <td><?php echo $row['checklist_name']; ?></td>
                      <td><?php echo $row['checklist_contact_no']; ?></td>
                      <td><?php echo $row['contreact_ref_no']; ?></td>

                      <td>
                        <?php if($row['contract_status']=='0'){
                            echo 'Inactive';
                          }elseif($row['contract_status']=='1'){ 
                             echo 'Active';
                          }?>
                      </td>

                      <td align="right"><?php echo gw_number_format((float)$row_deposit_sum['contract_deposit_sum'], 2, '.', ','); ?></td>
                      <td align="right"><?php echo gw_number_format((float)$row_rent_sum['billing_monthly_contract_rent'], 2, '.', ','); ?></td>
                      <td align="right">
                        <?php

                        if(gw_num($row['billing_daily_rate']) == 2) {
                            if(gw_num($month) == 2) {
                                if(gw_num($leep) == 1) {
                                    $month_d = 29;
                                    echo gw_number_format((float)$row_rent_sum['billing_monthly_contract_rent']/29, 2, '.', ',');
                                } else {
                                    $month_d = 28;
                                    echo gw_number_format((float)$row_rent_sum['billing_monthly_contract_rent']/28, 2, '.', ',');
                                }
                            } else if(gw_num($month) == 1 || gw_num($month) == 3 || gw_num($month) == 5 || gw_num($month) == 7 || gw_num($month) == 8 || gw_num($month) == 10 || gw_num($month) == 12) {
                                $month_d = 31;
                                echo gw_number_format((float)$row_rent_sum['billing_monthly_contract_rent']/31, 2, '.', ',');
                            } else if(gw_num($month) == 4 || gw_num($month) == 6 || gw_num($month) == 9 || gw_num($month) == 11) {
                                $month_d = 30;
                                echo gw_number_format((float)$row_rent_sum['billing_monthly_contract_rent']/30, 2, '.', ',');
                            }
                        } else {
                            echo gw_number_format((float)$row_rent_sum['billing_monthly_contract_rent'], 2, '.', ',');
                        }
                        /*  if($row['billing_daily_rate'] == 2) {
                            if($month_d == 28) {
                              echo number_format((float)($row_rent_sum['billing_monthly_contract_rent']/28), 2, '.', ',');
                            } else if($month_d == 29) {
                              echo number_format((float)($row_rent_sum['billing_monthly_contract_rent']/29), 2, '.', ',');
                            } else if($month_d == 31) {
                              echo number_format((float)($row_rent_sum['billing_monthly_contract_rent']/31), 2, '.', ',');
                            } else {
                              echo number_format((float)($row_rent_sum['billing_monthly_contract_rent']/30), 2, '.', ',');
                            }
                          } else {
                            echo number_format((float)$row_rent_sum['billing_monthly_contract_rent'], 2, '.', ',');
                          }*/
                        ?> 
                      </td>
                      <!-- <td>$ <?php echo $util_tot; ?></td> -->
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>
          </tbody>
      </table>
      </div>
      <?php if($hs_sdate_qry || $hs_edate_qry || $hs_clx_qry || $hs_flr_qry || $hs_unt_qry) { ?>
      <?php } ?>
  </div>
</div>  
<!-- /.row -->

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floorid, all : 'all'},
            success: function(data){
              $('#unitselect').html(data);
             
            },
           
          });
    });

    if($('#srh_complex').val()) {
      var buildid = $('#srh_complex').val();
      var floor = $('.gj_srh_floor_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#floorselect').html(data);
          
          if($('.gj_srh_floor_hdn').val()) {
            var floorid = $('.gj_srh_floor_hdn').val();
            var unit = $('.gj_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#unitselect').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });

  var ttttt = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> \n";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";

  var d = gwNow(),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

  if (month.length < 2) {
      month = '0' + month;
  }

  if (day.length < 2) { 
      day = '0' + day;
  }

  var n_date = day+month+year;
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_revenue_contract_report";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_detal').text()) {
    // ttttt+='</br>'+$('.gj_tot_detal').text();
    bot_msg=$('.gj_tot_detal').text();
  }

  $('.sakotable_x_gj').DataTable( {
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'csv',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'print',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'pdf',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        }
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<?php include('../footer.php'); ?>
