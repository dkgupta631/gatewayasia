<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Deposit Collection Report'",$link);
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

if(isset($_GET['pdf']) && $_GET['pdf']){ } else {
  $_GET['pdf'] = 3;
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

$form_url = WEB_URL . "new_reports/deposit_collection_report.php";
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
          .dataTables_wrapper .dataTables_paginate .paginate_button.current{
      background:transparent !important;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 0.7em !important;
}
  
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;"> Deposit Collection Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>report/deposit_collection_report.php">Report</a></li>
    <li class="active">Deposit Collection Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>reports.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info" style="margin-bottom:0;">
      <div class="box-header">
        <h3 class="box-title">Deposit Collection Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>report/deposit_collection_report.php">Deposit Collection Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                echo '<li class="active">Period Date('.gw_date('d/m/Y', gw_strtotime($_GET['hs_sdate_qry'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['hs_edate_qry'])).')</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                echo '<li class="active">Period Date('.gw_date('d/m/Y', gw_strtotime($_GET['hs_sdate_qry'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['hs_sdate_qry'])).')</li>';
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">Period Date('.gw_date('d/m/Y', gw_strtotime($_GET['hs_edate_qry'])).') to ('.gw_date('d/m/Y', gw_strtotime($_GET['hs_edate_qry'])).')</li>';
              } else {
                echo '<li class="active">Period Date('.gw_date('d/m/Y').') to ('.gw_date('d/m/Y').')</li>';
              }
              
              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                // echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_sdate_qry'])).' - '.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                // echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_sdate_qry'])).'</li>';                
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                // echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                // echo '<li class="active">'.date('d-m-Y').'</li>';
                $_GET['hs_sdate_qry'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>

      <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 2){ } else { ?>
        <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" id="gj_dep_coll_rep_form" >
          <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
              <div class="row">
                  <div class="col-lg-4">
                      <div class="table-form-inp">
              <label for="srh_complex">Complex :</label>
              <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                  <option value="">All</option>
                  <option value="">Select Complex</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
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
                  <div class="col-lg-4">
                     <div class="table-form-inp">
              <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

              <label for="floorselect">Sub Division :</label>
              <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
                <option value="">All</option>
                <option value="">Select Sub Division</option>
              </select>
            </div>
                </div>
                 <div class="col-lg-4">
                    <div class="table-form-inp">
              <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

              <label for="unitselect">Unit :</label>
              <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
                <option value="">All</option>
                <option value="">Select Unit</option>
              </select>
            </div>
                </div>
                  
              </div>
            
            <div class="row" style="margin-top:15px;">
                
               
                <div class="col-lg-6">
                     <div class="table-form-inp">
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
            </div>
                </div>
                <div class="col-lg-6">
                     <div class="table-form-inp">
              <label for="hs_sdate_qry">Date :</label>
              <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" value="<?php if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){ echo $_GET['hs_sdate_qry']; } ?>" class="gj_srh_sdate form-control">
            </div>
                </div>
            </div>
            
           

            

           

           

            <div class="dash-inp-bx fars buttonrightclass">
              <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
            </div> 
          </div>
          <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>

          <input type="hidden" value="3" class="gj_pdf_input" name="pdf"/>
        </form>
      <?php } ?>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_sts_qry='';
        $hs_unt_qry='';
        $hs_phn_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $hs_pm_qry='';
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".(int)$_GET['srh_complex']."'";
        }else{
            if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                if(!empty($_SESSION['building_id'])){
                    $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                }else{
                    $hs_clx_qry = (int)$_SESSION['login_type'] == 1 ? " AND (" . get_complex_query('tbl_add_building_info') . ")" : " AND tbl_add_building_info.bldid=0"; // developers see all their complexes when none is chosen (2026-12-25)
                }
            }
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

        if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = gw_date("Y-m-d", gw_strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND a.deposit_date <='".$s_date."' AND a.deposit_date >='".$s_date."'";
        }
        
        
        $user = '';
        if(gw_num($role_qu['role_id']) == 15){
        $user = " AND a.user_id= '".$user_id."'";
        }
        
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND a.user_id= '".$role_qu['user_id']."'";    
        } 
        $result = mysql_query("SELECT a.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id where a.deposit_id IS NOT NULL".$user.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_unt_pfl_qry);
        
        ?>

      <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 1){ ?>
        <!-- <button type="button" class="btn btn-primary gj_print_c_but">Print</button> -->
      <?php } else if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 2){ ?>
        <a href="<?php echo $form_url; ?>"><button type="button" class="btn btn-primary gj_back_but">Back</button></a>

        <button type="button" class="btn btn-primary gj_print_but" >Print</button>
      <?php } else { ?>
        <button type="button" class="btn btn-primary gj_pdf_c_but" style="top:131px;">PDF</button>
        <button type="button" class="btn btn-primary gj_print_c_but" style="top:131px;">Print Preview</button>
      <?php } ?>

      <div class="gj_dep_rep_sec" id="gj_dep_rep_sec">
        <h4 class="gj_report_title text-center" style="margin-bottom:0px !important;">Deposit Collection Report</h4>
        <h5 class="gj_report_date text-left"></h5>
        
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
            <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 3){ ?>
          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
        <?php } else { ?>
          <table class="table sakotable_xvw_gj table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
        <?php } ?>
            <thead>
                <tr>
                  <th>S/No</th>
                  <th>Contract ID</th>
                  <th>Contract Status</th>
                  <th>Tenant Name</th>
                  <th>Complex</th>
                  <!-- <th>Sub Division</th> -->
                  <th>Unit No</th>
                  <th>Date</th>
                  <th>Description</th>
                  <th>Payment Method</th>
                  <th align="right">Amount</th>
                  <th>User ID</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; 
                $tot = 0;
                $dep_tots = 0;
                $dep_res_arr = [];
                ?>
                
                <?php while($row = mysql_fetch_array($result)){
                  if(gw_num($row['deposit_action']) == 1) {
                    $dep_tots = gw_num($dep_tots) + gw_num($row['depodit_amount']);
                  } else {
                    $dep_tots = gw_num($dep_tots) - gw_num($row['depodit_amount']);
                  }

                  $keyy = $row['deposit_pay_method'];
                  $dep_res_arr[$keyy][] = $row; 
                  if(isset($dep_res_arr[$keyy]['amount_val'])) {
                      if(gw_num($row['deposit_action']) == 1) {
                        $dep_res_arr[$keyy]['amount_val'] = gw_num($dep_res_arr[$keyy]['amount_val']) + gw_num($row['depodit_amount']);
                      } else {
                        $dep_res_arr[$keyy]['amount_val'] = gw_num($dep_res_arr[$keyy]['amount_val']) - gw_num($row['depodit_amount']);
                      }
                  } else {
                      if(gw_num($row['deposit_action']) == 1) {
                        $dep_res_arr[$keyy]['amount_val'] = $row['depodit_amount'];
                      } else {
                        $dep_res_arr[$keyy]['amount_val'] = -gw_num($row['depodit_amount']);
                      }
                  }

                  $role_id=$row['contract_created_user_type'];
                  $role_user=$row['contract_created_by'];

                  $role_user_name='-----';
                  if(gw_num($role_id) == 1) {
                    $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                  } else if(gw_num($role_id) == 2) {
                    $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                  } else if(gw_num($role_id) == 3) {
                    $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                  } else if(gw_num($role_id) == 4) {
                    $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                  } else if(gw_num($role_id) == 5) {
                    $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                  }

                  if($role_res = mysql_fetch_array($qry)) {
                    $role_user_name = $role_res['u_name'];
                  }

                  ?>
                    <tr>
                        <td>
                          <?php echo $i; ?>
                        </td>

                        <td>
                          <?php echo $row['contreact_ref_no']; ?>
                        </td>
                          
                        <td>
                          <?php if(gw_num($row['c_status']) == 1) {
                            echo '<p class="badge badge-pill badge-success label-success gj_inv_badge">Open</p>';
                          } if(gw_num($row['c_status']) == 2) {
                            echo '<p class="badge badge-pill badge-success label-primary gj_inv_badge">Ended</p>';
                          } if(gw_num($row['c_status']) == 3) {
                            echo '<p class="badge badge-pill badge-success label-danger gj_inv_badge">Closed</p>';
                          } ?>

                          <?php if(gw_num($row['contract_extension']) == 2) {
                            echo '<p class="badge badge-pill badge-success label-warning gj_inv_badge">Contract Terminated</p>';
                          } ?>
                        </td>

                        <td>
                          <?php echo ($row['guest_name'] ? $row['guest_name'] : '-----'); ?>
                        </td>

                        <td>
                          <?php echo $row['complex']; ?>
                        </td>

                        <!-- <td>
                          <?php echo $row['flr_no']; ?>
                        </td> -->

                        <td>
                          <?php echo $row['unit_no']; ?>
                        </td>

                        <td>
                          <?php if(isset($row['deposit_date']) && $row['deposit_date']) { 
                            echo gw_date('d-m-Y', gw_strtotime($row['deposit_date']));
                          } else {
                            echo "------";
                          } ?>
                        </td>

                        <td>
                          <?php echo $row['deposit_desc']; ?>
                        </td>

                        <td>
                          <?php echo $row['deposit_pay_method']; ?>
                        </td>

                        <td align="right"> 
                          <?php 
                            if(gw_num($row['deposit_action']) == 1) {
                              echo '+'.gw_number_format((float)$row['depodit_amount'], 2, '.', ',');
                            } else {
                              echo '-'.gw_number_format((float)$row['depodit_amount'], 2, '.', ',');
                            }
                          ?>
                           
                        </td>

                        <td><?php echo $role_user_name; ?></td>
                    </tr>

                    <?php $i = gw_num($i)+1; ?>
                <?php } ?>

                <!-- <tr>
                  <td class="text-right" colspan="9">Net Total :</td>
                  <td>$ <?php echo gw_round($tot, 2); ?></td>
                </tr> -->
            </tbody>
        </table>
        </div>

        <div class="row">
          <div class="col-md-12">
            <table class="gj_col_rep_tabl table table-bordered table-striped dt-responsive">
              <?php  if(isset($dep_res_arr) && gw_count($dep_res_arr) != 0) { ?>
                <tr>
                  <td colspan="" align="right">Total Collection for the Day</td>
                  <td align="right"></td>
                </tr>
                <?php foreach($dep_res_arr as $rsk => $rsv){  ?>
                  <tr>
                    <td colspan="" align="right"><?php echo $rsk; ?> : </td>
                    <td align="right"><b>$ <?php echo gw_number_format((float)$rsv['amount_val'], 2, '.', ','); ?></b></td>
                  </tr>
                <?php } ?>
                  <tr>
                    <td colspan="" align="right">Total Deposit : </td>
                    <td align="right"><b>$ <?php echo gw_number_format((float)$dep_tots, 2, '.', ','); ?></b></td>
                  </tr>
              <?php } ?>
            </table>          
          </div>
        </div>

        <h4 class="gj_rep_issued text-right">Report Printed By : <b><?php echo $_SESSION['objLogin']['name']; ?></b></h4>
      </div>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry || $hs_edate_qry || $hs_sdate_qry || $hs_pm_qry) { ?>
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

  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";
  var bot_msg_print = "";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_col_rep_tabl').text()) {
    // ttttt+='</br>'+$('.gj_tot_col_amt').text();
    // bot_msg=$('.gj_col_rep_tabl').text();
    bot_msg=$('.gj_col_rep_tabl').text().replaceAll(' ','');
    bot_msg_print=$('.gj_col_rep_tabl').text();
    // console.log(bot_msg_print);
  }

  if($('.gj_rep_issued').text()) {
    // ttttt+='</br>'+$('.gj_tot_bal_amt').text();
    bot_msg+=$('.gj_rep_issued').text();
    // bot_msg+='</br>'+$('.gj_rep_issued').text();
    bot_msg_print+='</br>'+$('.gj_rep_issued').text();
  }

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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_deposit_collection_report";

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
        }/*,
        {
          extend: 'print',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg_print
        }*/
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script> -->
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

