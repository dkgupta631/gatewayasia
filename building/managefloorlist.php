<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);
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

include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_buildingfloor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['did']) && $_GET['did'] != '' && gw_num($_GET['did']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);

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

  //$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['did'];
  //mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_floor_id  = ".$_GET['did'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_floor_id = ".$_GET['did'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'na'){
  $addinfo = 'block';
  $msg = "You have reached for maximum sub division creation, If need more sub division create please contact us support team!";
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_successfully'];
}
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
.bdr-table{
    width:100%;
}
@media screen and (max-width:998px){
    .dt-none .dataTables_wrapper{
    overflow: auto !important;
    overflow-x: auto !important;
}
}
    </style>


<section class="content-header">
  <h1 style="margin-left:30px">Sub Division List<?php //echo $_data['title'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Sub Division Information<?php //echo $_data['add_new_building_information_breadcam'];?></li>
  <li class="active">Sub Division List <?php //echo $_data['title'];?></li>
  </ol>
   <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>building/add_building_floor.php" data-original-title="Add Sub Division <?php //echo $_data['add_new_building_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php //echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 " >
        <table class="table sakotable table-bordered table-striped dt-responsive gw-fl-table" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>#</th>
              <th><?php echo $_data['add_new_form_field_text_2'];?></th>
              <th>Sub Division</th>
              <th>Units</th>
              <th>Square Meter</th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php
$branchids = $_SESSION['objLogin']['branch_id'];

$usercondition = '';
if (gw_num($branchids) == 0) {
    $usercondition = '';
}

$idgetcondition = '';
if (isset($_GET['id'])) {
    $idgetcondition = " AND a.building_id='" . (int)$_GET['id'] . "'";
}

if (isset($_SESSION['developerProperty_code']) && $_SESSION['login_type'] != '5') {
    $parts = gw_explode("_", $_SESSION['developerProperty_code']);
    if (gw_count($parts) >= 3) {
        $idgetcondition = " AND a.building_id='" . (int)$parts[2] . "'";
    }
}

if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids']) && $_SESSION['login_type'] != '5') {
    $gw_fl_ids = gw_array_filter(gw_array_map('intval', (array)$_SESSION['building_ids']));
    $idgetcondition = $gw_fl_ids ? " AND a.building_id IN (" . gw_implode(',', gw_array_unique($gw_fl_ids)) . ")" : " AND 1=0";
}

// "View Floor" from the Complex list passes ?id=<complex>: show only that
// complex, still limited to the complexes this login may access.
if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
    $idgetcondition .= " AND a.building_id='" . (int)$_GET['id'] . "'";
}

