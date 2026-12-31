<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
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
?>
<?php
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_unit_list.php');
$delinfo = 'none';
$addinfo = 'none';
$srh_complex = '';
$srh_section = '';
$srh_unit_status = '';
$msg = "";
if(isset($_GET['duid']) && $_GET['duid'] != '' && gw_num($_GET['duid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $unit_del_qry = mysql_query("SELECT * FROM tbl_checklist_history where history_unit= '" . (int)$_GET['duid'] . "'",$link);
  if($unit_del_row = mysql_fetch_array($unit_del_qry)){
    $_data['delete_text'] = "This Unit Assign to another Deal, so Can't delete";
    $_data['delete_unit_information'] = "";
    $delinfo = 'block';    
  } else {
    $sqlx= "DELETE FROM `tbl_add_unit` WHERE uid = ".$_GET['duid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';    
  }
}

if(isset($_GET['m']) && $_GET['m'] == 'na'){
  $addinfo = 'block';
  $msg = "You have reached for maximum unit creation, If need more unit create please contact us support team!";
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['add_unit_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_unit_successfully'];
}

if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
  $srh_complex = (int)$_GET['srh_complex'];
}else{
    if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
        if(!empty($_SESSION['building_id'])){
            $srh_complex = $_SESSION['building_id'];
        }else{
            $srh_complex = $_SESSION['building_id'];
        }
    }
}

if(isset($_GET['srh_section']) && $_GET['srh_section']){
  $srh_section = (int)$_GET['srh_section'];
}

if(isset($_GET['srh_unit_status']) && gw_in_array((string)$_GET['srh_unit_status'], array('1','2','Ina'), true)){
  $srh_unit_status = (string)$_GET['srh_unit_status'];
}

$form_url = WEB_URL . "unit/unitlist.php";
?>
<!-- Content Header (Page header) -->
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
    color: #fff;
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
    /*margin: 30px 0;*/
    margin-bottom:10px;
}
.dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
}

.dt-none .dataTables_info{
   color:#222 !important;
}
.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}
.dt-none .dataTables_paginate .paginate_button{
 border:1px solid #ccc !important;
 padding:0 !important;
 margin-right:13px;
}
.dt-none .pagination li a{
background: transparent !important;
 color:#222 !important;
 border-color: #2222226b !important;
}
.dt-none .dataTables_wrapper{
    overflow: unset !important;
    overflow-x: unset !important;
}
@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
    </style>

