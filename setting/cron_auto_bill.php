<?php require_once __DIR__ . '/../php_compat.php';
    include('../config.php');

    session_start();

    $subject='Invoice Details';
    $message='';

    $result = mysql_query("SELECT b.*,e.* FROM tbl_contract e left join tbl_checklist_history a on a.checlist_his_id = e.contract_booking_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id",$link);


    while($row = mysql_fetch_array($result)){
      $bill_dets = '';
      $sel_bill_cycle=mysql_query("SELECT * FROM contract_billing WHERE contract_id='".$row['contract_id']."'",$link); 
      $bill_act_st_dt = '';
      $bill_act_ed_dt = '';
      while($row_bill_cycle = mysql_fetch_array($sel_bill_cycle)){
        if(gw_num($row_bill_cycle['is_active']) == 1) {
          if($row_bill_cycle['billing_from']) {
            $bill_act_st_dt = gw_date('Y-m-d', gw_strtotime($row_bill_cycle['billing_from']));
          }

          if($row_bill_cycle['billing_to']) {
            $bill_act_ed_dt = gw_date('Y-m-d', gw_strtotime($row_bill_cycle['billing_to']));
          }
        }

        $rent_type = '';
        if(gw_num($row_bill_cycle['billing_daily_rate']) == 1) {
          $rent_type = 'Daily Rent';
        } else if(gw_num($row_bill_cycle['billing_daily_rate']) == 2) {
          $rent_type = 'Monthly Rent';
        }

        $bill_dets.='<tr>
          <td style="border: 1px solid;">'.$row_bill_cycle['billing_unit_no'].'</td>
          <td style="border: 1px solid;">'.gw_date('Y-m-d', gw_strtotime($row_bill_cycle['billing_from'])).'</td>
          <td style="border: 1px solid;">'.gw_date('Y-m-d', gw_strtotime($row_bill_cycle['billing_to'])).'</td>
          <td style="border: 1px solid;">'.$rent_type.'</td>
          <td style="border: 1px solid;">'.$row_bill_cycle['billing_monthly_contract_rent'].'</td>
          <td style="border: 1px solid;">'.$row_bill_cycle['billing_remark'].'</td>
          <td style="border: 1px solid;">'.$row_bill_cycle['bill_sts'].'</td>
        </tr>';
      }

      $bill_all_dets = '<div class="row">
        <div class="col-md-12">
          <table style="border: 1px solid;" class="table table-bordered table-striped dt-responsive gj_wk_rt_tbl">
            <thead>
              <tr>
                <th style="border: 1px solid;" style="border: 1px solid;">Unit No</th>
                <th style="border: 1px solid;" style="border: 1px solid;">From Date</th>
                <th style="border: 1px solid;" style="border: 1px solid;">To Date</th>
                <th style="border: 1px solid;" style="border: 1px solid;">Rent Type</th>
                <th style="border: 1px solid;" style="border: 1px solid;">Rent Rate</th>
                <th style="border: 1px solid;" style="border: 1px solid;">Remarks</th>
                <th style="border: 1px solid;" style="border: 1px solid;">Status</th>
              </tr>
            </thead>
            <tbody>
              '.$bill_dets.'
            </tbody>
          </table>
        </div>
      </div>';

      $rpn_dets = '';
      $rpn_st_dt = '';
      $rpn_ed_dt = '';
      $week_rates = [];
      $result_rpn = mysql_query("SELECT * from rate_plan where rate_plan_id = '" . (int) $row['contract_rate_plan_profile']. "' AND status = 1",$link);
      if($rows_rpn = mysql_fetch_array($result_rpn)){
        if($rows_rpn['start_date']) {
          $rpn_st_dt = gw_date('Y-m-d', gw_strtotime($rows_rpn['start_date']));
        }

        if($rows_rpn['end_date']) {
          $rpn_ed_dt = gw_date('Y-m-d', gw_strtotime($rows_rpn['end_date']));
        }

        $wk_trs = '';
        $wr_res = mysql_query("SELECT * from weekly_rates where rate_plan_id = " . (int) $rows_rpn['rate_plan_id'],$link);
        while($wr_row = mysql_fetch_array($wr_res)){
          $week_rates[] = $wr_row;

          $wk_trs.= '<tr>
            <td style="border: 1px solid;">'.$wr_row['week_day'].'</td>
            <td style="border: 1px solid;">$ '.$wr_row['week_base_rate'].'</td>
            <td style="border: 1px solid;">$ '.$wr_row['week_adult_rate'].'</td>
            <td style="border: 1px solid;">$ '.$wr_row['week_child_rate'].'</td>
            <td style="border: 1px solid;">$ '.$wr_row['week_pet_rate'].'</td>
            <td style="border: 1px solid;">$ '.$wr_row['week_extra_rate'].'</td>
          </tr>';
        }

        $profile_name = '------';
        $up_all_qry = mysql_query("SELECT a.* FROM unit_profiles as a WHERE a.unit_profile_id='$rows_rpn[unit_profile_id]'");
        if ($up_all_row = mysql_fetch_array($up_all_qry)) {
          $profile_name = $up_all_row['profile_name'];
        }

        $rt_period = '';
        if(gw_num($rows_rpn['rate_period']) == 1) {
          $rt_period = "Default";
        } else if(gw_num($rows_rpn['rate_period']) == 2) {
          $rt_period = "Daily";
        } else if(gw_num($rows_rpn['rate_period']) == 3) {
          $rt_period = "Weekly";
        } else if(gw_num($rows_rpn['rate_period']) == 4) {
          $rt_period = "Monthly";
        } else { 
          $rt_period = "-----";
        }

        $wk_re_dets = '';
        if(gw_num($rows_rpn['rate_period']) == 3) {
          $wk_re_dets = '<div class="row">
              <div class="col-md-12">
                <table style="border: 1px solid;" class="table table-bordered table-striped dt-responsive gj_wk_rt_tbl">
                  <thead>
                    <tr>
                      <th style="border: 1px solid;">Day</th>
                      <th style="border: 1px solid;">Base Rate</th>
                      <th style="border: 1px solid;">Adult Rate</th>
                      <th style="border: 1px solid;">Child Rate</th>
                      <th style="border: 1px solid;">Pet Rate</th>
                      <th style="border: 1px solid;">Extra Rate</th>
                    </tr>
                  </thead>
                  <tbody>
                    '.$wk_trs.'
                  </tbody>
                </table>
              </div>
            </div>';
        }

        $rpn_dets='<div style="border: 1px solid;padding: 10px;width: 100%;overflow: hidden;">
          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_con_rt_p_para">Offer Code : '.$rows_rpn['offer_code'].'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Rate Period :  '.$rt_period.'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Start Date :  '.gw_date('d-m-Y', gw_strtotime($rows_rpn['start_date'])).'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">End Date :  '.gw_date('d-m-Y', gw_strtotime($rows_rpn['end_date'])).'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Base Rate : $ '.gw_number_format((float)$rows_rpn['base_rate'], 2, '.', ',').'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Adult Rate : $ '.gw_number_format((float)$rows_rpn['add_adult'], 2, '.', ',').'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Child Rate : $ '.gw_number_format((float)$rows_rpn['add_child'], 2, '.', ',').'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Pet Rate : $ '.gw_number_format((float)$rows_rpn['add_pets'], 2, '.', ',').'</p>
          </div>

          <div style="border: 1px solid;padding: 10px;width: 25%;float: left;">
              <p class="gj_vw_rt_p_para">Extra Rate : $ '.gw_number_format((float)$rows_rpn['add_extra'], 2, '.', ',').'</p>
          </div>

          <p style="width: 100%;overflow: hidden;"></p>

          <div style="border: 1px solid;padding: 10px;width: 100%;float: left;">
              <p class="gj_vw_rt_p_para">Remarks : '.$rows_rpn['remarks'].'</p>
          </div>

          <p style="width: 100%;overflow: hidden;"></p>

          <div style="border: 1px solid;padding: 10px;width: 100%;float: left;">
              '.$wk_re_dets.'
          </div>
        </div>';
      }

      if($bill_act_st_dt && $rpn_st_dt && $bill_act_ed_dt && $rpn_ed_dt && (gw_rel($bill_act_st_dt , '<=',  $rpn_st_dt)) && (gw_rel($bill_act_ed_dt , '>=',  $rpn_ed_dt))) {
        $ok_cron = 0;
        if(gw_num($row['contract_notification']) == 1) {
          $ok_cron = 1;
          $subject = "Daily Invoice Notification";
        } else if(gw_num($row['contract_notification']) == 2) {
          $subject = "Weekly Invoice Notification";
          if(isset($week_rates) && gw_count($week_rates) != 0) {
            foreach ($week_rates as $key => $value) {
              if(gw_eq($value['week_day'] , gw_date('D'))) {
                $ok_cron = 1;
              }
            }
          }
        } else if(gw_num($row['contract_notification']) == 3) {
          $subject = "Monthly Invoice Notification";
          if(isset($row['monthly_notif_date']) && $row['monthly_notif_date']) { } else {
            $row['monthly_notif_date'] = gw_date('Y-m-d');
          }

          $last_not_date = gw_date('Y-m-d', gw_strtotime($row['monthly_notif_date']));
          $last_not_mon = gw_date('m', gw_strtotime($row['monthly_notif_date']));
          if(gw_rel(gw_date('m') , '>=',  $last_not_mon)) {
            $ok_cron = 1;
            $sql = "UPDATE tbl_contract SET monthly_notif_date='".gw_date('Y-m-d')."' WHERE contract_id='".$row['contract_id']."'";

            if(mysql_query($sql,$link)){
              $con_up_0k = 1;
            }
          }
        }

        if(gw_num($ok_cron) == 1) {
          $message.='<p>Contract : '.$row['contreact_ref_no'].'</p>
          <div>'.$bill_all_dets.'</div>
          <p></p>
          <div>'.$rpn_dets.'</div>
          <p></p>';
        }
      }
    }
    
    if($message) {
      $result_cron = mysql_query("SELECT * from individual_cron_job_settings a WHERE is_active=1 Order By ind_setting_id ASC",$link);
      while($row_cron = mysql_fetch_array($result_cron)) {
          $role_id=$row_cron['role_id'];
          $role_user=$row_cron['role_user'];
          $reports=$row_cron['reports'];
          $is_active=$row_cron['is_active'];
          $ind_setting_id=$row_cron['ind_setting_id'];

          $role_email='';
          if(gw_num($role_id) == 1) {
            $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
          } else if(gw_num($role_id) == 2) {
            $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
          } else if(gw_num($role_id) == 3) {
            $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
          } else if(gw_num($role_id) == 4) {
            $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
          }

          if($res = mysql_fetch_array($qry)) {
            $role_email = $res['u_email'];
          }

          if(isset($role_email) && $role_email) {
              $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
              $headers.= "MIME-Version: 1.0\r\n";
              $logo = WEB_URL."img/286-x-98.png";

              $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 100%;margin: auto;position: relative;background-color: white;">
                  <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                  <div style="padding: 20px;background-color: white;color: black;">
                      <h2 style="color: black;margin-top: 0px;">'.$subject.'</h2>

                      <p></p>
                      '.$message.'
                      <p></p>

                      <p>Thanks & Regards,</p>
                      <p><a href="'.WEB_URL.'" style="color: black;">Tkpay Support Team</a></p>
                  </div>
              </div>';
              // die();

              if(mail($role_email,$subject,$txt,$headers)) { 
                  $sr = 1;
                  echo $msg="Mail Send Successfully";
              }
          }
      }
    }
?>


