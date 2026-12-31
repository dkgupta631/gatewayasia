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
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Rates'",$link);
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

$msg = "";

  $parking_type =0;
  $std_duration =1;
  $std_rate =0.00;
  $excess_duration =1;
  $excess_rate =0.00;
  $is_active =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "concierge/parking_rate_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['parking_type']) && gw_num($_POST['parking_type']) != 0){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Rates'",$link);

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
      
      $sql="INSERT INTO `parking_rates`(`user_id`,`parking_type`, `std_duration`, `std_rate`, `excess_duration`, `excess_rate`) VALUES ('$user_id','$_POST[parking_type]','$_POST[std_duration]','$_POST[std_rate]','$_POST[excess_duration]','$_POST[excess_rate]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'concierge/parking_rate_list.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Rates'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `parking_rates` set parking_type = '$_POST[parking_type]', std_duration = '$_POST[std_duration]', std_rate = '$_POST[std_rate]', excess_duration = '$_POST[excess_duration]', excess_rate = '$_POST[excess_rate]' where pr_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'concierge/parking_rate_list.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
} else {
  $msg = "Please Verify the input fields";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM parking_rates where pr_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $parking_type = $row['parking_type'];
      $std_duration = $row['std_duration'];
      $std_rate = $row['std_rate'];
      $excess_duration = $row['excess_duration'];
      $excess_rate = $row['excess_rate'];
      $is_active = $row['is_active'];
      $button_text = "Update";
      $form_url = WEB_URL . "concierge/parking_rate_list.php?id=".$_GET['spid'];
      $hval = $row['pr_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Parking Rates</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Parking Rates</li>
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
            <label for="parking_type">Parking Type :</label>
            <select name="parking_type" id="parking_type" class="form-control">
                <option value="0"> Select Type</option>
                <?php 
                $chk_pt_arr = array();
                $chk_res_stype = mysql_query("SELECT * FROM parking_rates ORDER BY pr_id DESC",$link);
                while($chk_stype = mysql_fetch_array($chk_res_stype)) {
                  gw_array_push($chk_pt_arr, $chk_stype['parking_type']);
                } 

                $res_stype = mysql_query("SELECT * FROM parking_types ORDER BY pt_id DESC",$link);
                while($stype = mysql_fetch_array($res_stype)) { 
                  if($parking_type && gw_num($parking_type) != 0) { ?>
                    <option value="<?php echo $stype['pt_id'] ?>" <?php if(gw_eq($parking_type , $stype['pt_id'])){echo 'selected';} else {echo 'disabled';}?> > <?php echo $stype['pt_type']; ?> </option>
                  <?php } else {
                    if(gw_in_array($stype['pt_id'], $chk_pt_arr)) { } else { ?>
                      <option value="<?php echo $stype['pt_id'] ?>" <?php if(gw_eq($parking_type , $stype['pt_id'])){echo 'selected';}?> > <?php echo $stype['pt_type']; ?> </option>
                    <?php }                   
                  }
                } ?>
            </select> 
          </div>

          <div class="form-group table-form-inp">
            <label for="std_duration">Standard Duration (Minutes) :</label>
            <input type="text" name="std_duration" value="<?php echo $std_duration;?>" id="std_duration" class="form-control" />
          </div>

          <div class="form-group table-form-inp">
            <label for="std_rate">Standard Rate :</label>
            <input type="text" name="std_rate" value="<?php echo $std_rate;?>" id="std_rate" class="form-control" />
          </div>

          <div class="form-group table-form-inp">
            <label for="excess_duration">Excess Duration (Minutes) :</label>
            <input type="text" name="excess_duration" value="<?php echo $excess_duration;?>" id="excess_duration" class="form-control" />
          </div>

          <div class="form-group table-form-inp">
            <label for="excess_rate">Excess Rate :</label>
            <input type="text" name="excess_rate" value="<?php echo $excess_rate;?>" id="excess_rate" class="form-control" />
          </div>

          <div class="form-group  fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>concierge/parking_rate_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
       
      <!-- /.box-body -->
<?php
$delinfo = 'none';
$addinfo = 'none';

 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Rates'",$link);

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

    $sqlx= "DELETE FROM `parking_rates` WHERE pr_id = ".$_GET['delid'];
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
            <div  class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Parking Type</th>
                    <th>Standard Duration</th>
                    <th>Standard Rate</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        if(gw_num($role_qu['role_id']) == 15){          
        $result = mysql_query("SELECT parking_rates.*, parking_types.pt_code, parking_types.pt_type  FROM parking_rates LEFT JOIN parking_types ON parking_rates.parking_type = parking_types.pt_id where parking_rates.user_id='$user_id' order by pr_id ASC ",$link);
        }else{
         $result = mysql_query("SELECT parking_rates.*, parking_types.pt_code, parking_types.pt_type  FROM parking_rates LEFT JOIN parking_types ON parking_rates.parking_type = parking_types.pt_id order by pr_id ASC ",$link);   
        }
        while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['pt_type']; ?></td>
                    <td><?php echo $row['std_duration']; ?> / Min</td>
                    <td>$ <?php echo $row['std_rate']; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>concierge/parking_rate_list.php?spid=<?php echo $row['pr_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $row['pr_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>concierge/parking_rate_list.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