$userc = (gw_num($role_qu['role_id']) == 15) ? " AND a.user_id='" . (int)$user_id . "'" : '';
$result = mysql_query("SELECT a.*, b.name, c.floor_no
          FROM tbl_building_floor AS a
          INNER JOIN tbl_add_building_info AS b ON a.building_id = b.bldid
          INNER JOIN tbl_add_floor AS c ON a.floor_id = c.fid
          WHERE a.building_floor_id IS NOT NULL" . $userc . $usercondition . $idgetcondition, $link);

if (!function_exists('gw_fl_e')) {
    function gw_fl_e($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
    // "01" => "First Floor", "10M" => "10th Floor (Mezzanine)", "G" => "Ground Floor"
    function gw_fl_label($token) {
        $token = strtoupper(gw_trim($token));
        if ($token === 'G' || $token === 'GF' || $token === '00' || $token === '0') return 'Ground Floor';
        if (!preg_match('/^(\d+)([A-Z]*)$/', $token, $m)) return 'Floor ' . $token;
        $n = (int)$m[1];
        $words = array(1=>'First',2=>'Second',3=>'Third',4=>'Fourth',5=>'Fifth',6=>'Sixth',7=>'Seventh',8=>'Eighth',9=>'Ninth',10=>'Tenth');
        if (isset($words[$n])) $name = $words[$n];
        else {
            $suffix = 'th';
            if (gw_num($n) % 100 < 11 || gw_num($n) % 100 > 13) { $r = gw_num($n) % 10; $suffix = gw_num($r) == 1 ? 'st' : (gw_num($r) == 2 ? 'nd' : (gw_num($r) == 3 ? 'rd' : 'th')); }
            $name = $n . $suffix;
        }
        $label = $name . ' Floor';
        if ($m[2] === 'M') $label .= ' (Mezzanine)';
        elseif ($m[2] !== '') $label .= ' ' . $m[2];
        return $label;
    }
}

if (!function_exists('gw_fl_prefix')) {
    // Short code shown for each building; '' = keep the prefix of the stored name.
    function gw_fl_prefix($building) {
        $prefixes = array(
            'GATEWAYSHAREDSPACES' => 'RET',
            'GATEWAYOFFICE' => 'OFF',
            'GATEWAYRESIDENT' => 'RES',
            'PREMIERFACILITYMANAGEMENT' => 'PFM',
        );
        $name = strtoupper(preg_replace('/[^A-Za-z]/', '', (string)$building));
        return isset($prefixes[$name]) ? $prefixes[$name] : '';
    }
}

// Units per sub division (unit.building_floor_id is stored as text).
$gw_fl_units = array();
$gw_fl_unit_q = mysql_query("SELECT u.uid, u.unit_no, u.rent_status, u.availability_status, CAST(TRIM(u.building_floor_id) AS UNSIGNED) AS fid
    FROM tbl_add_unit u INNER JOIN tbl_building_floor a ON a.building_floor_id = CAST(TRIM(u.building_floor_id) AS UNSIGNED)
    WHERE 1=1" . $userc . $idgetcondition . " ORDER BY u.unit_no", $link);
if ($gw_fl_unit_q) {
    while ($u = mysql_fetch_assoc($gw_fl_unit_q)) $gw_fl_units[(int)$u['fid']][] = $u;
}

// Group sub divisions by floor: RET-01-05 => "RET-01". The old names (RETAIL-01-05,
// "OFF-3 FLOOR") still group correctly until install/20270101_unit_codes_by_building.sql is run.
$gw_fl_groups = array();
while ($row = mysql_fetch_assoc($result)) {
    $sub = gw_trim($row['floor_no']);
    $floor = '';
    if (preg_match('/^(.+)-([^-]+)-[^-]+$/', $sub, $m)) { $prefix = $m[1]; $floor = $m[2]; }
    elseif (preg_match('/^([A-Z]+)-(\d+[A-Z]*)\s+FLOOR$/i', $sub, $m)) { $prefix = $m[1]; $floor = $m[2]; }
    if ($floor !== '') {
        if (preg_match('/^\d$/', $floor)) $floor = '0' . $floor;
        if (gw_fl_prefix($row['name']) !== '') $prefix = gw_fl_prefix($row['name']);
        $code = $prefix . '-' . $floor;
        $label = gw_fl_label($floor);
    } else { $code = 'Other'; $label = 'Other Sub Divisions'; }
    $key = $row['building_id'] . '|' . $code;
    if (!isset($gw_fl_groups[$key])) $gw_fl_groups[$key] = array('building' => $row['name'], 'code' => $code, 'label' => $label, 'names' => '', 'subs' => array(), 'units' => 0, 'sqm' => 0, 'has_sqm' => false);
    $row['_units'] = isset($gw_fl_units[(int)$row['building_floor_id']]) ? $gw_fl_units[(int)$row['building_floor_id']] : array();
    $gw_fl_groups[$key]['subs'][] = $row;
    $gw_fl_groups[$key]['names'] .= ' ' . $sub; // stored names stay searchable
    $gw_fl_groups[$key]['units'] = gw_num($gw_fl_groups[$key]['units']) + gw_num( gw_count($row['_units']));
    if (gw_is_numeric($row['sqft'])) { $gw_fl_groups[$key]['sqm'] = gw_num($gw_fl_groups[$key]['sqm']) + gw_num( (float)$row['sqft']); $gw_fl_groups[$key]['has_sqm'] = true; }
}
uasort($gw_fl_groups, function ($a, $b) {
    $c = strnatcasecmp($a['building'], $b['building']);
    if ($c) return $c;
    if ($a['code'] === 'Other') return 1;
    if ($b['code'] === 'Other') return -1;
    return strnatcasecmp($a['code'], $b['code']);
});

$gw_fl_seq = 0;
$gw_fl_details = '';
foreach ($gw_fl_groups as $g) {
    $gw_fl_seq++;
    usort($g['subs'], function ($a, $b) { return strnatcasecmp($a['floor_no'], $b['floor_no']); });
    ob_start();
?>
<div class="gw-fl-detail" id="gwFl<?php echo $gw_fl_seq; ?>" data-title="<?php echo gw_fl_e($g['building'] . ' — ' . $g['code']); ?>" data-sub="<?php echo gw_fl_e($g['label'] . ' · ' . $g['units'] . ((int)$g['units'] === 1 ? ' unit' : ' units')); ?>">
  <div class="gw-fl-scroll">
  <table class="gw-fl-subtable">
    <thead><tr><th>Image</th><th>Unit</th><th>Price</th><th>Square Meter</th><th>Action</th></tr></thead>
    <tbody>
<?php foreach ($g['subs'] as $row) {
    $image = WEB_URL . 'img/no_image.jpg';
    if ($row['floor_image'] != '' && file_exists(ROOT_PATH . '/img/upload/' . $row['floor_image'])) $image = WEB_URL . 'img/upload/' . $row['floor_image'];
    $fid = (int)$row['building_floor_id'];
    // One row per unit; a sub division without units keeps one row so it can still be edited or deleted.
    foreach ($row['_units'] ? $row['_units'] : array(null) as $u) { ?>
      <tr>
        <td><img class="photo_img_round" style="width:42px;height:42px;" src="<?php echo gw_fl_e($image); ?>" alt=""></td>
        <td>
          <?php if ($u) {
              $st = gw_in_array((int)$u['rent_status'], array(1, 2, 3), true) ? (int)$u['rent_status'] : (int)$u['availability_status']; ?>
            <a class="gw-fl-unit <?php echo $st === 1 ? 'is-avail' : 'is-busy'; ?>" href="<?php echo WEB_URL; ?>unit/viewunit.php?id=<?php echo (int)$u['uid']; ?>" title="<?php echo $st === 1 ? 'Available' : 'Not available'; ?>"><?php echo gw_fl_e($u['unit_no']); ?></a>
          <?php } else { ?><span class="gw-fl-muted">No unit added (<?php echo gw_fl_e($row['floor_no']); ?>)</span><?php } ?>
        </td>
        <td><?php echo $row['price'] !== null && $row['price'] !== '' ? gw_fl_e($row['price']) : '-'; ?></td>
        <td><?php echo $row['sqft'] !== null && $row['sqft'] !== '' ? gw_fl_e($row['sqft']) : '-'; ?></td>
        <td class="gw-fl-actions">
          <a class="btn btn-success" title="<?php echo gw_fl_e($_data['view_text']); ?>" href="<?php echo WEB_URL; ?>building/viewbuilding_floor.php?id=<?php echo $fid; ?>"><i class="fa fa-eye"></i></a>
          <a class="btn btn-primary" style="background:#5d7fd2 !important;" title="<?php echo gw_fl_e($_data['edit_text']); ?>" href="<?php echo WEB_URL; ?>building/edit_building_floor.php?id=<?php echo $fid; ?>"><i class="fa fa-pencil"></i></a>
          <a class="btn btn-danger" title="<?php echo gw_fl_e($_data['delete_text']); ?>" onclick="deletefloor(<?php echo $fid; ?>);" href="javascript:;"><i class="fa fa-trash-o"></i></a>
        </td>
      </tr>
<?php } } ?>
    </tbody>
  </table>
  </div>
</div>
<?php
    $gw_fl_details .= ob_get_clean();
?>
            <tr>
              <td data-order="<?php echo 100000 - gw_num($gw_fl_seq); ?>"><?php echo $gw_fl_seq; ?></td>
              <td><?php echo gw_fl_e($g['building']); ?></td>
              <td data-search="<?php echo gw_fl_e($g['code'] . ' ' . $g['label'] . $g['names']); ?>"><span class="gw-fl-code"><?php echo gw_fl_e($g['code']); ?></span><br><small class="gw-fl-muted"><?php echo gw_fl_e($g['label']); ?></small></td>
              <td><?php echo (int)$g['units']; ?></td>
              <td><?php echo $g['has_sqm'] ? gw_fl_e(rtrim(rtrim(gw_number_format($g['sqm'], 2, '.', ''), '0'), '.')) : '-'; ?></td>
              <td><a href="javascript:;" class="gw-fl-open" data-target="gwFl<?php echo $gw_fl_seq; ?>"><i class="fa fa-eye"></i> View</a></td>
            </tr>
<?php } mysql_close($link); ?>
          </tbody>
        </table>
        <div id="gwFlStore" style="display:none"><?php echo $gw_fl_details; ?></div>
        <div id="gwFlModal" class="gw-fl-overlay" role="dialog" aria-modal="true">
          <div class="gw-fl-box">
            <div class="gw-fl-head">
              <div><div class="gw-fl-title" id="gwFlTitle"></div><div class="gw-fl-sub" id="gwFlSub"></div></div>
              <span class="gw-fl-x" role="button" tabindex="0" aria-label="Close" title="Close"><i class="fa fa-times"></i></span>
            </div>
            <div class="gw-fl-body" id="gwFlBody"></div>
          </div>
        </div>
        <style>
        .gw-fl-code{font-weight:700;color:#1e2a4a}
        .gw-fl-muted{color:#6b7280}
        .gw-fl-open{display:inline-flex;align-items:center;gap:6px;padding:5px 14px;border-radius:6px;border:1px solid #1e2a4a;color:#1e2a4a!important;font-weight:600;font-size:12.5px;white-space:nowrap;text-decoration:none!important;transition:background .15s,color .15s}
        .gw-fl-open:hover,.gw-fl-open:focus{background:#1e2a4a;color:#fff!important}
        .gw-fl-overlay{display:none;position:fixed;inset:0;z-index:10050;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:16px}
        .gw-fl-box{background:#fff;border-radius:12px;width:100%;max-width:1000px;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 20px 50px rgba(0,0,0,.3);overflow:hidden}
        .gw-fl-head{display:flex;align-items:flex-start;gap:12px;padding:16px 20px;border-bottom:1px solid #eef0f4}
        .gw-fl-title{font-size:18px;font-weight:700;color:#1e2a4a}
        .gw-fl-sub{font-size:13px;color:#6b7280;margin-top:3px}
        .gw-fl-x{margin-left:auto;flex:0 0 34px;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#f1f3f7;color:#4b5563;font-size:15px;cursor:pointer;transition:background .15s,color .15s;outline:none}
        .gw-fl-x:hover,.gw-fl-x:focus{background:#fdecec;color:#d9363e}
        .gw-fl-body{padding:14px 20px 20px;overflow:auto}
        .gw-fl-scroll{overflow-x:auto}
        .gw-fl-subtable{width:100%;border-collapse:collapse;font-size:13px}
        .gw-fl-subtable th{background:#1e2a4a!important;color:#fff!important;padding:9px 10px;text-align:left;font-weight:600;white-space:nowrap}
        .gw-fl-subtable td{padding:9px 10px;border-bottom:1px solid #eef0f4;vertical-align:middle}
        .gw-fl-subtable tbody tr:hover{background:#f8fafc}
        .gw-fl-unit{display:inline-block;margin:2px 4px 2px 0;padding:2px 8px;border-radius:12px;font-size:12px;font-weight:600;text-decoration:none!important}
        .gw-fl-unit.is-avail{background:#e7f7ee;color:#15803d;border:1px solid #bfe8cf}
        .gw-fl-unit.is-busy{background:#fdecec;color:#b42318;border:1px solid #f6c9c9}
        .gw-fl-actions{white-space:nowrap}
        .gw-fl-actions .btn{padding:4px 9px!important;height:auto!important;line-height:1.4!important}
        </style>
        <script type="text/javascript">
        (function(){
          function closeFl(){ document.getElementById('gwFlModal').style.display='none'; document.getElementById('gwFlBody').innerHTML=''; }
          $(document).on('click','.gw-fl-open',function(){
            var src=document.getElementById($(this).data('target')); if(!src) return;
            $('#gwFlTitle').text(src.getAttribute('data-title')); $('#gwFlSub').text(src.getAttribute('data-sub'));
            document.getElementById('gwFlBody').innerHTML=src.innerHTML;
            $('#gwFlModal').appendTo(document.body).css('display','flex');
          });
          $(document).on('click','#gwFlModal .gw-fl-x',closeFl);
          $(document).on('keydown','#gwFlModal .gw-fl-x',function(e){ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); closeFl(); } });
          $(document).on('mousedown','#gwFlModal',function(e){ if(e.target===this) closeFl(); });
          $(document).on('keydown',function(e){ if(e.key==='Escape' && $('#gwFlModal').is(':visible')) closeFl(); });
        })();
        </script>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deletefloor(Id){
    var iAnswer = confirm("Make sure your units also deleted?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/managefloorlist.php?did=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(1500);
      $("#you").hide(1500);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>