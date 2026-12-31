<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "house_keeping/add_hkrs_staff_assign.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$t_sts = array('1' => 'Open','2' => 'Closed');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$hkrs_sasgn_id='';
$hkrs_staff='';
$updated_at=gw_date("Y-m-d H:i:s");

if(isset($_POST['hkrs_staff'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['hkrs_staff']) && $_POST['hkrs_staff']) { } else {
      $_POST['hkrs_staff'] = 0;
    }

    // print_r($ckn_code);
    // echo "<br>";
    // echo $asnstf_module_code;
    // print_r($n_code);
    // die();


    if($_POST['hkrs_sasgn_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Staff Assign'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO hkrs_staff_assign_table(hkrs_staff,updated_at) values('$_POST[hkrs_staff]','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();    
            // $last_id = 1;    
            foreach ($_POST['hkrs_sasgn_complex'] as $key => $value) {
              $asnstf_item=gw_count($_POST['hkrs_sasgn_complex'][$key]);
              $hkrs_sasgn_complex=$_POST['hkrs_sasgn_complex'][$key];
              $hkrs_sasgn_subdivision=$_POST['hkrs_sasgn_subdivision'][$key];
              $hkrs_sasgn_unit=$_POST['hkrs_sasgn_unit'][$key];

              $asnstf_nxt_item=gw_count($_POST['hkrs_sasgn_day'][$key]);
              $hkrs_sasgn_day=$_POST['hkrs_sasgn_day'][$key];
              $hkrs_sasgn_from_to=$_POST['hkrs_sasgn_from_to'][$key];
              // print_r($hkrs_sasgn_day);
              // print_r($hkrs_sasgn_complex);

              if($asnstf_item) {              
                // print_r($_FILES);
                // print_r($_POST['invoice_item_type'][0]);
                // die();
                      
                for($i=0;gw_rel($i, '<', $asnstf_item);$i++) {
                    if($hkrs_sasgn_complex[$i]!='') {  
                        $item_sql = "INSERT INTO `hkrs_sassign_dets_table`(hkrs_sasgn_id,hkrs_sasgn_complex,hkrs_sasgn_subdivision,hkrs_sasgn_unit) VALUES ('".$last_id."','".$hkrs_sasgn_complex[$i]."','".$hkrs_sasgn_subdivision[$i]."','".$hkrs_sasgn_unit[$i]."')";
                        // echo $item_sql;
                        // die();
                        $result_itm_qry=mysql_query($item_sql,$link); 

                        $hkrs_sasgn_det_id = mysql_insert_id(); 

                        for($j=0;gw_rel($j, '<', $asnstf_nxt_item);$j++) {
                            if($hkrs_sasgn_day[$j]!='') {
                              if($hkrs_sasgn_from_to[$j]) { } else {
                                $hkrs_sasgn_from_to[$j] = 0;
                              }

                              $itm_sql = "INSERT INTO `hkrs_sassign_time_table`(hkrs_sasgn_det_id,hkrs_sasgn_id,hkrs_sasgn_day,hkrs_sasgn_from_to) VALUES ('".$hkrs_sasgn_det_id."','".$last_id."','".$hkrs_sasgn_day[$j]."','".$hkrs_sasgn_from_to[$j]."')";
                              // echo $itm_sql;
                              // die();
                              $result_itm_qry=mysql_query($itm_sql,$link);
                            }  
                        }
                    }  
                }
              }
            }

            $msg="Added Successfully";
            $a_url = WEB_URL . 'house_keeping/hkrs_staff_assign_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Staff Assign'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE hkrs_staff_assign_table SET hkrs_staff = '$_POST[hkrs_staff]',updated_at='$updated_at' WHERE hkrs_sasgn_id='$_POST[hkrs_sasgn_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            // print_r($_FILES);
            // print_r($_POST);
            // die();

            $sqlx= "DELETE FROM `hkrs_sassign_dets_table` WHERE hkrs_sasgn_id = ".$_POST['hkrs_sasgn_id'];
            mysql_query($sqlx,$link);
            $sqlxx= "DELETE FROM `hkrs_sassign_time_table` WHERE hkrs_sasgn_id = ".$_POST['hkrs_sasgn_id'];
            mysql_query($sqlxx,$link);
                  
            $last_id = $_POST['hkrs_sasgn_id'];    
            // $last_id = 1;    
            foreach ($_POST['hkrs_sasgn_complex'] as $key => $value) {
              $asnstf_item=gw_count($_POST['hkrs_sasgn_complex'][$key]);
              $hkrs_sasgn_complex=$_POST['hkrs_sasgn_complex'][$key];
              $hkrs_sasgn_subdivision=$_POST['hkrs_sasgn_subdivision'][$key];
              $hkrs_sasgn_unit=$_POST['hkrs_sasgn_unit'][$key];

              $asnstf_nxt_item=gw_count($_POST['hkrs_sasgn_day'][$key]);
              $hkrs_sasgn_day=$_POST['hkrs_sasgn_day'][$key];
              $hkrs_sasgn_from_to=$_POST['hkrs_sasgn_from_to'][$key];
              // print_r($hkrs_sasgn_day);
              // print_r($hkrs_sasgn_complex);

              if($asnstf_item) {              
                // print_r($_FILES);
                // print_r($_POST['invoice_item_type'][0]);
                // die();
                      
                for($i=0;gw_rel($i, '<', $asnstf_item);$i++) {
                    if($hkrs_sasgn_complex[$i]!='') {  
                        $item_sql = "INSERT INTO `hkrs_sassign_dets_table`(hkrs_sasgn_id,hkrs_sasgn_complex,hkrs_sasgn_subdivision,hkrs_sasgn_unit) VALUES ('".$last_id."','".$hkrs_sasgn_complex[$i]."','".$hkrs_sasgn_subdivision[$i]."','".$hkrs_sasgn_unit[$i]."')";
                        // echo $item_sql;
                        // die();
                        $result_itm_qry=mysql_query($item_sql,$link); 

                        $hkrs_sasgn_det_id = mysql_insert_id(); 

                        for($j=0;gw_rel($j, '<', $asnstf_nxt_item);$j++) {
                            if($hkrs_sasgn_day[$j]!='') {
                              if($hkrs_sasgn_from_to[$j]) { } else {
                                $hkrs_sasgn_from_to[$j] = 0;
                              }

                              $itm_sql = "INSERT INTO `hkrs_sassign_time_table`(hkrs_sasgn_det_id,hkrs_sasgn_id,hkrs_sasgn_day,hkrs_sasgn_from_to) VALUES ('".$hkrs_sasgn_det_id."','".$last_id."','".$hkrs_sasgn_day[$j]."','".$hkrs_sasgn_from_to[$j]."')";
                              // echo $itm_sql;
                              // die();
                              $result_itm_qry=mysql_query($itm_sql,$link);
                            }  
                        }
                    }  
                }
              }
            }
            // die();

            $msg="Updated Successfully";
            $a_url = WEB_URL . 'house_keeping/hkrs_staff_assign_list.php?m=up';
            header("Location: $a_url");
        } else {
            $msg="Error in Update";
        }
    }
}

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}