<script>
  function GPDF() {
    $('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);

    var HTML_Width = $(".gj_dep_rep_sec").width();
    var HTML_Height = $(".gj_dep_rep_sec").height();
    var top_left_margin = 15;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".gj_dep_rep_sec")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_deposit_collection_report");
    });

    /*const doc = new jsPDF('l', 'mm', 'legal');

    var options = {
      pagesplit: true
    };

    doc.addHTML( $('.gj_dep_rep_sec'), options, function() {
      doc.save("<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_deposit_collection_report");
    });*/
  }

  function Print() {
    var printContents = document.getElementById('gj_dep_rep_sec').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;

    // $('.gj_pdf_input').val(3);
    // $('#gj_dep_coll_rep_form').submit();
  }
</script>

<script>
  $('body').on('click', '.gj_print_but', function(){
    $('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);
    $('.gj_pdf_c_but').hide();
    Print();
  });

  $('body').on('click', '.gj_print_c_but', function(){
    $('.gj_pdf_input').val(2);
    $('#gj_dep_coll_rep_form').submit();
  });

  $('body').on('click', '.gj_pdf_c_but', function(){
    $('.gj_pdf_input').val(1);
    $('#gj_dep_coll_rep_form').submit();
  });

  <?php if(isset($_GET['pdf']) && gw_num($_GET['pdf']) == 1){ ?>
    $('.gj_report_title').text('The BRIDGE');
    $('.gj_report_date').text(ttttt);
    $('.gj_pdf_c_but').hide();
    GPDF();
    $('.gj_pdf_input').val(3);
    $('#gj_dep_coll_rep_form').submit();
  <?php } ?>
</script>

<?php include('../footer.php'); ?>
