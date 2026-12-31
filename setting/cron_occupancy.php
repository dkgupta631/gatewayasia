<?php require_once __DIR__ . '/../php_compat.php';
    include('../config.php');

    session_start();

    $tot_occs = 0;
    $tot_tent = 0;
    $res_arr = [];
  
    $result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.status <> 0");
    while($row_qry = mysql_fetch_array($result_qry)){
        $keyy = $row_qry['complex'];
        $res_arr[$keyy]['floor'] = $row_qry['flr_no'];
        $res_arr[$keyy]['unit'] = $row_qry['unit_no'];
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

    $u_tots = 0; 
    $avl = 0; 
    $ten = 0; 
    $ooo = 0; 
    $rerv = 0; 
    $inh = 0; 
    $tot_occ = 0; 
    if(isset($res_arr) && gw_count($res_arr) != 0) {
        $now = gw_date('Y-m-d');
        foreach ($res_arr as $okey => $ovalue) {
            $tot_occ = (gw_div((gw_num($ovalue['ten']) + gw_num($ovalue['inh'])) , (gw_num($ovalue['tots']) - gw_num($ovalue['ooo'])))) * 100;
            $tot_occ = gw_number_format((float)$tot_occ, 2, '.', '');

            if(isset($ovalue['tots']) && $ovalue['tots']) {
                $u_tots = $ovalue['tots'];
            }

            if(isset($ovalue['avl']) && $ovalue['avl']) {
                $avl = $ovalue['avl'];
            }

            if(isset($ovalue['ten']) && $ovalue['ten']) {
                $ten = $ovalue['ten'];
            }

            if(isset($ovalue['ooo']) && $ovalue['ooo']) {
                $ooo = $ovalue['ooo'];
            }

            if(isset($ovalue['rerv']) && $ovalue['rerv']) {
                $rerv = $ovalue['rerv'];
            }

            if(isset($ovalue['inh']) && $ovalue['inh']) {
                $inh = $ovalue['inh'];
            }

            $sqlquery= "INSERT INTO occupancy_history(complex,sub_division,unit,his_date,total_units,unit_avil,unit_tenan,unit_ooo,unit_reserve, unit_inh, total_occupan) values('$okey','$ovalue[floor]','$ovalue[unit]','$now','$u_tots','$avl','$ten','$ooo','$rerv','$inh','$tot_occ')";
            // echo $sqlquery;die();
            $query= mysql_query($sqlquery,$link);
            if($query) {
                $last_id = mysql_insert_id();  
            }
        }

        echo "Added Successfully";
    }

    // die();
?>


