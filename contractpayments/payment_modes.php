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


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Modes'",$link);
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

  $mode_name ='';
  $is_active =2;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "contractpayments/payment_modes.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['mode_name'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Modes'",$link);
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
  $sql="INSERT INTO `payment_modes`(`mode_name`,`is_active`,`user_id`) VALUES ('$_POST[mode_name]','$_POST[is_active]','$user_id')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'contractpayments/payment_modes.php?m=add');
    }else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Modes'",$link);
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

      $sql_update="UPDATE `payment_modes` set mode_name = '$_POST[mode_name]', is_active = '$_POST[is_active]' where pay_mode_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'contractpayments/payment_modes.php?m=up');
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM payment_modes where pay_mode_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $mode_name = $row['mode_name'];
      $is_active = $row['is_active'];
      $button_text = "Update";
      $form_url = WEB_URL . "contractpayments/payment_modes.php?id=".$_GET['spid'];
      $hval = $row['pay_mode_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Payment Modes</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>contractpayments/payment_modes.php">Payment Modes</a></li>
    
  </ol>
<!--  <div class="topbackplusadd">
      <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php /*echo WEB_URL; */?>contractpayments/payment_modes.php"
         data-original-title="<?php /*echo $_data['back_text'];*/?>"><i class="fa fa-reply"></i></a> </div>-->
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
        <div class="box-body">
          <div class="form-group">
            <label for="mode_name">Payment Mode :</label>
            <input type="text" name="mode_name" value="<?php echo $mode_name;?>" id="mode_name" class="form-control" />
          </div>

          <div class="form-group">
            <label for="is_active">Status :</label>

            <select class="form-control" name="is_active" id="is_active">
              <option value="2">Select Status</option>
              <option <?php if(gw_num($is_active) == 1) { echo "selected"; } ?> value="1">Active</option>
              <option <?php if(gw_num($is_active) == 2) { echo "selected"; } ?> value="2">Deactive</option>
            </select>
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;

            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>contractpayments/payment_modes.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="btn btn-primary ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Modes'",$link);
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

    $sqlx= "DELETE FROM `payment_modes` WHERE pay_mode_id = ".$_GET['delid'];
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
      <section class="content">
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
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Payment Mode</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if(gw_num($role_qu['role_id']) == 15){   
                  $result = mysql_query("SELECT * FROM payment_modes where user_id='$user_id' order by pay_mode_id ASC ",$link);
                  }else{
                     $result = mysql_query("SELECT * FROM payment_modes order by pay_mode_id ASC ",$link);  
                  }
                  while($row = mysql_fetch_array($result)){?>
                    <tr>
                      <td><?php echo $row['mode_name']; ?></td>
                      <td>
                        <?php 
                          if(gw_num($row['is_active']) == 1) {
                            echo "Active";
                          } else {
                            echo "Deactive";
                          }
                        ?>                        
                      </td>
                      <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractpayments/payment_modes.php?spid=<?php echo $row['pay_mode_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deletestatusType(<?php echo $row['pay_mode_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        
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
  function deletestatusType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>contractpayments/payment_modes.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
