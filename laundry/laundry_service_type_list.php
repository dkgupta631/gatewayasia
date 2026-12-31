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



// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Service Types'",$link);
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


if(empty($_SESSION['laundry_slot_token']))$_SESSION['laundry_slot_token']=bin2hex(openssl_random_pseudo_bytes(24));
$slot_error='';$slot_message='';
$slot_permission=(int)$_SESSION['login_type']===5;
if(!$slot_permission){$q=mysql_query("SELECT p.`add`,p.`edit` FROM privileges p INNER JOIN modules m ON m.module_id=p.module WHERE p.user_type=".(int)$_SESSION['login_type']." AND m.module_name='Laundry Service Types' LIMIT 1",$link);$permission=$q ? mysql_fetch_assoc($q) : false;$slot_permission=$permission && (int)$permission['add']===1 && (int)$permission['edit']===1;}
if(isset($_POST['save_laundry_slot'])){
 try{
    if(!$slot_permission)throw new InvalidArgumentException('You do not have permission to manage time slots.');
    if(empty($_POST['slot_token']) || !hash_equals($_SESSION['laundry_slot_token'],(string)$_POST['slot_token']))throw new InvalidArgumentException('Reload this page before saving.');
    $slot_name=isset($_POST['slot_name']) ? gw_trim((string)$_POST['slot_name']) : '';$start=isset($_POST['start_time']) ? $_POST['start_time'] : '';$end=isset($_POST['end_time']) ? $_POST['end_time'] : '';
    if($slot_name==='' || gw_strlen($slot_name)>100 || !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',$start) || !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',$end) || gw_rel($start, '>=', $end))throw new InvalidArgumentException('Enter a name and an end time later than the start time.');
    $id=isset($_POST['slot_id']) ? (int)$_POST['slot_id'] : 0;$scope=(int)$role_qu['role_id']===15 ? ' AND user_id='.(int)$user_id : '';
    $values="slot_name='".mysql_real_escape_string($slot_name,$link)."',start_time='".mysql_real_escape_string($start,$link)."',end_time='".mysql_real_escape_string($end,$link)."',is_active=".(empty($_POST['slot_active']) ? 0 : 1);
    $sql=gw_num($id)>0 ? 'UPDATE laundry_time_slots SET '.$values.' WHERE slot_id='.$id.$scope : 'INSERT INTO laundry_time_slots SET '.$values.',user_id='.(int)$user_id;
    if(!mysql_query($sql,$link))throw new RuntimeException('Unable to save the time slot.');$slot_message='Laundry time slot saved.';
 }catch(Exception $e){$slot_error=$e->getMessage();}
}

  $ldy_service_type ='';
  $ldy_st_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "laundry/laundry_service_type_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['ldy_service_type'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Service Types'",$link);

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

      $sql="INSERT INTO `ldy_service_types_table`(`ldy_service_type`,`user_id`) VALUES ('$_POST[ldy_service_type]','$user_id')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'laundry/laundry_service_type_list.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Service Types'",$link);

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

      $sql_update="UPDATE `ldy_service_types_table` set ldy_service_type = '$_POST[ldy_service_type]' where ldy_st_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'laundry/laundry_service_type_list.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM ldy_service_types_table where ldy_st_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $ldy_service_type = $row['ldy_service_type'];
      $ldy_st_status = $row['ldy_st_status'];
      $button_text = "Update";
      $form_url = WEB_URL . "laundry/laundry_service_type_list.php?id=".$_GET['spid'];
      $hval = $row['ldy_st_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Laundry Service Types</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Laundry Service Types</li>
  </ol>
  </section>

<section class="content" id="laundry-time-slots"><div class="box box-info"><div class="box-header"><h3 class="box-title">Laundry Time Slots</h3></div><div class="box-body">
<p>Configure reusable time slots, then select them by day in Edit Contract → Laundry.</p>
<?php if($slot_error!=='')echo '<div class="alert alert-danger">'.gw_htmlspecialchars($slot_error,ENT_QUOTES,'UTF-8').'</div>';if($slot_message!=='')echo '<div class="alert alert-success">'.$slot_message.'</div>';
$slot_edit=array('slot_id'=>0,'slot_name'=>'','start_time'=>'09:00','end_time'=>'10:00','is_active'=>1);
if(!empty($_GET['edit_slot'])){$scope=(int)$role_qu['role_id']===15 ? ' AND user_id='.(int)$user_id : '';$q=mysql_query('SELECT * FROM laundry_time_slots WHERE slot_id='.(int)$_GET['edit_slot'].$scope,$link);if($q && ($e=mysql_fetch_assoc($q)))$slot_edit=$e;}
if($slot_permission){ ?>
<form method="post" action="<?php echo WEB_URL; ?>laundry/laundry_service_type_list.php#laundry-time-slots"><input type="hidden" name="slot_token" value="<?php echo gw_htmlspecialchars($_SESSION['laundry_slot_token'],ENT_QUOTES,'UTF-8'); ?>"><input type="hidden" name="slot_id" value="<?php echo (int)$slot_edit['slot_id']; ?>">
<label>Slot Name <input required maxlength="100" name="slot_name" value="<?php echo gw_htmlspecialchars($slot_edit['slot_name'],ENT_QUOTES,'UTF-8'); ?>"></label>
<label>Start Time <input required type="time" name="start_time" value="<?php echo gw_substr($slot_edit['start_time'],0,5); ?>"></label>
<label>End Time <input required type="time" name="end_time" value="<?php echo gw_substr($slot_edit['end_time'],0,5); ?>"></label>
<label><input type="checkbox" name="slot_active" value="1" <?php echo (int)$slot_edit['is_active']===1 ? 'checked' : ''; ?>> Active</label>
<button type="submit" name="save_laundry_slot" value="1" class="btn btn-primary">Save Time Slot</button></form><?php } ?>
<table class="table table-bordered"><thead><tr><th>Time Slot</th><th>Start Time</th><th>End Time</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php $scope=(int)$role_qu['role_id']===15 ? ' WHERE user_id='.(int)$user_id : '';$q=mysql_query('SELECT * FROM laundry_time_slots'.$scope.' ORDER BY start_time,slot_id',$link);while($q && ($slot=mysql_fetch_assoc($q))){ ?><tr><td><?php echo gw_htmlspecialchars($slot['slot_name'],ENT_QUOTES,'UTF-8'); ?></td><td><?php echo gw_substr($slot['start_time'],0,5); ?></td><td><?php echo gw_substr($slot['end_time'],0,5); ?></td><td><?php echo $slot['is_active'] ? 'Active' : 'Inactive'; ?></td><td><?php if($slot_permission){ ?><a href="?edit_slot=<?php echo (int)$slot['slot_id']; ?>#laundry-time-slots">Edit Time Slot</a><?php } ?></td></tr><?php } ?></tbody></table>
</div></div></section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="d_flex">
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" style="width:50%;">
          <div class="form-group table-form-inp w_100">
            <label for="ldy_service_type">Service Type :</label>
            <input type="text" name="ldy_service_type" value="<?php echo $ldy_service_type;?>" id="ldy_service_type" class="form-control" />
          </div>
          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
            <input type="reset" style="height:38px;" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>laundry/laundry_service_type_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Service Types'",$link);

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

    $sqlx= "DELETE FROM `ldy_service_types_table` WHERE ldy_st_id = ".$_GET['delid'];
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
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th style="width:50%;">Service Type</th>
                    <th style="width:50%;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
       if(gw_num($role_qu['role_id']) == 15){              
        $result = mysql_query("SELECT * FROM ldy_service_types_table where user_id = '$user_id' order by ldy_st_id ASC ",$link);
       }else{
           $result = mysql_query("SELECT * FROM ldy_service_types_table order by ldy_st_id ASC ",$link);
       }
        while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['ldy_service_type']; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>laundry/laundry_service_type_list.php?spid=<?php echo $row['ldy_st_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $row['ldy_st_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
    window.location = '<?php echo WEB_URL;?>laundry/laundry_service_type_list.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
