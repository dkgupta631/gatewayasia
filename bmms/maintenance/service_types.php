<?php require_once __DIR__ . '/../../php_compat.php'; 
include('../header.php');
include(gw_const('ROOT_PATH').'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . gw_const('WEB_URL') . "logout.php");
  die();
}
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Service Types'",$link);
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

  $service_type ='';
  $is_active =1;
  $button_text = $_data['save_button_text'];
  $form_url = gw_const('WEB_URL') . "setting/service_types.php";

  $hval = 0;
  
  $station_logo = gw_const('WEB_URL') . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['service_type'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Service Types'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
        }
      }
      
      $sql="INSERT INTO `service_types`(`service_type`,`user_id`) VALUES ('$_POST[service_type]','$user_id')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(gw_const('WEB_URL') . 'setting/service_types.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Service Types'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
              redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(gw_const('WEB_URL') . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `service_types` set service_type = '$_POST[service_type]' where serv_type_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(gw_const('WEB_URL') . 'setting/service_types.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM service_types where serv_type_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $service_type = $row['service_type'];
      $is_active = $row['is_active'];
      $button_text = "Update";
      $form_url = gw_const('WEB_URL') . "setting/service_types.php?id=".$_GET['spid'];
      $hval = $row['serv_type_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Service Types</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo gw_const('WEB_URL')?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo gw_const('WEB_URL')?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Service Types</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo gw_const('WEB_URL'); ?>setting/setting.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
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
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="d_flex margin-top-50">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="width:50%; ">
          <div class="form-group table-form-inp w_100">
            <label for="service_type">Service Type :</label>
            <input type="text" name="service_type" value="<?php echo $service_type;?>" id="service_type" class="form-control" />
          </div>
          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo gw_const('WEB_URL'); ?>setting/service_types.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Service Types'",$link);

      if($accs_row = mysql_fetch_array($accs_qry)){
        // print_r($accs_row);die();
        if(gw_num($accs_row['delete']) == 1) {      
        } else {
          header("Location: " . gw_const('WEB_URL') . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . gw_const('WEB_URL') . "dashboard.php?ad=acd");
      }
    }

    $sqlx= "DELETE FROM `service_types` WHERE serv_type_id = ".$_GET['delid'];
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
        $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
        $role_qu = mysql_fetch_array($role_query);
        
        if(gw_num($role_qu['role_id']) == 15){
        $result = mysql_query("SELECT * FROM service_types where user_id='$user_id' order by serv_type_id ASC ",$link);
        }else{
        $result = mysql_query("SELECT * FROM service_types order by serv_type_id ASC ",$link);
        }
        while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['service_type']; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo gw_const('WEB_URL');?>setting/service_types.php?spid=<?php echo $row['serv_type_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteserviceType(<?php echo $row['serv_type_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
  function deleteserviceType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo gw_const('WEB_URL');?>setting/service_types.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
