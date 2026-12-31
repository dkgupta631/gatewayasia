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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Expiry Report'",$link);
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

$form_url = WEB_URL . "new_reports/contract_expiry_report.php";

$sr = 0;
$addinfo = 'none';
$msg = '';

if(isset($_POST['call_chk_id']) && gw_count($_POST['call_chk_id']) != 0) {
  foreach ($_POST['call_chk_id'] as $key => $value) {
    $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$value'",$link);
    $rowcheck = mysql_fetch_array($resulting);
    if($rowcheck) {
      $subject="Reminder";
      $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
      $headers.= "MIME-Version: 1.0\r\n";
      $logo = WEB_URL."img/286-x-98.png";

      $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
          <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
          <div style="padding: 20px;background-color: #000;color: white;">
              <h2 style="color: white;margin-top: 0px;">Remind for Contract Period End</h2>

              <p>Your Contract Period End soon. Please Check your Contract or Contact Owner. </p>
              <p></p>
              <p>Thanks & Regards,</p>
              <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
          </div>
      </div>';

      if(isset($rowcheck['checklist__email']) && $rowcheck['checklist__email']) {
        if(mail($rowcheck['checklist__email'],$subject,$txt,$headers)) { 
          $sr = 1;
        }
      }
    }
  }
  
  if(gw_num($sr) == 0) {
    $addinfo = 'block';
    $msg = 'Remind successfully';
  }
}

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
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}

.dash-inp-bx input{
    border-radius: unset !important;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #222;
}
.dash-inp-bx span{
    background:#ff !important;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
}

  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
  .gj_str_ins_para{
      color:#ccc !important;
      
  }
  .dwnld-btn{
      padding:7px 20px;
      border-radius:10px;
      color:blue;
      background:#fff;
      text-decoration:none;
  }
  div.dt-buttons {
    position: relative;
    float: left;
    /*margin: 20px 0;*/
    margin-top:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    /*margin: 10px 0;*/
    margin-bottom:10px;
}

  .dataTables_wrapper .dataTables_paginate .paginate_button.current{
      background:transparent;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 0.7em;
}
    </style>

