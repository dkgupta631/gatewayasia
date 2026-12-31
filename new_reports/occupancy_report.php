<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
      $session = $_SESSION['objLogin'];
      $user_id = $session['user_id'];
      $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
      $role_qu = mysql_fetch_array($role_query);
      
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Occupancy Report'",$link);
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

$form_url = WEB_URL . "new_reports/occupancy_report.php";
$occp_name="<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_".gw_date('dmY')."_occupancy_report.doc";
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
  <h1 style="margin-left:40px;">Occupancy Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_report.php">Report</a></li>
    <li class="active">Occupancy Report</li>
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
        <h3 class="box-title">Occupancy Report</h3>

        <div class="gj_filter_brd_crmb" >
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_report.php">Occupancy Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['srh_date'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                $_GET['srh_date'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  margin-top:10px">
            <div class="row" style="margin-top:10px">
                <div class="col-lg-3">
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
                
            </div>
         
          
          

          

         

          <!-- <div class="form-group">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
          </div> -->


          <?php include __DIR__ . '/type_filter_field.php'; ?>
          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="table-form-save-btn ouis ppp"/>
          </div> 
          <div class="row" style="margin-top:20px; clear:both;">
            <div class="col-lg-3">
              <div class="table-form-inp">
                <label for="occupancy_start_date">Expiry Date From:</label>
                <input type="date" id="occupancy_start_date" name="occupancy_start_date" class="form-control" value="<?php echo isset($_GET['occupancy_start_date']) ? gw_htmlspecialchars($_GET['occupancy_start_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
              </div>
            </div>
            <div class="col-lg-3">
              <div class="table-form-inp">
                <label for="occupancy_end_date">Expiry Date To:</label>
                <input type="date" id="occupancy_end_date" name="occupancy_end_date" class="form-control" value="<?php echo isset($_GET['occupancy_end_date']) ? gw_htmlspecialchars($_GET['occupancy_end_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
              </div>
            </div>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <div class="row" >
        <div class="col-md-12">
          <div class="gj_rev_rep_dwn_btns">
            <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

            <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

            <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a> 
          </div>
        </div>
      </div>

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_unt_pfl_qry='';
        $hs_type_qry='';

        if(isset($_GET['srh_type']) && $_GET['srh_type'] === 'sales'){
          $hs_type_qry = " AND EXISTS (SELECT 1 FROM tbl_booking_types report_booking_type WHERE report_booking_type.unit_id = tbl_add_unit.uid AND report_booking_type.booking_type IN ('sale','deal'))";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'rental'){
          $hs_type_qry = " AND EXISTS (SELECT 1 FROM tbl_booking_types report_booking_type WHERE report_booking_type.unit_id = tbl_add_unit.uid AND report_booking_type.booking_type IN ('rental','rent','rent_hotel'))";
        } elseif(isset($_GET['srh_type']) && $_GET['srh_type'] === 'hotel'){ // Hotel had no condition and showed everything (2026-12-25)
          $hs_type_qry = " AND EXISTS (SELECT 1 FROM tbl_booking_types report_booking_type WHERE report_booking_type.unit_id = tbl_add_unit.uid AND report_booking_type.booking_type IN ('hotel','rent_hotel'))";
        }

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

        /*if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$_GET['srh_date']."'";
          // $hs_date_qry=" AND tbl_contract.contract_check_out<='".$_GET['srh_date']."'";
        }*/
        
        $tot_occs = 0;
        $tot_tent = 0;
        $res_arr = [];

        $user = '';
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND tbl_add_unit.user_id= '".$role_qu['user_id']."'";    
        } 
        
        if(gw_num($role_qu['role_id']) == 15){
                $user = " AND tbl_add_unit.user_id= '".$user_id."'";
                }
                
        // $result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_contract.contract_checkin, tbl_contract.contract_check_out, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_entity_id = tbl_add_unit.uid LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id = tbl_call_checklist.call_checklist_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry);
        $result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.status <> 0".$user.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_unt_pfl_qry.$hs_type_qry);
        while($row_qry = mysql_fetch_array($result_qry)){
          $keyy = $row_qry['complex'];
          if(isset($res_arr[$keyy]['tots'])) {
            $res_arr[$keyy]['tots'] = gw_num($res_arr[$keyy]['tots']) + 1;
          } else {
            $res_arr[$keyy]['tots'] = 1;
          }

          if($row_qry['availability_status'] == "1") {
            if(isset($res_arr[$keyy]['avl'])) {
              $res_arr[$keyy]['avl'] = gw_num($res_arr[$keyy]['avl']) + 1;
            } else {
              $res_arr[$keyy]['avl'] = 1;
            }
          } else if($row_qry['availability_status'] == "2") {
            $tot_tent = gw_num($tot_tent) + 1;

            if(isset($res_arr[$keyy]['ten'])) {
              $res_arr[$keyy]['ten'] = gw_num($res_arr[$keyy]['ten']) + 1;
            } else {
              $res_arr[$keyy]['ten'] = 1;
            }
          } else if($row_qry['availability_status'] == "3") {
            if(isset($res_arr[$keyy]['ooo'])) {
              $res_arr[$keyy]['ooo'] = gw_num($res_arr[$keyy]['ooo']) + 1;
            } else {
              $res_arr[$keyy]['ooo'] = 1;
            }
          } else if($row_qry['availability_status'] == "4") {
            if(isset($res_arr[$keyy]['rerv'])) {
              $res_arr[$keyy]['rerv'] = gw_num($res_arr[$keyy]['rerv']) + 1;
            } else {
              $res_arr[$keyy]['rerv'] = 1;
            }
          } else if($row_qry['availability_status'] == "5") {
            if(isset($res_arr[$keyy]['inh'])) {
              $res_arr[$keyy]['inh'] = gw_num($res_arr[$keyy]['inh']) + 1;
            } else {
              $res_arr[$keyy]['inh'] = 1;
            }
          }

        }

        // print_r($res_arr);die();
      ?>

      <div class="gj_tot_occpan_div" id="gj_tot_occpan_div"  style="margin:0;">
        <!--<p class="gj_recrep_title"></p>-->

        <?php  
          $avl = 0; 
          $ten = 0; 
          $ooo = 0; 
          $rerv = 0; 
          $inh = 0; 
          if(isset($res_arr) && gw_count($res_arr) != 0) {
            foreach ($res_arr as $okey => $ovalue) { ?>
              <p style="margin:10px 0;" class="gj_occp_complex"><?php echo $okey; ?></p>

              <ul class="gj_occp_ul" style="margin:0;">
                <li>
                  <span class="gj_occp_time">
                    <?php  
                    if(isset($_GET['srh_date']) && $_GET['srh_date']){
                      echo gw_date('d F Y', gw_strtotime($_GET['srh_date']));
                    } else {
                      echo gw_date('d F Y');
                      // echo date('d F Y - h:i A');
                    }
                    ?>
                  </span>
                </li>

                <li>
                  <p>
                    <span>Total Units (Active)</span>
                    <span><?php if(isset($ovalue['tots']) && $ovalue['tots']){ echo $ovalue['tots']; } else { echo $ovalue['tots'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Available)</span>
                    <span><?php if(isset($ovalue['avl']) && $ovalue['avl']){ echo $ovalue['avl']; } else { echo $ovalue['avl'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Tenanted)</span>
                    <span><?php if(isset($ovalue['ten']) && $ovalue['ten']){ echo $ovalue['ten']; } else { echo $ovalue['ten'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Maintenance OOO)</span>
                    <span><?php if(isset($ovalue['ooo']) && $ovalue['ooo']){ echo $ovalue['ooo']; } else { echo $ovalue['ooo'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Reserved)</span>
                    <span><?php if(isset($ovalue['rerv']) && $ovalue['rerv']){ echo $ovalue['rerv']; } else { echo $ovalue['rerv'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Inhouse)</span>
                    <span><?php if(isset($ovalue['inh']) && $ovalue['inh']){ echo $ovalue['inh']; } else { echo $ovalue['inh'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Occupancy </span>
                    <span>
                      <?php 
                        $tot_occ = (gw_div((gw_num($ovalue['ten']) + gw_num($ovalue['inh'])) , (gw_num($ovalue['tots']) - gw_num($ovalue['ooo'])))) * 100;
                        echo gw_number_format((float)$tot_occ, 2, '.', '') .'% Occupancy'; 
                      ?>                        
                    </span>
                  </p>
                </li>
              </ul>
            <?php }
          }
        ?>
      </div>

      <?php
        $occupancy_date_qry = '';
        $occupancy_start_date = isset($_GET['occupancy_start_date']) ? $_GET['occupancy_start_date'] : '';
        $occupancy_end_date = isset($_GET['occupancy_end_date']) ? $_GET['occupancy_end_date'] : '';
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $occupancy_start_date)) {
          $occupancy_date_qry .= " AND DATE(tbl_contract.contract_check_out) >= '" . mysql_real_escape_string($occupancy_start_date, $link) . "'";
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $occupancy_end_date)) {
          $occupancy_date_qry .= " AND DATE(tbl_contract.contract_check_out) <= '" . mysql_real_escape_string($occupancy_end_date, $link) . "'";
        }

        $occupancy_user_qry = '';
        if (gw_num($role_qu['role_id']) == 15) {
          $occupancy_user_qry = " AND tbl_call_checklist.user_id = '" . (int)$user_id . "'";
        } elseif (gw_num($role_qu['asigned_role_id']) == 15) {
          $occupancy_user_qry = " AND tbl_call_checklist.user_id = '" . (int)$role_qu['user_id'] . "'";
        }

        $occupancy_result = mysql_query("SELECT tbl_contract.contract_id AS occupancy_contract_id, tbl_contract.contreact_ref_no, tbl_contract.contract_check_out,
          tbl_add_building_info.name AS occupancy_complex, tbl_add_floor.floor_no AS occupancy_floor,
          tbl_add_unit.unit_no AS occupancy_unit, tbl_contract.no_adult, tbl_contract.no_child, tbl_contract.no_pets,
          contract_dependencies.depen_name, contract_dependencies.depen_relation, contract_dependencies.depen_gender,
          contract_dependencies.depen_visitor_type, contract_dependencies.depen_passport_expiry_date,
          contract_dependencies.depen_visa_expiry_date, contract_dependencies.depen_laundry_service
          FROM tbl_contract
          INNER JOIN contract_dependencies ON contract_dependencies.contract_id = tbl_contract.contract_id
          LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id
          LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id
          LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id
          LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id
          LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id
          LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id
          WHERE tbl_contract.contract_id IS NOT NULL" . $occupancy_user_qry . $occupancy_date_qry . "
          ORDER BY tbl_contract.contract_check_out ASC, tbl_contract.contract_id ASC, contract_dependencies.depen_id ASC", $link);
      ?>

      <div class="box box-info" style="margin-top:25px;">
        <div class="box-header">
          <h3 class="box-title">Occupancy List</h3>
        </div>
        <div class="box-body">
          <table class="table occupancy-list-table table-bordered table-striped dt-responsive">
            <thead>
              <tr>
                <th>Sl. No.</th>
                <th>Contract No.</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Expiry Date</th>
                <th>Name</th>
                <th>Relation</th>
                <th>Gender</th>
                <th>Adult</th>
                <th>Children</th>
                <th>Pets</th>
              </tr>
            </thead>
            <tbody>
              <?php $occupancy_serial = 1; while ($occupancy_row = mysql_fetch_array($occupancy_result)) {
                // Keep the contract-number format identical to contract/contract_list.php.
                $occupancy_contract_no = gw_trim((string)$occupancy_row['contreact_ref_no']);
                if ($occupancy_contract_no === '') {
                  $occupancy_contract_no = 'CON/' . gw_date('Y') . '/' . str_pad((int)$occupancy_row['occupancy_contract_id'], 3, '0', STR_PAD_LEFT);
                }
              ?>
                <tr>
                  <td><?php echo $occupancy_serial++; ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_contract_no, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_row['occupancy_complex'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_row['occupancy_floor'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_row['occupancy_unit'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo !empty($occupancy_row['contract_check_out']) ? gw_date('d-m-Y', gw_strtotime($occupancy_row['contract_check_out'])) : ''; ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_row['depen_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_row['depen_relation'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo gw_htmlspecialchars($occupancy_row['depen_gender'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo (int)$occupancy_row['no_adult']; ?></td>
                  <td><?php echo (int)$occupancy_row['no_child']; ?></td>
                  <td><?php echo (int)$occupancy_row['no_pets']; ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="box box-info" style="margin-top:25px;">
        <div class="box-header"><h3 class="box-title">Foreigner Report</h3></div>
        <div class="box-body">
          <table class="table foreigner-report-table table-bordered table-striped dt-responsive">
            <thead><tr>
              <th>Sl. No.</th><th>Contract No.</th><th>Complex</th><th>Sub Division</th><th>Unit</th>
              <th>Name</th><th>Nationality</th><th>Passport Expiry Date</th><th>Visa Expiry Date</th><th>Laundry Service</th>
            </tr></thead>
            <tbody>
              <?php
              $foreigner_result = mysql_query("SELECT tbl_contract.contract_id, tbl_contract.contreact_ref_no,
                tbl_add_building_info.name AS complex, tbl_add_floor.floor_no, tbl_add_unit.unit_no,
                contract_dependencies.depen_name, country.name AS nationality, contract_dependencies.depen_passport_expiry_date,
                contract_dependencies.depen_visa_expiry_date, contract_dependencies.depen_laundry_service
                FROM contract_dependencies
                INNER JOIN tbl_contract ON tbl_contract.contract_id = contract_dependencies.contract_id
                LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id
                LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id
                LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id
                LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id
                LEFT JOIN country ON country.id = contract_dependencies.depen_nationality
                LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id
                LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id
                WHERE contract_dependencies.depen_visitor_type = 'foreigner'" . $occupancy_user_qry . $occupancy_date_qry . " ORDER BY tbl_contract.contract_check_out ASC, contract_dependencies.depen_id ASC", $link);
              $foreigner_serial = 1; while ($foreigner_row = mysql_fetch_array($foreigner_result)) { ?>
                <tr><td><?php echo $foreigner_serial++; ?></td><td><?php echo gw_htmlspecialchars($foreigner_row['contreact_ref_no'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo gw_htmlspecialchars($foreigner_row['complex'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo gw_htmlspecialchars($foreigner_row['floor_no'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo gw_htmlspecialchars($foreigner_row['unit_no'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo gw_htmlspecialchars($foreigner_row['depen_name'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo gw_htmlspecialchars($foreigner_row['nationality'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo $foreigner_row['depen_passport_expiry_date'] ? gw_date('d-m-Y', gw_strtotime($foreigner_row['depen_passport_expiry_date'])) : '-'; ?></td><td><?php echo $foreigner_row['depen_visa_expiry_date'] ? gw_date('d-m-Y', gw_strtotime($foreigner_row['depen_visa_expiry_date'])) : '-'; ?></td><td><?php echo $foreigner_row['depen_laundry_service'] === 'yes' ? 'Yes' : 'No'; ?></td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- <h4 class="gj_tot_tent text-right">Total Units Tenanted : <b> <?php echo gw_round($tot_tent, 2); ?></b></h4> -->

      <!-- <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Type</th>
                <th>Renter</th>
                <th>Status</th>
                <th>Expiry Date</th>
                <th>Expiry Duration Left</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
              $result = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_contract.contract_checkin, tbl_contract.contract_check_out, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_entity_id = tbl_add_unit.uid LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id = tbl_call_checklist.call_checklist_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_type_qry);

              ?>
              <?php while($row = mysql_fetch_array($result)){ ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['unit_booking_type']; ?></td>
                      <td><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                      <td>
                        <?php 
                          if($row['availability_status'] == "1") {
                            echo '<span class="gj_usr_as_label label label-success">Available</span>';
                          } else if($row['availability_status'] == "2") {
                            echo '<span class="gj_usr_as_label label label-primary">Tenanted</span>';
                            if((isset($row['contract_checkin']) && $row['contract_checkin']) && isset($row['contract_check_out']) && $row['contract_check_out']) {
                              echo "<p>Contract Date: ". gw_date('d-m-Y', gw_strtotime($row['contract_checkin']))." - ". gw_date('d-m-Y', gw_strtotime($row['contract_check_out']))."</p>";
                            }
                          } else if($row['availability_status'] == "3") {
                            echo '<span class="gj_usr_as_label label label-danger">OOO-</span>'; 
                          } else if($row['availability_status'] == "4") {
                            echo '<span class="gj_usr_as_label label label-danger">Reserved</span>';
                          } else if($row['availability_status'] == "5") {
                            echo '<span class="gj_usr_as_label label label-danger">In House</span>';
                          }
                        ?>                              
                      </td>

                      <td>
                        <?php
                          if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                            echo gw_date('d F Y', gw_strtotime($row['contract_check_out']));
                          }  else {
                            echo "-----";
                          } 
                        ?>
                      </td>

                      <td>
                        <?php  
                          $now = time();
                          if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                            $exp = gw_strtotime($row['contract_check_out']);
                            $datediff = gw_num($exp) - gw_num($now);
                            $dde = gw_round(gw_div($datediff , (60 * 60 * 24)));
                            if(gw_num($dde) > 0) {
                              echo $dde."Day(s)";
                            } else {
                              echo "-----";
                            }
                          }  else {
                            echo "-----";
                          } 
                        ?>
                      </td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>
          </tbody>
      </table> -->
      <?php if($hs_date_qry || $hs_clx_qry || $hs_flr_qry || $hs_unt_qry) { ?>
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

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_occpan_div').text()) {
    // ttttt+='</br>'+$('.gj_tot_occpan_div').text();
    bot_msg=$('.gj_tot_occpan_div').text();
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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_occupancy_report";

  $('.occupancy-list-table').DataTable({
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          filename: filename + '_list',
          title: <?php echo json_encode('Occupancy List' . ($occupancy_start_date || $occupancy_end_date ? ' (' . $occupancy_start_date . ' to ' . $occupancy_end_date . ')' : '')); ?>
        }
      ],
      aaSorting: [],
      select: true
  });

  $('.foreigner-report-table').DataTable({
      dom: 'Bfrtip',
      buttons: [{
        extend: 'excel',
        filename: filename + '_foreigner_list',
        title: 'Foreigner Report'
      }],
      aaSorting: [],
      select: true
  });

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

  $('body').on('click', '.gj_recrep_doc', function(event){
    exportHTML();
  });

  function exportHTML(){
    $('.gj_recrep_title').text(ttttt);
     var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
          "xmlns:w='urn:schemas-microsoft-com:office:word' "+
          "xmlns='http://www.w3.org/TR/REC-html40'>"+
          "<head><meta charset='utf-8'><title>Contract</title></head><body>";
     var footer = "</body></html>";
     var sourceHTML = header+document.getElementById("gj_tot_occpan_div").innerHTML+footer;
     
     var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
     var fileDownload = document.createElement("a");
     document.body.appendChild(fileDownload);
     fileDownload.href = source;
     fileDownload.download = '<?php echo $occp_name; ?>';
     fileDownload.click();
     document.body.removeChild(fileDownload);
     $('.gj_recrep_title').text('');
  }
</script>

<?php include('../footer.php'); ?>
