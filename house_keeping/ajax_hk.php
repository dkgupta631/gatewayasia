<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$html ='';

if(isset($_POST['type']) && $_POST['type'] == "day_to_get_timeslot") {
  $data ='<option value="0">Select</option>';
  $day='';

  if(isset($_POST['day']) && $_POST['day']) {
    $day = $_POST['day'];
  }

  if($day) {
    $rel_ts = mysql_query("SELECT a.* FROM hkrs_timeslot_table as a WHERE a.hkrs_ts_day='".$day."'",$link);
    while($res_ts=mysql_fetch_object($rel_ts)) {
      $rts_val = $res_ts->hkrs_ts_from.' - '.$res_ts->hkrs_ts_to;
      if(isset($_POST['timeslot']) && gw_eq($_POST['timeslot'] , $rts_val)) {
          $data.='<option selected value="'.$rts_val.'">'.$rts_val.'</option>';
      } else {
          $data.='<option value="'.$rts_val.'">'.$rts_val.'</option>';
      }
    }
  }

  echo $data;die();
} else if(isset($_POST['type']) && $_POST['type'] == "get_alloted_details") {
  $data ='';
  $hkrs_sasgn_time_id='';

  if(isset($_POST['hkrs_sasgn_time_id']) && $_POST['hkrs_sasgn_time_id']) {
    $hkrs_sasgn_time_id = $_POST['hkrs_sasgn_time_id'];
  }

  if($hkrs_sasgn_time_id) {
    $sqll = "SELECT hkrs_sassign_time_table.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, staff.s_name FROM hkrs_sassign_time_table LEFT JOIN hkrs_sassign_dets_table on hkrs_sassign_dets_table.hkrs_sasgn_det_id = hkrs_sassign_time_table.hkrs_sasgn_det_id LEFT JOIN hkrs_staff_assign_table on hkrs_staff_assign_table.hkrs_sasgn_id = hkrs_sassign_time_table.hkrs_sasgn_id LEFT JOIN staff on staff.staff_id = hkrs_staff_assign_table.hkrs_staff LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = hkrs_sassign_dets_table.hkrs_sasgn_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE hkrs_sassign_time_table.hkrs_sasgn_time_id=".$hkrs_sasgn_time_id;
    // echo $sqll;die();
    $rel_ts = mysql_query($sqll,$link);
    while($res_ts=mysql_fetch_object($rel_ts)) {
      $data.='<p class="gj_alll_ddet">Staff Name : '.$res_ts->s_name.'</p>
        <p class="gj_alll_ddet">Complex : '.$res_ts->complex.'</p>
        <p class="gj_alll_ddet">Sub Division : '.$res_ts->flr_no.'</p>
        <p class="gj_alll_ddet">Unit : '.$res_ts->unit_no.'</p>';
    }
  }

  echo $data;die();
}

echo $html;
?>