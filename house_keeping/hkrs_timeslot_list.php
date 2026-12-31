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


// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Timeslot'",$link);
// if($_SESSION['login_type'] != 5) {
//   if($accs_row = mysql_fetch_array($accs_qry)){
//     // print_r($accs_row);die();
//     if($accs_row['list'] == 1) {      
//     } else {
//       header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
//   } else {
//     header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//   }
// }

$times = array(
  '12:00 am' => '12: 00 AM',
  '01:00 am' => '01: 00 AM',
  '02:00 am' => '02: 00 AM',
  '03:00 am' => '03: 00 AM',
  '04:00 am' => '04: 00 AM',
  '05:00 am' => '05: 00 AM',
  '06:00 am' => '06: 00 AM',
  '07:00 am' => '07: 00 AM',
  '08:00 am' => '08: 00 AM',
  '09:00 am' => '09: 00 AM',
  '10:00 am' => '10: 00 AM',
  '11:00 am' => '11: 00 AM',
  '12:00 pm' => '12: 00 PM',
  '01:00 pm' => '01: 00 PM',
  '02:00 pm' => '02: 00 PM',
  '03:00 pm' => '03: 00 PM',
  '04:00 pm' => '04: 00 PM',
  '05:00 pm' => '05: 00 PM',
  '06:00 pm' => '06: 00 PM',
  '07:00 pm' => '07: 00 PM',
  '08:00 pm' => '08: 00 PM',
  '09:00 pm' => '09: 00 PM',
  '10:00 pm' => '10: 00 PM',
  '11:00 pm' => '11: 00 PM',
);

  $hkrs_tsm_id ='';
  $hkrs_tsm_day ='';
  $hkrs_tsm_remarks ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "house_keeping/hkrs_timeslot_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['hkrs_tsm_day'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        // $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Timeslot'",$link);

        // if($accs_row = mysql_fetch_array($accs_qry)){
        //   // print_r($accs_row);die();
        //   if($accs_row['add'] == 1) {      
        //   } else {
        //     redirectTo( WEB_URL . "dashboard.php?ad=acd");
        //   }
        // } else {
        //     redirectTo(WEB_URL . "dashboard.php?ad=acd");
        // }
      }

      $sql="INSERT INTO `hkrs_timeslot_main_table`(`hkrs_tsm_day`, `hkrs_tsm_remarks`,`user_id`) VALUES ('$_POST[hkrs_tsm_day]', '$_POST[hkrs_tsm_remarks]','$user_id')"; 
      //echo $sql;
      //die();
      if(mysql_query($sql, $link)) {
        $last_id = mysql_insert_id();

        $hts_item=gw_count($_POST['hkrs_ts_from']);
        $hkrs_ts_from=$_POST['hkrs_ts_from'];
        $hkrs_ts_to=$_POST['hkrs_ts_to'];

        if($hts_item) {              
          for($i=0;gw_rel($i, '<', $hts_item);$i++) {
              if($hkrs_ts_from[$i]!='') {  
                  $item_sql = "INSERT INTO `hkrs_timeslot_table`(hkrs_tsm_id,hkrs_ts_day,hkrs_ts_from,hkrs_ts_to,hkrs_ts_remarks) VALUES ('".$last_id."','".$_POST['hkrs_tsm_day']."','".$hkrs_ts_from[$i]."','".$hkrs_ts_to[$i]."','".$_POST['hkrs_tsm_remarks']."')";
                  // echo $item_sql;
                  // die();
                  $result_itm_qry=mysql_query($item_sql,$link);
              }  
          }
        }
      }

      mysql_close($link);
        redirectTo(WEB_URL . 'house_keeping/hkrs_timeslot_list.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Timeslot'",$link);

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

      $sql_update="UPDATE `hkrs_timeslot_main_table` set hkrs_tsm_day = '$_POST[hkrs_tsm_day]', hkrs_tsm_remarks = '$_POST[hkrs_tsm_remarks]' where hkrs_tsm_id= '" . (int)$_POST['hdnSpid'] . "'";  

      if(mysql_query($sql_update, $link)) {
        $last_id = (int)$_POST['hdnSpid'];

        $sqlx= "DELETE FROM `hkrs_timeslot_table` WHERE hkrs_tsm_id = ".$_POST['hdnSpid'];
        mysql_query($sqlx,$link);

        $hts_item=gw_count($_POST['hkrs_ts_from']);
        $hkrs_ts_from=$_POST['hkrs_ts_from'];
        $hkrs_ts_to=$_POST['hkrs_ts_to'];

        if($hts_item) {              
          for($i=0;gw_rel($i, '<', $hts_item);$i++) {
              if($hkrs_ts_from[$i]!='') {  
                  $item_sql = "INSERT INTO `hkrs_timeslot_table`(hkrs_tsm_id,hkrs_ts_day,hkrs_ts_from,hkrs_ts_to,hkrs_ts_remarks) VALUES ('".$last_id."','".$_POST['hkrs_tsm_day']."','".$hkrs_ts_from[$i]."','".$hkrs_ts_to[$i]."','".$_POST['hkrs_tsm_remarks']."')";
                  // echo $item_sql;
                  // die();
                  $result_itm_qry=mysql_query($item_sql,$link);
              }  
          }
        }
      }

      mysql_close($link);
      redirectTo(WEB_URL . 'house_keeping/hkrs_timeslot_list.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM hkrs_timeslot_main_table where hkrs_tsm_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $hkrs_tsm_day = $row['hkrs_tsm_day'];
      $hkrs_tsm_remarks = $row['hkrs_tsm_remarks'];
      $button_text = "Update";
      $form_url = WEB_URL . "house_keeping/hkrs_timeslot_list.php?id=".$_GET['spid'];
      $hval = $row['hkrs_tsm_id'];
      $hkrs_tsm_id = $row['hkrs_tsm_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->
<style>
    .table-pd tr th{
        padding:7px !important;
    }
</style>
<section class="content-header">
  <h1>HKRS Timeslot</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">HKRS Timeslot</li>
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
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" >
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
          <div class="form-group table-form-inp">
            <label for="hkrs_tsm_day">Day :</label>

            <select name="hkrs_tsm_day" class="gj_hkrs_tsm_day form-control">
                <option value="0"> Select Day</option>
                <option <?php if($hkrs_tsm_day == "Sunday") { echo "selected"; } ?> value="Sunday"> Sunday</option>
                <option <?php if($hkrs_tsm_day == "Monday") { echo "selected"; } ?> value="Monday"> Monday</option>
                <option <?php if($hkrs_tsm_day == "Tuesday") { echo "selected"; } ?> value="Tuesday"> Tuesday</option>
                <option <?php if($hkrs_tsm_day == "Wednesday") { echo "selected"; } ?> value="Wednesday"> Wednesday</option>
                <option <?php if($hkrs_tsm_day == "Thursday") { echo "selected"; } ?> value="Thursday"> Thursday</option>
                <option <?php if($hkrs_tsm_day == "Friday") { echo "selected"; } ?> value="Friday"> Friday</option>
                <option <?php if($hkrs_tsm_day == "Saturday") { echo "selected"; } ?> value="Saturday"> Saturday</option>
            </select>
          </div>

          <div class="form-group table-form-inp">
            <label for="hkrs_tsm_remarks">Remarks :</label>
            <textarea class="form-control" name="hkrs_tsm_remarks" id="hkrs_tsm_remarks"><?php echo $hkrs_tsm_remarks;?></textarea>
          </div>

          <section class="content contractnewclass gj_hkrs_ts_div">
            <div class="row">
              <div class="col-md-12 insidecolstyle">
                <h4 class="box-title">
                  <?php echo 'Timeslot';?>
                </h4>
                  
                <div class="box box-info">
                  <div class="insiderows" id="gj_hkrs_ts_sec">
                    <div class="gj_hkrs_ts_table table-responsive">
                      <table class="table table-pd table-bordered" style="border:0 !important;border:1px solid #cccccc2e !important;">
                          <thead>
                              <tr>
                                  <th >From</th>
                                  <th>To</th>
                                  <th><button type="button" class="btn btn-primary gj_hkrs_ts_add_but">Add</button></th>
                              </tr>
                          </thead>

                          <tbody class="gj_hkrs_ts_tbdy">
                            <?php 
                              if(isset($hkrs_tsm_id) && $hkrs_tsm_id) { 
                              $result_ts = mysql_query("SELECT a.* FROM hkrs_timeslot_table as a WHERE a.hkrs_tsm_id=".$hkrs_tsm_id);
                              while($res_ts = mysql_fetch_array($result_ts)) { 
                                 ?>

                                <tr>
                                  <td class="gj_hkrs_tsf_td">
                                    <select name="hkrs_ts_from[]" class="gj_hkrs_ts_from">
                                      <?php foreach ($times as $tfkey => $tfvalue) {
                                        if(gw_eq($tfkey , $res_ts['hkrs_ts_from'])) {
                                          echo '<option selected value="'.$tfkey.'">'.$tfvalue.'</option>';
                                        } else {
                                          echo '<option value="'.$tfkey.'">'.$tfvalue.'</option>';
                                        }
                                      } ?>
                                    </select>
                                  </td>

                                  <td class="gj_hkrs_tst_td">
                                    <select name="hkrs_ts_to[]" class="gj_hkrs_ts_to">
                                      <?php foreach ($times as $ttkey => $ttvalue) {
                                        if(gw_eq($ttkey , $res_ts['hkrs_ts_to'])) {
                                          echo '<option selected value="'.$ttkey.'">'.$ttvalue.'</option>';
                                        } else {
                                          echo '<option value="'.$ttkey.'">'.$ttvalue.'</option>';
                                        }
                                      } ?>
                                    </select>
                                  </td>

                                  <td class="gj_hkrs_ts_del_td"><i class="fa fa-trash-o gj_hkrs_ts_del"></i> </td>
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

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
            <input type="reset" style="height:38px;" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>house_keeping/hkrs_timeslot_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'HKRS Timeslot'",$link);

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

    $sqlx= "DELETE FROM `hkrs_timeslot_main_table` WHERE hkrs_tsm_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $sqlxx= "DELETE FROM `hkrs_timeslot_table` WHERE hkrs_tsm_id = ".$_GET['delid'];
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
            <div class="box-body bdr-0 input-main bdr-table dt-none  ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Day</th>
                    <th>Remark</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                    
                  <?php
    //   if($role_qu['role_id'] == 15){              
       if($role_qu['role_id']){              
        $result = mysql_query("SELECT * FROM hkrs_timeslot_main_table where user_id='$user_id' order by hkrs_tsm_id ASC ",$link);
       }else{
        $result = mysql_query("SELECT * FROM hkrs_timeslot_main_table order by hkrs_tsm_id ASC ",$link);   
       }
        while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['hkrs_tsm_day']; ?></td>
                    <td><?php echo $row['hkrs_tsm_remarks']; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>house_keeping/hkrs_timeslot_list.php?spid=<?php echo $row['hkrs_tsm_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $row['hkrs_tsm_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
    window.location = '<?php echo WEB_URL;?>house_keeping/hkrs_timeslot_list.php?delid=' + Id;
  }
  }
</script>

<script>
  $('body').on('click', '.gj_hkrs_ts_add_but', function(event){
      $(".gj_hkrs_ts_tbdy").append('<tr><td class="gj_hkrs_tsf_td"><select name="hkrs_ts_from[]" class="gj_hkrs_ts_from"><?php foreach ($times as $tfkey => $tfvalue) {echo '<option value="'.$tfkey.'">'.$tfvalue.'</option>';} ?></select></td><td class="gj_hkrs_tst_td"><select name="hkrs_ts_to[]" class="gj_hkrs_ts_to"><?php foreach ($times as $ttkey => $ttvalue) {echo '<option value="'.$ttkey.'">'.$ttvalue.'</option>';} ?></select></td><td class="gj_hkrs_ts_del_td"><i class="fa fa-trash-o gj_hkrs_ts_del"></i> </td></tr>');
  });

  $('body').on('click', '.gj_hkrs_ts_del', function(event){
      $(this).closest('tr').remove();
  });
</script>

<?php include('../footer.php'); ?>
