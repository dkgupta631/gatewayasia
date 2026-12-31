<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Concierge Parking Slots'",$link);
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

  $ps_code ='';
  $ps_complex ='';
  $ps_subdivision ='';
  $ps_unit ='';
  $ps_total_parking ='';
  $ps_from_spot_no ='';
  $ps_to_spot_no ='';
  $is_active =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "concierge/parking_spot_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['ps_total_parking'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Concierge Parking Slots'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $res_n_code = mysql_query("SELECT * FROM parking_spots ORDER BY ps_id DESC LIMIT 1",$link);
      $n_code = mysql_fetch_array($res_n_code);
      
      $year = gw_date('Y');
      $max_id = "000001";
      $m_no = 1;
      $max_st = "STEP-";
      // $max_st = $max_st.$year.'-';
      // $max_st = $max_st.$year.'-';
      if($n_code) {
          $max = $n_code['ps_code'];
          // echo $max;
          // $max_no = substr($max, 9);
          $max_no = gw_explode('-', $max);
          if(isset($max_no[1]) && $max_no[1]) {
            $m_no = $max_no[1];
          } else {
            $m_no = $n_code['ps_id'];
          }

          $increment = (int)$m_no + 1;
          $ps_code = $max_st.sprintf("%06d", $increment);

          // $max_y = substr($max, 4);
          // $max_yr = explode('-', $max_y);
      } else {
          $ps_code = $max_st.$max_id;
      }

      $res_ckn_code = mysql_query("SELECT * FROM parking_spots WHERE ps_code ='".$ps_code."'",$link);
      $ckn_code = mysql_fetch_array($res_ckn_code);
      
      if($ckn_code) {
          if($n_code) {
              $max_rid = $n_code['ps_id'];
              $max = $n_code['ps_code'];
              // echo $max;
              if(($max_rid) && $max) {
                  $increment = (int)$max_rid + 1;
                  $ps_code = $max_st.sprintf("%06d", $increment);
              } else {
                  $ps_code = $max_st.$max_id;
              }
          }
      }
      $sql="INSERT INTO `parking_spots`(`user_id`, `ps_code`, `ps_complex`, `ps_subdivision`, `ps_total_parking`, `ps_from_spot_no`, `ps_to_spot_no`) VALUES ('$user_id','$ps_code', '$_POST[ps_complex]', 1, 1, '$_POST[ps_from_spot_no]', '$_POST[ps_to_spot_no]')"; 
       //echo $sql;
   //die();
      if (mysql_query($sql, $link)) {
    $last_id = mysql_insert_id();    

    $spt_item = gw_count($_POST['parking_type']);
    $parking_type = $_POST['parking_type'];
    $parking_spot = $_POST['parking_spot'];
    $slots_series = $_POST['slots_series'];
    //echo "<pre>"; print_r($_POST);die;
    for ($i = 0; gw_rel($i , '<',  $spt_item); $i++) {
        if (!empty($_POST['parking_type'][$i]) && !empty($_POST['parking_spot'][$i]) && !empty($_POST['slots_series'][$i]) ) {
            $prefix = $_POST['slots_series'][$i];
            $num_spots = $_POST['parking_spot'][$i];
            $slot_series_list = [];

            for ($j = 1; gw_rel($j , '<=',  $num_spots); $j++) {
                $slot_series_list[] = $prefix . $j;
            }

            $slot_series_json = json_encode($slot_series_list);

            $item_sql = "INSERT INTO `parking_spots_typevise` (ps_id, parking_type, parking_spot, slots_series,slot_series_list) 
                         VALUES ('$last_id', '".mysql_real_escape_string($_POST['parking_type'][$i])."', 
                         '".mysql_real_escape_string($_POST['parking_spot'][$i])."', 
                         '".mysql_real_escape_string($prefix)."',
                         '".mysql_real_escape_string($slot_series_json)."')";
            //echo $item_sql; die;
            $result_itm_qry = mysql_query($item_sql, $link);
        }  
    }
}

mysql_close($link);

