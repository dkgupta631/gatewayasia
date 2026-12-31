<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$html ='';

if(isset($_POST['type']) && $_POST['type'] == "get_pay_amount") {
  $error = array('error' => '0', 'msg' => 'Data not found');

  $from = '';
  $to = '';
  $pt = '';
  $ps = '';
  if(isset($_POST['from']) && $_POST['from']) {
    $from = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['from']));
  }

  if(isset($_POST['to']) && $_POST['to']) {
    $to = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['to']));
  }

  if(isset($_POST['pt']) && $_POST['pt']) {
    $pt = $_POST['pt'];
  }

  if(isset($_POST['ps']) && $_POST['ps']) {
    $ps = $_POST['ps'];
  }

  if($from && $to && $pt && $ps) {
    $start_date = new DateTime($from);
    $since_start = $start_date->diff(new DateTime($to));
    /*echo $since_start->days.' days total<br>';
    echo $since_start->y.' years<br>';
    echo $since_start->m.' months<br>';
    echo $since_start->d.' days<br>';
    echo $since_start->h.' hours<br>';
    echo $since_start->i.' minutes<br>';
    echo $since_start->s.' seconds<br>';*/

    $minutes = gw_num($since_start->days) * 24 * 60;
    $minutes = gw_num($minutes) + gw_num( gw_num($since_start->h) * 60);
    $minutes = gw_num($minutes) + gw_num( $since_start->i);
    // echo $minutes.' minutes';

    $result_pr_array = mysql_query("SELECT * FROM parking_rates WHERE parking_type=".$pt,$link);
    if($row_pr=mysql_fetch_array($result_pr_array)) {
      $tot_park = 0;
      $tot_pt_slot = '';
      $now_tpe_avl_park = 0;
      $tot_avl_pt_slot = '';

      /*$result_pt = mysql_query("SELECT * FROM parking_types",$link);
      while($row_pt=mysql_fetch_array($result_pt)) {
        $cnt= 0;
        $result_park = mysql_query("SELECT * FROM parkings WHERE park_type=".$row_pt['pt_id']." AND park_spot=".$ps,$link);
        while($row_park=mysql_fetch_array($result_park)) {
          $cnt= $cnt + 1;
        }

        if($pt == $row_pt['pt_id']) {
          $now_tpe_avl_park = $cnt;
        }

        $tot_avl_pt_slot.='<p class="gj_avl_tpevise_slots">'.$row_pst['row_pt'].' Available : '.$cnt.'</p>';
      }*/

      $result_all_slot = mysql_query("SELECT * FROM parking_spots WHERE ps_id = ".$ps,$link);
      if($row_slot=mysql_fetch_object($result_all_slot)) {
        $tot_park = $row_slot->ps_total_parking;

        $chhh = 0;
        $result_pst = mysql_query("SELECT parking_spots_typevise.*, parking_types.pt_type FROM parking_spots_typevise LEFT JOIN parking_types ON parking_types.pt_id = parking_spots_typevise.parking_type WHERE parking_spots_typevise.ps_id=".$ps,$link);
        while($row_pst=mysql_fetch_array($result_pst)) {
          $chhh = gw_num($chhh) + 1;

          if(gw_num($chhh) % 2) {
            $tot_pt_slot.='<span class="gj_tpevise_slots gj_tvs_odd">'.$row_pst['pt_type'].' : '.$row_pst['parking_spot'].'</span>';
          } else {
            $tot_pt_slot.='<span class="gj_tpevise_slots gj_tvs_even">'.$row_pst['pt_type'].' : '.$row_pst['parking_spot'].'</span>';
          }

          $cnt= 0;
          $result_park = mysql_query("SELECT * FROM parkings WHERE park_type=".$row_pst['parking_type']." AND park_spot=".$ps,$link);
          while($row_park=mysql_fetch_array($result_park)) {
            $cnt= gw_num($cnt) + 1;
          }

          $avl = gw_num($row_pst['parking_spot']) - gw_num($cnt);

          if(gw_eq($pt , $row_pst['parking_type'])) {
            $now_tpe_avl_park = $avl;
          }

          $tot_avl_pt_slot.='<p class="gj_avl_tpevise_slots">'.$row_pst['pt_type'].' Available : '.$avl.'</p>';
        }
      }       

      $std_pr_rate = (float) $row_pr['std_rate'];
      $exe_pr_rate = 0;
      $intval = 0;
      $remain_min = 0;
      $remain_crt_min = 0;
      if(gw_rel($minutes , '>=',  $row_pr['std_duration'])) {
        $std_pr_rate = (float) $row_pr['std_rate']; 
        $remain_min = gw_num($minutes) - gw_num($row_pr['std_duration']);
        $remain_crt_min = $remain_min;
        if(gw_num($remain_min) > 0) {
          $rr_rte = gw_div($remain_min , $row_pr['excess_duration']);
          $intval = gw_round($rr_rte);
          // $intval = intval($rr_rte);
          /*if ($rr_rte - $intval >= .01) {
            $intval = $intval + 1;
          }*/
        }
      }

      $remain_crt_min = $intval;
      $exe_pr_rate = (int) $intval * (float) $row_pr['excess_rate'];

      $total_rate = gw_round((gw_num($exe_pr_rate) + gw_num($std_pr_rate)), 2);

      $html = '<div class="gj_whole_pdet_div">
        <div class="gj_tot_pdet_div">
          <p class="gj_tot_prk_dets">Total Parking Facility : '.$tot_park.' Slots</p>
          '.$tot_pt_slot.'
        </div>
        <div class="gj_total_avldet_div">
          '.$tot_avl_pt_slot.'
        </div>
      </div>

      <div class="gj_whole_time_div">
        <p class="gj_tot_min_dets">Total Minutes : '.$minutes.' / Mins</p>
        <p class="gj_std_min_dets">Standard Parking Time : '.$row_pr['std_duration'].' / Mins</p>
        <p class="gj_std_min_rats">Standard Rate : $ '.$std_pr_rate.'</p>
        <p class="gj_addi_min_rats">Additional Time : '.$remain_crt_min.' Mins X $ '.$row_pr['excess_rate'].'</p>
        <p class="gj_amt_rats">Amount : $ '.$std_pr_rate.' + ('.$remain_crt_min.' X $ '.$row_pr['excess_rate'].')</p>
        <p class="gj_tot_rats">Total Amount : $ '.$total_rate.'</p>
      </div>';

      $error = array('error' => '1', 'data' => $row_pr, 'html' => $html, 'now_tpe_avl_park' => $now_tpe_avl_park, 'total_time' => $minutes, 'total_rate' => $total_rate, 'msg' => 'Data Fetched');
    }
  }

  echo json_encode($error);die();
} else if(isset($_POST['type']) && $_POST['type'] == "get_pm_con_own") {
  $error = array('error' => '0', 'msg' => 'Data not found');

  $complex = '';
  $subdivis = '';
  $unit = '';

  if(isset($_POST['complex']) && $_POST['complex']) {
    $complex = $_POST['complex'];
  }

  if(isset($_POST['subdivis']) && $_POST['subdivis']) {
    $subdivis = $_POST['subdivis'];
  }

  if(isset($_POST['unit']) && $_POST['unit']) {
    $unit = $_POST['unit'];
  }

  if($complex && $subdivis && $unit) {
    $contract_id = 0;
    $contract_ID = '';
    $owner_id = 0;
    $owner_name = '';
    $owner_email = '';
    $unit_owner_type = 0;

    $now = gw_date('Y-m-d');

    $his_ststs = ['confirmed', 'reserved'];
    $his_ststs = gw_implode("','", $his_ststs);

    $hs_clx_qry='';
    $hs_flr_qry='';
    $hs_unt_qry='';

    if(isset($complex) && $complex){
      $hs_clx_qry=" AND tbl_add_building_info.bldid='".$complex."'";
    }

    if(isset($subdivis) && $subdivis){
      $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$subdivis."'";
    }

    if(isset($unit) && $unit){
      $hs_unt_qry=" AND tbl_add_unit.uid='".$unit."'";
    }

    $con_qry = "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name, tbl_add_building_info.name as complex,tbl_add_building_info.ownername, tbl_add_floor.floor_no as flr_no,tbl_add_owner.ownid as owner_id_con,tbl_add_owner.o_name,tbl_add_owner.o_email,tbl_add_unit.unit_owner_type FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."')".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.history_date DESC";
    // echo $con_qry; die();
    $result_qry = mysql_query($con_qry);
      
    while($row = mysql_fetch_array($result_qry)){
      if((gw_num($row['contract_extension']) != 2) && (gw_num($row['c_status']) != 3) && $row['contract_generated_status']=='1' && $row['contract_id']){
        if(isset($row['contract_check_out']) && gw_rel($now , '>',  gw_date('Y-m-d', gw_strtotime($row['contract_check_out'])))) {} else {
          $contract_ID = $row['contreact_ref_no'];
          $contract_id = $row['contract_id'];
          $owner_id = $row['owner_id_con'];
          $owner_name = $row['o_name'];
          $owner_email = $row['o_email'];
          $unit_owner_type = $row['unit_owner_type'];

          if(gw_num($row['unit_owner_type']) == 0) {
            $resultdeveloper = mysql_query("SELECT * FROM tbl_add_admin WHERE aid='".$row['ownername']."'");  
            if($rowdev = mysql_fetch_array($resultdeveloper)) {
              $owner_id = $rowdev['aid'];
              $owner_name = $rowdev['name'];
              $owner_email = $rowdev['email'];
            }
          }
        }
      }
    }

    $error = array('error' => '1', 'data' => $row, 'contract_ID' => $contract_ID, 'contract_id' => $contract_id, 'owner_id' => $owner_id, 'owner_name' => $owner_name, 'owner_email' => $owner_email, 'unit_owner_type' => $unit_owner_type, 'msg' => 'Data Fetched');
  }

  echo json_encode($error);die();
} else if(isset($_POST['type']) && $_POST['type'] == "get_parking_slot") {
  $data ='<option value="0">All</option>';
  $complex='';
  $sub_divis='';

  if(isset($_POST['complex']) && $_POST['complex']) {
    $complex = $_POST['complex'];
  }

  if(isset($_POST['sub_divis']) && $_POST['sub_divis']) {
    $sub_divis = $_POST['sub_divis'];
  }

  if($complex && $sub_divis) {
    $result_all_slot = mysql_query("SELECT * FROM parking_spots WHERE ps_complex = ".$complex." AND ps_subdivision = ".$sub_divis,$link);
    while($row_slot=mysql_fetch_object($result_all_slot)) {
      if(isset($_POST['park_slot']) && gw_eq($_POST['park_slot'] , $row_slot->ps_id)) {
          $data.='<option selected value="'.$row_slot->ps_id.'">'.$row_slot->ps_code.'</option>';
      } else {
          $data.='<option value="'.$row_slot->ps_id.'">'.$row_slot->ps_code.'</option>';
      }
    }
  }

  echo $data;die();
}

echo $html;
?>