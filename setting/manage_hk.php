<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
  
}


$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
  
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping'",$link);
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

  $hk_code ='';
  $hk_employee ='';
  $hk_complex ='';
  $hk_sub_division ='';
  $hk_unit ='';
  $hk_from =gw_date('Y-m-d');
  $hk_to ='';
  $status =1;
  $hk_remarks ='';
  $button_text = $_data['save_button_text'];
  $filt_form_url = WEB_URL . "setting/manage_hk.php";
  $form_url = WEB_URL . "setting/manage_hk.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

  $res_n_code = mysql_query("SELECT * FROM house_keeping ORDER BY hk_id DESC LIMIT 1",$link);
  $n_code = mysql_fetch_array($res_n_code);
  
  $year = gw_date('Y');
  $max_id = "000001";
  $max_st = "HK/";
  $max_st = $max_st.$year.'-';
  if($n_code) {
      $max = $n_code['hk_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 8);
          $max_y = gw_substr($max, 3);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$max_no + 1;
            $hk_code = $max_st.sprintf("%06d", $increment);
          } else {
              $hk_code = $max_st.$max_id;
          }
      } else {
          $hk_code = $max_st.$max_id;
      }
  } else {
      $hk_code = $max_st.$max_id;
  }

if(isset($_POST['hk_employee'])){
    if(isset($_POST['hk_complex']) && $_POST['hk_complex']) { } else {
      $_POST['hk_complex'] = 0;
    }

    if(isset($_POST['hk_sub_division']) && $_POST['hk_sub_division']) { } else {
      $_POST['hk_sub_division'] = 0;
    }

    if(isset($_POST['hk_unit']) && $_POST['hk_unit']) { } else {
      $_POST['hk_unit'] = 0;
    }

    if(isset($_POST['hk_from']) && $_POST['hk_from']) { 
      $_POST['hk_from'] = gw_date('Y-m-d', gw_strtotime($_POST['hk_from']));
    } else {
      $_POST['hk_from'] = gw_date('Y-m-d');
    }

    if(isset($_POST['hk_to']) && $_POST['hk_to']) { 
      $_POST['hk_to'] = gw_date('Y-m-d', gw_strtotime($_POST['hk_to']));
    } else {
      $_POST['hk_to'] = gw_date('Y-m-d');
    }

    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping'",$link);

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
      
      
      
      $sql="INSERT INTO `house_keeping`(`users_id`,`hk_code`, `hk_employee`, `hk_complex`, `hk_sub_division`, `hk_unit`, `hk_from`, `hk_to`, `status`, `hk_remarks`) VALUES ('$user_id','$_POST[hk_code]', '$_POST[hk_employee]', '$_POST[hk_complex]', '$_POST[hk_sub_division]', '$_POST[hk_unit]', '$_POST[hk_from]', '$_POST[hk_to]', '$_POST[status]', '$_POST[hk_remarks]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/manage_hk.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo( WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `house_keeping` set hk_employee = '$_POST[hk_employee]', hk_complex = '$_POST[hk_complex]', hk_sub_division = '$_POST[hk_sub_division]', hk_unit = '$_POST[hk_unit]', hk_from = '$_POST[hk_from]', hk_to = '$_POST[hk_to]', status = '$_POST[status]', hk_remarks = '$_POST[hk_remarks]' where hk_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);

        redirectTo( WEB_URL . 'setting/manage_hk.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM house_keeping where hk_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $hk_code = $row['hk_code'];
      $hk_employee =$row['hk_employee'];
      $hk_complex =$row['hk_complex'];
      $hk_sub_division =$row['hk_sub_division'];
      $hk_unit =$row['hk_unit'];
      $hk_from =$row['hk_from'];
      $hk_to =$row['hk_to'];
      $status =$row['status'];
      $hk_remarks =$row['hk_remarks'];
      $button_text = "Update";
      $form_url = WEB_URL . "setting/manage_hk.php?id=".$_GET['spid'];
      $hval = $row['hk_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>House Keeping</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">House Keeping</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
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
            <label for="hk_code">HK Code :</label>
            <input type="text" name="hk_code" value="<?php echo $hk_code;?>" id="hk_code" class="form-control" readonly required/>
          </div>

          <div class="form-group table-form-inp">
            <label for="status_code">Employee :</label>
            <select class="form-control" name="hk_employee" id="hk_employee" required>
                <option value=''>---Select HK Employee---</option>
                <?php 
                  $dev_result_page = mysql_query("SELECT * FROM staff WHERE role_id = 10 order by staff_id ASC" );
                    while($row_dev = mysql_fetch_array($dev_result_page)){
                      if(gw_eq($row_dev['staff_id'] , $hk_employee)) {
                        echo '<option selected value="'.$row_dev['staff_id'].'">'.$row_dev['s_name'].'</option>';
                      } else {
                        echo '<option value="'.$row_dev['staff_id'].'">'.$row_dev['s_name'].'</option>';
                      }
                    } 
                ?>
            </select>
          </div>

          <div class="form-group table-form-inp">
            <label for="hk_complex"><span style="color: red;"></span> Choose Complex :</label>
            <select class="form-control" name="hk_complex" id="hk_complex">
                <option value='0'>---Select Complex---</option>
                <?php $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                while($buildrow = mysql_fetch_array($buildings)){ ?>
                  <option value="<?= $buildrow['bldid'] ?>" <?= (gw_eq($hk_complex , $buildrow['bldid'])) ? 'selected' : '' ?>><?= $buildrow['name'] ?></option>
                <?php } ?>
            </select>  

            <input type="hidden" name="hdn_hk_complex" value="<?php echo $hk_complex; ?>" class="gj_hdn_hk_complex">          
          </div>

          <div class="form-group table-form-inp">
            <label for="hk_sub_division"><span style="color: red;"></span> Choose Sub Division :</label>
            <select class="form-control" name="hk_sub_division" id="hk_sub_division">
                <option value='0'>---Select Sub Division---</option>
            </select>            

            <input type="hidden" name="hdn_hk_sub_division" value="<?php echo $hk_sub_division; ?>" class="gj_hdn_hk_sub_division">          
          </div>

          <div class="form-group table-form-inp">
            <label for="hk_unit"><span style="color: red;"></span> Choose Unit :</label>
            <select class="form-control" name="hk_unit" id="hk_unit">
                <option value=''>---Select Unit---</option>
            </select>            

            <input type="hidden" name="hdn_hk_unit" value="<?php echo $hk_unit; ?>" class="gj_hdn_hk_unit">          
          </div>

          <div class="form-group table-form-inp">
            <label for="hk_from">From :</label>
            <input type="date" name="hk_from" value="<?php echo $hk_from;?>" id="hk_from" class="form-control" required/>
          </div>

          <div class="form-group table-form-inp">
            <label for="hk_to">To :</label>
            <input type="date" name="hk_to" value="<?php echo $hk_to;?>" id="hk_to" class="form-control" required/>
          </div>

          <div class="form-group table-form-inp">
            <label for="hk_remarks">Remarks :</label>
            <textarea id="hk_remarks" name="hk_remarks" class="form-control" required><?php echo $hk_remarks; ?></textarea>
          </div>

          <div class="form-group table-form-inp">
            <label for="status">Status :</label>
            <select name="status" id="status" class="form-control" required="required">
              <option value="1" <?php if($status=='1'){echo 'selected';} ?>>
                Active
              </option>
              <option value="2" <?php if($status=='2'){echo 'selected';} ?>>
                Inactive
              </option>
            </select>
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/manage_hk.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis" style="height:38px;"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping'",$link);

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

    $sqlx= "DELETE FROM `house_keeping` WHERE hk_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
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
      <!-- Main content -->
      <section class="content " style="padding:0;">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12 " >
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
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="margin-top:30px; ">
              <div class="gj_filt_fo">
                <form action="<?php echo $filt_form_url; ?>" method="get" enctype="multipart/form-data">
                  <select id="buildingselect" name="srh_complex" class="gj_srh_complex" style="width:15%;">
                      <option value="">Select Complex</option>
                      <?php
                      $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                      while($buildrow = mysql_fetch_array($buildings)){
                          $selected = false;
                          if(!empty($_GET["srh_complex"])&& gw_eq($_GET["srh_complex"],$buildrow['bldid'])){
                              $selected=true;
                          }
                          ?>
                          <option value="<?= $buildrow['bldid'] ?>" <?php  if($selected){echo "selected";}?>><?= $buildrow['name'] ?></option>
                          <?php
                      }
                      ?>
                  </select>

                  <select id="floorselect" name="srh_section" class="gj_srh_section" style="width:15%;">
                    <option value="">Select Section</option>
                      <?php
                      if(!empty($_GET["srh_complex"])&&!empty($_GET["srh_section"])){
                          $floors_all = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$_GET["srh_complex"]."'",$link);
                          while($row = mysql_fetch_array($floors_all)){
                              $selected = false;
                              if(!empty($_GET["srh_section"])&&gw_eq($_GET["srh_section"],$row['building_floor_id'])){
                                  $selected=true;
                              }
                              ?>
                              <option value="<?= $row['building_floor_id'] ?>" <?php  if($selected==true){echo "selected";}?>><?= $row['floor_no'] ?></option>
                              <?php
                          }
                      }
                      ?>
                  </select>

                  <select id="unitselect" name="srh_unit" class="gj_srh_unit" style="width:15%;">
                    <option value="">Select Unit</option>
                      <?php
                      if(!empty($_GET["srh_section"])&&!empty($_GET["srh_unit"])){
                          $units_all =  mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".$_GET["srh_section"],$link);;
                          while($row = mysql_fetch_array($units_all)){
                              $selected = false;
                              if(!empty($_GET["srh_unit"])&&gw_eq($_GET["srh_unit"],$row['uid'])){
                                  $selected=true;
                              }
                              ?>
                              <option value="<?= $row['uid'] ?>" <?php  if($selected==true){echo "selected";}?>><?= $row['unit_no'] ?></option>
                              <?php
                          }
                      }
                      ?>
                  </select>

                  <input type="date" name="srh_from" value="<?php  if(!empty($_GET["srh_from"])){echo gw_htmlspecialchars($_GET["srh_from"],ENT_QUOTES,'UTF-8');}?>" class="gj_srh_from" style="width:15%;">

                  <input type="date" name="srh_to" value="<?php  if(!empty($_GET["srh_to"])){echo gw_htmlspecialchars($_GET["srh_to"],ENT_QUOTES,'UTF-8');}?>" class="gj_srh_to" style="width:15%;">

                  <button type="submit" class="btn btn-success gj_srh_unit_but" style="border-radius:7px;">Submit</button>
                </form>
              </div>

              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Employee</th>
                    <th>Unit</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $c_qry = '';
                    $s_qry = '';
                    $u_qry = '';
                    $d_qry = '';

                    if(isset($_GET['srh_complex']) && $_GET['srh_complex']) {
                      $c_qry = " AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
                    }else{
                        if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                            if(!empty($_SESSION['building_id'])){
                                $c_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                            }
                        }
                    }

                    if(isset($_GET['srh_section']) && $_GET['srh_section']) {
                      $s_qry = " AND tbl_building_floor.building_floor_id='".$_GET['srh_section']."'";
                    }

                    if(isset($_GET['srh_unit']) && $_GET['srh_unit']) {
                      $u_qry = " AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
                    }

                    if(isset($_GET['srh_from']) && $_GET['srh_from'] && (isset($_GET['srh_to']) && $_GET['srh_to'])){
                      $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_from']));
                      $e_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_to']));

                      $d_qry=" AND house_keeping.hk_from >='".$s_date."' AND house_keeping.hk_to <='".$e_date."'";
                    } else if(isset($_GET['srh_from']) && $_GET['srh_from']){
                      $s_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_from']));

                      $d_qry=" AND house_keeping.hk_from >='".$s_date."' AND house_keeping.hk_from <='".$s_date."'";
                    } else if(isset($_GET['srh_to']) && $_GET['srh_to']){
                      $e_date = gw_date("Y-m-d", gw_strtotime($_GET['srh_to']));

                      $d_qry=" AND house_keeping.hk_to >='".$e_date."' AND house_keeping.hk_to <='".$e_date."'";
                    }
                    
                    $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
                    $role_qu = mysql_fetch_array($role_query);
                    //die(json_encode($user_id));
                    
                    if(gw_num($role_qu['role_id']) == 15){
                    $q = " AND house_keeping.users_id='".$user_id."' ";
                    $result = mysql_query("SELECT house_keeping.*, staff.s_name $user_idas employee,tbl_add_building_info.name as complex, tbl_add_floor.floor_no as sub_division, tbl_add_unit.unit_no as unit FROM house_keeping LEFT JOIN tbl_add_unit ON house_keeping.hk_unit=tbl_add_unit.uid LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=house_keeping.hk_complex LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=house_keeping.hk_sub_division LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN staff ON staff.staff_id=house_keeping.hk_employee WHERE house_keeping.hk_id IS NOT NULL".$q.$c_qry.$s_qry.$u_qry.$d_qry,$link);
                    
                        
                    }else{
                     
                    $result = mysql_query("SELECT house_keeping.*, staff.s_name $user_idas employee,tbl_add_building_info.name as complex, tbl_add_floor.floor_no as sub_division, tbl_add_unit.unit_no as unit FROM house_keeping LEFT JOIN tbl_add_unit ON house_keeping.hk_unit=tbl_add_unit.uid LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=house_keeping.hk_complex LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=house_keeping.hk_sub_division LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id LEFT JOIN staff ON staff.staff_id=house_keeping.hk_employee WHERE house_keeping.hk_id IS NOT NULL".$c_qry.$s_qry.$u_qry.$d_qry,$link);
                    }
                    while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['hk_code']; ?></td>
                    <td><?php echo $row['employee']; ?></td>
                    <td><?php echo $row['unit']; ?></td>
                    <td><?php echo gw_date('Y-m-d', gw_strtotime($row['hk_from'])); ?></td>
                    <td><?php echo gw_date('Y-m-d', gw_strtotime($row['hk_to'])); ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/manage_hk.php?spid=<?php echo $row['hk_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deletehk(<?php echo $row['hk_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>                      
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
              </table>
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
  function deletehk(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/manage_hk.php?delid=' + Id;
  }
  }