if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM hkrs_staff_assign_table WHERE hkrs_sasgn_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $hkrs_sasgn_id=$rowcheck['hkrs_sasgn_id'];
  $hkrs_staff=$rowcheck['hkrs_staff'];

    $form_url = WEB_URL . "house_keeping/add_hkrs_staff_assign.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>HKRS Staff Assignment</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Assign HKRS Staff </li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "house_keeping/hkrs_staff_assign_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_asnstf_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="asnstf_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="hkrs_sasgn_id" value="<?php echo $hkrs_sasgn_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_asnstf_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'HKRS Staff Assign Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_asnstf_sec1" id="gj_asnstf_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="hkrs_staff">HK Staff :</label>

                                <select name="hkrs_staff" id="hkrs_staff">
                                    <option value="0"> Select Staff</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM staff Where role_id=10 ORDER BY staff_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['staff_id'] ?>" <?php if(gw_eq($hkrs_staff , $stype['staff_id'])){echo 'selected';}?> > <?php echo $stype['s_name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_asnstf_unt_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Staff Assignment';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_asnstf_unt_sec">
                          <div class="gj_asnsft_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Complex</th>
                                        <th>Sub Division</th>
                                        <th>Unit</th>
                                        <th><button type="button" class="btn btn-primary gj_asnstf_add_but">Add</button></th>
                                    </tr>
                                </thead>

                                <tbody class="gj_asnstf_tbdy">
                                  <script>var length = 0;</script> 
                                  <?php
                                    $cii = 0; 
                                    if(isset($hkrs_sasgn_id) && $hkrs_sasgn_id) { 
                                    $result_asn_csu = mysql_query("SELECT a.* FROM hkrs_sassign_dets_table as a WHERE a.hkrs_sasgn_id=".$hkrs_sasgn_id);
                                    while($res_asn_csu = mysql_fetch_array($result_asn_csu)) { $cii = gw_num($cii) + 1;
                                       ?>
                                       <script>length = length + 1;</script> 

                                      <tr class="gj_asn_csu_tr">
                                        <td class="gj_asnstf_com_td">
                                          <input type="hidden" name="length[<?php echo $cii; ?>][]" value="<?php echo $cii; ?>" class="gj_len_val">
                                          <select name="hkrs_sasgn_complex[<?php echo $cii; ?>][]" class="asnstf_module_complex">
                                              <option value="0"> Select Complex</option>
                                              <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                              while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                                  <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($res_asn_csu['hkrs_sasgn_complex'] , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                              <?php } ?>
                                          </select>
                                        </td>

                                        <td class="gj_asnstf_sud_td">
                                          <select name="hkrs_sasgn_subdivision[<?php echo $cii; ?>][]" class="asnstf_module_subdivis">
                                              <option value="0"> Select Sub Division</option>
                                              <?php $result_sud = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$res_asn_csu['hkrs_sasgn_complex']."'",$link);
                                              while($row_sud = mysql_fetch_array($result_sud)) { ?>
                                                  <option value="<?php echo $row_sud['building_floor_id'] ?>" <?php if(gw_eq($res_asn_csu['hkrs_sasgn_subdivision'] , $row_sud['building_floor_id'])){echo 'selected';}?> > <?php echo $row_sud['floor_no']; ?> </option>
                                              <?php } ?>
                                          </select>
                                        </td>

                                        <td class="gj_asnstf_unt_td">
                                          <select name="hkrs_sasgn_unit[<?php echo $cii; ?>][]" class="asnstf_module_unit">
                                              <option value="0"> Select Unit</option>
                                              <?php $result_unt = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.building_floor_id = ".$res_asn_csu['hkrs_sasgn_subdivision'],$link);
                                              while($row_unt = mysql_fetch_array($result_unt)) { ?>
                                                  <option value="<?php echo $row_unt['uid'] ?>" <?php if(gw_eq($res_asn_csu['hkrs_sasgn_unit'] , $row_unt['uid'])){echo 'selected';}?> > <?php echo $row_unt['unit_no']; ?> </option>
                                              <?php } ?>
                                          </select>
                                        </td>

                                        <td class="gj_asnstf_del_td"><i class="fa fa-trash-o gj_asnstf_del"></i> </td>
                                      </tr>

                                      <tr class="gj_asn_time_tr">
                                        <input type="hidden" name="d_length[<?php echo $cii; ?>][]" value="<?php echo $cii; ?>" class="gj_dlen_val">
                                        <td colspan="4">
                                          <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Assign Day</th>
                                                    <th>Timeslot</th>
                                                    <th><button type="button" class="btn btn-primary gj_asntime_add_but">Add</button></th>
                                                </tr>
                                            </thead>

                                            <tbody class="gj_asntime_tbdy">
                                              <?php 
                                                if((isset($hkrs_sasgn_id) && $hkrs_sasgn_id) && (isset($res_asn_csu['hkrs_sasgn_det_id']) && $res_asn_csu['hkrs_sasgn_det_id'])) { 
                                                $result_asn_time = mysql_query("SELECT a.* FROM hkrs_sassign_time_table as a WHERE a.hkrs_sasgn_det_id=".$res_asn_csu['hkrs_sasgn_det_id']);
                                                while($res_asn_time = mysql_fetch_array($result_asn_time)) { 
                                                   ?>

                                                  <tr class="gj_asnst_time_tr">
                                                    <td>
                                                      <select name="hkrs_sasgn_day[<?php echo $cii; ?>][]" class="gj_hkrs_sasgn_day">
                                                          <option value="0"> Select Day</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Sunday") { echo "selected"; } ?> value="Sunday"> Sunday</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Monday") { echo "selected"; } ?> value="Monday"> Monday</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Tuesday") { echo "selected"; } ?> value="Tuesday"> Tuesday</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Wednesday") { echo "selected"; } ?> value="Wednesday"> Wednesday</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Thursday") { echo "selected"; } ?> value="Thursday"> Thursday</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Friday") { echo "selected"; } ?> value="Friday"> Friday</option>
                                                          <option <?php if($res_asn_time['hkrs_sasgn_day'] == "Saturday") { echo "selected"; } ?> value="Saturday"> Saturday</option>
                                                      </select>
                                                    </td>

                                                    <td>
                                                      <select name="hkrs_sasgn_from_to[<?php echo $cii; ?>][]" class="gj_hkrs_sasgn_from_to">
                                                          <option value="0"> Select Timeslot</option>
                                                          
                                                          <?php $rel_ts = mysql_query("SELECT a.* FROM hkrs_timeslot_table as a WHERE a.hkrs_ts_day='".$res_asn_time['hkrs_sasgn_day']."'");
                                                          while($res_ts = mysql_fetch_array($rel_ts)) {
                                                            $rts_val = $res_ts['hkrs_ts_from'].' - '.$res_ts['hkrs_ts_to'];
                                                            if(gw_eq($res_asn_time['hkrs_sasgn_from_to'] , $rts_val)) {
                                                              echo '<option selected value="'.$rts_val.'">'.$rts_val.'</option>';
                                                            } else {
                                                              echo '<option value="'.$rts_val.'">'.$rts_val.'</option>';
                                                            }
                                                          } ?>
                                                      </select>
                                                    </td>

                                                    <td class="gj_asntime_del_td"><i class="fa fa-trash-o gj_asntime_del"></i> </td>
                                                  </tr>
                                                <?php } 
                                              } ?>
                                            </tbody>
                                          </table>
                                        </td>
                                      </tr>
                                    <?php } 
                                  } ?>
                                </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_asnstf_submit_but btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    $('body').on('click', '.gj_asnstf_add_but', function(event){
        length = length + 1;

        $(".gj_asnstf_tbdy").append('<tr class="gj_asn_csu_tr"><td class="gj_asnstf_com_td"><input type="hidden" name="length['+length+'][]" value="'+length+'" class="gj_len_val"><select name="hkrs_sasgn_complex['+length+'][]" class="asnstf_module_complex"><option value="0"> Select Complex</option><?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link); while($row_cpomplex = mysql_fetch_array($result_complex)) { ?> <option value="<?php echo $row_cpomplex['bldid'] ?>"> <?php echo $row_cpomplex['name']; ?> </option><?php } ?> </select></td><td class="gj_asnstf_sud_td"><select name="hkrs_sasgn_subdivision['+length+'][]" class="asnstf_module_subdivis">    <option value="0"> Select Sub Division</option></select></td><td class="gj_asnstf_unt_td"><select name="hkrs_sasgn_unit['+length+'][]" class="asnstf_module_unit">    <option value="0"> Select Unit</option></select></td><td class="gj_asnstf_del_td"><i class="fa fa-trash-o gj_asnstf_del"></i> </td></tr><tr class="gj_asn_time_tr"><td colspan="4"><input type="hidden" name="d_length['+length+'][]" value="'+length+'" class="gj_dlen_val"><table class="table table-striped table-bordered"><thead><tr><th>Assign Day</th><th>From</th><th>To</th><th><button type="button" class="btn btn-primary gj_asntime_add_but">Add</button></th></tr></thead><tbody class="gj_asntime_tbdy"><tr class="gj_asnst_time_tr"><td><select name="hkrs_sasgn_day['+length+'][]" class="gj_hkrs_sasgn_day"><option value="0"> Select Day</option><option value="Sunday"> Sunday</option><option value="Monday"> Monday</option><option value="Tuesday"> Tuesday</option><option value="Wednesday"> Wednesday</option><option value="Thursday"> Thursday</option><option value="Friday"> Friday</option><option value="Saturday"> Saturday</option>  </select></td><td><select name="hkrs_sasgn_from_to['+length+'][]" class="gj_hkrs_sasgn_from_to"><option value="0"> Select Timeslot</option></select></td><td class="gj_asntime_del_td"><i class="fa fa-trash-o gj_asntime_del"></i> </td></tr></tbody></table></td></tr>');
    });

    $('body').on('click', '.gj_asnstf_del', function(event){
        if((length = length - 1) > 0) {
        } else {
          length = 0;
        }

        $(this).closest('tr').next('tr').remove();
        $(this).closest('tr').remove();
    });

    $('body').on('click', '.gj_asntime_add_but', function(event){
        var length = $(this).closest('tr.gj_asn_time_tr').find('.gj_dlen_val').val();

        $(".gj_asntime_tbdy").append('<tr class="gj_asnst_time_tr"><td><select name="hkrs_sasgn_day['+length+'][]" class="gj_hkrs_sasgn_day"><option value="0"> Select Day</option><option value="Sunday"> Sunday</option><option value="Monday"> Monday</option><option value="Tuesday"> Tuesday</option><option value="Wednesday"> Wednesday</option><option value="Thursday"> Thursday</option><option value="Friday"> Friday</option><option value="Saturday"> Saturday</option>  </select></td><td><select name="hkrs_sasgn_from_to['+length+'][]" class="gj_hkrs_sasgn_from_to"><option value="0"> Select Timeslot</option></select></td><td class="gj_asntime_del_td"><i class="fa fa-trash-o gj_asntime_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_asntime_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('change', '.gj_hkrs_sasgn_day', function(){
        var day = $(this).val();
        var ths = $(this);
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."house_keeping/ajax_hk.php"; ?>',
        
          data: {day : day, type : 'day_to_get_timeslot'},
            success: function(data){
              ths.closest('tr').find('.gj_hkrs_sasgn_from_to').html(data);         
          },       
        });
    });

    $('body').on('change', '.asnstf_module_complex', function(){
        var buildid = $(this).val();
        var ths = $(this);
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              ths.closest('tr').find('.asnstf_module_subdivis').html(data);         
          },       
        });
    });

    $('body').on('change', '.asnstf_module_subdivis', function(){
        var floorid = $(this).val();
        var ths = $(this);
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            ths.closest('tr').find('.asnstf_module_unit').html(data);         
          },       
      });
    });
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_asnstf_module_desc').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });

        $('.gj_summer').summernote({
          placeholder: '',
          tabsize: 2,
          height: 200
        });
    });
</script>