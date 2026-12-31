<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Utility'",$link);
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


  $lead_source ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/utility.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['utility_master_cod'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Utility'",$link);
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
  $sql="INSERT INTO `tbl_utility_master` (`utility_master_cod`,`utility_master_name`,`utility_unit`,`utility_master_state`) VALUES ('$_POST[utility_master_cod]','$_POST[utility_master_name]','$_POST[utility_unit]','active')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/utility.php?m=add');
    }else{
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Utility'",$link);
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
  $sql_update="UPDATE `tbl_utility_master` set utility_master_cod = '$_POST[utility_master_cod]',utility_master_name='$_POST[utility_master_name]',utility_unit='$_POST[utility_unit]',utility_master_state='active'  where  utility_master_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/utility.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM tbl_utility_master where utility_master_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $code = $row['utility_master_cod'];
      $names = $row['utility_master_name'];
      $unit = $row['utility_unit'];
      $button_text = "Update";
      $form_url = WEB_URL . "setting/utility.php?id=".$_GET['spid'];
      $hval = $row['utility_master_id'];
    }
      
  }else{
    $code = '';
      $names = '';
      $unit = '';
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Utility Setting</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Utility settings</li>
  </ol>
  
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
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
            <label for="txtcode">Code :</label>
            <input type="text" name="utility_master_cod" value="<?php echo $code;?>" id="utility_master_cod" class="form-control" required="" />
          </div>

          <div class="form-group table-form-inp">
            <label for="utility_master_name">Name :</label>
            <input type="text" name="utility_master_name" value="<?php echo $names;?>" id="utility_master_name" class="form-control" required=""/>
          </div>


          <div class="form-group table-form-inp">
            <label for="utility_unit">Unit :</label>
            <input type="text" name="utility_unit" value="<?php echo $unit;?>" id="utility_unit" class="form-control"  />
          </div>

          


          <div class="flex-end fars buttonrightclass">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
      &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/utility.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Utility'",$link);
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
    $sqlx= "DELETE FROM `tbl_utility_master` WHERE utility_master_id = ".$_GET['delid'];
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
      <section class="content" style="padding:0">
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
                    <th>Utility Code</th>
                    <th>Name</th>
                    <th>Unit</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT * FROM tbl_utility_master order by utility_master_id ASC ",$link);
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $row['utility_master_cod']; ?></td>
          <td><?php echo $row['utility_master_name']; ?></td>
          <td><?php echo $row['utility_unit']; ?></td>
                    <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/utility.php?spid=<?php echo $row['utility_master_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                    <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deletesourceType(<?php echo $row['utility_master_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>-->
                      <div id="employee_view_<?php echo $row['lead_source_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header orange_header">
                              <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                              <h3 class="modal-title"><?php echo $_data['text_8'];?></h3>
                            </div>
                            <div class="modal-body model_view" align="center">&nbsp;
                              <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $station_logo;  ?>" />--></div>
                              <div class="model_title"><?php //echo $row['station_name']; ?></div>
                            </div>
                            <div class="modal-body">
                              <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                              <div class="row">
                                <div class="col-xs-12 jaz">
                                    
                                    
                                     
                                     
                              </div>
                            </div>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                      </div></td>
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
  function deletesourceType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/utility.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