</script>

<script>
  $('body').on('change', '.gj_srh_complex', function(){
    var buildid = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('.gj_srh_section').html(data);         
      },
     
    });
  });

  $('body').on('change', '.gj_srh_section', function(){
    var floorid = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid, all : 'all'}, // filter lists every unit, not only available ones (2026-12-25)
      success: function(data){
        $('.gj_srh_unit').html(data);           
      },
     
    });
  });
  
  $('body').on('change', '#hk_complex', function(){
    var buildid = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#hk_sub_division').html(data);         
      },
     
    });
  });

  $('body').on('change', '#hk_sub_division', function(){
    var floorid = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid},
      success: function(data){
        $('#hk_unit').html(data);           
      },
     
    });
  });

  if($('#hk_complex').val()) {
    var complex = $('#hk_complex').val();
    var floor = $('.gj_hdn_hk_sub_division').val();

    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : complex, floor : floor},
      success: function(data){
        $('#hk_sub_division').html(data); 

        if($('.gj_hdn_hk_sub_division').val()) {
          var unit = $('.gj_hdn_hk_unit').val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floor, unit : unit},
            success: function(data){
              $('#hk_unit').html(data);           
            },
           
          });
        }        
      },             
    });
  }  

  $('body').on('change', '#hk_to', function(event){
      if($(this).val() && $(this).val() < $('#hk_from').val()) {
          alert('To Date Greater than of From Date');
          $(this).val($('#hk_from').val());
      }
  });
</script>
<?php include('../footer.php'); ?>
