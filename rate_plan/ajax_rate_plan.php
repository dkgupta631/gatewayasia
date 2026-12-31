<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");

	$data = '';
	if(isset($_POST['type']) && $_POST['type'] == "get_rate_plans") {
		$data = '<option value="0"> Select Rate Plan</option>';
		if(isset($_POST['profile_id']) && $_POST['profile_id']) {
			$result = mysql_query("SELECT * from rate_plan where unit_profile_id = '" . (int) $_POST['profile_id']. "' AND status=1",$link);
			while($rows = mysql_fetch_array($result)){
				if(isset($_POST['rate_plan']) && gw_eq($_POST['rate_plan'] , $rows['rate_plan_id'])) {
					$data.= '<option selected value="'.$rows['rate_plan_id'].'"> '.$rows['rate_plan_name'].'</option>';
				} else {
					$data.= '<option value="'.$rows['rate_plan_id'].'"> '.$rows['rate_plan_name'].'</option>';
				}
			}
		}
	} else if(isset($_POST['type']) && $_POST['type'] == "get_contract_rate_plans") {
		$data = '<option value="0"> Select Rate Plan</option>';
		if(isset($_POST['profile_id']) && $_POST['profile_id']) {
			$result = mysql_query("SELECT * from rate_plan where unit_profile_id = '" . (int) $_POST['profile_id']. "' AND status=1",$link);
			while($rows = mysql_fetch_array($result)){
				if(isset($_POST['rate_plan']) && gw_eq($_POST['rate_plan'] , $rows['rate_plan_id'])) {
					$data.= '<option selected data-offer="'.$rows['offer_code'].'" value="'.$rows['rate_plan_id'].'"> '.$rows['rate_plan_name'].'-'.$rows['offer_code'].'-'.$rows['rate_plan_type'].'</option>';
				} else {
					$data.= '<option data-offer="'.$rows['offer_code'].'" value="'.$rows['rate_plan_id'].'"> '.$rows['rate_plan_name'].'-'.$rows['offer_code'].'-'.$rows['rate_plan_type'].'</option>';
				}
			}
		}
	} else if(isset($_POST['type']) && $_POST['type'] == "get_rate_plan_details") {
		$data = '';
		if(isset($_POST['rate_plan_id']) && $_POST['rate_plan_id']) {
			$result = mysql_query("SELECT * from rate_plan where rate_plan_id = '" . (int) $_POST['rate_plan_id']. "' AND status=1",$link);
			while($rows = mysql_fetch_array($result)){
				$pub_hol_data = '<h4>Public Holidays</h4>';
				$res_phol = mysql_query("SELECT * FROM public_holidays WHERE pub_active = 1 ORDER BY pub_holid_id DESC",$link);
              	while($phol = mysql_fetch_array($res_phol)) {
              		$phds = json_decode($rows['public_holiday'], true);
                  	if(gw_in_array($phol['pub_holid_id'], $phds)) {
                        $pub_hol_data.= '<p>'.$phol['pub_title'].'('.gw_date('d-m-Y', gw_strtotime($phol['pub_date'])).')</p>';
                  	}
              	}

				$profile_name = '------';
                $up_all_qry = mysql_query("SELECT a.* FROM unit_profiles as a WHERE a.unit_profile_id='$rows[unit_profile_id]'");
                if ($up_all_row = mysql_fetch_array($up_all_qry)) {
                  $profile_name = $up_all_row['profile_name'];
                }

                $rt_period = '';
                if(gw_num($rows['rate_period']) == 1) {
		            $rt_period = "Default";
	          	} else if(gw_num($rows['rate_period']) == 2) {
		            $rt_period = "Daily";
	          	} else if(gw_num($rows['rate_period']) == 3) {
		            $rt_period = "Weekly";
	          	} else if(gw_num($rows['rate_period']) == 4) {
		            $rt_period = "Monthly";
	          	} else { 
		            $rt_period = "-----";
	          	}

	          	$wk_trs = '';
	          	$wk_rt_res = mysql_query("SELECT a.* FROM weekly_rates as a WHERE a.rate_plan_id =".$rows['rate_plan_id']);
                          
              	while($wk_rt_row = mysql_fetch_array($wk_rt_res)){
              		$wk_trs.= '<tr>
                      <td>'.$wk_rt_row['week_day'].'</td>
                      <td>$ '.$wk_rt_row['week_base_rate'].'</td>
                      <td>$ '.$wk_rt_row['week_adult_rate'].'</td>
                      <td>$ '.$wk_rt_row['week_child_rate'].'</td>
                      <td>$ '.$wk_rt_row['week_pet_rate'].'</td>
                      <td>$ '.$wk_rt_row['week_extra_rate'].'</td>
                    </tr>';
              	}

              	$wk_re_dets = '';
	          	if(gw_num($rows['rate_period']) == 3) {
	          		$wk_re_dets = '<div class="row">
                    <div class="col-md-12">
                      <table class="table table-bordered table-striped dt-responsive gj_wk_rt_tbl">
                        <thead>
                          <tr>
                            <th>Day</th>
                            <th>Base Rate</th>
                            <th>Adult Rate</th>
                            <th>Child Rate</th>
                            <th>Pet Rate</th>
                            <th>Extra Rate</th>
                          </tr>
                        </thead>
                        <tbody>
                          '.$wk_trs.'
                        </tbody>
                      </table>
                    </div>
                  </div>';
	          	}

              	$bl_dts = '';
	          	$selectbd = mysql_query("SELECT a.* FROM block_dates as a WHERE a.rate_plan_id =".$rows['rate_plan_id']);
                          
              	while($bl_dt_row = mysql_fetch_array($selectbd)){
              		$bl_dts.= '<p>'.gw_date('d-m-Y', gw_strtotime($bl_dt_row['block_date'])).'</p>';
              	}

	          	$bl_dts_dets = '<div class="col-md-12">
	          		<h4>Block Dates</h4>
                    '.$bl_dts.'
                </div>';

				$data.='<div class="row col-md-12">
					<div class="col-md-12">
						<h4>Basic Details</h4>
					</div>

					<div class="col-md-4">
			            <p class="gj_vw_con_rt_p_para">Offer Code : '.$rows['offer_code'].'</p>
			        </div>

			        <div class="col-md-4">
	                    <p class="gj_vw_rt_p_para">Rate Period :  '.$rt_period.'</p>
	                </div>

	                <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Start Date :  '.gw_date('d-m-Y', gw_strtotime($rows['start_date'])).'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">End Date :  '.gw_date('d-m-Y', gw_strtotime($rows['end_date'])).'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Base Rate : $ '.gw_number_format((float)$rows['base_rate'], 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Adult Rate : $ '.gw_number_format((float)$rows['add_adult'], 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Child Rate : $ '.gw_number_format((float)$rows['add_child'], 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Pet Rate : $ '.gw_number_format((float)$rows['add_pets'], 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Extra Rate : $ '.gw_number_format((float)$rows['add_extra'], 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-12">
                        <p class="gj_vw_rt_p_para">Remarks : '.$rows['remarks'].'</p>
                    </div>

                    <div class="col-md-12">
                        '.$wk_re_dets.'
                    </div>

                    <div class="col-md-12">
                        '.$pub_hol_data.'
                    </div>

                    '.$bl_dts_dets.'
                </div>';
			}
		}
	} else if(isset($_POST['type']) && $_POST['type'] == "rate_plan_calculation") {
		$data = array('error' => '0', 'data' => '', 'total' => 0.00);
		$cal_data = '';
		$rows = [];
		$tot_rate = 0.00;
		$base_rate = 0.0;
		$adult_rate = 0.0;
		$child_rate = 0.0;
		$pet_rate = 0.0;
		$extra_rate = 0.0;
		$no_adult = 0;
		$no_child = 0;
		$no_pets = 0;

		if(isset($_POST['contract_rate_plan_profile']) && $_POST['contract_rate_plan_profile']) {
			$result = mysql_query("SELECT * from rate_plan where rate_plan_id = '" . (int) $_POST['contract_rate_plan_profile']. "' AND status=1",$link);
			if($rows = mysql_fetch_array($result)){
				if($rows['base_rate']) {
					$base_rate = $rows['base_rate'];
				}

				if($rows['add_adult']) {
					$adult_rate = $rows['add_adult'];
				}

				if($rows['add_child']) {
					$child_rate = $rows['add_child'];
				}

				if($rows['add_pets']) {
					$pet_rate = $rows['add_pets'];
				}

				if($rows['add_extra']) {
					$extra_rate = $rows['add_extra'];
				}

				$wk_rt_res = mysql_query("SELECT a.* FROM weekly_rates as a WHERE a.rate_plan_id =".$rows['rate_plan_id']);
                          
          		$week_base_rate = 0;
          		$week_adult_rate = 0;
          		$week_child_rate = 0;
          		$week_pet_rate = 0;
          		$week_extra_rate = 0;
              	while($wk_rt_row = mysql_fetch_array($wk_rt_res)){
          			$week_base_rate = gw_num($week_base_rate) + gw_num($wk_rt_row['week_base_rate']);
          			$week_adult_rate = gw_num($week_adult_rate) + gw_num($wk_rt_row['week_adult_rate']);
          			$week_child_rate = gw_num($week_child_rate) + gw_num($wk_rt_row['week_child_rate']);
          			$week_pet_rate = gw_num($week_pet_rate) + gw_num($wk_rt_row['week_pet_rate']);
          			$week_extra_rate = gw_num($week_extra_rate) + gw_num($wk_rt_row['week_extra_rate']);
              	}

              	if($week_base_rate) {
              		$base_rate = $week_base_rate;
              	}

              	if($week_adult_rate) {
              		$adult_rate = $week_adult_rate;
              	}

              	if($week_child_rate) {
              		$child_rate = $week_child_rate;
              	}

              	if($week_pet_rate) {
              		$pet_rate = $week_pet_rate;
              	}

              	if($week_extra_rate) {
              		$extra_rate = $week_extra_rate;
              	}
			}
		}

		if(isset($_POST['no_adult']) && $_POST['no_adult']) {
			$no_adult = $_POST['no_adult'];
		}

		if(isset($_POST['no_child']) && $_POST['no_child']) {
			$no_child = $_POST['no_child'];
		}

		if(isset($_POST['no_pets']) && $_POST['no_pets']) {
			$no_pets = $_POST['no_pets'];
		}

		$tot_adult_rate = gw_num($no_adult) * gw_num($adult_rate);

		$tot_child_rate = gw_num($no_child) * gw_num($child_rate);

		$tot_pet_rate = gw_num($no_pets) * gw_num($pet_rate);

		if(isset($_POST['contract_notification']) && gw_num($_POST['contract_notification']) == 1) {
			if(isset($_POST['contract_rate_type']) && gw_num($_POST['contract_rate_type']) == 1) {
				if(isset($_POST['daily_room_rate']) && $_POST['daily_room_rate']) {
					$tot_rate = $_POST['daily_room_rate'];
				}				
			} else if(isset($_POST['contract_rate_type']) && gw_num($_POST['contract_rate_type']) == 2) {
				$tot_rate = gw_num($base_rate) + gw_num($tot_adult_rate) + gw_num($tot_child_rate) + gw_num($tot_pet_rate) + gw_num($extra_rate);
				$tot_rate = gw_round($tot_rate, 2);

				$cal_data.='<div class="row col-md-12">
					<div class="col-md-12">
						<h4>Calculated Rate</h4>
					</div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Base Rate : $ '.gw_number_format((float)$base_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Adult Rate : $ '.gw_number_format((float)$tot_adult_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Child Rate : $ '.gw_number_format((float)$tot_child_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Pet Rate : $ '.gw_number_format((float)$tot_pet_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Extra Rate : $ '.gw_number_format((float)$extra_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Room Rent : $ '.gw_number_format((float)$tot_rate, 2, '.', ',').'</p>
                    </div>
                </div>';
			} 
			
			$data = array('error' => '0', 'data' => $cal_data, 'total' => $tot_rate);
		} else if(isset($_POST['contract_notification']) && gw_num($_POST['contract_notification']) == 2) {
			if(isset($_POST['contract_rate_type']) && gw_num($_POST['contract_rate_type']) == 1) {
				if(isset($_POST['weekly_room_rate']) && $_POST['weekly_room_rate']) {
					$tot_rate = $_POST['weekly_room_rate'];
				}				
			} else if(isset($_POST['contract_rate_type']) && gw_num($_POST['contract_rate_type']) == 2) {
				$tot_rate = gw_num($base_rate) + gw_num($tot_adult_rate) + gw_num($tot_child_rate) + gw_num($tot_pet_rate) + gw_num($extra_rate);
				$tot_rate = gw_round($tot_rate, 2);

				$cal_data.='<div class="row col-md-12">
					<div class="col-md-12">
						<h4>Calculated Rate</h4>
					</div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Base Rate : $ '.gw_number_format((float)$base_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Adult Rate : $ '.gw_number_format((float)$tot_adult_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Child Rate : $ '.gw_number_format((float)$tot_child_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Pet Rate : $ '.gw_number_format((float)$tot_pet_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Extra Rate : $ '.gw_number_format((float)$extra_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Room Rent : $ '.gw_number_format((float)$tot_rate, 2, '.', ',').'</p>
                    </div>
                </div>';
			} 
			
			$data = array('error' => '0', 'data' => $cal_data, 'total' => $tot_rate);
		} else if(isset($_POST['contract_notification']) && gw_num($_POST['contract_notification']) == 3) {
			if(isset($_POST['contract_rate_type']) && gw_num($_POST['contract_rate_type']) == 1) {
				if(isset($_POST['monthly_room_rate']) && $_POST['monthly_room_rate']) {
					$tot_rate = $_POST['monthly_room_rate'];
				}				
			} else if(isset($_POST['contract_rate_type']) && gw_num($_POST['contract_rate_type']) == 2) {
				$tot_rate = gw_num($base_rate) + gw_num($tot_adult_rate) + gw_num($tot_child_rate) + gw_num($tot_pet_rate) + gw_num($extra_rate);
				$tot_rate = gw_round($tot_rate, 2);

				$cal_data.='<div class="row col-md-12">
					<div class="col-md-12">
						<h4>Calculated Rate</h4>
					</div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Base Rate : $ '.gw_number_format((float)$base_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Adult Rate : $ '.gw_number_format((float)$tot_adult_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Child Rate : $ '.gw_number_format((float)$tot_child_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Pet Rate : $ '.gw_number_format((float)$tot_pet_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Extra Rate : $ '.gw_number_format((float)$extra_rate, 2, '.', ',').'</p>
                    </div>

                    <div class="col-md-4">
                        <p class="gj_vw_rt_p_para">Room Rent : $ '.gw_number_format((float)$tot_rate, 2, '.', ',').'</p>
                    </div>
                </div>';
			} 
			
			$data = array('error' => '0', 'data' => $cal_data, 'total' => $tot_rate);
		}

		echo json_encode($data);die();
	}

	echo $data;
?>