<section class="content-header" style="margin:0;">
  <h1 style="margin-left:30px;"><?php echo $_data['unit_list_title'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['unit_list_title'];?></li>
  </ol>
  <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="

        javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>unit/addunit.php" data-original-title="<?php echo $_data['add_unit'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> 
      </div>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">
      <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?>!</h4>
          <?php echo $_data['delete_unit_information'];?>
      </div>
      <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i><?php echo $_data['success'];?> !</h4>
        <?php echo $msg; ?> 
      </div>
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"><?php echo $_data['unit_list_title'];?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body bdr-0">
          <div class="gj_filt_unit input-main margin-top-50" style="position:static;">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" style="display:flex; justify-content:flex-start; align-items:center; gap:10px; flex-wrap:wrap;">
              <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:20%;">
                  <option value="">Select Complex</option>
                    <?php
                    
                       $complex_filter_ids = extract_building_ids_from_property_codes(extract_property_codes_from_session());
                       if (!empty($complex_filter_ids) && (int)$_SESSION['login_type'] === 1) {
                         $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where bldid IN (" . gw_implode(',', $complex_filter_ids) . ") order by name asc");
                       } else {
                         $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                       }
               //     $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                      while($buildrow = mysql_fetch_array($buildings)){ ?>
                      <option value="<?= $buildrow['bldid'] ?>"<?php echo (int)$srh_complex === (int)$buildrow['bldid'] ? ' selected' : ''; ?>><?= $buildrow['name'] ?></option>
                    <?php
                      }
                      ?>
              </select>

              <select id="floorselect" name="srh_section" class="srh_section" style="width:20%;">
                <?php if ($srh_complex) { require_once __DIR__ . '/building_subdivision_options.php'; echo gateway_building_subdivision_options($srh_complex, $srh_section, $link); } else { ?><option value="">Select Section</option><?php } ?>
              </select>

              <select id="unit_status" name="srh_unit_status" class="srh_unit_status" style="width:20%;">
                <option value="">Select Unit Status</option>
                <option value="1"<?php echo $srh_unit_status === '1' ? ' selected' : ''; ?>>Active</option>
                <option value="Ina"<?php echo $srh_unit_status === 'Ina' ? ' selected' : ''; ?>>Inactive</option>
                <option value="2"<?php echo $srh_unit_status === '2' ? ' selected' : ''; ?>>OOO</option>
              </select>
              <?php $unit_booking_type = isset($_GET['unit_booking_type']) && gw_in_array($_GET['unit_booking_type'], array('rent', 'sale'), true) ? $_GET['unit_booking_type'] : ''; ?>
              <select id="unit_booking_type" name="unit_booking_type" class="unit_booking_type" style="width:20%;">
                <option value="">Select Booking Type</option>
                <option value="rent" <?php echo $unit_booking_type === 'rent' ? 'selected' : ''; ?>>Rent</option>
                <option value="sale" <?php echo $unit_booking_type === 'sale' ? 'selected' : ''; ?>>Sale</option>
              </select>
              <?php
              $biller_type_filter = isset($_GET['biller_type']) && gw_in_array($_GET['biller_type'], array('rent', 'owner'), true) ? $_GET['biller_type'] : '';
              $biller_profile_filter = isset($_GET['biller_profile_id']) ? (int)$_GET['biller_profile_id'] : 0;
              $biller_profile_user_condition = ((int)$_SESSION['login_type'] === 5) ? '' : " AND user_id = " . (int)$user_id;
              $renter_profiles = mysql_query("SELECT biller_profile_id, company_name FROM biller_profiles WHERE party_type = 'Tenant'" . $biller_profile_user_condition . " ORDER BY company_name ASC, biller_profile_id ASC", $link);
              $owner_profiles = mysql_query("SELECT biller_profile_id, company_name FROM biller_profiles WHERE party_type = 'Owner'" . $biller_profile_user_condition . " ORDER BY company_name ASC, biller_profile_id ASC", $link);
              ?>
              <div class="unit-biller-filter" style="display:flex; align-items:center; gap:8px;">
                <span>Filter by Biller Type:</span>
                <label><input type="radio" name="biller_type" value="rent" <?php echo $biller_type_filter === 'rent' ? 'checked' : ''; ?>> Rent</label>
                <label><input type="radio" name="biller_type" value="owner" <?php echo $biller_type_filter === 'owner' ? 'checked' : ''; ?>> Owner</label>
              </div>
              <select id="renter_profile_filter" name="biller_profile_id" class="unit-biller-profile" style="width:20%; display:<?php echo $biller_type_filter === 'rent' ? 'block' : 'none'; ?>;" <?php echo $biller_type_filter === 'rent' ? '' : 'disabled'; ?>>
                <option value="">Filter by Renter Profile</option>
                <?php while ($renter_profile = mysql_fetch_array($renter_profiles)) { ?>
                  <option value="<?php echo (int)$renter_profile['biller_profile_id']; ?>" <?php echo $biller_profile_filter === (int)$renter_profile['biller_profile_id'] ? 'selected' : ''; ?>><?php echo $renter_profile['company_name']; ?></option>
                <?php } ?>
              </select>
              <select id="owner_profile_filter" name="biller_profile_id" class="unit-biller-profile" style="width:20%; display:<?php echo $biller_type_filter === 'owner' ? 'block' : 'none'; ?>;" <?php echo $biller_type_filter === 'owner' ? '' : 'disabled'; ?>>
                <option value="">Filter by Owner Profile</option>
                <?php while ($owner_profile = mysql_fetch_array($owner_profiles)) { ?>
                  <option value="<?php echo (int)$owner_profile['biller_profile_id']; ?>" <?php echo $biller_profile_filter === (int)$owner_profile['biller_profile_id'] ? 'selected' : ''; ?>><?php echo $owner_profile['company_name']; ?></option>
                <?php } ?>
              </select>

              <button type="submit" class="table-form-reset-btn gj_srh_unit_but">Submit</button>
            </form>
          </div>

         <div class="box-body bdr-0 input-main bdr-table dt-none  " >
              <div class="gw-asof" style="display:none">
                <div class="gw-asof-left">
                  <span class="gw-asof-icon"><i class="fa fa-clock-o"></i></span>
                  <div>
                    <div class="gw-asof-title">As of Now</div>
                    <div class="gw-asof-sub">Current rental &amp; sales status of units</div>
                  </div>
                </div>
                <div class="gw-asof-right">
                  <span class="gw-asof-live"><span class="gw-asof-dot"></span>Live</span>
                  <span class="gw-asof-when"><i class="fa fa-calendar"></i> <span class="gw-asof-date"></span></span>
                  <span class="gw-asof-when"><i class="fa fa-clock-o"></i> <span class="gw-asof-time"></span></span>
                </div>
              </div>
              <style>
              .gw-asof{clear:both;display:flex;align-items:center;justify-content:space-between;gap:12px 20px;flex-wrap:wrap;width:100%;box-sizing:border-box;margin:6px 0 14px;padding:14px 18px;border-radius:10px;background:linear-gradient(90deg,#1e2a4a 0%,#2f4475 100%);color:#fff;box-shadow:0 4px 14px rgba(30,42,74,.18)}
              .gw-asof-left{display:flex;align-items:center;gap:12px;min-width:0}
              .gw-asof-icon{flex:0 0 40px;width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;font-size:19px;color:#fff}
              .gw-asof-title{font-size:18px;font-weight:700;letter-spacing:.3px;line-height:1.2;color:#fff}
              .gw-asof-sub{font-size:12.5px;color:rgba(255,255,255,.75);margin-top:2px}
              .gw-asof-right{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
              .gw-asof-live{display:inline-flex;align-items:center;gap:6px;padding:5px 11px;border-radius:20px;background:rgba(34,197,94,.18);color:#bbf7d0;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
              .gw-asof-dot{width:8px;height:8px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 0 rgba(34,197,94,.7);animation:gwAsofPulse 1.8s infinite}
              @keyframes gwAsofPulse{0%{box-shadow:0 0 0 0 rgba(34,197,94,.7)}70%{box-shadow:0 0 0 8px rgba(34,197,94,0)}100%{box-shadow:0 0 0 0 rgba(34,197,94,0)}}
              .gw-asof-when{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:20px;background:rgba(255,255,255,.12);font-size:13px;font-weight:600;white-space:nowrap;color:#fff}
              .gw-asof-when .fa{opacity:.8}
              @media (max-width:767px){.gw-asof{padding:12px 14px}.gw-asof-title{font-size:16px}.gw-asof-sub{font-size:11.5px}.gw-asof-right{width:100%;gap:6px;flex-wrap:nowrap}.gw-asof-live,.gw-asof-when{font-size:11px;padding:4px 8px}.gw-asof-when .fa{display:none}}
              </style>
              <script>
              (function(){
                var M=["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],D=["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
                function pad(n){return (n<10?"0":"")+n;}
                function tick(a){var d=gwNow(),h=d.getHours(),ap=h>=12?"PM":"AM";h=h%12||12;
                  a.querySelector(".gw-asof-date").textContent=D[d.getDay()]+", "+pad(d.getDate())+" "+M[d.getMonth()]+" "+d.getFullYear();
                  a.querySelector(".gw-asof-time").textContent=pad(h)+":"+pad(d.getMinutes())+":"+pad(d.getSeconds())+" "+ap;}
                function place(tries){var a=document.querySelector(".gw-asof");if(!a)return;
                  var t=document.querySelector(".dt-none .dataTables_wrapper > table, .dt-none .dataTables_wrapper .dataTables_scroll");
                  if(t){t.parentNode.insertBefore(a,t);}else if(tries<40){return setTimeout(function(){place(tries+1);},150);}
                  a.style.display="";tick(a);setInterval(function(){tick(a);},1000);}
                if(document.readyState==="complete")place(0);else window.addEventListener("load",function(){place(0);});
              })();
              </script>
              <table class="table sakotable table-bordered table-striped " style="border:0 !important;border:1px solid #cccccc2e !important;">
            <thead>
              <tr>
                <th>Unit Details</th>
                <!--<th>Status</th>-->
                <th>Rental Status</th>
                <th>Sales Status</th>
                <th><?php echo $_data['action_text'];?></th>
              </tr>
            </thead>
            <tbody>
              <?php
              $branchids=$_SESSION['objLogin']['branch_id'];
              $usercondition ='';
              if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){

                $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
              } 
                if(gw_num($branchids)==0)
                {
                  $usercondition='';
                 }
              
               $unit_status_qry = '';
               if($srh_unit_status == "Ina") {
                $unit_status_qry = " AND u.status=0";
               } else if($srh_unit_status) {
                $unit_status_qry = " AND u.status=".$srh_unit_status;
               }

               $srh_qry = '';
               if($srh_complex) {
                $srh_qry = " AND u.building_id='".$srh_complex."'";
               } 
               
               $srh_qryNew='';
                  $complex_filter_ids = extract_building_ids_from_property_codes(extract_property_codes_from_session());
                  if (!empty($complex_filter_ids) && (int)$_SESSION['login_type'] === 1) {
                      $srh_qryNew = " AND u.building_id IN (" . gw_implode(',', $complex_filter_ids) . ")";
                  }

               if($srh_section) {
                $idgetcondition = " AND u.building_floor_id=".$srh_section."";
               } else {
                if(isset($_GET['id'])) {
                  $idgetcondition = " AND u.building_floor_id=".$_GET['id']."";
                 }else{
                    $idgetcondition = "";

                 }
               }

              
$booking_type_condition = '';
if ($unit_booking_type !== '') {
    $booking_type_condition = " AND EXISTS (
        SELECT 1
        FROM tbl_booking_types AS t
        WHERE t.unit_id = u.uid
          AND LOWER(t.booking_type) = '" . mysql_real_escape_string(strtolower($unit_booking_type)) . "'
    )";
}

$biller_type_condition = '';
$biller_profile_condition = '';
if ($biller_type_filter === 'rent') {
    $biller_type_condition = " AND bp.party_type = 'Tenant'";
} elseif ($biller_type_filter === 'owner') {
    // Owner billers live in u.owner_biller_profile_id (2026-12-25); bp joins the rental biller.
    $biller_type_condition = " AND EXISTS (SELECT 1 FROM biller_profiles owner_bp WHERE owner_bp.biller_profile_id = u.owner_biller_profile_id AND owner_bp.party_type = 'Owner')";
}
if ($biller_type_filter !== '' && gw_num($biller_profile_filter) > 0) {
    $biller_profile_condition = $biller_type_filter === 'owner'
        ? " AND u.owner_biller_profile_id = " . (int)$biller_profile_filter
        : " AND u.biller_profile_id = " . (int)$biller_profile_filter;
}

$result = mysql_query("
    SELECT 
        b.name,
        g.floor_no,
        u.unit_no,
        u.uid,
        gd,
        sd,
        at,
        lt,
        u.sale_status,
        u.sales_price,
        u.rental_price,
        u.unit_sale_price,
        u.rra,
        u.rent_status,
        u.unit_owner_id,
        u.building_floor_id,
        u.status as unitstatus,
        u.availability_status as availability_status,
        GROUP_CONCAT(t.booking_type) as booking_types,
        (SELECT COUNT(*)
           FROM tbl_contract c_deal
           LEFT JOIN tbl_checklist_history h_deal ON h_deal.checlist_his_id = c_deal.contract_booking_id
          WHERE c_deal.contract_entity_id = u.uid
            AND c_deal.contract_type = 'deal'
            AND h_deal.history_type = 'deal') AS deal_contract_count,
        (SELECT COUNT(*)
           FROM tbl_contract c_rent
           LEFT JOIN tbl_checklist_history h_rent ON h_rent.checlist_his_id = c_rent.contract_booking_id
          WHERE c_rent.contract_entity_id = u.uid
            AND c_rent.contract_type IN ('rental','rent')
            AND h_rent.history_type IN ('rental','rent')) AS rental_contract_count,
        (SELECT COUNT(*)
           FROM tbl_contract c_active_rent
          WHERE c_active_rent.contract_entity_id = u.uid
            AND c_active_rent.contract_type IN ('rental','rent')
            AND c_active_rent.c_status = 1
            AND c_active_rent.contract_checkin <= CURDATE()
            AND c_active_rent.contract_check_out >= CURDATE()) AS active_rental_contract_count,
        (SELECT c_active_deal.contreact_ref_no
           FROM tbl_contract c_active_deal
          WHERE c_active_deal.contract_entity_id = u.uid
            AND c_active_deal.contract_type = 'deal'
            AND c_active_deal.c_status = 1
            AND c_active_deal.contreact_ref_no IS NOT NULL
            AND c_active_deal.contreact_ref_no <> ''
            AND EXISTS (
              SELECT 1
                FROM tbl_checklist_history h_active_deal
               WHERE h_active_deal.checlist_his_id = c_active_deal.contract_booking_id
                 AND h_active_deal.history_type = 'deal'
            )
          ORDER BY c_active_deal.contract_checkin DESC, c_active_deal.contract_created_date DESC, c_active_deal.contract_id DESC
          LIMIT 1) AS active_deal_contract_number,
        (SELECT c_active_deal.contract_id
           FROM tbl_contract c_active_deal
          WHERE c_active_deal.contract_entity_id = u.uid
            AND c_active_deal.contract_type = 'deal'
            AND c_active_deal.c_status = 1
            AND c_active_deal.contreact_ref_no IS NOT NULL
            AND c_active_deal.contreact_ref_no <> ''
            AND EXISTS (
              SELECT 1
                FROM tbl_checklist_history h_active_deal
               WHERE h_active_deal.checlist_his_id = c_active_deal.contract_booking_id
                 AND h_active_deal.history_type = 'deal'
            )
          ORDER BY c_active_deal.contract_checkin DESC, c_active_deal.contract_created_date DESC, c_active_deal.contract_id DESC
          LIMIT 1) AS active_deal_contract_id,
        (SELECT c_active_deal.contract_booking_id
           FROM tbl_contract c_active_deal
          WHERE c_active_deal.contract_entity_id = u.uid
            AND c_active_deal.contract_type = 'deal'
            AND c_active_deal.c_status = 1
            AND c_active_deal.contreact_ref_no IS NOT NULL
            AND c_active_deal.contreact_ref_no <> ''
            AND EXISTS (
              SELECT 1
                FROM tbl_checklist_history h_active_deal
               WHERE h_active_deal.checlist_his_id = c_active_deal.contract_booking_id
                 AND h_active_deal.history_type = 'deal'
            )
          ORDER BY c_active_deal.contract_checkin DESC, c_active_deal.contract_created_date DESC, c_active_deal.contract_id DESC
          LIMIT 1) AS active_deal_booking_id,
        (SELECT r.reservation_no
           FROM reservation r
          WHERE r.ddlUnitNo = u.uid
            AND r.status = 'active'
            AND r.history_to_date >= CURDATE()
          ORDER BY r.history_to_date ASC, r.reserve_id ASC
          LIMIT 1) AS active_reservation_no,
        (SELECT r.reservation_type
           FROM reservation r
          WHERE r.ddlUnitNo = u.uid
            AND r.status = 'active'
            AND r.history_to_date >= CURDATE()
          ORDER BY r.history_to_date ASC, r.reserve_id ASC
          LIMIT 1) AS active_reservation_type,
        (SELECT r.history_to_date
           FROM reservation r
          WHERE r.ddlUnitNo = u.uid
            AND r.status = 'active'
            AND r.history_to_date >= CURDATE()
          ORDER BY r.history_to_date ASC, r.reserve_id ASC
          LIMIT 1) AS active_reservation_to_date
    FROM 
        tbl_add_unit u
    INNER JOIN 
        tbl_building_floor f ON f.building_floor_id = u.building_floor_id
    INNER JOIN 
        tbl_add_floor g ON g.fid = f.floor_id
    INNER JOIN 
        tbl_add_building_info b ON b.bldid = f.building_id
    LEFT JOIN 
        tbl_booking_types t ON t.unit_id = u.uid
    LEFT JOIN
        biller_profiles bp ON bp.biller_profile_id = u.biller_profile_id
    WHERE 
        u.uid IS NOT NULL" . $idgetcondition . $srh_qry . $unit_status_qry . $srh_qryNew . $booking_type_condition . $biller_type_condition . $biller_profile_condition . "
    GROUP BY 
        u.uid
    ORDER BY 
        u.uid ASC", $link);

if (gw_num($role_qu['role_id']) == 15) {
    $us = " AND u.user_id='$user_id'";
    $result = mysql_query("
        SELECT 
            b.name,
            g.floor_no,
            u.unit_no,
            u.uid,
            gd,
            sd,
            at,
            lt,
            u.sale_status,
            u.sales_price,
            u.rental_price,
            u.unit_sale_price,
            u.rra,
            u.rent_status,
            u.unit_owner_id,
            u.building_floor_id,
            u.status as unitstatus,
        u.availability_status as availability_status,
            GROUP_CONCAT(t.booking_type) as booking_types,
            (SELECT COUNT(*)
               FROM tbl_contract c_deal
               LEFT JOIN tbl_checklist_history h_deal ON h_deal.checlist_his_id = c_deal.contract_booking_id
              WHERE c_deal.contract_entity_id = u.uid
                AND c_deal.contract_type = 'deal'
                AND h_deal.history_type = 'deal') AS deal_contract_count,
            (SELECT COUNT(*)
               FROM tbl_contract c_rent
               LEFT JOIN tbl_checklist_history h_rent ON h_rent.checlist_his_id = c_rent.contract_booking_id
              WHERE c_rent.contract_entity_id = u.uid
                AND c_rent.contract_type IN ('rental','rent')
                AND h_rent.history_type IN ('rental','rent')) AS rental_contract_count,
            (SELECT COUNT(*)
               FROM tbl_contract c_active_rent
              WHERE c_active_rent.contract_entity_id = u.uid
                AND c_active_rent.contract_type IN ('rental','rent')
                AND c_active_rent.c_status = 1
                AND c_active_rent.contract_checkin <= CURDATE()
                AND c_active_rent.contract_check_out >= CURDATE()) AS active_rental_contract_count,
            (SELECT c_active_deal.contreact_ref_no
               FROM tbl_contract c_active_deal
              WHERE c_active_deal.contract_entity_id = u.uid
                AND c_active_deal.contract_type = 'deal'
                AND c_active_deal.c_status = 1
                AND c_active_deal.contreact_ref_no IS NOT NULL
                AND c_active_deal.contreact_ref_no <> ''
                AND EXISTS (
                  SELECT 1
                    FROM tbl_checklist_history h_active_deal
                   WHERE h_active_deal.checlist_his_id = c_active_deal.contract_booking_id
                     AND h_active_deal.history_type = 'deal'
                )
              ORDER BY c_active_deal.contract_checkin DESC, c_active_deal.contract_created_date DESC, c_active_deal.contract_id DESC
              LIMIT 1) AS active_deal_contract_number,
            (SELECT c_active_deal.contract_id
               FROM tbl_contract c_active_deal
              WHERE c_active_deal.contract_entity_id = u.uid
                AND c_active_deal.contract_type = 'deal'
                AND c_active_deal.c_status = 1
                AND c_active_deal.contreact_ref_no IS NOT NULL
                AND c_active_deal.contreact_ref_no <> ''
                AND EXISTS (
                  SELECT 1
                    FROM tbl_checklist_history h_active_deal
                   WHERE h_active_deal.checlist_his_id = c_active_deal.contract_booking_id
                     AND h_active_deal.history_type = 'deal'
                )
              ORDER BY c_active_deal.contract_checkin DESC, c_active_deal.contract_created_date DESC, c_active_deal.contract_id DESC
              LIMIT 1) AS active_deal_contract_id,
            (SELECT c_active_deal.contract_booking_id
               FROM tbl_contract c_active_deal
              WHERE c_active_deal.contract_entity_id = u.uid
                AND c_active_deal.contract_type = 'deal'
                AND c_active_deal.c_status = 1
                AND c_active_deal.contreact_ref_no IS NOT NULL
                AND c_active_deal.contreact_ref_no <> ''
                AND EXISTS (
                  SELECT 1
                    FROM tbl_checklist_history h_active_deal
                   WHERE h_active_deal.checlist_his_id = c_active_deal.contract_booking_id
                     AND h_active_deal.history_type = 'deal'
                )
              ORDER BY c_active_deal.contract_checkin DESC, c_active_deal.contract_created_date DESC, c_active_deal.contract_id DESC
              LIMIT 1) AS active_deal_booking_id,
            (SELECT r.reservation_no
               FROM reservation r
              WHERE r.ddlUnitNo = u.uid
                AND r.status = 'active'
                AND r.history_to_date >= CURDATE()
              ORDER BY r.history_to_date ASC, r.reserve_id ASC
              LIMIT 1) AS active_reservation_no,
            (SELECT r.reservation_type
               FROM reservation r
              WHERE r.ddlUnitNo = u.uid
                AND r.status = 'active'
                AND r.history_to_date >= CURDATE()
              ORDER BY r.history_to_date ASC, r.reserve_id ASC
              LIMIT 1) AS active_reservation_type,
            (SELECT r.history_to_date
               FROM reservation r
              WHERE r.ddlUnitNo = u.uid
                AND r.status = 'active'
                AND r.history_to_date >= CURDATE()
              ORDER BY r.history_to_date ASC, r.reserve_id ASC
              LIMIT 1) AS active_reservation_to_date
        FROM 
            tbl_add_unit u
        INNER JOIN 
            tbl_building_floor f ON f.building_floor_id = u.building_floor_id
        INNER JOIN 
            tbl_add_floor g ON g.fid = f.floor_id
        INNER JOIN 
            tbl_add_building_info b ON b.bldid = f.building_id
        LEFT JOIN 
            tbl_booking_types t ON t.unit_id = u.uid
        LEFT JOIN
            biller_profiles bp ON bp.biller_profile_id = u.biller_profile_id
        WHERE 
            u.uid IS NOT NULL" . $us . $idgetcondition . $srh_qry . $unit_status_qry . $booking_type_condition . $biller_type_condition . $biller_profile_condition . "
        GROUP BY 
            u.uid
        ORDER BY 
            u.uid ASC", $link);
}

                
              while($row = mysql_fetch_array($result)){
              $booking_types_raw = isset($row['booking_types']) ? strtolower((string)$row['booking_types']) : '';
              $bookingTypes = preg_split('/\s*,\s*/', gw_trim($booking_types_raw), -1, PREG_SPLIT_NO_EMPTY);
              $is_rent = gw_in_array('rent', $bookingTypes, true) || gw_in_array('rental', $bookingTypes, true);
              $is_sale = gw_in_array('sale', $bookingTypes, true);
              $has_deal_contract = (int)$row['deal_contract_count'] > 0;
              $has_rental_contract = (int)$row['rental_contract_count'] > 0;
              $has_owner = (int)$row['unit_owner_id'] > 0;
              $has_active_rental_contract = (int)$row['active_rental_contract_count'] > 0;
              $latest_unit_contracts=array();
              $latest_result=mysql_query("SELECT c.contract_id,c.contract_booking_id,c.contreact_ref_no,c.contract_type FROM tbl_contract c WHERE c.contract_entity_id=".(int)$row['uid']." AND c.contract_type IN ('deal','sale','rental','rent') ORDER BY c.contract_date DESC,c.contract_id DESC",$link);
              while($latest_result && ($latest=mysql_fetch_assoc($latest_result))){$kind=gw_in_array($latest['contract_type'],array('deal','sale'),true) ? 'Sale' : 'Rental';if(!isset($latest_unit_contracts[$kind]))$latest_unit_contracts[$kind]=$latest;if(gw_count($latest_unit_contracts)===2)break;}
              $active_contract_result = mysql_query(
                "SELECT c.contract_id, c.contract_booking_id, c.contreact_ref_no, c.contract_type, c.contract_check_out, h.history_type " .
                "FROM tbl_contract c LEFT JOIN tbl_checklist_history h ON h.checlist_his_id=c.contract_booking_id " .
                "WHERE c.contract_entity_id='" . (int)$row['uid'] . "' AND c.c_status=1 " .
                "AND c.contract_checkin <= CURDATE() AND c.contract_check_out >= CURDATE() " .
                "ORDER BY c.contract_check_out ASC, c.contract_id DESC LIMIT 1",
                $link
              );
              $active_contract = $active_contract_result ? mysql_fetch_array($active_contract_result) : false;
              $active_contract_type = $active_contract ? strtolower((string)$active_contract['contract_type']) : '';
              $active_contract_is_rental = $active_contract && ($active_contract_type === 'rental' || $active_contract_type === 'rent');
              $active_contract_is_sale = $active_contract && ($active_contract_type === 'deal' || $active_contract_type === 'sale');
              $active_contract_days_remaining = $active_contract ? gw_max(0, (int)((gw_strtotime($active_contract['contract_check_out']) - gw_strtotime(gw_date('Y-m-d'))) / 86400)) : 0;
              // A reservation is a temporary availability hold only until its
              // To Date. Expired/cancelled rows are excluded by the SQL above,
              // so the unit becomes available automatically without a cron.
              $active_reservation_no = gw_trim((string)$row['active_reservation_no']);
              $active_reservation_type = strtolower(gw_trim((string)$row['active_reservation_type']));
              $active_reservation_is_rental = $active_reservation_no !== '' && gw_in_array($active_reservation_type, array('rental', 'rent'), true);
              $active_reservation_is_sale = $active_reservation_no !== '' && gw_in_array($active_reservation_type, array('deal', 'sale'), true);
              $active_reservation_days_remaining = !empty($row['active_reservation_to_date'])
                ? gw_max(0, (int)((gw_strtotime($row['active_reservation_to_date']) - gw_strtotime(gw_date('Y-m-d'))) / 86400))
                : 0;
              $active_contract_prefix = $active_contract_is_sale ? 'SCON' : 'RCON';
              $active_contract_number = $active_contract ? gw_trim((string)$active_contract['contreact_ref_no']) : '';
              if ($active_contract && $active_contract_number === '') {
                $active_contract_number = $active_contract_prefix . '/' . gw_date('Y') . '/' . str_pad((int)$active_contract['contract_id'], 3, '0', STR_PAD_LEFT);
              } elseif ($active_contract) {
                $active_contract_number = preg_replace('/^((R|S|H)-?)?CON\//i', $active_contract_prefix . '/', $active_contract_number);
              }
              $bookingTypeLabel = '';
              $bookingTypeClass = '';

if ($is_rent && $is_sale) {
    $bookingTypeLabel = "Rent & Sale";
    $bookingTypeClass = "btn btn-info text-white";
} else if ($is_rent) {
    $bookingTypeLabel = "Rent";
    $bookingTypeClass = "btn btn-success text-white"; 
} else if ($is_sale) {
    $bookingTypeLabel = "Sale";
    $bookingTypeClass = "btn btn-primary text-white"; 
}

   
              ?>
                <tr>
                  <td>
                    <?php echo gw_htmlspecialchars($row['name'] . '#' . $row['floor_no'] . '#' . $row['unit_no'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php foreach($latest_unit_contracts as $kind=>$latest){ ?><br><small>Latest <?php echo $kind; ?> Contract: <a href="<?php echo WEB_URL; ?>contract/view_contract.php?readonly=1&amp;contractid=<?php echo (int)$latest['contract_id']; ?>"><?php echo gw_htmlspecialchars($latest['contreact_ref_no'],ENT_QUOTES,'UTF-8'); ?></a></small><?php } ?>
                    <span class="<?php echo $bookingTypeClass; ?>">
                      <?php echo $bookingTypeLabel; ?>
                    </span>
                  </td>
                    <!--<td><?php if($row['unitstatus']=="1"){echo "Active";} else if($row['unitstatus']=="2"){echo "OOO";}else{echo "Inactive";} ?></td>-->

                    <td>
                      <?php
                      $rentStatusLabels = array(1 => 'Available', 2 => 'Tenanted', 3 => 'Under Maintenance');
                      $rentStatus = isset($rentStatusLabels[(int)$row['rent_status']]) ? $rentStatusLabels[(int)$row['rent_status']] : 'Available';
                      if ($active_contract_is_rental) {
                        echo '<a href="' . WEB_URL . 'contract/edit_contract.php?id=' . (int)$active_contract['contract_booking_id'] . '&amp;contractid=' . (int)$active_contract['contract_id'] . '">' . gw_htmlspecialchars($active_contract_number, ENT_QUOTES, 'UTF-8') . '</a>';
                        echo '<br><small>Days to expire: ' . $active_contract_days_remaining . '</small>';
                      } elseif ($active_reservation_is_rental) {
                        echo 'Reserved: ' . gw_htmlspecialchars($active_reservation_no, ENT_QUOTES, 'UTF-8');
                        echo '<br><small>Days to expire: ' . $active_reservation_days_remaining . '</small>';
                      } else {
                        echo 'Available';
                      }
                      $rentalPrice = ($row['rental_price'] !== null && $row['rental_price'] !== '') ? $row['rental_price'] : $row['rra'];
                      if (!$active_contract_is_rental && $rentalPrice !== null && $rentalPrice !== '') {
                        echo '<br><small>Rent: $' . gw_number_format((float)$rentalPrice, 2) . '</small>';
                      }
                      ?>
                    </td>
                    <td>
                      <?php
                      if ($active_contract_is_sale) {
                        echo '<a href="' . WEB_URL . 'contract/edit_contract.php?id=' . (int)$active_contract['contract_booking_id'] . '&amp;contractid=' . (int)$active_contract['contract_id'] . '">'
                          . gw_htmlspecialchars($active_contract_number, ENT_QUOTES, 'UTF-8') . '</a>';
                        echo '<br><small>Days to expire: ' . $active_contract_days_remaining . '</small>';
                      } else if ($active_reservation_is_sale) {
                        echo 'Reserved: ' . gw_htmlspecialchars($active_reservation_no, ENT_QUOTES, 'UTF-8');
                        echo '<br><small>Days to expire: ' . $active_reservation_days_remaining . '</small>';
                      } else if ($has_owner) {
                        echo 'Not Available';
                      } else {
                        echo $row['sale_status'] !== '' ? $row['sale_status'] : 'Available for Sale';
                      }
                      $salePrice = ($row['sales_price'] !== null && $row['sales_price'] !== '') ? $row['sales_price'] : $row['unit_sale_price'];
                      if ($row['sale_status'] === 'Available for Sale' && $salePrice !== null && $salePrice !== '') {
                        echo '<br><small>Sale: ' . gw_number_format((float)$salePrice, 2) . '</small>';
                      }
                      ?>
                    </td>

                  <td>
                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/viewunit.php?id=<?php echo $row['uid']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-primary" style="background :#5d7fd2 !important;" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/addunit.php?id=<?php echo $row['uid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteUnit('<?php echo $row['uid']; ?>','<?php echo $_GET['id']; ?>');" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/unit_status_history.php?id=<?php echo $row['uid']; ?>" data-original-title="Unit Status History"><i class="fa fa-cog"></i></a>
<?php if ($is_sale || $has_deal_contract) { ?>
                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/ownerlist.php?id=<?php echo $row['uid']; ?>&amp;lead_type=deal" data-original-title="<?php echo $_data['view_text'];?>">View Owner</a>
<?php } ?>
                    <a class="btn btn-info" data-toggle="tooltip" href="<?php echo WEB_URL;?>unit/ownerlist.php?id=<?php echo $row['uid']; ?>&amp;lead_type=rental" data-original-title="<?php echo $_data['view_text'];?>">View Tenants</a>
                    <div id="nurse_view_<?php echo $row['uid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header orange_header">
                            <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                            <h3 class="modal-title"><?php echo $_data['unit_details'];?></h3>
                          </div>
                          <div class="modal-body model_view" align="center">&nbsp;
                            <div>&nbsp;</div>
                            <div class="model_title"><?php echo $row['unit_no']; ?></div>
                          </div>
                          <div class="modal-body">
                            <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                            <div class="row">
                              <div class="col-xs-12 jaz">
                                <table class="table tablcss">
                                  <tbody>  
                                    <tr>
                                      <td>    <b><?php echo $_data['floor_no'];?> :</b> </td>
                                      <td>  <?php echo $row['floor_no']; ?>  </td>
                                    </tr>
                                    <tr>
                                      <td>    <b><?php echo $_data['unit_no'];?>:</b>  </td>
                                     <td> <?php echo $row['unit_no']; ?> </td>
                                    </tr>
                                    <tr>
                                      <td>       <b><?php echo 'General Description';?>:</b>  </td>
                                      <td>  <?php echo $row['gd']; ?> </td>
                                    </tr>
                                    <tr>
                                      <td>   <b><?php echo 'Specific Details ';?>:</b>  </td>
                                        <td>  <?php echo $row['sd']; ?> </td>
                                    </tr>
                                    <tr><td>     <b><?php echo 'Apartment Type';?>:</b>  </td>
                                      <td>  <?php echo $row['at']; ?> </td>
                                    </tr>
                                    <tr><td>   <b><?php echo 'Listing Type';?>:</b>  </td>
                                      <td> <?php echo $row['lt']; ?> </td>
                                    </tr>
                                  </tbody>
                                </table>
                                <div class="box-body">
                                  <div class="form-group">
                                    <label for="ddlFloor"><span class="errorStar">*</span><?php echo $_data['floor_no'];?> :</label>
                                    <select name="ddlFloor" id="ddlFloor" class="form-control">

                                    </select>
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><span class="errorStar">*</span><?php echo $_data['unit_no'];?> :</label>
                                    <input type="text" name="txtUnit" value="<?php //echo $unit_no;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'General Description';?> :</label>
                                    <input type="text" name="txtgd" value="<?php //echo $unit_gd;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'Specific Details';?> :</label>
                                    <input type="text" name="txtsd" value="<?php //echo $unit_sd;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'Apartment Type (Serviced/Normal)';?> :</label>
                                    <input type="text" name="txtat" value="<?php //echo $unit_at;?>" id="txtUnit" class="form-control" />
                                  </div>
                                  <div class="form-group">
                                    <label for="txtUnit"><?php echo 'Listing Type';?> :</label>
                                    <input type="text" name="txtlt" value="<?php //echo $unit_lt;?>" id="txtUnit" class="form-control" />
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Bedrooms No';?> :</label>
                                      <input type="text" name="txtbedn" value="<?php //echo $unit_bedn;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Bathrooms No';?> :</label>
                                      <input type="text" name="txtbatn" value="<?php //echo $unit_batn;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Balcony No';?> :</label>
                                      <input type="text" name="txtbaln" value="<?php //echo $unit_baln;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Store No';?> :</label>
                                      <input type="text" name="txtstn" value="<?php //echo $unit_stn;?>" id="txtUnit" class="form-control" />
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Size in sq ft';?> :</label>
                                      <input type="text" name="txtssq" value="<?php //echo $unit_ssq;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Garden (Yes/No)';?> :</label>
                                      <select name="txtbgyn" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Terrace (Yes/No)';?> :</label>
                                      <select name="txtbtyn" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Car Park (Yes/No)';?> :</label>
                                      <select name="txtcpn" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Washing Machine (Yes/No)';?> :</label>
                                      <select name="txtwmc" id="txtUnit" class="form-control" >

                                      </select>
                                    </div>
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Furnished (furnished/semi-furnished/non-furnished)';?> :</label>
                                      <input type="text" name="txtfrn" value="<?php echo $unit_frn;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Oven (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Air Conditioning (Yes/No)';?> :</label>
                                    </div>
                                  </div>


                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Have Pets (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Cleaning Provided (Yes/No)';?> :</label>

                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Wifi/Intenet (Yes/No)';?> :</label>

                                    </div>

                                    <div class="form-group">
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Cable (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Washing Service (Yes/No)';?> :</label>
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Maintenance (Yes/No)';?> :</label>

                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Pictures';?> :</label>
                                      <input type="file" name="txt_pic" value="<?php //echo $unit_pic;?>" id="txt_pic" class="form-control" style="position: inherit;opacity: 1;font-size: 12px;"/>
                                    </div>
                                  </div>


                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Rental Assets';?> :</label>
                                      <input type="text" name="txtras" value="<?php //echo $unit_ras;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Rental Range';?> :</label>
                                      <input type="text" name="txtrra" value="<?php //echo $unit_rra;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Status (Active/Inactive)';?> :</label>
                                      <input type="text" name="txtsta" value="<?php //echo $unit_sta;?>" id="txtUnit" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Rented Till';?> :</label>
                                      <input type="text" name="txtrti" value="<?php //echo $unit_rti;?>" id="txtrti" class="form-control"/>
                                    </div>
                                  </div>

                                  <div class="rr">
                                    <div class="form-group">
                                      <label for="car_parking_no"><?php echo 'Car Parking No';?> :</label>
                                      <input type="text" name="car_parking_no" value="<?php //echo $car_parking_no;?>" id="car_parking_no" class="form-control" />
                                    </div>

                                    <div class="form-group">
                                      <label for="txtUnit"><?php echo 'Car Parking Description';?> :</label>
                                      <textarea name="car_parking_desc" class="form-control"><?php //echo $car_parking_desc;?></textarea>
                                    </div>

                                    <div class="form-group">
                                      <label for="car_parking_no"><?php echo 'Building';?> :</label>
                                      <select name="building_id" class="form-control">

                                      </select>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- /.modal-content -->
                      </div>
                    </div>
                  </td>
                </tr>
              <?php } mysql_close($link); ?>
            </tbody>
          </table>
         </div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
<script type="text/javascript">
  function deleteUnit(Id,lid){
    var iAnswer = confirm("Are you sure you want to delete this Unit ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL; ?>unit/unitlist.php?duid=' + Id+'&id='+lid;
    }
  }
  
  $( document ).ready(function() {
    setTimeout(function() {
      $("#me").hide(1500);
      $("#you").hide(1500);
    }, 7000);
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    function toggleBillerProfileFilter() {
      var billerType = $('input[name="biller_type"]:checked').val();
      $('#renter_profile_filter').toggle(billerType === 'rent').prop('disabled', billerType !== 'rent');
      $('#owner_profile_filter').toggle(billerType === 'owner').prop('disabled', billerType !== 'owner');
    }

    $('input[name="biller_type"]').on('change', toggleBillerProfileFilter);
    toggleBillerProfileFilter();

    $('body').on('change', '#buildingselect', function(){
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
  });
</script>
<?php include('../footer.php'); ?>
