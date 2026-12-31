<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}
$error = 0;
if(isset($_POST['type']) && $_POST['type'] == "mail_send_occupancy_view") {
	if(isset($_POST['mail']) && $_POST['mail']) {
		$mail = $_POST['mail'];

		$occupancy_view_data='';
		$ov_date = gw_date('Y-m-d'); 
	    $ov_com_qry='';
	    $avls_ststs = [0,2];
	    $avls_ststs = gw_implode("','", $avls_ststs);
	    $ov_week_array = [];

	    $period = new DatePeriod(
	        new DateTime($ov_date),
	        new DateInterval('P1D'),
	        6
	    );

	    foreach ($period as $day)
	    {
	        $ov_week_array[$day->format('D')] = $day->format('Y-m-d');
	    }

	    $all_builds[] = 'All';
	    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
      	while($buildrow = mysql_fetch_array($buildings)){
      		gw_array_push($all_builds, $buildrow['bldid']);
      	}

      	// print_r($all_builds);die();

      	if(gw_count($all_builds) != 0) {
      		foreach ($all_builds as $key => $value) {
      			$Occupancy_perc = [];
      			$complex_name = 'All';
      			$sd_name = 'All';
      			$upl_name = 'All';
      			
      			if($value == "All") {
      				$complex_name = 'All';
      			} else {
      				$ov_com_qry=" AND tbl_add_unit.building_id='".$value."'";
      				$cpm_buld = mysql_query("SELECT bldid, name FROM tbl_add_building_info WHERE bldid = ".$value);
			      	if($cpm_buld_row = mysql_fetch_array($cpm_buld)){
      					$complex_name = $cpm_buld_row['name'];
			      	}
      			}

      			$gj_filt_val = '<table>
			        <tbody>
			            <tr>
			              <td style="background-color: #067139 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Complex : '.$complex_name.'</div></td>
			              <td></td>

			              <td style="background-color: #f8a949 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Sub Division : '.$sd_name.'</div></td>
			              <td></td>

			              <td style="background-color: #2b8556 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Unit Profile : '.$upl_name.'</div></td>
			              <td></td>
			            </tr>
			        </tbody>
			    </table>';

			    $net_tt_avl_room = 0;
      			$net_act_room = 0;
			    $net_act_room_zz = [];

			    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
			    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			      $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
			      if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
			        if(isset($net_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
			          $net_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
			          $net_act_room = gw_num($net_act_room) + 1;
			        }
			      }
			    }

			    $net_in_act_room = 0;
			    $net_in_act_room_zz = [];

			    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
			    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			      if(isset($net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
			        $net_in_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
			        $net_in_act_room = gw_num($net_in_act_room) + 1;
			      }
			    }

			    $net_ooo_room = 0;
			    $net_ooo_room_zz = [];

			    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
			    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			      if(isset($net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) && $net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
			        $net_ooo_room_zz[$ov_tot_rm_row['unit_id']] = 1;
			        $net_ooo_room = gw_num($net_ooo_room) + 1;
			      }
			    }

			    $net_tt_avl_room = gw_num($net_act_room) - gw_num($net_in_act_room) - gw_num($net_ooo_room);

			    $gj_net_val_div1 = '<table>
			        <tbody>
			            <tr>
			              <td style="background-color: #22b14c !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Net Active Rooms : '.$net_act_room.'</div></td>
			              <td></td>

			              <td style="background-color: #ff7f27 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Net Inactive Rooms : '.$net_in_act_room.'</div></td>
			              <td></td>

			              <td style="background-color: #00a2e8 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Net OOO : '.$net_ooo_room.'</div></td>
			              <td></td>
			            </tr>
			        </tbody>
			    </table>';

			    $net_ten_room = 0;
			    $net_ten_room_zz = [];
			    $now=gw_date('Y-m-d', gw_strtotime($ov_date));

			    $tenan_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
              	$tenan_result = mysql_query($tenan_res_qry);
	            while($tenan_row = mysql_fetch_array($tenan_result)){
	              $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$tenan_row['call_checklist_id']);
	              $row_history = mysql_fetch_array($result_history);

	              $row_contract= array();
	              if($row_history) {
	                $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
	                $row_contract = mysql_fetch_array($result_contract);
	              }

	              if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
	                if(isset($row_contract['contract_check_out']) && gw_rel($now , '<=',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) {
	                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
	                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
	                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
	                    if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
	                      $net_ten_room = gw_num($net_ten_room) + 1;
	                    }
	                  }
	                }
	              }
	            }

			    $net_rerv_room = 0;
			    $net_rerv_room_zz = [];

			    $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
	            $rerv_result = mysql_query($resv_res_qry);
	            while($resv_row = mysql_fetch_array($rerv_result)){
	              $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);
	              $row_history = mysql_fetch_array($result_history);

	              if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
	                $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
	                if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
	                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
	                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
	                    $net_rerv_room = gw_num($net_rerv_room) + 1;
	                  }
	                }
	              }
	            }

			    $net_ooo_room = 0;
			    $net_ooo_room_zz = [];

			    $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3"); 
			    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
			      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
			      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
			        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
			          $net_ooo_room = gw_num($net_ooo_room) + 1;
			        }
			      }
			    }

			    $net_inh_room = 0;
			    $net_inh_room_zz = [];

			    $inh_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
	            $inh_result = mysql_query($inh_res_qry);
	            while($inh_row = mysql_fetch_array($inh_result)){
	              $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$inh_row['call_checklist_id']);
	              $row_history = mysql_fetch_array($result_history);

	              $row_contract= array();
	              if($row_history) {
	                $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
	                $row_contract = mysql_fetch_array($result_contract);
	              }

	              if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
	                if(isset($row_contract['inhouse_status']) && gw_num($row_contract['inhouse_status']) == 1) {
	                  $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'");
	                  if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
	                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
	                    if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
	                      $net_inh_room = gw_num($net_inh_room) + 1;
	                    }
	                  }
	                }
	              }
	            }

	            $net_avl_room = 0;
			    $net_avl_room_zz = [];

			    /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1"); 
			    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
			      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry);
			      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
			        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
			          $net_avl_room = $net_avl_room + 1;
			        }
			      }
			    }*/

			    $net_avl_room = gw_num($net_tt_avl_room) - (gw_num($net_ten_room) + gw_num($net_rerv_room) + gw_num($net_inh_room));

			    $gj_net_val_div2 = '<table>
			        <tbody>
			            <tr>
			              <td style="background-color: #364978 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Tenanted : '.$net_ten_room.'</div></td>
			              <td></td>

			              <td style="background-color: #ed1c24 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Reserved : '.$net_rerv_room.'</div></td>
			              <td></td>

			              <td style="background-color: #067139 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Inhouse : '.$net_inh_room.'</div></td>
			              <td></td>

			              <td style="background-color: #b97a57 !important;color: #fff !important;display: inline-block;padding: 7px;margin: 10px;"><div>Available : '.$net_avl_room.'</div></td>
			              <td></td>
			            </tr>
			        </tbody>
			    </table>';

			    $total_rooms = 0; 
			    $tot_rm_result = mysql_query("SELECT COUNT(*) FROM tbl_add_unit");
			    if($tot_rm_row = mysql_fetch_array($tot_rm_result)) {
			      $total_rooms = $tot_rm_row[0];
			    }

			    $chk_weeks = [];

			    $week_head_th = '';
			    $obk_rms_td = '';
			    $tot_rms_td = '';
			    $ina_rms_td = '';
			    $ooo_rms_td = '';
			    $act_rms_td = '';
			    $net_rms_td = '';
			    $resv_rms_td = '';
			    $ten_rms_td = '';
			    $inh_rms_td = '';
			    $ooo_at_rms_td = '';
			    $avl_rms_td = '';
			    if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
			      foreach ($ov_week_array as $wakey => $wavalue) {
			        if(gw_eq($ov_date , $wavalue)) {
			          $week_head_th.='<th style="background: #364978 !important;color: #fff !important;border: 1px solid;">
			            <span>'.$wakey.'</span>
			            <p style="font-size: 25px; margin-left: 10px;">'.gw_date('d', gw_strtotime($wavalue)).'</p>
			          </th>';
			        } else {
			          $week_head_th.='<th style="border: 1px solid;" class="gj_sv_hdng">
			            <span>'.$wakey.'</span>
			            <p style="font-size: 25px; margin-left: 10px;">'.gw_date('d', gw_strtotime($wavalue)).'</p>
			          </th>';
			        }

			        $ov_chk_date=gw_date('Y-m-d', gw_strtotime($wavalue));
			        $now=gw_date('Y-m-d', gw_strtotime($wavalue));
			        $ov_ctt_act_rooms = 0;
                    $tt_act_rms = []; 

                    $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                    while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                      $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry);
                      if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
                        if(isset($tt_act_rms[$ov_tot_rm_row['unit_id']]) && $tt_act_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $tt_act_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_ctt_act_rooms = gw_num($ov_ctt_act_rooms) + 1;
                        }
                      }
                    } 

                    $ov_ctenan_rooms = 0;

                    $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_ctenan_rooms = gw_num($ov_ctenan_rooms) + 1;
                        }
                      }
                    }

			        $ov_total_rooms = 0;
			        $tot_rms = []; 

			        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
			        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			          if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
			            $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
			            $ov_total_rooms = gw_num($ov_total_rooms) + 1;
			          }
			        }

			        if(isset($Occupancy_perc[$ov_chk_date]['tots']) && $Occupancy_perc[$ov_chk_date]['tots']) {
			          $Occupancy_perc[$ov_chk_date]['tots'] = gw_num($Occupancy_perc[$ov_chk_date]['tots']) + gw_num($ov_total_rooms); 
			        } else {
			          $Occupancy_perc[$ov_chk_date]['tots'] = $ov_total_rooms; 
			        }

			        $tot_rms_td.='<td style="border: 1px solid;">'.$ov_total_rooms.'</td>';

			        $ov_act_tt_rooms = 0;
			        $act_ztot_rms = []; 

			        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
			        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			          $ck_ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry);
			          if($ck_ov_tot_rm_row = mysql_fetch_array($ck_ov_tot_rm_result)) {  } else {
			            if(isset($act_ztot_rms[$ov_tot_rm_row['unit_id']]) && $act_ztot_rms[$ov_tot_rm_row['unit_id']]) { } else {
			              $act_ztot_rms[$ov_tot_rm_row['unit_id']] = 1;
			              $ov_act_tt_rooms = gw_num($ov_act_tt_rooms) + 1;
			            }
			          }
			        }

			        if(isset($Occupancy_perc[$ov_chk_date]['tt_avl']) && $Occupancy_perc[$ov_chk_date]['tt_avl']) {
                      $Occupancy_perc[$ov_chk_date]['tt_avl'] = gw_num($Occupancy_perc[$ov_chk_date]['tt_avl']) + gw_num($ov_act_tt_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tt_avl'] = $ov_act_tt_rooms; 
                    }

			        $act_rms_td.='<td style="border: 1px solid;">'.$ov_act_tt_rooms.'</td>';

			        $ov_ina_rooms = 0;
			        $ina_a_rms = []; 

			        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
			        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			          if(isset($ina_a_rms[$ov_tot_rm_row['unit_id']]) && $ina_a_rms[$ov_tot_rm_row['unit_id']]) { } else {
			            $ina_a_rms[$ov_tot_rm_row['unit_id']] = 1;
			            $ov_ina_rooms = gw_num($ov_ina_rooms) + 1;
			          }
			        }

			        $ina_rms_td.='<td style="border: 1px solid;">'.$ov_ina_rooms.'</td>';

			        $ov_ooo_rooms = 0;
			        $ooo_tzot_rms = []; 

			        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry);
			        while($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			          if(isset($ooo_tzot_rms[$ov_tot_rm_row['unit_id']]) && $ooo_tzot_rms[$ov_tot_rm_row['unit_id']]) { } else {
			            $ooo_tzot_rms[$ov_tot_rm_row['unit_id']] = 1;
			            $ov_ooo_rooms = gw_num($ov_ooo_rooms) + 1;
			          }
			        }

			        $ooo_rms_td.='<td style="border: 1px solid;">'.$ov_ooo_rooms.'</td>';

			        $ov_net_rooms = gw_num($ov_act_tt_rooms) - gw_num($ov_ina_rooms) - gw_num($ov_ooo_rooms);

                    if(isset($Occupancy_perc[$ov_chk_date]['net_rms']) && $Occupancy_perc[$ov_chk_date]['net_rms']) {
                      $Occupancy_perc[$ov_chk_date]['net_rms'] = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) + gw_num($ov_net_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['net_rms'] = $ov_net_rooms; 
                    }

			        $net_rms_td.='<td style="border: 1px solid;">'.$ov_net_rooms.'</td>';

			        $ov_resv_rooms = 0;

			        $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                    $rerv_result = mysql_query($resv_res_qry);
                    while($resv_row = mysql_fetch_array($rerv_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                            $ov_resv_rooms = gw_num($ov_resv_rooms) + 1;
                          }
                        }
                      }
                    }

			        if(isset($Occupancy_perc[$ov_chk_date]['resv']) && $Occupancy_perc[$ov_chk_date]['resv']) {
			          $Occupancy_perc[$ov_chk_date]['resv'] = gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($ov_resv_rooms); 
			        } else {
			          $Occupancy_perc[$ov_chk_date]['resv'] = $ov_resv_rooms; 
			        }

			        $resv_rms_td.='<td style="border: 1px solid;">
			          <span class="gj_res_sts">'.$ov_resv_rooms.'</span>
			        </td>';

			        $ov_tenan_rooms = 0;

			        $tenan_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                    $tenan_result = mysql_query($tenan_res_qry);
                    while($tenan_row = mysql_fetch_array($tenan_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$tenan_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      $row_contract= array();
                      if($row_history) {
                        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                        $row_contract = mysql_fetch_array($result_contract);
                      }

                      if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                        if(isset($row_contract['contract_check_out']) && gw_rel($now , '<=',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_tenan_rooms = gw_num($ov_tenan_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

			        if(isset($Occupancy_perc[$ov_chk_date]['tenan']) && $Occupancy_perc[$ov_chk_date]['tenan']) {
			          $Occupancy_perc[$ov_chk_date]['tenan'] = gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($ov_tenan_rooms); 
			        } else {
			          $Occupancy_perc[$ov_chk_date]['tenan'] = $ov_tenan_rooms; 
			        }

			        $ten_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
			          <span class="gj_ten_sts">'.$ov_tenan_rooms.'</span>
			        </td>';

			        $ov_inh_rooms = 0;

			        $inh_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." and $_g_cmplx_qry order by a.call_checklist_id DESC";
                    $inh_result = mysql_query($inh_res_qry);
                    while($inh_row = mysql_fetch_array($inh_result)){
                      $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$inh_row['call_checklist_id']);
                      $row_history = mysql_fetch_array($result_history);

                      $row_contract= array();
                      if($row_history) {
                        $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                        $row_contract = mysql_fetch_array($result_contract);
                      }

                      if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                        if(isset($row_contract['inhouse_status']) && gw_num($row_contract['inhouse_status']) == 1) {
                          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'");
                          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                              $ov_inh_rooms = gw_num($ov_inh_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

			        if(isset($Occupancy_perc[$ov_chk_date]['inh']) && $Occupancy_perc[$ov_chk_date]['inh']) {
			          $Occupancy_perc[$ov_chk_date]['inh'] = gw_num($Occupancy_perc[$ov_chk_date]['inh']) + gw_num($ov_inh_rooms); 
			        } else {
			          $Occupancy_perc[$ov_chk_date]['inh'] = $ov_inh_rooms; 
			        }

			        $inh_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
			          <span class="gj_inh_sts">'.$ov_inh_rooms.'</span>
			        </td>';

			        $at_ov_ooo_rooms = 0;

			        $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3".$ov_com_qry); 
			        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
			          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
			          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
			            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
			              $at_ov_ooo_rooms = gw_num($at_ov_ooo_rooms) + 1;
			            }
			          }
			        }

			        if(isset($Occupancy_perc[$ov_chk_date]['ooo']) && $Occupancy_perc[$ov_chk_date]['ooo']) {
			          $Occupancy_perc[$ov_chk_date]['ooo'] = gw_num($Occupancy_perc[$ov_chk_date]['ooo']) + gw_num($at_ov_ooo_rooms); 
			        } else {
			          $Occupancy_perc[$ov_chk_date]['ooo'] = $at_ov_ooo_rooms; 
			        }

			        $ooo_at_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
			          <span class="gj_ooo_sts">'.$at_ov_ooo_rooms.'</span>
			        </td>';

			        $ov_avl_rooms = 0;

			        /*$unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1".$ov_com_qry); 
			        while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
			          $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
			          if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
			            $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
			            if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
			              $ov_avl_rooms = $ov_avl_rooms + 1;
			            }
			          }
			        }*/

			        $ov_avl_rooms = gw_num($ov_net_rooms) - (gw_num($ov_resv_rooms) + gw_num($ov_tenan_rooms) + gw_num($ov_inh_rooms));

			        if(isset($Occupancy_perc[$ov_chk_date]['avl']) && $Occupancy_perc[$ov_chk_date]['avl']) {
			          $Occupancy_perc[$ov_chk_date]['avl'] = gw_num($Occupancy_perc[$ov_chk_date]['avl']) + gw_num($ov_avl_rooms); 
			        } else {
			          $Occupancy_perc[$ov_chk_date]['avl'] = $ov_avl_rooms; 
			        }

			        $avl_rms_td.='<td style="border: 1px solid;" class="gj_td_tenx">
			          <span class="gj_avl_sts">'.$ov_avl_rooms.'</span>
			        </td>';

			        if(gw_num($ov_avl_rooms) > 0) {
                        $obk_rms_td.= '<td></td>';
                  	} else {
                        $obk_rms_td.= '<td style="background: #f10710 !important;color: #fff !important; border: 1px solid;">Over Booked ('.$ov_avl_rooms.')</td>';
                  	}

			        gw_array_push($chk_weeks, $ov_chk_date);
			      } 
			    }

			    $occup_per_td='';
			    $net_occup_per_td='';
			    if(isset($Occupancy_perc) && gw_count($Occupancy_perc) != 0) {
			      foreach ($Occupancy_perc as $opkey => $opvalue) {
			        if(gw_in_array($opkey, $chk_weeks)) {
			          $resv_val = 0;
			          $tena_val = 0;
			          $inho_val = 0;
			          $oooo_val = 0;
			          $avla_val = 0;
			          $tota_val = 0;
			          $tact_val = 0;
			          $netr_val = 0;

			          if(isset($opvalue['tots']) && $opvalue['tots']) {
			            $tota_val = $opvalue['tots'];
			          }

			          if(isset($opvalue['tt_avl']) && $opvalue['tt_avl']) {
	                    $tact_val = $opvalue['tt_avl'];
	                  }

	                  	if(isset($opvalue['net_rms']) && $opvalue['net_rms']) {
	                      $netr_val = $opvalue['net_rms'];
	                    }

			          if(isset($opvalue['resv']) && $opvalue['resv']) {
			            $resv_val = $opvalue['resv'];
			          }

			          if(isset($opvalue['tenan']) && $opvalue['tenan']) {
			            $tena_val = $opvalue['tenan'];
			          }

			          if(isset($opvalue['inh']) && $opvalue['inh']) {
			            $inho_val = $opvalue['inh'];
			          }

			          if(isset($opvalue['ooo']) && $opvalue['ooo']) {
			            $oooo_val = $opvalue['ooo'];
			          }

			          if(isset($opvalue['avl']) && $opvalue['avl']) {
			            $avla_val = $opvalue['avl'];
			          }

			          // $tot_occ = (($tena_val + $inho_val) / ($tota_val - $oooo_val)) * 100;
			          // $tot_occ = (($tena_val) / ($tact_val - $inho_val)) * 100;
			          $tot_occ = (gw_div((gw_num($tena_val) + gw_num($inho_val)) , ($netr_val))) * 100;
			          $tot_occ = gw_number_format((float)$tot_occ, 2, '.', '') .'%'; 

			          $occup_per_td.= '<td style="border: 1px solid;"><span class="gj_occpan">'.$tot_occ.'</span></td>';

			          	$net_occ = (gw_div(($tena_val) , ($netr_val))) * 100;
                    	$net_occ = gw_number_format((float)$net_occ, 2, '.', '') .'%';
			          $net_occup_per_td.= '<td style="border: 1px solid;"><span class="gj_occpan">'.$net_occ.'</span></td>';
			        }
			      }
			    }

			    $occupancy_view_data='<div class="gj_occp_vw_sec" id="gj_occp_vw_sec">
			      <h3>Occupancy View</h3>

			      '.$gj_filt_val.'
			      <p></p>
			      '.$gj_net_val_div1.'
			      <p></p>
			      '.$gj_net_val_div2.'
			      <p></p>

			      <div class="gj_sty_vw_sec">
			        <table style="width: 100%; border: 1px solid;">
			          <thead>
			            <tr>
			              <th style="border:1px solid;background: #2b8556 !important;color: #fff !important;">
		                    <span>'.gw_date('M', gw_strtotime($ov_date)).'</span>
		                    <p style="font-size: 25px; margin-left: 10px;">'.gw_date('Y', gw_strtotime($ov_date)).'</p>
		                  </th>
			              '.$week_head_th.'
			            </tr>
			          </thead>

			          <tbody>
			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Active Rooms</span>
			              </td>

			              '.$act_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Inactive Rooms</span>
			              </td>

			              '.$ina_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>OOO</span>
			              </td>

			              '.$ooo_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Total Rooms</span>
			              </td>

			              '.$net_rms_td.'
			            </tr>

			            <tr>
			              <td colspan="8"></td>
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Reserved</span>
			              </td>

			              '.$resv_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Tenanted</span>
			              </td>

			              '.$ten_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Inhouse</span>
			              </td>

			              '.$inh_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Available Rooms</span>
			              </td>

			              '.$avl_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span></span>
			              </td>

			              '.$obk_rms_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Occupancy %</span>
			              </td>

			              '.$occup_per_td.'
			            </tr>

			            <tr>
			              <td style="background: #f79521 !important;color: #fff !important;font-weight: bold; border: 1px solid;">
			                <span>Net Occupancy %</span>
			              </td>

			              '.$net_occup_per_td.'
			            </tr>
			          </tbody>
			        </table>
			      </div>
			    </div>';

				$subject="Occupancy View";
		        $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
		        $headers.= "MIME-Version: 1.0\r\n";
		        $logo = WEB_URL."img/286-x-98.png";

		        $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 100%;margin: auto;position: relative;background-color: white;">
		            <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
		            <div style="padding: 20px;background-color: white;color: black;">
		                <h2 style="color: black;margin-top: 0px;">Occupancy View</h2>

		                <p></p>
		                '.$occupancy_view_data.'
		                <p></p>

		                <p>Thanks & Regards,</p>
		                <p><a href="'.WEB_URL.'" style="color: black;">Tkpay Support Team</a></p>
		            </div>
		        </div>';
		        // die();

		        if(mail($mail,$subject,$txt,$headers)) { 
		            $error = 1;
		        }
      		}
      	}
	}
}
echo $error;die();
?>