redirectTo(WEB_URL . 'concierge/parking_spot_list.php?m=add');} else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Concierge Parking Slots'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
              redirectTo( WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `parking_spots` set ps_complex = '$_POST[ps_complex]', ps_subdivision = 1, ps_total_parking = 1, ps_from_spot_no = '$_POST[ps_from_spot_no]', ps_to_spot_no = '$_POST[ps_to_spot_no]' where ps_id= '" . (int)$_POST['hdnSpid'] . "'";  
      if(mysql_query($sql_update, $link)) {
        $last_id = (int)$_POST['hdnSpid'];    
      
        $spt_item=gw_count($_POST['parking_type']);
        $parking_type=$_POST['parking_type'];
        $parking_spot=$_POST['parking_spot'];
        $slots_series=$_POST['slots_series'];
        
        // print_r($_FILES);
        // print_r($_POST['invoice_item_type'][0]);
        // die();

        $sqlyx= "DELETE FROM `parking_spots_typevise` WHERE ps_id = ".$last_id;
        mysql_query($sqlyx,$link);
              
        for($i=0;gw_rel($i, '<', $spt_item);$i++) {
            if($_POST['parking_type'][$i]!='') {  
                $item_sql = "INSERT INTO `parking_spots_typevise`(ps_id,parking_type,parking_spot,slots_series) VALUES ('".$last_id."','".$_POST['parking_type'][$i]."','".$_POST['parking_spot'][$i]."','".$_POST['slots_series'][$i]."')";
                // echo $item_sql;die();
                $result_itm_qry=mysql_query($item_sql,$link); 
            }  
        }
      }

      mysql_close($link);
        redirectTo(WEB_URL . 'concierge/parking_spot_list.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM parking_spots where ps_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $ps_code = $row['ps_code'];
      $ps_complex = $row['ps_complex'];
      $ps_subdivision = $row['ps_subdivision'];
      $ps_total_parking = $row['ps_total_parking'];
      $ps_from_spot_no = $row['ps_from_spot_no'];
      $ps_to_spot_no = $row['ps_to_spot_no'];
      $is_active = $row['is_active'];
      $button_text = "Update";
      $form_url = WEB_URL . "concierge/parking_spot_list.php?id=".$_GET['spid'];
      $hval = $row['ps_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Parking Slots</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Parking Slots</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
          <div class="form-group table-form-inp">
            <label for="ps_complex">Complex :</label>

            <?php
// Initialize an array to store building information
$buildings = [];

// Execute the query
$result_complex = mysql_query("SELECT * FROM tbl_add_building_info WHERE $_g_cmplx_qry ORDER BY bldid ASC", $link);

// Fetch the results and store them in the array
while ($row_cpomplex = mysql_fetch_array($result_complex)) {
    $buildings[] = [
        'bldid' => $row_cpomplex['bldid'],
        'name' => $row_cpomplex['name'],
        'selected' => (gw_eq($ps_complex , $row_cpomplex['bldid'])) ? 'selected' : ''
    ];
}
?>

<select name="ps_complex" id="ps_complex" class="form-control">
    <option value="0">Select Complex</option>
    <?php foreach ($buildings as $building): ?>
        <option value="<?php echo gw_htmlspecialchars($building['bldid']); ?>" <?php echo gw_htmlspecialchars($building['selected']); ?>>
            <?php echo gw_htmlspecialchars($building['name']); ?>
        </option>
    <?php endforeach; ?>
</select>

          </div>

          <div class="form-group table-form-inp"  style="display:none">
            <label for="ps_subdivision">Sub Division :</label>

            <select name="ps_subdivision" id="ps_subdivision" class="form-control">
                <option value="0"> Select Sub Division</option>
            </select>     

            <input type="hidden" name="ps_subdivision_hdn" value="<?php echo $ps_subdivision; ?>" class="gj_ps_subdivision_hdn">
          </div>

          <!-- <div class="form-group">
            <label for="ps_unit">Unit :</label>

            <select name="ps_unit" id="ps_unit">
                <option value="0"> Select Unit</option>
            </select>          

            <input type="hidden" name="ps_unit_hdn" value="<?php echo $ps_unit; ?>" class="gj_ps_unit_hdn">
          </div> -->

          <div class="form-group table-form-inp" style="display:none">
            <label for="ps_total_parking">Total Parking :</label>
            <input type="text" name="ps_total_parking" value="<?php echo $ps_total_parking;?>" id="ps_total_parking" class="form-control" />
          </div>

          <div class="form-group table-form-inp">
            <label for="ps_from_spot_no">From Slot No :</label>
            <input type="text" name="ps_from_spot_no" value="<?php echo $ps_from_spot_no;?>" id="ps_from_spot_no" class="form-control" />
          </div>

          <div class="form-group table-form-inp">
            <label for="ps_to_spot_no">To Slot No :</label>
            <input type="text" name="ps_to_spot_no" value="<?php echo $ps_to_spot_no;?>" id="ps_to_spot_no" class="form-control" />
          </div>

          <div class="row" style="margin:0 -10px">
            <div class="col-xs-12">
              <div class="gj_ps_pt_tbl table-responsive">
                <table class="table table-striped table-bordered top-form-table">
                  <thead>
                      <tr>
                          <th>Parking Type</th>
                          <th>Total Slot</th>
                          <th>Slot Prefix</th>
                      </tr>
                  </thead>

                  <tbody class="gj_ach_img_tbdy">
                    <?php 

                      $result_pst = mysql_query("SELECT * FROM parking_types");
                      while($res_pst = mysql_fetch_array($result_pst)) { 
                      ?>
                        <tr>
                          <td>
                            <input type="text" readonly value="<?php echo $res_pst['pt_type']; ?>" name="type_name[]" class="form-control">
                            <input type="hidden" value="<?php echo $res_pst['pt_id']; ?>" name="parking_type[]">
                          </td>

                          <td>
                            <?php $total_slots = '';
                            $slots_series = '';
                            if($hval) {
                              $qry_pst = mysql_query("SELECT * FROM parking_spots_typevise WHERE ps_id=".$hval." AND parking_type=".$res_pst['pt_id']);
                              if($resl_pst = mysql_fetch_array($qry_pst)) { 
                                $total_slots = $resl_pst['parking_spot'];
                                $slots_series = $resl_pst['slots_series'];
                              }
                            } ?>
                            <input type="number" value="<?php echo $total_slots; ?>" name="parking_spot[]" class="form-control">
                          </td>

                          <td>
                            <input type="text" value="<?php echo $slots_series; ?>" name="slots_series[]" class="form-control">
                          </td>
                        </tr>
                      <?php } ?>
                  </tbody>
              </table>
              </div>
            </div>
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>concierge/parking_spot_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
       
      <!-- /.box-body -->
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Concierge Parking Slots'",$link);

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

    $sqlx= "DELETE FROM `parking_spots` WHERE ps_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $sqlxx= "DELETE FROM `parking_spots_typevise` WHERE ps_id = ".$_GET['delid'];
    mysql_query($sqlxx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Successfully";
}
?>     
<style>
    .box-body .form-group{
        width:24%;
    }
</style>
      <!-- Main content -->
      <section class="content" style="padding:0;">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully"?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50  " >
               <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
    <thead>
        <tr>
            <th>Sl No</th>
            <th>Complex Name</th>
            <th>Type of Parking</th>
            <th>Slot Series</th>
            <th>Total Slots</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sl_no = 1; 
        

        $query = "
            SELECT 
                parking_spots.ps_id,
                parking_spots.ps_code,
                tbl_add_building_info.name AS complex_name, 
                parking_types.pt_type AS parking_type,
                parking_spots_typevise.slot_series_list AS total_slots,
                parking_spots_typevise.slots_series
            FROM parking_spots_typevise
            LEFT JOIN parking_spots ON parking_spots.ps_id = parking_spots_typevise.ps_id
            LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = parking_spots.ps_complex
            LEFT JOIN parking_types ON parking_spots_typevise.parking_type = parking_types.pt_id
            ORDER BY parking_spots_typevise.pst_id ASC
        ";

        $result = mysql_query($query, $link);
        if ($result) {
            while ($row = mysql_fetch_array($result)) {
                ?>
                <tr>
                    <td><?php echo $sl_no++; ?></td>
                    <td><?php echo gw_htmlspecialchars($row['complex_name']); ?></td>
                    <td><?php echo gw_htmlspecialchars($row['parking_type']); ?></td>
                    <td><?php echo gw_htmlspecialchars($row['slots_series']); ?></td>
                    <td><?php echo gw_count(json_decode($row['total_slots'], true)); ?></td>
                    <td>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>concierge/parking_spot_list.php?spid=<?php echo $row['ps_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $row['ps_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <a class="btn btn-info" data-toggle="modal" data-target="#viewSlotsModal<?php echo $row['slots_series']; ?>" title="View Slots"><i class="fa fa-eye"></i> View</a>

                        <!-- Modal -->
                        <div class="modal fade" id="viewSlotsModal<?php echo $row['slots_series']; ?>" tabindex="-1" aria-labelledby="viewSlotsModalLabel<?php echo $row['slots_series']; ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="viewSlotsModalLabel<?php echo $row['slots_series']; ?>">Slot Availability for <?php echo $row['slots_series']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Slot Code</th>
                                                    <th>Availability</th>
                                                    <th>Contract ID</th>
                                                    <th>Expiry Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php

$slot_series = json_decode($row['total_slots'], true);
foreach ($slot_series as $slot_code) {

    preg_match('/^([A-Z]+)(\d+)$/', $slot_code, $matches);
    $slot_prefix = $matches[1];
    $slot_number = (int)$matches[2];

    $status = "Available";
    $contract_ref_no = "-";
    $contract_expiry_date = "-";
    $is_expired = false;

    $availability_query = "
        SELECT pa.contractid, tc.contreact_ref_no, tc.contract_check_out, pa.from_slot, pa.to_slot
        FROM parking_allocations pa
        INNER JOIN tbl_contract tc 
        ON pa.contractid = tc.contract_id
        AND pa.fcid = tc.contract_booking_id
        WHERE pa.from_slot LIKE '{$slot_prefix}%' 
        AND pa.to_slot LIKE '{$slot_prefix}%'
        
    ";
    $availability_result = mysql_query($availability_query, $link);
    
    while ($availability_row = mysql_fetch_array($availability_result)) {

        preg_match('/^([A-Z]+)(\d+)$/', $availability_row['from_slot'], $from_matches);
        preg_match('/^([A-Z]+)(\d+)$/', $availability_row['to_slot'], $to_matches);
        
        $from_number = (int)$from_matches[2];
        $to_number = (int)$to_matches[2];

        if (gw_rel($slot_number , '>=',  $from_number) && gw_rel($slot_number , '<=',  $to_number)) {
            $status = "Unavailable";
            $contractid = gw_htmlspecialchars($availability_row['contractid']);
            $contract_ref_no = gw_htmlspecialchars($availability_row['contreact_ref_no']);
            $contract_expiry_date = gw_htmlspecialchars($availability_row['contract_check_out']);
            $is_expired = (gw_strtotime($availability_row['contract_check_out']) < time());
        }
    }

    if ($status === "Unavailable") {
        if ($is_expired) {
            $bg_color = "background-color:red;";
           
        } else {
            $bg_color = "background-color:green;";
           
        }
    } else {
        $bg_color = "";
    }

    ?>
    <tr style="<?php echo $bg_color; ?>">
        <td><?php echo gw_htmlspecialchars($slot_code); ?></td>
        <td><?php echo $status; ?></td>
        <td><?php echo $contract_ref_no; ?></td>
        <td><?php echo $contract_expiry_date; ?></td>
        <td>
            <?php if ($status === "Unavailable") { ?>
                <button class="release-slot-btn" data-slot="<?php echo $slot_code; ?>" data-contractid="<?php echo $contractid; ?>">Release Slot</button>
            <?php } ?>
        </td>
    </tr>
    <?php
}
?>





                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5'>No data found</td></tr>";
        }
        ?>
    </tbody>
</table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>







            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>concierge/parking_spot_list.php?delid=' + Id;
  }
  }
  </script>

  <script>
    $('body').on('change', '#ps_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#ps_subdivision').html(data);         
          },       
        });
    });

    /*$('body').on('change', '#ps_subdivision', function(){
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#ps_unit').html(data);         
          },       
      });
    });*/

    if($('#ps_complex').val()) {
      var buildid = $('#ps_complex').val();
      var floor = '';
      var unit = '';

      if($('.gj_ps_subdivision_hdn').val()) {
        floor = $('.gj_ps_subdivision_hdn').val();
      }

      /*if($('.gj_ps_unit_hdn').val()) {
        unit = $('.gj_ps_unit_hdn').val();
      }*/

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ps_subdivision').html(data);      

          /*$.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#ps_unit').html(data);         
            },       
          });*/   
        },       
      });
    }
  </script>
<script>
$(document).ready(function() {

    $('.release-slot-btn').on('click', function() {
        var slotCode = $(this).data('slot');
        var contractId = $(this).data('contractid');
        

        if (confirm('Are you sure you want to release this slot?')) {

            $.ajax({
                type: 'POST',
                url: 'release_slot.php',
                data: {
                    slot_code: slotCode,
                    contract_id: contractId
                },
                success: function(response) {
                    alert(response);

                    location.reload();
                },
                error: function(xhr, status, error) {
                    alert('Error releasing slot: ' + xhr.responseText);
                }
            });
        }
    });
});
</script>
<?php include('../footer.php'); ?>