<section class="content-header">
  <h1 style="margin-left:40px;">Contract Expiry Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/contract_expiry_report.php">Report</a></li>
    <li class="active">Contract Expiry Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>report/report.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content  dt-none">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $msg; ?></h4>
       </div>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Contract Expiry Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><?php echo gw_htmlspecialchars(gateway_report_company_name(),ENT_QUOTES,'UTF-8'); ?></a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/contract_expiry_report.php">Contract Expiry Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow_se['bldid'])){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.gw_date('d-m-Y', gw_strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.gw_date('d-m-Y').'</li>';
                $_GET['hs_edate_qry'] = gw_date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" >
          
        <div class="box-body bdr-0 input-main ">
     
          <div class="row">
              <div class="col-lg-3">
                       <div class="dash-inp-bx">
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
                    <div class="dash-inp-bx">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>
              </div>
              <div class="col-lg-3">
                    <div class="dash-inp-bx">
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
              <div class="col-lg-3">
                    <div class="dash-inp-bx">
            <label for="hs_edate_qry">Period To Date :</label>
            <input type="date" name="hs_edate_qry" id="hs_edate_qry" value="<?php if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){ echo $_GET['hs_edate_qry']; } ?>" class="gj_srh_edate form-control">
          </div>
              </div>
              
          </div>
        

          <!-- <div class="form-group">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <div class="form-group">
            <label for="hs_sdate_qry">Period From Date :</label>
            <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" class="gj_srh_sdate form-control">
          </div> -->

        

        


          <div class="dash-inp-bx fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="sub-btn ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->
    <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
      
    <?php  
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_unt_pfl_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';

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

        /*if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = date("Y-m-d", strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_checkin='".$s_date."'";
        } */

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
          $e_date = gw_date("Y-m-d", gw_strtotime($_GET['hs_edate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_check_out <='".$e_date."'";
        } 

        /*if((isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']) && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){          
        } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){

        } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){

        }*/
        
        $user = '';
        if(gw_num($role_qu['role_id']) == 15){
        $user = " AND tbl_call_checklist.user_id= '".$user_id."'";
        }
                
        if(gw_num($role_qu['asigned_role_id']) == 15){
        $user = " AND tbl_call_checklist.user_id= '".$role_qu['user_id']."'";
        }
        $result = mysql_query("SELECT tbl_contract.*, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email, tbl_call_checklist.call_checklist_id as call_chk_id, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL".$user.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry.$hs_unt_pfl_qry." Order By tbl_contract.contract_check_out ASC");
        
        ?>

        
    </form>
  </div>
  <div class="col-md-12">
      <div style="padding:5px 25px;" class="input-main">
            <button type="submit" class="gj_remind_but btn btn-success mg-top15">Send Reminder</button>
        <table class="table sakotable_x_gj table-bordered bdr-table dt-responsive">
            <thead>
                <tr>
                  <th>#</th>
                  <th>Sl.No</th>
                  <th>Contract No</th>
                  <th>Complex</th>
                  <th>Sub Division</th>
                  <th>Unit</th>
                  <!-- <th>Developer Name</th> -->
                  <th>Customer Name</th>
                  <th>Customer Contact No</th>
                  <th>Customer Email</th>
                  <th>Period To Date</th>
                  <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php while($row = mysql_fetch_array($result)){ 
                   // die(json_encode($row));
                  $now = gw_date('Y-m-d');
                  $now_7 = gw_date('Y-m-d',gw_strtotime('-7 days',gw_strtotime($row['contract_check_out'])));
                  $con_exp_date = gw_date('Y-m-d',gw_strtotime($row['contract_check_out']));
                  ?>
                    <tr>
                        <td><input type="checkbox" name="call_chk_id" value="<?php echo $row['call_chk_id']; ?>" class="gj_call_chk_id"></td>
                        <td><?php echo $i; ?></td>
                        <td>
                          <?php  
                            if(gw_rel($now , '>=',  $row['contract_check_out'])) {
                              echo '<span class="gj_exp_date d_flex w_100 mg-top15" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                              echo '<span class="badge badge-pill badge-warning label-warning d_flex w_100 mg-top15">Expired</span>';
                            } else {
                              echo '<span class="gj_nexp_date d_flex w_100 mg-top15">'.$row['contreact_ref_no'].'</span>';
                            }
                          ?>

                          <?php if(gw_num($row['contract_extension']) == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge d_flex w_100 mg-top15">Contract Terminated</span>';} ?>
                        </td>

                        <td><?php echo $row['complex']; ?></td>
                        <td><?php echo $row['flr_no']; ?></td>
                        <td><?php echo $row['unit_no']; ?></td>
                        <!-- <td><?php echo $row['o_name']; ?></td> -->
                        <td><?php echo $row['checklist_name']; ?></td>
                        <td><?php echo $row['checklist_contact_no']; ?></td>
                        <td><?php echo $row['checklist__email']; ?></td>
                        <td><?php echo gw_date('d-m-Y', gw_strtotime($row['contract_check_out'])); ?></td>
                        <td style="padding:15px !important;">
                          <?php  
                            if($row['c_status']=='1'){
                               echo '<span class="label label-success d_flex w_100">Open</span>';
                            }elseif($row['c_status']=='2'){ 
                               echo '<span class="label label-warning d_flex w_100">Ended</span>';
                            }elseif($row['c_status']=='3'){ 
                              echo '<span class="label label-danger d_flex w_100">Closed</span>';
                            }
                          ?>
                        </td>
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

  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo gw_date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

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
  var filename = "<?php echo preg_replace('/[^A-Za-z0-9_-]+/', '_', gateway_report_company_name()); ?>_"+n_date+"_contract_expiry_report";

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
